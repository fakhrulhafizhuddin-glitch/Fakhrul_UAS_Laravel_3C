# Fakhrul Studio — Website E-Commerce Poster Digital (Laravel 12)

**Fakhrul Studio** adalah aplikasi e-commerce poster digital yang dibangun menggunakan **Laravel 12**, **Laravel Breeze (Blade)**, **Bootstrap 5**, dan **MySQL** mengikuti modul praktikum **Pertemuan 10–13**, dengan dua skema pengguna (**Admin** & **Pembeli**) serta **17 karya poster asli** di `public/images/produk/` dalam **4 jenis poster digital**:

1. **Ilustrasi** (5 poster)
2. **Infografis** (7 poster)
3. **Publik** (5 poster)
4. **Ilmiah** (siap diisi melalui Panel Admin)

---

## Fitur Utama

### 1. Halaman Awal & Skema Pembeli (`role: user`)
- **Pilih Peran (`/`)**: Gerbang awal untuk masuk sebagai **Pembeli (User)** atau **Admin (Penjual)**.
- **Beranda (`/beranda`) & Katalog (`/katalog`)**: Filter 4 jenis poster, pencarian judul/desainer, filter harga, pengurutan, dan pagination Bootstrap 5.
- **Detail Poster (`/poster/{poster}`)**: Pratinjau poster 300 DPI, spesifikasi cetak, harga, tombol **Tambah ke Keranjang** & **Beli & Bayar Sekarang**.
- **Halaman Khusus Pembeli (`middleware(['auth', 'role:user'])`)**:
  - **Keranjang & Checkout (`/keranjang`)**: Ubah jumlah lisensi, hapus item, pilih metode pembayaran (QRIS Instan / E-Wallet / Transfer Bank VA), dan bayar.
  - **Pesanan & Unduhan Saya (`/pesanan-saya`)**: Popup checklist **"Pembayaran Berhasil!"** setelah checkout, tombol **Unduh Poster**, serta tombol **Batalkan Pesanan** (otomatis mengembalikan stok lisensi dan mengirim notifikasi ke Admin).
  - Admin yang mencoba membuka halaman khusus pembeli akan mendapat halaman **403 Akses Ditolak**.

### 2. Skema Admin (`role: admin`)
- Dilindungi berlapis oleh middleware `auth` dan `role:admin` (`RoleMiddleware`).
- **Dashboard Admin (`/admin/dashboard`)**: Statistik pendapatan, pesanan lunas/dibatalkan, jumlah item di keranjang pembeli, distribusi 4 kategori, katalog terbaru, transaksi terbaru, dan notifikasi terbaru.
- **Notifikasi & Keranjang Pembeli (`/admin/notifikasi`)**: Lonceng notifikasi di topbar, badge di sidebar, filter notifikasi (`Masuk Keranjang`, `Pembatalan`, `Pesanan Baru`), tombol *Tandai Dibaca*, dan tabel **Keranjang Pembeli Aktif Saat Ini**.
- **CRUD Poster Digital (`/admin/poster`)**: `Route::resource` lengkap (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`), validasi Bahasa Indonesia, upload gambar (`storage:link`), pencarian, dan pagination Bootstrap 5.
- **CRUD Jenis Poster (`/admin/kategori`)**: `Route::resource(...)->except('show')` dengan jumlah poster (`withCount`).
- **Data Pengguna (`/admin/pengguna`)** & **Data Pesanan (`/admin/pesanan`)**.

---

## Akun Latihan (Seeder)

Semua akun dibuat otomatis oleh `UserSeeder` saat menjalankan `php artisan migrate:fresh --seed`:

| Role | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Admin Fakhrul Studio | `admin@posterlynk.test` | `password` |
| **Pembeli (`user`)** | Budi Pembeli | `pembeli@posterlynk.test` | `password` |
| **Pembeli (`user`)** | Siti Kreatif | `siti@posterlynk.test` | `password` |

---

## Cara Menjalankan Proyek

1. Pastikan **Apache & MySQL** di XAMPP sudah aktif dan database `poster_lynk` sudah dibuat.
2. Instal dependensi & siapkan environment:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
3. Jalankan migration + seeder dan symlink storage:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000` di browser.
