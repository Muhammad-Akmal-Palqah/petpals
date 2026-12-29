<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Caretaker;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $pendingCaretakers = Caretaker::with(['user', 'photos'])
            ->where('status_verifikasi', 'MENUNGGU')
            ->latest()
            ->get();

        $pendingPayments = Payment::with(['booking.owner', 'booking.caretaker.user', 'booking.pet'])
            ->where('status_verifikasi', 'MENUNGGU')
            ->latest()
            ->get();

        $allBookings = Booking::with(['owner', 'caretaker.user', 'pet', 'payment'])
            ->latest()
            ->get();

        $gmvTotal = $allBookings
            ->whereIn('status_reservasi', ['LUNAS', 'BERLANGSUNG', 'SELESAI'])
            ->sum('total_biaya');

        $escrowHeld = $allBookings
            ->whereIn('status_reservasi', ['LUNAS', 'BERLANGSUNG'])
            ->sum('total_biaya');

        $platformRevenue = $allBookings
            ->whereIn('status_reservasi', ['LUNAS', 'BERLANGSUNG', 'SELESAI'])
            ->sum('biaya_layanan');

        $areaDistribution = Caretaker::select('kecamatan', DB::raw('count(*) as total'))
            ->where('status_verifikasi', 'TERVERIFIKASI')
            ->groupBy('kecamatan')
            ->orderByDesc('total')
            ->get();

        $stats = [
            'pending_caretakers' => $pendingCaretakers->count(),
            'pending_payments'   => $pendingPayments->count(),
            'active_stays'       => $allBookings->whereIn('status_reservasi', ['LUNAS', 'BERLANGSUNG'])->count(),
            'total_users'        => User::count(),
            'gmv_total'          => $gmvTotal,
            'escrow_held'        => $escrowHeld,
            'platform_revenue'   => $platformRevenue,
        ];

        return view('admin.dashboard', compact(
            'stats',
            'pendingCaretakers',
            'pendingPayments',
            'areaDistribution'
        ));
    }

    public function caretakersIndex(Request $request): View
    {
        $status = strtoupper((string) $request->get('status', 'MENUNGGU'));

        $allCaretakers = Caretaker::with(['user', 'photos'])
            ->latest()
            ->get();

        $counts = [
            'MENUNGGU'      => $allCaretakers->where('status_verifikasi', 'MENUNGGU')->count(),
            'TERVERIFIKASI' => $allCaretakers->where('status_verifikasi', 'TERVERIFIKASI')->count(),
            'DITOLAK'       => $allCaretakers->where('status_verifikasi', 'DITOLAK')->count(),
            'SEMUA'         => $allCaretakers->count(),
        ];

        $caretakers = $status === 'SEMUA'
            ? $allCaretakers
            : $allCaretakers->where('status_verifikasi', $status);

        return view('admin.caretakers.index', compact('caretakers', 'counts', 'status'));
    }

    public function caretakerApprove(Caretaker $caretaker): RedirectResponse
    {
        $caretaker->update([
            'status_verifikasi' => 'TERVERIFIKASI',
        ]);

        return redirect()->route('admin.caretakers.index')
            ->with('success', "Mitra Pengasuh {$caretaker->user->nama} ({$caretaker->kecamatan}) resmi terverifikasi dan tayang di katalog publik!");
    }

    public function caretakerReject(Request $request, Caretaker $caretaker): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_tolak' => ['required', 'string', 'min:5', 'max:300'],
        ]);

        $caretaker->update([
            'status_verifikasi' => 'DITOLAK',
        ]);

        return redirect()->route('admin.caretakers.index')
            ->with('warning', "Pengajuan mitra {$caretaker->user->nama} ditolak. Catatan audit: {$validated['alasan_tolak']}");
    }

    public function paymentsIndex(Request $request): View
    {
        $status = strtoupper((string) $request->get('status', 'MENUNGGU'));

        $allPayments = Payment::with(['booking.owner', 'booking.caretaker.user', 'booking.pet'])
            ->latest()
            ->get();

        $counts = [
            'MENUNGGU'      => $allPayments->where('status_verifikasi', 'MENUNGGU')->count(),
            'TERVERIFIKASI' => $allPayments->where('status_verifikasi', 'TERVERIFIKASI')->count(),
            'DITOLAK'       => $allPayments->where('status_verifikasi', 'DITOLAK')->count(),
            'SEMUA'         => $allPayments->count(),
        ];

        $payments = $status === 'SEMUA'
            ? $allPayments
            : $allPayments->where('status_verifikasi', $status);

        return view('admin.payments.index', compact('payments', 'counts', 'status'));
    }

    public function paymentApprove(Payment $payment): RedirectResponse
    {
        DB::transaction(function () use ($payment) {
            $payment->update([
                'status_verifikasi' => 'TERVERIFIKASI',
                'catatan_admin'     => null,
            ]);

            $payment->booking->update([
                'status_reservasi' => 'LUNAS',
            ]);
        });

        return redirect()->route('admin.payments.index')
            ->with('success', "Pembayaran #{$payment->booking->kode_booking} sebesar Rp " . number_format($payment->nominal, 0, ',', '.') . " valid! Status reservasi berubah menjadi LUNAS.");
    }

    public function paymentReject(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:5', 'max:300'],
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment->update([
                'status_verifikasi' => 'DITOLAK',
                'catatan_admin'     => $validated['catatan_admin'],
            ]);

            $payment->booking->update([
                'status_reservasi' => 'DITOLAK',
            ]);
        });

        return redirect()->route('admin.payments.index')
            ->with('warning', "Bukti pembayaran #{$payment->booking->kode_booking} ditolak. Pemilik hewan diminta mengunggah ulang bukti bayar.");
    }

    public function transactionsIndex(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $statusFilter = strtoupper((string) $request->get('status', 'SEMUA'));

        $query = Booking::with(['owner', 'caretaker.user', 'pet', 'payment', 'review'])
            ->latest();

        if ($statusFilter !== 'SEMUA') {
            $query->where('status_reservasi', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kode_booking', 'like', "%{$search}%")
                    ->orWhereHas('owner', fn ($u) => $u->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('caretaker.user', fn ($u) => $u->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('pet', fn ($p) => $p->where('nama', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->get();

        return view('admin.transactions.index', compact('bookings', 'search', 'statusFilter'));
    }

    public function transactionUpdateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status_reservasi' => ['required', 'in:LUNAS,BERLANGSUNG,SELESAI,DIBATALKAN'],
            'catatan_intervensi' => ['nullable', 'string', 'max:300'],
        ]);

        $note = !empty($validated['catatan_intervensi'])
            ? trim(($booking->catatan_khusus ? $booking->catatan_khusus . ' | ' : '') . '[Admin Ops]: ' . $validated['catatan_intervensi'])
            : $booking->catatan_khusus;

        $booking->update([
            'status_reservasi' => $validated['status_reservasi'],
            'catatan_khusus'   => $note,
        ]);

        return redirect()->route('admin.transactions.index')
            ->with('success', "Status transaksi #{$booking->kode_booking} diperbarui menjadi {$validated['status_reservasi']}.");
    }
}