@php $p = $pelatih ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" value="{{ old('nama', $p?->nama) }}" required></div>
    <div class="col-md-6"><label class="form-label">Jabatan</label><input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $p?->jabatan) }}" required></div>
    <div class="col-md-4"><label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
            <option value="L" @selected(old('jenis_kelamin', $p?->jenis_kelamin) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $p?->jenis_kelamin) === 'P')>Perempuan</option>
        </select></div>
    <div class="col-md-4"><label class="form-label">Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $p?->tanggal_lahir?->format('Y-m-d')) }}"></div>
    <div class="col-md-4"><label class="form-label">Alamat</label><input type="text" name="alamat" class="form-control" value="{{ old('alamat', $p?->alamat) }}"></div>
    <div class="col-md-6"><label class="form-label">Pengalaman</label><input type="text" name="pengalaman" class="form-control" value="{{ old('pengalaman', $p?->pengalaman) }}"></div>
    <div class="col-md-6"><label class="form-label">Keahlian</label><input type="text" name="keahlian" class="form-control" value="{{ old('keahlian', $p?->keahlian) }}"></div>
    <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $p?->deskripsi) }}</textarea></div>
    <div class="col-12"><label class="form-label">Foto <small class="text-muted">(maks 3 MB)</small></label>
        @if ($p?->foto)<div class="mb-2"><img src="{{ asset($p->foto) }}" class="foto-profil" alt=""></div>@endif
        <input type="file" name="foto" class="form-control" accept="image/*"></div>
</div>
