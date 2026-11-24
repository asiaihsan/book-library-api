<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Scramble reads this class to build the "AuthorResource" schema in the docs.
 * The @mixin line tells Scramble (and your IDE) which model is behind $this.
 *
 * @mixin \App\Models\Author
 */
class AuthorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'country' => $this->country,
            'bio' => $this->bio,

            /**
             * Number of books by this author. Present only in the authors list.
             * @var int
             */
            'books_count' => $this->whenCounted('books'),

            // Books by this author. Present only in GET /api/authors/{author}.
            'books' => BookResource::collection($this->whenLoaded('books')),

            'created_at' => $this->created_at,
        ];
    }
}
