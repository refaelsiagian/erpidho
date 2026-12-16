# DRAFT REVISI LENGKAP BAB I – BAB V — ERPIDHO
**Sistem Informasi Enterprise Terintegrasi Berbasis Web Responsif ERPIDHO (Studi Kasus: Usaha Ridho Gipsum)**

> Dokumen ini merupakan naskah revisi lengkap **Abstrak dan Bab I–V** yang telah diselaraskan sepenuhnya dengan:
> 1. Implementasi kode aktual aplikasi Laravel **ERPIDHO** (termasuk peran **`Superadmin`** & **`Admin`**, fitur pembatalan status `Dibatalkan`, edit nominal gaji `Belum Dibayar`, validasi proyek `Selesai` sebelum penggajian, pelarangan material ganda `distinct`, dan 4 tabel rekap Laporan Operasional).
> 2. Perbaikan seluruh temuan audit dokumen ([PRD Erphido.pdf](../PRD%20Erphido.pdf)), penomoran tabel berurutan (`Tabel 1`–`Tabel 18`), pemetaan eksplisit Area Fungsional ↔ Kebutuhan Fungsional ↔ Modul Antarmuka, **Diagram Konteks (DFD Level 0)**, **DFD Level 1**, **DFD Level 2 lengkap untuk seluruh Proses 1.0–6.0**, serta **ER-Diagram** dalam format **Mermaid**.

---

## ABSTRAK

Perkembangan teknologi informasi mendorong pelaku usaha di sektor perdagangan material bangunan dan jasa konstruksi untuk meninggalkan pencatatan manual menuju sistem digital yang terintegrasi. **Usaha Ridho Gipsum**, yang bergerak di bidang penjualan material gipsum/PVC/rangka/aksesoris serta layanan jasa pemasangan borongan, menghadapi kendala operasional berupa pencatatan stok, transaksi penjualan, dan rekapitulasi gaji karyawan tukang yang masih dilakukan secara manual sehingga menyita waktu dan rawan kekeliruan. Selain itu, pengelolaan toko secara mandiri oleh pengelola kerap mengakibatkan penutupan toko fisik secara tidak terencana saat keluar mengantar barang ke lokasi proyek. Oleh karena itu, diperlukan sebuah sistem informasi *enterprise* berbasis *web responsive* yang dapat mengintegrasikan seluruh data proses bisnis operasional serta mudah diakses melalui *smartphone* maupun komputer.

Pada proyek ini dibangun **Sistem Informasi Enterprise Terintegrasi Berbasis Web Responsif ERPIDHO** dengan pendekatan *clean slate* yang mencakup pengelolaan autentikasi dan data master berbasis peran (`Superadmin` dan `Admin`), transaksi penjualan langsung (POS) dan pesanan paket borongan secara terpisah, pemantauan persediaan secara *real-time* beserta peringatan dini batas stok minimum, pengadaan bahan baku ke *supplier*, penjadwalan pengiriman barang dengan deteksi bentrok waktu dua tingkat, penggajian karyawan tukang untuk proyek berstatus `Selesai`, pembatalan transaksi/proyek/jadwal/pengadaan terkendali khusus `Superadmin`, hingga pelaporan operasional berbasis kas (*cash-basis*) beserta ekspor dokumen PDF. Pengembangan sistem ini menggunakan metodologi SDLC *Waterfall* dan diimplementasikan dengan bahasa pemrograman **PHP 8.5** (*framework* **Laravel 13**), antarmuka **HTML5**, **Tailwind CSS v4**, **Alpine.js**, dan **Vite**, pustaka **`barryvdh/laravel-dompdf`** untuk pencetakan PDF, serta skema basis data relasional portabel **SQLite** (pengembangan lokal) dan **Supabase PostgreSQL** (produksi), yang telah terverifikasi melalui **34 *automated tests* PHPUnit (218 *assertions*)**.

---

# BAB I
# PENDAHULUAN

## 1.1 Profil Mitra Enterprise
**Usaha Ridho Gipsum** merupakan entitas bisnis UMKM yang bergerak di bidang perdagangan material bangunan, khususnya produk gipsum (papan gipsum, rangka furing/hollow, lis profil, *cornice*, dan aksesori pendukung) serta plafon dan dinding PVC, sekaligus menyediakan layanan jasa borongan pemasangan instalasi di lokasi pelanggan.

Skala operasional usaha berpusat pada satu lokasi toko fisik dengan jangkauan pelayanan utama mencakup area satu kabupaten dan sesekali menangani proyek pemasangan hingga luar kota. Tata kelola usaha dijalankan oleh pemilik sebagai pengambil keputusan utama (**`Superadmin`**) dibantu oleh pengelola harian dari pihak keluarga (**`Admin`**), serta mendayagunakan karyawan tukang untuk mengeksekusi pengerjaan fisik instalasi gipsum dan PVC di lapangan.

## 1.2 Identifikasi Permasalahan Bisnis
Berdasarkan hasil investigasi dan observasi operasional pada Usaha Ridho Gipsum, ditemukan empat permasalahan bisnis utama (*pain points*):

1. **Dilema Penutupan Toko Fisik:** Toko dikelola secara mandiri oleh `Superadmin` dan `Admin` tanpa karyawan kasir tetap. Ketika pengantar barang harus keluar menuju lokasi proyek, toko fisik berisiko tutup sementara sehingga kehilangan potensi penjualan dari pembeli yang datang langsung.
2. **Pencatatan Administrasi dan Stok Masih Manual:** Seluruh alur pencatatan stok material, pemesanan ke *supplier*, dan pembuatan nota penjualan masih berbasis buku kertas/nota manual, sehingga pemantauan sisa stok tidak akurat dan menyulitkan deteksi barang hampir habis (*reorder point*).
3. **Pengolahan Gaji Karyawan Tukang Menyita Waktu & Rawan Kesalahan:** Rekapitulasi pengerjaan proyek dan kalkulasi upah tukang sebelumnya dihitung manual dari tumpukan nota fisik seusai pekerjaan selesai, yang menyita waktu dan rawan selisih perhitungan.
4. **Pencatatan Transaksi Belum Terpisah Secara Sistemis:** Belum ada pemisahan terstruktur antara pembelian material langsung (*direct purchase* / POS) dan pesanan paket borongan (material + jasa pemasangan + pengiriman), termasuk pelacakan piutang dan kendali pembatalan transaksi.

## 1.3 Asumsi, Kebutuhan, dan Limitasi
- **Kebutuhan Sistem:**
  - Membangun aplikasi berbasis *Responsive Web Application* bernama **ERPIDHO** yang ringan, berbiaya efisien (*low-cost*), serta dapat diakses melalui peramban *smartphone* maupun komputer/laptop.
  - Mengotomatiskan pencatatan stok *real-time* secara atomik, pemisahan jenis transaksi (POS vs. Borongan), penjadwalan pengiriman barang, pengelolaan penggajian tukang pada proyek `Selesai`, pengadaan stok kritis ke *supplier*, serta pelaporan operasional berbasis kas.
- **Asumsi Proyek:**
  - `Superadmin` dan `Admin` memiliki perangkat (*smartphone*/laptop) serta koneksi internet yang stabil untuk mengakses sistem saat di toko maupun di lapangan.
  - Data awal persediaan material, daftar harga, pelanggan, *supplier*, dan karyawan tukang tersedia untuk diinput ke sistem.
  - Karyawan tukang melaporkan penyelesaian pengerjaan proyek lapangan kepada `Superadmin` agar status proyek dapat diverifikasi `Selesai` sebelum diproses gajinya.
- **Limitasi Proyek (*Constraints*):**
  - Pengembangan sistem terbatas pada aplikasi *Web Responsive* dan tidak mencakup pembuatan aplikasi *mobile native* (Android APK / iOS App Store).
  - Sistem difokuskan pada enam cakupan fungsional utama (**Autentikasi & Data Master**, **Penjualan & Borongan**, **Penjadwalan Pengiriman**, **Penggajian Tukang**, **Pengadaan & Pemantauan Stok**, serta **Pelaporan Operasional**), dan tidak mencakup fitur absensi digital karyawan toko maupun *marketing automation*.

## 1.4 Tujuan Proyek
1. **Digitalisasi & Otomasi Operasional Toko:** Mengubah pencatatan manual stok, pengadaan bahan, transaksi penjualan, penjadwalan kirim, dan penggajian tukang menjadi sistem digital terintegrasi.
2. **Penertiban Alur Penggajian Tukang:** Memastikan penggajian tukang hanya diproses pada proyek borongan yang telah diverifikasi `Selesai`, mencegah slip ganda, menyediakan fitur edit nominal saat `Belum Dibayar`, dan menerbitkan Slip Gaji PDF.
3. **Pemisahan Pencatatan Jenis Pesanan & Kendali Internal:** Membedakan secara sistemis antara transaksi penjualan eceran (`TRX-`) dan pesanan paket borongan (`BRN-`), disertai pemisahan hak akses **`Superadmin`** dan **`Admin`**, kunci status satu arah, serta fitur pembatalan non-destruktif (`Dibatalkan`) khusus `Superadmin`.
4. **Aksesibilitas Mobile & Efisiensi Penjadwalan:** Memungkinkan pemantauan stok kritis, omzet, piutang, dan jadwal pengantaran secara *real-time* melalui *smartphone* maupun komputer kasir.

## 1.5 Measurable Outcomes / Business Criteria
1. **Akurasi Stok 100%:** Pemotongan stok saat transaksi, pemulihan stok saat pembatalan transaksi, dan penambahan stok saat penerimaan pengadaan tercatat secara atomik (`lockForUpdate()`) dan terhubung dengan peringatan dini *reorder point* (`stok_sisa <= batas_minimum`).
2. **Ketertiban Penggajian & Akurasi Kas:** Pengeluaran gaji hanya masuk laporan keuangan setelah berstatus `Dibayar` dengan `tanggal_dibayar >= tanggal_diproses`.
3. **Penyimpanan Transaksi Terstruktur & Auditabel:** Seluruh transaksi POS, borongan, jadwal pengiriman, dan pengadaan tersimpan terstruktur; pembatalan tidak menghapus jejak histori melainkan mengunci status menjadi `Dibatalkan`.
4. **Optimasi Penjadwalan Pengiriman:** Validasi bentrok dua tingkat mencegah jadwal bertabrakan di jam yang sama dan mendokumentasikan alasan toleransi selisih ≤ 1 jam pada `catatan_bentrok`.

## 1.6 Pendekatan Pembangunan Sistem
Pendekatan yang dipilih adalah **Pengembangan Sistem Kustom (*Clean Slate Approach*)** berbasis *Web Responsive Application* menggunakan metodologi **SDLC *Waterfall*** (analisis kebutuhan, perancangan data dan antarmuka, implementasi, pengujian otomatis & UAT, hingga *deployment*). Pendekatan kustom dipilih karena perangkat lunak ERP komersial siap pakai (seperti Odoo atau ERPNext) memiliki kompleksitas dan biaya lisensi yang terlalu tinggi dibandingkan kebutuhan spesifik UMKM Usaha Ridho Gipsum.

---

# BAB II
# ANALISIS KEBUTUHAN SISTEM

## 2.1 Requirement Gathering Technique
Dalam mengidentifikasi dan mengumpulkan kebutuhan sistem pada Usaha Ridho Gipsum, digunakan **dua** kombinasi teknik utama:

1. **Wawancara Terstruktur & Mendalam (*In-depth Interview*):**
   - **Responden:** Pemilik Usaha Ridho Gipsum (`Superadmin`) dan anggota keluarga pengelola operasional toko (`Admin`).
   - **Fokus:** Menggali profil bisnis, proses transaksi penjualan langsung dan borongan, kendala toko fisik yang tutup sementara saat pengantaran barang/tukang, mekanisme pembayaran upah tukang di lapangan, serta kebutuhan kendali pembatalan, pelunasan, dan laporan kas.
2. **Analisis Dokumen & Artefak (*Document Analysis*):**
   - **Fokus:** Memeriksa dokumen manual yang digunakan usaha, meliputi nota penjualan kertas, buku rekap stok material, catatan pesanan ke *supplier*, dan catatan upah tukang untuk ditransformasikan menjadi skema entitas basis data yang terstruktur.

## 2.2 Analisis Proses Bisnis dan Area Fungsional Enterprise
Sistem ERPIDHO mencakup **7 Area Fungsional** bisnis dan pendukung operasional berikut (melengkapi 5 area bisnis inti dengan area keuangan/pelaporan dan administrasi sistem sesuai standar ERP):

1. **Area Penjualan & Layanan Pelanggan (*Sales & CRM*):**
   - Mengelola data pelanggan (`PLG-XXXX`) beserta dua kategori transaksi secara terpisah: (a) **Penjualan Langsung (POS)** untuk pembelian material eceran (dengan opsi *Perlu Pengiriman* dan input `biaya_pengiriman` saat *checkout*, serta pilihan *Pelanggan Umum*, pelanggan terdaftar, atau tambah pelanggan baru), dan (b) **Pesanan Paket Borongan** (alokasi material unik beserta `biaya_jasa` pemasangan dan `biaya_pengiriman`).
   - Mencatat metode pembayaran (`Tunai`, `Transfer`, `QRIS`), status pelunasan (`Lunas`, `Belum Lunas`), dan `tanggal_lunas`. Hanya `Superadmin` yang berhak memverifikasi proyek `Selesai`, mengembalikan status `Lunas → Belum Lunas`, atau membatalkan transaksi/borongan (`Dibatalkan`, entri tetap tersimpan dan stok material dikembalikan).
2. **Area Persediaan & Gudang (*Inventory Management*):**
   - Memotong `stok_sisa` material secara otomatis dan atomik saat transaksi POS/Borongan dibuat, melarang pemilihan material ganda dalam satu transaksi (`distinct`), memulihkan stok saat pembatalan oleh `Superadmin`, serta memicu peringatan dini apabila `stok_sisa <= batas_minimum`.
3. **Area Pengadaan (*Procurement*):**
   - Mengelola data master **Supplier** (`SUP-XXX`), mencatat pesanan pengadaan bahan baku (`PGD-XXXXXX`) dengan tombol pintas pengisian otomatis material stok kritis, menambah stok dan memperbarui `harga_beli` saat dikonfirmasi `Diterima` (disertai peringatan jika `harga_beli > harga_jual`), serta mendukung pembatalan PO berstatus `Dipesan` oleh `Superadmin`.
4. **Area Penggajian Karyawan Tukang (*Human Resource / Payroll Management*):**
   - Mengelola data master **Karyawan Tukang** (`TKG-XXX`) beserta status keaktifan (`Aktif`/`Nonaktif`).
   - Menugaskan satu atau beberapa tukang aktif pada proyek borongan yang **sudah berstatus `Selesai`** dengan input nominal `total_gaji` manual, `catatan` opsional, `tanggal_diproses`, serta `tanggal_dibayar` (`>= tanggal_diproses` dan `<= hari ini`). Selama status masih `Belum Dibayar`, `Superadmin` dapat mengedit nominal/catatan gaji; setelah ditandai `Dibayar`, status terkunci permanen.
5. **Area Penjadwalan & Pengiriman (*Scheduling & Delivery*):**
   - Mengelola jadwal logistik (`JDW-XXXXXX`) untuk pesanan borongan berstatus `Menunggu`/`Berjalan` atau transaksi POS aktif beropsi `perlu_pengiriman = true` (maksimal 1 jadwal aktif per pesanan).
   - Mencegah bentrokan jadwal dengan validasi dua tingkat (blokir keras jika jam sama persis; peringatan konfirmasi jika selisih ≤ 1 jam yang dicatat ke `catatan_bentrok`), mengontrol status maju `Terjadwal → Dikirim → Selesai`, serta menyediakan pembatalan jadwal khusus `Superadmin`.
6. **Area Keuangan & Pelaporan Operasional (*Finance & Operational Reporting*):**
   - Merekapitulasi arus kas masuk (`tanggal_lunas`), pengeluaran pengadaan bahan (`tanggal_terima`), pengeluaran gaji tukang (`tanggal_dibayar`), posisi piutang pelanggan, kewajiban gaji tertunggak, serta posisi sisa stok material pada Dashboard dan Laporan Operasional (Web & PDF).
7. **Area Administrasi Sistem & Pengendalian Akses (*System Administration & Access Control*):**
   - Mengelola autentikasi pengguna (`USR-XXX`), pembatasan hak akses berbasis peran (**`Superadmin`** dan **`Admin`**), serta integritas data master sistem.

### Matriks Keterlacakan (*Traceability Matrix*): Area Fungsional, Kebutuhan Fungsional, & Pengelompokan Modul Bab IV
Untuk menjaga konsistensi antarbab pada dokumen ini, keterkaitan antara **Area Fungsional Bisnis (Bab II)**, **Kebutuhan Fungsional (Bab III)**, dan **Pengelompokan Modul ERP pada Perancangan Antarmuka (Bab IV)** dipetakan sebagai berikut:

| Area Fungsional (Bab II) | Kebutuhan Fungsional & Proses DFD (Bab III) | Pengelompokan Modul ERP (Bab IV) |
| :--- | :--- | :--- |
| Area Administrasi Sistem & Pengendalian Akses | `FR-01` Mengelola Autentikasi & Data Master (`Proses 1.0`) | Autentikasi, Data Master (`4.1`) & **Modul CRM** (`4.6`, untuk Pelanggan) |
| Area Penjualan & Layanan Pelanggan (*Sales & CRM*) | `FR-02` Mengelola Penjualan & Pesanan Borongan (`Proses 2.0`) | **Modul Sales / POS** (`4.9`) & **Modul CRM** (`4.6`) |
| Area Penjadwalan & Pengiriman (*Scheduling & Delivery*) | `FR-03` Mengelola Penjadwalan Pengiriman (`Proses 3.0`) | **Modul SCM** (`4.7`, bagian Jadwal Pengiriman) |
| Area Penggajian Karyawan Tukang (*HR / Payroll*) | `FR-04` Mengelola Penggajian Tukang (`Proses 4.0`) | **Modul HRM** (`4.8`) |
| Area Persediaan & Gudang + Area Pengadaan | `FR-05` Mengelola Pengadaan & Pemantauan Stok (`Proses 5.0`) | **Modul SCM** (`4.7`, bagian Material & Pengadaan) |
| Area Keuangan & Pelaporan Operasional (*Finance*) | `FR-06` Mengelola Pelaporan Operasional (`Proses 6.0`) | **Dashboard & Pelaporan Operasional** (`4.1` & `4.5`) |

## 2.3 Identifikasi Persona

### 2.3.1 Identifikasi Stakeholder / Partisipan Proyek

**Tabel 1. Partisipan Proyek**

| No | Jenis Partisipan | Fungsi Kritis / Tanggung Jawab |
| :---: | :--- | :--- |
| 1 | *Project Sponsor* | Pemilik Usaha Ridho Gipsum; memberikan otorisasi proyek, menyetujui cakupan (*scope*), dan menjadi pengambil keputusan bisnis utama. |
| 2 | *End-Users* (`Superadmin` & `Admin`) | **`Superadmin`** (Pemilik usaha) memiliki akses penuh termasuk data master sensitif (Material, Tukang, Supplier, Pengguna), verifikasi proyek `Selesai`, penggajian & edit nominal gaji tukang, koreksi status `Lunas → Belum Lunas`, pembatalan POS/Borongan/Pengiriman/Pengadaan, serta akses Laporan Operasional. **`Admin`** (Pengelola harian/keluarga) mengoperasikan kasir (POS), pesanan borongan, data pelanggan, penjadwalan pengiriman, pengadaan stok, dan melihat daftar material. |
| 3 | *Karyawan Tukang* | Tenaga kerja fisik instalasi gipsum/PVC di lapangan; melaporkan penyelesaian pekerjaan kepada `Superadmin` dan menerima Slip Gaji PDF. *(Tidak memiliki akun login sistem).* |
| 4 | *Customers* (Pelanggan) | Pembeli material langsung di toko maupun pemesan paket instalasi borongan; menerima Nota PDF. *(Tidak memiliki akun login sistem).* |
| 5 | *Project Manager* | Ketua Tim Pengembang; mengelola alur pengerjaan proyek, jadwal *milestone*, dan koordinasi dengan mitra. |
| 6 | *Project Team* | Anggota Tim Pengembang; melaksanakan analisis sistem, perancangan basis data, pengodean aplikasi web, dan pengujian. |

### 2.3.2 Identifikasi Event
- **External Event (Kejadian Eksternal):**
  1. Pelanggan melakukan pembelian material langsung di toko (*Direct Order*, dengan atau tanpa opsi antar).
  2. Pelanggan memesan paket borongan pemasangan gipsum/PVC.
  3. Pelanggan melunasi tagihan tertunggak (`Belum Lunas → Lunas`).
  4. *Supplier* mengirimkan bahan baku pesanan toko sehingga pengadaan dikonfirmasi diterima (`Dipesan → Diterima`).
  5. Karyawan tukang melaporkan penyelesaian pengerjaan proyek di lapangan agar `Superadmin` memverifikasi status proyek `Selesai` lalu memproses gajinya.
  6. Permintaan pembatalan pesanan, jadwal pengiriman, atau PO pengadaan yang dieksekusi oleh `Superadmin`.
- **Temporal Event (Kejadian Berdasarkan Waktu):**
  1. Pemantauan harian (*Dashboard*): Sistem menghitung **Pemasukan Lunas Hari Ini** (`tanggal_lunas = hari ini`), total piutang `Belum Lunas`, jumlah proyek aktif (`Menunggu`/`Berjalan`), stok kritis, jadwal mendatang, dan gaji `Belum Dibayar`.
  2. Setiap periode laporan (`dari`–`sampai` dengan `sampai >= dari`): Sistem merekapitulasi **Pemasukan Lunas** (`tanggal_lunas`), **Pengadaan Diterima** (`tanggal_terima`), **Pengeluaran Gaji Dibayar** (`tanggal_dibayar`), serta sisa stok material.
  3. Validasi kalender saat input: Jadwal pengiriman (`tanggal_kirim`, `jam_kirim`) dan `tanggal_mulai` borongan tidak boleh di masa lalu; tanggal historis (`tanggal_lunas`, `tanggal_diproses`, `tanggal_dibayar`, `tanggal_pesan`) dibatasi `<= hari ini`, serta `tanggal_dibayar >= tanggal_diproses`.
- **State Event (Kejadian Berdasarkan Kondisi Sistem):**
  1. **Stok Minimum:** Saat `stok_sisa <= batas_minimum`, sistem memunculkan peringatan dini (*Notif Stok Minimum*) pada *sidebar*, *Dashboard*, dan halaman Pengadaan.
  2. **Bentrok Jadwal Pengiriman:** Pada tanggal kirim yang sama terhadap jadwal aktif (selain `Selesai` dan `Dibatalkan`):
     - Tepat waktu (`jam_kirim` sama persis) → **Blokir mutlak** (*hard block*) disertai detail jadwal bentrok.
     - Selisih ≤ 1 jam → **Peringatan konfirmasi** di form dan perekaman ringkasan alasan pada `catatan_bentrok` (maks. 255 karakter).
  3. **Margin Negatif:** Saat konfirmasi penerimaan pengadaan memperbarui `harga_beli` menjadi lebih tinggi dari `harga_jual`, sistem menampilkan pesan peringatan agar `Superadmin` meninjau harga jual.

---

# BAB III
# PERANCANGAN DATA

## 3.1 Kebutuhan Fungsionalitas

**Tabel 2. Kebutuhan Fungsional**

| Kode | Nama Kebutuhan Fungsional | Deskripsi Fungsi Sistem | Pengguna Utama |
| :--- | :--- | :--- | :--- |
| **FR-01** | **Mengelola Autentikasi & Data Master** *(Proses 1.0)* | Autentikasi `username` dan kata sandi dengan pembatasan hak akses (`Superadmin` penuh; `Admin` melihat daftar Material dan mengelola Pelanggan). Mencakup CRUD data master *Material* (`BRG-XXXX`), *Pelanggan* (`PLG-XXXX`), *Karyawan Tukang* (`TKG-XXX`), *Supplier* (`SUP-XXX`), dan *Pengguna Sistem* (`USR-XXX`), serta proteksi penghapusan bila data berelasi dengan transaksi/pengadaan/penggajian. | `Superadmin` (Penuh) & `Admin` (Pelanggan & lihat Material) |
| **FR-02** | **Mengelola Penjualan & Pesanan Borongan** *(Proses 2.0)* | Mencatat transaksi pembelian langsung (`TRX-XXXXXX`, opsional *perlu pengiriman* + ongkir) dan pesanan paket borongan (`BRN-XXXXXX`, termasuk `biaya_jasa`, `biaya_pengiriman`, `metode_bayar`, `status_pembayaran`, `tanggal_lunas`), melarang material ganda (`distinct`), memotong stok atomik, mengontrol status maju proyek (`Menunggu → Berjalan → Selesai`), membatasi verifikasi `Selesai`, pengembalian `Lunas → Belum Lunas`, dan pembatalan (`Dibatalkan` + pulihkan stok) khusus `Superadmin`, serta menerbitkan Nota PDF. | `Superadmin` & `Admin` *(Verifikasi `Selesai`, batal `Lunas`, & batalkan order khusus `Superadmin`)* |
| **FR-03** | **Mengelola Penjadwalan Pengiriman** *(Proses 3.0)* | Mencatat jadwal kirim (`JDW-XXXXXX`) untuk pesanan borongan aktif (`Menunggu`/`Berjalan`) atau POS aktif beropsi antar tanpa mengubah total tagihan, memblokir bentrok waktu persis, memberi peringatan konfirmasi selisih ≤ 1 jam (`catatan_bentrok`), melarang jadwal masa lalu, mengontrol status maju (`Terjadwal → Dikirim → Selesai`), menyediakan pembatalan jadwal khusus `Superadmin` (`Dibatalkan`), serta mengizinkan penjadwalan ulang jika jadwal sebelumnya `Dibatalkan`. | `Superadmin` & `Admin` *(Batalkan jadwal khusus `Superadmin`)* |
| **FR-04** | **Mengelola Penggajian Tukang** *(Proses 4.0)* | Memproses penggajian (`GAJ-XXXXXX`) khusus pada proyek borongan berstatus `Selesai` dengan menugaskan tukang berstatus `Aktif`, `total_gaji` manual, `catatan` opsional, `tanggal_diproses`, dan `tanggal_dibayar` (`>= tanggal_diproses` dan `<= hari ini`); mencegah duplikasi tukang pada proyek yang sama; menyediakan edit nominal/catatan selama berstatus `Belum Dibayar`; mengunci status `Dibayar` satu arah; serta menerbitkan Slip Gaji PDF. | `Superadmin` |
| **FR-05** | **Mengelola Pengadaan & Pemantauan Stok** *(Proses 5.0)* | Memantau stok secara *real-time*, menampilkan peringatan dini stok minimum beserta tombol pengadaan otomatis item kritis, mencatat pesanan pengadaan (`PGD-XXXXXX`) ke master `Supplier` (`distinct` material), menambah stok & memperbarui `harga_beli` saat `Diterima` (plus peringatan bila `harga_beli > harga_jual`), menyediakan pembatalan PO `Dipesan` khusus `Superadmin` (`Dibatalkan`), serta ekspor PDF daftar pesanan bahan. | `Superadmin` & `Admin` *(Batalkan PO khusus `Superadmin`)* |
| **FR-06** | **Mengelola Pelaporan Operasional** *(Proses 6.0)* | Merekapitulasi data berbasis kas dan realisasi berdasarkan rentang `[dari, sampai]` (`sampai >= dari`): Pemasukan Lunas (`tanggal_lunas`), Pengadaan Diterima (`tanggal_terima`), Pengeluaran Gaji Dibayar (`tanggal_dibayar`), Piutang Belum Lunas, Gaji Belum Dibayar, serta 4 tabel rincian (Penjualan/Borongan Lunas, Pengadaan Diterima, Penggajian Dibayar, dan Sisa Stok Material) pada tampilan web dan ekspor PDF. | `Superadmin` |

---

## 3.2 Pemodelan Proses dan Aliran Data

### 3.2.1 Diagram Konteks (DFD Level 0)

```mermaid
flowchart LR
    Pengelola["Pengelola Toko (Superadmin dan Admin)"]
    Pelanggan["Pelanggan"]
    Tukang["Karyawan Tukang"]
    Supplier["Supplier"]
    Sistem(["0. Sistem Informasi Enterprise ERPIDHO (Usaha Ridho Gipsum)"])

    Pengelola -->|"Data_Login, Data_Master, Data_Penjualan, Data_Borongan, dtStatus_Pembatalan_Order, Input_Jadwal_Kirim, dtStatus_Jadwal, Data_Gaji, dtKoreksi_Bayar_Gaji, Data_Pengadaan, dtStatus_Pengadaan, Aksi_Pembatalan, Filter_Periode_Laporan"| Sistem
    Sistem -->|"Info_Login, Info_Data_Master, Info_Jadwal_Kirim, Rekap_Gaji_Tukang, Notif_Stok_Minimum, Peringatan_Margin_Negatif, Laporan_Operasional"| Pengelola

    Pelanggan -->|"Pesanan_Material, Pesanan_Borongan"| Sistem
    Sistem -->|"Nota_Penjualan, Nota_Borongan"| Pelanggan

    Tukang -->|"Konfirmasi_Selesai"| Sistem
    Sistem -->|"Slip_Gaji"| Tukang

    Supplier -->|"Nota_Pengadaan"| Sistem
    Sistem -->|"Daftar_Pesanan_Bahan"| Supplier
```

