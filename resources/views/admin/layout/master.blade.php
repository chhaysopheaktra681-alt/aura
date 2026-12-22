<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Console') | AURA Haute Parfumerie Control Panel</title>

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <!-- Admin Custom Stylesheet (Public Assets) -->
    <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">

    @stack('styles')
</head>
<body>

    <!-- Sidebar Navigation from share/layout folder -->
    @include('admin.layout.side_bar')

    <!-- Main Content Wrapper -->
    <div id="adminMainWrapper">
        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-link text-white d-lg-none p-0 fs-4" type="button" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <div class="d-none d-sm-block">
                    <span class="text-white-50 small">Atelier Workspace</span>
                    <h6 class="mb-0 text-white font-serif">@yield('page_title', 'Haute Parfumerie Control Panel')</h6>
                </div>
            </div>

            <!-- Topbar Action Utilities -->
            <div class="d-flex align-items-center gap-3">
                <!-- View Storefront Link -->
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-gold d-none d-md-inline-flex align-items-center gap-2">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Live Boutique</span>
                </a>

                <!-- Notification Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-link text-white-50 p-2 position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pending Order Alerts">
                        <i class="bi bi-bell fs-5 {{ !empty($adminPendingOrdersCount) && $adminPendingOrdersCount > 0 ? 'text-warning' : '' }}"></i>
                        @if (!empty($adminPendingOrdersCount) && $adminPendingOrdersCount > 0)
                            <span class="position-absolute top-1 start-1 translate-middle badge rounded-pill bg-danger border border-dark" style="font-size: 0.65rem;">
                                {{ $adminPendingOrdersCount }}
                            </span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-gold-subtle shadow-lg p-2" style="width: 310px; background-color: var(--lux-card);">
                        <li>
                            <div class="d-flex justify-content-between align-items-center px-2 py-1">
                                <h6 class="dropdown-header text-gold p-0 mb-0">Atelier Order Alerts</h6>
                                @if (!empty($adminPendingOrdersCount) && $adminPendingOrdersCount > 0)
                                    <span class="badge bg-warning text-dark small fw-bold">{{ $adminPendingOrdersCount }} Pending</span>
                                @endif
                            </div>
                        </li>
                        <li><hr class="dropdown-divider border-dark-subtle my-2"></li>
                        @if (!empty($adminPendingOrders) && $adminPendingOrders->isNotEmpty())
                            @foreach ($adminPendingOrders as $pOrder)
                                <li>
                                    <a class="dropdown-item py-2 px-2 rounded mb-1 bg-dark-surface" href="{{ route('admin.orders.index') }}">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <span class="text-gold fw-bold small">#{{ $pOrder->order_number }}</span>
                                            <span class="text-white small fw-bold">${{ number_format((float)$pOrder->total_amount, 2) }}</span>
                                        </div>
                                        <div class="text-white small text-truncate">{{ $pOrder->customer_name }}</div>
                                        <div class="text-warning small" style="font-size:0.72rem;">
                                            <i class="bi bi-clock-history me-1"></i> Needs admin confirmation
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                            <li><hr class="dropdown-divider border-dark-subtle my-2"></li>
                            <li>
                                <a class="dropdown-item py-1 small text-gold text-center fw-semibold" href="{{ route('admin.orders.index') }}">
                                    Review All Orders in Dispatch Log &rarr;
                                </a>
                            </li>
                        @else
                            <li class="px-3 py-3 text-center text-white-50 small">
                                <i class="bi bi-check2-all text-success fs-4 d-block mb-1"></i>
                                All client acquisitions confirmed. No pending dispatches.
                            </li>
                        @endif
                    </ul>
                </div>

                <!-- Admin User Profile -->
                <div class="dropdown">
                    <button class="btn btn-link text-white text-decoration-none d-flex align-items-center gap-2 p-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="rounded-circle bg-dark-card border border-gold-subtle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-person-fill text-gold"></i>
                        </div>
                        <div class="text-start d-none d-md-block" style="line-height: 1.1;">
                            <span class="d-block text-white small fw-bold">{{ Auth::user()->name ?? 'Super Admin' }}</span>
                            <span class="text-gold" style="font-size: 0.68rem;">{{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Admin' : (Auth::user()->tier ?? 'Administrator') }}</span>
                        </div>
                        <i class="bi bi-chevron-down text-white-50 small ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-gold-subtle shadow-lg p-2" style="background-color: var(--lux-card); min-width: 200px;">
                        <li><span class="dropdown-item-text text-gold small fw-semibold">Atelier Paris Director</span></li>
                        <li><hr class="dropdown-divider border-dark-subtle"></li>
                        <li><a class="dropdown-item py-2" href="{{ route('admin.settings.index') }}"><i class="bi bi-gear text-gold me-2"></i> System Settings</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('admin.users.index') }}"><i class="bi bi-people text-gold me-2"></i> Manage Admins</a></li>
                        <li><hr class="dropdown-divider border-dark-subtle"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    <i class="bi bi-box-arrow-left me-2"></i> Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="container-fluid px-4 pt-3">
            @if (session('success'))
                <div class="alert alert-success bg-dark-card border border-success text-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('info'))
                <div class="alert alert-info bg-dark-card border border-info text-info alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <span>{{ session('info') }}</span>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        <!-- Page Dynamic Body -->
        <main class="flex-grow-1 p-4">
            @yield('content')
        </main>

        <!-- Admin Footer -->
        <footer class="p-4 border-top border-dark-subtle text-white-50 small d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div>
                &copy; {{ date('Y') }} <strong>AURA HAUTE PARFUMERIE</strong> • Atelier Paris Internal Control Console
            </div>
            <div class="text-gold">
                Engine: Laravel 13.39 &bull; Architecture v2.5
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5.3.3 Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Admin Custom Scripts (Public Assets) -->
    <script src="{{ asset('js/admin/admin.js') }}" defer></script>

    @stack('scripts')
</body>
</html>

