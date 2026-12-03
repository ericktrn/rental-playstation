# Dokumen Desain: Sistem Informasi & Aplikasi Web Rental PlayStation Terpadu (On-Site Billing & Online Booking / Take-Home Rental)

**Tanggal:** 22 November 2026  
**Stack Utama:** PHP 8.2, Laravel, MySQL (XAMPP), Blade, Tailwind CSS, Alpine.js  
**Status:** Disetujui (*Approved*)

---

## 1. Intent & Tujuan Utama (*Why*)

Membangun aplikasi berbasis web **Rental PlayStation Terpadu** menggunakan **PHP Laravel dan MySQL (XAMPP)** yang menggabungkan dua model bisnis rental PlayStation dalam satu platform:
1. **Operasional Main di Tempat (*On-Site Billing & Live Timer*)**: Kasir/operator memantau status TV/Booth PS secara *real-time*, menjalankan *timer* (Paket Jam maupun *Open Bill*), menambahkan pesanan makanan/minuman (F&B) ke tagihan booth, dan mencetak struk.
2. **Portal Pelanggan (*Online Booking & Take-Home Rental*)**: Pelanggan mengecek ketersediaan unit secara *live*, memesan jadwal main di tempat (*Booking Booth*), atau menyewa unit PS untuk dibawa pulang (*Take-Home Rental*) dengan unggah jaminan (KTP/identitas) dan bukti pembayaran.

Selain kebutuhan operasional tersebut, aplikasi ini dirancang secara khusus untuk memenuhi dan melampaui ketentuan evaluasi proyek:
- **Minimal 3 Fitur CRUD Lengkap** (aplikasi ini menyediakan **6 Modul CRUD penuh**: Unit Konsol PS, Katalog Game, Menu F&B, Transaksi Rental & Booking, Manajemen User, serta Manajemen Role & Permission RBAC).
- **Minimal 3 Role Pengguna** (aplikasi ini menyediakan **4 Role**: `Super Admin / Owner`, `Kasir / Operator`, `Teknisi / Staff Inventaris`, dan `Pelanggan / Member`).
- **Pengelolaan RBAC (*Role-Based Access Control*) Dinamis**: Hak akses tiap role terhadap setiap modul/aksi (`view`, `create`, `edit`, `delete`, `verify`, `reports`) dikelola melalui database dan antarmuka **RBAC Permission Matrix** di dashboard, bukan sekadar *hardcode* di kode program.

---

## 2. Goals, Non-Goals, & Anti-Goals

### Goals
- Berjalan langsung (*out-of-the-box*) di lingkungan **XAMPP lokal (Windows)** menggunakan PHP 8.2 dan MySQL tanpa ketergantungan layanan berbayar pihak ketiga.
- Mencegah bentrok jadwal antara tamu *walk-in* di kasir dan pelanggan yang melakukan *booking online* pada unit konsol yang sama.
- Menyediakan *live countdown / stopwatch timer* di layar kasir yang tersinkronisasi dengan waktu server (`start_time` & `end_time` di database) sehingga tidak hilang saat halaman di-*refresh*.
- Membuktikan cara kerja **RBAC Dinamis**: ketika Super Admin mencabut atau memberikan centang *permission* tertentu pada suatu Role di halaman RBAC Matrix, menu dan akses CRUD untuk role tersebut langsung berubah secara *real-time*.

### Non-Goals
- Integrasi *payment gateway* eksternal berbayar (Midtrans/Xendit) — pembayaran dilakukan melalui pilihan Tunai di Kasir, QRIS Statis, atau Transfer Bank dengan fitur unggah bukti bayar yang diverifikasi oleh Kasir/Admin.
- Kontrol perangkat keras fisik (IoT relay/smart plug pemutus arus TV otomatis).

