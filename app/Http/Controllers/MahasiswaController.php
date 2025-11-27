<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of mahasiswa.
     */
    public function index(): View
    {
        $mahasiswas = Mahasiswa::with('user')
            ->latest()
            ->paginate(15);

        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Show mahasiswa detail.
     */
    public function show(Mahasiswa $mahasiswa): View
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show edit form for admin.
     */
    public function edit(Mahasiswa $mahasiswa): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Only admin can edit other mahasiswa
        if (!$pegawai || !in_array($pegawai->role, ['admin_eselon1', 'admin_eselon2', 'admin_eselon3'])) {
            abort(403, 'Hanya admin yang dapat mengedit data mahasiswa.');
        }

        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update mahasiswa data.
     */
    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Only admin can update
        if (!$pegawai || !in_array($pegawai->role, ['admin_eselon1', 'admin_eselon2', 'admin_eselon3'])) {
            abort(403, 'Hanya admin yang dapat mengubah data mahasiswa.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:mahasiswa,email,' . $mahasiswa->id,
            'no_telp' => 'nullable|string|max:20',
            'institusi_asal' => 'nullable|string|max:100',
            'jurusan' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:500',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.show', $mahasiswa)
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Show mahasiswa applications.
     */
    public function myApplications(): View
    {
        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->firstOrFail();

        $pendaftaran = $mahasiswa->pendaftaran()
            ->with('lowongan.eselon3')
            ->latest()
            ->paginate(10);

        return view('mahasiswa.applications', compact('pendaftaran'));
    }

    /**
     * Show mahasiswa active internships.
     */
    public function myInternships(): View
    {
        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->firstOrFail();

        $pesertaAktif = $mahasiswa->pendaftaran()
            ->whereHas('pesertaAktif', function ($query) {
                $query->where('status', 'aktif');
            })
            ->with('pesertaAktif.pembimbing.user', 'lowongan.eselon3')
            ->paginate(10);

        return view('mahasiswa.internships', compact('pesertaAktif'));
    }

    /**
     * Show available lowongan for mahasiswa.
     */
    public function availableLowongan(): View
    {
        $lowongan = \App\Models\Lowongan::published()
            ->with('eselon3')
            ->paginate(10);

        return view('mahasiswa.lowongan-list', compact('lowongan'));
    }
}
