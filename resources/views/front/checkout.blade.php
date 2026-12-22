@extends('front.master')

@section('title', 'Secure Checkout | AURA Haute Parfumerie Paris')

@section('content')

@php
    $calculatedSubtotal = $subtotal ?? 0;
    if ($calculatedSubtotal == 0) {
        foreach ($cartItems as $item) {
            $calculatedSubtotal += (float)$item['price'] * (int)$item['quantity'];
        }
    }
    $discount = $discount ?? 0.00;
    $shipping = $shipping ?? (($calculatedSubtotal >= 150 || $calculatedSubtotal == 0) ? 0.00 : 25.00);
    $total = $total ?? max(0.00, $calculatedSubtotal - $discount + $shipping);

    $authName = Auth::user()?->name ?? '';
    $nameParts = $authName ? explode(' ', $authName, 2) : ['', ''];
    $authFirst = $nameParts[0] ?? '';
    $authLast = $nameParts[1] ?? '';
@endphp

    <!-- Checkout Header -->
    <section class="py-4 border-bottom border-dark-subtle" style="background-color: #0c0d10;">
        <div class="container text-center">
            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.72rem;">Encrypted SSL Transaction</span>
            <h1 class="font-serif text-white display-6 mb-0">Haute Parfumerie Checkout</h1>
        </div>
    </section>

    <!-- Checkout Main Content -->
    <section class="py-5">
        <div class="container py-3">
            @if ($errors->any())
                <div class="alert alert-danger bg-danger bg-opacity-25 border-danger text-white small mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success bg-success bg-opacity-25 border-success text-white small mb-4 d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger bg-danger bg-opacity-25 border-danger text-white small mb-4 d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> {{ session('error') }}
                </div>
            @endif

            @if (empty($cartItems))
                <div class="alert alert-warning bg-dark-card border border-warning text-warning mb-4 d-flex align-items-center justify-content-between p-3 rounded">
                    <div>
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <span>Your fragrance bag is empty. Please select a fragrance from our catalog before placing an order.</span>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-gold">Explore Fragrances</a>
                </div>
            @endif

            <div class="row g-5">
                <!-- Left: Form Steps -->
                <div class="col-lg-8">
                    <form action="{{ route('checkout.post') }}" method="POST" id="checkoutForm">
                        @csrf

                        <!-- Step 1: Contact Details -->
                        <div class="p-4 rounded-3 bg-dark-surface border border-dark-subtle mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="font-serif text-white mb-0">1. Client Contact Details</h5>
                                <span class="badge bg-gold bg-opacity-10 text-gold border border-gold-subtle small"><i class="bi bi-person-check-fill me-1"></i> Verified Client: {{ Auth::user()->name }}</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small">First Name <span class="text-gold">*</span></label>
                                    <input type="text" name="first_name" class="form-control bg-dark-card border-dark-subtle text-white" placeholder="Enter first name" value="{{ old('first_name', $authFirst) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small">Last Name <span class="text-gold">*</span></label>
                                    <input type="text" name="last_name" class="form-control bg-dark-card border-dark-subtle text-white" placeholder="Enter last name" value="{{ old('last_name', $authLast) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small">Email Address for Dispatch & Tracking <span class="text-gold">*</span></label>
                                    <input type="email" name="email" class="form-control bg-dark-card border-dark-subtle text-white" placeholder="name@example.com" value="{{ old('email', Auth::user()?->email ?? '') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small">Mobile Phone (for Courier Dispatch) <span class="text-gold">*</span></label>
                                    <input type="tel" name="phone" class="form-control bg-dark-card border-dark-subtle text-white" placeholder="e.g. +855 12 345 678" value="{{ old('phone', Auth::user()?->phone ?? '') }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Delivery Address (No default mock address) -->
                        <div class="p-4 rounded-3 bg-dark-surface border border-dark-subtle mb-4">
                            <h5 class="font-serif text-white mb-4">2. Delivery Address</h5>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label text-white-50 small">Street Address <span class="text-gold">*</span></label>
                                    <input type="text" name="address" class="form-control bg-dark-card border-dark-subtle text-white" placeholder="Apartment, suite, unit, or house address..." value="{{ old('address') }}" required>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label text-white-50 small">City / Province <span class="text-gold">*</span></label>
                                    <input type="text" name="city" class="form-control bg-dark-card border-dark-subtle text-white" placeholder="City or Province" value="{{ old('city') }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-white-50 small">Postal / ZIP Code <span class="text-gold">*</span></label>
                                    <input type="text" name="postal_code" class="form-control bg-dark-card border-dark-subtle text-white" placeholder="Postal code" value="{{ old('postal_code') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-white-50 small">Country / Region <span class="text-gold">*</span></label>
                                    <select name="country" class="form-select bg-dark-card border-dark-subtle text-white">
                                        <option value="Cambodia" {{ old('country') == 'Cambodia' ? 'selected' : '' }}>Cambodia</option>
                                        <option value="France" {{ old('country') == 'France' ? 'selected' : '' }}>France</option>
                                        <option value="United States" {{ old('country') == 'United States' ? 'selected' : '' }}>United States</option>
                                        <option value="United Kingdom" {{ old('country') == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                        <option value="Singapore" {{ old('country') == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                                        <option value="United Arab Emirates" {{ old('country') == 'United Arab Emirates' ? 'selected' : '' }}>United Arab Emirates</option>
                                        <option value="Switzerland" {{ old('country') == 'Switzerland' ? 'selected' : '' }}>Switzerland</option>
                                        <option value="Thailand" {{ old('country') == 'Thailand' ? 'selected' : '' }}>Thailand</option>
                                    </select>
                                </div>
                                <div class="col-12 mt-3">
                                    <label class="form-label text-white-50 small">Optional Delivery Instructions / Gift Note</label>
                                    <textarea name="gift_note" rows="2" class="form-control bg-dark-card border-dark-subtle text-white" placeholder="Special delivery notes or intimate message for the presentation box...">{{ old('gift_note') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Payment Method (Cash on delivery, QR scan, and Card) -->
                        <div class="p-4 rounded-3 bg-dark-surface border border-dark-subtle mb-4">
                            <h5 class="font-serif text-white mb-2">3. Payment Selection</h5>
                            <p class="text-white-50 small mb-4">Choose your preferred settlement method for this acquisition:</p>

                            <div class="d-flex flex-column gap-3 mb-4">
                                <!-- Option 1: Cash on Delivery -->
                                <div class="payment-method-box p-3 rounded border {{ old('payment_method', 'cash_on_delivery') === 'cash_on_delivery' ? 'border-gold-subtle bg-dark-card' : 'border-dark-subtle bg-dark-surface' }}" id="methodBoxCod">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input payment-radio" type="radio" name="payment_method" value="cash_on_delivery" id="payCod" {{ old('payment_method', 'cash_on_delivery') === 'cash_on_delivery' ? 'checked' : '' }} onchange="switchPaymentTab('cod')">
                                            <label class="form-check-label text-white fw-semibold small cursor-pointer" for="payCod">
                                                <i class="bi bi-cash-stack text-gold me-2"></i> Cash on Delivery (COD)
                                            </label>
                                        </div>
                                        <span class="badge bg-gold bg-opacity-10 text-gold border border-gold-subtle small">Pay at Doorstep</span>
                                    </div>
                                    <div class="payment-details-pane mt-3 pt-3 border-top border-dark-subtle {{ old('payment_method', 'cash_on_delivery') === 'cash_on_delivery' ? '' : 'd-none' }}" id="paneCod">
                                        <p class="text-white-50 small mb-0">
                                            <i class="bi bi-info-circle text-gold me-1"></i> You can pay with cash directly to the courier upon delivery of your luxury flacon. Please prepare exact cash of <strong>${{ number_format($total, 2) }}</strong>.
                                        </p>
                                    </div>
                                </div>

                                <!-- Option 2: QR Code Scan -->
                                <div class="payment-method-box p-3 rounded border {{ old('payment_method') === 'qr_scan' ? 'border-gold-subtle bg-dark-card' : 'border-dark-subtle bg-dark-surface' }}" id="methodBoxQr">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input payment-radio" type="radio" name="payment_method" value="qr_scan" id="payQr" {{ old('payment_method') === 'qr_scan' ? 'checked' : '' }} onchange="switchPaymentTab('qr')">
                                            <label class="form-check-label text-white fw-semibold small cursor-pointer" for="payQr">
                                                <i class="bi bi-qr-code-scan text-gold me-2"></i> Scan QR Code (KHQR / Instant Banking)
                                            </label>
                                        </div>
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 small">Instant Scan</span>
                                    </div>
                                    <div class="payment-details-pane mt-3 pt-3 border-top border-dark-subtle {{ old('payment_method') === 'qr_scan' ? '' : 'd-none' }}" id="paneQr">
                                        <div class="d-flex flex-column flex-sm-row align-items-center gap-3 bg-dark-surface p-3 rounded border border-dark-subtle">
                                            <div class="p-2 bg-white rounded text-center">
                                                <!-- High-res QR visual for instant scan -->
                                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=KHQR_AURA_PARIS_AMOUNT_{{ number_format($total, 2, '', '') }}USD" alt="KHQR Scan Code" style="width: 130px; height: 130px; display: block;">
                                            </div>
                                            <div class="text-start">
                                                <div class="text-gold fw-bold font-serif mb-1">AURA PARIS ATELIER KHQR</div>
                                                <div class="text-white-50 small mb-2">Scan with ABA Mobile, Bakong, Wing, ACLEDA, or any KHQR banking app.</div>
                                                <div class="d-flex align-items-baseline gap-2">
                                                    <span class="text-white-50 small">Amount to Scan:</span>
                                                    <span class="text-gold fw-bold font-serif fs-5">${{ number_format($total, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Option 3: Credit / Debit Card -->
                                <div class="payment-method-box p-3 rounded border {{ old('payment_method') === 'card' ? 'border-gold-subtle bg-dark-card' : 'border-dark-subtle bg-dark-surface' }}" id="methodBoxCard">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input payment-radio" type="radio" name="payment_method" value="card" id="payCard" {{ old('payment_method') === 'card' ? 'checked' : '' }} onchange="switchPaymentTab('card')">
                                            <label class="form-check-label text-white fw-semibold small cursor-pointer" for="payCard">
                                                <i class="bi bi-credit-card-2-front text-gold me-2"></i> Credit or Debit Card
                                            </label>
                                        </div>
                                        <div class="text-white-50 d-flex gap-2">
                                            <i class="bi bi-shield-check text-gold" title="256-Bit SSL Secured"></i>
                                            <i class="bi bi-credit-card text-gold"></i>
                                        </div>
                                    </div>
                                    <div class="payment-details-pane mt-3 pt-3 border-top border-dark-subtle {{ old('payment_method') === 'card' ? '' : 'd-none' }}" id="paneCard">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label text-white-50 small mb-1">Card Number</label>
                                                <input type="text" name="card_number" class="form-control form-control-sm bg-dark-surface border-dark-subtle text-white" placeholder="4000 1234 5678 9010" maxlength="19">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-white-50 small mb-1">Expiration (MM/YY)</label>
                                                <input type="text" name="card_exp" class="form-control form-control-sm bg-dark-surface border-dark-subtle text-white" placeholder="MM/YY" maxlength="5">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-white-50 small mb-1">Security Code (CVV)</label>
                                                <input type="password" name="card_cvv" class="form-control form-control-sm bg-dark-surface border-dark-subtle text-white" placeholder="CVV" maxlength="4">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-luxe-gold py-3 w-100 fs-6" {{ empty($cartItems) ? 'disabled' : '' }}>
                                <i class="bi bi-shield-check me-2"></i> Place Order (${{ number_format($total, 2) }})
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right: Order Manifest -->
                <div class="col-lg-4">
                    <div class="p-4 rounded-3 bg-dark-surface border border-dark-subtle sticky-top" style="top: 100px;">
                        <h5 class="font-serif text-white pb-3 mb-3 border-bottom border-dark-subtle">Order Manifest</h5>

                        @forelse ($cartItems as $item)
                            @php
                                $prodObj = $item['product'];
                                $pName = is_array($prodObj) ? ($prodObj['name'] ?? 'Haute Fragrance') : ($prodObj->name ?? 'Haute Fragrance');
                                $pImg = is_array($prodObj) ? ($prodObj['image'] ?? '') : ($prodObj->image ?? '');
                            @endphp
                            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom border-dark-subtle">
                                <img src="{{ $pImg }}" alt="{{ $pName }}" class="rounded border border-dark-subtle" style="width: 50px; height: 60px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <h6 class="text-white small mb-0 font-serif">{{ $pName }}</h6>
                                    <span class="text-white-50" style="font-size:0.75rem;">{{ $item['size'] }} &bull; Qty: {{ $item['quantity'] }}</span>
                                </div>
                                <span class="text-white small font-serif fw-bold">${{ number_format((float)$item['price'] * (int)$item['quantity'], 2) }}</span>
                            </div>
                        @empty
                            <p class="text-white-50 small mb-3">No fragrances selected yet.</p>
                        @endforelse

                        <!-- Promo / Coupon Code Section -->
                        @if (!empty($appliedCoupon))
                            <div class="mb-3 pt-2">
                                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-dark-card border border-gold-subtle">
                                    <div class="small">
                                        <i class="bi bi-tag-fill text-gold me-1"></i>
                                        <span class="badge bg-gold text-dark fw-bold me-1">{{ $appliedCoupon->code }}</span>
                                        <span class="text-white-50">({{ $appliedCoupon->formattedDiscount() }} off)</span>
                                    </div>
                                    <form action="{{ route('coupon.remove') }}" method="POST" class="d-inline m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none" title="Remove coupon">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <form action="{{ route('coupon.apply') }}" method="POST" class="mb-3 pt-2">
                                @csrf
                                <label class="form-label text-white-50 small mb-1">
                                    <i class="bi bi-tag text-gold me-1"></i> Privé Promotional Code
                                </label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="code" class="form-control bg-dark-card border-dark-subtle text-white text-uppercase" placeholder="Enter coupon code" required style="letter-spacing: 0.05em;">
                                    <button class="btn btn-luxe-gold px-3" type="submit">Apply</button>
                                </div>
                            </form>
                        @endif

                        <div class="d-flex justify-content-between text-white-50 small mb-2 pt-2 border-top border-dark-subtle">
                            <span>Subtotal</span>
                            <span class="text-white">${{ number_format($calculatedSubtotal, 2) }}</span>
                        </div>
                        @if ($discount > 0 && !empty($appliedCoupon))
                            <div class="d-flex justify-content-between small mb-2 text-gold">
                                <span>
                                    <i class="bi bi-percent me-1"></i> Privé Discount ({{ $appliedCoupon->code }})
                                </span>
                                <span class="fw-bold">-${{ number_format($discount, 2) }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between text-white-50 small mb-2">
                            <span>DHL Express Shipping</span>
                            <span class="text-gold">{{ $shipping == 0 ? 'FREE' : '$' . number_format($shipping, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-white-50 small mb-3">
                            <span>Atelier Noir Gift Packaging</span>
                            <span class="text-gold">COMPLIMENTARY</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-baseline pt-3 border-top border-dark-subtle">
                            <span class="text-white fw-bold">Total Due</span>
                            <span class="fs-4 font-serif text-gold fw-bold">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    function switchPaymentTab(type) {
        // Reset classes
        const boxCod = document.getElementById('methodBoxCod');
        const boxQr = document.getElementById('methodBoxQr');
        const boxCard = document.getElementById('methodBoxCard');

        const paneCod = document.getElementById('paneCod');
        const paneQr = document.getElementById('paneQr');
        const paneCard = document.getElementById('paneCard');

        [boxCod, boxQr, boxCard].forEach(b => {
            if (b) {
                b.classList.remove('border-gold-subtle', 'bg-dark-card');
                b.classList.add('border-dark-subtle', 'bg-dark-surface');
            }
        });

        [paneCod, paneQr, paneCard].forEach(p => {
            if (p) p.classList.add('d-none');
        });

        if (type === 'cod') {
            if (boxCod) {
                boxCod.classList.add('border-gold-subtle', 'bg-dark-card');
                boxCod.classList.remove('border-dark-subtle', 'bg-dark-surface');
            }
            if (paneCod) paneCod.classList.remove('d-none');
        } else if (type === 'qr') {
            if (boxQr) {
                boxQr.classList.add('border-gold-subtle', 'bg-dark-card');
                boxQr.classList.remove('border-dark-subtle', 'bg-dark-surface');
            }
            if (paneQr) paneQr.classList.remove('d-none');
        } else if (type === 'card') {
            if (boxCard) {
                boxCard.classList.add('border-gold-subtle', 'bg-dark-card');
                boxCard.classList.remove('border-dark-subtle', 'bg-dark-surface');
            }
            if (paneCard) paneCard.classList.remove('d-none');
        }
    }
</script>
@endpush
