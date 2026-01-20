<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Pendaftaran Magang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- LOGIKA PEMISAH TAMPILAN --}}
            @php
                $isMahasiswa = Auth::user()->mahasiswa; // Cek apakah user adalah mahasiswa
                $isAdmin = Auth::user()->pegawai; // Cek apakah user adalah pegawai/admin
            @endphp


            {{-- ========================================== --}}
            {{-- TAMPILAN 1: KHUSUS MAHASISWA (GRID CARD)   --}}
            {{-- ========================================== --}}
            @if ($isMahasiswa)
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg min-h-[400px]">
                    @if ($pendaftarans->isEmpty())
                        <div class="flex flex-col items-center justify-center py-16 text-center">
                            <div class="bg-indigo-50 p-6 rounded-full mb-4">
                                <svg class="w-16 h-16 text-indigo-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Belum Ada Lamaran</h3>
                            <p class="text-gray-500 mt-2 max-w-sm">Anda belum melamar posisi magang apapun.</p>
                            <a href="{{ route('lowongan.index') }}"
                                class="mt-6 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition transform hover:-translate-y-1">
                                🔍 Cari Lowongan Magang
                            </a>
                        </div>
                    @else
                        <div class="p-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                            @foreach ($pendaftarans as $pendaftaran)
                                <div
                                    class="group relative bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 p-5 flex flex-col h-full">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="bg-indigo-50 text-indigo-600 rounded-lg p-2">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-bold border 
                                            {{ $pendaftaran->status == 'accepted'
                                                ? 'bg-green-100 text-green-800 border-green-200'
                                                : ($pendaftaran->status == 'rejected'
                                                    ? 'bg-red-100 text-red-800 border-red-200'
                                                    : 'bg-yellow-100 text-yellow-800 border-yellow-200') }}">
                                            {{ ucfirst($pendaftaran->status) }}
                                        </span>
                                    </div>
                                    <div class="mb-4 flex-grow">
                                        <h3 class="text-lg font-bold text-gray-900 line-clamp-2">
                                            {{ $pendaftaran->lowongan->judul ?? 'Lowongan Tidak Ditemukan' }}</h3>
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ $pendaftaran->lowongan->eselon3->nama ?? '-' }}</p>
                                    </div>
                                    <div class="mt-auto border-t pt-4">
                                        <a href="{{ route('pendaftaran.show', $pendaftaran->id) }}"
                                            class="block w-full text-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition">Lihat
                                            Detail</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>


                {{-- ========================================== --}}
                {{-- TAMPILAN 2: KHUSUS ADMIN (TABEL DATA)      --}}
                {{-- ========================================== --}}
            @else
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Masuk Pelamar</h3>
                        <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded">Total:
                            {{ $pendaftarans->total() }}</span>
                    </div>

                    @if ($pendaftarans->isEmpty())
                        <div class="p-10 text-center">
                            <p class="text-gray-500">Belum ada pelamar yang masuk untuk unit kerja Anda.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nama Mahasiswa</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Posisi Lowongan</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tgl Daftar</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($pendaftarans as $pendaftaran)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div
                                                        class="flex-shrink-0 h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold">
                                                        {{ substr($pendaftaran->mahasiswa->nama ?? 'M', 0, 1) }}
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ $pendaftaran->mahasiswa->nama ?? 'Nama Tidak Ada' }}
                                                        </div>
                                                        <div class="text-sm text-gray-500">
                                                            {{ $pendaftaran->mahasiswa->institusi_asal ?? '-' }}</div>
                                                    </div>
                                                </div>
                                            </td>

                                            {{-- PERBAIKAN KOLOM LOWONGAN (Mengatasi N/A) --}}
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900 font-medium">
                                                    {{-- Kita panggil 'judul' karena di database kolomnya 'judul' --}}
                                                    {{ $pendaftaran->lowongan->judul ?? ($pendaftaran->lowongan->posisi ?? 'Lowongan Dihapus') }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $pendaftaran->lowongan->eselon3->nama ?? '-' }}
                                                </div>
                                            </td>

                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $pendaftaran->created_at->format('d M Y') }}
                                            </td>

                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if ($pendaftaran->status == 'submitted' || $pendaftaran->status == 'pending')
                                                    <span
                                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Menunggu Seleksi
                                                    </span>
                                                @elseif($pendaftaran->status == 'accepted')
                                                    <span
                                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Diterima
                                                    </span>
                                                @elseif($pendaftaran->status == 'rejected')
                                                    <span
                                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                        Ditolak
                                                    </span>
                                                @else
                                                    <span
                                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                        {{ ucfirst($pendaftaran->status) }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('pendaftaran.show', $pendaftaran->id) }}"
                                                        class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1 rounded-md border border-indigo-200">
                                                        Detail
                                                    </a>

                                                    @if ($pendaftaran->status == 'submitted' || $pendaftaran->status == 'pending')
                                                        {{-- Tombol Quick Accept --}}
                                                        <form
                                                            action="{{ route('pendaftaran.accept', $pendaftaran->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Terima mahasiswa ini?')">
                                                            @csrf
                                                            <button type="submit"
                                                                class="text-green-600 hover:text-green-900 bg-green-50 px-3 py-1 rounded-md border border-green-200"
                                                                title="Terima">
                                                                ✅
                                                            </button>
                                                        </form>
                                                        {{-- Tombol Quick Reject --}}
                                                        <form
                                                            action="{{ route('pendaftaran.reject', $pendaftaran->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Tolak lamaran ini?')">
                                                            @csrf
                                                            <button type="submit"
                                                                class="text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded-md border border-red-200"
                                                                title="Tolak">
                                                                ❌
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $pendaftarans->links() }}
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
