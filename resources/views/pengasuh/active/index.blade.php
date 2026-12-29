@extends('layouts.pengasuh')

@section('title', 'Penitipan Aktif — Portal Mitra Pengasuh PetPals')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Header & Okupansi Rumah --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-teal-600">
                    🐾 OPERASIONAL HARIAN • 100% CAGE-FREE
                </p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Penitipan Aktif &amp; Jadwal Check-In
                </h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Kelola kedatangan anabul yang sudah lunas, kirim pembaruan foto/video harian via WhatsApp, dan konfirmasi kepulangan anabul.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-extrabold text-slate-800 shadow-2xs">
                    🏠 Slot Terisi: {{ $activeBookings->count() }} / {{ $caretaker->kapasitas_maks ?? 3 }} Anabul
                </span>
                <span class="px-4 py-2 rounded-full bg-teal-50 border border-teal-200 text-xs font-extrabold text-teal-800">
                    ✓ Standar Bebas Kandang Aktif
                </span>
            </div>
        </div>

        {{-- Daftar Anabul Aktif --}}
        <div class="space-y-5">
            @forelse ($activeBookings as $booking)
                @php
                    $isOngoing = $booking->status_reservasi === 'BERLANGSUNG';
                    $petPhoto = $booking->pet->foto_path
                        ? asset('storage/' . $booking->pet->foto_path)
                        : ($booking->pet->jenis === 'Kucing'
                            ? 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=400&q=80'
                            : 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=400&q=80');

                    $ownerPhoneRaw = preg_replace('/[^0-9]/', '', $booking->owner->no_hp ?? '6281200000000');
                    if (str_starts_with($ownerPhoneRaw, '0')) {
                        $ownerPhoneRaw = '62' . substr($ownerPhoneRaw, 1);
                    }

                    $waPagi = urlencode("Halo Kak {$booking->owner->nama}! Laporan Pagi PetPals untuk *{$booking->pet->nama}* (#{$booking->kode_booking}):\n• Sarapan pagi lahap & air minum segar sudah diberikan\n• Kondisi ceria, aktif, dan nyaman bebas kandang di rumah\n• Berikut saya kirimkan foto/video terbarunya ya Kak 🐾");
                    $waSiang = urlencode("Halo Kak {$booking->owner->nama}! Update Siang untuk *{$booking->pet->nama}* (#{$booking->kode_booking}):\n• Siang ini sudah bermain santai dan istirahat di ruang sejuk\n• Litter box / kebersihan area selalu terjaga\n• Saya lampirkan dokumentasi video singkatnya ya Kak 🧡");
                    $waMalam = urlencode("Halo Kak {$booking->owner->nama}! Laporan Malam untuk *{$booking->pet->nama}* (#{$booking->kode_booking}):\n• Makan malam & vitamin/instruksi khusus sudah diberikan sesuai jadwal\n• {$booking->pet->nama} sudah siap beristirahat nyaman di dalam rumah\n• Selamat beristirahat Kak 🌙");

                    $hostNetIncome = (float) $booking->tarif_per_hari * (int) $booking->durasi_hari;
                @endphp

                <article class="rounded-3xl bg-white border {{ $isOngoing ? 'border-emerald-200 ring-2 ring-emerald-50' : 'border-slate-100' }} p-5 sm:p-7 shadow-xs space-y-5">
                    {{-- Top Status & Kode --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 border-b border-slate-100">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($isOngoing)
                                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-extrabold">
                                    🐾 Sedang Menginap (Berlangsung)
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-800 border border-teal-200 text-[11px] font-extrabold">
                                    ✓ Lunas • Siap Check-In
                                </span>
                            @endif
                            <span class="text-xs font-extrabold text-slate-400">ID: #{{ $booking->kode_booking }}</span>
                        </div>

                        <div class="text-left sm:text-right">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Pendapatan Bersih (Escrow)</span>
                            <span class="text-base font-extrabold text-teal-700">Rp {{ number_format($hostNetIncome, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Middle Grid: Profil Anabul & Jadwal --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                        <div class="lg:col-span-5 flex items-start gap-4">
                            <img src="{{ $petPhoto }}" alt="{{ $booking->pet->nama }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover shrink-0">
                            <div class="space-y-1">
                                <span class="px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 text-[10px] font-extrabold">
                                    ✓ {{ $booking->pet->status_vaksin }}
                                </span>
                                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $booking->pet->nama }}</h2>
                                <p class="text-xs text-slate-600">
                                    {{ $booking->pet->ras ?? $booking->pet->jenis }} • {{ $booking->pet->umur ?? '1 Tahun' }} • {{ $booking->pet->berat_badan ?? 4 }} kg
                                </p>
                                <p class="text-xs text-slate-500 pt-1">
                                    👤 Pemilik: <strong class="text-slate-800">{{ $booking->owner->nama }}</strong> ({{ $booking->owner->no_hp ?? '-' }})
                                </p>
                            </div>
                        </div>

                        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100">
                                <span class="text-[10px] font-extrabold uppercase text-slate-400 block">Periode Penitipan</span>
                                <p class="font-extrabold text-slate-900 mt-1">
                                    📅 {{ \Carbon\Carbon::parse($booking->tgl_mulai)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($booking->tgl_selesai)->translatedFormat('d M Y') }} ({{ $booking->durasi_hari }} Hari)
                                </p>
                                <p class="text-slate-500 mt-0.5">{{ $booking->jenis_layanan === 'MENGINAP' ? 'Menginap 24J Bebas Kandang' : 'Daycare Siang' }}</p>
                            </div>

                            <div class="rounded-2xl bg-amber-50/70 p-3.5 border border-amber-200/70">
                                <span class="text-[10px] font-extrabold uppercase text-amber-800 block">SOP Pola Makan</span>
                                <p class="font-semibold text-amber-950 mt-1">{{ $booking->pet->pola_makan }}</p>
                            </div>

                            <div class="sm:col-span-2 rounded-2xl bg-sky-50/70 p-3.5 border border-sky-200/70">
                                <span class="text-[10px] font-extrabold uppercase text-sky-800 block">Instruksi Obat, Klinik Darurat &amp; Perilaku</span>
                                <p class="font-semibold text-sky-950 mt-1">{{ $booking->catatan_khusus ?: ($booking->pet->catatan_khusus ?? 'Ramah dan terbiasa bebas di dalam rumah.') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Quick WhatsApp Daily Report Bar --}}
                    <div class="rounded-2xl bg-[#EDF8F6] border border-teal-100 p-4 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-extrabold text-teal-950">📸 Kirim Laporan Foto/Video Harian via WhatsApp</p>
                            <p class="text-[11px] text-teal-800">Pilih template pesan cepat di bawah untuk membuka obrolan dengan {{ $booking->owner->nama }}:</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a href="https://wa.me/{{ $ownerPhoneRaw }}?text={{ $waPagi }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-white hover:bg-teal-600 text-teal-900 hover:text-white border border-teal-200 text-[11px] font-bold transition">
                                ☀️ Update Pagi
                            </a>
                            <a href="https://wa.me/{{ $ownerPhoneRaw }}?text={{ $waSiang }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-white hover:bg-teal-600 text-teal-900 hover:text-white border border-teal-200 text-[11px] font-bold transition">
                                🌤️ Update Siang
                            </a>
                            <a href="https://wa.me/{{ $ownerPhoneRaw }}?text={{ $waMalam }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-white hover:bg-teal-600 text-teal-900 hover:text-white border border-teal-200 text-[11px] font-bold transition">
                                🌙 Update Malam
                            </a>
                        </div>
                    </div>

                    {{-- Bottom Check-In / Check-Out Action Buttons --}}
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                        @if ($booking->status_reservasi === 'LUNAS')
                            <form action="{{ route('pengasuh.active.checkin', $booking) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-md shadow-teal-600/20 transition cursor-pointer">
                                    ✓ Konfirmasi Anabul Check-In
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('pengasuh.active.checkout', $booking) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa {{ $booking->pet->nama }} telah dijemput pemilik dan penitipan selesai?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-full {{ $isOngoing ? 'bg-orange-500 hover:bg-orange-600 text-white shadow-md shadow-orange-500/20' : 'bg-slate-100 hover:bg-slate-200 text-slate-800' }} text-xs font-bold transition cursor-pointer">
                                🏁 Selesaikan Penitipan (Check-Out)
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl bg-white p-10 text-center border border-slate-100 space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center mx-auto text-2xl">🏡</div>
                    <h3 class="text-lg font-extrabold text-slate-900">Belum Ada Penitipan Aktif Hari Ini</h3>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                        Reservasi yang telah disetujui dan diverifikasi pembayarannya oleh Admin akan otomatis tampil di halaman operasional ini.
                    </p>
                    <a href="{{ route('pengasuh.requests.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                        Cek Pengajuan Masuk →
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection