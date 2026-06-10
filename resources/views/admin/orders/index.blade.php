@extends('admin.layouts.app')
@section('title', 'Orders')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-cart3 me-2 text-primary"></i>Order Management</h4>
    @can('order.create')
    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>New Order
    </a>
    @endcan
</div>

<div class="px-3">
    <div class="card mb-3">
        <div class="card-body py-2">
            <div class="row g-2">
                <div class="col-auto">
                    <select class="form-select form-select-sm" id="filterStatus">
                        <option value="">All Statuses</option>
                        @foreach(\App\Models\Order::STATUS_LABELS as $key => $info)
                        <option value="{{ $key }}">{{ $info['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table id="ordersTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th><th>Customer</th><th>Driver</th>
                        <th>Amount</th><th>Date</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const table = $('#ordersTable').DataTable({
    processing: true, serverSide: true,
    ajax: {
        url: '{{ route("admin.orders.index") }}',
        data: d => { d.status = $('#filterStatus').val(); }
    },
    columns: [
        { data: 'order_number' }, { data: 'customer_name' }, { data: 'driver' },
        { data: 'grand_total' }, { data: 'order_date' },
        { data: 'status', orderable: false },
        { data: 'actions', orderable: false, searchable: false },
    ],
    order: [[4, 'desc']],
    pageLength: 15,
});

$('#filterStatus').on('change', () => table.ajax.reload());
</script>
@endpush
