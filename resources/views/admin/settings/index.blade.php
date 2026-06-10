@extends('admin.layouts.app')
@section('title', 'Settings')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-gear me-2 text-primary"></i>Website Settings</h4>
</div>

<div class="px-3">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            {{-- General Settings --}}
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header py-3"><i class="bi bi-globe me-2"></i>General Settings</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Website Name <span class="text-danger">*</span></label>
                            <input type="text" name="website_name" class="form-control @error('website_name') is-invalid @enderror"
                                   value="{{ old('website_name', $settings['website_name'] ?? '') }}" required>
                            @error('website_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Website Logo</label>
                            @if(!empty($settings['website_logo']))
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$settings['website_logo']) }}" height="50" class="border rounded p-1">
                            </div>
                            @endif
                            <input type="file" name="website_logo" class="form-control" accept="image/*">
                            <div class="form-text">PNG, JPG, SVG — max 2MB. Recommended: 200×50px</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Favicon</label>
                            @if(!empty($settings['favicon']))
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$settings['favicon']) }}" height="32" class="border rounded p-1">
                            </div>
                            @endif
                            <input type="file" name="favicon" class="form-control" accept="image/png,image/x-icon">
                            <div class="form-text">PNG or ICO — max 512KB. 32×32px recommended.</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header py-3"><i class="bi bi-telephone me-2"></i>Contact Information</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror"
                                   value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" placeholder="info@example.com">
                            @error('contact_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mobile Number</label>
                            <input type="text" name="contact_mobile" class="form-control @error('contact_mobile') is-invalid @enderror"
                                   value="{{ old('contact_mobile', $settings['contact_mobile'] ?? '') }}" placeholder="+91 XXXXX XXXXX">
                            @error('contact_mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea name="contact_address" class="form-control" rows="3"
                                      placeholder="Full address...">{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Theme Settings --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header py-3"><i class="bi bi-palette me-2"></i>Theme / Color Settings</div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach([
                                'primary_color'   => ['Primary Color',   'Main button & link color'],
                                'secondary_color' => ['Secondary Color', 'Accent & success color'],
                                'sidebar_color'   => ['Sidebar Color',   'Sidebar background'],
                                'navbar_color'    => ['Navbar Color',    'Top navigation background'],
                            ] as $key => [$label, $hint])
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">{{ $label }}</label>
                                <div class="input-group">
                                    <input type="color" name="{{ $key }}" class="form-control form-control-color"
                                           value="{{ old($key, $settings[$key] ?? '#4e73df') }}"
                                           oninput="document.getElementById('{{ $key }}_text').value=this.value"
                                           style="width:48px;padding:2px">
                                    <input type="text" id="{{ $key }}_text" class="form-control"
                                           value="{{ old($key, $settings[$key] ?? '#4e73df') }}"
                                           oninput="document.querySelector('[name={{ $key }}]').value=this.value"
                                           placeholder="#4e73df">
                                </div>
                                <div class="form-text">{{ $hint }}</div>
                            </div>
                            @endforeach
                        </div>

                        <div class="alert alert-info mt-3 py-2 small">
                            <i class="bi bi-info-circle me-2"></i>
                            Color changes take effect immediately on save. The sidebar, navbar, and buttons will update dynamically.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Save Settings
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
