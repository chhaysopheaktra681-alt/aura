<!-- Main Sticky Navbar -->
<nav class="navbar navbar-expand-lg luxe-navbar sticky-top">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand-luxe me-4" href="{{ route('home') }}">
            <span class="brand-title">AURA</span>
            <span class="brand-tagline">Haute Parfumerie Paris</span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list fs-2 text-gold"></i>
        </button>

        <!-- Navbar Menu Links -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        Product
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('collections') || request()->routeIs('collection.show') ? 'active' : '' }}" href="{{ route('collections') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Collection
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark border-gold-subtle shadow-lg p-2" style="background-color: #14161b; min-width: 240px;">
                        <li><a class="dropdown-item py-2 fw-semibold text-gold" href="{{ route('collections') }}"><i class="bi bi-grid-fill me-2"></i> All Collections</a></li>
                        @php
                            $navCollections = \App\Models\Collection::published()->latest()->get();
                        @endphp
                        @if($navCollections->isNotEmpty())
                            <li><hr class="dropdown-divider border-dark-subtle"></li>
                            @foreach($navCollections as $nCol)
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('collection.show', $nCol->slug) }}">
                                        <i class="bi bi-stars text-gold me-2"></i> {{ $nCol->name }}
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                        About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                        Contact
                    </a>
                </li>
            </ul>

            <!-- Navbar Action Buttons (Search, Wishlist, Account, Cart) -->
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <!-- Search Toggle -->
                <button type="button" class="nav-action-btn" data-bs-toggle="modal" data-bs-target="#searchModal" title="Search fragrances">
                    <i class="bi bi-search"></i>
                </button>

                <!-- Wishlist Toggle -->
                <a href="{{ route('products.index') }}" class="nav-action-btn position-relative" title="Saved to Wishlist">
                    <i class="bi bi-heart"></i>
                    <span class="nav-badge wishlist-count-badge" style="display: none;">0</span>
                </a>

                <!-- User Account Dropdown -->
                <div class="dropdown">
                    <button class="nav-action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="User Account">
                        <i class="bi bi-person{{ Auth::check() ? '-fill text-gold' : '' }}"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end border-gold-subtle shadow-lg p-2" style="background-color: #14161b; min-width: 220px;">
                        @auth
                            <li><span class="dropdown-item-text text-gold small fw-bold">{{ Auth::user()->name }}</span></li>
                            <li><span class="dropdown-item-text text-white-50 small">{{ Auth::user()->tier }}</span></li>
                            <li><hr class="dropdown-divider border-dark-subtle"></li>
                            @if (Auth::user()->isAdmin())
                                <li><a class="dropdown-item py-2 text-warning" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Maison Dashboard</a></li>
                            @endif
                            <li><a class="dropdown-item py-2" href="{{ route('orders.my') }}"><i class="bi bi-receipt text-gold me-2"></i> My Orders</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</button>
                                </form>
                            </li>
                        @else
                            <li><span class="dropdown-item-text text-gold small fw-semibold">Privé Member Access</span></li>
                            <li><hr class="dropdown-divider border-dark-subtle"></li>
                            <li><a class="dropdown-item py-2" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right text-gold me-2"></i> Sign In</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('register') }}"><i class="bi bi-person-plus text-gold me-2"></i> Create Account</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('orders.my') }}"><i class="bi bi-receipt text-gold me-2"></i> My Orders</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Cart Button (Opens Offcanvas Drawer) -->
                <button type="button" class="nav-action-btn position-relative" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas" title="Shopping Cart">
                    <i class="bi bi-bag"></i>
                    <span class="nav-badge cart-count-badge" style="{{ ($navbarCartCount ?? 0) > 0 ? '' : 'display: none;' }}">{{ $navbarCartCount ?? 0 }}</span>
                </button>
            </div>
        </div>
    </div>
</nav>

