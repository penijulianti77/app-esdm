@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Mahasiswa</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Lowongan Tersedia</p>
            <p class="text-3xl font-bold text-blue-600">{{ $lowonganTersedia ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Aplikasi Saya</p>
            <p class="text-3xl font-bold text-purple-600">{{ $aplikasiSaya->count() ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Diterima</p>
            <p class="text-3xl font-bold text-green-600">{{ $aplikasiDiterima ?? 0 }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Aplikasi Terbaru -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Aplikasi Saya</h3>
            @if($aplikasiSaya && $aplikasiSaya->count() > 0)
                <div class="space-y-3">
                    @foreach($aplikasiSaya->take(5) as $aplikasi)
                        <div class="p-3 bg-gray-50 rounded border border-gray-200">
                            <p class="font-semibold text-gray-800">{{ $aplikasi->lowongan?->posisi ?? 'N/A' }}</p>
                            <div class="flex justify-between items-center mt-2">
                                <p class="text-sm text-gray-600">{{ $aplikasi->created_at?->format('d M Y') ?? 'N/A' }}</p>
                                <span class="text-xs font-bold px-2 py-1 rounded 
                                    @if($aplikasi->status === 'submitted') bg-yellow-100 text-yellow-800
                                    @elseif($aplikasi->status === 'accepted') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($aplikasi->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Anda belum membuat aplikasi</p>
            @endif
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions</h3>
            <div class="space-y-3">
                <a href="/lowongan" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                    🔍 Cari Lowongan
                </a>
                <a href="/pendaftaran" class="block w-full text-center bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                    📋 Aplikasi Saya
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
