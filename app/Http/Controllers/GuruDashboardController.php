<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Production;
use App\Models\ProductionStudent;
use App\Models\QualityControl;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Dashboard Guru - data diambil dari database TEFA.
 *
 * Skema yang dipakai (sesuai model:show):
 *  - orders              : status = pending|approved|rejected|processing|completed
 *  - productions         : status = planned|in_progress|qc|revision|completed, progress
 *  - production_students : status = assigned|in_progress|completed, task, progress
 *  - quality_controls    : status = pending|passed|revision
 *
 * Catatan asumsi (cek bila error):
 *  - OrderItem punya kolom `quantity` dan relasi `product`
 *  - Product punya kolom `name`
 *  - User punya kolom `name`
 */
class GuruDashboardController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'show_all' => ['nullable', 'boolean'],
        ]);

        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;
        $showAll = $request->boolean('show_all');
        $now = Carbon::now();

        $applyDateFilter = function ($query, string $column = 'updated_at') use ($dateFrom, $dateTo) {
            return $query
                ->when($dateFrom, fn ($q) => $q->whereDate($column, '>=', $dateFrom))
                ->when($dateTo, fn ($q) => $q->whereDate($column, '<=', $dateTo));
        };

        // --------------------------------------------------------
        // 1. KARTU RINGKASAN
        // --------------------------------------------------------
        $ordersPending = Order::where('status', 'pending')
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->count();
        $productionRunning = Production::where('status', 'in_progress')
            ->when($dateFrom, fn ($q) => $q->whereDate('production_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('production_date', '<=', $dateTo))
            ->count();
        $qcPending = QualityControl::where('status', 'pending')
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->count();

        $activeStudentsQuery = ProductionStudent::query();
        if (!$dateFrom && !$dateTo) {
            $activeStudentsQuery->whereDate('updated_at', today());
        } else {
            $applyDateFilter($activeStudentsQuery);
        }
        $activeStudents = $activeStudentsQuery->distinct()->count('student_id');

        $stats = [
            ['Pesanan Perlu Verifikasi', $ordersPending, 'Pesanan menunggu verifikasi', 'clipboard', 'green'],
            ['Produksi Berjalan', $productionRunning, 'Produksi sedang dikerjakan', 'factory', 'green'],
            ['QC Pending', $qcPending, 'Hasil produksi menunggu pemeriksaan', 'qc', 'red'],
            ['Aktivitas Siswa', $activeStudents, 'Siswa aktif bekerja hari ini', 'users', 'green'],
        ];

        // --------------------------------------------------------
        // 2. PESANAN PERLU VERIFIKASI
        // --------------------------------------------------------
        $orders = Order::with(['user', 'orderItems.product'])
            ->where('status', 'pending')
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->latest()
            ->take(5)
            ->get()
            ->values()
            ->map(function ($order, $i) {
                $items = $order->orderItems;
                $first = $items->first();
                $extra = max($items->count() - 1, 0);

                $product = $first?->product?->name ?? '-';
                if ($extra > 0) {
                    $product .= ' +' . $extra . ' lainnya';
                }

                return [
                    'no' => $i + 1,
                    'code' => $order->order_number,
                    'customer' => $order->user?->name ?? '-',
                    'product' => $product,
                    'qty' => $items->sum('quantity') . ' item',
                    'date' => $order->created_at->locale('id')->translatedFormat('d M Y'),
                    'status' => 'Menunggu',
                ];
            })
            ->all();

        // --------------------------------------------------------
        // Jumlah siswa per produksi (dipakai kolom "Tim")
        // --------------------------------------------------------
        $studentCounts = ProductionStudent::selectRaw('production_id, COUNT(DISTINCT student_id) as total')
            ->groupBy('production_id')
            ->pluck('total', 'production_id');

        $teamLabel = fn ($production) => 'Tim ' . $this->code($production->id)
            . ' (' . ($studentCounts[$production->id] ?? 0) . ' Siswa)';

        // --------------------------------------------------------
        // 3. QC PENDING
        // --------------------------------------------------------
        $qcItems = QualityControl::with('production.product')
            ->where('status', 'pending')
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($qc) => [
                'code' => $this->code($qc->production_id),
                'title' => $qc->production?->product?->name ?? '-',
                'team' => $qc->production ? $teamLabel($qc->production) : '-',
                'time' => $qc->created_at->locale('id')->translatedFormat('d M Y, H:i'),
            ])
            ->all();

        // --------------------------------------------------------
        // 4. PRODUKSI BERJALAN
        // --------------------------------------------------------
        $productions = Production::with('product')
            ->where('status', 'in_progress')
            ->when($dateFrom, fn ($q) => $q->whereDate('production_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('production_date', '<=', $dateTo))
            ->latest()
            ->take(5)
            ->get()
            ->values()
            ->map(fn ($p, $i) => [
                'no' => $i + 1,
                'code' => $this->code($p->id),
                'name' => $p->product?->name ?? '-',
                'client' => 'Target: ' . $p->quantity . ' unit',
                'team' => $teamLabel($p),
                'progress' => (int) min(100, max(0, $p->progress ?? 0)),
            ])
            ->all();

        // --------------------------------------------------------
        // 5. AKTIVITAS SISWA (dari production_students, hari ini)
        // --------------------------------------------------------
        $activityQuery = ProductionStudent::query();
        $activitiesQuery = ProductionStudent::with(['student', 'production.product']);

        if (!$dateFrom && !$dateTo) {
            $activityQuery->whereDate('updated_at', today());
            $activitiesQuery->whereDate('updated_at', today());
        } else {
            $applyDateFilter($activityQuery);
            $applyDateFilter($activitiesQuery);
        }

        $logTotal = (clone $activityQuery)->count();

        $activities = $activitiesQuery
            ->latest('updated_at')
            ->when(!$showAll, fn ($q) => $q->take(4))
            ->get()
            ->map(function ($row) {
                [$text, $tone] = match ($row->status) {
                    'completed' => ['menyelesaikan tugas: ' . $row->task, 'done'],
                    'in_progress' => ['memperbarui progres tugas ' . $row->task . ' (' . $row->progress . '%)', 'send'],
                    default => ['ditugaskan: ' . $row->task, 'assign'],
                };

                return [
                    'name' => $row->student?->name ?? 'Siswa',
                    'text' => $text,
                    'ref' => $row->production
                        ? 'Produksi: ' . ($row->production->product?->name ?? '-') . ' (' . $this->code($row->production_id) . ')'
                        : '-',
                    'time' => $row->updated_at->locale('id')->diffForHumans(['short' => true]),
                    'tone' => $tone,
                ];
            })
            ->all();

        $logShown = count($activities);

        // --------------------------------------------------------
        // 6. STATISTIK PRODUKSI (dibuat bulan ini)
        // --------------------------------------------------------
        $statusCounts = Production::query()
            ->when($dateFrom, fn ($q) => $q->whereDate('production_date', '>=', $dateFrom), fn ($q) => $q->whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()]))
            ->when($dateTo, fn ($q) => $q->whereDate('production_date', '<=', $dateTo))
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $projectStats = [
            ['label' => 'Selesai', 'value' => (int) ($statusCounts['completed'] ?? 0), 'color' => '#0F4D36'],
            ['label' => 'Berjalan', 'value' => (int) ($statusCounts['in_progress'] ?? 0), 'color' => '#2F6B42'],
            ['label' => 'QC', 'value' => (int) ($statusCounts['qc'] ?? 0), 'color' => '#9AD3A0'],
            ['label' => 'Revisi', 'value' => (int) ($statusCounts['revision'] ?? 0), 'color' => '#B91C1C'],
        ];

        // --------------------------------------------------------
        // 7. PENYELESAIAN 4 MINGGU TERAKHIR
        //    (tabel productions tidak punya completed_at -> pakai updated_at)
        // --------------------------------------------------------
        $weekly = [];
        for ($i = 3; $i >= 0; $i--) {
            $start = $now->copy()->subWeeks($i)->startOfWeek();
            $end = $now->copy()->subWeeks($i)->endOfWeek();

            $weekly[] = [
                'label' => 'Minggu ' . (4 - $i),
                'value' => Production::where('status', 'completed')
                    ->whereBetween('updated_at', [$start, $end])
                    ->count(),
            ];
        }

        $doneThisMonth = Production::where('status', 'completed')
            ->whereBetween('updated_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
            ->count();

        $lastMonth = $now->copy()->subMonthNoOverflow();
        $doneLastMonth = Production::where('status', 'completed')
            ->whereBetween('updated_at', [$lastMonth->copy()->startOfMonth(), $lastMonth->copy()->endOfMonth()])
            ->count();

        $weeklyGrowth = $doneLastMonth > 0
            ? (int) round((($doneThisMonth - $doneLastMonth) / $doneLastMonth) * 100)
            : ($doneThisMonth > 0 ? 100 : 0);

        return view('guru.dashboard', compact(
            'stats',
            'orders',
            'qcItems',
            'productions',
            'activities',
            'logShown',
            'logTotal',
            'projectStats',
            'weekly',
            'weeklyGrowth',
            'dateFrom',
            'dateTo',
            'showAll'
        ));
    }

    /** Kode produksi, mis. id 3 -> PRD-003 */
    private function code(int $id): string
    {
        return 'PRD-' . str_pad((string) $id, 3, '0', STR_PAD_LEFT);
    }
}
