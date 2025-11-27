<?php

namespace App\Http\Controllers;

use App\Models\PesertaAktif;
use App\Models\Pendaftaran;
use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesertaAktifController extends Controller
{
    /**
     * Display listing peserta aktif.
     */
    public function index(): View
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $pegawai = $user->pegawai;
        
        $query = PesertaAktif::with(['pendaftaran.mahasiswa', 'pendaftaran.lowongan', 'pembimbing']);
        
        // Role-based filtering
        if ($pegawai && $pegawai->role === 'admin_eselon3') {
            // Admin Eselon 3 lihat peserta di bidang mereka
            $query->whereHas('pendaftaran.lowongan', function($q) use ($pegawai) {
                $q->where('eselon3_id', $pegawai->eselon3_id);
            });
        } elseif ($pegawai && $pegawai->role === 'admin_eselon2') {
            // Admin Eselon 2 lihat peserta di unit mereka
            $query->whereHas('pendaftaran.lowongan.eselon3', function($q) use ($pegawai) {
                $q->where('eselon2_id', $pegawai->eselon2_id);
            });
        } elseif ($pegawai && $pegawai->role === 'pembimbing') {
            // Pembimbing hanya lihat peserta yang mereka bimbing
            $query->where('pembimbing_id', $user->id);
        }

        $pesertaAktifs = $query->latest()->paginate(15);

        return view('peserta-aktif.index', compact('pesertaAktifs'));
    }

    /**
     * Show form untuk aktivasi peserta.
     */
    public function create(Pendaftaran $pendaftaran): View
    {
        if ($pendaftaran->status !== 'accepted') {
            abort(403, 'Hanya pendaftaran ACCEPTED yang bisa diaktifkan.');
        }

        // Ambil pegawai dari eselon 3 yang sama dengan lowongan
        $pembimbingList = Pegawai::where('eselon3_id', $pendaftaran->lowongan->eselon3_id)
            ->where('status', 'aktif')
            ->get();

        return view('peserta-aktif.create', [
            'pendaftaran' => $pendaftaran,
            'pembimbingList' => $pembimbingList,
        ]);
    }

    /**
     * Store peserta aktif baru (aktivasi peserta).
     */
    public function store(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        if ($pendaftaran->status !== 'accepted') {
            return redirect()->back()
                ->with('error', 'Hanya pendaftaran ACCEPTED yang bisa diaktifkan.');
        }

        $validated = $request->validate([
            'pembimbing_id' => 'required|exists:users,id',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after:periode_mulai',
        ]);

        // Cek apakah sudah ada peserta aktif
        if ($pendaftaran->pesertaAktif()->exists()) {
            return redirect()->back()
                ->with('error', 'Pendaftaran ini sudah diaktifkan.');
        }

        // Create peserta aktif
        $peserta = PesertaAktif::create([
            'pendaftaran_id' => $pendaftaran->id,
            'pembimbing_id' => $validated['pembimbing_id'],
            'periode_mulai' => $validated['periode_mulai'],
            'periode_selesai' => $validated['periode_selesai'],
            'status' => 'aktif',
        ]);

        // TODO: Send email notifications
        // event(new PesertaActivated($peserta));

        return redirect()->route('peserta-aktif.show', $peserta)
            ->with('success', 'Peserta berhasil diaktifkan.');
    }

    /**
     * Show detail peserta aktif.
     */
    public function show(PesertaAktif $peserta): View
    {
        $peserta->load(['pendaftaran.mahasiswa', 'pendaftaran.lowongan', 'pembimbing', 'evaluasi']);

        return view('peserta-aktif.show', compact('peserta'));
    }

    /**
     * Complete peserta (selesaikan peserta magang).
     */
    public function complete(Request $request, PesertaAktif $peserta): RedirectResponse
    {
        if ($peserta->status !== 'aktif') {
            return redirect()->back()
                ->with('error', 'Hanya peserta AKTIF yang bisa diselesaikan.');
        }

        $peserta->update([
            'status' => 'selesai',
            'sertifikat_url' => $request->sertifikat_url,
        ]);

        // TODO: Send email notification & generate certificate
        // event(new PesertaCompleted($peserta));

        return redirect()->route('peserta-aktif.show', $peserta)
            ->with('success', 'Peserta berhasil diselesaikan.');
    }

    /**
     * Cancel peserta (batalkan peserta).
     */
    public function cancel(Request $request, PesertaAktif $peserta): RedirectResponse
    {
        if ($peserta->status === 'selesai' || $peserta->status === 'batal') {
            return redirect()->back()
                ->with('error', 'Peserta tidak bisa dibatalkan.');
        }

        $validated = $request->validate([
            'catatan_pembatalan' => 'required|string|max:1000',
        ]);

        $peserta->update([
            'status' => 'batal',
            'catatan_pembatalan' => $validated['catatan_pembatalan'],
        ]);

        return redirect()->route('peserta-aktif.index')
            ->with('success', 'Peserta berhasil dibatalkan.');
    }
}
