<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    use HasFactory;

    // Allowed genres. Used by validation, factories and the docs (shown as an enum).
    public const GENRES = [
        'fiction',
        'science',
        'history',
        'technology',
        'biography',
        'poetry',
    ];

    // Columns that can be mass-assigned. user_id is set by the controller, not the client.
    protected $fillable = [
        'author_id',
        'title',
        'isbn',
        'genre',
        'published_year',
        'pages',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'pages' => 'integer',
        ];
    }

    // Each book belongs to one author.
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    // The user who added the book. Only this user can update or delete it.
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
