@extends('admin.layout.master')

@section('title', 'Payment Infrastructure')
@section('page_title', 'Payment Gateways & Ledger')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Financial Gateways & Transactions</h3>
            <p class="text-white-50 small mb-0">Multi-currency merchant settlement, Stripe, PayPal, and wire logs.</p>
        </div>
    </div>

    <!-- Active Gateways Cards -->
    <div class="row g-4 mb-4">
        @foreach ($gateways as $gateway)
            <div class="col-md-6 col-xl-3">
                <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <i class="bi {{ $gateway['icon'] }} fs-2 text-gold"></i>
                            <span class="badge bg-success bg-opacity-25 text-success small">{{ $gateway['status'] }}</span>
                        </div>
                        <h6 class="font-serif text-white mb-1">{{ $gateway['name'] }}</h6>
                        <span class="text-white-50 small d-block mb-2">{{ $gateway['mode'] }}</span>
                        <div class="text-gold" style="font-size: 0.75rem;">Fee: {{ $gateway['fee'] }}</div>
                    </div>
                    <div class="mt-3 pt-3 border-top border-dark-subtle d-flex justify-content-between align-items-center">
                        <span class="text-white-50 small">{{ $gateway['currency'] }}</span>
                        <a href="#" class="btn btn-sm btn-link text-gold p-0">Configure</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Live Transactions Table -->
    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle">
        <h5 class="font-serif text-white mb-3">Settled Transaction Ledger</h5>

        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Associated Order</th>
                        <th>Settlement Amount</th>
                        <th>Payment Method</th>
                        <th>Settlement Status</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $txn)
                        <tr>
                            <td>
                                <span class="fw-bold font-monospace text-gold">{{ $txn['id'] }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.index') }}" class="text-white small text-decoration-none font-monospace">{{ $txn['order'] }}</a>
                            </td>
                            <td>
                                <span class="font-serif text-white fw-bold">${{ number_format($txn['amount'], 2) }}</span>
                            </td>
                            <td>
                                <span class="text-white-50 small">{{ $txn['method'] }}</span>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-25 text-success badge-status">{{ $txn['status'] }}</span>
                            </td>
                            <td>
                                <span class="text-white-50 small">{{ $txn['date'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-white-50">
                                <i class="bi bi-credit-card fs-2 d-block mb-2 text-gold"></i>
                                No settlement transactions recorded in the ledger yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

