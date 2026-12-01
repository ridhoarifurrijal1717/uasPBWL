<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Pelatih;
use Illuminate\View\View;

class PublikController extends Controller
{
    public function beranda(): View
    {
        $aktif = fn (string $tipe) => Anggota::where('tipe', $tipe)
            ->whereHas('user', fn ($q) => $q->where('status', 'aktif'))->count();

        return view('publik.beranda', [
            'jumlahAnggota' => $aktif('anggota'),
            'jumlahAlumni' => $aktif('alumni'),
            'jumlahPelatih' => Pelatih::count(),
        ]);
    }

    public function pelatih(): View
    {
        return view('publik.pelatih', ['daftar' => Pelatih::orderBy('nama')->get()]);
    }

    public function dokumentasi(): View
    {
        return view('publik.dokumentasi', [
            'daftar' => Kegiatan::latest('tanggal')->latest('id')->paginate(12),
        ]);
    }
}
