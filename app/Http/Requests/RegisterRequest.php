<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:system.users,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:system.users,phone'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => __('auth.err_email_taken'),
            'phone.unique' => __('auth.err_phone_taken'),
            'password.min' => __('auth.err_password_min'),
        ];
    }
}
