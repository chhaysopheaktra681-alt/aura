@extends('front.master')

@section('title', 'Order Receipt #' . $order->order_number . ' | AURA Paris')

@section('content')

    <section class="py-5">
        <div class="container py-3">
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <a href="{{ route('orders.my') }}" class="btn btn-sm btn-outline-gold">
                    <i class="bi bi-arrow-left me-1"></i> Back to My Orders
                </a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-luxe-gold">
                    <i class="bi bi-printer me-1"></i> Print Receipt
                </button>
            </div>

            <div class="card border border-gold-subtle shadow-lg rounded-3 overflow-hidden" style="background: #12141a;">
                <div class="p-4 border-bottom border-dark-subtle d-flex justify-content-between align-items-center" style="background: #181b23;">
                    <div>
                        <span class="text-gold text-uppercase small fw-bold" style="letter-spacing: 0.15em;">AURA HAUTE PARFUMERIE PARIS</span>
                        <h3 class="font-serif text-white mb-0 mt-1">Acquisition Receipt #{{ $order->order_number }}</h3>
                        <div class="text-white-50 small mt-1">Date: {{ $order->created_at?->format('F d, Y \a\t h:i A') }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge border border-gold-subtle px-3 py-2" style="background: rgba(197, 168, 128, 0.15); color: #e4d1b5;">
                            Status: {{ ucfirst($order->order_status) }}
                        </span>
                    </div>
                </div>

                <div class="p-4 border-bottom border-dark-subtle" style="background: #141720;">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <span class="text-gold small text-uppercase fw-bold" style="letter-spacing: 0.1em;">Client</span>
                            <div class="font-serif text-white fw-bold mt-1 fs-5">{{ $order->customer_name }}</div>
                            <div class="text-white-50 small">{{ $order->customer_email }}</div>
                            <div class="text-white-50 small">{{ $order->customer_phone }}</div>
                        </div>
                        <div class="col-md-4">
                            <span class="text-gold small text-uppercase fw-bold" style="letter-spacing: 0.1em;">Delivery Destination</span>
                            <div class="text-white small mt-1" style="line-height: 1.5;">{{ $order->shipping_address }}</div>
                            <div class="text-white-50 small">{{ $order->shipping_city }}, {{ $order->shipping_country }}</div>
                        </div>
                        <div class="col-md-4">
                            <span class="text-gold small text-uppercase fw-bold" style="letter-spacing: 0.1em;">Payment Settlement</span>
                            <div class="text-white fw-bold mt-1">{{ $order->payment_method }}</div>
                            <div class="text-white-50 small">Payment Status: {{ ucfirst($order->payment_status) }}</div>
                        </div>
                    </div>
                </div>

                <div class="p-4" style="background: #12141a;">
                    <div class="table-responsive rounded border border-dark-subtle" style="background: #141720;">
                        <table class="table mb-0" style="background-color: transparent !important; color: #ffffff !important;">
                            <thead style="background-color: #0e1015; border-bottom: 2px solid rgba(197, 168, 128, 0.3);">
                                <tr>
                                    <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Item</th>
                                    <th style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Size</th>
                                    <th class="text-center" style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Qty</th>
                                    <th class="text-end" style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Unit Price</th>
                                    <th class="text-end" style="background-color: transparent !important; color: #c5a880 !important; font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 16px; border: none;">Total</th>
                                </tr>
                            </thead>
                            <tbody style="background-color: #141720 !important;">
                                @foreach ($order->items as $item)
                                    <tr style="background-color: #141720 !important; border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                                        <td style="background-color: transparent !important; color: #ffffff !important; padding: 16px;">
                                            <span class="font-serif fw-bold d-block" style="color: #ffffff !important; font-size: 1.05rem;">{{ $item->product_name }}</span>
                                            <span style="color: #c5a880 !important; font-size: 0.75rem;">SKU: {{ $item->product_sku ?? 'AURA-PARFUM' }}</span>
                                        </td>
                                        <td style="background-color: transparent !important; padding: 16px; vertical-align: middle;">
                                            <span class="badge" style="background: rgba(197, 168, 128, 0.15); color: #e4d1b5; border: 1px solid rgba(197, 168, 128, 0.3); font-size: 0.8rem; padding: 6px 12px;">{{ $item->size }}</span>
                                        </td>
                                        <td class="text-center" style="background-color: transparent !important; padding: 16px; vertical-align: middle;">
                                            <span class="fw-bold" style="color: #ffffff !important;">{{ $item->quantity }}</span>
                                        </td>
                                        <td class="text-end" style="background-color: transparent !important; padding: 16px; vertical-align: middle;">
                                            <span style="color: #d1d5db !important;">${{ number_format((float)$item->price, 2) }}</span>
                                        </td>
                                        <td class="text-end" style="background-color: transparent !important; padding: 16px; vertical-align: middle;">
                                            <span class="font-serif fw-bold" style="color: #e4d1b5 !important; font-size: 1.05rem;">${{ number_format((float)$item->total, 2) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end mt-4">
                        <div class="col-md-4">
                            <div class="p-3 rounded border border-dark-subtle" style="background: #181b23;">
                                <div class="d-flex justify-content-between text-white-50 small mb-2">
                                    <span>Subtotal</span>
                                    <span class="text-white font-serif fw-bold">${{ number_format((float)$order->subtotal, 2) }}</span>
                                </div>
                                @if ((float)$order->discount_amount > 0)
                                    <div class="d-flex justify-content-between small mb-2 text-gold">
                                        <span>Coupon Discount @if($order->coupon) ({{ $order->coupon->code }}) @endif</span>
                                        <span class="fw-bold">-${{ number_format((float)$order->discount_amount, 2) }}</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between text-white-50 small mb-2">
                                    <span>Shipping</span>
                                    <span class="text-gold fw-bold">{{ (float)$order->shipping_cost == 0 ? 'FREE' : '$' . number_format((float)$order->shipping_cost, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-baseline pt-2 border-top border-dark-subtle">
                                    <span class="text-white fw-bold">Total</span>
                                    <span class="fs-4 font-serif fw-bold" style="color: #e4d1b5 !important;">${{ number_format((float)$order->total_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
