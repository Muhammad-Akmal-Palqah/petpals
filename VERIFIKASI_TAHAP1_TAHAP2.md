# Verifikasi Tahap 1 dan Tahap 2 PetPals

## Ruang lingkup dan metode

Pemeriksaan ini membandingkan worktree saat ini dengan `AUDIT_FRONTEND_DAN_KEBUTUHAN_BACKEND.md` dan SRS **PetPals Web – Layanan Penitipan Hewan** (khusus penitipan daycare/menginap, wilayah awal Bandung, tiga peran, pembayaran manual, satu hewan per booking, beberapa percobaan pembayaran, dan paling banyak satu ulasan per booking).

Worktree saat audit sudah memiliki perubahan lokal pada controller, model, seeder, view registrasi/review, dan satu migration baru. Perubahan tersebut diperlakukan sebagai objek audit; tidak ada file aplikasi yang diubah. Pemeriksaan database dilakukan dengan membandingkan migration dan kode secara statis; migration tidak dijalankan agar tidak mengubah database.

**Ringkasan validasi**

- `php artisan view:cache` berhasil mengompilasi template; cache hasil kompilasi langsung dibersihkan.
- `php artisan route:list` berhasil menampilkan route aplikasi. Pemeriksaan otomatis pada 27 file Blade tidak menemukan nama literal `route(...)` yang tidak terdaftar.
- `php artisan test`: 1 dari 2 test lulus; satu Feature test gagal karena driver PDO SQLite tidak tersedia (`could not find driver`), sehingga endpoint test mengembalikan 500. Ini membatasi verifikasi runtime, bukan bukti kegagalan semua fitur.
- `public/storage` tersedia sebagai junction ke `storage/app/public`. `public/build/manifest.json` tidak ditemukan; build produksi belum diverifikasi.

---

## 1. Verifikasi skema database, model, dan seeder (Tahap 1)

### 1.1 Kecocokan tabel, model, dan query

| Area | Hasil pemeriksaan dan bukti | Status |
|---|---|---|
| `users` | Kolom utama migration cocok dengan `$fillable` User. Relasi booking tetap memakai `owner_id` sesuai foreign key pada bookings. | **LULUS** |
| `pets` | Migration awal memakai nama legacy (`owner_id`, `spesies`, `usia`, `berat_kg`, `riwayat_vaksin`, `karakter_khusus`). Migration `2026_12_30_095711_sync_all_schemas_for_petpals_backend.php:15-40` mengubahnya menjadi nama yang dipakai model/controller (`user_id`, `jenis`, `umur`, `berat_badan`, `status_vaksin`, `catatan_khusus`) dan menambahkan `foto_path`. Model Pet `$fillable`/cast sesuai kontrak baru. Namun migration membatasi `status_vaksin` ke `VARCHAR(100)`, sedangkan validasi `PemilikController.php:67,104` menerima sampai 150 karakter. | **PERLU PERBAIKAN KECIL** |
| `caretakers` | Migration sinkronisasi menambahkan `deskripsi`, `kapasitas_maks`, dan `fasilitas`; `Caretaker::$fillable`/casts memuat atribut ini. Kolom `verified_by` dan `verified_at` tersedia pada migration awal. Akan tetapi, `$fillable` juga mencantumkan `alasan_tolak` (`app/Models/Caretaker.php:31`), sedangkan tidak ada migration yang membuat kolom itu. Controller belum menyimpan alasan penolakan. | **PERLU PERBAIKAN KECIL** |
| `bookings` | Migration status dan migration sinkronisasi menyelaraskan `status_reservasi`, `kode_booking`, `tarif_per_hari`, `catatan_khusus`, dan kolom kontak darurat nullable. `$fillable` serta casts Booking mengikuti nama-nama tersebut. `komisi_platform` masih ada pada skema awal, tetapi belum dipakai model/controller untuk menghitung komisi SRS. | **PERLU PERBAIKAN KECIL** |
| `payments` | Migration penyelarasan dan migration sinkronisasi mengubah `metode`, `jumlah`, `bukti_path`, `status`, dan `catatan` menjadi kolom yang digunakan model/controller (`metode_pembayaran`, `nominal`, `bukti_bayar_path`, `status_verifikasi`, `catatan_admin`). Payment `$fillable` serta cast `nominal` sesuai. Kolom audit `verified_by`/`verified_at` tersedia pada migration awal, tetapi keputusan admin belum mengisinya. | **PERLU PERBAIKAN KECIL** |
| `reviews` | Migration `2026_12_29_170059_create_reviews_table.php` hanya membuat `booking_id`, `rating`, dan `ulasan`. Tidak ditemukan migration `add_media_and_subratings_to_reviews_table`; `Review::$fillable`/casts juga hanya mencakup tiga kolom tersebut. Sementara `reviewStore()` mengirim `foto_path` dan `sub_ratings` (`PemilikController.php:410-416`). Akibatnya foto yang terunggah tidak tertaut ke review dan sub-rating tidak tersimpan; berkas foto yang sudah tersimpan dapat menjadi orphan. | **PERLU PERBAIKAN KECIL** |

