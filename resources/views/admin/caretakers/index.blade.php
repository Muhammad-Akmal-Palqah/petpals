@extends('layouts.admin')

@section('title', 'Verifikasi Mitra Pengasuh — Admin PetPals Bandung')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Header & Filter Tabs --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-500">🪪 AUDIT IDENTITAS &amp; HUNIAN CAGE-FREE</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Verifikasi Mitra Pengasuh</h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Periksa keabsahan KTP/KTM dan kelayakan foto ruang tinggal bebas kandang sebelum mengaktifkan mitra di katalog Bandung.
                </p>
            </div>

            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                @foreach ([
                    'MENUNGGU'      => 'Menunggu Audit',
                    'TERVERIFIKASI' => 'Terverifikasi',
                    'DITOLAK'       => 'Ditolak',
                    'SEMUA'         => 'Semua Mitra',
                ] as $key => $label)
                    <a href="{{ route('admin.caretakers.index', ['status' => $key]) }}" class="shrink-0 px-4 py-2 rounded-full text-xs font-bold transition {{ $status === $key ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">
                        {{ $label }} ({{ $counts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Caretakers List --}}
        <div class="space-y-5">
            @forelse ($caretakers as $host)
                <article class="rounded-3xl bg-white border border-slate-100 p-5 sm:p-7 shadow-xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 border-b border-slate-100">
                        <div class="flex flex-wrap items-center gap-2.5">
                            @if ($host->status_verifikasi === 'TERVERIFIKASI')
                                <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-800 border border-teal-200 text-[11px] font-extrabold">✓ Terverifikasi Publik</span>
                            @elseif ($host->status_verifikasi === 'DITOLAK')
                                <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-extrabold">✕ Ditolak</span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-extrabold">⏳ Menunggu Audit Admin</span>
                            @endif
                            <span class="text-xs text-slate-400 font-semibold">Terdaftar: {{ $host->created_at->translatedFormat('d M Y') }}</span>
                        </div>

                        <span class="text-sm font-extrabold text-slate-900">
                            Tarif: Rp {{ number_format($host->tarif_harian, 0, ',', '.') }}/hari • Maks {{ $host->kapasitas_maks ?? 3 }} Anabul
                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        {{-- Biodata & Deskripsi --}}
                        <div class="lg:col-span-6 space-y-3">
                            <div>
                                <h2 class="text-lg font-extrabold text-slate-900">{{ $host->user->nama }}</h2>
                                <p class="text-xs text-slate-500">
                                    📧 {{ $host->user->email }} • 📱 {{ $host->user->no_hp ?? 'Belum diisi' }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100 text-xs space-y-1">
                                <span class="text-[10px] font-extrabold uppercase text-slate-400 block">Alamat Hunian Bandung</span>
                                <p class="font-bold text-slate-800">{{ $host->alamat }}, Kec. {{ $host->kecamatan }}, {{ $host->kota }}</p>
                            </div>

                            <div class="text-xs text-slate-600 leading-relaxed">
                                <span class="text-[10px] font-extrabold uppercase text-slate-400 block mb-1">Deskripsi Fasilitas &amp; Pengalaman</span>
                                <p>{{ $host->deskripsi }}</p>
                            </div>
                        </div>

                        {{-- Dokumen KTP & Galeri Ruangan --}}
                        <div class="lg:col-span-6 space-y-4">
                            <div>
                                <span class="text-[10px] font-extrabold uppercase text-slate-400 block mb-1.5">Dokumen Identitas (KTP / KTM)</span>
                                @if ($host->ktp_path)
                                    <a href="{{ asset('storage/' . $host->ktp_path) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-800 border border-sky-200 text-xs font-bold transition">
                                        🪪 Buka Berkas KTP / KTM ↗
                                    </a>
                                @else
                                    <span class="inline-block px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 text-xs font-semibold">
                                        ⚠️ Mitra belum mengunggah file KTP/KTM
                                    </span>
                                @endif
                            </div>

                            <div>
                                <span class="text-[10px] font-extrabold uppercase text-slate-400 block mb-1.5">
                                    Foto Ruang Bebas Kandang ({{ $host->photos->count() }} Foto)
                                </span>
                                @if ($host->photos->isNotEmpty())
                                    <div class="grid grid-cols-3 gap-2.5">
                                        @foreach ($host->photos as $photo)
                                            <a href="{{ asset('storage/' . $photo->foto_path) }}" target="_blank" class="block h-24 rounded-xl overflow-hidden border border-slate-200">
                                                <img src="{{ asset('storage/' . $photo->foto_path) }}" alt="Foto ruangan" class="w-full h-full object-cover hover:scale-105 transition">
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400 italic">Belum ada foto ruangan diunggah.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                        @if ($host->status_verifikasi !== 'DITOLAK')
                            <button
                                type="button"
                                onclick="openHostRejectModal('{{ route('admin.caretakers.reject', $host) }}', '{{ $host->user->nama }}')"
                                class="px-5 py-2.5 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer"
                            >
                                ✕ Tolak / Nonaktifkan
                            </button>
                        @endif

                        @if ($host->status_verifikasi !== 'TERVERIFIKASI')
                            <form action="{{ route('admin.caretakers.approve', $host) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-md shadow-teal-600/20 transition cursor-pointer">
                                    ✓ Setujui &amp; Tayangkan Mitra
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-3xl bg-white p-10 text-center border border-slate-100 space-y-2">
                    <p class="text-base font-extrabold text-slate-900">Tidak Ada Data Mitra pada Filter Ini</p>
                    <p class="text-xs text-slate-500">Pilih tab status lain di atas untuk melihat daftar mitra pengasuh.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Modal Tolak Mitra Pengasuh --}}
<div id="adminHostRejectModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
            <h3 id="adminHostRejectTitle" class="text-base font-extrabold text-slate-900">Tolak Pengajuan Mitra</h3>
            <button type="button" onclick="closeHostRejectModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-bold cursor-pointer">✕</button>
        </div>

        <form id="adminHostRejectForm" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Catatan Perbaikan untuk Calon Mitra *</label>
                <textarea name="alasan_tolak" rows="3" required placeholder="Contoh: Foto ruang bermain belum terlihat jelas dan foto KTP buram. Mohon unggah ulang." class="w-full rounded-2xl bg-slate-50 border border-slate-200 p-3 text-xs outline-none focus:border-rose-500"></textarea>
            </div>
            <div class="flex items-center justify-end gap-2">
                <button type="button" onclick="closeHostRejectModal()" class="px-4 py-2 rounded-full bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-full bg-rose-600 text-white text-xs font-bold cursor-pointer">Konfirmasi Tolak</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openHostRejectModal(url, hostName) {
        document.getElementById('adminHostRejectForm').action = url;
        document.getElementById('adminHostRejectTitle').textContent = 'Tolak Mitra: ' + hostName;
        const modal = document.getElementById('adminHostRejectModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeHostRejectModal() {
        const modal = document.getElementById('adminHostRejectModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush