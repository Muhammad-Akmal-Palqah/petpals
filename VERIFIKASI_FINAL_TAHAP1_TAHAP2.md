# Verifikasi Final Tahap 1 dan Tahap 2 PetPals

## Ringkasan audit

Audit ini memeriksa perubahan terbaru terhadap temuan `VERIFIKASI_TAHAP1_TAHAP2.md`. Pemeriksaan bersifat read-only terhadap kode dan migration: tidak ada file aplikasi yang diubah dan migration tidak dijalankan ke database. Karena itu, hasil skema di bawah memastikan definisi migration/model pada repository, bukan status database deployment yang sedang aktif.

**Kesimpulan:** fondasi skema, relasi, pembayaran percobaan, dan penyimpanan ulasan Tahap 1/2 sudah diperbaiki pada kode. Namun Tahap 2 belum dapat dinyatakan sepenuhnya tuntas karena beberapa masalah lama pada view publik masih ada. Tahap 3 dapat dimulai, dengan target backend inti tercantum pada Bagian 4.

### Validasi yang dijalankan

- `php artisan view:cache` berhasil; cache kompilasi langsung dibersihkan.
- `php artisan route:list` berhasil menampilkan 43 route.
- `php -l` pada `PemilikController.php`, `Review.php`, dan migration final berhasil tanpa syntax error.
- `php artisan test`: 1 dari 2 test lulus; satu Feature test gagal karena driver PDO SQLite tidak tersedia (`could not find driver`). Migrasi dan alur database tidak dapat diverifikasi runtime dalam environment ini.

---

## 1. Verifikasi perbaikan skema dan model

| Item | Bukti pemeriksaan | Status |
|---|---|---|
| Migration `finalize_phase2_schema_adjustments` | `database/migrations/2026_12_30_103755_finalize_phase2_schema_adjustments.php:12-31` menambahkan `reviews.foto_path` dan `reviews.sub_ratings` (JSON), `caretakers.alasan_tolak`, serta memastikan `is_featured` ada tanpa menambah duplikat jika sudah dibuat migration awal. `pets.status_vaksin` diubah menjadi `VARCHAR(150)`, sesuai validasi controller. | **LULUS** |
| Model Review | `app/Models/Review.php:14-30` mengisi `foto_path` dan `sub_ratings` lewat `$fillable`, serta mencast `sub_ratings` menjadi `array`. | **LULUS** |
| Relasi Booking | `app/Models/Booking.php:58-66` mempertahankan `payment()` sebagai `hasOne(...)->latestOfMany()`, `payments()` sebagai `hasMany()`, dan relasi review. | **LULUS** |
| Relasi User–Pet dan model terkait | `app/Models/User.php:41-44` memakai foreign key `user_id`. Pemeriksaan `Caretaker`, `Pet`, dan `Payment` tidak menemukan perubahan yang merusak relasi yang diminta. | **LULUS** |

---

## 2. Verifikasi perbaikan controller dan form

### 2.1 Riwayat percobaan pembayaran

`PemilikController::paymentStore()` (`app/Http/Controllers/PemilikController.php:332-368`) kini memanggil `Payment::create()` dalam transaksi, bukan `updateOrCreate()`. Setiap unggahan ulang menambah record payment baru; relasi `Booking::payment()` memilih record terbaru melalui `latestOfMany()`.

**Status: LULUS.**

Catatan yang tidak mengubah hasil item ini: bukti pembayaran masih disimpan di disk `public`, dan aturan file saat ini menerima PDF selain JPG/PNG. Penyimpanan privat tetap menjadi target Tahap 3; batas tipe berkas perlu disamakan dengan SRS bila format yang diwajibkan hanya JPG/PNG.

### 2.2 Penyimpanan ulasan, foto, dan rating

- `resources/views/pemilik/reviews/create.blade.php:146` mengirim `sub_ratings[...]`; `:191` mengirim `foto_kenangan[]`.
- `PemilikController::reviewStore()` (`app/Http/Controllers/PemilikController.php:387-425`) memvalidasi rating/sub-rating dan maksimal tiga foto, menyimpan path foto, lalu mengisi `foto_path` serta array `sub_ratings` pada `Review::updateOrCreate()`.
- Migration final menyediakan kolom yang diperlukan dan Model Review mengizinkan mass assignment serta cast array. Dengan demikian foto pertama dan daftar foto/sub-rating dapat dipersistenkan.
- Rating rata-rata caretaker dihitung ulang dari ulasan booking berstatus `SELESAI` pada transaksi yang sama.

**Status: LULUS.** Kompilasi view berhasil; pengujian penyimpanan terhadap database belum bisa dijalankan karena driver SQLite tidak tersedia.

### 2.3 Registrasi dan katalog

| Item | Bukti pemeriksaan | Status |
|---|---|---|
| Registrasi `?role=PENGASUH` | `AuthController::showRegister()` meneruskan `defaultRole`; `resources/views/auth/register.blade.php:112-114` memilih nilai tersebut sebagai role awal. Pendaftar Pengasuh juga mendapat record Caretaker awal di Kota Bandung dengan status menunggu verifikasi. | **LULUS** |
| Filter Bandung | `HomeController.php` menyaring caretaker terverifikasi, akun aktif, dan `kota LIKE %Bandung%`. | **LULUS** |
| Filter fasilitas | Controller memfilter `fasilitas`; migration sinkronisasi sebelumnya menyediakan kolom tersebut. | **LULUS** |
| Filter tanggal | `catalog()` membaca `tgl_mulai` dan memfilter caretaker berdasarkan booking aktif yang menumpuk dengan tanggal itu serta kapasitas. Parameter query diikat, bukan digabung menjadi SQL dinamis. Kecocokan nama kolom tersedia pada migration yang diperiksa. | **LULUS** |

