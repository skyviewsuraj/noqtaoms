@extends('admin.layouts.app')
@section('title', $driver->name)

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-truck me-2 text-primary"></i>Driver Profile</h4>
    <div class="d-flex gap-2">
        @can('driver.edit')
        <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        @endcan
        <a href="{{ route('admin.drivers.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="px-3">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body p-4">
                    <img src="{{ $driver->photo_url }}" class="rounded-circle mb-3" width="100" height="100" style="object-fit:cover">
                    <h5 class="fw-bold">{{ $driver->name }}</h5>
                    <p class="text-muted mb-2">{{ ucfirst($driver->gender) }}</p>
                    <span class="badge bg-{{ $driver->status === 'active' ? 'success' : 'danger' }} fs-6">{{ ucfirst($driver->status) }}</span>
                    <hr>
                    <div class="row text-center">
                        <div class="col">
                            <div class="h4 fw-bold text-primary mb-0">{{ $driver->orders_count }}</div>
                            <div class="small text-muted">Total Orders</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header py-3">Contact Details</div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr><th width="130">Mobile</th><td>{{ $driver->mobile }}</td></tr>
                        <tr><th>Email</th><td>{{ $driver->email ?? '—' }}</td></tr>
                        <tr><th>Address</th><td>{{ $driver->address ?? '—' }}</td></tr>
                        <tr><th>Joined</th><td>{{ $driver->created_at->format('d M Y') }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header py-3">Recent Orders</div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr><th>Order #</th><th>Customer</th><th>Amount</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($driver->orders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none fw-semibold">{{ $order->order_number }}</a></td>
                                <td>{{ $order->customer_name }}</td>
                                <td>₹{{ number_format($order->grand_total, 2) }}</td>
                                <td>{{ $order->order_date->format('d M Y') }}</td>
                                <td>{!! $order->status_badge !!}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No orders yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
