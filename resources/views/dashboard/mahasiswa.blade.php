@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">

        {{-- 1. WELCOME BANNER --}}
        <div
            class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-lg p-8 mb-8 text-white relative overflow-hidden">
            <div class="relative z-10">
                <h1 class="text-3xl font-bold mb-2">Halo, {{ Auth::user()->name }}! 👋</h1>
                <p class="text-blue-100 max-w-2xl">Selamat datang di Portal Magang. Siap untuk memulai perjalanan karirmu?
                    Cek lowongan terbaru atau pantau status lamaranmu di sini.</p>
            </div>
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
        </div>

        {{-- 2. STATISTIK UTAMA --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition">
                <div class="p-4 bg-blue-50 text-blue-600 rounded-full mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Lowongan Terbuka</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $lowonganTersedia ?? 0 }}</h3>
                </div>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition">
                <div class="p-4 bg-purple-50 text-purple-600 rounded-full mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Lamaran Dikirim</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $aplikasiSaya->count() ?? 0 }}</h3>
                </div>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition">
                <div class="p-4 bg-green-50 text-green-600 rounded-full mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Status Diterima</p>
                    <h3 class="text-2xl font-bold text-green-600">{{ $aplikasiDiterima ?? 0 }}</h3>
                </div>
            </div>
        </div>

        {{-- 3. KONTEN UTAMA: APLIKASI TERBARU & AKSES CEPAT --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <h3 class="font-bold text-gray-800">Lamaran Terakhir Anda</h3>
                        <a href="{{ route('pendaftaran.my-applications') }}"
                            class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">Lihat Semua →</a>
                    </div>

                    <div class="p-6">
                        @if ($aplikasiSaya && $aplikasiSaya->count() > 0)
                            <div class="space-y-4">
                                @foreach ($aplikasiSaya->take(3) as $aplikasi)
                                    <div
                                        class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-white border border-gray-100 rounded-lg hover:border-indigo-100 hover:shadow-sm transition group">
                                        <div class="flex items-start">
                                            <div
                                                class="p-3 bg-gray-50 rounded-lg text-gray-400 group-hover:text-indigo-600 group-hover:bg-indigo-50 transition mr-4">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900">
                                                    {{ $aplikasi->lowongan?->judul ?? ($aplikasi->lowongan?->posisi ?? 'Posisi Tidak Ditemukan') }}
                                                </h4>
                                                <p class="text-sm text-gray-500">
                                                    {{ $aplikasi->lowongan?->eselon3->nama ?? '-' }}</p>
                                                <p class="text-xs text-gray-400 mt-1">Dikirim:
                                                    {{ $aplikasi->created_at->translatedFormat('d F Y') }}</p>
                                            </div>
                                        </div>

                                        <div class="mt-4 sm:mt-0 flex items-center">
                                            @php
                                                $statusClass = match ($aplikasi->status) {
                                                    'submitted', 'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'accepted' => 'bg-green-100 text-green-700',
                                                    'rejected' => 'bg-red-100 text-red-700',
                                                    default => 'bg-gray-100 text-gray-600',
                                                };
                                                $statusLabel = match ($aplikasi->status) {
                                                    'submitted', 'pending' => 'Menunggu Seleksi',
                                                    'accepted' => 'Diterima',
                                                    'rejected' => 'Ditolak',
                                                    default => ucfirst($aplikasi->status),
                                                };
                                            @endphp
                                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                            <a href="{{ route('pendaftaran.show', $aplikasi->id) }}"
                                                class="ml-4 text-gray-400 hover:text-indigo-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-10">
                                <div
                                    class="bg-gray-50 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>
                                <p class="text-gray-500 font-medium">Belum ada lamaran aktif.</p>
                                <p class="text-gray-400 text-sm mt-1">Yuk, mulai cari posisi magang yang cocok untukmu!</p>
                                <a href="{{ route('lowongan.index') }}"
                                    class="inline-block mt-4 px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow-sm font-medium text-sm">
                                    Cari Lowongan Sekarang
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="font-bold text-gray-800 mb-4">Akses Cepat</h3>
                    <div class="space-y-3">
                        <a href="{{ route('lowongan.index') }}"
                            class="group flex items-center p-3 rounded-lg border border-gray-200 hover:border-indigo-500 hover:bg-indigo-50 transition">
                            <div
                                class="p-2 bg-indigo-100 text-indigo-600 rounded-md group-hover:bg-white group-hover:text-indigo-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="font-semibold text-gray-700 group-hover:text-indigo-700">Cari Lowongan</p>
                                <p class="text-xs text-gray-500">Temukan posisi baru</p>
                            </div>
                        </a>

                        <a href="{{ route('pendaftaran.my-applications') }}"
                            class="group flex items-center p-3 rounded-lg border border-gray-200 hover:border-purple-500 hover:bg-purple-50 transition">
                            <div
                                class="p-2 bg-purple-100 text-purple-600 rounded-md group-hover:bg-white group-hover:text-purple-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="font-semibold text-gray-700 group-hover:text-purple-700">Riwayat Lamaran</p>
                                <p class="text-xs text-gray-500">Cek status seleksi</p>
                            </div>
                        </a>

                        <a href="#"
                            class="group flex items-center p-3 rounded-lg border border-gray-200 hover:border-green-500 hover:bg-green-50 transition">
                            <div
                                class="p-2 bg-green-100 text-green-600 rounded-md group-hover:bg-white group-hover:text-green-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="font-semibold text-gray-700 group-hover:text-green-700">Profil Saya</p>
                                <p class="text-xs text-gray-500">Update CV & Biodata</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="bg-indigo-900 rounded-xl p-6 text-white text-center relative overflow-hidden">
                    <div class="relative z-10">
                        <h4 class="font-bold text-lg mb-2">Tips Magang</h4>
                        <p class="text-indigo-200 text-sm mb-4">Lengkapi profil Anda agar peluang diterima semakin besar!
                        </p>
                    </div>
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-white opacity-10 rounded-full"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