**Versi Diagram Teks (ASCII) untuk Validasi Cepat:**

```text
[PENGELOLA TOKO] -- Data_Login, Data_Master, Data_Penjualan, Data_Borongan --------+
(Superadmin      -- dtStatus_Pembatalan_Order, Input_Jadwal_Kirim, dtStatus_Jadwal +
 & Admin)        -- Data_Gaji, dtKoreksi_Bayar_Gaji, Data_Pengadaan                +
                 -- dtStatus_Pengadaan, Aksi_Pembatalan, Filter_Periode_Laporan    +
                 <- Info_Login, Info_Data_Master, Info_Jadwal_Kirim ---------------+
                 <- Rekap_Gaji_Tukang, Notif_Stok_Minimum -------------------------+
                 <- Peringatan_Margin_Negatif, Laporan_Operasional ----------------+
                                                                                   |
                                                                                   v
[PELANGGAN] -- Pesanan_Material, Pesanan_Borongan --> ( 0. Sistem Informasi Enterprise ) <-- Konfirmasi_Selesai --- [KARYAWAN TUKANG]
[PELANGGAN] <- Nota_Penjualan, Nota_Borongan -------- (    ERPIDHO (Ridho Gipsum)      ) -- Slip_Gaji ------------> [KARYAWAN TUKANG]
                                                                                   ^
                                                                                   |
                 [SUPPLIER] -- Nota_Pengadaan -------------------------------------+
                 [SUPPLIER] <- Daftar_Pesanan_Bahan -------------------------------+
```

#### Kamus Data Sistem Informasi Enterprise ERPIDHO
*Notasi: `=` terdiri dari; `+` dan; `[ A | B ]` pilihan salah satu; `{ ... }` perulangan; `( ... )` opsional.*
*Seluruh nama aliran data pada DFD Level 0, DFD Level 1, dan DFD Level 2 Proses 1.0–6.0 terstandarisasi dan mengacu pada kamus data berikut.*

1. **Aliran Data Autentikasi & Master Data (Proses 1.0):**
   - `Data_Login` = `username + password + (remember)`
   - `Info_Login` = `[ Notif_Login_Berhasil + id + kode_user + nama_lengkap + role | Notif_Login_Gagal ]`
   - `role` = `[ Superadmin | Admin ]`
   - `Data_Master` = `[ dtMaterial | dtPelanggan | dtTukang | dtSupplier | dtPengguna ]`
   - `Info_Data_Master` = `[ dtMaterial | dtPelanggan | dtTukang | dtSupplier | dtPengguna | Notif_Tolak_Hapus_Master ]`
   - `dtMaterial` = `kode_barang + nama_barang + kategori + satuan + harga_beli + harga_jual + stok_sisa + batas_minimum`
   - `dtPelanggan` = `kode_pelanggan + nama_pelanggan + (no_telepon) + (alamat)`
   - `dtTukang` = `kode_tukang + nama_tukang + no_telepon + status_karyawan`
   - `dtSupplier` = `kode_supplier + nama_supplier + (no_telepon) + (alamat) + (keterangan)`
   - `dtPengguna` = `kode_user + nama_lengkap + username + password + role`
   - `Info_Relasi_Master` = `[ pelanggan_id | material_id | karyawan_tukang_id | supplier_id | user_id ]` *(pengecekan keberadaan Foreign Key pada tabel transaksi, detail, penggajian, atau pengadaan sebelum hapus data master)*

2. **Aliran Data Penjualan Langsung (POS) & Pesanan Borongan (Proses 2.0):**
   - `Pesanan_Material` = `(pelanggan_id | nama_pelanggan_baru + (no_telepon_baru) + (alamat_baru)) + { material_id + jumlah } + perlu_pengiriman + (biaya_pengiriman) + metode_bayar + status_pembayaran + (tanggal_lunas)`
   - `Pesanan_Borongan` = `(pelanggan_id | nama_pelanggan_baru + (no_telepon_baru) + (alamat_baru)) + tanggal_mulai + tanggal_target + lokasi_proyek + biaya_jasa + biaya_pengiriman + metode_bayar + status_pembayaran + (tanggal_lunas) + { material_id + jumlah_material }`
   - `Info_Stok_Harga` = `material_id + nama_barang + harga_jual + stok_sisa`
   - `dtPesanan_Material_Valid` = `(pelanggan_id) + { material_id + jumlah + harga_jual } + perlu_pengiriman + (biaya_pengiriman) + metode_bayar + status_pembayaran + (tanggal_lunas)`
   - `dtPesanan_Borongan_Valid` = `pelanggan_id + tanggal_mulai + tanggal_target + lokasi_proyek + biaya_jasa + biaya_pengiriman + metode_bayar + status_pembayaran + (tanggal_lunas) + { material_id + jumlah_material + harga_jual }`
   - `Data_Penjualan` = `kode_transaksi + (pelanggan_id) + user_id + tanggal + perlu_pengiriman + biaya_pengiriman + { material_id + jumlah + harga_satuan + subtotal } + total_bayar + metode_bayar + status_pembayaran + (tanggal_lunas)`
   - `dtDetail_Penjualan` = `transaksi_penjualan_id + material_id + jumlah + harga_satuan + subtotal`
   - `Data_Borongan` = `kode_borongan + pelanggan_id + user_id + tanggal_mulai + tanggal_target + lokasi_proyek + { material_id + jumlah_material + harga_satuan + subtotal_material } + biaya_jasa + biaya_pengiriman + total_biaya + metode_bayar + status_pembayaran + (tanggal_lunas) + status_proyek`
   - `dtDetail_Borongan` = `pesanan_borongan_id + material_id + jumlah_material + harga_satuan + subtotal_material`
   - `dtMutasi_Stok` = `{ material_id + [ jumlah | jumlah_material ] + jenis_mutasi }` *(dengan `jenis_mutasi` = `[ Potong | Pulihkan ]`)*
   - `dtStok_Terbaru` = `material_id + stok_sisa`
   - `dtStatus_Pembatalan_Order` = `[ transaksi_penjualan_id + status_pembayaran + (tanggal_lunas) | pesanan_borongan_id + (status_proyek) + (status_pembayaran) + (tanggal_lunas) ]`
   - `dtBatal_Jadwal_Terkait` = `[ transaksi_penjualan_id | pesanan_borongan_id ] + status_pengiriman`
   - `dtNota_Jual_Siap` = `Data_Penjualan + (dtPelanggan) + nama_lengkap + { nama_barang + satuan }`
   - `dtNota_Borongan_Siap` = `Data_Borongan + dtPelanggan + { nama_barang + satuan }`
   - `Nota_Penjualan` = `kode_transaksi + tanggal + nama_lengkap + (nama_pelanggan) + { nama_barang + satuan + jumlah + harga_satuan + subtotal } + (biaya_pengiriman) + total_bayar + metode_bayar + status_pembayaran + (tanggal_lunas)`
   - `Nota_Borongan` = `kode_borongan + tanggal_mulai + tanggal_target + nama_pelanggan + (no_telepon) + lokasi_proyek + { nama_barang + satuan + jumlah_material + harga_satuan + subtotal_material } + biaya_jasa + (biaya_pengiriman) + total_biaya + metode_bayar + status_pembayaran + (tanggal_lunas) + status_proyek`

3. **Aliran Data Penjadwalan Pengiriman Barang (Proses 3.0):**
   - `Input_Jadwal_Kirim` = `[ transaksi_penjualan_id | pesanan_borongan_id ] + alamat_pengiriman + tanggal_kirim + jam_kirim + (confirm_buffer_warning)` *(dipetakan dari field `jenis_referensi` + `referensi_id` pada form)*
   - `Info_Referensi_Kirim` = `[ transaksi_penjualan_id + perlu_pengiriman + biaya_pengiriman + status_pembayaran | pesanan_borongan_id + lokasi_proyek + biaya_pengiriman + status_proyek ] + (status_pengiriman)`
   - `dtJadwal_Valid` = `[ transaksi_penjualan_id | pesanan_borongan_id ] + alamat_pengiriman + tanggal_kirim + jam_kirim + biaya_pengiriman`
   - `dtJadwal_Bentrok` = `{ kode_jadwal + [ kode_transaksi | kode_borongan ] + jam_kirim + alamat_pengiriman + status_pengiriman }`
   - `dtJadwal_Terkonfirmasi` = `dtJadwal_Valid + (catatan_bentrok)`
   - `Data_Jadwal_Kirim` = `kode_jadwal + [ transaksi_penjualan_id | pesanan_borongan_id ] + alamat_pengiriman + tanggal_kirim + jam_kirim + biaya_pengiriman + status_pengiriman + (catatan_bentrok)`
   - `dtStatus_Jadwal` = `jadwal_pengiriman_id + status_pengiriman`
   - `dtInfo_Jadwal` = `kode_jadwal + [ kode_transaksi | kode_borongan ] + alamat_pengiriman + tanggal_kirim + jam_kirim + biaya_pengiriman + status_pengiriman + (catatan_bentrok)`
   - `Info_Jadwal_Kirim` = `[ dtInfo_Jadwal | Info_Blokir_Bentrok | Peringatan_Bentrok_Jadwal ]`

4. **Aliran Data Penggajian Karyawan Tukang (Proses 4.0):**
   - `Konfirmasi_Selesai` = `pesanan_borongan_id + lokasi_proyek`
   - `Data_Gaji` = `pesanan_borongan_id + tanggal_diproses + { karyawan_tukang_id + total_gaji + status_bayar + (tanggal_dibayar) + (catatan) }`
   - `dtProyek_Selesai` = `pesanan_borongan_id + kode_borongan + lokasi_proyek + status_proyek`
   - `dtTukang_Aktif` = `karyawan_tukang_id + kode_tukang + nama_tukang + status_karyawan`
   - `dtCek_Duplikasi_Gaji` = `pesanan_borongan_id + karyawan_tukang_id + (kode_gaji)` *(pengecekan ada/tidaknya record slip pada `penggajian_tukangs`)*
   - `dtPenugasan_Gaji_Valid` = `pesanan_borongan_id + tanggal_diproses + { karyawan_tukang_id + total_gaji + status_bayar + (tanggal_dibayar) + (catatan) }`
   - `dtGaji_Tersimpan` = `kode_gaji + karyawan_tukang_id + pesanan_borongan_id + tanggal_diproses + (tanggal_dibayar) + total_gaji + status_bayar + (catatan)`
   - `dtKoreksi_Bayar_Gaji` = `penggajian_tukang_id + [ dtEdit_Nominal_Gaji | dtPelunasan_Gaji ]`
   - `dtEdit_Nominal_Gaji` = `total_gaji + (catatan)`
   - `dtPelunasan_Gaji` = `status_bayar + (tanggal_dibayar)`
   - `Slip_Gaji` = `kode_gaji + kode_tukang + nama_tukang + kode_borongan + nama_pelanggan + lokasi_proyek + tanggal_diproses + (tanggal_dibayar) + total_gaji + status_bayar + (catatan)`
   - `Rekap_Gaji_Tukang` = `{ kode_gaji + nama_tukang + kode_borongan + tanggal_diproses + (tanggal_dibayar) + total_gaji + status_bayar + (catatan) } + total_belum_dibayar`

5. **Aliran Data Stok Minimum & Pengadaan Bahan (Proses 5.0):**
   - `dtStok_Kritis` = `{ material_id + kode_barang + nama_barang + kategori + satuan + stok_sisa + batas_minimum + harga_beli }`
   - `Notif_Stok_Minimum` = `{ kode_barang + nama_barang + kategori + satuan + stok_sisa + batas_minimum }`
   - `dtSupplier_Valid` = `supplier_id + kode_supplier + nama_supplier + (no_telepon)`
   - `Data_Pengadaan` = `kode_pengadaan + user_id + supplier_id + tanggal_pesan + (tanggal_terima) + { material_id + jumlah_pesan + harga_beli_satuan + subtotal } + total_pengadaan + status_penerimaan`
   - `dtDetail_Pengadaan` = `pengadaan_id + material_id + jumlah_pesan + harga_beli_satuan + subtotal`
   - `Nota_Pengadaan` = `kode_pengadaan + tanggal_terima + status_penerimaan`
   - `dtStatus_Pengadaan` = `pengadaan_id + status_penerimaan + (tanggal_terima)`
   - `dtUpdate_Stok_Harga_Beli` = `{ material_id + jumlah_pesan + harga_beli_satuan }`
   - `Peringatan_Margin_Negatif` = `{ nama_barang }` *(peringatan antarmuka ke `Pengelola` saat `harga_beli > harga_jual`)*
   - `Daftar_Pesanan_Bahan` = `kode_pengadaan + tanggal_pesan + status_penerimaan + nama_supplier + (no_telepon) + (tanggal_terima) + { nama_barang + satuan + jumlah_pesan + harga_beli_satuan + subtotal } + total_pengadaan`

6. **Aliran Data Pembatalan & Pelaporan Operasional (Proses 6.0):**
   - `Aksi_Pembatalan` = `[ transaksi_penjualan_id | pesanan_borongan_id | jadwal_pengiriman_id | pengadaan_id ] + role`
   - `Filter_Periode_Laporan` = `dari + sampai`
   - `dtTransaksi_Periode` = `{ Data_Penjualan } + { Data_Borongan }`
   - `dtPengadaan_Periode` = `{ Data_Pengadaan } + total_pengadaan_dipesan`
   - `dtGaji_Periode` = `{ dtGaji_Tersimpan }`
   - `dtStok_Semua_Material` = `{ dtMaterial }`
   - `Laporan_Penjualan_Lunas` = `{ kode_transaksi + (nama_pelanggan) + tanggal_lunas + total_bayar } + { kode_borongan + nama_pelanggan + tanggal_lunas + total_biaya } + total_penjualan_langsung + total_borongan_lunas + total_pemasukan_lunas + total_piutang_belum_lunas`
   - `Laporan_Pengadaan_Diterima` = `{ kode_pengadaan + nama_supplier + tanggal_terima + total_pengadaan } + total_pengadaan_diterima + total_pengadaan_dipesan`
   - `Laporan_Gaji_Dibayar` = `{ kode_gaji + nama_tukang + kode_borongan + tanggal_dibayar + total_gaji } + total_gaji_dibayar + total_gaji_belum_dibayar`
   - `Laporan_Stok_Material` = `{ kode_barang + nama_barang + stok_sisa + satuan + batas_minimum + status_stok }` *(dengan `status_stok` = `[ Aman | Kritis ]`)*
   - `Laporan_Operasional` = `Filter_Periode_Laporan + Laporan_Penjualan_Lunas + Laporan_Pengadaan_Diterima + Laporan_Gaji_Dibayar + Laporan_Stok_Material`

   *(Catatan: elemen berawalan `Notif_*`, `Peringatan_*`, dan `Info_Blokir_*` merupakan pesan umpan balik/peringatan antarmuka sistem, sedangkan elemen `total_*` merupakan hasil agregasi `SUM(...)` pada query laporan/rekapitulasi).*

---

### 3.2.2 DFD Level 1

```mermaid
flowchart LR
    Pengelola["Pengelola Toko (Superadmin & Admin)"]
    Pelanggan["Pelanggan"]
    Tukang["Karyawan Tukang"]
    Supplier["Supplier"]

    P1(["1.0 Mengelola Autentikasi & Data Master"])
    P2(["2.0 Mengelola Penjualan & Pesanan Borongan"])
    P3(["3.0 Mengelola Penjadwalan Pengiriman"])
    P4(["4.0 Mengelola Penggajian Tukang"])
    P5(["5.0 Mengelola Pengadaan & Pemantauan Stok"])
    P6(["6.0 Mengelola Pelaporan Operasional"])

    D1[("D1: Pengguna")]
    D2[("D2: Material")]
    D3[("D3: Pelanggan")]
    D4[("D4: Karyawan_Tukang")]
    D5[("D5: Transaksi_Penjualan")]
    D6[("D6: Detail_Penjualan")]
    D7[("D7: Pesanan_Borongan")]
    D8[("D8: Detail_Borongan")]
    D9[("D9: Jadwal_Pengirimen")]
    D10[("D10: Penggajian_Tukang")]
    D11[("D11: Pengadaan")]
    D12[("D12: Detail_Pengadaan")]
    D13[("D13: Supplier")]

    Pengelola -->|"Data_Login, Data_Master"| P1
    P1 -->|"Info_Login, Info_Data_Master"| Pengelola
    P1 <-->|"dtPengguna"| D1
    P1 <-->|"dtMaterial"| D2
    P1 <-->|"dtPelanggan"| D3
    P1 <-->|"dtTukang"| D4
    P1 <-->|"dtSupplier"| D13
    D5 -->|"Info_Relasi_Master"| P1
    D6 -->|"Info_Relasi_Master"| P1
    D7 -->|"Info_Relasi_Master"| P1
    D8 -->|"Info_Relasi_Master"| P1
    D10 -->|"Info_Relasi_Master"| P1
    D11 -->|"Info_Relasi_Master"| P1
    D12 -->|"Info_Relasi_Master"| P1

    Pengelola -->|"Data_Penjualan, Data_Borongan, dtStatus_Pembatalan_Order, Aksi_Pembatalan"| P2
    Pelanggan -->|"Pesanan_Material, Pesanan_Borongan"| P2
    P2 -->|"Nota_Penjualan, Nota_Borongan"| Pelanggan
    D2 -->|"Info_Stok_Harga"| P2
    P2 <-->|"dtMutasi_Stok, dtStok_Terbaru"| D2
    P2 <-->|"dtPelanggan"| D3
    P2 <-->|"Data_Penjualan"| D5
    P2 -->|"dtStatus_Pembatalan_Order"| D5
    P2 <-->|"dtDetail_Penjualan"| D6
    P2 <-->|"Data_Borongan"| D7
    P2 -->|"dtStatus_Pembatalan_Order"| D7
    P2 <-->|"dtDetail_Borongan"| D8
    P2 -->|"dtBatal_Jadwal_Terkait"| D9

    Pengelola -->|"Input_Jadwal_Kirim, dtStatus_Jadwal, Aksi_Pembatalan"| P3
    P3 -->|"Info_Jadwal_Kirim"| Pengelola
    D3 -->|"dtPelanggan"| P3
    D5 -->|"Info_Referensi_Kirim"| P3
    D7 -->|"Info_Referensi_Kirim"| P3
    D9 -->|"Info_Referensi_Kirim, dtJadwal_Bentrok, Data_Jadwal_Kirim"| P3
    P3 -->|"Data_Jadwal_Kirim, dtStatus_Jadwal"| D9

    Pengelola -->|"Data_Gaji, dtKoreksi_Bayar_Gaji"| P4
    P4 -->|"Rekap_Gaji_Tukang"| Pengelola
    Tukang -->|"Konfirmasi_Selesai"| P4
    P4 -->|"Slip_Gaji"| Tukang
    D3 -->|"dtPelanggan"| P4
    D7 -->|"dtProyek_Selesai"| P4
    D4 -->|"dtTukang_Aktif"| P4
    D10 -->|"dtCek_Duplikasi_Gaji, dtGaji_Tersimpan"| P4
    P4 -->|"dtGaji_Tersimpan, dtKoreksi_Bayar_Gaji"| D10

    Pengelola -->|"Data_Pengadaan, dtStatus_Pengadaan, Aksi_Pembatalan"| P5
    P5 -->|"Notif_Stok_Minimum, Peringatan_Margin_Negatif"| Pengelola
    Supplier -->|"Nota_Pengadaan"| P5
    P5 -->|"Daftar_Pesanan_Bahan"| Supplier
    D2 -->|"dtStok_Kritis"| P5
    P5 -->|"dtUpdate_Stok_Harga_Beli"| D2
    D13 -->|"dtSupplier_Valid"| P5
    P5 <-->|"Data_Pengadaan, dtStatus_Pengadaan"| D11
    P5 <-->|"dtDetail_Pengadaan"| D12

    Pengelola -->|"Filter_Periode_Laporan"| P6
    D2 -->|"dtStok_Semua_Material"| P6
    D3 -->|"dtPelanggan"| P6
    D4 -->|"dtTukang_Aktif"| P6
    D5 -->|"dtTransaksi_Periode"| P6
    D7 -->|"dtTransaksi_Periode, dtProyek_Selesai"| P6
    D10 -->|"dtGaji_Periode"| P6
    D11 -->|"dtPengadaan_Periode"| P6
    D13 -->|"dtSupplier_Valid"| P6
    P6 -->|"Laporan_Operasional"| Pengelola
```

**Versi Diagram Teks (ASCII) untuk Validasi Cepat:**

```text
[PENGELOLA TOKO (Superadmin & Admin)]
  |
  +---> Data_Login, Data_Master ------------------> ( 1.0 Mengelola Autentikasi ) <---> dtPengguna <---> [D1: Pengguna]
  |<--- Info_Login, Info_Data_Master -------------- (     & Data Master         ) <---> dtMaterial <---> [D2: Material]
  |                                                 (                           ) <---> dtPelanggan <--> [D3: Pelanggan]
  |                                                 (                           ) <---> dtTukang <-----> [D4: Karyawan_Tukang]
  |                                                 (                           ) <---> dtSupplier <---> [D13: Supplier]
  |                                                 (                           ) <--- Info_Relasi_Master -- [D5: Transaksi_Penjualan]
  |                                                 (                           ) <--- Info_Relasi_Master -- [D6: Detail_Penjualan]
  |                                                 (                           ) <--- Info_Relasi_Master -- [D7: Pesanan_Borongan]
  |                                                 (                           ) <--- Info_Relasi_Master -- [D8: Detail_Borongan]
  |                                                 (                           ) <--- Info_Relasi_Master -- [D10: Penggajian_Tukang]
  |                                                 (                           ) <--- Info_Relasi_Master -- [D11: Pengadaan]
  |                                                 (                           ) <--- Info_Relasi_Master -- [D12: Detail_Pengadaan]
  |
  +---> Data_Penjualan, Data_Borongan, -----------> ( 2.0 Mengelola Penjualan   ) <--- Info_Stok_Harga ---------- [D2: Material]
  |     dtStatus_Pembatalan_Order, Aksi_Pembatalan  (     & Pesanan Borongan    ) <--> dtMutasi_Stok,             [D2: Material]
  |     [PELANGGAN] -- Pesanan_Material, ---------> (                           )      dtStok_Terbaru ---------->
  |                    Pesanan_Borongan             (                           ) <--> dtPelanggan <------------> [D3: Pelanggan]
  |     [PELANGGAN] <- Nota_Penjualan, -----------  (                           ) <--> Data_Penjualan <---------> [D5: Transaksi_Penjualan]
  |                    Nota_Borongan                (                           ) ---> dtStatus_Pembatalan_Order -> [D5: Transaksi_Penjualan]
  |                                                 (                           ) <--> dtDetail_Penjualan <-----> [D6: Detail_Penjualan]
  |                                                 (                           ) <--> Data_Borongan <----------> [D7: Pesanan_Borongan]
  |                                                 (                           ) ---> dtStatus_Pembatalan_Order -> [D7: Pesanan_Borongan]
  |                                                 (                           ) <--> dtDetail_Borongan <------> [D8: Detail_Borongan]
  |                                                 (                           ) ---> dtBatal_Jadwal_Terkait --> [D9: Jadwal_Pengirimen]
  |
  +---> Input_Jadwal_Kirim, dtStatus_Jadwal, -----> ( 3.0 Mengelola Penjadwalan ) <--- dtPelanggan -------------> [D3: Pelanggan]
  |     Aksi_Pembatalan                             (     Pengiriman            ) <--- Info_Referensi_Kirim ----- [D5: Transaksi_Penjualan]
  |<--- Info_Jadwal_Kirim ------------------------- (                           ) <--- Info_Referensi_Kirim ----- [D7: Pesanan_Borongan]
  |                                                 (                           ) <--- Info_Referensi_Kirim,
  |                                                 (                           )      dtJadwal_Bentrok,
  |                                                 (                           )      Data_Jadwal_Kirim -------- [D9: Jadwal_Pengirimen]
  |                                                 (                           ) ---> Data_Jadwal_Kirim,
  |                                                 (                           )      dtStatus_Jadwal ---------> [D9: Jadwal_Pengirimen]
  |
  +---> Data_Gaji, dtKoreksi_Bayar_Gaji ----------> ( 4.0 Mengelola Penggajian  ) <--- dtPelanggan -------------- [D3: Pelanggan]
  |<--- Rekap_Gaji_Tukang ------------------------- (     Tukang                ) <--- dtProyek_Selesai --------- [D7: Pesanan_Borongan]
  |     [KARYAWAN TUKANG] -- Konfirmasi_Selesai --> (                           ) <--- dtTukang_Aktif ----------- [D4: Karyawan_Tukang]
  |     [KARYAWAN TUKANG] <- Slip_Gaji ------------ (                           ) <--- dtCek_Duplikasi_Gaji,
  |                                                 (                           )      dtGaji_Tersimpan --------- [D10: Penggajian_Tukang]
  |                                                 (                           ) ---> dtGaji_Tersimpan,
  |                                                 (                           )      dtKoreksi_Bayar_Gaji ----> [D10: Penggajian_Tukang]
  |
  +---> Data_Pengadaan, dtStatus_Pengadaan, ------> ( 5.0 Mengelola Pengadaan   ) <--- dtStok_Kritis ------------ [D2: Material]
  |     Aksi_Pembatalan                             (     & Pemantauan Stok     ) ---> dtUpdate_Stok_Harga_Beli -> [D2: Material]
  |<--- Notif_Stok_Minimum, ----------------------- (                           ) <--- dtSupplier_Valid --------- [D13: Supplier]
  |     Peringatan_Margin_Negatif                   (                           ) <--> Data_Pengadaan,
  |     [SUPPLIER] -------- Nota_Pengadaan -------> (                           )      dtStatus_Pengadaan <-----> [D11: Pengadaan]
  |     [SUPPLIER] <------- Daftar_Pesanan_Bahan -- (                           ) <--> dtDetail_Pengadaan <-----> [D12: Detail_Pengadaan]
  |
  +---> Filter_Periode_Laporan -------------------> ( 6.0 Mengelola Pelaporan   ) <--- dtStok_Semua_Material ---- [D2: Material]
  |<--- Laporan_Operasional ----------------------- (     Operasional           ) <--- dtPelanggan -------------- [D3: Pelanggan]
                                                    (                           ) <--- dtTukang_Aktif ----------- [D4: Karyawan_Tukang]
                                                    (                           ) <--- dtTransaksi_Periode ------ [D5: Transaksi_Penjualan]
                                                    (                           ) <--- dtTransaksi_Periode,
                                                    (                           )      dtProyek_Selesai --------- [D7: Pesanan_Borongan]
                                                    (                           ) <--- dtGaji_Periode ----------- [D10: Penggajian_Tukang]
                                                    (                           ) <--- dtPengadaan_Periode ------ [D11: Pengadaan]
                                                    (                           ) <--- dtSupplier_Valid --------- [D13: Supplier]
```

---

### 3.2.3 DFD Level 2 untuk Seluruh Proses (1.0 – 6.0)

#### A. DFD Level 2 Proses 1.0 (Mengelola Autentikasi & Data Master)

```mermaid
flowchart LR
    Pengelola["Pengelola Toko (Superadmin & Admin)"]
    P11(["1.1 Autentikasi Login & Validasi Peran"])
    P12(["1.2 Pengelolaan Data Pelanggan"])
    P13(["1.3 Pemantauan & Pengelolaan Material"])
    P14(["1.4 Pengelolaan Master Tukang, Supplier & Pengguna"])

    D1[("D1: Pengguna")]
    D2[("D2: Material")]
    D3[("D3: Pelanggan")]
    D4[("D4: Karyawan_Tukang")]
    D5[("D5: Transaksi_Penjualan")]
    D6[("D6: Detail_Penjualan")]
    D7[("D7: Pesanan_Borongan")]
    D8[("D8: Detail_Borongan")]
    D10[("D10: Penggajian_Tukang")]
    D11[("D11: Pengadaan")]
    D12[("D12: Detail_Pengadaan")]
    D13[("D13: Supplier")]

    Pengelola -->|"Data_Login"| P11
    D1 -->|"dtPengguna"| P11
    P11 -->|"Info_Login"| Pengelola

    Pengelola -->|"dtPelanggan"| P12
    P12 <-->|"dtPelanggan"| D3
    D5 -->|"Info_Relasi_Master"| P12
    D7 -->|"Info_Relasi_Master"| P12
    P12 -->|"Info_Data_Master"| Pengelola

    Pengelola -->|"dtMaterial"| P13
    P13 <-->|"dtMaterial"| D2
    D6 -->|"Info_Relasi_Master"| P13
    D8 -->|"Info_Relasi_Master"| P13
    D12 -->|"Info_Relasi_Master"| P13
    P13 -->|"Info_Data_Master"| Pengelola

    Pengelola -->|"dtTukang, dtSupplier, dtPengguna"| P14
    P14 <-->|"dtTukang"| D4
    P14 <-->|"dtSupplier"| D13
    P14 <-->|"dtPengguna"| D1
    D5 -->|"Info_Relasi_Master"| P14
    D7 -->|"Info_Relasi_Master"| P14
    D10 -->|"Info_Relasi_Master"| P14
    D11 -->|"Info_Relasi_Master"| P14
    P14 -->|"Info_Data_Master"| Pengelola
```

