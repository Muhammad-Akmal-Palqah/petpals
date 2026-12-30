<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah media & sub-rating pada tabel reviews
        Schema::table('reviews', function (Blueprint $table) {
            if (! Schema::hasColumn('reviews', 'foto_path')) {
                $table->string('foto_path', 255)->nullable()->after('ulasan');
            }
            if (! Schema::hasColumn('reviews', 'sub_ratings')) {
                $table->json('sub_ratings')->nullable()->after('foto_path');
            }
        });

        // 2. Tambah kolom alasan_tolak & is_featured pada tabel caretakers
        Schema::table('caretakers', function (Blueprint $table) {
            if (! Schema::hasColumn('caretakers', 'alasan_tolak')) {
                $table->text('alasan_tolak')->nullable()->after('status_verifikasi');
            }
            if (! Schema::hasColumn('caretakers', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status_verifikasi');
            }
        });

        // 3. Samakan panjang kolom status_vaksin dengan validasi PemilikController (max:150)
        if (Schema::hasColumn('pets', 'status_vaksin')) {
            DB::statement("ALTER TABLE `pets` MODIFY `status_vaksin` VARCHAR(150) COLLATE utf8mb4_unicode_ci NULL");
        }
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['foto_path', 'sub_ratings']);
        });

        Schema::table('caretakers', function (Blueprint $table) {
            $table->dropColumn(['alasan_tolak', 'is_featured']);
        });
    }
};