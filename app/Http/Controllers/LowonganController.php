<?php

namespace App\Http\Controllers;

use App\Models\Eselon3;
use App\Models\Lowongan;
use Illuminate\View\View;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LowonganController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $query = Lowongan::with('eselon3', 'createdBy');

        // --- FILTER BERDASARKAN ROLE ---
        if ($user->pegawai) {
            if ($user->pegawai->role === 'admin_eselon3') {
                $query->where('eselon3_id', $user->pegawai->eselon3_id);
            } elseif ($user->pegawai->role === 'admin_eselon2') {
                $query->whereHas('eselon3', function ($q) use ($user) {
                    $q->where('eselon2_id', $user->pegawai->eselon2_id);
                });
            }
        } elseif ($user->mahasiswa) {
            $query->where('status', 'published');
            $query->where('tanggal_selesai', '>=', now());
        } else {
            $query->where('status', 'published');
        }

        $lowongans = $query->latest()->paginate(15);
        return view('lowongan.index', compact('lowongans'));
    }

    public function create(): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        if (!$pegawai || $pegawai->role !== 'admin_eselon3') {
            abort(403, 'Hanya Admin Eselon 3 yang dapat membuat lowongan.');
        }

        return view('lowongan.create', [
            'eselon3s' => Eselon3::where('id', $pegawai->eselon3_id)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        if (!$pegawai || $pegawai->role !== 'admin_eselon3') {
            abort(403, 'Hanya Admin Eselon 3 yang dapat membuat lowongan.');
        }

        $validated = $request->validate([
            'posisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:1|max:100',
            'persyaratan' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required|in:draft,published',
            'tunjangan' => 'nullable|string',
        ]);

        $tunjangan = $request->input('tunjangan');
        $deskripsiFinal = $validated['deskripsi'];
        if (!empty($tunjangan)) {
            $deskripsiFinal .= "\n\nTunjangan:\n" . $tunjangan;
        }

        Lowongan::create([
            'judul' => $validated['posisi'],
            'deskripsi' => $deskripsiFinal,
            'kuota' => $validated['kuota'],
            'kualifikasi' => $validated['persyaratan'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'status' => $validated['status'],
            'eselon3_id' => $pegawai->eselon3_id,
            'created_by' => $user->id,
        ]);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    public function show(Lowongan $lowongan): View
    {
        // [FIX] Tambahkan loadCount('pendaftaran') agar view tahu jumlah pelamar
        $lowongan->load('eselon3', 'createdBy')->loadCount('pendaftaran');

        $user = Auth::user();
        $existingPendaftaran = null;
        $sedangMagang = null;

        if ($user && $user->mahasiswa) {
            $existingPendaftaran = Pendaftaran::where('mahasiswa_id', $user->mahasiswa->id)
                ->where('lowongan_id', $lowongan->id)
                ->first();

            $sedangMagang = Pendaftaran::where('mahasiswa_id', $user->mahasiswa->id)
                ->whereIn('status', ['accepted', 'diterima', 'aktif'])
                ->with('lowongan')
                ->first();
        }

        return view('lowongan.show', [
            'lowongan' => $lowongan,
            'existingPendaftaran' => $existingPendaftaran,
            'sedangMagang' => $sedangMagang
        ]);
    }

    public function edit(Lowongan $lowongan): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        if (!$pegawai || $pegawai->eselon3_id !== $lowongan->eselon3_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit lowongan ini.');
        }

        return view('lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        if (!$pegawai || $pegawai->eselon3_id !== $lowongan->eselon3_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit lowongan ini.');
        }

        $validated = $request->validate([
            'posisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:1|max:100',
            'persyaratan' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required|in:draft,published',
            'tunjangan' => 'nullable|string',
        ]);

        $tunjangan = $request->input('tunjangan');
        $deskripsiFinal = $validated['deskripsi'];
        if (!empty($tunjangan)) {
            $deskripsiFinal .= "\n\nTunjangan:\n" . $tunjangan;
        }

        $lowongan->update([
            'judul' => $validated['posisi'],
            'deskripsi' => $deskripsiFinal,
            'kuota' => $validated['kuota'],
            'kualifikasi' => $validated['persyaratan'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Lowongan $lowongan): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        if (!$pegawai || $pegawai->eselon3_id !== $lowongan->eselon3_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus lowongan ini.');
        }

        // Cek jika sudah ada pelamar
        if ($lowongan->pendaftaran()->count() > 0) {
            return redirect()->back()
                ->with('error', 'GAGAL: Lowongan tidak bisa dihapus karena sudah ada mahasiswa yang melamar. Silakan tolak semua pelamar terlebih dahulu atau arsipkan.');
        }

        $lowongan->delete();

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus secara permanen.');
    }

    public function verify(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        if (!$pegawai || $pegawai->role !== 'admin_eselon2') {
            abort(403, 'Akses Ditolak. Verifikasi hanya boleh dilakukan oleh Admin Eselon 2 (Atasan).');
        }

        if ($lowongan->eselon3->eselon2_id !== $pegawai->eselon2_id) {
            abort(403, 'Anda tidak berhak memverifikasi lowongan dari Unit Kerja lain.');
        }

        if ($lowongan->status !== 'draft') {
            return redirect()->back()
                ->with('error', 'Hanya lowongan DRAFT yang bisa diverifikasi.');
        }

        $lowongan->update([
            'status' => 'verified',
            'catatan_verifikasi' => $request->catatan,
        ]);

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan berhasil diverifikasi. Menunggu Approval.');
    }

    public function reject(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $validated = $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $lowongan->update([
            'status' => 'rejected',
            'catatan_verifikasi' => $validated['catatan'],
        ]);

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan ditolak.');
    }

    public function approve(Request $request, Lowongan $lowongan): RedirectResponse
    {
        if ($lowongan->status !== 'verified') {
            return redirect()->back()
                ->with('error', 'Hanya lowongan VERIFIED yang bisa di-approve.');
        }

        $lowongan->update([
            'status' => 'published',
            'catatan_approval' => $request->catatan,
        ]);

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan berhasil di-publish.');
    }

    public function rejectApproval(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $validated = $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $lowongan->update([
            'status' => 'rejected',
            'catatan_approval' => $validated['catatan'],
        ]);

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan approval ditolak.');
    }
}
