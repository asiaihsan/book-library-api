<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Query string rules for GET /api/books.
 * Because the route is GET, Scramble documents these as query parameters.
 */
class IndexBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            /**
             * Search text inside the book title.
             * @example laravel
             */
            'search' => ['nullable', 'string', 'max:100'],

            /**
             * Show only books of this author.
             * @example 1
             */
            'author_id' => ['nullable', 'integer', 'exists:authors,id'],

            /**
             * Show only books of this genre.
             * @example technology
             */
            'genre' => ['nullable', Rule::in(\App\Models\Book::GENRES)],

            /**
             * Books published in this year or later.
             * @example 2000
             */
            'year_from' => ['nullable', 'integer', 'min:1000', 'max:9999'],

            /**
             * Books published in this year or earlier.
             * @example 2024
             */
            'year_to' => ['nullable', 'integer', 'min:1000', 'max:9999'],

            /**
             * Sort field. Add "-" in front for descending order.
             * @default -created_at
             * @example -published_year
             */
            'sort' => ['nullable', Rule::in([
                'title', '-title',
                'published_year', '-published_year',
                'created_at', '-created_at',
            ])],

            /**
             * Number of books per page (1 to 50).
             * @default 10
             * @example 5
             */
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],

            /**
             * Page number.
             * @default 1
             * @example 2
             */
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
