@extends('layouts.pengasuh')

@section('title', 'Riwayat & Rating — Portal Mitra Pengasuh PetPals')

@section('content')
@php
    $completedCount = $historyBookings->where('status_reservasi', 'SELESAI')->count();
@endphp

<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Header --}}
        <div class="space-y-1">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-teal-600">📊 REKAP PENDAPATAN &amp; REPUTASI HOST</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Penitipan &amp; Ulasan</h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Pantau histori pencairan dana penitipan selesai serta testimoni asli dari para orang tua anabul di Bandung.
            </p>
        </div>

        {{-- 3 Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-1.5">
                <span class="text-xs font-bold text-slate-400">Total Pendapatan Bersih</span>
                <p class="text-2xl font-extrabold text-teal-700">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500">Dari {{ $completedCount }} reservasi selesai</p>
            </div>

            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-1.5">
                <span class="text-xs font-bold text-slate-400">Rating Rata-Rata Host</span>
                <p class="text-2xl font-extrabold text-slate-900">★ {{ number_format($caretaker->rating_rata, 1) }} <span class="text-xs font-semibold text-slate-400">/ 5.0</span></p>
                <p class="text-[11px] text-orange-600 font-semibold">{{ $reviews->count() }} ulasan terverifikasi</p>
            </div>

            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-1.5">
                <span class="text-xs font-bold text-slate-400">Tarif Harian Aktif</span>
                <p class="text-2xl font-extrabold text-slate-900">Rp {{ number_format($caretaker->tarif_harian, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500">Kapasitas maks. {{ $caretaker->kapasitas_maks ?? 3 }} anabul</p>
            </div>
        </div>

        {{-- 2-Column Content: Left History Table/Cards (7 Cols) + Right Reviews (5 Cols) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- LEFT: RIWAYAT PENITIPAN --}}
            <div class="lg:col-span-7 space-y-4">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">🧾 Riwayat Transaksi Penitipan</h2>

                @forelse ($historyBookings as $item)
                    @php
                        $isDone = $item->status_reservasi === 'SELESAI';
                        $netAmount = (float) $item->tarif_per_hari * (int) $item->durasi_hari;
                    @endphp
                    <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full {{ $isDone ? 'bg-teal-50 text-teal-800 border-teal-200' : 'bg-rose-50 text-rose-700 border-rose-200' }} border text-[10px] font-extrabold">
                                    {{ $isDone ? '✓ Selesai & Cair' : '✕ Dibatalkan' }}
                                </span>
                                <span class="text-xs font-extrabold text-slate-400">#{{ $item->kode_booking }}</span>
                            </div>
                            <span class="text-sm font-extrabold {{ $isDone ? 'text-slate-900' : 'text-slate-400 line-through' }}">
                                Rp {{ number_format($netAmount, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <div>
                                <p class="font-extrabold text-slate-900 text-sm">
                                    🐾 {{ $item->pet->nama }} <span class="font-normal text-slate-500">({{ $item->pet->ras ?? $item->pet->jenis }})</span>
                                </p>
                                <p class="text-slate-500 mt-0.5">
                                    Pemilik: <strong>{{ $item->owner->nama }}</strong> • 📅 {{ \Carbon\Carbon::parse($item->tgl_mulai)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($item->tgl_selesai)->translatedFormat('d M Y') }} ({{ $item->durasi_hari }} hari)
                                </p>
                            </div>

                            @if ($isDone)
                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold self-start sm:self-center">
                                    {{ $item->review ? '★ Diulas (' . $item->review->rating . '.0)' : 'Belum Diulas' }}
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="rounded-3xl bg-white p-8 text-center border border-slate-100 space-y-2">
                        <p class="text-sm font-extrabold text-slate-800">Belum Ada Riwayat Penitipan</p>
                        <p class="text-xs text-slate-500">Riwayat reservasi yang telah selesai akan tercatat rapi di sini.</p>
                    </div>
                @endforelse
            </div>

            {{-- RIGHT: ULASAN TERVERIFIKASI --}}
            <div class="lg:col-span-5 space-y-4">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">⭐ Ulasan dari Pemilik Hewan</h2>

                @forelse ($reviews as $review)
                    <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($review->booking->owner->nama ?? 'P', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">{{ $review->booking->owner->nama ?? 'Pemilik Anabul' }}</p>
                                    <p class="text-[10px] font-semibold text-teal-700">
                                        ✓ Penitipan {{ $review->booking->pet->nama ?? 'Anabul' }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right">
                                <span class="text-orange-400 text-xs font-bold">
                                    {{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', max(0, 5 - (int) $review->rating)) }}
                                </span>
                                <span class="text-[10px] text-slate-400 block">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                            "{{ $review->ulasan }}"
                        </p>
                    </div>
                @empty
                    <div class="rounded-3xl bg-white p-8 text-center border border-slate-100 space-y-2">
                        <p class="text-sm font-extrabold text-slate-800">Belum Ada Ulasan Masuk</p>
                        <p class="text-xs text-slate-500">Berikan pelayanan terbaik dan laporan WA rutin agar pemilik anabul memberikan rating bintang 5!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection