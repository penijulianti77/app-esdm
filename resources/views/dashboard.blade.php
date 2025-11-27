@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h1>Dashboard</h1>
        <p>Selamat datang di Sistem Informasi Manajemen Magang (SIM2)</p>
    </div>

    @php
        $user = auth()->user();
        $userRole = $user->pegawai?->role ?? null;
        $isMahasiswa = $user->mahasiswa ? true : false;
    @endphp

    @if(!$userRole && !$isMahasiswa)
        <div class="card">
            <div style="padding: 2rem; text-align: center;">
                <h2>⚠️ Profil Belum Dikonfigurasi</h2>
                <p style="margin-top: 1rem; color: #7f8c8d;">
                    Akun Anda belum memiliki profil pegawai atau mahasiswa. 
                    Silakan hubungi administrator untuk melengkapi profil Anda.
                </p>
            </div>
        </div>
    @elseif($userRole === 'admin_eselon1')
        <!-- Admin Eselon 1 Dashboard -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #667eea;">{{ $totalLowongan ?? 0 }}</h3>
                <p>Lowongan Tersedia</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #27ae60;">{{ $totalPendaftaran ?? 0 }}</h3>
                <p>Total Pendaftaran</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #f39c12;">{{ $totalPesertaAktif ?? 0 }}</h3>
                <p>Peserta Aktif</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #e74c3c;">{{ $totalMahasiswa ?? 0 }}</h3>
                <p>Total Mahasiswa</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="card">
                <h2>📝 Pendaftaran Terbaru</h2>
                <p style="color: #7f8c8d; margin-top: 1rem;">
                    Kelola dan tinjau aplikasi pendaftaran mahasiswa untuk program magang.
                </p>
                <a href="{{ route('pendaftaran.index') }}" class="btn" style="margin-top: 1rem;">Lihat Semua</a>
            </div>
            <div class="card">
                <h2>💼 Lowongan Aktif</h2>
                <p style="color: #7f8c8d; margin-top: 1rem;">
                    Buat dan kelola lowongan magang untuk bidang/divisi anda.
                </p>
                <a href="{{ route('lowongan.index') }}" class="btn" style="margin-top: 1rem;">Kelola Lowongan</a>
            </div>
        </div>

    @elseif($userRole === 'admin_eselon2')
        <!-- Admin Eselon 2 Dashboard -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #667eea;">{{ $totalLowongan ?? 0 }}</h3>
                <p>Lowongan Unit Saya</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #27ae60;">{{ $totalPesertaAktif ?? 0 }}</h3>
                <p>Peserta Aktif</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #f39c12;">{{ $pendingEvaluasi ?? 0 }}</h3>
                <p>Evaluasi Pending</p>
            </div>
        </div>

        <div class="card">
            <h2>📊 Manajemen Unit</h2>
            <p style="color: #7f8c8d; margin: 1rem 0;">
                Kelola semua lowongan, peserta, dan evaluasi di unit anda.
            </p>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
                <a href="{{ route('lowongan.index') }}" class="btn">💼 Lowongan</a>
                <a href="{{ route('peserta-aktif.index') }}" class="btn btn-secondary">👥 Peserta</a>
                <a href="{{ route('evaluasi.index') }}" class="btn btn-secondary">⭐ Evaluasi</a>
            </div>
        </div>

    @elseif($userRole === 'admin_eselon3')
        <!-- Admin Eselon 3 Dashboard -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #667eea;">{{ $totalLowongan ?? 0 }}</h3>
                <p>Lowongan Bidang</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #27ae60;">{{ $totalPesertaAktif ?? 0 }}</h3>
                <p>Peserta Aktif</p>
            </div>
        </div>

        <div class="card">
            <h2>📋 Data Magang Bidang</h2>
            <p style="color: #7f8c8d; margin: 1rem 0;">
                Kelola lowongan dan peserta magang di bidang anda.
            </p>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
                <a href="{{ route('lowongan.index') }}" class="btn">💼 Lowongan</a>
                <a href="{{ route('peserta-aktif.index') }}" class="btn btn-secondary">👥 Peserta</a>
            </div>
        </div>

    @elseif($userRole === 'pembimbing')
        <!-- Pembimbing Dashboard -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #667eea;">{{ $pesertaAsBimbingan ?? 0 }}</h3>
                <p>Peserta Bimbingan Saya</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #f39c12;">{{ $totalEvaluasi ?? 0 }}</h3>
                <p>Evaluasi Bulan Ini</p>
            </div>
        </div>

        <div class="card">
            <h2>⭐ Evaluasi Peserta</h2>
            <p style="color: #7f8c8d; margin: 1rem 0;">
                Berikan evaluasi kinerja untuk peserta yang anda bimbing.
            </p>
            <a href="{{ route('evaluasi.index') }}" class="btn" style="margin-top: 1rem;">Kelola Evaluasi</a>
        </div>

    @elseif($isMahasiswa)
        <!-- Mahasiswa Dashboard -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #667eea;">{{ $totalLowongan ?? 0 }}</h3>
                <p>Lowongan Tersedia</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #27ae60;">{{ $myApplications ?? 0 }}</h3>
                <p>Aplikasi Saya</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="font-size: 2rem; color: #f39c12;">{{ $activeParticipation ?? 0 }}</h3>
                <p>Magang Aktif</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="card">
                <h2>💼 Cari Lowongan</h2>
                <p style="color: #7f8c8d; margin: 1rem 0;">
                    Temukan dan daftar di lowongan magang yang tersedia.
                </p>
                <a href="{{ route('lowongan.index') }}" class="btn" style="margin-top: 1rem;">Lihat Lowongan</a>
            </div>
            <div class="card">
                <h2>📊 Progress Magang Saya</h2>
                <p style="color: #7f8c8d; margin: 1rem 0;">
                    Lihat status dan perkembangan magang anda.
                </p>
                <a href="{{ route('pendaftaran.index') }}" class="btn" style="margin-top: 1rem;">Lihat Progress</a>
            </div>
        </div>
    @endif
@endsection

