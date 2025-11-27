@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="page-header">
        <h1>📊 Laporan & Statistik</h1>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <p style="color: #666; margin: 0 0 0.5rem 0;">Total Lowongan</p>
            <h2 style="font-size: 2.5rem; margin: 0.5rem 0; color: #667eea;">{{ $totalLowongan ?? 0 }}</h2>
            <p style="color: #999; margin: 0;">Pekerjaan tersedia</p>
        </div>

        <div class="card" style="text-align: center;">
            <p style="color: #666; margin: 0 0 0.5rem 0;">Total Pendaftaran</p>
            <h2 style="font-size: 2.5rem; margin: 0.5rem 0; color: #667eea;">{{ $totalPendaftaran ?? 0 }}</h2>
            <p style="color: #999; margin: 0;">Aplikasi masuk</p>
        </div>

        <div class="card" style="text-align: center;">
            <p style="color: #666; margin: 0 0 0.5rem 0;">Peserta Aktif</p>
            <h2 style="font-size: 2.5rem; margin: 0.5rem 0; color: #667eea;">{{ $totalPesertaAktif ?? 0 }}</h2>
            <p style="color: #999; margin: 0;">Magang berlangsung</p>
        </div>

        <div class="card" style="text-align: center;">
            <p style="color: #666; margin: 0 0 0.5rem 0;">Total Mahasiswa</p>
            <h2 style="font-size: 2.5rem; margin: 0.5rem 0; color: #667eea;">{{ $totalMahasiswa ?? 0 }}</h2>
            <p style="color: #999; margin: 0;">Peserta terdaftar</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div class="card">
            <h3>📋 Status Pendaftaran</h3>
            <div style="margin-top: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f5f5f5; border-radius: 4px; margin-bottom: 1rem;">
                    <span>Diterima</span>
                    <span class="badge badge-success">{{ $pendaftaranDiterima ?? 0 }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f5f5f5; border-radius: 4px; margin-bottom: 1rem;">
                    <span>Ditolak</span>
                    <span class="badge badge-danger">{{ $pendaftaranDitolak ?? 0 }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f5f5f5; border-radius: 4px;">
                    <span>Menunggu</span>
                    <span class="badge badge-warning">{{ $pendaftaranMenunggu ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>👥 Status Mahasiswa</h3>
            <div style="margin-top: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f5f5f5; border-radius: 4px; margin-bottom: 1rem;">
                    <span>Aktif</span>
                    <span class="badge badge-success">{{ $mahasiswaAktif ?? 0 }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f5f5f5; border-radius: 4px;">
                    <span>Tidak Aktif</span>
                    <span class="badge badge-danger">{{ $mahasiswaTidakAktif ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <h3>📥 Opsi Export</h3>
        <p style="color: #666; margin-bottom: 1.5rem;">Ekspor data laporan dalam berbagai format untuk analisis lebih lanjut.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
            <button onclick="alert('Fitur export Excel sedang dikembangkan')" class="btn" style="background: #10b981; color: white; border: none; cursor: pointer; text-align: center;">
                📊 Export Excel
            </button>
            <button onclick="alert('Fitur export PDF sedang dikembangkan')" class="btn" style="background: #ef4444; color: white; border: none; cursor: pointer; text-align: center;">
                📄 Export PDF
            </button>
            <button onclick="window.print()" class="btn" style="background: #6366f1; color: white; border: none; cursor: pointer; text-align: center;">
                🖨️ Cetak
            </button>
        </div>
    </div>

    @php
        $userRole = auth()->user()->pegawai?->role ?? null;
        if($userRole === 'admin_eselon1') {
            $adminLevel = 'Eselon I (Admin Pusat)';
        } elseif($userRole === 'admin_eselon2') {
            $adminLevel = 'Eselon II (Admin Regional)';
        } elseif($userRole === 'admin_eselon3') {
            $adminLevel = 'Eselon III (Admin Lokal)';
        } else {
            $adminLevel = 'Pengguna';
        }
    @endphp

    <div class="card" style="margin-top: 2rem; background: #f5f5f5;">
        <h3>ℹ️ Informasi Laporan</h3>
        <ul style="margin: 1rem 0; line-height: 1.8;">
            <li>Level Admin: <strong>{{ $adminLevel }}</strong></li>
            <li>Tanggal Laporan: <strong>{{ now()->format('d M Y H:i') }}</strong></li>
            <li>Data diperbarui secara real-time dari database sistem</li>
            <li>Untuk analisis lebih mendalam, gunakan fitur export untuk membuka di spreadsheet</li>
        </ul>
    </div>
@endsection
