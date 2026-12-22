<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of customer perfume acquisitions/orders directly from database.
     */
    public function index(): View
    {
        $dbOrders = Order::with(['items', 'user', 'payment', 'coupon'])->latest()->get();

        $orders = $dbOrders->map(function (Order $order): array {
            return [
                'id' => $order->order_number,
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'customer_phone' => $order->customer_phone,
                'perfume' => $order->items->pluck('product_name')->implode(', ') ?: 'Flacon Flacon',
                'quantity' => $order->items->sum('quantity'),
                'total' => (float) $order->total_amount,
                'discount' => (float) $order->discount_amount,
                'coupon_code' => $order->coupon?->code,
                'payment_method' => $order->payment_method,
                'shipping_address' => $order->shipping_address,
                'status' => ucfirst($order->order_status),
                'status_raw' => strtolower($order->order_status),
                'status_class' => $order->statusBadgeClass(),
                'created_at' => $order->created_at?->format('Y-m-d H:i') ?? '',
            ];
        });

        $pendingCount = $dbOrders->whereIn('order_status', ['pending', 'processing'])->count();
        $shippedCount = $dbOrders->whereIn('order_status', ['shipped', 'transit', 'in_transit'])->count();
        $deliveredCount = $dbOrders->where('order_status', 'delivered')->count();

        return view('admin.order.order', compact('orders', 'pendingCount', 'shippedCount', 'deliveredCount'));
    }

    /**
     * Update order status in database.
     */
    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        $order = Order::with(['items', 'payment'])->where('order_number', $id)->orWhere('id', $id)->firstOrFail();

        $validated = $request->validate([
            'status' => ['required', 'string'],
        ]);

        $newStatus = strtolower(trim($validated['status']));
        $prevStatus = strtolower($order->order_status);

        DB::transaction(function () use ($order, $newStatus, $prevStatus): void {
            if ($newStatus === 'cancelled' && $prevStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                    if ($item->product_variant_id) {
                        ProductVariant::where('id', $item->product_variant_id)->increment('stock', $item->quantity);
                    }
                }
            }

            $orderAttributes = ['order_status' => $newStatus];

            // If order is delivered or completed, mark payment as paid / settled
            if (in_array($newStatus, ['delivered', 'completed'], true)) {
                $orderAttributes['payment_status'] = 'paid';

                if ($order->payment) {
                    $order->payment->update(['status' => 'settled']);
                }
            }

            $order->update($orderAttributes);
        });

        $statusLabel = match ($newStatus) {
            'processing' => 'Confirmed & Processing',
            'shipped' => 'Shipped via DHL',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            default => ucfirst($newStatus),
        };

        return redirect()->route('admin.orders.index')->with('success', "Order #{$order->order_number} has been updated to {$statusLabel}.");
    }
}
