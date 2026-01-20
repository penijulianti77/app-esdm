<x-guest-layout>
    <div class="flex min-h-screen bg-white">

        {{-- BAGIAN KIRI: BRANDING & IMAGE (Hidden di Mobile) --}}
        <div class="hidden lg:flex w-1/2 bg-slate-900 relative justify-center items-center overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-900 to-indigo-900 opacity-90 z-10"></div>
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80"
                alt="Team" class="absolute inset-0 h-full w-full object-cover">

            <div class="relative z-20 p-12 text-white">
                <h2 class="text-4xl font-extrabold mb-6 leading-tight">Mulai Perjalanan Karirmu <br>Bersama <span
                        class="text-indigo-400">ESDM</span>.</h2>
                <ul class="space-y-4 text-lg text-slate-300">
                    <li class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-green-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Pengalaman Kerja Nyata
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-green-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Bimbingan Mentor Ahli
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-green-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Sertifikat Resmi Kementerian
                    </li>
                </ul>
            </div>
        </div>

        {{-- BAGIAN KANAN: FORM REGISTER --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-24 bg-gray-50">
            <div class="w-full max-w-md space-y-6">

                {{-- Mobile Logo --}}
                <div class="lg:hidden text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">SIM2 ESDM</h2>
                </div>

                <div>
                    <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Buat Akun Baru 🚀</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Isi data diri Anda untuk membuat akun mahasiswa magang.
                    </p>
                </div>

                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <div class="mt-1">
                            <input id="name" name="name" type="text" autocomplete="name" required
                                class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="Contoh: Budi Santoso" value="{{ old('name') }}">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" autocomplete="email" required
                                class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="nama@universitas.ac.id" value="{{ old('email') }}">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="new-password" required
                                class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="Minimal 8 karakter">
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi
                            Password</label>
                        <div class="mt-1">
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                autocomplete="new-password" required
                                class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="Ulangi password">
                        </div>
                    </div>

                    @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                        <div class="flex items-start mt-4">
                            <div class="flex items-center h-5">
                                <input id="terms" name="terms" type="checkbox" required
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded cursor-pointer">
                            </div>
                            <div class="ml-2 text-sm">
                                <label for="terms" class="font-medium text-gray-700 cursor-pointer">
                                    Saya setuju dengan <a target="_blank" href="{{ route('terms.show') }}"
                                        class="underline text-indigo-600 hover:text-indigo-900">Syarat & Ketentuan</a>
                                    dan <a target="_blank" href="{{ route('policy.show') }}"
                                        class="underline text-indigo-600 hover:text-indigo-900">Kebijakan Privasi</a>.
                                </label>
                            </div>
                        </div>
                    @endif

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out transform hover:-translate-y-0.5">
                            Daftar Akun
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}"
                            class="font-bold text-indigo-600 hover:text-indigo-500 transition">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
