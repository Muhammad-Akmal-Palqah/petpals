<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Selaraskan kolom status -> status_verifikasi
        if (Schema::hasColumn('payments', 'status') && ! Schema::hasColumn('payments', 'status_verifikasi')) {
            DB::statement("ALTER TABLE `payments` CHANGE `status` `status_verifikasi` VARCHAR(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU'");
        } elseif (Schema::hasColumn('payments', 'status_pembayaran') && ! Schema::hasColumn('payments', 'status_verifikasi')) {
            DB::statement("ALTER TABLE `payments` CHANGE `status_pembayaran` `status_verifikasi` VARCHAR(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU'");
        } elseif (Schema::hasColumn('payments', 'status_verifikasi')) {
            DB::statement("ALTER TABLE `payments` MODIFY `status_verifikasi` VARCHAR(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU'");
        } else {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('status_verifikasi', 30)->default('MENUNGGU');
            });
        }

        // 2. Selaraskan kolom bukti_bayar_path jika masih memakai nama lama
        foreach (['bukti_pembayaran', 'bukti_transfer', 'bukti_bayar'] as $oldProofCol) {
            if (Schema::hasColumn('payments', $oldProofCol) && ! Schema::hasColumn('payments', 'bukti_bayar_path')) {
                DB::statement("ALTER TABLE `payments` CHANGE `{$oldProofCol}` `bukti_bayar_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci NULL");
                break;
            }
        }

        // 3. Selaraskan kolom metode_pembayaran & nominal jika memakai nama singkat
        if (Schema::hasColumn('payments', 'metode') && ! Schema::hasColumn('payments', 'metode_pembayaran')) {
            DB::statement("ALTER TABLE `payments` CHANGE `metode` `metode_pembayaran` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'QRIS'");
        }
        if (Schema::hasColumn('payments', 'jumlah') && ! Schema::hasColumn('payments', 'nominal')) {
            DB::statement("ALTER TABLE `payments` CHANGE `jumlah` `nominal` DECIMAL(12,2) NOT NULL DEFAULT 0");
        }

        // 4. Pastikan kolom catatan_admin tersedia untuk alasan penolakan verifikator
        if (Schema::hasColumn('payments', 'catatan') && ! Schema::hasColumn('payments', 'catatan_admin')) {
            DB::statement("ALTER TABLE `payments` CHANGE `catatan` `catatan_admin` TEXT COLLATE utf8mb4_unicode_ci NULL");
        } elseif (! Schema::hasColumn('payments', 'catatan_admin')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->text('catatan_admin')->nullable()->after('status_verifikasi');
            });
        }

        // Normalisasi nilai status lama (jika ada data seeder berbahasa Inggris)
        DB::table('payments')->where('status_verifikasi', 'PENDING')->update(['status_verifikasi' => 'MENUNGGU']);
        DB::table('payments')->whereIn('status_verifikasi', ['VERIFIED', 'APPROVED', 'PAID'])->update(['status_verifikasi' => 'TERVERIFIKASI']);
        DB::table('payments')->where('status_verifikasi', 'REJECTED')->update(['status_verifikasi' => 'DITOLAK']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('payments', 'status_verifikasi') && ! Schema::hasColumn('payments', 'status')) {
            DB::statement("ALTER TABLE `payments` CHANGE `status_verifikasi` `status` VARCHAR(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU'");
        }
    }
};