@extends('layouts.app')
@section('title', 'Pelatih')
@section('content')
<h3 class="page-title mb-4">Portofolio Pelatih</h3>
<div class="row g-3">
    @forelse ($daftar as $p)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                @if ($p->foto)<img src="{{ $p->foto_url }}" class="card-img-top card-foto" alt="{{ $p->nama }}">@endif
                <div class="card-body">
                    <h5 class="card-title mb-0">{{ $p->nama }}</h5>
                    <p class="text-warning-emphasis fw-semibold">{{ $p->jabatan }}</p>
                    @if ($p->pengalaman)<p class="mb-1"><i class="bi bi-briefcase"></i> {{ $p->pengalaman }}</p>@endif
                    @if ($p->keahlian)<p class="mb-1"><i class="bi bi-stars"></i> {{ $p->keahlian }}</p>@endif
                    @if ($p->deskripsi)<p class="mt-2 mb-0 text-muted">{{ $p->deskripsi }}</p>@endif
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada data pelatih.</p>
    @endforelse
</div>
@endsection
