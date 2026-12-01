@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<div class="hero mb-4">
    <small>ORGANISASI PASKIBRA</small>
    <h2 class="fw-bold">Selamat Datang di SATLANTANG</h2>
    <p class="mb-3">SATLANTANG (Satuan Bulan Bintang) adalah organisasi Paskibra yang berfokus pada pembinaan disiplin, kepemimpinan, dan jiwa nasionalisme bagi generasi muda.</p>
    @guest
        <a href="{{ route('register') }}" class="btn btn-gold me-2">Daftar Sekarang</a>
        <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
    @else
        <a href="{{ route('dashboard') }}" class="btn btn-gold">Ke Dashboard</a>
    @endguest
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card stat-card stat-1 p-3"><div class="angka">{{ $jumlahAnggota }}</div><div>Anggota Aktif</div></div></div>
    <div class="col-md-4"><div class="card stat-card stat-2 p-3"><div class="angka">{{ $jumlahAlumni }}</div><div>Alumni</div></div></div>
    <div class="col-md-4"><div class="card stat-card stat-3 p-3"><div class="angka">{{ $jumlahPelatih }}</div><div>Pelatih</div></div></div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100 shadow-sm"><div class="card-body">
            <h5 class="page-title mb-3">Visi</h5>
            <p>Membentuk generasi yang disiplin, berkarakter, dan cinta tanah air.</p>
            <h5 class="page-title mb-3 mt-4">Misi</h5>
            <ul class="mb-0">
                <li>Melatih kedisiplinan dan tanggung jawab</li>
                <li>Meningkatkan jiwa kepemimpinan</li>
                <li>Menanamkan nilai nasionalisme</li>
            </ul>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card h-100 shadow-sm"><div class="card-body">
            <h5 class="page-title mb-3">Jadwal Latihan</h5>
            <p>Latihan rutin setiap minggu:</p>
            <div class="d-flex gap-2 flex-wrap">
                @foreach (\App\Models\SesiAbsensi::HARI_LATIHAN as $hari)
                    <span class="badge fs-6 text-bg-warning">{{ $hari }}</span>
                @endforeach
            </div>
        </div></div>
    </div>
</div>
@endsection
