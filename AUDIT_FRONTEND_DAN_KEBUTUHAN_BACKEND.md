# Audit Frontend dan Kebutuhan Backend PetPals

## Cakupan dan hasil validasi

Audit ini membandingkan kondisi proyek pada worktree saat pemeriksaan dengan kebutuhan SRS PetPals yang diberikan. Worktree telah berisi perubahan lokal pada beberapa area yang diaudit; temuan berikut menggambarkan isi file saat ini dan tidak menganggap perubahan tersebut sebagai perubahan yang dibuat oleh audit ini.

- Ditemukan 27 file di `resources/views/`; semuanya berakhiran `.blade.php`. Seluruh 27 template berhasil dikompilasi di memori dengan Blade Compiler.
- Seluruh target `view(...)` yang ditemukan di controller memiliki file view yang sesuai.
- `php artisan route:list` berhasil menampilkan 43 route. Semua pemanggilan literal `route('...')` di Blade cocok dengan nama route terdaftar.
- Route statis portal pengasuh didefinisikan sebelum route publik `/pengasuh/{caretaker}`, dan route publik dibatasi ke angka. Tidak ditemukan bentrok urutan route; grup portal juga sudah memakai middleware `auth` dan `role`.
- `php artisan test`: 1 dari 2 test lulus. Feature test gagal karena konfigurasi test memakai SQLite in-memory tetapi PHP yang tersedia tidak memiliki `pdo_sqlite` (`could not find driver`); ini membatasi validasi runtime, bukan bukti bahwa route publik pasti gagal di lingkungan dengan driver yang sesuai.

Temuan yang ditandai **Kritis** dapat menggagalkan request atau menyimpan data dengan skema yang tersedia. Temuan **Gap SRS** menunjukkan perilaku yang belum lengkap meskipun antarmuka atau sebagian alurnya sudah tersedia.

---

## BAGIAN 1: DAFTAR TEMUAN MASALAH & KETIDAKTERHUBUNGAN FRONTEND

### 1. Ekstensi, sintaks Blade, dan pemanggilan view

Tidak ditemukan file view berekstensi `.php`/`.html` yang seharusnya Blade, tag Blade tidak tertutup, ataupun target view controller yang hilang.

| Pemeriksaan | Hasil |
|---|---|
| Ekstensi dan sintaks | Semua 27 file di `resources/views/` berakhiran `.blade.php`; seluruhnya terkompilasi tanpa error. |
| AuthController | `auth.login` dan `auth.register` tersedia di `resources/views/auth/`. |
| HomeController | `home`, `caretakers.index`, dan `caretakers.show` tersedia. |
| PemilikController | `pemilik.dashboard`, `pemilik.pets.index`, `pemilik.bookings.create`, `pemilik.bookings.show`, `pemilik.payments.create`, dan `pemilik.reviews.create` tersedia. |
| PengasuhController | `pengasuh.dashboard`, `pengasuh.requests.index`, `pengasuh.active.index`, `pengasuh.history.index`, dan `pengasuh.profile.edit` tersedia. |
| AdminController | `admin.dashboard`, `admin.caretakers.index`, `admin.payments.index`, dan `admin.transactions.index` tersedia. |

### 2. Rute dan navigasi

Tidak ditemukan nama route Blade yang tidak terdaftar atau parameter route dinamis yang jelas tidak sesuai. Route portal pemilik, pengasuh, dan admin juga dibatasi oleh role di `routes/web.php:42`, `routes/web.php:68`, dan `routes/web.php:92`; middleware role terdaftar di `bootstrap/app.php:10-15` dan memeriksa role di `app/Http/Middleware/RoleMiddleware.php:28`.

| Prioritas | File dan baris | Temuan dan penyebab |
|---|---|---|
| Sedang | `resources/views/home.blade.php:402` | Tombol berlabel **Lihat Profil** mengarah ke `caretakers.index` dengan filter kecamatan, bukan `caretakers.show`. Pengunjung kembali ke katalog dan tidak membuka profil host yang diklik. |
| Sedang | `app/Http/Controllers/AuthController.php:60-62`; `resources/views/auth/register.blade.php:112-113` | Link “Jadi Pengasuh” mengirim query `role=PENGASUH`, tetapi `showRegister()` tidak meneruskan query ke view dan nilai awal form selalu `old('role', 'PEMILIK')`. Calon pengasuh yang masuk melalui link tersebut melihat Pemilik terpilih secara default. |
| Rendah | `resources/views/auth/login.blade.php:94-95`; `app/Http/Controllers/AuthController.php:19-33` | Toggle peran login menyimpan `selected_role`, tetapi `login()` hanya mengautentikasi email/password dan tidak membandingkan pilihan peran dengan role akun. Pengalihan setelah login memang mengikuti role akun sebenarnya; teks “pilih peran” di UI tidak memengaruhi autentikasi. |
| Gap SRS | `routes/web.php:31-38` | Redirect dashboard memilih `pemilik.dashboard` untuk semua role selain ADMIN/PENGASUH. Ini aman dengan enum role saat ini, tetapi fallback tidak menolak role tidak dikenal secara eksplisit apabila nilai role di masa depan tidak lagi dibatasi enum. |

### 3. Kecocokan form dan validasi controller

Secara umum form POST/PATCH/PUT/DELETE yang diperiksa menyertakan `@csrf`, spoof method cocok dengan route, dan form unggah utama menggunakan `multipart/form-data`. Masalah berikut tetap ada:

| Prioritas | File dan baris | Temuan dan penyebab |
|---|---|---|
| Kritis | `resources/views/pemilik/reviews/create.blade.php:190` | Input foto kenangan tidak memiliki atribut `name`. Walaupun form memakai `enctype`, browser tidak mengirim file tersebut sebagai input bernama; controller `reviewStore()` hanya memvalidasi `rating` dan `ulasan` di `app/Http/Controllers/PemilikController.php:310-314`, sehingga fitur preview tidak menyimpan foto. |
| Sedang | `resources/views/pemilik/reviews/create.blade.php:145-153` | Bintang sub-rating hanya mengubah tampilan DOM; tidak ada input bernama untuk tiap kategori dan controller tidak menerima atau menyimpan nilai kategori tersebut. |
| Kritis | `resources/views/pemilik/pets/index.blade.php:295-338`; `app/Http/Controllers/PemilikController.php:59-87`; migration pets | Nama input pet sesuai dengan validasi controller, tetapi banyak kolom yang disimpan controller tidak tersedia pada tabel `pets` (rincian di Bagian 2). Akibatnya operasi tambah/edit tetap gagal pada database saat ini meskipun validasi lolos. |
| Kritis | `resources/views/pengasuh/profile/edit.blade.php:119-135`; `app/Http/Controllers/PengasuhController.php:224-255` | Form dan validasi memakai `kapasitas_maks` serta `deskripsi`; keduanya tidak tersedia/diizinkan pada schema dan model `Caretaker`. Nilai kapasitas/deskripsi tidak dapat tersimpan. |
| Sedang | `resources/views/pengasuh/profile/edit.blade.php:203`; `app/Http/Controllers/PengasuhController.php:224-250` | Upload identitas opsional menurut validasi controller, padahal UI menyebut KTP/KTM untuk verifikasi dan kolom `caretakers.ktp_path` pada migration wajib diisi. Jenis KTM juga belum dibedakan/ditandai sebagai metadata, meskipun file PDF/gambar diterima. |
| Sedang | `app/Http/Controllers/PemilikController.php:265-288` | `paymentStore()` hanya memeriksa pemilik dan validasi file; ia tidak membatasi status booking pada kondisi yang boleh dibayar. GET pembayaran membatasi status di `paymentCreate()`, tetapi endpoint POST dapat dipanggil langsung untuk booking batal/selesai/lunas. |
| Sedang | `resources/views/caretakers/show.blade.php:279-337`; `app/Http/Controllers/PemilikController.php:177-201` | Form ringkas profil mengirim `layanan`, tanggal, dan pet; halaman booking utama memakai `jenis_layanan`. Alias `layanan` hanya dipakai untuk nilai awal halaman, lalu tarif server tetap dihitung dengan satu tarif harian untuk DAYCARE maupun MENGINAP. Belum ada aturan tarif/slot berbasis jenis layanan. |

### 4. Filter, ulasan, dan akurasi data UI

| Prioritas | File dan baris | Temuan dan penyebab |
|---|---|---|
| Kritis | `resources/views/caretakers/index.blade.php:358`; `app/Http/Controllers/HomeController.php:103-104`; `database/migrations/2026_12_29_170054_create_caretakers_table.php:14-28` | Filter fasilitas membentuk query terhadap kolom `fasilitas` dan `deskripsi`, sedangkan migration hanya menyediakan `bio` dan tidak menyediakan kedua kolom tersebut. Memilih fasilitas dapat menghasilkan SQL “unknown column”. |
| Sedang | `resources/views/home.blade.php:179`; `app/Http/Controllers/HomeController.php:49-134` | Form pencarian mengirim `tgl_mulai`, tetapi `catalog()` tidak membaca atau menerapkan tanggal itu. Halaman katalog juga menampilkan informasi tanggal sebagai filter aktif tanpa melakukan pemeriksaan konflik/ketersediaan. |
| Sedang | `app/Http/Controllers/HomeController.php:14-18` dan `app/Http/Controllers/HomeController.php:53-56` | Query publik menyaring status verifikasi dan status akun, tetapi tidak membatasi `kota` ke Bandung. Label “di Bandung” tidak dijamin oleh query jika terdapat data caretaker dari kota lain. |
| Tinggi | `resources/views/caretakers/index.blade.php:479`; `resources/views/caretakers/show.blade.php:23,59,219` | Angka ulasan dipalsukan dengan nilai minimum 12; katalog bahkan memakai jumlah booking (`bookings_count`) sebagai jumlah ulasan. UI menyebutnya ulasan terverifikasi meskipun jumlah record ulasan sebenarnya bisa lebih kecil atau nol. |
| Tinggi | `resources/views/home.blade.php:567-620`; `app/Http/Controllers/HomeController.php:31-35` | Jika tidak ada review di database, halaman home menampilkan testimoni statis. Query review yang ada juga tidak membatasi booking ke status `SELESAI`; label “ulasan terverifikasi” karena itu tidak selalu sesuai data. |
| Sedang | `resources/views/caretakers/show.blade.php:239-247` | Halaman detail menampilkan review untuk booking caretaker tersebut tanpa filter status selesai. Review seharusnya hanya dianggap terverifikasi jika booking terkait benar-benar selesai. |

### 5. Aset dan interaktivitas UI

| Prioritas | File dan baris | Temuan dan penyebab |
|---|---|---|
| Sedang | `resources/views/pemilik/payments/create.blade.php:126-145` | QR yang ditampilkan merupakan SVG ilustratif statis, bukan QR pembayaran yang dihasilkan/diikat ke transaksi. NMID dan instruksi pembayaran juga hard-coded. Pengguna dapat menganggap kode dapat dipindai sebagai QRIS PetPals walaupun aplikasi tidak menghasilkan kode transaksi valid. |
| Rendah | `resources/views/caretakers/show.blade.php:68-72`; `resources/views/pemilik/payments/create.blade.php:156-160` | Tombol salin menampilkan pesan sukses tanpa menunggu hasil `navigator.clipboard.writeText()` atau menangani kegagalan izin/API. Jika clipboard tidak tersedia atau ditolak, UI tetap menyatakan berhasil. |
| Tinggi | `app/Http/Controllers/PengasuhController.php:248`; `resources/views/admin/caretakers/index.blade.php:77`; `app/Http/Controllers/PemilikController.php:274`; `resources/views/admin/payments/index.blade.php:36` | Dokumen identitas KTP/KTM dan bukti pembayaran disimpan pada disk `public` serta dibentuk menjadi URL `asset('storage/...')`. File tersebut dapat diakses melalui URL publik, bertentangan dengan klaim UI bahwa dokumen bersifat rahasia. |
| Deploy | `resources/views/layouts/app.blade.php:11` (juga layout admin, guest, pemilik, pengasuh) dan `public/build/manifest.json` (tidak ada) | Worktree memiliki `public/hot` dan server Vite lokal merespons pada port 5173, sehingga kondisi pengembangan dapat memuat aset. Manifest build belum tersedia; deployment tanpa server Vite perlu menjalankan build aset agar `@vite` tidak gagal. |

