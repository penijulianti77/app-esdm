<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluasiPeserta extends Model
{
    protected $table = 'evaluasi_peserta';
    
    protected $fillable = [
        'peserta_aktif_id',
        'pembimbing_id',
        'tipe_evaluasi',
        'nilai_kompetensi',
        'nilai_sikap',
        'nilai_akhir',
        'catatan',
        'tanggal_evaluasi',
    ];

    protected $casts = [
        'tanggal_evaluasi' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke PesertaAktif (n:1)
    public function pesertaAktif(): BelongsTo
    {
        return $this->belongsTo(PesertaAktif::class, 'peserta_aktif_id');
    }

    // Relasi ke Pembimbing/User (n:1)
    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }

    // Scope untuk evaluasi bulanan
    public function scopeBulanan($query)
    {
        return $query->where('tipe_evaluasi', 'bulanan');
    }

    // Scope untuk evaluasi akhir
    public function scopeAkhir($query)
    {
        return $query->where('tipe_evaluasi', 'akhir');
    }

    // Helper untuk mendapatkan nilai rata-rata
    public function getNilaiRataRataAttribute(): ?float
    {
        if ($this->nilai_kompetensi === null || $this->nilai_sikap === null) {
            return null;
        }
        return round(($this->nilai_kompetensi + $this->nilai_sikap) / 2, 2);
    }

    // Helper untuk mendapatkan grade
    public function getGradeAttribute(): string
    {
        $nilai = $this->nilai_akhir ?? $this->nilaiRataRata;
        
        if ($nilai === null) {
            return 'N/A';
        }

        return match(true) {
            $nilai >= 85 => 'A',
            $nilai >= 75 => 'B',
            $nilai >= 65 => 'C',
            $nilai >= 55 => 'D',
            default => 'E'
        };
    }
}
