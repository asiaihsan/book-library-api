<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            /** @example admin@library.test */
            'email' => ['required', 'string', 'email'],

            /** @example password */
            'password' => ['required', 'string'],

            /**
             * A name for this token, so the user can see which device it belongs to.
             * @example postman
             */
            'device_name' => ['nullable', 'string', 'max:100'],
        ];
    }
}
