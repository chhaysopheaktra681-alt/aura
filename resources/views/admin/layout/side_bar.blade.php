<!-- Admin Control Panel Sidebar Navigation -->
<aside id="adminSidebar">
    <!-- Brand Header -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <h4 class="sidebar-brand-title">AURA</h4>
        <div class="sidebar-brand-sub">Atelier Console &bull; Paris</div>
    </a>

    <!-- Nav Links Container -->
    <div class="sidebar-nav">
        <!-- 1. Overview -->
        <div class="sidebar-section-title">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <!-- 2. Catalog Management -->
        <div class="sidebar-section-title mt-2">Catalog Architecture</div>
        <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
            <i class="bi bi-droplet-half"></i>
            <span>Fragrances (Products)</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <i class="bi bi-tags-fill"></i>
            <span>Categories (Extraits)</span>
        </a>
        <a href="{{ route('admin.brands.index') }}" class="sidebar-link {{ request()->routeIs('admin.brands*') ? 'active' : '' }}">
            <i class="bi bi-award-fill"></i>
            <span>Maisons & Brands</span>
        </a>
        <a href="{{ route('admin.collections.index') }}" class="sidebar-link {{ request()->routeIs('admin.collections*') ? 'active' : '' }}">
            <i class="bi bi-collection-fill"></i>
            <span>Scent Collections</span>
        </a>

        <!-- 3. Commerce & Fulfillment -->
        <div class="sidebar-section-title mt-2">Commerce & Orders</div>
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
            <i class="bi bi-bag-check-fill"></i>
            <span>Orders & Shipping</span>
            @if (!empty($adminPendingOrdersCount) && $adminPendingOrdersCount > 0)
                <span class="badge bg-gold text-dark ms-auto fw-bold" style="font-size: 0.65rem;">{{ $adminPendingOrdersCount }} Pending</span>
            @endif
        </a>
        <a href="{{ route('admin.coupons.index') }}" class="sidebar-link {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}">
            <i class="bi bi-ticket-perforated-fill"></i>
            <span>Privé Coupons</span>
        </a>

        <!-- 4. Clients & Community -->
        <div class="sidebar-section-title mt-2">Clients & Feedback</div>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Client Registry (Users)</span>
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
            <i class="bi bi-star-fill"></i>
            <span>Customer Reviews</span>
        </a>

        <!-- 5. System Configuration -->
        <div class="sidebar-section-title mt-2">Atelier System</div>
        <a href="{{ route('admin.payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
            <i class="bi bi-credit-card-2-front-fill"></i>
            <span>Payment Gateways</span>
        </a>
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <i class="bi bi-sliders"></i>
            <span>Atelier Settings</span>
        </a>
    </div>

    <!-- Sidebar Bottom Terminal Info -->
    <div class="p-3 border-top border-dark-subtle mt-auto">
        <div class="p-3 rounded bg-dark-card border border-gold-subtle d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="p-1 rounded-circle bg-success d-inline-block"></span>
                <span class="text-white-50 small" style="font-size: 0.75rem;">Terminal: Paris Live</span>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="text-gold small text-decoration-none" title="Visit Storefront">
                <i class="bi bi-box-arrow-up-right"></i>
            </a>
        </div>
    </div>
</aside>

