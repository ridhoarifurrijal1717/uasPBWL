<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\SesiAbsensi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    /** Daftar kandidat absen: anggota & alumni berstatus aktif. */
    private function daftarAktif()
    {
        return Anggota::with('user')
            ->whereHas('user', fn ($q) => $q->where('status', 'aktif'))
            ->get()
            ->sortBy(fn ($a) => $a->user->nama)
            ->values();
    }

    public function index(): View
    {
        $daftar = SesiAbsensi::withCount([
            'absensi as hadir_count' => fn ($q) => $q->where('status', 'hadir'),
            'absensi as izin_count' => fn ($q) => $q->where('status', 'izin'),
            'absensi as sakit_count' => fn ($q) => $q->where('status', 'sakit'),
            'absensi as alpha_count' => fn ($q) => $q->where('status', 'alpha'),
        ])->orderByDesc('tanggal')->paginate(10);

        return view('admin.absensi.index', compact('daftar'));
    }

    public function create(Request $request): View
    {
        $tanggal = $request->query('tanggal', now()->toDateString());
        try {
            $tanggal = Carbon::parse($tanggal)->toDateString();
        } catch (\Throwable) {
            $tanggal = now()->toDateString();
        }

        return view('admin.absensi.create', [
            'tanggal' => $tanggal,
            'hari' => SesiAbsensi::namaHari($tanggal),
            'daftar' => $this->daftarAktif(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'tanggal' => ['required', 'date', 'unique:sesi_absensi,tanggal'],
            'catatan' => ['nullable', 'string', 'max:200'],
            'status' => ['array'],
            'status.*' => [Rule::in(array_keys(SesiAbsensi::STATUS))],
        ], [
            'tanggal.unique' => 'Sesi absensi pada tanggal itu sudah ada. Gunakan menu Edit di daftar sesi.',
        ]);

        $hari = SesiAbsensi::namaHari($request->tanggal);
        if (! $hari) {
            return back()->withInput()->withErrors(['tanggal' => 'Absensi hanya untuk hari Rabu, Kamis, atau Sabtu.']);
        }

        DB::transaction(function () use ($request, $hari) {
            $sesi = SesiAbsensi::create([
                'tanggal' => $request->tanggal,
                'hari' => $hari,
                'catatan' => $request->catatan,
                'dibuat_oleh' => $request->user()->id,
            ]);
            $this->simpanStatus($sesi, (array) $request->input('status', []));
        });

        return redirect()->route('admin.absensi.index')->with('success', "Absensi $hari, ".Carbon::parse($request->tanggal)->format('d-m-Y').' tersimpan.');
    }

    public function edit(SesiAbsensi $sesi): View
    {
        return view('admin.absensi.edit', [
            'sesi' => $sesi,
            'daftar' => $this->daftarAktif(),
            'tersimpan' => $sesi->absensi()->pluck('status', 'anggota_id'),
        ]);
    }

    public function update(Request $request, SesiAbsensi $sesi): RedirectResponse
    {
        $request->validate([
            'catatan' => ['nullable', 'string', 'max:200'],
            'status' => ['array'],
            'status.*' => [Rule::in(array_keys(SesiAbsensi::STATUS))],
        ]);

        DB::transaction(function () use ($request, $sesi) {
            $sesi->update(['catatan' => $request->catatan]);
            $this->simpanStatus($sesi, (array) $request->input('status', []));
        });

        return redirect()->route('admin.absensi.index')->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(SesiAbsensi $sesi): RedirectResponse
    {
        $sesi->delete(); // baris absensi ikut terhapus (cascade)

        return redirect()->route('admin.absensi.index')->with('success', 'Sesi absensi berhasil dihapus.');
    }

    private function simpanStatus(SesiAbsensi $sesi, array $status): void
    {
        foreach ($this->daftarAktif() as $a) {
            $st = $status[$a->id] ?? 'alpha';
            if (! array_key_exists($st, SesiAbsensi::STATUS)) {
                $st = 'alpha';
            }
            Absensi::updateOrCreate(
                ['sesi_id' => $sesi->id, 'anggota_id' => $a->id],
                ['status' => $st]
            );
        }
    }
}
