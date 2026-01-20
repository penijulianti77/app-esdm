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
     * Menampilkan form edit profil.
     */
    public function edit(string $id = null)
    {
        $user = auth()->user();

        // SKENARIO 1: Yang login adalah MAHASISWA (Edit Profil Sendiri)
        if ($user->mahasiswa) {
            // Abaikan $id dari URL, paksa gunakan data diri sendiri agar aman
            $mahasiswa = $user->mahasiswa;
            return view('mahasiswa.edit', compact('mahasiswa'));
        }

        // SKENARIO 2: Yang login adalah ADMIN (Edit Data Orang Lain)
        if ($user->pegawai && in_array($user->pegawai->role, ['admin_eselon1', 'admin_eselon2', 'admin_eselon3'])) {
            $mahasiswa = \App\Models\Mahasiswa::findOrFail($id);
            return view('mahasiswa.edit', compact('mahasiswa'));
        }

        // Jika bukan keduanya
        abort(403, 'Anda tidak memiliki akses untuk mengedit data ini.');
    }

    /**
     * Menyimpan perubahan data.
     */
    public function update(Request $request, string $id = null)
    {
        $user = auth()->user();
        $mahasiswa = null;

        // TENTUKAN TARGET DATA (Siapa yang mau diedit?)
        if ($user->mahasiswa) {
            $mahasiswa = $user->mahasiswa; // Mahasiswa edit diri sendiri
        } elseif ($user->pegawai) {
            $mahasiswa = \App\Models\Mahasiswa::findOrFail($id); // Admin edit orang lain
        } else {
            abort(403);
        }

        // VALIDASI INPUT
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'nullable|string|max:20',
            'institusi_asal' => 'nullable|string|max:255',
            'jurusan' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'cv_path' => 'nullable|file|mimes:pdf|max:2048', // Opsional upload CV
        ]);

        // UPDATE DATA
        $data = $request->only(['nama', 'nim', 'institusi_asal', 'jurusan', 'no_telp', 'alamat']);

        // Handle Upload CV (Jika ada)
        if ($request->hasFile('cv_path')) {
            $path = $request->file('cv_path')->store('cv_mahasiswa', 'public');
            $data['cv_path'] = $path;
        }

        $mahasiswa->update($data);

        // Redirect sesuai role
        if ($user->mahasiswa) {
            return redirect()->route('mahasiswa.show')->with('success', 'Profil berhasil diperbarui!');
        } else {
            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diubah admin.');
        }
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
