<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $fillable = ['judul', 'deskripsi', 'tanggal', 'foto', 'diunggah_oleh'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diunggah_oleh');
    }

    public function getFotoUrlAttribute(): string
    {
        return asset($this->foto);
    }
}
