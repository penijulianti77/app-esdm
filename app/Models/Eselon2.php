<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eselon2 extends Model
{
    protected $table = 'eselon2';
    
    protected $fillable = [
        'nama',
        'eselon1_id',
        'kepala_unit',
        'alamat',
        'no_telp',
        'email',
    ];

    // Relasi ke Eselon1 (n:1)
    public function eselon1(): BelongsTo
    {
        return $this->belongsTo(Eselon1::class, 'eselon1_id');
    }

    // Relasi ke Eselon3 (1:n)
    public function eselon3(): HasMany
    {
        return $this->hasMany(Eselon3::class, 'eselon2_id');
    }

    // Relasi ke Pegawai (1:n)
    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'eselon2_id');
    }

    // Relasi ke Lowongan melalui Eselon3 (1:n)
    public function lowongan()
    {
        return $this->hasManyThrough(
            Lowongan::class,
            Eselon3::class,
            'eselon2_id',
            'eselon3_id'
        );
    }
}
