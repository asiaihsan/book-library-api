<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Creates fake books for seeding and tests.
 *
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'author_id' => Author::factory(),   // creates an author if none is given
            'user_id' => User::factory(),       // creates an owner if none is given
            'title' => rtrim(fake()->sentence(3), '.'),
            'isbn' => fake()->unique()->isbn13(),
            'genre' => fake()->randomElement(Book::GENRES),
            'published_year' => fake()->numberBetween(1950, (int) date('Y')),
            'pages' => fake()->numberBetween(80, 900),
            'description' => fake()->paragraph(),
        ];
    }
}