Layout memakai kelas breakpoint Tailwind dan drawer/modal memiliki handler JavaScript; tidak ditemukan error sintaks Blade pada kompilasi. Audit statis ini tidak mencakup pengujian visual browser lintas ukuran layar.

---

## BAGIAN 2: KETIDAKSELARASAN DATABASE & MODEL SAAT INI

### 1. Skema dibandingkan dengan model dan query

| Tabel | Temuan schema/model/controller | Dampak |
|---|---|---|
| `users` | Kolom utama `nama`, `email`, `password`, `no_hp`, `role`, `status_akun` pada `database/migrations/0001_01_01_000000_create_users_table.php:12-20` sejalan dengan `User::$fillable` di `app/Models/User.php:15-22`. Namun, `User::pets()` memakai FK `owner_id` (`app/Models/User.php:41-44`), sedangkan migration lokal terbaru mengganti FK pet menjadi `user_id` (`database/migrations/2026_12_29_192046_rename_owner_id_to_user_id_on_pets_table.php:11-12`). | Panggilan `$user->pets()` di `HomeController::show()` dapat men-query kolom FK yang sudah tidak ada. |
| `caretakers` | Migration menyediakan `bio`, `alamat`, `kota`, `kecamatan`, `tarif_harian`, `hewan_diterima`, `jenis_layanan`, `ktp_path`, status dan audit verifikasi (`database/migrations/2026_12_29_170054_create_caretakers_table.php:13-28`). Model mengisi `bio` tetapi tidak `deskripsi` atau `kapasitas_maks` (`app/Models/Caretaker.php:14-32`). Controller dan view membaca/menulis `deskripsi`, `kapasitas_maks`, dan filter `fasilitas` (`app/Http/Controllers/PengasuhController.php:19-30,224-255`; `app/Http/Controllers/HomeController.php:103-104`), yang tidak ada pada schema/fillable. | Edit profil tidak menyimpan sebagian data; filter fasilitas gagal SQL. Ketika profil host belum ada, `currentCaretaker()` tidak mengisi kolom wajib `hewan_diterima`, `jenis_layanan`, dan `ktp_path`, sehingga `firstOrCreate()` tidak dapat membuat profil baru. |
| `pets` | Migration membuat `owner_id`, `spesies`, `usia` integer, `berat_kg`, `riwayat_vaksin`, `pola_makan`, dan `karakter_khusus` (`database/migrations/2026_12_29_170056_create_pets_table.php:13-22`), kemudian FK diubah menjadi `user_id`. Model/controller memakai `jenis`, `umur` string, `berat_badan`, `status_vaksin`, `catatan_khusus`, dan `foto_path` (`app/Models/Pet.php:14-25`; `app/Http/Controllers/PemilikController.php:59-87`). | Operasi tambah/edit pet mengirim nama kolom yang tidak ada dan tidak mengisi kolom wajib schema lama (`spesies`, `usia`, `berat_kg`), sehingga insert/update tidak sesuai database. |
| `bookings` | Migration awal memakai `kode_reservasi`, `tarif_harian`, `instruksi_khusus`, kolom kontak darurat wajib, dan `status` (`database/migrations/2026_12_29_170057_create_bookings_table.php:13-38`); migration status kemudian mengganti `status` menjadi `status_reservasi` (`database/migrations/2026_12_29_191552_update_status_reservasi_column_on_bookings_table.php:11-14`). Model masih mengisi `kode_reservasi`, `tarif_harian`, `status` dan nama lama lain (`app/Models/Booking.php:15-32`), sedangkan controller membuat `kode_booking`, `tarif_per_hari`, `catatan_khusus`, `status_reservasi` dan tidak mengisi kontak darurat nama/nomor (`app/Http/Controllers/PemilikController.php:211-225`). | `Booking::create()` akan mengabaikan atribut yang tidak ada pada `$fillable` dan/atau mendapat error kolom wajib/kolom tidak dikenal. Alur pengajuan reservasi tidak dapat diandalkan sebelum schema, fillable, dan payload diselaraskan. |
| `bookings` — relasi pembayaran | Model menyediakan `payments()` dan `latestPayment()`, tetapi tidak ada relasi bernama `payment` (`app/Models/Booking.php:62-70`). Controller memanggil `with('payment')`/`load(..., 'payment')` dan view memakai `$booking->payment` (`app/Http/Controllers/PemilikController.php:25,234,256`; `app/Http/Controllers/PengasuhController.php:38`; `app/Http/Controllers/AdminController.php:28,179`). | Eloquent melempar `RelationNotFoundException` saat dashboard/detail yang memuat pembayaran dieksekusi. |
| `payments` | Migration awal memakai `metode`, `jumlah`, `bukti_path`, `status`, dan `catatan` (`database/migrations/2026_12_29_170058_create_payments_table.php:13-21`). Migration penyesuaian mengubah sebagian kolom ke `metode_pembayaran`, `nominal`, `bukti_bayar_path`, `status_verifikasi`, dan `catatan_admin` (`database/migrations/2026_12_29_192907_align_columns_on_payments_table.php:13-46`); model/controller saat ini umumnya sudah menggunakan nama baru. | Penamaan terkini relatif konsisten setelah migration penyesuaian. Namun status lama `LUNAS` dari enum awal tidak dinormalisasi oleh migration (hanya PENDING/VERIFIED/APPROVED/PAID/REJECTED yang dipetakan pada baris 51-53), sehingga data lama dapat tidak cocok dengan filter `TERVERIFIKASI`. Tabel juga tidak membuat `booking_id` unik, sementara aplikasi menganggap satu pembayaran per booking melalui `updateOrCreate()`. |
| `reviews` | Migration memberi unique index pada `booking_id` dan kolom `rating`/`ulasan` (`database/migrations/2026_12_29_170059_create_reviews_table.php:13-16`); fillable dan relasi `Review::booking()` sesuai. | Penyimpanan inti review sesuai, tetapi publikasi query tidak memverifikasi status booking selesai seperti dijelaskan di Bagian 1. |

