@extends('layouts.guest')

@section('title', 'Daftar Akun PetPals — Penitipan Hewan Bandung')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    {{-- Panel Kiri: Showcase & Trust Card --}}
    <div class="lg:col-span-6 rounded-3xl bg-gradient-to-br from-[#FFF3EB] via-[#F7FAFC] to-[#E6F7F4] p-7 sm:p-9 flex flex-col justify-between border border-orange-100/70 shadow-sm">
        <div>
            {{-- Header Brand & Area --}}
            <div class="flex items-center justify-between gap-3 mb-7">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-2xl bg-orange-500 flex items-center justify-center text-white shadow-md shadow-orange-500/25">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 13.5c-2.33 0-4.31 1.46-5.11 3.5h10.22c-.8-2.04-2.78-3.5-5.11-3.5zm-4.5-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm9 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm-6.5-2a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm4 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-slate-900">PetPals</span>
                </a>

                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/90 text-xs font-semibold text-teal-700 shadow-xs border border-teal-100">
                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                    Area Bandung &amp; Sekitarnya
                </span>
            </div>

            {{-- Badge Cage-Free --}}
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-100/80 text-orange-800 text-xs font-semibold mb-4">
                <svg class="w-3.5 h-3.5 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 13.5c-2.33 0-4.31 1.46-5.11 3.5h10.22c-.8-2.04-2.78-3.5-5.11-3.5zm-4.5-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm9 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm-6.5-2a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm4 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                </svg>
                100% Bebas Kandang (Cage-Free)
            </div>

            {{-- Headline & Deskripsi --}}
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight tracking-tight mb-3.5">
                Tempat Ternyaman untuk si Bulu.
            </h1>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-6">
                Komunitas penitipan anabul rumahan paling hangat di Bandung. Tanpa kurungan sempit, penuh pelukan, dan terhubung dengan laporan real-time setiap hari.
            </p>

            {{-- Kartu Foto Utama --}}
            <div class="relative rounded-2xl overflow-hidden shadow-md mb-6 group">
                <img
                    src="https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=900&q=80"
                    alt="Penitipan hewan cage-free di ruang keluarga"
                    class="w-full h-56 sm:h-64 object-cover group-hover:scale-105 transition-transform duration-500"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 text-white">
                    <div class="flex items-center gap-1.5 text-xs font-semibold text-teal-300 mb-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                        Dago Atas &amp; Buah Batu
                    </div>
                    <p class="text-xs sm:text-sm font-medium text-white/95 truncate">
                        "Kuki gak stres sama sekali, malah betah lari-lari di..."
                    </p>
                </div>
            </div>
        </div>

        {{-- Kartu Social Proof & Garansi --}}
        <div class="rounded-2xl bg-white/90 backdrop-blur-xs p-4 sm:p-5 border border-white shadow-xs">
            <div class="flex items-center justify-between pb-3.5 mb-3.5 border-b border-slate-100">
                <div class="flex -space-x-2">
                    <span class="w-8 h-8 rounded-full bg-orange-200 text-orange-800 text-xs font-bold flex items-center justify-center ring-2 ring-white">AR</span>
                    <span class="w-8 h-8 rounded-full bg-teal-200 text-teal-800 text-xs font-bold flex items-center justify-center ring-2 ring-white">SN</span>
                    <span class="w-8 h-8 rounded-full bg-sky-200 text-sky-800 text-xs font-bold flex items-center justify-center ring-2 ring-white">DW</span>
                    <span class="px-2.5 h-8 rounded-full bg-orange-500 text-white text-xs font-bold flex items-center justify-center ring-2 ring-white">+1.4k</span>
                </div>
                <div class="flex items-center gap-1 text-sm font-bold text-slate-800">
                    <span class="text-orange-500">★</span> 4.9 / 5.0
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-bold text-slate-800">Perlindungan Medis &amp; Garansi</p>
                    <p class="text-xs text-slate-500">Setiap masa inap dilindungi asuransi darurat vet.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Panel Kanan: Form Pendaftaran --}}
    <div class="lg:col-span-6 rounded-3xl bg-white p-7 sm:p-10 shadow-sm border border-slate-100 flex flex-col justify-center">
        <div class="mb-6">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Akun PetPals</h2>
            <p class="text-sm text-slate-500 mt-1">Pilih peran Anda untuk mulai menitipkan atau merawat anabul.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 p-4 text-xs sm:text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            @php $selectedRole = old('role', $defaultRole ?? 'PEMILIK'); @endphp
            <input type="hidden" name="role" id="roleInput" value="{{ $selectedRole }}">

            {{-- Toggle Pilihan Peran --}}
            <div class="grid grid-cols-2 p-1.5 rounded-full bg-slate-100">
                <button
                    type="button"
                    id="btnRolePemilik"
                    onclick="setRegisterRole('PEMILIK')"
                    class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-full text-xs sm:text-sm font-bold transition-all cursor-pointer {{ $selectedRole === 'PEMILIK' ? 'bg-orange-500 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    Pemilik Hewan
                </button>

                <button
                    type="button"
                    id="btnRolePengasuh"
                    onclick="setRegisterRole('PENGASUH')"
                    class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-full text-xs sm:text-sm font-bold transition-all cursor-pointer {{ $selectedRole === 'PENGASUH' ? 'bg-orange-500 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Pengasuh (Host)
                </button>
            </div>

            {{-- Info Banner Dinamis --}}
            <div id="roleInfoBanner" class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-orange-50/80 border border-orange-100 text-xs text-slate-600">
                <svg class="w-4 h-4 text-orange-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                <span id="roleInfoText">
                    {{ $selectedRole === 'PENGASUH'
                        ? 'Buka layanan penitipan cage-free di rumah Anda dan kelola reservasi dengan mudah.'
                        : 'Cari pengasuh terpercaya untuk anabul kesayangan dengan ruang gerak leluasa di Bandung.' }}
                </span>
            </div>

            {{-- Nama Lengkap --}}
            <div>
                <label for="nama" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Contoh: Nadhira Rahmawati"
                        required
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none transition"
                    >
                </div>
            </div>

            {{-- Alamat Email --}}
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nadhira@petpals.id"
                        required
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none transition"
                    >
                </div>
            </div>

            {{-- Nomor WhatsApp / Handphone --}}
            <div>
                <label for="no_hp" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp / Handphone</label>
                <div class="relative flex items-center">
                    <span class="absolute inset-y-0 left-3.5 flex items-center gap-1.5 text-slate-500 text-sm font-semibold pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        +62
                    </span>
                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        value="{{ old('no_hp') }}"
                        placeholder="812-3456-7890"
                        required
                        class="w-full pl-18 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none transition"
                    >
                </div>
            </div>

            {{-- Kata Sandi --}}
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="text-xs font-bold text-slate-700">Kata Sandi</label>
                    <span class="text-[11px] font-medium text-slate-400">Minimal 8 karakter</span>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Kombinasi huruf & angka"
                        required
                        class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none transition"
                    >
                    <button
                        type="button"
                        onclick="togglePasswordVisibility('password')"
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

            {{-- Checkbox Ketentuan --}}
            <label class="flex items-start gap-2.5 pt-1 cursor-pointer select-none">
                <input
                    type="checkbox"
                    name="terms"
                    value="1"
                    {{ old('terms') ? 'checked' : '' }}
                    required
                    class="mt-0.5 w-4 h-4 rounded border-slate-300 text-orange-500 focus:ring-orange-500"
                >
                <span class="text-xs text-slate-600 leading-relaxed">
                    Saya menyetujui <a href="#" class="font-semibold text-slate-800 underline decoration-slate-300 hover:text-orange-600">Ketentuan Layanan &amp; Kebijakan Privasi</a> PetPals.
                </span>
            </label>

            {{-- Tombol Daftar --}}
            <button
                type="submit"
                class="w-full py-3.5 px-6 rounded-full bg-orange-500 hover:bg-orange-600 active:scale-[0.99] text-white font-bold text-sm shadow-lg shadow-orange-500/25 transition-all flex items-center justify-center gap-2 cursor-pointer"
            >
                Daftar Sekarang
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

        {{-- Tombol Google --}}
        <button
            type="button"
            onclick="alert('Pendaftaran menggunakan Google akan segera tersedia. Silakan gunakan formulir email di atas.')"
            class="w-full py-3 px-6 rounded-full bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition flex items-center justify-center gap-2.5 cursor-pointer"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
            </svg>
            Daftar dengan Google
        </button>

        <p class="text-center text-xs sm:text-sm text-slate-600 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-orange-500 hover:text-orange-600">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function setRegisterRole(role) {
        document.getElementById('roleInput').value = role;

        const btnPemilik = document.getElementById('btnRolePemilik');
        const btnPengasuh = document.getElementById('btnRolePengasuh');
        const infoText = document.getElementById('roleInfoText');

        const activeClasses = ['bg-orange-500', 'text-white', 'shadow-sm'];
        const inactiveClasses = ['text-slate-600', 'hover:text-slate-900'];

        if (role === 'PEMILIK') {
            btnPemilik.classList.add(...activeClasses);
            btnPemilik.classList.remove(...inactiveClasses);
            btnPengasuh.classList.remove(...activeClasses);
            btnPengasuh.classList.add(...inactiveClasses);
            infoText.textContent = 'Cari pengasuh terpercaya untuk anabul kesayangan dengan ruang gerak leluasa di Bandung.';
        } else {
            btnPengasuh.classList.add(...activeClasses);
            btnPengasuh.classList.remove(...inactiveClasses);
            btnPemilik.classList.remove(...activeClasses);
            btnPemilik.classList.add(...inactiveClasses);
            infoText.textContent = 'Buka layanan penitipan cage-free di rumah Anda dan kelola reservasi dengan mudah.';
        }
    }

    function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endpush