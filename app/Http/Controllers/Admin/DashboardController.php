<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Pelatih;
use App\Models\SesiAbsensi;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $aktif = fn (string $tipe) => Anggota::where('tipe', $tipe)
            ->whereHas('user', fn ($q) => $q->where('status', 'aktif'))->count();

        $sesiTerakhir = SesiAbsensi::withCount([
            'absensi as hadir_count' => fn ($q) => $q->where('status', 'hadir'),
            'absensi as total_count',
        ])->orderByDesc('tanggal')->limit(5)->get();

        return view('admin.dashboard', [
            'jumlahAnggota' => $aktif('anggota'),
            'jumlahAlumni' => $aktif('alumni'),
            'jumlahPelatih' => Pelatih::count(),
            'jumlahKegiatan' => Kegiatan::count(),
            'jumlahSesi' => SesiAbsensi::count(),
            'pending' => User::where('role', 'anggota')->where('status', 'pending')->count(),
            'sesiTerakhir' => $sesiTerakhir,
        ]);
    }
}
