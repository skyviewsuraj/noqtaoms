@extends('admin.layouts.app')
@section('title', '500 — Server Error')
@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height:60vh">
    <div class="text-center">
        <div class="display-1 fw-bold text-danger">500</div>
        <h3 class="fw-bold">Server Error</h3>
        <p class="text-muted">Something went wrong on our end. Please try again later.</p>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mt-2">
            <i class="bi bi-house me-1"></i> Back to Dashboard
        </a>
    </div>
</div>
@endsection
