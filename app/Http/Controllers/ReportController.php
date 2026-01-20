<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman Laporan & Statistik dengan data real-time.
     */
    public function index(): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        // 1. Inisialisasi Query Builder
        $lowonganQuery = Lowongan::query();
        $pendaftaranQuery = Pendaftaran::query();

        // 2. Filter Data Berdasarkan Role (Security Layer)
        if ($pegawai) {
            if ($pegawai->role === 'admin_eselon3') {
                // Eselon 3: Hanya lihat data bidangnya sendiri
                $lowonganQuery->where('eselon3_id', $pegawai->eselon3_id);
                $pendaftaranQuery->whereHas('lowongan', function ($q) use ($pegawai) {
                    $q->where('eselon3_id', $pegawai->eselon3_id);
                });
            } elseif ($pegawai->role === 'admin_eselon2') {
                // Eselon 2: Lihat data satu unit (semua bidang di bawahnya)
                $lowonganQuery->whereHas('eselon3', function ($q) use ($pegawai) {
                    $q->where('eselon2_id', $pegawai->eselon2_id);
                });
                $pendaftaranQuery->whereHas('lowongan.eselon3', function ($q) use ($pegawai) {
                    $q->where('eselon2_id', $pegawai->eselon2_id);
                });
            }
            // Admin Eselon 1 melihat semua data (tidak perlu filter)
        }

        // 3. Hitung Statistik (Menggunakan clone agar query tidak tumpang tindih)
        $stats = [
            // Baris Atas (Ringkasan Utama)
            'total_lowongan' => $lowonganQuery->count(),
            'total_pendaftar' => $pendaftaranQuery->count(),
            'total_peserta_aktif' => (clone $pendaftaranQuery)->whereIn('status', ['accepted', 'aktif'])->count(),

            // Total Mahasiswa = Jumlah mahasiswa unik yang melamar ke unit ini
            'total_mahasiswa' => (clone $pendaftaranQuery)->distinct('mahasiswa_id')->count('mahasiswa_id'),

            // Kotak Kiri (Status Pendaftaran)
            'pendaftar_accepted' => (clone $pendaftaranQuery)->whereIn('status', ['accepted', 'diterima'])->count(),
            'pendaftar_rejected' => (clone $pendaftaranQuery)->whereIn('status', ['rejected', 'ditolak'])->count(),
            'pendaftar_pending'  => (clone $pendaftaranQuery)->whereIn('status', ['submitted', 'pending', 'menunggu'])->count(),

            // Kotak Kanan (Status Mahasiswa)
            // Aktif = Sedang magang
            // Selesai = Sudah lulus/selesai magang
            'total_peserta_selesai' => (clone $pendaftaranQuery)->whereIn('status', ['done', 'selesai', 'lulus'])->count(),
        ];

        return view('reports.index', compact('stats'));
    }

    // --- Placeholder untuk fungsi export (biarkan kosong dulu jika belum dipakai) ---

    public function lowongan() {}
    public function lowonganExportCsv() {}
    public function pendaftaran() {}
    public function pendaftaranExportCsv() {}
    public function peserta() {}
    public function pesertaExportCsv() {}
}
