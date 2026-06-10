<?php

namespace App\Http\Requests\Order;

// UpdateOrderRequest reuses the same rules as StoreOrderRequest
class UpdateOrderRequest extends StoreOrderRequest
{
    public function authorize(): bool
    {
        return true;
    }
}
