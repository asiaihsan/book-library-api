<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    // Valid data for creating a book.
    private function validBookData(Author $author): array
    {
        return [
            'author_id' => $author->id,
            'title' => 'Clean Code',
            'isbn' => '978-0132350884',
            'genre' => 'technology',
            'published_year' => 2008,
            'pages' => 464,
            'description' => 'A handbook of agile software craftsmanship.',
        ];
    }

    public function test_anyone_can_list_books_with_pagination(): void
    {
        Book::factory(15)->create();

        $this->getJson('/api/books?per_page=5')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.total', 15)
            ->assertJsonPath('meta.per_page', 5)
            ->assertJsonStructure([
                'data' => [['id', 'title', 'isbn', 'genre', 'published_year', 'author' => ['id', 'name']]],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);
    }

    public function test_books_can_be_filtered_by_author_and_sorted_by_title(): void
    {
        $author = Author::factory()->create();
        Book::factory()->create(['author_id' => $author->id, 'title' => 'Banana']);
        Book::factory()->create(['author_id' => $author->id, 'title' => 'Apple']);
        Book::factory(3)->create(); // books of other authors

        $response = $this->getJson("/api/books?author_id={$author->id}&sort=title")->assertOk();

        $this->assertSame(['Apple', 'Banana'], array_column($response->json('data'), 'title'));
    }

    public function test_invalid_filter_returns_422(): void
    {
        $this->getJson('/api/books?sort=price')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sort']);
    }

    public function test_anyone_can_view_one_book_and_missing_book_returns_404(): void
    {
        $book = Book::factory()->create();

        $this->getJson("/api/books/{$book->id}")
            ->assertOk()
            ->assertJsonPath('data.title', $book->title);

        $this->getJson('/api/books/99999')
            ->assertNotFound()
            ->assertJson(['message' => 'Resource not found.']);
    }

    public function test_guest_cannot_create_a_book(): void
    {
        $author = Author::factory()->create();

        $this->postJson('/api/books', $this->validBookData($author))
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated. Please send a valid Bearer token.']);
    }

    public function test_logged_in_user_can_create_a_book(): void
    {
        $user = User::factory()->create();
        $author = Author::factory()->create();
        Sanctum::actingAs($user); // acts as if a valid token was sent

        $this->postJson('/api/books', $this->validBookData($author))
            ->assertCreated()
            ->assertJsonPath('data.title', 'Clean Code')
            ->assertJsonPath('data.owner_id', $user->id)
            ->assertJsonPath('data.author.id', $author->id);

        $this->assertDatabaseHas('books', ['isbn' => '978-0132350884', 'user_id' => $user->id]);
    }

    public function test_creating_a_book_with_invalid_data_returns_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/books', ['title' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['author_id', 'title', 'isbn', 'genre', 'published_year']);
    }

    public function test_owner_can_update_a_book(): void
    {
        $owner = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $owner->id]);
        Sanctum::actingAs($owner);

        $this->putJson("/api/books/{$book->id}", ['title' => 'New Title'])
            ->assertOk()
            ->assertJsonPath('data.title', 'New Title');
    }

    public function test_other_user_cannot_update_or_delete_the_book(): void
    {
        $book = Book::factory()->create(); // owned by another user
        Sanctum::actingAs(User::factory()->create());

        $this->putJson("/api/books/{$book->id}", ['title' => 'Hacked'])
            ->assertForbidden()
            ->assertJson(['message' => 'You can only update books that you added.']);

        $this->deleteJson("/api/books/{$book->id}")->assertForbidden();

        $this->assertDatabaseHas('books', ['id' => $book->id, 'title' => $book->title]);
    }

    public function test_owner_can_delete_a_book(): void
    {
        $owner = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $owner->id]);
        Sanctum::actingAs($owner);

        $this->deleteJson("/api/books/{$book->id}")->assertNoContent();

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_author_page_includes_their_books(): void
    {
        $author = Author::factory()->create();
        Book::factory(2)->create(['author_id' => $author->id]);

        $this->getJson("/api/authors/{$author->id}")
            ->assertOk()
            ->assertJsonCount(2, 'data.books');
    }
}
