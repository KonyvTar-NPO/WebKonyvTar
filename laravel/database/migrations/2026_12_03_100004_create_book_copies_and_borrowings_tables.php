<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_copies', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->string('inventory_code', 50)->primary();
            $table->string('isbn', 20);
            $table->uuid('library_id');
            $table->enum('book_condition', ['good', 'damaged', 'unusable'])->default('good');
            $table->enum('book_status', ['available', 'borrowed', 'unavailable'])->default('available');

            $table->index(['library_id', 'book_status']);
            $table->foreign('isbn')->references('isbn')->on('books')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('library_id')->references('id')->on('libraries')
                ->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('borrowings', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->uuid('id')->primary();
            $table->string('inventory_code', 50)->index();
            $table->uuid('user_id');
            $table->uuid('library_id');
            $table->uuid('librarian_id')->nullable();
            $table->date('borrowed_at');
            $table->date('due_date');
            $table->date('returned_at')->nullable();
            $table->enum('status', ['active', 'returned', 'overdue', 'lost'])->default('active');
            $table->boolean('notify_by_email')->default(true);

            $table->index(['library_id', 'status', 'due_date']);
            $table->foreign('inventory_code')->references('inventory_code')->on('book_copies')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('user_id')->references('id')->on('users')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('library_id')->references('id')->on('libraries')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('librarian_id')->references('id')->on('users')
                ->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
        Schema::dropIfExists('book_copies');
    }
};
