<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    /**
     * Display a listing of coupons directly from the database.
     */
    public function index(): View
    {
        $coupons = Coupon::latest()->get();

        return view('admin.coupon.coupon', compact('coupons'));
    }

    /**
     * Show the form for generating a new coupon.
     */
    public function create(): View
    {
        return view('admin.coupon.create_coupon');
    }

    /**
     * Store a newly created coupon in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'type' => ['required', 'string'],
            'value' => ['required', 'numeric', 'min:0.01'],
            'min_spend' => ['nullable', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'status' => ['nullable', 'string'],
        ]);

        Coupon::create([
            'code' => strtoupper(trim($validated['code'])),
            'type' => strtolower($validated['type']) === 'fixed amount' ? 'fixed' : 'percentage',
            'value' => $validated['value'],
            'min_spend' => $validated['min_spend'] ?? 0.00,
            'max_uses' => $validated['max_uses'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Privé promotional code created.');
    }

    /**
     * Show the form for editing the specified coupon.
     */
    public function edit(string $id): View
    {
        $coupon = Coupon::findOrFail($id);

        return view('admin.coupon.edit_coupon', compact('coupon'));
    }

    /**
     * Update the specified coupon in database.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $coupon = Coupon::findOrFail($id);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code,' . $coupon->id],
            'type' => ['required', 'string'],
            'value' => ['required', 'numeric', 'min:0.01'],
            'min_spend' => ['nullable', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'status' => ['nullable', 'string'],
        ]);

        $coupon->update([
            'code' => strtoupper(trim($validated['code'])),
            'type' => strtolower($validated['type']) === 'fixed amount' ? 'fixed' : 'percentage',
            'value' => $validated['value'],
            'min_spend' => $validated['min_spend'] ?? $coupon->min_spend,
            'max_uses' => $validated['max_uses'] ?? $coupon->max_uses,
            'expires_at' => $validated['expires_at'] ?? $coupon->expires_at,
            'status' => $validated['status'] ?? $coupon->status,
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Privé coupon parameters updated.');
    }

    /**
     * Show delete confirmation view.
     */
    public function delete(string $id): View
    {
        $coupon = Coupon::findOrFail($id);

        return view('admin.coupon.delete_coupon', compact('coupon'));
    }

    /**
     * Remove the specified coupon from database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon code archived.');
    }
}
