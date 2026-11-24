<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Book\IndexBookRequest;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

/**
 * Browse and manage books.
 */
#[Group('Books', weight: 1)]
class BookController extends Controller
{
    /**
     * List books.
     *
     * Returns a paginated list of books with their authors.
     * You can filter by `search`, `author_id`, `genre`, `year_from`, `year_to`
     * and sort with `sort` (use `-` for descending, for example `-published_year`).
     *
     * @unauthenticated
     */
    public function index(IndexBookRequest $request): AnonymousResourceCollection
    {
        // "-published_year" -> column "published_year", direction "desc"
        $sort = $request->validated('sort') ?? '-created_at';
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        $books = Book::query()
            ->with('author') // eager load to avoid the N+1 problem
            ->when($request->validated('search'), fn ($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->when($request->validated('author_id'), fn ($q, $authorId) => $q->where('author_id', $authorId))
            ->when($request->validated('genre'), fn ($q, $genre) => $q->where('genre', $genre))
            ->when($request->validated('year_from'), fn ($q, $year) => $q->where('published_year', '>=', $year))
            ->when($request->validated('year_to'), fn ($q, $year) => $q->where('published_year', '<=', $year))
            ->orderBy($column, $direction)
            ->orderBy('id') // stable order when values are equal
            ->paginate((int) ($request->validated('per_page') ?? 10))
            ->withQueryString(); // keep filters in the "next page" links

        return BookResource::collection($books);
    }

    /**
     * Show one book.
     *
     * @unauthenticated
     */
    public function show(Book $book): BookResource
    {
        return new BookResource($book->load('author'));
    }

    /**
     * Create a book.
     *
     * The logged-in user becomes the owner of the book.
     */
    public function store(StoreBookRequest $request): BookResource
    {
        $book = $request->user()->books()->create($request->validated());

        /** @status 201 */
        return new BookResource($book->load('author'));
    }

    /**
     * Update a book.
     *
     * Only the owner of the book can update it. Send only the fields you want to change.
     */
    public function update(UpdateBookRequest $request, Book $book): BookResource
    {
        Gate::authorize('update', $book); // 403 if not the owner

        $book->update($request->validated());

        return new BookResource($book->load('author'));
    }

    /**
     * Delete a book.
     *
     * Only the owner of the book can delete it.
     */
    public function destroy(Book $book): Response
    {
        Gate::authorize('delete', $book); // 403 if not the owner

        $book->delete();

        return response()->noContent(); // 204
    }
}
