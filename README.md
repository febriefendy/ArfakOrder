# ArfakOrder — Sistem Informasi Manajemen Pesanan & Monitoring Produksi
**UMKM Arfak Craft — Sentra Kerajinan Tas Anyaman Tali Jali**  
*Desa Klampar, Dusun Temor Leke, Kecamatan Proppo, Kabupaten Pamekasan, Madura*

---

## 1. Tentang Aplikasi ArfakOrder

**ArfakOrder** adalah aplikasi web sistem informasi manajemen pesanan dan monitoring produksi yang dikembangkan secara khusus untuk mendigitalisasi operasional **UMKM Arfak Craft**.

Berdasarkan hasil observasi dan Business Model Canvas (BMC) UMKM kerajinan tas jali di Desa Klampar:
1. **Pencatatan Pesanan Manual**: Menggantikan buku nota kertas dengan formulir digital multi-item, nomor pesanan otomatis berformat `ORD-YYYYMMDD-XXXX`, serta penghitungan subtotal dan total otomatis.
2. **Monitoring Produksi Belum Terintegrasi**: Menyediakan dashboard dan halaman pemantauan produksi terpusat lengkap dengan kuantitas target, kuantitas selesai, serta pencatatan riwayat perubahan status pengerjaan (*audit trail*).
3. **Pengelolaan Kapasitas Pengrajin**: Memetakan penugasan pengrajin lokal Dusun Temor Leke sesuai keahlian motif (motif belah ketupat, mawar timbul, handle selang, keranjang jumbo).
4. **Rekap Upah Borongan Otomatis**: Menghitung hak upah pengrajin berdasarkan kuantitas tas yang selesai dianyam dikalikan tarif upah borongan per model produk, lengkap dengan slip cetak upah.

---

## 2. Arsitektur & Teknologi

- **Backend**: PHP 8+ (Arsitektur MVC Modular, PDO Singleton, Prepared Statements, Session Authentication, Bcrypt Password Hashing).
- **Database**: MySQL / MariaDB (`arfakorder_db`) dengan foreign key cascade/restrict, index, dan timestamp.
- **Frontend**: HTML5, CSS3, JavaScript modern.
- **Framework CSS**: Bootstrap 5.3 & Bootstrap Icons.
- **Visualisasi Data**: Chart.js 4 (Grafik batang pesanan & garis omset penjualan bulanan, doughnut chart distribusi status).
- **Identitas Visual**: Tema *Dark Forest Green* (`#1b4332`, `#2d6a4f`, `#40916c`, `#d8f3dc`) modern, bersih, minimalis, dan responsif (nyaman di laptop & smartphone).
- **Keamanan**: Proteksi CSRF (*Cross-Site Request Forgery*) berbasis token, proteksi XSS via sanitasi output, validasi upload file gambar (MIME & size maks 2MB), dan Role-Based Access Control (RBAC).

---

## 3. Hak Akses Pengguna (3 Role)

| Role | Akses & Wewenang | Akun Demo | Password Demo |
| :--- | :--- | :--- | :--- |
| **Admin** | Pengelolaan penuh data pelanggan, katalog produk & kategori, pembuatan dan pengeditan pesanan, alokasi pengrajin, upah borongan, laporan, dan manajemen pengguna sistem. | `admin` | `password123` |
| **Pemilik (Owner)** | Akses monitoring operasional bisnis, KPI dashboard analitik, daftar pesanan, progres monitoring produksi, dan rekapitulasi laporan keuangan & laba. | `pemilik` | `password123` |
| **Pengrajin (Craftsman)** | Melihat daftar pekerjaan anyaman jali yang ditugaskan kepada dirinya, memperbarui kuantitas produk selesai, dan mencatat progres aktivitas pada riwayat log. | `pengrajin` | `password123` |

---

## 4. Struktur Direktori Proyek

