@extends('layouts.app')

@section('title', 'Buat Aplikasi Pendaftaran')

@section('content')
    <div class="page-header">
        <a href="{{ route('pendaftaran.index') }}" style="color: #667eea; text-decoration: none;">← Kembali</a>
        <h1>Buat Aplikasi Pendaftaran</h1>
    </div>

    <div class="card" style="max-width: 600px;">
        <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label for="lowongan_id" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Lowongan Pekerjaan</label>
                <select id="lowongan_id" name="lowongan_id" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;" required>
                    <option value="">-- Pilih Lowongan --</option>
                    @forelse($lowongans as $lowongan)
                        <option value="{{ $lowongan->id }}" {{ old('lowongan_id') == $lowongan->id ? 'selected' : '' }}>
                            {{ $lowongan->posisi }} - {{ $lowongan->eselon3?->nama ?? '-' }}
                        </option>
                    @empty
                        <option value="" disabled>Tidak ada lowongan tersedia</option>
                    @endforelse
                </select>
                @error('lowongan_id')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="dokumen" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">File Dokumen (CV/Portofolio)</label>
                <input type="file" id="dokumen" name="dokumen" accept=".pdf,.doc,.docx" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;">
                <small style="color: #666;">Format: PDF, DOC, DOCX (Max 5MB)</small>
                @error('dokumen')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="surat_motivasi" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Surat Motivasi</label>
                <textarea id="surat_motivasi" name="surat_motivasi" rows="5" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;" placeholder="Jelaskan mengapa Anda tertarik dengan posisi ini...">{{ old('surat_motivasi') }}</textarea>
                @error('surat_motivasi')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="pengalaman" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Pengalaman Kerja (Opsional)</label>
                <textarea id="pengalaman" name="pengalaman" rows="4" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;" placeholder="Ceritakan pengalaman kerja atau proyek yang relevan...">{{ old('pengalaman') }}</textarea>
                @error('pengalaman')
                    <span style="color: #d32f2f; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn" style="flex: 1; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; cursor: pointer;">
                    📤 Kirim Aplikasi
                </button>
                <a href="{{ route('pendaftaran.index') }}" class="btn" style="flex: 1; text-align: center;">
                    ✖️ Batal
                </a>
            </div>
        </form>
    </div>
@endsection
