<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('caretaker_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caretaker_id')->constrained('caretakers')->cascadeOnDelete();
            $table->string('foto_path');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('caretaker_photos');
    }
};