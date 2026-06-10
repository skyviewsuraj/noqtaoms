@extends('admin.layouts.app')
@section('title', isset($role) ? 'Edit Role' : 'Create Role')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-shield-plus me-2 text-primary"></i>{{ isset($role) ? 'Edit Role: '.$role->name : 'Create New Role' }}</h4>
</div>

<div class="px-3">
    <form action="{{ isset($role) ? route('admin.roles.update', $role) : route('admin.roles.store') }}" method="POST">
        @csrf
        @if(isset($role)) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header py-3">Role Details</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Role Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $role->name ?? '') }}" placeholder="e.g. Manager" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>{{ isset($role) ? 'Update' : 'Create' }}
                            </button>
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header py-3 d-flex align-items-center justify-content-between">
                        <span>Assign Permissions</span>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" id="selectAll">Select All</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAll">Deselect All</button>
                        </div>
                    </div>
                    <div class="card-body">
                        @foreach($permissions as $module => $perms)
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <h6 class="text-uppercase text-primary fw-bold mb-0" style="font-size:.8rem">
                                    <i class="bi bi-folder me-1"></i>{{ ucfirst($module) }}
                                </h6>
                                <div class="flex-grow-1" style="height:1px;background:#e3e6f0"></div>
                            </div>
                            <div class="row g-2">
                                @foreach($perms as $perm)
                                <div class="col-md-3 col-sm-4 col-6">
                                    <div class="form-check">
                                        <input class="form-check-input perm-check" type="checkbox"
                                               name="permissions[]" value="{{ $perm->name }}"
                                               id="perm_{{ $perm->id }}"
                                               {{ in_array($perm->name, $rolePermissions ?? []) || old('permissions') && in_array($perm->name, old('permissions',[])) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="perm_{{ $perm->id }}">
                                            {{ $perm->name }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$('#selectAll').on('click', () => $('.perm-check').prop('checked', true));
$('#deselectAll').on('click', () => $('.perm-check').prop('checked', false));
</script>
@endpush
