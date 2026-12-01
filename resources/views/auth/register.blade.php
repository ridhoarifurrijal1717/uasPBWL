@extends('layouts.app')
@section('title', 'Pendaftaran')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow">
            <div class="card-body p-4">
                <h4 class="page-title mb-1">Pendaftaran Anggota / Alumni</h4>
                <p class="text-muted">Setelah mendaftar, akun harus disetujui admin sebelum bisa login.</p>
                <form method="POST" action="{{ route('register.proses') }}" enctype="multipart/form-data">
                    @csrf
                    <h6 class="text-uppercase text-muted">Akun</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Ulangi</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <h6 class="text-uppercase text-muted">Data Diri</h6>
                    @include('partials.form-profil')
                    <button type="submit" class="btn btn-navy mt-4">Kirim Pendaftaran</button>
                    <a href="{{ route('login') }}" class="btn btn-link mt-4">Sudah punya akun?</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
