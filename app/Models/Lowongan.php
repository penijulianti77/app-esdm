<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lowongan extends Model
{
    protected $table = 'lowongan';
    
    protected $fillable = [
        'judul',
        'deskripsi',
        'kuota',
        'kualifikasi',
        'status',
        'eselon3_id',
        'created_by',
        'tanggal_mulai',
        'tanggal_selesai',
        'dokumen_persyaratan',
        'berkas_file',
        'catatan_verifikasi',
        'catatan_approval',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke Eselon3 (n:1)
    public function eselon3(): BelongsTo
    {
        return $this->belongsTo(Eselon3::class, 'eselon3_id');
    }

    // Relasi ke User yang membuat (n:1)
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi ke Pendaftaran (1:n)
    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'lowongan_id');
    }

    // Scope untuk status draft
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    // Scope untuk status verified
    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    // Scope untuk status approved
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // Scope untuk status published
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Scope untuk status rejected
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Helper untuk mendapatkan status label
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Draft',
            'verified' => 'Terverifikasi',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'published' => 'Dipublikasikan',
            default => 'Tidak Diketahui'
        };
    }

    // Helper untuk mendapatkan jumlah pendaftar
    public function getJumlahPendaftarAttribute(): int
    {
        return $this->pendaftaran()->count();
    }

    // Helper untuk mendapatkan jumlah yang diterima
    public function getJumlahDiterimaAttribute(): int
    {
        return $this->pendaftaran()->where('status', 'accepted')->count();
    }

    // Helper untuk status lowongan masih aktif
    public function isActive(): bool
    {
        return $this->tanggal_mulai <= now()->date() && $this->tanggal_selesai >= now()->date();
    }
}
