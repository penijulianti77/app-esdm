<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Lowongan;
use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    /**
     * Display a listing of pendaftaran (for admin).
     */
    public function index(): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        $query = Pendaftaran::with('mahasiswa', 'lowongan', 'diseleksiOleh');

        // Role-based filtering
        if ($pegawai && $pegawai->role === 'admin_eselon3') {
            $query->whereHas('lowongan', function ($q) use ($pegawai) {
                $q->where('eselon3_id', $pegawai->eselon3_id);
            });
        } elseif ($pegawai && $pegawai->role === 'admin_eselon2') {
            $query->whereHas('lowongan.eselon3', function ($q) use ($pegawai) {
                $q->where('eselon2_id', $pegawai->eselon2_id);
            });
        }

        $pendaftarans = $query->latest()->paginate(15);

        return view('pendaftaran.index', compact('pendaftarans'));
    }

    /**
     * Show form untuk apply lowongan.
     * PERBAIKAN: Nama fungsi disesuaikan dengan route (applyForm)
     */
    public function applyForm(Lowongan $lowongan): View
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        if (!$mahasiswa) {
            abort(403, 'Hanya mahasiswa yang dapat mendaftar.');
        }

        // Check if sudah apply
        $sudahApply = Pendaftaran::where('mahasiswa_id', $mahasiswa->id)
            ->where('lowongan_id', $lowongan->id)
            ->exists();

        if ($sudahApply) {
            abort(403, 'Anda sudah mendaftar lowongan ini.');
        }

        return view('pendaftaran.create', compact('lowongan', 'mahasiswa'));
    }

    /**
     * Store pendaftaran baru (mahasiswa apply lowongan).
     */
    public function store(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        if (!$mahasiswa) {
            abort(403, 'Hanya mahasiswa yang dapat mendaftar.');
        }

        // Cek apakah sudah apply
        $exists = Pendaftaran::where('mahasiswa_id', $mahasiswa->id)
            ->where('lowongan_id', $lowongan->id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'Anda sudah mendaftar lowongan ini.');
        }

        $validated = $request->validate([
            'surat_motivasi' => 'required|string|max:1000',
            'pengalaman' => 'nullable|string|max:1000',
            'dokumen' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $dokumenPath = null;
        if ($request->hasFile('dokumen')) {
            $dokumenPath = $request->file('dokumen')->store('dokumen/pendaftaran', 'public');
        }

        // Create pendaftaran
        $pendaftaran = Pendaftaran::create([
            'mahasiswa_id' => $mahasiswa->id,
            'lowongan_id' => $lowongan->id,
            'status' => 'submitted', // <--- PERBAIKAN: 'pending' -> 'submitted'
            'surat_motivasi' => $validated['surat_motivasi'], // Mapping manual karena kolom beda
            'catatan_seleksi' => $validated['pengalaman'] ?? null, // Simpan pengalaman di catatan atau kolom khusus jika ada
            'dokumen_cv' => $dokumenPath, // Mapping ke kolom dokumen_cv
        ]);

        // Note: Di atas saya sesuaikan mapping kolomnya agar tidak error.
        // Jika tabel Anda punya kolom 'pengalaman', ganti 'catatan_seleksi' jadi 'pengalaman'.
        // Jika tabel Anda punya kolom 'dokumen_surat', sesuaikan juga.
        // Tapi 'status' => 'submitted' adalah KUNCI PERBAIKAN error ini.

        return redirect()->route('pendaftaran.my-applications') // Redirect ke list aplikasi saya
            ->with('success', 'Aplikasi Anda berhasil dikirim. Silakan tunggu persetujuan admin.');
    }

    /**
     * Show detail pendaftaran.
     */
    public function show(Pendaftaran $pendaftaran): View
    {
        return view('pendaftaran.show', compact('pendaftaran'));
    }

    /**
     * Menampilkan daftar aplikasi saya (Mahasiswa)
     */
    public function myApplications(): View
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        if (!$mahasiswa) abort(403);

        $pendaftarans = Pendaftaran::with('lowongan')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->get();

        return view('pendaftaran.my_applications', compact('pendaftarans'));
    }

    /**
     * Accept pendaftaran (Admin).
     */
    public function accept(Pendaftaran $pendaftaran): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        if (!$pegawai || !in_array($pegawai->role, ['admin_eselon1', 'admin_eselon2', 'admin_eselon3'])) {
            abort(403, 'Hanya admin yang dapat menerima pendaftaran.');
        }

        // PERBAIKAN: Cek status 'submitted', bukan 'pending'
        if ($pendaftaran->status !== 'submitted') {
            return redirect()->back()
                ->with('error', 'Hanya pendaftaran dengan status SUBMITTED yang bisa diterima.');
        }

        $pendaftaran->update([
            'status' => 'accepted',
            'tanggal_seleksi' => now(),
            'diseleksi_oleh' => $user->id,
        ]);

        return redirect()->route('pendaftaran.show', $pendaftaran)
            ->with('success', 'Pendaftaran telah diterima.');
    }

    /**
     * Reject pendaftaran (Admin).
     */
    public function reject(Pendaftaran $pendaftaran): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        if (!$pegawai || !in_array($pegawai->role, ['admin_eselon1', 'admin_eselon2', 'admin_eselon3'])) {
            abort(403, 'Hanya admin yang dapat menolak pendaftaran.');
        }

        // PERBAIKAN: Cek status 'submitted', bukan 'pending'
        if ($pendaftaran->status !== 'submitted') {
            return redirect()->back()
                ->with('error', 'Hanya pendaftaran dengan status SUBMITTED yang bisa ditolak.');
        }

        $pendaftaran->update([
            'status' => 'rejected',
            'tanggal_seleksi' => now(),
            'diseleksi_oleh' => $user->id,
        ]);

        return redirect()->route('pendaftaran.show', $pendaftaran)
            ->with('success', 'Pendaftaran telah ditolak.');
    }

    /**
     * Withdraw aplikasi (mahasiswa).
     */
    public function withdraw(Pendaftaran $pendaftaran): RedirectResponse
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        if ($pendaftaran->mahasiswa_id !== $mahasiswa->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        if ($pendaftaran->status === 'withdrawn' || $pendaftaran->status === 'rejected') {
            return redirect()->back()->with('error', 'Aplikasi tidak bisa di-withdraw.');
        }

        $pendaftaran->update([
            'status' => 'withdrawn',
        ]);

        return redirect()->route('pendaftaran.my-applications')
            ->with('success', 'Aplikasi berhasil dibatalkan.');
    }
}
