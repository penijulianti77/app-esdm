<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PesertaAktifController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authenticated routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // --- DASHBOARD ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- LOWONGAN (Internship Positions) ---
    Route::resource('lowongan', LowonganController::class);

    // [FIX] Menggunakan PATCH sesuai form di View
    Route::patch('lowongan/{lowongan}/verify', [LowonganController::class, 'verify'])->name('lowongan.verify');
    Route::patch('lowongan/{lowongan}/approve', [LowonganController::class, 'approve'])->name('lowongan.approve');
    Route::patch('lowongan/{lowongan}/reject', [LowonganController::class, 'reject'])->name('lowongan.reject');
    // [FIX] Nama route disesuaikan camelCase agar cocok dengan controller/view
    Route::patch('lowongan/{lowongan}/reject-approval', [LowonganController::class, 'rejectApproval'])->name('lowongan.rejectApproval');

    // --- PENDAFTARAN (Application) ---
    Route::prefix('pendaftaran')->group(function () {
        Route::get('/', [PendaftaranController::class, 'index'])->name('pendaftaran.index');

        // Rute spesifik (Harus di ATAS rute {pendaftaran})
        Route::get('my-applications', [PendaftaranController::class, 'myApplications'])->name('pendaftaran.my-applications');

        // [FIX] Nama route diubah jadi 'pendaftaran.create' agar cocok dengan tombol "Lamar Sekarang" di view
        Route::get('/lowongan/{lowongan}/apply', [PendaftaranController::class, 'applyForm'])->name('pendaftaran.create');
        Route::post('/lowongan/{lowongan}/apply', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

        // Rute Wildcard {pendaftaran} (Harus paling BAWAH)
        Route::get('{pendaftaran}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');

        // Aksi Approval/Reject Pendaftaran (Biasanya PATCH/PUT lebih tepat, tapi POST juga bisa jika form tidak pakai @method)
        Route::post('{pendaftaran}/accept', [PendaftaranController::class, 'accept'])->name('pendaftaran.accept');
        Route::post('{pendaftaran}/reject', [PendaftaranController::class, 'reject'])->name('pendaftaran.reject');
        Route::post('{pendaftaran}/withdraw', [PendaftaranController::class, 'withdraw'])->name('pendaftaran.withdraw');
    });

    // --- PESERTA AKTIF ---
    Route::resource('peserta-aktif', PesertaAktifController::class);
    Route::post('peserta-aktif/{pesertaAktif}/complete', [PesertaAktifController::class, 'complete'])->name('peserta-aktif.complete');
    Route::post('peserta-aktif/{pesertaAktif}/cancel', [PesertaAktifController::class, 'cancel'])->name('peserta-aktif.cancel');

    // --- EVALUASI ---
    Route::prefix('evaluasi')->group(function () {
        Route::get('/', [EvaluasiController::class, 'index'])->name('evaluasi.index');
        Route::get('bulanan/{pesertaAktif}', [EvaluasiController::class, 'createBulanan'])->name('evaluasi.bulanan-form');
        Route::post('bulanan/{pesertaAktif}', [EvaluasiController::class, 'storeBulanan'])->name('evaluasi.store-bulanan');
        Route::get('akhir/{pesertaAktif}', [EvaluasiController::class, 'createAkhir'])->name('evaluasi.akhir-form');
        Route::post('akhir/{pesertaAktif}', [EvaluasiController::class, 'storeAkhir'])->name('evaluasi.store-akhir');
        Route::get('{evaluasi}', [EvaluasiController::class, 'show'])->name('evaluasi.show');
    });

    // --- MAHASISWA PROFILE ---
    Route::prefix('mahasiswa')->group(function () {
        Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
        Route::get('profile', [MahasiswaController::class, 'show'])->name('mahasiswa.show');

        // [NOTE] Pastikan controller MahasiswaController::edit menghandle logic edit sendiri/admin
        Route::get('edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
        Route::put('profile', [MahasiswaController::class, 'update'])->name('mahasiswa.update');

        Route::get('my-applications', [MahasiswaController::class, 'myApplications'])->name('mahasiswa.my-applications');
        Route::get('my-internships', [MahasiswaController::class, 'myInternships'])->name('mahasiswa.my-internships');
        Route::get('available-lowongan', [MahasiswaController::class, 'availableLowongan'])->name('mahasiswa.available-lowongan');
    });

    // --- REPORTS ---
    Route::prefix('reports')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('reports.index');
        Route::get('lowongan', [ReportController::class, 'lowongan'])->name('reports.lowongan');
        Route::get('lowongan/export-csv', [ReportController::class, 'lowonganExportCsv'])->name('reports.lowongan-export-csv');
        Route::get('pendaftaran', [ReportController::class, 'pendaftaran'])->name('reports.pendaftaran');
        Route::get('pendaftaran/export-csv', [ReportController::class, 'pendaftaranExportCsv'])->name('reports.pendaftaran-export-csv');
        Route::get('peserta', [ReportController::class, 'peserta'])->name('reports.peserta');
        Route::get('peserta/export-csv', [ReportController::class, 'pesertaExportCsv'])->name('reports.peserta-export-csv');
    });
});
