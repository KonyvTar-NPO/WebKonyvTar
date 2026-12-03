<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_dictionary', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->enum('type', ['reminder', 'overdue', 'return_confirmed'])->primary();
            $table->text('message');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');

            $table->uuid('id')->primary();
            $table->uuid('borrowing_id');
            $table->enum('type', ['reminder', 'overdue', 'return_confirmed']);
            $table->enum('channel', ['email', 'sms']);
            $table->timestamp('scheduled_at')->useCurrent();
            $table->timestamp('sent_at')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');

            $table->index(['status', 'scheduled_at']);
            $table->foreign('borrowing_id')->references('id')->on('borrowings')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('type')->references('type')->on('notification_dictionary')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('notification_dictionary');
    }
};
