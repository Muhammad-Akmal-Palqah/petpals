@extends('layouts.pemilik')

@section('title', 'Ajukan Penitipan Anabul — ' . $caretaker->user->nama . ' | PetPals')

@section('content')
@php
    $coverPhoto = $caretaker->photos->first()
        ? asset('storage/' . $caretaker->photos->first()->foto_path)
        : 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=800&q=80';
@endphp

<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Top Header & Stepper --}}
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-500">
                        📍 {{ strtoupper($caretaker->kecamatan) }}, BANDUNG • CAGE-FREE SANCTUARY
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Pemesanan Penitipan Anabul
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Lengkapi detail penitipan bebas kandang bersama {{ $caretaker->user->nama }}.
                    </p>
                </div>
                <span class="px-3.5 py-1.5 rounded-full bg-teal-50 text-teal-800 text-xs font-extrabold border border-teal-200">
                    ✓ Slot Tersedia &amp; Terverifikasi
                </span>
            </div>

            {{-- 4-Step Progress Bar --}}
            <div class="rounded-2xl bg-white p-3.5 sm:p-4 border border-slate-100 shadow-2xs grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-full bg-teal-600 text-white text-xs font-extrabold flex items-center justify-center shrink-0">1</span>
                    <div>
                        <p class="text-[10px] font-bold text-teal-600 uppercase">Langkah 1</p>
                        <p class="text-xs font-extrabold text-slate-900">Hewan &amp; Tanggal</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-full bg-orange-500 text-white text-xs font-extrabold flex items-center justify-center shrink-0">2</span>
                    <div>
                        <p class="text-[10px] font-bold text-orange-500 uppercase">Langkah 2</p>
                        <p class="text-xs font-extrabold text-slate-900">Instruksi Khusus</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-600 text-xs font-extrabold flex items-center justify-center shrink-0">3</span>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Langkah 3</p>
                        <p class="text-xs font-extrabold text-slate-800">Ringkasan Biaya</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-600 text-xs font-extrabold flex items-center justify-center shrink-0">4</span>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Langkah 4</p>
                        <p class="text-xs font-extrabold text-slate-800">Konfirmasi &amp; Ajukan</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Form Grid --}}
        <form action="{{ route('pemilik.bookings.store', $caretaker) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            @csrf

            {{-- LEFT COLUMN: FORM SECTIONS (8 Cols) --}}
            <div class="lg:col-span-8 space-y-6">
                {{-- STEP 1: PILIH HEWAN & DURASI PENITIPAN --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-5">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-teal-600 text-white text-xs font-extrabold flex items-center justify-center">1</span>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Pilih Hewan &amp; Durasi Penitipan</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-teal-50 text-teal-700 text-[10px] font-extrabold">Terverifikasi Vaksin</span>
                    </div>

                    <div>
                        <label for="bookingPetSelect" class="block text-xs font-extrabold text-slate-800 mb-1.5">Hewan Peliharaan Terdaftar</label>
                        <select
                            id="bookingPetSelect"
                            name="pet_id"
                            onchange="syncSidebarPet()"
                            class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 outline-none focus:border-orange-500"
                        >
                            @foreach ($pets as $pet)
                                <option
                                    value="{{ $pet->id }}"
                                    data-nama="{{ $pet->nama }}"
                                    data-info="{{ $pet->ras ?? $pet->jenis }} • {{ $pet->berat_badan ?? 4 }} kg"
                                    @selected((string) $selectedPetId === (string) $pet->id)
                                >
                                    {{ $pet->nama }} ({{ $pet->ras ?? $pet->jenis }}, {{ $pet->berat_badan ?? 4 }} kg) • Vaksin Lengkap
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tipe Layanan Cage-Free --}}
                    <div>
                        <label class="block text-xs font-extrabold text-slate-800 mb-2">Tipe Layanan Cage-Free</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_layanan" value="MENGINAP" class="peer sr-only" @checked($defaultLayanan === 'MENGINAP') onchange="updateBookingCalc()">
                                <div class="rounded-2xl border-2 border-slate-200 p-4 peer-checked:border-orange-500 peer-checked:bg-orange-50/50 transition">
                                    <p class="text-xs sm:text-sm font-extrabold text-slate-900">🏠 Menginap 24J</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Boarding Rumahan Bebas Kandang</p>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_layanan" value="DAYCARE" class="peer sr-only" @checked($defaultLayanan === 'DAYCARE') onchange="updateBookingCalc()">
                                <div class="rounded-2xl border-2 border-slate-200 p-4 peer-checked:border-orange-500 peer-checked:bg-orange-50/50 transition">
                                    <p class="text-xs sm:text-sm font-extrabold text-slate-900">☀️ Daycare Siang</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">08:00 – 18:00 WIB (Tanpa Nginap)</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Pilih Tanggal Penitipan --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-3.5">
                            <label for="bookStartDate" class="block text-[10px] font-extrabold uppercase text-slate-400 mb-1">Tanggal Check-In *</label>
                            <input
                                type="date"
                                id="bookStartDate"
                                name="tgl_mulai"
                                value="{{ $defaultStart }}"
                                min="{{ date('Y-m-d') }}"
                                required
                                onchange="updateBookingCalc()"
                                class="w-full bg-transparent text-xs sm:text-sm font-extrabold text-slate-900 outline-none"
                            >
                        </div>
                        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-3.5">
                            <label for="bookEndDate" class="block text-[10px] font-extrabold uppercase text-slate-400 mb-1">Tanggal Check-Out *</label>
                            <input
                                type="date"
                                id="bookEndDate"
                                name="tgl_selesai"
                                value="{{ $defaultEnd }}"
                                min="{{ date('Y-m-d') }}"
                                required
                                onchange="updateBookingCalc()"
                                class="w-full bg-transparent text-xs sm:text-sm font-extrabold text-slate-900 outline-none"
                            >
                        </div>
                    </div>

                    <div class="rounded-2xl bg-teal-50 border border-teal-200/80 px-4 py-3 text-xs font-bold text-teal-900">
                        ✓ <span id="validDateNotice">Tanggal valid dipilih: 2 Hari / Malam.</span> Tidak ada konflik jadwal dengan tamu anabul lain.
                    </div>
                </div>

                {{-- STEP 2: INSTRUKSI KHUSUS & RUTINITAS ANABUL --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-5">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-orange-500 text-white text-xs font-extrabold flex items-center justify-center">2</span>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Instruksi Khusus &amp; Rutinitas Anabul</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-extrabold">Wajib Diisi</span>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-800 mb-1.5">💊 Pemberian Obat, Salep, &amp; Vitamin</label>
                        <textarea
                            name="instruksi_obat"
                            rows="2"
                            placeholder="Contoh: Vitamin bulu NutriPlus Gel 1 sdt dicampur makanan malam. Tidak ada obat keras."
                            class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs font-medium text-slate-800 outline-none focus:border-orange-500"
                        ></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">🍽️ Frekuensi Makan</label>
                            <input
                                type="text"
                                name="jadwal_makan"
                                value="2x sehari (07:00 & 18:00 WIB)"
                                class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-800 outline-none focus:border-orange-500"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">Porsi &amp; Sajian Khusus</label>
                            <input
                                type="text"
                                name="porsi_makan"
                                placeholder="Contoh: 1 cup kibble + air matang"
                                class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-800 outline-none focus:border-orange-500"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">🏥 Klinik Hewan / Vet Langganan</label>
                            <input
                                type="text"
                                name="klinik_darurat"
                                placeholder="Contoh: Klinik Hewan Pasteur / RSH Unpad"
                                class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-800 outline-none focus:border-orange-500"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">Nomor WhatsApp Darurat</label>
                            <input
                                type="text"
                                name="wa_darurat"
                                value="{{ auth()->user()->no_hp ?? '' }}"
                                placeholder="0812-xxxx-xxxx"
                                class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-800 outline-none focus:border-orange-500"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-800 mb-1.5">🧡 Catatan Emosional &amp; Perilaku Anabul</label>
                        <textarea
                            name="catatan_emosional"
                            rows="2"
                            placeholder="Contoh: Takut petir/kembang api kencang, ramah dengan anabul lain, terbiasa tidur di kasur."
                            class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs font-medium text-slate-800 outline-none focus:border-orange-500"
                        ></textarea>
                    </div>
                </div>

                {{-- STEP 3: RINCIAN & TRANSPARANSI BIAYA --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-orange-500 text-white text-xs font-extrabold flex items-center justify-center">3</span>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Rincian &amp; Transparansi Biaya</h2>
                        </div>
                        <span class="text-[11px] font-bold text-slate-400">Semua tarif netto</span>
                    </div>

                    <div class="space-y-2.5 text-xs sm:text-sm">
                        <div class="flex items-center justify-between text-slate-600">
                            <span id="step3Formula">Tarif Boarding Rumahan (Rp {{ number_format($caretaker->tarif_harian, 0, ',', '.') }} x 2 hari)</span>
                            <span id="step3Subtotal" class="font-bold text-slate-900">Rp {{ number_format($caretaker->tarif_harian * 2, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Biaya Layanan &amp; Asuransi Anabul PetPals</span>
                            <span class="font-bold text-slate-900">Rp 15.000</span>
                        </div>
                        <div class="flex items-center justify-between text-teal-700">
                            <span>✓ Update Foto &amp; Video Berkala (Pagi, Siang, Malam)</span>
                            <span class="font-extrabold">Gratis</span>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4 flex flex-wrap items-center justify-between gap-3 border border-slate-100">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase text-slate-400 block">Total Pembayaran</span>
                            <span id="step3GrandTotal" class="text-2xl font-extrabold text-slate-900">
                                Rp {{ number_format(($caretaker->tarif_harian * 2) + 15000, 0, ',', '.') }}
                            </span>
                        </div>
                        <span class="px-3 py-1.5 rounded-xl bg-orange-50 text-orange-700 text-[11px] font-extrabold border border-orange-200/70">
                            🔒 Pembayaran Aman Terverifikasi Admin
                        </span>
                    </div>
                </div>

                {{-- STEP 4: KONFIRMASI & AJUKAN PENITIPAN --}}
                <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-orange-500 text-white text-xs font-extrabold flex items-center justify-center">4</span>
                            <h3 class="text-sm font-extrabold text-slate-900">Konfirmasi &amp; Ajukan Penitipan</h3>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Pengasuh memiliki waktu 24 jam untuk menanggapi pengajuan Anda. Belum ada pemotongan biaya sampai pengasuh mengonfirmasi.
                        </p>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-6 py-3.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold shadow-lg shadow-orange-500/25 transition cursor-pointer shrink-0">
                        Kirim Pengajuan Penitipan →
                    </button>
                </div>
            </div>

            {{-- RIGHT STICKY SUMMARY CARD (4 Cols) --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                <div class="rounded-3xl bg-white border border-slate-100 overflow-hidden shadow-sm">
                    <div class="relative h-40 bg-slate-100">
                        <img src="{{ $coverPhoto }}" alt="{{ $caretaker->user->nama }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-teal-600 text-white text-[10px] font-bold">
                            100% Cage-Free Bandung
                        </span>
                        <div class="absolute bottom-3 left-4 text-white">
                            <h3 class="text-base font-extrabold">{{ $caretaker->user->nama }}</h3>
                            <p class="text-[11px] text-slate-200">{{ $caretaker->kecamatan }}, {{ $caretaker->kota }}</p>
                        </div>
                    </div>

                    <div class="p-5 space-y-4">
                        <div class="flex items-center justify-between text-xs pb-3 border-b border-slate-100">
                            <span class="font-extrabold text-slate-800">★ {{ number_format($caretaker->rating_rata, 1) }} Rating Positif</span>
                            <span class="text-teal-700 font-bold">✓ Terverifikasi KTP</span>
                        </div>

                        {{-- Selected Pet Box --}}
                        <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100 flex items-center justify-between gap-2">
                            <div>
                                <p id="sidebarPetName" class="text-xs font-extrabold text-slate-900">{{ $pets->first()->nama }}</p>
                                <p id="sidebarPetInfo" class="text-[11px] text-slate-500">{{ $pets->first()->ras ?? $pets->first()->jenis }} • {{ $pets->first()->berat_badan ?? 4 }} kg</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-teal-100 text-teal-800 text-[10px] font-extrabold">Vaksin Lengkap</span>
                        </div>

                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Layanan</span>
                                <span id="sidebarLayanan" class="font-extrabold text-slate-800">Menginap 24J Rumahan</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Durasi</span>
                                <span id="sidebarDurasi" class="font-extrabold text-orange-600">2 Hari / Malam</span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <p class="text-[10px] font-extrabold uppercase text-slate-400 mb-2">Fasilitas Termasuk</p>
                            <div class="flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 text-[10px] font-bold">Bebas Kandang</span>
                                <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 text-[10px] font-bold">Laporan WA 3x/Hari</span>
                                <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-[10px] font-bold">Siaga Klinik Vet</span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const hostRate = {{ (int) $caretaker->tarif_harian }};
    const platformFee = 15000;

    function syncSidebarPet() {
        const select = document.getElementById('bookingPetSelect');
        const option = select.options[select.selectedIndex];
        document.getElementById('sidebarPetName').textContent = option.dataset.nama;
        document.getElementById('sidebarPetInfo').textContent = option.dataset.info;
    }

    function updateBookingCalc() {
        const startVal = document.getElementById('bookStartDate').value;
        const endVal = document.getElementById('bookEndDate').value;
        const layanan = document.querySelector('input[name="jenis_layanan"]:checked')?.value || 'MENGINAP';

        const start = new Date(startVal);
        const end = new Date(endVal);
        let days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
        if (isNaN(days) || days < 1) days = 1;

        const subtotal = hostRate * days;
        const grandTotal = subtotal + platformFee;

        document.getElementById('validDateNotice').textContent =
            'Tanggal valid dipilih: ' + days + ' Hari / Malam.';
        document.getElementById('step3Formula').textContent =
            'Tarif Boarding Rumahan (Rp ' + hostRate.toLocaleString('id-ID') + ' x ' + days + ' hari)';
        document.getElementById('step3Subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('step3GrandTotal').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');

        document.getElementById('sidebarLayanan').textContent =
            layanan === 'MENGINAP' ? 'Menginap 24J Rumahan' : 'Daycare Siang';
        document.getElementById('sidebarDurasi').textContent = days + ' Hari / Malam';
    }

    document.addEventListener('DOMContentLoaded', updateBookingCalc);
</script>
@endpush