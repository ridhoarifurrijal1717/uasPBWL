@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('content')
<h3 class="page-title mb-3">Edit Anggota / Alumni</h3>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.anggota.update', $anggota) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <h6 class="text-uppercase text-muted">Akun</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" value="{{ old('nama', $anggota->user->nama) }}" required></div>
            <div class="col-md-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="{{ old('username', $anggota->user->username) }}" required></div>
            <div class="col-md-3"><label class="form-label">Password <small class="text-muted">(kosongkan jika tidak diganti)</small></label><input type="password" name="password" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach (['aktif' => 'Aktif', 'pending' => 'Menunggu', 'ditolak' => 'Ditolak'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('status', $anggota->user->status) === $v)>{{ $l }}</option>
                    @endforeach
                </select></div>
        </div>
        <h6 class="text-uppercase text-muted">Data Diri</h6>
        @include('partials.form-profil', ['anggota' => $anggota])
        <div class="mt-4">
            <button class="btn btn-navy"><i class="bi bi-save"></i> Simpan Perubahan</button>
            <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection
