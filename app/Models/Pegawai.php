<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    
    protected $fillable = [
        'nama',
        'nip',
        'email',
        'no_telp',
        'eselon1_id',
        'eselon2_id',
        'eselon3_id',
        'role',
        'status',
        'user_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke Eselon1 (n:1)
    public function eselon1(): BelongsTo
    {
        return $this->belongsTo(Eselon1::class, 'eselon1_id');
    }

    // Relasi ke Eselon2 (n:1)
    public function eselon2(): BelongsTo
    {
        return $this->belongsTo(Eselon2::class, 'eselon2_id');
    }

    // Relasi ke Eselon3 (n:1)
    public function eselon3(): BelongsTo
    {
        return $this->belongsTo(Eselon3::class, 'eselon3_id');
    }

    // Relasi ke User (n:1)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Lowongan yang dibuat (1:n)
    public function lowonganDibuat(): HasMany
    {
        return $this->hasMany(Lowongan::class, 'created_by');
    }

    // Relasi ke Peserta yang dibimbing (1:n)
    public function pesertaBimbingan(): HasMany
    {
        return $this->hasMany(PesertaAktif::class, 'pembimbing_id');
    }

    // Scope untuk admin eselon 2
    public function scopeAdminEselon2($query)
    {
        return $query->where('role', 'admin_eselon2');
    }

    // Scope untuk admin eselon 3
    public function scopeAdminEselon3($query)
    {
        return $query->where('role', 'admin_eselon3');
    }

    // Scope untuk pembimbing
    public function scopePembimbing($query)
    {
        return $query->where('role', 'pembimbing');
    }

    // Scope untuk pegawai aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
