@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h4>
    <small class="text-muted">{{ now()->format('l, d M Y') }}</small>
</div>

<div class="px-3">
    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs text-uppercase text-muted fw-bold mb-1" style="font-size:.72rem">Total Users</div>
                        <div class="h4 fw-bold mb-0">{{ number_format($stats['total_users']) }}</div>
                    </div>
                    <i class="bi bi-people stat-icon text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card green h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs text-uppercase text-muted fw-bold mb-1" style="font-size:.72rem">Products</div>
                        <div class="h4 fw-bold mb-0">{{ number_format($stats['total_products']) }}</div>
                    </div>
                    <i class="bi bi-box-seam stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card yellow h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs text-uppercase text-muted fw-bold mb-1" style="font-size:.72rem">Drivers</div>
                        <div class="h4 fw-bold mb-0">{{ number_format($stats['total_drivers']) }}</div>
                    </div>
                    <i class="bi bi-truck stat-icon text-warning"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card red h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs text-uppercase text-muted fw-bold mb-1" style="font-size:.72rem">Total Orders</div>
                        <div class="h4 fw-bold mb-0">{{ number_format($stats['total_orders']) }}</div>
                    </div>
                    <i class="bi bi-cart3 stat-icon text-danger"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-8">
            <div class="card stat-card cyan h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs text-uppercase text-muted fw-bold mb-1" style="font-size:.72rem">Total Revenue (Delivered)</div>
                        <div class="h4 fw-bold mb-0">₹{{ number_format($stats['total_revenue'], 2) }}</div>
                    </div>
                    <i class="bi bi-currency-rupee stat-icon text-info"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between py-3">
                    <span><i class="bi bi-bar-chart me-2 text-primary"></i>Monthly Orders — {{ now()->year }}</span>
                </div>
                <div class="card-body">
                    <canvas id="monthlyOrdersChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header py-3">
                    <span><i class="bi bi-pie-chart me-2 text-success"></i>Driver-wise Orders</span>
                </div>
                <div class="card-body">
                    <canvas id="driverOrdersChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between py-3">
            <span><i class="bi bi-clock-history me-2 text-primary"></i>Recent Orders</span>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th><th>Customer</th><th>Driver</th>
                            <th>Amount</th><th>Date</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="fw-semibold text-decoration-none">{{ $order->order_number }}</a></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->driver?->name ?? '-' }}</td>
                            <td>₹{{ number_format($order->grand_total, 2) }}</td>
                            <td>{{ $order->order_date->format('d M Y') }}</td>
                            <td>{!! $order->status_badge !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const monthlyData = @json($monthlyData);
const driverData  = @json($driverOrders);

// Monthly Orders Chart
new Chart(document.getElementById('monthlyOrdersChart'), {
    type: 'bar',
    data: {
        labels: monthlyData.map(d => d.month),
        datasets: [{
            label: 'Orders',
            data: monthlyData.map(d => d.total),
            backgroundColor: 'rgba(78, 115, 223, 0.8)',
            borderColor: 'rgba(78, 115, 223, 1)',
            borderWidth: 1, borderRadius: 4,
        }, {
            label: 'Revenue (₹)',
            data: monthlyData.map(d => d.revenue),
            type: 'line',
            borderColor: '#1cc88a',
            backgroundColor: 'rgba(28,200,138,.1)',
            yAxisID: 'y1', tension: 0.4, fill: true,
        }]
    },
    options: {
        responsive: true,
        scales: {
            y:  { beginAtZero: true, grid: { drawBorder: false } },
            y1: { beginAtZero: true, position: 'right', grid: { display: false } }
        },
        plugins: { legend: { position: 'top' } }
    }
});

// Driver Orders Chart
new Chart(document.getElementById('driverOrdersChart'), {
    type: 'doughnut',
    data: {
        labels: driverData.map(d => d.name),
        datasets: [{
            data: driverData.map(d => d.orders_count),
            backgroundColor: ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#858796','#5a5c69','#2c3e6b'],
        }]
    },
    options: {
        cutout: '65%',
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10 } } }
    }
});
</script>
@endpush
