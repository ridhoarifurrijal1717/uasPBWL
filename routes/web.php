<?php

use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\PelatihController;
use App\Http\Controllers\Admin\RekapController;
use App\Http\Controllers\Anggota\PortalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublikController;
use Illuminate\Support\Facades\Route;

// ---------- Halaman publik ----------
Route::get('/', [PublikController::class, 'beranda'])->name('beranda');
Route::get('/pelatih', [PublikController::class, 'pelatih'])->name('pelatih');
Route::get('/dokumentasi', [PublikController::class, 'dokumentasi'])->name('dokumentasi');

// ---------- Login, registrasi (tamu) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.proses');
});

// ---------- Logout & pengarah dashboard (harus login) ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
});

// ---------- Panel Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota']);
    Route::patch('anggota/{anggota}/status', [AnggotaController::class, 'setStatus'])->name('anggota.status');

    Route::resource('pelatih', PelatihController::class)->except('show')->parameters(['pelatih' => 'pelatih']);
    Route::resource('kegiatan', KegiatanController::class)->except('show')->parameters(['kegiatan' => 'kegiatan']);
    Route::resource('absensi', AbsensiController::class)->except('show')->parameters(['absensi' => 'sesi']);

    Route::get('rekap', [RekapController::class, 'index'])->name('rekap');
});

// ---------- Area Anggota ----------
Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->name('anggota.')->group(function () {
    Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::post('/absen', [PortalController::class, 'absen'])->name('absen');
});
