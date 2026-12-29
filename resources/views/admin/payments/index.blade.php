@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran Escrow — Admin PetPals Bandung')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Header & Filter Tabs --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-teal-600">💳 VALIDASI STRUK TRANSFER &amp; QRIS</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Verifikasi Pembayaran Masuk</h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Cocokkan nominal mutasi rekening BCA Escrow / QRIS dengan tagihan reservasi sebelum mengunci jadwal pengasuh.
                </p>
            </div>

            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                @foreach ([
                    'MENUNGGU'      => 'Perlu Validasi',
                    'TERVERIFIKASI' => 'Valid (Lunas)',
                    'DITOLAK'       => 'Ditolak',
                    'SEMUA'         => 'Semua Bukti',
                ] as $key => $label)
                    <a href="{{ route('admin.payments.index', ['status' => $key]) }}" class="shrink-0 px-4 py-2 rounded-full text-xs font-bold transition {{ $status === $key ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">
                        {{ $label }} ({{ $counts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Payments List --}}
        <div class="space-y-5">
            @forelse ($payments as $pay)
                @php
                    $proofUrl = asset('storage/' . $pay->bukti_bayar_path);
                    $isPdf = str_ends_with(strtolower((string) $pay->bukti_bayar_path), '.pdf');
                @endphp

                <article class="rounded-3xl bg-white border border-slate-100 p-5 sm:p-7 shadow-xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 border-b border-slate-100">
                        <div class="flex flex-wrap items-center gap-2.5">
                            @if ($pay->status_verifikasi === 'TERVERIFIKASI')
                                <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-800 border border-teal-200 text-[11px] font-extrabold">✓ Terverifikasi Lunas</span>
                            @elseif ($pay->status_verifikasi === 'DITOLAK')
                                <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-extrabold">✕ Bukti Ditolak</span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-extrabold">⏳ Menunggu Validasi Struk</span>
                            @endif

                            <span class="px-2.5 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px] font-extrabold">
                                {{ $pay->metode_pembayaran }}
                            </span>
                            <span class="text-xs font-extrabold text-slate-400">ID: #{{ $pay->booking->kode_booking }}</span>
                        </div>

                        <div class="text-left sm:text-right">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Nominal Tagihan Wajib</span>
                            <span class="text-lg font-extrabold text-orange-600">Rp {{ number_format($pay->nominal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        {{-- Detail Transaksi --}}
                        <div class="lg:col-span-7 space-y-3 text-xs">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100">
                                    <span class="text-[10px] font-extrabold uppercase text-slate-400 block">Pengirim (Pemilik Hewan)</span>
                                    <p class="font-extrabold text-slate-900 text-sm mt-0.5">{{ $pay->booking->owner->nama }}</p>
                                    <p class="text-slate-500">{{ $pay->booking->owner->email }}</p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100">
                                    <span class="text-[10px] font-extrabold uppercase text-slate-400 block">Tujuan Penitipan</span>
                                    <p class="font-extrabold text-slate-900 text-sm mt-0.5">{{ $pay->booking->caretaker->user->nama }}</p>
                                    <p class="text-slate-500">Anabul: {{ $pay->booking->pet->nama }} ({{ $pay->booking->durasi_hari }} hari)</p>
                                </div>
                            </div>

                            @if ($pay->catatan_admin)
                                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3.5 text-rose-900">
                                    <strong>Catatan Penolakan Sebelumnya:</strong> {{ $pay->catatan_admin }}
                                </div>
                            @endif

                            <p class="text-[11px] text-slate-400">
                                Diunggah pada: {{ $pay->updated_at->translatedFormat('d M Y, H:i') }} WIB
                            </p>
                        </div>

                        {{-- Pratinjau Struk Pembayaran --}}
                        <div class="lg:col-span-5">
                            @if ($isPdf)
                                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5 text-center space-y-2">
                                    <p class="text-xs font-extrabold text-slate-800">📄 Dokumen Bukti Bayar (PDF)</p>
                                    <a href="{{ $proofUrl }}" target="_blank" class="inline-block px-4 py-2 rounded-full bg-slate-900 text-white text-xs font-bold">
                                        Buka File PDF di Tab Baru ↗
                                    </a>
                                </div>
                            @else
                                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-50">
                                    <a href="{{ $proofUrl }}" target="_blank" class="block relative group h-44">
                                        <img src="{{ $proofUrl }}" alt="Bukti pembayaran" class="w-full h-full object-cover">
                                        <span class="absolute bottom-2 right-2 px-3 py-1 rounded-full bg-slate-900/80 text-white text-[10px] font-bold">
                                            🔍 Klik Perbesar Struk
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    @if ($pay->status_verifikasi === 'MENUNGGU')
                        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                            <button
                                type="button"
                                onclick="openPayRejectModal('{{ route('admin.payments.reject', $pay) }}', '{{ $pay->booking->kode_booking }}')"
                                class="px-5 py-2.5 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer"
                            >
                                ✕ Tolak Bukti Bayar
                            </button>

                            <form action="{{ route('admin.payments.approve', $pay) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-md shadow-teal-600/20 transition cursor-pointer">
                                    ✓ Validasi Pembayaran (Lunas)
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-3xl bg-white p-10 text-center border border-slate-100 space-y-2">
                    <p class="text-base font-extrabold text-slate-900">Tidak Ada Bukti Pembayaran pada Tab Ini</p>
                    <p class="text-xs text-slate-500">Bukti transfer yang baru diunggah oleh pemilik hewan akan tampil otomatis di sini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Modal Tolak Bukti Pembayaran --}}
<div id="adminPayRejectModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
            <h3 id="adminPayRejectTitle" class="text-base font-extrabold text-slate-900">Tolak Bukti Pembayaran</h3>
            <button type="button" onclick="closePayRejectModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-bold cursor-pointer">✕</button>
        </div>

        <form id="adminPayRejectForm" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Alasan Penolakan (Tampil di Layar Pemilik) *</label>
                <textarea name="catatan_admin" rows="3" required placeholder="Contoh: Nominal transfer kurang Rp 15.000 dari total tagihan atau foto struk terpotong." class="w-full rounded-2xl bg-slate-50 border border-slate-200 p-3 text-xs outline-none focus:border-rose-500"></textarea>
            </div>
            <div class="flex items-center justify-end gap-2">
                <button type="button" onclick="closePayRejectModal()" class="px-4 py-2 rounded-full bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-full bg-rose-600 text-white text-xs font-bold cursor-pointer">Kirim Penolakan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openPayRejectModal(url, kode) {
        document.getElementById('adminPayRejectForm').action = url;
        document.getElementById('adminPayRejectTitle').textContent = 'Tolak Bukti Bayar #' + kode;
        const modal = document.getElementById('adminPayRejectModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePayRejectModal() {
        const modal = document.getElementById('adminPayRejectModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush