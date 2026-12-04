<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'orderItems.product')
            ->latest();

        // Pencarian nomor pesanan atau nama pelanggan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status pesanan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter status pembayaran
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $transactions = $query
            ->paginate(10)
            ->withQueryString();

        // Ringkasan transaksi
        $totalTransactions = Order::count();

        $totalRevenue = Order::where('payment_status', 'paid')
            ->sum('total_amount');

        $paidTransactions = Order::where('payment_status', 'paid')
            ->count();

        $unpaidTransactions = Order::where('payment_status', 'unpaid')
            ->count();

        return view('admin.transactions.index', compact(
            'transactions',
            'totalTransactions',
            'totalRevenue',
            'paidTransactions',
            'unpaidTransactions'
        ));
    }

    public function show(Order $order)
    {
        $transaction = $order->load([
            'user',
            'orderItems.product',
        ]);

        return view('admin.transactions.show', compact('transaction'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Order::with(['user', 'orderItems.product'])->latest();

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where(function ($builder) use ($search) {
                $builder->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        $orders = $query->get();

        return response()->streamDownload(function () use ($orders) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Nomor Pesanan', 'Pelanggan', 'Produk', 'Jumlah Item', 'Total', 'Status Pesanan', 'Status Pembayaran', 'Tanggal']);

            foreach ($orders as $order) {
                fputcsv($output, [
                    $order->order_number,
                    $order->user?->name ?? '-',
                    $order->orderItems->map(fn ($item) => $item->product?->name ?? 'Produk tidak tersedia')->implode(', '),
                    $order->orderItems->sum('quantity'),
                    $order->total_amount,
                    $order->status,
                    $order->payment_status,
                    $order->created_at?->format('d-m-Y H:i:s'),
                ]);
            }
            fclose($output);
        }, 'data-transaksi-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

}
