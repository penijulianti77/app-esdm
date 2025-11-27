@extends('layouts.app')

@section('title', 'Detail Peserta Aktif')

@section('content')
    <div class="page-header">
        <a href="{{ route('peserta-aktif.index') }}" style="color: #667eea; text-decoration: none;">← Kembali</a>
        <h1>Detail Peserta Aktif</h1>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <div class="card">
            <h2>👥 Informasi Peserta</h2>
            
            <div style="margin-top: 1.5rem;">
                <p><strong>Nama Mahasiswa:</strong></p>
                <p>{{ $pesertaAktif->mahasiswa?->nama ?? 'N/A' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>NIM:</strong></p>
                <p>{{ $pesertaAktif->mahasiswa?->nim ?? 'N/A' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Posisi:</strong></p>
                <p>{{ $pesertaAktif->posisi ?? '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Pembimbing:</strong></p>
                <p>{{ $pesertaAktif->pembimbing?->nama ?? 'Belum ditentukan' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Tanggal Mulai:</strong></p>
                <p>{{ $pesertaAktif->tanggal_mulai ? \Carbon\Carbon::parse($pesertaAktif->tanggal_mulai)->format('d M Y') : '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Tanggal Selesai:</strong></p>
                <p>{{ $pesertaAktif->tanggal_selesai ? \Carbon\Carbon::parse($pesertaAktif->tanggal_selesai)->format('d M Y') : '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Deskripsi Pekerjaan:</strong></p>
                <p>{{ $pesertaAktif->deskripsi_pekerjaan ?? '-' }}</p>
            </div>
        </div>

        <div>
            <div class="card">
                <h2>Status</h2>
                
                <div style="margin-top: 1.5rem;">
                    <span class="badge badge-success" style="font-size: 1.1rem; padding: 0.5rem 1rem;">
                        {{ ucfirst($pesertaAktif->status ?? 'Aktif') }}
                    </span>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Durasi:</strong></p>
                    @php
                        if($pesertaAktif->tanggal_mulai && $pesertaAktif->tanggal_selesai) {
                            $durasi = \Carbon\Carbon::parse($pesertaAktif->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($pesertaAktif->tanggal_selesai));
                            echo $durasi . ' hari';
                        } else {
                            echo '-';
                        }
                    @endphp
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Progress:</strong></p>
                    @php
                        if($pesertaAktif->tanggal_mulai && $pesertaAktif->tanggal_selesai) {
                            $start = \Carbon\Carbon::parse($pesertaAktif->tanggal_mulai);
                            $end = \Carbon\Carbon::parse($pesertaAktif->tanggal_selesai);
                            $total = $start->diffInDays($end);
                            $passed = now()->diffInDays($start);
                            $percent = min(($passed / $total) * 100, 100);
                        } else {
                            $percent = 0;
                        }
                    @endphp
                    <div style="background: #ecf0f1; border-radius: 5px; height: 20px; overflow: hidden; margin-top: 0.5rem;">
                        <div style="background: #667eea; height: 100%; width: {{ $percent }}%; transition: width 0.3s;"></div>
                    </div>
                    <p style="font-size: 0.9rem; margin-top: 0.5rem; color: #7f8c8d;">{{ round($percent) }}% Selesai</p>
                </div>
            </div>

            <div class="card" style="margin-top: 1.5rem;">
                <h2>Evaluasi</h2>
                <a href="{{ route('evaluasi.index') }}" class="btn" style="width: 100%; text-align: center; margin-top: 1rem;">
                    ⭐ Lihat Evaluasi
                </a>
            </div>
        </div>
    </div>
@endsection