**Versi Diagram Teks (ASCII) Proses 1.0:**

```text
[PENGELOLA TOKO]
  |
  +---> Data_Login -------------------> ( 1.1 Autentikasi Login & Validasi Peran ) <--- dtPengguna -- [D1: Pengguna]
  |<--- Info_Login -------------------- (                                        )
  |
  +---> dtPelanggan ------------------> ( 1.2 Pengelolaan Data Pelanggan         ) <--> dtPelanggan - [D3: Pelanggan]
  |<--- Info_Data_Master -------------- (                                        ) <--- Info_Relasi_Master - [D5: Transaksi_Penjualan]
  |                                     (                                        ) <--- Info_Relasi_Master - [D7: Pesanan_Borongan]
  |
  +---> dtMaterial -------------------> ( 1.3 Pemantauan & Pengelolaan Material  ) <--> dtMaterial -- [D2: Material]
  |<--- Info_Data_Master -------------- (                                        ) <--- Info_Relasi_Master - [D6: Detail_Penjualan]
  |                                     (                                        ) <--- Info_Relasi_Master - [D8: Detail_Borongan]
  |                                     (                                        ) <--- Info_Relasi_Master - [D12: Detail_Pengadaan]
  |
  +---> dtTukang, dtSupplier, --------> ( 1.4 Pengelolaan Master Tukang,         ) <--> dtTukang ---- [D4: Karyawan_Tukang]
  |     dtPengguna                      (     Supplier & Pengguna                ) <--> dtSupplier -- [D13: Supplier]
  |<--- Info_Data_Master -------------- (                                        ) <--> dtPengguna -- [D1: Pengguna]
                                        (                                        ) <--- Info_Relasi_Master - [D5: Transaksi_Penjualan]
                                        (                                        ) <--- Info_Relasi_Master - [D7: Pesanan_Borongan]
                                        (                                        ) <--- Info_Relasi_Master - [D10: Penggajian_Tukang]
                                        (                                        ) <--- Info_Relasi_Master - [D11: Pengadaan]
```

#### B. DFD Level 2 Proses 2.0 (Mengelola Penjualan & Pesanan Borongan)

```mermaid
flowchart LR
    Pengelola["Pengelola Toko (Superadmin & Admin)"]
    Pelanggan["Pelanggan"]

    P21(["2.1 Validasi Pelanggan, Material Unik & Cek Stok"])
    P22(["2.2 Pencatatan Transaksi Penjualan (POS)"])
    P23(["2.3 Pencatatan Pesanan Paket Borongan"])
    P24(["2.4 Pemotongan & Pemulihan Stok Atomik"])
    P25(["2.5 Pembatalan Pesanan & Koreksi Lunas (Superadmin)"])
    P26(["2.6 Penerbitan Nota PDF"])

    D2[("D2: Material")]
    D3[("D3: Pelanggan")]
    D5[("D5: Transaksi_Penjualan")]
    D6[("D6: Detail_Penjualan")]
    D7[("D7: Pesanan_Borongan")]
    D8[("D8: Detail_Borongan")]
    D9[("D9: Jadwal_Pengirimen")]

    Pengelola -->|"Data_Penjualan, Data_Borongan"| P21
    Pelanggan -->|"Pesanan_Material, Pesanan_Borongan"| P21
    P21 <-->|"dtPelanggan"| D3
    D2 -->|"Info_Stok_Harga"| P21

    P21 -->|"dtPesanan_Material_Valid"| P22
    P21 -->|"dtPesanan_Borongan_Valid"| P23

    P22 -->|"Data_Penjualan"| D5
    P22 -->|"dtDetail_Penjualan"| D6
    P22 -->|"dtMutasi_Stok"| P24
    P22 -->|"dtNota_Jual_Siap"| P26

    P23 -->|"Data_Borongan"| D7
    P23 -->|"dtDetail_Borongan"| D8
    P23 -->|"dtMutasi_Stok"| P24
    P23 -->|"dtNota_Borongan_Siap"| P26

    P24 <-->|"dtMutasi_Stok, dtStok_Terbaru"| D2

    Pengelola -->|"Aksi_Pembatalan, dtStatus_Pembatalan_Order"| P25
    D5 -->|"Data_Penjualan"| P25
    P25 -->|"dtStatus_Pembatalan_Order"| D5
    D6 -->|"dtDetail_Penjualan"| P25
    D7 -->|"Data_Borongan"| P25
    P25 -->|"dtStatus_Pembatalan_Order"| D7
    D8 -->|"dtDetail_Borongan"| P25
    P25 -->|"dtMutasi_Stok"| P24
    P25 -->|"dtBatal_Jadwal_Terkait"| D9

    P26 -->|"Nota_Penjualan, Nota_Borongan"| Pelanggan
```

**Versi Diagram Teks (ASCII) Proses 2.0:**

```text
[PENGELOLA TOKO] -- Data_Penjualan, Data_Borongan ---+
                                                     v
[PELANGGAN] ------- Pesanan_Material, -------------> ( 2.1 Validasi Pelanggan,  ) <---> dtPelanggan --- [D3: Pelanggan]
                    Pesanan_Borongan                 (     Material Unik & Stok ) <--- Info_Stok_Harga - [D2: Material]
                                                        |                     |
                               dtPesanan_Material_Valid |                     | dtPesanan_Borongan_Valid
                                                        v                     v
                                     ( 2.2 Pencatatan Transaksi )     ( 2.3 Pencatatan Pesanan )
                                     (     Penjualan (POS)      )     (     Paket Borongan     )
                                       |         |         |            |         |         |
[D5: Transaksi_Penjualan] <-- Data_Penjualan ----+         |            |         |         +-- Data_Borongan -----> [D7: Pesanan_Borongan]
[D6: Detail_Penjualan]    <-- dtDetail_Penjualan-+         |            |         |         +-- dtDetail_Borongan -> [D8: Detail_Borongan]
                                                 |         v            v         |
                                                 |  ( 2.4 Pemotongan &  )         |
                                                 |  (  Pemulihan Stok   )         |
                                  dtMutasi_Stok  +->|                  |<-+ dtMutasi_Stok
                                dtNota_Jual_Siap |         |                      | dtNota_Borongan_Siap
                                                 |         ^                      |
                                                 |         | dtMutasi_Stok,       |
                                                 |         | dtStok_Terbaru       |
                                                 |         v                      |
                                                 |   [D2: Material]               |
                                                 |                                |
                                                 +--> ( 2.6 Penerbitan Nota PDF ) <-+
                                                        |
                                                        v Nota_Penjualan, Nota_Borongan
                                                   [PELANGGAN]

-------------------------------------------------------------------------------------------------------------------
Alur Pembatalan & Koreksi Lunas (Sub-Proses 2.5):
[PENGELOLA TOKO] -- Aksi_Pembatalan, dtStatus_Pembatalan_Order --> ( 2.5 Pembatalan Pesanan & Koreksi Lunas (Superadmin) )
                                                                     |    |    |    |    |
  [D5: Transaksi_Penjualan] <-- dtStatus_Pembatalan_Order -----------+    |    |    |    +--> dtMutasi_Stok ---------> (2.4)
  [D5: Transaksi_Penjualan] --- Data_Penjualan --------------------> (2.5)|    |    +-------> dtBatal_Jadwal_Terkait -> [D9: Jadwal_Pengirimen]
  [D6: Detail_Penjualan]    --- dtDetail_Penjualan ----------------> (2.5)|    +--> dtStatus_Pembatalan_Order --------> [D7: Pesanan_Borongan]
  [D7: Pesanan_Borongan]    --- Data_Borongan ---------------------> (2.5)|
  [D8: Detail_Borongan]     --- dtDetail_Borongan -----------------> (2.5)+
```

#### C. DFD Level 2 Proses 3.0 (Mengelola Penjadwalan Pengiriman)

```mermaid
flowchart LR
    Pengelola["Pengelola Toko (Superadmin & Admin)"]

    P31(["3.1 Validasi Referensi Pesanan Aktif"])
    P32(["3.2 Pemeriksaan Bentrok Jadwal 2 Tingkat"])
    P33(["3.3 Simpan Jadwal & Catatan Bentrok"])
    P34(["3.4 Kontrol Status Kirim & Pembatalan Jadwal"])

    D3[("D3: Pelanggan")]
    D5[("D5: Transaksi_Penjualan")]
    D7[("D7: Pesanan_Borongan")]
    D9[("D9: Jadwal_Pengirimen")]

    Pengelola -->|"Input_Jadwal_Kirim"| P31
    D5 -->|"Info_Referensi_Kirim"| P31
    D7 -->|"Info_Referensi_Kirim"| P31
    D3 -->|"dtPelanggan"| P31
    D9 -->|"Info_Referensi_Kirim"| P31

    P31 -->|"dtJadwal_Valid"| P32
    D9 -->|"dtJadwal_Bentrok"| P32
    P32 -->|"Info_Jadwal_Kirim"| Pengelola
    P32 -->|"dtJadwal_Terkonfirmasi"| P33

    P33 -->|"Data_Jadwal_Kirim"| D9
    P33 -->|"Info_Jadwal_Kirim"| Pengelola

    Pengelola -->|"dtStatus_Jadwal, Aksi_Pembatalan"| P34
    D9 -->|"Data_Jadwal_Kirim"| P34
    P34 -->|"dtStatus_Jadwal"| D9
```

**Versi Diagram Teks (ASCII) Proses 3.0:**

```text
[PENGELOLA TOKO] -- Input_Jadwal_Kirim --> ( 3.1 Validasi Referensi ) -- dtJadwal_Valid --> ( 3.2 Pemeriksaan Bentrok ) -- dtJadwal_Terkonfirmasi --> ( 3.3 Simpan Jadwal & )
                                           (     Pesanan Aktif      )                       (     Jadwal 2 Tingkat    )                              (     Catatan Bentrok )
                                              ^       ^       ^                                ^                 |                                       |              |
[D3: Pelanggan]           -- dtPelanggan -----+       |       |                                |                 | Info_Jadwal_Kirim                       |              | Info_Jadwal_Kirim
[D5: Transaksi_Penjualan] -- Info_Referensi_Kirim ----+       |                                | dtJadwal_Bentrok v                                      v              v
[D7: Pesanan_Borongan]    -- Info_Referensi_Kirim ------------+                                +-------- [D9: Jadwal_Pengirimen] <--- Data_Jadwal_Kirim ---+     [PENGELOLA TOKO]
                                                                                                                  ^      ^
                                                                                             Info_Referensi_Kirim |      | Data_Jadwal_Kirim / dtStatus_Jadwal
                                                                                                  (ke 3.1) -------+      v
[PENGELOLA TOKO] -- dtStatus_Jadwal, Aksi_Pembatalan --> ( 3.4 Kontrol Status Kirim & Pembatalan Jadwal ) <--------------+
```

#### D. DFD Level 2 Proses 4.0 (Mengelola Penggajian Tukang)

```mermaid
flowchart LR
    Superadmin["Superadmin"]
    Tukang["Karyawan Tukang"]

    P41(["4.1 Validasi Proyek Selesai, Tukang Aktif & Anti-Duplikasi"])
    P42(["4.2 Pencatatan Penugasan & Nominal Gaji Manual"])
    P43(["4.3 Edit Nominal/Catatan & Konfirmasi Pembayaran Gaji"])
    P44(["4.4 Penerbitan Slip Gaji PDF & Rekap Tertunggak"])

    D3[("D3: Pelanggan")]
    D4[("D4: Karyawan_Tukang")]
    D7[("D7: Pesanan_Borongan")]
    D10[("D10: Penggajian_Tukang")]

    Superadmin -->|"Data_Gaji"| P41
    Tukang -->|"Konfirmasi_Selesai"| P41
    D7 -->|"dtProyek_Selesai"| P41
    D4 -->|"dtTukang_Aktif"| P41
    D10 -->|"dtCek_Duplikasi_Gaji"| P41

    P41 -->|"dtPenugasan_Gaji_Valid"| P42
    P42 -->|"dtGaji_Tersimpan"| D10

    Superadmin -->|"dtKoreksi_Bayar_Gaji"| P43
    D10 -->|"dtGaji_Tersimpan"| P43
    P43 -->|"dtKoreksi_Bayar_Gaji"| D10

    D10 -->|"dtGaji_Tersimpan"| P44
    D4 -->|"dtTukang_Aktif"| P44
    D7 -->|"dtProyek_Selesai"| P44
    D3 -->|"dtPelanggan"| P44
    P44 -->|"Slip_Gaji"| Tukang
    P44 -->|"Rekap_Gaji_Tukang"| Superadmin
```

**Versi Diagram Teks (ASCII) Proses 4.0:**

```text
[SUPERADMIN] ------ Data_Gaji -----------> ( 4.1 Validasi Proyek Selesai, ) -- dtPenugasan_Gaji_Valid --> ( 4.2 Pencatatan Penugasan & )
[KARYAWAN TUKANG] - Konfirmasi_Selesai --> (     Tukang Aktif & Anti-Dup  )                               (     Nominal Gaji Manual    )
                                              ^        ^        ^                                                         |
[D7: Pesanan_Borongan]  -- dtProyek_Selesai --+        |        |                                                         | dtGaji_Tersimpan
[D4: Karyawan_Tukang]   -- dtTukang_Aktif -------------+        |                                                         v
[D10: Penggajian_Tukang]- dtCek_Duplikasi_Gaji -----------------+                                            [D10: Penggajian_Tukang]
                                                                                                               ^       |         |
[SUPERADMIN] -- dtKoreksi_Bayar_Gaji --> ( 4.3 Edit Nominal/Catatan & Konfirmasi Pembayaran Gaji ) -- dtKoreksi_Bayar_Gaji -> [D10]
                                           ^                                                                                  |
                                           +------------------------- dtGaji_Tersimpan ---------------------------------------+
                                                                                                                              | dtGaji_Tersimpan
                                                                                                                              v
[D4: Karyawan_Tukang]  -- dtTukang_Aktif ------------------------------------------------------------------------------> ( 4.4 Penerbitan Slip Gaji PDF & )
[D7: Pesanan_Borongan] -- dtProyek_Selesai ----------------------------------------------------------------------------> (     Rekap Tertunggak         )
[D3: Pelanggan]        -- dtPelanggan --------------------------------------------------------------------------------->   |                 |
                                                                                                                 Slip_Gaji |                 | Rekap_Gaji_Tukang
                                                                                                                           v                 v
                                                                                                                [KARYAWAN TUKANG]      [SUPERADMIN]
```

#### E. DFD Level 2 Proses 5.0 (Mengelola Pengadaan & Pemantauan Stok)

```mermaid
flowchart LR
    Pengelola["Pengelola Toko (Superadmin & Admin)"]
    Supplier["Supplier"]

    P51(["5.1 Pemantauan Stok Minimum & Pre-Fill Kritis"])
    P52(["5.2 Pembuatan Pesanan Pengadaan ke Supplier"])
    P53(["5.3 Konfirmasi Penerimaan Barang & Update Stok/Harga"])
    P54(["5.4 Pembatalan PO (Superadmin) & Cetak Daftar Pesanan PDF"])

    D2[("D2: Material")]
    D11[("D11: Pengadaan")]
    D12[("D12: Detail_Pengadaan")]
    D13[("D13: Supplier")]

    D2 -->|"dtStok_Kritis"| P51
    P51 -->|"Notif_Stok_Minimum"| Pengelola

    Pengelola -->|"Data_Pengadaan"| P52
    D13 -->|"dtSupplier_Valid"| P52
    P52 -->|"Data_Pengadaan"| D11
    P52 -->|"dtDetail_Pengadaan"| D12

    Supplier -->|"Nota_Pengadaan"| P53
    Pengelola -->|"dtStatus_Pengadaan"| P53
    P53 <-->|"dtStatus_Pengadaan"| D11
    D12 -->|"dtDetail_Pengadaan"| P53
    P53 -->|"dtUpdate_Stok_Harga_Beli"| D2
    P53 -->|"Peringatan_Margin_Negatif"| Pengelola

    Pengelola -->|"Aksi_Pembatalan"| P54
    D11 -->|"Data_Pengadaan"| P54
    P54 <-->|"dtStatus_Pengadaan"| D11
    D12 -->|"dtDetail_Pengadaan"| P54
    D13 -->|"dtSupplier_Valid"| P54
    P54 -->|"Daftar_Pesanan_Bahan"| Supplier
```

**Versi Diagram Teks (ASCII) Proses 5.0:**

```text
[D2: Material] -- dtStok_Kritis --> ( 5.1 Pemantauan Stok Minimum & Pre-Fill Kritis ) -- Notif_Stok_Minimum --> [PENGELOLA TOKO]

[PENGELOLA TOKO] -- Data_Pengadaan --> ( 5.2 Pembuatan Pesanan Pengadaan ke Supplier ) -- Data_Pengadaan ---------> [D11: Pengadaan]
[D13: Supplier]  -- dtSupplier_Valid-> (                                             ) -- dtDetail_Pengadaan -----> [D12: Detail_Pengadaan]

[SUPPLIER] ------- Nota_Pengadaan ------> ( 5.3 Konfirmasi Penerimaan Barang ) <--> dtStatus_Pengadaan ---------> [D11: Pengadaan]
[PENGELOLA TOKO] - dtStatus_Pengadaan --> (     & Update Stok/Harga          ) <--- dtDetail_Pengadaan ----------- [D12: Detail_Pengadaan]
[PENGELOLA TOKO] <- Peringatan_Margin_Negatif -- (                           ) ---> dtUpdate_Stok_Harga_Beli ---> [D2: Material]

[PENGELOLA TOKO] -- Aksi_Pembatalan ----> ( 5.4 Pembatalan PO (Superadmin)   ) <--- Data_Pengadaan ------------- [D11: Pengadaan]
[SUPPLIER] <------- Daftar_Pesanan_Bahan- (     & Cetak Daftar Pesanan PDF   ) <--> dtStatus_Pengadaan -------> [D11: Pengadaan]
                                                                               <--- dtDetail_Pengadaan --------- [D12: Detail_Pengadaan]
                                                                               <--- dtSupplier_Valid ----------- [D13: Supplier]
```

#### F. DFD Level 2 Proses 6.0 (Mengelola Pelaporan Operasional)

```mermaid
flowchart LR
    Superadmin["Superadmin"]

    P61(["6.1 Validasi Periode & Rekap Pemasukan Lunas / Piutang"])
    P62(["6.2 Rekap Pengadaan Diterima & Gaji Dibayar"])
    P63(["6.3 Rekap Kondisi Sisa Stok Material"])
    P64(["6.4 Penyusunan Laporan Web & Ekspor Laporan PDF"])

    D2[("D2: Material")]
    D3[("D3: Pelanggan")]
    D4[("D4: Karyawan_Tukang")]
    D5[("D5: Transaksi_Penjualan")]
    D7[("D7: Pesanan_Borongan")]
    D10[("D10: Penggajian_Tukang")]
    D11[("D11: Pengadaan")]
    D13[("D13: Supplier")]

    Superadmin -->|"Filter_Periode_Laporan"| P61
    D5 -->|"dtTransaksi_Periode"| P61
    D7 -->|"dtTransaksi_Periode"| P61
    D3 -->|"dtPelanggan"| P61

    Superadmin -->|"Filter_Periode_Laporan"| P62
    D11 -->|"dtPengadaan_Periode"| P62
    D13 -->|"dtSupplier_Valid"| P62
    D10 -->|"dtGaji_Periode"| P62
    D4 -->|"dtTukang_Aktif"| P62
    D7 -->|"dtProyek_Selesai"| P62

    D2 -->|"dtStok_Semua_Material"| P63

    Superadmin -->|"Filter_Periode_Laporan"| P64
    P61 -->|"Laporan_Penjualan_Lunas"| P64
    P62 -->|"Laporan_Pengadaan_Diterima, Laporan_Gaji_Dibayar"| P64
    P63 -->|"Laporan_Stok_Material"| P64
    P64 -->|"Laporan_Operasional"| Superadmin
```

**Versi Diagram Teks (ASCII) Proses 6.0:**

```text
[SUPERADMIN] -- Filter_Periode_Laporan --> ( 6.1 Validasi Periode & Rekap   ) <--- dtTransaksi_Periode ------ [D5: Transaksi_Penjualan]
  |                                        (     Pemasukan Lunas / Piutang  ) <--- dtTransaksi_Periode ------ [D7: Pesanan_Borongan]
  |                                           |                               <--- dtPelanggan -------------- [D3: Pelanggan]
  |                                           +-- Laporan_Penjualan_Lunas ---------+
  |                                                                                |
  +------------ Filter_Periode_Laporan --> ( 6.2 Rekap Pengadaan Diterima   ) <----|-- dtPengadaan_Periode -- [D11: Pengadaan]
  |                                        (     & Gaji Dibayar             ) <----|-- dtSupplier_Valid ----- [D13: Supplier]
  |                                           |                               <----|-- dtGaji_Periode ------- [D10: Penggajian_Tukang]
  |                                           +-- Laporan_Pengadaan_Diterima, ----+|-- dtTukang_Aktif ------- [D4: Karyawan_Tukang]
  |                                               Laporan_Gaji_Dibayar            ||-- dtProyek_Selesai ----- [D7: Pesanan_Borongan]
  |                                                                               v|
  |                                        ( 6.3 Rekap Kondisi Sisa Stok    ) <--- dtStok_Semua_Material ---- [D2: Material]
  |                                           |                                    |
  |                                           +-- Laporan_Stok_Material -------+   |
  |                                                                            v   v
  +------------ Filter_Periode_Laporan -----------------------------------> ( 6.4 Penyusunan Laporan Web & )
                                                                            (     Ekspor Laporan PDF     )
                                                                                       |
                                                                                       v Laporan_Operasional
                                                                                 [SUPERADMIN]
```

---

### 3.2.4 Proses Spesifikasi (Per Proses Level 2: `1.1` – `6.4`)

**Tabel 3. Proses Spesifikasi**

