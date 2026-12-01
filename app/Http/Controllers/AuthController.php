<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $data['username'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        if ($user->status === 'pending') {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun kamu masih menunggu persetujuan admin.']);
        }
        if ($user->status === 'ditolak') {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Pendaftaran kamu ditolak. Hubungi admin/pelatih.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Kamu sudah logout.');
    }

    /** Arahkan ke dashboard sesuai role. */
    public function dashboard(): RedirectResponse
    {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('anggota.dashboard');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate(array_merge([
            'username' => ['required', 'string', 'min:4', 'max:60', 'alpha_dash:ascii', 'unique:users,username'],
            'nama' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], Anggota::rulesProfil()));

        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'username' => $data['username'],
                'nama' => $data['nama'],
                'password' => $data['password'],
                'role' => 'anggota',
                'status' => 'pending',
            ]);

            $profil = collect($data)->except(['username', 'nama', 'password', 'password_confirmation', 'foto'])->all();
            $profil['user_id'] = $user->id;
            if ($request->hasFile('foto')) {
                $profil['foto'] = Upload::simpan($request->file('foto'), 'anggota');
            }
            Anggota::create($profil);
        });

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil. Tunggu persetujuan admin sebelum bisa login.');
    }
}
