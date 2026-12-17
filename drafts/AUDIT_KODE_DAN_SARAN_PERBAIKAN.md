# Hasil Audit Kode, Kejanggalan Alur, dan Saran Perbaikan — ERPIDHO

Dokumen ini merangkum hasil audit menyeluruh terhadap implementasi kode aplikasi Laravel **ERPIDHO (Usaha Ridho Gipsum)**, uji coba *automated test suite*, pemeriksaan skema database/ERD, serta perbandingannya dengan spesifikasi pada [PRD Erphido.pdf](../PRD%20Erphido.pdf).

---

## Ringkasan Status Saat Ini

- **Kelengkapan Fitur:** Seluruh 6 kebutuhan fungsional (`FR-01` s.d. `FR-06`) pada PRD sudah diimplementasikan lengkap di controller, model, view Blade + Alpine.js, aset Vite (`public/build/manifest.json`), dan 5 template PDF (`barryvdh/laravel-dompdf`).
- **Status Pengujian (`php artisan test --compact`):** Dari **31 test** yang ada, **2 passed** dan **29 errors** dengan pesan:
  `could not find driver (Connection: sqlite, Database: :memory:)`
  Hal ini terjadi karena `.env` (`DB_CONNECTION=sqlite`) dan `phpunit.xml` menggunakan SQLite, sementara ekstensi `pdo_sqlite` belum aktif pada `PHP 8.5.8` (`C:\laragon\bin\php\php-8.5.8\php.ini`).

---

## 1. Masalah Environment & Bug Teknis di Kode

### 1.1 Driver `pdo_sqlite` Belum Aktif di PHP Aktif
- **Lokasi:** `.env`, `phpunit.xml`, `C:\laragon\bin\php\php-8.5.8\php.ini`
- **Masalah:** Saat menjalankan `php artisan test`, 29 feature test gagal karena `pdo_sqlite` tidak terdaftar di `php -m` (yang aktif baru `pdo_mysql` dan `pdo_pgsql`). Hal ini bertolak belakang dengan klaim di PRD Bab III Bagian 3.5.4 bahwa sistem terverifikasi oleh 31 feature test PHPUnit.
- **Saran Perbaikan:**
  1. Buka `C:\laragon\bin\php\php-8.5.8\php.ini` dan aktifkan `extension=pdo_sqlite` serta `extension=sqlite3`.
  2. Jalankan ulang `php artisan test` dan pastikan seluruh 31 test lolos sebelum demo atau sidang.

### 1.2 Bug Fallback `tanggal_lunas` pada Pembuatan Pesanan Borongan
- **Lokasi:** `app/Http/Controllers/PesananBoronganController.php` (baris 75, 82, dan 131)
- **Masalah:**
  - `tanggal_mulai` divalidasi `after_or_equal:today` (boleh di masa depan).
  - `tanggal_lunas` divalidasi `before_or_equal:today` (maksimal hari ini).
  - Namun pada baris 131 tertulis:
    `'tanggal_lunas' => $isLunas ? ($validated['tanggal_lunas'] ?? $validated['tanggal_mulai']) : null`
  - Jika `status_pembayaran` bernilai `Lunas` tetapi `tanggal_lunas` kosong/tidak dikirim, nilai yang disimpan memakai `tanggal_mulai` yang bisa berada di masa depan—berbeda dengan `TransaksiPenjualanController.php` (baris 112) yang menggunakan `now()->toDateString()`.
- **Saran Perbaikan:** Samakan fallback menjadi `now()->toDateString()`:
  ```php
  'tanggal_lunas' => $isLunas ? ($validated['tanggal_lunas'] ?? now()->toDateString()) : null,
  ```

### 1.3 Teks Instruksi UI Tersimpan ke Kolom `catatan_bentrok`
- **Lokasi:** `app/Http/Controllers/JadwalPengirimanController.php` (baris 133 & 209), `resources/views/pengiriman/index.blade.php` (baris 43–45)
- **Masalah:** Saat terjadi bentrokan jadwal berdekatan (`<= 1 jam`), fungsi `checkScheduleConflict()` mengembalikan teks `warning` yang diakhiri kalimat instruksi form: *"...Centang konfirmasi di bawah jika tetap ingin menjadwalkan."* Teks tersebut langsung disimpan ke kolom database `catatan_bentrok` dan ikut tampil pada tabel daftar pengiriman.
- **Saran Perbaikan:** Pisahkan nilai `warning` (untuk ditampilkan di banner form) dan nilai `note` (untuk disimpan permanen di kolom `catatan_bentrok`), misalnya:
  ```php
  return [
      'blocked' => null,
      'warning' => 'Peringatan selisih waktu <= 1 jam dengan jadwal lain: ' . $ringkasan . '. Centang konfirmasi di bawah jika tetap ingin menjadwalkan.',
      'note' => 'Selisih waktu <= 1 jam dengan jadwal lain: ' . $ringkasan,
  ];
  ```

### 1.4 Query Rincian Pengadaan & Penggajian di `LaporanController` Tidak Ditampilkan
- **Lokasi:** `app/Http/Controllers/LaporanController.php` (baris 38–122), `resources/views/laporan/index.blade.php`, `resources/views/pdf/laporan-operasional.blade.php`
- **Masalah:**
  - `LaporanController::buildReportData()` sudah melakukan query lengkap `$pengadaans` (eager load `supplier`) dan `$penggajians` (eager load `karyawanTukang`, `pesananBorongan`).
  - Namun di tampilan Web dan PDF Laporan Operasional, **hanya 2 tabel yang dirender** (*Rekap Penjualan & Borongan Lunas* dan *Laporan Sisa Stok Material*). Rincian per transaksi pengadaan dan per slip gaji tidak pernah ditampilkan di tabel mana pun.
  - Selain itu, tidak ada validasi rentang tanggal jika pengguna mengisi `dari > sampai`.
- **Saran Perbaikan:**
  1. Tambahkan 2 tabel rincian (*Rekap Pengadaan Diterima* dan *Rekap Penggajian Tukang Dibayar*) di halaman web `laporan/index.blade.php` dan `pdf/laporan-operasional.blade.php`, atau hapus query detail jika memang hanya butuh agregatnya.
  2. Tambahkan validasi atau pesan peringatan apabila tanggal `dari` lebih besar dari `sampai`.

### 1.5 Validasi Stok Gabungan di UI Penjualan & Borongan
- **Lokasi:** `resources/views/penjualan/create.blade.php` (baris 76–87), `resources/views/borongan/create.blade.php` (baris 123–135), `app/Services/StokService.php`
- **Masalah:** Berbeda dengan `PengadaanController` yang melarang material ganda (`distinct`), form POS & Borongan mengizinkan material yang sama dipilih di beberapa baris. Atribut `:max` di input HTML hanya mengecek stok per baris (bukan total gabungan semua baris), lalu di server `StokService::deductMaterials()` menggabungkannya menjadi satu baris detail secara diam-diam (atau menolak bila gabungan melebihi stok).
- **Saran Perbaikan:** Tambahkan validasi `distinct` pada `items.*.material_id` seperti di `PengadaanController` **atau** hitung sisa stok efektif di Alpine.js dan tampilkan peringatan jika material yang sama sudah dipilih di baris lain.

### 1.6 Validasi Status Tukang `Aktif` & Tanggal di `PenggajianTukangController::store()`
- **Lokasi:** `app/Http/Controllers/PenggajianTukangController.php` (baris 60–100)
- **Masalah:**
  - Di UI `index()`, hanya tukang berstatus `Aktif` yang ditampilkan, tetapi di `store()` aturan validasinya hanya `exists:karyawan_tukangs,id` tanpa memeriksa `status_karyawan = Aktif`.
  - Tidak ada validasi yang memastikan `tanggal_dibayar >= tanggal_diproses` (keduanya hanya dicek `before_or_equal:today`).
- **Saran Perbaikan:**
  1. Gunakan `Rule::exists('karyawan_tukangs', 'id')->where('status_karyawan', StatusKaryawan::Aktif->value)`.
  2. Tambahkan validasi atau kejelasan aturan bisnis mengenai apakah `tanggal_dibayar` boleh lebih awal dari `tanggal_diproses`.

### 1.7 Tidak Ada Peringatan Margin Negatif (`harga_beli > harga_jual`)
- **Lokasi:** `app/Http/Controllers/MaterialController.php` (baris 106–117), `app/Http/Controllers/PengadaanController.php` (baris 139–141)
- **Masalah:** Ketika `harga_beli` pada material diperbarui otomatis saat penerimaan pengadaan (atau diinput manual di master material), sistem tidak mengecek atau memberi peringatan jika `harga_beli > harga_jual`.
- **Saran Perbaikan:** Tambahkan pesan `warning` di `PengadaanController::receive()` apabila harga beli terbaru melebihi `harga_jual` material terkait, agar Pemilik segera meninjau harga jualnya.