```text
ArfakOrder/
├── config/
│   ├── app.php                 # Konstanta aplikasi, info UMKM Klampar, upload config, auto base URL
│   └── database.php            # Koneksi PDO singleton dengan error handling terisolasi
├── database/
│   ├── schema.sql              # Struktur lengkap database MySQL & relasi foreign keys
│   ├── seed.sql                # Data demo realistis operasional tas anyaman jali
│   └── migrate_and_seed.php    # CLI script migrasi & seeding instan
├── app/
│   ├── helpers.php             # Auth helper, CSRF, flash message, formatRupiah, sanitize, badge
│   └── Controllers/
│       ├── AuthController.php          # Login, logout, profil, ganti password
│       ├── DashboardController.php     # KPI statistik, Chart.js data bulanan & status
│       ├── CustomerController.php      # CRUD data pelanggan, pencarian & riwayat pesanan
│       ├── ProductController.php       # CRUD produk jali, tarif borongan, kategori, upload foto
│       ├── OrderController.php         # Multi-item order, kalkulasi otomatis, nota invoice
│       ├── ProductionController.php    # Monitoring antrean kerja, alokasi pengrajin, log riwayat
│       ├── WorkerController.php        # CRUD pengrajin Klampar, keahlian motif & beban kerja
│       ├── WageController.php          # Rekap perhitungan upah borongan & cetak slip upah
│       ├── ReportController.php        # Laporan pesanan, omset, margin kotor & cetak PDF
│       └── UserController.php          # Kelola user sistem & penetapan role (Admin only)
├── views/
│   ├── layouts/                # Header, sidebar navigasi hijau, top navbar, footer
│   ├── auth/                   # Form login dengan shortcut demo switcher & profil
│   ├── dashboard/              # Tampilan dashboard, kartu statistik, Chart.js & recent activity
│   ├── customers/              # Tabel pelanggan & profil pelanggan
│   ├── products/               # Katalog tas jali, modal tambah/edit & kategori
│   ├── orders/                 # Daftar pesanan, form buat pesanan multi-item, detail, edit, cetak nota
│   ├── production/             # Monitoring pengerjaan anyaman, modal update progres & timeline log
│   ├── workers/                # Tabel pengrajin Klampar & modal form
│   ├── wages/                  # Rekap upah borongan & format cetak slip upah
│   ├── reports/                # Laporan periode tanggal & format cetak laporan resmi
│   └── users/                  # Manajemen akun pengguna
├── public/
│   └── assets/
│       ├── css/custom.css      # Styling hijau tua khas Arfak Craft, kartu statistik & print styles
│       ├── js/app.js           # Kalkulasi multi-item interaktif, konfirmasi modal & sidebar mobile
│       └── uploads/            # Direktori penyimpanan foto produk
├── tests/
│   ├── test_flow.php           # Pengujian integrasi database & alur transaksi E2E (15 test case)
│   ├── test_audit.php          # Audit komprehensif RBAC, pembatalan, validasi kalkulasi (22 test case)
│   └── test_render.php         # Pengujian rendering ke-16 rute controller (Smoke test)
├── index.php                   # Front controller / router utama aplikasi
├── .htaccess                   # Proteksi direktori dan URL rewrite Apache
└── README.md                   # Dokumentasi instalasi dan panduan operasional
```

---

## 5. Panduan Instalasi & Menjalankan Aplikasi

### Opsi A: Menggunakan XAMPP (Apache & MySQL)

1. **Pastikan Apache dan MySQL Berjalan**:
   - Buka **XAMPP Control Panel**.
   - Klik **Start** pada modul **Apache** dan **MySQL**.

2. **Letakkan Proyek**:
   - Salin/pindahkan folder proyek `ArfakOrder` ke dalam folder `htdocs`:
     `C:\xampp\htdocs\ArfakOrder`
   *(Atau buat VirtualHost/Symlink jika berada di direktori `D:\Downloads\ArfakOrder`).*

3. **Inisialisasi Database Otomatis**:
   - Buka Terminal / PowerShell di folder proyek dan jalankan:
     ```powershell
     C:\xampp\php\php.exe database/migrate_and_seed.php
     ```
   - Skrip ini akan secara otomatis:
     - Membuat database `arfakorder_db` di MySQL `localhost:3306`.
     - Mengeksekusi seluruh tabel relasional dari `database/schema.sql`.
     - Mengisi data demo realistis Arfak Craft dari `database/seed.sql`.
     - Mengenkripsi seluruh password akun demo dengan `password_hash()`.

4. **Akses Aplikasi**:
   - Buka browser dan kunjungi:
     `http://localhost/ArfakOrder/` atau `http://localhost/ArfakOrder/index.php?page=login`

---

### Opsi B: Menggunakan PHP Built-in Server (Instan)

1. Pastikan MySQL di XAMPP telah aktif pada port `3306`.
2. Buka Terminal di folder proyek `D:\Downloads\ArfakOrder`.
3. Jalankan server lokal:
   ```powershell
   C:\xampp\php\php.exe -S 127.0.0.1:8000
   ```
4. Buka browser dan akses:
   `http://127.0.0.1:8000/index.php?page=login`

---

## 6. Pengujian Sistem Otomatis

Aplikasi telah dilengkapi unit & integration test script:

1. **Uji Integrasi Database & Alur Transaksi**:
   ```powershell
   C:\xampp\php\php.exe tests/test_flow.php
   ```
   *Hasil: 15 Lulus, 0 Gagal (Menguji koneksi PDO, otentikasi bcrypt, pembuatan pesanan multi-item, alokasi pekerjaan produksi, audit log, serta kalkulasi upah borongan).*

2. **Audit Komprehensif Transaksi, Progres Produksi & RBAC**:
   ```powershell
   C:\xampp\php\php.exe tests/test_audit.php
   ```
   *Hasil: 22 Lulus, 0 Gagal (Menguji sinkronisasi DP/Lunas, pembatalan pesanan tanpa menghapus riwayat, proteksi batas progres 100%, pembatasan akses hak role Admin/Pemilik/Pengrajin, dan token CSRF).*

3. **Uji Render Seluruh Rute & Halaman**:
   ```powershell
   C:\xampp\php\php.exe tests/test_render.php
   ```
   *Hasil: 16 halaman MVC berhasil dirender tanpa notice/exception.*

---

## 7. Alur Penggunaan Aplikasi (Workflow)

```mermaid
flowchart TD
    A["Pelanggan Memesan"] --> B["Admin Buat Pesanan Multi-Item"]
    B --> C["Sistem Generate No. Pesanan & Hitung Total"]
    C --> D["Sistem Otomatis Buat Pekerjaan Produksi & Log Awal"]
    D --> E["Admin Alokasikan Pengrajin Temor Leke"]
    E --> F["Pengrajin Anyam & Update Progres Pcs Selesai"]
    F --> G["Riwayat Tercatat di Production Logs"]
    G --> H{"Semua Item Selesai?"}
    H -- Ya --> I["Status Pesanan Selesai / Diserahkan"]
    H -- Belum --> F
    I --> J["Kalkulasi Upah Borongan Otomatis Qty x Tarif"]
    J --> K["Cetak Nota Pesanan & Slip Upah Pengrajin"]
    K --> L["Rekap Laporan Operasional & Margin Kas"]
```

1. **Login Akun**:
   Pilih salah satu tombol demo instan (**Admin**, **Pemilik**, atau **Pengrajin**) di halaman login untuk masuk dalam satu klik.
2. **Katalog & Pelanggan**:
   Kelola produk anyaman jali beserta ukuran, foto, harga jual, dan tarif upah borongan per buah untuk pengrajin.
3. **Pencatatan Pesanan Masuk**:
   Pilih pelanggan, tentukan tanggal deadline, tambahkan beberapa item produk tas jali, tentukan kuantitas dan catatan warna motif. Subtotal dan total akan terhitung otomatis.
4. **Monitoring Produksi**:
   Pantau daftar pekerjaan produksi. Pengrajin atau Admin dapat mengupdate jumlah tas yang telah selesai dianyam. Setiap pembaruan wajib mengisi keterangan yang langsung tersimpan di **Riwayat Log Produksi**.
5. **Upah Borongan Pengrajin**:
   Buka menu **Upah Borongan** untuk melihat akumulasi upah pengrajin berdasarkan kuantitas tas yang telah tuntas dianyam. Admin dapat menandai status pembayaran (*Sudah Dibayar* / *Belum Dibayar*) dan mencetak slip upah.
6. **Laporan & Cetak**:
   Pilih rentang tanggal untuk melihat rekapitulasi penjualan, kas diterima, total beban upah borongan, dan estimasi margin kas kotor UMKM. Dilengkapi tombol cetak laporan resmi berformat PDF.
