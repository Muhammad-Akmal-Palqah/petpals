<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi')->unique();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('caretaker_id')->constrained('caretakers')->cascadeOnDelete();
            $table->foreignId('pet_id')->constrained('pets')->cascadeOnDelete();
            $table->enum('jenis_layanan', ['DAYCARE', 'MENGINAP']);
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->integer('durasi_hari');
            $table->decimal('tarif_harian', 12, 2);
            $table->decimal('biaya_layanan', 12, 2)->default(0);
            $table->decimal('total_biaya', 12, 2);
            $table->decimal('komisi_platform', 12, 2)->default(0);
            $table->text('instruksi_khusus')->nullable();
            $table->string('kontak_darurat_nama');
            $table->string('kontak_darurat_hp', 20);
            $table->enum('status', [
                'MENUNGGU_PERSETUJUAN',
                'DISETUJUI',
                'DITOLAK',
                'MENUNGGU_VERIFIKASI',
                'LUNAS',
                'ACTIVE',
                'COMPLETED',
                'CANCELLED',
            ])->default('MENUNGGU_PERSETUJUAN');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};