<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use App\Models\Eselon3;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class LowonganController extends Controller
{
    /**
     * Display a listing of lowongan.
     */
    public function index(): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        $query = Lowongan::with('eselon3', 'createdBy');

        // Role-based filtering
        if ($pegawai && $pegawai->role === 'admin_eselon3') {
            // Admin Eselon 3 hanya lihat lowongan di bidangnya
            $query->where('eselon3_id', $pegawai->eselon3_id);
        } elseif ($pegawai && $pegawai->role === 'admin_eselon2') {
            // Admin Eselon 2 lihat lowongan di unit mereka
            $query->whereHas('eselon3', function($q) use ($pegawai) {
                $q->where('eselon2_id', $pegawai->eselon2_id);
            });
        }

        $lowongans = $query->latest()->paginate(15);

        return view('lowongan.index', compact('lowongans'));
    }

    /**
     * Show the form for creating a new lowongan.
     */
    public function create(): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Only admin eselon 3 can create lowongan
        if (!$pegawai || $pegawai->role !== 'admin_eselon3') {
            abort(403, 'Hanya Admin Eselon 3 yang dapat membuat lowongan.');
        }
        
        return view('lowongan.create', [
            'eselon3' => Eselon3::find($pegawai->eselon3_id),
        ]);
    }

    /**
     * Store a newly created lowongan in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Only admin eselon 3 can create
        if (!$pegawai || $pegawai->role !== 'admin_eselon3') {
            abort(403, 'Hanya Admin Eselon 3 yang dapat membuat lowongan.');
        }
        
        $validated = $request->validate([
            'posisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:1|max:100',
            'persyaratan' => 'required|string',
            'tunjangan' => 'nullable|string',
            'durasi' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        $lowongan = Lowongan::create([
            ...$validated,
            'eselon3_id' => $pegawai->eselon3_id,
            'created_by' => $user->id,
        ]);

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan berhasil dibuat dengan status ' . ucfirst($lowongan->status) . '.');
    }

    /**
     * Display the specified lowongan.
     */
    public function show(Lowongan $lowongan): View
    {
        $lowongan->load('eselon3', 'createdBy', 'pendaftaran.mahasiswa');
        
        return view('lowongan.show', compact('lowongan'));
    }

    /**
     * Show the form for editing the specified lowongan.
     */
    public function edit(Lowongan $lowongan): View
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Only owner (eselon 3) can edit
        if (!$pegawai || $pegawai->eselon3_id !== $lowongan->eselon3_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit lowongan ini.');
        }

        return view('lowongan.edit', compact('lowongan'));
    }

    /**
     * Update the specified lowongan in storage.
     */
    public function update(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Only owner can edit
        if (!$pegawai || $pegawai->eselon3_id !== $lowongan->eselon3_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit lowongan ini.');
        }

        $validated = $request->validate([
            'posisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:1|max:100',
            'persyaratan' => 'required|string',
            'tunjangan' => 'nullable|string',
            'durasi' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        $lowongan->update($validated);

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    /**
     * Remove the specified lowongan from storage.
     */
    public function destroy(Lowongan $lowongan): RedirectResponse
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;
        
        // Only owner can delete
        if (!$pegawai || $pegawai->eselon3_id !== $lowongan->eselon3_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus lowongan ini.');
        }

        // Hanya bisa delete jika tidak ada pendaftar
        if ($lowongan->pendaftaran()->exists()) {
            return redirect()->back()
                ->with('error', 'Lowongan tidak bisa dihapus karena sudah ada yang mendaftar.');
        }

        $lowongan->delete();

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }

    /**
     * Verify lowongan (Admin Eselon 3)
     */
    public function verify(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $this->authorize('lowongan.verify');

        if ($lowongan->status !== 'draft') {
            return redirect()->back()
                ->with('error', 'Hanya lowongan DRAFT yang bisa diverifikasi.');
        }

        $lowongan->update([
            'status' => 'verified',
            'catatan_verifikasi' => $request->catatan,
        ]);

        // TODO: Send email notification
        // event(new LowonganVerified($lowongan));

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan berhasil diverifikasi.');
    }

    /**
     * Reject lowongan (Admin Eselon 3)
     */
    public function reject(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $this->authorize('lowongan.verify');

        $validated = $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $lowongan->update([
            'status' => 'rejected',
            'catatan_verifikasi' => $validated['catatan'],
        ]);

        // TODO: Send email notification
        // event(new LowonganRejected($lowongan));

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan ditolak.');
    }

    /**
     * Approve lowongan (Admin Eselon 2)
     */
    public function approve(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $this->authorize('lowongan.approve');

        if ($lowongan->status !== 'verified') {
            return redirect()->back()
                ->with('error', 'Hanya lowongan VERIFIED yang bisa di-approve.');
        }

        $lowongan->update([
            'status' => 'approved',
            'catatan_approval' => $request->catatan,
        ]);

        return redirect()->route('lowongan.show', $lowongan)
            ->with('success', 'Lowongan berhasil di-approve.');
    }

    /**
     * Reject lowongan approval (Admin Eselon 2)
     */
    public function rejectApproval(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $this->authorize('lowongan.approve');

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