### 2. Mass assignment, cast, dan relasi

- **Mass assignment Booking:** `$fillable` di `app/Models/Booking.php:15-32` tidak sejalan dengan atribut `Booking::create()` di `app/Http/Controllers/PemilikController.php:211-225`. Beberapa atribut kode, tarif, status, dan catatan akan dibuang oleh mass assignment jika tidak diizinkan; kolom wajib tetap tidak terisi.
- **Mass assignment Pet:** `$fillable` di `app/Models/Pet.php:14-25` mengikuti controller baru, bukan skema pet pada migration. Masalah utamanya adalah kolom database yang tidak ada, bukan kurangnya `$fillable`.
- **Mass assignment Caretaker:** `deskripsi` dan `kapasitas_maks` tidak ada di schema maupun `$fillable`; `bio` yang tersedia di schema/model tidak digunakan sebagai pengganti oleh form profil. `ktp_path`, `hewan_diterima`, dan `jenis_layanan` wajib pada migration tetapi tidak dibuat saat profil otomatis diinisialisasi.
- **Relasi User–Pet:** FK `User::pets()` masih `owner_id`, padahal migration lokal terakhir menggunakan `user_id`.
- **Relasi Booking–Payment:** hanya `payments()` dan `latestPayment()` disediakan, sementara pemanggil menggunakan `payment`.
- **Cast:** cast tanggal, durasi, dan uang pada Booking mengacu ke `tarif_harian` sesuai model lama (`app/Models/Booking.php:35-43`), sementara controller/view memakai `tarif_per_hari`. `Pet` tidak meng-cast berat karena tipe kolom pun belum terselaraskan. `Payment` belum mendefinisikan cast nominal, sehingga format nilai uang bergantung pada tipe PDO/database.

