@extends('layouts.app')
@section('title', 'Rekap Absensi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2 no-print">
    <h3 class="page-title mb-0">Rekap Kehadiran Bulanan</h3>
    <button onclick="window.print()" class="btn btn-gold"><i class="bi bi-printer"></i> Cetak</button>
</div>

<form method="GET" class="row g-2 mb-3 no-print">
    <div class="col-md-3">
        <select name="bulan" class="form-select">
            @foreach ($namaBulan as $n => $nm)<option value="{{ $n }}" @selected($bulan === $n)>{{ $nm }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><input type="number" name="tahun" class="form-control" value="{{ $tahun }}" min="2000" max="2100"></div>
    <div class="col-md-3">
        <select name="tipe" class="form-select">
            <option value="">Anggota & Alumni</option>
            <option value="anggota" @selected($tipe === 'anggota')>Anggota</option>
            <option value="alumni" @selected($tipe === 'alumni')>Alumni</option>
        </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-navy">Tampilkan</button></div>
</form>

<div class="card shadow-sm"><div class="card-body">
    <h5 class="text-center mb-0">REKAP KEHADIRAN LATIHAN SATLANTANG</h5>
    <p class="text-center text-muted">Periode {{ $namaBulan[$bulan] }} {{ $tahun }} - {{ $totalSesi }} sesi latihan</p>
    <div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead><tr><th>No</th><th>Nama</th><th>Tipe</th><th>Pangkat</th><th class="text-center">Sesi</th><th class="text-center">Hadir</th><th class="text-center">Izin</th><th class="text-center">Sakit</th><th class="text-center">Alpha</th><th class="text-center">% Hadir</th></tr></thead>
        <tbody>
        @forelse ($rekap as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td><td>{{ $r->nama }}</td><td>{{ ucfirst($r->tipe) }}</td><td>{{ $r->pangkat }}</td>
                <td class="text-center">{{ $r->total }}</td><td class="text-center">{{ $r->hadir }}</td>
                <td class="text-center">{{ $r->izin }}</td><td class="text-center">{{ $r->sakit }}</td>
                <td class="text-center">{{ $r->alpha }}</td><td class="text-center">{{ $r->persen }}%</td>
            </tr>
        @empty
            <tr><td colspan="10" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <p class="text-end mb-0 small text-muted">Dicetak {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
</div></div>
@endsection
