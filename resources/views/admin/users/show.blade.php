@extends('admin.layouts.app')
@section('title', $user->name)

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-person me-2 text-primary"></i>User Profile</h4>
    <div class="d-flex gap-2">
        @can('user.edit')
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        @endcan
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="px-3">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body p-4">
                    <img src="{{ $user->avatar_url }}" class="rounded-circle mb-3" width="100" height="100">
                    <h5 class="fw-bold">{{ $user->name }}</h5>
                    <span class="badge bg-primary mb-2">{{ $user->role_name }}</span><br>
                    <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header py-3">Account Details</div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr><th width="130">Name</th><td>{{ $user->name }}</td></tr>
                        <tr><th>Email</th><td>{{ $user->email }}</td></tr>
                        <tr><th>Mobile</th><td>{{ $user->mobile ?? '—' }}</td></tr>
                        <tr><th>Role</th><td><span class="badge bg-primary">{{ $user->role_name }}</span></td></tr>
                        <tr><th>Status</th><td>
                            <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td></tr>
                        <tr><th>Created</th><td>{{ $user->created_at->format('d M Y, H:i') }}</td></tr>
                    </table>

                    <hr>
                    <h6 class="fw-bold mb-2">Permissions</h6>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($user->getAllPermissions() as $perm)
                        <span class="badge bg-light text-dark border" style="font-size:.7rem">{{ $perm->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
