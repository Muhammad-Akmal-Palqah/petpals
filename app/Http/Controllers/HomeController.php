<?php

namespace App\Http\Controllers;

use App\Models\Caretaker;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $hasFeaturedCol = Schema::hasColumn('caretakers', 'is_featured');

        $baseQuery = Caretaker::with(['user', 'photos'])
            ->withCount('bookings')
            ->withCount(['reviews as reviews_count' => function ($q) {
                $q->whereHas('booking', fn ($b) => $b->where('status_reservasi', 'SELESAI'));
            }])
            ->where('status_verifikasi', 'TERVERIFIKASI')
            ->where('kota', 'like', '%Bandung%')
            ->whereHas('user', fn ($q) => $q->where('status_akun', 'AKTIF'));

        $totalCaretakers = (clone $baseQuery)->count();

        $featuredCaretakers = (clone $baseQuery)
            ->when($hasFeaturedCol, fn ($q) => $q->orderByDesc('is_featured'))
            ->orderByDesc('rating_rata')
            ->take(6)
            ->get();

        $reviews = Review::with(['booking.owner', 'booking.pet', 'booking.caretaker'])
            ->whereHas('booking', function ($q) {
                $q->where('status_reservasi', 'SELESAI')
                  ->whereHas('caretaker', fn ($c) => $c->where('kota', 'like', '%Bandung%'));
            })
            ->latest()
            ->take(3)
            ->get();

        $kecamatanList = [
            'Dago & Coblong',
            'Buah Batu & Lengkong',
            'Sukajadi & Pasteur',
            'Antapani & Arcamanik',
            'Setiabudi & Cidadap',
            'Cicendo & Andir',
        ];

        return view('home', compact(
            'featuredCaretakers',
            'totalCaretakers',
            'reviews',
            'kecamatanList'
        ));
    }

    public function catalog(Request $request): View
    {
        $hasFeaturedCol = Schema::hasColumn('caretakers', 'is_featured');

        $baseQuery = Caretaker::with(['user', 'photos'])
            ->withCount('bookings')
            ->withCount(['reviews as reviews_count' => function ($q) {
                $q->whereHas('booking', fn ($b) => $b->where('status_reservasi', 'SELESAI'));
            }])
            ->where('status_verifikasi', 'TERVERIFIKASI')
            ->where('kota', 'like', '%Bandung%')
            ->whereHas('user', fn ($q) => $q->where('status_akun', 'AKTIF'));

        $query = clone $baseQuery;

        if ($request->filled('q')) {
            $search = trim((string) $request->q);
            $query->where(function ($q) use ($search) {
                $q->where('kecamatan', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('bio', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('kecamatan')) {
            $keyword = trim((string) $request->kecamatan);
            $parts = array_map('trim', explode('&', $keyword));

            $query->where(function ($q) use ($keyword, $parts) {
                $q->where('kecamatan', 'like', "%{$keyword}%")
                  ->orWhere('alamat', 'like', "%{$keyword}%");

                foreach ($parts as $part) {
                    if ($part !== '') {
                        $q->orWhere('kecamatan', 'like', "%{$part}%")
                          ->orWhere('alamat', 'like', "%{$part}%");
                    }
                }
            });
        }

        if ($request->filled('hewan') && $request->hewan !== 'SEMUA') {
            $hewan = trim((string) $request->hewan);
            $query->where('hewan_diterima', 'like', "%{$hewan}%");
        }

        if ($request->filled('max_tarif')) {
            $query->where('tarif_harian', '<=', (float) $request->max_tarif);
        }

        if ($request->filled('layanan') && in_array($request->layanan, ['DAYCARE', 'MENGINAP'], true)) {
            $query->where('jenis_layanan', 'like', "%{$request->layanan}%");
        }

        if ($request->filled('fasilitas') && is_array($request->fasilitas)) {
            foreach ($request->fasilitas as $fas) {
                $fasClean = trim((string) $fas);
                if ($fasClean !== '') {
                    $query->where(function ($q) use ($fasClean) {
                        $q->where('fasilitas', 'like', "%{$fasClean}%")
                          ->orWhere('deskripsi', 'like', "%{$fasClean}%")
                          ->orWhere('bio', 'like', "%{$fasClean}%");
                    });
                }
            }
        }

        if ($request->filled('tgl_mulai')) {
            $tglMulai = (string) $request->tgl_mulai;
            $query->whereRaw(
                '(SELECT COUNT(*) FROM bookings WHERE bookings.caretaker_id = caretakers.id AND bookings.status_reservasi IN ("DISETUJUI","MENUNGGU_VERIFIKASI","LUNAS","BERLANGSUNG") AND bookings.tgl_mulai <= ? AND bookings.tgl_selesai >= ?) < COALESCE(caretakers.kapasitas_maks, 3)',
                [$tglMulai, $tglMulai]
            );
        }

        $sort = $request->get('sort', 'rekomendasi');
        match ($sort) {
            'termurah' => $query->orderBy('tarif_harian', 'asc'),
            'termahal' => $query->orderBy('tarif_harian', 'desc'),
            'rating'   => $query->orderByDesc('rating_rata'),
            default    => $query->when($hasFeaturedCol, fn ($q) => $q->orderByDesc('is_featured'))->orderByDesc('rating_rata'),
        };

        $caretakers = $query->paginate(8)->withQueryString();

        $alternativeCaretakers = $caretakers->isEmpty()
            ? (clone $baseQuery)->when($hasFeaturedCol, fn ($q) => $q->orderByDesc('is_featured'))->orderByDesc('rating_rata')->take(3)->get()
            : collect();

        $kecamatanList = [
            'Dago & Coblong',
            'Sukajadi & Pasteur',
            'Buah Batu & Lengkong',
            'Antapani & Arcamanik',
            'Setiabudi & Cidadap',
            'Cicendo & Andir',
        ];

        return view('caretakers.index', compact(
            'caretakers',
            'alternativeCaretakers',
            'kecamatanList'
        ));
    }

    public function show(Caretaker $caretaker): View
    {
        abort_if(
            $caretaker->status_verifikasi !== 'TERVERIFIKASI' ||
            $caretaker->user?->status_akun !== 'AKTIF',
            404
        );

        $caretaker->load(['user', 'photos']);

        $reviews = Review::with(['booking.owner', 'booking.pet'])
            ->whereHas('booking', function ($q) use ($caretaker) {
                $q->where('caretaker_id', $caretaker->id)
                  ->where('status_reservasi', 'SELESAI');
            })
            ->latest()
            ->get();

        $totalCompletedBookings = $caretaker->bookings()
            ->where('status_reservasi', 'SELESAI')
            ->count();

        $userPets = Auth::check() && Auth::user()->role === 'PEMILIK'
            ? Auth::user()->pets()->get()
            : collect();

        return view('caretakers.show', compact(
            'caretaker',
            'reviews',
            'totalCompletedBookings',
            'userPets'
        ));
    }
}