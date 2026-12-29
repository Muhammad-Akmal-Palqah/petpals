<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pets', 'owner_id') && ! Schema::hasColumn('pets', 'user_id')) {
            DB::statement('ALTER TABLE `pets` CHANGE `owner_id` `user_id` BIGINT UNSIGNED NOT NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pets', 'user_id') && ! Schema::hasColumn('pets', 'owner_id')) {
            DB::statement('ALTER TABLE `pets` CHANGE `user_id` `owner_id` BIGINT UNSIGNED NOT NULL');
        }
    }
};