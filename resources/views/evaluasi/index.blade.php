@extends('layouts.app')

@section('title', 'Evaluasi Peserta')

@section('content')
    <div class="page-header">
        <h1>⭐ Evaluasi Peserta</h1>
        <p>Evaluasi kinerja peserta magang</p>
    </div>

    @php
        $userRole = auth()->user()->pegawai?->role ?? null;
    @endphp

    @if($userRole === 'pembimbing')
        <div class="card" style="margin-bottom: 2rem;">
            <a href="{{ route('peserta-aktif.index') }}" class="btn">➕ Buat Evaluasi Baru</a>
        </div>
    @endif

    <div class="card">
        <h2>Daftar Evaluasi</h2>
        
        @if($evaluasis && $evaluasis->count() > 0)
            <div style="overflow-x: auto; margin-top: 1.5rem;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>Bulan</th>
                            <th>Nilai</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($evaluasis as $evaluasi)
                            <tr>
                                <td><strong>{{ $evaluasi->pesertaAktif?->mahasiswa?->nama ?? 'N/A' }}</strong></td>
                                <td>{{ $evaluasi->bulan ? \Carbon\Carbon::createFromFormat('m', $evaluasi->bulan)->format('F') : '-' }}</td>
                                <td>
                                    <span class="badge badge-primary">
                                        {{ $evaluasi->nilai ?? '-' }}
                                    </span>
                                </td>
                                <td>{{ substr($evaluasi->keterangan ?? '-', 0, 30) }}...</td>
                                <td>
                                    <a href="{{ route('evaluasi.show', $evaluasi) }}" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="padding: 2rem; text-align: center; color: #7f8c8d;">
                <p>Tidak ada evaluasi.</p>
            </div>
        @endif
    </div>
@endsection
