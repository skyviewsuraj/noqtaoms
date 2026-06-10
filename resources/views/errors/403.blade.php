@extends('admin.layouts.app')
@section('title', '403 — Forbidden')
@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height:60vh">
    <div class="text-center">
        <div class="display-1 fw-bold text-danger">403</div>
        <h3 class="fw-bold">Access Denied</h3>
        <p class="text-muted">You do not have permission to access this page.</p>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mt-2">
            <i class="bi bi-house me-1"></i> Back to Dashboard
        </a>
    </div>
</div>
@endsection
