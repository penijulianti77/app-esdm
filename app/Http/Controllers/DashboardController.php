<?php

namespace App\Http\Controllers;

use App\Models\Eselon1;
use App\Models\Eselon2;
use App\Models\Eselon3;
use App\Models\Lowongan;
use App\Models\Pendaftaran;
use App\Models\PesertaAktif;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();
        
        // Get user's role from pegawai relationship
        $role = optional($user->pegawai)->role ?? null;
        
        // If no role found, show message
        if (!$role) {
            return view('dashboard', [
                'message' => 'Profil Anda belum dikonfigurasi. Silakan hubungi administrator untuk mengatur role dan permissions.',
            ]);
        }
        
        // Route ke dashboard spesifik berdasarkan role
        return match($role) {
            'admin_eselon1' => $this->dashboardEselon1(),
            'admin_eselon2' => $this->dashboardEselon2(),
            'admin_eselon3' => $this->dashboardEselon3(),
            'pembimbing' => $this->dashboardPembimbing(),
            'mahasiswa' => $this->dashboardMahasiswa(),
            default => $this->dashboardDefault(),
        };
    }

    /**
     * Dashboard untuk Admin Eselon 1 (Badan Geologi)
     */
    private function dashboardEselon1(): View
    {
        $stats = [
            'total_lowongan' => Lowongan::count(),
            'lowongan_published' => Lowongan::published()->count(),
            'lowongan_pending' => Lowongan::whereIn('status', ['draft', 'verified', 'approved'])->count(),
            'lowongan_rejected' => Lowongan::rejected()->count(),
            
            'total_pendaftar' => Pendaftaran::count(),
            'pendaftar_accepted' => Pendaftaran::accepted()->count(),
            'pendaftar_rejected' => Pendaftaran::rejected()->count(),
            'pendaftar_submitted' => Pendaftaran::submitted()->count(),
            
            'total_peserta_aktif' => PesertaAktif::aktif()->count(),
            'total_peserta_selesai' => PesertaAktif::selesai()->count(),
            
            'total_eselon2' => Eselon2::count(),
            'total_eselon3' => Eselon3::count(),
        ];

        // Lowongan per status chart data
        $lowonganPerStatus = [
            'Draft' => Lowongan::draft()->count(),
            'Verified' => Lowongan::verified()->count(),
            'Approved' => Lowongan::approved()->count(),
            'Published' => Lowongan::published()->count(),
            'Rejected' => Lowongan::rejected()->count(),
        ];

        // Peserta per status
        $pesertaPerStatus = [
            'Aktif' => PesertaAktif::aktif()->count(),
            'Selesai' => PesertaAktif::selesai()->count(),
            'Batal' => PesertaAktif::batal()->count(),
        ];

        // Trend bulanan (last 6 months)
        $trendBulanan = $this->getTrendBulanan();

        return view('dashboard.admin-eselon1', [
            'stats' => $stats,
            'lowonganPerStatus' => $lowonganPerStatus,
            'pesertaPerStatus' => $pesertaPerStatus,
            'trendBulanan' => $trendBulanan,
        ]);
    }

    /**
     * Dashboard untuk Admin Eselon 2 (Unit/Kepala Seksi)
     */
    private function dashboardEselon2(): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Jika user tidak memiliki pegawai record, return dashboard default
        if (!$pegawai || !$pegawai->eselon2_id) {
            return view('dashboard', [
                'message' => 'Profile pegawai belum lengkap. Silakan hubungi administrator.',
            ]);
        }
        
        $eselon2Id = $pegawai->eselon2_id;

        // Lowongan dari unit ini
        $lowonganUnit = Lowongan::whereHas('eselon3', function($q) use ($eselon2Id) {
            $q->where('eselon2_id', $eselon2Id);
        })->get();

        $stats = [
            'lowongan_draft' => $lowonganUnit->where('status', 'draft')->count(),
            'lowongan_verified' => $lowonganUnit->where('status', 'verified')->count(),
            'lowongan_pending_approval' => $lowonganUnit->where('status', 'approved')->count(),
            'lowongan_published' => $lowonganUnit->where('status', 'published')->count(),
            
            'peserta_aktif' => PesertaAktif::whereHas('pendaftaran.lowongan.eselon3', function($q) use ($eselon2Id) {
                $q->where('eselon2_id', $eselon2Id);
            })->aktif()->count(),
            
            'peserta_selesai_bulan_ini' => PesertaAktif::whereHas('pendaftaran.lowongan.eselon3', function($q) use ($eselon2Id) {
                $q->where('eselon2_id', $eselon2Id);
            })->selesai()->whereMonth('updated_at', now()->month)->count(),
        ];

        // Pending tasks (lowongan yang perlu di-approve)
        $pendingApproval = $lowonganUnit->where('status', 'verified');

        return view('dashboard.admin-eselon2', [
            'stats' => $stats,
            'lowonganUnit' => $lowonganUnit,
            'pendingApproval' => $pendingApproval,
        ]);
    }

    /**
     * Dashboard untuk Admin Eselon 3 (Bidang)
     */
    private function dashboardEselon3(): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Jika user tidak memiliki pegawai record, return dashboard default
        if (!$pegawai || !$pegawai->eselon3_id) {
            return view('dashboard', [
                'message' => 'Profile pegawai belum lengkap. Silakan hubungi administrator.',
            ]);
        }
        
        $eselon3Id = $pegawai->eselon3_id;

        // Lowongan yang dibuat oleh admin ini
        $lowonganBidang = Lowongan::where('eselon3_id', $eselon3Id)->get();

        // Pendaftaran yang masuk untuk lowongan di bidang ini
        $pendaftaranMasuk = Pendaftaran::whereIn('lowongan_id', $lowonganBidang->pluck('id'))
            ->where('status', 'submitted')
            ->get();

        $stats = [
            'lowongan_draft' => $lowonganBidang->where('status', 'draft')->count(),
            'lowongan_verified' => $lowonganBidang->where('status', 'verified')->count(),
            'lowongan_approved' => $lowonganBidang->where('status', 'approved')->count(),
            'lowongan_published' => $lowonganBidang->where('status', 'published')->count(),
            
            'aplikasi_masuk' => $pendaftaranMasuk->count(),
            'aplikasi_accepted' => Pendaftaran::whereIn('lowongan_id', $lowonganBidang->pluck('id'))
                ->accepted()->count(),
            'aplikasi_rejected' => Pendaftaran::whereIn('lowongan_id', $lowonganBidang->pluck('id'))
                ->rejected()->count(),
            
            'peserta_aktif' => PesertaAktif::whereHas('pendaftaran.lowongan', function($q) use ($eselon3Id) {
                $q->where('eselon3_id', $eselon3Id);
            })->aktif()->count(),
        ];

        // Notifikasi deadline (peserta H-7 sebelum selesai)
        $pesertaAlmostFinished = PesertaAktif::whereHas('pendaftaran.lowongan', function($q) use ($eselon3Id) {
            $q->where('eselon3_id', $eselon3Id);
        })->aktif()->get()->filter(fn($p) => $p->isAlmostFinished());

        return view('dashboard.admin-eselon3', [
            'stats' => $stats,
            'lowonganBidang' => $lowonganBidang,
            'pendaftaranMasuk' => $pendaftaranMasuk,
            'pesertaAlmostFinished' => $pesertaAlmostFinished,
        ]);
    }

    /**
     * Dashboard untuk Pembimbing
     */
    private function dashboardPembimbing(): View
    {
        $user = Auth::user();
        
        // Pembimbing dashboard
        $pesertaBimbinganAktif = PesertaAktif::where('pembimbing_id', $user->id)
            ->aktif()
            ->with(['pendaftaran.mahasiswa', 'pendaftaran.lowongan'])
            ->get();

        $pesertaBimbinganSelesai = PesertaAktif::where('pembimbing_id', $user->id)
            ->selesai()
            ->whereMonth('updated_at', now()->month)
            ->get();

        // Evaluasi yang belum diisi
        $evaluasiPending = $pesertaBimbinganAktif
            ->filter(fn($p) => !$p->evaluasi()->bulan()->exists());

        $stats = [
            'peserta_binaan_aktif' => $pesertaBimbinganAktif->count(),
            'peserta_selesai_bulan_ini' => $pesertaBimbinganSelesai->count(),
            'evaluasi_pending' => $evaluasiPending->count(),
        ];

        return view('dashboard.pembimbing', [
            'stats' => $stats,
            'pesertaBimbinganAktif' => $pesertaBimbinganAktif,
            'pesertaBimbinganSelesai' => $pesertaBimbinganSelesai,
            'totalEvaluasi' => $evaluasiPending->count(),
            'evaluasiPending' => $evaluasiPending,
        ]);
    }

    /**
     * Dashboard untuk Mahasiswa
     */
    private function dashboardMahasiswa(): View
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;
        
        // Jika user bukan mahasiswa, return dashboard default
        if (!$mahasiswa) {
            return view('dashboard', [
                'message' => 'Profile mahasiswa belum lengkap. Silakan hubungi administrator.',
            ]);
        }

        // Aplikasi mahasiswa ini
        $aplikasiSaya = Pendaftaran::where('mahasiswa_id', $mahasiswa->id)
            ->with(['lowongan', 'pesertaAktif'])
            ->get();

        $stats = [
            'total_aplikasi' => $aplikasiSaya->count(),
            'aplikasi_submitted' => $aplikasiSaya->where('status', 'submitted')->count(),
            'aplikasi_accepted' => $aplikasiSaya->where('status', 'accepted')->count(),
            'aplikasi_rejected' => $aplikasiSaya->where('status', 'rejected')->count(),
        ];

        // Jika ada yang di-accept, cek apakah sudah menjadi peserta aktif
        $pesertaAktifSaya = null;
        $aplikasiAccepted = $aplikasiSaya->where('status', 'accepted')->first();
        if ($aplikasiAccepted) {
            $pesertaAktifSaya = $aplikasiAccepted->pesertaAktif;
        }

        // Lowongan trending/aktif
        $lowonganAktif = Lowongan::published()
            ->where('tanggal_mulai', '<=', now()->date())
            ->where('tanggal_selesai', '>=', now()->date())
            ->limit(5)
            ->get();

        return view('dashboard.mahasiswa', [
            'stats' => $stats,
            'aplikasiSaya' => $aplikasiSaya,
            'pesertaAktifSaya' => $pesertaAktifSaya,
            'lowonganAktif' => $lowonganAktif,
        ]);
    }

    /**
     * Default dashboard
     */
    private function dashboardDefault(): View
    {
        return view('dashboard', [
            'message' => 'Akses dashboard tidak tersedia untuk role Anda',
        ]);
    }

    /**
     * Get trend data untuk last 6 months
     */
    private function getTrendBulanan(): array
    {
        $trend = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i)->startOfMonth();
            $bulan = $date->translatedFormat('F Y');
            
            $trend[$bulan] = [
                'lowongan' => Lowongan::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count(),
                'pendaftar' => Pendaftaran::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count(),
                'peserta_aktif' => PesertaAktif::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count(),
            ];
        }
        
        return $trend;
    }
}
