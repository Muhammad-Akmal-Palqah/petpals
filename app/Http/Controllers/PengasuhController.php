<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Caretaker;
use App\Models\CaretakerPhoto;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengasuhController extends Controller
{
    private function currentCaretaker(): Caretaker
    {
        return Caretaker::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'alamat'            => 'Jl. Tubagus Ismail No. 18',
                'kecamatan'         => 'Dago',
                'kota'              => 'Bandung',
                'deskripsi'         => 'Hunian rumahan sejuk 100% bebas kandang dengan area bermain indoor bersih, sirkulasi udara baik, dan laporan foto/video rutin.',
                'tarif_harian'      => 85000,
                'kapasitas_maks'    => 3,
                'status_verifikasi' => 'MENUNGGU',
                'rating_rata'       => 5.0,
            ]
        );
    }

    public function dashboard(): View
    {
        $caretaker = $this->currentCaretaker()->load(['user', 'photos']);

        $allBookings = Booking::with(['owner', 'pet', 'payment', 'review'])
            ->where('caretaker_id', $caretaker->id)
            ->latest()
            ->get();

        $pendingRequests = $allBookings->where('status_reservasi', 'MENUNGGU_PERSETUJUAN');
        $activeBookings = $allBookings->whereIn('status_reservasi', ['LUNAS', 'BERLANGSUNG']);
        $completedBookings = $allBookings->where('status_reservasi', 'SELESAI');

        // Pendapatan bersih mitra (subtotal tarif harian x durasi)
        $totalPendapatan = $completedBookings->sum(fn ($b) => (float) $b->tarif_per_hari * (int) $b->durasi_hari);
        $danaEscrowAktif = $activeBookings->sum(fn ($b) => (float) $b->tarif_per_hari * (int) $b->durasi_hari);

        $latestReviews = Review::with(['booking.owner', 'booking.pet'])
            ->whereHas('booking', fn ($q) => $q->where('caretaker_id', $caretaker->id))
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'pending_count'    => $pendingRequests->count(),
            'active_count'     => $activeBookings->count(),
            'completed_count'  => $completedBookings->count(),
            'total_pendapatan' => $totalPendapatan,
            'escrow_aktif'     => $danaEscrowAktif,
            'kapasitas_maks'   => (int) ($caretaker->kapasitas_maks ?? 3),
        ];

        return view('pengasuh.dashboard', compact(
            'caretaker',
            'stats',
            'pendingRequests',
            'activeBookings',
            'latestReviews'
        ));
    }

    public function requestsIndex(Request $request): View
    {
        $caretaker = $this->currentCaretaker()->load('user');
        $tab = strtoupper((string) $request->get('tab', 'MENUNGGU_PERSETUJUAN'));

        $allRequests = Booking::with(['owner', 'pet', 'payment'])
            ->where('caretaker_id', $caretaker->id)
            ->whereIn('status_reservasi', ['MENUNGGU_PERSETUJUAN', 'DISETUJUI', 'MENUNGGU_VERIFIKASI', 'DIBATALKAN'])
            ->latest()
            ->get();

        $counts = [
            'MENUNGGU_PERSETUJUAN' => $allRequests->where('status_reservasi', 'MENUNGGU_PERSETUJUAN')->count(),
            'DISETUJUI'            => $allRequests->whereIn('status_reservasi', ['DISETUJUI', 'MENUNGGU_VERIFIKASI'])->count(),
            'DIBATALKAN'           => $allRequests->where('status_reservasi', 'DIBATALKAN')->count(),
        ];

        $requests = match ($tab) {
            'DISETUJUI'  => $allRequests->whereIn('status_reservasi', ['DISETUJUI', 'MENUNGGU_VERIFIKASI']),
            'DIBATALKAN' => $allRequests->where('status_reservasi', 'DIBATALKAN'),
            default      => $allRequests->where('status_reservasi', 'MENUNGGU_PERSETUJUAN'),
        };

        return view('pengasuh.requests.index', compact('caretaker', 'requests', 'counts', 'tab'));
    }

    public function requestApprove(Booking $booking): RedirectResponse
    {
        $caretaker = $this->currentCaretaker();
        abort_if($booking->caretaker_id !== $caretaker->id, 403);
        abort_if($booking->status_reservasi !== 'MENUNGGU_PERSETUJUAN', 422);

        $booking->update([
            'status_reservasi' => 'DISETUJUI',
        ]);

        return redirect()->route('pengasuh.requests.index')
            ->with('success', "Pengajuan #{$booking->kode_booking} untuk {$booking->pet->nama} berhasil disetujui! Pemilik anabul kini dapat menyelesaikan pembayaran.");
    }

    public function requestReject(Request $request, Booking $booking): RedirectResponse
    {
        $caretaker = $this->currentCaretaker();
        abort_if($booking->caretaker_id !== $caretaker->id, 403);
        abort_if($booking->status_reservasi !== 'MENUNGGU_PERSETUJUAN', 422);

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:5', 'max:300'],
        ]);

        $existingNote = $booking->catatan_khusus ? $booking->catatan_khusus . ' | ' : '';
        $booking->update([
            'status_reservasi' => 'DIBATALKAN',
            'catatan_khusus'   => $existingNote . 'Ditolak Pengasuh: ' . $validated['alasan_penolakan'],
        ]);

        return redirect()->route('pengasuh.requests.index')
            ->with('warning', "Pengajuan #{$booking->kode_booking} telah ditolak dengan catatan untuk pemilik hewan.");
    }

    public function activeIndex(): View
    {
        $caretaker = $this->currentCaretaker()->load('user');

        $activeBookings = Booking::with(['owner', 'pet', 'payment'])
            ->where('caretaker_id', $caretaker->id)
            ->whereIn('status_reservasi', ['LUNAS', 'BERLANGSUNG'])
            ->orderBy('tgl_mulai')
            ->get();

        return view('pengasuh.active.index', compact('caretaker', 'activeBookings'));
    }

    public function bookingCheckIn(Booking $booking): RedirectResponse
    {
        $caretaker = $this->currentCaretaker();
        abort_if($booking->caretaker_id !== $caretaker->id, 403);
        abort_if($booking->status_reservasi !== 'LUNAS', 422);

        $booking->update(['status_reservasi' => 'BERLANGSUNG']);

        return redirect()->route('pengasuh.active.index')
            ->with('success', "Check-in berhasil! {$booking->pet->nama} kini berstatus Sedang Berlangsung di rumah Anda.");
    }

    public function bookingCheckOut(Booking $booking): RedirectResponse
    {
        $caretaker = $this->currentCaretaker();
        abort_if($booking->caretaker_id !== $caretaker->id, 403);
        abort_if(!in_array($booking->status_reservasi, ['LUNAS', 'BERLANGSUNG'], true), 422);

        $booking->update(['status_reservasi' => 'SELESAI']);

        return redirect()->route('pengasuh.history.index')
            ->with('success', "Penitipan #{$booking->kode_booking} ({$booking->pet->nama}) ditandai Selesai! Dana escrow siap dicairkan.");
    }

    public function historyIndex(): View
    {
        $caretaker = $this->currentCaretaker()->load('user');

        $historyBookings = Booking::with(['owner', 'pet', 'review'])
            ->where('caretaker_id', $caretaker->id)
            ->whereIn('status_reservasi', ['SELESAI', 'DIBATALKAN'])
            ->latest()
            ->get();

        $reviews = Review::with(['booking.owner', 'booking.pet'])
            ->whereHas('booking', fn ($q) => $q->where('caretaker_id', $caretaker->id))
            ->latest()
            ->get();

        $completedOnly = $historyBookings->where('status_reservasi', 'SELESAI');
        $totalEarnings = $completedOnly->sum(fn ($b) => (float) $b->tarif_per_hari * (int) $b->durasi_hari);

        return view('pengasuh.history.index', compact(
            'caretaker',
            'historyBookings',
            'reviews',
            'totalEarnings'
        ));
    }

    public function profileEdit(): View
    {
        $caretaker = $this->currentCaretaker()->load(['user', 'photos']);

        $kecamatanList = [
            'Dago',
            'Coblong',
            'Sukajadi',
            'Ciumbuleuit',
            'Buah Batu',
            'Antapani',
            'Arcamanik',
            'Setiabudi',
            'Pasteur',
            'Cicendo',
            'Lengkong',
            'Batununggal',
        ];

        return view('pengasuh.profile.edit', compact('caretaker', 'kecamatanList'));
    }

    public function profileUpdate(Request $request): RedirectResponse
    {
        $caretaker = $this->currentCaretaker();

        $validated = $request->validate([
            'no_hp'          => ['required', 'string', 'max:25'],
            'kecamatan'      => ['required', 'string', 'max:80'],
            'alamat'         => ['required', 'string', 'max:255'],
            'tarif_harian'   => ['required', 'numeric', 'min:30000', 'max:1000000'],
            'kapasitas_maks' => ['required', 'integer', 'min:1', 'max:6'],
            'deskripsi'      => ['required', 'string', 'min:20', 'max:1500'],
            'foto_rumah.*'   => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'dokumen_ktp'    => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        Auth::user()->update([
            'no_hp' => $validated['no_hp'],
        ]);

        $updateData = [
            'kecamatan'      => $validated['kecamatan'],
            'alamat'         => $validated['alamat'],
            'tarif_harian'   => $validated['tarif_harian'],
            'kapasitas_maks' => $validated['kapasitas_maks'],
            'deskripsi'      => $validated['deskripsi'],
        ];

        if ($request->hasFile('dokumen_ktp')) {
            $updateData['ktp_path'] = $request->file('dokumen_ktp')->store('caretakers/ktp', 'public');
            if ($caretaker->status_verifikasi === 'DITOLAK') {
                $updateData['status_verifikasi'] = 'MENUNGGU';
            }
        }

        $caretaker->update($updateData);

        if ($request->hasFile('foto_rumah')) {
            foreach ($request->file('foto_rumah') as $file) {
                $path = $file->store('caretakers/photos', 'public');
                $caretaker->photos()->create([
                    'foto_path' => $path,
                ]);
            }
        }

        return redirect()->route('pengasuh.profile.edit')
            ->with('success', 'Profil hunian cage-free & tarif harian Anda berhasil diperbarui!');
    }

    public function photoDestroy(CaretakerPhoto $photo): RedirectResponse
    {
        $caretaker = $this->currentCaretaker();
        abort_if($photo->caretaker_id !== $caretaker->id, 403);

        Storage::disk('public')->delete($photo->foto_path);
        $photo->delete();

        return redirect()->route('pengasuh.profile.edit')
            ->with('success', 'Foto ruangan berhasil dihapus dari galeri.');
    }
}