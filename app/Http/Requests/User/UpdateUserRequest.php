<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->route('user')->id;
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', "unique:users,email,{$userId},id,deleted_at,NULL"],
            'mobile'   => ['nullable', 'string', 'max:20', "unique:users,mobile,{$userId},id,deleted_at,NULL"],
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'status'   => ['required', 'in:active,inactive'],
            'role'     => ['required', 'exists:roles,name'],
        ];
    }
}
