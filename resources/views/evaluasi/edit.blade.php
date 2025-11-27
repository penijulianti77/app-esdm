@extends('layouts.app')

@section('title', 'Edit Evaluasi')

@section('content')
    <div class="page-header">
        <a href="{{ route('evaluasi.index') }}" style="color: #667eea; text-decoration: none;">← Kembali</a>
        <h1>Edit Evaluasi</h1>
    </div>

    <div class="card" style="max-width: 600px;">
        <form action="{{ route('evaluasi.update', $evaluasi) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label for="peserta_aktif_id" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Peserta Aktif</label>
                <select id="peserta_aktif_id" name="peserta_aktif_id" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;" required disabled>
                    <option value="{{ $evaluasi->peserta_aktif_id }}" selected>
                        {{ $evaluasi->pesertaAktif?->mahasiswa?->nama ?? 'N/A' }}
                    </option>
                </select>
                <small style="color: #666;">Tidak dapat diubah</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="bulan" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Bulan Evaluasi</label>
                <input type="month" id="bulan" name="bulan" value="{{ $evaluasi->bulan }}" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;" required>
                @error('bulan')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="nilai" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Nilai Evaluasi (0-100)</label>
                <input type="number" id="nilai" name="nilai" min="0" max="100" value="{{ $evaluasi->nilai }}" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;" required>
                @error('nilai')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="keterangan" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Keterangan/Catatan</label>
                <textarea id="keterangan" name="keterangan" rows="4" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;">{{ $evaluasi->keterangan }}</textarea>
                @error('keterangan')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn" style="flex: 1; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; cursor: pointer;">
                    💾 Simpan Perubahan
                </button>
                <a href="{{ route('evaluasi.index') }}" class="btn" style="flex: 1; text-align: center;">
                    ✖️ Batal
                </a>
            </div>
        </form>
    </div>
@endsection
