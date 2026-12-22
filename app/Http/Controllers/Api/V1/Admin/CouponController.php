<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\CouponResource;
use App\Models\Coupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CouponController extends ApiController
{
    /**
     * Display listing of coupons.
     */
    public function index(): JsonResponse
    {
        $coupons = Coupon::latest()->get();

        return $this->respondWithSuccess(CouponResource::collection($coupons));
    }

    /**
     * Create a promotional coupon code.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'type' => ['required', 'string', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:0.01'],
            'min_spend' => ['nullable', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'status' => ['sometimes', 'string', 'in:active,disabled,expired'],
        ]);

        $coupon = Coupon::create([
            'code' => strtoupper($validated['code']),
            'type' => $validated['type'],
            'value' => $validated['value'],
            'min_spend' => $validated['min_spend'] ?? 0.00,
            'max_uses' => $validated['max_uses'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        return $this->respondCreated(new CouponResource($coupon), 'Coupon code generated successfully.');
    }

    /**
     * Update coupon.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $coupon = Coupon::find($id);
        if (!$coupon) {
            return $this->respondNotFound('Coupon code not found.');
        }

        $validated = $request->validate([
            'code' => ['sometimes', 'string', 'max:50', 'unique:coupons,code,' . $coupon->id],
            'type' => ['sometimes', 'string', 'in:percentage,fixed'],
            'value' => ['sometimes', 'numeric', 'min:0.01'],
            'min_spend' => ['nullable', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'status' => ['sometimes', 'string', 'in:active,disabled,expired'],
        ]);

        if (!empty($validated['code'])) {
            $validated['code'] = strtoupper($validated['code']);
        }

        $coupon->update($validated);

        return $this->respondWithSuccess(new CouponResource($coupon), 'Coupon updated.');
    }

    /**
     * Delete coupon.
     */
    public function destroy(int $id): JsonResponse
    {
        $coupon = Coupon::find($id);
        if (!$coupon) {
            return $this->respondNotFound('Coupon code not found.');
        }

        $coupon->delete();

        return $this->respondWithSuccess(null, 'Coupon code deleted.');
    }
}

