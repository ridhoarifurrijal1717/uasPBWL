@extends('layouts.app')
@section('title', 'Edit Kegiatan')
@section('content')
<h3 class="page-title mb-3">Edit Kegiatan</h3>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.kegiatan.update', $kegiatan) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.kegiatan._form', ['kegiatan' => $kegiatan])
        <div class="mt-4"><button class="btn btn-navy"><i class="bi bi-save"></i> Simpan Perubahan</button>
        <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline-secondary">Batal</a></div>
    </form>
</div></div>
@endsection
