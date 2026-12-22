@extends('admin.layout.master')

@section('title', 'Atelier Dashboard')
@section('page_title', 'Executive Perfume Analytics')

@section('content')

    <!-- Dashboard Welcome Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="font-serif text-white display-6 mb-1">Maison Executive Overview</h2>
            <p class="text-white-50 small mb-0">Live operations, formulation inventory, and client acquisition metrics.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-dark-card border border-gold-subtle text-gold p-2">
                <i class="bi bi-clock me-1"></i> Paris Time: {{ date('H:i') }} CET
            </span>
            <a href="{{ route('admin.products.create') }}" class="btn btn-gold d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Add Fragrance</span>
            </a>
        </div>
    </div>

    <!-- 4 KPI Stat Cards -->
    <div class="row g-4 mb-4">
        <!-- Stat 1: Total Revenue -->
        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-white-50 small text-uppercase fw-semibold" style="letter-spacing: 0.1em;">Total Revenue</span>
                        <h3 class="font-serif text-white fw-bold mb-0 mt-1">${{ number_format($stats['total_revenue'], 2) }}</h3>
                    </div>
                    <div class="admin-stat-icon">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 small">
                    <span class="badge bg-success bg-opacity-25 text-success">
                        <i class="bi bi-arrow-up-right me-1"></i>{{ $stats['revenue_growth'] }}
                    </span>
                    <span class="text-white-50">vs previous month</span>
                </div>
            </div>
        </div>

        <!-- Stat 2: Orders Count -->
        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-white-50 small text-uppercase fw-semibold" style="letter-spacing: 0.1em;">Completed Orders</span>
                        <h3 class="font-serif text-white fw-bold mb-0 mt-1">{{ $stats['total_orders'] }}</h3>
                    </div>
                    <div class="admin-stat-icon">
                        <i class="bi bi-bag-check"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 small">
                    <span class="badge bg-success bg-opacity-25 text-success">
                        <i class="bi bi-arrow-up-right me-1"></i>{{ $stats['orders_growth'] }}
                    </span>
                    <span class="text-white-50">order volume</span>
                </div>
            </div>
        </div>

        <!-- Stat 3: Products / Formulations -->
        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-white-50 small text-uppercase fw-semibold" style="letter-spacing: 0.1em;">Vault Formulas</span>
                        <h3 class="font-serif text-white fw-bold mb-0 mt-1">{{ $stats['total_products'] }}</h3>
                    </div>
                    <div class="admin-stat-icon">
                        <i class="bi bi-droplet"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 small">
                    <span class="badge bg-info bg-opacity-25 text-info">
                        <i class="bi bi-stars me-1"></i>{{ $stats['products_growth'] }}
                    </span>
                    <span class="text-white-50">in active rotation</span>
                </div>
            </div>
        </div>

        <!-- Stat 4: Clients -->
        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-white-50 small text-uppercase fw-semibold" style="letter-spacing: 0.1em;">Privé Members</span>
                        <h3 class="font-serif text-white fw-bold mb-0 mt-1">{{ number_format($stats['active_customers']) }}</h3>
                    </div>
                    <div class="admin-stat-icon">
                        <i class="bi bi-person-heart"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 small">
                    <span class="badge bg-success bg-opacity-25 text-success">
                        <i class="bi bi-arrow-up-right me-1"></i>{{ $stats['customers_growth'] }}
                    </span>
                    <span class="text-white-50">client retention</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Sales Volume Bar & Line Chart -->
        <div class="col-lg-8">
            <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="font-serif text-white mb-1">Monthly Acquisition Velocity</h5>
                        <p class="text-white-50 small mb-0">Revenue generation across global client sectors ($ USD)</p>
                    </div>
                    <div class="badge bg-dark-surface border border-gold-subtle text-gold p-2">
                        Fiscal Year {{ date('Y') }}
                    </div>
                </div>
                <div style="height: 280px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Scent Family Distribution Chart -->
        <div class="col-lg-4">
            <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle h-100">
                <div class="mb-4">
                    <h5 class="font-serif text-white mb-1">Olfactory Family Share</h5>
                    <p class="text-white-50 small mb-0">Sales breakdown by scent profile</p>
                </div>
                <div style="height: 220px;" class="position-relative d-flex align-items-center justify-content-center">
                    <canvas id="familyChart"></canvas>
                </div>
                <div class="mt-3 pt-3 border-top border-dark-subtle d-flex justify-content-between text-white-50 small text-center">
                    <div><span class="text-gold fw-bold">42%</span> Woody</div>
                    <div><span class="text-info fw-bold">28%</span> Floral</div>
                    <div><span class="text-warning fw-bold">18%</span> Amber</div>
                    <div><span class="text-success fw-bold">12%</span> Citrus</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row: Recent Orders & Top Sellers -->
    <div class="row g-4">
        <!-- Left: Recent Orders -->
        <div class="col-lg-7">
            <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="font-serif text-white mb-0">Recent Atelier Acquisitions</h5>
                    <a href="{{ route('admin.orders.index') }}" class="text-gold small text-decoration-none">View All Orders</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark-custom">
                        <thead>
                            <tr>
                                <th>Order Ref</th>
                                <th>Client</th>
                                <th>Composition</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td>
                                        <span class="fw-bold text-white small font-monospace">{{ $order['id'] }}</span>
                                    </td>
                                    <td>
                                        <div class="text-white small fw-semibold">{{ $order['customer'] }}</div>
                                        <span class="text-white-50" style="font-size: 0.72rem;">{{ $order['email'] }}</span>
                                    </td>
                                    <td>
                                        <span class="small text-white-50 text-truncate d-inline-block" style="max-width: 170px;">
                                            {{ $order['items'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="font-serif text-gold fw-bold">${{ number_format($order['amount'], 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $order['status_class'] }} bg-opacity-25 text-{{ $order['status_class'] }} badge-status">
                                            {{ $order['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-white-50">
                                        <i class="bi bi-inbox fs-4 d-block mb-1 text-gold"></i>
                                        No client acquisitions yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right: Top Perfumes & Low Stock -->
        <div class="col-lg-5">
            <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="font-serif text-white mb-0">Star Formulations</h5>
                    <a href="{{ route('admin.products.index') }}" class="text-gold small text-decoration-none">Manage Inventory</a>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse ($topPerfumes as $perfume)
                        <div class="p-3 rounded bg-dark-surface border border-dark-subtle d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $perfume['image'] }}" alt="{{ $perfume['name'] }}" class="rounded border border-dark-subtle" style="width: 44px; height: 50px; object-fit: cover;">
                                <div>
                                    <h6 class="text-white font-serif mb-0">{{ $perfume['name'] }}</h6>
                                    <span class="text-gold" style="font-size: 0.72rem;">{{ $perfume['brand'] }}</span>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="font-serif text-white fw-bold small">${{ number_format($perfume['revenue'], 0) }}</div>
                                <span class="badge {{ $perfume['stock_status'] === 'Critical' ? 'bg-danger' : ($perfume['stock_status'] === 'Low Stock' ? 'bg-warning text-dark' : 'bg-success') }} bg-opacity-25 text-{{ $perfume['stock_status'] === 'Critical' ? 'danger' : ($perfume['stock_status'] === 'Low Stock' ? 'warning' : 'success') }}" style="font-size: 0.65rem;">
                                    {{ $perfume['stock'] }} left ({{ $perfume['stock_status'] }})
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-white-50">
                            <i class="bi bi-droplet fs-3 d-block mb-2 text-gold"></i>
                            No star formulations yet. Formulate fragrances to track top inventory.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Sales Trend Bar & Line Chart
    const salesCtx = document.getElementById('salesChart');
    if (salesCtx) {
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Gross Sales ($)',
                        data: [8200, 9400, 11200, 10800, 13400, 15800, 14200, 16900, 18500, 21400, 24850, 27500],
                        borderColor: '#c5a880',
                        backgroundColor: 'rgba(197, 168, 128, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2,
                        pointBackgroundColor: '#e4d1b5',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#8891a0', font: { size: 11 } }
                    },
                    y: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#8891a0', font: { size: 11 } }
                    }
                }
            }
        });
    }

    // 2. Olfactory Family Donut Chart
    const familyCtx = document.getElementById('familyChart');
    if (familyCtx) {
        new Chart(familyCtx, {
            type: 'doughnut',
            data: {
                labels: ['Woody & Oud', 'Floral & Rose', 'Amber & Gourmand', 'Citrus Marine'],
                datasets: [{
                    data: [42, 28, 18, 12],
                    backgroundColor: ['#c5a880', '#56c2d6', '#f3a847', '#44c767'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
});
</script>
@endpush

