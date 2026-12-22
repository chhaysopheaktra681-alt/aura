@extends('front.master')

@section('title', 'My Orders & Receipts | AURA Haute Parfumerie Paris')

@section('content')

    <!-- Header -->
    <section class="py-5 border-bottom border-dark-subtle" style="background: radial-gradient(circle at 50% 0%, rgba(197, 168, 128, 0.12) 0%, rgba(12, 13, 16, 0.98) 75%);">
        <div class="container text-center py-3">
            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.25em; font-size: 0.75rem;">Client Sanctuary</span>
            <h1 class="font-serif text-white display-5 fw-bold mb-0">My Acquisitions & Orders</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-3">
            @if (session('success'))
                <div class="alert alert-success bg-dark-card border border-success text-success alert-dismissible fade show mb-4 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($orders->isEmpty())
                <!-- Clean Empty State (When no orders placed) -->
                <div class="text-center py-5">
                    <div class="rounded-circle bg-dark-card border border-gold-subtle d-inline-flex align-items-center justify-content-center mb-4" style="width: 90px; height: 90px;">
                        <i class="bi bi-receipt-cutoff text-gold fs-1"></i>
                    </div>
                    <h3 class="font-serif text-white mb-2">No Acquisitions Recorded Yet</h3>
                    <p class="text-white-50 mx-auto mb-4" style="max-width: 460px;">
                        You have not placed any fragrance orders yet. When you acquire a formulation, your order receipt, status, and tracking updates will appear here.
                    </p>
                    <a href="{{ route('products.index') }}" class="btn btn-luxe-gold px-4 py-3">
                        <i class="bi bi-compass me-2"></i> Explore Fragrance Collection
                    </a>
                </div>
            @else
                <!-- Active Latest Order Highlighted as Official Receipt -->
                @if ($latestOrder)
                    <div class="card border border-gold-subtle shadow-lg rounded-3 mb-5 overflow-hidden" style="background: #12141a;">
                        <!-- Receipt Top Header -->
                        <div class="p-4 border-bottom border-dark-subtle d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="background: #181b23;">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="text-gold text-uppercase small fw-bold" style="letter-spacing: 0.15em;">Official Acquisition Receipt</span>
                                    <span class="badge border border-gold-subtle" style="background: rgba(197, 168, 128, 0.15); color: #e4d1b5;">AURA PARIS</span>
                                </div>
                                <h3 class="font-serif text-white mb-0">Order Reference #{{ $latestOrder->order_number }}</h3>
                                <div class="text-white-50 small mt-1">
                                    Placed on {{ $latestOrder->created_at?->format('F d, Y \a\t h:i A') }}
                                </div>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                @php
                                    $st = strtolower($latestOrder->order_status);
                                @endphp
                                @if ($st === 'pending')
                                    <span class="badge d-inline-flex align-items-center gap-1" style="background: rgba(245, 158, 11, 0.18); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.5); font-size: 0.85rem; padding: 8px 14px; font-weight: 600;">
                                        <i class="bi bi-clock-history"></i> Pending Admin Confirmation
                                    </span>
                                @elseif ($st === 'processing')
                                    <span class="badge d-inline-flex align-items-center gap-1" style="background: rgba(59, 130, 246, 0.18); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.5); font-size: 0.85rem; padding: 8px 14px; font-weight: 600;">
                                        <i class="bi bi-gear-fill"></i> Confirmed & Processing
                                    </span>
                                @elseif ($st === 'shipped')
                                    <span class="badge d-inline-flex align-items-center gap-1" style="background: rgba(168, 85, 247, 0.18); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.5); font-size: 0.85rem; padding: 8px 14px; font-weight: 600;">
                                        <i class="bi bi-airplane-fill"></i> Dispatched via DHL
                                    </span>
                                @elseif ($st === 'delivered')
                                    <span class="badge d-inline-flex align-items-center gap-1" style="background: rgba(34, 197, 94, 0.18); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.5); font-size: 0.85rem; padding: 8px 14px; font-weight: 600;">
                                        <i class="bi bi-check2-all"></i> Delivered to Client
                                    </span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2 small">{{ ucfirst($st) }}</span>
                                @endif

                                <button type="button" onclick="window.print()" class="btn btn-sm d-inline-flex align-items-center gap-1" style="background: rgba(197, 168, 128, 0.12); color: #e4d1b5; border: 1px solid #c5a880; font-weight: 600; padding: 8px 14px;" title="Print this receipt">
                                    <i class="bi bi-printer text-gold"></i>
                                    <span>Print Receipt</span>
                                </button>
                            </div>
                        </div>

                        <!-- Receipt Meta (Client, Shipping, Payment) -->
                        <div class="p-4 border-bottom border-dark-subtle" style="background: #141720;">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <span class="text-gold small text-uppercase fw-bold" style="letter-spacing: 0.1em;">Client Details</span>
                                    <div class="font-serif text-white fw-bold mt-1 fs-5">{{ $latestOrder->customer_name }}</div>
                                    <div class="text-white-50 small">{{ $latestOrder->customer_email }}</div>
                                    <div class="text-white-50 small">{{ $latestOrder->customer_phone }}</div>
                                </div>
                                <div class="col-md-4">
                                    <span class="text-gold small text-uppercase fw-bold" style="letter-spacing: 0.1em;">Shipping Address</span>
                                    <div class="text-white small mt-1" style="line-height: 1.5;">
                                        {{ $latestOrder->shipping_address }}
                                    </div>
                                    <div class="text-white-50 small">{{ $latestOrder->shipping_city }}, {{ $latestOrder->shipping_country }}</div>
                                </div>
                                <div class="col-md-4">
                                    <span class="text-gold small text-uppercase fw-bold" style="letter-spacing: 0.1em;">Payment Settlement</span>
                                    <div class="text-white fw-bold mt-1">
                                        <i class="bi bi-credit-card-2-front text-gold me-1"></i> {{ $latestOrder->payment_method }}
                                    </div>
                                    <div class="small mt-1">
                                        <span class="text-white-50">Status:</span>
                                        @if ($latestOrder->isPaid())
                                            <span class="text-success fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Settled / Paid</span>
                                        @else
                                            <span class="text-warning fw-bold"><i class="bi bi-clock-history me-1"></i> Pay on Handover</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Line Items Table (Crystal clear dark contrast) -->
                        <div class="p-4" style="background: #12141a;">
                            <h5 class="font-serif text-white mb-3">Fragrance Compositions in this Acquisition</h5>
                            <div class="table-responsive rounded border border-dark-subtle" style="background: #141720;">
                                <table class="table mb-0" style="background-color: transparent !important; color: #ffffff !important;">
                                    <thead style="background-color: #0e1015; border-bottom: 2px solid rgba(197, 168, 128, 0.3);">
                                        <tr>
                                            <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Flacon Creation</th>
                                            <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Size</th>
                                            <th class="text-center" style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Qty</th>
                                            <th class="text-end" style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Unit Price</th>
                                            <th class="text-end" style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Line Total</th>
                                        </tr>
                                    </thead>
                                    <tbody style="background-color: #141720 !important;">
                                        @foreach ($latestOrder->items as $item)
                                            <tr style="background-color: #141720 !important; border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                                                <td style="background-color: transparent !important; color: #ffffff !important; padding: 16px;">
                                                    <div class="d-flex align-items-center gap-3">
                                                        @if ($item->product && $item->product->image_url)
                                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="rounded" style="width: 52px; height: 62px; object-fit: cover; border: 1px solid rgba(197, 168, 128, 0.3);">
                                                        @else
                                                            <div class="rounded d-flex align-items-center justify-content-center" style="width: 52px; height: 62px; background: #1c1f2a; border: 1px solid rgba(197, 168, 128, 0.3);">
                                                                <i class="bi bi-droplet-half text-gold fs-4"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <h6 class="font-serif fw-bold mb-1" style="color: #ffffff !important; font-size: 1.05rem;">{{ $item->product_name }}</h6>
                                                            <span style="color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.05em;">SKU: {{ $item->product_sku ?? 'AURA-PARFUM' }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="background-color: transparent !important; padding: 16px; vertical-align: middle;">
                                                    <span class="badge" style="background: rgba(197, 168, 128, 0.15); color: #e4d1b5; border: 1px solid rgba(197, 168, 128, 0.3); font-size: 0.8rem; padding: 6px 12px;">{{ $item->size }}</span>
                                                </td>
                                                <td class="text-center" style="background-color: transparent !important; padding: 16px; vertical-align: middle;">
                                                    <span class="fw-bold fs-6" style="color: #ffffff !important;">{{ $item->quantity }}</span>
                                                </td>
                                                <td class="text-end" style="background-color: transparent !important; padding: 16px; vertical-align: middle;">
                                                    <span class="fw-medium" style="color: #d1d5db !important; font-size: 0.95rem;">${{ number_format((float)$item->price, 2) }}</span>
                                                </td>
                                                <td class="text-end" style="background-color: transparent !important; padding: 16px; vertical-align: middle;">
                                                    <span class="font-serif fw-bold fs-5" style="color: #e4d1b5 !important;">${{ number_format((float)$item->total, 2) }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Financial Summary -->
                            <div class="row justify-content-end mt-4">
                                <div class="col-md-5">
                                    <div class="p-3 rounded border border-dark-subtle" style="background: #181b23;">
                                        <div class="d-flex justify-content-between text-white-50 small mb-2">
                                            <span>Subtotal</span>
                                            <span class="text-white font-serif fw-bold">${{ number_format((float)$latestOrder->subtotal, 2) }}</span>
                                        </div>
                                        @if ((float)$latestOrder->discount_amount > 0)
                                            <div class="d-flex justify-content-between small mb-2 text-gold">
                                                <span>Coupon Discount @if($latestOrder->coupon) ({{ $latestOrder->coupon->code }}) @endif</span>
                                                <span class="fw-bold">-${{ number_format((float)$latestOrder->discount_amount, 2) }}</span>
                                            </div>
                                        @endif
                                        <div class="d-flex justify-content-between text-white-50 small mb-2">
                                            <span>DHL Express Global Shipping</span>
                                            <span class="text-gold fw-bold">{{ (float)$latestOrder->shipping_cost == 0 ? 'COMPLIMENTARY' : '$' . number_format((float)$latestOrder->shipping_cost, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-white-50 small mb-3">
                                            <span>Packaging</span>
                                            <span class="text-gold fw-bold">Complimentary Luxury Noir Box</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-baseline pt-2 border-top border-dark-subtle">
                                            <span class="text-white fw-bold fs-6">Total Paid / Due</span>
                                            <span class="fs-4 font-serif fw-bold" style="color: #e4d1b5 !important;">${{ number_format((float)$latestOrder->total_amount, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Receipt Footer Note -->
                        <div class="p-3 border-top border-dark-subtle text-center text-white-50 small" style="background: #181b23;">
                            <i class="bi bi-shield-lock-fill text-gold me-1"></i>
                            An electronic confirmation and tracking code have been dispatched to <strong>{{ $latestOrder->customer_email }}</strong>. Our atelier admin is reviewing the manifest.
                        </div>
                    </div>
                @endif

                <!-- Previous Orders History (if multiple orders) -->
                @if ($orders->count() > 1)
                    <div class="p-4 rounded-3 border border-dark-subtle" style="background: #12141a;">
                        <h5 class="font-serif text-white mb-3">Prior Acquisition History</h5>
                        <div class="table-responsive rounded border border-dark-subtle" style="background: #141720;">
                            <table class="table mb-0" style="background-color: transparent !important; color: #ffffff !important;">
                                <thead style="background-color: #0e1015; border-bottom: 2px solid rgba(197, 168, 128, 0.3);">
                                    <tr>
                                        <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 12px 14px;">Order Reference</th>
                                        <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 12px 14px;">Date</th>
                                        <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 12px 14px;">Items</th>
                                        <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 12px 14px;">Total</th>
                                        <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 12px 14px;">Payment</th>
                                        <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 12px 14px;">Status</th>
                                        <th class="text-end" style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 12px 14px;">Receipt</th>
                                    </tr>
                                </thead>
                                <tbody style="background-color: #141720 !important;">
                                    @foreach ($orders as $order)
                                        <tr style="background-color: #141720 !important; border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                                            <td style="background-color: transparent !important; padding: 14px;">
                                                <span class="text-gold fw-bold font-monospace">#{{ $order->order_number }}</span>
                                            </td>
                                            <td style="background-color: transparent !important; color: #d1d5db !important; font-size: 0.85rem; padding: 14px;">{{ $order->created_at?->format('Y-m-d') }}</td>
                                            <td style="background-color: transparent !important; color: #ffffff !important; font-size: 0.88rem; padding: 14px;">
                                                {{ $order->items->pluck('product_name')->implode(', ') }}
                                            </td>
                                            <td style="background-color: transparent !important; color: #e4d1b5 !important; font-weight: 700; padding: 14px;">${{ number_format((float)$order->total_amount, 2) }}</td>
                                            <td style="background-color: transparent !important; color: #d1d5db !important; font-size: 0.85rem; padding: 14px;">{{ $order->payment_method }}</td>
                                            <td style="background-color: transparent !important; padding: 14px;">
                                                <span class="badge" style="background: rgba(197, 168, 128, 0.15); color: #e4d1b5; border: 1px solid rgba(197, 168, 128, 0.3);">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td class="text-end" style="background-color: transparent !important; padding: 14px;">
                                                <a href="{{ route('orders.receipt', $order->order_number) }}" class="btn btn-sm btn-outline-gold py-1 px-2">
                                                    <i class="bi bi-file-earmark-text me-1"></i> View Receipt
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </section>

@endsection