| No. | Nama Proses | Input | Output | Spesifikasi / Logika Proses |
| :---: | :--- | :--- | :--- | :--- |
| **1.1** | Autentikasi Login & Validasi Peran | `Data_Login`, `dtPengguna` (`D1`) | `Info_Login` | Mencocokkan `username` dan hash Bcrypt kata sandi pada `D1 Pengguna`, dilindungi *rate limiter* `10/menit` per `username\|IP`. Jika valid, memanggil regenerasi sesi dan mengembalikan `Info_Login` beserta peran (`Superadmin` / `Admin`); jika gagal, mengembalikan galat validasi tanpa membocorkan detail akun. |
| **1.2** | Pengelolaan Data Pelanggan | `dtPelanggan`, `Info_Relasi_Master` (`D5`, `D7`) | `dtPelanggan` (`D3`), `Info_Data_Master` | Menyediakan pencarian dan CRUD data pelanggan (`PLG-XXXX`) bagi `Superadmin` dan `Admin`. Saat hapus, memeriksa `Info_Relasi_Master` pada `D5` dan `D7`; jika pelanggan sudah memiliki riwayat transaksi/borongan, penghapusan ditolak (`Notif_Tolak_Hapus_Master`). |
| **1.3** | Pemantauan & Pengelolaan Material | `dtMaterial`, `Info_Relasi_Master` (`D6`, `D8`, `D12`) | `dtMaterial` (`D2`), `Info_Data_Master` | `Admin` hanya dapat melihat daftar & filter material (`BRG-XXXX`, kategori, satuan, stok kritis). `Superadmin` memiliki akses penuh CRUD (termasuk `harga_beli`, `harga_jual`, `stok_sisa`, dan `batas_minimum >= 1`); rute mutasi menolak `Admin` dengan `403 Forbidden`, serta menolak hapus bila `Info_Relasi_Master` (`D6`, `D8`, `D12`) menunjukkan material berelasi transaksi/pengadaan. |
| **1.4** | Pengelolaan Master Tukang, Supplier & Pengguna | `dtTukang`, `dtSupplier`, `dtPengguna`, `Info_Relasi_Master` (`D5`, `D7`, `D10`, `D11`) | `dtTukang` (`D4`), `dtSupplier` (`D13`), `dtPengguna` (`D1`), `Info_Data_Master` | Akses eksklusif `Superadmin` (`role:Superadmin`). Mengelola data `Karyawan_Tukang` (`TKG-XXX`), `Supplier` (`SUP-XXX`), dan `Pengguna` (`USR-XXX`, validasi `username` unik & hash Bcrypt). Menolak penghapusan tukang/supplier/pengguna yang sudah terikat pada `D5`/`D7`/`D10`/`D11` serta melarang pengguna menghapus akunnya sendiri. |
| **2.1** | Validasi Pelanggan, Material Unik & Cek Stok | `Data_Penjualan`, `Data_Borongan`, `Pesanan_Material`, `Pesanan_Borongan`, `dtPelanggan` (`D3`), `Info_Stok_Harga` (`D2`) | `dtPelanggan` (`D3`), `dtPesanan_Material_Valid`, `dtPesanan_Borongan_Valid` | 1. **Pelanggan:** Memilih `pelanggan_id` yang ada, membuat pelanggan baru di `D3` (*inline quick-create*, wajib pada borongan), atau membiarkan kosong (*Pelanggan Umum* pada POS).<br>2. **Validasi Input & Stok:** Melarang pemilihan material ganda (`distinct`), memvalidasi `tanggal_mulai >= hari ini` & `tanggal_target >= tanggal_mulai` pada borongan, lalu mengunci baris `D2 Material` (`lockForUpdate()`) dan memastikan `stok_sisa >= jumlah` (POS) atau `jumlah_material` (Borongan). |
| **2.2** | Pencatatan Transaksi Penjualan (POS) | `dtPesanan_Material_Valid` | `Data_Penjualan` (`D5`), `dtDetail_Penjualan` (`D6`), `dtMutasi_Stok`, `dtNota_Jual_Siap` | Membuat kode unik `TRX-XXXXXX`, menghitung ulang di *server* `subtotal = jumlah * harga_jual` dan `total_bayar = SUM(subtotal) + (biaya_pengiriman jika perlu_pengiriman = true)`, menyimpan header (`tanggal = now()`, `user_id`) ke `D5` dan rincian ke `D6`, mengisi `tanggal_lunas` (`<= hari ini`, default hari ini) bila `Lunas`, serta mengirim `dtMutasi_Stok` ke `2.4`. |
| **2.3** | Pencatatan Pesanan Paket Borongan | `dtPesanan_Borongan_Valid` | `Data_Borongan` (`D7`), `dtDetail_Borongan` (`D8`), `dtMutasi_Stok`, `dtNota_Borongan_Siap` | Membuat kode unik `BRN-XXXXXX` dengan `status_proyek = Menunggu`, menghitung ulang di *server* `total_biaya = SUM(subtotal_material) + biaya_jasa + biaya_pengiriman`, menyimpan header ke `D7` dan rincian + *snapshot* `harga_satuan` ke `D8`, mengisi `tanggal_lunas = hari ini` bila `Lunas` dan `tanggal_lunas` kosong, serta mengirim `dtMutasi_Stok` ke `2.4`. |
| **2.4** | Pemotongan & Pemulihan Stok Atomik | `dtMutasi_Stok`, `dtStok_Terbaru` (`D2`) | `dtMutasi_Stok`, `dtStok_Terbaru` (`D2`) | Berjalan di dalam `DB::transaction()` menggunakan `StokService` (`lockForUpdate()`). Untuk `jenis_mutasi = Potong`, mengurangi `stok_sisa = stok_sisa - jumlah`; untuk `jenis_mutasi = Pulihkan` (pembatalan oleh `2.5`), mengembalikan `stok_sisa = stok_sisa + jumlah`. |
| **2.5** | Pembatalan Pesanan & Koreksi Lunas (`Superadmin`) | `Aksi_Pembatalan`, `dtStatus_Pembatalan_Order`, `Data_Penjualan` (`D5`), `dtDetail_Penjualan` (`D6`), `Data_Borongan` (`D7`), `dtDetail_Borongan` (`D8`) | `dtStatus_Pembatalan_Order` (`D5`, `D7`), `dtMutasi_Stok`, `dtBatal_Jadwal_Terkait` (`D9`) | 1. **Koreksi Pelunasan:** Mengubah `Belum Lunas → Lunas` boleh untuk `Admin`/`Superadmin` dengan `tanggal_lunas <= hari ini`; mengembalikan `Lunas → Belum Lunas` khusus `Superadmin` (`403` bagi `Admin`). Tetap tersedia pada Borongan `Selesai` selama belum `Dibatalkan`.<br>2. **Status Proyek:** `Menunggu → Berjalan` boleh untuk `Admin`/`Superadmin`; verifikasi `Selesai` (dari `Menunggu` atau `Berjalan`) khusus `Superadmin` dan mengunci `status_proyek`.<br>3. **Pembatalan (`Superadmin`):** Mengubah status POS/Borongan (`Menunggu`/`Berjalan`) menjadi `Dibatalkan` dan `tanggal_lunas = NULL`, membaca `D6`/`D8` untuk memulihkan stok via `2.4`, serta membatalkan jadwal pengiriman aktif pada `D9` (`dtBatal_Jadwal_Terkait`). |
| **2.6** | Penerbitan Nota PDF | `dtNota_Jual_Siap`, `dtNota_Borongan_Siap` | `Nota_Penjualan` (PDF), `Nota_Borongan` (PDF) | Menyusun rincian item, *snapshot* `harga_satuan`, `biaya_jasa` (khusus borongan), `biaya_pengiriman`, metode/status pembayaran, dan total akhir ke dalam templat PDF siap unduh (*DomPDF*). |
| **3.1** | Validasi Referensi Pesanan Aktif | `Input_Jadwal_Kirim`, `Info_Referensi_Kirim` (`D5`, `D7`, `D9`), `dtPelanggan` (`D3`) | `dtJadwal_Valid` | Memastikan referensi merupakan POS beropsi `perlu_pengiriman = true` (status `!= Dibatalkan`) atau Borongan berstatus `Menunggu`/`Berjalan` (bukan `Selesai`/`Dibatalkan`) yang belum memiliki jadwal aktif pada `D9`. Memvalidasi `tanggal_kirim >= hari ini` (dan `jam_kirim >= jam saat ini` bila hari ini), serta menyalin `biaya_pengiriman` secara *read-only* tanpa mengubah total tagihan. |
| **3.2** | Pemeriksaan Bentrok Jadwal 2 Tingkat | `dtJadwal_Valid`, `dtJadwal_Bentrok` (`D9`) | `Info_Jadwal_Kirim`, `dtJadwal_Terkonfirmasi` | Memeriksa seluruh jadwal aktif (`status_pengiriman` bukan `Selesai` atau `Dibatalkan`) di `D9` pada `tanggal_kirim` yang sama:<br>1. Selisih `0` menit (jam sama persis) → **Blokir mutlak** (`Info_Blokir_Bentrok`).<br>2. Selisih `<= 60` menit tanpa centang konfirmasi → Kirim `Peringatan_Bentrok_Jadwal`; jika dikonfirmasi, teruskan `dtJadwal_Terkonfirmasi` beserta ringkasan bersih ke `3.3`. |
| **3.3** | Simpan Jadwal & Catatan Bentrok | `dtJadwal_Terkonfirmasi` | `Data_Jadwal_Kirim` (`D9`), `Info_Jadwal_Kirim` | Membuat kode unik `JDW-XXXXXX` dengan `status_pengiriman = Terjadwal` dan menyimpan ke `D9 Jadwal_Pengirimen` beserta `catatan_bentrok` (bersih tanpa teks instruksi form, maksimal 255 karakter), lalu menampilkan konfirmasi jadwal (`Info_Jadwal_Kirim`). |
| **3.4** | Kontrol Status Kirim & Pembatalan Jadwal | `dtStatus_Jadwal`, `Aksi_Pembatalan`, `Data_Jadwal_Kirim` (`D9`) | `dtStatus_Jadwal` (`D9`) | Mengontrol transisi maju satu arah `Terjadwal → Dikirim → Selesai` (terkunci di `Selesai`). Khusus `Superadmin`, menyediakan aksi pembatalan jadwal saat berstatus `Terjadwal`/`Dikirim` menjadi `Dibatalkan` (entri tetap tersimpan di `D9` dan pesanan dapat dijadwalkan ulang). |
| **4.1** | Validasi Proyek Selesai, Tukang Aktif & Anti-Duplikasi | `Data_Gaji`, `Konfirmasi_Selesai`, `dtProyek_Selesai` (`D7`), `dtTukang_Aktif` (`D4`), `dtCek_Duplikasi_Gaji` (`D10`) | `dtPenugasan_Gaji_Valid` | Akses khusus `Superadmin`. Memvalidasi `pesanan_borongan_id` pada `D7` harus berstatus **`Selesai`**, setiap `karyawan_tukang_id` pada `D4` harus berstatus **`Aktif`** dan `distinct`, tidak memiliki slip ganda di `D10`, `tanggal_diproses <= hari ini`, serta `tanggal_dibayar >= tanggal_diproses` dan `<= hari ini`. |
| **4.2** | Pencatatan Penugasan & Nominal Gaji Manual | `dtPenugasan_Gaji_Valid` | `dtGaji_Tersimpan` (`D10`) | Membuat kode unik `GAJ-XXXXXX` untuk setiap tukang pada pengajuan, menyimpan `total_gaji` manual (`>= 0`), `status_bayar` (`Belum Dibayar` / `Dibayar`), `tanggal_dibayar` (default `tanggal_diproses` bila langsung `Dibayar`), dan `catatan` opsional ke `D10 Penggajian_Tukang`. |
| **4.3** | Edit Nominal/Catatan & Konfirmasi Pembayaran Gaji | `dtKoreksi_Bayar_Gaji`, `dtGaji_Tersimpan` (`D10`) | `dtKoreksi_Bayar_Gaji` (`D10`) | Akses khusus `Superadmin`:<br>1. Selama `status_bayar = Belum Dibayar`, dapat memperbarui `total_gaji` dan `catatan`.<br>2. Saat menandai `Dibayar`, memvalidasi `tanggal_dibayar >= tanggal_diproses` & `<= hari ini` (default hari ini bila dikosongkan), lalu mengunci record secara permanen (tidak dapat diubah atau dikembalikan ke `Belum Dibayar`). |
| **4.4** | Penerbitan Slip Gaji PDF & Rekap Tertunggak | `dtGaji_Tersimpan` (`D10`), `dtTukang_Aktif` (`D4`), `dtProyek_Selesai` (`D7`), `dtPelanggan` (`D3`) | `Slip_Gaji` (PDF), `Rekap_Gaji_Tukang` | Menghitung agregat `total_belum_dibayar` pada `D10`, menyajikan tabel rekap gaji beserta filter `status_bayar` kepada `Superadmin`, dan menyusun Slip Gaji PDF individual (`GAJ-XXXXXX`) lengkap dengan data tukang (`D4`), proyek (`D7`), serta nama pelanggan (`D3`). |
| **5.1** | Pemantauan Stok Minimum & Pre-Fill Kritis | `dtStok_Kritis` (`D2`) | `Notif_Stok_Minimum` | Membaca `D2 Material` dengan kondisi `stok_sisa <= batas_minimum`, menampilkan angka *badge* di *sidebar*, panel peringatan di *Dashboard* & `/pengadaan`, serta menyiapkan daftar item otomatis (`$initialItems`) ketika tombol `+ Buat Pengadaan Stok Kritis` (`?kritis=1`) diakses. |
| **5.2** | Pembuatan Pesanan Pengadaan ke Supplier | `Data_Pengadaan`, `dtSupplier_Valid` (`D13`) | `Data_Pengadaan` (`D11`), `dtDetail_Pengadaan` (`D12`) | Memvalidasi `supplier_id` terdaftar di `D13`, `tanggal_pesan <= hari ini`, dan item material terdaftar di `D2` secara `distinct` (`jumlah_pesan >= 1`, `harga_beli_satuan >= 0`), lalu membuat kode unik `PGD-XXXXXX` berstatus `Dipesan` ke `D11` dan rincian item ke `D12`. |
| **5.3** | Konfirmasi Penerimaan Barang & Update Stok/Harga | `Nota_Pengadaan`, `dtStatus_Pengadaan` (`D11`), `dtDetail_Pengadaan` (`D12`) | `dtStatus_Pengadaan` (`D11`), `dtUpdate_Stok_Harga_Beli` (`D2`), `Peringatan_Margin_Negatif` | Mengunci baris `D11` dan `D2` (`lockForUpdate()`) saat barang diterima: menolak PO berstatus `Diterima`/`Dibatalkan`, mengubah status menjadi `Diterima` dengan `tanggal_terima = hari ini`, menambah `stok_sisa` di `D2`, memperbarui `harga_beli` jika `> 0`, serta menampilkan `Peringatan_Margin_Negatif` kepada `Pengelola` bila `harga_beli > harga_jual`. |
| **5.4** | Pembatalan PO (`Superadmin`) & Cetak Daftar Pesanan PDF | `Aksi_Pembatalan`, `Data_Pengadaan` (`D11`), `dtStatus_Pengadaan` (`D11`), `dtDetail_Pengadaan` (`D12`), `dtSupplier_Valid` (`D13`) | `dtStatus_Pengadaan` (`D11`), `Daftar_Pesanan_Bahan` (PDF) | Menyediakan pembatalan PO yang masih berstatus `Dipesan` menjadi `Dibatalkan` khusus `Superadmin` (entri tetap tersimpan), serta menyusun dokumen PDF *Daftar Pesanan Pengadaan Bahan Baku* (`PGD-XXXXXX`) untuk `Supplier`. |
| **6.1** | Validasi Periode & Rekap Pemasukan Lunas / Piutang | `Filter_Periode_Laporan`, `dtTransaksi_Periode` (`D5`, `D7`), `dtPelanggan` (`D3`) | `Laporan_Penjualan_Lunas` | Akses khusus `Superadmin`. Memvalidasi `sampai >= dari` (default awal bulan s.d. hari ini), menjumlahkan dan merinci transaksi POS (`D5`) dan Borongan (`D7`) berstatus `Lunas` berdasarkan `tanggal_lunas`, serta menghitung total `Belum Lunas` sebagai piutang berjalan. |
| **6.2** | Rekap Pengadaan Diterima & Gaji Dibayar | `Filter_Periode_Laporan`, `dtPengadaan_Periode` (`D11`), `dtSupplier_Valid` (`D13`), `dtGaji_Periode` (`D10`), `dtTukang_Aktif` (`D4`), `dtProyek_Selesai` (`D7`) | `Laporan_Pengadaan_Diterima`, `Laporan_Gaji_Dibayar` | Merekap rincian & total PO `Diterima` berdasarkan `tanggal_terima` (dan total PO dipesan yang `!= Dibatalkan` berdasarkan `tanggal_pesan`), serta merekap rincian & total gaji `Dibayar` berdasarkan `tanggal_dibayar` pada rentang `[dari, sampai]` beserta kewajiban gaji `Belum Dibayar`. |
| **6.3** | Rekap Kondisi Sisa Stok Material | `dtStok_Semua_Material` (`D2`) | `Laporan_Stok_Material` | Mengambil seluruh daftar material dari `D2` terurut `kode_barang`, menghitung jumlah item berstatus `Kritis` (`stok_sisa <= batas_minimum`) maupun `Aman`. |
| **6.4** | Penyusunan Laporan Web & Ekspor Laporan PDF | `Filter_Periode_Laporan`, `Laporan_Penjualan_Lunas`, `Laporan_Pengadaan_Diterima`, `Laporan_Gaji_Dibayar`, `Laporan_Stok_Material` | `Laporan_Operasional` | Menggabungkan 4 kartu KPI dan 4 tabel rekap (Penjualan & Borongan Lunas, Sisa Stok Material, Pengadaan Bahan Diterima, dan Penggajian Tukang Dibayar) ke halaman Web `/laporan` serta berkas PDF siap unduh (*DomPDF*). |

---

## 3.3 Deskripsi Data & ER-Diagram

### 3.3.1 ER-Diagram Aplikasi ERPIDHO

```mermaid
erDiagram
    USERS {
        bigint id PK
        string kode_user UK
        string nama_lengkap
        string username UK
        string password
        string role
        string remember_token
        datetime created_at
        datetime updated_at
    }

    SUPPLIERS {
        bigint id PK
        string kode_supplier UK
        string nama_supplier
        string no_telepon
        string alamat
        string keterangan
        datetime created_at
        datetime updated_at
    }

    PELANGGANS {
        bigint id PK
        string kode_pelanggan UK
        string nama_pelanggan
        string no_telepon
        string alamat
        datetime created_at
        datetime updated_at
    }

    MATERIALS {
        bigint id PK
        string kode_barang UK
        string nama_barang
        string kategori
        string satuan
        bigint harga_beli
        bigint harga_jual
        int stok_sisa
        int batas_minimum
        datetime created_at
        datetime updated_at
    }

    KARYAWAN_TUKANGS {
        bigint id PK
        string kode_tukang UK
        string nama_tukang
        string no_telepon
        string status_karyawan
        datetime created_at
        datetime updated_at
    }

    TRANSAKSI_PENJUALANS {
        bigint id PK
        string kode_transaksi UK
        bigint pelanggan_id FK
        bigint user_id FK
        datetime tanggal
        boolean perlu_pengiriman
        bigint biaya_pengiriman
        bigint total_bayar
        string metode_bayar
        string status_pembayaran
        date tanggal_lunas
        datetime created_at
        datetime updated_at
    }

    DETAIL_PENJUALANS {
        bigint id PK
        bigint transaksi_penjualan_id FK
        bigint material_id FK
        int jumlah
        bigint harga_satuan
        bigint subtotal
        datetime created_at
        datetime updated_at
    }

    PESANAN_BORONGANS {
        bigint id PK
        string kode_borongan UK
        bigint pelanggan_id FK
        bigint user_id FK
        date tanggal_mulai
        date tanggal_target
        string lokasi_proyek
        bigint biaya_jasa
        bigint biaya_pengiriman
        bigint total_biaya
        string metode_bayar
        string status_pembayaran
        date tanggal_lunas
        string status_proyek
        datetime created_at
        datetime updated_at
    }

    DETAIL_BORONGANS {
        bigint id PK
        bigint pesanan_borongan_id FK
        bigint material_id FK
        int jumlah_material
        bigint harga_satuan
        bigint subtotal_material
        datetime created_at
        datetime updated_at
    }

    JADWAL_PENGIRIMEN {
        bigint id PK
        string kode_jadwal UK
        bigint transaksi_penjualan_id FK
        bigint pesanan_borongan_id FK
        string alamat_pengiriman
        date tanggal_kirim
        string jam_kirim
        bigint biaya_pengiriman
        string status_pengiriman
        string catatan_bentrok
        datetime created_at
        datetime updated_at
    }

    PENGGAJIAN_TUKANGS {
        bigint id PK
        string kode_gaji UK
        bigint karyawan_tukang_id FK
        bigint pesanan_borongan_id FK
        date tanggal_diproses
        date tanggal_dibayar
        bigint total_gaji
        string status_bayar
        text catatan
        datetime created_at
        datetime updated_at
    }

    PENGADAANS {
        bigint id PK
        string kode_pengadaan UK
        bigint user_id FK
        bigint supplier_id FK
        date tanggal_pesan
        date tanggal_terima
        bigint total_pengadaan
        string status_penerimaan
        datetime created_at
        datetime updated_at
    }

    DETAIL_PENGADAANS {
        bigint id PK
        bigint pengadaan_id FK
        bigint material_id FK
        int jumlah_pesan
        bigint harga_beli_satuan
        bigint subtotal
        datetime created_at
        datetime updated_at
    }

    USERS ||--o{ TRANSAKSI_PENJUALANS : "mencatat_penjualan"
    USERS ||--o{ PESANAN_BORONGANS : "mencatat_borongan"
    USERS ||--o{ PENGADAANS : "mencatat_pengadaan"

    PELANGGANS |o--o{ TRANSAKSI_PENJUALANS : "melakukan"
    PELANGGANS ||--o{ PESANAN_BORONGANS : "memesan"

    SUPPLIERS ||--o{ PENGADAANS : "memasok"

    TRANSAKSI_PENJUALANS ||--|{ DETAIL_PENJUALANS : "memuat"
    MATERIALS ||--o{ DETAIL_PENJUALANS : "tercatat_di"

    PESANAN_BORONGANS ||--|{ DETAIL_BORONGANS : "menggunakan"
    MATERIALS ||--o{ DETAIL_BORONGANS : "dialokasikan_ke"

    PENGADAANS ||--|{ DETAIL_PENGADAANS : "merinci"
    MATERIALS ||--o{ DETAIL_PENGADAANS : "dipesan_pada"

    TRANSAKSI_PENJUALANS ||--o| JADWAL_PENGIRIMEN : "dijadwalkan_kirim"
    PESANAN_BORONGANS ||--o| JADWAL_PENGIRIMEN : "diantar_via"

    PESANAN_BORONGANS ||--o{ PENGGAJIAN_TUKANGS : "menghasilkan"
    KARYAWAN_TUKANGS ||--o{ PENGGAJIAN_TUKANGS : "menerima"
```

**Versi Diagram Teks (ASCII) ERD untuk Validasi Cepat:**

```text
+-------------------------------------+       +------------------------------------------+       +-----------------------------------+
| pelanggans                          |       | users                                    |       | suppliers                         |
+-------------------------------------+       +------------------------------------------+       +-----------------------------------+
| PK id : bigint                      |       | PK id : bigint                           |       | PK id : bigint                    |
| UK kode_pelanggan : string          |       | UK kode_user : string                  |       | UK kode_supplier : string         |
|    nama_pelanggan, no_telepon,      |       |    nama_lengkap, username (UK),          |       |    nama_supplier, no_telepon,     |
|    alamat                           |       |    password, role, remember_token        |       |    alamat, keterangan             |
+---------+-------------------+-------+       +------+--------------------+--------------+       +-----------------+-----------------+
          |                   |                      |                    |              |                         |
     || (memesan)        |o (melakukan)     || (mencatat_borongan)        |              | (mencatat_pengadaan)    || (memasok)
          |                   |                      |         || (mencatat_penjualan)   |                         |
          v o{                v o{                   v o{                 v o{           v o{                      v o{
+-----------------------------------+     +---------------------------------------+     +-----------------------------------+
| pesanan_borongans                 |     | transaksi_penjualans                  |     | pengadaans                        |
+-----------------------------------+     +---------------------------------------+     +-----------------------------------+
| PK id : bigint                    |     | PK id : bigint                        |     | PK id : bigint                    |
| UK kode_borongan : string         |     | UK kode_transaksi : string            |     | UK kode_pengadaan : string        |
| FK pelanggan_id, user_id          |     | FK pelanggan_id (null), user_id       |     | FK user_id, supplier_id           |
|    tanggal_mulai, tanggal_target, |     |    tanggal, perlu_pengiriman,         |     |    tanggal_pesan, tanggal_terima, |
|    lokasi_proyek, biaya_jasa,     |     |    biaya_pengiriman, total_bayar,     |     |    total_pengadaan,               |
|    biaya_pengiriman, total_biaya, |     |    metode_bayar, status_pembayaran,   |     |    status_penerimaan              |
|    metode_bayar, status_pembayaran|     |    tanggal_lunas                      |     +-----------------+-----------------+
|    tanggal_lunas, status_proyek   |     +-------+-----------------------+-------+                       |
+---+---+-----------------------+---+             |                       |                               || (merinci)
    |   |                       |                 |                       |                               |
    |   |                       |            || (memuat)             || (dijadwalkan_kirim)               v |{
    |   |                       |                 |                       |             +-----------------------------------+
    |   |                       |                 v |{                    v o|          | detail_pengadaans                 |
    |   |                  || (diantar_via)  +--------------------------+-------------+ +-----------------------------------+
    |   |                       +----------> | jadwal_pengirimen                      | | PK id : bigint                    |
    |   |                                    +----------------------------------------+ | FK pengadaan_id, material_id      |
    |   |                                    | PK id : bigint | UK kode_jadwal        | |    jumlah_pesan,                  |
    |   |                                    | FK transaksi_penjualan_id (null)       | |    harga_beli_satuan, subtotal    |
    |   |                                    | FK pesanan_borongan_id (null)          | +-----------------+-----------------+
    |   |                                    |    alamat_pengiriman, tanggal_kirim,   |                   ^ o{
    |   |                                    |    jam_kirim, biaya_pengiriman,        |                   | (dipesan_pada)
    |   |                                    |    status_pengiriman, catatan_bentrok  |                   |
    |   |                                    +----------------------------------------+                   |
    |   |                                    +-----------------------------------+                        |
    |   +--- || (menggunakan) -------------> | detail_borongans                  |      +-----------------+-----------------+
    |                                        +-----------------------------------+      | materials                         |
    |                                        | PK id : bigint                    |      +-----------------------------------+
    |                                        | FK pesanan_borongan_id,material_id| <--- | PK id : bigint | UK kode_barang   |
    |                                        |    jumlah_material, harga_satuan, |      |    nama_barang, kategori, satuan, |
    |                                        |    subtotal_material              | <--- |    harga_beli, harga_jual,        |
    |                                        +-----------------------------------+  ||  |    stok_sisa, batas_minimum       |
    |                                        +-----------------------------------+  |   +-----------------------------------+
    |                                        | detail_penjualans                 | -+ (tercatat_di -> ||--o{)
    |                                        +-----------------------------------+
    |                                        | PK id : bigint | FK material_id   | (detail_borongans -> dialokasikan_ke ||--o{)
    |                                        | FK transaksi_penjualan_id         |
    |                                        |    jumlah, harga_satuan, subtotal |
    |                                        +-----------------------------------+
    |
    +--- || (menghasilkan) ---> o{ +-----------------------------------+ o{ <--- || (menerima) --- +-------------------------------+
                                   | penggajian_tukangs                |                            | karyawan_tukangs              |
                                   +-----------------------------------+                            +-------------------------------+
                                   | PK id, UK kode_gaji               |                            | PK id, UK kode_tukang         |
                                   | FK karyawan_tukang_id             |                            |    nama_tukang, no_telepon,   |
                                   | FK pesanan_borongan_id            |                            |    status_karyawan            |
                                   |    tanggal_diproses, total_gaji,  |                            +-------------------------------+
                                   |    tanggal_dibayar, status_bayar, |
                                   |    catatan                        |
                                   +-----------------------------------+

Keterangan Notasi Crow's Foot:
  ||--o{ : Satu wajib berelasi dengan nol atau banyak      |o--o{ : Nol/satu opsional berelasi dengan nol atau banyak
  ||--|{ : Satu wajib berelasi dengan satu atau banyak     ||--o| : Satu wajib berelasi dengan nol atau satu
```

> **Catatan Konvensi Skema:**
> 1. Seluruh tabel menggunakan *Surrogate Primary Key* `id` (`bigint`) dan kode unik bisnis `kode_*` (`UK`) sesuai standar Laravel.
> 2. Nama tabel fisik `jadwal_pengirimen` mengikuti konvensi jamak otomatis Laravel dari model `JadwalPengiriman` (kata berakhiran `-man`).
> 3. Pada `JADWAL_PENGIRIMEN`, secara logika relasi aktif bersifat **1-ke-0..1** (`hasOne`) dan *exclusive-OR* (hanya `transaksi_penjualan_id` atau `pesanan_borongan_id` yang terisi per baris). Apabila suatu jadwal dibatalkan (`Dibatalkan`), histori jadwal tetap tersimpan sementara pesanan induk dapat dijadwalkan ulang.

### 3.3.2 Deskripsi Tabel Entitas (Tabel 4 – Tabel 16)

#### Tabel 4. Entitas `users` (Pengguna)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_user` | String | `USR-XXX` (UK) | 10 | Unik (`USR-001` dst.) | - | Tidak |
| `nama_lengkap` | String | Huruf | 50 | `A..Z, a..z, spasi` | - | Tidak |
| `username` | String | Alfanumerik (UK) | 30 | `a..z, 0..9, _` (unik) | - | Tidak |
| `password` | Password | Hash String | 255 | Bcrypt Hash | - | Tidak |
| `role` | String | Teks | 15 | `Superadmin, Admin` | `Admin` | Tidak |
| `remember_token` | String | Token | 100 | Token sesi acak | `NULL` | Ya |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 5. Entitas `materials` (Material)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_barang` | String | `BRG-XXXX` (UK) | 10 | Unik (`BRG-0001` dst.) | - | Tidak |
| `nama_barang` | String | Alfanumerik | 100 | Semua karakter | - | Tidak |
| `kategori` | String | Teks | 30 | `Gipsum, PVC, Rangka, Aksesoris` | - | Tidak |
| `satuan` | String | Teks | 15 | `Lembar, Batang, Sak, Kotak` | - | Tidak |
| `harga_beli` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `harga_jual` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `stok_sisa` | Number | Integer | Int | `>= 0` | `0` | Tidak |
| `batas_minimum` | Number | Integer | Int | `>= 1` | `5` | Tidak |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 6. Entitas `pelanggans` (Pelanggan)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_pelanggan` | String | `PLG-XXXX` (UK) | 10 | Unik (`PLG-0001` dst.) | - | Tidak |
| `nama_pelanggan` | String | Huruf | 60 | `A..Z, a..z, spasi` | - | Tidak |
| `no_telepon` | String | Angka | 15 | `0..9, +` | `NULL` | Ya |
| `alamat` | String | Alfanumerik | 150 | Semua karakter | `NULL` | Ya |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 7. Entitas `karyawan_tukangs` (Karyawan Tukang)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_tukang` | String | `TKG-XXX` (UK) | 10 | Unik (`TKG-001` dst.) | - | Tidak |
| `nama_tukang` | String | Huruf | 60 | `A..Z, a..z, spasi` | - | Tidak |
| `no_telepon` | String | Angka | 15 | `0..9, +` | - | Tidak |
| `status_karyawan` | String | Teks | 20 | `Aktif, Nonaktif` | `Aktif` | Tidak |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 8. Entitas `suppliers` (Supplier)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_supplier` | String | `SUP-XXX` (UK) | 10 | Unik (`SUP-001` dst.) | - | Tidak |
| `nama_supplier` | String | Alfanumerik | 80 | Semua karakter | - | Tidak |
| `no_telepon` | String | Angka | 15 | `0..9, +` | `NULL` | Ya |
| `alamat` | String | Alfanumerik | 150 | Semua karakter | `NULL` | Ya |
| `keterangan` | String | Alfanumerik | 150 | Semua karakter | `NULL` | Ya |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 9. Entitas `transaksi_penjualans` (Transaksi Penjualan)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_transaksi` | String | `TRX-XXXXXX` (UK) | 15 | Unik (`TRX-000001` dst.) | - | Tidak |
| `pelanggan_id` | Integer | Referensi `pelanggans.id` (FK) | BigInt | `>= 1` (`nullOnDelete`) | `NULL` | Ya |
| `user_id` | Integer | Referensi `users.id` (FK) | BigInt | `>= 1` | - | Tidak |
| `tanggal` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Terindeks | Auto | Tidak |
| `perlu_pengiriman` | Boolean | `true / false` | 1 | `0, 1` | `false` | Tidak |
| `biaya_pengiriman` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `total_bayar` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `metode_bayar` | String | Teks | 15 | `Tunai, Transfer, QRIS` | `Tunai` | Tidak |
| `status_pembayaran` | String | Teks | 15 | `Lunas, Belum Lunas, Dibatalkan` | `Lunas` | Tidak |
| `tanggal_lunas` | Date | `YYYY-MM-DD` | - | `<= Hari ini` (terindeks) | `NULL` | Ya |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 10. Entitas `pesanan_borongans` (Pesanan Borongan)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_borongan` | String | `BRN-XXXXXX` (UK) | 15 | Unik (`BRN-000001` dst.) | - | Tidak |
| `pelanggan_id` | Integer | Referensi `pelanggans.id` (FK) | BigInt | `>= 1` | - | Tidak |
| `user_id` | Integer | Referensi `users.id` (FK) | BigInt | `>= 1` | - | Tidak |
| `tanggal_mulai` | Date | `YYYY-MM-DD` | - | `>= Hari ini` (terindeks) | - | Tidak |
| `tanggal_target` | Date | `YYYY-MM-DD` | - | `>= tanggal_mulai` | - | Tidak |
| `lokasi_proyek` | String | Alfanumerik | 150 | Semua karakter | - | Tidak |
| `biaya_jasa` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `biaya_pengiriman` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `total_biaya` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `metode_bayar` | String | Teks | 15 | `Tunai, Transfer, QRIS` | `Tunai` | Tidak |
| `status_pembayaran` | String | Teks | 15 | `Lunas, Belum Lunas, Dibatalkan` | `Belum Lunas` | Tidak |
| `tanggal_lunas` | Date | `YYYY-MM-DD` | - | `<= Hari ini` (terindeks) | `NULL` | Ya |
| `status_proyek` | String | Teks | 20 | `Menunggu, Berjalan, Selesai, Dibatalkan` | `Menunggu` | Tidak |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 11. Entitas `jadwal_pengirimen` (Jadwal Pengiriman)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_jadwal` | String | `JDW-XXXXXX` (UK) | 15 | Unik (`JDW-000001` dst.) | - | Tidak |
| `transaksi_penjualan_id` | Integer | Referensi `transaksi_penjualans.id` (FK) | BigInt | `>= 1` (`cascadeOnDelete`) | `NULL` | Ya |
| `pesanan_borongan_id` | Integer | Referensi `pesanan_borongans.id` (FK) | BigInt | `>= 1` (`cascadeOnDelete`) | `NULL` | Ya |
| `alamat_pengiriman` | String | Alfanumerik | 150 | Semua karakter | - | Tidak |
| `tanggal_kirim` | Date | `YYYY-MM-DD` | - | `>= Hari ini` (indeks komposit) | - | Tidak |
| `jam_kirim` | String | `HH:MM` | 5 | `00:00..23:59` (indeks komposit) | - | Tidak |
| `biaya_pengiriman` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `status_pengiriman` | String | Teks | 20 | `Terjadwal, Dikirim, Selesai, Dibatalkan` | `Terjadwal` | Tidak |
| `catatan_bentrok` | String | Alfanumerik | 255 | Ringkasan selisih ≤ 1 jam | `NULL` | Ya |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 12. Entitas `penggajian_tukangs` (Penggajian Tukang)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_gaji` | String | `GAJ-XXXXXX` (UK) | 15 | Unik (`GAJ-000001` dst.) | - | Tidak |
| `karyawan_tukang_id` | Integer | Referensi `karyawan_tukangs.id` (FK) | BigInt | `>= 1` (tukang `Aktif`) | - | Tidak |
| `pesanan_borongan_id` | Integer | Referensi `pesanan_borongans.id` (FK) | BigInt | `>= 1` (proyek `Selesai`) | - | Tidak |
| `tanggal_diproses` | Date | `YYYY-MM-DD` | - | `<= Hari ini` (terindeks) | - | Tidak |
| `tanggal_dibayar` | Date | `YYYY-MM-DD` | - | `>= tanggal_diproses` & `<= Hari ini` (terindeks) | `NULL` | Ya |
| `total_gaji` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `status_bayar` | String | Teks | 15 | `Belum Dibayar, Dibayar` | `Belum Dibayar` | Tidak |
| `catatan` | Text | Alfanumerik | - | Catatan upah/lembur/kasbon | `NULL` | Ya |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 13. Entitas `pengadaans` (Pengadaan)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `kode_pengadaan` | String | `PGD-XXXXXX` (UK) | 15 | Unik (`PGD-000001` dst.) | - | Tidak |
| `user_id` | Integer | Referensi `users.id` (FK) | BigInt | `>= 1` | - | Tidak |
| `supplier_id` | Integer | Referensi `suppliers.id` (FK) | BigInt | `>= 1` | - | Tidak |
| `tanggal_pesan` | Date | `YYYY-MM-DD` | - | `<= Hari ini` (terindeks) | - | Tidak |
| `tanggal_terima` | Date | `YYYY-MM-DD` | - | `<= Hari ini` | `NULL` | Ya |
| `total_pengadaan` | Number | Rupiah (IDR) | BigInt | `>= 0` | `0` | Tidak |
| `status_penerimaan` | String | Teks | 15 | `Dipesan, Diterima, Dibatalkan` | `Dipesan` | Tidak |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 14. R1: Relasi `detail_penjualans` (Detail Penjualan)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `transaksi_penjualan_id` | Integer | Referensi `transaksi_penjualans.id` (FK) | BigInt | `>= 1` (`cascadeOnDelete`) | - | Tidak |
| `material_id` | Integer | Referensi `materials.id` (FK) | BigInt | `>= 1` (`distinct` per transaksi) | - | Tidak |
| `jumlah` | Number | Integer | Int | `>= 1` | - | Tidak |
| `harga_satuan` | Number | Rupiah (IDR) | BigInt | `>= 0` | - | Tidak |
| `subtotal` | Number | Rupiah (IDR) | BigInt | `>= 0` | - | Tidak |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 15. R2: Relasi `detail_borongans` (Detail Borongan)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `pesanan_borongan_id` | Integer | Referensi `pesanan_borongans.id` (FK) | BigInt | `>= 1` (`cascadeOnDelete`) | - | Tidak |
| `material_id` | Integer | Referensi `materials.id` (FK) | BigInt | `>= 1` (`distinct` per pesanan) | - | Tidak |
| `jumlah_material` | Number | Integer | Int | `>= 1` | - | Tidak |
| `harga_satuan` | Number | Rupiah (IDR) | BigInt | `>= 0` (*snapshot* harga jual) | - | Tidak |
| `subtotal_material` | Number | Rupiah (IDR) | BigInt | `>= 0` | - | Tidak |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

