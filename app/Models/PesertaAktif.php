<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PesertaAktif extends Model
{
    protected $table = 'peserta_aktif';
    
    protected $fillable = [
        'pendaftaran_id',
        'pembimbing_id',
        'periode_mulai',
        'periode_selesai',
        'status',
        'catatan_pembatalan',
        'sertifikat_url',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke Pendaftaran (n:1)
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    // Relasi ke Pembimbing/User (n:1)
    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }

    // Relasi ke Evaluasi (1:n)
    public function evaluasi(): HasMany
    {
        return $this->hasMany(EvaluasiPeserta::class, 'peserta_aktif_id');
    }

    // Scope untuk status aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Scope untuk status selesai
    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    // Scope untuk status batal
    public function scopeBatal($query)
    {
        return $query->where('status', 'batal');
    }

    // Helper untuk status label
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'aktif' => 'Aktif',
            'selesai' => 'Selesai',
            'batal' => 'Batal',
            default => 'Tidak Diketahui'
        };
    }

    // Helper untuk mendapatkan jumlah hari magang
    public function getDurasHariAttribute(): int
    {
        if (!$this->periode_mulai || !$this->periode_selesai) {
            return 0;
        }
        return \Carbon\Carbon::parse($this->periode_mulai)->diffInDays(\Carbon\Carbon::parse($this->periode_selesai)) + 1;
    }

    // Helper untuk mendapatkan sisa hari magang
    public function getSisaHariAttribute(): int
    {
        if ($this->status !== 'aktif') {
            return 0;
        }
        if (!$this->periode_selesai) {
            return 0;
        }
        $sisa = now()->diffInDays(\Carbon\Carbon::parse($this->periode_selesai));
        return $sisa > 0 ? $sisa : 0;
    }

    // Helper untuk cek apakah akan segera selesai (H-7)
    public function isAlmostFinished(): bool
    {
        $hariSisa = $this->sisaHari;
        return $hariSisa > 0 && $hariSisa <= 7;
    }

    // Helper untuk mendapatkan mahasiswa
    public function getMahasiswaAttribute()
    {
        return $this->pendaftaran->mahasiswa;
    }

    // Helper untuk mendapatkan lowongan
    public function getLowonganAttribute()
    {
        return $this->pendaftaran->lowongan;
    }
}
