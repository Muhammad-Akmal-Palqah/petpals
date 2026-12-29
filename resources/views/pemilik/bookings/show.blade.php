@extends('layouts.pemilik')

@section('title', 'Detail Reservasi #' . $booking->kode_booking . ' — PetPals')

@section('content')
@php
    $isPaidOrActive = in_array($booking->status_reservasi, ['LUNAS', 'BERLANGSUNG', 'SELESAI'], true);

    $petPhoto = $booking->pet->foto_path
        ? asset('storage/' . $booking->pet->foto_path)
        : 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=400&q=80';

    $hostPhoneRaw = preg_replace('/[^0-9]/', '', $booking->caretaker->user->no_hp ?? '6281200000000');
    if (str_starts_with($hostPhoneRaw, '0')) {
        $hostPhoneRaw = '62' . substr($hostPhoneRaw, 1);
    }

    $tglMulaiFmt = \Carbon\Carbon::parse($booking->tgl_mulai)->translatedFormat('d M Y');
    $tglSelesaiFmt = \Carbon\Carbon::parse($booking->tgl_selesai)->translatedFormat('d M Y');
    $layananLabel = $booking->jenis_layanan === 'MENGINAP' ? 'Menginap 24J Bebas Kandang' : 'Daycare Siang';

    $waMessagePlain = "Halo {$booking->caretaker->user->nama}! Saya " . auth()->user()->nama . " (pemilik anabul dari PetPals).\n\n"
        . "Saya ingin konfirmasi jadwal penitipan untuk:\n"
        . "• ID Reservasi: #{$booking->kode_booking} ({$booking->status_reservasi})\n"
        . "• Nama Anabul: {$booking->pet->nama} ({$booking->pet->ras})\n"
        . "• Jadwal: {$tglMulaiFmt} (Check-in 10:00 WIB) s/d {$tglSelesaiFmt} (Check-out 16:00 WIB)\n"
        . "• Layanan: {$layananLabel}\n\n"
        . "Mohon info petunjuk arah & alamat lengkap rumah ya. Terima kasih!";

    $waUrl = "https://wa.me/{$hostPhoneRaw}?text=" . urlencode($waMessagePlain);

    $statusPill = match ($booking->status_reservasi) {
        'LUNAS'                => ['bg-teal-50 text-teal-800 border-teal-200', 'Status: Lunas (Terverifikasi PetPals Escrow)'],
        'BERLANGSUNG'          => ['bg-emerald-50 text-emerald-800 border-emerald-200', 'Status: Sedang Berlangsung'],
        'SELESAI'              => ['bg-slate-100 text-slate-800 border-slate-200', 'Status: Penitipan Selesai'],
        'DISETUJUI'            => ['bg-sky-50 text-sky-800 border-sky-200', 'Status: Disetujui (Menunggu Pembayaran)'],
        'MENUNGGU_VERIFIKASI'  => ['bg-indigo-50 text-indigo-800 border-indigo-200', 'Status: Menunggu Verifikasi Bukti Bayar'],
        default                => ['bg-amber-50 text-amber-800 border-amber-200', 'Status: ' . str_replace('_', ' ', $booking->status_reservasi)],
    };
@endphp

