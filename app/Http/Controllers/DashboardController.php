<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use App\Models\Pendaftaran;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // 1. CEK ROLE MAHASISWA
        if ($user->mahasiswa) {
            return $this->dashboardMahasiswa($user);
        }

        // 2. CEK ROLE PEGAWAI (ADMIN)
        $role = $user->pegawai->role ?? null;

        return match ($role) {
            'admin_eselon1' => $this->dashboardEselon1(),
            'admin_eselon2' => $this->dashboardEselon2($user),
            'admin_eselon3' => $this->dashboardEselon3($user),
            default         => view('dashboard', ['error' => 'Role tidak dikenali']),
        };
    }

    // --- LOGIC: ADMIN ESELON 3 (BIDANG) ---
    private function dashboardEselon3($user)
    {
        $eselon3Id = $user->pegawai->eselon3_id;

        return view('dashboard', [
            'role' => 'admin_eselon3',
            'title' => $user->pegawai->eselon3->nama ?? 'Unit Eselon 3',
            'subtitle' => 'Kelola lowongan dan seleksi tingkat Bidang.',

            // Statistik Khusus Eselon 3
            'stats1' => [
                'label' => 'Lowongan Bidang',
                'value' => Lowongan::where('eselon3_id', $eselon3Id)->count(),
                'desc'  => 'Total posisi dibuat',
                'color' => 'blue'
            ],
            'stats2' => [
                'label' => 'Pelamar Masuk',
                'value' => Pendaftaran::whereHas('lowongan', fn($q) => $q->where('eselon3_id', $eselon3Id))
                    ->where('status', 'submitted')->count(),
                'desc'  => 'Perlu diseleksi',
                'color' => 'purple'
            ],
            'stats3' => [
                'label' => 'Peserta Aktif',
                'value' => Pendaftaran::whereHas('lowongan', fn($q) => $q->where('eselon3_id', $eselon3Id))
                    ->where('status', 'accepted')->count(),
                'desc'  => 'Sedang magang',
                'color' => 'green'
            ],
            'stats4' => [
                'label' => 'Selesai / Alumni',
                'value' => Pendaftaran::whereHas('lowongan', fn($q) => $q->where('eselon3_id', $eselon3Id))
                    ->where('status', 'done')->count(),
                'desc'  => 'Riwayat magang',
                'color' => 'gray'
            ],
        ]);
    }

    // --- LOGIC: ADMIN ESELON 2 (PUSAT/UNIT) ---
    private function dashboardEselon2($user)
    {
        $eselon2Id = $user->pegawai->eselon2_id;

        return view('dashboard', [
            'role' => 'admin_eselon2',
            'title' => $user->pegawai->eselon2->nama ?? 'Unit Eselon 2',
            'subtitle' => 'Monitoring dan Approval Lowongan Unit.',

            // Statistik Agregat (Semua Eselon 3 di bawahnya)
            'stats1' => [
                'label' => 'Total Lowongan Unit',
                'value' => Lowongan::whereHas('eselon3', fn($q) => $q->where('eselon2_id', $eselon2Id))->count(),
                'desc'  => 'Akumulasi semua bidang',
                'color' => 'blue'
            ],
            'stats2' => [
                'label' => 'Perlu Verifikasi',
                'value' => Lowongan::whereHas('eselon3', fn($q) => $q->where('eselon2_id', $eselon2Id))
                    ->where('status', 'draft')->count(),
                'desc'  => 'Menunggu approval',
                'color' => 'yellow' // Kuning untuk warning/pending
            ],
            'stats3' => [
                'label' => 'Total Peserta Unit',
                'value' => Pendaftaran::whereHas('lowongan.eselon3', fn($q) => $q->where('eselon2_id', $eselon2Id))
                    ->where('status', 'accepted')->count(),
                'desc'  => 'Sedang magang (Unit)',
                'color' => 'green'
            ],
            'stats4' => [
                'label' => 'Total Pelamar',
                'value' => Pendaftaran::whereHas('lowongan.eselon3', fn($q) => $q->where('eselon2_id', $eselon2Id))
                    ->count(),
                'desc'  => 'Semua aplikasi masuk',
                'color' => 'gray'
            ],
        ]);
    }

    // --- LOGIC: ADMIN ESELON 1 (KEMENTERIAN/BADAN) ---
    private function dashboardEselon1()
    {
        return view('dashboard', [
            'role' => 'admin_eselon1',
            'title' => 'Dashboard Eksekutif',
            'subtitle' => 'Ringkasan Data Magang Seluruh Kementerian.',

            // Statistik Global
            'stats1' => [
                'label' => 'Total Lowongan',
                'value' => Lowongan::count(),
                'desc'  => 'Seluruh Kementerian',
                'color' => 'indigo'
            ],
            'stats2' => [
                'label' => 'Total Pendaftar',
                'value' => Pendaftaran::count(),
                'desc'  => 'Mahasiswa melamar',
                'color' => 'purple'
            ],
            'stats3' => [
                'label' => 'Peserta Aktif',
                'value' => Pendaftaran::where('status', 'accepted')->count(),
                'desc'  => 'Sedang berlangsung',
                'color' => 'green'
            ],
            'stats4' => [
                'label' => 'Mitra Kampus',
                'value' => 56, // Contoh, atau bisa ambil distinct dari table mahasiswa
                'desc'  => 'Universitas terdaftar',
                'color' => 'pink'
            ],
        ]);
    }

    // --- LOGIC: MAHASISWA ---
    private function dashboardMahasiswa($user)
    {
        $mhsId = $user->mahasiswa->id;

        return view('dashboard', [
            'role' => 'mahasiswa',
            'title' => 'Halo, ' . $user->name . '!',
            'subtitle' => 'Pantau status lamaran dan kegiatan magangmu di sini.',

            // Statistik Personal Mahasiswa
            'stats1' => [
                'label' => 'Lamaran Dikirim',
                'value' => Pendaftaran::where('mahasiswa_id', $mhsId)->count(),
                'desc'  => 'Total lamaranmu',
                'color' => 'blue'
            ],
            'stats2' => [
                'label' => 'Menunggu Seleksi',
                'value' => Pendaftaran::where('mahasiswa_id', $mhsId)->where('status', 'submitted')->count(),
                'desc'  => 'Sedang direview',
                'color' => 'yellow'
            ],
            'stats3' => [
                'label' => 'Diterima',
                'value' => Pendaftaran::where('mahasiswa_id', $mhsId)->where('status', 'accepted')->count(),
                'desc'  => 'Selamat!',
                'color' => 'green'
            ],
            'stats4' => [
                'label' => 'Ditolak',
                'value' => Pendaftaran::where('mahasiswa_id', $mhsId)->where('status', 'rejected')->count(),
                'desc'  => 'Jangan menyerah',
                'color' => 'red'
            ],
        ]);
    }
}
