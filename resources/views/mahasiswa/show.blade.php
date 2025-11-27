@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="page-header">
        <a href="{{ route('mahasiswa.index') }}" style="color: #667eea; text-decoration: none;">← Kembali</a>
        <h1>Detail Mahasiswa</h1>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <div class="card">
            <h2>👤 Informasi Personal</h2>
            
            <div style="margin-top: 1.5rem;">
                <p><strong>Nama Lengkap:</strong></p>
                <p>{{ $mahasiswa->nama }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>NIM (Nomor Identitas Mahasiswa):</strong></p>
                <p>{{ $mahasiswa->nim }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Email:</strong></p>
                <p>
                    <a href="mailto:{{ $mahasiswa->email }}" style="color: #667eea; text-decoration: none;">
                        {{ $mahasiswa->email }}
                    </a>
                </p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>No Telepon:</strong></p>
                <p>{{ $mahasiswa->no_telp ?? '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Institusi Asal:</strong></p>
                <p>{{ $mahasiswa->institusi_asal ?? '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Jurusan/Program Studi:</strong></p>
                <p>{{ $mahasiswa->jurusan ?? '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Alamat:</strong></p>
                <p style="line-height: 1.6;">{{ $mahasiswa->alamat ?? '-' }}</p>
            </div>
        </div>

        <div>
            <div class="card">
                <h2>Status</h2>
                
                <div style="margin-top: 1.5rem;">
                    <p><strong>Status Magang:</strong></p>
                    <p>
                        @if($mahasiswa->status === 'aktif')
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                        @endif
                    </p>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Terdaftar Sejak:</strong></p>
                    <p>{{ $mahasiswa->created_at->format('d M Y') }}</p>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Terakhir Diperbarui:</strong></p>
                    <p>{{ $mahasiswa->updated_at->format('d M Y H:i') }}</p>
                </div>

                @php
                    $pesertaAktif = $mahasiswa->pesertaAktifs()->first();
                @endphp

                @if($pesertaAktif)
                    <div style="margin-top: 2rem; padding: 1rem; background: #f5f5f5; border-radius: 4px;">
                        <p><strong style="display: block; margin-bottom: 0.5rem;">📋 Magang Aktif:</strong></p>
                        <p style="margin: 0.5rem 0;">Posisi: <strong>{{ $pesertaAktif->posisi }}</strong></p>
                        <p style="margin: 0.5rem 0;">Pembimbing: <strong>{{ $pesertaAktif->pembimbing?->nama ?? '-' }}</strong></p>
                        <a href="{{ route('peserta-aktif.show', $pesertaAktif) }}" class="btn" style="width: 100%; text-align: center; margin-top: 1rem;">
                            👁️ Lihat Detail
                        </a>
                    </div>
                @endif
            </div>

            <div class="card" style="margin-top: 1.5rem;">
                <h2>Aksi</h2>
                
                <div style="margin-top: 1.5rem;">
                    <p><strong>User Account:</strong></p>
                    <p>{{ $mahasiswa->user?->email ?? 'Belum Terhubung' }}</p>
                </div>

                @php
                    $userRole = auth()->user()->pegawai?->role ?? null;
                @endphp

                @if($userRole === 'admin_eselon1' || $userRole === 'admin_eselon2' || $userRole === 'admin_eselon3')
                    <div style="margin-top: 2rem;">
                        <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn" style="width: 100%; text-align: center;">
                            ✏️ Edit Data
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