<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Top Breadcrumb & Status Pill --}}
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-1.5 font-semibold text-slate-400">
                <a href="{{ route('pemilik.dashboard') }}" class="hover:text-orange-500">‹ Reservasi Saya</a>
                <span>/</span>
                <span class="text-slate-700 font-bold">Detail Reservasi #{{ $booking->kode_booking }}</span>
            </div>
            <span class="px-3.5 py-1.5 rounded-full border text-[11px] font-extrabold {{ $statusPill[0] }}">
                ✓ {{ $statusPill[1] }}
            </span>
        </div>

        {{-- Top Booking Summary Header Card --}}
        <div class="rounded-3xl bg-white p-5 sm:p-6 border border-slate-100 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <img src="{{ $petPhoto }}" alt="{{ $booking->pet->nama }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover shrink-0">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-orange-50 text-orange-700 text-[10px] font-extrabold uppercase">
                            TERESERVASI
                        </span>
                        <span class="text-xs font-extrabold text-slate-500">#{{ $booking->kode_booking }}</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                        {{ $booking->pet->nama }}
                        <span class="text-xs sm:text-sm font-semibold text-slate-500">({{ $booking->pet->ras ?? $booking->pet->jenis }}, {{ $booking->pet->umur ?? '1 Tahun' }})</span>
                    </h1>
                    <p class="text-xs text-slate-600">
                        🏠 <strong>{{ $booking->caretaker->user->nama }}</strong> • 📍 {{ $booking->caretaker->kecamatan }}, Bandung
                    </p>
                </div>
            </div>

            <div class="rounded-2xl bg-slate-50 border border-slate-100 px-4 py-3 text-left sm:text-right shrink-0">
                <span class="text-[10px] font-extrabold uppercase text-slate-400 block">Durasi Penitipan</span>
                <span class="text-sm sm:text-base font-extrabold text-slate-900">
                    {{ \Carbon\Carbon::parse($booking->tgl_mulai)->translatedFormat('d') }} – {{ $tglSelesaiFmt }}
                </span>
                <span class="text-[11px] font-bold text-teal-700 block">✓ {{ $booking->durasi_hari }} Hari / Malam Bebas Kandang</span>
            </div>
        </div>

        {{-- Dark Teal Coordination Hero + WhatsApp Direct Link Section --}}
        <div class="rounded-3xl bg-white border border-slate-100 overflow-hidden shadow-xs">
            <div class="bg-[#0F766E] p-5 sm:p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-white/15 flex items-center justify-center text-lg shrink-0">
                        💬
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold">Koordinasi Langsung &amp; Meet &amp; Greet Pengasuh</h2>
                        <p class="text-xs text-teal-100 mt-0.5">
                            Hubungi {{ $booking->caretaker->user->nama }} sebelum waktu check-in untuk konfirmasi jam kedatangan, petunjuk jalan rumah, serta detail diet {{ $booking->pet->nama }}.
                        </p>
                    </div>
                </div>
                <span class="px-3 py-1.5 rounded-full bg-white/15 text-white text-[11px] font-bold self-start sm:self-center shrink-0">
                    ⏱ Waktu respon rata-rata: &lt; 15 menit
                </span>
            </div>

            <div class="p-5 sm:p-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Left: Host Contact & Checklist --}}
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-teal-700 block">LANGKAH SELANJUTNYA</span>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Mulai Percakapan WhatsApp</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Teks pengantar otomatis sudah disiapkan di samping. Klik tombol untuk membuka aplikasi WhatsApp dan menyapa pengasuh secara langsung.
                    </p>

                    <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100 flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-teal-600 text-white font-extrabold text-sm flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($booking->caretaker->user->nama, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900">{{ $booking->caretaker->user->nama }}</p>
                            <p class="text-[11px] font-bold text-teal-700">Pengasuh Terverifikasi PetPals (★ {{ number_format($booking->caretaker->rating_rata, 1) }})</p>
                            <p class="text-[11px] text-slate-500">{{ $isPaidOrActive ? ($booking->caretaker->user->no_hp ?? '+62 812-xxxx-xxxx') : 'Nomor terbuka otomatis setelah pembayaran Lunas' }}</p>
                        </div>
                    </div>

                    @if ($isPaidOrActive)
                        <a href="{{ $waUrl }}" target="_blank" class="w-full py-3.5 px-5 rounded-2xl bg-[#0F766E] hover:bg-[#0D655E] text-white text-xs sm:text-sm font-bold text-center shadow-md shadow-teal-700/20 transition flex items-center justify-center gap-2">
                            <span>➤ Hubungi via WhatsApp (wa.me)</span>
                        </a>
                        <p class="text-[10px] text-center text-slate-400">Tautan resmi langsung membuka obrolan ke nomor terdaftar pengasuh</p>
                    @else
                        <a href="{{ route('pemilik.payments.create', $booking) }}" class="w-full py-3.5 px-5 rounded-2xl bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold text-center transition block">
                            💳 Selesaikan Pembayaran untuk Buka WhatsApp
                        </a>
                    @endif

                    <div class="pt-2 space-y-1.5 text-xs text-slate-600">
                        <p class="font-extrabold text-slate-800">Yang Perlu Dikoordinasikan:</p>
                        <p>✓ Jam serah terima anabul (10:00 WIB, fleksibel +/- 30 menit)</p>
                        <p>✓ Pemberitahuan porsi makanan &amp; jadwal suplemen {{ $booking->pet->nama }}</p>
                        <p>✓ Meminta patokan gang / foto pagar depan rumah di {{ $booking->caretaker->kecamatan }}</p>
                    </div>
                </div>

                {{-- Right: Preview Pesan Otomatis --}}
                <div class="lg:col-span-7 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-slate-800">📄 Preview Pesan Otomatis:</span>
                        <button
                            type="button"
                            onclick="copyWaTemplate()"
                            id="copyWaBtn"
                            class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-[11px] font-bold transition cursor-pointer"
                        >
                            📋 Salin Teks Pesan
                        </button>
                    </div>

                    <div class="rounded-2xl bg-[#F4F7FA] border border-slate-200/80 p-4 sm:p-5 space-y-3">
                        <div class="flex items-center justify-between text-[10px] font-bold text-teal-700">
                            <span>Draft Siap Kirim</span>
                            <span class="text-slate-400">WhatsApp Direct Link</span>
                        </div>

                        <div id="waMessagePreviewBox" class="rounded-2xl bg-white p-4 border border-slate-100 shadow-2xs text-xs text-slate-700 leading-relaxed whitespace-pre-line font-medium">{{ $waMessagePlain }}</div>

                        <p class="text-[10px] text-right text-slate-400">Format disesuaikan standar PetPals Direct Chat</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Middle 2-Column Grid: Lokasi Penjemputan & Rincian Pembayaran --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left: Lokasi Penjemputan / Antar --}}
            <div class="lg:col-span-7 rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-base font-extrabold text-slate-900">📍 Lokasi Penjemputan / Antar</h3>
                    @if ($isPaidOrActive)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($booking->caretaker->alamat . ' ' . $booking->caretaker->kecamatan . ' Bandung') }}" target="_blank" class="text-xs font-bold text-orange-600 hover:underline">
                            Buka Google Maps ↗
                        </a>
                    @endif
                </div>

                <div>
                    <p class="text-sm font-extrabold text-slate-900">{{ $booking->caretaker->user->nama }}</p>
                    @if ($isPaidOrActive)
                        <p class="text-xs text-slate-600 mt-0.5">{{ $booking->caretaker->alamat }}, Kec. {{ $booking->caretaker->kecamatan }}, Kota Bandung, Jawa Barat</p>
                    @else
                        <p class="text-xs text-amber-700 font-semibold mt-0.5">
                            🔒 Alamat presisi jalan &amp; nomor rumah otomatis ditampilkan setelah pembayaran diverifikasi Lunas.
                        </p>
                    @endif
                </div>

                <div class="rounded-2xl bg-[#EDF8F6] border border-teal-100 p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="space-y-1">
                        <span class="px-2.5 py-1 rounded-full bg-teal-600 text-white text-[10px] font-bold">● Titik Drop-off Terverifikasi Cage-Free</span>
                        <p class="text-sm font-extrabold text-teal-950 pt-1">Area {{ $booking->caretaker->kecamatan }}, Bandung</p>
                        <p class="text-[11px] text-teal-800">Koordinat lokasi rumah telah diaudit tim operasional PetPals Bandung.</p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-white text-teal-700 flex items-center justify-center text-2xl shadow-xs shrink-0">
                        🗺️
                    </div>
                </div>
            </div>

            {{-- Right: Rincian Pembayaran --}}
            <div class="lg:col-span-5 rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-slate-900">🧾 Rincian Pembayaran</h3>
                    <span class="px-2.5 py-0.5 rounded-full {{ $isPaidOrActive ? 'bg-teal-100 text-teal-800' : 'bg-amber-100 text-amber-800' }} text-[10px] font-extrabold uppercase">
                        {{ $booking->status_reservasi }}
                    </span>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Menginap Bebas Kandang ({{ $booking->durasi_hari }} x Rp {{ number_format($booking->tarif_per_hari, 0, ',', '.') }})</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format($booking->tarif_per_hari * $booking->durasi_hari, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Biaya Layanan Platform &amp; Garansi</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format($booking->biaya_layanan, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-teal-700">
                        <span>Biaya Asuransi Medis Darurat PetPals</span>
                        <span class="font-extrabold">Gratis (Termasuk)</span>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                        <span class="text-sm font-extrabold text-slate-900">Total Terbayar</span>
                        <span class="text-xl font-extrabold text-slate-900">Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100 text-[11px] text-slate-600 leading-relaxed">
                    <strong>🛡️ Dilindungi PetPals Escrow:</strong> Dana ditahan dengan aman oleh PetPals dan baru diteruskan ke {{ $booking->caretaker->user->nama }} setelah masa penitipan selesai.
                </div>

                <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                    <span>Metode: {{ $booking->payment->metode_pembayaran ?? 'QRIS / Transfer BCA' }}</span>
                    <span>{{ $booking->updated_at->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>
            </div>
        </div>

        {{-- Bottom 2-Column Grid: Detail Anabul & Asuransi/Aksi --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left: Detail Anabul & Instruksi Khusus --}}
            <div class="lg:col-span-7 rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-5">
                <h3 class="text-base font-extrabold text-slate-900">🐾 Detail Anabul &amp; Instruksi Khusus</h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 rounded-2xl bg-slate-50 p-4 border border-slate-100 text-xs">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 block">Nama</span>
                        <span class="font-extrabold text-slate-900">{{ $booking->pet->nama }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 block">Ras / Jenis</span>
                        <span class="font-extrabold text-slate-900">{{ $booking->pet->ras ?? $booking->pet->jenis }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 block">Berat Badan</span>
                        <span class="font-extrabold text-slate-900">{{ $booking->pet->berat_badan ?? 4 }} kg</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 block">Vaksinasi</span>
                        <span class="font-extrabold text-teal-700">✓ Terverifikasi</span>
                    </div>
                </div>

                <div class="space-y-3 text-xs">
                    <p class="font-extrabold text-slate-800">Instruksi Pengasuhan Terlampir:</p>

                    <div class="rounded-2xl bg-amber-50/60 border border-amber-200/70 p-3.5">
                        <p class="font-extrabold text-amber-950">🍽️ Jadwal &amp; Porsi Makan</p>
                        <p class="text-amber-900 mt-0.5">{{ $booking->pet->pola_makan }}</p>
                    </div>

                    <div class="rounded-2xl bg-sky-50/60 border border-sky-200/70 p-3.5">
                        <p class="font-extrabold text-sky-950">📋 Catatan &amp; Instruksi Khusus Reservasi</p>
                        <p class="text-sky-900 mt-0.5">{{ $booking->catatan_khusus ?: ($booking->pet->catatan_khusus ?? 'Ramah dan bebas kandang di dalam rumah.') }}</p>
                    </div>
                </div>
            </div>

            {{-- Right: Asuransi & Kebijakan + Action Buttons --}}
            <div class="lg:col-span-5 rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-4">
                <h3 class="text-base font-extrabold text-slate-900">🛡️ Asuransi &amp; Kebijakan</h3>

                <div class="rounded-2xl bg-sky-50/70 border border-sky-100 p-4 space-y-1">
                    <p class="text-xs font-extrabold text-sky-950">🏥 Perlindungan Medis Darurat Hingga Rp 5.000.000</p>
                    <p class="text-[11px] text-sky-800 leading-relaxed">
                        Setiap reservasi aktif terlindungi jaminan kesehatan darurat dan kemitraan klinik hewan 24 jam di Bandung.
                    </p>
                </div>

                <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4 space-y-1">
                    <p class="text-xs font-extrabold text-slate-900">Kebijakan Pembatalan Fleksibel</p>
                    <p class="text-[11px] text-slate-600 leading-relaxed">
                        Pengembalian dana 100% dapat diajukan maksimal 24 jam sebelum waktu check-in melalui Pusat Bantuan PetPals.
                    </p>
                </div>

                <div class="pt-2 flex flex-wrap items-center justify-between gap-2">
                    <a href="{{ route('pemilik.dashboard') }}" class="px-4 py-2.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        ← Kembali ke Daftar
                    </a>

                    @if ($booking->status_reservasi === 'SELESAI' && !$booking->review)
                        <a href="{{ route('pemilik.reviews.create', $booking) }}" class="px-5 py-2.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-xs transition">
                            ★ Beri Ulasan Anabul
                        </a>
                    @elseif (in_array($booking->status_reservasi, ['MENUNGGU_PERSETUJUAN', 'DISETUJUI'], true))
                        <form action="{{ route('pemilik.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Batalkan reservasi ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2.5 rounded-full text-rose-600 hover:bg-rose-50 text-xs font-bold cursor-pointer">
                                Batalkan Reservasi
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function copyWaTemplate() {
        const text = document.getElementById('waMessagePreviewBox').textContent;
        const btn = document.getElementById('copyWaBtn');
        navigator.clipboard?.writeText(text);
        btn.textContent = '✓ Teks Tersalin!';
        setTimeout(() => {
            btn.textContent = '📋 Salin Teks Pesan';
        }, 2000);
    }
</script>
@endpush