{{-- $daftar: anggota aktif, $tersimpan: koleksi status [anggota_id => status] --}}
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>No</th><th>Nama</th><th>Tipe</th>@foreach (\App\Models\SesiAbsensi::STATUS as $lbl)<th class="text-center">{{ $lbl }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse ($daftar as $i => $a)
        @php $cur = old('status.'.$a->id, $tersimpan[$a->id] ?? 'alpha'); @endphp
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $a->user->nama }}</td>
            <td><span class="badge text-bg-{{ $a->tipe === 'alumni' ? 'info' : 'primary' }}">{{ ucfirst($a->tipe) }}</span></td>
            @foreach (\App\Models\SesiAbsensi::STATUS as $val => $lbl)
                <td class="text-center"><input class="form-check-input" type="radio" name="status[{{ $a->id }}]" value="{{ $val }}" @checked($cur === $val)></td>
            @endforeach
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada anggota aktif.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