### 1.8 Kredensial Demo Hardcoded di Halaman Login
- **Lokasi:** `resources/views/auth/login.blade.php` (baris 62–66)
- **Masalah:** Informasi akun demo (`pemilik / password` dan `keluarga / password`) ditampilkan terbuka di halaman login tanpa pembatasan environment.
- **Saran Perbaikan:** Bungkus blok akun demo dengan `@if (app()->isLocal()) ... @endif` agar tidak tampil saat aplikasi dijalankan dengan `APP_ENV=production`.

### 1.9 `CodeGenerator::next()` Belum Menggunakan Locking
- **Lokasi:** `app/Support/CodeGenerator.php` (baris 14–27)
- **Masalah:** `CodeGenerator::next()` membaca baris terakhir dengan `orderByDesc('id')->value($column)` tanpa *pessimistic lock*. Pada request bersamaan, dua transaksi berpotensi menghasilkan nomor kode yang sama dan memicu error `unique constraint`.
- **Saran Perbaikan:** Gunakan penguncian baris atau mekanisme retry/sequence aman di dalam transaksi database.

---

## 2. Kejanggalan Alur & Celah Operasional

### 2.1 Tidak Ada Fitur Batal, Retur, atau Edit pada Modul Transaksi
- **Lokasi:** `routes/web.php` (baris 36–92)
- **Masalah:** Modul `penjualan`, `borongan`, `pengiriman`, `pengadaan`, dan `penggajian` tidak memiliki route `edit`, `update`, atau `destroy`. Jika terjadi salah input:
  - Salah input item/jumlah di POS atau Borongan menyebabkan stok terpotong permanen tanpa jalur pembatalan/retur.
  - Pesanan pengadaan berstatus `Dipesan` yang dibatalkan supplier tidak bisa dibatalkan atau diedit.
  - Salah input nominal `total_gaji` saat `Belum Dibayar` tidak bisa dikoreksi.
- **Saran Perbaikan:**
  - Tambahkan fitur **Batalkan** untuk Pengadaan berstatus `Dipesan` (aman karena belum mengubah stok).
  - Tambahkan fitur **Edit nominal/catatan** untuk Penggajian yang masih berstatus `Belum Dibayar`.
  - Pertimbangkan fitur **Retur / Batal khusus Pemilik** untuk POS/Borongan (selama proyek belum `Selesai` / belum ada slip gaji) dengan mengembalikan stok secara atomik di `StokService`.

### 2.2 Proyek `Menunggu` Dapat Langsung Loncat ke `Selesai` via Penggajian
- **Lokasi:** `app/Http/Controllers/PenggajianTukangController.php` (baris 27–30 & 92–94), `app/Http/Controllers/PesananBoronganController.php` (baris 181–185)
- **Masalah:** Dropdown proyek borongan di `/penggajian` menampilkan **semua** proyek (termasuk yang masih `Menunggu` dan yang sudah `Selesai`), dan `store()` otomatis mengubah proyek `Menunggu` langsung menjadi `Selesai`.
- **Saran Perbaikan:** Jika secara alur proyek wajib dikerjakan (`Berjalan`) sebelum digaji/diverifikasi selesai, batasi transisi status di `PesananBoronganController` menjadi ketat (`Menunggu -> Berjalan -> Selesai`) dan filter dropdown di `/penggajian` agar hanya menampilkan proyek `Berjalan` (atau `Selesai` yang belum lengkap slip gajinya).

### 2.3 Proyek `Selesai` Masih Muncul di Form Jadwal Pengiriman
- **Lokasi:** `app/Http/Controllers/JadwalPengirimanController.php` (baris 47–51)
- **Masalah:** `create()` hanya memfilter `whereDoesntHave('jadwalPengiriman')`, sehingga pesanan borongan yang sudah berstatus `Selesai` masih muncul di daftar pilihan untuk dijadwalkan pengirimannya.
- **Saran Perbaikan:** Tambahkan filter `->where('status_proyek', '!=', StatusProyek::Selesai)` pada query `$borongans` di `JadwalPengirimanController::create()`.

### 2.4 Satu Pesanan Terbatas Hanya 1 Jadwal Pengiriman
- **Lokasi:** `app/Models/TransaksiPenjualan.php`, `app/Models/PesananBorongan.php`, `app/Http/Controllers/JadwalPengirimanController.php`
- **Masalah:** Sistem mengunci relasi 1-ke-1 (`hasOne` + `whereDoesntHave`), sehingga proyek borongan besar tidak bisa dijadwalkan dalam pengiriman bertahap (misalnya pengiriman rangka terlebih dahulu, lalu papan gipsum menyusul).
- **Saran Perbaikan:** Pilih salah satu kebijakan yang konsisten antara kode dan dokumentasi:
  - Jika tetap 1 jadwal per pesanan: perbaiki gambar ERD agar ujung relasinya `0..1` (bukan `0..*`).
  - Jika ingin mendukung pengiriman bertahap: ubah relasi menjadi `hasMany` dan hapus pembatasan `whereDoesntHave('jadwalPengiriman')`.

