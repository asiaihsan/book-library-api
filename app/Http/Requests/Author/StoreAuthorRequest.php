<?php

namespace App\Http\Requests\Author;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            /** @example Robert C. Martin */
            'name' => ['required', 'string', 'max:255'],

            /** @example United States */
            'country' => ['nullable', 'string', 'max:100'],

            /** @example American software engineer and author. */
            'bio' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
