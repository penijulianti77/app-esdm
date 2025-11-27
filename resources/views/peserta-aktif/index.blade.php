@extends('layouts.app')

@section('title', 'Peserta Aktif')

@section('content')
    <div class="page-header">
        <h1>👥 Peserta Aktif</h1>
    </div>

    @if($pesertaAktifs->count() > 0)
        <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <thead>
                <tr style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Nama Mahasiswa</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Posisi</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Pembimbing</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Tanggal Mulai</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Tanggal Selesai</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesertaAktifs as $peserta)
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 1rem;">{{ $peserta->mahasiswa?->nama ?? '-' }}</td>
                        <td style="padding: 1rem;">{{ $peserta->posisi }}</td>
                        <td style="padding: 1rem;">{{ $peserta->pembimbing?->nama ?? '-' }}</td>
                        <td style="padding: 1rem;">{{ $peserta->tanggal_mulai ? $peserta->tanggal_mulai->format('d M Y') : '-' }}</td>
                        <td style="padding: 1rem;">{{ $peserta->tanggal_selesai ? $peserta->tanggal_selesai->format('d M Y') : '-' }}</td>
                        <td style="padding: 1rem; text-align: center;">
                            <a href="{{ route('peserta-aktif.show', $peserta) }}" class="btn" style="display: inline-block;">👁️ Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="card">
            <p style="text-align: center; color: #999;">Tidak ada peserta aktif</p>
        </div>
    @endif
@endsection