### 1.2 Relasi dan mass assignment yang diminta

- **`User::pets()` — LULUS.** `app/Models/User.php:41-44` memakai foreign key `user_id`, sesuai migration sinkronisasi serta query katalog/detail dan `PemilikController`.
- **`Booking::payment()` — LULUS.** `app/Models/Booking.php:58-60` memakai `hasOne(Payment::class, 'booking_id')->latestOfMany()`. `with('payment')`/`load('payment')` yang dipakai controller dan view kini memiliki relasi bernama sesuai.
- **`Booking::payments()` — LULUS secara relasi.** Relasi has-many tersedia untuk histori, sesuai SRS yang mengizinkan beberapa percobaan pembayaran. Namun `PemilikController::paymentStore()` memakai `Payment::updateOrCreate(['booking_id' => ...])` (`:350-359`), sehingga unggah ulang menimpa record percobaan sebelumnya, bukan mempertahankan histori.
- **Relasi lainnya — LULUS secara struktur.** Relasi Pet–User/Booking, Caretaker–User/Photo/Booking/Review, Payment–Booking, dan Review–Booking sesuai foreign key pada migration yang tersedia.

### 1.3 Kecocokan `DatabaseSeeder`

Seeder sekarang memuat akun ADMIN, PEMILIK, PENGASUH; tiga caretaker di Kota Bandung (dua terverifikasi, satu menunggu); tiga pet; enam booking dalam beragam status; empat payment; dan satu review pada booking selesai. Atributnya cocok dengan nama kolom migration setelah migration sinkronisasi dan model yang diperbarui. Relasi seeder memakai ID model hasil pembuatan, bukan ID relasi yang di-hardcode.

Catatan:

- Path bukti bayar `payments/sample-*.jpg` di seeder tidak memiliki file pasangan di `storage/app/public` pada worktree. Data record dapat dibuat, tetapi preview bukti dummy akan mengarah ke file yang tidak tersedia.
- Seeder belum membuat foto galeri caretaker; pengujian galeri tidak memperoleh data contoh.
- Seeder belum dijalankan terhadap database, karena tidak aman mengubah database dalam audit read-only dan pengujian otomatis saat ini terhambat driver SQLite.

**Status seeder: PERLU PERBAIKAN KECIL** — struktur data/relasi tampak kompatibel secara statis; validasi eksekusi database belum tersedia dan file bukti contoh tidak ada.

---

## 2. Verifikasi perbaikan frontend–backend (Tahap 2 dan modul Pemilik)

### 2.1 Registrasi dan onboarding

- `AuthController::showRegister()` membaca dan menormalisasi `?role=`, menerima hanya `PEMILIK`/`PENGASUH`, lalu meneruskan `defaultRole`. View `auth/register.blade.php:112-114` menggunakan nilai itu sebagai role pilihan awal. **LULUS.**
- `AuthController::register()` membuat Caretaker untuk pendaftar `PENGASUH` dengan `kota = Kota Bandung` dan status `MENUNGGU`. Migration sinkronisasi menjadikan `ktp_path` nullable dan menyediakan default untuk jenis hewan/layanan, sehingga record awal tanpa dokumen dapat dibuat sebelum onboarding profil selesai. **LULUS untuk pembuatan record awal.**
- Pengasuh belum dapat tampil di katalog sebelum diverifikasi; ini sesuai aturan SRS. Validasi KTP/KTM dan verifikasi administratif tetap merupakan pekerjaan Tahap 3.

