@extends('layouts.app')
@section('title', 'Edit Absensi')
@section('content')
<h3 class="page-title mb-3">Edit Absensi: {{ $sesi->hari }}, {{ $sesi->tanggal->format('d-m-Y') }}</h3>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.absensi.update', $sesi) }}">
        @csrf @method('PUT')
        @include('admin.absensi._tabel')
        <div class="mb-3"><label class="form-label">Catatan (opsional)</label><input type="text" name="catatan" maxlength="200" class="form-control" value="{{ old('catatan', $sesi->catatan) }}"></div>
        <button class="btn btn-navy"><i class="bi bi-save"></i> Simpan Perubahan</button>
        <a href="{{ route('admin.absensi.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
