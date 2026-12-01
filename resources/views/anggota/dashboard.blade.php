@extends('layouts.app')
@section('title', 'Dashboard Saya')
@section('content')
<div class="hero mb-4 d-flex align-items-center gap-3 flex-wrap">
    @if ($profil?->foto)<img src="{{ $profil->foto_url }}" class="foto-profil" alt="Foto">@else<span class="avatar">{{ strtoupper(substr($user->nama, 0, 1)) }}</span>@endif
    <div>
        <small>{{ $profil ? strtoupper($profil->tipe) : 'AKUN' }}</small>
        <h3 class="fw-bold mb-0">{{ $user->nama }}</h3>
        @if ($profil)<div class="text-warning fw-bold">{{ $profil->pangkat }}</div><div>{{ $profil->asal_sekolah }}</div>@endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card stat-card stat-4 p-3"><div class="angka">{{ $ringkas['hadir'] }}</div><div>Hadir</div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card stat-2 p-3"><div class="angka">{{ $ringkas['izin'] }}</div><div>Izin</div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card stat-1 p-3"><div class="angka">{{ $ringkas['sakit'] }}</div><div>Sakit</div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card stat-5 p-3"><div class="angka">{{ $ringkas['alpha'] }}</div><div>Alpha</div></div></div>
</div>

<div class="card shadow-sm mb-4"><div class="card-body">
    <div class="d-flex justify-content-between"><strong>Persentase kehadiran</strong><span>{{ $ringkas['persen'] }}%</span></div>
    <div class="progress" style="height:18px"><div class="progress-bar bg-success" style="width: {{ $ringkas['persen'] }}%"></div></div>
</div></div>

<div class="card shadow-sm mb-4"><div class="card-body">
    <h5 class="page-title mb-3">Absen Hari Ini</h5>
    @if (! $hariIni)
        <p class="mb-0 text-muted">Hari ini bukan hari latihan. Latihan: Rabu, Kamis, dan Sabtu.</p>
    @else
        <p>Hari ini <strong>{{ $hariIni }}</strong>, {{ now()->translatedFormat('d F Y') }}.
            @if ($absenHariIni) Status kamu saat ini: <span class="badge text-bg-success">{{ ucfirst($absenHariIni) }}</span>@endif</p>
        <form method="POST" action="{{ route('anggota.absen') }}" class="d-flex gap-2 flex-wrap">
            @csrf
            <select name="status" class="form-select w-auto">
                @foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit'] as $v => $l)
                    <option value="{{ $v }}" @selected($absenHariIni === $v)>{{ $l }}</option>
                @endforeach
            </select>
            <button class="btn btn-navy">Simpan Absensi</button>
        </form>
    @endif
</div></div>

<div class="card shadow-sm"><div class="card-body">
    <h5 class="page-title mb-3">Riwayat Kehadiran (15 terakhir)</h5>
    <div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>Tanggal</th><th>Hari</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($riwayat as $r)
            @php $w = ['hadir' => 'success', 'izin' => 'info', 'sakit' => 'warning', 'alpha' => 'danger'][$r->status]; @endphp
            <tr><td>{{ $r->tanggal->format('d-m-Y') }}</td><td>{{ $r->hari }}</td><td><span class="badge text-bg-{{ $w }}">{{ ucfirst($r->status) }}</span></td></tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted">Belum ada sesi latihan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div></div>
@endsection
