<x-app-layout>
    {{-- 1. HERO HEADER SECTION --}}
    <div class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">

                {{-- Breadcrumb & Title --}}
                <div>
                    <nav class="flex text-sm font-medium text-gray-500 mb-1">
                        <a href="{{ route('lowongan.index') }}"
                            class="hover:text-indigo-600 transition flex items-center group">
                            <svg class="w-4 h-4 mr-1 text-gray-400 group-hover:text-indigo-500" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali ke Lowongan
                        </a>
                        <span class="mx-2 text-gray-300">/</span>
                        <span class="text-gray-900">Detail</span>
                    </nav>
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $lowongan->judul }}</h1>

                    {{-- Metadata Unit Kerja --}}
                    <div class="mt-2 flex items-center gap-4 text-sm text-gray-600">
                        <div class="flex items-center bg-gray-50 px-2 py-1 rounded border border-gray-100">
                            <svg class="w-4 h-4 mr-1.5 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                            <span class="font-medium">{{ $lowongan->eselon3->nama ?? 'Unit Kerja' }}</span>
                        </div>
                        <div class="hidden md:block w-1 h-1 bg-gray-300 rounded-full"></div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                            </svg>
                            Kementerian ESDM
                        </div>
                    </div>
                </div>

                {{-- Status Badge --}}
                <div class="mt-2 md:mt-0">
                    @php
                        $statusConfig = match ($lowongan->status) {
                            'draft' => [
                                'bg' => 'bg-gray-100',
                                'text' => 'text-gray-700',
                                'border' => 'border-gray-300',
                                'label' => 'Draft (Menunggu Verifikasi)',
                            ],
                            'verified' => [
                                'bg' => 'bg-amber-50',
                                'text' => 'text-amber-700',
                                'border' => 'border-amber-200',
                                'label' => 'Terverifikasi (Menunggu Approval)',
                            ],
                            'approved', 'published' => [
                                'bg' => 'bg-emerald-50',
                                'text' => 'text-emerald-700',
                                'border' => 'border-emerald-200',
                                'label' => 'Published (Tayang)',
                            ],
                            'rejected' => [
                                'bg' => 'bg-red-50',
                                'text' => 'text-red-700',
                                'border' => 'border-red-200',
                                'label' => 'Ditolak / Revisi',
                            ],
                            default => [
                                'bg' => 'bg-gray-50',
                                'text' => 'text-gray-600',
                                'border' => 'border-gray-200',
                                'label' => ucfirst($lowongan->status),
                            ],
                        };
                    @endphp
                    <span
                        class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold border {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }} {{ $statusConfig['border'] }} shadow-sm">
                        <span class="w-2.5 h-2.5 rounded-full mr-2 bg-current opacity-75"></span>
                        {{ $statusConfig['label'] }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. MAIN CONTENT --}}
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- KOLOM KIRI: DESKRIPSI (2/3) --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-8">

                            {{-- Section: Deskripsi --}}
                            <div class="mb-10">
                                <h3
                                    class="flex items-center text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">
                                    <div class="p-1.5 bg-indigo-50 rounded-lg mr-3 text-indigo-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    Deskripsi Pekerjaan
                                </h3>
                                <div
                                    class="prose prose-sm max-w-none text-gray-600 whitespace-pre-line leading-relaxed pl-2">
                                    {{ $lowongan->deskripsi }}
                                </div>
                            </div>

                            {{-- Section: Kualifikasi --}}
                            <div>
                                <h3
                                    class="flex items-center text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">
                                    <div class="p-1.5 bg-indigo-50 rounded-lg mr-3 text-indigo-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                            </path>
                                        </svg>
                                    </div>
                                    Kualifikasi & Persyaratan
                                </h3>
                                <div class="bg-gray-50 rounded-lg p-6 border border-gray-100">
                                    <div
                                        class="prose prose-sm max-w-none text-gray-600 whitespace-pre-line leading-relaxed">
                                        {{ $lowongan->kualifikasi }}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Histori Revisi (Jika Ada) --}}
                    @if ($lowongan->status === 'rejected' && ($lowongan->catatan_verifikasi || $lowongan->catatan_approval))
                        <div
                            class="bg-red-50 border-l-4 border-red-500 p-6 rounded-r-xl shadow-sm flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-red-800 uppercase tracking-wide mb-1">Catatan
                                    Penolakan / Revisi</h3>
                                <p class="text-red-700 italic text-sm">
                                    "{{ $lowongan->catatan_approval ?? $lowongan->catatan_verifikasi }}"
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- KOLOM KANAN: SIDEBAR (1/3) --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                        <h3
                            class="font-bold text-gray-800 text-sm uppercase tracking-wider mb-6 flex items-center pb-3 border-b border-gray-100">
                            Informasi Pelaksanaan
                        </h3>

                        <div class="space-y-5">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 p-2 bg-blue-50 rounded-lg text-blue-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-gray-400 uppercase">Periode Magang</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">
                                        {{ \Carbon\Carbon::parse($lowongan->tanggal_mulai)->translatedFormat('d M Y') }}
                                        <br>
                                        <span class="text-gray-400 font-normal">s/d</span> <br>
                                        {{ \Carbon\Carbon::parse($lowongan->tanggal_selesai)->translatedFormat('d M Y') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 p-2 bg-purple-50 rounded-lg text-purple-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-gray-400 uppercase">Estimasi Durasi</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">
                                        {{ round(\Carbon\Carbon::parse($lowongan->tanggal_mulai)->diffInMonths(\Carbon\Carbon::parse($lowongan->tanggal_selesai))) }}
                                        Bulan
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 p-2 bg-green-50 rounded-lg text-green-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-3 w-full">
                                    <p class="text-xs font-bold text-gray-400 uppercase">Kuota Penerimaan</p>
                                    <p class="mt-1 text-xl font-extrabold text-indigo-600">{{ $lowongan->kuota }}
                                        <span class="text-sm font-normal text-gray-500">Mahasiswa</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 border-t border-gray-100 pt-6">
                            {{-- LOGIC TOMBOL AKSI --}}
                            @php
                                $user = Auth::user();
                                $role = $user->pegawai->role ?? ($user->mahasiswa ? 'mahasiswa' : 'guest');
                            @endphp

                            {{-- SCENARIO 1: MAHASISWA --}}
                            @if ($role === 'mahasiswa')
                                @if ($lowongan->status === 'approved' || $lowongan->status === 'published')

                                    {{-- KONDISI 1: SUDAH MELAMAR DI SINI --}}
                                    @if (isset($existingPendaftaran))
                                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 text-center">
                                            <div class="flex justify-center mb-2">
                                                <div
                                                    class="h-8 w-8 bg-blue-200 text-blue-700 rounded-full flex items-center justify-center">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <p class="text-blue-800 font-bold text-sm mb-1">Lamaran Terkirim</p>
                                            <p class="text-xs text-blue-600 mb-3">Status:
                                                {{ ucfirst($existingPendaftaran->status) }}</p>
                                            <a href="{{ route('pendaftaran.my-applications') }}"
                                                class="block w-full py-2 bg-white border border-blue-200 text-blue-600 rounded text-xs font-bold uppercase tracking-wide hover:bg-blue-50 transition">
                                                Lihat Detail
                                            </a>
                                        </div>

                                        {{-- KONDISI 2: SEDANG AKTIF MAGANG DI TEMPAT LAIN (BLOCKIR) --}}
                                    @elseif(isset($sedangMagang))
                                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 text-center">
                                            <div class="flex justify-center mb-2">
                                                <div
                                                    class="h-10 w-10 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                        </path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <h4 class="text-amber-800 font-bold text-sm">Anda Sedang Magang Aktif</h4>
                                            <p class="text-xs text-amber-700 mt-1 mb-3">
                                                Anda tercatat sedang menjalani magang sebagai
                                                <span
                                                    class="font-semibold">{{ $sedangMagang->lowongan->judul ?? 'Peserta' }}</span>.
                                                Anda tidak dapat melamar di tempat lain sampai program selesai.
                                            </p>
                                            <a href="{{ route('mahasiswa.my-internships') }}"
                                                class="text-xs font-bold text-amber-900 underline hover:text-amber-700">
                                                Lihat Magang Saya
                                            </a>
                                        </div>

                                        {{-- KONDISI 3: BOLEH MELAMAR --}}
                                    @else
                                        <a href="{{ route('pendaftaran.create', $lowongan->id) }}"
                                            class="flex items-center justify-center w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                                            <span>📝 Ajukan Lamaran</span>
                                        </a>
                                        <p class="text-xs text-center text-gray-400 mt-3">Pastikan profil & CV Anda
                                            sudah lengkap.</p>
                                    @endif
                                @else
                                    <div class="bg-gray-100 p-3 rounded text-center text-gray-500 text-sm font-medium">
                                        🚫 Lowongan belum dibuka.
                                    </div>
                                @endif

                                {{-- SCENARIO 2: ADMIN ESELON 3 (PEMBUAT) --}}
                            @elseif($role === 'admin_eselon3')
                                {{-- Tombol Edit --}}
                                <a href="{{ route('lowongan.edit', $lowongan->id) }}"
                                    class="block w-full text-center bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold py-2 px-4 rounded-lg mb-3 transition shadow-sm">
                                    ✏️ Edit Lowongan
                                </a>

                                {{-- [BARU] TOMBOL HAPUS (Hanya jika belum ada pelamar atau status draft/rejected) --}}
                                @if ($lowongan->pendaftaran_count == 0 || in_array($lowongan->status, ['draft', 'rejected']))
                                    <form action="{{ route('lowongan.destroy', $lowongan->id) }}" method="POST"
                                        onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus lowongan ini? Data tidak dapat dikembalikan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="block w-full text-center bg-white border border-red-200 text-red-600 hover:bg-red-50 font-bold py-2 px-4 rounded-lg transition shadow-sm flex items-center justify-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                            Hapus Lowongan
                                        </button>
                                    </form>
                                @else
                                    <div
                                        class="mt-2 p-3 bg-gray-100 text-gray-500 text-xs rounded border border-gray-200 text-center">
                                        🔒 Tidak dapat dihapus karena sudah ada pelamar.
                                    </div>
                                @endif

                                @if ($lowongan->status === 'draft')
                                    <div
                                        class="mt-4 flex items-start p-3 bg-blue-50 border border-blue-100 rounded-lg text-xs text-blue-700">
                                        <svg class="w-4 h-4 mr-2 flex-shrink-0 mt-0.5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span>Status <b>Draft</b>. Silakan hubungi Admin Eselon 2 untuk proses
                                            verifikasi.</span>
                                    </div>
                                @endif

                                {{-- SCENARIO 3: ADMIN ESELON 2 --}}
                            @elseif($role === 'admin_eselon2')
                                @if ($lowongan->status === 'draft')
                                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                                        <h4 class="font-bold text-amber-900 mb-3 text-xs uppercase tracking-wide">
                                            Tindakan Verifikasi</h4>

                                        <form action="{{ route('lowongan.verify', $lowongan->id) }}" method="POST"
                                            class="mb-3">
                                            @csrf @method('PATCH')
                                            <textarea name="catatan"
                                                class="w-full text-xs border-amber-300 bg-white rounded shadow-sm mb-2 focus:ring-amber-500 focus:border-amber-500"
                                                rows="2" placeholder="Catatan (Opsional)..."></textarea>
                                            <button type="submit"
                                                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded shadow-sm text-xs transition">
                                                ✅ Verifikasi (Lanjut Approval)
                                            </button>
                                        </form>

                                        <form action="{{ route('lowongan.reject', $lowongan->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="catatan"
                                                value="Ditolak pada tahap verifikasi.">
                                            <button type="submit"
                                                class="w-full bg-white border border-red-300 text-red-600 hover:bg-red-50 font-bold py-2 px-4 rounded shadow-sm text-xs transition"
                                                onclick="return confirm('Tolak lowongan ini?')">
                                                ❌ Tolak / Revisi
                                            </button>
                                        </form>
                                    </div>
                                @elseif($lowongan->status === 'verified')
                                    <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4">
                                        <h4 class="font-bold text-emerald-900 mb-3 text-xs uppercase tracking-wide">
                                            Tindakan Approval</h4>

                                        <form action="{{ route('lowongan.approve', $lowongan->id) }}" method="POST"
                                            class="mb-3">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded shadow-sm text-xs transition transform hover:-translate-y-0.5">
                                                🚀 Setujui & Publish
                                            </button>
                                        </form>

                                        <form action="{{ route('lowongan.rejectApproval', $lowongan->id) }}"
                                            method="POST">
                                            @csrf @method('PATCH')
                                            <textarea name="catatan"
                                                class="w-full text-xs border-red-300 bg-white rounded shadow-sm mb-2 focus:ring-red-500 focus:border-red-500"
                                                rows="2" placeholder="Alasan penolakan..." required></textarea>
                                            <button type="submit"
                                                class="w-full bg-white border border-red-300 text-red-600 hover:bg-red-50 font-bold py-2 px-4 rounded shadow-sm text-xs transition">
                                                ❌ Tolak / Batalkan
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-100 text-center">
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest">Diposting</p>
                            <p class="text-xs font-medium text-gray-500">
                                {{ $lowongan->created_at->format('d F Y, H:i') }}</p>
                            <p class="text-[10px] text-gray-400 mt-1">Oleh:
                                {{ $lowongan->createdBy->name ?? 'Admin' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
