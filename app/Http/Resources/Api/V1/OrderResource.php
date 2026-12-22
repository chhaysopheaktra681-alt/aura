<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Order
 */
class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'shipping' => [
                'address' => $this->shipping_address,
                'city' => $this->shipping_city,
                'state' => $this->shipping_state,
                'postal_code' => $this->shipping_postal_code,
                'country' => $this->shipping_country,
            ],
            'financials' => [
                'subtotal' => (float) $this->subtotal,
                'discount_amount' => (float) $this->discount_amount,
                'shipping_cost' => (float) $this->shipping_cost,
                'tax_amount' => (float) $this->tax_amount,
                'total_amount' => (float) $this->total_amount,
                'formatted_total' => $this->formattedTotal(),
            ],
            'payment' => [
                'method' => $this->payment_method,
                'status' => $this->payment_status,
                'is_paid' => $this->isPaid(),
                'transaction_id' => $this->payment?->transaction_id,
            ],
            'fulfillment' => [
                'order_status' => $this->order_status,
                'can_cancel' => $this->canCancel(),
                'status_badge' => $this->statusBadgeClass(),
            ],
            'complimentary_samples' => array_filter([
                $this->complimentary_sample_1,
                $this->complimentary_sample_2,
            ]),
            'gift_note' => $this->gift_note,
            'items_count' => $this->items ? $this->items->count() : 0,
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

