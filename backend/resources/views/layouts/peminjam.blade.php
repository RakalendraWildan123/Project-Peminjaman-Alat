<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Peminjam - AlatKu')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900">

    <div class="flex h-screen overflow-hidden">

        <!-- OVERLAY MOBILE -->
        <div id="sidebar-overlay" onclick="toggleSidebar()"
             class="fixed inset-0 bg-slate-950/50 z-40 hidden md:hidden transition-opacity duration-200">
        </div>

        <!-- SIDEBAR PEMINJAM -->
        <aside id="sidebar-peminjam"
               class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-slate-900 text-white flex flex-col justify-between -translate-x-full md:translate-x-0 transition-transform duration-200 ease-in-out border-r border-slate-800 shrink-0">

            <!-- BAGIAN ATAS: LOGO & USER PROFILE -->
            <div class="flex flex-col min-h-0 flex-1">
                <!-- Brand Header -->
                <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800 shrink-0">
                    <a href="{{ route('peminjam.dashboard') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-orange-600 flex items-center justify-center text-white shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="text-base font-bold tracking-tight text-white block leading-tight">AlatKu</span>
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-orange-300">
                                Portal Peminjam
                            </span>
                        </div>
                    </a>
                    <!-- Tombol Tutup Sidebar di Mobile -->
                    <button type="button" onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white p-1.5 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Kartu Pengguna di Sidebar -->
                <div class="mx-4 mt-4 p-3 bg-slate-800/70 border border-slate-700/70 rounded-lg flex items-center gap-3 shrink-0">
                    @if(auth()->user()->foto)
                        <img src="{{ asset(auth()->user()->foto) }}" alt="Foto Profil"
                             class="w-9 h-9 rounded-lg object-cover border border-slate-600 shrink-0">
                    @else
                        <div class="w-9 h-9 rounded-lg bg-orange-600 flex items-center justify-center text-white text-sm font-bold shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="overflow-hidden flex-1">
                        <div class="text-white font-semibold text-xs truncate leading-tight">{{ auth()->user()->name }}</div>
                        <div class="flex items-center gap-1.5 mt-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span class="text-[11px] text-slate-400 font-medium">Peminjam Aktif</span>
                        </div>
                    </div>
                </div>

                <!-- MENU NAVIGASI -->
                @php
                    $activeLoansCount = \App\Models\Peminjaman::where('user_id', auth()->id())->where('status', 'dipinjam')->count();
                    $activeClass = 'bg-orange-600 text-white font-semibold';
                    $inactiveClass = 'text-slate-300 hover:bg-slate-800 hover:text-white font-medium';
                @endphp
                <nav class="p-4 space-y-1 overflow-y-auto flex-1">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 px-3 pb-1 pt-1">
                        Menu Utama
                    </div>

                    <!-- 1. Dashboard -->
                    <a href="{{ route('peminjam.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs('peminjam.dashboard') ? $activeClass : $inactiveClass }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('peminjam.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- 2. Katalog Alat -->
                    <a href="{{ route('peminjam.katalog') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs('peminjam.katalog*') || request()->routeIs('peminjam.alat.show*') ? $activeClass : $inactiveClass }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('peminjam.katalog*') || request()->routeIs('peminjam.alat.show*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span>Katalog Alat</span>
                    </a>

                    <!-- 3. Pesanan Saya -->
                    <a href="{{ route('peminjam.riwayat') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs('peminjam.riwayat*') ? $activeClass : $inactiveClass }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('peminjam.riwayat*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            <span>Pesanan Saya</span>
                        </div>
                        @if($activeLoansCount > 0)
                            <span class="bg-amber-500 text-slate-950 text-[11px] font-bold px-2 py-0.5 rounded-md tabular-nums">
                                {{ $activeLoansCount }} aktif
                            </span>
                        @endif
                    </a>

                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 px-3 pb-1 pt-3">
                        Pengaturan
                    </div>

                    <!-- 4. Profil Saya -->
                    <a href="{{ route('profil.edit') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs('profil*') ? $activeClass : $inactiveClass }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('profil*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span>Profil Saya</span>
                    </a>
                </nav>
            </div>

            <!-- BAGIAN BAWAH: INFO SINGKAT -->
            <div class="p-4 border-t border-slate-800 shrink-0">
                <div class="p-3 bg-slate-800/60 border border-slate-700/70 rounded-lg text-[11px] text-slate-400">
                    <div class="font-semibold text-slate-200 mb-0.5">
                        Tips Peminjaman
                    </div>
                    <p class="leading-relaxed">
                        Kembalikan alat tepat waktu untuk menjaga status akun tetap baik dan bebas denda.
                    </p>
                </div>
            </div>
        </aside>

        <!-- CONTAINER KONTEN UTAMA -->
        <div class="flex-1 flex flex-col overflow-y-auto min-w-0">

            <!-- NAVBAR ATAS -->
            <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 z-10 sticky top-0 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Tombol Hamburger Mobile -->
                    <button type="button" onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight truncate">
                            @yield('header-title', 'Portal Peminjam')
                        </h1>
                        <p class="text-[11px] text-slate-500 hidden sm:block truncate">
                            Sistem Peminjaman & Pengembalian Alat
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    @if(!request()->routeIs('peminjam.katalog*'))
                        <a href="{{ route('peminjam.katalog') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span>Cari Alat</span>
                        </a>
                    @endif

                    <!-- User Pill -->
                    <a href="{{ route('profil.edit') }}" title="Profil Saya & Pengaturan Sesi" class="flex items-center gap-2 py-1.5 px-2.5 bg-white hover:bg-slate-50 rounded-lg transition-colors text-xs font-semibold text-slate-700 border border-slate-200 hover:border-slate-300">
                        @if(auth()->user()->foto)
                            <img src="{{ asset(auth()->user()->foto) }}" alt="Foto" class="w-6 h-6 rounded-md object-cover">
                        @else
                            <div class="w-6 h-6 rounded-md bg-orange-600 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="max-w-[120px] truncate hidden md:inline">{{ auth()->user()->name }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </header>

            <!-- KONTEN UTAMA HALAMAN -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-lg text-sm flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-5 bg-red-50 border border-red-200 text-red-900 px-4 py-3 rounded-lg text-sm flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

        </div>

    </div>

    <!-- Toggle Script Mobile Sidebar -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar-peminjam');
            const overlay = document.getElementById('sidebar-overlay');
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }
    </script>

    @include('layouts.sweetalert')
</body>
</html>
