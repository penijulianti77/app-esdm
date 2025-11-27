@extends('layouts.app')

@section('title', 'Lowongan Magang')

@section('content')
    <div class="page-header">
        <h1>💼 Lowongan Magang</h1>
        <p>Daftar lengkap lowongan magang yang tersedia</p>
    </div>

    @php
        $userRole = auth()->user()->pegawai?->role ?? null;
    @endphp

    @if($userRole === 'admin_eselon1' || $userRole === 'admin_eselon2' || $userRole === 'admin_eselon3')
        <div class="card" style="margin-bottom: 2rem;">
            <a href="{{ route('lowongan.create') }}" class="btn">➕ Buat Lowongan Baru</a>
        </div>
    @endif

    <div class="card">
        <h2>Daftar Lowongan</h2>
        
        @if($lowongans && $lowongans->count() > 0)
            <div style="overflow-x: auto; margin-top: 1.5rem;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Posisi</th>
                            <th>Bidang</th>
                            <th>Kuota</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowongans as $lowongan)
                            <tr>
                                <td><strong>{{ $lowongan->posisi }}</strong></td>
                                <td>{{ $lowongan->eselon3?->nama ?? '-' }}</td>
                                <td>{{ $lowongan->kuota }}</td>
                                <td>
                                    <span class="badge {{ $lowongan->status === 'aktif' ? 'badge-success' : 'badge-danger' }}">
                                        {{ ucfirst($lowongan->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('lowongan.show', $lowongan) }}" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Lihat</a>
                                    @if($userRole === 'admin_eselon1' || $userRole === 'admin_eselon2' || $userRole === 'admin_eselon3')
                                        <a href="{{ route('lowongan.edit', $lowongan) }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Edit</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="padding: 2rem; text-align: center; color: #7f8c8d;">
                <p>Tidak ada lowongan tersedia saat ini.</p>
            </div>
        @endif
    </div>
@endsection
