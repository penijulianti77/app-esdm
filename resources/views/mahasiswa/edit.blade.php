<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Profil Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('mahasiswa.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    {{-- KOLOM KIRI: INFO UTAMA & ACTION --}}
                    <div class="lg:col-span-1 space-y-6">

                        <div class="bg-white shadow-xl sm:rounded-lg p-6 text-center border-t-4 border-indigo-500">
                            <div class="mb-4 flex justify-center">
                                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                    <img class="h-32 w-32 rounded-full object-cover border-4 border-indigo-100 shadow-sm"
                                        src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                @else
                                    <div
                                        class="h-32 w-32 rounded-full bg-indigo-100 flex items-center justify-center text-4xl font-bold text-indigo-600 border-4 border-white shadow-sm">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">{{ Auth::user()->name }}</h3>
                            <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>

                            <div class="mt-6 text-left bg-blue-50 p-4 rounded-lg text-xs text-blue-700">
                                <p class="font-bold flex items-center mb-1">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Catatan:
                                </p>
                                Untuk mengubah Foto Profil, Password, atau Email, silakan kunjungi menu <a
                                    href="{{ route('profile.show') }}" class="underline hover:text-blue-900">Pengaturan
                                    Akun</a>.
                            </div>
                        </div>

                        <div class="bg-white shadow-lg sm:rounded-lg p-6 sticky top-20 z-10">
                            <button type="submit"
                                class="w-full flex justify-center items-center px-4 py-3 bg-indigo-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring focus:ring-indigo-300 disabled:opacity-25 transition shadow-lg transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4">
                                    </path>
                                </svg>
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('mahasiswa.show') }}"
                                class="mt-3 w-full flex justify-center items-center px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring focus:ring-gray-300 active:bg-gray-100 transition">
                                Batal
                            </a>
                        </div>
                    </div>

                    {{-- KOLOM KANAN: FORM DATA --}}
                    <div class="lg:col-span-2 space-y-8">

                        {{-- SECTION 1: DATA PRIBADI --}}
                        <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                            <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex items-center">
                                <div class="bg-indigo-100 p-2 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800">Data Pribadi</h3>
                            </div>
                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="col-span-2">
                                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                        Lengkap</label>
                                    <input type="text" name="nama" id="nama"
                                        value="{{ old('nama', $mahasiswa->nama) }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition"
                                        required>
                                    @error('nama')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Email (Tidak dapat
                                        diubah)</label>
                                    <input type="email" value="{{ $mahasiswa->email }}"
                                        class="w-full rounded-lg border-gray-200 bg-gray-100 text-gray-500 cursor-not-allowed"
                                        readonly>
                                </div>

                                <div>
                                    <label for="no_telp" class="block text-sm font-medium text-gray-700 mb-1">No.
                                        WhatsApp / Telepon</label>
                                    <input type="text" name="no_telp" id="no_telp"
                                        value="{{ old('no_telp', $mahasiswa->no_telp) }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition"
                                        placeholder="0812...">
                                    @error('no_telp')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label for="tanggal_lahir"
                                        class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                        value="{{ old('tanggal_lahir', optional($mahasiswa->tanggal_lahir)->format('Y-m-d')) }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition">
                                    @error('tanggal_lahir')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-span-2">
                                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat
                                        Domisili</label>
                                    <textarea name="alamat" id="alamat" rows="3"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition"
                                        placeholder="Alamat lengkap saat ini...">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                                    @error('alamat')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 2: DATA AKADEMIK --}}
                        <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                            <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex items-center">
                                <div class="bg-indigo-100 p-2 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800">Data Akademik</h3>
                            </div>
                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="col-span-2">
                                    <label for="institusi_asal"
                                        class="block text-sm font-medium text-gray-700 mb-1">Nama Universitas /
                                        Institusi</label>
                                    <input type="text" name="institusi_asal" id="institusi_asal"
                                        value="{{ old('institusi_asal', $mahasiswa->institusi_asal) }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition"
                                        placeholder="Contoh: Universitas Indonesia">
                                    @error('institusi_asal')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-1">Jurusan
                                        / Program Studi</label>
                                    <input type="text" name="jurusan" id="jurusan"
                                        value="{{ old('jurusan', $mahasiswa->jurusan) }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition"
                                        placeholder="Contoh: Teknik Informatika">
                                    @error('jurusan')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label for="nim" class="block text-sm font-medium text-gray-700 mb-1">NIM /
                                        NPM</label>
                                    <input type="text" name="nim" id="nim"
                                        value="{{ old('nim', $mahasiswa->nim) }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition">
                                    @error('nim')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label for="semester"
                                        class="block text-sm font-medium text-gray-700 mb-1">Semester Saat Ini</label>
                                    <input type="number" name="semester" id="semester"
                                        value="{{ old('semester', $mahasiswa->semester) }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition"
                                        placeholder="Ex: 6">
                                </div>
                                <div>
                                    <label for="ipk" class="block text-sm font-medium text-gray-700 mb-1">IPK
                                        Terakhir</label>
                                    <input type="number" step="0.01" name="ipk" id="ipk"
                                        value="{{ old('ipk', $mahasiswa->ipk) }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition"
                                        placeholder="Ex: 3.85">
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 3: UPLOAD DOKUMEN --}}
                        <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                            <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex items-center">
                                <div class="bg-indigo-100 p-2 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800">Dokumen Pendukung</h3>
                            </div>
                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div class="col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Curriculum Vitae
                                        (PDF)</label>
                                    <div class="flex items-center justify-center w-full">
                                        <label for="cv_path"
                                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-indigo-300 border-dashed rounded-lg cursor-pointer bg-indigo-50 hover:bg-indigo-100 transition">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <svg class="w-8 h-8 mb-2 text-indigo-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                                    </path>
                                                </svg>
                                                <p class="mb-1 text-sm text-gray-500"><span
                                                        class="font-semibold text-indigo-600">Klik untuk upload</span>
                                                    atau drag and drop</p>
                                                <p class="text-xs text-gray-400">PDF (Maks. 2MB)</p>
                                            </div>
                                            <input id="cv_path" name="cv_path" type="file" class="hidden"
                                                accept=".pdf" />
                                        </label>
                                    </div>
                                    @if ($mahasiswa->cv_path)
                                        <div class="mt-2 text-sm text-green-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            File CV sudah ada. Upload baru untuk mengganti.
                                        </div>
                                    @endif
                                    @error('cv_path')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Jika ada field transkrip_path di database, copy paste blok CV di atas dan ganti name="transkrip_path" --}}

                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
