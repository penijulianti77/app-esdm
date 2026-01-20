<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pendaftaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">


            {{-- LOGIKA DETEKSI ROLE --}}
            @php
                $isMahasiswa = Auth::user()->mahasiswa;
                $isAdmin = Auth::user()->pegawai;
            @endphp

            {{-- TOMBOL KEMBALI (Sesuai Role) --}}
            <div class="mb-6">
                @if ($isAdmin)
                    <a href="{{ route('pendaftaran.index') }}"
                        class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 font-medium transition">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Daftar Pelamar
                    </a>
                @else
                    <a href="{{ route('pendaftaran.my-applications') }}"
                        class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 font-medium transition">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Riwayat Lamaran
                    </a>
                @endif
            </div>


            {{-- ========================================================= --}}
            {{-- MODE 1: TAMPILAN ADMIN (REVIEW PELAMAR)                   --}}
            {{-- ========================================================= --}}
            @if ($isAdmin)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="space-y-6">
                        <div
                            class="bg-white shadow-xl sm:rounded-lg p-6 border-t-4 
                            {{ $pendaftaran->status == 'accepted' ? 'border-green-500' : ($pendaftaran->status == 'rejected' ? 'border-red-500' : 'border-yellow-500') }}">
                            <h3 class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-2">Status Saat Ini
                            </h3>
                            <div class="flex items-center">
                                @if ($pendaftaran->status == 'submitted')
                                    <span class="text-3xl font-bold text-yellow-600">Menunggu Seleksi</span>
                                @elseif($pendaftaran->status == 'accepted')
                                    <span class="text-3xl font-bold text-green-600">Diterima</span>
                                @elseif($pendaftaran->status == 'rejected')
                                    <span class="text-3xl font-bold text-red-600">Ditolak</span>
                                @else
                                    <span
                                        class="text-3xl font-bold text-gray-600">{{ ucfirst($pendaftaran->status) }}</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 mt-2">Diajukan pada:
                                {{ $pendaftaran->created_at->format('d M Y, H:i') }}</p>
                        </div>

                        <div class="bg-white shadow-xl sm:rounded-lg p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Biodata Pelamar
                            </h3>
                            <div class="space-y-4 text-sm">
                                <div>
                                    <span class="block text-gray-500 text-xs">Nama Lengkap</span>
                                    <span class="font-semibold text-gray-900">{{ $pendaftaran->mahasiswa->nama }}</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-xs">NIM</span>
                                    <span class="font-semibold text-gray-900">{{ $pendaftaran->mahasiswa->nim }}</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-xs">Institusi / Universitas</span>
                                    <span
                                        class="font-semibold text-gray-900">{{ $pendaftaran->mahasiswa->institusi_asal }}</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-xs">Jurusan / Prodi</span>
                                    <span
                                        class="font-semibold text-gray-900">{{ $pendaftaran->mahasiswa->jurusan }}</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-xs">Kontak</span>
                                    <span
                                        class="font-semibold text-gray-900">{{ $pendaftaran->mahasiswa->no_telp }}</span>
                                    <br>
                                    <span class="text-indigo-600">{{ $pendaftaran->mahasiswa->email }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-2 space-y-6">

                        <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-4">
                            <p class="text-sm text-indigo-800">
                                Melamar untuk posisi: <strong
                                    class="text-indigo-900">{{ $pendaftaran->lowongan->judul ?? $pendaftaran->lowongan->posisi }}</strong>
                            </p>
                        </div>

                        <div class="bg-white shadow-xl sm:rounded-lg p-8">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Surat Motivasi</h3>
                            <div class="prose max-w-none text-gray-700 whitespace-pre-line leading-relaxed">
                                {{ $pendaftaran->surat_motivasi }}
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                                <h3 class="font-bold text-gray-900 mb-2">Pengalaman / Skill</h3>
                                <p class="text-sm text-gray-600 whitespace-pre-line">
                                    {{ $pendaftaran->catatan_seleksi ?? '-' }}
                                </p>
                            </div>
                            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                                <h3 class="font-bold text-gray-900 mb-2">Dokumen CV / Portofolio</h3>
                                @if ($pendaftaran->dokumen_cv)
                                    <a href="{{ Storage::url($pendaftaran->dokumen_cv) }}" target="_blank"
                                        class="flex items-center justify-center w-full h-20 border-2 border-dashed border-gray-300 rounded-lg hover:border-indigo-500 hover:bg-indigo-50 transition text-gray-500 hover:text-indigo-600">
                                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        <span class="font-semibold">Unduh Dokumen</span>
                                    </a>
                                @else
                                    <div
                                        class="w-full h-20 border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center text-gray-400 italic">
                                        Tidak ada dokumen dilampirkan
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if ($pendaftaran->status == 'submitted' || $pendaftaran->status == 'pending')
                            <div class="bg-white shadow-xl sm:rounded-lg p-6 border border-gray-100">
                                <h3 class="font-bold text-gray-900 mb-4">Keputusan Seleksi</h3>
                                <div class="flex gap-4">
                                    {{-- Form Terima --}}
                                    <form action="{{ route('pendaftaran.accept', $pendaftaran->id) }}" method="POST"
                                        class="flex-1">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg shadow transition transform hover:-translate-y-1"
                                            onclick="return confirm('Apakah Anda yakin menerima mahasiswa ini?');">
                                            ✅ Terima Mahasiswa
                                        </button>
                                    </form>

                                    {{-- Form Tolak --}}
                                    <form action="{{ route('pendaftaran.reject', $pendaftaran->id) }}" method="POST"
                                        class="flex-1">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-white border-2 border-red-500 text-red-600 hover:bg-red-50 font-bold py-3 px-4 rounded-lg shadow transition"
                                            onclick="return confirm('Apakah Anda yakin menolak lamaran ini?');">
                                            ❌ Tolak Lamaran
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="bg-gray-100 p-4 rounded text-center text-gray-500">
                                Lamaran ini sudah diproses ({{ ucfirst($pendaftaran->status) }}).
                            </div>
                        @endif

                    </div>
                </div>


                {{-- ========================================================= --}}
                {{-- MODE 2: TAMPILAN MAHASISWA (TIMELINE)                     --}}
                {{-- ========================================================= --}}
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="lg:col-span-2 space-y-6">

                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 relative overflow-hidden">
                            <div
                                class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 rounded-full opacity-10 
                                {{ $pendaftaran->status == 'accepted' ? 'bg-green-500' : ($pendaftaran->status == 'rejected' ? 'bg-red-500' : 'bg-yellow-500') }}">
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 mb-6">Status Lamaran</h3>

                            <div class="relative">
                                <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200"></div>

                                <div class="relative flex items-start mb-8 pl-10">
                                    <div
                                        class="absolute left-0 w-8 h-8 rounded-full flex items-center justify-center bg-indigo-600 text-white z-10 ring-4 ring-white">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Lamaran Terkirim</h4>
                                        <p class="text-xs text-gray-500">
                                            {{ $pendaftaran->created_at->format('d M Y, H:i') }}</p>
                                        <p class="text-sm text-gray-600 mt-1">Berkas Anda telah masuk ke sistem kami.
                                        </p>
                                    </div>
                                </div>

                                <div class="relative flex items-start mb-8 pl-10">
                                    <div
                                        class="absolute left-0 w-8 h-8 rounded-full flex items-center justify-center 
                                        {{ in_array($pendaftaran->status, ['submitted', 'accepted', 'rejected']) ? 'bg-indigo-600 text-white' : 'bg-gray-300 text-gray-500' }} 
                                        z-10 ring-4 ring-white">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4
                                            class="font-bold {{ in_array($pendaftaran->status, ['submitted', 'accepted', 'rejected']) ? 'text-gray-900' : 'text-gray-400' }}">
                                            Seleksi Administrasi</h4>
                                        <p
                                            class="text-sm {{ in_array($pendaftaran->status, ['submitted', 'accepted', 'rejected']) ? 'text-gray-600' : 'text-gray-400' }} mt-1">
                                            Admin sedang meninjau kelengkapan berkas Anda.
                                        </p>
                                    </div>
                                </div>

                                <div class="relative flex items-start pl-10">
                                    @php
                                        $finalIcon =
                                            'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';
                                        $finalColor = 'bg-gray-300 text-gray-500';
                                        if ($pendaftaran->status == 'accepted') {
                                            $finalIcon = 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z';
                                            $finalColor = 'bg-green-600 text-white';
                                        } elseif ($pendaftaran->status == 'rejected') {
                                            $finalIcon =
                                                'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z';
                                            $finalColor = 'bg-red-600 text-white';
                                        }
                                    @endphp
                                    <div
                                        class="absolute left-0 w-8 h-8 rounded-full flex items-center justify-center {{ $finalColor }} z-10 ring-4 ring-white">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="{{ $finalIcon }}"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4
                                            class="font-bold {{ in_array($pendaftaran->status, ['accepted', 'rejected']) ? 'text-gray-900' : 'text-gray-400' }}">
                                            Pengumuman Hasil</h4>
                                        @if ($pendaftaran->status == 'accepted')
                                            <p class="text-sm text-green-700 font-medium mt-1">Selamat! Anda DITERIMA
                                                magang di posisi ini.</p>
                                        @elseif($pendaftaran->status == 'rejected')
                                            <p class="text-sm text-red-600 font-medium mt-1">Mohon maaf, Anda belum
                                                lolos seleksi.</p>
                                        @else
                                            <p class="text-sm text-gray-400 mt-1">Menunggu keputusan akhir.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Berkas Anda</h3>
                            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Surat Motivasi</dt>
                                    <dd
                                        class="mt-1 text-sm text-gray-900 bg-gray-50 p-3 rounded-lg border border-gray-100 whitespace-pre-line">
                                        {{ $pendaftaran->surat_motivasi }}</dd>
                                </div>
                                <div class="sm:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Pengalaman / Skill</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->catatan_seleksi ?? '-' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-indigo-50 overflow-hidden shadow-lg sm:rounded-lg border border-indigo-100">
                            <div class="p-6">
                                <h4 class="text-sm font-bold text-indigo-500 uppercase tracking-wider mb-2">Posisi
                                    Dilamar</h4>
                                <h2 class="text-xl font-bold text-gray-900 mb-2">
                                    {{ $pendaftaran->lowongan->judul ?? $pendaftaran->lowongan->posisi }}</h2>
                                <p class="text-sm text-gray-600 mb-4">
                                    {{ $pendaftaran->lowongan->eselon3->nama ?? '-' }}</p>

                                <div class="mt-6">
                                    <a href="{{ route('lowongan.show', $pendaftaran->lowongan->id) }}"
                                        class="block w-full text-center px-4 py-2 bg-white border border-indigo-200 rounded-md text-sm font-medium text-indigo-600 hover:bg-indigo-50 transition">
                                        Lihat Detail Lowongan Asli
                                    </a>
                                </div>
                            </div>
                        </div>

                        @if ($pendaftaran->status === 'submitted')
                            <div class="bg-white shadow sm:rounded-lg p-6 border border-gray-100">
                                <h4 class="font-bold text-gray-800 mb-2">Batalkan Lamaran?</h4>
                                <form action="{{ route('pendaftaran.withdraw', $pendaftaran->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin batalkan lamaran?');">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                                        Batalkan Lamaran Saya
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
