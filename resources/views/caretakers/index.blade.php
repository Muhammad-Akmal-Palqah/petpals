@extends('layouts.app')

@section('title', 'Cari Pengasuh Rumahan Bebas Kandang di Bandung — PetPals')

@section('content')
{{-- Top Trust Strip --}}
<div class="bg-[#EDF8F6] border-b border-teal-100/80 py-2.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-2 text-[11px] sm:text-xs font-semibold text-teal-900">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-teal-500 shrink-0"></span>
            <span>Penitipan Bebas Kandang Resmi Wilayah Bandung Raya</span>
        </div>
        <div class="hidden md:flex items-center gap-6 text-teal-800">
            <span>✓ 100% Cage-Free Guarantee</span>
            <span>✓ Termasuk Proteksi Asuransi Medis Anabul</span>
            <span>✓ Update Foto &amp; Video Berkala Tiap 3 Jam</span>
        </div>
    </div>
</div>

@if ($caretakers->isEmpty())
    {{-- ================================================================= --}}
    {{-- EMPTY STATE: HASIL PENCARIAN KOSONG                               --}}
    {{-- ================================================================= --}}
    <section class="py-8 sm:py-12 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Active Filter Summary Bar --}}
            <div class="rounded-2xl bg-white p-4 border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    @if (request('kecamatan'))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-orange-50 text-orange-700 text-xs font-bold border border-orange-200/70">
                            Lokasi: {{ request('kecamatan') }}
                        </span>
                    @endif
                    @if (request('tgl_mulai'))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                            Mulai: {{ \Carbon\Carbon::parse(request('tgl_mulai'))->translatedFormat('d M Y') }}
                        </span>
                    @endif
                    @if (request('hewan') && request('hewan') !== 'SEMUA')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-50 text-teal-700 text-xs font-bold border border-teal-200/70">
                            Jenis: {{ request('hewan') }}
                        </span>
                    @endif
                    @if (request('max_tarif'))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-50 text-sky-700 text-xs font-bold">
                            Maks Rp {{ number_format((float) request('max_tarif'), 0, ',', '.') }}/hari
                        </span>
                    @endif
                    @if (!request()->anyFilled(['kecamatan', 'tgl_mulai', 'hewan', 'max_tarif', 'q', 'layanan']))
                        <span class="text-xs font-semibold text-slate-500">Menampilkan semua kriteria pencarian</span>
                    @endif
                </div>

                <a href="{{ route('caretakers.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Reset Semua Filter
                </a>
            </div>

            {{-- Main Empty State Card --}}
            <div class="rounded-3xl bg-white p-6 sm:p-10 border border-slate-100 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-7 items-center">
                <div class="lg:col-span-5 relative rounded-2xl overflow-hidden h-60 sm:h-72 bg-orange-50">
                    <img
                        src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80"
                        alt="Mencari pengasuh di Bandung"
                        class="w-full h-full object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-transparent to-transparent"></div>
                    <div class="absolute bottom-3 left-3 right-3 rounded-xl bg-white/95 backdrop-blur-xs p-3 flex items-center gap-3 shadow-sm">
                        <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">Sedang Menelusuri Kawasan...</p>
                            <p class="text-[11px] text-slate-500">0 Pengasuh cocok dengan filter spesifik ini</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-[11px] font-extrabold">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        HASIL PENCARIAN NIHIL
                    </span>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                        Pengasuh Tidak Ditemukan untuk Kriteria Ini
                    </h1>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Belum ada pengasuh rumahan bebas kandang yang memiliki slot atau kriteria tepat seperti filter yang Anda pilih. Coba perluas wilayah pencarian ke seluruh Kota Bandung atau atur ulang batas tarif harian.
                    </p>

                    <div class="rounded-2xl bg-[#EDF8F6] border border-teal-100 p-4 flex items-start gap-3">
                        <span class="w-7 h-7 rounded-full bg-teal-600 text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">i</span>
                        <div>
                            <p class="text-xs font-extrabold text-teal-950">Saran Penyesuaian Pencarian</p>
                            <p class="text-[11px] sm:text-xs text-teal-800 mt-0.5 leading-relaxed">
                                Banyak pengasuh terverifikasi dengan halaman luas tersedia di area Dago, Sukajadi, Buah Batu, dan Setiabudi (15–20 menit dari pusat kota).
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                        <a href="{{ route('caretakers.index') }}" class="px-6 py-3 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold text-center shadow-md shadow-orange-500/20 transition">
                            Reset Filter Pencarian
                        </a>
                        <a href="{{ route('caretakers.index', ['hewan' => request('hewan', 'SEMUA')]) }}" class="px-6 py-3 rounded-full bg-teal-700 hover:bg-teal-800 text-white text-xs sm:text-sm font-bold text-center transition">
                            Perluas Radius ke Seluruh Bandung (+10 km)
                        </a>
                    </div>

                    <div>
                        <a href="https://wa.me/6281200000001?text={{ urlencode('Halo Tim Concierge PetPals Bandung, saya butuh bantuan mencarikan pengasuh anabul bebas kandang.') }}" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold text-teal-700 hover:text-teal-800">
                            <span>Hubungi PetPals Concierge (Bantuan Carikan Manual via WhatsApp)</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Alternative Caretakers Section --}}
            @if ($alternativeCaretakers->isNotEmpty())
                <div class="pt-4">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-teal-600 mb-1">ALTERNATIF TERDEKAT TERSEDIA</p>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Rekomendasi Pengasuh di Wilayah Bandung</h2>
                        </div>
                        <a href="{{ route('caretakers.index') }}" class="text-xs font-bold text-orange-500 hover:underline">
                            Lihat Semua Pengasuh Bandung →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach ($alternativeCaretakers as $alt)
                            @php
                                $altPhoto = $alt->photos->first()
                                    ? asset('storage/' . $alt->photos->first()->foto_path)
                                    : 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80';
                            @endphp
                            <div class="rounded-3xl bg-white border border-slate-100 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between">
                                <div>
                                    <div class="relative h-44 bg-slate-100">
                                        <img src="{{ $altPhoto }}" alt="{{ $alt->user->nama }}" class="w-full h-full object-cover">
                                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-teal-600 text-white text-[10px] font-bold">
                                            ✓ Host Terverifikasi
                                        </span>
                                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-white/95 text-[11px] font-extrabold text-slate-800">
                                            ★ {{ number_format($alt->rating_rata, 1) }}
                                        </span>
                                    </div>
                                    <div class="p-5">
                                        <h3 class="text-base font-extrabold text-slate-900">{{ $alt->user->nama }}</h3>
                                        <p class="text-xs text-slate-500 mt-0.5 mb-3">{{ $alt->kecamatan }}, {{ $alt->kota }}</p>
                                        <div class="flex flex-wrap gap-1.5">
                                            <span class="px-2.5 py-0.5 rounded-md bg-teal-50 text-teal-700 text-[11px] font-semibold">Bebas Kandang</span>
                                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">{{ $alt->hewan_diterima }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                                    <div>
                                        <span class="text-[10px] text-slate-400 block">Mulai dari</span>
                                        <span class="text-sm font-extrabold text-slate-900">Rp {{ number_format($alt->tarif_harian, 0, ',', '.') }}</span>
                                        <span class="text-[11px] text-slate-500">/hari</span>
                                    </div>
                                    <a href="{{ route('caretakers.show', $alt) }}" class="px-4 py-2 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold transition">
                                        Lihat Profil
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@else
    {{-- ================================================================= --}}
    {{-- MAIN CATALOG VIEW (SIDEBAR FILTER + LISTING CARDS)                --}}
    {{-- ================================================================= --}}
    <section class="py-6 sm:py-10 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Mobile Filter Trigger Bar (Hanya tampil di HP / Tablet < lg) --}}
            <div class="lg:hidden flex items-center justify-between gap-2.5 mb-4">
                <button
                    type="button"
                    onclick="toggleMobileFilter(true)"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-white border border-slate-200 text-xs font-extrabold text-slate-800 shadow-xs active:scale-[0.99]"
                >
                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <span>Filter Pengasuh</span>
                    @php
                        $activeFilterCount = collect(['kecamatan', 'hewan', 'max_tarif', 'layanan', 'q'])->filter(fn($k) => request()->filled($k) && request($k) !== 'SEMUA')->count();
                    @endphp
                    @if ($activeFilterCount > 0)
                        <span class="px-2 py-0.5 rounded-full bg-orange-500 text-white text-[10px]">{{ $activeFilterCount }}</span>
                    @endif
                </button>

                <form action="{{ route('caretakers.index') }}" method="GET" class="shrink-0">
                    @foreach (request()->except('sort') as $key => $val)
                        @if (is_scalar($val))
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endif
                    @endforeach
                    <select name="sort" onchange="this.form.submit()" class="px-3.5 py-3 rounded-2xl bg-white border border-slate-200 text-xs font-bold text-slate-700 outline-none shadow-xs">
                        <option value="rekomendasi" @selected(request('sort') === 'rekomendasi')>Terbaik</option>
                        <option value="termurah" @selected(request('sort') === 'termurah')>Termurah</option>
                        <option value="rating" @selected(request('sort') === 'rating')>Rating ★</option>
                    </select>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
                {{-- ========================================================= --}}
                {{-- LEFT SIDEBAR FILTER (Desktop Sticky + Mobile Slide-Over)  --}}
                {{-- ========================================================= --}}
                <div id="filterBackdrop" onclick="toggleMobileFilter(false)" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden"></div>

                <aside
                    id="filterSidebar"
                    class="fixed inset-y-0 left-0 z-50 w-[86%] max-w-sm bg-white lg:bg-transparent overflow-y-auto lg:overflow-visible p-5 lg:p-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 lg:static lg:w-auto lg:max-w-none lg:col-span-3 space-y-5"
                >
                    <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-xs space-y-5">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                    </svg>
                                </span>
                                <h2 class="text-sm font-extrabold text-slate-900">Filter Pengasuh</h2>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('caretakers.index') }}" class="text-[11px] font-bold text-orange-500 hover:underline">Reset Filter</a>
                                <button type="button" onclick="toggleMobileFilter(false)" class="lg:hidden p-1 rounded-lg text-slate-400 hover:bg-slate-100">✕</button>
                            </div>
                        </div>

                        <form action="{{ route('caretakers.index') }}" method="GET" class="space-y-5">
                            @if (request('q'))
                                <input type="hidden" name="q" value="{{ request('q') }}">
                            @endif

                            {{-- Wilayah Bandung --}}
                            <div>
                                <label class="block text-xs font-extrabold text-slate-800 mb-2">Wilayah Bandung</label>
                                <select name="kecamatan" class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 text-xs font-bold text-slate-800 outline-none focus:border-orange-500">
                                    <option value="">Semua Wilayah Bandung</option>
                                    @foreach ($kecamatanList as $kec)
                                        <option value="{{ $kec }}" @selected(request('kecamatan') === $kec)>{{ $kec }}</option>
                                    @endforeach
                                </select>

                                {{-- Quick Area Pills --}}
                                <div class="flex flex-wrap gap-1.5 mt-2.5">
                                    @foreach (['Dago', 'Sukajadi', 'Buah Batu', 'Antapani', 'Setiabudi'] as $area)
                                        <a
                                            href="{{ route('caretakers.index', array_merge(request()->except('page'), ['kecamatan' => $area])) }}"
                                            class="px-2.5 py-1 rounded-full text-[10px] font-bold transition {{ str_contains((string) request('kecamatan'), $area) ? 'bg-orange-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-orange-50 hover:text-orange-600' }}"
                                        >
                                            {{ $area }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Tipe Penitipan --}}
                            <div class="pt-4 border-t border-slate-100">
                                <label class="block text-xs font-extrabold text-slate-800 mb-2.5">Tipe Penitipan</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="layanan" value="DAYCARE" class="peer sr-only" @checked(request('layanan') === 'DAYCARE')>
                                        <div class="rounded-xl border border-slate-200 p-2.5 peer-checked:border-orange-500 peer-checked:bg-orange-50/70 transition">
                                            <p class="text-xs font-extrabold text-slate-800">Daycare</p>
                                            <p class="text-[10px] text-slate-500">Penitipan Siang</p>
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="layanan" value="MENGINAP" class="peer sr-only" @checked(request('layanan') === 'MENGINAP')>
                                        <div class="rounded-xl border border-slate-200 p-2.5 peer-checked:border-orange-500 peer-checked:bg-orange-50/70 transition">
                                            <p class="text-xs font-extrabold text-slate-800">Menginap 24J</p>
                                            <p class="text-[10px] text-slate-500">Boarding Rumahan</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- Jenis Anabul --}}
                            <div class="pt-4 border-t border-slate-100">
                                <label class="block text-xs font-extrabold text-slate-800 mb-2.5">Jenis Anabul</label>
                                <div class="space-y-2">
                                    @foreach ([
                                        'SEMUA' => ['Semua Anabul', 'Kucing & Anjing rumahan'],
                                        'Kucing' => ['Kucing Rumahan', 'Semua ras domestik & ras murni'],
                                        'Anjing' => ['Anjing Kecil & Sedang', 'Golden, Corgi, Poodle, Shih Tzu']
                                    ] as $val => [$title, $desc])
                                        <label class="flex items-start gap-2.5 p-2.5 rounded-xl border border-slate-100 hover:bg-slate-50 cursor-pointer">
                                            <input
                                                type="radio"
                                                name="hewan"
                                                value="{{ $val }}"
                                                @checked((request('hewan', 'SEMUA')) === $val)
                                                class="mt-0.5 accent-orange-500"
                                            >
                                            <div>
                                                <p class="text-xs font-bold text-slate-800">{{ $title }}</p>
                                                <p class="text-[10px] text-slate-500">{{ $desc }}</p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Tarif Harian --}}
                            <div class="pt-4 border-t border-slate-100">
                                <div class="flex items-center justify-between mb-2">
                                    <label for="maxTarifRange" class="text-xs font-extrabold text-slate-800">Maks. Tarif Harian</label>
                                    <span id="maxTarifLabel" class="text-xs font-extrabold text-orange-600">
                                        Rp {{ number_format((float) request('max_tarif', 200000), 0, ',', '.') }}
                                    </span>
                                </div>
                                <input
                                    type="range"
                                    id="maxTarifRange"
                                    name="max_tarif"
                                    min="50000"
                                    max="250000"
                                    step="5000"
                                    value="{{ request('max_tarif', 200000) }}"
                                    oninput="document.getElementById('maxTarifLabel').textContent = 'Rp ' + Number(this.value).toLocaleString('id-ID')"
                                    class="w-full accent-orange-500 cursor-pointer"
                                >
                                <div class="flex justify-between text-[10px] text-slate-400 font-semibold mt-1">
                                    <span>Rp 50.000</span>
                                    <span>Rp 250.000</span>
                                </div>
                            </div>

                            {{-- Fasilitas & Standar Khusus --}}
                            <div class="pt-4 border-t border-slate-100">
                                <label class="block text-xs font-extrabold text-slate-800 mb-2.5">Fasilitas &amp; Standar</label>
                                <div class="space-y-2 text-xs text-slate-700">
                                    @foreach ([
                                        'Halaman' => 'Halaman Rumput Berpagar Aman',
                                        'AC' => 'Full AC & Air Purifier 24 Jam',
                                        'Vet' => 'Pengalaman Medis / Vet Nurse',
                                    ] as $fVal => $fLabel)
                                        <label class="flex items-center gap-2.5 cursor-pointer">
                                            <input
                                                type="checkbox"
                                                name="fasilitas[]"
                                                value="{{ $fVal }}"
                                                @checked(in_array($fVal, (array) request('fasilitas', [])))
                                                class="rounded accent-orange-500"
                                            >
                                            <span>{{ $fLabel }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-md shadow-orange-500/20 transition cursor-pointer">
                                Terapkan Filter
                            </button>
                        </form>
                    </div>

                    {{-- Peta Lokasi Anabul Preview Card (Desktop) --}}
                    <div class="hidden lg:block rounded-3xl bg-white p-4 border border-slate-100 shadow-xs space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold text-slate-800">Peta Lokasi Anabul</span>
                            <span class="text-[10px] font-bold text-teal-600">Bandung Raya</span>
                        </div>
                        <div class="relative rounded-2xl overflow-hidden h-32 bg-teal-50 border border-teal-100 flex items-center justify-center">
                            <div class="text-center p-3">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-500 text-white text-xs font-bold shadow-sm mb-1.5">📍</span>
                                <p class="text-xs font-extrabold text-slate-800">{{ $caretakers->total() }} Titik Host Aktif</p>
                                <p class="text-[10px] text-slate-500">Dago • Sukajadi • Buah Batu</p>
                            </div>
                        </div>
                    </div>
                </aside>

                {{-- ========================================================= --}}
                {{-- RIGHT MAIN CONTENT                                        --}}
                {{-- ========================================================= --}}
                <div class="lg:col-span-9 space-y-6">
                    {{-- Search Bar & Header --}}
                    <div class="rounded-3xl bg-white p-5 sm:p-6 border border-slate-100 shadow-xs space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-extrabold uppercase tracking-wider text-teal-600 mb-1">• HASIL PENCARIAN TERKINI</p>
                                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                                    Ditemukan {{ $caretakers->total() }} Pengasuh Terverifikasi di Bandung
                                </h1>
                            </div>

                            <form action="{{ route('caretakers.index') }}" method="GET" class="hidden lg:flex items-center gap-2 shrink-0">
                                @foreach (request()->except('sort') as $key => $val)
                                    @if (is_scalar($val))
                                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                    @endif
                                @endforeach
                                <span class="text-xs text-slate-400 font-semibold">Urutkan:</span>
                                <select name="sort" onchange="this.form.submit()" class="rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-xs font-bold text-slate-800 outline-none cursor-pointer">
                                    <option value="rekomendasi" @selected(request('sort') === 'rekomendasi')>Rekomendasi Terbaik</option>
                                    <option value="termurah" @selected(request('sort') === 'termurah')>Tarif Terendah</option>
                                    <option value="rating" @selected(request('sort') === 'rating')>Rating Tertinggi</option>
                                </select>
                            </form>
                        </div>

                        {{-- Search Input Bar --}}
                        <form action="{{ route('caretakers.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
                            @foreach (request()->except(['q', 'page']) as $key => $val)
                                @if (is_scalar($val))
                                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                @endif
                            @endforeach
                            <div class="relative flex-1">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input
                                    type="text"
                                    name="q"
                                    value="{{ request('q') }}"
                                    placeholder="Cari nama pengasuh, jalan, atau kecamatan di Bandung..."
                                    class="w-full rounded-2xl bg-slate-50 border border-slate-200 pl-10 pr-4 py-2.5 text-xs sm:text-sm font-medium text-slate-800 outline-none focus:border-orange-500 focus:bg-white transition"
                                >
                            </div>
                            <button type="submit" class="px-5 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer shrink-0">
                                Cari
                            </button>
                        </form>
                    </div>

                    {{-- Grid Kartu Pengasuh --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach ($caretakers as $caretaker)
                            @php
                                $photoUrl = $caretaker->photos->first()
                                    ? asset('storage/' . $caretaker->photos->first()->foto_path)
                                    : 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80';
                            @endphp
                            <article class="rounded-3xl bg-white border {{ $caretaker->is_featured ? 'border-orange-200/80' : 'border-slate-100' }} overflow-hidden shadow-xs hover:shadow-lg transition-all flex flex-col justify-between">
                                <div>
                                    {{-- Cover Image --}}
                                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                                        <img
                                            src="{{ $photoUrl }}"
                                            alt="{{ $caretaker->user->nama }}"
                                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                        >
                                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                            @if ($caretaker->is_featured)
                                                <span class="px-2.5 py-1 rounded-full bg-orange-500 text-white text-[10px] font-bold shadow-xs">
                                                    ★ Featured Caretaker
                                                </span>
                                            @endif
                                            <span class="px-2.5 py-1 rounded-full bg-teal-600/95 text-white text-[10px] font-bold shadow-xs">
                                                100% Cage-Free
                                            </span>
                                        </div>

                                        <div class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/75 backdrop-blur-xs text-white text-[10px] font-semibold">
                                            📍 {{ $caretaker->kecamatan }}, Bandung
                                        </div>

                                        <div class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-white/95 text-[11px] font-extrabold text-slate-800 shadow-xs">
                                            <span class="text-orange-500">★</span> {{ number_format($caretaker->rating_rata, 1) }}
                                            <span class="text-slate-400 font-medium">({{ $caretaker->reviews_count ?? 0 }} ulasan)</span>
                                        </div>
                                    </div>

                                    {{-- Card Body --}}
                                    <div class="p-5">
                                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">{{ $caretaker->user->nama }}</h2>
                                        <p class="text-[11px] font-semibold text-teal-700 mt-0.5 mb-2.5">
                                            ✓ Host Terverifikasi KTP/KTM • {{ $caretaker->alamat }}
                                        </p>
                                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-2 mb-3.5">
                                            {{ $caretaker->deskripsi ?: ($caretaker->bio ?? 'Rumah asri bebas kandang dengan pengawasan penuh kasih sayang, sirkulasi udara segar, serta laporan foto & video rutin via WhatsApp.') }}
                                        </p>

                                        {{-- Facility & Pet Tags --}}
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach (explode(',', $caretaker->hewan_diterima) as $hewan)
                                                <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-[11px] font-bold">
                                                    🐾 {{ trim($hewan) }}
                                                </span>
                                            @endforeach
                                            @foreach (explode(',', $caretaker->jenis_layanan) as $layanan)
                                                <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 text-[11px] font-bold">
                                                    {{ ucfirst(strtolower(trim($layanan))) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                {{-- Card Footer --}}
                                <div class="px-5 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <span class="text-[10px] text-slate-400 block">Mulai dari</span>
                                        <span class="text-base sm:text-lg font-extrabold text-slate-900">
                                            Rp {{ number_format($caretaker->tarif_harian, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xs text-slate-500">/hari</span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('caretakers.show', $caretaker) }}" class="px-3.5 py-2.5 rounded-full bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold border border-slate-200 transition">
                                            Lihat Profil
                                        </a>
                                        <a href="{{ route('caretakers.show', $caretaker) }}#bookingFormCard" class="px-4 py-2.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-xs transition">
                                            Ajukan Penitipan →
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- Standar Kenyamanan Banner --}}
                    <div class="rounded-3xl bg-[#EDF8F6] border border-teal-100 p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-2xl bg-teal-600 text-white flex items-center justify-center shrink-0 font-bold">
                                ✓
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-teal-950">Standar Kenyamanan Bebas Kandang PetPals Bandung</h3>
                                <p class="text-xs text-teal-800 mt-1 leading-relaxed">
                                    Seluruh pengasuh wajib melewati audit kebersihan rumah, verifikasi KTP/KTM, serta sesi uji keramahan anabul sebelum diizinkan menerima reservasi.
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('home') }}#keunggulan" class="w-full sm:w-auto text-center px-4 py-2.5 rounded-full bg-white hover:bg-teal-50 text-teal-900 text-xs font-bold border border-teal-200 transition shrink-0">
                            Pelajari Standar Mutu
                        </a>
                    </div>

                    {{-- Pagination --}}
                    <div class="pt-2">
                        {{ $caretakers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
@endsection

@push('scripts')
<script>
    function toggleMobileFilter(open) {
        const sidebar = document.getElementById('filterSidebar');
        const backdrop = document.getElementById('filterBackdrop');
        if (!sidebar || !backdrop) return;

        if (open) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }
</script>
@endpush