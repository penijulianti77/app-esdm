@extends('layouts.app')

@section('title', 'Pendaftaran Magang')

@section('content')
    <div class="page-header">
        <h1>📝 Pendaftaran Magang</h1>
        <p>Kelola pendaftaran mahasiswa untuk program magang</p>
    </div>

    @php
        $userRole = auth()->user()->pegawai?->role ?? null;
        $isMahasiswa = auth()->user()->mahasiswa ? true : false;
    @endphp

    <div class="card">
        <h2>Daftar Pendaftaran</h2>
        
        @if($pendaftarans && $pendaftarans->count() > 0)
            <div style="overflow-x: auto; margin-top: 1.5rem;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Mahasiswa</th>
                            <th>Lowongan</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendaftarans as $pendaftaran)
                            <tr>
                                <td><strong>{{ $pendaftaran->mahasiswa?->nama ?? 'N/A' }}</strong></td>
                                <td>{{ $pendaftaran->lowongan?->posisi ?? 'N/A' }}</td>
                                <td>{{ $pendaftaran->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $pendaftaran->status === 'diterima' ? 'badge-success' : ($pendaftaran->status === 'ditolak' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ ucfirst($pendaftaran->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('pendaftaran.show', $pendaftaran) }}" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="padding: 2rem; text-align: center; color: #7f8c8d;">
                <p>Tidak ada pendaftaran.</p>
            </div>
        @endif
    </div>
@endsection
