<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            // Relasi 1-1: satu akun users memiliki satu profil anggota
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('tipe', ['anggota', 'alumni'])->default('anggota');
            $table->string('nomor_telepon', 30)->nullable();
            $table->string('foto')->nullable();
            $table->string('pangkat', 80);
            $table->string('asal_sekolah', 160);
            $table->string('kelas', 50)->nullable();
            $table->string('tahun_lulus', 10)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->text('alasan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
