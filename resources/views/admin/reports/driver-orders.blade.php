@extends('admin.layouts.app')
@section('title', 'Driver Orders Report')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-bar-chart-line me-2 text-primary"></i>Driver-wise Orders Report</h4>
</div>

<div class="px-3">
    {{-- Filters --}}
    <div class="card mb-3">
        <div class="card-header py-3">Filters</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.driver-orders') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Driver</label>
                        <select name="driver_id" class="form-select">
                            <option value="">All Drivers</option>
                            @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ request('driver_id') == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search me-1"></i>Search
                        </button>
                        <a href="{{ route('admin.reports.driver-orders') }}" class="btn btn-outline-secondary">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($orders->count() > 0)
    {{-- Export Buttons --}}
    @can('report.export')
    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('admin.reports.export-excel', request()->query()) }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </a>
        <a href="{{ route('admin.reports.export-pdf', request()->query()) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
        <a href="{{ route('admin.reports.export-csv', request()->query()) }}" class="btn btn-info btn-sm text-white">
            <i class="bi bi-file-earmark-text me-1"></i>Export CSV
        </a>
    </div>
    @endcan

    {{-- Summary Cards --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card text-center border-primary">
                <div class="card-body py-3">
                    <div class="h3 fw-bold text-primary mb-1">{{ $summary['total_orders'] }}</div>
                    <div class="text-muted small">Total Orders</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body py-3">
                    <div class="h3 fw-bold text-success mb-1">₹{{ number_format($summary['total_amount'], 2) }}</div>
                    <div class="text-muted small">Total Amount</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th><th>Order #</th><th>Customer</th>
                            <th>Driver</th><th>Items</th><th>Total</th>
                            <th>Date</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $i => $order)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="fw-semibold text-decoration-none">{{ $order->order_number }}</a></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->driver?->name ?? '-' }}</td>
                            <td>{{ $order->items->count() }}</td>
                            <td class="fw-semibold text-primary">₹{{ number_format($order->grand_total, 2) }}</td>
                            <td>{{ $order->order_date->format('d M Y') }}</td>
                            <td>{!! $order->status_badge !!}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="4">Summary</td>
                            <td>{{ $orders->sum(fn($o) => $o->items->count()) }}</td>
                            <td class="text-primary">₹{{ number_format($summary['total_amount'], 2) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    @elseif(request()->hasAny(['driver_id','start_date']))
    <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>No orders found for the selected filters.</div>
    @else
    <div class="alert alert-light border text-center py-5">
        <i class="bi bi-search display-4 text-muted d-block mb-3"></i>
        <h5>Use filters above to generate a report</h5>
    </div>
    @endif
</div>
@endsection
