@extends('layouts.app')
@section('title', 'Data Anggota')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h3 class="page-title mb-0">{{ request('status') === 'pending' ? 'Persetujuan Pendaftaran' : 'Data Anggota & Alumni' }}</h3>
    <a href="{{ route('admin.anggota.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Tambah Anggota</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input type="text" name="q" class="form-control" placeholder="Cari nama / username / sekolah" value="{{ request('q') }}"></div>
    <div class="col-md-3">
        <select name="tipe" class="form-select">
            <option value="">Semua tipe</option>
            <option value="anggota" @selected(request('tipe') === 'anggota')>Anggota</option>
            <option value="alumni" @selected(request('tipe') === 'alumni')>Alumni</option>
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (['pending' => 'Menunggu', 'aktif' => 'Aktif', 'ditolak' => 'Ditolak'] as $v => $l)
                <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-navy">Filter</button></div>
</form>

<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Username</th><th>Tipe</th><th>Pangkat</th><th>Sekolah</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($daftar as $i => $a)
        <tr>
            <td>{{ $daftar->firstItem() + $i }}</td>
            <td>@if ($a->foto)<img src="{{ $a->foto_url }}" class="foto-kecil" alt="">@else<span class="avatar" style="width:40px;height:40px;font-size:1.1rem">{{ strtoupper(substr($a->user->nama, 0, 1)) }}</span>@endif</td>
            <td>{{ $a->user->nama }}</td>
            <td>{{ $a->user->username }}</td>
            <td><span class="badge text-bg-{{ $a->tipe === 'alumni' ? 'info' : 'primary' }}">{{ ucfirst($a->tipe) }}</span></td>
            <td>{{ $a->pangkat }}</td>
            <td>{{ $a->asal_sekolah }}</td>
            <td>
                @php $warna = ['aktif' => 'success', 'pending' => 'warning', 'ditolak' => 'danger'][$a->user->status]; @endphp
                <span class="badge text-bg-{{ $warna }}">{{ ucfirst($a->user->status) }}</span>
            </td>
            <td class="text-end text-nowrap">
                @if ($a->user->status === 'pending')
                    <form method="POST" action="{{ route('admin.anggota.status', $a) }}" class="d-inline">@csrf @method('PATCH')
                        <input type="hidden" name="status" value="aktif"><button class="btn btn-sm btn-success" title="Setujui"><i class="bi bi-check-lg"></i></button></form>
                    <form method="POST" action="{{ route('admin.anggota.status', $a) }}" class="d-inline">@csrf @method('PATCH')
                        <input type="hidden" name="status" value="ditolak"><button class="btn btn-sm btn-outline-danger" title="Tolak"><i class="bi bi-x-lg"></i></button></form>
                @endif
                <a href="{{ route('admin.anggota.show', $a) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                <a href="{{ route('admin.anggota.edit', $a) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.anggota.destroy', $a) }}" class="d-inline" onsubmit="return confirm('Hapus data ini? Absensinya ikut terhapus.')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
