<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\SesiAbsensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $profil = $user->anggota;

        $riwayat = collect();
        $ringkas = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'total' => 0, 'persen' => 0];
        $absenHariIni = null;

        if ($profil) {
            $mulai = $profil->created_at->copy()->startOfDay();
            $sesi = SesiAbsensi::whereDate('tanggal', '>=', $mulai->toDateString())->orderByDesc('tanggal')->get();
            $absen = Absensi::where('anggota_id', $profil->id)->get()->keyBy('sesi_id');

            $riwayat = $sesi->map(fn ($s) => (object) [
                'tanggal' => $s->tanggal,
                'hari' => $s->hari,
                'status' => $absen->get($s->id)?->status ?? 'alpha',
            ]);

            foreach (['hadir', 'izin', 'sakit', 'alpha'] as $k) {
                $ringkas[$k] = $riwayat->where('status', $k)->count();
            }
            $ringkas['total'] = $riwayat->count();
            $ringkas['persen'] = $ringkas['total'] ? (int) round($ringkas['hadir'] / $ringkas['total'] * 100) : 0;

            $sesiHariIni = SesiAbsensi::whereDate('tanggal', now()->toDateString())->first();
            $absenHariIni = $sesiHariIni ? $absen->get($sesiHariIni->id)?->status : null;
        }

        return view('anggota.dashboard', [
            'user' => $user,
            'profil' => $profil,
            'riwayat' => $riwayat->take(15),
            'ringkas' => $ringkas,
            'hariIni' => SesiAbsensi::namaHari(now()),
            'absenHariIni' => $absenHariIni,
        ]);
    }

    /** Anggota mengisi absensi sendiri pada hari latihan. */
    public function absen(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['hadir', 'izin', 'sakit'])],
        ]);

        $profil = $request->user()->anggota;
        $hari = SesiAbsensi::namaHari(now());

        if (! $profil) {
            return back()->withErrors(['status' => 'Profil anggota tidak ditemukan.']);
        }
        if (! $hari) {
            return back()->withErrors(['status' => 'Hari ini bukan hari latihan (Rabu, Kamis, Sabtu).']);
        }

        $sesi = SesiAbsensi::firstOrCreate(
            ['tanggal' => now()->toDateString()],
            ['hari' => $hari]
        );
        Absensi::updateOrCreate(
            ['sesi_id' => $sesi->id, 'anggota_id' => $profil->id],
            ['status' => $data['status']]
        );

        return back()->with('success', 'Absensi hari ini tersimpan: '.ucfirst($data['status']).'.');
    }
}
