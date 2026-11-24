<?php

namespace App\Http\Requests\Author;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            /** @example Robert Cecil Martin */
            'name' => ['sometimes', 'required', 'string', 'max:255'],

            /** @example United States */
            'country' => ['sometimes', 'nullable', 'string', 'max:100'],

            /** @example Known as "Uncle Bob". */
            'bio' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
