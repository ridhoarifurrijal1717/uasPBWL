@extends('layouts.app')
@section('title', 'Data Pelatih')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0">Data Pelatih</h3>
    <a href="{{ route('admin.pelatih.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Tambah Pelatih</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Keahlian</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($daftar as $i => $p)
        <tr>
            <td>{{ $daftar->firstItem() + $i }}</td>
            <td>@if ($p->foto)<img src="{{ $p->foto_url }}" class="foto-kecil" alt="">@else - @endif</td>
            <td>{{ $p->nama }}</td><td>{{ $p->jabatan }}</td><td>{{ $p->keahlian ?? '-' }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.pelatih.edit', $p) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.pelatih.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus pelatih ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pelatih.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
