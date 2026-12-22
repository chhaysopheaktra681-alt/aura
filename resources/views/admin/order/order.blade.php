@extends('admin.layout.master')

@section('title', 'Client Orders')
@section('page_title', 'Acquisitions & Dispatch Log')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Client Acquisitions (Orders)</h3>
            <p class="text-white-50 small mb-0">Track DHL Express dispatches, packaging status, and client deliveries.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-gold btn-sm"><i class="bi bi-download me-1"></i> Export Manifest</button>
        </div>
    </div>

    @if (($pendingCount ?? 0) > 0)
        <!-- Pending Orders Notification Banner -->
        <div class="alert alert-warning bg-dark-card border border-warning text-warning d-flex align-items-center justify-content-between p-3 mb-4 rounded-3 shadow-sm" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-bell-fill fs-5"></i>
                <span><strong>{{ $pendingCount }} New Acquisition Order(s) Awaiting Confirmation</strong> &mdash; Select a status or click <strong>Confirm</strong> to approve dispatch.</span>
            </div>
            <span class="badge bg-warning text-dark fw-bold px-2 py-1">Action Required</span>
        </div>
    @endif

    <!-- Orders Filter Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded bg-dark-card border border-dark-subtle d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-white-50 small">Total Orders</span>
                    <h4 class="font-serif text-white mb-0">{{ count($orders) }}</h4>
                </div>
                <i class="bi bi-box2 fs-3 text-gold"></i>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded bg-dark-card border border-dark-subtle d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-white-50 small">Pending</span>
                    <h4 class="font-serif text-warning mb-0">{{ $pendingCount ?? 0 }}</h4>
                </div>
                <i class="bi bi-clock-history fs-3 text-warning"></i>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded bg-dark-card border border-dark-subtle d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-white-50 small">Shipped / Transit</span>
                    <h4 class="font-serif text-info mb-0">{{ $shippedCount ?? 0 }}</h4>
                </div>
                <i class="bi bi-truck fs-3 text-info"></i>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded bg-dark-card border border-dark-subtle d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-white-50 small">Delivered</span>
                    <h4 class="font-serif text-success mb-0">{{ $deliveredCount ?? 0 }}</h4>
                </div>
                <i class="bi bi-check-circle fs-3 text-success"></i>
            </div>
        </div>
    </div>

    <!-- Orders Table (Compact, responsive, zero-scroll status selector) -->
    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle shadow-sm">
        <div class="table-responsive">
            <table class="table table-dark-custom align-middle">
                <thead>
                    <tr>
                        <th style="min-width: 140px;">Order Reference</th>
                        <th style="min-width: 190px;">Client & Contact</th>
                        <th style="min-width: 190px;">Fragrance Compositions</th>
                        <th style="min-width: 150px;">Amount & Payment</th>
                        <th style="min-width: 200px;">Delivery Destination</th>
                        <th style="min-width: 220px;">Manage Status (1-Click)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $st = strtolower($order['status']);
                        @endphp
                        <tr>
                            <!-- 1. Order ID & Date -->
                            <td>
                                <span class="fw-bold font-monospace text-gold fs-6">#{{ $order['id'] }}</span>
                                <div class="text-white-50 mt-1" style="font-size: 0.75rem;">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $order['created_at'] }}
                                </div>
                            </td>

                            <!-- 2. Client Details -->
                            <td>
                                <div class="font-serif text-white fw-bold">{{ $order['customer_name'] }}</div>
                                <div class="text-white-50 small text-truncate" style="max-width: 180px;">{{ $order['customer_email'] }}</div>
                                @if (!empty($order['customer_phone']))
                                    <div class="text-gold mt-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-telephone-fill me-1"></i>{{ $order['customer_phone'] }}
                                    </div>
                                @endif
                            </td>

                            <!-- 3. Fragrance Compositions -->
                            <td>
                                <span class="text-white small fw-semibold d-block text-truncate" style="max-width: 220px;" title="{{ $order['perfume'] }}">
                                    {{ $order['perfume'] }}
                                </span>
                                <span class="badge border border-dark-subtle text-white-50 mt-1" style="background: rgba(255,255,255,0.05); font-size: 0.7rem;">
                                    {{ $order['quantity'] }} item(s) &bull; Noir Presentation Box
                                </span>
                            </td>

                            <!-- 4. Amount & Payment -->
                            <td>
                                <div class="font-serif text-gold fw-bold fs-5">${{ number_format($order['total'], 2) }}</div>
                                @if (($order['discount'] ?? 0) > 0)
                                    <div class="mt-1">
                                        <span class="badge bg-gold text-dark" style="font-size: 0.68rem;">
                                            <i class="bi bi-tag-fill me-1"></i>{{ $order['coupon_code'] ?? 'COUPON' }} (-${{ number_format($order['discount'], 2) }})
                                        </span>
                                    </div>
                                @endif
                                <div class="text-white-50 small mt-1">
                                    <i class="bi bi-credit-card-2-front text-gold me-1"></i>{{ $order['payment_method'] }}
                                </div>
                            </td>

                            <!-- 5. Shipping Destination -->
                            <td>
                                <div class="text-white-50 small" style="line-height: 1.4; max-width: 220px;">
                                    <i class="bi bi-geo-alt-fill text-gold me-1"></i>{{ $order['shipping_address'] }}
                                </div>
                            </td>

                            <!-- 6. Manage Status (Easy 1-Click Selection, No Horizontal Scroll) -->
                            <td>
                                <form action="{{ route('admin.orders.status', $order['id']) }}" method="POST" class="d-flex flex-wrap align-items-center gap-2">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 140px; font-weight: 600; font-size: 0.8rem; background-color: var(--lux-surface); border-color: rgba(197, 168, 128, 0.4); cursor: pointer;">
                                        <option value="pending" {{ $st === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                        <option value="processing" {{ $st === 'processing' ? 'selected' : '' }}>⚙️ Processing</option>
                                        <option value="shipped" {{ $st === 'shipped' ? 'selected' : '' }}>✈️ Shipped (DHL)</option>
                                        <option value="delivered" {{ $st === 'delivered' ? 'selected' : '' }}>✅ Delivered</option>
                                        <option value="cancelled" {{ $st === 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                                    </select>

                                    @if ($st === 'pending')
                                        <button type="submit" name="status" value="Processing" class="btn btn-sm btn-gold py-1 px-2 text-nowrap d-inline-flex align-items-center gap-1 shadow-sm" title="Quick Confirm Order">
                                            <i class="bi bi-check2-circle"></i>
                                            <span>Confirm</span>
                                        </button>
                                    @endif
                                </form>

                                <!-- Visual Status Pill -->
                                <div class="mt-2">
                                    @if ($st === 'pending')
                                        <span class="badge" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.4); font-size: 0.72rem; padding: 4px 8px;">
                                            <i class="bi bi-hourglass-split me-1"></i> Awaiting Confirmation
                                        </span>
                                    @elseif ($st === 'processing')
                                        <span class="badge" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.4); font-size: 0.72rem; padding: 4px 8px;">
                                            <i class="bi bi-gear-fill me-1"></i> Confirmed & Processing
                                        </span>
                                    @elseif ($st === 'shipped')
                                        <span class="badge" style="background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.4); font-size: 0.72rem; padding: 4px 8px;">
                                            <i class="bi bi-airplane-fill me-1"></i> Dispatched via DHL
                                        </span>
                                    @elseif ($st === 'delivered')
                                        <span class="badge" style="background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.4); font-size: 0.72rem; padding: 4px 8px;">
                                            <i class="bi bi-check2-all me-1"></i> Delivered
                                        </span>
                                    @elseif ($st === 'cancelled')
                                        <span class="badge" style="background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.4); font-size: 0.72rem; padding: 4px 8px;">
                                            <i class="bi bi-x-circle me-1"></i> Cancelled
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-white-50">
                                <i class="bi bi-box2 fs-2 d-block mb-2 text-gold"></i>
                                No customer orders or acquisitions recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
