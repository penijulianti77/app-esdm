<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SIM2 - {{ config('app.name', 'Internship Management System') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar .brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .navbar .user-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .navbar .role-badge {
            background: rgba(255,255,255,0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .navbar .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .navbar .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .container-main {
            display: flex;
            min-height: calc(100vh - 60px);
        }

        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 2rem 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar .menu-item {
            display: block;
            padding: 1rem 1.5rem;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar .menu-item:hover {
            background: rgba(255,255,255,0.1);
            border-left-color: #667eea;
        }

        .sidebar .menu-item.active {
            background: rgba(102,126,234,0.2);
            border-left-color: #667eea;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            background: #f5f5f5;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: #7f8c8d;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .card h2 {
            color: #2c3e50;
            margin-bottom: 1rem;
            border-bottom: 2px solid #667eea;
            padding-bottom: 0.5rem;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 1rem;
        }

        .btn:hover {
            background: #5568d3;
        }

        .btn-secondary {
            background: #95a5a6;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        @media (max-width: 768px) {
            .container-main {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                display: flex;
                padding: 0;
            }

            .sidebar .menu-item {
                flex: 1;
                border-left: none;
                border-bottom: 3px solid transparent;
                padding: 1rem;
                text-align: center;
            }

            .sidebar .menu-item:hover,
            .sidebar .menu-item.active {
                border-bottom-color: #667eea;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="brand">📊 SIM2</div>
        <div class="user-info">
            @php
                $userRole = auth()->user()->pegawai?->role ?? (auth()->user()->mahasiswa ? 'mahasiswa' : 'user');
            @endphp
            <span class="role-badge">{{ ucfirst(str_replace('_', ' ', $userRole)) }}</span>
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container-main">
        <aside class="sidebar">
            <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>
            
            @php
                $userRole = auth()->user()->pegawai?->role ?? null;
                $isMahasiswa = auth()->user()->mahasiswa ? true : false;
            @endphp

            @if($userRole === 'admin_eselon1' || $userRole === 'admin_eselon2' || $userRole === 'admin_eselon3')
                <a href="{{ route('lowongan.index') }}" class="menu-item {{ request()->routeIs('lowongan.*') ? 'active' : '' }}">
                    💼 Lowongan
                </a>
                <a href="{{ route('pendaftaran.index') }}" class="menu-item {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
                    📝 Pendaftaran
                </a>
                <a href="{{ route('peserta-aktif.index') }}" class="menu-item {{ request()->routeIs('peserta-aktif.*') ? 'active' : '' }}">
                    👥 Peserta Aktif
                </a>
                <a href="{{ route('evaluasi.index') }}" class="menu-item {{ request()->routeIs('evaluasi.*') ? 'active' : '' }}">
                    ⭐ Evaluasi
                </a>
                <a href="{{ route('mahasiswa.index') }}" class="menu-item {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                    🎓 Mahasiswa
                </a>
                <a href="{{ route('reports.index') }}" class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    📊 Laporan
                </a>
            @elseif($userRole === 'pembimbing')
                <a href="{{ route('lowongan.index') }}" class="menu-item {{ request()->routeIs('lowongan.*') ? 'active' : '' }}">
                    💼 Lowongan
                </a>
                <a href="{{ route('peserta-aktif.index') }}" class="menu-item {{ request()->routeIs('peserta-aktif.*') ? 'active' : '' }}">
                    👥 Peserta Aktif
                </a>
                <a href="{{ route('evaluasi.index') }}" class="menu-item {{ request()->routeIs('evaluasi.*') ? 'active' : '' }}">
                    ⭐ Evaluasi
                </a>
            @elseif($isMahasiswa)
                <a href="{{ route('lowongan.index') }}" class="menu-item {{ request()->routeIs('lowongan.*') ? 'active' : '' }}">
                    💼 Lowongan
                </a>
                <a href="{{ route('pendaftaran.index') }}" class="menu-item {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
                    📝 Aplikasi Saya
                </a>
                <a href="{{ route('peserta-aktif.index') }}" class="menu-item {{ request()->routeIs('peserta-aktif.*') ? 'active' : '' }}">
                    📊 Progress
                </a>
            @endif
        </aside>

        <main class="main-content">
            @if($errors->any())
                <div class="alert alert-error">
                    <strong>⚠️ Terjadi Kesalahan:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">
                    ℹ️ {{ session('info') }}
                </div>
            @endif

            @yield('content')
            {{ $slot ?? '' }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
