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
Antarmuka **ERPIDHO** dirancang sebagai *Responsive Web Application* yang mencakup 6 kelompok modul antarmuka:
1. **Autentikasi & Data Master (`FR-01`):** Login berbasis `username` (kotak akun demo otomatis disembunyikan pada mode *production* via `@if (app()->isLocal())`) serta pengelolaan `Material`, `Pelanggan`, `Karyawan Tukang`, `Supplier`, dan `Pengguna Sistem`.
2. **Penjualan Langsung (POS) & Pesanan Paket Borongan (`FR-02`):** Form dinamis multi-item (`distinct`), halaman detail, kontrol status proyek/pembayaran, tombol pembatalan khusus `Superadmin`, dan unduh Nota PDF.
3. **Penjadwalan Pengiriman (`FR-03`):** Daftar jadwal, form penjadwalan dengan deteksi bentrok waktu, kontrol status bertahap, dan tombol pembatalan khusus `Superadmin`.
4. **Penggajian Tukang (`FR-04`):** Halaman khusus `Superadmin` untuk input gaji tukang aktif pada proyek berstatus `Selesai`, edit nominal/catatan selama `Belum Dibayar`, konfirmasi pembayaran (`Dibayar`), dan cetak Slip Gaji PDF.
5. **Pengadaan & Pemantauan Stok (`FR-05`):** Panel peringatan stok kritis, tombol *pre-fill* otomatis stok kritis, konfirmasi barang diterima (+ stok & update harga beli), pembatalan PO `Dipesan` khusus `Superadmin`, serta PDF Daftar Pesanan Bahan.
6. **Dashboard & Pelaporan Operasional (`FR-06`):** Ringkasan KPI harian pada Dashboard, filter periode laporan (`sampai >= dari`), 4 tabel rekap lengkap, dan ekspor Laporan Operasional PDF.

## 4.2 Sistem Desain dan Standar Visual
1. **Tipografi & Hierarki:** Font web **Instrument Sans** (400–700) + `font-mono` untuk seluruh kode referensi sistem (`USR-`, `BRG-`, `PLG-`, `TKG-`, `SUP-`, `TRX-`, `BRN-`, `JDW-`, `GAJ-`, `PGD-`), serta font PDF **DejaVu Sans**.
2. **Palet Warna & Makna Semantik (*Badge*):**
   - **Navigasi & Latar:** *Sidebar* `Slate-900` (`#0F172A`), latar konten `Slate-50` (`#F8FAFC`), kartu `White` (`#FFFFFF`), aksen utama `Amber-500` (`#F59E0B`).
   - **Hijau (*Emerald*):** Status tuntas/aman (`Lunas`, `Selesai`, `Diterima`, `Dibayar`, `Stok Aman`, `Aktif`).
   - **Kuning (*Amber*):** Status menunggu/tertunda (`Menunggu`, `Belum Lunas`, `Terjadwal`, `Dipesan`, `Belum Dibayar`).
   - **Biru (*Sky*):** Status berjalan (`Berjalan`, `Dikirim`).
   - **Merah (*Rose*):** Peringatan kritis atau status dibatalkan/destruktif (`Stok Kritis`, `Dibatalkan`, tombol `Hapus` / `Batalkan`).
3. **Responsivitas:** *Sidebar* permanen di desktop (`lg`) dan *slide-over drawer* di mobile dengan tombol cepat `+ Kasir (POS)` dan `+ Borongan`.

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

## 4.4 Aksesibilitas (WCAG 2.1 Level AA)
Kontras tinggi teks `Slate-900`/`White`, struktur semantik HTML5 (`<aside>`, `<nav>`, `<header>`, `<main>`, `<section>`, `<thead>`/`<tbody>`), dialog konfirmasi global dengan `role="dialog"`, `aria-modal="true"`, `aria-labelledby`, penutupan via tombol `Escape`, serta `aria-label` pada tombol menu mobile dan `<label>` eksplisit pada setiap input.

