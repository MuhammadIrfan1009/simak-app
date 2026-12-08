<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMAK - Sistem Informasi Manajemen Akademik')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] font-sans antialiased text-slate-800">
    @php
        $user = auth()->user();
        $activeTa = \App\Models\TahunAkademik::active();
    @endphp

    <div class="flex flex-col md:flex-row min-h-screen">

        <!-- Sticky Mobile Top Navbar -->
        <header class="sticky top-0 z-30 flex items-center justify-between bg-slate-950/95 backdrop-blur-md text-white px-4 py-3 md:hidden border-b border-slate-800/80 shadow-md">
            <div class="flex items-center gap-3 min-w-0">
                <button id="hamburger-menu" type="button" class="p-2 -ml-1 text-slate-300 hover:text-white hover:bg-slate-800 rounded-xl transition cursor-pointer" aria-label="Buka Menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="bg-indigo-600 p-1.5 rounded-lg text-white shrink-0 shadow-sm shadow-indigo-600/30">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h1 class="font-bold text-sm leading-none tracking-wide text-white truncate">SIMAK</h1>
                        <p class="text-[10px] text-slate-400 font-medium truncate mt-0.5">{{ $activeTa?->nama ?? 'Portal Akademik' }}</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-2 py-1 rounded-xl bg-white/5 border border-white/10 shrink-0">
                <div class="h-7 w-7 rounded-lg bg-indigo-500/20 text-indigo-300 flex items-center justify-center text-xs font-bold font-mono">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <span class="text-[10px] font-bold uppercase text-indigo-300">{{ $user->role }}</span>
            </a>
        </header>

        <!-- Sidebar Navigation -->
        <nav id="sidebar" class="sidebar w-64 text-white flex flex-col justify-between h-screen sticky top-0 shrink-0 shadow-2xl">
            <div class="flex flex-col min-h-0 flex-1">
                <!-- Logo -->
                <div class="p-5 border-b border-white/5 flex items-center justify-between shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="bg-indigo-600 p-2 rounded-xl text-white shadow-lg shadow-indigo-600/30">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-extrabold tracking-wider text-white">SIMAK</h1>
                            <p class="text-slate-400 text-[10px] uppercase font-bold tracking-wider">Sistem Akademik</p>
                        </div>
                    </a>
                    <button id="close-sidebar" type="button" class="p-2 text-slate-400 hover:text-white md:hidden hover:bg-slate-800 rounded-xl transition cursor-pointer" aria-label="Tutup Menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Menu Items -->
                <div class="p-3.5 overflow-y-auto flex-1 space-y-5">
                    <div>
                        <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">Utama</p>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                                    </svg>
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('pengumuman.index') }}" class="sidebar-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                    </svg>
                                    Pengumuman
                                </a>
                            </li>
                        </ul>
                    </div>

                    @if ($user->isAdmin())
                        <div>
                            <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">Master Data</p>
                            <ul class="space-y-1">
                                <li>
                                    <a href="{{ route('tahun-akademik.index') }}" class="sidebar-link {{ request()->routeIs('tahun-akademik.*') ? 'active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        Tahun Akademik
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('dosen.index') }}" class="sidebar-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        Data Dosen
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('mahasiswa.index') }}" class="sidebar-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        Data Mahasiswa
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('mata-kuliah.index') }}" class="sidebar-link {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        Mata Kuliah
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @elseif ($user->isDosen())
                        <div>
                            <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">Pengajaran</p>
                            <ul class="space-y-1">
                                <li>
                                    <a href="{{ route('mahasiswa.index') }}" class="sidebar-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        Mahasiswa
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('mata-kuliah.index') }}" class="sidebar-link {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        Mata Kuliah
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endif

                    <div>
                        <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">Perkuliahan</p>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('krs.index') }}" class="sidebar-link {{ request()->routeIs('krs.*') ? 'active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                    {{ $user->isMahasiswa() ? 'KRS Online' : 'Persetujuan KRS' }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('jadwal.index') }}" class="sidebar-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Jadwal Kuliah
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('presensi.index') }}" class="sidebar-link {{ request()->routeIs('presensi.*') ? 'active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $user->isMahasiswa() ? 'Presensi Saya' : 'Presensi Kelas' }}
                                </a>
                            </li>
                            @if ($user->isAdmin() || $user->isDosen())
                                <li>
                                    <a href="{{ route('nilai.index') }}" class="sidebar-link {{ request()->routeIs('nilai.index', 'nilai.create', 'nilai.edit', 'nilai.show') ? 'active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        {{ $user->isDosen() ? 'Input Nilai' : 'Daftar Nilai' }}
                                    </a>
                                </li>
                            @endif
                            @if ($user->isDosen())
                                <li>
                                    <a href="{{ route('nilai.batch') }}" class="sidebar-link {{ request()->routeIs('nilai.batch') ? 'active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        Nilai Per Kelas
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('nilai.rekap') }}" class="sidebar-link {{ request()->routeIs('nilai.rekap') ? 'active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 2v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    {{ $user->isMahasiswa() ? 'KHS & Transkrip' : 'Rekap KHS' }}
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">Akun</p>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Profil & Keamanan
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- User Profile Footer in Sidebar -->
            <div class="p-3.5 border-t border-white/5 bg-slate-950/50 shrink-0">
                <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-white/5 border border-white/10">
                    <a href="{{ route('profile.edit') }}" class="overflow-hidden flex items-center gap-2.5 min-w-0 flex-1">
                        <div class="h-9 w-9 rounded-lg bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 flex items-center justify-center font-bold font-mono text-xs shrink-0">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div class="overflow-hidden min-w-0">
                            <p class="font-semibold text-white text-xs truncate">{{ $user->name }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-indigo-400/15 text-indigo-300 uppercase tracking-wide mt-0.5">
                                {{ $user->role }}
                            </span>
                        </div>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition-all cursor-pointer" title="Keluar">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Overlay backdrop on mobile -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-40 hidden md:hidden"></div>

        <!-- Main Content Area -->
        <div class="flex-1 min-w-0 flex flex-col bg-[#F8FAFC]">
            <!-- Desktop Top Bar -->
            <div class="hidden md:flex items-center justify-between px-8 py-3.5 bg-white/80 backdrop-blur-md border-b border-slate-200/70 sticky top-0 z-20">
                <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                    @if ($activeTa)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                            TA {{ $activeTa->nama }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full {{ $activeTa->krs_dibuka ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-slate-100 text-slate-600' }}">
                            KRS {{ $activeTa->krs_dibuka ? 'Dibuka' : 'Ditutup' }}
                        </span>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('pengumuman.index') }}" class="text-xs font-semibold text-slate-600 hover:text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition">
                        Pengumuman
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 transition">
                        <span class="h-6 w-6 rounded-md bg-indigo-600 text-white flex items-center justify-center text-[10px] font-bold">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </span>
                        <span class="text-xs font-semibold text-slate-700">{{ $user->name }}</span>
                    </a>
                </div>
            </div>

            <main class="flex-1 pb-24 md:pb-12">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </main>
        </div>

        <!-- Mobile Bottom Navigation Bar -->
        <nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-md border-t border-slate-200/80 shadow-[0_-4px_20px_rgba(15,23,42,0.06)]">
            <div class="grid grid-cols-5 h-16 max-w-md mx-auto">
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-slate-500' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Beranda</span>
                </a>

                <a href="{{ route('krs.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold {{ request()->routeIs('krs.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>KRS</span>
                </a>

                <a href="{{ route('jadwal.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold {{ request()->routeIs('jadwal.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Jadwal</span>
                </a>

                @if ($user->isDosen())
                    <a href="{{ route('nilai.batch') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold {{ request()->routeIs('nilai.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Nilai</span>
                    </a>
                @else
                    <a href="{{ route('nilai.rekap') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold {{ request()->routeIs('nilai.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 2v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>KHS</span>
                    </a>
                @endif

                <button type="button" id="bottom-more-menu" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold text-slate-500 cursor-pointer">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </nav>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.getElementById('hamburger-menu');
            const bottomMore = document.getElementById('bottom-more-menu');
            const closeBtn = document.getElementById('close-sidebar');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            function openMenu() {
                sidebar.classList.add('open');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden', 'md:overflow-auto');
            }

            function closeMenu() {
                sidebar.classList.remove('open');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden', 'md:overflow-auto');
            }

            if (hamburger) hamburger.addEventListener('click', openMenu);
            if (bottomMore) bottomMore.addEventListener('click', openMenu);
            if (closeBtn) closeBtn.addEventListener('click', closeMenu);
            if (overlay) overlay.addEventListener('click', closeMenu);
        });
    </script>

    @stack('scripts')
</body>
</html>
