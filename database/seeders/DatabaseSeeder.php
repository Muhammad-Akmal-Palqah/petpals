<?php

namespace Database\Seeders;

use App\Models\Caretaker;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'nama' => 'Admin PetPals',
            'email' => 'admin@petpals.id',
            'password' => Hash::make('password123'),
            'no_hp' => '081200000001',
            'role' => 'ADMIN',
            'status_akun' => 'AKTIF',
        ]);

        $pengasuh1 = User::create([
            'nama' => 'Nadia Putri',
            'email' => 'nadia@petpals.id',
            'password' => Hash::make('password123'),
            'no_hp' => '081234567890',
            'role' => 'PENGASUH',
            'status_akun' => 'AKTIF',
        ]);

        Caretaker::create([
            'user_id' => $pengasuh1->id,
            'bio' => 'Rumah dengan halaman rumput berpagar aman dan ruangan ber-AC khusus anabul, bebas kandang besi (cage-free).',
            'alamat' => 'Jl. Buah Batu No. 45',
            'kota' => 'Bandung',
            'kecamatan' => 'Lengkong',
            'tarif_harian' => 75000,
            'hewan_diterima' => 'Anjing,Kucing',
            'jenis_layanan' => 'DAYCARE,MENGINAP',
            'ktp_path' => 'private/ktp/sample-nadia.jpg',
            'status_verifikasi' => 'TERVERIFIKASI',
            'verified_by' => $admin->id,
            'verified_at' => now(),
            'is_featured' => true,
            'featured_until' => now()->addMonths(3),
            'rating_rata' => 4.90,
        ]);

        $pengasuh2 = User::create([
            'nama' => 'Raka Pratama',
            'email' => 'raka@petpals.id',
            'password' => Hash::make('password123'),
            'no_hp' => '081234567891',
            'role' => 'PENGASUH',
            'status_akun' => 'AKTIF',
        ]);

        Caretaker::create([
            'user_id' => $pengasuh2->id,
            'bio' => 'Pecinta kucing dengan area bermain indoor bertingkat, khusus menerima penitipan kucing rumahan.',
            'alamat' => 'Jl. Tubagus Ismail No. 18',
            'kota' => 'Bandung',
            'kecamatan' => 'Coblong',
            'tarif_harian' => 60000,
            'hewan_diterima' => 'Kucing',
            'jenis_layanan' => 'DAYCARE,MENGINAP',
            'ktp_path' => 'private/ktp/sample-raka.jpg',
            'status_verifikasi' => 'TERVERIFIKASI',
            'verified_by' => $admin->id,
            'verified_at' => now(),
            'is_featured' => false,
            'featured_until' => null,
            'rating_rata' => 4.75,
        ]);

        $pemilik = User::create([
            'nama' => 'Muhammad Akmal Palqah',
            'email' => 'akmal@petpals.id',
            'password' => Hash::make('password123'),
            'no_hp' => '081298765432',
            'role' => 'PEMILIK',
            'status_akun' => 'AKTIF',
        ]);

        Pet::create([
            'owner_id' => $pemilik->id,
            'nama' => 'Mochi',
            'spesies' => 'Kucing',
            'ras' => 'British Shorthair',
            'usia' => 14,
            'berat_kg' => 4.20,
            'riwayat_vaksin' => 'Vaksin F3 & Rabies lengkap (2026)',
            'pola_makan' => 'Dry food 2x sehari pagi & sore, wet food 1x malam',
            'karakter_khusus' => 'Tenang, suka tidur di tempat tinggi, ramah dengan kucing lain',
        ]);
    }
}