### Anti-Goals
- **Tidak boleh ada tombol mati (*dead-end UI*)** atau fitur CRUD yang hanya berupa tampilan statis tanpa tersimpan ke database MySQL.
- **Tidak boleh menggunakan *hardcoded role check* semata** yang mengabaikan tabel `permissions` dan `role_permission`.
- **Tidak boleh menggunakan data *placeholder* palsu** (seperti *lorem ipsum* atau klaim metrik palsu). Seluruh data awal (*seeder*) harus realistis dan merepresentasikan unit PS3/PS4/PS5, game populer, dan menu F&B nyata.

---

## 3. Batasan Teknis (*Constraints*)

- **Runtime & Server:** Windows, XAMPP (`C:\xampp\php\php.exe` — PHP 8.2.12, Composer 2.9.5, MySQL/MariaDB `127.0.0.1:3306`).
- **penyimpanan File:** Bukti pembayaran dan foto identitas jaminan disimpan di `storage/app/public` yang di-*link* ke `public/storage`.
- **Kualitas UI & Interaksi:** Mengikuti standar `ryux` (*Hard Gates*, kejelasan hierarki, status kosong/error/loading lengkap, responsif di mobile & desktop) dan `emil-design-eng` (*tactile button feedback* `scale(0.97)`, *custom ease-out curves*, transisi di bawah 300ms).

---

## 4. Pendekatan Arsitektur (*Approaches*)

| Pendekatan | Deskripsi | Kelebihan & Trade-off | Status |
| :--- | :--- | :--- | :--- |
| **A. Laravel Monolith (Blade + Tailwind CSS + Alpine.js + Custom Dynamic RBAC Engine)** | Seluruh tampilan dirender dengan Laravel Blade Components, interaktivitas *live timer* & kalkulator harga memakai Alpine.js, dan mesin RBAC dibangun secara eksplisit dengan tabel MySQL + Laravel Gate/Middleware. | **Kelebihan:** Paling cepat dan stabil di XAMPP, kode CRUD & RBAC sangat transparan untuk didemokan/diuji, *live timer* ringan di browser.<br>**Trade-off:** Navigasi halaman standar Laravel (bukan SPA penuh). | **Dipilih oleh User** |
| **B. Laravel + Inertia.js (React/Vue) + Spatie Permission** | Frontend SPA dengan React/Vue dan paket RBAC pihak ketiga. | **Trade-off:** Kode terbelah dua (PHP & JS), butuh *build watcher* terus-menerus, dan logika RBAC tersembunyi di dalam *vendor package*. | Ditolak |
| **C. Laravel + Livewire Full-Page Polling** | Komponen reaktif berbasis *server-roundtrip* untuk seluruh halaman dan timer. | **Trade-off:** *Polling* banyak *timer* unit PS tiap detik membebani server lokal XAMPP. | Ditolak |

---

## 5. Spesifikasi Fitur, Role, & Skema Data

### 5.1. Keputusan User (*User Decisions*)
1. **Model Bisnis Gabungan:** Mengakomodasi *Billing Main di Tempat* sekaligus *Online Booking & Sewa Unit Bawa Pulang*.
2. **Pendekatan Teknis A:** Laravel Blade + Tailwind CSS + Alpine.js + Custom Dynamic RBAC pada XAMPP.
3. **Pemenuhan Syarat Wajib:** Minimal 3 CRUD pada 3 fitur, minimal 3 Role, dan pengelolaan RBAC.

### 5.2. Rancangan Role & Pengelolaan RBAC (*Keputusan Builder*)

Sistem memiliki **4 Role bawaan** (dan Super Admin dapat menambah/mengubah/menghapus role baru melalui CRUD Role):

1. **`super_admin` (Super Admin / Owner)**
   - Akses penuh ke seluruh fitur, laporan pendapatan, manajemen pengguna, dan halaman **Pengelolaan RBAC (Role & Permission Matrix)**.
2. **`kasir` (Kasir / Operator)**
   - Mengelola *Live Billing & Timer Booth*, transaksi *walk-in*, verifikasi booking online, serah-terima & pengembalian unit *Take-Home* (beserta denda keterlambatan), dan pesanan F&B.
3. **`teknisi` (Teknisi / Staff Inventaris)**
   - Mengelola CRUD Unit & Konsol PS (termasuk mengubah status unit ke *Maintenance*), CRUD Katalog Game, dan update stok F&B. Tidak memiliki akses ke manajemen RBAC atau penghapusan transaksi keuangan.
