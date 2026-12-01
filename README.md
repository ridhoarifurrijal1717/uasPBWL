# SATLANTANG - Sistem Informasi Paskibra Berbasis Web

Sistem informasi pengelolaan organisasi Paskibra **SATLANTANG (Satuan Bulan Bintang)**:
data anggota & alumni, pelatih, dokumentasi kegiatan, serta absensi latihan (Rabu, Kamis, Sabtu).
Dibuat untuk UAS *Pemrograman Berbasis Web Lanjutan* (UINSU Medan, Semester Ganjil 2026/2027).

**Teknologi:** Laravel 13.x · PHP 8.3+ · MySQL/MariaDB · Bootstrap 5 (CDN)

## Studi Kasus
Pendataan anggota, pendaftaran, persetujuan, dan absensi latihan Paskibra yang sebelumnya
dikerjakan manual (buku/kertas). Sistem ini mengkomputerisasi seluruh prosesnya.

## Instalasi (XAMPP / Windows)
Prasyarat: PHP 8.3+, Composer, MySQL (XAMPP).

```bash
composer install
copy .env.example .env          # Linux/Mac: cp .env.example .env
php artisan key:generate
```
1. Buka phpMyAdmin, buat database kosong bernama **satlantang** (collation `utf8mb4_unicode_ci`).
2. Sesuaikan `DB_USERNAME` / `DB_PASSWORD` di `.env` bila perlu (XAMPP default: root, tanpa password).
3. Jalankan:
```bash
php artisan migrate --seed
php artisan serve
```
4. Buka http://localhost:8000

## Akun Bawaan
| Peran | Username | Password |
|-------|----------|----------|
| Admin | `Satlantang` | `Satlantang0987654321` |
| Anggota (contoh) | `budi`, `siti`, `rizky` | `anggota123` |

## Rancangan Database (7 tabel setelah migrasi, 6 tabel aplikasi saling berhubungan)
```
users (id, username*, nama, password, role, status)
  ├── 1:1  anggota (user_id FK -> users.id, tipe, pangkat, asal_sekolah, ...)
  │          └── 1:N absensi (anggota_id FK)
  ├── 1:N  kegiatan (diunggah_oleh FK -> users.id)
  └── 1:N  sesi_absensi (dibuat_oleh FK -> users.id)
             └── 1:N absensi (sesi_id FK)
pelatih (data portofolio pelatih)
```
Skema ada di `database/migrations/`.

## Pemenuhan Soal UAS
| No | Kriteria | Implementasi |
|----|----------|--------------|
| 1 | Database MySQL, min. 3 tabel berelasi | `users`, `anggota`, `sesi_absensi`, `absensi`, `kegiatan` (+ `pelatih`) dengan foreign key |
| 2 | Menu sesuai kebutuhan | Publik: Beranda, Pelatih, Dokumentasi, Login, Daftar. Admin: Dashboard, Data Anggota, Persetujuan, Pelatih, Dokumentasi, Absensi, Rekap. Anggota: Dashboard Saya |
| 3 | Login & Logout | `AuthController`, middleware `auth` + `role` (admin/anggota) |
| 4 | Input, tampil, edit, hapus | CRUD Anggota, Pelatih, Kegiatan, Absensi (+ upload foto) |
| 5 | GitHub | Lihat langkah di bawah |

## Upload ke GitHub
```bash
git init
git add .
git commit -m "SATLANTANG - Laravel 13"
git branch -M main
git remote add origin https://github.com/USERNAME/satlantang.git
git push -u origin main
```
Salin URL repository ke kolom e-learning. File `.env` dan folder `vendor` otomatis tidak ikut (ada di `.gitignore`).