## 4.5 Komponen UI yang Digunakan dalam Pengembangan ERP
1. **Navbar & Responsive Sidebar** (`layouts/app.blade.php`) dengan *badge* stok kritis dan indikator peran (`Superadmin` / `Admin`).
2. **Summary Stat Cards** 4 kolom pada Dashboard & Laporan.
3. **Data Tables & Filter Bar** responsif dengan pencarian, filter status, dan paginasi Laravel.
4. **Dynamic Multi-Item Form (Alpine.js)** pada POS, Borongan, Pengadaan, dan Penggajian (termasuk form inline edit nominal gaji).
5. **Status Badges (`components/badge.blade.php`) & Alert Banners**.
6. **Global Confirmation Modal** (`app.blade.php` & `resources/js/app.js`).
7. **PDF Document Templates** (`resources/views/pdf/*.blade.php`).

## 4.6 Desain Antarmuka Modul CRM (Pelanggan & Layanan Pesanan)
- **Antarmuka:** Halaman `/pelanggans` (`PLG-XXXX`, pencarian cepat, CRUD) terintegrasi dengan form POS dan Borongan.
- **Inovasi:** *Inline Quick-Create Pelanggan* langsung di layar kasir/borongan tanpa berpindah halaman.
- **KPI:** Riwayat transaksi per pelanggan dan KPI *Piutang Belum Lunas* di Dashboard & Laporan.

## 4.7 Desain Antarmuka Modul SCM (Persediaan, Pengadaan & Pengiriman)
- **Antarmuka:** `/materials`, `/pengadaan`, `/suppliers`, dan `/pengiriman`.
- **Inovasi:** *One-Click Pre-fill Pengadaan Stok Kritis*, *Two-Tier Delivery Conflict Guard*, pemisahan `biaya_pengiriman` saat order dari jadwal logistik, serta peringatan margin negatif saat barang diterima.
- **KPI:** Jumlah item stok kritis *real-time*, Laporan Sisa Stok Material, nilai Pengadaan Diterima vs. Total Dipesan, dan agenda pengiriman terdekat.

## 4.8 Desain Antarmuka Modul HRM (Karyawan Tukang & Penggajian)
- **Antarmuka:** `/tukangs` (`TKG-XXX`, status `Aktif`/`Nonaktif`) dan `/penggajian` (khusus `Superadmin`).
- **Inovasi:** *Direct Payroll Assignment* pada proyek `Selesai`, input `total_gaji` manual + `catatan`, fitur koreksi **`Ubah Nominal`** selama `Belum Dibayar`, validasi kronologis `tanggal_dibayar >= tanggal_diproses`, serta kunci status `Dibayar` satu arah + Slip Gaji PDF.
- **KPI:** Total gaji belum dibayar di Dashboard & Penggajian, serta pengeluaran gaji dibayar di Laporan Operasional.

## 4.9 Desain Antarmuka Modul Sales / POS (Penjualan Langsung & Pesanan Borongan)
- **Antarmuka:** `/penjualan` (`TRX-`) dan `/borongan` (`BRN-`) dengan daftar terpisah, form real-time Alpine.js, halaman detail, kontrol status modal, dan Nota PDF.
- **Inovasi:** Pemisahan transaksi POS vs. Borongan, sakelar pengiriman terintegrasi di kasir, serta fitur pembatalan non-destruktif (`Dibatalkan`) khusus `Superadmin` yang mengembalikan stok otomatis.
- **KPI:** Pemasukan Lunas Hari Ini di Dashboard dan Rekap Penjualan & Borongan Lunas + Piutang di Laporan Operasional.

---

# BAB V
# PERANCANGAN JAMINAN KEAMANAN DAN KENDALI INTERNAL ERP

## 5.1 Penerapan Segregation of Duties (SoD) Berdasarkan User Role
ERPIDHO menerapkan pemisahan tugas berbasis peran melalui *middleware* `EnsureUserHasRole` (`role:Superadmin`) pada [routes/web.php](../routes/web.php) dan pemeriksaan otorisasi di *controller* untuk dua peran: **`Superadmin`** dan **`Admin`**.

**Tabel 18. Segregation of Duties (SoD)**

| Fitur / Aktivitas Sistem | Peran `Admin` | Peran `Superadmin` | Tujuan Kendali SoD |
| :--- | :---: | :---: | :--- |
| Dashboard Operasional & Daftar Material | Diizinkan | Diizinkan | Memantau stok dan jadwal harian toko |
| Tambah / Ubah / Hapus Data Material | Ditolak (`403`) | Diizinkan | Mencegah manipulasi harga jual/beli & batas stok |
| Manajemen Data Pelanggan (`PLG-`) | Diizinkan | Diizinkan | Mendukung kelancaran transaksi kasir & borongan |
| Manajemen Tukang (`TKG-`), Supplier (`SUP-`), & Pengguna (`USR-`) | Ditolak (`403`) | Diizinkan | Melindungi data tenaga kerja, mitra, & akun akses |
| Buat Transaksi POS, Pesanan Borongan, & Jadwal Kirim | Diizinkan | Diizinkan | Operasional kasir & pengiriman tetap berjalan di toko |
| Tandai Pelunasan (`Belum Lunas → Lunas`) | Diizinkan | Diizinkan | Mengonfirmasi penerimaan pembayaran di toko |
| Batalkan Pelunasan (`Lunas → Belum Lunas`) | Ditolak (`403`) | Diizinkan | Mencegah penghapusan status lunas tanpa otorisasi |
| Ubah Status Borongan `Menunggu → Berjalan` | Diizinkan | Diizinkan | Mencatat dimulainya pekerjaan lapangan |
| Verifikasi Proyek `Selesai` | Ditolak (`403`) | Diizinkan | Memastikan proyek benar-benar tuntas sebelum digaji |
| Batalkan POS, Borongan, Jadwal Kirim, & Pengadaan (`Dibatalkan`) | Ditolak (`403`) | Diizinkan | Mengendalikan pemulihan stok & pembatalan entri krusial |
| Penggajian Tukang & Edit Nominal Gaji (`FR-04`) | Ditolak (`403`) | Diizinkan | Mengamankan verifikasi upah & pengeluaran kas |
| Buat Pengadaan & Konfirmasi Barang Diterima (`FR-05`) | Diizinkan | Diizinkan | Mendukung penerimaan stok fisik tepat waktu |
| Akses Laporan Operasional & Ekspor PDF (`FR-06`) | Ditolak (`403`) | Diizinkan | Menjaga kerahasiaan omzet, pengeluaran, dan keuangan |

## 5.2 Mekanisme Mitigasi Kesalahan Input dan Validasi Data
1. **Integritas Stok & Anti-*Race Condition*:** Pemotongan dan pemulihan stok terpusat pada `StokService` (`deductMaterials()` & `restoreMaterials()`) di dalam `DB::transaction()` menggunakan `lockForUpdate()`. Penerimaan pengadaan juga mengunci baris dengan `lockForUpdate()` untuk mencegah penambahan stok ganda.
2. **Pencegahan Duplikasi:** Validasi `unique` pada `username`; validasi **`distinct`** pada `material_id` di POS, Borongan, dan Pengadaan; serta validasi `distinct` + cek database `penggajian_tukangs` agar satu tukang tidak menerima dua slip pada proyek yang sama.
3. **Validasi Kelayakan & Rentang Waktu:**
   - Hanya proyek `Selesai` dan tukang `Aktif` yang diterima pada penggajian; hanya proyek `Menunggu`/`Berjalan` dan POS aktif yang dapat dijadwalkan pengirimannya.
   - `tanggal_kirim >= today` (dan `jam_kirim >= jam saat ini` jika hari ini), `tanggal_mulai >= today`, `tanggal_target >= tanggal_mulai`, tanggal historis `<= today`, `tanggal_dibayar >= tanggal_diproses`, serta filter laporan `sampai >= dari`.
4. **Proteksi Penghapusan Master & Pemulihan Form:** Penghapusan master yang sudah berelasi ditolak, pengguna tidak dapat menghapus akunnya sendiri, dan form dinamis mempertahankan `old()` saat terjadi error validasi.