4. **`pelanggan` (Pelanggan / Member)**
   - Mengakses halaman katalog ketersediaan unit & game, membuat pesanan *Booking Main di Tempat* atau *Sewa Bawa Pulang*, mengunggah foto identitas jaminan & bukti bayar, serta memantau status & riwayat sewa milik sendiri.

#### Mekanisme RBAC Dinamis:
- Tabel `roles` (`id`, `name`, `slug`, `description`, `is_system`).
- Tabel `permissions` (`id`, `name`, `slug`, `module`, `description`) — dikelompokkan per modul:
  - Modul Unit PS: `consoles.view`, `consoles.create`, `consoles.edit`, `consoles.delete`
  - Modul Katalog Game: `games.view`, `games.create`, `games.edit`, `games.delete`
  - Modul Menu F&B: `fnb.view`, `fnb.create`, `fnb.edit`, `fnb.delete`
  - Modul Transaksi & Billing: `rentals.view`, `rentals.create`, `rentals.edit`, `rentals.delete`, `rentals.verify`
  - Modul Manajemen User: `users.view`, `users.create`, `users.edit`, `users.delete`
  - Modul RBAC & Laporan: `rbac.manage`, `reports.view`
- Tabel pivot `role_permission` (`role_id`, `permission_id`).
- Middleware `permission:<slug>` pada route Laravel serta helper `@hasPermission('<slug>')` / `Gate::allows('<slug>')` pada tampilan Blade untuk menyembunyikan/menampilkan tombol Create, Edit, dan Delete sesuai hak akses aktif di database.

---

### 5.3. Daftar 6 Modul CRUD Lengkap (*Keputusan Builder*)

| No | Modul Fitur | Create | Read | Update | Delete |
| :-: | :--- | :--- | :--- | :--- | :--- |
| **1** | **Unit & Konsol PS** (`playstation_units`) | Tambah unit/booth PS baru (kode unit, tipe PS3/PS4/PS5, kategori Reguler/VIP/Take-Home, tarif per jam & per hari, jumlah stik, spesifikasi TV) | Daftar & detail seluruh unit + filter status (*Available, In Use, Booked, Maintenance*) | Edit tarif, spesifikasi, kategori, atau ubah status *Maintenance* | Hapus unit PS (dengan proteksi jika sedang ada sesi aktif) |
| **2** | **Katalog Game** (`games`) | Tambah judul game baru (judul, platform PS4/PS5, genre, stok kaset/digital, sampul, deskripsi) | Daftar & pencarian game per platform/genre | Edit informasi game, ketersediaan stok, dan status *featured* | Hapus data game dari katalog |
| **3** | **Menu F&B** (`fnb_items`) | Tambah menu makanan/minuman/snack beserta kategori, harga, dan stok awal | Daftar menu F&B & indikator stok menipis | Edit harga, nama menu, status aktif, dan tambah/kurangi stok | Hapus item F&B |
| **4** | **Transaksi Rental & Booking** (`rentals`) | Buat sesi *Billing Di Tempat* (Paket Jam / Open Bill), *Booking Online*, atau *Sewa Bawa Pulang* (pilih unit, game, F&B, jaminan KTP) | Monitoring *Live Timer Grid*, tabel transaksi aktif, riwayat sewa, & cetak struk/invoice | Tambah durasi (*extend*), tambah pesanan F&B ke tagihan aktif, verifikasi pembayaran, proses pengembalian & denda terlambat | Batalkan atau hapus data transaksi |
| **5** | **Manajemen Pengguna** (`users`) | Tambah akun pengguna baru (Admin, Kasir, Teknisi, atau Pelanggan) + pilih Role | Daftar pengguna dengan filter Role & pencarian | Edit profil, reset password, dan ubah Role pengguna | Hapus akun pengguna |
| **6** | **Role & Permission RBAC** (`roles` & `permissions`) | Buat Role kustom baru beserta deskripsi dan daftar *permission* | Tabel daftar Role & halaman **Matrix Checklist Hak Akses** | Ubah nama Role & simpan perubahan centang *permission* per modul secara dinamis | Hapus Role kustom (Role sistem utama dilindungi dari penghapusan tak sengaja) |

---

### 5.4. Alur Bisnis Utama (*Core Workflows*)

1. **Alur Main di Tempat (*On-Site Billing* oleh Kasir):**
   - Kasir membuka **Live Booth Monitor**. Setiap unit menampilkan kartu status (*Tersedia*, *Sedang Main* beserta *countdown timer* / *elapsed stopwatch*, *Dibooking*, atau *Maintenance*).
   - Saat tamu datang: Kasir klik **"Mulai Sesi"** pada booth yang tersedia → pilih **Paket Jam** (misal 2 jam, `end_time` otomatis terhitung dan harga langsung terkalkulasi) atau **Open Bill** (timer menghitung maju, biaya dihitung saat klik **"Selesai & Hitung"** dengan pembulatan tarif per jam/menit).
   - Selama sesi berlangsung: Kasir dapat klik **"+ Tambah F&B"** atau **"+ Tambah Jam"** pada booth tersebut.
   - Saat selesai: Kasir menyelesaikan pembayaran, status unit otomatis kembali menjadi **Tersedia**, dan struk siap dicetak.

2. **Alur Booking Online & Sewa Bawa Pulang (*Oleh Pelanggan & Diverifikasi Kasir*):**
   - Pelanggan login (atau daftar akun `pelanggan`) → memilih menu **Booking Main di Tempat** atau **Sewa Bawa Pulang**.
   - Untuk **Sewa Bawa Pulang**: Pelanggan memilih unit PS yang mendukung *Take-Home*, memilih durasi hari (`start_time` s/d `end_time`), memilih hingga 3 judul game dari katalog untuk disertakan, mengisi NIK & jenis jaminan (KTP/SIM/Deposit), serta mengunggah bukti pembayaran/identitas.
   - Sistem memeriksa bentrok jadwal pada `playstation_unit_id` dan rentang waktu yang dipilih. Jika tersedia, transaksi tercatat dengan status `pending_approval` dan `waiting_verification`.
   - Kasir melihat notifikasi pesanan baru → memverifikasi bukti bayar & jaminan → mengubah status menjadi `booked` (atau `active` saat unit diambil).
   - Saat pengembalian unit *Take-Home*: jika waktu kembali melewati `end_time`, sistem otomatis menghitung rekomendasi **Denda Keterlambatan** (tarif denda per jam/hari keterlambatan yang dapat disesuaikan kasir sebelum diselesaikan).

---

## 6. Yang Diserahkan kepada Builder (*Left to the Builder*)

- Detail token warna, tipografi, dan tata letak visual dashboard (menggunakan tema *PlayStation Modern Dark/Slate Accent* dengan kontras aksesibilitas WCAG yang jelas antara layar *Command Center* Kasir dan halaman Katalog Pelanggan).
- Pembuatan *Database Seeder* lengkap yang langsung mengisi:
  - 4 Role & 22 Permission RBAC terkonfigurasi.
  - 4 Akun Demo siap pakai (`admin@rentalps.test`, `kasir@rentalps.test`, `teknisi@rentalps.test`, `pelanggan@rentalps.test` dengan password seragam `password`) yang ditampilkan sebagai tombol *Quick Login Demo* di halaman login agar mudah diuji.
  - Data awal realistis: 8–10 Unit PS (Booth Reguler PS4, Booth VIP PS5, Unit Take-Home PS4/PS5), 10+ Katalog Game populer (EA Sports FC 25, GTA V, God of War Ragnarök, Tekken 8, Spider-Man 2, dll.), menu F&B (Indomie Telur Kornet, Es Teh Manis, Kopi Susu, Kentang Goreng, dll.), serta contoh transaksi aktif & selesai.
- Konfigurasi otomatis database MySQL di XAMPP (`rental_playstation`) beserta pengujian otomatis (*Feature Tests*).
