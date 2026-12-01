@extends('layouts.app')
@section('title', 'Edit Pelatih')
@section('content')
<h3 class="page-title mb-3">Edit Pelatih</h3>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.pelatih.update', $pelatih) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.pelatih._form', ['pelatih' => $pelatih])
        <div class="mt-4"><button class="btn btn-navy"><i class="bi bi-save"></i> Simpan Perubahan</button>
        <a href="{{ route('admin.pelatih.index') }}" class="btn btn-outline-secondary">Batal</a></div>
    </form>
</div></div>
@endsection