Status katalog di atas berdasarkan pemeriksaan kode dan migration. Request query nyata ke database belum teruji pada environment ini.

---

## 3. Cek sisa detail kecil di view publik

| Pemeriksaan | Bukti dan dampak | Status |
|---|---|---|
| CTA “Lihat Profil” homepage | `resources/views/home.blade.php:402-406` masih mengarah ke `route('caretakers.index', ['kecamatan' => ...])`, bukan detail caretaker. Tombol katalog sendiri sudah menuju `caretakers.show`. | **MASIH PERLU PERBAIKAN** |
| Nama properti spesies pet | `resources/views/home.blade.php:583` masih membaca `$review->booking->pet->spesies`; model/schema pet saat ini memakai `jenis`. Label spesies pada testimoni yang berasal dari database berpotensi kosong. | **MASIH PERLU PERBAIKAN** |
| Angka ulasan minimum buatan | `resources/views/caretakers/index.blade.php:479` masih menggunakan `max($caretaker->bookings_count, 12)`—jumlah booking, bukan jumlah review selesai. `resources/views/caretakers/show.blade.php:23` masih memakai `max($reviews->count(), 12)`. | **MASIH PERLU PERBAIKAN** |
| Testimoni fallback statis | Beranda masih menampilkan rating/angka “4.9/5 dari 1.400+ penitipan selesai” (`home.blade.php:562`) dan testimoni hard-coded saat daftar review kosong (`home.blade.php:587+`). Detail caretaker juga masih menampilkan testimoni hard-coded pada kondisi kosong (`caretakers/show.blade.php:244+`). Tampilan dapat mengklaim ulasan yang tidak berasal dari transaksi. | **MASIH PERLU PERBAIKAN** |

**Status bagian view publik: MASIH PERLU PERBAIKAN.** View berhasil dikompilasi, tetapi temuan di atas adalah masalah akurasi navigasi/data, bukan sintaks.

---

## 4. Kesiapan Tahap 3 — backend inti

Fondasi Tahap 1/2 yang diperiksa—penamaan skema dan model, relasi booking/pembayaran/pet, percobaan pembayaran terpisah, penyimpanan media/sub-rating review, onboarding role, dan filter katalog—sudah siap pada level kode/migration. Ini **bukan** pernyataan bahwa seluruh Tahap 2 sudah bebas temuan: perbaikan view publik di Bagian 3 tetap perlu dituntaskan. Test integrasi database juga masih tertahan oleh ketiadaan PDO SQLite.

Target Tahap 3:

### `PengasuhController.php`

1. Periksa kapasitas dan konflik ulang secara atomik saat `requestApprove()`; jangan hanya mengandalkan pemeriksaan saat Pemilik mengirim permohonan.
2. Tegakkan tanggal dan transisi status untuk check-in/check-out. Saat ini check-in hanya menjaga status `LUNAS`; check-out masih menerima `LUNAS` maupun `BERLANGSUNG` dan tidak memeriksa tanggal.
3. Ganti penjumlahan tarif bruto dengan komisi 5–10%, saldo escrow, dan proses payout/rekonsiliasi yang tercatat; saat ini ringkasan pendapatan/escrow hanya menjumlahkan tarif booking.
4. Tetapkan persyaratan KTP/KTM dan kelengkapan profil; unggahan dokumen sekarang opsional, memakai disk publik, dan belum memiliki mekanisme audit akses.

### `AdminController.php`

1. Terapkan cakupan Bandung secara konsisten pada metrik dan distribusi wilayah yang ditampilkan sebagai metrik operasional Bandung.
2. Simpan `verified_by`, `verified_at`, dan alasan penolakan caretaker secara persisten. Approval saat ini hanya mengubah status; alasan penolakan hanya diteruskan lewat pesan flash.
3. Tambahkan guard transisi serta audit verifikator/waktu untuk approval/rejection payment.
4. Batasi perubahan status/intervensi booking berdasarkan lifecycle dan catat alasan/audit trail secara permanen.
5. Lengkapi pengelolaan Featured Caretaker, penangguhan akun, dan rekap transaksi/komisi yang diminta SRS bila belum tersedia pada modul lain.

### Penyimpanan privat berkas sensitif

KTP/KTM disimpan ke disk `public` pada `PengasuhController.php:248` dan ditautkan langsung melalui `asset('storage/...')` pada `resources/views/admin/caretakers/index.blade.php:78-79`. Bukti pembayaran juga disimpan ke disk `public` (`PemilikController.php:344`) dan dibangun menjadi URL publik di view admin. Pindahkan kedua jenis dokumen ke disk privat, lalu sediakan route preview/unduh dengan otorisasi Admin atau pemilik booking yang sesuai, serta kebijakan penggantian, retensi, dan penghapusan file lama.

**Status kesiapan target Tahap 3: LANJUT TAHAP 3.**

---

## Rekap status akhir

| Item yang diverifikasi | Status |
|---|---|
| Migration skema final | **LULUS** |
| `$fillable`/`$casts` Review | **LULUS** |
| Relasi Booking dan User–Pet | **LULUS** |
| Payment tersimpan sebagai percobaan terpisah dan latest payment terbaca | **LULUS** |
| Review, foto, sub-rating, dan agregasi rating | **LULUS** |
| Registrasi role Pengasuh | **LULUS** |
| Filter Bandung, fasilitas, dan tanggal | **LULUS** |
| CTA profil, nama field spesies, jumlah review, dan testimoni publik | **MASIH PERLU PERBAIKAN** |
| Kesiapan Tahap 3 | **LANJUT TAHAP 3** |
