<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ProductionStudent;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HistoryController extends Controller
{
    /**
     * Menampilkan riwayat seluruh tugas milik siswa.
     */
    public function index(Request $request)
    {
        $tasks = ProductionStudent::with([
            'production.product',
            'production.guru',
        ])
            ->where('student_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('siswa.history.index', compact('tasks'));
    }

    public function download(Request $request): StreamedResponse
    {
        $tasks = ProductionStudent::with(['production.product', 'production.guru'])
            ->where('student_id', $request->user()->id)
            ->latest()
            ->get();

        $filename = 'rekap-riwayat-proyek-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($tasks) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['No', 'Nama Proyek', 'Tugas', 'Guru Pembimbing', 'Status', 'Progres (%)', 'Deadline', 'Catatan Pekerjaan']);

            foreach ($tasks as $index => $task) {
                fputcsv($output, [
                    $index + 1,
                    $task->production?->product?->name ?? '-',
                    $task->task,
                    $task->production?->guru?->name ?? '-',
                    $task->status,
                    $task->progress ?? 0,
                    $task->deadline?->format('d-m-Y') ?? '-',
                    $task->work_notes ?? '-',
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

}
