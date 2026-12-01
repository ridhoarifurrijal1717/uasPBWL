@extends('layouts.app')
@section('title', 'Dokumentasi Kegiatan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0">Dokumentasi Kegiatan</h3>
    <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Tambah Kegiatan</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Foto</th><th>Judul</th><th>Tanggal</th><th>Diunggah oleh</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($daftar as $i => $k)
        <tr>
            <td>{{ $daftar->firstItem() + $i }}</td>
            <td><img src="{{ $k->foto_url }}" style="width:80px;height:55px;object-fit:cover;border-radius:6px" alt=""></td>
            <td>{{ $k->judul }}</td>
            <td>{{ $k->tanggal->format('d-m-Y') }}</td>
            <td>{{ $k->pengunggah?->nama ?? '-' }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.kegiatan.edit', $k) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.kegiatan.destroy', $k) }}" class="d-inline" onsubmit="return confirm('Hapus kegiatan ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada kegiatan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
