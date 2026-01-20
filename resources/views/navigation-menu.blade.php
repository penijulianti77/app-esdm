<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">

    {{-- LOGIC PENENTUAN ROLE --}}
    @php
        $user = Auth::user();
        $isMahasiswa = $user->mahasiswa ? true : false;
        $isPegawai = $user->pegawai ? true : false;
        $role = $user->pegawai->role ?? null;

        // Helper untuk cek role admin tertentu
        $isAdmin = $isPegawai && in_array($role, ['admin_eselon1', 'admin_eselon2', 'admin_eselon3']);
        $isPembimbing = $isPegawai && $role === 'pembimbing';
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-mark class="block h-9 w-auto" />
                    </a>
                    <div class="ml-3 hidden lg:block">
                        <span class="block font-bold text-gray-800 leading-tight">SIM2 ESDM</span>
                        <span class="block text-xs text-gray-500">Sistem Informasi Magang</span>
                    </div>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">

                    {{-- 1. DASHBOARD (SEMUA USER) --}}
                    <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    {{-- 2. MODUL LOWONGAN --}}
                    @if ($isAdmin)
                        <x-nav-link href="{{ route('lowongan.index') }}" :active="request()->routeIs('lowongan.*')">
                            {{ __('Kelola Lowongan') }}
                        </x-nav-link>
                    @elseif($isMahasiswa)
                        <x-nav-link href="{{ route('lowongan.index') }}" :active="request()->routeIs('lowongan.*')">
                            {{ __('Cari Lowongan') }}
                        </x-nav-link>
                    @endif

                    {{-- 3. MODUL PENDAFTARAN --}}
                    @if ($isAdmin)
                        <x-nav-link href="{{ route('pendaftaran.index') }}" :active="request()->routeIs('pendaftaran.*')">
                            {{ __('Seleksi Pelamar') }}
                        </x-nav-link>
                    @elseif($isMahasiswa)
                        <x-nav-link href="{{ route('pendaftaran.my-applications') }}" :active="request()->routeIs('pendaftaran.*')">
                            {{ __('Riwayat Lamaran') }}
                        </x-nav-link>
                    @endif

                    {{-- 4. MODUL PESERTA & EVALUASI (ADMIN & PEMBIMBING) --}}
                    @if ($isPegawai)
                        <x-nav-link href="{{ route('peserta-aktif.index') }}" :active="request()->routeIs('peserta-aktif.*')">
                            {{ __('Peserta Aktif') }}
                        </x-nav-link>

                        <x-nav-link href="{{ route('evaluasi.index') }}" :active="request()->routeIs('evaluasi.*')">
                            {{ __('Evaluasi & Nilai') }}
                        </x-nav-link>
                    @endif

                    {{-- 5. MODUL LAPORAN (HANYA ADMIN PUSAT) --}}
                    @if ($role === 'admin_eselon1' || $role === 'admin_eselon2')
                        <x-nav-link href="{{ route('reports.index') }}" :active="request()->routeIs('reports.*')">
                            {{ __('Laporan') }}
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6">
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="ml-3 relative">
                        <x-dropdown align="right" width="60">
                            <x-slot name="trigger">
                                <span class="inline-flex rounded-md">
                                    <button type="button"
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                        {{ Auth::user()->currentTeam->name }}
                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    </button>
                                </span>
                            </x-slot>
                            <x-slot name="content">
                                <div class="w-60">
                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        {{ __('Manage Team') }}
                                    </div>
                                    <x-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}">
                                        {{ __('Team Settings') }}
                                    </x-dropdown-link>
                                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                        <x-dropdown-link href="{{ route('teams.create') }}">
                                            {{ __('Create New Team') }}
                                        </x-dropdown-link>
                                    @endcan
                                    @if (Auth::user()->allTeams()->count() > 1)
                                        <div class="border-t border-gray-200"></div>
                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            {{ __('Switch Teams') }}
                                        </div>
                                        @foreach (Auth::user()->allTeams() as $team)
                                            <x-switchable-team :team="$team" />
                                        @endforeach
                                    @endif
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @endif

                <div class="ml-3 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button
                                    class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                    <img class="h-8 w-8 rounded-full object-cover"
                                        src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button"
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                        <div class="flex flex-col text-right mr-2">
                                            <span class="font-bold">{{ Auth::user()->name }}</span>
                                            <span class="text-xs text-indigo-600">
                                                @if ($isMahasiswa)
                                                    Mahasiswa
                                                @elseif($role)
                                                    {{ ucfirst(str_replace('_', ' ', $role)) }}
                                                @else
                                                    User
                                                @endif
                                            </span>
                                        </div>
                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Pengaturan Akun') }}
                            </div>

                            @if ($isMahasiswa)
                                <x-dropdown-link href="{{ route('mahasiswa.show') }}">
                                    {{ __('Profil Saya') }}
                                </x-dropdown-link>
                            @else
                                <x-dropdown-link href="{{ route('profile.show') }}">
                                    {{ __('Profil Akun') }}
                                </x-dropdown-link>
                            @endif

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-dropdown-link>
                            @endif

                            <div class="border-t border-gray-200"></div>

                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();"
                                    class="text-red-600">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden bg-gray-50 border-t border-gray-200">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- MOBILE: LOWONGAN --}}
            @if ($isAdmin)
                <x-responsive-nav-link href="{{ route('lowongan.index') }}" :active="request()->routeIs('lowongan.*')">
                    {{ __('Kelola Lowongan') }}
                </x-responsive-nav-link>
            @elseif($isMahasiswa)
                <x-responsive-nav-link href="{{ route('lowongan.index') }}" :active="request()->routeIs('lowongan.*')">
                    {{ __('Cari Lowongan') }}
                </x-responsive-nav-link>
            @endif

            {{-- MOBILE: PENDAFTARAN --}}
            @if ($isAdmin)
                <x-responsive-nav-link href="{{ route('pendaftaran.index') }}" :active="request()->routeIs('pendaftaran.*')">
                    {{ __('Seleksi Pelamar') }}
                </x-responsive-nav-link>
            @elseif($isMahasiswa)
                <x-responsive-nav-link href="{{ route('pendaftaran.my-applications') }}" :active="request()->routeIs('pendaftaran.*')">
                    {{ __('Riwayat Lamaran') }}
                </x-responsive-nav-link>
            @endif

            {{-- MOBILE: PESERTA & EVALUASI --}}
            @if ($isPegawai)
                <x-responsive-nav-link href="{{ route('peserta-aktif.index') }}" :active="request()->routeIs('peserta-aktif.*')">
                    {{ __('Peserta Aktif') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link href="{{ route('evaluasi.index') }}" :active="request()->routeIs('evaluasi.*')">
                    {{ __('Evaluasi & Nilai') }}
                </x-responsive-nav-link>
            @endif

            {{-- MOBILE: LAPORAN --}}
            @if ($role === 'admin_eselon1' || $role === 'admin_eselon2')
                <x-responsive-nav-link href="{{ route('reports.index') }}" :active="request()->routeIs('reports.*')">
                    {{ __('Laporan') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="flex items-center px-4">
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                    <div class="shrink-0 mr-3">
                        <img class="h-10 w-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}"
                            alt="{{ Auth::user()->name }}" />
                    </div>
                @endif

                <div>
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                    <div class="text-xs text-indigo-600 font-bold mt-1">
                        @if ($isMahasiswa)
                            Mahasiswa
                        @elseif($role)
                            {{ ucfirst(str_replace('_', ' ', $role)) }}
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                @if ($isMahasiswa)
                    <x-responsive-nav-link href="{{ route('mahasiswa.show') }}" :active="request()->routeIs('mahasiswa.show')">
                        {{ __('Profil Saya') }}
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                        {{ __('Profil Akun') }}
                    </x-responsive-nav-link>
                @endif

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                    <x-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                        {{ __('API Tokens') }}
                    </x-responsive-nav-link>
                @endif

                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf
                    <x-responsive-nav-link href="{{ route('logout') }}" @click.prevent="$root.submit();"
                        class="text-red-600">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
