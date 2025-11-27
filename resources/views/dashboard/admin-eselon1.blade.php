@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Total Lowongan -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-gray-600 text-sm font-medium">Total Lowongan</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_lowongan'] ?? 0 }}</p>
                </div>
                <div class="text-blue-500 text-4xl opacity-20">📋</div>
            </div>
        </div>

        <!-- Lowongan Published -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-gray-600 text-sm font-medium">Published</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['lowongan_published'] ?? 0 }}</p>
                </div>
                <div class="text-green-500 text-4xl opacity-20">✓</div>
            </div>
        </div>

        <!-- Total Pendaftar -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-gray-600 text-sm font-medium">Total Pendaftar</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_pendaftar'] ?? 0 }}</p>
                </div>
                <div class="text-purple-500 text-4xl opacity-20">👥</div>
            </div>
        </div>

        <!-- Peserta Aktif -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-gray-600 text-sm font-medium">Peserta Aktif</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $stats['total_peserta_aktif'] ?? 0 }}</p>
                </div>
                <div class="text-orange-500 text-4xl opacity-20">⭐</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Lowongan Status Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Status Lowongan</h3>
            <div class="space-y-3">
                @foreach($lowonganPerStatus ?? [] as $status => $count)
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-sm font-medium text-gray-600">{{ $status }}</span>
                            <span class="text-sm font-bold text-gray-800">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ ($count / (max($lowonganPerStatus ?? []) ?: 1)) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Peserta Status Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Status Peserta</h3>
            <div class="space-y-3">
                @foreach($pesertaPerStatus ?? [] as $status => $count)
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-sm font-medium text-gray-600">{{ $status }}</span>
                            <span class="text-sm font-bold text-gray-800">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ ($count / (max($pesertaPerStatus ?? []) ?: 1)) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-blue-50 rounded-lg p-4 border-l-4 border-blue-500">
            <p class="text-gray-600 text-sm">Accepted Applications</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['pendaftar_accepted'] ?? 0 }}</p>
        </div>
        <div class="bg-red-50 rounded-lg p-4 border-l-4 border-red-500">
            <p class="text-gray-600 text-sm">Rejected Applications</p>
            <p class="text-2xl font-bold text-red-600">{{ $stats['pendaftar_rejected'] ?? 0 }}</p>
        </div>
        <div class="bg-yellow-50 rounded-lg p-4 border-l-4 border-yellow-500">
            <p class="text-gray-600 text-sm">Completed Participants</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['total_peserta_selesai'] ?? 0 }}</p>
        </div>
    </div>
</div>
@endsection
