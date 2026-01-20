@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">

        {{-- 1. HEADER --}}
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard Unit Eselon 2</h1>
                <p class="text-gray-500 text-sm mt-1">Monitoring aktivitas magang di Pusat/Unit Anda.</p>
            </div>
            <div
                class="mt-4 md:mt-0 bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-200 text-sm text-gray-600 font-medium">
                🏢 {{ Auth::user()->pegawai->eselon2->nama ?? 'Unit Kerja Tidak Terdeteksi' }}
            </div>
        </div>

        {{-- 2. STATISTIK UTAMA (KPI) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Lowongan Unit</p>
                        <h3 class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['lowongan_count'] ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-indigo-50 rounded-lg text-indigo-600 group-hover:bg-indigo-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs text-gray-400">Posisi dibuka di unit ini</p>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pelamar</p>
                        <h3 class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['pendaftar_count'] ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600 group-hover:bg-blue-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs text-gray-400">Minat masuk ke unit ini</p>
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
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs text-gray-400">Peserta aktif saat ini</p>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition duration-200 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Lulus Magang</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-2">{{ $stats['peserta_selesai_count'] ?? 0 }}
                        </h3>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-lg text-purple-600 group-hover:bg-purple-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs text-gray-400">Alumni unit kerja ini</p>
            </div>
        </div>

        {{-- 3. QUICK ACTIONS & INFO --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Manajemen Unit Kerja</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="{{ route('lowongan.index') }}"
                        class="flex items-start p-4 bg-gray-50 rounded-lg hover:bg-indigo-50 border border-transparent hover:border-indigo-100 transition group">
                        <div class="p-2 bg-white rounded-md shadow-sm text-indigo-600 group-hover:text-indigo-700 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 group-hover:text-indigo-700">Kelola Lowongan</h4>
                            <p class="text-sm text-gray-500 mt-1">Approve lowongan dari Eselon 3 & pantau kuota.</p>
                        </div>
                    </a>

                    <a href="{{ route('peserta-aktif.index') }}"
                        class="flex items-start p-4 bg-gray-50 rounded-lg hover:bg-green-50 border border-transparent hover:border-green-100 transition group">
                        <div class="p-2 bg-white rounded-md shadow-sm text-green-600 group-hover:text-green-700 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 group-hover:text-green-700">Data Peserta</h4>
                            <p class="text-sm text-gray-500 mt-1">Lihat daftar hadir dan progres evaluasi peserta.</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="bg-indigo-600 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-2">Informasi Akses</h3>
                    <p class="text-indigo-100 text-sm leading-relaxed mb-4">
                        Sebagai <strong>Admin Eselon 2</strong>, Anda memiliki otoritas untuk menyetujui (Approve) lowongan
                        yang diajukan oleh Eselon 3 di bawah unit Anda.
                    </p>
                    <div class="text-xs bg-indigo-700/50 inline-block px-3 py-1 rounded border border-indigo-500/30">
                        Akses: Read & Write (Unit Scope)
                    </div>
                </div>
                <div class="absolute top-0 right-0 -mt-8 -mr-8 w-32 h-32 bg-white/10 rounded-full blur-xl"></div>
            </div>

        </div>
    </div>
@endsection
