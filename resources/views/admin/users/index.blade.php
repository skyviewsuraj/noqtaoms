@extends('admin.layouts.app')
@section('title', 'Users')

@section('breadcrumb')
    <li class="breadcrumb-item active">Users</li>
@endsection

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-people me-2 text-primary"></i>User Management</h4>
    @can('user.create')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add User
    </a>
    @endcan
</div>

<div class="px-3">
    <div class="card">
        <div class="card-body">
            <table id="usersTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>User</th><th>Email</th><th>Mobile</th>
                        <th>Role</th><th>Status</th><th>Created</th><th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#usersTable').DataTable({
    processing: true, serverSide: true,
    ajax: { url: '{{ route("admin.users.index") }}', type: 'GET' },
    columns: [
        { data: 'name',       orderable: false },
        { data: 'email' },
        { data: 'mobile' },
        { data: 'role',       orderable: false },
        { data: 'status',     orderable: false },
        { data: 'created_at' },
        { data: 'actions',    orderable: false, searchable: false },
    ],
    order: [[5, 'desc']],
    pageLength: 15,
    language: { processing: '<div class="spinner-border spinner-border-sm text-primary"></div>' }
});
</script>
@endpush
