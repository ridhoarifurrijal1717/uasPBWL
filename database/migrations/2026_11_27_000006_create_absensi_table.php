<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            // Relasi: sesi_absensi 1-N absensi, anggota 1-N absensi
            $table->foreignId('sesi_id')->constrained('sesi_absensi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('anggota_id')->constrained('anggota')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('alpha');
            $table->timestamps();

            $table->unique(['sesi_id', 'anggota_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
