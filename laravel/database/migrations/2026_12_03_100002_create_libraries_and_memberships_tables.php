<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libraries', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('qr_code_token')->unique();
            $table->uuid('admin_user_id')->nullable();

            $table->foreign('admin_user_id')->references('id')->on('users')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('library_memberships', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('library_id');
            $table->enum('status', ['active', 'suspended'])->default('active');
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['user_id', 'library_id']);
            $table->foreign('user_id')->references('id')->on('users')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('library_id')->references('id')->on('libraries')
                ->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_memberships');
        Schema::dropIfExists('libraries');
    }
};
