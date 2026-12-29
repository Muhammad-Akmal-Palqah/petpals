<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('caretakers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->text('bio')->nullable();
            $table->text('alamat');
            $table->string('kota')->default('Bandung');
            $table->string('kecamatan');
            $table->decimal('tarif_harian', 12, 2);
            $table->string('hewan_diterima');
            $table->string('jenis_layanan');
            $table->string('ktp_path');
            $table->enum('status_verifikasi', ['MENUNGGU', 'TERVERIFIKASI', 'DITOLAK'])->default('MENUNGGU');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('verified_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->date('featured_until')->nullable();
            $table->decimal('rating_rata', 3, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('caretakers');
    }
};