<?php

namespace App\Http\Requests\Book;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Same fields as StoreBookRequest, but every field is optional ("sometimes"),
 * so the client can send only the fields it wants to change.
 */
class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ownership is checked in the controller with BookPolicy
    }

    public function rules(): array
    {
        return [
            /** @example 1 */
            'author_id' => ['sometimes', 'required', 'integer', 'exists:authors,id'],

            /** @example Clean Code (2nd Edition) */
            'title' => ['sometimes', 'required', 'string', 'max:255'],

            /** @example 978-0132350884 */
            'isbn' => [
                'sometimes', 'required', 'string', 'regex:/^[0-9-]{10,17}$/',
                // Unique, but ignore the book we are updating.
                Rule::unique('books', 'isbn')->ignore($this->route('book')),
            ],

            /** @example technology */
            'genre' => ['sometimes', 'required', Rule::in(Book::GENRES)],

            /** @example 2008 */
            'published_year' => ['sometimes', 'required', 'integer', 'min:1000', 'max:'.date('Y')],

            /** @example 480 */
            'pages' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:10000'],

            /** @example Updated description. */
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
