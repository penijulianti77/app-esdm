<?php

namespace App\Http\Controllers;

use App\Models\EvaluasiPeserta;
use App\Models\PesertaAktif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class EvaluasiController extends Controller
{
    /**
     * Display a listing of evaluasi.
     */
    public function index(): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        $query = EvaluasiPeserta::with('pesertaAktif.mahasiswa', 'pembimbing');
        
        // Hanya pembimbing lihat evaluasi yang mereka buat
        if ($pegawai && $pegawai->role === 'pembimbing') {
            $query->where('pembimbing_id', $user->id);
        }
        
        $evaluasis = $query->latest()->paginate(15);

        return view('evaluasi.index', compact('evaluasis'));
    }

    /**
     * Show detail evaluasi.
     */
    public function show(EvaluasiPeserta $evaluasi): View
    {
        return view('evaluasi.show', compact('evaluasi'));
    }

    /**
     * Show form untuk create evaluasi.
     */
    public function create(PesertaAktif $peserta): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Only pembimbing can create evaluasi
        if (!$pegawai || $pegawai->role !== 'pembimbing') {
            abort(403, 'Hanya pembimbing yang dapat membuat evaluasi.');
        }
        
        if ($peserta->pembimbing_id !== $user->id) {
            abort(403, 'Anda hanya bisa mengevaluasi peserta yang Anda bimbing.');
        }

        return view('evaluasi.create', compact('peserta'));
    }

    /**
     * Store evaluasi baru.
     */
    public function store(Request $request, PesertaAktif $peserta): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Only pembimbing can create
        if (!$pegawai || $pegawai->role !== 'pembimbing') {
            abort(403, 'Hanya pembimbing yang dapat membuat evaluasi.');
        }
        
        if ($peserta->pembimbing_id !== $user->id) {
            abort(403, 'Anda hanya bisa mengevaluasi peserta yang Anda bimbing.');
        }

        $validated = $request->validate([
            'bulan' => 'nullable|string',
            'nilai' => 'required|integer|min:0|max:100',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        EvaluasiPeserta::create([
            'peserta_aktif_id' => $peserta->id,
            'pembimbing_id' => $user->id,
            'bulan' => $validated['bulan'],
            'nilai' => $validated['nilai'],
            'keterangan' => $validated['keterangan'],
        ]);

        return redirect()->route('evaluasi.index')
            ->with('success', 'Evaluasi berhasil dibuat.');
    }

    /**
     * Show form untuk edit evaluasi.
     */
    public function edit(EvaluasiPeserta $evaluasi): View
    {
        $user = Auth::user();
        
        // Only pembimbing who created it can edit
        if ($evaluasi->pembimbing_id !== $user->id) {
            abort(403, 'Anda hanya bisa mengedit evaluasi yang Anda buat.');
        }

        return view('evaluasi.edit', compact('evaluasi'));
    }

    /**
     * Update evaluasi.
     */
    public function update(Request $request, EvaluasiPeserta $evaluasi): RedirectResponse
    {
        $user = Auth::user();
        
        // Only pembimbing who created it can edit
        if ($evaluasi->pembimbing_id !== $user->id) {
            abort(403, 'Anda hanya bisa mengedit evaluasi yang Anda buat.');
        }

        $validated = $request->validate([
            'bulan' => 'nullable|string',
            'nilai' => 'required|integer|min:0|max:100',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $evaluasi->update($validated);

        return redirect()->route('evaluasi.show', $evaluasi)
            ->with('success', 'Evaluasi berhasil diperbarui.');
    }

    /**
     * Show form evaluasi bulanan.
     */
    public function createBulanan(PesertaAktif $peserta): View
    {
        $user = Auth::user();
        
        if ($peserta->pembimbing_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        if ($peserta->status !== 'aktif') {
            abort(403, 'Hanya peserta AKTIF yang bisa dievaluasi.');
        }

        return view('evaluasi.bulanan-form', compact('peserta'));
    }

    /**
     * Store evaluasi bulanan.
     */
    public function storeBulanan(Request $request, PesertaAktif $peserta): RedirectResponse
    {
        $user = Auth::user();
        
        if ($peserta->pembimbing_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $validated = $request->validate([
            'nilai_kompetensi' => 'required|integer|min:0|max:100',
            'nilai_sikap' => 'required|integer|min:0|max:100',
            'catatan' => 'nullable|string|max:1000',
        ]);

        // Calculate average nilai
        $nilaiAkhir = ($validated['nilai_kompetensi'] + $validated['nilai_sikap']) / 2;

        EvaluasiPeserta::create([
            'peserta_aktif_id' => $peserta->id,
            'pembimbing_id' => $user->id,
            'tipe_evaluasi' => 'bulanan',
            'nilai_kompetensi' => $validated['nilai_kompetensi'],
            'nilai_sikap' => $validated['nilai_sikap'],
            'nilai_akhir' => $nilaiAkhir,
            'catatan' => $validated['catatan'],
            'tanggal_evaluasi' => now()->date(),
        ]);

        return redirect()->route('peserta-aktif.show', $peserta)
            ->with('success', 'Evaluasi bulanan berhasil disimpan.');
    }

    /**
     * Show form evaluasi akhir.
     */
    public function createAkhir(PesertaAktif $peserta): View
    {
        $user = Auth::user();
        
        if ($peserta->pembimbing_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        if ($peserta->status === 'aktif' && $peserta->periode_selesai > now()->date()) {
            abort(403, 'Periode magang masih berlangsung.');
        }

        // Get evaluasi bulanan sebelumnya
        $evaluasiBulanan = $peserta->evaluasi()
            ->where('tipe_evaluasi', 'bulanan')
            ->orderBy('tanggal_evaluasi')
            ->get();

        return view('evaluasi.akhir-form', [
            'peserta' => $peserta,
            'evaluasiBulanan' => $evaluasiBulanan,
        ]);
    }

    /**
     * Store evaluasi akhir.
     */
    public function storeAkhir(Request $request, PesertaAktif $peserta): RedirectResponse
    {
        $user = Auth::user();
        
        if ($peserta->pembimbing_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $validated = $request->validate([
            'nilai_kompetensi' => 'required|integer|min:0|max:100',
            'nilai_sikap' => 'required|integer|min:0|max:100',
            'catatan' => 'required|string|max:2000',
        ]);

        // Cek apakah sudah ada evaluasi akhir
        $exists = $peserta->evaluasi()
            ->where('tipe_evaluasi', 'akhir')
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'Evaluasi akhir sudah ada.');
        }

        // Calculate nilai akhir
        $nilaiAkhir = ($validated['nilai_kompetensi'] + $validated['nilai_sikap']) / 2;

        EvaluasiPeserta::create([
            'peserta_aktif_id' => $peserta->id,
            'pembimbing_id' => $user->id,
            'tipe_evaluasi' => 'akhir',
            'nilai_kompetensi' => $validated['nilai_kompetensi'],
            'nilai_sikap' => $validated['nilai_sikap'],
            'nilai_akhir' => $nilaiAkhir,
            'catatan' => $validated['catatan'],
            'tanggal_evaluasi' => now()->date(),
        ]);

        // TODO: Generate certificate
        // $peserta->update(['sertifikat_url' => $sertifikatUrl]);

        return redirect()->route('peserta-aktif.show', $peserta)
            ->with('success', 'Evaluasi akhir berhasil disimpan.');
    }
}
