<?php

namespace App\Http\Requests\Book;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // the route already requires a token (auth:sanctum)
    }

    public function rules(): array
    {
        return [
            /**
             * ID of an existing author.
             * @example 1
             */
            'author_id' => ['required', 'integer', 'exists:authors,id'],

            /** @example Clean Code */
            'title' => ['required', 'string', 'max:255'],

            /**
             * ISBN-10 or ISBN-13. Digits and dashes only. Must be unique.
             * @example 978-0132350884
             */
            'isbn' => ['required', 'string', 'regex:/^[0-9-]{10,17}$/', 'unique:books,isbn'],

            /** @example technology */
            'genre' => ['required', Rule::in(Book::GENRES)],

            /** @example 2008 */
            'published_year' => ['required', 'integer', 'min:1000', 'max:'.date('Y')],

            /** @example 464 */
            'pages' => ['nullable', 'integer', 'min:1', 'max:10000'],

            /** @example A handbook of agile software craftsmanship. */
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