### 3. Migration dan seeder

- Migration perubahan `status_reservasi` dan `user_id` hanya merapikan dua nama kolom. Belum ada migration yang menyelaraskan seluruh kolom pet, booking, dan caretaker dengan payload/controller yang berjalan.
- Migration payment perlu memetakan status lama `LUNAS` menjadi nilai status verifikasi yang dipakai aplikasi; tanpa itu status pembayaran lama tidak masuk ke tab `TERVERIFIKASI`.
- `DatabaseSeeder` membuat akun ADMIN, PENGASUH, dan PEMILIK serta dua caretaker di Bandung (`database/seeders/DatabaseSeeder.php:15-87`), tetapi tidak membuat galeri foto, booking, payment, maupun review. Pembuatan Pet pada baris 87-98 masih mengirim `owner_id`/nama kolom legacy, sementara model memakai `user_id` dan migration terbaru mengganti FK ke `user_id`; karena itu seeder pet tidak cocok dengan kondisi skema saat ini.
- Seeder belum menyiapkan data dummy yang cukup untuk menguji alur pembayaran, escrow, booking selesai, dan ulasan terverifikasi secara end-to-end.

---

## BAGIAN 3: DAFTAR KEBUTUHAN BACKEND SESUAI SRS

### 1. Autentikasi, registrasi, dan kontrol akses (RBAC)

**Sudah ada:** login berbasis email/password, registrasi PEMILIK/PENGASUH, hashing password, rotasi session, redirect berdasarkan role, logout, dan middleware role. Role ADMIN tidak dapat didaftarkan lewat form publik, sesuai pemisahan operasional.

**Masih perlu:**

- Perbaiki pemilihan role awal dari query pada halaman registrasi.
- Buat alur onboarding profil pengasuh yang valid setelah registrasi; saat ini akun host baru belum punya profil dan pembuatan otomatis gagal karena kolom wajib caretaker tidak diisi.
- Tambahkan pengelolaan status akun/penangguhan oleh admin jika dibutuhkan SRS; middleware sudah memblokir `DITANGGUHKAN`, tetapi route operasional untuk mengubah status akun belum tampak.
- Uji akun tiap role, akses silang role, akun ditangguhkan, dan redirect login pada feature test.

### 2. Modul publik

- Pertahankan filter caretaker terverifikasi dan akun aktif, lalu batasi hasil ke kota Bandung secara eksplisit.
- Selaraskan schema fasilitas/deskripsi dengan kolom yang difilter dan ditampilkan; sekarang filter fasilitas dapat menyebabkan SQL error.
- Terapkan filter tanggal terhadap ketersediaan nyata, bukan hanya mengirim dan menampilkan `tgl_mulai`.
- Tampilkan jumlah review berdasarkan record review, bukan jumlah booking/minimum angka statis; tampilkan review hanya dari booking `SELESAI`.
- Ubah CTA “Lihat Profil” homepage agar menuju detail host yang sesuai.
- Pastikan galeri publik mengambil foto yang benar-benar diunggah dan menyediakan fallback tanpa klaim palsu tentang jumlah review/availability.

### 3. Modul Pemilik Hewan (`PEMILIK`)

