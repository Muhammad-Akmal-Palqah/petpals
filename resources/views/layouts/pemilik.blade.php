<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Pemilik Hewan — PetPals Bandung')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-800 antialiased flex flex-col overflow-x-hidden">
    {{-- Top Navigation Bar Pemilik Hewan --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-[72px] gap-4">
                {{-- Left: Logo & Main Owner Menu --}}
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                        <div class="w-9 h-9 rounded-xl bg-orange-500 flex items-center justify-center text-white shadow-sm shadow-orange-500/25">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 13.5c-2.33 0-4.31 1.46-5.11 3.5h10.22c-.8-2.04-2.78-3.5-5.11-3.5zm-4.5-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm9 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm-6.5-2a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm4 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                            </svg>
                        </div>
                        <span class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900">PetPals</span>
                    </a>

                    <nav class="hidden lg:flex items-center gap-2 text-xs font-bold">
                        <a href="{{ route('caretakers.index') }}" class="px-3.5 py-2 rounded-full text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition">
                            Cari Pengasuh
                        </a>
                        <a href="{{ route('pemilik.pets.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('pemilik.pets.*') ? 'bg-orange-500 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Hewan Peliharaan Saya
                        </a>
                        <a href="{{ route('pemilik.dashboard') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('pemilik.dashboard', 'pemilik.bookings.*', 'pemilik.payments.*', 'pemilik.reviews.*') ? 'bg-orange-500 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Reservasi Aktif
                        </a>
                    </nav>
                </div>

                {{-- Right: Role Pill, User Profile & Logout (Desktop) --}}
                <div class="hidden lg:flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-sky-50 text-sky-700 text-[11px] font-extrabold border border-sky-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                        Pemilik Hewan
                    </span>

                    <div class="flex items-center gap-2.5 pl-2 border-l border-slate-100">
                        <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-700 font-extrabold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-slate-900">{{ auth()->user()->nama }}</p>
                            <p class="text-[10px] font-semibold text-slate-400">Bandung Kota</p>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="ml-1">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 text-[11px] font-bold transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>

                {{-- Mobile Hamburger Button --}}
                <div class="flex items-center gap-2 lg:hidden">
                    <span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-[10px] font-extrabold">Pemilik</span>
                    <button
                        type="button"
                        onclick="document.getElementById('ownerMobileDrawer').classList.toggle('hidden')"
                        class="p-2 rounded-xl text-slate-700 hover:bg-slate-100"
                        aria-label="Menu"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div id="ownerMobileDrawer" class="hidden lg:hidden bg-white border-t border-slate-100 px-4 pt-3 pb-5 space-y-1.5 shadow-lg">
            <div class="flex items-center gap-3 px-3 py-2.5 mb-2 rounded-2xl bg-slate-50">
                <div class="w-9 h-9 rounded-full bg-orange-500 text-white font-extrabold text-xs flex items-center justify-center">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}
                </div>
                <div>
                    <p class="text-xs font-extrabold text-slate-900">{{ auth()->user()->nama }}</p>
                    <p class="text-[11px] text-slate-500">Pemilik Hewan • Bandung</p>
                </div>
            </div>

            <a href="{{ route('pemilik.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('pemilik.dashboard') ? 'bg-orange-50 text-orange-600' : 'text-slate-700' }}">
                Reservasi Aktif
            </a>
            <a href="{{ route('pemilik.pets.index') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('pemilik.pets.*') ? 'bg-orange-50 text-orange-600' : 'text-slate-700' }}">
                Hewan Peliharaan Saya
            </a>
            <a href="{{ route('caretakers.index') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700">
                Cari Pengasuh Bandung
            </a>
            <a href="{{ route('home') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700">
                Beranda Utama
            </a>

            <div class="pt-2 border-t border-slate-100">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-bold">
                        Keluar Akun
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- Flash Alerts --}}
    @if (session('success') || session('warning') || $errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4">
            @if (session('success'))
                <div class="rounded-2xl bg-teal-50 border border-teal-200 px-4 py-3 text-xs sm:text-sm font-semibold text-teal-900 flex items-center justify-between gap-2">
                    <span>✓ {{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-teal-700 font-bold">✕</button>
                </div>
            @endif
            @if (session('warning'))
                <div class="rounded-2xl bg-amber-50 border border-amber-200 px-4 py-3 text-xs sm:text-sm font-semibold text-amber-900 flex items-center justify-between gap-2">
                    <span>! {{ session('warning') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-amber-700 font-bold">✕</button>
                </div>
            @endif
            @if ($errors->any())
                <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-800">
                    <ul class="list-disc list-inside space-y-0.5 font-semibold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer PetPals Indonesia --}}
    <footer class="bg-white border-t border-slate-100 pt-10 pb-7 mt-12 text-slate-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-slate-100">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-orange-500 text-white flex items-center justify-center font-bold text-xs">🐾</div>
                        <span class="text-base font-extrabold text-slate-900">PetPals Indonesia</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pelopor platform penitipan dan pengasuhan hewan cage-free di Bandung. Menghubungkan orang tua anabul dengan pengasuh terpercaya, penuh kasih sayang, dan terverifikasi.
                    </p>
                    <span class="inline-block px-3 py-1.5 rounded-xl bg-teal-50 text-teal-800 text-[11px] font-bold">
                        ✓ Jaminan 100% Cage-Free &amp; Laporan Aktivitas Harian
                    </span>
                </div>

                <div class="md:col-span-4 space-y-2.5">
                    <h4 class="text-xs font-extrabold text-slate-900">Layanan Bandung</h4>
                    <ul class="space-y-1.5 text-xs text-slate-500">
                        <li><a href="{{ route('caretakers.index', ['kecamatan' => 'Dago']) }}" class="hover:text-orange-500">Dago &amp; Bandung Utara</a></li>
                        <li><a href="{{ route('caretakers.index', ['kecamatan' => 'Buah Batu']) }}" class="hover:text-orange-500">Buah Batu &amp; Bandung Kidul</a></li>
                        <li><a href="{{ route('caretakers.index', ['kecamatan' => 'Antapani']) }}" class="hover:text-orange-500">Antapani &amp; Arcamanik</a></li>
                        <li><a href="{{ route('caretakers.index', ['kecamatan' => 'Sukajadi']) }}" class="hover:text-orange-500">Sukajadi &amp; Pasteur</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3 space-y-2.5">
                    <h4 class="text-xs font-extrabold text-slate-900">Bantuan &amp; Kebijakan</h4>
                    <ul class="space-y-1.5 text-xs text-slate-500">
                        <li><a href="{{ route('home') }}#keunggulan" class="hover:text-orange-500">Standar Kebersihan &amp; Ruang</a></li>
                        <li><a href="{{ route('pemilik.pets.index') }}" class="hover:text-orange-500">Panduan Vaksinasi Hewan</a></li>
                        <li><a href="https://wa.me/6281200000001" target="_blank" class="hover:text-orange-500">Hubungi Dukungan PetPals</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400">
                <p>&copy; {{ date('Y') }} PetPals Indonesia. Hak Cipta Dilindungi.</p>
                <p>Dibuat untuk anabul di Bandung 🧡</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>