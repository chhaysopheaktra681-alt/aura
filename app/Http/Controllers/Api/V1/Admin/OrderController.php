<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends ApiController
{
    /**
     * Display all customer perfume orders.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['items', 'payment', 'user'])->latest();

        if ($status = $request->query('status')) {
            $query->where('order_status', $status);
        }

        if ($paymentStatus = $request->query('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->paginate($request->query('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => OrderResource::collection($orders->items()),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'total' => $orders->total(),
                'per_page' => $orders->perPage(),
            ],
        ]);
    }

    /**
     * Show detailed order invoice.
     */
    public function show(int $id): JsonResponse
    {
        $order = Order::with(['items', 'payment', 'user'])->find($id);
        if (!$order) {
            return $this->respondNotFound('Order not found.');
        }

        return $this->respondWithSuccess(new OrderResource($order));
    }

    /**
     * Update order fulfillment status.
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $order = Order::with('items')->find($id);
        if (!$order) {
            return $this->respondNotFound('Order not found.');
        }

        $validated = $request->validate([
            'order_status' => ['required', 'string', 'in:pending,processing,shipped,delivered,cancelled'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $previousStatus = $order->order_status;
        $newStatus = $validated['order_status'];

        DB::transaction(function () use ($order, $previousStatus, $newStatus, $validated): void {
            // If transitioned to cancelled from another state, return inventory
            if ($newStatus === 'cancelled' && $previousStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                    if ($item->product_variant_id) {
                        ProductVariant::where('id', $item->product_variant_id)->increment('stock', $item->quantity);
                    }
                }
            }

            $order->update([
                'order_status' => $newStatus,
                'admin_notes' => $validated['admin_notes'] ?? $order->admin_notes,
            ]);
        });

        return $this->respondWithSuccess(new OrderResource($order->fresh(['items', 'payment'])), "Order status updated to '{$newStatus}'.");
    }
}

