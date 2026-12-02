<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Production;
use Illuminate\Http\Request;
use App\Models\OrderItem;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        // Query utama: mengambil data produksi beserta relasinya dari database
        $baseQuery = Production::with([
            'product.category',
            'guru',
            'productionStudents.student',
        ]);

        // Ringkasan dihitung dari seluruh data di database
        $summary = [
            'total' => (clone $baseQuery)->count(),
            'planned' => (clone $baseQuery)->where('status', 'planned')->count(),
            'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
            'qc' => (clone $baseQuery)->where('status', 'qc')->count(),
            'revision' => (clone $baseQuery)->where('status', 'revision')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
        ];

        // Query untuk tabel
        $query = clone $baseQuery;

        // Pencarian berdasarkan nama/deskripsi produk dan nama guru
        if (request()->filled('q')) {
            $search = trim(request('q'));

            $query->where(function ($q) use ($search) {
                $q->whereHas('product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                })->orWhereHas('guru', function ($guruQuery) use ($search) {
                    $guruQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter status produksi
        $allowedStatuses = [
            'planned',
            'in_progress',
            'qc',
            'revision',
            'completed',
        ];

        if (in_array(request('status'), $allowedStatuses, true)) {
            $query->where('status', request('status'));
        }

        // Jumlah baris per halaman
        $perPage = (int) request('per_page', 10);

        if (!in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        // Ambil data terbaru dengan pagination
        $productions = $query
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('guru.productions.index', compact(
            'productions',
            'summary'
        ));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $orderItems = OrderItem::with([
            'order.user',
            'product',
        ])
            ->whereHas('order', function ($query) {
                $query->where('status', 'approved');
            })
            ->whereDoesntHave('production')
            ->latest()
            ->get();

        return view('guru.productions.create', compact('orderItems'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_item_id' => ['required', 'exists:order_items,id'],
            'production_date' => ['required', 'date'],
            'status' => [
                'required',
                'in:planned,in_progress,qc,revision,completed',
            ],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $orderItem = OrderItem::with('order')
            ->findOrFail($validated['order_item_id']);

        // Pastikan pesanan sudah disetujui guru.
        if ($orderItem->order->status !== 'approved') {
            return back()
                ->withInput()
                ->withErrors([
                    'order_item_id' => 'Pesanan belum disetujui.',
                ]);
        }

        // Cegah satu item pesanan dibuatkan produksi lebih dari sekali.
        if ($orderItem->production()->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'order_item_id' => 'Item pesanan ini sudah memiliki data produksi.',
                ]);
        }

        $production = Production::create([
            'order_item_id' => $orderItem->id,
            'product_id' => $orderItem->product_id,
            'guru_id' => auth()->id(),
            'quantity' => $orderItem->quantity,
            'production_date' => $validated['production_date'],
            'status' => $validated['status'],
            'progress' => $validated['status'] === 'completed'
                ? 100
                : $validated['progress'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Sinkronkan status pesanan.
        $this->syncOrderStatus($orderItem);

        return redirect()
            ->route('guru.productions.index')
            ->with('success', 'Data produksi berhasil ditambahkan.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Production $production)
    {
        $production->load([
            'product.category',
            'guru',
            'productionStudents.student',
        ]);

        $assignedStudents = $production->productionStudents;

        $totalStudents = $assignedStudents->count();

        $studentProgress = $totalStudents > 0
            ? (int) round($assignedStudents->avg('progress'))
            : (int) $production->progress;

        $completedStudents = $assignedStudents
            ->where('status', 'completed')
            ->count();

        $submittedStudents = $assignedStudents
            ->filter(fn($student) => !empty($student->submission_file))
            ->count();

        return view('guru.productions.show', compact(
            'production',
            'studentProgress',
            'totalStudents',
            'completedStudents',
            'submittedStudents'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Production $production)
    {
        $production->load('productionStudents');

        $products = Product::where('status', 'active')
            ->orderBy('name')
            ->get();

        $assignedStudents = $production->productionStudents;

        $totalStudents = $assignedStudents->count();

        $studentProgress = $totalStudents > 0
            ? (int) round($assignedStudents->avg('progress'))
            : (int) $production->progress;

        return view('guru.productions.edit', compact(
            'production',
            'products',
            'studentProgress',
            'totalStudents'
        ));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Production $production)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'production_date' => ['required', 'date'],
            'status' => [
                'required',
                'in:planned,in_progress,qc,revision,completed',
            ],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string'],

            'final_result_file' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        // Ambil progress terbaru dari seluruh tugas siswa.
        $production->load('productionStudents');

        $assignedStudents = $production->productionStudents;

        if ($assignedStudents->isNotEmpty()) {
            $validated['progress'] = (int) round(
                $assignedStudents->avg('progress')
            );
        } elseif ($validated['status'] === 'completed') {
            $validated['progress'] = 100;
        }

        // Simpan file hasil akhir jika guru mengunggah file baru.
        if ($request->hasFile('final_result_file')) {
            $validated['final_result_file'] = $request
                ->file('final_result_file')
                ->store('production-results', 'public');
        }

        $production->update($validated);

        // Ambil item pesanan yang terhubung dengan produksi.
        $production->load('orderItem');

        // Sinkronkan status pesanan.
        if ($production->orderItem) {
            $this->syncOrderStatus($production->orderItem);
        }

        return redirect()
            ->route('guru.productions.show', $production)
            ->with('success', 'Data produksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Production $production)
    {
        // Simpan relasi item pesanan sebelum produksi dihapus.
        $orderItem = $production->orderItem;

        $production->delete();

        // Perbarui kembali status pesanan setelah produksi dihapus.
        if ($orderItem) {
            $this->syncOrderStatus($orderItem);
        }

        return redirect()
            ->route('guru.productions.index')
            ->with('success', 'Data produksi berhasil dihapus.');
    }
    /**
     * Sinkronisasi status pesanan berdasarkan seluruh produksi item.
     */
    private function syncOrderStatus(OrderItem $orderItem): void
    {
        $order = $orderItem->order()
            ->with('orderItems.production')
            ->first();

        if (!$order) {
            return;
        }

        // Jangan mengubah pesanan yang masih menunggu atau sudah ditolak.
        if (in_array($order->status, ['pending', 'rejected'], true)) {
            return;
        }

        $items = $order->orderItems;

        if ($items->isEmpty()) {
            return;
        }

        // Periksa apakah semua item sudah selesai diproduksi.
        $allCompleted = $items->every(function ($item) {
            return $item->production
                && $item->production->status === 'completed'
                && (int) $item->production->progress >= 100;
        });

        if ($allCompleted) {
            $order->update([
                'status' => 'completed',
            ]);

            return;
        }

        // Periksa apakah sudah ada produksi yang mulai berjalan.
        $hasStarted = $items->contains(function ($item) {
            if (!$item->production) {
                return false;
            }

            return (int) $item->production->progress > 0
                || in_array(
                    $item->production->status,
                    ['in_progress', 'qc', 'revision', 'completed'],
                    true
                );
        });

        if ($hasStarted) {
            $order->update([
                'status' => 'processing',
            ]);

            return;
        }

        // Jika produksi dihapus atau dikembalikan ke tahap rencana.
        if (in_array($order->status, ['processing', 'completed'], true)) {
            $order->update([
                'status' => 'approved',
            ]);
        }
    }
}
