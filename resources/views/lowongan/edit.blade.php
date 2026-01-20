<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">

                <div class="mb-6 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Edit Data Lowongan</h3>
                    <a href="{{ route('lowongan.show', $lowongan->id) }}"
                        class="text-sm text-gray-500 hover:text-indigo-600">Batal</a>
                </div>

                <form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <x-label for="posisi" value="Posisi / Judul Lowongan" />
                            <x-input id="posisi" class="block mt-1 w-full" type="text" name="posisi"
                                :value="old('posisi', $lowongan->judul)" required />
                            <x-input-error for="posisi" class="mt-2" />
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <x-label for="kuota" value="Kuota Peserta" />
                            <x-input id="kuota" class="block mt-1 w-full" type="number" name="kuota"
                                :value="old('kuota', $lowongan->kuota)" required min="1" />
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <x-label for="status" value="Status" />
                            <select id="status" name="status"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                                <option value="draft" {{ $lowongan->status == 'draft' ? 'selected' : '' }}>Draft
                                </option>
                                <option value="published" {{ $lowongan->status == 'published' ? 'selected' : '' }}>
                                    Published</option>
                                <option value="closed" {{ $lowongan->status == 'closed' ? 'selected' : '' }}>Closed
                                </option>
                            </select>
                        </div>

                        <div>
                            <x-label for="tanggal_mulai" value="Tanggal Mulai" />
                            <x-input id="tanggal_mulai" class="block mt-1 w-full" type="date" name="tanggal_mulai"
                                :value="\Carbon\Carbon::parse($lowongan->tanggal_mulai)->format('Y-m-d')" required />
                        </div>
                        <div>
                            <x-label for="tanggal_selesai" value="Tanggal Selesai" />
                            <x-input id="tanggal_selesai" class="block mt-1 w-full" type="date"
                                name="tanggal_selesai" :value="\Carbon\Carbon::parse($lowongan->tanggal_selesai)->format('Y-m-d')" required />
                        </div>

                        <div class="col-span-2">
                            <x-label for="deskripsi" value="Deskripsi Pekerjaan" />
                            <textarea id="deskripsi" name="deskripsi" rows="4"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                                required>{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                        </div>

                        <div class="col-span-2">
                            <x-label for="persyaratan" value="Kualifikasi / Persyaratan" />
                            <textarea id="persyaratan" name="persyaratan" rows="4"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                                required>{{ old('persyaratan', $lowongan->kualifikasi) }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <x-button class="ml-4">
                            {{ __('Update Lowongan') }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
