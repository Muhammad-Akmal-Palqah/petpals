<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama');
            $table->string('spesies');
            $table->string('ras')->nullable();
            $table->integer('usia');
            $table->decimal('berat_kg', 5, 2);
            $table->text('riwayat_vaksin')->nullable();
            $table->text('pola_makan')->nullable();
            $table->text('karakter_khusus')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};