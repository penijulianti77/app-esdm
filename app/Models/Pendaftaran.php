<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';
    
    protected $fillable = [
        'mahasiswa_id',
        'lowongan_id',
        'status',
        'tanggal_daftar',
        'dokumen_surat',
        'dokumen_cv',
        'dokumen_tambahan',
        'catatan_seleksi',
        'tanggal_seleksi',
        'diseleksi_oleh',
    ];

    protected $casts = [
        'tanggal_daftar' => 'datetime',
        'tanggal_seleksi' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke Mahasiswa (n:1)
    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    // Relasi ke Lowongan (n:1)
    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }

    // Relasi ke User yang melakukan seleksi (n:1)
    public function diseleksiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diseleksi_oleh');
    }

    // Relasi ke PesertaAktif (1:1)
    public function pesertaAktif(): HasOne
    {
        return $this->hasOne(PesertaAktif::class, 'pendaftaran_id');
    }

    // Scope untuk status submitted
    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    // Scope untuk status accepted
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    // Scope untuk status rejected
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Scope untuk status withdrawn
    public function scopeWithdrawn($query)
    {
        return $query->where('status', 'withdrawn');
    }

    // Helper untuk status label
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'submitted' => 'Terkirim',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'withdrawn' => 'Dibatalkan',
            default => 'Tidak Diketahui'
        };
    }

    // Helper untuk cek apakah sudah jadi peserta aktif
    public function isPesertaAktif(): bool
    {
        return $this->pesertaAktif()->exists();
    }
}
