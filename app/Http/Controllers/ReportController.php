<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use App\Models\Pendaftaran;
use App\Models\PesertaAktif;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Show report dashboard untuk admin.
     */
    public function index(): View
    {
        $user = Auth::user();

        // Ensure user is admin
        $allowedRoles = ['admin_eselon1', 'admin_eselon2', 'admin_eselon3'];
        $userRole = optional($user->pegawai)->role ?? null;
        if (!in_array($userRole, $allowedRoles)) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $stats = [
            'total_lowongan' => Lowongan::count(),
            'lowongan_aktif' => Lowongan::published()->count(),
            'total_pendaftar' => Pendaftaran::count(),
            'pendaftar_diterima' => Pendaftaran::accepted()->count(),
            'total_peserta' => PesertaAktif::count(),
            'peserta_aktif' => PesertaAktif::aktif()->count(),
        ];

        return view('report.index', compact('stats'));
    }

    /**
     * Show lowongan report.
     */
    public function lowongan(Request $request): View
    {
        $user = Auth::user();
        $query = Lowongan::query();
        $userRole = optional($user->pegawai)->role ?? null;

        // Filter by Eselon 3 if not admin eselon1
        if ($userRole === 'admin_eselon3') {
            $eselon3Id = $user->pegawai->eselon3_id;
            $query->where('eselon3_id', $eselon3Id);
        } elseif ($userRole === 'admin_eselon2') {
            $eselon2Id = $user->pegawai->eselon2_id;
            $query->whereHas('eselon3', function (Builder $q) use ($eselon2Id) {
                $q->where('eselon2_id', $eselon2Id);
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by tanggal
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('created_at', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('created_at', '<=', $request->sampai_tanggal);
        }

        $lowongan = $query->with('eselon3', 'pegawai')
            ->paginate(20);

        return view('report.lowongan', compact('lowongan'));
    }

    /**
     * Export lowongan report to CSV.
     */
    public function lowonganExportCsv(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $user = Auth::user();
        $query = Lowongan::query();
        $userRole = optional($user->pegawai)->role ?? null;

        // Filter by Eselon 3
        if ($userRole === 'admin_eselon3') {
            $eselon3Id = $user->pegawai->eselon3_id;
            $query->where('eselon3_id', $eselon3Id);
        } elseif ($userRole === 'admin_eselon2') {
            $eselon2Id = $user->pegawai->eselon2_id;
            $query->whereHas('eselon3', function (Builder $q) use ($eselon2Id) {
                $q->where('eselon2_id', $eselon2Id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $lowongan = $query->with('eselon3', 'pegawai')->get();

        $filename = 'report_lowongan_' . date('Y-m-d H:i:s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($lowongan) {
            $file = fopen('php://output', 'w');

            // Header
            fputcsv($file, [
                'No.',
                'Bidang',
                'Posisi',
                'Deskripsi',
                'Kuota',
                'Status',
                'Dibuat Oleh',
                'Tanggal Dibuat',
            ]);

            // Data
            foreach ($lowongan as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->eselon3->nama,
                    $item->posisi,
                    $item->deskripsi,
                    $item->kuota,
                    $item->status,
                    $item->pegawai->user->name,
                    $item->created_at->format('d-m-Y'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show pendaftaran report.
     */
    public function pendaftaran(Request $request): View
    {
        $user = Auth::user();
        $query = Pendaftaran::query();
        $userRole = optional($user->pegawai)->role ?? null;

        // Filter by Eselon 3 if admin eselon3
        if ($userRole === 'admin_eselon3') {
            $eselon3Id = $user->pegawai->eselon3_id;
            $query->whereHas('lowongan', function (Builder $q) use ($eselon3Id) {
                $q->where('eselon3_id', $eselon3Id);
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pendaftaran = $query->with('mahasiswa.user', 'lowongan')
            ->paginate(20);

        return view('report.pendaftaran', compact('pendaftaran'));
    }

    /**
     * Export pendaftaran report to CSV.
     */
    public function pendaftaranExportCsv(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $user = Auth::user();
        $query = Pendaftaran::query();
        $userRole = optional($user->pegawai)->role ?? null;

        if ($userRole === 'admin_eselon3') {
            $eselon3Id = $user->pegawai->eselon3_id;
            $query->whereHas('lowongan', function (Builder $q) use ($eselon3Id) {
                $q->where('eselon3_id', $eselon3Id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pendaftaran = $query->with('mahasiswa.user', 'lowongan')->get();

        $filename = 'report_pendaftaran_' . date('Y-m-d H:i:s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($pendaftaran) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'No.',
                'Nama Mahasiswa',
                'NIM',
                'Email',
                'Posisi Lowongan',
                'Status',
                'Tanggal Mendaftar',
            ]);

            foreach ($pendaftaran as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->mahasiswa->user->name,
                    $item->mahasiswa->nim,
                    $item->mahasiswa->user->email,
                    $item->lowongan->posisi,
                    $item->status,
                    $item->created_at->format('d-m-Y'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show peserta report.
     */
    public function peserta(Request $request): View
    {
        $user = Auth::user();
        $query = PesertaAktif::query();
        $userRole = optional($user->pegawai)->role ?? null;

        // Filter by pembimbing
        if ($userRole === 'pembimbing') {
            $query->where('pembimbing_id', $user->id);
        } elseif ($userRole === 'admin_eselon3') {
            $eselon3Id = $user->pegawai->eselon3_id;
            $query->whereHas('pendaftaran.lowongan', function (Builder $q) use ($eselon3Id) {
                $q->where('eselon3_id', $eselon3Id);
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peserta = $query->with('pendaftaran.mahasiswa.user', 'pembimbing.user')
            ->paginate(20);

        return view('report.peserta', compact('peserta'));
    }

    /**
     * Export peserta report to CSV.
     */
    public function pesertaExportCsv(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $user = Auth::user();
        $query = PesertaAktif::query();
        $userRole = optional($user->pegawai)->role ?? null;

        if ($userRole === 'pembimbing') {
            $query->where('pembimbing_id', $user->id);
        } elseif ($userRole === 'admin_eselon3') {
            $eselon3Id = $user->pegawai->eselon3_id;
            $query->whereHas('pendaftaran.lowongan', function (Builder $q) use ($eselon3Id) {
                $q->where('eselon3_id', $eselon3Id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peserta = $query->with('pendaftaran.mahasiswa.user', 'pembimbing.user')->get();

        $filename = 'report_peserta_' . date('Y-m-d H:i:s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($peserta) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'No.',
                'Nama Peserta',
                'NIM',
                'Pembimbing',
                'Periode Mulai',
                'Periode Selesai',
                'Status',
                'Durasi (Hari)',
            ]);

            foreach ($peserta as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->pendaftaran->mahasiswa->user->name,
                    $item->pendaftaran->mahasiswa->nim,
                    $item->pembimbing->user->name,
                    $item->periode_mulai instanceof \DateTime ? $item->periode_mulai->format('d-m-Y') : \Carbon\Carbon::parse($item->periode_mulai)->format('d-m-Y'),
                    $item->periode_selesai instanceof \DateTime ? $item->periode_selesai->format('d-m-Y') : \Carbon\Carbon::parse($item->periode_selesai)->format('d-m-Y'),
                    $item->status,
                    $item->durasi_hari,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