#### Tabel 16. R3: Relasi `detail_pengadaans` (Detail Pengadaan)
| Atribut | Representasi | Unit/Format | Presisi | Range | Default | Null |
| :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| `id` | Integer | Auto Increment (PK) | BigInt | `>= 1` | Auto | Tidak |
| `pengadaan_id` | Integer | Referensi `pengadaans.id` (FK) | BigInt | `>= 1` (`cascadeOnDelete`) | - | Tidak |
| `material_id` | Integer | Referensi `materials.id` (FK) | BigInt | `>= 1` (`distinct` per PO) | - | Tidak |
| `jumlah_pesan` | Number | Integer | Int | `>= 1` | - | Tidak |
| `harga_beli_satuan` | Number | Rupiah (IDR) | BigInt | `>= 0` | - | Tidak |
| `subtotal` | Number | Rupiah (IDR) | BigInt | `>= 0` | - | Tidak |
| `created_at`, `updated_at` | DateTime | `YYYY-MM-DD HH:MM:SS` | - | Timestamp sistem | Auto | Ya |

---

## 3.4 Deskripsi Kebutuhan Non-Fungsional

**Tabel 17. Deskripsi Kebutuhan Non-Fungsional**

| Kriteria Kebutuhan | Tuntutan Kebutuhan |
| :--- | :--- |
| **Performansi** | • Sistem dapat beroperasi 24 jam penuh melalui jaringan internet.<br>• Pemuatan halaman dan pemrosesan transaksi kasir serta pemantauan stok berjalan ringan dan cepat. |
| **Batas Memori** | • Aplikasi web dirancang ringan (*lightweight*) sehingga berjalan lancar pada perangkat *smartphone* maupun komputer dengan RAM minimal 2 GB. |
| **Modus Operasi** | • **Level `Superadmin`:** Hak akses penuh atas data master sensitif (`Material`, `Tukang`, `Supplier`, `Pengguna`), transaksi POS, pesanan borongan, jadwal pengiriman, verifikasi proyek `Selesai`, penggajian & edit nominal gaji tukang, koreksi status `Lunas → Belum Lunas`, pembatalan (`Dibatalkan`), pengadaan bahan, serta Laporan Operasional.<br>• **Level `Admin`:** Hak akses operasional harian untuk mencatat transaksi POS, pesanan borongan, data pelanggan, melihat daftar material, pengadaan & penerimaan barang, serta jadwal pengiriman (tanpa akses ubah master sensitif, verifikasi proyek `Selesai`, pembatalan transaksi/PO/jadwal, koreksi `Lunas`, penggajian, atau laporan keuangan).<br>• Login dibatasi *rate limiting* maksimal 10 percobaan per menit dan seluruh aksi krusial dilindungi modal konfirmasi interaktif. |
| **Adaptasi Situs** | • Antarmuka *web responsive* kompatibel pada peramban modern desktop maupun mobile (Chrome, Firefox, Edge, Safari) tanpa instalasi aplikasi *native*. |
| **Ergonomi** | • Tampilan sederhana, bersih, dan intuitif agar mudah dioperasikan pengelola toko. |
| **Portabilitas (Lokasi)** | • Dapat diakses fleksibel dari lokasi mana saja via internet (kasir toko maupun *smartphone* di lapangan). |
| **Safety** | • Pembatasan hak akses berbasis peran, proteksi CSRF, kunci status satu arah (`Selesai`, `Diterima`, `Dibayar`, `Dibatalkan`), pemulihan stok atomik saat pembatalan, serta pencadangan (*backup*) basis data berkala. |
| **Reliabilitas / Kehandalan** | • Konsistensi pemotongan dan pemulihan stok otomatis (`lockForUpdate()`), perhitungan ulang total di *server*, dan validasi tanggal ketat agar bebas selisih rekapitulasi. |

## 3.5 Atribut Kualitas Perangkat Lunak
1. **Keandalan:** Pemotongan dan pemulihan stok atomik pada `StokService`, validasi input ketat, kunci status satu arah, dan konfirmasi modal global.
2. **Ketersediaan:** Layanan tersedia 24 jam pada infrastruktur Cloud VPS dan *database server*.
3. **Keamanan:** Enkripsi Bcrypt pada kata sandi, pemisahan peran `Superadmin`/`Admin`, SSL (HTTPS), *rate limiting* login 10/menit, CSRF, dan proteksi XSS/SQL Injection.
4. **Kemerawatan (*Maintainability*):** Arsitektur modular Laravel MVC + `StokService` yang terverifikasi oleh **34 *automated tests* PHPUnit (218 *assertions*)**.
5. **Kepemindahan (*Portability*):** Skema migrasi portabel yang berjalan lokal di **SQLite** dan siap dipindahkan ke **Supabase PostgreSQL** melalui konfigurasi `.env`.

## 3.6 Batasan Perancangan
Sistem ERPIDHO diimplementasikan menggunakan **PHP 8.5**, *framework* **Laravel 13**, **HTML5**, **Tailwind CSS v4**, **Alpine.js**, dan **Vite** untuk antarmuka responsif, **`barryvdh/laravel-dompdf`** untuk pembuatan 5 dokumen cetak PDF (*Nota Penjualan*, *Nota Borongan*, *Slip Gaji*, *Daftar Pesanan Bahan*, dan *Laporan Operasional*), serta basis data relasional portabel (**SQLite / Supabase PostgreSQL**) pada infrastruktur **Cloud VPS Ubuntu Server**.

---

# BAB IV
# PERANCANGAN ANTARMUKA

## 4.1 Ruang Lingkup dan Kebutuhan Antarmuka
Antarmuka Sistem Informasi Enterprise **ERPIDHO** dirancang sebagai **Aplikasi Web Responsif (*Responsive Web Application*)** untuk mendukung operasional harian Usaha Ridho Gipsum, baik melalui komputer kasir di toko maupun *smartphone* pengelola saat berada di lapangan. Berdasarkan pemetaan area fungsional pada Bab II dan kebutuhan fungsional (`FR-01`–`FR-06`) pada Bab III, ruang lingkup antarmuka mencakup enam kelompok modul berikut:

1. **Autentikasi & Data Master (`FR-01`):** Halaman masuk (*login*) berbasis `username` dan kata sandi (dengan kotak akun demo otomatis disembunyikan di luar lingkungan lokal via `@if (app()->isLocal())`) serta manajemen data master *Material* (`BRG-XXXX`), *Pelanggan* (`PLG-XXXX`), *Karyawan Tukang* (`TKG-XXX`), *Supplier* (`SUP-XXX`), dan *Pengguna Sistem* (`USR-XXX`). Peran `Superadmin` memiliki akses CRUD penuh, sedangkan `Admin` mengelola `Pelanggan` dan mengakses daftar `Material` secara *read-only*.
2. **Penjualan Langsung (POS) & Pesanan Paket Borongan (`FR-02`):** Antarmuka pencatatan transaksi pembelian material eceran (`TRX-XXXXXX`) dan pesanan paket proyek pemasangan borongan (`BRN-XXXXXX`, mencakup material, `biaya_jasa`, dan `biaya_pengiriman`), form dinamis multi-item (`distinct`), halaman detail untuk pembaruan status pelunasan dan progres proyek, fitur pembatalan non-destruktif (`Dibatalkan`) khusus `Superadmin`, serta pengunduhan Nota PDF.
3. **Penjadwalan Pengiriman (`FR-03`):** Antarmuka pembuatan jadwal antar barang/tukang (`JDW-XXXXXX`) dari transaksi POS beropsi antar atau pesanan borongan aktif, lengkap dengan deteksi bentrok waktu dua tingkat, pembaruan status pengiriman bertahap (`Terjadwal → Dikirim → Selesai`), serta pembatalan jadwal khusus `Superadmin`.
4. **Penggajian Tukang (`FR-04`):** Antarmuka khusus `Superadmin` (`/penggajian`) untuk menugaskan tukang berstatus `Aktif` secara langsung pada proyek borongan yang **telah diverifikasi berstatus `Selesai`**, mengisi nominal `total_gaji` manual dan `catatan` opsional, mengoreksi nominal gaji via **`Ubah Nominal`** selama berstatus `Belum Dibayar`, mengonfirmasi pembayaran (`Dibayar` dengan validasi kronologis `tanggal_dibayar >= tanggal_diproses`), dan mengunduh Slip Gaji PDF individual.
5. **Pengadaan Bahan & Pemantauan Stok (`FR-05`):** Antarmuka pemantauan peringatan dini batas stok minimum (*reorder point*), pengadaan bahan baku ke `Supplier` (`/pengadaan`) dengan tombol pintas *pre-fill* stok kritis, konfirmasi barang diterima (+ stok atomik dan pembaruan `harga_beli` beserta peringatan margin negatif), pembatalan PO `Dipesan` khusus `Superadmin`, serta ekspor PDF Daftar Pesanan Bahan.
6. **Dashboard & Pelaporan Operasional (`FR-06`):** Antarmuka ringkasan KPI harian pada `/dashboard`, filter periode tanggal pada `/laporan` (`sampai >= dari`), 4 kartu KPI utama, 4 tabel rekap berbasis kas & realisasi (*Penjualan & Borongan Lunas*, *Sisa Stok Material*, *Pengadaan Bahan Diterima*, dan *Penggajian Tukang Dibayar*), serta ekspor Laporan Operasional PDF.

Sesuai batasan ruang lingkup proyek pada Bab I (Bagian 1.3), antarmuka **tidak** mencakup aplikasi *mobile native* (Android APK / iOS), absensi digital/cuti/lembur karyawan toko, maupun modul otomasi pemasaran (*marketing automation* / promosi).

## 4.2 Sistem Desain dan Standar Visual
Sistem desain antarmuka ERPIDHO dibangun menggunakan **Tailwind CSS v4** dan **Alpine.js** agar ringan dijalankan pada perangkat dengan kapasitas RAM minimal 2 GB tanpa mengorbankan keterbacaan data maupun kecepatan interaksi.

1. **Tipografi dan Hierarki Data:**
   - **Antarmuka Web:** Menggunakan jenis huruf utama **`Instrument Sans`** (bobot `400`, `500`, `600`, dan `700`) untuk kejelasan label formulir, nama material, dan nominal transaksi, dipadukan dengan font *monospace* (`font-mono`) pada seluruh kode referensi sistem (`USR-`, `BRG-`, `PLG-`, `TKG-`, `SUP-`, `TRX-`, `BRN-`, `JDW-`, `GAJ-`, `PGD-`).
   - **Dokumen Cetak PDF:** Menggunakan font **`DejaVu Sans`** pada templat *DomPDF* (`resources/views/pdf/layout.blade.php`) agar format mata uang Rupiah (`Rp`) dan bingkai tabel tercetak konsisten di semua sistem operasi.
   - **Hierarki Informasi:** Judul halaman diletakkan pada *header* atas (`sticky top-0`) bersama tombol aksi cepat, diikuti oleh *grid* kartu ringkasan KPI di bagian atas, bilah pencarian/filter di tengah, dan tabel data maupun formulir terstruktur di area utama.
2. **Palet Warna dan Makna Semantik (*Badge*):**
   - **Navigasi & Latar:** *Sidebar* gelap **`Slate-900` (`#0F172A`)** dipadukan dengan latar konten netral **`Slate-50` (`#F8FAFC`)** dan kartu konten **`White` (`#FFFFFF`)** berbatas garis tipis `Slate-200` untuk menjaga keterbacaan kontras tinggi.
   - **Warna Aksen Utama:** **`Amber-500` (`#F59E0B`)** digunakan sebagai identitas merek (*badge* logo `RG`), penanda menu aktif pada *sidebar*, serta tombol aksi utama (*Call-to-Action*).
   - **Warna Status Semantik (`components/badge.blade.php`):**
     - **Hijau (*Emerald*):** Status tuntas atau kondisi aman (`Lunas`, `Selesai`, `Diterima`, `Dibayar`, `Stok Aman`, `Aktif`).
     - **Kuning (*Amber*):** Status menunggu atau kewajiban tertunda (`Menunggu`, `Belum Lunas`, `Terjadwal`, `Dipesan`, `Belum Dibayar`).
     - **Biru (*Sky*):** Status aktivitas sedang berjalan (`Berjalan`, `Dikirim` / *Dalam Pengiriman*).
     - **Merah (*Rose*):** Peringatan stok kritis (`Stok Kritis`), status pembatalan permanen (`Dibatalkan`), maupun tombol aksi destruktif (`Hapus` / `Batalkan`).
3. **Dashboarding dan Responsivitas:**
   - Pada layar *desktop* (`lg`), bilah navigasi samping tampil permanen di sisi kiri dengan pengelompokan menu berdasarkan peran (`Utama`, `Penjualan & Operasional`, `Data Master`, dan bagian **`Khusus Superadmin`**), disertai tombol *header* `+ Transaksi Kasir` dan `+ Pesanan Borongan`.
   - Pada layar *smartphone*, navigasi bertransformasi menjadi *slide-over drawer* melalui tombol menu di kiri atas, disertai dua tombol akses cepat **`+ Kasir (POS)`** dan **`+ Borongan`** tepat di puncak *Dashboard* agar mudah dijangkau pengelola saat berada di lapangan.

