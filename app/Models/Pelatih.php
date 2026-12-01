<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelatih extends Model
{
    protected $table = 'pelatih';

    protected $fillable = [
        'nama', 'jenis_kelamin', 'tanggal_lahir', 'alamat', 'jabatan',
        'pengalaman', 'keahlian', 'deskripsi', 'foto',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset($this->foto) : null;
    }
}