### 2.2 Katalog publik, pencarian, dan ulasan

| Pemeriksaan | Bukti dan hasil | Status |
|---|---|---|
| Bandung dan verifikasi | `HomeController.php` pada query beranda/katalog menyaring `status_verifikasi = TERVERIFIKASI`, akun aktif, dan `kota LIKE %Bandung%`. | **LULUS** |
| Filter fasilitas | `catalog()` membaca array `fasilitas`; migration sinkronisasi menambahkan kolom `caretakers.fasilitas`, jadi query tidak lagi merujuk kolom yang tidak tersedia pada skema baru. | **LULUS** |
| Filter tanggal `tgl_mulai` | `catalog()` menerapkan pengecekan jumlah booking yang tumpang tindih dan membandingkannya dengan `kapasitas_maks`. Ini mengatasi filter tanggal yang sebelumnya hanya ditampilkan. Pengecekan saat pengajuan pemilik juga sudah ada; validasi saat pengasuh menyetujui belum ada (lihat Tahap 3). | **LULUS pada filter katalog; LANJUT TAHAP 3 untuk approval** |
| Tautan “Lihat Profil” | Kartu katalog menuju `caretakers.show`, tetapi CTA kartu beranda di `resources/views/home.blade.php:402-406` masih menuju katalog berdasarkan kecamatan, bukan halaman detail caretaker yang diklik. | **PERLU PERBAIKAN KECIL** |
| Hitungan ulasan | Controller menghitung ulasan riil yang booking-nya `SELESAI`, tetapi katalog memakai `max($caretaker->bookings_count, 12)` (`caretakers/index.blade.php:479`) dan detail memakai `max($reviews->count(), 12)` (`caretakers/show.blade.php:23`). Home juga menampilkan angka statis “4.9/5 dari 1.400+ penitipan selesai” (`home.blade.php:562`). Angka yang tampil bukan hitungan ulasan selesai yang sebenarnya. | **PERLU PERBAIKAN KECIL** |
| Isi ulasan yang tampil | Query Home dan detail caretaker membatasi review pada booking `SELESAI`. Namun kedua view masih menampilkan testimoni statis saat daftar review kosong (`home.blade.php:587+`, `caretakers/show.blade.php:244+`). Beranda juga membaca `$review->booking->pet->spesies` (`home.blade.php:583`), padahal nama kolom/model saat ini `jenis`; label spesies dapat kosong. | **PERLU PERBAIKAN KECIL** |

### 2.3 Form dan controller Pemilik

- **Validasi booking — LULUS untuk aturan yang diminta.** `bookingStore()` memverifikasi kepemilikan pet oleh user, kesesuaian spesies dan layanan yang diterima, tanggal mulai tidak di masa lalu, tanggal selesai tidak sebelum tanggal mulai, bentrok jadwal pet, slot per hari caretaker, dan kalkulasi harga server. DAYCARE dihitung inklusif hari; MENGINAP dihitung per malam dengan durasi minimum satu.
- **Batas kapasitas pada approval — LANJUT TAHAP 3.** Kapasitas diperiksa ketika pemilik mengirim pengajuan (`PemilikController.php:237-254`), tetapi `PengasuhController::requestApprove()` hanya mengubah status menjadi `DISETUJUI`; ia tidak memeriksa ulang kapasitas/bentrok. Dua pengajuan yang bersamaan dapat lolos pengecekan awal lalu disetujui melebihi slot.
- **Payment status guard — LULUS untuk guard endpoint pemilik.** GET dan POST pembayaran membatasi booking pada `DISETUJUI`, `DITOLAK`, atau `MENUNGGU_VERIFIKASI`; status lain diarahkan/ditolak. Catatan yang masih perlu ditindaklanjuti: unggah ulang memperbarui satu record payment, bukan menyimpan percobaan baru sebagaimana SRS, dan validasi menerima PDF meskipun SRS FR-16 hanya menyebut JPG/PNG.
- **Review form — PERLU PERBAIKAN KECIL.** `reviews/create.blade.php:146` kini mengirim `sub_ratings[...]` dan `:191` mengirim `foto_kenangan[]`; validasi controller menerima keduanya serta membatasi jumlah foto. Rating agregat pengasuh dihitung ulang dari review booking `SELESAI`. Namun migration dan `$fillable` Review tidak memiliki `foto_path`/`sub_ratings`, sehingga upload dan sub-rating yang tervalidasi belum dipersistenkan.
- **CRUD pet — PERLU PERBAIKAN KECIL.** Kolom utama sudah diselaraskan. Batas panjang `status_vaksin` tetap tidak sama antara migration (100) dan validasi (150), sehingga input tertentu melewati validasi aplikasi tetapi melampaui schema.

