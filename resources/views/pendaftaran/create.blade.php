<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lamar Lowongan Magang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <div class="mb-6">
                    {{-- Pastikan lowongan->id ada --}}
                    <a href="{{ route('lowongan.show', $lowongan->id) }}"
                        class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-900 font-medium transition duration-150 ease-in-out">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Batal & Kembali ke Detail Lowongan
                    </a>
                </div>

                <div class="bg-indigo-50 border-l-4 border-indigo-400 p-4 mb-6">
                    <p class="text-sm text-indigo-700">
                        Anda sedang melamar untuk posisi: <span
                            class="font-bold">{{ $lowongan->judul ?? $lowongan->posisi }}</span>
                    </p>
                </div>

                <form action="{{ route('pendaftaran.store', $lowongan->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 gap-6">

                        <div>
                            <x-label for="surat_motivasi" value="{{ __('Surat Motivasi (Cover Letter)') }}" />
                            <textarea id="surat_motivasi" name="surat_motivasi" rows="6"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                                placeholder="Jelaskan mengapa Anda kandidat yang tepat..." required>{{ old('surat_motivasi') }}</textarea>
                            <x-input-error for="surat_motivasi" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="pengalaman" value="{{ __('Pengalaman / Keahlian (Opsional)') }}" />
                            <textarea id="pengalaman" name="pengalaman" rows="4"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                                placeholder="Sebutkan skill teknis atau pengalaman organisasi...">{{ old('pengalaman') }}</textarea>
                            <x-input-error for="pengalaman" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="dokumen" value="{{ __('Upload CV / Portofolio (PDF/DOC, Max 5MB)') }}" />
                            <input type="file" id="dokumen" name="dokumen" accept=".pdf,.doc,.docx"
                                class="mt-1 block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-indigo-50 file:text-indigo-700
                                hover:file:bg-indigo-100
                            " />
                            <x-input-error for="dokumen" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-button class="ml-4">
                                {{ __('📤 Kirim Lamaran') }}
                            </x-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
