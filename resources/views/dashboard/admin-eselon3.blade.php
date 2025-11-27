@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Admin Eselon 3</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Lowongan Divisi</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['lowongan_count'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Pendaftar</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['pendaftar_count'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Peserta Aktif</p>
            <p class="text-3xl font-bold text-green-600">{{ $stats['peserta_aktif_count'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Selesai</p>
            <p class="text-3xl font-bold text-blue-600">{{ $stats['peserta_selesai_count'] ?? 0 }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mt-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions</h3>
        <a href="/lowongan/create" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition">
            ➕ Buat Lowongan Baru
        </a>
    </div>
</div>
@endsection
