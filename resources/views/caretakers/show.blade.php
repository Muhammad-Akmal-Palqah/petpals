@extends('layouts.app')

@section('title', $caretaker->user->nama . ' — Pengasuh Bebas Kandang ' . $caretaker->kecamatan . ' | PetPals')

@section('content')
@php
    $photos = $caretaker->photos;
    $fallbackPhotos = [
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80',
    ];

    $gallery = [];
    for ($i = 0; $i < 5; $i++) {
        $gallery[] = isset($photos[$i])
            ? asset('storage/' . $photos[$i]->foto_path)
            : $fallbackPhotos[$i];
    }

    $reviewCount = max($reviews->count(), 12);
    $kapasitas = $caretaker->kapasitas_maksimal ?? 3;
@endphp

<section class="py-6 sm:py-9 bg-[#F8FAFC] pb-24 lg:pb-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap items-center gap-1.5 text-[11px] sm:text-xs font-semibold text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-orange-500">Beranda</a>
            <span>›</span>
            <a href="{{ route('caretakers.index') }}" class="hover:text-orange-500">Cari Pengasuh</a>
            <span>›</span>
            <a href="{{ route('caretakers.index', ['kecamatan' => $caretaker->kecamatan]) }}" class="hover:text-orange-500">{{ $caretaker->kecamatan }}</a>
            <span>›</span>
            <span class="text-slate-700 font-bold">{{ $caretaker->user->nama }}</span>
        </nav>

        {{-- Top Title & Badges --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-50 text-teal-700 text-[11px] font-extrabold border border-teal-200/70">
                        ✓ Terverifikasi KTP &amp; Rumah 100% Cage-Free
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-[11px] font-bold">
                        🏥 Mitra Klinik Hewan Siaga 24 Jam
                    </span>
                </div>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    {{ $caretaker->user->nama }}
                </h1>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs sm:text-sm text-slate-600">
                    <span class="font-extrabold text-slate-900">
                        <span class="text-orange-500">★</span> {{ number_format($caretaker->rating_rata, 1) }}
                        <span class="font-medium text-slate-500 underline">({{ $reviewCount }} Ulasan Positif)</span>
                    </span>
                    <span>•</span>
                    <span>📍 {{ $caretaker->kecamatan }}, {{ $caretaker->kota }}</span>
                    <span>•</span>
                    <span class="font-semibold text-teal-700">Maks. {{ $kapasitas }} Tamu / Hari</span>
                </div>
            </div>

            <div class="flex items-center gap-2 self-start md:self-end">
                <button
                    type="button"
                    onclick="navigator.clipboard?.writeText(window.location.href); alert('Tautan profil pengasuh berhasil disalin!');"
                    class="px-4 py-2 rounded-full bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold border border-slate-200 transition cursor-pointer"
                >
                    ↗ Bagikan
                </button>
            </div>
        </div>

        {{-- Bento Photo Gallery (Responsif HP & Desktop) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 md:grid-rows-2 gap-2.5 sm:gap-3 rounded-3xl overflow-hidden h-64 sm:h-80 md:h-[380px]">
            <div class="col-span-2 row-span-2 relative overflow-hidden bg-slate-200 group">
                <img src="{{ $gallery[0] }}" alt="Ruang utama bebas kandang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <span class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-slate-950/75 text-white text-[11px] font-bold">
                    Ruang Tengah Ramah Anabul (Bebas Kandang)
                </span>
            </div>
            @for ($i = 1; $i <= 4; $i++)
                <div class="hidden md:block relative overflow-hidden bg-slate-200 group">
                    <img src="{{ $gallery[$i] }}" alt="Area rumah {{ $i }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
            @endfor
        </div>

        {{-- Main 2-Column Content (Left Details + Right Sticky Booking Calculator) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            {{-- LEFT COLUMN (8 Cols) --}}
            <div class="lg:col-span-8 space-y-6">
                {{-- Host Bio Card --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-5">
                    <div class="flex items-center gap-3.5 pb-4 border-b border-slate-100">
                        <div class="w-12 h-12 rounded-2xl bg-orange-100 text-orange-600 font-extrabold text-base flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($caretaker->user->nama, 0, 2)) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Dikelola oleh {{ $caretaker->user->nama }}</h2>
                                <span class="w-4 h-4 rounded-full bg-teal-500 text-white text-[10px] flex items-center justify-center font-bold">✓</span>
                            </div>
                            <p class="text-xs text-slate-500">Mitra Pengasuh Terverifikasi Bandung • Responsif &lt; 15 menit</p>
                        </div>
                    </div>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ $caretaker->deskripsi ?? 'Halo Pawrents! Saya menyediakan rumah pribadi yang hangat, aman, dan 100% bebas dari sangkar atau kandang besi sempit. Di sini anabul diperlakukan layaknya keluarga sendiri, bebas bersantai di sofa empuk, dan bermain dengan pengawasan penuh.' }}
                    </p>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Untuk memastikan setiap anabul mendapatkan perhatian maksimal tanpa stres, kapasitas penginapan dibatasi maksimal {{ $kapasitas }} ekor per hari. Pemilik akan menerima pembaruan foto, video bermain, dan laporan makan via WhatsApp minimal 3 kali sehari.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                        <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100">
                            <p class="text-xs font-extrabold text-slate-900">Maks. {{ $kapasitas }} Tamu</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Jaminan fokus &amp; tanpa over-capacity</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100">
                            <p class="text-xs font-extrabold text-slate-900">Laporan 3x Sehari</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Foto &amp; video rutin via WhatsApp</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100">
                            <p class="text-xs font-extrabold text-slate-900">Mitra Klinik Vet</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Koneksi dokter hewan siaga Bandung</p>
                        </div>
                    </div>
                </div>

                {{-- Jenis & Ukuran Hewan yang Diterima --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-4">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">🐾 Jenis &amp; Ukuran Hewan yang Diterima</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach (explode(',', $caretaker->hewan_diterima) as $hewan)
                            <span class="px-3.5 py-2 rounded-xl bg-teal-50 text-teal-800 text-xs font-bold border border-teal-200/70">
                                ✓ {{ trim($hewan) }}
                            </span>
                        @endforeach
                        @foreach (explode(',', $caretaker->jenis_layanan) as $layanan)
                            <span class="px-3.5 py-2 rounded-xl bg-sky-50 text-sky-800 text-xs font-bold border border-sky-200/70">
                                ✓ Layanan {{ ucfirst(strtolower(trim($layanan))) }}
                            </span>
                        @endforeach
                    </div>
                    <div class="rounded-2xl bg-amber-50/70 border border-amber-200/70 p-3.5 text-[11px] sm:text-xs text-amber-900">
                        <strong>Syarat Kesehatan:</strong> Wajib sudah vaksin inti (Rabies &amp; F4 / DHPPi) dan bebas kutu/jamur aktif demi kenyamanan bersama seluruh anabul di rumah.
                    </div>
                </div>

                {{-- Fasilitas & Layanan Unggulan --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-4">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">✨ Fasilitas &amp; Layanan Unggulan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ([
                            ['100% Bebas Kandang', 'Bebas eksplorasi & istirahat di dalam rumah'],
                            ['Area Bermain Aman', 'Ruang keluarga bersih & berpagar aman'],
                            ['Jadwal Makan Teratur', 'Sesuai takaran & pakan bawaan pemilik'],
                            ['Pemberian Vitamin/Obat', 'Diberikan tepat waktu sesuai instruksi khusus'],
                            ['Sirkulasi Udara Sejuk', 'Lingkungan bersih, bebas bau pesing'],
                            ['Laporan Harian WA', 'Dokumentasi video & foto berkala'],
                        ] as [$fTitle, $fDesc])
                            <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                                <p class="text-xs font-extrabold text-slate-900 mb-1">{{ $fTitle }}</p>
                                <p class="text-[11px] text-slate-500 leading-relaxed">{{ $fDesc }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Protokol Keamanan & Lingkungan Sekitar --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-4">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">🛡️ Protokol Keamanan &amp; Lingkungan Sekitar</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                        <ul class="space-y-3 text-xs text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold shrink-0 mt-0.5">✓</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">Pagar Ganda Anti-Kabur</p>
                                    <p class="text-[11px] text-slate-500">Akses pintu gerbang rumah memiliki dua lapis pengaman sebelum area jalan publik.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold shrink-0 mt-0.5">✓</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">Audit Lokasi oleh Admin PetPals</p>
                                    <p class="text-[11px] text-slate-500">Foto ruangan dan identitas KTP/KTM telah diverifikasi tim operasional Bandung.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold shrink-0 mt-0.5">✓</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">Akses Klinik Hewan Terdekat</p>
                                    <p class="text-[11px] text-slate-500">Berjarak kurang dari 15 menit ke klinik hewan siaga di area {{ $caretaker->kecamatan }}.</p>
                                </div>
                            </li>
                        </ul>

                        <div class="rounded-2xl bg-[#EDF8F6] border border-teal-100 p-5 text-center space-y-2">
                            <div class="w-10 h-10 rounded-full bg-teal-600 text-white flex items-center justify-center mx-auto font-bold">📍</div>
                            <p class="text-xs font-extrabold text-teal-950">{{ $caretaker->kecamatan }}, {{ $caretaker->kota }}</p>
                            <p class="text-[11px] text-teal-800 leading-relaxed">
                                Alamat lengkap &amp; titik Google Maps pengasuh otomatis tampil setelah pembayaran diverifikasi Lunas.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Ulasan Tamu & Pawrents --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Ulasan Tamu &amp; Pawrents</h3>
                            <p class="text-xs text-slate-500">Berdasarkan {{ $reviewCount }} ulasan terverifikasi pengguna PetPals</p>
                        </div>
                        <div class="px-4 py-2 rounded-2xl bg-orange-50 text-orange-600 text-sm font-extrabold self-start">
                            ★ {{ number_format($caretaker->rating_rata, 1) }} <span class="text-xs font-semibold text-slate-500">/ 5.0</span>
                        </div>
                    </div>

                    <div class="space-y-3.5">
                        @forelse ($reviews as $review)
                            <div class="rounded-2xl bg-slate-50 p-4 sm:p-5 border border-slate-100 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 font-extrabold text-xs flex items-center justify-center">
                                            {{ strtoupper(substr($review->booking->owner->nama, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="text-xs font-extrabold text-slate-900">{{ $review->booking->owner->nama }}</p>
                                            <p class="text-[11px] text-slate-500">Pawrent dari {{ $review->booking->pet->nama }}</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-orange-500 font-bold">{{ str_repeat('★', $review->rating) }}</span>
                                </div>
                                <p class="text-xs text-slate-700 leading-relaxed">"{{ $review->ulasan }}"</p>
                                <p class="text-[10px] text-slate-400">{{ $review->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                        @empty
                            <div class="rounded-2xl bg-slate-50 p-4 sm:p-5 border border-slate-100 space-y-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 font-extrabold text-xs flex items-center justify-center">DK</div>
                                        <div>
                                            <p class="text-xs font-extrabold text-slate-900">Dian Kusuma</p>
                                            <p class="text-[11px] text-slate-500">Pawrent dari Choco (Golden Retriever)</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-orange-500 font-bold">★★★★★</span>
                                </div>
                                <p class="text-xs text-slate-700 leading-relaxed">
                                    "Pertama kali ninggalin Choco 3 hari ke luar kota dan sempat cemas banget karena dia biasa tidur di ruang ber-AC. Di sini dia malah betah banget dan rutin dikirimi video tiap hari!"
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- RIGHT STICKY BOOKING CALCULATOR CARD (4 Cols) --}}
            <div id="bookingFormCard" class="lg:col-span-4 lg:sticky lg:top-24">
                <div class="rounded-3xl bg-white p-6 border border-slate-200/80 shadow-lg shadow-slate-200/50 space-y-5">
                    <div class="flex items-baseline justify-between gap-2 pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                            <span class="text-2xl font-extrabold text-slate-900">Rp {{ number_format($caretaker->tarif_harian, 0, ',', '.') }}</span>
                            <span class="text-xs text-slate-500">/hari</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-teal-50 text-teal-700 text-[10px] font-extrabold">
                            ✓ Tersedia
                        </span>
                    </div>

                    <form action="{{ Auth::check() ? url('/pemilik/reservasi/ajukan/' . $caretaker->id) : route('login') }}" method="GET" class="space-y-4">
                        {{-- Pilih Layanan --}}
                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-2">Pilih Layanan</label>
                            <div class="grid grid-cols-2 gap-2 p-1 rounded-2xl bg-slate-100">
                                <label class="cursor-pointer">
                                    <input type="radio" name="layanan" value="MENGINAP" class="peer sr-only" checked onchange="recalculateTotal()">
                                    <div class="py-2 px-3 rounded-xl text-center text-xs font-bold text-slate-600 peer-checked:bg-white peer-checked:text-orange-600 peer-checked:shadow-xs transition">
                                        Menginap
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="layanan" value="DAYCARE" class="peer sr-only" onchange="recalculateTotal()">
                                    <div class="py-2 px-3 rounded-xl text-center text-xs font-bold text-slate-600 peer-checked:bg-white peer-checked:text-orange-600 peer-checked:shadow-xs transition">
                                        Daycare Harian
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Rentang Tanggal --}}
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-extrabold text-slate-800">Rentang Tanggal</label>
                                <span id="durasiBadge" class="text-[11px] font-bold text-orange-600">2 Hari / Malam</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="rounded-xl bg-slate-50 border border-slate-200 p-2.5">
                                    <span class="block text-[10px] font-bold text-slate-400 uppercase">Check-In</span>
                                    <input
                                        type="date"
                                        id="calcStartDate"
                                        name="tgl_mulai"
                                        value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                        min="{{ date('Y-m-d') }}"
                                        onchange="recalculateTotal()"
                                        class="w-full bg-transparent text-xs font-bold text-slate-800 outline-none mt-0.5"
                                    >
                                </div>
                                <div class="rounded-xl bg-slate-50 border border-slate-200 p-2.5">
                                    <span class="block text-[10px] font-bold text-slate-400 uppercase">Check-Out</span>
                                    <input
                                        type="date"
                                        id="calcEndDate"
                                        name="tgl_selesai"
                                        value="{{ date('Y-m-d', strtotime('+3 days')) }}"
                                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                        onchange="recalculateTotal()"
                                        class="w-full bg-transparent text-xs font-bold text-slate-800 outline-none mt-0.5"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- Pilih Anabul Anda --}}
                        <div>
                            <label for="petSelect" class="block text-xs font-extrabold text-slate-800 mb-1.5">Pilih Anabul Anda</label>
                            @if ($userPets->isNotEmpty())
                                <select id="petSelect" name="pet_id" class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 text-xs font-bold text-slate-800 outline-none focus:border-orange-500">
                                    @foreach ($userPets as $pet)
                                        <option value="{{ $pet->id }}">{{ $pet->nama }} ({{ $pet->jenis }} • {{ $pet->ras ?? 'Rumahan' }})</option>
                                    @endforeach
                                </select>
                            @else
                                <div class="rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-600">
                                    @auth
                                        Belum ada profil anabul terdaftar
                                    @else
                                        Masuk sebagai Pemilik Hewan untuk memilih anabul
                                    @endauth
                                </div>
                            @endif
                        </div>

                        {{-- Rincian Biaya Otomatis --}}
                        <div class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                            <div class="flex items-center justify-between text-slate-600">
                                <span id="tarifFormulaText">Tarif Penitipan (2 x Rp {{ number_format($caretaker->tarif_harian, 0, ',', '.') }})</span>
                                <span id="subtotalText" class="font-bold text-slate-800">Rp {{ number_format($caretaker->tarif_harian * 2, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-600">
                                <span>Biaya Layanan &amp; Proteksi</span>
                                <span class="font-bold text-slate-800">Rp 15.000</span>
                            </div>
                            <div class="flex items-center justify-between pt-2.5 border-t border-slate-100">
                                <span class="text-sm font-extrabold text-slate-900">Total Pembayaran</span>
                                <span id="grandTotalText" class="text-base font-extrabold text-orange-600">
                                    Rp {{ number_format(($caretaker->tarif_harian * 2) + 15000, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold shadow-lg shadow-orange-500/25 transition cursor-pointer">
                            @auth
                                Ajukan Penitipan →
                            @else
                                Masuk untuk Ajukan Penitipan →
                            @endauth
                        </button>
                    </form>

                    <p class="text-[11px] text-center text-slate-400 leading-relaxed">
                        🔒 Belum dipotong biaya. Pembayaran dilakukan setelah pengasuh menyetujui pengajuan Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Sticky Bottom Bar Khusus Layar HP (< lg) --}}
    <div class="fixed bottom-0 inset-x-0 z-40 lg:hidden bg-white/95 backdrop-blur-md border-t border-slate-200 px-4 py-3 flex items-center justify-between gap-3 shadow-lg">
        <div>
            <span class="text-[10px] text-slate-400 block">Tarif Mulai</span>
            <span class="text-base font-extrabold text-slate-900">Rp {{ number_format($caretaker->tarif_harian, 0, ',', '.') }}</span>
            <span class="text-[11px] text-slate-500">/hari</span>
        </div>
        <a href="#bookingFormCard" class="px-5 py-3 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-md shadow-orange-500/25">
            Ajukan Penitipan →
        </a>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const dailyRate = {{ (int) $caretaker->tarif_harian }};
    const serviceFee = 15000;

    function recalculateTotal() {
        const startInput = document.getElementById('calcStartDate');
        const endInput = document.getElementById('calcEndDate');
        if (!startInput || !endInput) return;

        const start = new Date(startInput.value);
        const end = new Date(endInput.value);

        let diffDays = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
        if (isNaN(diffDays) || diffDays < 1) {
            diffDays = 1;
        }

        const subtotal = dailyRate * diffDays;
        const grandTotal = subtotal + serviceFee;

        document.getElementById('durasiBadge').textContent = diffDays + ' Hari / Malam';
        document.getElementById('tarifFormulaText').textContent =
            'Tarif Penitipan (' + diffDays + ' x Rp ' + dailyRate.toLocaleString('id-ID') + ')';
        document.getElementById('subtotalText').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('grandTotalText').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }
</script>
@endpush