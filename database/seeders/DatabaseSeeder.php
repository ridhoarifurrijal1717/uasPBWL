<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Pelatih;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin: username Satlantang | password Satlantang0987654321
        User::updateOrCreate(
            ['username' => 'Satlantang'],
            [
                'nama' => 'Super Admin',
                'password' => 'Satlantang0987654321', // di-hash otomatis oleh cast 'hashed'
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        // Contoh data anggota (password: anggota123)
        $contoh = [
            ['budi', 'Budi Santoso', 'L', 'Tutwuri 1', 'SMA Negeri 1 Medan', 'XI IPA 2'],
            ['siti', 'Siti Aisyah', 'P', 'Pasbar', 'SMA Negeri 2 Medan', 'X IPS 1'],
            ['rizky', 'Rizky Pratama', 'L', 'Instruktur', 'SMK Negeri 1 Medan', 'XII TKJ 1'],
        ];
        foreach ($contoh as [$username, $nama, $jk, $pangkat, $sekolah, $kelas]) {
            if (User::where('username', $username)->exists()) {
                continue;
            }
            $u = User::create([
                'username' => $username,
                'nama' => $nama,
                'password' => 'anggota123',
                'role' => 'anggota',
                'status' => 'aktif',
            ]);
            Anggota::create([
                'user_id' => $u->id,
                'tipe' => 'anggota',
                'nomor_telepon' => '08123456789',
                'pangkat' => $pangkat,
                'asal_sekolah' => $sekolah,
                'kelas' => $kelas,
                'jenis_kelamin' => $jk,
                'tempat_lahir' => 'Medan',
                'tanggal_lahir' => '2008-05-17',
                'alamat' => 'Jl. Merdeka No. 1, Medan',
                'alasan' => 'Ingin belajar disiplin dan kepemimpinan.',
            ]);
        }

        if (Pelatih::count() === 0) {
            Pelatih::create([
                'nama' => 'Mr. Arif',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1990-08-17',
                'alamat' => 'Medan',
                'jabatan' => 'Pelatih Utama',
                'pengalaman' => 'Pelatih Paskibra 8 tahun',
                'keahlian' => 'Baris-berbaris, Kepemimpinan',
                'deskripsi' => 'Membina disiplin dan jiwa nasionalisme anggota Satlantang.',
            ]);
        }
    }
}
