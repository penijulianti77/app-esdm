@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="page-header">
        <h1>🎓 Data Mahasiswa</h1>
        <p>Daftar lengkap mahasiswa yang terdaftar</p>
    </div>

    <div class="card">
        <h2>Daftar Mahasiswa</h2>
        
        @if($mahasiswas && $mahasiswas->count() > 0)
            <div style="overflow-x: auto; margin-top: 1.5rem;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Email</th>
                            <th>Institusi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswas as $mahasiswa)
                            <tr>
                                <td><strong>{{ $mahasiswa->nama }}</strong></td>
                                <td>{{ $mahasiswa->nim }}</td>
                                <td>{{ $mahasiswa->email }}</td>
                                <td>{{ $mahasiswa->institusi_asal }}</td>
                                <td>
                                    <span class="badge {{ $mahasiswa->status === 'aktif' ? 'badge-success' : 'badge-danger' }}">
                                        {{ ucfirst($mahasiswa->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('mahasiswa.show', $mahasiswa) }}" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="padding: 2rem; text-align: center; color: #7f8c8d;">
                <p>Tidak ada data mahasiswa.</p>
            </div>
        @endif
    </div>
@endsection
