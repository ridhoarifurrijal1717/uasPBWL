<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\Rule;

class Anggota extends Model
{
    protected $table = 'anggota';

    protected $fillable = [
        'user_id', 'tipe', 'nomor_telepon', 'foto', 'pangkat', 'asal_sekolah', 'kelas',
        'tahun_lulus', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'alasan',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public const PANGKAT = ['Pasbar', 'Tutwuri 1', 'Tutwuri 2', 'Instruktur', 'Prata', 'Prawira', 'Wira Madya', 'Wira Utama'];

    /** Aturan validasi profil (dipakai form pendaftaran & form admin). */
    public static function rulesProfil(): array
    {
        return [
            'tipe' => ['required', Rule::in(['anggota', 'alumni'])],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'pangkat' => ['required', Rule::in(self::PANGKAT)],
            'asal_sekolah' => ['required', 'string', 'max:160'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'tahun_lulus' => ['nullable', 'string', 'max:10'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'alamat' => ['required', 'string'],
            'alasan' => ['required', 'string'],
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'anggota_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset($this->foto) : null;
    }
}
