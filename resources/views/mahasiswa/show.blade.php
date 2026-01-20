<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash Message --}}
            @if (session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 shadow-sm flex items-center">
                    <svg class="h-6 w-6 text-green-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- KOLOM KIRI: KARTU UTAMA --}}
                <div class="lg:col-span-1">
                    <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                        <div class="bg-indigo-600 h-32 relative">
                            <div class="absolute inset-0 opacity-20 bg-white"
                                style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 10px 10px;">
                            </div>
                        </div>
                        <div class="px-6 pb-6 relative">
                            <div class="-mt-16 mb-4 flex justify-center">
                                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                    <img class="h-32 w-32 rounded-full border-4 border-white object-cover shadow-lg"
                                        src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                @else
                                    <div
                                        class="h-32 w-32 rounded-full border-4 border-white bg-indigo-500 flex items-center justify-center text-4xl font-bold text-white shadow-lg">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>

                            <div class="text-center">
                                <h3 class="text-xl font-bold text-gray-900">{{ Auth::user()->name }}</h3>
                                <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                                <div class="mt-4">
                                    <span
                                        class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold uppercase tracking-wide">
                                        Mahasiswa Magang
                                    </span>
                                </div>
                            </div>

                            <div class="mt-8 border-t border-gray-100 pt-6">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-500 text-sm">Status Akun</span>
                                    <span class="text-green-600 text-sm font-bold flex items-center">
                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span> Aktif
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500 text-sm">Bergabung Sejak</span>
                                    {{-- FIX ERROR: Gunakan optional chaining (?->) --}}
                                    <span
                                        class="text-gray-900 text-sm font-medium">{{ Auth::user()->created_at?->format('d M Y') ?? '-' }}</span>
                                </div>
                            </div>

                            <div class="mt-6">
                                <a href="{{ route('mahasiswa.edit') }}"
                                    class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center font-bold py-2 px-4 rounded shadow transition transform hover:-translate-y-0.5">
                                    ✏️ Edit Profil
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: DETAIL DATA --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Informasi Akademik --}}
                    <div class="bg-white shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                                </path>
                            </svg>
                            Informasi Akademik
                        </h3>
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">NIM / NPM</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $mahasiswa->nim ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Universitas / Institusi</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold">
                                    {{ $mahasiswa->institusi_asal ?? '-' }}</dd>
                            </div>
                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Jurusan / Program Studi</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $mahasiswa->jurusan ?? '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Semester Saat Ini</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $mahasiswa->semester ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">IPK Terakhir</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $mahasiswa->ipk ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Informasi Pribadi --}}
                    <div class="bg-white shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Data Pribadi
                        </h3>
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nomor Telepon / WA</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $mahasiswa->no_telp ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Tanggal Lahir</dt>
                                {{-- FIX ERROR: Gunakan optional chaining (?->) dan null coalescing (??) --}}
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $mahasiswa->tanggal_lahir?->format('d F Y') ?? '-' }}
                                </dd>
                            </div>
                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Alamat Domisili</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $mahasiswa->alamat ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Dokumen Pendukung --}}
                    <div class="bg-white shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Berkas & Dokumen
                        </h3>

                        @if (!empty($mahasiswa->cv_path) || !empty($mahasiswa->transkrip_path))
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @if (!empty($mahasiswa->cv_path))
                                    <div class="flex items-center p-3 border border-gray-200 rounded-lg bg-gray-50">
                                        <svg class="w-8 h-8 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <div class="flex-1 overflow-hidden">
                                            <p class="text-sm font-medium text-gray-900 truncate">Curriculum Vitae</p>
                                            <a href="{{ Storage::url($mahasiswa->cv_path) }}" target="_blank"
                                                class="text-xs text-indigo-600 hover:text-indigo-800 hover:underline">Lihat
                                                Dokumen</a>
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($mahasiswa->transkrip_path))
                                    <div class="flex items-center p-3 border border-gray-200 rounded-lg bg-gray-50">
                                        <svg class="w-8 h-8 text-blue-500 mr-3" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <div class="flex-1 overflow-hidden">
                                            <p class="text-sm font-medium text-gray-900 truncate">Transkrip Nilai</p>
                                            <a href="{{ Storage::url($mahasiswa->transkrip_path) }}" target="_blank"
                                                class="text-xs text-indigo-600 hover:text-indigo-800 hover:underline">Lihat
                                                Dokumen</a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="text-center py-6 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                <p class="mt-1 text-sm text-gray-500">Belum ada dokumen yang diunggah.</p>
                                <a href="{{ route('mahasiswa.edit') }}"
                                    class="mt-2 inline-flex items-center text-sm text-indigo-600 font-semibold hover:text-indigo-800">
                                    Upload Dokumen Sekarang &rarr;
                                </a>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
