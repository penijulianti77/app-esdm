@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">

        {{-- 1. HEADER / WELCOME SECTION --}}
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard Eselon 1</h1>
                <p class="text-gray-500 text-sm mt-1">Ringkasan aktivitas dan performa program magang.</p>
            </div>
            <div
                class="mt-4 md:mt-0 bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-200 text-sm text-gray-600 font-medium">
                📅 {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        {{-- 2. UTAMA: SUMMARY CARDS (KPIs) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Lowongan</p>
                        <h3 class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['total_lowongan'] ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-600 font-bold bg-green-50 px-2 py-0.5 rounded text-xs mr-2">
                        {{ $stats['lowongan_published'] ?? 0 }}
                    </span>
                    <span class="text-gray-400">Published / Tayang</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pelamar</p>
                        <h3 class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['total_pendaftar'] ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-lg text-purple-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 text-sm text-gray-400">
                    Minat Mahasiswa
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Peserta Aktif</p>
                        <h3 class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['total_peserta_aktif'] ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-orange-50 rounded-lg text-orange-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 text-sm text-gray-400">
                    Sedang Magang
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Lulus Magang</p>
                        <h3 class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['total_peserta_selesai'] ?? 0 }}
                        </h3>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 text-sm text-gray-400">
                    Telah Menyelesaikan Program
                </div>
            </div>
        </div>

        {{-- 3. SEKUNDER: VISUALISASI DATA (Charts/Bars) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                    <span class="w-1 h-6 bg-blue-500 rounded-full mr-3"></span>
                    Distribusi Status Lowongan
                </h3>
                <div class="space-y-5">
                    @foreach ($lowonganPerStatus ?? [] as $status => $count)
                        <div>
                            <div class="flex justify-between items-end mb-1">
                                <span class="text-sm font-medium text-gray-700 uppercase">{{ $status }}</span>
                                <span class="text-sm font-bold text-gray-900">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-blue-500 h-2.5 rounded-full transition-all duration-500"
                                    style="width: {{ ($count / (max($lowonganPerStatus ?? []) ?: 1)) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                    @if (empty($lowonganPerStatus))
                        <p class="text-gray-400 text-sm italic">Belum ada data lowongan.</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                    <span class="w-1 h-6 bg-green-500 rounded-full mr-3"></span>
                    Sebaran Status Peserta
                </h3>
                <div class="space-y-5">
                    @foreach ($pesertaPerStatus ?? [] as $status => $count)
                        <div>
                            <div class="flex justify-between items-end mb-1">
                                <span class="text-sm font-medium text-gray-700 uppercase">{{ $status }}</span>
                                <span class="text-sm font-bold text-gray-900">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-green-500 h-2.5 rounded-full transition-all duration-500"
                                    style="width: {{ ($count / (max($pesertaPerStatus ?? []) ?: 1)) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                    @if (empty($pesertaPerStatus))
                        <p class="text-gray-400 text-sm italic">Belum ada data peserta.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- 4. TERSIER: FUNNEL SELEKSI --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Ringkasan Seleksi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center p-4 bg-green-50 rounded-lg border border-green-100">
                    <div class="p-3 rounded-full bg-green-200 text-green-700 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-green-800 font-medium">Lamaran Diterima</p>
                        <p class="text-2xl font-bold text-green-900">{{ $stats['pendaftar_accepted'] ?? 0 }}</p>
                    </div>
                </div>

                <div class="flex items-center p-4 bg-red-50 rounded-lg border border-red-100">
                    <div class="p-3 rounded-full bg-red-200 text-red-700 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-red-800 font-medium">Lamaran Ditolak</p>
                        <p class="text-2xl font-bold text-red-900">{{ $stats['pendaftar_rejected'] ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
