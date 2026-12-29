@extends('layouts.pengasuh')

@section('title', 'Ringkasan Dasbor Pengasuh — PetPals Bandung')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Verification Alert Banner jika belum TERVERIFIKASI --}}
        @if ($caretaker->status_verifikasi !== 'TERVERIFIKASI')
            <div class="rounded-3xl {{ $caretaker->status_verifikasi === 'DITOLAK' ? 'bg-rose-50 border-rose-200' : 'bg-amber-50 border-amber-200' }} border p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <span class="px-2.5 py-0.5 rounded-full {{ $caretaker->status_verifikasi === 'DITOLAK' ? 'bg-rose-600' : 'bg-amber-500' }} text-white text-[10px] font-extrabold uppercase">
                        {{ $caretaker->status_verifikasi === 'DITOLAK' ? 'VERIFIKASI DITOLAK ADMIN' : 'MENUNGGU VERIFIKASI ADMIN' }}
                    </span>
                    <h2 class="text-base font-extrabold text-slate-900">
                        {{ $caretaker->status_verifikasi === 'DITOLAK' ? 'Mohon Perbaiki Profil Hunian & Dokumen KTP/KTM Anda' : 'Profil Hunian Anda Sedang Ditinjau Tim Operasional Bandung' }}
                    </h2>
                    <p class="text-xs text-slate-600">
                        Pastikan foto ruang bebas kandang, alamat kecamatan di Bandung, dan identitas KTP/KTM sudah lengkap agar profil tampil di katalog pencarian publik.
                    </p>
                </div>
                <a href="{{ route('pengasuh.profile.edit') }}" class="px-5 py-2.5 rounded-full bg-slate-900 text-white text-xs font-bold shrink-0 text-center">
                    Lengkapi Profil &amp; Foto →
                </a>
            </div>
        @endif

        {{-- Welcome Header --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-teal-600">
                    🏠 HOST CAGE-FREE • {{ strtoupper($caretaker->kecamatan) }}, BANDUNG
                </p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Halo, {{ $caretaker->user->nama }}!
                </h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Pantau pengajuan penitipan baru, rutinitas anabul yang sedang menginap, dan pencairan dana escrow Anda.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('pengasuh.profile.edit') }}" class="px-4 py-2.5 rounded-full bg-white border border-slate-200 hover:border-teal-400 text-xs font-bold text-slate-800 transition">
                    ⚙️ Atur Tarif (Rp {{ number_format($caretaker->tarif_harian, 0, ',', '.') }}/hari)
                </a>
                <a href="{{ route('pengasuh.requests.index') }}" class="px-5 py-2.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-md shadow-orange-500/20 transition">
                    Cek Pengajuan Masuk ({{ $stats['pending_count'] }})
                </a>
            </div>
        </div>

        {{-- 4 KPI Metric Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">Pengajuan Baru</span>
                    <span class="w-8 h-8 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center text-sm font-bold">📩</span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900">{{ $stats['pending_count'] }} <span class="text-xs font-semibold text-slate-400">permintaan</span></p>
                <p class="text-[11px] font-semibold text-orange-600">Segera konfirmasi maks. 24 jam</p>
            </div>

            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">Okupansi Cage-Free</span>
                    <span class="w-8 h-8 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-sm font-bold">🐾</span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900">
                    {{ $stats['active_count'] }} / {{ $stats['kapasitas_maks'] }} <span class="text-xs font-semibold text-slate-400">slot anabul</span>
                </p>
                <p class="text-[11px] font-semibold text-teal-700">Sisa {{ max(0, $stats['kapasitas_maks'] - $stats['active_count']) }} slot kosong tersedia</p>
            </div>

            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">Dana Escrow Berjalan</span>
                    <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold">🔒</span>
                </div>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900">Rp {{ number_format($stats['escrow_aktif'], 0, ',', '.') }}</p>
                <p class="text-[11px] font-semibold text-sky-700">Cair otomatis saat check-out selesai</p>
            </div>

            <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-2xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">Total Pendapatan Selesai</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">💰</span>
                </div>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</p>
                <p class="text-[11px] font-semibold text-emerald-700">★ {{ number_format($caretaker->rating_rata, 1) }} Rating ({{ $stats['completed_count'] }} selesai)</p>
            </div>
        </div>

        {{-- Main 2-Column Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- LEFT (7 Cols): Pengajuan Masuk Terbaru --}}
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">📩 Pengajuan Menunggu Persetujuan</h2>
                    <a href="{{ route('pengasuh.requests.index') }}" class="text-xs font-bold text-orange-600 hover:underline">Lihat Semua →</a>
                </div>

                @forelse ($pendingRequests->take(3) as $req)
                    <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-xs space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-extrabold">
                                    ⏳ Perlu Konfirmasi
                                </span>
                                <span class="text-xs font-extrabold text-slate-400">#{{ $req->kode_booking }}</span>
                            </div>
                            <span class="text-sm font-extrabold text-teal-700">
                                +Rp {{ number_format($req->tarif_per_hari * $req->durasi_hari, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900">
                                    🐾 {{ $req->pet->nama }} <span class="text-xs font-semibold text-slate-500">({{ $req->pet->ras ?? $req->pet->jenis }}, {{ $req->pet->berat_badan ?? 4 }} kg)</span>
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Pemilik: <strong>{{ $req->owner->nama }}</strong> • 📅 {{ \Carbon\Carbon::parse($req->tgl_mulai)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($req->tgl_selesai)->translatedFormat('d M Y') }} ({{ $req->durasi_hari }} hari)
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <form action="{{ route('pengasuh.requests.approve', $req) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-4 py-2 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition cursor-pointer">
                                        ✓ Terima Slot
                                    </button>
                                </form>
                                <a href="{{ route('pengasuh.requests.index') }}" class="px-3.5 py-2 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-3xl bg-white p-8 text-center border border-slate-100 space-y-2">
                        <p class="text-sm font-extrabold text-slate-800">Tidak Ada Pengajuan Tertunda</p>
                        <p class="text-xs text-slate-500">Semua permintaan penitipan masuk sudah Anda tindak lanjuti.</p>
                    </div>
                @endforelse
            </div>

            {{-- RIGHT (5 Cols): Anabul Aktif & Ulasan Terbaru --}}
            <div class="lg:col-span-5 space-y-5">
                <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-extrabold text-slate-900">🏡 Sedang Menginap / Siap Check-In</h3>
                        <a href="{{ route('pengasuh.active.index') }}" class="text-xs font-bold text-teal-600 hover:underline">Kelola →</a>
                    </div>

                    @forelse ($activeBookings->take(3) as $act)
                        <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100 flex items-center justify-between gap-2">
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">{{ $act->pet->nama }} ({{ $act->pet->jenis }})</p>
                                <p class="text-[11px] text-slate-500">Check-out: {{ \Carbon\Carbon::parse($act->tgl_selesai)->translatedFormat('d M Y') }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full {{ $act->status_reservasi === 'BERLANGSUNG' ? 'bg-emerald-100 text-emerald-800' : 'bg-teal-100 text-teal-800' }} text-[10px] font-extrabold">
                                {{ $act->status_reservasi === 'BERLANGSUNG' ? 'Berlangsung' : 'Lunas • Siap' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada anabul yang terjadwal menginap saat ini.</p>
                    @endforelse
                </div>

                <div class="rounded-3xl bg-[#EDF8F6] border border-teal-100 p-6 space-y-3">
                    <h3 class="text-sm font-extrabold text-teal-950">📋 Pengingat SOP Harian Mitra</h3>
                    <ul class="space-y-2 text-xs text-teal-900">
                        <li>✓ Kirim foto &amp; video aktivitas makan pagi/sore via WhatsApp pemilik.</li>
                        <li>✓ Pastikan pintu pagar &amp; balkon tertutup rapat (*100% cage-free*).</li>
                        <li>✓ Klik <strong>Selesaikan Penitipan</strong> saat penjemputan agar dana escrow cair.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection