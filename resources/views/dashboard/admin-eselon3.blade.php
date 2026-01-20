@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">

        {{-- 1. HEADER --}}
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard Bidang Eselon 3</h1>
                <p class="text-gray-500 text-sm mt-1">Kelola lowongan dan seleksi pelamar di Bidang Anda.</p>
            </div>
            <div
                class="mt-4 md:mt-0 bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-200 text-sm text-gray-600 font-medium flex items-center">
                <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                    </path>
                </svg>
                {{ Auth::user()->pegawai->eselon3->nama ?? 'Divisi Tidak Terdeteksi' }}
            </div>
        </div>

        {{-- 2. STATISTIK UTAMA --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Lowongan Bidang</p>
                        <h3 class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['lowongan_count'] ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600 group-hover:bg-blue-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs text-gray-400">Total posisi yang dibuat</p>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pelamar Masuk</p>
                        <h3 class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['pendaftar_count'] ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-lg text-purple-600 group-hover:bg-purple-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs text-gray-400">Perlu diseleksi</p>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Sedang Magang</p>
                        <h3 class="text-3xl font-extrabold text-green-600 mt-2">{{ $stats['peserta_aktif_count'] ?? 0 }}
                        </h3>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg text-green-600 group-hover:bg-green-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs text-gray-400">Peserta aktif di bidang ini</p>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Selesai</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-2">{{ $stats['peserta_selesai_count'] ?? 0 }}
                        </h3>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg text-gray-600 group-hover:bg-gray-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs text-gray-400">Riwayat alumni magang</p>
            </div>
        </div>

        {{-- 3. ACTION CENTER (OPERASIONAL) --}}
        <h3 class="text-lg font-bold text-gray-800 mb-4">Pusat Kendali Operasional</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div
                class="bg-gradient-to-br from-indigo-600 to-blue-700 rounded-xl shadow-lg p-6 text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <h4 class="text-xl font-bold mb-2">Butuh Anak Magang?</h4>
                    <p class="text-indigo-100 text-sm mb-6">Buat lowongan baru untuk kebutuhan spesifik di divisi/bidang
                        Anda sekarang.</p>
                    <a href="{{ route('lowongan.create') }}"
                        class="inline-flex items-center bg-white text-indigo-700 font-bold py-2 px-4 rounded-lg shadow hover:bg-indigo-50 transition transform hover:-translate-y-1">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Buat Lowongan Baru
                    </a>
                </div>
                <div
                    class="absolute right-0 bottom-0 opacity-10 transform translate-x-4 translate-y-4 group-hover:scale-110 transition duration-300">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
            </div>

            <a href="{{ route('pendaftaran.index') }}"
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-purple-200 hover:shadow-md transition group">
                <div class="flex items-center mb-4">
                    <div class="p-3 bg-purple-50 rounded-lg text-purple-600 group-hover:scale-110 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-bold text-gray-800">Seleksi Pelamar</h4>
                        <p class="text-xs text-gray-500">Tinjau & Terima Berkas</p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-sm mt-6">
                    <span class="text-gray-500">Total Pelamar Masuk</span>
                    <span
                        class="font-bold text-purple-600 bg-purple-50 px-2 py-1 rounded">{{ $stats['pendaftar_count'] ?? 0 }}</span>
                </div>
            </a>



        </div>
    </div>
@endsection
