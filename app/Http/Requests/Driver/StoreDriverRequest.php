<?php

namespace App\Http\Requests\Driver;

use Illuminate\Foundation\Http\FormRequest;

class StoreDriverRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $driverId = $this->route('driver')?->id;
        return [
            'name'    => ['required', 'string', 'max:255'],
            'mobile'  => ['required', 'string', 'max:20', "unique:drivers,mobile,{$driverId},id,deleted_at,NULL"],
            'gender'  => ['required', 'in:male,female,other'],
            'email'   => ['nullable', 'email', "unique:drivers,email,{$driverId},id,deleted_at,NULL"],
            'address' => ['nullable', 'string'],
            'status'  => ['required', 'in:active,inactive'],
            'photo'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
