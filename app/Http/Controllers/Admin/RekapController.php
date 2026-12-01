<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\SesiAbsensi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekapController extends Controller
{
    public const NAMA_BULAN = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    public function index(Request $request): View
    {
        $bulan = (int) $request->query('bulan', now()->month);
        $tahun = (int) $request->query('tahun', now()->year);
        $bulan = ($bulan >= 1 && $bulan <= 12) ? $bulan : now()->month;
        $tahun = ($tahun >= 2000 && $tahun <= 2100) ? $tahun : now()->year;
        $tipe = in_array($request->query('tipe'), ['anggota', 'alumni'], true) ? $request->query('tipe') : null;

        $sesi = SesiAbsensi::whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan)->get();
        $absen = Absensi::whereIn('sesi_id', $sesi->pluck('id'))->get()->groupBy('anggota_id');

        $anggota = Anggota::with('user')
            ->when($tipe, fn ($q) => $q->where('tipe', $tipe))
            ->whereHas('user', fn ($q) => $q->where('status', 'aktif'))
            ->get()
            ->sortBy(fn ($a) => $a->user->nama);

        $rekap = $anggota->map(function ($a) use ($sesi, $absen) {
            $bergabung = $a->created_at->copy()->startOfDay();
            $total = $sesi->filter(fn ($s) => $s->tanggal->gte($bergabung))->count();
            $mine = $absen->get($a->id, collect());
            $hadir = $mine->where('status', 'hadir')->count();
            $izin = $mine->where('status', 'izin')->count();
            $sakit = $mine->where('status', 'sakit')->count();

            return (object) [
                'nama' => $a->user->nama,
                'tipe' => $a->tipe,
                'pangkat' => $a->pangkat,
                'total' => $total,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpha' => max(0, $total - $hadir - $izin - $sakit),
                'persen' => $total ? (int) round($hadir / $total * 100) : 0,
            ];
        })->values();

        return view('admin.rekap', [
            'rekap' => $rekap,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'tipe' => $tipe,
            'totalSesi' => $sesi->count(),
            'namaBulan' => self::NAMA_BULAN,
        ]);
    }
}