- **CRUD pet:** buat schema dan model yang satu bahasa dengan form/controller, termasuk foto, jenis/spesies, umur, berat, vaksin, pola makan, catatan khusus, serta kepemilikan FK `user_id`. Sampai ini dilakukan, CRUD pet dan seeder belum dapat bekerja konsisten.
- **Pengajuan booking:** selaraskan tabel/model/controller terlebih dahulu, termasuk kode booking, tarif, kontak darurat, instruksi, status, dan nilai uang.
- Validasi bahwa pet milik pemesan, caretaker menerima spesies pet dan layanan yang dipilih, tanggal mulai/selesai valid, belum ada booking overlap, serta slot kapasitas caretaker belum penuh. Validasi server harus menjadi sumber kebenaran, bukan kalkulator JavaScript.
- Tetapkan aturan durasi dan tarif terpisah untuk DAYCARE/MENGINAP sesuai SRS; sekarang satu tarif dan rumus durasi dipakai untuk keduanya.
- **Pembayaran:** hanya terima submit pada status yang boleh dibayar/diunggah ulang; simpan status dan histori percobaan secara konsisten, hapus/arsipkan bukti lama saat re-upload, batasi akses file bukti, dan gunakan QRIS/nomor rekening yang benar-benar valid.
- **Pembatalan/refund:** tetapkan transisi dan kebijakan pengembalian dana untuk status setelah lunas/aktif. Pembatalan saat ini hanya tersedia bagi MENUNGGU_PERSETUJUAN/DISETUJUI.
- **Detail dan WhatsApp:** tautan WhatsApp langsung sudah ada setelah status lunas/berlangsung/selesai. Pastikan data nomor tervalidasi dan status pembayaran benar; bila SRS mewajibkan laporan foto/video, tambahkan penyimpanan atau bukti laporan, karena template WA saat ini hanya pesan statis.
- **Review:** pertahankan guard status selesai dan unique booking, tetapi jangan tampilkan review fiktif; sambungkan foto kenangan/sub-rating ke payload dan penyimpanan atau hilangkan kontrol yang belum didukung backend.

### 4. Modul Mitra Pengasuh (`PENGASUH`)

- Selaraskan kolom `bio/deskripsi`, fasilitas, kapasitas, jenis hewan/layanan, serta KTP/KTM. Pastikan profil baru dapat dibuat tanpa melanggar kolom wajib.
- Buat upload identitas wajib/terkontrol dan penyimpanan privat; simpan tipe dokumen dan status audit. Jangan paparkan dokumen lewat URL storage publik.
- Validasi sebelum admin menyetujui: dokumen tersedia, foto hunian tersedia, data/alamat lengkap, dan audit status tercatat.
- Simpan `verified_by`, `verified_at`, alasan penolakan, serta perubahan profil yang memerlukan verifikasi ulang.
- Tambahkan pemeriksaan kapasitas dan konflik jadwal pada saat persetujuan booking, bukan hanya tampilan “slot tersedia”.
- Check-in harus mengikuti tanggal mulai dan booking yang telah lunas; check-out seharusnya memerlukan status BERLANGSUNG dan mencatat waktu selesai. Saat ini checkout juga dapat dilakukan langsung dari LUNAS dan tidak menguji tanggal.
- Dasbor pendapatan/escrow saat ini merupakan penjumlahan dari tarif booking; belum ada ledger/pencairan dana nyata. Implementasikan pencatatan escrow dan proses rekonsiliasi/payout atau sesuaikan label “cair otomatis”.
- Template laporan WA tersedia, tetapi tidak merekam bahwa laporan dikirim atau media yang dilampirkan.

### 5. Modul Admin Operasional (`ADMIN`)

- Batasi metrik, sebaran, dan monitoring berdasarkan wilayah Bandung; query dasbor saat ini menghitung seluruh booking/caretaker tanpa filter kota.
- Verifikasi mitra harus memeriksa kelengkapan dokumen/foto dan mencatat `verified_by`, `verified_at`, serta alasan penolakan yang persisten. Saat ini approval hanya mengubah status; alasan reject hanya muncul di flash message.
- Validasi bukti pembayaran harus menjaga transisi yang sah dan merekam admin/waktu keputusan. Saat ini controller menerima approval/rejection tanpa guard status yang memadai dan tidak mengisi kolom audit payment.
- Tambahkan audit trail status booking, alasan intervensi, dan aturan transisi. Endpoint intervensi admin saat ini dapat mengubah langsung ke status yang dipilih tanpa memeriksa lifecycle sebelumnya.
- Lengkapi monitoring sengketa/refund dan payout escrow; tampilan metrik saja belum merepresentasikan transaksi/pencairan aktual.

