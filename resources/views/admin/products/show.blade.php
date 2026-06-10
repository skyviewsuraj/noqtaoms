@extends('admin.layouts.app')
@section('title', $product->name)

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-box-seam me-2 text-primary"></i>{{ $product->name }}</h4>
    <div class="d-flex gap-2">
        @can('product.edit')
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        @endcan
        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>
<div class="px-3">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body p-4">
                    <img src="{{ $product->image_url }}" class="img-fluid rounded mb-3" style="max-height:200px;object-fit:contain">
                    <span class="badge bg-{{ $product->status === 'active' ? 'success' : 'danger' }} fs-6">
                        {{ ucfirst($product->status) }}
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header py-3">Product Details</div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr><th width="140">Product Name</th><td class="fw-bold fs-5">{{ $product->name }}</td></tr>
                        <tr><th>Product Code</th><td><code>{{ $product->code }}</code></td></tr>
                        <tr><th>Category</th><td>{{ $product->category?->name ?? '—' }}</td></tr>
                        <tr><th>Price</th><td class="fw-bold text-primary fs-5">₹{{ number_format($product->price, 2) }}</td></tr>
                        <tr><th>Description</th><td>{{ $product->description ?? '—' }}</td></tr>
                        <tr><th>Created</th><td>{{ $product->created_at->format('d M Y, H:i') }}</td></tr>
                        <tr><th>Last Updated</th><td>{{ $product->updated_at->format('d M Y, H:i') }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
