@extends('layouts.app')

@section('title', 'Detail Lowongan')

@section('content')
    <div class="page-header">
        <a href="{{ route('lowongan.index') }}" style="color: #667eea; text-decoration: none;">← Kembali</a>
        <h1>{{ $lowongan->posisi }}</h1>
        <p>{{ $lowongan->eselon3?->nama ?? 'Bidang' }} - Kuota: {{ $lowongan->kuota }} orang</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <div class="card">
            <h2>Deskripsi Lowongan</h2>
            <p style="margin-top: 1rem; line-height: 1.6;">{{ $lowongan->deskripsi }}</p>

            <h3 style="margin-top: 2rem; margin-bottom: 1rem;">Persyaratan</h3>
            <p style="line-height: 1.6;">{{ $lowongan->persyaratan }}</p>

            <h3 style="margin-top: 2rem; margin-bottom: 1rem;">Tunjangan</h3>
            <p style="line-height: 1.6;">{{ $lowongan->tunjangan ?? 'Tidak ada' }}</p>

            <h3 style="margin-top: 2rem; margin-bottom: 1rem;">Durasi</h3>
            <p>{{ $lowongan->durasi_awal ?? '-' }} sampai {{ $lowongan->durasi_akhir ?? '-' }}</p>

            @php
                $userRole = auth()->user()->pegawai?->role ?? null;
            @endphp

            @if($userRole === 'admin_eselon1' || $userRole === 'admin_eselon2' || $userRole === 'admin_eselon3')
                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <a href="{{ route('lowongan.edit', $lowongan) }}" class="btn">✏️ Edit</a>
                    <form action="{{ route('lowongan.destroy', $lowongan) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background: #e74c3c;">🗑️ Hapus</button>
                    </form>
                </div>
            @endif
        </div>

        <div>
            <div class="card">
                <h2>Informasi</h2>
                <div style="margin-top: 1rem;">
                    <p><strong>Status:</strong></p>
                    <span class="badge {{ $lowongan->status === 'aktif' ? 'badge-success' : 'badge-danger' }}">
                        {{ ucfirst($lowongan->status) }}
                    </span>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Pemilik:</strong></p>
                    <p>{{ $lowongan->eselon3?->kepala_bidang ?? 'N/A' }}</p>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p><strong>Dibuat:</strong></p>
                    <p>{{ $lowongan->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>

            @if(auth()->user()->mahasiswa)
                <div class="card" style="margin-top: 1.5rem;">
                    <a href="{{ route('pendaftaran.create', ['lowongan_id' => $lowongan->id]) }}" class="btn" style="width: 100%; text-align: center;">
                        ✅ Daftar Sekarang
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
