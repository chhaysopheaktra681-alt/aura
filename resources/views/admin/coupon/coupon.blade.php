@extends('admin.layout.master')

@section('title', 'Privé Coupons')
@section('page_title', 'Privé Coupons & Allocations')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Promotional Codes & Privileges</h3>
            <p class="text-white-50 small mb-0">VIP client discount allocations, seasonal vouchers, and usage thresholds.</p>
        </div>
        <div>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-gold d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Generate Coupon</span>
            </a>
        </div>
    </div>

    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle">
        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Benefit Value</th>
                        <th>Min Threshold</th>
                        <th>Redemptions</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($coupons as $coupon)
                        <tr>
                            <td>
                                <span class="badge bg-dark-surface border border-gold-subtle text-gold font-monospace fs-6 px-3 py-2">
                                    {{ $coupon['code'] }}
                                </span>
                            </td>
                            <td>
                                <span class="text-white-50 small">{{ $coupon['type'] }}</span>
                            </td>
                            <td>
                                <span class="font-serif text-white fw-bold">{{ $coupon['value'] }}</span>
                            </td>
                            <td>
                                <span class="text-white small">${{ number_format((float) ($coupon['min_spend'] ?? 0), 2) }}</span>
                            </td>
                            <td>
                                @php
                                    $max = (int) ($coupon['max_uses'] ?? 0);
                                    $used = (int) ($coupon['used_count'] ?? 0);
                                    $percent = $max > 0 ? min(100, round(($used / $max) * 100)) : 0;
                                @endphp
                                <span class="text-white small">{{ $used }} / {{ $max > 0 ? $max : '∞' }}</span>
                                <div class="progress mt-1" style="height: 4px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $percent }}%;"></div>
                                </div>
                            </td>
                            <td>
                                <span class="text-white-50 small">{{ $coupon['expires_at'] ?? 'No expiry' }}</span>
                            </td>
                            <td>
                                <span class="badge {{ ($coupon['status'] ?? 'Active') === 'Active' ? 'bg-success' : 'bg-secondary' }} bg-opacity-25 text-{{ ($coupon['status'] ?? 'Active') === 'Active' ? 'success' : 'secondary' }} badge-status">
                                    {{ $coupon['status'] ?? 'Active' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.coupons.edit', $coupon['id']) }}" class="btn btn-sm btn-link text-gold p-1" title="Edit Coupon">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="{{ route('admin.coupons.delete', $coupon['id']) }}" class="btn btn-sm btn-link text-danger p-1" title="Delete Coupon">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-white-50">
                                <i class="bi bi-ticket-perforated fs-3 d-block mb-2 text-gold"></i>
                                No promotional privileges or coupon vouchers registered yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

