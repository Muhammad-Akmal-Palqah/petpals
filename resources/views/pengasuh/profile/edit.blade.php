@extends('layouts.pengasuh')

@section('title', 'Profil Hunian & Tarif — Portal Mitra Pengasuh PetPals')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-teal-600">⚙️ PENGATURAN HUNIAN &amp; TARIF MITRA</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Profil Rumah Cage-Free &amp; Tarif</h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Informasi ini tampil pada halaman pencarian publik dan profil pengasuh untuk meyakinkan calon pemilik anabul di Bandung.
                </p>
            </div>

            <div>
                @if ($caretaker->status_verifikasi === 'TERVERIFIKASI')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-teal-50 text-teal-800 border border-teal-200 text-xs font-extrabold">
                        ✓ Status Profil: Terverifikasi Publik
                    </span>
                @elseif ($caretaker->status_verifikasi === 'DITOLAK')
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-xs font-extrabold">
                        ✕ Status Profil: Ditolak (Perlu Perbaikan)
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-extrabold">
                        ⏳ Status Profil: Menunggu Verifikasi Admin
                    </span>
                @endif
            </div>
        </div>

        {{-- Main Form --}}
        <form id="hostProfileForm" action="{{ route('pengasuh.profile.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            @csrf
            @method('PUT')

            {{-- LEFT COLUMN: FORM DATA HUNIAN & TARIF (8 Cols) --}}
            <div class="lg:col-span-8 space-y-6">
                {{-- Card 1: Kontak WhatsApp & Lokasi Bandung --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">1. Kontak WhatsApp &amp; Lokasi Rumah Bandung</h2>
                        <p class="text-xs text-slate-500">Alamat jalan lengkap hanya dibuka kepada pemilik hewan setelah status pembayaran Lunas.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">Nomor WhatsApp Aktif *</label>
                            <input
                                type="text"
                                name="no_hp"
                                value="{{ old('no_hp', $caretaker->user->no_hp) }}"
                                required
                                placeholder="0812xxxxxxxx"
                                class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-900 outline-none focus:border-teal-600"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">Kecamatan / Area Bandung *</label>
                            <select
                                name="kecamatan"
                                required
                                class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-900 outline-none focus:border-teal-600"
                            >
                                @foreach ($kecamatanList as $kec)
                                    <option value="{{ $kec }}" @selected(old('kecamatan', $caretaker->kecamatan) === $kec)>{{ $kec }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-800 mb-1.5">Alamat Lengkap Rumah Tinggal *</label>
                        <input
                            type="text"
                            name="alamat"
                            value="{{ old('alamat', $caretaker->alamat) }}"
                            required
                            placeholder="Contoh: Jl. Tubagus Ismail VIII No. 18, Sekeloa"
                            class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-900 outline-none focus:border-teal-600"
                        >
                    </div>
                </div>

                {{-- Card 2: Tarif Harian, Kapasitas & Deskripsi Cage-Free --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">2. Tarif Harian, Kapasitas &amp; Fasilitas Hunian</h2>
                        <p class="text-xs text-slate-500">PetPals membatasi maksimal 6 anabul per rumah demi menjaga kenyamanan tanpa kandang.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tarifHarianInput" class="block text-xs font-extrabold text-slate-800 mb-1.5">Tarif Penitipan per Hari (Rp) *</label>
                            <input
                                type="number"
                                id="tarifHarianInput"
                                name="tarif_harian"
                                min="30000"
                                max="1000000"
                                step="5000"
                                value="{{ old('tarif_harian', (int) $caretaker->tarif_harian) }}"
                                required
                                oninput="updateHostTarifPreview()"
                                class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs sm:text-sm font-extrabold text-slate-900 outline-none focus:border-teal-600"
                            >
                            <p id="tarifPreviewHint" class="text-[11px] font-semibold text-teal-700 mt-1">
                                Anda menerima penuh Rp {{ number_format($caretaker->tarif_harian, 0, ',', '.') }} / hari (biaya platform ditanggung pemesan).
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">Kapasitas Maksimal Anabul *</label>
                            <select
                                name="kapasitas_maks"
                                required
                                class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-900 outline-none focus:border-teal-600"
                            >
                                @for ($cap = 1; $cap <= 6; $cap++)
                                    <option value="{{ $cap }}" @selected((int) old('kapasitas_maks', $caretaker->kapasitas_maks ?? 3) === $cap)>
                                        Maksimal {{ $cap }} Ekor Anabul
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-800 mb-1.5">Deskripsi Hunian, Lingkungan &amp; Rutinitas Pengasuhan *</label>
                        <textarea
                            name="deskripsi"
                            rows="4"
                            required
                            placeholder="Ceritakan kondisi ruangan dalam rumah, sirkulasi udara Bandung yang sejuk, pengalaman merawat kucing/anjing, serta komitmen 100% bebas kandang..."
                            class="w-full rounded-2xl bg-slate-50 border border-slate-200 p-4 text-xs sm:text-sm text-slate-800 leading-relaxed outline-none focus:border-teal-600"
                        >{{ old('deskripsi', $caretaker->deskripsi) }}</textarea>
                    </div>
                </div>

                {{-- Card 3: Galeri Foto Ruang Bebas Kandang --}}
                <div class="rounded-3xl bg-white p-6 sm:p-7 border border-slate-100 shadow-xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">3. Galeri Foto Ruang Bebas Kandang</h2>
                            <p class="text-xs text-slate-500">Unggah foto ruang tamu, kamar tidur anabul, atau halaman berpagar aman.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-teal-50 text-teal-700 text-[10px] font-extrabold">
                            {{ $caretaker->photos->count() }} Foto Terpasang
                        </span>
                    </div>

                    {{-- Existing Photos Grid --}}
                    @if ($caretaker->photos->isNotEmpty())
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                            @foreach ($caretaker->photos as $photo)
                                <div class="group relative rounded-2xl overflow-hidden h-36 bg-slate-100 border border-slate-200">
                                    <img src="{{ asset('storage/' . $photo->foto_path) }}" alt="Foto ruang hunian" class="w-full h-full object-cover">
                                    <button
                                        type="button"
                                        onclick="if(confirm('Hapus foto ruangan ini dari galeri?')) document.getElementById('deletePhotoForm-{{ $photo->id }}').submit();"
                                        class="absolute top-2 right-2 px-2.5 py-1 rounded-lg bg-rose-600/90 hover:bg-rose-700 text-white text-[10px] font-bold shadow-xs cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Upload New Room Photos --}}
                    <label class="block rounded-2xl border-2 border-dashed border-teal-300 bg-teal-50/30 hover:bg-teal-50/60 p-5 text-center cursor-pointer transition">
                        <p class="text-xs sm:text-sm font-extrabold text-slate-900">📷 Klik untuk Tambah Foto Ruangan Baru</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Bisa pilih beberapa foto sekaligus (JPG, PNG maks. 5MB per foto)</p>
                        <input type="file" name="foto_rumah[]" accept=".jpg,.jpeg,.png" multiple onchange="showSelectedRoomFiles(this)" class="sr-only">
                        <p id="roomFilesSelectedLabel" class="text-xs font-bold text-teal-700 mt-2 hidden"></p>
                    </label>
                </div>
            </div>

            {{-- RIGHT COLUMN: VERIFIKASI KTP/KTM & SUBMIT (4 Cols) --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-xs space-y-4">
                    <h3 class="text-base font-extrabold text-slate-900">🪪 Verifikasi Identitas Host</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Unggah foto KTP atau KTM Bandung untuk keperluan audit keamanan Admin PetPals. Dokumen ini bersifat rahasia dan tidak ditampilkan ke publik.
                    </p>

                    <div class="rounded-2xl bg-slate-50 p-3.5 border border-slate-100 text-xs flex items-center justify-between">
                        <span class="font-bold text-slate-600">Status Dokumen:</span>
                        @if ($caretaker->ktp_path)
                            <span class="px-2.5 py-0.5 rounded-full bg-teal-100 text-teal-800 font-extrabold text-[10px]">✓ Sudah Terunggah</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[10px]">Belum Diunggah</span>
                        @endif
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Unggah / Perbarui KTP atau KTM</label>
                        <input type="file" name="dokumen_ktp" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                    </div>

                    <div class="pt-3 border-t border-slate-100 space-y-2.5">
                        <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs sm:text-sm font-bold shadow-lg shadow-teal-600/20 transition cursor-pointer">
                            💾 Simpan Perubahan Profil
                        </button>

                        @if ($caretaker->status_verifikasi === 'TERVERIFIKASI')
                            <a href="{{ route('caretakers.show', $caretaker) }}" target="_blank" class="block w-full py-2.5 px-4 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold text-center transition">
                                👁️ Lihat Profil Publik Saya ↗
                            </a>
                        @endif
                    </div>
                </div>

                <div class="rounded-3xl bg-[#EDF8F6] border border-teal-100 p-5 space-y-2">
                    <p class="text-xs font-extrabold text-teal-950">🛡️ Komitmen Mitra PetPals</p>
                    <p class="text-[11px] text-teal-800 leading-relaxed">
                        Dengan menyimpan profil ini, Anda menyetujui standar 100% bebas kandang, pemisahan aman antar-hewan berbeda karakter, serta pengiriman laporan harian ke pemilik.
                    </p>
                </div>
            </aside>
        </form>

        {{-- Form Hapus Foto Terpisah (Mencegah Nested Form HTML) --}}
        @foreach ($caretaker->photos as $photo)
            <form id="deletePhotoForm-{{ $photo->id }}" action="{{ route('pengasuh.profile.photos.destroy', $photo) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
</section>
@endsection

@push('scripts')
<script>
    function updateHostTarifPreview() {
        const val = Number(document.getElementById('tarifHarianInput').value || 0);
        document.getElementById('tarifPreviewHint').textContent =
            'Anda menerima penuh Rp ' + val.toLocaleString('id-ID') + ' / hari (biaya platform ditanggung pemesan).';
    }

    function showSelectedRoomFiles(input) {
        const label = document.getElementById('roomFilesSelectedLabel');
        if (input.files && input.files.length > 0) {
            label.textContent = '✓ ' + input.files.length + ' foto baru siap diunggah saat Anda menekan Simpan Perubahan.';
            label.classList.remove('hidden');
        }
    }
</script>
@endpush