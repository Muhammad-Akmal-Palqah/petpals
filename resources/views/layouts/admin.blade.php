<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pusat Kendali Admin — PetPals Bandung')</title>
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
        $pendingHostCount = \App\Models\Caretaker::where('status_verifikasi', 'MENUNGGU')->count();
        $pendingPayCount = \App\Models\Payment::where('status_verifikasi', 'MENUNGGU')->count();
    @endphp

    {{-- Top Navigation Bar Admin Operasional --}}
    <header class="sticky top-0 z-50 bg-slate-900 text-white border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-[72px] gap-3">
                {{-- Left: Brand & Nav Links --}}
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                        <div class="w-9 h-9 rounded-xl bg-orange-500 flex items-center justify-center text-white shadow-sm shadow-orange-500/30">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 13.5c-2.33 0-4.31 1.46-5.11 3.5h10.22c-.8-2.04-2.78-3.5-5.11-3.5zm-4.5-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm9 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm-6.5-2a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm4 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-lg font-extrabold tracking-tight text-white block leading-none">PetPals</span>
                            <span class="text-[10px] font-bold text-orange-400 tracking-wider">ADMIN OPS BANDUNG</span>
                        </div>
                    </a>

                    <nav class="hidden lg:flex items-center gap-1.5 text-xs font-bold">
                        <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Dasbor Operasional
                        </a>
                        <a href="{{ route('admin.caretakers.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.caretakers.*') ? 'bg-orange-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span>Verifikasi Pengasuh</span>
                            @if ($pendingHostCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ request()->routeIs('admin.caretakers.*') ? 'bg-white text-orange-600' : 'bg-amber-400 text-slate-950' }}">
                                    {{ $pendingHostCount }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.payments.*') ? 'bg-orange-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span>Verifikasi Pembayaran</span>
                            @if ($pendingPayCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ request()->routeIs('admin.payments.*') ? 'bg-white text-orange-600' : 'bg-teal-400 text-slate-950' }}">
                                    {{ $pendingPayCount }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('admin.transactions.index') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.transactions.*') ? 'bg-orange-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Monitoring Transaksi
                        </a>
                    </nav>
                </div>

                {{-- Right: Admin Badge & Logout (Desktop) --}}
                <div class="hidden lg:flex items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="px-3 py-1.5 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-200 text-[11px] font-bold transition">
                        Lihat Web Publik ↗
                    </a>

                    <div class="flex items-center gap-2.5 pl-3 border-l border-slate-800">
                        <div class="w-8 h-8 rounded-full bg-indigo-500/20 border border-indigo-400/40 text-indigo-200 font-extrabold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-white">{{ auth()->user()->nama }}</p>
                            <p class="text-[10px] text-slate-400">Administrator</p>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-full bg-rose-500/15 hover:bg-rose-600 text-rose-300 hover:text-white text-[11px] font-bold transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>

                {{-- Mobile Hamburger --}}
                <div class="flex items-center gap-2 lg:hidden">
                    <span class="px-2.5 py-1 rounded-full bg-indigo-500/20 text-indigo-200 text-[10px] font-extrabold">ADMIN</span>
                    <button
                        type="button"
                        onclick="document.getElementById('adminMobileDrawer').classList.toggle('hidden')"
                        class="p-2 rounded-xl text-slate-200 hover:bg-slate-800"
                        aria-label="Menu Admin"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div id="adminMobileDrawer" class="hidden lg:hidden bg-slate-900 border-t border-slate-800 px-4 pt-3 pb-5 space-y-1.5 shadow-xl">
            <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500 text-white' : 'text-slate-300' }}">
                Dasbor Operasional
            </a>
            <a href="{{ route('admin.caretakers.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('admin.caretakers.*') ? 'bg-orange-500 text-white' : 'text-slate-300' }}">
                <span>Verifikasi Pengasuh</span>
                @if ($pendingHostCount > 0)
                    <span class="px-2 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-extrabold">{{ $pendingHostCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.payments.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('admin.payments.*') ? 'bg-orange-500 text-white' : 'text-slate-300' }}">
                <span>Verifikasi Pembayaran</span>
                @if ($pendingPayCount > 0)
                    <span class="px-2 py-0.5 rounded-full bg-teal-400 text-slate-950 text-[10px] font-extrabold">{{ $pendingPayCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.transactions.index') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('admin.transactions.*') ? 'bg-orange-500 text-white' : 'text-slate-300' }}">
                Monitoring Transaksi
            </a>

            <div class="pt-2 border-t border-slate-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 text-white text-xs font-bold">
                        Keluar Akun Admin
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
            <p>&copy; {{ date('Y') }} PetPals Indonesia — Sistem Kendali Operasional &amp; Escrow Bandung.</p>
            <p>Audit Keamanan Cage-Free • Verifikasi Manual 24/7</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>