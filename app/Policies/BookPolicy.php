<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Who may change a book. Laravel finds this policy automatically
 * because of the name: App\Models\Book -> App\Policies\BookPolicy.
 */
class BookPolicy
{
    public function update(User $user, Book $book): Response
    {
        return $user->id === $book->user_id
            ? Response::allow()
            : Response::deny('You can only update books that you added.');
    }

    public function delete(User $user, Book $book): Response
    {
        return $user->id === $book->user_id
            ? Response::allow()
            : Response::deny('You can only delete books that you added.');
    }
}
