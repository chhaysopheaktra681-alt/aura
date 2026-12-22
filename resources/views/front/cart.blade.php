@extends('front.master')

@section('title', 'Your Fragrance Bag | AURA Haute Parfumerie Paris')

@section('content')

    <!-- Cart Page Header -->
    <section class="py-5 border-bottom border-dark-subtle" style="background: radial-gradient(circle at 50% 0%, rgba(197, 168, 128, 0.12) 0%, rgba(12, 13, 16, 0.98) 75%);">
        <div class="container text-center py-3">
            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.25em; font-size: 0.75rem;">Selected Acquisitions</span>
            <h1 class="font-serif text-white display-5 fw-bold mb-0">Your Fragrance Bag</h1>
        </div>
    </section>

    <!-- Cart Main Content -->
    <section class="py-5">
        <div class="container py-3">
            @if (session('success'))
                <div class="alert alert-success bg-dark-card border border-success text-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('info'))
                <div class="alert alert-info bg-dark-card border border-info text-info alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger bg-dark-card border border-danger text-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (empty($cartItems))
                <!-- Empty Cart State -->
                <div class="text-center py-5">
                    <div class="rounded-circle bg-dark-card border border-gold-subtle d-inline-flex align-items-center justify-content-center mb-4" style="width: 90px; height: 90px;">
                        <i class="bi bi-bag-x text-gold fs-1"></i>
                    </div>
                    <h3 class="font-serif text-white mb-2">Your Fragrance Bag is Empty</h3>
                    <p class="text-white-50 mx-auto mb-4" style="max-width: 480px;">
                        You have not selected any olfactory formulations yet. Explore our bespoke extraits, rare botanicals, and curated editions.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('products.index') }}" class="btn btn-luxe-gold px-4 py-3">
                            <i class="bi bi-compass me-2"></i> Discover Fragrances
                        </a>
                        <a href="{{ route('collections') }}" class="btn btn-luxe-outline px-4 py-3">
                            Explore Collections
                        </a>
                    </div>
                </div>
            @else
                <div class="row g-5">
                    <!-- Left: Real Dynamic Cart Items List -->
                    <div class="col-lg-8">
                        <div class="p-4 rounded-3 bg-dark-surface border border-dark-subtle mb-4">
                            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom border-dark-subtle">
                                <h5 class="font-serif text-white mb-0">Items in Your Sanctuary ({{ count($cartItems) }})</h5>
                                <span class="text-white-50 small">Standard Complimentary Gift Packaging Included</span>
                            </div>

                            @foreach ($cartItems as $key => $item)
                                @php
                                    $p = $item['product'];
                                @endphp
                                <div class="cart-item-row py-3 d-flex align-items-center gap-3 border-bottom border-dark-subtle">
                                    <a href="{{ route('product.detail', $p['id']) }}">
                                        <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" class="cart-item-thumb rounded" style="width: 80px; height: 95px; object-fit: cover;">
                                    </a>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <span class="text-gold text-uppercase" style="font-size:0.7rem; letter-spacing: 0.15em;">{{ $p['brand'] }}</span>
                                                <h5 class="font-serif text-white mb-1">
                                                    <a href="{{ route('product.detail', $p['id']) }}" class="text-white text-decoration-none hover-gold">{{ $p['name'] }}</a>
                                                </h5>
                                                <p class="text-white-50 small mb-2">{{ $item['size'] }} &bull; {{ $p['concentration'] }}</p>
                                            </div>
                                            <!-- Remove Item Form -->
                                            <form action="{{ route('cart.remove', $key) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-link text-white-50 p-0 hover-gold" title="Remove fragrance">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <!-- Quantity Controls -->
                                            <div class="d-flex align-items-center gap-1">
                                                <form action="{{ route('cart.update') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="cart_key" value="{{ $key }}">
                                                    <input type="hidden" name="quantity" value="{{ max(0, $item['quantity'] - 1) }}">
                                                    <button type="submit" class="qty-btn" title="Decrease quantity">-</button>
                                                </form>
                                                <span class="qty-input px-2 text-white fw-bold">{{ $item['quantity'] }}</span>
                                                <form action="{{ route('cart.update') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="cart_key" value="{{ $key }}">
                                                    <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                                    <button type="submit" class="qty-btn" title="Increase quantity">+</button>
                                                </form>
                                            </div>
                                            <div class="text-end">
                                                <span class="font-serif fs-5 text-white fw-bold">${{ number_format($item['total'], 2) }}</span>
                                                @if ($item['quantity'] > 1)
                                                    <div class="text-white-50 small" style="font-size: 0.72rem;">${{ number_format($item['price'], 2) }} each</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Atelier Shipping Progress Notice -->
                        <div class="p-4 rounded-3 bg-dark-card border border-gold-subtle mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-airplane-engines text-gold fs-5"></i>
                                    <h6 class="font-serif text-white mb-0">DHL Express Global Delivery</h6>
                                </div>
                                <span class="badge {{ $shipping == 0 ? 'bg-success' : 'bg-gold' }} text-dark fw-bold">
                                    {{ $shipping == 0 ? 'COMPLIMENTARY' : '$' . number_format($shipping, 2) }}
                                </span>
                            </div>
                            <p class="text-white-50 small mb-0">
                                @if ($shipping == 0)
                                    <span class="text-gold fw-semibold"><i class="bi bi-check-circle-fill me-1"></i> You qualify for complimentary worldwide express dispatch!</span>
                                @else
                                    Acquire <strong>${{ number_format($freeThreshold - $subtotal, 2) }}</strong> more to unlock complimentary global express shipping.
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Right: Acquisition Summary -->
                    <div class="col-lg-4">
                        <div class="p-4 rounded-3 bg-dark-surface border border-gold-subtle sticky-top" style="top: 100px;">
                            <h5 class="font-serif text-white pb-3 mb-3 border-bottom border-dark-subtle">Acquisition Summary</h5>

                            <div class="d-flex justify-content-between text-white-50 mb-2">
                                <span>Subtotal ({{ count($cartItems) }} flacons)</span>
                                <span class="text-white font-serif fw-bold">${{ number_format($subtotal, 2) }}</span>
                            </div>
                            @if (!empty($appliedCoupon) && $discount > 0)
                                <div class="d-flex justify-content-between text-gold mb-2">
                                    <span>
                                        <i class="bi bi-tag-fill me-1"></i> Coupon ({{ $appliedCoupon->code }})
                                    </span>
                                    <span class="fw-bold">-${{ number_format($discount, 2) }}</span>
                                </div>
                            @endif
                            <div class="d-flex justify-content-between text-white-50 mb-2">
                                <span>Express Global Shipping</span>
                                <span class="text-gold fw-bold">{{ $shipping == 0 ? 'FREE' : '$' . number_format($shipping, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between text-white-50 mb-3">
                                <span>Luxury Noir Presentation Box</span>
                                <span class="text-gold fw-bold">Complimentary</span>
                            </div>

                            <!-- Promo Code Box in Cart -->
                            @if (!empty($appliedCoupon))
                                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-dark-card border border-gold-subtle mb-3">
                                    <div class="small">
                                        <span class="badge bg-gold text-dark fw-bold me-1">{{ $appliedCoupon->code }}</span>
                                        <span class="text-white-50">{{ $appliedCoupon->formattedDiscount() }} off</span>
                                    </div>
                                    <form action="{{ route('coupon.remove') }}" method="POST" class="d-inline m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none" title="Remove coupon">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <form action="{{ route('coupon.apply') }}" method="POST" class="mb-3">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="code" class="form-control bg-dark-card border-dark-subtle text-white text-uppercase" placeholder="Promotional code" required style="letter-spacing: 0.05em;">
                                        <button class="btn btn-outline-gold" type="submit">Apply</button>
                                    </div>
                                </form>
                            @endif

                            <hr class="border-dark-subtle my-3">

                            <div class="d-flex justify-content-between align-items-baseline mb-4">
                                <span class="fs-5 text-white font-serif">Estimated Total</span>
                                <span class="display-6 font-serif text-gold fw-bold">${{ number_format($total, 2) }}</span>
                            </div>

                            <div class="d-grid gap-2 mb-4">
                                @auth
                                    <a href="{{ route('checkout.index') }}" class="btn btn-luxe-gold py-3 text-center">
                                        <i class="bi bi-shield-lock-fill me-2"></i> Proceed to Checkout
                                    </a>
                                @else
                                    <a href="{{ route('checkout.index') }}" class="btn btn-luxe-gold py-3 text-center">
                                        <i class="bi bi-box-arrow-in-right me-2"></i> Sign In to Proceed to Checkout
                                    </a>
                                    <div class="text-center mt-1">
                                        <span class="text-white-50" style="font-size:0.75rem;">
                                            <i class="bi bi-info-circle text-gold me-1"></i> Account required to place an order. <a href="{{ route('register') }}" class="text-gold text-decoration-none fw-semibold">Register here</a>
                                        </span>
                                    </div>
                                @endauth
                                <a href="{{ route('products.index') }}" class="btn btn-luxe-outline text-center">
                                    Continue Exploring Scents
                                </a>
                            </div>

                            <div class="border-top border-dark-subtle pt-3 text-center">
                                <span class="text-white-50" style="font-size:0.75rem;">
                                    <i class="bi bi-lock-fill text-gold me-1"></i> 256-Bit SSL Encrypted &bull; Authentic Formulation Guarantee
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection
