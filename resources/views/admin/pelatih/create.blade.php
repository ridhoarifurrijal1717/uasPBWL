@extends('layouts.app')
@section('title', 'Tambah Pelatih')
@section('content')
<h3 class="page-title mb-3">Tambah Pelatih</h3>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.pelatih.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.pelatih._form')
        <div class="mt-4"><button class="btn btn-navy"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('admin.pelatih.index') }}" class="btn btn-outline-secondary">Batal</a></div>
    </form>
</div></div>
@endsection
