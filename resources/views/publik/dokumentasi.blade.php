@extends('layouts.app')
@section('title', 'Dokumentasi')
@section('content')
<h3 class="page-title mb-4">Dokumentasi Kegiatan</h3>
<div class="row g-3">
    @forelse ($daftar as $k)
        <div class="col-sm-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ $k->foto_url }}" class="card-img-top card-foto" alt="{{ $k->judul }}">
                <div class="card-body">
                    <h6 class="card-title">{{ $k->judul }}</h6>
                    <small class="text-muted"><i class="bi bi-calendar-event"></i> {{ $k->tanggal->translatedFormat('d F Y') }}</small>
                    @if ($k->deskripsi)<p class="mt-2 mb-0">{{ $k->deskripsi }}</p>@endif
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada dokumentasi kegiatan.</p>
    @endforelse
</div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
