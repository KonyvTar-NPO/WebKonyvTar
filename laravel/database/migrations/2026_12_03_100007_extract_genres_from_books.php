<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Moves books.genre (free text) into its own genres table and replaces it
 * with books.genre_id (UUID FK). Existing genre values are preserved.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genres', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->uuid('id')->primary();
            $table->string('name', 100)->unique();
        });

        Schema::table('books', function (Blueprint $table) {
            $table->uuid('genre_id')->nullable()->after('publication_year');
        });

        // Copy the distinct existing genres and link the books to them.
        $genres = DB::table('books')
            ->whereNotNull('genre')
            ->where('genre', '!=', '')
            ->distinct()
            ->pluck('genre');

        foreach ($genres as $name) {
            $id = (string) Str::uuid();

            DB::table('genres')->insert(['id' => $id, 'name' => $name]);
            DB::table('books')->where('genre', $name)->update(['genre_id' => $id]);
        }

        Schema::table('books', function (Blueprint $table) {
            $table->foreign('genre_id')->references('id')->on('genres')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->dropIndex(['genre']);
            $table->dropColumn('genre');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('genre', 100)->nullable()->after('publication_year')->index();
        });

        DB::statement('UPDATE books b JOIN genres g ON g.id = b.genre_id SET b.genre = g.name');

        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['genre_id']);
            $table->dropColumn('genre_id');
        });

        Schema::dropIfExists('genres');
    }
};
