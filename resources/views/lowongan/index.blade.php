<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
                    {{ __('Bursa Lowongan Magang') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Temukan dan kelola peluang magang di lingkungan Kementerian ESDM.
                </p>
            </div>

            {{-- Tombol Tambah (Hanya untuk Admin Eselon 3) --}}
            @if (Auth::user()->pegawai && Auth::user()->pegawai->role === 'admin_eselon3')
                <div class="mt-4 md:mt-0">
                    <a href="{{ route('lowongan.create') }}"
                        class="inline-flex items-center px-5 py-2.5 bg-indigo-600 border border-transparent rounded-full font-semibold text-xs text-white uppercase tracking-wider hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring focus:ring-indigo-300 disabled:opacity-25 transition shadow-lg transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Buat Lowongan Baru
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- FILTER & SEARCH BAR (Visual) --}}
            <div
                class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row gap-4 justify-between items-center">
                <div class="relative w-full md:w-96">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                    <input type="text"
                        class="w-full py-2 pl-10 pr-4 text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        placeholder="Cari posisi atau unit kerja...">
                </div>
                <div class="flex gap-2">
                    <button
                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Filter Status
                    </button>
                    <button
                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Urutkan
                    </button>
                </div>
            </div>

            {{-- LIST LOWONGAN (CARD STYLE) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($lowongans as $lowongan)
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 flex flex-col h-full relative group overflow-hidden">

                        {{-- Status Stripe --}}
                        @php
                            $statusColor = match ($lowongan->status) {
                                'draft' => 'bg-gray-400',
                                'verified' => 'bg-yellow-400',
                                'approved', 'published' => 'bg-green-500',
                                'rejected' => 'bg-red-500',
                                default => 'bg-gray-300',
                            };
                        @endphp
                        <div class="absolute top-0 left-0 w-1.5 h-full {{ $statusColor }}"></div>

                        <div class="p-6 flex-1 flex flex-col">
                            {{-- Header Card --}}
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    @php
                                        $badgeClass = match ($lowongan->status) {
                                            'draft' => 'bg-gray-100 text-gray-600',
                                            'verified' => 'bg-yellow-100 text-yellow-700',
                                            'approved', 'published' => 'bg-green-100 text-green-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                        $label = match ($lowongan->status) {
                                            'draft' => 'Draft',
                                            'verified' => 'Terverifikasi',
                                            'approved', 'published' => 'Aktif',
                                            'rejected' => 'Ditolak',
                                            default => ucfirst($lowongan->status),
                                        };
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $badgeClass }}">
                                        {{ $label }}
                                    </span>
                                </div>
                                <div class="text-xs text-gray-400 font-medium">
                                    {{ $lowongan->created_at->diffForHumans() }}
                                </div>
                            </div>

                            {{-- Title & Info --}}
                            <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-indigo-600 transition">
                                {{ $lowongan->judul }}</h3>
                            <p class="text-sm text-gray-500 mb-4">
                                {{ $lowongan->eselon3->nama ?? 'Unit Kerja Tidak Diketahui' }}</p>

                            {{-- Metadata --}}
                            <div class="mt-auto space-y-3">
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    {{ \Carbon\Carbon::parse($lowongan->tanggal_mulai)->format('d M') }} -
                                    {{ \Carbon\Carbon::parse($lowongan->tanggal_selesai)->format('d M Y') }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                    Kuota: <span class="font-bold ml-1 text-gray-900">{{ $lowongan->kuota }}
                                        Orang</span>
                                </div>
                            </div>
                        </div>

                        {{-- Action Footer --}}
                        <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-between items-center">
                            <a href="{{ route('lowongan.show', $lowongan->id) }}"
                                class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition">Lihat
                                Detail &rarr;</a>

                            @if (Auth::user()->pegawai &&
                                    Auth::user()->pegawai->role === 'admin_eselon3' &&
                                    in_array($lowongan->status, ['draft', 'rejected']))
                                <a href="{{ route('lowongan.edit', $lowongan->id) }}"
                                    class="p-2 text-gray-400 hover:text-yellow-600 transition rounded-full hover:bg-yellow-50"
                                    title="Edit Lowongan">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <div
                            class="bg-white rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4 shadow-sm border border-gray-100">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">Belum ada lowongan tersedia</h3>
                        <p class="text-gray-500 mt-1">Silakan buat lowongan baru atau cek kembali filter pencarian Anda.
                        </p>
                        @if (Auth::user()->pegawai && Auth::user()->pegawai->role === 'admin_eselon3')
                            <div class="mt-6">
                                <a href="{{ route('lowongan.create') }}"
                                    class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Buat Lowongan Sekarang
                                </a>
                            </div>
                        @endif
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($lowongans->hasPages())
                <div class="mt-8">
                    {{ $lowongans->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
