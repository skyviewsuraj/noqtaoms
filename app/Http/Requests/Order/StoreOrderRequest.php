<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'order_date'      => ['required', 'date'],
            'customer_name'   => ['required', 'string', 'max:255'],
            'customer_mobile' => ['required', 'string', 'max:20'],
            'driver_id'       => ['nullable', 'exists:drivers,id'],
            'notes'           => ['nullable', 'string'],
            'products'        => ['required', 'array', 'min:1'],
            'products.*.product_id'  => ['required', 'exists:products,id'],
            'products.*.quantity'    => ['required', 'integer', 'min:1'],
            'products.*.unit_price'  => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'products.required' => 'At least one product must be added.',
            'products.*.product_id.required' => 'Product is required.',
            'products.*.quantity.required' => 'Quantity is required.',
        ];
    }
}
