@extends('layouts.app')
@section('title', 'Isi Absensi')
@section('content')
<h3 class="page-title mb-3">Isi Absensi Latihan</h3>

<form method="GET" action="{{ route('admin.absensi.create') }}" class="row g-2 align-items-end mb-3">
    <div class="col-auto"><label class="form-label">Pilih tanggal</label><input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control"></div>
    <div class="col-auto"><button class="btn btn-navy">Tampilkan</button></div>
</form>

@if (! $hari)
    <div class="alert alert-warning">Tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }} bukan hari latihan. Pilih hari Rabu, Kamis, atau Sabtu.</div>
@else
    <div class="card shadow-sm"><div class="card-body">
        <h5>{{ $hari }}, {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}</h5>
        <form method="POST" action="{{ route('admin.absensi.store') }}">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
            @include('admin.absensi._tabel', ['tersimpan' => collect()])
            <div class="mb-3"><label class="form-label">Catatan (opsional)</label><input type="text" name="catatan" maxlength="200" class="form-control" value="{{ old('catatan') }}"></div>
            <button class="btn btn-navy"><i class="bi bi-save"></i> Simpan Absensi</button>
            <a href="{{ route('admin.absensi.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
@endif
@endsection
