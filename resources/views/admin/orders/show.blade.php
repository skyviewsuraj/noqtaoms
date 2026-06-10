@extends('admin.layouts.app')
@section('title', 'Order '.$order->order_number)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
    <li class="breadcrumb-item active">{{ $order->order_number }}</li>
@endsection

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-cart3 me-2 text-primary"></i>Order: {{ $order->order_number }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.orders.kot', $order) }}" target="_blank" class="btn btn-sm btn-success">
            <i class="bi bi-printer me-1"></i>Print KOT
        </a>
        <a href="{{ route('admin.orders.kot-pdf', $order) }}" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-file-pdf me-1"></i>Download PDF
        </a>
        @can('order.edit')
        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        @endcan
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="px-3">
    <div class="row g-3">
        <div class="col-xl-8">
            {{-- Order Items --}}
            <div class="card mb-3">
                <div class="card-header py-3"><i class="bi bi-box-seam me-2"></i>Order Items</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr><th>#</th><th>Product</th><th>Unit Price</th><th>Qty</th><th>Total</th></tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $i => $item)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $item->product_name }}</td>
                                    <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="fw-semibold text-primary">₹{{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">Grand Total:</td>
                                    <td class="fw-bold fs-5 text-primary">₹{{ number_format($order->grand_total, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            @if($order->notes)
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-chat-left-text me-2"></i>Notes</div>
                <div class="card-body">{{ $order->notes }}</div>
            </div>
            @endif
        </div>

        <div class="col-xl-4">
            {{-- Order Meta --}}
            <div class="card mb-3">
                <div class="card-header py-3"><i class="bi bi-info-circle me-2"></i>Order Details</div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr><th>Order #</th><td class="fw-bold">{{ $order->order_number }}</td></tr>
                        <tr><th>Date</th><td>{{ $order->order_date->format('d M Y') }}</td></tr>
                        <tr><th>Customer</th><td>{{ $order->customer_name }}</td></tr>
                        <tr><th>Mobile</th><td>{{ $order->customer_mobile }}</td></tr>
                        <tr><th>Driver</th><td>{{ $order->driver?->name ?? '—' }}</td></tr>
                        <tr><th>Created by</th><td>{{ $order->creator?->name ?? '—' }}</td></tr>
                        <tr><th>Created at</th><td>{{ $order->created_at->format('d M Y, H:i') }}</td></tr>
                    </table>
                </div>
            </div>

            {{-- Status Update --}}
            @can('order.edit')
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-arrow-repeat me-2"></i>Update Status</div>
                <div class="card-body">
                    <div class="mb-3">{!! $order->status_badge !!}</div>
                    <select class="form-select" id="statusSelect">
                        @foreach(\App\Models\Order::STATUS_LABELS as $key => $info)
                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $info['label'] }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary btn-sm w-100 mt-2" id="updateStatusBtn">Update Status</button>
                </div>
            </div>
            @endcan
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#updateStatusBtn').on('click', function () {
    const status = $('#statusSelect').val();
    $.post('{{ route("admin.orders.update-status", $order) }}', { status }, data => {
        Swal.fire({ icon: 'success', title: 'Status updated', timer: 1200, showConfirmButton: false })
            .then(() => location.reload());
    });
});
</script>
@endpush
