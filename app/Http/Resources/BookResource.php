<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The JSON shape of one book. Only these fields are sent to the client.
 *
 * @mixin \App\Models\Book
 */
class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,

            /**
             * ISBN-10 or ISBN-13.
             * @example 978-0132350884
             */
            'isbn' => $this->isbn,

            /** @example technology */
            'genre' => $this->genre,

            'published_year' => $this->published_year,
            'pages' => $this->pages,
            'description' => $this->description,

            // The author is included only when it was loaded with ->load('author').
            'author' => new AuthorResource($this->whenLoaded('author')),

            // ID of the user who added the book (the only user who can edit it).
            'owner_id' => $this->user_id,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
