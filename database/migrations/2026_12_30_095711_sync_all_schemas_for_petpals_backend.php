<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =================================================================
        // 1. TABEL PETS (Selaraskan kolom ke PemilikController & Pet Model)
        // =================================================================
        if (Schema::hasColumn('pets', 'owner_id') && ! Schema::hasColumn('pets', 'user_id')) {
            DB::statement('ALTER TABLE `pets` CHANGE `owner_id` `user_id` BIGINT UNSIGNED NOT NULL');
        }
        if (Schema::hasColumn('pets', 'spesies') && ! Schema::hasColumn('pets', 'jenis')) {
            DB::statement("ALTER TABLE `pets` CHANGE `spesies` `jenis` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kucing'");
        }
        if (Schema::hasColumn('pets', 'usia') && ! Schema::hasColumn('pets', 'umur')) {
            DB::statement("ALTER TABLE `pets` CHANGE `usia` `umur` VARCHAR(50) COLLATE utf8mb4_unicode_ci NULL");
        }
        if (Schema::hasColumn('pets', 'berat_kg') && ! Schema::hasColumn('pets', 'berat_badan')) {
            DB::statement("ALTER TABLE `pets` CHANGE `berat_kg` `berat_badan` DECIMAL(6,2) NULL");
        }
        if (Schema::hasColumn('pets', 'riwayat_vaksin') && ! Schema::hasColumn('pets', 'status_vaksin')) {
            DB::statement("ALTER TABLE `pets` CHANGE `riwayat_vaksin` `status_vaksin` VARCHAR(100) COLLATE utf8mb4_unicode_ci NULL");
        }
        if (Schema::hasColumn('pets', 'karakter_khusus') && ! Schema::hasColumn('pets', 'catatan_khusus')) {
            DB::statement("ALTER TABLE `pets` CHANGE `karakter_khusus` `catatan_khusus` TEXT COLLATE utf8mb4_unicode_ci NULL");
        }

        Schema::table('pets', function (Blueprint $table) {
            if (! Schema::hasColumn('pets', 'ras')) {
                $table->string('ras', 100)->nullable()->after('jenis');
            }
            if (! Schema::hasColumn('pets', 'foto_path')) {
                $table->string('foto_path', 255)->nullable();
            }
        });

        // =================================================================
        // 2. TABEL CARETAKERS (Selaraskan bio/deskripsi, kapasitas & nullable wajib)
        // =================================================================
        Schema::table('caretakers', function (Blueprint $table) {
            if (! Schema::hasColumn('caretakers', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('caretakers', 'kapasitas_maks')) {
                $table->unsignedInteger('kapasitas_maks')->default(3)->after('tarif_harian');
            }
            if (! Schema::hasColumn('caretakers', 'fasilitas')) {
                $table->text('fasilitas')->nullable()->after('kapasitas_maks');
            }
            if (! Schema::hasColumn('caretakers', 'rating_rata')) {
                $table->decimal('rating_rata', 3, 2)->default(5.00);
            }
        });

        // Salin isi kolom lama `bio` ke `deskripsi` jika `bio` tersedia
        if (Schema::hasColumn('caretakers', 'bio')) {
            DB::statement('UPDATE `caretakers` SET `deskripsi` = `bio` WHERE `deskripsi` IS NULL AND `bio` IS NOT NULL');
        }

        // Buat kolom awal menjadi nullable/ber-default agar firstOrCreate() profil baru tidak gagal
        if (Schema::hasColumn('caretakers', 'hewan_diterima')) {
            DB::statement("ALTER TABLE `caretakers` MODIFY `hewan_diterima` VARCHAR(100) COLLATE utf8mb4_unicode_ci NULL DEFAULT 'Kucing & Anjing'");
        }
        if (Schema::hasColumn('caretakers', 'jenis_layanan')) {
            DB::statement("ALTER TABLE `caretakers` MODIFY `jenis_layanan` VARCHAR(100) COLLATE utf8mb4_unicode_ci NULL DEFAULT 'DAYCARE,MENGINAP'");
        }
        if (Schema::hasColumn('caretakers', 'ktp_path')) {
            DB::statement("ALTER TABLE `caretakers` MODIFY `ktp_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci NULL");
        }
        if (Schema::hasColumn('caretakers', 'bio')) {
            DB::statement("ALTER TABLE `caretakers` MODIFY `bio` TEXT COLLATE utf8mb4_unicode_ci NULL");
        }

        // =================================================================
        // 3. TABEL BOOKINGS (Selaraskan kode_booking, tarif_per_hari, catatan_khusus)
        // =================================================================
        if (Schema::hasColumn('bookings', 'kode_reservasi') && ! Schema::hasColumn('bookings', 'kode_booking')) {
            DB::statement("ALTER TABLE `bookings` CHANGE `kode_reservasi` `kode_booking` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL");
        }
        if (Schema::hasColumn('bookings', 'tarif_harian') && ! Schema::hasColumn('bookings', 'tarif_per_hari')) {
            DB::statement("ALTER TABLE `bookings` CHANGE `tarif_harian` `tarif_per_hari` DECIMAL(12,2) NOT NULL DEFAULT 0");
        }
        if (Schema::hasColumn('bookings', 'instruksi_khusus') && ! Schema::hasColumn('bookings', 'catatan_khusus')) {
            DB::statement("ALTER TABLE `bookings` CHANGE `instruksi_khusus` `catatan_khusus` TEXT COLLATE utf8mb4_unicode_ci NULL");
        }
        if (Schema::hasColumn('bookings', 'jenis_layanan')) {
            DB::statement("ALTER TABLE `bookings` MODIFY `jenis_layanan` VARCHAR(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENGINAP'");
        }

        // Buat kolom kontak darurat lama menjadi nullable jika ada di tabel bookings
        foreach (['kontak_darurat_nama', 'kontak_darurat_hp', 'nama_kontak_darurat', 'no_hp_darurat', 'kontak_darurat'] as $emergencyCol) {
            if (Schema::hasColumn('bookings', $emergencyCol)) {
                DB::statement("ALTER TABLE `bookings` MODIFY `{$emergencyCol}` VARCHAR(150) COLLATE utf8mb4_unicode_ci NULL");
            }
        }

        // =================================================================
        // 4. TABEL PAYMENTS (Selaraskan bukti_path -> bukti_bayar_path & status)
        // =================================================================
        if (Schema::hasColumn('payments', 'bukti_path') && ! Schema::hasColumn('payments', 'bukti_bayar_path')) {
            DB::statement("ALTER TABLE `payments` CHANGE `bukti_path` `bukti_bayar_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci NULL");
        } elseif (! Schema::hasColumn('payments', 'bukti_bayar_path')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('bukti_bayar_path', 255)->nullable()->after('nominal');
            });
        }

        if (Schema::hasColumn('payments', 'status_verifikasi')) {
            DB::table('payments')->where('status_verifikasi', 'LUNAS')->update(['status_verifikasi' => 'TERVERIFIKASI']);
        }
    }

    public function down(): void
    {
        // Penyelarasan skema bersifat maju (forward-compatible)
    }
};