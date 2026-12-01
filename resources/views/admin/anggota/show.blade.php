@extends('layouts.app')
@section('title', 'Detail Anggota')
@section('content')
<h3 class="page-title mb-3">Detail {{ ucfirst($anggota->tipe) }}</h3>
<div class="card shadow-sm"><div class="card-body">
    <div class="row">
        <div class="col-md-3 text-center mb-3">
            @if ($anggota->foto)<img src="{{ $anggota->foto_url }}" class="foto-profil" alt="Foto">@else<span class="avatar" style="width:120px;height:120px;font-size:3rem">{{ strtoupper(substr($anggota->user->nama, 0, 1)) }}</span>@endif
        </div>
        <div class="col-md-9">
            <table class="table table-sm">
                <tr><th style="width:200px">Nama</th><td>{{ $anggota->user->nama }}</td></tr>
                <tr><th>Username</th><td>{{ $anggota->user->username }}</td></tr>
                <tr><th>Status</th><td>{{ ucfirst($anggota->user->status) }}</td></tr>
                <tr><th>Tipe / Pangkat</th><td>{{ ucfirst($anggota->tipe) }} / {{ $anggota->pangkat }}</td></tr>
                <tr><th>Jenis Kelamin</th><td>{{ $anggota->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                <tr><th>Tempat, Tgl Lahir</th><td>{{ $anggota->tempat_lahir }}, {{ $anggota->tanggal_lahir->translatedFormat('d F Y') }}</td></tr>
                <tr><th>Asal Sekolah</th><td>{{ $anggota->asal_sekolah }} {{ $anggota->kelas ? '- '.$anggota->kelas : '' }} {{ $anggota->tahun_lulus ? '(lulus '.$anggota->tahun_lulus.')' : '' }}</td></tr>
                <tr><th>Telepon</th><td>{{ $anggota->nomor_telepon ?? '-' }}</td></tr>
                <tr><th>Alamat</th><td>{{ $anggota->alamat }}</td></tr>
                <tr><th>Alasan Bergabung</th><td>{{ $anggota->alasan }}</td></tr>
            </table>
        </div>
    </div>
    <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-secondary">Kembali</a>
    <a href="{{ route('admin.anggota.edit', $anggota) }}" class="btn btn-warning">Edit</a>
</div></div>
@endsection
