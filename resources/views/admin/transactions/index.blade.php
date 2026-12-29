@extends('layouts.admin')

@section('title', 'Monitoring Transaksi & Sengketa — Admin PetPals Bandung')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Header --}}
        <div class="space-y-1">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-500">📊 PENGAWASAN END-TO-END BANDUNG</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Monitoring Transaksi &amp; Sengketa</h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Pantau seluruh siklus reservasi dari pengajuan hingga selesai, serta lakukan penyesuaian status jika terjadi kendala di lapangan.
            </p>
        </div>

        {{-- Search & Status Filter Form --}}
        <form action="{{ route('admin.transactions.index') }}" method="GET" class="rounded-3xl bg-white p-4 sm:p-5 border border-slate-100 shadow-xs flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari kode booking (PET-...), nama pemilik, pengasuh, atau anabul..."
                class="flex-1 rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs sm:text-sm font-medium outline-none focus:border-orange-500"
            >
            <select name="status" class="rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-800 outline-none">
                @foreach (['SEMUA', 'MENUNGGU_PERSETUJUAN', 'DISETUJUI', 'MENUNGGU_VERIFIKASI', 'LUNAS', 'BERLANGSUNG', 'SELESAI', 'DITOLAK', 'DIBATALKAN'] as $st)
                    <option value="{{ $st }}" @selected($statusFilter === $st)>{{ str_replace('_', ' ', $st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-6 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer">
                Filter Data
            </button>
        </form>

        {{-- Responsive Table / Card List --}}
        <div class="rounded-3xl bg-white border border-slate-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-5">Kode &amp; Tanggal</th>
                            <th class="py-3.5 px-4">Pemilik &amp; Anabul</th>
                            <th class="py-3.5 px-4">Mitra Pengasuh</th>
                            <th class="py-3.5 px-4">Total Escrow</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-5 text-right">Intervensi Ops</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($bookings as $item)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <p class="font-extrabold text-slate-900">#{{ $item->kode_booking }}</p>
                                    <p class="text-[11px] text-slate-400">
                                        {{ \Carbon\Carbon::parse($item->tgl_mulai)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($item->tgl_selesai)->translatedFormat('d M Y') }}
                                    </p>
                                </td>

                                <td class="py-4 px-4">
                                    <p class="font-bold text-slate-900">{{ $item->owner->nama }}</p>
                                    <p class="text-[11px] text-slate-500">🐾 {{ $item->pet->nama }} ({{ $item->pet->jenis }})</p>
                                </td>

                                <td class="py-4 px-4">
                                    <p class="font-bold text-slate-900">{{ $item->caretaker->user->nama }}</p>
                                    <p class="text-[11px] text-slate-500">📍 {{ $item->caretaker->kecamatan }}</p>
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap">
                                    <p class="font-extrabold text-slate-900">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</p>
                                    <p class="text-[10px] text-teal-700 font-semibold">Fee: Rp {{ number_format($item->biaya_layanan, 0, ',', '.') }}</p>
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-800 text-[10px] font-extrabold">
                                        {{ str_replace('_', ' ', $item->status_reservasi) }}
                                    </span>
                                </td>

                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <button
                                        type="button"
                                        onclick="openOverrideModal('{{ route('admin.transactions.status', $item) }}', '{{ $item->kode_booking }}', '{{ $item->status_reservasi }}')"
                                        class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-orange-500 text-slate-700 hover:text-white text-[11px] font-bold transition cursor-pointer"
                                    >
                                        ⚙️ Kelola Status
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-xs text-slate-500">
                                    Tidak ditemukan data transaksi yang sesuai dengan filter pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- Modal Intervensi Status Transaksi --}}
<div id="adminOverrideModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
            <h3 id="adminOverrideTitle" class="text-base font-extrabold text-slate-900">Intervensi Status Transaksi</h3>
            <button type="button" onclick="closeOverrideModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-bold cursor-pointer">✕</button>
        </div>

        <form id="adminOverrideForm" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Ubah Status Reservasi ke:</label>
                <select id="adminOverrideSelect" name="status_reservasi" class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs font-bold outline-none focus:border-orange-500">
                    <option value="LUNAS">LUNAS (Kunci Slot &amp; Buka WhatsApp)</option>
                    <option value="BERLANGSUNG">BERLANGSUNG (Sedang Menginap)</option>
                    <option value="SELESAI">SELESAI (Cairkan Escrow ke Host)</option>
                    <option value="DIBATALKAN">DIBATALKAN (Refund Dana ke Pemilik)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Catatan Audit / Penyelesaian Sengketa</label>
                <textarea name="catatan_intervensi" rows="2" placeholder="Opsional: tulis alasan perubahan status oleh Admin Operasional..." class="w-full rounded-2xl bg-slate-50 border border-slate-200 p-3 text-xs outline-none focus:border-orange-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2">
                <button type="button" onclick="closeOverrideModal()" class="px-4 py-2 rounded-full bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-full bg-slate-900 hover:bg-orange-500 text-white text-xs font-bold cursor-pointer transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openOverrideModal(url, kode, currentStatus) {
        document.getElementById('adminOverrideForm').action = url;
        document.getElementById('adminOverrideTitle').textContent = 'Kelola Transaksi #' + kode;
        const select = document.getElementById('adminOverrideSelect');
        if (['LUNAS', 'BERLANGSUNG', 'SELESAI', 'DIBATALKAN'].includes(currentStatus)) {
            select.value = currentStatus;
        }
        const modal = document.getElementById('adminOverrideModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeOverrideModal() {
        const modal = document.getElementById('adminOverrideModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush