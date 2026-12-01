<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    /** READ (daftar) + filter status/tipe + pencarian. */
    public function index(Request $request): View
    {
        $daftar = Anggota::with('user')
            ->when($request->filled('status'), fn ($q) => $q->whereHas('user', fn ($u) => $u->where('status', $request->status)))
            ->when($request->filled('tipe'), fn ($q) => $q->where('tipe', $request->tipe))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%'.$request->q.'%';
                $q->where(function ($w) use ($kata) {
                    $w->where('asal_sekolah', 'like', $kata)
                        ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', $kata)->orWhere('username', 'like', $kata));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.anggota.index', compact('daftar'));
    }

    /** CREATE (form). */
    public function create(): View
    {
        return view('admin.anggota.create');
    }

    /** CREATE (simpan). */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(array_merge([
            'username' => ['required', 'string', 'min:4', 'max:60', 'alpha_dash:ascii', 'unique:users,username'],
            'nama' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6'],
            'status' => ['required', Rule::in(['pending', 'aktif', 'ditolak'])],
        ], Anggota::rulesProfil()));

        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'username' => $data['username'],
                'nama' => $data['nama'],
                'password' => $data['password'],
                'role' => 'anggota',
                'status' => $data['status'],
            ]);

            $profil = collect($data)->except(['username', 'nama', 'password', 'status', 'foto'])->all();
            $profil['user_id'] = $user->id;
            if ($request->hasFile('foto')) {
                $profil['foto'] = Upload::simpan($request->file('foto'), 'anggota');
            }
            Anggota::create($profil);
        });

        return redirect()->route('admin.anggota.index')->with('success', 'Data anggota berhasil ditambahkan.');
    }

    /** Detail. */
    public function show(Anggota $anggota): View
    {
        $anggota->load('user');

        return view('admin.anggota.show', compact('anggota'));
    }

    /** UPDATE (form). */
    public function edit(Anggota $anggota): View
    {
        $anggota->load('user');

        return view('admin.anggota.edit', compact('anggota'));
    }

    /** UPDATE (simpan). */
    public function update(Request $request, Anggota $anggota): RedirectResponse
    {
        $user = $anggota->user;

        $data = $request->validate(array_merge([
            'username' => ['required', 'string', 'min:4', 'max:60', 'alpha_dash:ascii', Rule::unique('users', 'username')->ignore($user->id)],
            'nama' => ['required', 'string', 'max:120'],
            'password' => ['nullable', 'string', 'min:6'],
            'status' => ['required', Rule::in(['pending', 'aktif', 'ditolak'])],
        ], Anggota::rulesProfil()));

        DB::transaction(function () use ($data, $request, $anggota, $user) {
            $akun = ['username' => $data['username'], 'nama' => $data['nama'], 'status' => $data['status']];
            if (! empty($data['password'])) {
                $akun['password'] = $data['password'];
            }
            $user->update($akun);

            $profil = collect($data)->except(['username', 'nama', 'password', 'status', 'foto'])->all();
            if ($request->hasFile('foto')) {
                Upload::hapus($anggota->foto);
                $profil['foto'] = Upload::simpan($request->file('foto'), 'anggota');
            }
            $anggota->update($profil);
        });

        return redirect()->route('admin.anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    /** DELETE. Menghapus akun users, profil anggota & absensinya ikut terhapus (cascade). */
    public function destroy(Anggota $anggota): RedirectResponse
    {
        Upload::hapus($anggota->foto);
        $anggota->user->delete();

        return redirect()->route('admin.anggota.index')->with('success', 'Data anggota berhasil dihapus.');
    }

    /** Persetujuan pendaftaran: setujui / tolak. */
    public function setStatus(Request $request, Anggota $anggota): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['aktif', 'ditolak'])]]);
        $anggota->user->update(['status' => $data['status']]);

        return back()->with('success', 'Status pendaftaran '.$anggota->user->nama.' diubah menjadi '.$data['status'].'.');
    }
}
