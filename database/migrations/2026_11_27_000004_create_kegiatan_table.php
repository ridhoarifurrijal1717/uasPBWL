<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 120);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal');
            $table->string('foto');
            // Relasi 1-N: satu user (admin) mengunggah banyak kegiatan
            $table->foreignId('diunggah_oleh')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