## 5.3 Aturan Override dan Prosedur Persetujuan (Approval Workflow)
1. **Kunci Status Satu Arah (*Immutable States*):**
   - Penggajian `Dibayar` terkunci permanen (tidak dapat kembali ke `Belum Dibayar` maupun diubah nominalnya).
   - Pengadaan `Diterima` dan `Dibatalkan` terkunci permanen.
   - Proyek Borongan `Selesai` dan `Dibatalkan` terkunci permanen.
   - Jadwal Pengiriman `Selesai` dan `Dibatalkan` terkunci permanen; POS `Dibatalkan` terkunci permanen.
2. **Prosedur *Override* Khusus `Superadmin`:** Hanya `Superadmin` yang dapat mengembalikan pelunasan `Lunas → Belum Lunas`, mengedit nominal/catatan gaji `Belum Dibayar`, dan mengeksekusi pembatalan status menjadi `Dibatalkan`.
3. **Prosedur *Override* Jadwal Berdekatan:** Bentrok jam persis diblokir mutlak; selisih ≤ 1 jam diizinkan bila pengguna mencentang konfirmasi persetujuan dan terekam pada `catatan_bentrok`.
4. **Konfirmasi Modal Eksplisit:** Seluruh aksi perubahan status, pelunasan, pembatalan, penerimaan barang, pembayaran gaji, dan penghapusan master wajib dikonfirmasi melalui modal dialog global sebelum request dikirim ke server.

## 5.4 Perancangan Pengamanan Akses, Sesi, dan Error Handling
- **Autentikasi & Sesi:** Bcrypt *password hashing*, `RateLimiter::for('login')` 10 percobaan/menit per `username|IP`, regenerasi ID sesi saat login (`$request->session()->regenerate()`), serta penyembunyian kredensial demo di luar environment lokal (`@if (app()->isLocal())`).
- **Proteksi Serangan Web:** Token `@csrf` pada seluruh form pengubah state, HTML *escaping* otomatis Blade `{{ ... }}` untuk mencegah XSS, kueri parameter-bound Eloquent ORM + `$fillable` untuk mencegah SQL Injection & *mass-assignment*, serta SSL (HTTPS) di Cloud VPS.
- **Error Handling:** Galat bisnis dilempar sebagai `ValidationException` berbahasa Indonesia tanpa membocorkan detail skema database; pelanggaran hak akses mengembalikan `HTTP 403 Forbidden`, dan ID tidak valid mengembalikan `HTTP 404 Not Found`.

## 5.5 – 5.8 Kendali Internal per Modul ERP
- **Modul CRM (`Pelanggan`):** Kode berurutan `PLG-XXXX`, pemisahan pelanggan opsional pada POS vs. wajib pada Borongan, serta pemblokiran hapus pelanggan yang memiliki riwayat transaksi/borongan.
- **Modul SCM (`Material`, `Pengadaan`, `Pengiriman`):** Pemotongan/pemulihan stok atomik (`lockForUpdate()`), PO wajib merujuk `Supplier` terdaftar dengan item `distinct`, peringatan margin negatif saat `harga_beli > harga_jual`, 1 jadwal aktif per pesanan dengan validasi bentrok 2 tingkat, serta pembatalan PO/jadwal khusus `Superadmin`.
- **Modul HRM (`Tukang` & `Penggajian`):** Otorisasi eksklusif `Superadmin`, wajib proyek `Selesai` dan tukang `Aktif`, anti-duplikasi slip per proyek, edit nominal hanya saat `Belum Dibayar`, validasi `tanggal_dibayar >= tanggal_diproses`, serta imutabilitas slip `Dibayar` sebagai dasar pengeluaran kas laporan.
- **Modul Sales / POS (`Penjualan` & `Borongan`):** Kalkulasi ulang harga dan total di *server* dari tabel `materials`, pemisahan entitas POS (`TRX-`) vs. Borongan (`BRN-`), pelaporan berbasis `tanggal_lunas`, koreksi `Lunas` & pembatalan pesanan + pemulihan stok khusus `Superadmin`, serta penguncian status `Selesai`.

