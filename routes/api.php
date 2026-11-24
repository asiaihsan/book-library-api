<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;

/*
| Every route here gets the "/api" prefix automatically.
| Scramble documents all routes that start with "api" (see config/scramble.php).
*/

// ---------- Public routes (no token needed) ----------
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show']);

Route::get('/authors', [AuthorController::class, 'index']);
Route::get('/authors/{author}', [AuthorController::class, 'show']);

// ---------- Protected routes (Bearer token required) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // POST /books, PUT|PATCH /books/{book}, DELETE /books/{book}
    Route::apiResource('books', BookController::class)->except(['index', 'show']);

    // POST /authors, PUT|PATCH /authors/{author}, DELETE /authors/{author}
    Route::apiResource('authors', AuthorController::class)->except(['index', 'show']);
});
