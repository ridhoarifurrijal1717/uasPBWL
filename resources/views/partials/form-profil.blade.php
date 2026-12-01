{{-- Field profil anggota. Variabel opsional: $anggota (untuk edit) --}}
@php $a = $anggota ?? null; @endphp
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Tipe</label>
        <select name="tipe" class="form-select" required>
            @foreach (['anggota' => 'Anggota Aktif', 'alumni' => 'Alumni'] as $v => $l)
                <option value="{{ $v }}" @selected(old('tipe', $a?->tipe ?? 'anggota') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Pangkat</label>
        <select name="pangkat" class="form-select" required>
            <option value="">-- pilih --</option>
            @foreach (\App\Models\Anggota::PANGKAT as $p)
                <option value="{{ $p }}" @selected(old('pangkat', $a?->pangkat) === $p)>{{ $p }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
            <option value="">-- pilih --</option>
            <option value="L" @selected(old('jenis_kelamin', $a?->jenis_kelamin) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $a?->jenis_kelamin) === 'P')>Perempuan</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Asal Sekolah / Instansi</label>
        <input type="text" name="asal_sekolah" class="form-control" value="{{ old('asal_sekolah', $a?->asal_sekolah) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Kelas <small class="text-muted">(anggota)</small></label>
        <input type="text" name="kelas" class="form-control" value="{{ old('kelas', $a?->kelas) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Tahun Lulus <small class="text-muted">(alumni)</small></label>
        <input type="text" name="tahun_lulus" class="form-control" value="{{ old('tahun_lulus', $a?->tahun_lulus) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $a?->tempat_lahir) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $a?->tanggal_lahir?->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nomor Telepon</label>
        <input type="text" name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon', $a?->nomor_telepon) }}">
    </div>
    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat', $a?->alamat) }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Alasan Bergabung</label>
        <textarea name="alasan" rows="2" class="form-control" required>{{ old('alasan', $a?->alasan) }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Foto <small class="text-muted">(JPG/PNG/WebP, maks 5 MB{{ $a?->foto ? ' - kosongkan jika tidak diganti' : '' }})</small></label>
        @if ($a?->foto)
            <div class="mb-2"><img src="{{ asset($a->foto) }}" class="foto-profil" alt="Foto"></div>
        @endif
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>
</div>
