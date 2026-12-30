<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Caretaker;
use App\Models\Payment;
use App\Models\Pet;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Akun Admin Operasional Bandung
        User::create([
            'nama' => 'Admin Operasional Bandung',
            'email' => 'admin@petpals.id',
            'password' => $password,
            'no_hp' => '081200000001',
            'role' => 'ADMIN',
            'status_akun' => 'AKTIF',
        ]);

        // 2. Akun Pemilik Hewan
        $owner1 = User::create([
            'nama' => 'Akmal Palqah',
            'email' => 'akmal@petpals.id',
            'password' => $password,
            'no_hp' => '081211112222',
            'role' => 'PEMILIK',
            'status_akun' => 'AKTIF',
        ]);

        $owner2 = User::create([
            'nama' => 'Salsa Nabila',
            'email' => 'salsa@petpals.id',
            'password' => $password,
            'no_hp' => '081233334444',
            'role' => 'PEMILIK',
            'status_akun' => 'AKTIF',
        ]);

        // 3. Akun Mitra Pengasuh (2 Terverifikasi + 1 Menunggu Audit Admin)
        $hostUser1 = User::create([
            'nama' => 'Nadia Putri Rahmawati',
            'email' => 'nadia.host@petpals.id',
            'password' => $password,
            'no_hp' => '081355556666',
            'role' => 'PENGASUH',
            'status_akun' => 'AKTIF',
        ]);

        $hostUser2 = User::create([
            'nama' => 'Dimas Pratama Wijaya',
            'email' => 'dimas.host@petpals.id',
            'password' => $password,
            'no_hp' => '081377778888',
            'role' => 'PENGASUH',
            'status_akun' => 'AKTIF',
        ]);

        $hostUser3 = User::create([
            'nama' => 'Raka Mahendra',
            'email' => 'raka.host@petpals.id',
            'password' => $password,
            'no_hp' => '081399990000',
            'role' => 'PENGASUH',
            'status_akun' => 'AKTIF',
        ]);

        $caretaker1 = Caretaker::create([
            'user_id' => $hostUser1->id,
            'bio' => 'Rumah luas full AC di Dago dengan taman rumput sintetis tertutup aman untuk kucing dan anjing ras kecil.',
            'deskripsi' => 'Rumah luas full AC di Dago dengan taman rumput sintetis tertutup aman untuk kucing dan anjing ras kecil. Bebas kandang 24 jam, air minum mengalir, dan laporan video WA setiap pagi & sore.',
            'alamat' => 'Jl. Ir. H. Juanda No. 142, Dago',
            'kota' => 'Kota Bandung',
            'kecamatan' => 'Dago & Coblong',
            'tarif_harian' => 85000,
            'kapasitas_maks' => 4,
            'fasilitas' => 'Ruang AC, Taman Tertutup, Air Minum Filter, Update WA 2x Sehari',
            'hewan_diterima' => 'Kucing & Anjing Kecil',
            'jenis_layanan' => 'DAYCARE,MENGINAP',
            'status_verifikasi' => 'TERVERIFIKASI',
            'rating_rata' => 4.95,
        ]);

        $caretaker2 = Caretaker::create([
            'user_id' => $hostUser2->id,
            'bio' => 'Pecinta kucing berpengalaman 5 tahun di Buah Batu dengan ruangan khusus cat tree dan mainan interaktif.',
            'deskripsi' => 'Pecinta kucing berpengalaman 5 tahun di Buah Batu dengan ruangan khusus cat tree, sofa santai, dan mainan interaktif. Wajib vaksin lengkap agar semua anabul tetap sehat.',
            'alamat' => 'Jl. Terusan Buah Batu No. 88',
            'kota' => 'Kota Bandung',
            'kecamatan' => 'Buah Batu & Bandung Kidul',
            'tarif_harian' => 70000,
            'kapasitas_maks' => 3,
            'fasilitas' => 'Cat Tree, Litter Box Terpisah, Ruangan Sejuk, Bebas Kandang',
            'hewan_diterima' => 'Khusus Kucing',
            'jenis_layanan' => 'DAYCARE,MENGINAP',
            'status_verifikasi' => 'TERVERIFIKASI',
            'rating_rata' => 4.85,
        ]);

        Caretaker::create([
            'user_id' => $hostUser3->id,
            'bio' => 'Hunian tenang di Antapani dengan halaman berpagar tinggi untuk penitipan anjing dan kucing.',
            'deskripsi' => 'Hunian tenang di Antapani dengan halaman berpagar tinggi untuk penitipan anjing dan kucing.',
            'alamat' => 'Jl. Purwakarta No. 24, Antapani',
            'kota' => 'Kota Bandung',
            'kecamatan' => 'Antapani & Arcamanik',
            'tarif_harian' => 75000,
            'kapasitas_maks' => 3,
            'fasilitas' => 'Halaman Berpagar, Ruang Indoor Bebas Kandang',
            'hewan_diterima' => 'Kucing & Anjing',
            'jenis_layanan' => 'MENGINAP',
            'status_verifikasi' => 'MENUNGGU',
            'rating_rata' => 5.00,
        ]);

        // 4. Profil Hewan Peliharaan milik Akmal
        $pet1 = Pet::create([
            'user_id' => $owner1->id,
            'nama' => 'Mochi',
            'jenis' => 'Kucing',
            'ras' => 'Scottish Fold',
            'umur' => '1 Tahun 4 Bulan',
            'berat_badan' => 4.20,
            'status_vaksin' => 'Vaksin Lengkap (F3 & Rabies)',
            'pola_makan' => 'Dry food Royal Canin pagi & malam, wet food sore',
            'catatan_khusus' => 'Agak pemalu di 2 jam pertama, suka dielus di bawah dagu.',
        ]);

        $pet2 = Pet::create([
            'user_id' => $owner1->id,
            'nama' => 'Boba',
            'jenis' => 'Anjing',
            'ras' => 'Pomeranian',
            'umur' => '2 Tahun',
            'berat_badan' => 3.80,
            'status_vaksin' => 'Vaksin Lengkap (Eurican 7 & Rabies)',
            'pola_makan' => '2x sehari jam 08.00 dan 18.00',
            'catatan_khusus' => 'Sangat aktif dan ramah dengan kucing.',
        ]);

        $pet3 = Pet::create([
            'user_id' => $owner2->id,
            'nama' => 'Luna',
            'jenis' => 'Kucing',
            'ras' => 'British Shorthair',
            'umur' => '10 Bulan',
            'berat_badan' => 3.50,
            'status_vaksin' => 'Vaksin Lengkap',
            'pola_makan' => 'Dry food 3x porsi kecil',
            'catatan_khusus' => 'Tidak suka suara vacuum cleaner.',
        ]);

        // 5. Data Reservasi Lengkap untuk Uji Semua URL & Status
        // ID 1: MENUNGGU_PERSETUJUAN (Buka /pemilik/reservasi/1)
        Booking::create([
            'kode_booking' => 'PET-BDG-001',
            'owner_id' => $owner1->id,
            'caretaker_id' => $caretaker1->id,
            'pet_id' => $pet1->id,
            'jenis_layanan' => 'MENGINAP',
            'tgl_mulai' => now()->addDays(5)->toDateString(),
            'tgl_selesai' => now()->addDays(7)->toDateString(),
            'durasi_hari' => 2,
            'tarif_per_hari' => 85000,
            'biaya_layanan' => 15000,
            'total_biaya' => 185000,
            'catatan_khusus' => 'Mohon kirim foto Mochi saat makan malam ya Kak.',
            'status_reservasi' => 'MENUNGGU_PERSETUJUAN',
        ]);

        // ID 2: DISETUJUI (Buka /pemilik/reservasi/2/bayar)
        Booking::create([
            'kode_booking' => 'PET-BDG-002',
            'owner_id' => $owner1->id,
            'caretaker_id' => $caretaker1->id,
            'pet_id' => $pet2->id,
            'jenis_layanan' => 'MENGINAP',
            'tgl_mulai' => now()->addDays(2)->toDateString(),
            'tgl_selesai' => now()->addDays(5)->toDateString(),
            'durasi_hari' => 3,
            'tarif_per_hari' => 85000,
            'biaya_layanan' => 15000,
            'total_biaya' => 270000,
            'catatan_khusus' => 'Boba membawa selimut kecil favoritnya.',
            'status_reservasi' => 'DISETUJUI',
        ]);

        // ID 3: MENUNGGU_VERIFIKASI Pembayaran (Buka /admin/verifikasi-pembayaran)
        $booking3 = Booking::create([
            'kode_booking' => 'PET-BDG-003',
            'owner_id' => $owner1->id,
            'caretaker_id' => $caretaker2->id,
            'pet_id' => $pet1->id,
            'jenis_layanan' => 'MENGINAP',
            'tgl_mulai' => now()->addDays(1)->toDateString(),
            'tgl_selesai' => now()->addDays(3)->toDateString(),
            'durasi_hari' => 2,
            'tarif_per_hari' => 70000,
            'biaya_layanan' => 15000,
            'total_biaya' => 155000,
            'catatan_khusus' => 'Pasir gumpal wangi kopi sudah dibawakan.',
            'status_reservasi' => 'MENUNGGU_VERIFIKASI',
        ]);

        Payment::create([
            'booking_id' => $booking3->id,
            'metode_pembayaran' => 'QRIS',
            'nominal' => 155000,
            'bukti_bayar_path' => 'payments/sample-qris.jpg',
            'status_verifikasi' => 'MENUNGGU',
        ]);

        // ID 4: BERLANGSUNG (Buka /pengasuh/penitipan-aktif)
        $booking4 = Booking::create([
            'kode_booking' => 'PET-BDG-004',
            'owner_id' => $owner1->id,
            'caretaker_id' => $caretaker1->id,
            'pet_id' => $pet1->id,
            'jenis_layanan' => 'MENGINAP',
            'tgl_mulai' => now()->subDay()->toDateString(),
            'tgl_selesai' => now()->addDays(2)->toDateString(),
            'durasi_hari' => 3,
            'tarif_per_hari' => 85000,
            'biaya_layanan' => 15000,
            'total_biaya' => 270000,
            'catatan_khusus' => 'Check-in pagi jam 09.00 WIB.',
            'status_reservasi' => 'BERLANGSUNG',
        ]);

        Payment::create([
            'booking_id' => $booking4->id,
            'metode_pembayaran' => 'TRANSFER_BCA',
            'nominal' => 270000,
            'bukti_bayar_path' => 'payments/sample-bca.jpg',
            'status_verifikasi' => 'TERVERIFIKASI',
        ]);

        // ID 5: SELESAI Belum Diulas (Buka /pemilik/reservasi/5/ulasan)
        $booking5 = Booking::create([
            'kode_booking' => 'PET-BDG-005',
            'owner_id' => $owner1->id,
            'caretaker_id' => $caretaker2->id,
            'pet_id' => $pet1->id,
            'jenis_layanan' => 'MENGINAP',
            'tgl_mulai' => now()->subDays(6)->toDateString(),
            'tgl_selesai' => now()->subDays(4)->toDateString(),
            'durasi_hari' => 2,
            'tarif_per_hari' => 70000,
            'biaya_layanan' => 15000,
            'total_biaya' => 155000,
            'catatan_khusus' => 'Penitipan akhir pekan.',
            'status_reservasi' => 'SELESAI',
        ]);

        Payment::create([
            'booking_id' => $booking5->id,
            'metode_pembayaran' => 'QRIS',
            'nominal' => 155000,
            'bukti_bayar_path' => 'payments/sample-qris-done.jpg',
            'status_verifikasi' => 'TERVERIFIKASI',
        ]);

        // ID 6: SELESAI + Sudah Diulas (Tampil di Beranda & Detail Pengasuh)
        $booking6 = Booking::create([
            'kode_booking' => 'PET-BDG-006',
            'owner_id' => $owner2->id,
            'caretaker_id' => $caretaker1->id,
            'pet_id' => $pet3->id,
            'jenis_layanan' => 'MENGINAP',
            'tgl_mulai' => now()->subDays(10)->toDateString(),
            'tgl_selesai' => now()->subDays(7)->toDateString(),
            'durasi_hari' => 3,
            'tarif_per_hari' => 85000,
            'biaya_layanan' => 15000,
            'total_biaya' => 270000,
            'catatan_khusus' => 'Luna nyaman di ruangan ber-AC.',
            'status_reservasi' => 'SELESAI',
        ]);

        Payment::create([
            'booking_id' => $booking6->id,
            'metode_pembayaran' => 'QRIS',
            'nominal' => 270000,
            'bukti_bayar_path' => 'payments/sample-qris-luna.jpg',
            'status_verifikasi' => 'TERVERIFIKASI',
        ]);

        Review::create([
            'booking_id' => $booking6->id,
            'rating' => 5,
            'ulasan' => 'Kak Nadia telaten banget! Luna benar-benar bebas main di ruangan AC tanpa dikurung dan tiap sore dikirimi video lewat WhatsApp.',
        ]);
    }
}