<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SesiAbsensi extends Model
{
    protected $table = 'sesi_absensi';

    protected $fillable = ['tanggal', 'hari', 'catatan', 'dibuat_oleh'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    /** Hari latihan: Rabu (3), Kamis (4), Sabtu (6) menurut ISO. */
    public const HARI_LATIHAN = [3 => 'Rabu', 4 => 'Kamis', 6 => 'Sabtu'];

    public const STATUS = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpha'];

    public static function namaHari(Carbon|string $tanggal): ?string
    {
        return self::HARI_LATIHAN[Carbon::parse($tanggal)->dayOfWeekIso] ?? null;
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'sesi_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
