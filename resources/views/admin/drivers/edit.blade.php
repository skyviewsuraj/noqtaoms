@extends('admin.layouts.app')
@section('title', isset($driver) ? 'Edit Driver' : 'Add Driver')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-truck me-2 text-primary"></i>{{ isset($driver) ? 'Edit Driver: '.$driver->name : 'Add New Driver' }}</h4>
</div>

<div class="px-3">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ isset($driver) ? route('admin.drivers.update', $driver) : route('admin.drivers.store') }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($driver)) @method('PUT') @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Driver Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $driver->name ?? '') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                       value="{{ old('mobile', $driver->mobile ?? '') }}" required>
                                @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $driver->email ?? '') }}">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
                                <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                    <option value="">-- Select --</option>
                                    <option value="male"   {{ old('gender', $driver->gender ?? '') === 'male'   ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $driver->gender ?? '') === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other"  {{ old('gender', $driver->gender ?? '') === 'other'  ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="active"   {{ old('status', $driver->status ?? 'active') === 'active'   ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $driver->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Address</label>
                                <textarea name="address" class="form-control" rows="2"
                                          placeholder="Full address...">{{ old('address', $driver->address ?? '') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Photo</label>
                                @if(isset($driver) && $driver->photo)
                                <div class="mb-2">
                                    <img src="{{ $driver->photo_url }}" height="60" class="rounded-circle border p-1">
                                </div>
                                @endif
                                <input type="file" name="photo" class="form-control" accept="image/*"
                                       onchange="previewImage(this, 'photoPreview')">
                                <img id="photoPreview" class="mt-2 rounded-circle" style="display:none;width:60px;height:60px;object-fit:cover">
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>{{ isset($driver) ? 'Update Driver' : 'Add Driver' }}
                            </button>
                            <a href="{{ route('admin.drivers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => $('#' + previewId).attr('src', e.target.result).show();
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
