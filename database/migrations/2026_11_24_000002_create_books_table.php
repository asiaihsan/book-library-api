<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            // Relationship: a book belongs to an author (deleting the author deletes the books).
            $table->foreignId('author_id')->constrained()->cascadeOnDelete();
            // The user who created the record (used for the 403 ownership check).
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('isbn', 17)->unique();
            $table->string('genre', 30)->index();
            $table->unsignedSmallInteger('published_year')->index();
            $table->unsignedSmallInteger('pages')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
