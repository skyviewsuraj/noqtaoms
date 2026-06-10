@extends('admin.layouts.app')
@section('title', 'Roles & Permissions')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-shield-check me-2 text-primary"></i>Roles & Permissions</h4>
    @can('user.create')
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Role
    </a>
    @endcan
</div>

<div class="px-3">
    <div class="row g-3">
        @foreach($roles as $role)
        <div class="col-xl-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:42px;height:42px;background:rgba(78,115,223,.12)">
                                <i class="bi bi-shield-fill text-primary"></i>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $role->name }}</div>
                                <div class="text-muted small">{{ $role->users_count }} users</div>
                            </div>
                        </div>
                        <div class="d-flex gap-1">
                            @can('user.edit')
                            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                            @can('user.delete')
                            @if(!in_array($role->name, ['Super Admin','Admin']))
                            <button class="btn btn-sm btn-danger btn-delete"
                                    data-url="{{ route('admin.roles.destroy', $role) }}">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                            @endcan
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($role->permissions->take(8) as $perm)
                        <span class="badge bg-light text-dark border" style="font-size:.7rem">{{ $perm->name }}</span>
                        @endforeach
                        @if($role->permissions_count > 8)
                        <span class="badge bg-secondary" style="font-size:.7rem">+{{ $role->permissions_count - 8 }} more</span>
                        @endif
                    </div>
                    <div class="mt-2 text-muted small">
                        <i class="bi bi-key me-1"></i>{{ $role->permissions_count }} permissions
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-3">{{ $roles->links() }}</div>
</div>
@endsection
