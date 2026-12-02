<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));
        $payment = $request->query('payment');
        $month = $request->query('month'); // format: 2026-09

        $orders = Order::with(['user', 'orderItems.product'])
            ->when(
                in_array($status, ['pending', 'approved', 'rejected', 'processing', 'completed'], true),
                fn($q) => $q->where('status', $status)
            )
            ->when(
                in_array($payment, ['paid', 'unpaid'], true),
                fn($q) => $q->where('payment_status', $payment)
            )
            ->when(
                $month && preg_match('/^\d{4}-\d{2}$/', $month),
                fn($q) => $q
                    ->whereYear('created_at', (int) substr($month, 0, 4))
                    ->whereMonth('created_at', (int) substr($month, 5, 2))
            )
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search) {
                            $u->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        })
                        ->orWhereHas('orderItems.product', function ($p) use ($search) {
                            $p->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Jumlah per status (untuk kartu ringkasan & tab)
        $statusCounts = Order::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('guru.orders.index', compact('orders', 'statusCounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'orderItems.product',
        ]);

        return view('guru.orders.show', compact('order'));
    }

    public function approve(Order $order)
    {
        $order->update([
            'status' => 'approved',
        ]);

        return redirect()
            ->route('guru.orders.show', $order)
            ->with('success', 'Pesanan berhasil disetujui.');
    }

    public function reject(Order $order)
    {
        if ($order->status !== 'pending') {
            return redirect()
                ->route('guru.orders.show', $order)
                ->with('error', 'Pesanan tidak dapat ditolak karena sudah diproses.');
        }

        $order->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('guru.orders.show', $order)
            ->with('success', 'Pesanan berhasil ditolak.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
