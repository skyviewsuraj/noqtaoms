@extends('admin.layouts.app')
@section('title', 'Drivers')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-truck me-2 text-primary"></i>Driver Management</h4>
    @can('driver.create')
    <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Driver
    </a>
    @endcan
</div>

<div class="px-3">
    <div class="card">
        <div class="card-body">
            <table id="driversTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>Photo</th><th>Name</th><th>Mobile</th><th>Gender</th>
                        <th>Email</th><th>Orders</th><th>Status</th><th>Joined</th><th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#driversTable').DataTable({
    processing: true, serverSide: true,
    ajax: { url: '{{ route("admin.drivers.index") }}' },
    columns: [
        { data: 'photo',      orderable: false, searchable: false },
        { data: 'name' },
        { data: 'mobile' },
        { data: 'gender' },
        { data: 'email' },
        { data: 'orders' },
        { data: 'status',     orderable: false },
        { data: 'created_at' },
        { data: 'actions',    orderable: false, searchable: false },
    ],
    order: [[7, 'desc']],
    pageLength: 15,
});
</script>
@endpush
