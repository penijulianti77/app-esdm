<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eselon3 extends Model
{
    protected $table = 'eselon3';
    
    protected $fillable = [
        'nama',
        'eselon2_id',
        'kepala_unit',
        'alamat',
        'no_telp',
        'email',
    ];

    // Relasi ke Eselon2 (n:1)
    public function eselon2(): BelongsTo
    {
        return $this->belongsTo(Eselon2::class, 'eselon2_id');
    }

    // Relasi ke Pegawai (1:n)
    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'eselon3_id');
    }

    // Relasi ke Lowongan (1:n)
    public function lowongan(): HasMany
    {
        return $this->hasMany(Lowongan::class, 'eselon3_id');
    }
}
