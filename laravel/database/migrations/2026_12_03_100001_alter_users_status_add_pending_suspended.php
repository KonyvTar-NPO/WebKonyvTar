<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * konyvtar (1).sql has users.status = active|inactive|banned (default active).
 * KonyvTar.sql additionally needs pending|suspended. The existing values and
 * default are kept; the new values are appended.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `users` MODIFY `status`
            ENUM('active','inactive','banned','pending','suspended')
            COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        DB::table('users')->whereIn('status', ['pending', 'suspended'])->update(['status' => 'inactive']);

        DB::statement("ALTER TABLE `users` MODIFY `status`
            ENUM('active','inactive','banned')
            COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active'");
    }
};
