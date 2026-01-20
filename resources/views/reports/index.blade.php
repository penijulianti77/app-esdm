<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight print:hidden">
            {{ __('Laporan & Statistik') }}
        </h2>
    </x-slot>

    {{-- STYLE KHUSUS PRINT --}}
    <style>
        @media print {

            /* Sembunyikan Sidebar, Header, dan elemen navigasi bawaan Layout */
            nav,
            header,
            aside,
            .fixed,
            .z-50 {
                display: none !important;
            }

            /* Sembunyikan Tombol Export & Judul Halaman saat print */
            .no-print {
                display: none !important;
            }

            /* Atur Layout Kertas */
            body {
                background-color: white !important;
                font-family: sans-serif;
                margin: 0 !important;
                padding: 0 !important;
            }

            .max-w-7xl {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            /* Pastikan warna background (seperti biru/hijau muda) ikut tercetak */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Hilangkan bayangan card agar lebih hemat tinta & rapi */
            .shadow-xl,
            .shadow-sm,
            .shadow-lg {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8 print:p-0">

            {{-- HEADER LAPORAN (Hanya Muncul Saat Print) --}}
            <div class="hidden print:block text-center mb-8">
                <h1 class="text-2xl font-bold uppercase text-gray-900">Laporan Sistem Informasi Magang (SIM2)</h1>
                <p class="text-sm text-gray-500">Kementerian Energi dan Sumber Daya Mineral</p>
                <hr class="mt-4 border-gray-400">
            </div>

            {{-- 1. HEADER RINGKASAN (TOP STATS) --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 print:border print:border-gray-300">
                <div class="flex items-center mb-8">
                    <div class="p-2 bg-indigo-100 rounded-lg mr-3">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Ringkasan Statistik</h3>
                </div>

                <div
                    class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-gray-100">
                    <div class="py-4 md:py-0">
                        <span class="block text-sm text-gray-500 font-medium mb-1">Total Lowongan</span>
                        <span
                            class="block text-5xl font-extrabold text-indigo-600 mb-2">{{ $stats['total_lowongan'] ?? 0 }}</span>
                        <span class="text-xs text-gray-400 uppercase tracking-wide">Pekerjaan Tersedia</span>
                    </div>
                    <div class="py-4 md:py-0">
                        <span class="block text-sm text-gray-500 font-medium mb-1">Total Pendaftaran</span>
                        <span
                            class="block text-5xl font-extrabold text-indigo-600 mb-2">{{ $stats['total_pendaftar'] ?? 0 }}</span>
                        <span class="text-xs text-gray-400 uppercase tracking-wide">Aplikasi Masuk</span>
                    </div>
                    <div class="py-4 md:py-0">
                        <span class="block text-sm text-gray-500 font-medium mb-1">Peserta Aktif</span>
                        <span
                            class="block text-5xl font-extrabold text-indigo-600 mb-2">{{ $stats['total_peserta_aktif'] ?? 0 }}</span>
                        <span class="text-xs text-gray-400 uppercase tracking-wide">Magang Berlangsung</span>
                    </div>
                    <div class="py-4 md:py-0">
                        <span class="block text-sm text-gray-500 font-medium mb-1">Total Mahasiswa</span>
                        <span
                            class="block text-5xl font-extrabold text-indigo-600 mb-2">{{ $stats['total_mahasiswa'] ?? 0 }}</span>
                        <span class="text-xs text-gray-400 uppercase tracking-wide">Peserta Terdaftar</span>
                    </div>
                </div>
            </div>

            {{-- 2. DETAIL STATUS (GRID 2 KOLOM) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 print:block print:space-y-8">

                <div
                    class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 print:break-inside-avoid print:border print:border-gray-300">
                    <div class="flex items-center mb-6 border-b border-gray-100 pb-4">
                        <svg class="w-5 h-5 text-orange-500 mr-2" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                        <h4 class="font-bold text-gray-800">Status Pendaftaran</h4>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <span class="text-gray-600 font-medium">Diterima</span>
                            <span class="text-lg font-bold text-gray-900">{{ $stats['pendaftar_accepted'] ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <span class="text-gray-600 font-medium">Ditolak</span>
                            <span class="text-lg font-bold text-gray-900">{{ $stats['pendaftar_rejected'] ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <span class="text-gray-600 font-medium">Menunggu Seleksi</span>
                            <span class="text-lg font-bold text-gray-900">{{ $stats['pendaftar_pending'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 print:break-inside-avoid print:border print:border-gray-300">
                    <div class="flex items-center mb-6 border-b border-gray-100 pb-4">
                        <svg class="w-5 h-5 text-purple-500 mr-2" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        <h4 class="font-bold text-gray-800">Status Mahasiswa</h4>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <span class="text-gray-600 font-medium">Aktif (Sedang Magang)</span>
                            <span
                                class="text-lg font-bold text-gray-900">{{ $stats['total_peserta_aktif'] ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <span class="text-gray-600 font-medium">Selesai Magang</span>
                            <span
                                class="text-lg font-bold text-gray-900">{{ $stats['total_peserta_selesai'] ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <span class="text-gray-600 font-medium">Total Akun Terdaftar</span>
                            <span class="text-lg font-bold text-gray-900">{{ $stats['total_mahasiswa'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. OPSI EXPORT (Disembunyikan saat Print) --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 no-print">
                <div class="mb-6">
                    <h4 class="text-lg font-bold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Opsi Export
                    </h4>
                    <p class="text-sm text-gray-500 mt-1">Ekspor data laporan dalam berbagai format untuk analisis lebih
                        lanjut.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Tombol Dummy (Excel & PDF) --}}
                    <button onclick="alert('Fitur Excel sedang dalam pengembangan!')"
                        class="flex items-center justify-center w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-4 rounded-lg transition shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Export Excel
                    </button>
                    <button onclick="window.print()"
                        class="flex items-center justify-center w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded-lg transition shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                            </path>
                        </svg>
                        Save as PDF
                    </button>

                    {{-- TOMBOL CETAK (Berfungsi) --}}
                    <button onclick="window.print()"
                        class="flex items-center justify-center w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg transition shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                        Cetak Laporan
                    </button>
                </div>
            </div>

            {{-- 4. FOOTER INFO --}}
            <div
                class="bg-gray-100 rounded-lg p-6 border border-gray-200 print:bg-white print:border-t print:border-gray-400">
                <div class="flex items-start">
                    <div class="flex-shrink-0 no-print">
                        <svg class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3 w-full">
                        <h3 class="text-sm font-bold text-gray-800">Informasi Laporan</h3>
                        <div class="mt-2 text-sm text-gray-600 space-y-1">
                            <p><span class="font-medium">Level Admin:</span>
                                {{ Auth::user()->pegawai ? ucwords(str_replace('_', ' ', Auth::user()->pegawai->role)) : 'Administrator' }}
                            </p>
                            <p><span class="font-medium">Tanggal Laporan:</span>
                                {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
                            <p class="no-print mt-2 text-xs text-gray-500">Untuk analisis lebih mendalam, gunakan fitur
                                export.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