### 2.4 Kompilasi Blade dan route

- Semua 27 file view yang ditemukan berakhiran `.blade.php`; kompilasi Laravel berhasil.
- Route aplikasi terdaftar dan semua pemanggilan literal `route(...)` pada Blade cocok dengan nama route terdaftar.
- Route portal `/pengasuh/...` berada sebelum route publik `/pengasuh/{caretaker}`; route profil publik dibatasi angka. Grup pemilik/pengasuh/admin masing-masing memakai `auth` dan middleware `role` yang sesuai.
- **Status: LULUS.** Validasi visual responsif lintas perangkat tidak dilakukan dalam pemeriksaan ini.

---

## 3. Pekerjaan backend tersisa (Tahap 3)

### 3.1 `PengasuhController`

1. Tambahkan pemeriksaan kapasitas dan bentrok jadwal, idealnya dengan transaksi/locking yang sesuai, tepat sebelum approval agar slot tidak terjual ganda. `requestApprove()` saat ini hanya memeriksa kepemilikan caretaker dan status awal.
2. Perketat transisi operasional: check-in hanya pada rentang tanggal yang sah dan setelah pembayaran lunas; check-out harus menuntut status `BERLANGSUNG` dan tanggal penitipan selesai. Saat ini checkout dapat melewati check-in dari status `LUNAS` serta tidak memeriksa tanggal.
3. Ganti penjumlahan tarif bruto pada dashboard/riwayat dengan perhitungan pendapatan yang menerapkan komisi platform 5–10% dan sumber data escrow/payout yang konsisten. Belum ada ledger, rekonsiliasi, atau payout.
4. Tetapkan dokumen identitas wajib/jenis dokumen KTP atau KTM, validasi kelengkapan profil/foto rumah, dan aturan kapan perubahan profil memicu verifikasi ulang.
5. Pindahkan KTP dari disk `public`, sediakan akses admin yang berotorisasi, hapus/arsipkan dokumen lama saat diganti, dan simpan audit keputusan verifikasi.
6. Foto rumah tersimpan pada `public`; ini dapat sesuai untuk galeri publik, tetapi harus dipisahkan jelas dari berkas identitas sensitif.

**Status modul Pengasuh: LANJUT TAHAP 3.**

### 3.2 `AdminController`

1. Batasi metrik, distribusi wilayah, dan rekap transaksi sesuai cakupan Bandung bila dashboard memang menyajikan metrik operasional wilayah tersebut; query saat ini mengagregasi seluruh caretaker/booking/user.
2. Saat menyetujui caretaker, isi `verified_by` dan `verified_at`; saat menolak, persistensikan `alasan_tolak`. Saat ini alasan hanya ada pada pesan flash, dan schema belum memiliki kolom `alasan_tolak`.
3. Saat menerima/menolak payment, validasi status payment/booking sebelum transisi serta isi `verified_by`/`verified_at`. Endpoint sekarang mengubah status tanpa guard lifecycle/audit yang memadai.
4. Tambahkan guard transisi untuk intervensi transaksi admin dan audit trail permanen untuk perubahan status/alasan. Endpoint status saat ini dapat mengubah booking ke status yang dipilih tanpa memvalidasi status asal.
5. Lengkapi pengelolaan Featured Caretaker dan penangguhan akun sebagaimana FR-29 dan FR-31 SRS, jika belum disediakan di modul lain.
6. Lengkapi laporan transaksi, komisi, sengketa, dan pengembalian dana berdasarkan transaksi yang benar-benar tercatat, bukan hanya agregasi tarif booking.

