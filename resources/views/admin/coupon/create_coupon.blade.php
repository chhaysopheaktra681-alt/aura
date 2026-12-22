@extends('admin.layout.master')

@section('title', 'Generate Coupon')
@section('page_title', 'Create Privé Coupon')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Generate Coupon Code</h3>
            <p class="text-white-50 small mb-0">Configure discount value, usage limits, and expiration.</p>
        </div>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Coupons
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 p-md-5 rounded-3 bg-dark-card border border-dark-subtle">
                <form action="{{ route('admin.coupons.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Voucher Code (Uppercase)</label>
                            <input type="text" name="code" class="form-control font-monospace" placeholder="e.g. LUXE2026" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Benefit Type</label>
                            <select name="type" class="form-select">
                                <option>Percentage Discount (%)</option>
                                <option>Fixed Amount ($)</option>
                                <option>Complimentary Extrait Sample Set</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Discount Value (e.g. 15 or 25.00)</label>
                            <input type="text" name="value" class="form-control" placeholder="15" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Minimum Acquisition ($ USD)</label>
                            <input type="number" step="0.01" name="min_spend" class="form-control" placeholder="150.00" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Maximum Redemptions</label>
                            <input type="number" name="max_uses" class="form-control" placeholder="250" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Expiration Date</label>
                            <input type="date" name="expires_at" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold py-2 px-4">
                        <i class="bi bi-ticket-perforated-fill me-1"></i> Activate Coupon
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection

