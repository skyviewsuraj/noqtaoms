@extends('admin.layouts.app')
@section('title', '404 — Not Found')
@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height:60vh">
    <div class="text-center">
        <div class="display-1 fw-bold text-warning">404</div>
        <h3 class="fw-bold">Page Not Found</h3>
        <p class="text-muted">The page you're looking for doesn't exist or has been moved.</p>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mt-2">
            <i class="bi bi-house me-1"></i> Back to Dashboard
        </a>
    </div>
</div>
@endsection
