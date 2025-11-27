@extends('layouts.app')

@section('title', 'Detail Evaluasi')

@section('content')
    <div class="page-header">
        <a href="{{ route('evaluasi.index') }}" style="color: #667eea; text-decoration: none;">← Kembali</a>
        <h1>Detail Evaluasi</h1>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <div class="card">
            <h2>⭐ Evaluasi Peserta</h2>
            
            <div style="margin-top: 1.5rem;">
                <p><strong>Nama Peserta:</strong></p>
                <p>{{ $evaluasi->pesertaAktif?->mahasiswa?->nama ?? 'N/A' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Posisi:</strong></p>
                <p>{{ $evaluasi->pesertaAktif?->posisi ?? '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Pembimbing:</strong></p>
                <p>{{ $evaluasi->pesertaAktif?->pembimbing?->nama ?? 'N/A' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Bulan Evaluasi:</strong></p>
                <p>
                    @php
                        if($evaluasi->bulan) {
                            echo \Carbon\Carbon::createFromFormat('m', $evaluasi->bulan)->format('F Y');
                        } else {
                            echo '-';
                        }
                    @endphp
                </p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Nilai Evaluasi:</strong></p>
                <p style="font-size: 1.5rem; font-weight: bold; color: #667eea;">
                    {{ $evaluasi->nilai ?? '-' }}
                </p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Keterangan/Catatan:</strong></p>
                <p style="line-height: 1.6;">{{ $evaluasi->keterangan ?? '-' }}</p>
            </div>

            <div style="margin-top: 1.5rem;">
                <p><strong>Aspek yang Dinilai:</strong></p>
                <ul style="margin-left: 1.5rem; margin-top: 0.5rem;">
                    <li>Disiplin</li>
                    <li>Inisiatif</li>
                    <li>Kemampuan Teknis</li>
                    <li>Komunikasi</li>
                    <li>Kerja Sama Tim</li>
                </ul>
            </div>
        </div>

        <div>
            <div class="card">
                <h2>Info</h2>
                
                <div style="margin-top: 1.5rem;">
                    <p><strong>Tanggal Evaluasi:</strong></p>
                    <p>{{ $evaluasi->created_at->format('d M Y H:i') }}</p>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Terakhir Diperbarui:</strong></p>
                    <p>{{ $evaluasi->updated_at->format('d M Y H:i') }}</p>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Status Nilai:</strong></p>
                    @php
                        $nilai = $evaluasi->nilai ?? 0;
                        if($nilai >= 85) {
                            $status = 'Sangat Baik';
                            $badgeClass = 'badge-success';
                        } elseif($nilai >= 70) {
                            $status = 'Baik';
                            $badgeClass = 'badge-success';
                        } elseif($nilai >= 60) {
                            $status = 'Cukup';
                            $badgeClass = 'badge-warning';
                        } else {
                            $status = 'Perlu Perbaikan';
                            $badgeClass = 'badge-danger';
                        }
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                </div>

                @php
                    $userRole = auth()->user()->pegawai?->role ?? null;
                @endphp

                @if($userRole === 'pembimbing')
                    <div style="margin-top: 2rem;">
                        <a href="{{ route('evaluasi.edit', $evaluasi) }}" class="btn" style="width: 100%; text-align: center;">
                            ✏️ Edit Evaluasi
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
