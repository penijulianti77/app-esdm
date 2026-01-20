<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Lowongan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">

                <div class="mb-6 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Formulir Lowongan Magang</h3>
                    <a href="{{ route('lowongan.index') }}" class="text-sm text-gray-500 hover:text-indigo-600">Batal</a>
                </div>

                <form action="{{ route('lowongan.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <x-label for="posisi" value="Posisi / Judul Lowongan" />
                            <x-input id="posisi" class="block mt-1 w-full" type="text" name="posisi"
                                :value="old('posisi')" required autofocus placeholder="Contoh: Web Developer Intern" />
                            <x-input-error for="posisi" class="mt-2" />
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <x-label for="eselon3_id" value="Unit Kerja / Bidang" />
                            <select id="eselon3_id" name="eselon3_id"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                                @foreach ($eselon3s as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <x-label for="kuota" value="Kuota Peserta" />
                            <x-input id="kuota" class="block mt-1 w-full" type="number" name="kuota"
                                :value="old('kuota')" required min="1" />
                        </div>

                        <div>
                            <x-label for="tanggal_mulai" value="Tanggal Mulai" />
                            <x-input id="tanggal_mulai" class="block mt-1 w-full" type="date" name="tanggal_mulai"
                                required />
                        </div>
                        <div>
                            <x-label for="tanggal_selesai" value="Tanggal Selesai" />
                            <x-input id="tanggal_selesai" class="block mt-1 w-full" type="date"
                                name="tanggal_selesai" required />
                        </div>

                        <div class="col-span-2">
                            <x-label for="status" value="Status Awal" />
                            <select id="status" name="status"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full bg-gray-50">
                                <option value="draft">Draft (Disarankan - Perlu Verifikasi)</option>
                                <option value="published">Published (Langsung Tayang - Hanya untuk Tes)</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Pilih 'Draft' agar bisa diverifikasi dulu oleh
                                Anda/Atasan.</p>
                        </div>

                        <div class="col-span-2">
                            <x-label for="deskripsi" value="Deskripsi Pekerjaan" />
                            <textarea id="deskripsi" name="deskripsi" rows="4"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                                required>{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="col-span-2">
                            <x-label for="persyaratan" value="Kualifikasi / Persyaratan" />
                            <textarea id="persyaratan" name="persyaratan" rows="4"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                                required>{{ old('persyaratan') }}</textarea>
                        </div>
                    </div>
                    <div class="col-span-2">
                        <x-label for="persyaratan" value="Kualifikasi / Persyaratan" />
                        <textarea id="persyaratan" name="persyaratan" rows="4"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                            required>{{ old('persyaratan') }}</textarea>
                    </div>

                    <div class="col-span-2">
                        <x-label for="tunjangan" value="Tunjangan / Benefit (Opsional)" />
                        <textarea id="tunjangan" name="tunjangan" rows="3"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                            placeholder="Contoh: Uang saku, Sertifikat, Makan siang">{{ old('tunjangan') }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada.</p>
                    </div>
            </div>
            <div class="flex items-center justify-end mt-8">
                <div class="flex items-center justify-end mt-8">
                    <x-button class="ml-4">
                        {{ __('Simpan Lowongan') }}
                    </x-button>
                </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
