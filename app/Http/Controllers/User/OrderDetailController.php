<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrderDetailController extends Controller
{
    /**
     * Menampilkan detail pesanan melalui halaman Blade.
     */
    public function show(Request $request, Order $order): View
    {
        abort_unless(
            (int) $order->user_id === (int) $request->user()->id,
            403,
            'Kamu tidak memiliki akses ke pesanan ini.'
        );

        $order->load([
            'orderItems.product',
            'payments',
        ]);

        return view('user.orders.show', compact('order'));
    }

    /**
     * Mengambil progres seluruh item dalam pesanan pelanggan.
     */
    public function progress(Request $request, Order $order): JsonResponse
    {
        abort_unless(
            (int) $order->user_id === (int) $request->user()->id,
            403,
            'Kamu tidak memiliki akses ke pesanan ini.'
        );

        $order->load([
            'orderItems.product',
            'orderItems.production',
        ]);

        $items = $order->orderItems->map(function ($item) {
            $production = $item->production;

            return [
                'order_item_id' => $item->id,

                'product' => [
                    'id' => $item->product?->id,
                    'name' => $item->product?->name ?? 'Produk tidak tersedia',
                ],

                'quantity' => $item->quantity,

                'production' => $production ? [
                    'id' => $production->id,
                    'status' => $production->status,
                    'progress' => (int) $production->progress,
                    'production_date' => $production->production_date?->format('Y-m-d'),

                    'final_result_file' => $production->final_result_file
                        ? Storage::disk('public')->url($production->final_result_file)
                        : null,

                    'final_result_available' =>
                        $production->status === 'completed'
                        && (int) $production->progress >= 100
                        && !empty($production->final_result_file),
                ] : null,
            ];
        });

        $allResultsAvailable = $items->isNotEmpty()
            && $items->every(function ($item) {
                return $item['production']['final_result_available'] ?? false;
            });

        return response()->json([
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'result_approved_at' => $order->result_approved_at,
                'result_approved' => $order->result_approved_at !== null,
                'all_results_available' => $allResultsAvailable,
            ],
            'items' => $items,
        ]);
    }

    /**
     * Menyetujui hasil akhir seluruh item pesanan.
     */
    public function approveResult(Request $request, Order $order): JsonResponse
    {
        abort_unless(
            (int) $order->user_id === (int) $request->user()->id,
            403,
            'Kamu tidak memiliki akses ke pesanan ini.'
        );

        $order->load('orderItems.production');

        if ($order->result_approved_at) {
            return response()->json([
                'message' => 'Hasil pesanan ini sudah pernah disetujui.',
                'result_approved' => true,
                'result_approved_at' => $order->result_approved_at,
            ]);
        }

        if ($order->status !== 'completed') {
            return response()->json([
                'message' => 'Pesanan belum selesai diproduksi.',
            ], 422);
        }

        $items = $order->orderItems;

        if ($items->isEmpty()) {
            return response()->json([
                'message' => 'Pesanan belum memiliki item produk.',
            ], 422);
        }

        $allResultsAvailable = $items->every(function ($item) {
            $production = $item->production;

            return $production
                && $production->status === 'completed'
                && (int) $production->progress >= 100
                && !empty($production->final_result_file);
        });

        if (!$allResultsAvailable) {
            return response()->json([
                'message' => 'Belum semua hasil akhir produksi tersedia. Silakan periksa kembali nanti.',
            ], 422);
        }

        $order->update([
            'result_approved_at' => now(),
        ]);

        return response()->json([
            'message' => 'Hasil akhir pesanan berhasil disetujui.',
            'result_approved' => true,
            'result_approved_at' => $order->result_approved_at,
        ]);
    }
}
