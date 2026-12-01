@php $k = $kegiatan ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8"><label class="form-label">Judul Kegiatan</label><input type="text" name="judul" class="form-control" value="{{ old('judul', $k?->judul) }}" required></div>
    <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $k?->tanggal?->format('Y-m-d')) }}" required></div>
    <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $k?->deskripsi) }}</textarea></div>
    <div class="col-12"><label class="form-label">Foto {{ $k ? '(kosongkan jika tidak diganti)' : '' }}</label>
        @if ($k)<div class="mb-2"><img src="{{ $k->foto_url }}" class="img-thumbnail" style="max-height:160px" alt=""></div>@endif
        <input type="file" name="foto" class="form-control" accept="image/*" {{ $k ? '' : 'required' }}></div>
</div>