### 6. Infrastruktur pendukung dan seeder

- `public/storage` saat ini sudah terhubung ke `storage/app/public`, dan disk `public` sudah dikonfigurasi di `config/filesystems.php`. Pertahankan pemeriksaan ini pada environment deployment.
- Pindahkan KTP/KTM dan bukti pembayaran ke disk privat dengan endpoint download yang diotorisasi; tambah kebijakan retensi dan hapus file lama ketika dokumen/bukti diganti atau record dihapus.
- Tambahkan migration penyelarasan skema secara utuh dan pastikan `migrate:fresh --seed` bekerja pada database kosong sebelum menguji alur.
- Perbarui `DatabaseSeeder` setelah schema/model stabil: akun uji per role, beberapa pet, profil host Bandung beserta foto, booking pada beberapa status, pembayaran pending/ditolak/terverifikasi, serta review hanya untuk booking selesai. Jangan mengandalkan file identitas publik atau path file dummy yang tidak tersedia.
- Tambahkan feature test alur register → profil caretaker → pencarian → booking → persetujuan → pembayaran → verifikasi → check-in/out → review. Jalankan test pada environment dengan driver SQLite yang tersedia atau database test yang dikonfigurasi.
- Build frontend untuk deployment produksi; saat audit, `public/hot` aktif dan server Vite lokal merespons, tetapi `public/build/manifest.json` belum ada.

---

## Urutan Prioritas Pengerjaan (Step-by-Step)

1. **Kritis — Tetapkan kontrak data.** Putuskan nama kolom resmi untuk pets, caretakers, bookings, payments, dan status; buat migration penyelarasan dan samakan `$fillable`, `$casts`, serta semua relasi.
2. **Kritis — Pulihkan jalur inti yang gagal.** Perbaiki relasi `Booking::payment`, FK `User::pets()`, pembuatan profil caretaker, CRUD pet, dan `Booking::create()`; pastikan `migrate:fresh --seed` berhasil.
3. **Kritis — Tegakkan integritas booking.** Tambahkan validasi pemilik/pet, spesies/layanan yang diterima, tanggal, konflik jadwal, kapasitas, tarif, serta state transition booking di server.
4. **Tinggi — Amankan pembayaran dan berkas.** Batasi status upload/re-upload, perbaiki QRIS/rekening, gunakan storage privat untuk dokumen sensitif, catat verifikator/waktu, serta kelola penghapusan file lama dan refund.
5. **Tinggi — Lengkapi onboarding dan audit caretaker.** Wajibkan profil/dokumen/foto, persist alasan penolakan, rekam siapa/kapan verifikasi, dan reset status verifikasi jika perubahan profil kritis dilakukan.
6. **Tinggi — Selesaikan operasi dan escrow.** Tegakkan check-in/check-out berbasis status/tanggal, buat ledger escrow dan payout, serta pastikan metrik admin benar-benar dibatasi ke Bandung.
7. **Sedang — Verifikasi review dan katalog.** Batasi review pada booking selesai, gunakan jumlah data aktual, terapkan filter tanggal/fasilitas/lokasi, dan hilangkan testimoni atau jumlah placeholder.
8. **Sedang — Hubungkan UI dengan backend.** Perbaiki tautan profil, role awal registrasi, input foto review, pesan clipboard, informasi slot, kalkulator layanan, dan indikator status pembayaran.
9. **Akhir — Lengkapi test dan deployment.** Tambahkan test end-to-end per role, jalankan test dengan PDO SQLite/database test yang tersedia, periksa storage link pada environment, lalu jalankan build Vite produksi.
