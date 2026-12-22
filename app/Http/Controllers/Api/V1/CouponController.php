<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\CouponResource;
use App\Models\Coupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CouponController extends ApiController
{
    /**
     * Validate coupon code against a subtotal amount.
     */
    public function validateCoupon(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
            'subtotal' => ['required', 'numeric', 'min:0'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $subtotal = (float) $validated['subtotal'];

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return $this->respondWithError('Coupon code not found.', 404);
        }

        if (!$coupon->isValid($subtotal)) {
            if ($coupon->status !== 'active') {
                return $this->respondWithError('Coupon is no longer active.', 422);
            }
            if ($coupon->expires_at && $coupon->expires_at->isPast()) {
                return $this->respondWithError('Coupon code has expired.', 422);
            }
            if ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) {
                return $this->respondWithError('Coupon usage limit reached.', 422);
            }
            if ($subtotal < (float) $coupon->min_spend) {
                return $this->respondWithError(
                    "Minimum spend of $" . number_format((float) $coupon->min_spend, 2) . " required for this code.",
                    422
                );
            }
        }

        $discount = $coupon->calculateDiscount($subtotal);
        $total = max(0.0, $subtotal - $discount);

        return $this->respondWithSuccess([
            'coupon' => new CouponResource($coupon),
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'new_subtotal' => $total,
        ], 'Privé promotional code applied successfully.');
    }
}

