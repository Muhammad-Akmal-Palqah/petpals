@extends('layouts.admin')

@section('title', 'Dasbor Operasional Bandung — Admin PetPals')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Header --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-500">
                    🛡️ PUSAT KENDALI OPERASIONAL • KOTA BANDUNG
                </p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Dasbor Operasional PetPals
                </h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Ringkasan arus kas escrow, validasi bukti pembayaran, serta audit kelayakan hunian mitra pengasuh bebas kandang.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.payments.index') }}" class="px-4 py-2.5 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                    Verifikasi Pembayaran ({{ $stats['pending_payments'] }})
                </a>
                <a href="{{ route('admin.caretakers.index') }}" class="px-4 py-2.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    Audit Mitra Pengasuh ({{ $stats['pending_caretakers'] }})
                </a>
            </div>
        </div>

        {{-- 4 KPI Metric Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">Antrean Pembayaran</span>
                    <span class="w-8 h-8 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-sm font-bold">💳</span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900">{{ $stats['pending_payments'] }} <span class="text-xs font-semibold text-slate-400">struk</span></p>
                <p class="text-[11px] font-semibold text-teal-700">Menunggu validasi QRIS / BCA</p>
            </div>

            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">Antrean Mitra Baru</span>
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold">🪪</span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900">{{ $stats['pending_caretakers'] }} <span class="text-xs font-semibold text-slate-400">host</span></p>
                <p class="text-[11px] font-semibold text-amber-700">Audit KTP/KTM &amp; ruang rumah</p>
            </div>

            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">Dana Escrow Tertahan</span>
                    <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold">🔒</span>
                </div>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900">Rp {{ number_format($stats['escrow_held'], 0, ',', '.') }}</p>
                <p class="text-[11px] font-semibold text-sky-700">{{ $stats['active_stays'] }} penitipan lunas &amp; berjalan</p>
            </div>

            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">Total GMV Terkonfirmasi</span>
                    <span class="w-8 h-8 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center text-sm font-bold">📈</span>
                </div>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900">Rp {{ number_format($stats['gmv_total'], 0, ',', '.') }}</p>
                <p class="text-[11px] font-semibold text-orange-600">Pendapatan Fee: Rp {{ number_format($stats['platform_revenue'], 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Main Grid: Left Priority Queues (8 Cols) + Right Bandung Coverage (4 Cols) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 space-y-6">
                {{-- Antrean Pembayaran Masuk --}}
                <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-extrabold text-slate-900">💳 Antrean Validasi Pembayaran Terbaru</h2>
                        <a href="{{ route('admin.payments.index') }}" class="text-xs font-bold text-teal-600 hover:underline">Kelola Semua →</a>
                    </div>

                    @forelse ($pendingPayments->take(4) as $pay)
                        <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-teal-100 text-teal-800 text-[10px] font-extrabold">{{ $pay->metode_pembayaran }}</span>
                                    <span class="text-xs font-extrabold text-slate-900">#{{ $pay->booking->kode_booking }}</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1">
                                    Pemilik: <strong>{{ $pay->booking->owner->nama }}</strong> → Pengasuh: <strong>{{ $pay->booking->caretaker->user->nama }}</strong>
                                </p>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-3">
                                <span class="text-sm font-extrabold text-slate-900">Rp {{ number_format($pay->nominal, 0, ',', '.') }}</span>
                                <a href="{{ route('admin.payments.index') }}" class="px-4 py-2 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                                    Periksa Struk
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 py-2">Tidak ada bukti pembayaran yang menunggu verifikasi.</p>
                    @endforelse
                </div>

                {{-- Antrean Verifikasi Pengasuh --}}
                <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-extrabold text-slate-900">🪪 Pengajuan Mitra Pengasuh Baru</h2>
                        <a href="{{ route('admin.caretakers.index') }}" class="text-xs font-bold text-orange-600 hover:underline">Audit Semua →</a>
                    </div>

                    @forelse ($pendingCaretakers->take(4) as $host)
                        <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-extrabold text-slate-900">{{ $host->user->nama }}</p>
                                <p class="text-xs text-slate-500">
                                    📍 {{ $host->kecamatan }}, Bandung • Tarif: Rp {{ number_format($host->tarif_harian, 0, ',', '.') }}/hari • {{ $host->photos->count() }} foto rumah
                                </p>
                            </div>
                            <a href="{{ route('admin.caretakers.index') }}" class="px-4 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold text-center transition">
                                Tinjau KTP &amp; Foto
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 py-2">Seluruh pengajuan mitra pengasuh sudah selesai diaudit.</p>
                    @endforelse
                </div>
            </div>

            {{-- RIGHT SIDEBAR (4 Cols): Sebaran Host Bandung --}}
            <aside class="lg:col-span-4 space-y-5">
                <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-4">
                    <h3 class="text-base font-extrabold text-slate-900">📍 Sebaran Mitra Terverifikasi Bandung</h3>
                    <div class="space-y-2.5">
                        @forelse ($areaDistribution as $area)
                            <div class="flex items-center justify-between text-xs py-2 border-b border-slate-50 last:border-0">
                                <span class="font-bold text-slate-700">{{ $area->kecamatan }}</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-800 font-extrabold">
                                    {{ $area->total }} Host Aktif
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada host terverifikasi.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl bg-slate-900 text-white p-6 space-y-3">
                    <span class="px-2.5 py-1 rounded-full bg-orange-500 text-white text-[10px] font-extrabold uppercase">SOP AUDIT PETPALS</span>
                    <h3 class="text-base font-extrabold">Standar Kelayakan Mitra</h3>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li>1. Foto KTP / KTM Bandung sesuai nama akun.</li>
                        <li>2. Minimal 1 foto ruangan bersih tanpa kandang sempit.</li>
                        <li>3. Nominal struk transfer / QRIS sama persis dengan tagihan.</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection