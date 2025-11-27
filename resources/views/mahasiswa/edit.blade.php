@extends('layouts.app')

@section('title', 'Edit Data Mahasiswa')

@section('content')
    <div class="page-header">
        <a href="{{ route('mahasiswa.index') }}" style="color: #667eea; text-decoration: none;">← Kembali</a>
        <h1>Edit Data Mahasiswa</h1>
    </div>

    <div class="card" style="max-width: 600px;">
        <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label for="nama" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;" required>
                @error('nama')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="nim" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">NIM</label>
                <input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;" disabled>
                <small style="color: #666;">Tidak dapat diubah</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $mahasiswa->email) }}" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;" required>
                @error('email')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="no_telp" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">No Telepon</label>
                <input type="tel" id="no_telp" name="no_telp" value="{{ old('no_telp', $mahasiswa->no_telp) }}" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;">
                @error('no_telp')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="institusi_asal" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Institusi Asal</label>
                <input type="text" id="institusi_asal" name="institusi_asal" value="{{ old('institusi_asal', $mahasiswa->institusi_asal) }}" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;">
                @error('institusi_asal')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="jurusan" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Jurusan/Program Studi</label>
                <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;">
                @error('jurusan')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="alamat" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                @error('alamat')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="status" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Status</label>
                <select id="status" name="status" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;" required>
                    <option value="aktif" {{ $mahasiswa->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ $mahasiswa->status === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn" style="flex: 1; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; cursor: pointer;">
                    💾 Simpan Perubahan
                </button>
                <a href="{{ route('mahasiswa.index') }}" class="btn" style="flex: 1; text-align: center;">
                    ✖️ Batal
                </a>
            </div>
        </form>
    </div>
@endsection
