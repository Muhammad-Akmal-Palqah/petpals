<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Mitra Pengasuh — PetPals Bandung')</title>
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
    @php
        $hostProfile = \App\Models\Caretaker::where('user_id', auth()->id())->first();
        $verifStatus = $hostProfile?->status_verifikasi ?? 'MENUNGGU';
        $pendingBadgeCount = $hostProfile
            ? \App\Models\Booking::where('caretaker_id', $hostProfile->id)->where('status_reservasi', 'MENUNGGU_PERSETUJUAN')->count()
            : 0;
        $activeBadgeCount = $hostProfile
            ? \App\Models\Booking::where('caretaker_id', $hostProfile->id)->whereIn('status_reservasi', ['LUNAS', 'BERLANGSUNG'])->count()
            : 0;
    @endphp

    {{-- Top Navigation Bar Mitra Pengasuh --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-[72px] gap-3">
                {{-- Left: Logo + Navigation Pills --}}
                <div class="flex items-center gap-6">
                    <a href="{{ route('pengasuh.dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                        <div class="w-9 h-9 rounded-xl bg-teal-600 flex items-center justify-center text-white shadow-sm shadow-teal-600/25">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 13.5c-2.33 0-4.31 1.46-5.11 3.5h10.22c-.8-2.04-2.78-3.5-5.11-3.5zm-4.5-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm9 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm-6.5-2a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm4 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-lg font-extrabold tracking-tight text-slate-900 block leading-none">PetPals</span>
                            <span class="text-[10px] font-bold text-teal-600 tracking-wide">MITRA HOST</span>
                        </div>
                    </a>

                    <nav class="hidden xl:flex items-center gap-1.5 text-xs font-bold">
                        <a href="{{ route('pengasuh.dashboard') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('pengasuh.dashboard') ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
                            Ringkasan Dasbor
                        </a>
                        <a href="{{ route('pengasuh.requests.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full transition {{ request()->routeIs('pengasuh.requests.*') ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
                            <span>Pengajuan Masuk</span>
                            @if ($pendingBadgeCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ request()->routeIs('pengasuh.requests.*') ? 'bg-white text-teal-700' : 'bg-orange-500 text-white' }}">
                                    {{ $pendingBadgeCount }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('pengasuh.active.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full transition {{ request()->routeIs('pengasuh.active.*') ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
                            <span>Penitipan Aktif</span>
                            @if ($activeBadgeCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ request()->routeIs('pengasuh.active.*') ? 'bg-white text-teal-700' : 'bg-teal-100 text-teal-800' }}">
                                    {{ $activeBadgeCount }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('pengasuh.history.index') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('pengasuh.history.*') ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
                            Riwayat &amp; Rating
                        </a>
                        <a href="{{ route('pengasuh.profile.edit') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('pengasuh.profile.*') ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
                            Profil &amp; Tarif
                        </a>
                    </nav>
                </div>

                {{-- Right: Verification Pill & Profile (Desktop) --}}
                <div class="hidden xl:flex items-center gap-3">
                    @if ($verifStatus === 'TERVERIFIKASI')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-teal-50 text-teal-800 text-[11px] font-extrabold border border-teal-200/70">
                            ✓ Host Terverifikasi
                        </span>
                    @elseif ($verifStatus === 'DITOLAK')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-50 text-rose-700 text-[11px] font-extrabold border border-rose-200">
                            ✕ Verifikasi Ditolak
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 text-amber-800 text-[11px] font-extrabold border border-amber-200">
                            ⏳ Menunggu Verifikasi
                        </span>
                    @endif

                    <div class="flex items-center gap-2.5 pl-2 border-l border-slate-100">
                        <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-800 font-extrabold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-slate-900">{{ auth()->user()->nama }}</p>
                            <p class="text-[10px] font-semibold text-slate-400">{{ $hostProfile?->kecamatan ?? 'Bandung' }}</p>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 text-[11px] font-bold transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>

                {{-- Mobile Hamburger --}}
                <div class="flex items-center gap-2 xl:hidden">
                    <span class="px-2.5 py-1 rounded-full {{ $verifStatus === 'TERVERIFIKASI' ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' }} text-[10px] font-extrabold">
                        {{ $verifStatus === 'TERVERIFIKASI' ? '✓ Host' : '⏳ Host' }}
                    </span>
                    <button
                        type="button"
                        onclick="document.getElementById('hostMobileDrawer').classList.toggle('hidden')"
                        class="p-2 rounded-xl text-slate-700 hover:bg-slate-100"
                        aria-label="Buka Menu"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div id="hostMobileDrawer" class="hidden xl:hidden bg-white border-t border-slate-100 px-4 pt-3 pb-5 space-y-1.5 shadow-lg">
            <div class="flex items-center gap-3 px-3 py-2.5 mb-2 rounded-2xl bg-slate-50">
                <div class="w-9 h-9 rounded-full bg-teal-600 text-white font-extrabold text-xs flex items-center justify-center">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}
                </div>
                <div>
                    <p class="text-xs font-extrabold text-slate-900">{{ auth()->user()->nama }}</p>
                    <p class="text-[11px] text-slate-500">Mitra Pengasuh • {{ $hostProfile?->kecamatan ?? 'Bandung' }}</p>
                </div>
            </div>

            <a href="{{ route('pengasuh.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('pengasuh.dashboard') ? 'bg-teal-50 text-teal-700' : 'text-slate-700' }}">
                Ringkasan Dasbor
            </a>
            <a href="{{ route('pengasuh.requests.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('pengasuh.requests.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-700' }}">
                <span>Pengajuan Masuk</span>
                @if ($pendingBadgeCount > 0)
                    <span class="px-2 py-0.5 rounded-full bg-orange-500 text-white text-[10px]">{{ $pendingBadgeCount }}</span>
                @endif
            </a>
            <a href="{{ route('pengasuh.active.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('pengasuh.active.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-700' }}">
                <span>Penitipan Aktif</span>
                @if ($activeBadgeCount > 0)
                    <span class="px-2 py-0.5 rounded-full bg-teal-600 text-white text-[10px]">{{ $activeBadgeCount }}</span>
                @endif
            </a>
            <a href="{{ route('pengasuh.history.index') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('pengasuh.history.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-700' }}">
                Riwayat &amp; Rating
            </a>
            <a href="{{ route('pengasuh.profile.edit') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('pengasuh.profile.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-700' }}">
                Profil &amp; Tarif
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

    {{-- Flash Notifications --}}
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

    <footer class="bg-white border-t border-slate-100 py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} PetPals Indonesia — Portal Mitra Pengasuh Cage-Free Bandung.</p>
            <p>Standar Maksimal {{ $hostProfile?->kapasitas_maks ?? 3 }} Anabul / Rumah • Bebas Kandang 24 Jam</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>