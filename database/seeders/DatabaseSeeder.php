<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run with: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        // Admin: can log in to the API and can open /docs/api in production.
        $admin = User::factory()->create([
            'name' => 'Library Admin',
            'email' => 'admin@library.test',
            'password' => 'password', // hashed automatically by the User model
        ]);

        // A normal user (useful to test the 403 "not your book" error).
        User::factory()->create([
            'name' => 'Demo Reader',
            'email' => 'reader@library.test',
            'password' => 'password',
        ]);

        // 10 authors, each with 3 books owned by the admin = 30 books.
        Author::factory(10)->create()->each(function (Author $author) use ($admin) {
            Book::factory(3)->create([
                'author_id' => $author->id,
                'user_id' => $admin->id,
            ]);
        });
    }
}
