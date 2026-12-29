<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PetPals — Titip si Bulu di Rumah yang Hangat, Bebas Kandang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-800 antialiased flex flex-col overflow-x-hidden">
    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-[72px] gap-4">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-orange-500 flex items-center justify-center text-white shadow-sm shadow-orange-500/25">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 13.5c-2.33 0-4.31 1.46-5.11 3.5h10.22c-.8-2.04-2.78-3.5-5.11-3.5zm-4.5-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm9 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm-6.5-2a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm4 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                        </svg>
                    </div>
                    <span class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900">PetPals</span>
                </a>

                {{-- Center Navigation Links (Desktop) --}}
                <nav class="hidden lg:flex items-center gap-7 text-[13px] font-semibold">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-orange-500 font-bold' : 'text-slate-600 hover:text-slate-900' }} transition">
                        Beranda
                    </a>
                    <a href="{{ route('caretakers.index') }}" class="{{ request()->routeIs('caretakers.*') ? 'text-orange-500 font-bold' : 'text-slate-600 hover:text-slate-900' }} transition">
                        Cari Pengasuh
                    </a>
                    <a href="{{ route('register', ['role' => 'PENGASUH']) }}" class="text-slate-600 hover:text-slate-900 transition">
                        Jadi Pengasuh
                    </a>
                    <a href="{{ route('home') }}#keunggulan" class="text-slate-600 hover:text-slate-900 transition">
                        Tentang Kami
                    </a>
                    <a href="{{ route('home') }}#cara-kerja" class="text-slate-600 hover:text-slate-900 transition">
                        Bantuan
                    </a>
                </nav>

                {{-- Right Action Buttons (Desktop) --}}
                <div class="hidden lg:flex items-center gap-2.5 shrink-0">
                    @guest
                        <a href="{{ route('register', ['role' => 'PENGASUH']) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-teal-100/80 hover:bg-teal-100 text-teal-800 text-xs font-bold transition">
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                            Jadi Pengasuh
                        </a>
                        <a href="{{ route('login') }}" class="px-3.5 py-2 text-xs font-bold text-slate-700 hover:text-orange-500 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-sm shadow-orange-500/25 transition">
                            Daftar
                        </a>
                    @else
                        @php
                            $dashboardRoute = match (auth()->user()->role) {
                                'ADMIN' => route('admin.dashboard'),
                                'PENGASUH' => route('pengasuh.dashboard'),
                                default => route('pemilik.dashboard'),
                            };
                        @endphp
                        <a href="{{ $dashboardRoute }}" class="px-4 py-2 rounded-full bg-teal-50 text-teal-700 hover:bg-teal-100 text-xs font-bold transition">
                            Dashboard Saya
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold transition cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @endguest
                </div>

                {{-- Mobile Quick Action & Hamburger --}}
                <div class="flex items-center gap-2 lg:hidden">
                    @guest
                        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-full text-xs font-bold text-slate-700 hover:bg-slate-100">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-full bg-orange-500 text-white text-xs font-bold">
                            Daftar
                        </a>
                    @endguest
                    <button
                        type="button"
                        onclick="document.getElementById('mobileDrawer').classList.toggle('hidden')"
                        class="p-2 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none"
                        aria-label="Toggle Menu"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Responsive Menu Drawer --}}
        <div id="mobileDrawer" class="hidden lg:hidden bg-white border-t border-slate-100 px-4 pt-3 pb-5 space-y-1.5 shadow-lg">
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('home') ? 'bg-orange-50 text-orange-600' : 'text-slate-700' }}">
                Beranda
            </a>
            <a href="{{ route('caretakers.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('caretakers.*') ? 'bg-orange-50 text-orange-600' : 'text-slate-700' }}">
                Cari Pengasuh
            </a>
            <a href="{{ route('register', ['role' => 'PENGASUH']) }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700">
                Jadi Pengasuh
            </a>
            <a href="{{ route('home') }}#keunggulan" onclick="document.getElementById('mobileDrawer').classList.add('hidden')" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700">
                Tentang Kami
            </a>
            <a href="{{ route('home') }}#cara-kerja" onclick="document.getElementById('mobileDrawer').classList.add('hidden')" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700">
                Bantuan
            </a>

            <div class="pt-3 mt-2 border-t border-slate-100 flex flex-col gap-2">
                @guest
                    <a href="{{ route('register', ['role' => 'PENGASUH']) }}" class="w-full text-center py-2.5 rounded-full bg-teal-100 text-teal-800 text-xs font-bold">
                        Daftar Jadi Pengasuh (Host)
                    </a>
                @else
                    <a href="{{ $dashboardRoute }}" class="w-full text-center py-2.5 rounded-full bg-teal-500 text-white text-xs font-bold">
                        Buka Dashboard Saya
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-full bg-slate-900 text-white text-xs font-bold">
                            Keluar Akun
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer (4 Columns) --}}
    <footer class="bg-white border-t border-slate-100 pt-12 sm:pt-14 pb-8 text-slate-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 sm:gap-10 pb-10 border-b border-slate-100">
                {{-- Kolom 1: PetPals --}}
                <div class="lg:col-span-4 space-y-3.5">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-orange-500 flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 13.5c-2.33 0-4.31 1.46-5.11 3.5h10.22c-.8-2.04-2.78-3.5-5.11-3.5zm-4.5-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm9 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm-6.5-2a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm4 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                            </svg>
                        </div>
                        <span class="text-lg font-extrabold text-slate-900">PetPals</span>
                    </a>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Marketplace penitipan hewan peliharaan rumahan (100% cage-free) pertama yang menghubungkan pet parents Bandung dengan pengasuh terverifikasi KTP/KTM.
                    </p>
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-teal-50 text-teal-800 text-[11px] font-bold border border-teal-100">
                        <svg class="w-3.5 h-3.5 text-teal-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                        Cakupan Wilayah: Bandung Raya
                    </div>
                </div>

                {{-- Kolom 2: Area Layanan Bandung --}}
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">Area Layanan Bandung</h4>
                    <ul class="space-y-2 text-xs text-slate-500">
                        <li><a href="{{ route('caretakers.index', ['kecamatan' => 'Coblong']) }}" class="hover:text-orange-500 transition">Dago &amp; Coblong</a></li>
                        <li><a href="{{ route('caretakers.index', ['kecamatan' => 'Lengkong']) }}" class="hover:text-orange-500 transition">Buah Batu &amp; Lengkong</a></li>
                        <li><a href="{{ route('caretakers.index', ['kecamatan' => 'Sukajadi']) }}" class="hover:text-orange-500 transition">Sukajadi &amp; Pasteur</a></li>
                        <li><a href="{{ route('caretakers.index', ['kecamatan' => 'Arcamanik']) }}" class="hover:text-orange-500 transition">Antapani &amp; Arcamanik</a></li>
                        <li><a href="{{ route('caretakers.index', ['kecamatan' => 'Cidadap']) }}" class="hover:text-orange-500 transition">Setiabudi &amp; Cidadap</a></li>
                    </ul>
                </div>

                {{-- Kolom 3: Layanan & Komitmen --}}
                <div class="lg:col-span-2 space-y-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">Layanan &amp; Komitmen</h4>
                    <ul class="space-y-2 text-xs text-slate-500">
                        <li><a href="{{ route('caretakers.index', ['layanan' => 'MENGINAP']) }}" class="hover:text-orange-500 transition">Penitipan Menginap</a></li>
                        <li><a href="{{ route('caretakers.index', ['layanan' => 'DAYCARE']) }}" class="hover:text-orange-500 transition">Daycare Harian</a></li>
                        <li><a href="{{ route('home') }}#keunggulan" class="hover:text-orange-500 transition">Standar Cage-Free</a></li>
                        <li><a href="{{ route('home') }}#cara-kerja" class="hover:text-orange-500 transition">Cara Kerja</a></li>
                        <li><a href="{{ route('register', ['role' => 'PENGASUH']) }}" class="hover:text-orange-500 transition">Jadi Pengasuh</a></li>
                    </ul>
                </div>

                {{-- Kolom 4: Hubungi PetPals --}}
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">Hubungi PetPals</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Tim operasional Bandung siap membantu kebutuhan penitipan anabul atau pengasuh pengganti darurat.
                    </p>
                    <a href="https://wa.me/6281200000001" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-teal-50 hover:bg-teal-100 text-teal-800 text-xs font-bold border border-teal-200 transition">
                        <span>WhatsApp Concierge</span>
                        <span>↗</span>
                    </a>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-400 text-center sm:text-left">
                <p>&copy; {{ date('Y') }} PetPals Indonesia — Kelompok 5 Sistem Informasi UKRI. Hak cipta dilindungi.</p>
                <div class="flex items-center gap-5">
                    <a href="#" class="hover:text-slate-600">Syarat &amp; Ketentuan</a>
                    <a href="#" class="hover:text-slate-600">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>