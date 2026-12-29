<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('bookings', 'status') && ! Schema::hasColumn('bookings', 'status_reservasi')) {
            DB::statement("ALTER TABLE `bookings` CHANGE `status` `status_reservasi` VARCHAR(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU_PERSETUJUAN'");
        } elseif (Schema::hasColumn('bookings', 'status_reservasi')) {
            DB::statement("ALTER TABLE `bookings` MODIFY `status_reservasi` VARCHAR(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU_PERSETUJUAN'");
        }

        // Selaraskan data lama (jika ada) ke format status bahasa Indonesia
        DB::table('bookings')->where('status_reservasi', 'ACTIVE')->update(['status_reservasi' => 'BERLANGSUNG']);
        DB::table('bookings')->where('status_reservasi', 'COMPLETED')->update(['status_reservasi' => 'SELESAI']);
        DB::table('bookings')->where('status_reservasi', 'CANCELLED')->update(['status_reservasi' => 'DIBATALKAN']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('bookings', 'status_reservasi') && ! Schema::hasColumn('bookings', 'status')) {
            DB::statement("ALTER TABLE `bookings` CHANGE `status_reservasi` `status` VARCHAR(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU_PERSETUJUAN'");
        }
    }
};