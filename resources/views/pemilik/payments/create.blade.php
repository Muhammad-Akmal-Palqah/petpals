@extends('layouts.pemilik')

@section('title', 'Pembayaran Reservasi #' . $booking->kode_booking . ' — PetPals')

@section('content')
@php
    $isRejected = $booking->status_reservasi === 'DITOLAK' || ($booking->payment && $booking->payment->status_verifikasi === 'DITOLAK');
    $petPhoto = $booking->pet->foto_path
        ? asset('storage/' . $booking->pet->foto_path)
        : 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=300&q=80';
    $hostPhoto = $booking->caretaker->photos->first()
        ? asset('storage/' . $booking->caretaker->photos->first()->foto_path)
        : 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=300&q=80';
@endphp

<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Top Breadcrumb & Security Badge --}}
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-1.5 font-semibold text-slate-400">
                <a href="{{ route('pemilik.dashboard') }}" class="hover:text-orange-500">‹ Reservasi Saya</a>
                <span>/</span>
                <span class="text-slate-700 font-bold">Pembayaran #{{ $booking->kode_booking }}</span>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-50 text-teal-800 text-[11px] font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                Sesi Aman • Terenkripsi 256-bit SSL
            </span>
        </div>

        {{-- Status Banner (Hijau jika Disetujui / Merah jika Bukti Ditolak) --}}
        @if ($isRejected)
            <div class="rounded-3xl bg-rose-50 border border-rose-200 p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-rose-600 text-white flex items-center justify-center font-extrabold shrink-0">
                        !
                    </div>
                    <div class="space-y-1">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-extrabold uppercase">
                            DITOLAK VERIFIKATOR
                        </span>
                        <h1 class="text-lg sm:text-xl font-extrabold text-rose-950">Bukti Pembayaran Belum Sesuai</h1>
                        <p class="text-xs sm:text-sm text-rose-900 leading-relaxed">
                            <strong>Alasan Penolakan:</strong> "{{ $booking->payment->catatan_admin ?? 'Nominal pada struk mutasi tidak sesuai dengan total tagihan atau gambar struk kurang terbaca. Mohon unggah ulang bukti transfer yang valid.' }}"
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-rose-200 px-4 py-3 text-left lg:text-right shrink-0">
                    <span class="text-[10px] font-extrabold uppercase text-rose-500 block">Batas Waktu Perbaikan</span>
                    <span class="text-base sm:text-lg font-extrabold text-rose-700">05 jam 24 mnt</span>
                    <span class="text-[10px] text-slate-400 block">Otomatis batal bila lewat tenggat</span>
                </div>
            </div>
        @else
            <div class="rounded-3xl bg-[#E7F6F3] border border-teal-200/80 p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-teal-600 text-white flex items-center justify-center font-extrabold shrink-0">
                        ✓
                    </div>
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-lg sm:text-xl font-extrabold text-teal-950">Pengajuan Anda telah DISETUJUI!</h1>
                            <span class="px-2.5 py-0.5 rounded-full bg-teal-600 text-white text-[10px] font-extrabold">MITRA TERVERIFIKASI</span>
                        </div>
                        <p class="text-xs sm:text-sm text-teal-900 leading-relaxed">
                            <strong>{{ $booking->caretaker->user->nama }}</strong> siap menyambut <strong>{{ $booking->pet->nama }}</strong>. Selesaikan pembayaran sebelum batas waktu untuk mengamankan slot bebas kandang pilihan Anda.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-teal-200 px-4 py-3 text-left lg:text-right shrink-0">
                    <span class="text-[10px] font-extrabold uppercase text-slate-400 block">Batas Waktu Bayar</span>
                    <span class="text-base sm:text-lg font-extrabold text-teal-700">⏱ 11 jam 45 menit lagi</span>
                </div>
            </div>
        @endif

        {{-- Main 2-Column Payment Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            {{-- LEFT COLUMN: PAYMENT METHOD & UPLOAD PROOF (7 Cols) --}}
            <div class="lg:col-span-7 space-y-6">
                <form action="{{ route('pemilik.payments.store', $booking) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    {{-- CARD 1: METODE PEMBAYARAN --}}
                    <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-5">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-full bg-orange-500 text-white text-xs font-extrabold flex items-center justify-center">1</span>
                                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                                    {{ $isRejected ? 'Unggah Ulang Bukti Pembayaran' : 'Metode Pembayaran' }}
                                </h2>
                            </div>
                            <span class="text-[11px] font-bold text-teal-700">✓ Bebas Biaya Admin</span>
                        </div>

                        {{-- Method Selector Tabs --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="QRIS" class="peer sr-only" checked onchange="togglePaymentMethod('QRIS')">
                                <div class="rounded-2xl border-2 border-slate-200 p-4 peer-checked:border-orange-500 peer-checked:bg-orange-50/40 transition h-full">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs sm:text-sm font-extrabold text-slate-900">QRIS PetPals</span>
                                        <span class="px-2 py-0.5 rounded-full bg-orange-500 text-white text-[10px] font-bold">Otomatis</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500">BCA, Mandiri, GoPay, OVO, Dana, ShopeePay &amp; m-Banking</p>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="TRANSFER" class="peer sr-only" onchange="togglePaymentMethod('TRANSFER')">
                                <div class="rounded-2xl border-2 border-slate-200 p-4 peer-checked:border-orange-500 peer-checked:bg-orange-50/40 transition h-full">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs sm:text-sm font-extrabold text-slate-900">Transfer Manual / VA</span>
                                        <span class="px-2 py-0.5 rounded-full bg-sky-100 text-sky-800 text-[10px] font-bold">BCA Escrow</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500">Konfirmasi manual lewat upload struk / mutasi rekening</p>
                                </div>
                            </label>
                        </div>

                        {{-- Panel QRIS --}}
                        <div id="panelQris" class="rounded-2xl bg-[#F8FAFC] border border-slate-200/80 p-5 text-center space-y-3">
                            <div class="flex items-center justify-between max-w-xs mx-auto">
                                <span class="text-xs font-extrabold text-slate-900">🐾 PetPals</span>
                                <span class="px-2 py-0.5 rounded bg-sky-100 text-sky-800 text-[10px] font-extrabold">QRIS NASIONAL</span>
                            </div>

                            {{-- Stylized SVG QR Code --}}
                            <div class="w-44 h-44 mx-auto bg-white p-3 rounded-2xl border border-slate-200 shadow-2xs flex items-center justify-center">
                                <svg viewBox="0 0 100 100" class="w-full h-full text-slate-900" fill="currentColor">
                                    <path d="M10 10h25v25H10V10zm5 5v15h15V15H15zm5 5h5v5h-5v-5zm45-10h25v25H65V10zm5 5v15h15V15H70zm5 5h5v5h-5v-5zM10 65h25v25H10V65zm5 5v15h15V70H15zm5 5h5v5h-5v-5zm25-65h5v10h-5V10zm10 5h5v15h-5V15zM45 30h10v5H45v-5zm-5 10h15v10H40V40zm20 5h10v5H60v-5zm15-5h15v10H75V40zM10 45h10v10H10V45zm15 5h10v5H25v-5zm20 5h10v15H45V55zm15 5h10v10H60V60zm15 10h15v20H75V70zm-30 10h20v10H45V80z"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-extrabold text-slate-900">NMID: ID1024299104881</p>
                                <p class="text-[11px] text-slate-500">PetPals Indonesia • Bandung Hub</p>
                            </div>
                            <p class="text-[11px] text-slate-400">
                                Dapat discan melalui semua aplikasi m-Banking dan e-Wallet di Indonesia.
                            </p>
                        </div>

                        {{-- Panel Transfer Bank BCA --}}
                        <div id="panelTransfer" class="hidden rounded-2xl bg-[#F8FAFC] border border-slate-200/80 p-5 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="px-3 py-1.5 rounded-xl bg-sky-700 text-white text-xs font-extrabold">BCA</span>
                                    <div>
                                        <p class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide" id="bcaRekNumber">7700-888-219</p>
                                        <p class="text-xs text-slate-500">a.n PT Sahabat Satwa Bebas (PetPals Escrow)</p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onclick="navigator.clipboard?.writeText('7700888219'); this.textContent='✓ Tersalin'; setTimeout(() => this.textContent='Salin No. Rek', 2000);"
                                    class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-xs font-bold text-slate-800 cursor-pointer transition"
                                >
                                    Salin No. Rek
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-500">
                                ⓘ Pastikan nominal yang ditransfer pas hingga digit terakhir sebesar <strong>Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</strong>.
                            </p>
                        </div>
                    </div>

                    {{-- CARD 2: UNGGAH BUKTI PEMBAYARAN --}}
                    <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-5">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-full bg-orange-500 text-white text-xs font-extrabold flex items-center justify-center">2</span>
                                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Unggah Bukti Pembayaran</h2>
                            </div>
                            <span class="text-[11px] font-bold text-slate-400">Wajib diunggah</span>
                        </div>

                        {{-- File Dropzone --}}
                        <label for="buktiBayarInput" class="block rounded-2xl border-2 border-dashed border-orange-300 bg-orange-50/30 hover:bg-orange-50/60 p-6 sm:p-8 text-center cursor-pointer transition">
                            <div class="w-11 h-11 rounded-2xl bg-orange-100 text-orange-500 flex items-center justify-center mx-auto mb-3 text-lg font-bold">
                                ☁️
                            </div>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900">
                                Tarik &amp; lepas struk pembayaran di sini atau <span class="text-orange-600 underline">Klik untuk Upload</span>
                            </p>
                            <p class="text-[11px] text-slate-500 mt-1">
                                Format didukung: JPG, PNG, atau PDF maksimal 5MB. Pastikan nominal &amp; waktu transaksi terlihat jelas.
                            </p>
                            <input
                                type="file"
                                id="buktiBayarInput"
                                name="bukti_bayar"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required
                                onchange="previewBuktiFile(this)"
                                class="sr-only"
                            >
                        </label>

                        {{-- Selected File Preview Pill --}}
                        <div id="selectedFileBox" class="hidden rounded-2xl bg-teal-50 border border-teal-200 px-4 py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-xl bg-teal-600 text-white flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                                <div class="truncate">
                                    <p id="selectedFileName" class="text-xs font-extrabold text-teal-950 truncate"></p>
                                    <p id="selectedFileSize" class="text-[10px] text-teal-700">Siap diunggah ke verifikator</p>
                                </div>
                            </div>
                            <button type="button" onclick="clearBuktiFile()" class="text-xs font-bold text-rose-600 hover:underline shrink-0 cursor-pointer">Hapus</button>
                        </div>

                        {{-- Confirmation Checkbox --}}
                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-slate-700">
                            <input type="checkbox" required class="mt-0.5 rounded accent-orange-500">
                            <span>
                                Saya telah mentransfer nominal yang tepat sebesar <strong>Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</strong>, rekening tujuan sudah sesuai, dan foto bukti bayar tidak terpotong.
                            </span>
                        </label>

                        {{-- Action Buttons --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                            <button type="submit" class="flex-1 py-3.5 px-6 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold shadow-lg shadow-orange-500/25 transition cursor-pointer">
                                {{ $isRejected ? '↻ Unggah Ulang Bukti Pembayaran' : '📤 Kirim Bukti Pembayaran' }}
                            </button>

                            @if ($isRejected)
                                <a href="https://wa.me/6281200000001?text={{ urlencode('Halo Tim Verifikasi PetPals, saya butuh bantuan terkait pembayaran reservasi #' . $booking->kode_booking) }}" target="_blank" class="py-3.5 px-5 rounded-full bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold text-center transition">
                                    💬 Bantuan CS WhatsApp
                                </a>
                            @else
                                <span class="px-4 py-3 rounded-full bg-amber-50 text-amber-700 text-xs font-extrabold text-center">
                                    • Menunggu Verifikasi
                                </span>
                            @endif
                        </div>
                    </div>
                </form>

                {{-- Riwayat Verifikasi & Percobaan (Muncul jika pernah ditolak) --}}
                @if ($isRejected)
                    <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">🕒 Riwayat Verifikasi &amp; Percobaan</h3>
                            <span class="text-[11px] font-bold text-slate-400">Catatan Aktivitas</span>
                        </div>

                        <div class="space-y-3">
                            <div class="rounded-2xl bg-rose-50/70 border border-rose-200 p-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-extrabold text-rose-800">Percobaan Sebelumnya — DITOLAK</span>
                                    <span class="text-[10px] text-slate-400">{{ $booking->payment?->updated_at?->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                <p class="text-[11px] text-rose-900 font-semibold">
                                    Catatan Admin: "{{ $booking->payment->catatan_admin ?? 'Nominal transfer belum sesuai total tagihan sistem.' }}"
                                </p>
                            </div>

                            <div class="rounded-2xl bg-teal-50/60 border border-teal-100 p-4 flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-xs font-extrabold text-teal-900">Reservasi Diterima oleh Host</p>
                                    <p class="text-[11px] text-teal-700">Pengasuh {{ $booking->caretaker->user->nama }} telah menyetujui jadwal menginap {{ $booking->pet->nama }}.</p>
                                </div>
                                <span class="text-teal-600 font-bold text-xs">✓</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- RIGHT COLUMN: RINGKASAN PEMESANAN & ESCROW (5 Cols) --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-5">
                <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 class="text-base font-extrabold text-slate-900">Ringkasan Pemesanan</h3>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[10px] font-extrabold">
                            ID: {{ $booking->kode_booking }}
                        </span>
                    </div>

                    {{-- Host Mini Card --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ $hostPhoto }}" alt="{{ $booking->caretaker->user->nama }}" class="w-12 h-12 rounded-2xl object-cover shrink-0">
                        <div>
                            <h4 class="text-sm font-extrabold text-slate-900">{{ $booking->caretaker->user->nama }}</h4>
                            <p class="text-xs text-slate-500">📍 {{ $booking->caretaker->kecamatan }}, Bandung</p>
                            <span class="text-[10px] font-bold text-teal-700">✓ Mitra Cage-Free Terverifikasi</span>
                        </div>
                    </div>

                    {{-- Guest Pet Card --}}
                    <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100 flex items-center gap-3">
                        <img src="{{ $petPhoto }}" alt="{{ $booking->pet->nama }}" class="w-11 h-11 rounded-xl object-cover shrink-0">
                        <div>
                            <span class="text-[9px] font-extrabold uppercase tracking-wider text-orange-500 block">TAMU ANABUL</span>
                            <p class="text-xs font-extrabold text-slate-900">{{ $booking->pet->nama }}</p>
                            <p class="text-[11px] text-slate-500">{{ $booking->pet->ras ?? $booking->pet->jenis }} • {{ $booking->pet->berat_badan ?? 4 }} kg • Vaksin Lengkap</p>
                        </div>
                    </div>

                    {{-- Schedule & Price Breakdown --}}
                    <div class="space-y-2.5 text-xs pt-1">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Layanan</span>
                            <span class="font-extrabold text-slate-800">{{ $booking->jenis_layanan === 'MENGINAP' ? 'Menginap 24J Bebas Kandang' : 'Daycare Siang' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Jadwal Penitipan</span>
                            <span class="font-extrabold text-slate-800">
                                {{ \Carbon\Carbon::parse($booking->tgl_mulai)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($booking->tgl_selesai)->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        <div class="flex justify-between pb-3 border-b border-slate-100">
                            <span class="text-slate-400">Durasi Waktu</span>
                            <span class="font-extrabold text-slate-800">{{ $booking->durasi_hari }} Hari / Malam</span>
                        </div>

                        <div class="flex justify-between text-slate-600 pt-1">
                            <span>Tarif Boarding ({{ $booking->durasi_hari }} x Rp {{ number_format($booking->tarif_per_hari, 0, ',', '.') }})</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($booking->tarif_per_hari * $booking->durasi_hari, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Layanan Platform &amp; Asuransi Vet</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($booking->biaya_layanan, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <div>
                                <span class="text-xs font-extrabold text-slate-900 block">Total Pembayaran</span>
                                <span class="text-[10px] text-slate-400">Sudah termasuk proteksi</span>
                            </div>
                            <span class="text-xl sm:text-2xl font-extrabold text-orange-600">
                                Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    {{-- Escrow Security Box --}}
                    <div class="rounded-2xl bg-[#EDF8F6] border border-teal-100 p-4 space-y-1">
                        <p class="text-xs font-extrabold text-teal-950">🛡️ Jaminan Keamanan PetPals Escrow</p>
                        <p class="text-[11px] text-teal-800 leading-relaxed">
                            Dana disimpan aman di rekening penampung resmi PetPals dan baru diteruskan ke pengasuh setelah {{ $booking->pet->nama }} selesai dititipkan dalam kondisi sehat dan selamat.
                        </p>
                    </div>

                    <div class="flex items-center justify-between text-[11px] pt-1">
                        <span class="text-slate-400">Kendala verifikasi?</span>
                        <a href="https://wa.me/6281200000001" target="_blank" class="font-extrabold text-sky-600 hover:underline">
                            💬 Tanya Tim PetPals via CS
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function togglePaymentMethod(method) {
        const qris = document.getElementById('panelQris');
        const transfer = document.getElementById('panelTransfer');
        if (method === 'QRIS') {
            qris.classList.remove('hidden');
            transfer.classList.add('hidden');
        } else {
            qris.classList.add('hidden');
            transfer.classList.remove('hidden');
        }
    }

    function previewBuktiFile(input) {
        const box = document.getElementById('selectedFileBox');
        if (input.files && input.files[0]) {
            const file = input.files[0];
            document.getElementById('selectedFileName').textContent = file.name;
            document.getElementById('selectedFileSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB • Berhasil dilampirkan';
            box.classList.remove('hidden');
        }
    }

    function clearBuktiFile() {
        const input = document.getElementById('buktiBayarInput');
        input.value = '';
        document.getElementById('selectedFileBox').classList.add('hidden');
    }
</script>
@endpush