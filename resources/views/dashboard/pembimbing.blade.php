@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Pembimbing</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Peserta Bimbingan (Aktif)</p>
            <p class="text-3xl font-bold text-green-600">{{ $pesertaBimbinganAktif->count() ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Peserta Bimbingan (Selesai)</p>
            <p class="text-3xl font-bold text-blue-600">{{ $pesertaBimbinganSelesai->count() ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Total Evaluasi</p>
            <p class="text-3xl font-bold text-purple-600">{{ $totalEvaluasi ?? 0 }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Peserta Bimbingan Aktif -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Peserta Aktif</h3>
            @if($pesertaBimbinganAktif && $pesertaBimbinganAktif->count() > 0)
                <div class="space-y-3">
                    @foreach($pesertaBimbinganAktif as $peserta)
                        <div class="p-3 bg-gray-50 rounded border border-gray-200">
                            <p class="font-semibold text-gray-800">{{ $peserta->pendaftaran?->mahasiswa?->nama ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-600">{{ $peserta->pendaftaran?->lowongan?->posisi ?? 'N/A' }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Tidak ada peserta aktif</p>
            @endif
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions</h3>
            <div class="space-y-3">
                <a href="/evaluasi/create" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                    ➕ Buat Evaluasi Baru
                </a>
                <a href="/evaluasi" class="block w-full text-center bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                    📋 Lihat Semua Evaluasi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