**Status modul Admin: LANJUT TAHAP 3.**

### 3.3 Keamanan penyimpanan dokumen

KTP/KTM caretaker disimpan ke `caretakers/ktp` pada disk `public` (`PengasuhController.php:248`), lalu tautan admin dibangun langsung dengan `asset('storage/...')` (`resources/views/admin/caretakers/index.blade.php:78-79`). Bukti pembayaran juga disimpan pada disk `public` (`PemilikController.php:344`) dan dipaparkan lewat URL storage. `public/storage` memang terhubung ke `storage/app/public`; karena itu, tautan berkas sensitif dapat diakses publik bila path diketahui.

**Pekerjaan wajib:** pindahkan KTP/KTM dan bukti pembayaran ke disk privat; buat endpoint unduh/preview dengan otorisasi pemilik dokumen atau Admin dan pemeriksaan relasi booking; gunakan nama file acak; tetapkan retensi serta hapus file lama dengan aman ketika diganti/dihapus; hindari URL publik langsung dan pastikan log/audit akses sesuai kebutuhan.

**Status keamanan berkas: LANJUT TAHAP 3.**

### 3.4 Sisa sinkronisasi dan kesiapan rilis

- Tambahkan migration dan dukungan model untuk `reviews.foto_path` serta `reviews.sub_ratings`, atau hapus penyimpanan/media tersebut dari alur sampai skema tersedia.
- Samakan batas `status_vaksin` pada validasi dan schema.
- Pertahankan bukti setiap percobaan pembayaran, bukan menimpa record lama.
- Sediakan file bukti/galeri yang benar untuk seeder, dan verifikasi seeder pada database kosong setelah driver database tersedia.
- Jalankan feature test pada MySQL/MariaDB atau environment dengan SQLite PDO tersedia; saat audit test terhalang `pdo_sqlite`.
- Jalankan build Vite untuk produksi dan verifikasi manifest aset; pemeriksaan ini menemukan `public/build/manifest.json` belum tersedia.

**Status kesiapan data/media dan pengujian: PERLU PERBAIKAN KECIL.**

---

## Status akhir tiap poin

| Poin verifikasi | Status akhir |
|---|---|
| Sinkronisasi migration/model untuk users, pets, caretakers, bookings, payments | **PERLU PERBAIKAN KECIL** |
| Relasi `Booking::payment()` dan `User::pets()` | **LULUS** |
| Migration/model penyimpanan media dan sub-rating Review | **PERLU PERBAIKAN KECIL** |
| Kompatibilitas struktural `DatabaseSeeder` | **PERLU PERBAIKAN KECIL** |
| Registrasi role Pengasuh dan pembuatan profil awal Bandung | **LULUS** |
| Filter Bandung/fasilitas/tanggal pada katalog | **LULUS** |
| Tautan profil dan akurasi jumlah/testimoni ulasan | **PERLU PERBAIKAN KECIL** |
| Validasi booking Pemilik dan kalkulasi DAYCARE/MENGINAP | **LULUS** |
| Validasi kapasitas pada approval Pengasuh | **LANJUT TAHAP 3** |
| Guard status unggah bukti pembayaran oleh Pemilik | **LULUS** |
| Persistensi foto/sub-rating dan riwayat percobaan pembayaran | **PERLU PERBAIKAN KECIL** |
| Kompilasi Blade, route, parameter, dan middleware role | **LULUS** |
| Check-in/out, pendapatan/escrow, serta upload identitas Pengasuh | **LANJUT TAHAP 3** |
| Filter metrik, audit trail, guard transaksi/intervensi Admin | **LANJUT TAHAP 3** |
| Penyimpanan privat dan unduh dokumen sensitif berotorisasi | **LANJUT TAHAP 3** |
| Eksekusi test database dan build produksi | **PERLU PERBAIKAN KECIL** |
