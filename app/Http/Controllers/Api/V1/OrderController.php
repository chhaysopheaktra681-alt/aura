<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends ApiController
{
    /**
     * Display authenticated client's purchase history.
     */
    public function index(Request $request): JsonResponse
    {
        $orders = Order::with(['items', 'payment'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => OrderResource::collection($orders->items()),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'total' => $orders->total(),
            ],
        ]);
    }

    /**
     * Retrieve specific order invoice.
     */
    public function show(Request $request, string $orderNumber): JsonResponse
    {
        $order = Order::with(['items', 'payment'])
            ->where('user_id', $request->user()->id)
            ->where(function ($q) use ($orderNumber): void {
                if (is_numeric($orderNumber)) {
                    $q->where('id', $orderNumber)->orWhere('order_number', $orderNumber);
                } else {
                    $q->where('order_number', $orderNumber);
                }
            })
            ->first();

        if (!$order) {
            return $this->respondNotFound('Order acquisition record not found.');
        }

        return $this->respondWithSuccess(new OrderResource($order));
    }

    /**
     * Place a new luxury perfume order.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_state' => ['nullable', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_country' => ['nullable', 'string', 'max:100'],
            'customer_name' => ['sometimes', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'coupon_code' => ['nullable', 'string'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'complimentary_sample_1' => ['nullable', 'string', 'max:100'],
            'complimentary_sample_2' => ['nullable', 'string', 'max:100'],
            'gift_note' => ['nullable', 'string', 'max:500'],
        ]);

        return DB::transaction(function () use ($user, $validated): JsonResponse {
            $subtotal = 0.0;
            $orderLines = [];

            // Calculate items & verify stock
            foreach ($validated['items'] as $itemData) {
                $product = Product::lockForUpdate()->findOrFail($itemData['product_id']);
                $variant = !empty($itemData['product_variant_id'])
                    ? ProductVariant::where('product_id', $product->id)->find($itemData['product_variant_id'])
                    : null;

                $unitPrice = $variant ? $variant->effectivePrice() : (float) $product->price;
                $lineTotal = $unitPrice * (int) $itemData['quantity'];
                $sizeName = $variant ? $variant->size : $product->default_size;

                // Inventory verification
                $availableStock = $variant ? $variant->stock : $product->stock;
                if ($availableStock < $itemData['quantity']) {
                    return $this->respondWithError(
                        "Insufficient stock for '{$product->name}' ({$sizeName}). Available: {$availableStock}.",
                        422
                    );
                }

                $orderLines[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'unit_price' => $unitPrice,
                    'quantity' => (int) $itemData['quantity'],
                    'line_total' => $lineTotal,
                    'size' => $sizeName,
                ];

                $subtotal += $lineTotal;
            }

            // Coupon calculation
            $coupon = null;
            $discountAmount = 0.0;
            if (!empty($validated['coupon_code'])) {
                $coupon = Coupon::where('code', strtoupper(trim($validated['coupon_code'])))->first();
                if ($coupon && $coupon->isValid($subtotal)) {
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                    $coupon->increment('used_count');
                }
            }

            // Shipping threshold calculation
            $freeThreshold = (float) Setting::get('free_shipping_threshold', 150.00);
            $shippingCost = ($subtotal >= $freeThreshold) ? 0.00 : 25.00;
            $taxAmount = 0.00;
            $totalAmount = max(0.0, $subtotal - $discountAmount + $shippingCost + $taxAmount);

            // Create Order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'coupon_id' => $coupon?->id,
                'customer_name' => $validated['customer_name'] ?? $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $validated['customer_phone'] ?? $user->phone,
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_state' => $validated['shipping_state'] ?? null,
                'shipping_postal_code' => $validated['shipping_postal_code'],
                'shipping_country' => $validated['shipping_country'] ?? 'France',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_cost' => $shippingCost,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'] ?? 'Credit Card (Visa)',
                'payment_status' => 'settled',
                'order_status' => 'processing',
                'complimentary_sample_1' => $validated['complimentary_sample_1'] ?? null,
                'complimentary_sample_2' => $validated['complimentary_sample_2'] ?? null,
                'gift_note' => $validated['gift_note'] ?? null,
            ]);

            // Create Order Items and adjust inventory
            foreach ($orderLines as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product']->id,
                    'product_variant_id' => $line['variant']?->id,
                    'product_name' => $line['product']->name,
                    'product_sku' => $line['variant']?->sku ?? $line['product']->sku,
                    'size' => $line['size'],
                    'price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'total' => $line['line_total'],
                ]);

                // Decrement stock
                if ($line['variant']) {
                    $line['variant']->decrement('stock', $line['quantity']);
                }
                $line['product']->decrement('stock', $line['quantity']);
            }

            // Create Payment record
            Payment::create([
                'order_id' => $order->id,
                'transaction_id' => 'TXN-' . strtoupper(Str::random(8)),
                'gateway' => 'stripe',
                'amount' => $totalAmount,
                'currency' => 'USD',
                'status' => 'settled',
                'payment_method_details' => $order->payment_method,
            ]);

            // Update user total spending & tier progression
            $user->increment('total_spent', $totalAmount);
            if ((float) $user->total_spent > 2500) {
                $user->update(['tier' => 'Privé Black Diamond', 'role' => 'vip']);
            } elseif ((float) $user->total_spent > 1000) {
                $user->update(['tier' => 'Privé Gold', 'role' => 'vip']);
            }

            $order->load(['items', 'payment']);

            return $this->respondCreated(new OrderResource($order), 'Your fragrance acquisition has been accepted.');
        });
    }

    /**
     * Cancel an existing order if still in pending/processing status.
     */
    public function cancel(Request $request, string $orderNumber): JsonResponse
    {
        $order = Order::with('items')
            ->where('user_id', $request->user()->id)
            ->where(function ($q) use ($orderNumber): void {
                if (is_numeric($orderNumber)) {
                    $q->where('id', $orderNumber)->orWhere('order_number', $orderNumber);
                } else {
                    $q->where('order_number', $orderNumber);
                }
            })
            ->first();

        if (!$order) {
            return $this->respondNotFound('Order not found.');
        }

        if (!$order->canCancel()) {
            return $this->respondWithError("Order cannot be cancelled in '{$order->order_status}' status.", 422);
        }

        DB::transaction(function () use ($order): void {
            // Restore inventory
            foreach ($order->items as $item) {
                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                if ($item->product_variant_id) {
                    ProductVariant::where('id', $item->product_variant_id)->increment('stock', $item->quantity);
                }
            }

            $order->update([
                'order_status' => 'cancelled',
                'payment_status' => 'refunded',
            ]);
        });

        return $this->respondWithSuccess(new OrderResource($order->fresh()), 'Order cancelled and stock restored.');
    }
}

