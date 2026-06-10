@extends('admin.layouts.app')
@section('title', 'Edit Order')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h4><i class="bi bi-pencil me-2 text-primary"></i>Edit Order: {{ $order->order_number }}</h4>
    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="px-3">
    <form action="{{ route('admin.orders.update', $order) }}" method="POST" id="orderForm">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-xl-8">
                <div class="card mb-3">
                    <div class="card-header py-3"><i class="bi bi-info-circle me-2"></i>Order Information</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Order Date <span class="text-danger">*</span></label>
                                <input type="date" name="order_date" class="form-control"
                                       value="{{ old('order_date', $order->order_date->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control"
                                       value="{{ old('customer_name', $order->customer_name) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Customer Mobile <span class="text-danger">*</span></label>
                                <input type="text" name="customer_mobile" class="form-control"
                                       value="{{ old('customer_mobile', $order->customer_mobile) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Driver</label>
                                <select name="driver_id" class="form-select">
                                    <option value="">-- Select Driver --</option>
                                    @foreach($drivers as $d)
                                    <option value="{{ $d->id }}" {{ old('driver_id', $order->driver_id) == $d->id ? 'selected' : '' }}>
                                        {{ $d->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea name="notes" class="form-control" rows="1">{{ old('notes', $order->notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-box-seam me-2"></i>Order Items</span>
                        <button type="button" class="btn btn-sm btn-success" id="addProductRow">
                            <i class="bi bi-plus-lg me-1"></i>Add Item
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:40%">Product</th>
                                        <th style="width:15%">Unit Price</th>
                                        <th style="width:15%">Qty</th>
                                        <th style="width:20%">Total</th>
                                        <th style="width:10%"></th>
                                    </tr>
                                </thead>
                                <tbody id="productRows"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card sticky-top" style="top:80px">
                    <div class="card-header py-3"><i class="bi bi-receipt me-2"></i>Order Summary</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span id="summary-subtotal" class="fw-semibold">₹0.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold fs-5">Grand Total</span>
                            <span id="summary-total" class="fw-bold fs-5 text-primary">₹0.00</span>
                        </div>
                        <div class="mt-4 d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-2"></i>Update Order
                            </button>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<template id="productRowTemplate">
    <tr class="product-row">
        <td>
            <select name="products[__INDEX__][product_id]" class="form-select form-select-sm product-select" required>
                <option value="">-- Select Product --</option>
                @foreach($products as $product)
                <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                    {{ $product->name }} (₹{{ number_format($product->price, 2) }})
                </option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="products[__INDEX__][unit_price]" class="form-control form-control-sm unit-price" step="0.01" min="0" required></td>
        <td><input type="number" name="products[__INDEX__][quantity]" class="form-control form-control-sm qty" min="1" value="1" required></td>
        <td><input type="text" class="form-control form-control-sm row-total" readonly></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
let rowIndex = 0;
const existingItems = @json($order->items);

function addRow(productId = null, price = 0, qty = 1) {
    const template = document.getElementById('productRowTemplate').innerHTML;
    const html = template.replaceAll('__INDEX__', rowIndex++);
    const $row = $(html);
    $('#productRows').append($row);

    if (productId) {
        $row.find('.product-select').val(productId);
        $row.find('.unit-price').val(price);
        $row.find('.qty').val(qty);
    }
    updateTotals();
    return $row;
}

function updateTotals() {
    let subtotal = 0;
    $('.product-row').each(function () {
        const price = parseFloat($(this).find('.unit-price').val()) || 0;
        const qty   = parseInt($(this).find('.qty').val()) || 0;
        const total = price * qty;
        $(this).find('.row-total').val('₹' + total.toFixed(2));
        subtotal += total;
    });
    $('#summary-subtotal, #summary-total').text('₹' + subtotal.toFixed(2));
}

$(document).on('change', '.product-select', function () {
    const price = $(this).find(':selected').data('price') || 0;
    $(this).closest('tr').find('.unit-price').val(price);
    updateTotals();
});

$(document).on('input', '.unit-price, .qty', updateTotals);

$(document).on('click', '.remove-row', function () {
    if ($('.product-row').length > 1) {
        $(this).closest('tr').remove();
        updateTotals();
    }
});

$('#addProductRow').on('click', () => addRow());

// Load existing items
existingItems.forEach(item => addRow(item.product_id, item.unit_price, item.quantity));
if (existingItems.length === 0) addRow();
</script>
@endpush
