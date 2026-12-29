# DariTani

Katalog & Marketplace Hasil Tani Malino untuk Pelaku Usaha dan Konsumen di Makassar.

---

## Panduan Instalasi & Menjalankan Proyek

Pastikan di komputer Anda sudah terpasang **PHP >= 8.3**, **Composer**, **Node.js & npm**, serta SQLite atau MySQL.

```bash
# 1. Clone repositori
git clone https://github.com/MuhammadRadzi/DariTani.git
cd DariTani

# 2. Install dependensi backend & frontend
composer install
npm install

# 3. Salin file konfigurasi environment
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Jalankan migrasi dan seeder database
php artisan migrate --seed

# 6. Build atau jalankan asset frontend
npm run dev

# 7. Di terminal lain, jalankan server Laravel
php artisan serve
```

Aplikasi dapat diakses melalui browser di `http://localhost:8000`.

---

## Akun Demo Pengujian

Akun demo berikut **hanya dibuat saat `APP_ENV=local` atau `APP_ENV=testing`**. Setelah menjalankan `php artisan migrate --seed` di salah satu environment tersebut, akun berikut siap digunakan:

| Peran (Role) | Email | Password | Keterangan |
|---|---|---|---|
| **Pembeli (Customer)** | `radzi@daritani.co.id` | `password` | Menjelajahi kebun, memasukkan produk ke keranjang, riwayat pesanan |
| **Petani (Farmer)** | `daengbaso@daritani.co.id` | `password` | Dashboard kebun, manajemen stok produk, kelola pesanan masuk |
| **Petani (Farmer)** | `rudy@daritani.co.id` | `password` | Akun petani mitra Malino lainnya |
| **Admin** | `admin@daritani.co.id` | `password` | Akun superadmin sistem (local/testing saja) |

> **Peringatan deploy:** Di staging/production, akun demo petani dan pembeli serta data demo (kebun, produk, keranjang, dan bookmark) tidak dibuat. Seeder hanya membuat admin dan kategori referensi. Sebelum menjalankan seeder di luar local/testing, isi `ADMIN_SEED_PASSWORD` di `.env` server dengan password kuat yang berbeda dari password demo; seeder akan gagal jika variabel itu kosong atau masih memakai password demo.

Saat domain production sudah aktif, isi `APP_URL` di `.env` server dengan URL HTTPS final (misalnya `https://daritani.co.id`, tanpa garis miring di akhir). Nilai ini dipakai untuk canonical URL, Open Graph, `/sitemap.xml`, dan `/robots.txt`.

Sebelum membuka registrasi publik, periksa juga `LEGAL_OPERATOR_NAME` dan `LEGAL_CONTACT_EMAIL` di `.env` server. Nama pengelola dan email kontak tersebut ditampilkan pada `/privasi` dan `/syarat-ketentuan`; email kontak harus aktif dan dapat menerima permintaan terkait data pribadi. Jika isi dokumen legal berubah secara material, naikkan `LEGAL_PRIVACY_VERSION` dan/atau `LEGAL_TERMS_VERSION` agar persetujuan pengguna baru tercatat pada versi yang benar.

---

## Menjalankan Unit & Feature Test

```bash
php artisan test
```

---

## Tentang Proyek

DARITANI merupakan sebuah inisiatif proyek kewirausahaan berbasis teknologi yang dirancang sebagai bagian dari tugas akhir mata pelajaran Produk Kreatif dan Kewirausahaan (PKK). Proyek ini dikembangkan oleh tim dengan pembagian peran yang terstruktur, mencakup perencanaan bisnis, perancangan sistem, desain produk digital, hingga strategi pemasaran. Melalui proyek ini, tim berfokus pada penerapan konsep kewirausahaan, kolaborasi tim, serta pemanfaatan teknologi digital sebagai sarana pengembangan produk yang relevan dengan kebutuhan masyarakat.

<img width="1080" height="1350" alt="struktur" src="https://github.com/user-attachments/assets/6c796b69-6d27-43f7-b133-f31927ac6f9f" />
