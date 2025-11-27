@extends('layouts.app')

@section('title', 'Detail Pendaftaran')

@section('content')
    <div class="page-header">
        <a href="{{ route('pendaftaran.index') }}" style="color: #667eea; text-decoration: none;">← Kembali</a>
        <h1>Detail Pendaftaran</h1>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <div class="card">
            <h2>📝 Informasi Pendaftaran</h2>
            
            <div style="margin-top: 1.5rem;">
                <p><strong>Nama Mahasiswa:</strong></p>
                <p>{{ $pendaftaran->mahasiswa?->nama ?? 'N/A' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Lowongan:</strong></p>
                <p>{{ $pendaftaran->lowongan?->posisi ?? 'N/A' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Email Mahasiswa:</strong></p>
                <p>{{ $pendaftaran->mahasiswa?->email ?? 'N/A' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>No. Telepon:</strong></p>
                <p>{{ $pendaftaran->mahasiswa?->no_telp ?? '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Institusi Asal:</strong></p>
                <p>{{ $pendaftaran->mahasiswa?->institusi_asal ?? '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Jurusan:</strong></p>
                <p>{{ $pendaftaran->mahasiswa?->jurusan ?? '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Berkas/Dokumen:</strong></p>
                @if($pendaftaran->dokumen)
                    <a href="{{ asset('storage/' . $pendaftaran->dokumen) }}" class="btn" target="_blank">📥 Download Dokumen</a>
                @else
                    <p style="color: #7f8c8d;">Tidak ada dokumen</p>
                @endif
            </div>
        </div>

        <div>
            <div class="card">
                <h2>Status</h2>
                
                <div style="margin-top: 1.5rem;">
                    <span class="badge {{ $pendaftaran->status === 'diterima' ? 'badge-success' : ($pendaftaran->status === 'ditolak' ? 'badge-danger' : 'badge-warning') }}" style="font-size: 1.1rem; padding: 0.5rem 1rem;">
                        {{ ucfirst($pendaftaran->status) }}
                    </span>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Tanggal Daftar:</strong></p>
                    <p>{{ $pendaftaran->created_at->format('d M Y H:i') }}</p>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Catatan:</strong></p>
                    <p style="color: #7f8c8d;">{{ $pendaftaran->catatan ?? '-' }}</p>
                </div>

                @php
                    $userRole = auth()->user()->pegawai?->role ?? null;
                @endphp

                @if($userRole === 'admin_eselon1' || $userRole === 'admin_eselon2' || $userRole === 'admin_eselon3')
                    @if($pendaftaran->status === 'pending')
                        <div style="margin-top: 2rem; display: flex; flex-direction: column; gap: 1rem;">
                            <form action="#" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn" style="width: 100%; background: #27ae60;">✅ Terima</button>
                            </form>
                            <form action="#" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn" style="width: 100%; background: #e74c3c;">❌ Tolak</button>
                            </form>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
