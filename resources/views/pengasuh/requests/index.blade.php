@extends('layouts.pengasuh')

@section('title', 'Pengajuan Masuk — Portal Mitra Pengasuh PetPals')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-500">📩 KONFIRMASI RESERVASI MASUK</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pengajuan Penitipan Masuk</h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Periksa profil kesehatan, vaksinasi, dan jadwal menginap anabul sebelum menyetujui ketersediaan slot di rumah Anda.
                </p>
            </div>

            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                <a href="{{ route('pengasuh.requests.index', ['tab' => 'MENUNGGU_PERSETUJUAN']) }}" class="shrink-0 px-4 py-2 rounded-full text-xs font-bold transition {{ $tab === 'MENUNGGU_PERSETUJUAN' ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">
                    Menunggu Konfirmasi ({{ $counts['MENUNGGU_PERSETUJUAN'] }})
                </a>
                <a href="{{ route('pengasuh.requests.index', ['tab' => 'DISETUJUI']) }}" class="shrink-0 px-4 py-2 rounded-full text-xs font-bold transition {{ $tab === 'DISETUJUI' ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">
                    Disetujui / Menunggu Bayar ({{ $counts['DISETUJUI'] }})
                </a>
                <a href="{{ route('pengasuh.requests.index', ['tab' => 'DIBATALKAN']) }}" class="shrink-0 px-4 py-2 rounded-full text-xs font-bold transition {{ $tab === 'DIBATALKAN' ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">
                    Ditolak / Batal ({{ $counts['DIBATALKAN'] }})
                </a>
            </div>
        </div>

        {{-- Requests List --}}
        <div class="space-y-5">
            @forelse ($requests as $booking)
                @php
                    $petPhoto = $booking->pet->foto_path
                        ? asset('storage/' . $booking->pet->foto_path)
                        : ($booking->pet->jenis === 'Kucing'
                            ? 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=400&q=80'
                            : 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=400&q=80');
                    $hostNetIncome = (float) $booking->tarif_per_hari * (int) $booking->durasi_hari;
                @endphp

                <article class="rounded-3xl bg-white border border-slate-100 p-5 sm:p-7 shadow-xs space-y-5">
                    {{-- Top Meta Bar --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 border-b border-slate-100">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($booking->status_reservasi === 'MENUNGGU_PERSETUJUAN')
                                <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-extrabold">
                                    ⏳ Menunggu Persetujuan Anda
                                </span>
                            @elseif (in_array($booking->status_reservasi, ['DISETUJUI', 'MENUNGGU_VERIFIKASI'], true))
                                <span class="px-3 py-1 rounded-full bg-sky-50 text-sky-800 border border-sky-200 text-[11px] font-extrabold">
                                    ✓ Disetujui • Menunggu Pembayaran Pemilik
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-extrabold">
                                    ✕ Dibatalkan / Ditolak
                                </span>
                            @endif
                            <span class="text-xs font-extrabold text-slate-400">ID: #{{ $booking->kode_booking }}</span>
                        </div>

                        <div class="text-left sm:text-right">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Estimasi Pendapatan Anda</span>
                            <span class="text-base sm:text-lg font-extrabold text-teal-700">
                                Rp {{ number_format($hostNetIncome, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    {{-- Pet & Owner Details --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                        <div class="lg:col-span-5 flex items-start gap-4">
                            <img src="{{ $petPhoto }}" alt="{{ $booking->pet->nama }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover shrink-0">
                            <div class="space-y-1">
                                <span class="px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 text-[10px] font-extrabold">
                                    ✓ {{ $booking->pet->status_vaksin }}
                                </span>
                                <h2 class="text-lg font-extrabold text-slate-900">{{ $booking->pet->nama }}</h2>
                                <p class="text-xs text-slate-600">
                                    {{ $booking->pet->ras ?? $booking->pet->jenis }} • {{ $booking->pet->umur ?? '1 Tahun' }} • {{ $booking->pet->berat_badan ?? 4 }} kg
                                </p>
                                <p class="text-xs text-slate-500 pt-1">
                                    👤 Pemilik: <strong class="text-slate-800">{{ $booking->owner->nama }}</strong>
                                </p>
                            </div>
                        </div>

                        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100">
                                <span class="text-[10px] font-extrabold uppercase text-slate-400 block">Jadwal &amp; Layanan</span>
                                <p class="font-extrabold text-slate-900 mt-1">
                                    📅 {{ \Carbon\Carbon::parse($booking->tgl_mulai)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($booking->tgl_selesai)->translatedFormat('d M Y') }} ({{ $booking->durasi_hari }} Hari)
                                </p>
                                <p class="text-slate-500 mt-0.5">{{ $booking->jenis_layanan === 'MENGINAP' ? 'Menginap 24J Bebas Kandang' : 'Daycare Siang' }}</p>
                            </div>

                            <div class="rounded-2xl bg-amber-50/60 p-3.5 border border-amber-200/60">
                                <span class="text-[10px] font-extrabold uppercase text-amber-700 block">Pola Makan Terdaftar</span>
                                <p class="font-semibold text-amber-950 mt-1">{{ $booking->pet->pola_makan }}</p>
                            </div>

                            <div class="sm:col-span-2 rounded-2xl bg-sky-50/60 p-3.5 border border-sky-200/60">
                                <span class="text-[10px] font-extrabold uppercase text-sky-700 block">Instruksi Khusus &amp; Catatan Pemilik</span>
                                <p class="font-semibold text-sky-950 mt-1">{{ $booking->catatan_khusus ?: ($booking->pet->catatan_khusus ?? 'Tidak ada catatan medis khusus.') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Action Footer --}}
                    @if ($booking->status_reservasi === 'MENUNGGU_PERSETUJUAN')
                        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                            <button
                                type="button"
                                onclick="openRejectModal('{{ route('pengasuh.requests.reject', $booking) }}', '{{ $booking->kode_booking }}', '{{ $booking->pet->nama }}')"
                                class="px-5 py-2.5 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer"
                            >
                                ✕ Tolak Pengajuan
                            </button>

                            <form action="{{ route('pengasuh.requests.approve', $booking) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-md shadow-teal-600/20 transition cursor-pointer">
                                    ✓ Terima &amp; Setujui Penitipan
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-3xl bg-white p-10 text-center border border-slate-100 space-y-2">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center mx-auto text-xl">📩</div>
                    <h3 class="text-base font-extrabold text-slate-900">Belum Ada Data pada Tab Ini</h3>
                    <p class="text-xs text-slate-500">Pengajuan penitipan baru dari pemilik hewan di Bandung akan muncul otomatis di sini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Modal Tolak Pengajuan dengan Alasan --}}
<div id="rejectRequestModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
            <h3 id="rejectModalHeading" class="text-base font-extrabold text-slate-900">Tolak Pengajuan Penitipan</h3>
            <button type="button" onclick="closeRejectModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-bold cursor-pointer">✕</button>
        </div>

        <form id="rejectModalForm" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Alasan Penolakan (Diteruskan ke Pemilik) *</label>
                <textarea
                    name="alasan_penolakan"
                    rows="3"
                    required
                    placeholder="Contoh: Mohon maaf, pada tanggal tersebut kuota rumah saya sudah penuh 3 ekor anabul."
                    class="w-full rounded-2xl bg-slate-50 border border-slate-200 p-3 text-xs font-medium outline-none focus:border-rose-500"
                ></textarea>
            </div>

            <div class="flex items-center justify-end gap-2">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 rounded-full bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer">Konfirmasi Tolak</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openRejectModal(actionUrl, kode, petName) {
        document.getElementById('rejectModalForm').action = actionUrl;
        document.getElementById('rejectModalHeading').textContent = 'Tolak Pengajuan #' + kode + ' (' + petName + ')';
        const modal = document.getElementById('rejectRequestModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeRejectModal() {
        const modal = document.getElementById('rejectRequestModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush