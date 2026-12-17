# Audit Konsistensi Istilah, Diagram, dan ERD pada Dokumen PRD — ERPIDHO

Dokumen ini merangkum hasil audit konsistensi istilah (*Area Fungsional*, *Kebutuhan Fungsional*, *Kamus Data*), pemodelan diagram (*Diagram Konteks*, *DFD Level 1*, *DFD Level 2*), serta *ER-Diagram* pada [PRD Erphido.pdf](../PRD%20Erphido.pdf) (halaman 1–56), sekaligus menyertakan **daftar saran perbaikan terstruktur** agar naskah laporan selaras secara internal maupun dengan kondisi kode aplikasi ERPIDHO terkini.

---

## 1. Perbedaan Konsep: Area Fungsional vs. Kebutuhan Fungsional

Secara konsep rekayasa perangkat lunak dan di dalam [PRD Erphido.pdf](../PRD%20Erphido.pdf), **Area Fungsional** dan **Kebutuhan Fungsional** adalah **dua istilah yang berbeda**:

| Aspek | Area Fungsional | Kebutuhan Fungsional (*Functional Requirements*) |
| :--- | :--- | :--- |
| **Definisi** | Pengelompokan **ranah/fungsi bisnis perusahaan** berdasarkan aktivitas operasional usaha. | Rincian **kemampuan dan perilaku spesifik yang harus dijalankan sistem** perangkat lunak. |
| **Lokasi di PRD** | Bab II Bagian 2.2 (hal. 11–12). | Bab III Bagian 3.1, Tabel 2 (hal. 15–16). |
| **Cakupan di PRD** | **5 Area Fungsional:**<br>1. Penjualan & Pelayanan (*Sales & POS*)<br>2. Persediaan & Gudang (*Inventory Management*)<br>3. Pengadaan (*Procurement*)<br>4. Penggajian Karyawan Tukang (*Payroll & Workforce Management*)<br>5. Penjadwalan & Pengiriman (*Scheduling & Delivery*) | **6 Kebutuhan Fungsional:**<br>• `FR-01`: Mengelola Autentikasi & Data Master (*Proses 1.0*)<br>• `FR-02`: Mengelola Penjualan & Pesanan Borongan (*Proses 2.0*)<br>• `FR-03`: Mengelola Penjadwalan Pengiriman (*Proses 3.0*)<br>• `FR-04`: Mengelola Penggajian Tukang (*Proses 4.0*)<br>• `FR-05`: Mengelola Pengadaan & Pemantauan Stok (*Proses 5.0*)<br>• `FR-06`: Mengelola Pelaporan Operasional (*Proses 6.0*) |

### Ketidaksinkronan Pengelompokan Modul Antarbab
Di dalam satu dokumen PRD, terdapat **4 skema pengelompokan modul** yang berbeda antarbab:
1. **Bab I Bagian 1.3 (hal. 9):** Menyebut **4 modul inti** (*Stok/Pengadaan, POS Penjualan/Borongan, Gaji Karyawan Tukang, Penjadwalan*).
2. **Bab II Bagian 2.2 (hal. 11–12):** Menyebut **5 Area Fungsional** (*Sales & POS, Inventory Management, Procurement, Payroll & Workforce Management, Scheduling & Delivery*).
3. **Bab III Bagian 3.1 (hal. 15–16):** Menjadi **6 Kebutuhan Fungsional** (`FR-01` s.d. `FR-06`).
4. **Bab IV Bagian 4.6–4.9 (hal. 42–49):** Berubah menjadi **4 modul ERP klasik**: **CRM** (*Pelanggan & Layanan Pesanan*), **SCM** (*Persediaan, Pengadaan & Pengiriman*), **HRM** (*Karyawan Tukang & Penggajian*), dan **Sales / POS** (*Penjualan Langsung & Pesanan Borongan*). Modul Autentikasi/Pengguna dan Laporan Operasional tidak memiliki sub-bab tersendiri pada 4.6–4.9 meski dibahas di 4.1 serta Gambar 5 dan Gambar 16.

**Saran Perbaikan:**
- Tambahkan **tabel pemetaan eksplisit** di akhir Bab II atau awal Bab III dan Bab IV yang menghubungkan:
  `Area Fungsional (Bab II)` ↔ `Kebutuhan Fungsional FR-01–FR-06 (Bab III)` ↔ `Modul Antarmuka CRM / SCM / HRM / Sales-POS (Bab IV)`.
- Pada Bab I Bagian 1.3, selaraskan redaksi *"4 modul inti"* agar sejalan dengan cakupan autentikasi, data master, dan pelaporan operasional.

---

## 2. Audit Istilah, Redaksi, dan Tabel Entitas di PRD

### 2.1 Inkonsistensi Internal di Naskah PRD
1. **Salah Judul Tabel pada Entitas Transaksi Penjualan (hal. 7 & hal. 27):**
   - Sub-bab **3.3.6** berjudul **`Entitas Transaksi Penjualan`**, tetapi judul tabel di bawahnya tertulis **`Tabel 9. Entitas Pesanan_Borongan`** (dan ikut tercetak ganda di Daftar Tabel hal. 7 bersama `Tabel 10. Entitas Pesanan_Borongan`), padahal kolom-kolom di dalamnya adalah `transaksi_penjualans` (`kode_transaksi`, `total_bayar`, dst.).
2. **Penomoran `Tabel 16` Ganda (hal. 7 & hal. 31):**
   - Dua tabel berbeda sama-sama diberi nomor `Tabel 16`: `Tabel 16. R3: Relasi Detail_Pengadaan` dan `Tabel 16. Deskripsi Kebutuhan Non Fungsional`.
3. **Gaya Penamaan Sub-bab Entitas Tidak Seragam (hal. 25–31):**
   - Sebagian menggunakan spasi (`Entitas Pengguna`, `Entitas Transaksi Penjualan`, `Entitas Pengadaan`), sebagian menggunakan underscore (`Entitas Karyawan_Tukang`, `Entitas Pesanan_Borongan`, `Entitas Jadwal_Pengiriman`, `Entitas Penggajian_Tukang`).
   - Sub-bab `3.3.13 Relasi Detail_Pengadaan` kehilangan prefiks `R3:` pada judul sub-bab (padahal `3.3.11` menulis `R1:` dan `3.3.12` menulis `R2:`, dan judul tabelnya sendiri menulis `R3:`).
4. **Catatan Penyuntingan Tertinggal di Kamus Data (hal. 17):**
   - Pada poin `dtTukang`, masih tertulis keterangan revisi: `dtTukang = kode_tukang + nama_tukang + no_telepon + status_karyawan (kolom tarif_pengerjaan dihapus)`.
5. **Inkonsistensi Basis Data antara Abstrak dan Bab III:**
   - **Abstrak (hal. 2)** masih menyebut **MySQL** sebagai media basis data, sedangkan **Bab III Bagian 3.5.5 & 3.6 (hal. 33–34)** menyebut **SQLite / Supabase PostgreSQL**.
6. **Inkonsistensi Jumlah Teknik Pengumpulan Kebutuhan (Bab II Bagian 2.1, hal. 11):**
   - Paragraf pembuka menulis ***"digunakan tiga kombinasi teknik utama"***, tetapi daftarnya hanya mencantumkan **2 poin** (`1. Wawancara Terstruktur & Mendalam` dan `2. Analisis Dokumen & Artefak`).
7. **Redaksi Tumpang Tindih & Typo:**
   - `Tabel 2 FR-01` (hal. 15) menggabungkan kalimat baru dan lama (*"...Supplier, dan Pengguna.Sistem menyediakan autentikasi login... serta pengelolaan data master material, pelanggan, dan karyawan tukang."* — tanpa spasi setelah titik dan kalimat kedua tidak menyebut Supplier & Pengguna).
   - Typo lain: `PerangkatLunak` tanpa spasi (hal. 4 & 32), `Sistem Sistem Informasi` ganda (hal. 33), `Rancancgan` (hal. 5 & 55), `karyawan Tukang` huruf kecil (hal. 16), serta penggunaan `erphido` vs `ERPIDHO` (nama resmi aplikasi adalah **`ERPIDHO`**).

---

## 3. Audit Diagram Konteks, DFD, dan Kamus Data

1. **Data Store `D13 Supplier` Hilang di DFD Level 1 (`Gambar 2`, hal. 19):**
   - Pada **Gambar 2 (DFD Level 1)**, data store yang digambarkan hanya `D1` s.d. `D12`, sedangkan `Supplier` hanya muncul sebagai entitas eksternal.
   - Padahal pada **Tabel 3 (Proses 5.0 & 6.0, hal. 23)** sudah tertulis referensi **`D13 Supplier`**, dan pada **Gambar 4 (ER-Diagram, hal. 24)** tabel `SUPPLIERS` sudah ada.
   - Selain itu, pada **Tabel 3 Proses 1.0 (hal. 20)**, kolom output baru menulis `Update D1, D2, D3, D4` (belum mencantumkan `D13`).
2. **Ketidaksinkronan Penulisan Nama Aliran Data:**
   - **Gambar 1 & Gambar 2** menulis `Verifikasi Proyek dan Gaji` (pakai spasi dan kata `dan`), sementara **Kamus Data (hal. 18)** dan **Tabel 3 Proses 4.0 (hal. 22)** menulis `Verifikasi_Proyek_&_Gaji`.
   - Dokumen PDF pengadaan disebut **`Daftar_Pesanan_Bahan`** di Kamus Data (hal. 18) & DFD, **`daftar pesanan`** di `Tabel 2 FR-05` (hal. 15), dan **`Daftar Pesanan Pengadaan`** di Bab IV 4.5 (hal. 41).
   - KPI piutang disebut `total_piutang_belum_lunas` di Kamus Data (hal. 19) dan `totalPiutangBelumLunas` di Bab IV 4.6 (hal. 43).
3. **Alur Proses yang Perlu Disinkronkan dengan Aplikasi Final:**
   - **Peran Pengguna (`FR-01` & Bab V SoD):** Istilah **`Pemilik`** sekarang diubah menjadi **`Superadmin`**, dan **`Keluarga`** diubah menjadi **`Admin`**.
   - **Proses 2.2 & 2.3 (`FR-02`):** Penjualan POS dan Borongan kini melarang pemilihan material ganda dalam satu transaksi/pesanan (`distinct`).
   - **Proses 3.0 (`FR-03`):** Proyek borongan berstatus `Selesai` atau `Dibatalkan`, serta transaksi POS `Dibatalkan`, ditolak dari penjadwalan pengiriman; namun pesanan yang jadwal sebelumnya berstatus `Dibatalkan` dapat dijadwalkan ulang.
   - **Proses 4.0 (`FR-04`):** Halaman Penggajian hanya menerima proyek borongan yang **sudah berstatus `Selesai`** (tidak lagi otomatis mengubah proyek `Menunggu`/`Berjalan` menjadi `Selesai` di menu Penggajian), mewajibkan tukang berstatus `Aktif` di validasi server, mewajibkan `tanggal_dibayar >= tanggal_diproses`, serta menyediakan fitur **edit nominal/catatan gaji** untuk status `Belum Dibayar`.
   - **Proses 2.2, 2.3, 3.0, 5.0 (Fitur Pembatalan Khusus `Superadmin`):** Menambahkan status `Dibatalkan` (entri tidak dihapus) pada POS, Borongan, Pengiriman, dan Pengadaan `Dipesan`; pembatalan POS/Borongan mengembalikan stok material secara atomik (`StokService::restoreMaterials()`) dan membatalkan jadwal pengiriman aktif terkait.
   - **Proses 6.0 (`FR-06`):** Laporan Operasional (Web & PDF) kini juga menampilkan **tabel rincian Pengadaan Diterima** dan **tabel rincian Penggajian Tukang Dibayar** (bukan hanya agregatnya), mengecualikan PO `Dibatalkan` dari total dipesan, serta memvalidasi `sampai >= dari`.

---

## 4. Audit ER-Diagram (`Gambar 4`, Halaman 24)

Secara daftar entitas (13 tabel), kolom, PK (`id`), UK (`kode_*`, `username`), FK (`*_id`), dan tipe data, **ERD pada Gambar 4 sudah cocok dengan migrasi database**, kecuali beberapa masalah notasi kardinalitas dan konsistensi berikut:

1. **Kardinalitas `TRANSAKSI_PENJUALANS` & `PESANAN_BORONGANS` → `JADWAL_PENGIRIMEN` Salah (`0..*` vs `0..1`):**
   - Pada gambar ERD, kedua garis `memiliki` menuju `JADWAL_PENGIRIMEN` memakai simbol *crow's foot* (`0..*` / banyak jadwal).
   - Sesuai aturan bisnis yang telah dikonfirmasi dan implementasi model (`hasOne` + blokir jadwal aktif kedua), 1 pesanan maksimal hanya memiliki **1 jadwal pengiriman aktif** (`0..1`).
   - **Saran:** Ubah ujung garis pada `JADWAL_PENGIRIMEN` menjadi simbol **`|o` (`0..1`)**, atau tambahkan catatan bahwa entri jadwal lama berstatus `Dibatalkan` tetap tersimpan jika dibuat jadwal pengganti.
2. **Kardinalitas `PELANGGANS` → `TRANSAKSI_PENJUALANS` Digambar Wajib (`||`), Seharusnya Opsional (`|o`):**
   - Sisi `PELANGGANS` pada garis `melakukan` memakai simbol **`||` (tepat 1 / wajib ada)**.
   - Faktanya, penjualan POS mengizinkan *Pelanggan Umum* (`pelanggan_id` bernilai `NULL`).
   - **Saran:** Ubah sisi `PELANGGANS` pada relasi `melakukan` menjadi **`|o` (`0..1`)**.
3. **Kardinalitas ke Tabel Detail Digambar `0..*`, Seharusnya `1..*`:**
   - Relasi ke `DETAIL_PENGADAANS`, `DETAIL_PENJUALANS`, dan `DETAIL_BORONGANS` digambar memakai ujung `o<` (`0..*`).
   - Padahal aturan sistem mewajibkan minimal 1 baris material (`min:1`), sehingga simbol yang tepat adalah **`|<` (`1..*`)**.
4. **Penamaan `JADWAL_PENGIRIMEN` di ERD vs `Jadwal_Pengiriman` di Naskah PRD:**
   - Di ERD tertulis **`JADWAL_PENGIRIMEN`** (hasil infleksi plural Laravel karena akhiran `-man` pada kata *Pengiriman*), sedangkan di Sub-bab 3.3.8 & Tabel 11 tertulis `Entitas Jadwal_Pengiriman`.
   - **Saran:** Tambahkan catatan singkat di Sub-bab 3.3.8 yang menjelaskan bahwa nama tabel fisik di database adalah `jadwal_pengirimen` (konvensi plural otomatis Laravel), agar penguji tidak mengira terjadi typo.
5. **Tidak Ada Penanda *Exclusive Arc* (XOR) & Label Relasi Kembar:**
   - Pada `JADWAL_PENGIRIMEN`, hanya salah satu dari `transaksi_penjualan_id` atau `pesanan_borongan_id` yang terisi per baris, namun belum diberi busur XOR di ERD.
   - Terdapat label relasi kembar (`memiliki` muncul dua kali ke `JADWAL_PENGIRIMEN`, dan `mengelola` muncul tiga kali dari `USERS`).
6. **Penyesuaian Nilai `Range` pada Tabel Entitas PRD (Tabel 4–13):**
   - `Tabel 4 (users)`: `role` menjadi **`Superadmin, Admin`** (default `Admin`).
   - `Tabel 9 (transaksi_penjualans)` & `Tabel 10 (pesanan_borongans)`: `status_pembayaran` menjadi **`Lunas, Belum Lunas, Dibatalkan`**.
   - `Tabel 10 (pesanan_borongans)`: `status_proyek` menjadi **`Menunggu, Berjalan, Selesai, Dibatalkan`**.
   - `Tabel 11 (jadwal_pengirimen)`: `status_pengiriman` menjadi **`Terjadwal, Dikirim, Selesai, Dibatalkan`**.
   - `Tabel 13 (pengadaans)`: `status_penerimaan` menjadi **`Dipesan, Diterima, Dibatalkan`**.

---

## 5. Checklist Saran Perbaikan Laporan (Siap Eksekusi)

1. **Abstrak & Bab I:**
   - Ganti penyebutan `MySQL` di Abstrak menjadi `SQLite / PostgreSQL` agar konsisten dengan Bab III.
   - Pastikan penamaan aplikasi konsisten **`ERPIDHO`** di seluruh naskah.
   - Ganti seluruh istilah peran `Pemilik` → **`Superadmin`** dan `Keluarga` → **`Admin`**.
2. **Bab II:**
   - Perbaiki kalimat *"tiga kombinasi teknik utama"* di Bagian 2.1 menjadi *"dua kombinasi"* (atau lengkapi poin ketiga seperti Observasi Lapangan).
   - Tambahkan pemetaan hubungan antara 5 Area Fungsional (Bab II), `FR-01`–`FR-06` (Bab III), dan 4 Modul ERP (Bab IV).
   - Mutakhirkan deskripsi aturan bisnis: proyek harus `Selesai` sebelum masuk penggajian, aturan `tanggal_dibayar >= tanggal_diproses`, serta kewenangan pembatalan dan edit gaji khusus `Superadmin`.
3. **Bab III (DFD, Kamus Data, ERD, & Tabel Entitas):**
   - Perbarui **Gambar 2 (DFD Level 1)** dengan menambahkan **`D13 Supplier`** dan perbarui output Proses 1.0 di Tabel 3 (`Update D1, D2, D3, D4, D13`).
   - Hapus catatan `(kolom tarif_pengerjaan dihapus)` dari definisi `dtTukang` di Kamus Data.
   - Perbaiki **Gambar 4 (ER-Diagram)**: ubah kardinalitas `JADWAL_PENGIRIMEN` menjadi `0..1`, `PELANGGANS → TRANSAKSI_PENJUALANS` menjadi `0..1`, serta tabel detail menjadi `1..*`.
   - Perbaiki judul `Tabel 9` (menjadi `Entitas Transaksi_Penjualan`), perbaiki penomoran ganda `Tabel 16` (`Tabel 16` s.d. `Tabel 18` berurutan), tambahkan `R3:` pada judul Sub-bab 3.3.13, dan perbarui nilai enum `Superadmin`/`Admin` serta status `Dibatalkan` pada tabel entitas.
   - Perbaiki kalimat tumpang tindih di `Tabel 2 FR-01` serta typo (`PerangkatLunak`, `Sistem Sistem`, `Rancancgan`, `karyawan Tukang`).
   - Mutakhirkan klaim jumlah test di Bagian 3.5.4 sesuai hasil terbaru (**34 automated tests, 218 assertions**).
4. **Bab IV & Bab V:**
   - Ambil ulang *screenshot* UI yang terdampak perubahan (halaman Login tanpa box demo di production / dengan peran `Superadmin` & `Admin`, Detail POS/Borongan/Pengadaan dengan tombol Batalkan, Daftar Pengiriman dengan tombol Batalkan, Penggajian dengan dropdown proyek `Selesai` dan tombol `Ubah Nominal`, serta Laporan Operasional dengan 4 tabel rekap).
   - Perbarui **Tabel 17 (Segregation of Duties)** di Bab V: ganti kolom `Keluarga` → **`Admin`** dan `Pemilik` → **`Superadmin`**, serta tambahkan baris hak eksklusif `Superadmin` untuk membatalkan transaksi/proyek/pengiriman/pengadaan dan mengubah nominal gaji `Belum Dibayar`.

