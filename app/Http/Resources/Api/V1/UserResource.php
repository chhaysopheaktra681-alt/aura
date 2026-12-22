<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\User
 */
class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'tier' => $this->tier,
            'avatar' => $this->avatar,
            'preferred_family' => $this->preferred_family,
            'total_spent' => (float) $this->total_spent,
            'formatted_total_spent' => $this->formattedTotalSpent(),
            'status' => $this->status,
            'is_admin' => $this->isAdmin(),
            'is_vip' => $this->isVip(),
            'orders_count' => $this->whenCounted('orders'),
            'default_address' => new UserAddressResource($this->whenLoaded('defaultAddress')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

