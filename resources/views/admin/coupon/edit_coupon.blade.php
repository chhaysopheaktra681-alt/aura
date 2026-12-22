@extends('admin.layout.master')

@section('title', 'Edit Coupon: ' . $coupon['code'])
@section('page_title', 'Update Privé Coupon')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Edit Coupon: {{ $coupon['code'] }}</h3>
            <p class="text-white-50 small mb-0">Modify usage limits, active threshold, and expiry.</p>
        </div>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Coupons
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 p-md-5 rounded-3 bg-dark-card border border-dark-subtle">
                <form action="{{ route('admin.coupons.update', $coupon['id']) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Voucher Code</label>
                            <input type="text" name="code" class="form-control font-monospace" value="{{ $coupon['code'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Benefit Type</label>
                            <select name="type" class="form-select">
                                <option {{ $coupon['type'] === 'Percentage' ? 'selected' : '' }}>Percentage Discount (%)</option>
                                <option {{ $coupon['type'] === 'Fixed Amount' ? 'selected' : '' }}>Fixed Amount ($)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Discount Value</label>
                            <input type="text" name="value" class="form-control" value="{{ $coupon['value'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Minimum Spend ($ USD)</label>
                            <input type="number" step="0.01" name="min_spend" class="form-control" value="{{ $coupon['min_spend'] }}" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Maximum Redemptions</label>
                            <input type="number" name="max_uses" class="form-control" value="{{ $coupon['max_uses'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Expiration Date</label>
                            <input type="date" name="expires_at" class="form-control" value="{{ $coupon['expires_at'] }}" required>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gold py-2 px-4">
                            <i class="bi bi-check-circle-fill me-1"></i> Update Coupon
                        </button>
                        <a href="{{ route('admin.coupons.delete', $coupon['id']) }}" class="btn btn-outline-danger py-2 px-4">
                            Disable
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

