@extends('layouts.pemilik')

@section('title', 'Beri Ulasan Penitipan ' . $booking->pet->nama . ' — PetPals')

@section('content')
@php
    $hostPhoto = $booking->caretaker->photos->first()
        ? asset('storage/' . $booking->caretaker->photos->first()->foto_path)
        : 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=600&q=80';
@endphp

<section class="py-6 sm:py-9">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-1.5 text-xs font-semibold text-slate-400">
            <a href="{{ route('pemilik.dashboard') }}" class="hover:text-orange-500">‹ Reservasi Saya</a>
            <span>/</span>
            <span class="text-slate-700 font-bold">Ulasan Reservasi Selesai #{{ $booking->kode_booking }}</span>
        </div>

        {{-- Top Completed Banner --}}
        <div class="rounded-3xl bg-[#E7F6F3] border border-teal-200/80 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-2xl bg-teal-600 text-white flex items-center justify-center font-extrabold shrink-0">
                    ✓
                </div>
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-teal-700 text-white text-[10px] font-extrabold uppercase">
                            STATUS: COMPLETED
                        </span>
                        <span class="text-xs font-bold text-teal-800">
                            Penitipan Selesai pada {{ \Carbon\Carbon::parse($booking->tgl_selesai)->translatedFormat('d M Y') }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-teal-950 font-medium leading-relaxed">
                        Bagikan pengalaman penitipan <strong>{{ $booking->pet->nama }}</strong> bersama <strong>{{ $booking->caretaker->user->nama }}</strong> untuk membantu komunitas pemilik anabul di Bandung.
                    </p>
                </div>
            </div>

            <span class="px-3.5 py-2 rounded-2xl bg-white border border-teal-200 text-teal-900 text-[11px] font-extrabold shrink-0 self-start sm:self-center">
                🛡️ Verified Review System
            </span>
        </div>

        {{-- Caretaker & Booking Summary Card --}}
        <div class="rounded-3xl bg-white p-5 sm:p-6 border border-slate-100 shadow-xs flex flex-col md:flex-row gap-5 items-center">
            <div class="relative w-full md:w-52 h-40 rounded-2xl overflow-hidden bg-slate-100 shrink-0">
                <img src="{{ $hostPhoto }}" alt="{{ $booking->caretaker->user->nama }}" class="w-full h-full object-cover">
                <span class="absolute bottom-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-slate-900/75 text-white text-[10px] font-bold">
                    ✓ Terverifikasi Cage-Free
                </span>
            </div>

            <div class="flex-1 w-full space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-orange-500">
                            🧡 PENITIPAN CAGE-FREE TERVERIFIKASI
                        </span>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $booking->caretaker->user->nama }}</h1>
                        <p class="text-xs text-slate-500">📍 {{ $booking->caretaker->kecamatan }}, Kota Bandung</p>
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="text-[10px] font-bold text-slate-400 block">No. Reservasi</span>
                        <span class="text-xs font-extrabold text-orange-600">#{{ $booking->kode_booking }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 rounded-2xl bg-slate-50 p-3.5 border border-slate-100 text-xs">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 block">Anabul Terdaftar</span>
                        <span class="font-extrabold text-slate-900">{{ $booking->pet->nama }} ({{ $booking->pet->ras ?? $booking->pet->jenis }})</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 block">Durasi Menginap</span>
                        <span class="font-extrabold text-slate-900">
                            {{ $booking->durasi_hari }} Hari ({{ \Carbon\Carbon::parse($booking->tgl_mulai)->translatedFormat('d') }} – {{ \Carbon\Carbon::parse($booking->tgl_selesai)->translatedFormat('d M') }})
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 block">Laporan WA</span>
                        <span class="font-extrabold text-teal-700">✓ Foto &amp; Video Rutin</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Review Form Card --}}
        <form action="{{ route('pemilik.reviews.store', $booking) }}" method="POST" enctype="multipart/form-data" class="rounded-3xl bg-white p-6 sm:p-8 border border-slate-100 shadow-xs space-y-7">
            @csrf
            <input type="hidden" name="rating" id="overallRatingInput" value="{{ old('rating', $booking->review->rating ?? 5) }}">

            {{-- Penilaian Keseluruhan (Interactive 5 Stars) --}}
            <div class="text-center space-y-3 pb-6 border-b border-slate-100">
                <p class="text-[11px] font-extrabold uppercase tracking-widest text-orange-500">PENILAIAN KESELURUHAN</p>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                    Bagaimana kesan Anda terhadap penitipan {{ $booking->pet->nama }}?
                </h2>

                <div class="flex items-center justify-center gap-2 sm:gap-3 pt-1" id="overallStarsContainer">
                    @for ($s = 1; $s <= 5; $s++)
                        <button
                            type="button"
                            data-star="{{ $s }}"
                            onclick="setOverallRating({{ $s }})"
                            class="overall-star-btn text-4xl sm:text-5xl text-orange-400 hover:scale-110 transition-transform cursor-pointer focus:outline-none"
                            aria-label="Beri {{ $s }} bintang"
                        >
                            ★
                        </button>
                    @endfor
                </div>

                <div>
                    <span id="ratingCaptionBadge" class="inline-block px-4 py-1.5 rounded-full bg-orange-50 text-orange-700 text-xs font-extrabold border border-orange-200/70">
                        5 Bintang — "Sangat Puas &amp; Anabul Bahagia!"
                    </span>
                </div>
            </div>

            {{-- Kategori Penilaian Khusus (4 Sub-rating Cards) --}}
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-900">🎛️ Kategori Penilaian Khusus</h3>
                    <span class="text-[11px] text-slate-400">Klik bintang untuk menyesuaikan</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @foreach ([
                        ['kebersihan', 'Kebersihan & Sirkulasi Udara', 'Bebas bau pesing & higienis', 'bg-teal-50 text-teal-600'],
                        ['komunikasi', 'Laporan Foto & Video WA', 'Kejujuran & pembaruan berkala', 'bg-sky-50 text-sky-600'],
                        ['kasih_sayang', 'Keramahan & Kasih Sayang', 'Sikap hangat & perhatian penuh', 'bg-orange-50 text-orange-500'],
                        ['sop_pakan', 'SOP Pakan & Bebas Kandang', 'Jadwal makan tepat & ruang bebas', 'bg-emerald-50 text-emerald-600'],
                    ] as [$subKey, $catTitle, $catDesc, $iconStyle])
                        <div class="rounded-2xl bg-[#F8FAFC] border border-slate-100 p-4 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-9 h-9 rounded-xl {{ $iconStyle }} flex items-center justify-center font-bold text-xs shrink-0">✓</span>
                                <div class="truncate">
                                    <p class="text-xs font-extrabold text-slate-900 truncate">{{ $catTitle }}</p>
                                    <p class="text-[10px] text-slate-500 truncate">{{ $catDesc }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-0.5 text-orange-400 text-sm shrink-0" data-subrating="5">
                                <input type="hidden" name="sub_ratings[{{ $subKey }}]" value="{{ old('sub_ratings.' . $subKey, 5) }}" class="subrating-input">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" onclick="setSubRating(this, {{ $i }})" class="cursor-pointer hover:scale-110 transition">★</button>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pengalaman Detail Anda --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <label for="ulasanTextarea" class="text-sm font-extrabold text-slate-900">Pengalaman Detail Anda *</label>
                    <span id="charCountLabel" class="text-[11px] font-bold text-slate-400">0 / 1000 karakter</span>
                </div>
                <p class="text-xs text-slate-500">
                    Ceritakan kebiasaan {{ $booking->pet->nama }} selama di sana, interaksi dengan {{ $booking->caretaker->user->nama }}, dan kondisi saat penjemputan.
                </p>
                <textarea
                    id="ulasanTextarea"
                    name="ulasan"
                    rows="4"
                    maxlength="1000"
                    required
                    oninput="updateCharCount(this)"
                    placeholder="Contoh: {{ $booking->pet->nama }} senang sekali selama menginap di sini! Ruangan bersih banget, rutin dikirimi video via WhatsApp, dan pas dijemput wangi serta sehat. Recommended banget untuk pet parents Bandung!"
                    class="w-full rounded-2xl bg-[#F8FAFC] border border-slate-200 p-4 text-xs sm:text-sm text-slate-800 leading-relaxed outline-none focus:border-orange-500 focus:bg-white transition"
                >{{ old('ulasan', $booking->review->ulasan ?? '') }}</textarea>
            </div>

            {{-- Upload Foto Kenangan Penitipan (Opsional) --}}
            <div class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <label class="text-sm font-extrabold text-slate-900">
                        Upload Foto Kenangan Penitipan <span class="text-xs font-normal text-slate-400">(Opsional, Maks 3 Foto)</span>
                    </label>
                    <span class="text-[11px] text-slate-400">JPG, PNG (Maks 5MB)</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" id="memoryPhotoGrid">
                    <label class="rounded-2xl border-2 border-dashed border-orange-300 bg-orange-50/30 hover:bg-orange-50/60 h-32 flex flex-col items-center justify-center text-center p-3 cursor-pointer transition">
                        <span class="text-lg text-orange-500 mb-1">📷</span>
                        <span class="text-xs font-extrabold text-slate-800">Tambah Foto</span>
                        <span class="text-[10px] text-slate-400">Pilih hingga 3 foto</span>
                        <input type="file" name="foto_kenangan[]" accept=".jpg,.jpeg,.png" multiple onchange="previewMemoryPhotos(this)" class="sr-only">
                    </label>
                </div>
            </div>

            {{-- Transparent Review Policy Notice --}}
            <div class="rounded-2xl bg-slate-50 border border-slate-200/70 p-4 text-[11px] text-slate-600 leading-relaxed">
                <strong>🛡️ Kebijakan Ulasan Transparan:</strong> Satu reservasi hanya dapat memberikan 1 ulasan terverifikasi (<em>Verified Pet Parent Badge</em>). Ulasan dipublikasikan langsung pada profil {{ $booking->caretaker->user->nama }} untuk menjaga integritas standar cage-free Bandung.
            </div>

            {{-- Bottom Buttons --}}
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
                <a href="{{ route('pemilik.dashboard') }}" class="px-5 py-3 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold text-center transition">
                    ← Kembali ke Reservasi Saya
                </a>
                <button type="submit" class="px-7 py-3.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold shadow-lg shadow-orange-500/25 transition cursor-pointer">
                    📤 Kirim Ulasan Terverifikasi
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const ratingLabels = {
        1: '1 Bintang — "Kurang Memuaskan"',
        2: '2 Bintang — "Perlu Banyak Perbaikan"',
        3: '3 Bintang — "Cukup Baik"',
        4: '4 Bintang — "Puas & Pelayanan Ramah"',
        5: '5 Bintang — "Sangat Puas & Anabul Bahagia!"'
    };

    function setOverallRating(val) {
        document.getElementById('overallRatingInput').value = val;
        document.getElementById('ratingCaptionBadge').textContent = ratingLabels[val] || ratingLabels[5];

        document.querySelectorAll('.overall-star-btn').forEach(btn => {
            const starVal = Number(btn.dataset.star);
            if (starVal <= val) {
                btn.classList.remove('text-slate-200');
                btn.classList.add('text-orange-400');
            } else {
                btn.classList.remove('text-orange-400');
                btn.classList.add('text-slate-200');
            }
        });
    }

    function setSubRating(btn, val) {
        const container = btn.parentElement;
        const hiddenInput = container.querySelector('.subrating-input');
        if (hiddenInput) {
            hiddenInput.value = val;
        }

        const buttons = container.querySelectorAll('button');
        buttons.forEach((b, idx) => {
            if (idx < val) {
                b.classList.remove('text-slate-300');
                b.classList.add('text-orange-400');
            } else {
                b.classList.remove('text-orange-400');
                b.classList.add('text-slate-300');
            }
        });
    }

    function updateCharCount(textarea) {
        document.getElementById('charCountLabel').textContent = textarea.value.length + ' / 1000 karakter';
    }

    function previewMemoryPhotos(input) {
        const grid = document.getElementById('memoryPhotoGrid');
        grid.querySelectorAll('.memory-preview-item').forEach(el => el.remove());

        const files = Array.from(input.files || []).slice(0, 3);
        files.forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const div = document.createElement('div');
                div.className = 'memory-preview-item relative rounded-2xl overflow-hidden h-32 border border-slate-200';
                div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover" alt="Foto kenangan">`;
                grid.insertBefore(div, grid.firstChild);
            };
            reader.readAsDataURL(file);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const initialVal = Number(document.getElementById('overallRatingInput').value || 5);
        setOverallRating(initialVal);
        updateCharCount(document.getElementById('ulasanTextarea'));
    });
</script>
@endpush