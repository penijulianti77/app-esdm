<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Eselon1 extends Model
{
    protected $table = 'eselon1';
    
    protected $fillable = [
        'nama',
        'kode_badan',
        'kepala_badan',
        'alamat',
        'no_telp',
        'email',
    ];

    // Relasi ke Eselon2 (1:n)
    public function eselon2(): HasMany
    {
        return $this->hasMany(Eselon2::class, 'eselon1_id');
    }

    // Relasi ke Pegawai (1:n)
    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'eselon1_id');
    }

    // Helper untuk mendapatkan semua unit di bawah eselon1
    public function allUnits(): HasMany
    {
        return $this->pegawai();
    }
}
