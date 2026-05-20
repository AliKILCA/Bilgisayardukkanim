<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    /**
     * Allowed sequential status pipeline.
     * Order matters: each entry can only progress to the next one.
     */
    public const STATUS_PIPELINE = [
        'pending',
        'approved',
        'shipped',
        'out_for_delivery',
        'delivered',
    ];

    public function index()
    {
        // Only show orders that have successfully completed the checkout flow.
        // Any order created via CheckoutController@process lands in the pipeline.
        $orders = Order::with('user')
            ->whereIn('status', self::STATUS_PIPELINE)
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUS_PIPELINE)],
        ]);

        $current = $order->status;
        $next = $validated['status'];

        $currentIndex = array_search($current, self::STATUS_PIPELINE, true);
        $nextIndex = array_search($next, self::STATUS_PIPELINE, true);

        // Enforce sequential progression: only allow moving forward by exactly one step.
        if ($currentIndex === false || $nextIndex !== $currentIndex + 1) {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Geçersiz durum geçişi. Sıralı ilerleme gereklidir.');
        }

        // Stock deduction must only happen on the pending -> approved transition.
        $isApproving = ($next === 'approved' && $current !== 'approved');

        try {
            DB::transaction(function () use ($order, $next, $isApproving) {
                if ($isApproving) {
                    // Eager-load items with their products inside the transaction.
                    $items = $order->items()->with('product')->get();

                    foreach ($items as $item) {
                        if (! $item->product) {
                            continue;
                        }

                        // Row-level lock to prevent race conditions when multiple
                        // admins approve orders for the same product concurrently.
                        $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                        if (! $product) {
                            continue;
                        }

                        $newStock = max(0, (int) $product->stock_amount - (int) $item->quantity);
                        $product->update(['stock_amount' => $newStock]);
                    }
                }

                $order->update(['status' => $next]);
            });
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Sipariş güncellenirken bir hata oluştu: ' . $e->getMessage());
        }

        $message = $isApproving
            ? "Sipariş #{$order->id} onaylandı ve stoklar güncellendi."
            : "Sipariş #{$order->id} durumu güncellendi.";

        return redirect()
            ->route('admin.orders.index')
            ->with('success', $message);
    }
}
