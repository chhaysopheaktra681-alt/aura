<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'AURA | Haute Parfumerie Paris - Luxury Fragrances & Extraits')</title>
    <meta name="description" content="@yield('meta_description', 'Discover bespoke luxury fragrances, pure extraits de parfum, and rare artisanal botanical scents handcrafted in Grasse, France.')">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23c5a880'><path d='M12 2L4 7v10l8 5 8-5V7l-8-5zm0 2.2L18 8v8l-6 3.75L6 16V8l6-3.8z'/></svg>">

    <!-- Google Web Fonts (Playfair Display & Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Luxury Perfume CSS & JS (Public Assets) -->
    <link rel="stylesheet" href="{{ asset('css/front/style.css') }}">
    <script src="{{ asset('js/front/front.js') }}" defer></script>

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Shared Header & Navigation -->
    @include('front.share.navbar')

    <!-- Main Content (Extended by Child Views: index, product, product-detail, etc.) -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Shared Footer -->
    @include('front.share.footer')

    <!-- =====================================================================
         INTERACTIVE COMPONENTS & MODALS
         ===================================================================== -->

    <!-- 1. Offcanvas Slide-out Shopping Cart Drawer -->
    <div class="offcanvas offcanvas-end offcanvas-luxe" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header border-bottom border-dark-subtle p-4">
            <h5 class="offcanvas-title font-serif text-white d-flex align-items-center gap-2" id="cartOffcanvasLabel">
                <i class="bi bi-bag text-gold"></i> Your Fragrance Bag
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body p-4 d-flex flex-column">
            <!-- Free Shipping Progress Tracker -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center small text-white-50">
                    <span id="cartShippingText">Add $150.00 more for Complimentary Express Shipping</span>
                    <i class="bi bi-airplane text-gold"></i>
                </div>
                <div class="shipping-meter">
                    <div class="shipping-bar" id="cartShippingBar" style="width: 65%;"></div>
                </div>
            </div>

            <!-- Cart Items Container (Populated via JS) -->
            <div id="cartDrawerItems" class="flex-grow-1 overflow-auto pe-2">
                <!-- Dynamically rendered items -->
            </div>

            <!-- Complimentary Samples Notice -->
            <div class="p-3 my-3 rounded bg-dark-card border border-dark-subtle text-white-50 small">
                <div class="d-flex align-items-center gap-2 text-gold mb-1">
                    <i class="bi bi-gift-fill"></i>
                    <strong class="text-uppercase" style="font-size:0.75rem; letter-spacing: 0.1em;">Atelier Perk</strong>
                </div>
                <span>Every order includes 2 complimentary 2ml extrait samples in signature wax-sealed velvet pouches.</span>
            </div>

            <!-- Cart Summary & Action Buttons -->
            <div class="pt-3 border-top border-dark-subtle mt-auto">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-white-50">Estimated Subtotal</span>
                    <span class="fs-4 font-serif text-white fw-bold" id="cartDrawerSubtotal">$245.00</span>
                </div>
                <p class="text-muted" style="font-size: 0.75rem;">Taxes and duties calculated at checkout.</p>
                <div class="d-grid gap-2">
                    @auth
                        <a href="{{ route('checkout.index') }}" class="btn btn-luxe-gold py-3 text-center">
                            <i class="bi bi-shield-lock-fill me-1"></i> Proceed to Secure Checkout
                        </a>
                    @else
                        <a href="{{ route('checkout.index') }}" class="btn btn-luxe-gold py-3 text-center">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Checkout
                        </a>
                    @endauth
                    <a href="{{ route('cart.index') }}" class="btn btn-luxe-dark text-center">
                        View Detailed Bag
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Quick View Modal -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-luxe">
                <div class="modal-header border-bottom border-dark-subtle p-3 px-4">
                    <h5 class="modal-title font-serif text-gold" id="quickViewModalLabel">Quick Fragrance Preview</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-5 text-center">
                            <img src="" alt="Perfume Preview" class="img-fluid rounded border border-dark-subtle qv-image" style="max-height: 340px; object-fit: cover;">
                        </div>
                        <div class="col-md-7">
                            <span class="text-gold text-uppercase fw-semibold qv-brand" style="font-size: 0.72rem; letter-spacing: 0.15em;">AURA PARIS</span>
                            <h3 class="font-serif text-white qv-name mb-2">Perfume Name</h3>
                            <div class="fs-4 font-serif text-gold fw-bold qv-price mb-3">$195.00</div>
                            <p class="text-white-50 small qv-desc mb-3" style="line-height: 1.6;">Description text will go here.</p>
                            
                            <div class="p-2 mb-3 rounded bg-dark-card border border-dark-subtle">
                                <span class="text-gold small fw-semibold d-block mb-1"><i class="bi bi-droplet-fill me-1"></i> Key Notes:</span>
                                <span class="text-white-50 small qv-notes">Notes info</span>
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <button type="button" class="btn btn-luxe-gold qv-add-cart add-to-cart-btn">
                                    <i class="bi bi-bag-plus"></i> Add to Cart
                                </button>
                                <a href="#" class="btn btn-luxe-outline qv-detail-link">
                                    Full Scent Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Fullscreen Search Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-luxe p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="modal-title font-serif text-gold" id="searchModalLabel">
                        <i class="bi bi-search me-2"></i> Search the Fragrance Vault
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('products.index') }}" method="GET">
                    <div class="input-group input-group-lg border border-gold-subtle rounded mb-4">
                        <input type="text" name="q" class="form-control bg-transparent text-white border-0 py-3" placeholder="Search by note (e.g. Oud, Rose, Amber, Jasmine) or title..." autofocus>
                        <button class="btn btn-luxe-gold px-4" type="submit">Search</button>
                    </div>
                </form>
                <div>
                    <span class="text-white-50 small d-block mb-2">Popular Inquiries:</span>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('products.index', ['family' => 'Woody']) }}" class="badge bg-dark-card border border-dark-subtle text-gold p-2 text-decoration-none">Smoked Agarwood</a>
                        <a href="{{ route('products.index', ['family' => 'Floral']) }}" class="badge bg-dark-card border border-dark-subtle text-gold p-2 text-decoration-none">Grasse Damask Rose</a>
                        <a href="{{ route('products.index', ['category' => 'Extrait']) }}" class="badge bg-dark-card border border-dark-subtle text-gold p-2 text-decoration-none">32% Pure Extrait</a>
                        <a href="{{ route('products.index', ['family' => 'Amber']) }}" class="badge bg-dark-card border border-dark-subtle text-gold p-2 text-decoration-none">Golden Amber</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Luxury Floating Toast Notification (Populated via JS) -->
    <div id="luxeToast" class="luxe-toast"></div>

    <!-- Bootstrap 5.3.3 Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    @stack('scripts')
</body>
</html>

