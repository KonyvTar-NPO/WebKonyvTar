<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('authors', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->uuid('id')->primary();
            $table->string('name')->index();
        });

        Schema::create('publishers', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->uuid('id')->primary();
            $table->string('name')->index();
        });

        Schema::create('books', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->string('isbn', 20)->primary();
            $table->string('title', 500)->index();
            $table->uuid('author_id')->nullable();
            $table->uuid('publisher_id')->nullable();
            $table->year('publication_year')->nullable();
            $table->string('genre', 100)->nullable()->index();
            $table->dateTime('created_at')->useCurrent();

            $table->foreign('author_id')->references('id')->on('authors')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('publisher_id')->references('id')->on('publishers')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('authors_books', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->uuid('author_id');
            $table->string('book_isbn', 20);

            $table->primary(['author_id', 'book_isbn']);
            $table->foreign('author_id')->references('id')->on('authors')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('book_isbn')->references('isbn')->on('books')
                ->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('authors_books');
        Schema::dropIfExists('books');
        Schema::dropIfExists('publishers');
        Schema::dropIfExists('authors');
    }
};
