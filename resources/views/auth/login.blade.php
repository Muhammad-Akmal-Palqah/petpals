@extends('layouts.guest')

@section('title', 'Masuk ke PetPals — Penitipan Hewan Bandung')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    {{-- Panel Kiri: Showcase Selamat Datang Kembali --}}
    <div class="lg:col-span-6 rounded-3xl bg-gradient-to-br from-[#FFF3EB] via-[#F7FAFC] to-[#E3F6F3] p-7 sm:p-9 flex flex-col justify-between border border-orange-100/70 shadow-sm">
        <div>
            {{-- Badge Komunitas --}}
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-teal-100/70 text-teal-800 text-xs font-semibold mb-5">
                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Komunitas Penitipan Rumahan Bandung
            </div>

            {{-- Headline --}}
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight tracking-tight mb-3.5">
                Selamat Datang Kembali di <span class="text-orange-500">PetPals</span>
            </h1>

            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-7">
                Masuk untuk memantau status penitipan, melihat update harian si bulu, atau mengelola reservasi dengan tenang.
            </p>

            {{-- Kartu Foto Utama + Info Bebas Kandang --}}
            <div class="rounded-2xl overflow-hidden bg-white shadow-md border border-slate-100 mb-6">
                <div class="overflow-hidden">
                    <img
                        src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=900&q=80"
                        alt="Anjing dan kucing bersantai bebas kandang"
                        class="w-full h-56 sm:h-64 object-cover hover:scale-105 transition-transform duration-500"
                    >
                </div>
                <div class="p-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 13.5c-2.33 0-4.31 1.46-5.11 3.5h10.22c-.8-2.04-2.78-3.5-5.11-3.5zm-4.5-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm9 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm-6.5-2a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm4 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">100% Bebas Kandang</p>
                            <p class="text-xs text-slate-500">Keluarga asuh terverifikasi di area Bandung Raya</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 text-sm font-extrabold text-slate-800 shrink-0">
                        <span class="text-orange-500">★</span> 4.9/5
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer Social Proof --}}
        <div class="flex items-center gap-3 pt-2">
            <div class="flex -space-x-2 shrink-0">
                <span class="w-8 h-8 rounded-full bg-teal-200 text-teal-800 text-xs font-bold flex items-center justify-center ring-2 ring-white">BD</span>
                <span class="w-8 h-8 rounded-full bg-orange-200 text-orange-800 text-xs font-bold flex items-center justify-center ring-2 ring-white">AH</span>
                <span class="px-2 h-8 rounded-full bg-slate-200 text-slate-700 text-xs font-bold flex items-center justify-center ring-2 ring-white">+80</span>
            </div>
            <p class="text-xs text-slate-600 leading-snug">
                Lebih dari 1.200+ hewan peliharaan telah dititipkan dengan cinta minggu ini.
            </p>
        </div>
    </div>

    {{-- Panel Kanan: Form Masuk --}}
    <div class="lg:col-span-6 rounded-3xl bg-white p-7 sm:p-10 shadow-sm border border-slate-100 flex flex-col justify-center">
        <div class="mb-6">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Masuk ke Akun Anda</h2>
            <p class="text-sm text-slate-500 mt-1">Pilih peran dan akses dashboard personal Anda</p>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-2xl bg-teal-50 border border-teal-200 p-4 text-xs sm:text-sm text-teal-800 font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 p-4 text-xs sm:text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            @php $selectedRole = old('selected_role', 'PEMILIK'); @endphp
            <input type="hidden" name="selected_role" id="loginRoleInput" value="{{ $selectedRole }}">

            {{-- Toggle Peran --}}
            <div class="grid grid-cols-2 p-1.5 rounded-full bg-slate-100">
                <button
                    type="button"
                    id="loginBtnPemilik"
                    onclick="setLoginRole('PEMILIK')"
                    class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-full text-xs sm:text-sm font-bold transition-all cursor-pointer {{ $selectedRole === 'PEMILIK' ? 'bg-orange-500 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Pemilik Hewan
                </button>

                <button
                    type="button"
                    id="loginBtnPengasuh"
                    onclick="setLoginRole('PENGASUH')"
                    class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-full text-xs sm:text-sm font-bold transition-all cursor-pointer {{ $selectedRole === 'PENGASUH' ? 'bg-orange-500 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Pengasuh
                </button>
            </div>

            <p id="loginRoleHint" class="text-xs text-slate-500">
                {{ $selectedRole === 'PENGASUH'
                    ? 'Mengarahkan Anda ke Dashboard Pengasuh & Kelola Pesanan Masuk'
                    : 'Mengarahkan Anda ke Portal Reservasi & Laporan Harian Hewan' }}
            </p>

            {{-- Alamat Email --}}
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 text-sm font-semibold">@</span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none transition"
                    >
                </div>
            </div>

            {{-- Kata Sandi --}}
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="loginPassword" class="text-xs font-bold text-slate-700">Kata Sandi</label>
                    <a href="#" onclick="alert('Silakan hubungi Administrator PetPals untuk pengaturan ulang kata sandi.'); return false;" class="text-xs font-semibold text-orange-500 hover:text-orange-600">
                        Lupa kata sandi?
                    </a>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="loginPassword"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                        class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none transition"
                    >
                    <button
                        type="button"
                        onclick="toggleLoginPassword()"
                        class="absolute inset-y-0 right-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                        aria-label="Tampilkan kata sandi"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Ingat Saya --}}
            <label class="flex items-center gap-2.5 pt-1 cursor-pointer select-none">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-slate-300 text-orange-500 focus:ring-orange-500"
                >
                <span class="text-xs sm:text-sm text-slate-600">Ingat saya di perangkat ini</span>
            </label>

            {{-- Tombol Masuk --}}
            <button
                type="submit"
                class="w-full py-3.5 px-6 rounded-full bg-orange-500 hover:bg-orange-600 active:scale-[0.99] text-white font-bold text-sm shadow-lg shadow-orange-500/25 transition-all flex items-center justify-center gap-2 cursor-pointer"
            >
                Masuk ke PetPals
                <span>→</span>
            </button>
        </form>

        {{-- Divider --}}
        <div class="relative my-5">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-100"></div>
            </div>
            <div class="relative flex justify-center text-xs">
                <span class="px-3 bg-white text-slate-400">atau</span>
            </div>
        </div>

        {{-- Tombol Masuk dengan Google --}}
        <button
            type="button"
            onclick="alert('Login menggunakan Google akan segera tersedia. Silakan masuk dengan email dan kata sandi Anda.')"
            class="w-full py-3 px-6 rounded-full bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition flex items-center justify-center gap-2.5 cursor-pointer"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
            </svg>
            Masuk dengan Google
        </button>

        <p class="text-center text-xs sm:text-sm text-slate-600 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-orange-500 hover:text-orange-600">Daftar gratis sekarang</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function setLoginRole(role) {
        document.getElementById('loginRoleInput').value = role;

        const btnPemilik = document.getElementById('loginBtnPemilik');
        const btnPengasuh = document.getElementById('loginBtnPengasuh');
        const hint = document.getElementById('loginRoleHint');

        const activeClasses = ['bg-orange-500', 'text-white', 'shadow-sm'];
        const inactiveClasses = ['text-slate-600', 'hover:text-slate-900'];

        if (role === 'PEMILIK') {
            btnPemilik.classList.add(...activeClasses);
            btnPemilik.classList.remove(...inactiveClasses);
            btnPengasuh.classList.remove(...activeClasses);
            btnPengasuh.classList.add(...inactiveClasses);
            hint.textContent = 'Mengarahkan Anda ke Portal Reservasi & Laporan Harian Hewan';
        } else {
            btnPengasuh.classList.add(...activeClasses);
            btnPengasuh.classList.remove(...inactiveClasses);
            btnPemilik.classList.remove(...activeClasses);
            btnPemilik.classList.add(...inactiveClasses);
            hint.textContent = 'Mengarahkan Anda ke Dashboard Pengasuh & Kelola Pesanan Masuk';
        }
    }

    function toggleLoginPassword() {
        const input = document.getElementById('loginPassword');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endpush