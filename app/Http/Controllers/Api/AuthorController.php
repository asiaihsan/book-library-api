<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Author\StoreAuthorRequest;
use App\Http\Requests\Author\UpdateAuthorRequest;
use App\Http\Resources\AuthorResource;
use App\Models\Author;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * Authors and their books.
 */
#[Group('Authors', weight: 2)]
class AuthorController extends Controller
{
    /**
     * List authors.
     *
     * Each author includes `books_count`.
     *
     * @unauthenticated
     */
    public function index(): AnonymousResourceCollection
    {
        $authors = Author::query()
            ->withCount('books')
            ->orderBy('name')
            ->paginate(10);

        return AuthorResource::collection($authors);
    }

    /**
     * Show one author with all their books.
     *
     * @unauthenticated
     */
    public function show(Author $author): AuthorResource
    {
        return new AuthorResource($author->load('books'));
    }

    /**
     * Create an author.
     */
    public function store(StoreAuthorRequest $request): AuthorResource
    {
        $author = Author::create($request->validated());

        /** @status 201 */
        return new AuthorResource($author);
    }

    /**
     * Update an author.
     */
    public function update(UpdateAuthorRequest $request, Author $author): AuthorResource
    {
        $author->update($request->validated());

        return new AuthorResource($author);
    }

    /**
     * Delete an author.
     *
     * Warning: this also deletes all books of this author.
     */
    public function destroy(Author $author): Response
    {
        $author->delete();

        return response()->noContent();
    }
}
