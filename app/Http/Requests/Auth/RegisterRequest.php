<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // anyone can register
    }

    public function rules(): array
    {
        return [
            /**
             * Full name of the user.
             * @example Baxan Hamid
             */
            'name' => ['required', 'string', 'max:255'],

            /**
             * Must be unique.
             * @example baxan@library.test
             */
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],

            /**
             * At least 8 characters. Send the same value in password_confirmation.
             * @example password123
             */
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
