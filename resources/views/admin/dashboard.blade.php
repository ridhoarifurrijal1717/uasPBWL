@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="hero mb-4">
    <small>PANEL ADMIN</small>
    <h3 class="fw-bold">Halo, {{ auth()->user()->nama }}</h3>
    <p class="mb-0">Kelola anggota, alumni, pelatih, dokumentasi, dan absensi latihan SATLANTANG.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card stat-card stat-1 p-3"><div class="angka">{{ $jumlahAnggota }}</div><div>Anggota Aktif</div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card stat-2 p-3"><div class="angka">{{ $jumlahAlumni }}</div><div>Alumni</div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card stat-3 p-3"><div class="angka">{{ $jumlahPelatih }}</div><div>Pelatih</div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card stat-4 p-3"><div class="angka">{{ $jumlahKegiatan }}</div><div>Kegiatan</div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card stat-5 p-3"><div class="angka">{{ $pending }}</div><div>Menunggu Persetujuan</div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card stat-2 p-3"><div class="angka">{{ $jumlahSesi }}</div><div>Sesi Latihan</div></div></div>
</div>

@if ($pending)
    <div class="alert alert-warning">Ada <strong>{{ $pending }}</strong> pendaftar menunggu persetujuan.
        <a href="{{ route('admin.anggota.index', ['status' => 'pending']) }}" class="alert-link">Tinjau sekarang</a></div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="page-title mb-3">Sesi Latihan Terakhir</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Tanggal</th><th>Hari</th><th>Hadir</th><th>Catatan</th></tr></thead>
                <tbody>
                @forelse ($sesiTerakhir as $s)
                    <tr>
                        <td>{{ $s->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $s->hari }}</td>
                        <td>{{ $s->hadir_count }} / {{ $s->total_count }}</td>
                        <td>{{ $s->catatan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada sesi latihan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