### 2.5 Tombol `+ Buat Pengadaan Stok Kritis` Menyatukan Material Lintas Supplier
- **Lokasi:** `resources/views/pengadaan/create.blade.php` (baris 8–14)
- **Masalah:** Fitur ini otomatis mengisi seluruh material stok kritis ke satu PO, padahal tiap material berasal dari supplier yang berbeda (misalnya `SUP-001` untuk gipsum/kompon dan `SUP-002` untuk PVC/hollow).
- **Saran Perbaikan:** Beri keterangan bantuan pada UI bahwa pengguna dapat menghapus baris material milik supplier lain, atau kelompokkan/filter rekomendasi stok kritis berdasarkan supplier pengadaan terakhir.

---

## 3. Perbedaan Kode vs Laporan (`PRD Erphido.pdf`)

1. **Basis Data:** Abstrak PRD (hal. 2) masih menulis **MySQL**, sedangkan proyek menggunakan **SQLite** lokal dan dokumen Bab III (hal. 33–34) menulis **SQLite / Supabase PostgreSQL**.
2. **Klaim Pengujian:** PRD Bab III 3.5.4 (hal. 33) menyebut *"terverifikasi oleh 31 automated feature tests (PHPUnit)"*, padahal total 31 test tersebut terdiri dari 29 feature test + 2 example test, dan di environment PHP 8.5.8 saat ini 29 test gagal karena `pdo_sqlite` tidak aktif.
3. **Kardinalitas ERD (`Gambar 4`, hal. 24) vs Kode:**
   - Relasi ke `JADWAL_PENGIRIMEN` di ERD digambar `0..*` (*crow's foot*), padahal kode menerapkan `hasOne` (`0..1`).
   - Relasi `PELANGGANS -> TRANSAKSI_PENJUALANS` di ERD digambar wajib (`||`), padahal di kode `pelanggan_id` bersifat `nullable` (`0..1` untuk *Pelanggan Umum*).
   - Relasi ke tabel detail (`DETAIL_PENJUALANS`, `DETAIL_BORONGANS`, `DETAIL_PENGADAANS`) di ERD digambar `0..*`, padahal validasi aplikasi mewajibkan minimal 1 item (`1..*`).
4. **Nama Tabel `jadwal_pengirimen` vs `Jadwal_Pengiriman`:** Tabel migrasi/model (`jadwal_pengirimen`) mengikuti infleksi plural otomatis Laravel dari akhiran `-man`, sedangkan narasi Tabel 11 di PRD menulis `Jadwal_Pengiriman`.
5. **Konsistensi Penamaan Aplikasi & DFD:**
   - PRD konsisten memakai `ERPIDHO`, sementara kode mencampur `ERPIDHO` (UI) dan `erphido` (direktori, file, event JS `@erphido-confirm.window`).
   - DFD Level 1 (`Gambar 2`, hal. 19) belum menampilkan data store `D13 Supplier` meski sudah ada di ERD (`SUPPLIERS`) dan Tabel 3 Proses 5.0–6.0 (hal. 23).

---

## Urutan Prioritas Eksekusi yang Disarankan

1. **Prioritas 1 (Bereskan sebelum demo/finalisasi laporan):**
   - Aktifkan `pdo_sqlite` di `php.ini` dan verifikasi ke-31 test PHPUnit lulus.
   - Perbaiki bug fallback `tanggal_lunas` di `PesananBoronganController` dan kebersihan teks `catatan_bentrok` di `JadwalPengirimanController`.
   - Filter proyek `Selesai` dari `JadwalPengirimanController::create()` dan tambah validasi status tukang `Aktif` di `PenggajianTukangController::store()`.
2. **Prioritas 2 (Jika disepakati mengubah tampilan/fitur):**
   - Tampilkan tabel rincian Pengadaan & Penggajian di Laporan Operasional (Web & PDF).
   - Tambahkan fitur batal/edit untuk status awal (`Dipesan` / `Belum Dibayar`).
   - Sembunyikan akun demo login pada environment produksi.
3. **Prioritas 3 (Setelah kode final/freeze):**
   - Mutakhirkan **Gambar 4 (ERD)**, **Gambar 2 (DFD Level 1)**, screenshot UI yang berubah, serta rapikan seluruh typo/ketidakkonsistenan penomoran tabel di dokumen laporan.

