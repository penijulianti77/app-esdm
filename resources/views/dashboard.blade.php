<x-app-layout>
    {{-- HEADER DASHBOARD --}}
    <div class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
                    <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
                </div>

                <div class="mt-4 md:mt-0 bg-indigo-50 px-4 py-2 rounded-lg border border-indigo-100 flex items-center">
                    <span class="inline-flex h-3 w-3 rounded-full bg-green-400 mr-2 animate-pulse"></span>
                    <span class="text-sm font-bold text-indigo-700 uppercase tracking-wide">
                        {{ str_replace('_', ' ', strtoupper($role)) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- 1. STATISTIK CARDS (DINAMIS) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                @foreach (['stats1', 'stats2', 'stats3', 'stats4'] as $key)
                    @php
                        $stat = $$key; // Mengambil variabel dinamis
                        $colors = [
                            'blue' => 'bg-blue-50 text-blue-600',
                            'green' => 'bg-green-50 text-green-600',
                            'purple' => 'bg-purple-50 text-purple-600',
                            'yellow' => 'bg-yellow-50 text-yellow-600',
                            'red' => 'bg-red-50 text-red-600',
                            'indigo' => 'bg-indigo-50 text-indigo-600',
                            'pink' => 'bg-pink-50 text-pink-600',
                            'gray' => 'bg-gray-100 text-gray-600',
                        ];
                        $theme = $colors[$stat['color']] ?? $colors['gray'];
                    @endphp

                    <div
                        class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition group">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $stat['label'] }}
                                </p>
                                <h3
                                    class="text-3xl font-extrabold text-gray-900 mt-2 group-hover:text-indigo-600 transition">
                                    {{ $stat['value'] }}</h3>
                                <p class="text-xs text-gray-500 mt-1">{{ $stat['desc'] }}</p>
                            </div>
                            <div class="p-3 rounded-lg {{ $theme }}">
                                {{-- Ikon Sederhana (Dot) --}}
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="8" opacity="0.4" />
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-8-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- 2. PUSAT KENDALI (BERBEDA TIAP ROLE) --}}
            <h3 class="text-lg font-bold text-gray-900 mb-4 px-1">Pusat Kendali</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- A. MAHASISWA ACTIONS --}}
                @if ($role === 'mahasiswa')
                    <a href="{{ route('lowongan.index') }}"
                        class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-indigo-300 transition flex items-center">
                        <div class="p-4 bg-indigo-100 text-indigo-600 rounded-xl group-hover:scale-110 transition">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900 text-lg">Cari Lowongan</h4>
                            <p class="text-sm text-gray-500">Temukan tempat magang.</p>
                        </div>
                    </a>

                    <a href="{{ route('mahasiswa.show') }}"
                        class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-green-300 transition flex items-center">
                        <div class="p-4 bg-green-100 text-green-600 rounded-xl group-hover:scale-110 transition">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900 text-lg">Profil & CV</h4>
                            <p class="text-sm text-gray-500">Update data diri Anda.</p>
                        </div>
                    </a>

                    {{-- B. ADMIN ESELON 3 ACTIONS --}}
                @elseif ($role === 'admin_eselon3')
                    <a href="{{ route('lowongan.create') }}"
                        class="group relative overflow-hidden bg-gradient-to-br from-indigo-600 to-blue-600 p-6 rounded-2xl shadow-lg hover:shadow-xl transition">
                        <div class="relative z-10 flex items-center">
                            <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <div class="ml-4 text-white">
                                <h4 class="font-bold text-xl">Buat Lowongan</h4>
                                <p class="text-indigo-100 text-sm">Tambah posisi baru.</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('pendaftaran.index') }}"
                        class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-purple-300 transition flex items-center">
                        <div class="p-4 bg-purple-100 text-purple-600 rounded-xl group-hover:scale-110 transition">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900 text-lg">Seleksi Pelamar</h4>
                            <p class="text-sm text-gray-500">Review berkas masuk.</p>
                        </div>
                    </a>

                    {{-- C. ADMIN ESELON 2 ACTIONS --}}
                @elseif ($role === 'admin_eselon2')
                    <a href="{{ route('lowongan.index') }}"
                        class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-yellow-300 transition flex items-center">
                        <div class="p-4 bg-yellow-100 text-yellow-600 rounded-xl group-hover:scale-110 transition">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900 text-lg">Verifikasi Lowongan</h4>
                            <p class="text-sm text-gray-500">Approval pengajuan Eselon 3.</p>
                        </div>
                    </a>

                    {{-- D. ADMIN ESELON 1 ACTIONS --}}
                @elseif ($role === 'admin_eselon1')
                    <a href="{{ route('reports.index') }}"
                        class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-pink-300 transition flex items-center">
                        <div class="p-4 bg-pink-100 text-pink-600 rounded-xl group-hover:scale-110 transition">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900 text-lg">Laporan Eksekutif</h4>
                            <p class="text-sm text-gray-500">Export data statistik.</p>
                        </div>
                    </a>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
