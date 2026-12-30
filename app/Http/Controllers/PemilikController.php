<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Caretaker;
use App\Models\Payment;
use App\Models\Pet;
use App\Models\Review;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PemilikController extends Controller
{
    public function dashboard(Request $request): View
    {
        $userId = Auth::id();
        $statusFilter = strtoupper((string) $request->get('status', 'SEMUA'));

        $allBookings = Booking::with(['caretaker.user', 'caretaker.photos', 'pet', 'payment', 'review'])
            ->where('owner_id', $userId)
            ->latest()
            ->get();

        $counts = [
            'SEMUA'                => $allBookings->count(),
            'MENUNGGU_PERSETUJUAN' => $allBookings->where('status_reservasi', 'MENUNGGU_PERSETUJUAN')->count(),
            'DISETUJUI'            => $allBookings->where('status_reservasi', 'DISETUJUI')->count(),
            'MENUNGGU_VERIFIKASI'  => $allBookings->where('status_reservasi', 'MENUNGGU_VERIFIKASI')->count(),
            'LUNAS'                => $allBookings->where('status_reservasi', 'LUNAS')->count(),
            'BERLANGSUNG'          => $allBookings->where('status_reservasi', 'BERLANGSUNG')->count(),
            'SELESAI'              => $allBookings->where('status_reservasi', 'SELESAI')->count(),
            'DIBATALKAN'           => $allBookings->whereIn('status_reservasi', ['DIBATALKAN', 'DITOLAK'])->count(),
        ];

        $bookings = match ($statusFilter) {
            'SEMUA'      => $allBookings,
            'DIBATALKAN' => $allBookings->whereIn('status_reservasi', ['DIBATALKAN', 'DITOLAK']),
            default      => $allBookings->where('status_reservasi', $statusFilter),
        };

        return view('pemilik.dashboard', compact('bookings', 'counts', 'statusFilter'));
    }

    public function petsIndex(): View
    {
        $pets = Pet::where('user_id', Auth::id())->latest()->get();

        return view('pemilik.pets.index', compact('pets'));
    }

    public function petsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'           => ['required', 'string', 'max:100'],
            'jenis'          => ['required', 'in:Kucing,Anjing'],
            'ras'            => ['nullable', 'string', 'max:100'],
            'umur'           => ['nullable', 'string', 'max:50'],
            'berat_badan'    => ['nullable', 'numeric', 'min:0.1', 'max:100'],
            'status_vaksin'  => ['required', 'string', 'max:150'],
            'pola_makan'     => ['required', 'string', 'max:500'],
            'catatan_khusus' => ['nullable', 'string', 'max:500'],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('pets', 'public')
            : null;

        Pet::create([
            'user_id'        => Auth::id(),
            'nama'           => $validated['nama'],
            'jenis'          => $validated['jenis'],
            'ras'            => $validated['ras'] ?? 'Rumahan',
            'umur'           => $validated['umur'] ?? '1 Tahun',
            'berat_badan'    => $validated['berat_badan'] ?? 4.0,
            'status_vaksin'  => $validated['status_vaksin'],
            'pola_makan'     => $validated['pola_makan'],
            'catatan_khusus' => $validated['catatan_khusus'] ?? 'Ramah & sehat',
            'foto_path'      => $fotoPath,
        ]);

        return redirect()->route('pemilik.pets.index')
            ->with('success', 'Profil anabul ' . $validated['nama'] . ' berhasil ditambahkan!');
    }

    public function petsUpdate(Request $request, Pet $pet): RedirectResponse
    {
        abort_if($pet->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'nama'           => ['required', 'string', 'max:100'],
            'jenis'          => ['required', 'in:Kucing,Anjing'],
            'ras'            => ['nullable', 'string', 'max:100'],
            'umur'           => ['nullable', 'string', 'max:50'],
            'berat_badan'    => ['nullable', 'numeric', 'min:0.1', 'max:100'],
            'status_vaksin'  => ['required', 'string', 'max:150'],
            'pola_makan'     => ['required', 'string', 'max:500'],
            'catatan_khusus' => ['nullable', 'string', 'max:500'],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        if ($request->hasFile('foto')) {
            if ($pet->foto_path) {
                Storage::disk('public')->delete($pet->foto_path);
            }
            $pet->foto_path = $request->file('foto')->store('pets', 'public');
        }

        $pet->update([
            'nama'           => $validated['nama'],
            'jenis'          => $validated['jenis'],
            'ras'            => $validated['ras'] ?? $pet->ras,
            'umur'           => $validated['umur'] ?? $pet->umur,
            'berat_badan'    => $validated['berat_badan'] ?? $pet->berat_badan,
            'status_vaksin'  => $validated['status_vaksin'],
            'pola_makan'     => $validated['pola_makan'],
            'catatan_khusus' => $validated['catatan_khusus'] ?? $pet->catatan_khusus,
        ]);

        return redirect()->route('pemilik.pets.index')
            ->with('success', 'Profil anabul ' . $pet->nama . ' berhasil diperbarui.');
    }

    public function petsDestroy(Pet $pet): RedirectResponse
    {
        abort_if($pet->user_id !== Auth::id(), 403);

        if ($pet->foto_path) {
            Storage::disk('public')->delete($pet->foto_path);
        }
        $nama = $pet->nama;
        $pet->delete();

        return redirect()->route('pemilik.pets.index')
            ->with('success', 'Profil anabul ' . $nama . ' telah dihapus.');
    }

    public function bookingCreate(Request $request, Caretaker $caretaker): View|RedirectResponse
    {
        abort_if(
            $caretaker->status_verifikasi !== 'TERVERIFIKASI' ||
            $caretaker->user?->status_akun !== 'AKTIF',
            404
        );

        $pets = Pet::where('user_id', Auth::id())->get();
        if ($pets->isEmpty()) {
            return redirect()->route('pemilik.pets.index')
                ->with('warning', 'Silakan daftarkan minimal 1 profil hewan peliharaan Anda terlebih dahulu sebelum mengajukan penitipan.');
        }

        $caretaker->load(['user', 'photos']);

        $defaultLayanan = in_array($request->get('layanan'), ['MENGINAP', 'DAYCARE'], true)
            ? $request->get('layanan')
            : 'MENGINAP';
        $defaultStart = $request->get('tgl_mulai', date('Y-m-d', strtotime('+1 day')));
        $defaultEnd = $request->get('tgl_selesai', date('Y-m-d', strtotime('+3 days')));
        $selectedPetId = $request->get('pet_id', $pets->first()->id);

        return view('pemilik.bookings.create', compact(
            'caretaker',
            'pets',
            'defaultLayanan',
            'defaultStart',
            'defaultEnd',
            'selectedPetId'
        ));
    }

    public function bookingStore(Request $request, Caretaker $caretaker): RedirectResponse
    {
        abort_if(
            $caretaker->status_verifikasi !== 'TERVERIFIKASI' ||
            $caretaker->user?->status_akun !== 'AKTIF',
            404
        );

        $validated = $request->validate([
            'pet_id'            => ['required', 'exists:pets,id'],
            'jenis_layanan'     => ['required', 'in:MENGINAP,DAYCARE'],
            'tgl_mulai'         => ['required', 'date', 'after_or_equal:today'],
            'tgl_selesai'       => ['required', 'date', 'after_or_equal:tgl_mulai'],
            'instruksi_obat'    => ['nullable', 'string', 'max:300'],
            'jadwal_makan'      => ['nullable', 'string', 'max:200'],
            'porsi_makan'       => ['nullable', 'string', 'max:200'],
            'klinik_darurat'    => ['nullable', 'string', 'max:150'],
            'wa_darurat'        => ['nullable', 'string', 'max:30'],
            'catatan_emosional' => ['nullable', 'string', 'max:500'],
        ]);

        // 1. Validasi kepemilikan hewan peliharaan
        $pet = Pet::where('id', $validated['pet_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // 2. Validasi kecocokan spesies hewan dengan ketentuan mitra pengasuh
        $hewanDiterima = strtolower((string) $caretaker->hewan_diterima);
        if ($hewanDiterima !== '' && ! str_contains($hewanDiterima, strtolower($pet->jenis))) {
            return back()->withInput()->withErrors([
                'pet_id' => "Mitra pengasuh ini hanya menerima {$caretaker->hewan_diterima} (tidak menerima {$pet->jenis}).",
            ]);
        }

        // 3. Validasi ketersediaan jenis layanan (MENGINAP / DAYCARE)
        $layananTersedia = strtoupper((string) $caretaker->jenis_layanan);
        if ($layananTersedia !== '' && ! str_contains($layananTersedia, $validated['jenis_layanan'])) {
            return back()->withInput()->withErrors([
                'jenis_layanan' => "Mitra pengasuh ini belum membuka layanan {$validated['jenis_layanan']}.",
            ]);
        }

        $start = Carbon::parse($validated['tgl_mulai'])->startOfDay();
        $end = Carbon::parse($validated['tgl_selesai'])->startOfDay();

        // 4. Cek bentrok jadwal untuk anabul yang sama pada rentang tanggal tersebut
        $petOverlap = Booking::where('pet_id', $pet->id)
            ->whereIn('status_reservasi', ['MENUNGGU_PERSETUJUAN', 'DISETUJUI', 'MENUNGGU_VERIFIKASI', 'LUNAS', 'BERLANGSUNG'])
            ->whereDate('tgl_mulai', '<=', $end->toDateString())
            ->whereDate('tgl_selesai', '>=', $start->toDateString())
            ->exists();

        if ($petOverlap) {
            return back()->withInput()->withErrors([
                'tgl_mulai' => "{$pet->nama} sudah memiliki jadwal penitipan aktif yang bertabrakan pada tanggal tersebut.",
            ]);
        }

        // 5. Cek ketersediaan kapasitas maksimal hunian cage-free pengasuh per hari
        $kapasitasMaks = max(1, (int) ($caretaker->kapasitas_maks ?? 3));
        $activeBookings = Booking::where('caretaker_id', $caretaker->id)
            ->whereIn('status_reservasi', ['DISETUJUI', 'MENUNGGU_VERIFIKASI', 'LUNAS', 'BERLANGSUNG'])
            ->whereDate('tgl_mulai', '<=', $end->toDateString())
            ->whereDate('tgl_selesai', '>=', $start->toDateString())
            ->get(['tgl_mulai', 'tgl_selesai']);

        foreach (CarbonPeriod::create($start, $end) as $day) {
            $occupiedCount = $activeBookings->filter(function ($b) use ($day) {
                return Carbon::parse($b->tgl_mulai)->startOfDay()->lte($day)
                    && Carbon::parse($b->tgl_selesai)->startOfDay()->gte($day);
            })->count();

            if ($occupiedCount >= $kapasitasMaks) {
                return back()->withInput()->withErrors([
                    'tgl_mulai' => 'Slot hunian cage-free mitra pengasuh penuh pada tanggal ' . $day->translatedFormat('d M Y') . '.',
                ]);
            }
        }

        // 6. Kalkulasi durasi & biaya di server (DAYCARE dihitung inklusif hari, MENGINAP per malam/hari)
        $durasi = $validated['jenis_layanan'] === 'DAYCARE'
            ? ($start->diffInDays($end) + 1)
            : max(1, $start->diffInDays($end));

        $tarifHarian = (float) $caretaker->tarif_harian;
        $biayaLayanan = 15000;
        $totalBiaya = ($tarifHarian * $durasi) + $biayaLayanan;

        $catatanGabungan = collect([
            !empty($validated['instruksi_obat']) ? 'Obat/Vitamin: ' . $validated['instruksi_obat'] : null,
            !empty($validated['jadwal_makan']) ? 'Jadwal Makan: ' . $validated['jadwal_makan'] . (!empty($validated['porsi_makan']) ? ' (' . $validated['porsi_makan'] . ')' : '') : null,
            !empty($validated['klinik_darurat']) ? 'Vet Darurat: ' . $validated['klinik_darurat'] . (!empty($validated['wa_darurat']) ? ' [' . $validated['wa_darurat'] . ']' : '') : null,
            !empty($validated['catatan_emosional']) ? 'Catatan Perilaku: ' . $validated['catatan_emosional'] : null,
        ])->filter()->implode(' | ');

        do {
            $kodeBooking = 'PET-' . date('ym') . '-BD' . strtoupper(Str::random(4));
        } while (Booking::where('kode_booking', $kodeBooking)->exists());

        Booking::create([
            'kode_booking'     => $kodeBooking,
            'owner_id'         => Auth::id(),
            'caretaker_id'     => $caretaker->id,
            'pet_id'           => $pet->id,
            'jenis_layanan'    => $validated['jenis_layanan'],
            'tgl_mulai'        => $validated['tgl_mulai'],
            'tgl_selesai'      => $validated['tgl_selesai'],
            'durasi_hari'      => $durasi,
            'tarif_per_hari'   => $tarifHarian,
            'biaya_layanan'    => $biayaLayanan,
            'total_biaya'      => $totalBiaya,
            'catatan_khusus'   => $catatanGabungan ?: 'Sesuai profil anabul terdaftar.',
            'status_reservasi' => 'MENUNGGU_PERSETUJUAN',
        ]);

        return redirect()->route('pemilik.dashboard')
            ->with('success', "Pengajuan penitipan #{$kodeBooking} berhasil dikirim! Menunggu konfirmasi pengasuh maksimal 24 jam.");
    }

    public function bookingShow(Booking $booking): View
    {
        abort_if($booking->owner_id !== Auth::id(), 403);
        $booking->load(['caretaker.user', 'caretaker.photos', 'pet', 'payment', 'payments', 'review']);

        return view('pemilik.bookings.show', compact('booking'));
    }

    public function bookingCancel(Booking $booking): RedirectResponse
    {
        abort_if($booking->owner_id !== Auth::id(), 403);

        if (!in_array($booking->status_reservasi, ['MENUNGGU_PERSETUJUAN', 'DISETUJUI'], true)) {
            return back()->with('warning', 'Reservasi pada tahap ini tidak dapat dibatalkan secara mandiri.');
        }

        $booking->update(['status_reservasi' => 'DIBATALKAN']);

        return redirect()->route('pemilik.dashboard')
            ->with('success', "Reservasi #{$booking->kode_booking} telah dibatalkan.");
    }

    public function paymentCreate(Booking $booking): View|RedirectResponse
    {
        abort_if($booking->owner_id !== Auth::id(), 403);
        $booking->load(['caretaker.user', 'pet', 'payment', 'payments']);

        if (!in_array($booking->status_reservasi, ['DISETUJUI', 'DITOLAK', 'MENUNGGU_VERIFIKASI'], true)) {
            return redirect()->route('pemilik.bookings.show', $booking);
        }

        return view('pemilik.payments.create', compact('booking'));
    }

    public function paymentStore(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->owner_id !== Auth::id(), 403);

        if (!in_array($booking->status_reservasi, ['DISETUJUI', 'DITOLAK', 'MENUNGGU_VERIFIKASI'], true)) {
            return redirect()->route('pemilik.bookings.show', $booking)
                ->with('warning', 'Status reservasi saat ini tidak memerlukan unggah bukti pembayaran.');
        }

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:QRIS,TRANSFER'],
            'bukti_bayar'       => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $path = $request->file('bukti_bayar')->store('payments', 'public');

        DB::transaction(function () use ($booking, $validated, $path) {
            Payment::create([
                'booking_id'        => $booking->id,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'nominal'           => $booking->total_biaya,
                'bukti_bayar_path'  => $path,
                'status_verifikasi' => 'MENUNGGU',
                'catatan_admin'     => null,
            ]);

            $booking->update(['status_reservasi' => 'MENUNGGU_VERIFIKASI']);
        });

        return redirect()->route('pemilik.dashboard')
            ->with('success', "Bukti pembayaran #{$booking->kode_booking} berhasil diunggah! Menunggu verifikasi Admin.");
    }

    public function reviewCreate(Booking $booking): View|RedirectResponse
    {
        abort_if($booking->owner_id !== Auth::id(), 403);
        abort_if($booking->status_reservasi !== 'SELESAI', 403);

        $booking->load(['caretaker.user', 'caretaker.photos', 'pet', 'review']);

        return view('pemilik.reviews.create', compact('booking'));
    }

    public function reviewStore(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->owner_id !== Auth::id(), 403);
        abort_if($booking->status_reservasi !== 'SELESAI', 403);

        $validated = $request->validate([
            'rating'          => ['required', 'integer', 'min:1', 'max:5'],
            'ulasan'          => ['required', 'string', 'min:10', 'max:1000'],
            'foto_kenangan'   => ['nullable', 'array', 'max:3'],
            'foto_kenangan.*' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'sub_ratings'     => ['nullable', 'array'],
            'sub_ratings.*'   => ['integer', 'min:1', 'max:5'],
        ]);

        $savedPhotos = [];
        if ($request->hasFile('foto_kenangan')) {
            foreach (array_slice($request->file('foto_kenangan'), 0, 3) as $photo) {
                $savedPhotos[] = $photo->store('reviews', 'public');
            }
        }

        $existingReview = $booking->review;
        $subRatings = $validated['sub_ratings'] ?? ($existingReview?->sub_ratings ?? []);
        if (! empty($savedPhotos)) {
            $subRatings['photos'] = $savedPhotos;
        }

        DB::transaction(function () use ($booking, $validated, $savedPhotos, $subRatings, $existingReview) {
            Review::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'rating'      => $validated['rating'],
                    'ulasan'      => $validated['ulasan'],
                    'foto_path'   => $savedPhotos[0] ?? ($existingReview?->foto_path),
                    'sub_ratings' => $subRatings,
                ]
            );

            $avgRating = Review::whereHas('booking', function ($q) use ($booking) {
                $q->where('caretaker_id', $booking->caretaker_id)
                  ->where('status_reservasi', 'SELESAI');
            })->avg('rating');

            if ($avgRating !== null) {
                $booking->caretaker->update(['rating_rata' => round((float) $avgRating, 2)]);
            }
        });

        return redirect()->route('pemilik.dashboard')
            ->with('success', 'Terima kasih! Ulasan terverifikasi Anda berhasil dipublikasikan.');
    }
}