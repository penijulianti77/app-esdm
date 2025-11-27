@extends('layouts.app')

@section('title', 'Buat Lowongan')

@section('content')
    <div class="page-header">
        <a href="{{ route('lowongan.index') }}" style="color: #667eea; text-decoration: none;">← Kembali</a>
        <h1>Buat Lowongan Magang Baru</h1>
    </div>

    <div class="card" style="max-width: 700px;">
        <form action="{{ route('lowongan.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="posisi">Posisi / Jabatan *</label>
                <input type="text" id="posisi" name="posisi" required value="{{ old('posisi') }}" placeholder="Contoh: Programmer, Analyst, dll">
                @error('posisi')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="eselon3_id">Bidang / Divisi *</label>
                <select id="eselon3_id" name="eselon3_id" required>
                    <option value="">-- Pilih Bidang --</option>
                    @foreach($eselon3s ?? [] as $eselon3)
                        <option value="{{ $eselon3->id }}" {{ old('eselon3_id') == $eselon3->id ? 'selected' : '' }}>
                            {{ $eselon3->nama }}
                        </option>
                    @endforeach
                </select>
                @error('eselon3_id')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="kuota">Kuota / Jumlah Peserta *</label>
                <input type="number" id="kuota" name="kuota" required min="1" value="{{ old('kuota') }}" placeholder="Jumlah peserta yang dibutuhkan">
                @error('kuota')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Lowongan *</label>
                <textarea id="deskripsi" name="deskripsi" required rows="5" placeholder="Jelaskan tentang lowongan ini...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="persyaratan">Persyaratan *</label>
                <textarea id="persyaratan" name="persyaratan" required rows="4" placeholder="Sebutkan persyaratan-persyaratan...">{{ old('persyaratan') }}</textarea>
                @error('persyaratan')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="tunjangan">Tunjangan / Benefit</label>
                <textarea id="tunjangan" name="tunjangan" rows="3" placeholder="Tunjangan dan benefit yang ditawarkan...">{{ old('tunjangan') }}</textarea>
            </div>

            <div class="form-group">
                <label for="durasi_awal">Tanggal Mulai</label>
                <input type="date" id="durasi_awal" name="durasi_awal" value="{{ old('durasi_awal') }}">
            </div>

            <div class="form-group">
                <label for="durasi_akhir">Tanggal Selesai</label>
                <input type="date" id="durasi_akhir" name="durasi_akhir" value="{{ old('durasi_akhir') }}">
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="aktif" {{ old('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Non-aktif</option>
                </select>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn">✅ Simpan Lowongan</button>
                <a href="{{ route('lowongan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