> **[Ruang Screenshot 4.2a — Halaman Login Aplikasi (`GET /login`)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Halaman masuk menampilkan logo `RG`, input `username`, `password`, opsi *Ingat saya*, serta kotak demo lokal (`superadmin` / `admin`).
> - **Saran Keterangan:** *Tampilan Halaman Login ERPIDHO.*

> **[Ruang Screenshot 4.2b — Halaman Dashboard `Superadmin` Versi Desktop (`GET /dashboard`)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Login sebagai `superadmin` pada layar desktop memperlihatkan *sidebar* `Slate-900` lengkap, tombol cepat `+ Transaksi Kasir` & `+ Pesanan Borongan`, 4 kartu KPI (*Pemasukan Lunas Hari Ini* + *Piutang Belum Lunas*, *Peringatan Stok Minimum* beserta *badge* merah di *sidebar*, *Proyek Borongan Aktif*, *Gaji Tukang Belum Dibayar*), daftar *Peringatan Dini Stok Minimum*, *Jadwal Pengiriman Terdekat*, dan *Transaksi Penjualan Langsung Terbaru*.
> - **Saran Keterangan:** *Tampilan Dashboard Operasional Peran Superadmin (Desktop).*

> **[Ruang Screenshot 4.2c — Halaman Dashboard Versi Mobile (~390px)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Mode *device toolbar* ~390px pada Chrome DevTools memperlihatkan tombol cepat `+ Kasir (POS)` & `+ Borongan` di bagian atas serta tampilan *slide-over drawer* navigasi *mobile*.
> - **Saran Keterangan:** *Tampilan Responsif Dashboard ERPIDHO pada Layar Smartphone.*

## 4.3 User Flow Proses Bisnis Utama

Seluruh alur interaksi pengguna (*user flow*) pada **ERPIDHO** mengikuti pengelompokan kebutuhan fungsional **`FR-01`–`FR-06`** (`4.3.1`–`4.3.7`) beserta cabang validasi hak akses (`Superadmin` vs. `Admin`), pemotongan/pemulihan stok, modal konfirmasi global, dan ekspor dokumen PDF sebagai berikut.

### 4.3.1 Autentikasi & Pengelolaan Data Master (`FR-01`)
Pengguna masuk melalui `/login` (`username`, `password`, dan opsi *Ingat saya*) yang dilindungi *rate limiter* `10/menit` → Jika valid, sesi diregenerasi dan pengguna masuk `/dashboard` dengan *sidebar* sesuai perannya (`Superadmin` atau `Admin`). Selanjutnya pengguna melalui urutan keputusan biner untuk mengelola **Data Master** sesuai hak aksesnya (`Pelanggan` dan *read-only* `Material` untuk `Admin`; CRUD penuh `Material`, `Karyawan Tukang`, `Supplier`, dan `Pengguna Sistem` khusus `Superadmin`), dengan pengecekan relasi/akun aktif pada aksi **Hapus**, hingga **Selesai**.

```mermaid
flowchart TD
    Start(["Mulai: Buka /login"]) --> FormLogin["Isi username, password, dan opsi Ingat saya"]
    FormLogin --> RateLimit{"Percobaan <= 10 kali per menit?"}
    RateLimit -->|"Tidak"| Err429["Tampilkan blokir sementara HTTP 429"]
    Err429 --> Selesai(["Selesai"])
    RateLimit -->|"Ya"| CekKred{"Kredensial & Bcrypt valid?"}
    CekKred -->|"Tidak"| ErrLogin["Tampilkan galat validasi pada /login"]
    ErrLogin --> FormLogin
    CekKred -->|"Ya"| RegenSesi["Regenerasi sesi & muat peran user"]

    RegenSesi --> Dash["Masuk /dashboard dengan sidebar sesuai peran"]
    Dash --> TanyaMaster{"Kelola Data Master?"}
    TanyaMaster -->|"Tidak"| Selesai
    TanyaMaster -->|"Ya"| TanyaPlg{"Pilih Data Pelanggan?"}

    TanyaPlg -->|"Ya"| BukaPlg["Buka /pelanggans untuk Cari / Kelola Pelanggan"]
    BukaPlg --> PilihHapus

    TanyaPlg -->|"Tidak"| TanyaMat{"Pilih Data Material?"}
    TanyaMat -->|"Ya"| CekAksesMat{"Peran Superadmin?"}
    CekAksesMat -->|"Ya"| BukaMatSup["Buka /materials akses penuh CRUD"]
    BukaMatSup --> PilihHapus
    CekAksesMat -->|"Tidak"| ReadMat["Buka /materials hanya lihat & filter stok"]
    ReadMat --> TanyaMutasiMat{"Akses rute mutasi material?"}
    TanyaMutasiMat -->|"Ya"| Tolak403["Ditolak HTTP 403 Forbidden"]
    Tolak403 --> Selesai
    TanyaMutasiMat -->|"Tidak"| Selesai

    TanyaMat -->|"Tidak"| CekSupMenu{"Peran Superadmin untuk Tukang / Supplier / Pengguna?"}
    CekSupMenu -->|"Tidak"| Tolak403
    CekSupMenu -->|"Ya"| BukaSup["Buka /tukangs, /suppliers, atau /pengguna"]
    BukaSup --> PilihHapus

    PilihHapus{"Pilih aksi Hapus?"}
    PilihHapus -->|"Tidak"| FormMaster["Isi form Tambah / Ubah, validasi unik & simpan data"]
    FormMaster --> Selesai
    PilihHapus -->|"Ya"| ModalHapus["Konfirmasi pada Modal Global Hapus"]
    ModalHapus --> CekRelasi{"Ada relasi transaksi atau akun sendiri?"}
    CekRelasi -->|"Ya"| TolakHapus["Tolak hapus & tampilkan galat relasi"]
    TolakHapus --> Selesai
    CekRelasi -->|"Tidak"| HapusSukses["Hapus record master & tampilkan sukses"]
    HapusSukses --> Selesai
```

**Versi Diagram Teks (ASCII) 4.3.1:**

```text
( Mulai: Buka /login )
  |
  v
[ Isi username, password, dan opsi Ingat saya ] <-------------------+
  |                                                                 |
  v                                                                 |
{ Percobaan <= 10 kali per menit? } --[Tidak]--> [ Blokir HTTP 429 ]|-------> ( Selesai )
  | [Ya]                                                            |           ^   ^   ^
  v                                                                 |           |   |   |
{ Kredensial & Bcrypt valid? } -------[Tidak]--> [ Galat di /login ]+           |   |   |
  | [Ya]                                                                        |   |   |
  v                                                                             |   |   |
[ Regenerasi sesi & muat peran user ] -> [ Masuk /dashboard sesuai peran ]      |   |   |
  |                                                                             |   |   |
  v                                                                             |   |   |
{ Kelola Data Master? } --------[Tidak]-----------------------------------------+   |   |
  | [Ya]                                                                            |   |
  v                                                                                 |   |
{ Pilih Data Pelanggan? } ------[Ya]---> [ Buka /pelanggans ] ----+                 |   |
  | [Tidak]                                                       |                 |   |
  v                                                               v                 |   |
{ Pilih Data Material? } -------[Ya]---> { Peran Superadmin? }    |                 |   |
  | [Tidak]                                | [Ya]                 |                 |   |
  |                                        v                      |                 |   |
  |                                      [ /materials CRUD ] -----+                 |   |
  |                                        | [Tidak]              |                 |   |
  |                                        v                      |                 |   |
  |                                      [ /materials read-only ] |                 |   |
  |                                        |                      |                 |   |
  |                                        v                      |                 |   |
  |                                      { Akses rute mutasi? } --|---[Tidak]-------+   |
  |                                        | [Ya]                 |                     |
  |                                        v                      |                     |
  |                                      [ HTTP 403 Forbidden ] --|---------------------+
  v                                                               |                     |
{ Peran Superadmin untuk Tukang/Supplier/Pengguna? } --[Tidak]----|---------------------+
  | [Ya]                                                          |                     |
  v                                                               v                     |
[ Buka /tukangs, /suppliers, atau /pengguna ] ---------> { Pilih aksi Hapus? }          |
                                                           | [Tidak] -> [ Simpan Data ]-+
                                                           | [Ya]                       |
                                                           v                            |
                                                         [ Modal Global Hapus ]         |
                                                           |                            |
                                                           v                            |
                                                         { Ada relasi / akun sendiri? } |
                                                           |--[Ya]----> [ Tolak Hapus ]-+
                                                           +--[Tidak]-> [ Hapus Sukses ]+
```

### 4.3.2 Penjualan Langsung / POS (`FR-02`)
Buka **Penjualan Langsung (POS)** (`/penjualan`) → Klik **`+ Transaksi Baru`** (`/penjualan/create`) → Pilih *Pelanggan Umum*, pelanggan terdaftar, atau **`+ Pelanggan Baru`** secara *inline* → Tambahkan baris material unik (`distinct`) & `jumlah` → Centang *"Perlu Pengiriman?"* & isi `biaya_pengiriman` bila diantar → Pilih `metode_bayar`, `status_pembayaran` (`Lunas`/`Belum Lunas`), & `tanggal_lunas` → Simpan (stok terpotong atomik) → Pada halaman detail (`/penjualan/{id}`), pengguna melalui urutan pertanyaan keputusan untuk **Unduh Nota PDF**, **Jadwalkan Pengiriman**, **Ubah Status Pembayaran**, atau **Batalkan Transaksi** (khusus `Superadmin`) hingga **Selesai**.

```mermaid
flowchart TD
    Start(["Mulai: Buka /penjualan"]) --> FormPOS["Klik + Transaksi Baru /penjualan/create"]
    FormPOS --> CekPlgBaru{"Tambah Pelanggan Baru inline?"}
    CekPlgBaru -->|"Ya"| SetBaru["Isi nama_pelanggan_baru, telepon, alamat"]
    CekPlgBaru -->|"Tidak"| CekPlgAda{"Pilih pelanggan terdaftar?"}
    CekPlgAda -->|"Ya"| SetAda["Pilih pelanggan_id dari dropdown"]
    CekPlgAda -->|"Tidak"| SetUmum["Kosongkan sebagai Pelanggan Umum"]

    SetBaru --> PilihItem["Tambah baris material unik & jumlah"]
    SetAda --> PilihItem
    SetUmum --> PilihItem

    PilihItem --> OpsiKirim{"Centang Perlu Pengiriman?"}
    OpsiKirim -->|"Ya"| IsiOngkir["Isi biaya_pengiriman >= 0"]
    OpsiKirim -->|"Tidak"| NolOngkir["Set biaya_pengiriman = 0"]

    IsiOngkir --> IsiBayar["Pilih metode_bayar, status Lunas/Belum Lunas, tanggal_lunas & Simpan"]
    NolOngkir --> IsiBayar

    IsiBayar --> ValPOS{"Material distinct & stok mencukupi?"}
    ValPOS -->|"Tidak"| BalikForm["Tampilkan galat & pertahankan old input"]
    BalikForm --> PilihItem
    ValPOS -->|"Ya"| DetailPOS["Buat TRX-XXXXXX, potong stok atomik & buka /penjualan/id"]

    DetailPOS --> TanyaNota{"Unduh Nota Penjualan PDF?"}
    TanyaNota -->|"Ya"| PDFPOS["Unduh Nota Penjualan PDF"]
    PDFPOS --> TanyaKirim
    TanyaNota -->|"Tidak"| TanyaKirim{"Jadwalkan pengiriman sekarang?"}

    TanyaKirim -->|"Ya"| CekSyaratKirim{"Perlu kirim, aktif & belum terjadwal?"}
    CekSyaratKirim -->|"Ya"| GoKirim["Buka /pengiriman/create untuk transaksi ini"]
    GoKirim --> Selesai(["Selesai"])
    CekSyaratKirim -->|"Tidak"| TanyaBayar
    TanyaKirim -->|"Tidak"| TanyaBayar{"Ubah status pembayaran?"}

    TanyaBayar -->|"Ya"| CekBelumLunas{"Status saat ini Belum Lunas?"}
    CekBelumLunas -->|"Ya"| ModalLunas["Konfirmasi modal + tanggal_lunas <= hari ini -> Lunas"]
    ModalLunas --> TanyaBatal
    CekBelumLunas -->|"Tidak"| CekRev{"Peran Superadmin?"}
    CekRev -->|"Ya"| ModalRev["Konfirmasi modal -> Belum Lunas & tanggal_lunas NULL"]
    ModalRev --> TanyaBatal
    CekRev -->|"Tidak"| TanyaBatal

    TanyaBayar -->|"Tidak"| TanyaBatal{"Batalkan transaksi POS?"}
    TanyaBatal -->|"Ya"| CekBatal{"Peran Superadmin & status belum Dibatalkan?"}
    CekBatal -->|"Ya"| ModalBatal["Konfirmasi modal -> Status Dibatalkan, pulihkan stok & batalkan jadwal D9"]
    ModalBatal --> Selesai
    CekBatal -->|"Tidak"| Selesai
    TanyaBatal -->|"Tidak"| Selesai
```

**Versi Diagram Teks (ASCII) 4.3.2:**

```text
( Mulai: Buka /penjualan ) -> [ Klik + Transaksi Baru /penjualan/create ]
  |
  v
{ Tambah Pelanggan Baru inline? } --[Ya]--> [ Isi nama_pelanggan_baru, telepon, alamat ] --+
  | [Tidak]                                                                                |
  v                                                                                        v
{ Pilih pelanggan terdaftar? } -----[Ya]--> [ Pilih pelanggan_id ] ----------------------> [ Tambah baris material unik & jumlah ] <--+
  | [Tidak]                                                                                ^                                          |
  +---------------------------------------> [ Kosongkan: Pelanggan Umum ] -----------------+                                          |
  |                                                                                                                                   |
  v                                                                                                                                   |
{ Centang Perlu Pengiriman? } --[Ya]----> [ Isi biaya_pengiriman >= 0 ] ---+                                                          |
  | [Tidak]                                                                v                                                          |
  +-----------------------------[Tidak]--> [ Set biaya_pengiriman = 0 ] -> [ Isi metode_bayar, status, tanggal_lunas & Simpan ]       |
                                                                             |                                                        |
                                                                             v                                                        |
                                                                           { Material distinct & stok cukup? } --[Tidak]-> [ Galat ]--+
                                                                             | [Ya]
                                                                             v
                                                                           [ Buat TRX-XXXXXX, potong stok & buka /penjualan/id ]
                                                                             |
  +--------------------------------------------------------------------------+
  v
{ Unduh Nota Penjualan PDF? } --------[Ya]--> [ Unduh Nota Penjualan PDF ] ------+
  | [Tidak] <--------------------------------------------------------------------+
  v
{ Jadwalkan pengiriman sekarang? } ---[Ya]--> { Perlu kirim, aktif & blm ada? } --[Ya]--> [ Buka /pengiriman/create ] --> ( Selesai )
  | [Tidak]                                     | [Tidak]                                                                     ^
  +<--------------------------------------------+                                                                             |
  v                                                                                                                           |
{ Ubah status pembayaran? } ----------[Ya]--> { Status saat ini Belum Lunas? } --[Ya]--> [ Modal + tanggal_lunas -> Lunas ] --+     |
  | [Tidak]                                     | [Tidak] -> { Peran Superadmin? } --[Ya]--> [ Modal -> Belum Lunas ] --------+     |
  |                                                            | [Tidak]                                                      |     |
  +<-----------------------------------------------------------+<-------------------------------------------------------------+     |
  v                                                                                                                                 |
{ Batalkan transaksi POS? } ----------[Ya]--> { Superadmin & belum Dibatalkan? } --[Ya]--> [ Modal -> Dibatalkan, pulihkan ] -> ( Selesai )
  | [Tidak]                                     | [Tidak]                                                                           ^
  +---------------------------------------------+-----------------------------------------------------------------------------------+
```

### 4.3.3 Pesanan Paket Borongan (`FR-02`)
Buka **Pesanan Borongan** (`/borongan`) → Klik **`+ Pesanan Borongan`** (`/borongan/create`) → Pilih pelanggan atau **`+ Pelanggan Baru`** (wajib diisi) → Isi `tanggal_mulai`, `tanggal_target`, `lokasi_proyek`, `biaya_jasa`, `biaya_pengiriman`, pembayaran, dan alokasi material unik (`distinct`) → Simpan (status `Menunggu`, stok terpotong atomik) → Pada halaman detail (`/borongan/{id}`), pengguna melalui urutan pertanyaan keputusan untuk **Unduh Nota PDF**, **Jadwalkan Pengiriman**, **Ubah Status Pembayaran**, **Perbarui Status Proyek** (`Berjalan` / `Selesai` khusus `Superadmin`), atau **Batalkan Borongan** (khusus `Superadmin`) hingga **Selesai**.

```mermaid
flowchart TD
    Start(["Mulai: Buka /borongan"]) --> FormBrn["Klik + Pesanan Borongan /borongan/create"]
    FormBrn --> CekPlgBrn{"Tambah Pelanggan Baru inline?"}
    CekPlgBrn -->|"Ya"| PlgBaruBrn["Isi nama_pelanggan_baru wajib, telepon, alamat"]
    CekPlgBrn -->|"Tidak"| PlgPilihBrn["Pilih pelanggan_id terdaftar wajib"]

    PlgBaruBrn --> IsiDetailBrn["Isi tanggal_mulai, tanggal_target, lokasi_proyek, biaya jasa/kirim, pembayaran & material"]
    PlgPilihBrn --> IsiDetailBrn

    IsiDetailBrn --> ValBrn{"Validasi pelanggan, tanggal, distinct & stok lolos?"}
    ValBrn -->|"Tidak"| ErrBrn["Tampilkan galat & pertahankan old input"]
    ErrBrn --> IsiDetailBrn
    ValBrn -->|"Ya"| DetailBrn["Buat BRN-XXXXXX Menunggu, potong stok atomik & buka /borongan/id"]

    DetailBrn --> TanyaNotaBrn{"Unduh Nota Borongan PDF?"}
    TanyaNotaBrn -->|"Ya"| PDFBrn["Unduh Nota Borongan PDF"]
    PDFBrn --> TanyaKirimBrn
    TanyaNotaBrn -->|"Tidak"| TanyaKirimBrn{"Jadwalkan pengiriman proyek?"}

    TanyaKirimBrn -->|"Ya"| CekKirimBrn{"Status Menunggu/Berjalan & belum terjadwal?"}
    CekKirimBrn -->|"Ya"| LinkKirim["Buka /pengiriman/create untuk borongan ini"]
    LinkKirim --> Selesai(["Selesai"])
    CekKirimBrn -->|"Tidak"| TanyaBayarBrn
    TanyaKirimBrn -->|"Tidak"| TanyaBayarBrn{"Ubah status pembayaran?"}

    TanyaBayarBrn -->|"Ya"| CekBayarBrn{"Status saat ini Belum Lunas?"}
    CekBayarBrn -->|"Ya"| ModalLunasBrn["Konfirmasi modal + tanggal_lunas <= hari ini -> Lunas"]
    ModalLunasBrn --> TanyaProyekBrn
    CekBayarBrn -->|"Tidak"| CekRevBrn{"Peran Superadmin?"}
    CekRevBrn -->|"Ya"| ModalRevBrn["Konfirmasi modal -> Belum Lunas & tanggal_lunas NULL"]
    ModalRevBrn --> TanyaProyekBrn
    CekRevBrn -->|"Tidak"| TanyaProyekBrn

    TanyaBayarBrn -->|"Tidak"| TanyaProyekBrn{"Perbarui status proyek?"}
    TanyaProyekBrn -->|"Ya"| CekTargetSelesai{"Target status Selesai?"}
    CekTargetSelesai -->|"Tidak"| ModalJalan["Konfirmasi modal oleh Admin/Superadmin -> Status Berjalan"]
    ModalJalan --> TanyaBatalBrn
    CekTargetSelesai -->|"Ya"| CekSupSelesai{"Peran Superadmin?"}
    CekSupSelesai -->|"Ya"| ModalSelesai["Konfirmasi modal -> Terkunci Selesai & tampil link Proses Gaji"]
    ModalSelesai --> Selesai
    CekSupSelesai -->|"Tidak"| BlokSelesai["Tidak diizinkan / HTTP 403"]
    BlokSelesai --> Selesai

    TanyaProyekBrn -->|"Tidak"| TanyaBatalBrn{"Batalkan pesanan borongan?"}
    TanyaBatalBrn -->|"Ya"| CekSupBatal{"Peran Superadmin & status Menunggu/Berjalan?"}
    CekSupBatal -->|"Ya"| ModalBatalBrn["Konfirmasi modal -> Status Dibatalkan, pulihkan stok & batalkan jadwal"]
    ModalBatalBrn --> Selesai
    CekSupBatal -->|"Tidak"| Selesai
    TanyaBatalBrn -->|"Tidak"| Selesai
```

**Versi Diagram Teks (ASCII) 4.3.3:**

```text
( Mulai: Buka /borongan ) -> [ Klik + Pesanan Borongan /borongan/create ]
  |
  v
{ Tambah Pelanggan Baru inline? } --[Ya]--> [ Isi nama_pelanggan_baru wajib, telepon, alamat ] --+
  | [Tidak]                                                                                      v
  +---------------------------------------> [ Pilih pelanggan_id terdaftar wajib ] ------------> [ Isi tgl mulai/target, lokasi, jasa/kirim, bayar & material ] <--+
                                                                                                   |                                                               |
                                                                                                   v                                                               |
                                                                                                 { Validasi pelanggan, tgl, distinct & stok lolos? } --[Tidak]-----+
                                                                                                   | [Ya]
                                                                                                   v
                                                                                                 [ Buat BRN-XXXXXX Menunggu, potong stok & buka /borongan/id ]
                                                                                                   |
  +------------------------------------------------------------------------------------------------+
  v
{ Unduh Nota Borongan PDF? } ------[Ya]--> [ Unduh Nota Borongan PDF ] ---+
  | [Tidak] <-------------------------------------------------------------+
  v
{ Jadwalkan pengiriman proyek? } --[Ya]--> { Menunggu/Berjalan & blm ada? } --[Ya]--> [ Buka /pengiriman/create ] --> ( Selesai )
  | [Tidak]                                  | [Tidak]                                                                    ^
  +<-----------------------------------------+                                                                            |
  v                                                                                                                       |
{ Ubah status pembayaran? } -------[Ya]--> { Belum Lunas? } --[Ya]--> [ Modal + tanggal_lunas -> Lunas ] ------+          |
  | [Tidak]                                  | [Tidak] -> { Superadmin? } --[Ya]--> [ Modal -> Belum Lunas ] --+          |
  |                                                         | [Tidak]                                          |          |
  +<--------------------------------------------------------+<-------------------------------------------------+          |
  v                                                                                                                       |
{ Perbarui status proyek? } -------[Ya]--> { Target Selesai? } --[Tidak]--> [ Modal -> Berjalan ] -------------+          |
  | [Tidak]                                  | [Ya] -> { Superadmin? } --[Ya]--> [ Modal -> Selesai & link gaji ] --------+
  |                                                      | [Tidak] ------> [ Tolak HTTP 403 ] ----------------------------+
  +<-----------------------------------------------------------------------------------------------------------+          |
  v                                                                                                                       |
{ Batalkan pesanan borongan? } ----[Ya]--> { Superadmin & Menunggu/Berjalan? } --[Ya]--> [ Modal -> Dibatalkan & pulih ] -+
  | [Tidak]                                  | [Tidak]                                                                    |
  +------------------------------------------+----------------------------------------------------------------------------+
```

### 4.3.4 Penjadwalan Pengiriman (`FR-03`)
Buka **Jadwal Pengiriman** (`/pengiriman`) → Klik **`+ Jadwalkan Pengiriman`** (atau masuk dari Detail POS/Borongan) → Pilih referensi aktif yang belum terjadwal & isi waktu pengiriman → Validasi waktu dan cek bentrok 2 tingkat (`0` menit blokir mutlak; `<= 60` menit konfirmasi `catatan_bentrok`) → Pada daftar `/pengiriman`, pengguna melalui urutan pertanyaan keputusan untuk **`Mulai Kirim`**, **`Tandai Selesai`**, atau **`Batalkan`** (khusus `Superadmin`) hingga **Selesai**.

```mermaid
flowchart TD
    Start(["Mulai: Buka /pengiriman"]) --> FormKirim["Klik + Jadwalkan Pengiriman /pengiriman/create"]
    FormKirim --> PilihRef["Pilih referensi aktif, biaya read-only, isi alamat, tanggal & jam kirim"]
    PilihRef --> ValWaktu{"Tanggal >= hari ini & jam hari ini >= sekarang?"}
    ValWaktu -->|"Tidak"| ErrWaktu["Tampilkan galat waktu tidak valid"]
    ErrWaktu --> PilihRef
    ValWaktu -->|"Ya"| CekBentrokSama{"Bentrok tepat waktu selisih 0 menit?"}

    CekBentrokSama -->|"Ya"| BlokBentrok["Blokir Mutlak & tampilkan detail jadwal bentrok"]
    BlokBentrok --> PilihRef
    CekBentrokSama -->|"Tidak"| CekBuffer{"Selisih <= 60 menit dengan jadwal aktif?"}

    CekBuffer -->|"Tidak"| SaveKirim["Buat JDW-XXXXXX Terjadwal & buka /pengiriman"]
    CekBuffer -->|"Ya"| CekCentang{"Checkbox confirm_buffer_warning dicentang?"}
    CekCentang -->|"Tidak"| WarnBentrok["Tampilkan banner peringatan & checkbox konfirmasi"]
    WarnBentrok --> PilihRef
    CekCentang -->|"Ya"| SaveKirimNote["Buat JDW-XXXXXX Terjadwal & simpan catatan_bentrok maks 255 karakter"]

    SaveKirim --> TanyaMulaiKirim
    SaveKirimNote --> TanyaMulaiKirim

    TanyaMulaiKirim{"Ubah status Terjadwal -> Dikirim?"}
    TanyaMulaiKirim -->|"Ya"| ModalKirim["Konfirmasi modal Mulai Kirim -> Status Dikirim"]
    ModalKirim --> TanyaTuntasKirim
    TanyaMulaiKirim -->|"Tidak"| TanyaTuntasKirim{"Ubah status Dikirim -> Selesai?"}

    TanyaTuntasKirim -->|"Ya"| ModalTuntas["Konfirmasi modal Tandai Selesai -> Terkunci Selesai"]
    ModalTuntas --> Selesai(["Selesai"])
    TanyaTuntasKirim -->|"Tidak"| TanyaBatalKrm{"Batalkan jadwal pengiriman?"}

    TanyaBatalKrm -->|"Ya"| CekBatalKrm{"Peran Superadmin & status Terjadwal/Dikirim?"}
    CekBatalKrm -->|"Ya"| ModalBatalKrm["Konfirmasi modal -> Status Dibatalkan terkunci & dapat dijadwalkan ulang"]
    ModalBatalKrm --> Selesai
    CekBatalKrm -->|"Tidak"| Selesai
    TanyaBatalKrm -->|"Tidak"| Selesai
```

**Versi Diagram Teks (ASCII) 4.3.4:**

```text
( Mulai: Buka /pengiriman ) -> [ Klik + Jadwalkan Pengiriman /pengiriman/create ]
  |
  v
[ Pilih referensi aktif, biaya read-only, isi alamat, tanggal & jam kirim ] <-------------------+
  |                                                                                            |
  v                                                                                            |
{ Tanggal >= hari ini & jam hari ini >= sekarang? } --[Tidak]--> [ Galat waktu tidak valid ] --+
  | [Ya]                                                                                       |
  v                                                                                            |
{ Bentrok tepat waktu selisih 0 menit? } -------------[Ya]-----> [ Blokir Mutlak + detail ] ---+
  | [Tidak]                                                                                    |
  v                                                                                            |
{ Selisih <= 60 menit dengan jadwal aktif? } --[Ya]--> { Centang confirm_buffer_warning? }     |
  | [Tidak]                                              | [Tidak] -> [ Banner + checkbox ] ---+
  |                                                      | [Ya]
  v                                                      v
[ Buat JDW-XXXXXX Terjadwal ]              [ Buat JDW-XXXXXX + simpan catatan_bentrok <= 255 ]
  |                                                      |
  +------------------------------------------------------+
  v
{ Ubah status Terjadwal -> Dikirim? } --[Ya]--> [ Modal Mulai Kirim -> Status Dikirim ] --+
  | [Tidak] <-----------------------------------------------------------------------------+
  v
{ Ubah status Dikirim -> Selesai? } ----[Ya]--> [ Modal Tandai Selesai -> Terkunci Selesai ] --> ( Selesai )
  | [Tidak]                                                                                          ^
  v                                                                                                  |
{ Batalkan jadwal pengiriman? } --------[Ya]--> { Superadmin & Terjadwal/Dikirim? } --[Ya]--> [ Modal -> Dibatalkan ] -+
  | [Tidak]                                       | [Tidak]                                                            |
  +-----------------------------------------------+--------------------------------------------------------------------+
```

### 4.3.5 Penggajian Tukang (`FR-04`, Khusus `Superadmin`)
Hanya dapat diakses oleh **`Superadmin`** (`/penggajian`; `Admin` ditolak `403`) → Pilih apakah ingin menginput slip gaji baru (proyek `Selesai`, `tanggal_diproses`, tukang `Aktif` `distinct`, anti-duplikat) lalu pada tabel rekap kanan pengguna melalui urutan pertanyaan keputusan untuk **Filter Status Bayar**, **`Ubah Nominal`**, **`Tandai Dibayar`**, dan **Unduh Slip Gaji PDF** hingga **Selesai**.

```mermaid
flowchart TD
    Start(["Mulai: Buka /penggajian"]) --> CekRoleGaji{"Peran Superadmin?"}
    CekRoleGaji -->|"Tidak"| BlokGaji["Ditolak HTTP 403 Forbidden"]
    BlokGaji --> Selesai(["Selesai"])
    CekRoleGaji -->|"Ya"| HalamanGaji["Tampil Form Input Gaji di kiri & Rekap Slip di kanan"]

    HalamanGaji --> TanyaInputGaji{"Input slip gaji baru?"}
    TanyaInputGaji -->|"Tidak"| TanyaFilterGaji
    TanyaInputGaji -->|"Ya"| FormGaji["Pilih proyek Selesai, tanggal_diproses, tukang Aktif, total_gaji, status & catatan"]
    FormGaji --> ValGaji{"Proyek Selesai, tukang Aktif & distinct, non-duplikat, tanggal valid?"}
    ValGaji -->|"Tidak"| ErrGaji["Tampilkan galat validasi & pertahankan old input"]
    ErrGaji --> FormGaji
    ValGaji -->|"Ya"| SaveGaji["Simpan slip GAJ-XXXXXX ke D10 & perbarui tabel rekap"]
    SaveGaji --> TanyaFilterGaji

    TanyaFilterGaji{"Filter status bayar pada rekap?"}
    TanyaFilterGaji -->|"Ya"| FilterBayar["Terapkan filter Semua / Belum Dibayar / Dibayar"]
    FilterBayar --> TanyaEditNominal
    TanyaFilterGaji -->|"Tidak"| TanyaEditNominal{"Ubah nominal atau catatan slip?"}

    TanyaEditNominal -->|"Ya"| CekEditLock{"Status slip masih Belum Dibayar?"}
    CekEditLock -->|"Ya"| EditInline["Isi total_gaji & catatan baru inline lalu Simpan"]
    EditInline --> TanyaTandaiDibayar
    CekEditLock -->|"Tidak"| TanyaTandaiDibayar
    TanyaEditNominal -->|"Tidak"| TanyaTandaiDibayar{"Tandai slip sebagai Dibayar?"}

    TanyaTandaiDibayar -->|"Ya"| CekBayarLock{"Status slip masih Belum Dibayar?"}
    CekBayarLock -->|"Ya"| ModalDibayar["Isi tanggal_dibayar >= tanggal_diproses & <= hari ini -> Konfirmasi -> Terkunci Dibayar"]
    ModalDibayar --> TanyaSlipPDF
    CekBayarLock -->|"Tidak"| TanyaSlipPDF
    TanyaTandaiDibayar -->|"Tidak"| TanyaSlipPDF{"Unduh Slip Gaji PDF?"}

    TanyaSlipPDF -->|"Ya"| PDFSlip["Unduh Slip Gaji PDF individual"]
    PDFSlip --> Selesai
    TanyaSlipPDF -->|"Tidak"| Selesai
```

**Versi Diagram Teks (ASCII) 4.3.5:**

```text
( Mulai: Buka /penggajian ) -> { Peran Superadmin? } --[Tidak]--> [ Ditolak HTTP 403 Forbidden ] ----------> ( Selesai )
                                 | [Ya]                                                                         ^
                                 v                                                                              |
                               [ Tampil Form Input Gaji (kiri) & Rekap Slip (kanan) ]                           |
                                 |                                                                              |
                                 v                                                                              |
                               { Input slip gaji baru? } --[Ya]--> [ Isi proyek Selesai, diproses, ] <----+     |
                                 | [Tidak]                         [ tukang Aktif, total_gaji & catatan ] |     |
                                 |                                   |                                    |     |
                                 |                                   v                                    |     |
                                 |                                 { Valid & non-duplikat? } --[Tidak]----+     |
                                 |                                   | [Ya]                                     |
                                 |                                   v                                          |
                                 |                                 [ Simpan GAJ-XXXXXX ke D10 ]                 |
                                 +<----------------------------------+                                          |
                                 v                                                                              |
                               { Filter status bayar rekap? } --[Ya]--> [ Filter Semua/Belum/Dibayar ] ----+    |
                                 | [Tidak] <---------------------------------------------------------------+    |
                                 v                                                                              |
                               { Ubah nominal / catatan slip? } --[Ya]--> { Masih Belum Dibayar? }              |
                                 | [Tidak]                                  |--[Ya]--> [ Edit inline ] ----+    |
                                 +<-----------------------------------------+--[Tidak]---------------------+    |
                                 v                                          (lanjut ke Tanya Tandai Dibayar)    |
                               { Tandai slip sebagai Dibayar? } --[Ya]--> { Masih Belum Dibayar? }              |
                                 | [Tidak]                                  |--[Ya]--> [ Modal Dibayar ] --+    |
                                 +<-----------------------------------------+--[Tidak]---------------------+    |
                                 v                                          (lanjut ke Tanya Unduh PDF)         |
                               { Unduh Slip Gaji PDF? } --[Ya]--> [ Unduh Slip Gaji PDF individual ] -----------+
                                 | [Tidak] ---------------------------------------------------------------------+
```

### 4.3.6 Pengadaan & Pemantauan Stok (`FR-05`)
Sistem menampilkan peringatan stok kritis (`stok_sisa <= batas_minimum`) pada *badge sidebar*, *Dashboard*, dan `/pengadaan` → Pengguna dapat memilih **`+ Buat Pengadaan Stok Kritis`** (`/pengadaan/create?kritis=1`) atau **`+ Buat Pengadaan Baru`** → Simpan `PGD-XXXXXX` (`Dipesan`) → Pada detail (`/pengadaan/{id}`), pengguna melalui urutan pertanyaan keputusan untuk **Unduh Daftar Pesanan PDF**, **`Konfirmasi Barang Diterima (+ Stok)`** (beserta cek peringatan margin negatif), atau **`Batalkan Pengadaan`** (khusus `Superadmin`) hingga **Selesai**.

```mermaid
flowchart TD
    Start(["Mulai: Pantau stok & buka /pengadaan"]) --> CekKritis{"Ada stok kritis & klik Buat Pengadaan Stok Kritis?"}
    CekKritis -->|"Ya"| BuatKritis["Buka /pengadaan/create?kritis=1; sesuaikan baris per supplier"]
    CekKritis -->|"Tidak"| BuatBaru["Klik + Buat Pengadaan Baru /pengadaan/create"]

    BuatKritis --> PilihSup["Pilih Supplier, tanggal_pesan <= hari ini, material distinct & Simpan"]
    BuatBaru --> PilihSup
    PilihSup --> ValPgd{"Validasi supplier, tanggal_pesan & distinct lolos?"}
    ValPgd -->|"Tidak"| ErrPgd["Tampilkan galat & pertahankan old input"]
    ErrPgd --> PilihSup
    ValPgd -->|"Ya"| DetailPgd["Buat PGD-XXXXXX status Dipesan & buka /pengadaan/id"]

    DetailPgd --> TanyaPDFPgd{"Unduh Daftar Pesanan PDF?"}
    TanyaPDFPgd -->|"Ya"| PDFPgd["Unduh Daftar Pesanan Pengadaan Bahan Baku PDF"]
    PDFPgd --> TanyaTerimaPgd
    TanyaPDFPgd -->|"Tidak"| TanyaTerimaPgd{"Konfirmasi barang diterima?"}

    TanyaTerimaPgd -->|"Ya"| CekDipesan{"Status pengadaan masih Dipesan?"}
    CekDipesan -->|"Tidak"| Selesai(["Selesai"])
    CekDipesan -->|"Ya"| ModalTerima["Konfirmasi modal -> Lock D11 & D2, status Diterima, tanggal_terima = hari ini, + stok"]
    ModalTerima --> CekMargin{"harga_beli > harga_jual?"}
    CekMargin -->|"Ya"| WarnMargin["Tampilkan Peringatan Margin Negatif agar harga jual ditinjau"]
    WarnMargin --> Selesai
    CekMargin -->|"Tidak"| SuksesTerima["Tampilkan notifikasi stok bertambah"]
    SuksesTerima --> Selesai

    TanyaTerimaPgd -->|"Tidak"| TanyaBatalPgd{"Batalkan pesanan pengadaan?"}
    TanyaBatalPgd -->|"Ya"| CekSupPgd{"Peran Superadmin & status masih Dipesan?"}
    CekSupPgd -->|"Ya"| ModalBatalPgd["Konfirmasi modal -> Status Dibatalkan & terkunci"]
    ModalBatalPgd --> Selesai
    CekSupPgd -->|"Tidak"| Selesai
    TanyaBatalPgd -->|"Tidak"| Selesai
```

**Versi Diagram Teks (ASCII) 4.3.6:**

```text
( Mulai: Pantau stok & buka /pengadaan )
  |
  v
{ Ada stok kritis & klik Buat Pengadaan Stok Kritis? }
  |--[Ya]----> [ Buka /pengadaan/create?kritis=1; sesuaikan baris ] --+
  +--[Tidak]-> [ Klik + Buat Pengadaan Baru /pengadaan/create ] ------+
                                                                      v
[ Pilih Supplier, tanggal_pesan <= hari ini, material distinct & Simpan ] <----+
  |                                                                            |
  v                                                                            |
{ Validasi supplier, tanggal_pesan & distinct lolos? } --[Tidak]--> [ Galat ] -+
  | [Ya]
  v
[ Buat PGD-XXXXXX status Dipesan & buka /pengadaan/id ]
  |
  v
{ Unduh Daftar Pesanan PDF? } --------[Ya]--> [ Unduh PDF Daftar Pesanan ] --------+
  | [Tidak] <----------------------------------------------------------------------+
  v
{ Konfirmasi barang diterima? } ------[Ya]--> { Status masih Dipesan? } --[Tidak]--> ( Selesai )
  | [Tidak]                                     | [Ya]                                  ^   ^
  |                                             v                                       |   |
  |                                           [ Modal -> Lock D11/D2, Diterima, +stok ] |   |
  |                                             |                                       |   |
  |                                             v                                       |   |
  |                                           { harga_beli > harga_jual? }              |   |
  |                                             |--[Ya]----> [ Peringatan Margin ] -----+   |
  |                                             +--[Tidak]-> [ Notif Stok Bertambah ] --+   |
  v                                                                                         |
{ Batalkan pesanan pengadaan? } ------[Ya]--> { Superadmin & status Dipesan? }              |
  | [Tidak]                                     |--[Ya]----> [ Modal -> Dibatalkan ] -------+
  +---------------------------------------------+--[Tidak]----------------------------------+
```

### 4.3.7 Pelaporan Operasional (`FR-06`, Khusus `Superadmin`)
Hanya dapat diakses oleh **`Superadmin`** (`/laporan`; `Admin` ditolak `403`) → Pilih rentang `Dari Tanggal` dan `Sampai Tanggal` (`sampai >= dari`) → Tampilkan 4 kartu KPI dan 4 tabel rekap → Pengguna memilih untuk mengubah periode laporan atau mengunduh **Laporan Operasional PDF** hingga **Selesai**.

```mermaid
flowchart TD
    Start(["Mulai: Buka /laporan"]) --> CekRoleLap{"Peran Superadmin?"}
    CekRoleLap -->|"Tidak"| BlokLap["Ditolak HTTP 403 Forbidden"]
    BlokLap --> Selesai(["Selesai"])
    CekRoleLap -->|"Ya"| FilterTgl["Isi Dari Tanggal & Sampai Tanggal lalu klik Tampilkan"]

    FilterTgl --> ValTgl{"Sampai Tanggal >= Dari Tanggal?"}
    ValTgl -->|"Tidak"| ErrTgl["Tampilkan pesan galat validasi rentang tanggal"]
    ErrTgl --> FilterTgl
    ValTgl -->|"Ya"| TampilLap["Tampilkan 4 Kartu KPI & 4 Tabel Rekap Web"]

    TampilLap --> TanyaUbahFilter{"Ubah rentang tanggal laporan?"}
    TanyaUbahFilter -->|"Ya"| FilterTgl
    TanyaUbahFilter -->|"Tidak"| KlikPDF{"Unduh Laporan PDF?"}
    KlikPDF -->|"Ya"| PDFLap["Render & unduh laporan-operasional-dari-sd-sampai.pdf"]
    PDFLap --> Selesai
    KlikPDF -->|"Tidak"| Selesai
```

**Versi Diagram Teks (ASCII) 4.3.7:**

```text
( Mulai: Buka /laporan ) -> { Peran Superadmin? } --[Tidak]--> [ Ditolak HTTP 403 Forbidden ] --> ( Selesai )
                              | [Ya]                                                                 ^
                              v                                                                      |
                            [ Isi Dari Tanggal & Sampai Tanggal lalu klik Tampilkan ] <------+       |
                              |                                                              |       |
                              v                                                              |       |
                            { Sampai Tanggal >= Dari Tanggal? } --[Tidak]--> [ Galat tgl ] --+       |
                              | [Ya]                                                         |       |
                              v                                                              |       |
                            [ Tampilkan 4 Kartu KPI & 4 Tabel Rekap Web ]                    |       |
                              |                                                              |       |
                              v                                                              |       |
                            { Ubah rentang tanggal laporan? } --[Ya]-------------------------+       |
                              | [Tidak]                                                              |
                              v                                                                      |
                            { Unduh Laporan PDF? } --[Ya]--> [ Unduh laporan-operasional PDF ] ------+
                              | [Tidak] -------------------------------------------------------------+
```

> **[Ruang Screenshot 4.3a — Halaman Detail Pesanan Borongan (`GET /borongan/{id}`)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Buka detail proyek aktif `BRN-000002` sebagai `superadmin` untuk memperlihatkan alur kontrol lengkap pada satu layar: rincian material, panel *Status Pembayaran*, panel *Status Proyek* (dengan pilihan *Selesai (Verifikasi)* khusus `Superadmin`), panel merah *Pembatalan Borongan*, panel *Jadwal Pengiriman*, tautan `+ Jadwalkan Pengiriman` (jika belum ada jadwal aktif), dan tombol `Unduh Nota PDF`.
> - **Saran Keterangan:** *Antarmuka Detail Pesanan Borongan dan Kontrol Status Berjenjang.*

> **[Ruang Screenshot 4.3b — Perbedaan Navigasi & Pembatasan Menu Peran `Admin` (`GET /dashboard`)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Login sebagai `admin` untuk memperlihatkan bahwa kelompok menu `Khusus Superadmin` (*Verifikasi & Gaji Tukang*, *Laporan Operasional*) dan master sensitif (*Karyawan Tukang*, *Supplier*, *Pengguna Sistem*) otomatis disembunyikan, serta kartu ke-4 Dashboard berubah menjadi *Pengadaan Dalam Proses*.
> - **Saran Keterangan:** *Tampilan Dashboard dan Sidebar Terbatas untuk Peran Admin.*

## 4.4 Aksesibilitas (Kepatuhan Standar WCAG 2.1 Level AA)
Implementasi antarmuka **ERPIDHO** memperhatikan prinsip aksesibilitas web standar **WCAG 2.1 Level AA** (*Perceivable, Operable, Understandable, Robust*) melalui empat praktik utama:

1. **Kontras Warna (*Contrast Ratio*):** Penggunaan teks gelap `Slate-900`/`Slate-700` di atas latar cerah `White`/`Slate-50`, serta pasangan warna kontras tinggi pada tombol aksi utama (`Slate-950` di atas `Amber-500`, `White` di atas `Emerald-600`, `Sky-600`, `Rose-600`, dan `Slate-900`) agar seluruh tulisan tetap terbaca jelas bahkan di bawah pencahayaan luar ruangan saat pengelola mengakses aplikasi melalui *smartphone* di lokasi proyek.
2. **Struktur Semantik HTML5:** Seluruh templat Blade menyusun hierarki dokumen menggunakan elemen semantik standar (`<aside>`, `<nav>`, `<header>`, `<main>`, `<section>`), serta memisahkan kepala dan isi tabel dengan `<thead>`, `<tbody>`, dan `<tfoot>` agar mudah dinavigasi oleh pembaca layar maupun *assistive technology*.
3. **Aksesibilitas Dialog Modal & Navigasi *Keyboard*:**
   - Modal konfirmasi global pada [layouts/app.blade.php](../resources/views/layouts/app.blade.php) dilengkapi atribut ARIA `role="dialog"`, `aria-modal="true"`, dan `aria-labelledby="confirm-modal-title"`.
   - Pengguna dapat menutup modal secara fleksibel melalui tombol **Batal**, mengklik area *backdrop* di luar dialog (`@click.outside`), atau menekan tombol **`Escape`** pada *keyboard* (`@keydown.escape.window`).
   - Tombol pengendali laci navigasi pada tampilan *mobile* memiliki atribut `aria-label="Buka menu"` dan `aria-label="Tutup menu"`.
4. **Keterhubungan Label & Umpan Balik Kesalahan (*Error Feedback*):** Setiap kolom *input* dan *select* form memiliki `<label>` eksplisit yang jelas, sedangkan pesan kegagalan validasi (`$errors->any()`), peringatan (*warning*), maupun konfirmasi berhasil (*success*) ditampilkan pada *banner* notifikasi terstruktur di bagian atas area konten dalam bahasa Indonesia yang spesifik dan mudah ditindaklanjuti.

## 4.5 Komponen UI yang Digunakan dalam Pengembangan ERP
Seluruh antarmuka sistem dibangun secara modular menggunakan **Laravel Blade Components** dan **Alpine.js** agar konsisten di semua modul:

1. **Navbar / Header & Responsive Sidebar ([layouts/app.blade.php](../resources/views/layouts/app.blade.php)):** Menyajikan identitas merek **ERPIDHO (`RG`)**, menu navigasi yang otomatis menyesuaikan hak akses peran (`Superadmin` vs. `Admin`), indikator jumlah stok kritis (*badge* angka `Rose-500` pada menu *Pengadaan & Stok*), profil pengguna aktif beserta perannya, tombol keluar aman (`POST /logout`), serta tombol aksi cepat di *header*.
2. **Summary Stat Cards:** Kartu ringkasan 4 kolom pada halaman **Dashboard Operasional** (`dashboard.blade.php`) dan **Laporan Operasional** (`laporan/index.blade.php`) untuk memvisualisasikan KPI kunci dalam satu pandangan (Pemasukan Lunas Hari Ini + Piutang Belum Lunas, Peringatan Stok Minimum, Proyek Borongan Aktif, Gaji Tukang Belum Dibayar / Pengadaan Dalam Proses, serta Pengeluaran Pengadaan & Gaji pada periode laporan).
3. **Data Tables & Filter Bar:** Tabel data responsif (`overflow-x-auto`) dilengkapi bilah pencarian kata kunci (`q`), *dropdown* filter status (`status`, `status_bayar`, `kategori`), filter kotak centang *Stok Kritis*, dan kontrol paginasi Laravel (`->paginate(12)->withQueryString()`).
4. **Dynamic Multi-Item Form (Alpine.js):** Digunakan pada formulir pembuatan transaksi POS (`penjualan/create.blade.php`), Pesanan Borongan (`borongan/create.blade.php`), Pengadaan Bahan (`pengadaan/create.blade.php`), dan Penggajian Tukang (`penggajian/index.blade.php`), termasuk form *inline edit* **`Ubah Nominal`** gaji tukang. Komponen ini memungkinkan penambahan/penghapusan baris material atau tukang secara *real-time*, kalkulasi subtotal & total otomatis di klien, serta pemulihan isian `old()` apabila validasi *server* mengembalikan error.
5. **Status Badges (`components/badge.blade.php`) & Alert Banners:** Komponen *badge* berwarna semantik (`emerald`, `amber`, `rose`, `sky`, `slate`) untuk menandai status pembayaran, proyek, pengiriman, pengadaan, dan stok; dipadukan dengan *banner* peringatan dini stok minimum (`bg-rose-50`) dan *banner* peringatan jadwal pengiriman berdekatan ±1 jam (`bg-amber-50`).
6. **Global Confirmation Modal (`layouts/app.blade.php` & `resources/js/app.js`):** Mengintersep setiap formulir beratribut `data-confirm` untuk menggantikan kotak `confirm()` bawaan *browser* dengan dialog modern bertema warna kontekstual (`primary`, `success`, `warning`, `danger`) sebelum mengirimkan permintaan mutasi status, pelunasan, pembatalan (`Dibatalkan`), penerimaan stok, pembayaran gaji, atau penghapusan data master.
7. **PDF Document Templates (`resources/views/pdf/*.blade.php`):** Lima templat dokumen PDF siap cetak berbasis `layout.blade.php` (*Nota Penjualan* `nota-penjualan.blade.php`, *Nota Borongan* `nota-borongan.blade.php`, *Slip Gaji Tukang* `slip-gaji.blade.php`, *Daftar Pesanan Pengadaan* `pesanan-pengadaan.blade.php`, dan *Laporan Operasional* `laporan-operasional.blade.php`).

> **[Ruang Screenshot 4.5a — Komponen Modal Konfirmasi Global]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Dialog modal konfirmasi terbuka di atas halaman (misalnya saat menekan **`Tandai Dibayar`** pada `/penggajian`, **`Perbarui Status`** pada `/borongan/{id}`, atau **`Batalkan`** khusus `Superadmin`), menampilkan judul kontekstual, pesan peringatan, serta tombol *Batal* dan tombol konfirmasi berwarna semantik.
> - **Saran Keterangan:** *Komponen Global Confirmation Modal Sebelum Eksekusi Aksi Sensitif.*

> **[Ruang Screenshot 4.5b — Dokumen PDF Siap Cetak (*Nota Borongan* / *Slip Gaji PDF*)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Hasil render PDF di peramban (misalnya `/borongan/{id}/pdf` atau `/penggajian/{id}/pdf`) yang menampilkan kop *USAHA RIDHO GIPSUM (ERPIDHO)*, tabel rincian bertata letak rapi dengan font `DejaVu Sans`, nominal Rupiah, dan waktu cetak otomatis.
> - **Saran Keterangan:** *Contoh Hasil Dokumen PDF Siap Cetak Sistem ERPIDHO.*

## 4.6 Desain Antarmuka Modul CRM (Pengelolaan Pelanggan & Layanan Pesanan)
*(Diselaraskan dengan area fungsional Sales & CRM dan Administrasi Master pada Usaha Ridho Gipsum)*

1. **Deskripsi Antarmuka:**
   Pengelolaan data pelanggan berpusat pada halaman **Data Pelanggan** (`/pelanggans`) yang dapat diakses oleh `Superadmin` maupun `Admin`. Antarmuka ini menampilkan daftar kode pelanggan berurutan (`PLG-XXXX`), nama, nomor telepon, dan alamat beserta fitur pencarian cepat berdasarkan nama, kode, atau nomor telepon serta formulir tambah/ubah/hapus (`master/pelanggans/form.blade.php`). Selain halaman master, modul CRM tertanam langsung ke dalam formulir transaksi **Penjualan Langsung (POS)** (`/penjualan/create`) dan **Pesanan Borongan** (`/borongan/create`) agar pencatatan pelanggan terjadi langsung dalam alur transaksi.
2. **Inovasi:**
   - **Inline Quick-Create Pelanggan pada Layar Transaksi:** Melalui tombol pengalih (*toggle*) **`Pilih / Umum`** vs. **`+ Pelanggan Baru`** (pada POS) dan **`Pilih Pelanggan`** vs. **`+ Pelanggan Baru`** (pada Borongan), pengelola toko dapat mendaftarkan pelanggan baru langsung di formulir transaksi (`StokService::resolvePelanggan()`) tanpa harus membuka halaman baru terlebih dahulu.
   - **Pemisahan Fleksibilitas Pelanggan Umum vs. Proyek:** Transaksi kasir cepat tetap mendukung mode *Pelanggan Umum* tanpa memaksa entri profil, sedangkan Pesanan Borongan mewajibkan identitas pelanggan (`required_without:pelanggan_id`) demi kejelasan pihak penanggung jawab dan lokasi pengerjaan proyek.
3. **Report & KPI yang Ditampilkan:**
   - **Riwayat Transaksi & Proyek per Pelanggan:** Pengelola dapat melacak riwayat belanja maupun proyek borongan tiap pelanggan melalui pencarian nama pelanggan di modul `/penjualan` dan `/borongan`.
   - **KPI Piutang Pelanggan Belum Lunas (`$piutangBelumLunas` / `$totalPiutangBelumLunas`):** Ditampilkan secara langsung pada kartu *Pemasukan Lunas Hari Ini* di **Dashboard Operasional** maupun pada **Laporan Operasional** (Web & PDF) untuk memonitor total tagihan aktif pelanggan yang masih berstatus `Belum Lunas` (tidak termasuk pesanan yang sudah `Dibatalkan`).
   - *(Catatan cakupan: KPI lead pipeline, rasio konversi prospek, dan efektivitas kampanye promo tidak dibangun karena berada di luar kebutuhan operasional toko UMKM sesuai batasan Bab I Bagian 1.3).*

> **[Ruang Screenshot 4.6 — Halaman Data Pelanggan (`GET /pelanggans`) & Toggle *Inline Quick-Create*]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Tampilan halaman `/pelanggans` berisi daftar kode `PLG-XXXX`, kolom pencarian, dan tombol aksi; serta/atau potongan form transaksi yang memperlihatkan pengalih **`Pilih / Umum`** vs. **`+ Pelanggan Baru`** (*inline quick-create*).
> - **Saran Keterangan:** *Antarmuka Manajemen Pelanggan (CRM) dan Pencatatan Cepat Pelanggan Baru.*

## 4.7 Desain Antarmuka Modul SCM (Persediaan, Pengadaan & Pengiriman)
1. **Deskripsi Antarmuka:**
   Modul SCM mengintegrasikan pengendalian persediaan, rantai pengadaan dari pemasok, hingga penjadwalan distribusi barang ke lokasi pelanggan melalui empat antarmuka terhubung:
   - **Data Material (`/materials`):** Menampilkan `kode_barang` (`BRG-XXXX`), nama material, kategori & satuan, harga beli, harga jual, dan `stok_sisa` dengan *badge* status `Stok Aman` vs. `Stok Kritis`, dilengkapi filter kategori dan kotak centang *Stok Kritis*. Akses CRUD hanya tampil untuk `Superadmin`, sementara `Admin` melihat daftar dalam mode *read-only*.
   - **Data Supplier (`/suppliers`, khusus `Superadmin`):** Mengelola mitra pemasok (`SUP-XXX`), kontak, alamat, dan keterangan bahan baku.
   - **Pengadaan & Stok (`/pengadaan`):** Menampilkan *banner* merah **Peringatan Stok Minimum** di puncak halaman berisi daftar material dengan `stok_sisa <= batas_minimum`, tabel riwayat pengadaan berfilter status (`Dipesan`, `Diterima`, `Dibatalkan`), halaman detail pesanan (`/pengadaan/{id}`) dengan aksi konfirmasi penerimaan barang, pembatalan PO `Dipesan` khusus `Superadmin`, serta ekspor PDF Daftar Pesanan Bahan.
   - **Jadwal Pengiriman (`/pengiriman`):** Menampilkan tabel jadwal pengantaran barang (`JDW-XXXXXX`) dengan filter status (`Terjadwal`, `Dikirim`, `Selesai`, `Dibatalkan`), kolom catatan bentrok bila ada, kontrol aksi bertahap (**`Mulai Kirim`** dan **`Tandai Selesai`**), tombol **`Batalkan`** khusus `Superadmin`, serta form `/pengiriman/create` yang menampung referensi POS (beropsi `perlu_pengiriman = true`) dan Borongan aktif.
2. **Inovasi:**
   - **One-Click Pre-fill Pengadaan Stok Kritis:** Menekan tombol **`+ Buat Pengadaan Stok Kritis`** (`/pengadaan/create?kritis=1`) otomatis mengisi formulir pengadaan dengan seluruh material yang berstatus stok kritis lengkap dengan harga beli terakhir dan saran kuantitas pesan (`max(10, batas_minimum * 2)`).
   - **Deteksi & Peringatan Margin Negatif Otomatis:** Saat pengadaan dikonfirmasi `Diterima`, sistem tidak hanya menambah `stok_sisa` secara atomik dan memperbarui `harga_beli` master material bila `harga_beli_satuan > 0`, tetapi juga otomatis memunculkan *banner warning* apabila `harga_beli` baru lebih besar daripada `harga_jual`.
   - **Two-Tier Delivery Conflict Guard:** Sistem memblokir mutlak (*hard block*) jadwal pengiriman pada tanggal dan jam yang persis sama dengan jadwal aktif lain beserta rincian jadwal penyebab konflik, serta memunculkan *banner* peringatan kuning apabila selisih waktu berada dalam rentang **±1 jam** dan baru mengizinkan penyimpanan setelah pengguna mencentang konfirmasi persetujuan (yang lalu direkam pada kolom `catatan_bentrok`).
   - **Pemisahan Biaya Pengiriman dari Jadwal Logistik & Penjadwalan Ulang:** Nominal `biaya_pengiriman` dikunci pada saat order POS/Borongan dibuat sehingga total nota tidak berubah saat jadwal dibuat, sementara apabila jadwal dibatalkan oleh `Superadmin`, pesanan terkait otomatis kembali tersedia untuk dijadwalkan ulang.
3. **Report & KPI yang Ditampilkan:**
   - **KPI Peringatan Stok Minimum:** Jumlah material kritis secara *real-time* yang tampil sebagai *badge* angka merah pada *sidebar*, kartu Dashboard, dan kartu Laporan Operasional (`kritis / total material`).
   - **Laporan Sisa Stok Material (Web & PDF):** Daftar utuh seluruh material beserta sisa stok dan penanda status `Aman` atau `Kritis`.
   - **KPI Pengadaan Bahan:** Kartu dan tabel *Rekap Pengadaan Bahan Diterima* membandingkan nilai realisasi pengadaan `Diterima` (berdasarkan `tanggal_terima`) terhadap nilai `Total Dipesan` dalam rentang periode (mengecualikan PO `Dibatalkan`).
   - **KPI Jadwal Pengiriman Terdekat:** Kartu 5 jadwal pengiriman aktif (`Terjadwal`/`Dikirim`) paling dekat di halaman Dashboard sebagai panduan distribusi harian toko.

> **[Ruang Screenshot 4.7a — Halaman Pengadaan & Stok (`GET /pengadaan`)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Halaman `/pengadaan` dalam kondisi terdapat material stok kritis (mis. `BRG-0002` & `BRG-0004`), memperlihatkan *banner* merah *Peringatan Stok Minimum*, tombol **`+ Buat Pengadaan Stok Kritis`**, dan tabel riwayat `PGD-000001`.
> - **Saran Keterangan:** *Antarmuka Pengadaan Bahan dengan Banner Peringatan Stok Minimum (SCM).*

> **[Ruang Screenshot 4.7b — Halaman Buat Jadwal Pengiriman (`GET /pengiriman/create`)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Form penjadwalan pengiriman saat memicu validasi bentrok waktu (blokir merah jika jam sama persis seperti `09:00` pada tanggal `JDW-000001`, atau *banner* kuning *Peringatan Jadwal Berdekatan (±1 Jam)* beserta kotak centang persetujuan).
> - **Saran Keterangan:** *Antarmuka Penjadwalan Pengiriman dan Proteksi Bentrok Waktu Dua Tingkat.*

## 4.8 Desain Antarmuka Modul HRM (Pengelolaan & Penggajian Karyawan Tukang)
*(Diselaraskan dengan mekanisme upah tenaga kerja lapangan pada Usaha Ridho Gipsum dan pembatasan akses `Superadmin`)*

1. **Deskripsi Antarmuka:**
   Modul HRM terdiri atas halaman **Master Karyawan Tukang** (`/tukangs`) untuk mengelola identitas pekerja (`TKG-XXX`), nomor telepon, dan status keaktifan (`Aktif`/`Nonaktif`), serta halaman terpadu **Verifikasi & Gaji Tukang** (`/penggajian`). Kedua antarmuka ini hanya muncul pada kelompok menu **`Khusus Superadmin`** di *sidebar* dan diproteksi *middleware* `role:Superadmin`. Halaman `/penggajian` mengadopsi tata letak dua kolom: panel kiri memuat formulir penugasan dan perhitungan upah per proyek, sedangkan panel kanan memuat kartu ringkasan total kewajiban gaji belum dibayar, filter status bayar, dan tabel rekap slip gaji.
2. **Inovasi:**
   - **Kontrol Proyek `Selesai` Sebelum Penggajian (*Selesai-Only Dropdown*):** Formulir penggajian hanya memuat pesanan borongan yang **sudah diverifikasi berstatus `Selesai`**, memastikan `Superadmin` terlebih dahulu memvalidasi hasil pekerjaan di lapangan sebelum mengalokasikan gaji tukang.
   - **Direct Payroll Assignment & Catatan Khusus `Superadmin`:** Karena sistem pengupahan proyek pemasangan bersifat variatif per borongan, `Superadmin` dapat menambahkan satu atau lebih baris tukang `Aktif` secara dinamis dengan input manual `total_gaji` dan `catatan` opsional (misalnya keterangan lembur, bonus target, atau potongan kasbon).
   - **Fitur Koreksi Inline `Ubah Nominal` Selama `Belum Dibayar`:** Apabila nominal gaji atau catatan perlu disesuaikan setelah slip `Belum Dibayar` dicatat, `Superadmin` cukup menekan tombol **`Ubah Nominal`** langsung pada baris tabel untuk membuka form *inline* (`PATCH /penggajian/{penggajian}`) tanpa perlu menghapus atau membuat ulang slip.
   - **Validasi Kronologis Kas (`tanggal_dibayar >= tanggal_diproses`) & Kunci Satu Arah:** Pembayaran gaji mendukung pencatatan tanggal bayar secara *catch-up* dengan syarat tidak lebih awal dari `tanggal_diproses` maupun melebihi hari ini; begitu status berubah menjadi `Dibayar`, entri dan nominalnya terkunci permanen serta menyediakan tautan unduh **`Slip PDF`**.
3. **Report & KPI yang Ditampilkan:**
   - **KPI Gaji Tukang Belum Dibayar:** Tampil secara eksklusif bagi `Superadmin` pada kartu keempat **Dashboard Operasional**, bagian atas halaman `/penggajian`, dan informasi pendamping kartu pengeluaran gaji pada **Laporan Operasional**.
   - **KPI Pengeluaran Gaji Tukang (Dibayar):** Merekap seluruh upah berstatus `Dibayar` dalam rentang `tanggal_dibayar` beserta tabel rincian *Rekap Penggajian Tukang Dibayar* pada Laporan Operasional (Web & PDF).
   - **Slip Gaji PDF Individual (`slip-gaji-{kode_gaji}.pdf`):** Bukti pembayaran upah resmi per karyawan tukang untuk setiap proyek borongan.
   - *(Catatan cakupan: Fitur cuti, lembur reguler, dan presensi harian karyawan toko tidak dibuat karena pengelolaan harian toko dijalankan oleh `Superadmin` dan `Admin` sesuai batasan Bab I).*

> **[Ruang Screenshot 4.8 — Halaman Penggajian Tukang Khusus `Superadmin` (`GET /penggajian`)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Panel kiri menampilkan dropdown *Proyek Borongan (Selesai)* (`BRN-000001`) dan form dinamis multi-tukang + *Catatan Superadmin*; panel kanan menampilkan kartu *Total Gaji Belum Dibayar* dan tabel slip yang memuat perbedaan baris **`Belum Dibayar`** (`GAJ-000002`, ada tombol **`Ubah Nominal`**, pemilih `tanggal_dibayar`, dan tombol hijau **`Tandai Dibayar`**) serta baris **`Dibayar`** (`GAJ-000001`, badge hijau terkunci dan tautan **`Slip PDF`**).
> - **Saran Keterangan:** *Antarmuka Penggajian Karyawan Tukang Berbasis Proyek Selesai (HRM).*

## 4.9 Desain Antarmuka Modul Sales / POS (Penjualan Langsung & Pesanan Borongan)
1. **Deskripsi Antarmuka:**
   Modul penjualan memisahkan secara tegas antara **Penjualan Langsung (POS)** (`/penjualan`, kode `TRX-XXXXXX`) untuk transaksi pembelian material eceran dan **Pesanan Borongan** (`/borongan`, kode `BRN-XXXXXX`) untuk pengerjaan paket instalasi proyek. Kedua sub-modul memiliki halaman indeks lengkap dengan kolom pencarian (`q`), filter status (`Lunas`, `Belum Lunas`, `Dibatalkan` pada POS; ditambah filter status proyek `Menunggu`, `Berjalan`, `Selesai`, `Dibatalkan` pada Borongan), formulir pembuatan transaksi dinamis bertingkat, serta halaman detail terstruktur (`/penjualan/{id}` dan `/borongan/{id}`) yang menyajikan rincian item, kontrol status pembayaran/proyek, tautan pintas `+ Jadwalkan Pengiriman`, kartu pembatalan khusus `Superadmin`, dan tombol unduh **Nota PDF**.
2. **Inovasi:**
   - **Kalkulasi Real-Time Alpine.js dengan Pemotongan Stok Atomik:** Kasir melihat pembaruan subtotal per baris, biaya jasa, biaya kirim, dan *grand total* secara seketika ketika memilih material atau mengetik kuantitas, sementara saat formulir dikirim, *server* memvalidasi material tidak duplikat (`distinct`) dan memotong stok secara atomik (`StokService::deductMaterials()`).
   - **Opsi Pengiriman Terintegrasi di Kasir:** Pada `/penjualan/create`, kotak centang *"Perlu Pengiriman ke Lokasi Pelanggan?"* langsung membuka kolom `biaya_pengiriman` agar ongkos antar menyatu dalam `total_bayar` dan Nota Penjualan sebelum transaksi disimpan.
   - **Kontrol Status Modal Kontekstual & Otorisasi Berjenjang:** Peralihan status proyek (`Menunggu → Berjalan → Selesai`) maupun pelunasan (`Belum Lunas → Lunas`) menggunakan modal konfirmasi global dinamis, dengan pembatasan bahwa hanya `Superadmin` yang dapat memverifikasi proyek **`Selesai`** dan mengembalikan status **`Lunas → Belum Lunas`**.
   - **Pembatalan Non-Destruktif (`Dibatalkan`) Khusus `Superadmin`:** Pesanan POS atau Borongan (selama belum `Selesai`) yang dibatalkan oleh `Superadmin` tidak dihapus dari basis data, melainkan dikunci statusnya menjadi `Dibatalkan` sembari memulihkan stok material (`restoreMaterials()`) dan otomatis membatalkan jadwal pengiriman aktifnya.
3. **Report & KPI yang Ditampilkan:**
   - **KPI Pemasukan Lunas Hari Ini (Dashboard):** Menjumlahkan nominal transaksi POS dan pesanan borongan berstatus `Lunas` dengan `tanggal_lunas` hari berjalan, lengkap dengan rincian *Langsung* vs. *Borongan* serta info berjalan *Piutang Belum Lunas*.
   - **Rekap Penjualan & Borongan Lunas (Laporan Operasional Web & PDF):** Menampilkan total pemasukan dan daftar rinci transaksi `Lunas` (mengecualikan `Dibatalkan`) dalam rentang `[dari, sampai]` berdasarkan `tanggal_lunas`, beserta daftar **Transaksi Penjualan Langsung Terbaru** (5 transaksi terakhir) pada Dashboard.

> **[Ruang Screenshot 4.9a — Halaman Buat Transaksi Penjualan Langsung (`GET /penjualan/create`)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Formulir kasir POS dengan beberapa baris material, kotak centang *"Perlu Pengiriman ke Lokasi Pelanggan?"* dalam keadaan tercentang beserta input `biaya_pengiriman`, dan panel kalkulasi total *real-time*.
> - **Saran Keterangan:** *Antarmuka Transaksi Penjualan Langsung (POS) dengan Opsi Pengiriman Terintegrasi.*

> **[Ruang Screenshot 4.9b — Halaman Laporan Operasional Khusus `Superadmin` (`GET /laporan`)]**
> *(Tempel tangkapan layar di sini)*
> - **Kondisi Tampilan:** Halaman `/laporan` menampilkan filter rentang `Dari Tanggal`–`Sampai Tanggal`, tombol **`Unduh Laporan PDF`**, 4 kartu KPI keuangan & stok kritis, serta keempat tabel rekap (*Rekap Penjualan & Borongan Lunas*, *Laporan Sisa Stok Material*, *Rekap Pengadaan Bahan Diterima*, dan *Rekap Penggajian Tukang Dibayar*).
> - **Saran Keterangan:** *Antarmuka Laporan Operasional Berbasis Kas dan Realisasi (4 Kartu KPI & 4 Tabel Rekap).*

---

# BAB V
# PERANCANGAN JAMINAN KEAMANAN DAN KENDALI INTERNAL ERP

## 5.1 Penerapan Segregation of Duties (SoD) Berdasarkan User Role
Untuk mencegah penyalahgunaan wewenang, meminimalisasi risiko kecurangan (*fraud*), serta menjaga validitas data finansial dan persediaan, sistem **ERPIDHO** menerapkan prinsip pemisahan tugas (**Segregation of Duties / SoD**) berbasis peran pengguna. Pengendalian ini ditegakkan secara berlapis melalui *middleware* rute **`EnsureUserHasRole`** (`role:Superadmin`) pada [routes/web.php](../routes/web.php), pemeriksaan otorisasi eksplisit pada level *controller* (`$request->user()->isSuperadmin()`), serta penyembunyian elemen navigasi dan tombol aksi pada templat Blade.

Sistem membagi pengguna ke dalam dua peran resmi: **`Superadmin`** (pemilik usaha dengan otoritas penuh atas kendali finansial, master sensitif, verifikasi, pembatalan, dan laporan) dan **`Admin`** (pengelola operasional harian di toko dengan wewenang terbatas pada pencatatan kasir, borongan aktif, pelanggan, penerimaan pengadaan, dan pengiriman). Pemetaan kewenangan kedua peran disajikan pada **Tabel 18**.

**Tabel 18. Segregation of Duties (SoD)**

| Fitur / Aktivitas Sistem | Peran `Admin` | Peran `Superadmin` | Tujuan Kendali SoD |
| :--- | :---: | :---: | :--- |
| Dashboard Operasional & Daftar Material (`GET /materials`) | Diizinkan | Diizinkan | Memantau stok kritis, transaksi terbaru, dan jadwal harian toko |
| Tambah / Ubah / Hapus Data Material (`BRG-XXXX`) | Ditolak (`403`) | Diizinkan | Mencegah manipulasi harga beli/jual, stok manual, & batas minimum |
| Manajemen Data Pelanggan (`PLG-XXXX`) | Diizinkan | Diizinkan | Mendukung kelancaran transaksi kasir & pencatatan proyek |
| Manajemen Tukang (`TKG-`), Supplier (`SUP-`), & Pengguna (`USR-`) | Ditolak (`403`) | Diizinkan | Melindungi daftar tenaga kerja lapangan, mitra, & akun akses sistem |
| Buat Transaksi POS, Pesanan Borongan, & Jadwal Kirim | Diizinkan | Diizinkan | Menjamin operasional kasir & distribusi tetap berjalan saat pemilik di luar |
| Tandai Pelunasan (`Belum Lunas → Lunas`) | Diizinkan | Diizinkan | Mengonfirmasi penerimaan pembayaran pelanggan di toko |
| Kembalikan Pelunasan (`Lunas → Belum Lunas`) | Ditolak (`403`) | Diizinkan | Mencegah penghapusan atau manipulasi status lunas tanpa otorisasi pemilik |
| Ubah Status Borongan `Menunggu → Berjalan` | Diizinkan | Diizinkan | Mencatat dimulainya eksekusi pekerjaan proyek di lapangan |
| Verifikasi Proyek `Selesai` | Ditolak (`403`) | Diizinkan | Memastikan proyek benar-benar tuntas di lapangan sebelum layak digaji |
| Batalkan POS, Borongan, Jadwal Kirim, & Pengadaan (`Dibatalkan`) | Ditolak (`403`) | Diizinkan | Mengendalikan pemulihan stok atomik & pembatalan entri krusial secara sah |
| Penggajian Tukang & Edit Nominal Gaji (`FR-04`) | Ditolak (`403`) | Diizinkan | Mengamankan otorisasi upah tukang dan pencatatan pengeluaran kas gaji |
| Buat Pengadaan & Konfirmasi Barang Diterima (`FR-05`) | Diizinkan | Diizinkan | Mendukung pencatatan penerimaan stok fisik dari *supplier* tepat waktu |
| Akses Laporan Operasional & Ekspor PDF (`FR-06`) | Ditolak (`403`) | Diizinkan | Menjaga kerahasiaan omzet, pengeluaran gaji/pengadaan, dan profit usaha |

## 5.2 Mekanisme Mitigasi Kesalahan Input dan Validasi Data
ERPIDHO menerapkan mekanisme validasi berlapis di sisi *client* (atribut validasi HTML5 `min`, `max`, `required` dan logika Alpine.js) serta sisi *server* (**Laravel Request Validation** yang dibungkus **Database Transactions**) guna menjaga keutuhan dan akurasi data operasional:

1. **Perlindungan Integritas Stok & Pencegahan *Race Condition*:**
   - Seluruh pengurangan dan pengembalian stok pada Penjualan Langsung maupun Pesanan Borongan dipusatkan pada layanan `StokService` (`deductMaterials()` dan `restoreMaterials()`) di dalam `DB::transaction()` menggunakan penguncian baris basis data **`lockForUpdate()`** pada tabel `materials`.
   - Layanan mengelompokkan kuantitas berdasarkan `material_id` dan menolak seluruh transaksi apabila `stok_sisa < totalNeeded`, sehingga nilai stok gudang mustahil menjadi negatif maupun mengalami selisih akibat dua transaksi bersamaan.
   - Proses penerimaan pengadaan (`PengadaanController::receive()`) juga mengunci baris `pengadaans` dan `materials` dengan `lockForUpdate()` sebelum menambah `stok_sisa` guna mencegah penambahan stok ganda apabila tombol ditekan dua kali secara simultan.
2. **Pencegahan Duplikasi Data Master & Baris Transaksi:**
   - Validasi keunikan `username` (`Rule::unique('users', 'username')`) beserta format `alpha_dash` saat membuat atau memperbarui pengguna sistem.
   - Validasi **`distinct`** pada pemilihan `material_id` untuk mencegah pemilihan barang yang sama berulang kali pada satu formulir di modul POS (`TransaksiPenjualanController`), Borongan (`PesananBoronganController`), dan Pengadaan (`PengadaanController`).
   - Validasi **`distinct`** pada `karyawan_tukang_id` yang dikombinasikan dengan kueri pengecekan langsung terhadap tabel `penggajian_tukangs` dalam transaksi terkunci, sehingga satu tukang tidak mungkin menerima dua slip gaji pada proyek borongan yang sama.
   - Pencegahan pembuatan lebih dari satu `JadwalPengiriman` aktif (selain `Dibatalkan`) untuk kode transaksi atau borongan yang sama.
3. **Validasi Kelayakan Entitas, Rentang Waktu, & Logika Kalender:**
   - **Kelayakan Status Operasional:** Penggajian hanya menerima proyek berstatus `Selesai` (`lockForUpdate()`) dan tukang berstatus `Aktif`; penjadwalan pengiriman hanya menerima pesanan borongan berstatus `Menunggu`/`Berjalan` atau POS beropsi `perlu_pengiriman = true` yang belum dibatalkan.
   - **Jadwal ke Depan Tidak Boleh di Masa Lalu:** `tanggal_kirim >= today` (disertai validasi `jam_kirim >= jam saat ini` bila dikirim hari ini), `tanggal_mulai >= today`, serta `tanggal_target >= tanggal_mulai`.
   - **Pencatatan Historis & Kronologi Pembayaran:** `tanggal_lunas`, `tanggal_pesan`, `tanggal_diproses`, dan `tanggal_dibayar` dibatasi `before_or_equal:today` untuk mendukung pencatatan susulan (*catch-up*) tanpa risiko salah ketik tanggal masa depan; khusus gaji tukang diberlakukan aturan kronologis **`tanggal_dibayar >= tanggal_diproses`**, sedangkan filter periode laporan mewajibkan **`sampai >= dari`**.
4. **Validasi Numerik, Format Kontak, Proteksi Relasi, & Pemulihan Input (`old()`):**
   - Seluruh besaran biaya, harga, nominal gaji, dan kuantitas item divalidasi bertipe `integer` dengan batas bawah eksplisit (`min:0` atau `min:1`). Nomor telepon pada Pelanggan, Tukang, dan Supplier divalidasi dengan pola `regex:/^[0-9+]+$/`.
   - Penghapusan seluruh data master (`Material`, `Pelanggan`, `KaryawanTukang`, `Supplier`, `User`) ditolak oleh *controller* jika masih terikat pada riwayat transaksi, borongan, pengadaan, atau penggajian; selain itu `UserController::destroy()` menolak penghapusan akun yang sedang aktif login.
   - Formulir dinamis mempertahankan nilai **`old()`** apabila terjadi galat validasi sehingga pengguna tidak perlu menginput ulang seluruh baris material atau tukang.

## 5.3 Aturan Override dan Prosedur Persetujuan (Approval Workflow)
Untuk aktivitas yang membawa konsekuensi keuangan maupun integritas operasional, ERPIDHO menerapkan penguncian status satu arah (*one-way lock*), alur persetujuan terotorisasi (*approval*), serta aturan *override* terkontrol oleh `Superadmin`:

1. **Kunci Status Satu Arah (*Immutable States*):**
   - **Penggajian Tukang (`Belum Dibayar → Dibayar`):** Begitu `Superadmin` mengonfirmasi pembayaran (`updateStatus()`), `tanggal_dibayar` disimpan dan entri terkunci permanen; *controller* menolak perubahan balik ke `Belum Dibayar` maupun pengeditan nominal (`update()`) guna menjaga akurasi pengeluaran kas.
   - **Pengadaan Bahan (`Dipesan → Diterima` / `Dibatalkan`):** Status `Dipesan` hanya dapat bergerak sekali menuju `Diterima` (menambah stok atomik) atau `Dibatalkan` (oleh `Superadmin`); setelah itu pengadaan bersifat final dan terkunci.
   - **Proyek Borongan (`Menunggu → Berjalan → Selesai` / `Dibatalkan`):** Status hanya bergerak maju. Peralihan menuju **`Selesai`** merupakan tahap verifikasi final khusus **`Superadmin`** (tidak dapat dimundurkan, dibatalkan, ataupun diubah oleh `Admin`), sedangkan proyek `Menunggu`/`Berjalan` yang dibatalkan menjadi `Dibatalkan` juga terkunci permanen.
   - **Jadwal Pengiriman & Penjualan POS:** Pengiriman wajib berurutan **`Terjadwal → Dikirim → Selesai`** tanpa melompati tahap; status `Selesai` maupun `Dibatalkan` bersifat final. Pada transaksi POS, status `Dibatalkan` mengunci transaksi selamanya setelah stok dikembalikan.
2. **Prosedur *Override* Khusus `Superadmin`:**
   - **Koreksi Pelunasan:** Peralihan mundur dari **`Lunas → Belum Lunas`** pada transaksi POS maupun Pesanan Borongan diblokir untuk `Admin` (`HTTP 403 Forbidden`), namun diizinkan secara terkontrol sebagai hak *override* eksklusif **`Superadmin`** (mengosongkan `tanggal_lunas`) untuk memperbaiki salah pencatatan kasir.
   - **Koreksi Nominal Gaji Tertunda:** Selama slip gaji masih berstatus `Belum Dibayar`, `Superadmin` memiliki otoritas untuk memperbarui `total_gaji` dan `catatan` secara *inline* melalui tombol **`Ubah Nominal`**.
   - **Pembatalan Non-Destruktif (`Dibatalkan`):** Hanya `Superadmin` yang dapat mengeksekusi pembatalan transaksi POS, pesanan borongan (`Menunggu`/`Berjalan`), jadwal pengiriman aktif (`Terjadwal`/`Dikirim`), maupun pengadaan (`Dipesan`) dengan menyimpan entri berstatus `Dibatalkan` sebagai jejak audit.
3. **Prosedur *Override* Peringatan Jadwal Berdekatan:**
   - Bentrokan jadwal pada tanggal dan jam yang persis sama diblokir mutlak. Namun untuk jadwal berdekatan dalam rentang **±1 jam** (selisih ≤ 60 menit), sistem memunculkan *banner* rincian jadwal terkait dan mengizinkan *override* apabila pengelola mencentang persetujuan `confirm_buffer_warning`, yang kemudian direkam permanen pada atribut `catatan_bentrok` (maks. 255 karakter).
4. **Konfirmasi Modal Eksplisit (*Pre-Submit Approval*):**
   - Seluruh aksi pengubahan status proyek, status pengiriman, pelunasan, pembatalan transaksi/order/jadwal/PO, penerimaan stok barang, penandaan gaji `Dibayar`, serta penghapusan data master wajib melewati dialog konfirmasi modal global sebelum permintaan `POST`/`PATCH`/`DELETE` diproses oleh *server*.

## 5.4 Perancangan Pengamanan Akses, Sesi, dan Error Handling
*(Catatan arsitektur: Sesuai desain sistem web server-rendered Laravel ERPIDHO, pengamanan komunikasi pengguna berbasis sesi terenkripsi dan perlindungan form Laravel. Apabila di masa depan dikembangkan integrasi API eksternal atau aplikasi mobile terpisah, otentikasi token seperti Laravel Sanctum dapat ditambahkan di atas lapisan pengendalian berikut).*

1. **Pengamanan Autentikasi & Manajemen Sesi:**
   - Seluruh kata sandi pengguna disimpan dalam bentuk *hash* satu arah (*Bcrypt* via *cast* `'password' => 'hashed'` pada model `User`).
   - Rute `POST /login` dilindungi pembatasan laju permintaan (*rate limiting*) melalui `RateLimiter::for('login')` di [AppServiceProvider.php](../app/Providers/AppServiceProvider.php) sebanyak maksimal **10 percobaan per menit** per kombinasi `username|IP` (mengembalikan `HTTP 429 Too Many Requests` bila terlampaui) untuk menahan serangan *brute-force*.
   - Setiap login berhasil memanggil `$request->session()->regenerate()` guna mencegah serangan *session fixation*, sedangkan aksi keluar (`POST /logout`) menjalankan `Auth::logout()`, `$request->session()->invalidate()`, dan `$request->session()->regenerateToken()`.
   - Daftar kredensial akun demo pada halaman login otomatis disembunyikan apabila aplikasi tidak berjalan di mode lokal (`@if (app()->isLocal())`).
2. **Proteksi Serangan Web (*CSRF, XSS, & SQL Injection*):**
   - Seluruh formulir pengubah data dan aksi status wajib menyertakan token **`@csrf`** serta meta `<meta name="csrf-token">`.
   - Seluruh tampilan antarmuka menggunakan sintaks ekspresi Blade **`{{ ... }}`** yang menerapkan *HTML-escaping* otomatis untuk menangkal serangan *Cross-Site Scripting (XSS)*.
   - Seluruh operasi basis data menggunakan **Eloquent ORM** dan *parameter binding* (tanpa interpolasi kueri SQL mentah), dipadukan dengan pembatasan kolom *mass-assignment* melalui properti `$fillable` pada seluruh model.
   - Pada lingkungan produksi (*Cloud VPS*), jalur pertukaran data diamankan menggunakan enkripsi **SSL/TLS (HTTPS)**.
3. **Penanganan Kesalahan (*Error Handling*) Terkontrol:**
   - Kesalahan logika bisnis (seperti stok kurang, bentrok jadwal, duplikasi item/tukang, proyek belum `Selesai`, atau status yang sudah terkunci) ditangani secara terstruktur dengan melempar `ValidationException` atau pengalihan error berbahasa Indonesia yang jelas bagi pengguna tanpa membocorkan *stack trace* maupun struktur tabel database.
   - Pelanggaran batas hak akses oleh peran `Admin` pada rute maupun aksi khusus `Superadmin` dihentikan dengan **`HTTP 403 Forbidden`**, sedangkan pencarian ID entitas yang tidak tersedia otomatis menghasilkan **`HTTP 404 Not Found`**.

## 5.5 Rancangan Kendali Internal untuk Modul CRM (Pelanggan)
Kendali internal pada modul pengelolaan pelanggan dirancang untuk menjaga kejelasan identitas pemesan, keabsahan kontak proyek, dan keutuhan riwayat piutang:

1. **Identifikasi Unik & Pencegahan Redundansi Data Pelanggan:** Setiap pelanggan memperoleh kode otomatis berurutan `PLG-XXXX` (`CodeGenerator::next`). Pada layar pembuatan transaksi POS maupun Borongan, kasir didorong untuk memilih pelanggan yang sudah terdaftar melalui daftar pencarian pelanggan sebelum memilih opsi *+ Pelanggan Baru* (`StokService::resolvePelanggan()`) sehingga meminimalkan duplikasi profil pelanggan yang sama.
2. **Pemisahan Aturan Wajib vs. Opsional Identitas Pelanggan:** Pada pembelian langsung eceran (POS), sistem mengizinkan transaksi cepat menggunakan mode *Pelanggan Umum* (`pelanggan_id` boleh `null`). Sebaliknya, pada **Pesanan Paket Borongan**, sistem mewajibkan identitas pelanggan (`required_without:pelanggan_id`) disertai validasi format telepon `regex:/^[0-9+]+$/` karena mencakup perjanjian kerja instalasi, tagihan piutang proyek, dan pengiriman material ke lokasi pelanggan.
3. **Proteksi Integritas Riwayat Transaksi & Piutang:** Melalui pemeriksaan pada `PelangganController::destroy()`, data pelanggan yang telah memiliki keterkaitan dengan `TransaksiPenjualan` maupun `PesananBorongan` dilarang keras dihapus agar seluruh arsip nota transaksi, histori borongan, dan catatan piutang tetap valid dan dapat diaudit.

## 5.6 Rancangan Kendali Internal untuk Modul SCM (Stok, Pengadaan & Pengiriman)
Kendali internal pada rantai pasok dan logistik toko memastikan kesesuaian antara catatan digital dan pergerakan fisik barang di gudang:

1. **Kendali Stok Atomik Saat Penjualan & Pembatalan:** Seluruh pemotongan stok pada transaksi POS dan Borongan (`deductMaterials()`) serta pemulihan stok saat pembatalan transaksi/proyek oleh `Superadmin` (`restoreMaterials()`) dikelola secara atomik oleh `StokService` dalam `DB::transaction()` menggunakan `lockForUpdate()`. Sistem menggabungkan kuantitas material identik dan menolak penjualan jika stok fisik tidak mencukupi, sehingga mencegah *overselling* dan inkonsistensi saldo gudang.
2. **Kendali Pengadaan Bahan (`Master Supplier`) & Margin Harga:** Pembuatan PO pengadaan (`PGD-XXXXXX`) wajib merujuk pada `Supplier` terdaftar dengan daftar material unik (`distinct`), tanggal pesan maksimal hari ini, dan kuantitas/harga positif. Penambahan `stok_sisa` serta pembaruan `harga_beli` hanya dipicu sekali saat status berpindah dari `Dipesan` menjadi `Diterima` dengan penguncian baris (`lockForUpdate()`). Jika kenaikan `harga_beli` melewati `harga_jual`, sistem menerbitkan peringatan margin negatif sebagai alarm pengelola, sementara PO `Dipesan` yang batal hanya dapat diubah statusnya menjadi `Dibatalkan` oleh `Superadmin`.
3. **Kendali Penjadwalan Pengiriman & Bentrok Waktu:** Setiap transaksi POS (beropsi `perlu_pengiriman = true`) dan proyek borongan (`Menunggu`/`Berjalan`) dibatasi hanya dapat memiliki maksimal **satu jadwal pengiriman aktif** (selain `Dibatalkan`). Penjadwalan ke masa lalu ditolak; bentrok tepat waktu diblokir mutlak; jadwal berdekatan ±1 jam hanya diizinkan dengan centang persetujuan yang tercatat di `catatan_bentrok`; biaya kirim terkunci sesuai order; alur status berjalan searah (`Terjadwal → Dikirim → Selesai`); dan pembatalan jadwal khusus `Superadmin` otomatis membuka peluang penjadwalan ulang (atau ikut membatalkan jadwal aktif apabila order induknya dibatalkan).

## 5.7 Rancangan Kendali Internal untuk Modul HRM (Karyawan Tukang & Penggajian)
Kendali internal pada modul tenaga kerja lapangan memfokuskan perlindungan terhadap otoritas pengeluaran upah dan kesesuaian terhadap penyelesaian proyek:

1. **Otorisasi Eksklusif `Superadmin` pada Data Master & Penggajian:** Seluruh rute pengelolaan master tukang (`/tukangs`) serta halaman pemrosesan, koreksi nominal, pelunasan, dan cetak slip gaji (`/penggajian`) berada di dalam grup *middleware* `role:Superadmin`, mencegah `Admin` melihat maupun memanipulasi data tenaga kerja serta pengeluaran upah. Penghapusan data tukang pada master juga diblokir apabila tukang tersebut telah memiliki catatan pada `penggajian_tukangs`.
2. **Validasi Kelayakan Proyek `Selesai` & Anti-Duplikasi Slip:** Sistem mensyaratkan proyek borongan **harus sudah berstatus `Selesai`** terlebih dahulu sebelum muncul pada daftar pilihan penggajian dan diverifikasi kembali di dalam `DB::transaction()` (`lockForUpdate()`). Hanya tukang berstatus **`Aktif`** yang dapat dipilih (`Rule::exists` bersyarat `Aktif`), disertai validasi `distinct` dan pengecekan tabel `penggajian_tukangs` guna mencegah penerbitan dua slip gaji untuk tukang yang sama pada satu proyek.
3. **Kendali Koreksi Nominal Terbatas, Kronologi Kas, & Imutabilitas Slip `Dibayar`:** Selama slip masih berstatus `Belum Dibayar`, `Superadmin` dapat melakukan penyesuaian nominal atau catatan melalui fitur **`Ubah Nominal`**. Namun ketika gaji dibayarkan, tanggal pembayaran wajib memenuhi aturan kronologis **`tanggal_dibayar >= tanggal_diproses`** serta `<= hari ini`, dan status **`Dibayar`** langsung mengunci baris gaji secara permanen sehingga nominal tidak dapat diedit ulang maupun dikembalikan ke `Belum Dibayar`. Dengan demikian, nilai pengeluaran gaji pada Laporan Operasional selalu terjamin keabsahannya secara *cash-basis*.

## 5.8 Rancangan Kendali Internal untuk Modul Sales / POS (Penjualan & Borongan)
Kendali internal pada aktivitas komersial toko menjamin keakuratan harga jual, pemisahan piutang, dan otorisasi penyelesaian maupun pembatalan pesanan:

1. **Integritas Harga Jual & Kalkulasi *Server-Side*:** Walaupun antarmuka Alpine.js menghitung estimasi total secara seketika untuk kemudahan kasir, seluruh `harga_satuan`, `subtotal`, serta total tagihan akhir (`total_bayar` / `total_biaya`) **dihitung ulang sepenuhnya di sisi *server*** dengan membaca `harga_jual` resmi dari tabel `materials` (di dalam `lockForUpdate()`). Hal ini menutup celah manipulasi harga atau total transaksi dari sisi peramban (*client-side tampering*), sekaligus memvalidasi larangan item ganda (`distinct`).
2. **Pemisahan Alur Entitas, Proteksi Pelunasan, & Pembatalan Non-Destruktif:** Penjualan material langsung (`TRX-XXXXXX`) dan paket proyek borongan (`BRN-XXXXXX`) dicatat pada entitas dan jalur PDF terpisah agar tidak mencampurkan pendapatan eceran dengan jasa pemasangan. Hanya transaksi berstatus `Lunas` yang diakui sebagai pemasukan pada Dashboard dan Laporan Operasional berdasarkan `tanggal_lunas` (`<= hari ini`). Peran `Admin` hanya dapat menandai `Belum Lunas → Lunas`, sedangkan hak mengembalikan status **`Lunas → Belum Lunas`** dan hak pembatalan **`Dibatalkan`** (yang memulihkan stok dan membatalkan jadwal aktif tanpa menghapus histori baris transaksi) dibatasi eksklusif untuk **`Superadmin`**.
3. **Kendali Progres Proyek & Penguncian Status `Selesai`:** Pada proyek borongan, status bergerak searah (`Menunggu → Berjalan → Selesai`). Peran `Admin` hanya dapat memajukan status awal hingga `Berjalan`, sedangkan wewenang verifikasi proyek menjadi **`Selesai`** dikunci khusus bagi **`Superadmin`** (`403 Forbidden` bagi `Admin`). Setelah berstatus `Selesai` (atau `Dibatalkan`), seluruh status proyek dan opsi pembatalan terkunci permanen demi menjaga validitas dasar penggajian tukang serta laporan usaha.

---

## DAFTAR PUSTAKA

- Jawadekar, W. S. (2004). *Software Engineering: Principles and Practice* (1st ed.). New Delhi: Tata McGraw-Hill Publishing Company Limited.
- Satzinger, J. W., Jackson, R. B., & Burd, S. D. (2007). *Systems Analysis and Design in a Changing World* (4th ed.). Canada: Thomson Course Technology.

---

## LAMPIRAN PRAKTIS: CHECKLIST PENGAMBILAN SCREENSHOT APLIKASI

*(Jalankan aplikasi lokal lalu gunakan akun sample pada mode lokal: **`superadmin` / `password`** dan **`admin` / `password`** untuk mengambil seluruh tangkapan layar berikut sebelum menempelkannya pada slot yang tersedia di **Bab IV** dan menyusunnya ke `.docx`)*:

| No | Kode Slot | Subbab | Akun & Rute URL | Skenario / Kondisi Layar yang Disarankan |
| :---: | :---: | :---: | :--- | :--- |
| 1 | `4.2a` | `4.2` | Guest — `GET /login` | Form login lengkap beserta kotak kredensial demo lokal `superadmin` / `admin`. |
| 2 | `4.2b` | `4.2` | `superadmin` — `GET /dashboard` | Layar desktop penuh menampilkan *sidebar*, 4 kartu KPI, stok kritis, jadwal terdekat, dan POS terbaru. |
| 3 | `4.2c` | `4.2` | `superadmin` — `GET /dashboard` | Mode mobile DevTools Chrome (~390px) memperlihatkan tombol cepat `+ Kasir (POS)` & `+ Borongan` atau *drawer* terbuka. |
| 4 | `4.3a` | `4.3` | `superadmin` — `GET /borongan/{id}` | Buka detail `BRN-000002` (berstatus `Berjalan` & `Belum Lunas`) agar kontrol proyek, pelunasan, pembatalan, dan PDF tampak lengkap. |
| 5 | `4.3b` | `4.3` | `admin` — `GET /dashboard` | Login sebagai `admin` untuk menunjukkan menu `Khusus Superadmin` tersembunyi di *sidebar* dan kartu ke-4 menjadi *Pengadaan Dalam Proses*. |
| 6 | `4.5a` | `4.5` | `superadmin` — `/penggajian` atau `/borongan/{id}` | Klik `Tandai Dibayar` pada `GAJ-000002` atau `Batalkan Borongan` pada `BRN-000002` *(tanpa menekan Ya bila belum ingin mengubah data)* untuk memotret Modal Konfirmasi Global. |
| 7 | `4.5b` | `4.5` | `superadmin` — `/borongan/{id}/pdf` atau `/penggajian/{id}/pdf` | Buka salah satu dokumen PDF (*Nota Borongan* `BRN-000001` atau *Slip Gaji* `GAJ-000001`) di browser. |
| 8 | `4.6` | `4.6` | `superadmin` / `admin` — `GET /pelanggans` | Daftar pelanggan `PLG-XXXX` + bilah pencarian (bisa ditambah *crop* tombol *Inline Quick-Create Pelanggan* pada `/penjualan/create`). |
| 9 | `4.7a` | `4.7` | `superadmin` / `admin` — `GET /pengadaan` | Kondisi stok kritis aktif (`BRG-0002`, `BRG-0004`) dengan *banner* merah + tombol `+ Buat Pengadaan Stok Kritis` & tabel `PGD-000001`. |
| 10 | `4.7b` | `4.7` | `superadmin` / `admin` — `GET /pengiriman/create` | Buat jadwal sementara untuk `TRX` atau borongan baru pada tanggal yang sama dengan `JDW-000001` pukul `09:30` (agar muncul *banner* kuning ±1 jam + centang konfirmasi) atau `09:00` (blokir merah). |
| 11 | `4.8` | `4.8` | `superadmin` — `GET /penggajian` | Tampak dropdown proyek `Selesai` (`BRN-000001`), form kiri, kartu tertunggak, tombol `Ubah Nominal` & `Tandai Dibayar` (`GAJ-000002`), dan badge terkunci `Dibayar` (`GAJ-000001`). |
| 12 | `4.9a` | `4.9` | `superadmin` / `admin` — `GET /penjualan/create` | Tambahkan beberapa baris material, centang *"Perlu Pengiriman ke Lokasi Pelanggan?"*, isi biaya kirim, dan tangkap kalkulasi total *real-time*. |
| 13 | `4.9b` | `4.9` | `superadmin` — `GET /laporan` | Pilih rentang tanggal yang mencakup 1 minggu terakhir agar seluruh 4 kartu KPI dan 4 tabel rekap terisi data sample (*seeded*). |

