@extends('layouts.app')

@section('title', 'PetPals — Titip si Bulu di Rumah yang Hangat, Bebas Kandang')

@section('content')
{{-- 1. HERO SECTION --}}
<section class="relative overflow-hidden bg-gradient-to-b from-[#FFF4EC] via-[#F9FBFD] to-[#F8FAFC] pt-10 pb-16 sm:pt-14 sm:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            {{-- Badge Top --}}
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-orange-100/80 text-orange-800 text-xs font-bold mb-5 border border-orange-200/60">
                <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                Penitipan Hewan 100% Bebas Kandang di Bandung
            </div>

            {{-- Headline --}}
            <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold text-slate-900 leading-[1.15] tracking-tight mb-5">
                Titip si Bulu di Rumah yang Hangat,
                <span class="block text-orange-500 mt-1">Bebas Kandang</span>
            </h1>

            {{-- Subtitle --}}
            <p class="text-sm sm:text-base lg:text-lg text-slate-600 leading-relaxed mb-7">
                Temukan pengasuh anabul terverifikasi di Bandung yang merawat kucing dan anjing kesayanganmu di dalam rumah mereka — tanpa kurungan sempit, penuh kasih sayang, dan terhubung langsung lewat WhatsApp.
            </p>

            {{-- Trust Badges Row --}}
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-xs font-semibold text-slate-600 mb-9">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-5 h-5 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center">✓</span>
                    Terverifikasi KTP/KTM
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-5 h-5 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center">✓</span>
                    100% Cage-Free di Rumah
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-5 h-5 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center">✓</span>
                    Update Foto &amp; Video Harian
                </span>
            </div>
        </div>

        {{-- 3-Photo Showcase Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 max-w-5xl mx-auto mb-8">
            <div class="relative rounded-2xl overflow-hidden shadow-md h-48 sm:h-56 group">
                <img
                    src="https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=800&q=80"
                    alt="Anjing bersantai di ruang keluarga"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                <span class="absolute bottom-3.5 left-3.5 px-3 py-1 rounded-full bg-white/90 backdrop-blur-xs text-[11px] font-bold text-slate-800">
                    Ruang Keluarga Hangat
                </span>
            </div>

            <div class="relative rounded-2xl overflow-hidden shadow-md h-48 sm:h-56 group">
                <img
                    src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=800&q=80"
                    alt="Kucing bermain bebas di dalam rumah"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                <span class="absolute bottom-3.5 left-3.5 px-3 py-1 rounded-full bg-white/90 backdrop-blur-xs text-[11px] font-bold text-slate-800">
                    Area Bermain Kucing Indoor
                </span>
            </div>

            <div class="relative rounded-2xl overflow-hidden shadow-md h-48 sm:h-56 group">
                <img
                    src="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=800&q=80"
                    alt="Pengasuh bermain dengan anabul di halaman"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                <span class="absolute bottom-3.5 left-3.5 px-3 py-1 rounded-full bg-white/90 backdrop-blur-xs text-[11px] font-bold text-slate-800">
                    Halaman Rumput Berpagar Aman
                </span>
            </div>
        </div>

        {{-- Floating Search & Filter Card --}}
        <div class="max-w-5xl mx-auto rounded-3xl bg-white p-5 sm:p-7 shadow-xl shadow-slate-200/60 border border-slate-100">
            <form action="{{ route('caretakers.index') }}" method="GET" class="space-y-5">
                <input type="hidden" name="layanan" id="heroLayananInput" value="MENGINAP">
                <input type="hidden" name="hewan" id="heroHewanInput" value="SEMUA">

                {{-- Top Tabs Row --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    {{-- Jenis Layanan Pills --}}
                    <div class="inline-flex p-1 rounded-full bg-slate-100">
                        <button
                            type="button"
                            id="tabMenginap"
                            onclick="setHeroLayanan('MENGINAP')"
                            class="px-4 py-1.5 rounded-full text-xs font-bold bg-orange-500 text-white shadow-xs transition cursor-pointer"
                        >
                            Menginap (Overnight)
                        </button>
                        <button
                            type="button"
                            id="tabDaycare"
                            onclick="setHeroLayanan('DAYCARE')"
                            class="px-4 py-1.5 rounded-full text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer"
                        >
                            Daycare (Harian)
                        </button>
                    </div>

                    {{-- Jenis Hewan Quick Pills --}}
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-400 hidden sm:inline">Anabul:</span>
                        <button
                            type="button"
                            onclick="setHeroHewan('SEMUA', this)"
                            class="hero-hewan-btn px-3 py-1 rounded-full text-xs font-bold bg-teal-500 text-white transition cursor-pointer"
                        >
                            Semua
                        </button>
                        <button
                            type="button"
                            onclick="setHeroHewan('Kucing', this)"
                            class="hero-hewan-btn px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer"
                        >
                            Kucing
                        </button>
                        <button
                            type="button"
                            onclick="setHeroHewan('Anjing', this)"
                            class="hero-hewan-btn px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer"
                        >
                            Anjing
                        </button>
                    </div>
                </div>

                {{-- Inputs Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <div class="md:col-span-4">
                        <label for="kecamatan" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Lokasi / Kecamatan Bandung
                        </label>
                        <select
                            id="kecamatan"
                            name="kecamatan"
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:bg-white focus:border-orange-500 outline-none"
                        >
                            <option value="">Semua Kecamatan di Bandung</option>
                            @foreach ($kecamatanList as $kec)
                                <option value="{{ $kec }}">{{ $kec }}, Bandung</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label for="max_tarif" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Maksimal Tarif / Hari
                        </label>
                        <select
                            id="max_tarif"
                            name="max_tarif"
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:bg-white focus:border-orange-500 outline-none"
                        >
                            <option value="">Semua Rentang Tarif</option>
                            <option value="65000">Maks. Rp 65.000 / hari</option>
                            <option value="85000">Maks. Rp 85.000 / hari</option>
                            <option value="120000">Maks. Rp 120.000 / hari</option>
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label for="tgl_titip" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Rencana Tanggal Titip
                        </label>
                        <input
                            type="date"
                            id="tgl_titip"
                            name="tgl_mulai"
                            min="{{ date('Y-m-d') }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:bg-white focus:border-orange-500 outline-none"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <button
                            type="submit"
                            class="w-full py-3.5 px-5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold shadow-lg shadow-orange-500/25 transition flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Cari
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
                    <span>Menampilkan hanya pengasuh terverifikasi KTP/KTM &amp; foto kelayakan rumah.</span>
                    <span class="hidden sm:inline font-semibold text-teal-600">Komisi transparan &amp; WhatsApp Direct Link</span>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- 2. VALUE PROPOSITION: MENGAPA ANABUL BERHAK BEBAS KANDANG --}}
<section id="keunggulan" class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-widest text-orange-500 mb-2">KEUNGGULAN PETPALS</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Mengapa Anabul Berhak Bebas Kandang?
                </h2>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 max-w-md">
                Kami mengganti sistem kandang besi konvensional dengan lingkungan rumah keluarga yang hangat dan terverifikasi di Bandung.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            {{-- Card 1 --}}
            <div class="rounded-3xl bg-[#F8FAFC] p-7 border border-slate-100 hover:border-teal-200 transition">
                <div class="w-12 h-12 rounded-2xl bg-teal-100 text-teal-600 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-2">Terverifikasi KTP/KTM &amp; Rumah</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Setiap calon pengasuh wajib mengunggah identitas resmi dan foto area rumah yang diperiksa langsung oleh Administrator sebelum muncul di katalog.
                </p>
                <span class="text-xs font-bold text-teal-700">✓ Standar Verifikasi Ketat</span>
            </div>

            {{-- Card 2 --}}
            <div class="rounded-3xl bg-[#F8FAFC] p-7 border border-slate-100 hover:border-orange-200 transition">
                <div class="w-12 h-12 rounded-2xl bg-orange-100 text-orange-500 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-2">Cage-Free 100% Bebas Kandang</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Anabul bebas bermain di ruang keluarga atau halaman berpagar aman, menjaga nafsu makan tetap stabil dan bebas stres selama ditinggal bepergian.
                </p>
                <span class="text-xs font-bold text-orange-600">✓ Lingkungan Bebas Stres</span>
            </div>

            {{-- Card 3 --}}
            <div class="rounded-3xl bg-[#F8FAFC] p-7 border border-slate-100 hover:border-sky-200 transition">
                <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-2">Koordinasi Langsung WhatsApp</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Setelah pembayaran diverifikasi Lunas, sistem otomatis membuat tautan WhatsApp terformat untuk serah terima dan laporan harian anabul.
                </p>
                <span class="text-xs font-bold text-sky-700">✓ Laporan Real-Time Harian</span>
            </div>
        </div>

        {{-- Bottom Guarantee Bar --}}
        <div class="rounded-2xl bg-orange-50/80 border border-orange-100 p-4 sm:p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-500 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs sm:text-sm font-bold text-slate-800">
                    Dukungan Pengasuh Pengganti (Backup) oleh tim operasional apabila terjadi pembatalan mendadak.
                </p>
            </div>
            <a href="{{ route('caretakers.index') }}" class="px-4 py-2 rounded-full bg-white text-xs font-bold text-slate-800 border border-slate-200 hover:border-orange-300 transition shrink-0">
                Jelajahi Katalog →
            </a>
        </div>
    </div>
</section>

{{-- 3. PENGASUH PILIHAN DI BANDUNG (DYNAMIC FROM DATABASE) --}}
<section class="py-16 sm:py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-widest text-teal-600 mb-2">PENGASUH TERVERIFIKASI</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Pengasuh Pilihan di Bandung
                </h2>
            </div>

            {{-- Filter Tabs Cepat --}}
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="filterHomeCards('ALL', this)" class="home-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-teal-600 text-white cursor-pointer">
                    Semua
                </button>
                <button type="button" onclick="filterHomeCards('Kucing', this)" class="home-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-teal-300 cursor-pointer">
                    Kucing
                </button>
                <button type="button" onclick="filterHomeCards('Anjing', this)" class="home-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-teal-300 cursor-pointer">
                    Anjing
                </button>
                <button type="button" onclick="filterHomeCards('FEATURED', this)" class="home-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-orange-300 cursor-pointer">
                    ★ Featured
                </button>
            </div>
        </div>

        @if ($featuredCaretakers->isEmpty())
            <div class="rounded-3xl bg-white p-10 text-center border border-slate-100">
                <p class="text-sm text-slate-500">Belum ada pengasuh terverifikasi yang tersedia saat ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10" id="homeCaretakerGrid">
                @foreach ($featuredCaretakers as $caretaker)
                    @php
                        $coverPhoto = $caretaker->photos->first()
                            ? asset('storage/' . $caretaker->photos->first()->foto_path)
                            : 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80';
                    @endphp
                    <article
                        data-hewan="{{ $caretaker->hewan_diterima }}"
                        data-featured="{{ $caretaker->is_featured ? '1' : '0' }}"
                        class="caretaker-home-card rounded-3xl bg-white overflow-hidden border border-slate-100 shadow-xs hover:shadow-lg transition-all flex flex-col justify-between"
                    >
                        <div>
                            {{-- Foto Rumah / Pengasuh --}}
                            <div class="relative h-52 overflow-hidden bg-slate-100">
                                <img
                                    src="{{ $coverPhoto }}"
                                    alt="Rumah penitipan {{ $caretaker->user->nama }}"
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                >
                                <div class="absolute top-3.5 left-3.5 flex flex-wrap gap-1.5">
                                    @if ($caretaker->is_featured)
                                        <span class="px-3 py-1 rounded-full bg-orange-500 text-white text-[11px] font-bold shadow-xs">
                                            ★ Featured
                                        </span>
                                    @endif
                                    <span class="px-3 py-1 rounded-full bg-teal-600/95 text-white text-[11px] font-bold shadow-xs">
                                        ✓ Terverifikasi
                                    </span>
                                </div>

                                <div class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-white/95 text-xs font-extrabold text-slate-800 shadow-xs">
                                    <span class="text-orange-500">★</span> {{ number_format($caretaker->rating_rata, 1) }}
                                </div>
                            </div>

                            {{-- Detail Kartu --}}
                            <div class="p-6">
                                <div class="flex items-start justify-between gap-2 mb-2">
                                    <div>
                                        <h3 class="text-lg font-extrabold text-slate-900">{{ $caretaker->user->nama }}</h3>
                                        <p class="text-xs text-slate-500 flex items-center gap-1 mt-0.5">
                                            <svg class="w-3.5 h-3.5 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                            </svg>
                                            Kec. {{ $caretaker->kecamatan }}, {{ $caretaker->kota }}
                                        </p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-600 text-[11px] font-bold">
                                        Cage-Free
                                    </span>
                                </div>

                                {{-- Badges Hewan & Layanan --}}
                                <div class="flex flex-wrap gap-1.5 my-3">
                                    @foreach (explode(',', $caretaker->hewan_diterima) as $hewan)
                                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[11px] font-semibold">
                                            {{ trim($hewan) }}
                                        </span>
                                    @endforeach
                                    @foreach (explode(',', $caretaker->jenis_layanan) as $layanan)
                                        <span class="px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700 text-[11px] font-semibold">
                                            {{ ucfirst(strtolower(trim($layanan))) }}
                                        </span>
                                    @endforeach
                                </div>

                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $caretaker->bio }}
                                </p>
                            </div>
                        </div>

                        {{-- Footer Harga & CTA --}}
                        <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                                <span class="text-base font-extrabold text-slate-900">
                                    Rp {{ number_format($caretaker->tarif_harian, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-slate-500">/hari</span>
                            </div>

                            <a
                                href="{{ route('caretakers.index', ['kecamatan' => $caretaker->kecamatan]) }}"
                                class="px-4 py-2 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-sm transition"
                            >
                                Lihat Profil
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="text-center">
            <a
                href="{{ route('caretakers.index') }}"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white hover:bg-slate-50 text-slate-800 text-xs sm:text-sm font-bold border border-slate-200 shadow-xs transition"
            >
                Lihat Semua Pengasuh Terverifikasi di Bandung
                <span>→</span>
            </a>
        </div>
    </div>
</section>

{{-- 4. CARA KERJA: 4 LANGKAH MUDAH --}}
<section id="cara-kerja" class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-extrabold uppercase tracking-widest text-orange-500 mb-2">ALUR PENITIPAN</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-3">
                Cara Kerja: 4 Langkah Mudah
            </h2>
            <p class="text-xs sm:text-sm text-slate-500">
                Dari pencarian pengasuh hingga serah terima anabul dirancang ringkas, transparan, dan terpantau.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="rounded-3xl bg-[#F8FAFC] p-6 border border-slate-100">
                <div class="flex items-center justify-between mb-5">
                    <span class="text-2xl font-extrabold text-slate-300">01</span>
                    <span class="w-9 h-9 rounded-xl bg-orange-100 text-orange-500 flex items-center justify-center font-bold">1</span>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 mb-2">Cari Pengasuh</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Filter pengasuh terverifikasi di kecamatan Bandung sesuai tarif, jenis hewan, dan layanan.
                </p>
            </div>

            <div class="rounded-3xl bg-[#F8FAFC] p-6 border border-slate-100">
                <div class="flex items-center justify-between mb-5">
                    <span class="text-2xl font-extrabold text-slate-300">02</span>
                    <span class="w-9 h-9 rounded-xl bg-teal-100 text-teal-600 flex items-center justify-center font-bold">2</span>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 mb-2">Ajukan Reservasi</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Pilih profil hewan, rentang tanggal titip, dan tulis instruksi khusus pakan atau obat.
                </p>
            </div>

            <div class="rounded-3xl bg-[#F8FAFC] p-6 border border-slate-100">
                <div class="flex items-center justify-between mb-5">
                    <span class="text-2xl font-extrabold text-slate-300">03</span>
                    <span class="w-9 h-9 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center font-bold">3</span>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 mb-2">Bayar &amp; Verifikasi</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Setelah pengasuh menyetujui pesanan, unggah bukti Transfer atau QRIS untuk verifikasi Admin.
                </p>
            </div>

            <div class="rounded-3xl bg-[#F8FAFC] p-6 border border-slate-100">
                <div class="flex items-center justify-between mb-5">
                    <span class="text-2xl font-extrabold text-slate-300">04</span>
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">4</span>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 mb-2">Koordinasi WhatsApp</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Gunakan tautan WhatsApp Direct Link otomatis untuk serah terima dan laporan harian anabul.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- 5. KOMUNITAS PECINTA ANABUL BANDUNG --}}
<section class="py-16 sm:py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-extrabold uppercase tracking-widest text-teal-600 mb-2">BERGABUNG BERSAMA KAMI</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-3">
                Komunitas Pecinta Anabul Bandung
            </h2>
            <p class="text-xs sm:text-sm text-slate-500">
                Ekosistem saling percaya antara pemilik hewan dan keluarga asuh di seluruh penjuru Bandung.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Card Pemilik --}}
            <div class="rounded-3xl bg-white p-7 border border-slate-100 shadow-xs flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-[11px] font-extrabold mb-4">
                        UNTUK PEMILIK HEWAN
                    </span>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-3">Tenang Saat Kuliah &amp; Bepergian</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-5">
                        Simpan rekam vaksin, jadwal makan, dan karakter khusus anabul dalam satu profil untuk pemesanan berikutnya yang lebih cepat.
                    </p>
                </div>
                <a href="{{ route('caretakers.index') }}" class="w-full py-3 px-5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold text-center transition">
                    Cari Pengasuh Sekarang →
                </a>
            </div>

            {{-- Card Pengasuh --}}
            <div class="rounded-3xl bg-white p-7 border border-teal-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-teal-50 text-teal-700 text-[11px] font-extrabold mb-4">
                        JADI PENGASUH (HOST)
                    </span>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-3">Buka Penitipan Rumahan di Rumahmu</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-5">
                        Atur tarif harian sendiri, pilih jenis hewan yang diterima, dan kelola jadwal masuk dengan fleksibel dari rumah Anda di Bandung.
                    </p>
                </div>
                <a href="{{ route('register', ['role' => 'PENGASUH']) }}" class="w-full py-3 px-5 rounded-full bg-teal-500 hover:bg-teal-600 text-white text-xs font-bold text-center shadow-md shadow-teal-500/20 transition">
                    Daftar Jadi Pengasuh →
                </a>
            </div>

            {{-- Card Keamanan --}}
            <div class="rounded-3xl bg-white p-7 border border-slate-100 shadow-xs flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-orange-50 text-orange-600 text-[11px] font-extrabold mb-4">
                        KEAMANAN TERJAMIN
                    </span>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-3">Verifikasi Identitas &amp; Ulasan Asli</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-5">
                        Ulasan hanya dapat ditulis oleh pemilik hewan setelah status penitipan selesai (Completed), menjamin rating yang objektif.
                    </p>
                </div>
                <a href="{{ route('register') }}" class="w-full py-3 px-5 rounded-full bg-orange-50 hover:bg-orange-100 text-orange-600 text-xs font-bold text-center transition">
                    Buat Akun Gratis →
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 6. TESTIMONI: KATA PET PARENTS BANDUNG --}}
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-widest text-orange-500 mb-2">ULASAN TERVERIFIKASI</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Kata Pet Parents Bandung
                </h2>
            </div>
            <div class="text-xs sm:text-sm font-bold text-slate-700">
                <span class="text-orange-500">★★★★★</span> 4.9/5 dari 1.400+ penitipan selesai
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($reviews as $review)
                <div class="rounded-3xl bg-[#F8FAFC] p-7 border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="text-orange-500 text-sm mb-3">
                            {{ str_repeat('★', $review->rating) }}
                        </div>
                        <p class="text-sm text-slate-700 leading-relaxed mb-5">
                            "{{ $review->ulasan }}"
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-200/60">
                        <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-700 font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr($review->booking->owner->nama, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">{{ $review->booking->owner->nama }}</p>
                            <p class="text-[11px] text-slate-500">Pemilik {{ $review->booking->pet->nama }} ({{ $review->booking->pet->spesies }})</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl bg-[#F8FAFC] p-7 border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="text-orange-500 text-sm mb-3">★★★★★</div>
                        <p class="text-sm text-slate-700 leading-relaxed mb-5">
                            "Baru pertama kali nitipin Mochi tanpa kandang di daerah Buah Batu. Pengasuhnya telaten banget kirim video tiap pagi dan sore lewat WhatsApp!"
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-200/60">
                        <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-700 font-bold text-xs flex items-center justify-center">AP</div>
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">Akmal Palqah</p>
                            <p class="text-[11px] text-slate-500">Pemilik Mochi • Buah Batu, Bandung</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl bg-[#F8FAFC] p-7 border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="text-orange-500 text-sm mb-3">★★★★★</div>
                        <p class="text-sm text-slate-700 leading-relaxed mb-5">
                            "Biasanya kalau masuk pet hotel biasa anjingku langsung mogok makan karena stres lihat kandang. Di PetPals dia malah betah main di halaman rumput."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-200/60">
                        <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-700 font-bold text-xs flex items-center justify-center">KR</div>
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">Kiara Evi</p>
                            <p class="text-[11px] text-slate-500">Pemilik Bruno • Dago, Bandung</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl bg-[#F8FAFC] p-7 border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="text-orange-500 text-sm mb-3">★★★★★</div>
                        <p class="text-sm text-slate-700 leading-relaxed mb-5">
                            "Alur reservasinya jelas, biaya dihitung transparan di awal, dan instruksi pemberian vitamin kucingku diikuti persis sesuai catatan."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-200/60">
                        <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 font-bold text-xs flex items-center justify-center">SH</div>
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">Sheva Haizatul</p>
                            <p class="text-[11px] text-slate-500">Pemilik Cleo • Lengkong, Bandung</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 7. DARK CTA BANNER --}}
<section class="pb-16 sm:pb-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-slate-900 p-8 sm:p-12 lg:p-14 text-white">
            <div class="relative z-10 max-w-2xl">
                <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-orange-300 text-xs font-bold mb-4">
                    SIAP MENITIPKAN ANABUL?
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight tracking-tight mb-4">
                    Liburan Tenang, Anabul Senang Tanpa Rasa Terkurung.
                </h2>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-7">
                    Temukan keluarga asuh terverifikasi KTP/KTM di sekitar Bandung sekarang dan pantau keseharian si bulu secara langsung.
                </p>
                <div class="flex flex-wrap items-center gap-3.5">
                    <a href="{{ route('caretakers.index') }}" class="px-6 py-3.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold shadow-lg shadow-orange-500/30 transition">
                        Cari Pengasuh Sekarang
                    </a>
                    <a href="{{ route('register', ['role' => 'PENGASUH']) }}" class="px-6 py-3.5 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs sm:text-sm font-bold border border-white/15 transition">
                        Daftar sebagai Pengasuh
                    </a>
                </div>
            </div>

            {{-- Decorative Gradient Glow --}}
            <div class="pointer-events-none absolute -right-20 -bottom-24 w-96 h-96 rounded-full bg-orange-500/20 blur-3xl"></div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function setHeroLayanan(layanan) {
        document.getElementById('heroLayananInput').value = layanan;
        const tabMenginap = document.getElementById('tabMenginap');
        const tabDaycare = document.getElementById('tabDaycare');

        const active = ['bg-orange-500', 'text-white', 'shadow-xs'];
        const inactive = ['text-slate-600', 'hover:text-slate-900'];

        if (layanan === 'MENGINAP') {
            tabMenginap.classList.add(...active);
            tabMenginap.classList.remove(...inactive);
            tabDaycare.classList.remove(...active);
            tabDaycare.classList.add(...inactive);
        } else {
            tabDaycare.classList.add(...active);
            tabDaycare.classList.remove(...inactive);
            tabMenginap.classList.remove(...active);
            tabMenginap.classList.add(...inactive);
        }
    }

    function setHeroHewan(hewan, btnElement) {
        document.getElementById('heroHewanInput').value = hewan;
        document.querySelectorAll('.hero-hewan-btn').forEach(btn => {
            btn.classList.remove('bg-teal-500', 'text-white');
            btn.classList.add('bg-slate-100', 'text-slate-600');
        });
        btnElement.classList.remove('bg-slate-100', 'text-slate-600');
        btnElement.classList.add('bg-teal-500', 'text-white');
    }

    function filterHomeCards(filter, btnElement) {
        document.querySelectorAll('.home-filter-btn').forEach(btn => {
            btn.classList.remove('bg-teal-600', 'text-white');
            btn.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
        });
        btnElement.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
        btnElement.classList.add('bg-teal-600', 'text-white');

        document.querySelectorAll('.caretaker-home-card').forEach(card => {
            const hewan = card.dataset.hewan || '';
            const isFeatured = card.dataset.featured === '1';

            if (filter === 'ALL') {
                card.style.display = 'flex';
            } else if (filter === 'FEATURED') {
                card.style.display = isFeatured ? 'flex' : 'none';
            } else {
                card.style.display = hewan.includes(filter) ? 'flex' : 'none';
            }
        });
    }
</script>
@endpush