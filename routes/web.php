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
    // Dashboard route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Lowongan routes (Internship Positions)
    Route::resource('lowongan', LowonganController::class);
    Route::post('lowongan/{lowongan}/verify', [LowonganController::class, 'verify'])->name('lowongan.verify');
    Route::post('lowongan/{lowongan}/approve', [LowonganController::class, 'approve'])->name('lowongan.approve');
    Route::post('lowongan/{lowongan}/reject', [LowonganController::class, 'reject'])->name('lowongan.reject');
    Route::post('lowongan/{lowongan}/reject-approval', [LowonganController::class, 'rejectApproval'])->name('lowongan.reject-approval');

    // Pendaftaran routes (Application)
    Route::prefix('pendaftaran')->group(function () {
        Route::get('/', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('/lowongan/{lowongan}/apply', [PendaftaranController::class, 'applyForm'])->name('pendaftaran.apply-form');
        Route::post('/lowongan/{lowongan}/apply', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::get('{pendaftaran}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
        Route::get('my-applications', [PendaftaranController::class, 'myApplications'])->name('pendaftaran.my-applications');
        Route::post('{pendaftaran}/accept', [PendaftaranController::class, 'accept'])->name('pendaftaran.accept');
        Route::post('{pendaftaran}/reject', [PendaftaranController::class, 'reject'])->name('pendaftaran.reject');
        Route::post('{pendaftaran}/withdraw', [PendaftaranController::class, 'withdraw'])->name('pendaftaran.withdraw');
    });

    // Peserta Aktif routes (Active Participants)
    Route::resource('peserta-aktif', PesertaAktifController::class);
    Route::post('peserta-aktif/{pesertaAktif}/complete', [PesertaAktifController::class, 'complete'])->name('peserta-aktif.complete');
    Route::post('peserta-aktif/{pesertaAktif}/cancel', [PesertaAktifController::class, 'cancel'])->name('peserta-aktif.cancel');

    // Evaluasi routes (Evaluation)
    Route::prefix('evaluasi')->group(function () {
        Route::get('/', [EvaluasiController::class, 'index'])->name('evaluasi.index');
        Route::get('bulanan/{pesertaAktif}', [EvaluasiController::class, 'createBulanan'])->name('evaluasi.bulanan-form');
        Route::post('bulanan/{pesertaAktif}', [EvaluasiController::class, 'storeBulanan'])->name('evaluasi.store-bulanan');
        Route::get('akhir/{pesertaAktif}', [EvaluasiController::class, 'createAkhir'])->name('evaluasi.akhir-form');
        Route::post('akhir/{pesertaAktif}', [EvaluasiController::class, 'storeAkhir'])->name('evaluasi.store-akhir');
        Route::get('{evaluasi}', [EvaluasiController::class, 'show'])->name('evaluasi.show');
    });

    // Mahasiswa routes (Student Profile)
    Route::prefix('mahasiswa')->group(function () {
        Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
        Route::get('profile', [MahasiswaController::class, 'show'])->name('mahasiswa.show');
        Route::get('edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
        Route::put('profile', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
        Route::get('my-applications', [MahasiswaController::class, 'myApplications'])->name('mahasiswa.my-applications');
        Route::get('my-internships', [MahasiswaController::class, 'myInternships'])->name('mahasiswa.my-internships');
        Route::get('available-lowongan', [MahasiswaController::class, 'availableLowongan'])->name('mahasiswa.available-lowongan');
    });

    // Report routes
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
