@extends('admin.layouts.app')
@section('title', 'Products')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-box-seam me-2 text-primary"></i>Product Management</h4>
    @can('product.create')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Product
    </a>
    @endcan
</div>

<div class="px-3">
    {{-- Filter Bar --}}
    <div class="card mb-3">
        <div class="card-body py-2">
            <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <select class="form-select form-select-sm" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-auto">
                    <select class="form-select form-select-sm" id="filterCategory">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table id="productsTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>Image</th><th>Name</th><th>Code</th>
                        <th>Category</th><th>Price</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const table = $('#productsTable').DataTable({
    processing: true, serverSide: true,
    ajax: {
        url: '{{ route("admin.products.index") }}',
        data: d => {
            d.status      = $('#filterStatus').val();
            d.category_id = $('#filterCategory').val();
        }
    },
    columns: [
        { data: 'image',    orderable: false, searchable: false },
        { data: 'name' },
        { data: 'code' },
        { data: 'category', orderable: false },
        { data: 'price' },
        { data: 'status',   orderable: false },
        { data: 'actions',  orderable: false, searchable: false },
    ],
    order: [[1, 'asc']],
    pageLength: 15,
});

$('#filterStatus, #filterCategory').on('change', () => table.ajax.reload());
</script>
@endpush
