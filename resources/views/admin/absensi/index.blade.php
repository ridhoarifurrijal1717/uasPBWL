@extends('layouts.app')
@section('title', 'Absensi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h3 class="page-title mb-0">Absensi Latihan</h3>
    <div>
        <a href="{{ route('admin.rekap') }}" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Rekap Bulanan</a>
        <a href="{{ route('admin.absensi.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Isi Absensi Baru</a>
    </div>
</div>
<p class="text-muted">Latihan dilaksanakan hari <strong>Rabu, Kamis, dan Sabtu</strong>. Yang belum mengisi dihitung <strong>Alpha</strong>.</p>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Tanggal</th><th>Hari</th><th class="text-center">Hadir</th><th class="text-center">Izin</th><th class="text-center">Sakit</th><th class="text-center">Alpha</th><th>Catatan</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($daftar as $s)
        <tr>
            <td>{{ $s->tanggal->format('d-m-Y') }}</td><td>{{ $s->hari }}</td>
            <td class="text-center">{{ $s->hadir_count }}</td><td class="text-center">{{ $s->izin_count }}</td>
            <td class="text-center">{{ $s->sakit_count }}</td><td class="text-center">{{ $s->alpha_count }}</td>
            <td>{{ $s->catatan ?? '-' }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.absensi.edit', $s) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.absensi.destroy', $s) }}" class="d-inline" onsubmit="return confirm('Hapus sesi ini beserta seluruh absensinya?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada sesi absensi.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
