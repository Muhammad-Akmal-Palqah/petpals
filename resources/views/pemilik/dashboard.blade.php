@extends('layouts.pemilik')

@section('title', 'Reservasi Saya — PetPals Bandung')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Breadcrumb & Top Header --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="space-y-1.5">
                <p class="text-[11px] font-semibold text-slate-400">
                    Beranda › Aktivitas Akun › <span class="text-slate-700 font-bold">Reservasi Saya</span>
                </p>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700 text-[10px] font-extrabold">
                    ✓ 100% CAGE-FREE GUARANTEE
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Reservasi Penitipan Anabul
                </h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Pantau status pengajuan, pembayaran, koordinasi WhatsApp, dan laporan harian anabul Anda dalam satu dasbor terpadu.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-3.5 py-2 rounded-full bg-white border border-slate-200 text-xs font-extrabold text-slate-800 shadow-2xs">
                    🐾 Total {{ $counts['SEMUA'] }} Penitipan
                </span>
                <span class="px-3.5 py-2 rounded-full bg-teal-50 border border-teal-200 text-xs font-extrabold text-teal-800">
                    🛡️ Perlindungan Satwa Aktif
                </span>
            </div>
        </div>

        {{-- Status Filter Tabs (Scrollable Horizontal di HP) --}}
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
            @php
                $tabs = [
                    'SEMUA'                => 'Semua',
                    'MENUNGGU_PERSETUJUAN' => 'Menunggu Persetujuan',
                    'DISETUJUI'            => 'Disetujui',
                    'MENUNGGU_VERIFIKASI'  => 'Menunggu Verifikasi',
                    'LUNAS'                => 'Lunas',
                    'BERLANGSUNG'          => 'Sedang Berlangsung',
                    'SELESAI'              => 'Selesai',
                    'DIBATALKAN'           => 'Dibatalkan',
                ];
            @endphp

            @foreach ($tabs as $key => $label)
                @php $isActive = $statusFilter === $key; @endphp
                <a
                    href="{{ route('pemilik.dashboard', ['status' => $key]) }}"
                    class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold transition {{ $isActive ? 'bg-slate-900 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-orange-300' }}"
                >
                    <span>{{ $label }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                        {{ $counts[$key] ?? 0 }}
                    </span>
                </a>
            @endforeach
        </div>

        {{-- Main Grid: Left Reservation Cards (8 cols) + Right Info Sidebar (4 cols) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- LEFT COLUMN: LIST RESERVASI --}}
            <div class="lg:col-span-8 space-y-5">
                @forelse ($bookings as $booking)
                    @php
                        $hostPhoto = $booking->caretaker->photos->first()
                            ? asset('storage/' . $booking->caretaker->photos->first()->foto_path)
                            : 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=600&q=80';

                        $statusConfig = match ($booking->status_reservasi) {
                            'MENUNGGU_PERSETUJUAN' => ['bg-amber-50 text-amber-700 border-amber-200', '⏳ Menunggu Persetujuan'],
                            'DISETUJUI'            => ['bg-sky-50 text-sky-700 border-sky-200', '✓ Disetujui Pengasuh'],
                            'MENUNGGU_VERIFIKASI'  => ['bg-indigo-50 text-indigo-700 border-indigo-200', '🔍 Menunggu Verifikasi Bayar'],
                            'DITOLAK'              => ['bg-rose-50 text-rose-700 border-rose-200', '✕ Bukti Bayar Ditolak'],
                            'LUNAS'                => ['bg-teal-50 text-teal-700 border-teal-200', '✓ Lunas & Terkonfirmasi'],
                            'BERLANGSUNG'          => ['bg-emerald-50 text-emerald-700 border-emerald-200', '🐾 Sedang Berlangsung'],
                            'SELESAI'              => ['bg-slate-100 text-slate-700 border-slate-200', '✓ Selesai'],
                            default                => ['bg-rose-50 text-rose-600 border-rose-200', '✕ Dibatalkan'],
                        };

                        $hostPhone = preg_replace('/[^0-9]/', '', $booking->caretaker->user->no_hp ?? '6281200000000');
                        if (str_starts_with($hostPhone, '0')) {
                            $hostPhone = '62' . substr($hostPhone, 1);
                        }
                        $waText = urlencode("Halo {$booking->caretaker->user->nama}! Saya " . auth()->user()->nama . " (pemilik {$booking->pet->nama}) dari PetPals. Saya ingin koordinasi penitipan #{$booking->kode_booking} untuk tanggal " . \Carbon\Carbon::parse($booking->tgl_mulai)->translatedFormat('d M Y') . ".");
                    @endphp

                    <article class="rounded-3xl bg-white border {{ $booking->status_reservasi === 'DISETUJUI' ? 'border-sky-300 ring-2 ring-sky-100' : 'border-slate-100' }} p-5 sm:p-6 shadow-xs space-y-4">
                        {{-- Alert Strip untuk Status DISETUJUI --}}
                        @if ($booking->status_reservasi === 'DISETUJUI')
                            <div class="rounded-2xl bg-sky-50 border border-sky-200 px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs text-sky-900">
                                <span class="font-bold">ℹ️ Pengasuh menyetujui pengajuan! Silakan selesaikan pembayaran untuk mengunci slot.</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-white font-extrabold text-sky-700 text-[11px]">Siap Bayar</span>
                            </div>
                        @elseif ($booking->status_reservasi === 'DITOLAK')
                            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-2.5 text-xs text-rose-800 font-bold">
                                ⚠️ Bukti pembayaran ditolak Admin: {{ $booking->payment->catatan_admin ?? 'Nominal atau foto struk belum sesuai.' }}
                            </div>
                        @endif

                        {{-- Top Card Meta --}}
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full border text-[11px] font-extrabold {{ $statusConfig[0] }}">
                                    {{ $statusConfig[1] }}
                                </span>
                                <span class="text-xs font-extrabold text-slate-400">ID: #{{ $booking->kode_booking }}</span>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-400">
                                Diajukan: {{ $booking->created_at->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        {{-- Middle Content --}}
                        <div class="flex flex-col sm:flex-row gap-4">
                            <div class="relative w-full sm:w-40 h-32 rounded-2xl overflow-hidden bg-slate-100 shrink-0">
                                <img src="{{ $hostPhoto }}" alt="{{ $booking->caretaker->user->nama }}" class="w-full h-full object-cover">
                                <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-md bg-slate-900/75 text-white text-[10px] font-bold">
                                    {{ $booking->caretaker->kecamatan }}
                                </span>
                            </div>

                            <div class="flex-1 space-y-2.5">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">{{ $booking->caretaker->user->nama }}</h2>
                                        <p class="text-xs text-slate-500">📍 {{ $booking->caretaker->alamat }}, {{ $booking->caretaker->kecamatan }}</p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-teal-50 text-teal-700 text-[10px] font-extrabold">
                                        ✓ Terverifikasi
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 rounded-2xl bg-slate-50 p-3 border border-slate-100 text-xs">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Anabul</span>
                                        <span class="font-extrabold text-slate-800">🐾 {{ $booking->pet->nama }} ({{ $booking->pet->ras ?? $booking->pet->jenis }})</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Periode Rawat</span>
                                        <span class="font-extrabold text-slate-800">
                                            📅 {{ \Carbon\Carbon::parse($booking->tgl_mulai)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($booking->tgl_selesai)->translatedFormat('d M Y') }} ({{ $booking->durasi_hari }} Hari)
                                        </span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2.5 py-0.5 rounded-md bg-teal-50 text-teal-700 text-[10px] font-bold">Cage-Free 24 Jam</span>
                                    <span class="px-2.5 py-0.5 rounded-md bg-sky-50 text-sky-700 text-[10px] font-bold">{{ ucfirst(strtolower($booking->jenis_layanan)) }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Price & Action Buttons --}}
                        <div class="pt-3.5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 block">Total Biaya Penitipan</span>
                                <span class="text-lg font-extrabold text-slate-900">
                                    Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}
                                </span>
                                <span class="text-[11px] text-slate-500">({{ $booking->durasi_hari }} hari)</span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if ($booking->status_reservasi === 'MENUNGGU_PERSETUJUAN')
                                    <form action="{{ route('pemilik.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan penitipan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3.5 py-2 rounded-full text-xs font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                            ✕ Batalkan Pengajuan
                                        </button>
                                    </form>
                                    <a href="{{ route('pemilik.bookings.show', $booking) }}" class="px-4 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                        Detail Pengajuan →
                                    </a>
                                @elseif ($booking->status_reservasi === 'DISETUJUI')
                                    <form action="{{ route('pemilik.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Batalkan reservasi ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-2 rounded-full text-xs font-bold text-slate-500 hover:text-rose-600 transition cursor-pointer">
                                            Batalkan
                                        </button>
                                    </form>
                                    <a href="{{ route('pemilik.payments.create', $booking) }}" class="px-5 py-2.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-md shadow-orange-500/20 transition">
                                        💳 Bayar Sekarang (QRIS / Transfer)
                                    </a>
                                @elseif ($booking->status_reservasi === 'DITOLAK')
                                    <a href="{{ route('pemilik.payments.create', $booking) }}" class="px-5 py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">
                                        ↻ Unggah Ulang Bukti Bayar
                                    </a>
                                @elseif ($booking->status_reservasi === 'MENUNGGU_VERIFIKASI')
                                    <a href="{{ route('pemilik.bookings.show', $booking) }}" class="px-4 py-2 rounded-full bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-bold transition">
                                        Lihat Status Verifikasi →
                                    </a>
                                @elseif (in_array($booking->status_reservasi, ['LUNAS', 'BERLANGSUNG'], true))
                                    <a href="{{ route('pemilik.bookings.show', $booking) }}" class="px-4 py-2 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition">
                                        Lihat Detail &amp; Instruksi
                                    </a>
                                    <a href="https://wa.me/{{ $hostPhone }}?text={{ $waText }}" target="_blank" class="px-4 py-2 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition">
                                        💬 Hubungi via WhatsApp
                                    </a>
                                @elseif ($booking->status_reservasi === 'SELESAI')
                                    <a href="{{ route('pemilik.bookings.show', $booking) }}" class="px-4 py-2 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                        Detail Reservasi
                                    </a>
                                    @if (!$booking->review)
                                        <a href="{{ route('pemilik.reviews.create', $booking) }}" class="px-4 py-2 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-xs transition">
                                            ★ Beri Ulasan Anabul
                                        </a>
                                    @else
                                        <span class="px-3.5 py-2 rounded-full bg-teal-50 text-teal-700 text-xs font-bold">
                                            ✓ Ulasan Terkirim ({{ $booking->review->rating }}★)
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl bg-white p-10 text-center border border-slate-100 space-y-4">
                        <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center mx-auto text-2xl">🐾</div>
                        <h3 class="text-lg font-extrabold text-slate-900">Belum Ada Reservasi pada Kategori Ini</h3>
                        <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                            Temukan pengasuh rumahan bebas kandang terverifikasi di Bandung dan ajukan penitipan pertama untuk anabul kesayangan Anda.
                        </p>
                        <a href="{{ route('caretakers.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-md shadow-orange-500/20 transition">
                            Cari Pengasuh Bandung →
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- RIGHT SIDEBAR (4 Cols) --}}
            <aside class="lg:col-span-4 space-y-5">
                {{-- Standar Nyaman PetPals --}}
                <div class="rounded-3xl bg-[#EDF8F6] border border-teal-100 p-6 space-y-3.5">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold text-xs">🛡️</span>
                        <h3 class="text-sm font-extrabold text-teal-950">Standar Nyaman PetPals</h3>
                    </div>
                    <p class="text-xs text-teal-900/80 leading-relaxed">
                        Semua host penitipan di Bandung telah melewati verifikasi KTP/KTM, pengecekan kebersihan ruangan, dan komitmen tanpa kandang sempit.
                    </p>
                    <ul class="space-y-2 text-xs font-semibold text-teal-900">
                        <li class="flex items-center gap-2"><span class="text-teal-600 font-bold">✓</span> Maksimal 3–4 anabul per rumah tinggal</li>
                        <li class="flex items-center gap-2"><span class="text-teal-600 font-bold">✓</span> Update foto &amp; status makan 2x sehari</li>
                        <li class="flex items-center gap-2"><span class="text-teal-600 font-bold">✓</span> Koneksi darurat klinik hewan 24 jam</li>
                    </ul>
                </div>

                {{-- Bantuan Booking --}}
                <div class="rounded-3xl bg-white border border-slate-100 p-6 shadow-xs space-y-3">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-orange-500">BANTUAN BOOKING</span>
                    <h3 class="text-base font-extrabold text-slate-900">Butuh Konsultasi?</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Tim Pet Concierge kami siap membantu penjemputan darurat, penjadwalan ulang, atau kebutuhan pakan khusus.
                    </p>
                    <a href="https://wa.me/6281200000001" target="_blank" class="block w-full py-2.5 px-4 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold text-center transition">
                        💬 Hubungi Concierge Bandung
                    </a>
                </div>

                {{-- Area Penitipan Populer --}}
                <div class="rounded-3xl bg-white border border-slate-100 p-6 shadow-xs space-y-3">
                    <h3 class="text-sm font-extrabold text-slate-900">Area Penitipan Populer</h3>
                    <p class="text-xs text-slate-500">Cari pengasuh lain di sekitar domisili Anda di Bandung:</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['Dago Atas', 'Buah Batu', 'Sukajadi', 'Ciumbuleuit', 'Antapani'] as $area)
                            <a href="{{ route('caretakers.index', ['kecamatan' => $area]) }}" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-orange-50 hover:text-orange-600 text-xs font-bold text-slate-700 transition">
                                {{ $area }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection