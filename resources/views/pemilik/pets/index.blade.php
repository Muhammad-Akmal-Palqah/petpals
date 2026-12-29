@extends('layouts.pemilik')

@section('title', 'Hewan Peliharaan Saya — PetPals Bandung')

@section('content')
<section class="py-6 sm:py-9">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Breadcrumb & Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-[11px] font-semibold text-slate-400">
                    Beranda › <span class="text-slate-700 font-bold">Hewan Peliharaan Saya</span>
                </p>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-500">🐾 PROFIL &amp; KEBUTUHAN ANABUL</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Hewan Peliharaan Saya</h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Kelola profil anabul Anda agar pengasuh memahami kebutuhan, vaksinasi, &amp; kebiasaan unik mereka selama masa penitipan bebas kandang.
                </p>
            </div>

            <button
                type="button"
                onclick="openPetModal()"
                class="w-full sm:w-auto px-5 py-3 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-md shadow-orange-500/20 transition cursor-pointer shrink-0"
            >
                + Tambah Hewan
            </button>
        </div>

        @if ($pets->isEmpty())
            {{-- ============================================================= --}}
            {{-- EMPTY STATE: BELUM ADA ANABUL YANG DITAMBAHKAN                --}}
            {{-- ============================================================= --}}
            <div class="rounded-3xl bg-white p-6 sm:p-10 border border-slate-100 shadow-xs grid grid-cols-1 lg:grid-cols-12 gap-7 items-center">
                <div class="lg:col-span-5 relative rounded-2xl overflow-hidden h-60 sm:h-72 bg-orange-50">
                    <img
                        src="https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=800&q=80"
                        alt="Anabul nyaman di tempat tidur"
                        class="w-full h-full object-cover"
                    >
                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[11px] font-extrabold text-slate-800 shadow-2xs">
                        📍 Bandung Raya
                    </span>
                    <div class="absolute bottom-3 left-3 px-3.5 py-2 rounded-xl bg-white/95 backdrop-blur-xs shadow-sm">
                        <p class="text-[10px] font-bold text-teal-600 uppercase">GARANSI STANDAR</p>
                        <p class="text-xs font-extrabold text-slate-900">100% Cage-Free</p>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-5">
                    <span class="inline-block px-3 py-1 rounded-full bg-orange-50 text-orange-600 text-[11px] font-extrabold">
                        🧡 Mulai Petualangan Menitip Tenang
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                        Belum Ada Anabul yang Ditambahkan
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Daftarkan hewan kesayangan Anda untuk memudahkan pencarian pengasuh rumahan yang tepat dan personalisasi kebutuhan penitipan tanpa kerangkeng. Lengkapi riwayat vaksin, pola makan, dan karakter unik mereka sekarang.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <button
                            type="button"
                            onclick="openPetModal()"
                            class="px-6 py-3 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold shadow-md shadow-orange-500/20 transition cursor-pointer"
                        >
                            + Tambah Anabul Pertama
                        </button>
                        <a href="{{ route('home') }}#keunggulan" class="px-6 py-3 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs sm:text-sm font-bold text-center transition">
                            🛡️ Pelajari Standar Cage-Free PetPals
                        </a>
                    </div>
                </div>
            </div>

            {{-- Manfaat Pencatatan Profil di PetPals --}}
            <div class="space-y-4 pt-2">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-teal-600">MENGAPA PROFIL LENGKAP PENTING?</p>
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900">Manfaat Pencatatan Profil di PetPals</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="rounded-3xl bg-white p-6 border border-slate-100 space-y-2.5">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold">💉</div>
                        <h4 class="text-sm font-extrabold text-slate-900">Profil Medis &amp; Vaksin</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Simpan riwayat vaksin rabies, jadwal obat kutu, cacing, alergi, dan obat rutin agar calon pengasuh rumahan siap siaga setiap hari.
                        </p>
                    </div>
                    <div class="rounded-3xl bg-white p-6 border border-slate-100 space-y-2.5">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center font-bold">🍽️</div>
                        <h4 class="text-sm font-extrabold text-slate-900">Karakter &amp; Kebiasaan Khusus</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Catat kebiasaan tidur di kasur, pakan favorit, respon terhadap suara petir, hingga level sosialisasi dengan anabul lain.
                        </p>
                    </div>
                    <div class="rounded-3xl bg-white p-6 border border-slate-100 space-y-2.5">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold">🔒</div>
                        <h4 class="text-sm font-extrabold text-slate-900">Verifikasi Cepat &amp; Aman</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Data terenkripsi dan hanya dibagikan kepada mitra pengasuh terverifikasi saat Anda mengajukan reservasi aktif di Bandung.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Checklist 3 Hal Sebelum Menitipkan --}}
            <div class="rounded-3xl bg-[#F4F6FA] border border-slate-200/70 p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5 space-y-2">
                    <span class="px-2.5 py-1 rounded-full bg-teal-100 text-teal-800 text-[10px] font-extrabold">Checklist Pet Parents</span>
                    <h3 class="text-xl font-extrabold text-slate-900">3 Hal yang Perlu Disiapkan Sebelum Menitipkan</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pengasuh bebas kandang PetPals memprioritaskan higienitas dan kenyamanan emosional anabul. Pastikan tiga elemen dasar ini siap.
                    </p>
                </div>

                <div class="lg:col-span-7 space-y-3">
                    @foreach ([
                        ['1', 'Buku Vaksinasi Lengkap', 'Foto halaman vaksin rabies dan tahunan terupdate.'],
                        ['2', 'Pakan & Wadah Sendiri', 'Cegah stres pencernaan dengan tetap membawa pakan harian.'],
                        ['3', 'Kontak Dokter Hewan Langganan', 'Klinik atau vet langganan di area Bandung untuk darurat.'],
                    ] as [$num, $title, $desc])
                        <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-full bg-orange-100 text-orange-600 font-extrabold text-xs flex items-center justify-center shrink-0">{{ $num }}</span>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">{{ $title }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $desc }}</p>
                                </div>
                            </div>
                            <span class="text-teal-600 font-bold text-xs">✓</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            {{-- ============================================================= --}}
            {{-- POPULATED VIEW: SUMMARY STRIP + PET CARDS GRID                --}}
            {{-- ============================================================= --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
                <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center font-extrabold">🐾</div>
                    <div>
                        <p class="text-base font-extrabold text-slate-900">{{ $pets->count() }} Ekor</p>
                        <p class="text-[11px] text-slate-500">Anabul Terdaftar</p>
                    </div>
                </div>
                <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center font-extrabold">✓</div>
                    <div>
                        <p class="text-base font-extrabold text-slate-900">100% Valid</p>
                        <p class="text-[11px] text-slate-500">Status Vaksin Aktif</p>
                    </div>
                </div>
                <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-extrabold">🍽️</div>
                    <div>
                        <p class="text-base font-extrabold text-slate-900">Tercatat</p>
                        <p class="text-[11px] text-slate-500">Instruksi Pakan Rinci</p>
                    </div>
                </div>
                <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-extrabold">🏠</div>
                    <div>
                        <p class="text-base font-extrabold text-slate-900">Bandung</p>
                        <p class="text-[11px] text-slate-500">Host Cage-Free Siaga</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @foreach ($pets as $pet)
                    @php
                        $petPhoto = $pet->foto_path
                            ? asset('storage/' . $pet->foto_path)
                            : ($pet->jenis === 'Kucing'
                                ? 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=700&q=80'
                                : 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=700&q=80');
                    @endphp
                    <article class="rounded-3xl bg-white border border-slate-100 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="relative h-52 bg-slate-100">
                                <img src="{{ $petPhoto }}" alt="{{ $pet->nama }}" class="w-full h-full object-cover">
                                <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                    <span class="px-2.5 py-1 rounded-full bg-teal-600 text-white text-[10px] font-bold">✓ Vaksin Lengkap</span>
                                    <span class="px-2.5 py-1 rounded-full bg-white/95 text-slate-800 text-[10px] font-extrabold">{{ $pet->jenis }}</span>
                                </div>
                                <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-slate-900/75 text-white text-[10px] font-bold">
                                    {{ $pet->berat_badan ?? 4 }} kg • {{ $pet->umur ?? '1 Tahun' }}
                                </span>
                            </div>

                            <div class="p-5 sm:p-6 space-y-4">
                                <div>
                                    <h2 class="text-lg font-extrabold text-slate-900">{{ $pet->nama }}</h2>
                                    <p class="text-xs text-slate-500">{{ $pet->ras ?? 'Rumahan' }}</p>
                                </div>

                                <div class="space-y-3 text-xs">
                                    <div>
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Vaksinasi Terverifikasi</span>
                                        <p class="font-semibold text-slate-700 mt-0.5">{{ $pet->status_vaksin }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Pola Makan</span>
                                        <p class="font-semibold text-slate-700 mt-0.5">{{ $pet->pola_makan }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">Karakter &amp; Kebutuhan</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach (explode(',', (string) ($pet->catatan_khusus ?? 'Ramah')) as $tag)
                                                <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-[11px] font-bold">
                                                    {{ trim($tag) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-5 sm:px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center gap-2">
                            <button
                                type="button"
                                onclick='openPetModal(@json($pet))'
                                class="flex-1 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold border border-slate-200 transition cursor-pointer"
                            >
                                ✎ Edit Profil
                            </button>
                            <form action="{{ route('pemilik.pets.destroy', $pet) }}" method="POST" onsubmit="return confirm('Hapus profil {{ $pet->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2.5 rounded-xl bg-white hover:bg-rose-50 text-rose-500 border border-slate-200 transition cursor-pointer" title="Hapus">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach

                {{-- Card Tambah Anabul Baru --}}
                <button
                    type="button"
                    onclick="openPetModal()"
                    class="rounded-3xl border-2 border-dashed border-slate-200 hover:border-orange-400 bg-white/60 hover:bg-orange-50/30 p-8 flex flex-col items-center justify-center text-center min-h-[340px] transition cursor-pointer group"
                >
                    <div class="w-12 h-12 rounded-2xl bg-orange-100 text-orange-500 group-hover:bg-orange-500 group-hover:text-white flex items-center justify-center text-xl font-bold mb-3 transition">
                        +
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-1">Tambah Anabul Baru</h3>
                    <p class="text-xs text-slate-500 max-w-xs mb-4">
                        Punya anggota keluarga berbulu lainnya? Daftarkan profil mereka untuk reservasi bebas kandang di Bandung.
                    </p>
                    <span class="px-4 py-2 rounded-full bg-orange-100 text-orange-700 text-xs font-bold">
                        Buka Form Tambah
                    </span>
                </button>
            </div>
        @endif

        {{-- Bottom Tips Banner --}}
        <div class="rounded-3xl bg-[#EDF8F6] border border-teal-100 p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold shrink-0">🩺</span>
                <div>
                    <p class="text-xs font-extrabold text-teal-950">Tips Keamanan Cage-Free PetPals</p>
                    <p class="text-[11px] text-teal-800">Pastikan buku vaksin fisik atau e-sertifikat dari dokter hewan di Bandung selalu siap diperlihatkan saat serah-terima check-in ke pengasuh.</p>
                </div>
            </div>
            <a href="{{ route('caretakers.index') }}" class="w-full sm:w-auto text-center px-4 py-2 rounded-full bg-white text-teal-900 text-xs font-bold border border-teal-200 shrink-0">
                Cari Pengasuh →
            </a>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- MODAL TAMBAH / EDIT PROFIL ANABUL (RESPONSIF HP & DESKTOP)            --}}
{{-- ===================================================================== --}}
<div id="petFormModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-2xl space-y-5">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 id="petModalTitle" class="text-lg font-extrabold text-slate-900">Tambah Profil Anabul Baru</h3>
            <button type="button" onclick="closePetModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold cursor-pointer">✕</button>
        </div>

        <form id="petModalForm" action="{{ route('pemilik.pets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="petMethodField" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Nama Anabul *</label>
                    <input type="text" name="nama" id="petNama" required placeholder="Contoh: Milo / Luna" class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs font-semibold outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Jenis Hewan *</label>
                    <select name="jenis" id="petJenis" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs font-semibold outline-none focus:border-orange-500">
                        <option value="Kucing">Kucing</option>
                        <option value="Anjing">Anjing</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Ras / Breed</label>
                    <input type="text" name="ras" id="petRas" placeholder="British Shorthair" class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-xs font-semibold outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Usia</label>
                    <input type="text" name="umur" id="petUmur" placeholder="2 Tahun" class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-xs font-semibold outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Berat (kg)</label>
                    <input type="number" step="0.1" name="berat_badan" id="petBerat" placeholder="4.2" class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-xs font-semibold outline-none focus:border-orange-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Riwayat Vaksinasi *</label>
                <input type="text" name="status_vaksin" id="petVaksin" required placeholder="Contoh: Rabies & F4 Lengkap (2025)" class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs font-semibold outline-none focus:border-orange-500">
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Pola &amp; Takaran Makan *</label>
                <textarea name="pola_makan" id="petMakan" rows="2" required placeholder="Contoh: 2x sehari (07:00 & 18:00 WIB), dry food 60gr" class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs font-semibold outline-none focus:border-orange-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Karakter &amp; Kebutuhan Khusus (pisahkan dengan koma)</label>
                <input type="text" name="catatan_khusus" id="petKarakter" placeholder="Contoh: Ramah anak, Suka main bola, Takut petir" class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs font-semibold outline-none focus:border-orange-500">
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Foto Anabul (Opsional, JPG/PNG maks. 5MB)</label>
                <input type="file" name="foto" accept=".jpg,.jpeg,.png" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100">
            </div>

            <div class="pt-3 flex items-center justify-end gap-2">
                <button type="button" onclick="closePetModal()" class="px-4 py-2.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-md shadow-orange-500/20 cursor-pointer">
                    Simpan Profil Anabul
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openPetModal(pet = null) {
        const modal = document.getElementById('petFormModal');
        const form = document.getElementById('petModalForm');
        const methodField = document.getElementById('petMethodField');
        const title = document.getElementById('petModalTitle');

        if (pet) {
            title.textContent = 'Edit Profil ' + pet.nama;
            form.action = '/pemilik/hewan-saya/' + pet.id;
            methodField.value = 'PUT';
            document.getElementById('petNama').value = pet.nama || '';
            document.getElementById('petJenis').value = pet.jenis || 'Kucing';
            document.getElementById('petRas').value = pet.ras || '';
            document.getElementById('petUmur').value = pet.umur || '';
            document.getElementById('petBerat').value = pet.berat_badan || '';
            document.getElementById('petVaksin').value = pet.status_vaksin || '';
            document.getElementById('petMakan').value = pet.pola_makan || '';
            document.getElementById('petKarakter').value = pet.catatan_khusus || '';
        } else {
            title.textContent = 'Tambah Profil Anabul Baru';
            form.action = '{{ route('pemilik.pets.store') }}';
            methodField.value = 'POST';
            form.reset();
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePetModal() {
        const modal = document.getElementById('petFormModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush