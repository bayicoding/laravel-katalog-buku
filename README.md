# Toko Buku

Aplikasi toko buku dengan keranjang, checkout, email, dan laporan penjualan. Dibuat dengan Laravel 13, MySQL, dan Bootstrap 5. Ini project studi kasus dari seri buku **Laravel** oleh Bayi Coding, sampai **Level 3: Berlari**.

![Daftar buku](docs/daftar-buku.png)

## Fitur

- Keranjang dan checkout, dengan stok yang aman saat pembeli berebut
- Status pesanan, dan pembatalan yang mengembalikan stok
- Email pesanan lewat antrean, dengan lampiran invoice PDF
- Lupa password, dan verifikasi email sebelum checkout
- Laporan penjualan dengan grafik dan ekspor Excel
- Daftar akun, login, logout, profil, dan ganti password
- Peran admin dan pengunjung: hanya admin yang bisa mengubah data
- Pencarian, filter kategori, dan pengurutan buku
- Satu buku bisa punya banyak penulis
- CRUD kategori, dan dashboard dengan grafik
- Menampilkan daftar buku dengan nomor halaman
- Menambah, melihat, mengedit, dan menghapus buku
- Mengunggah gambar sampul
- Kategori buku dengan relasi One to Many
- Validasi isian dengan pesan berbahasa Indonesia

| Laporan penjualan | Detail buku |
| --- | --- |
| ![Laporan penjualan](docs/laporan.png) | ![Detail buku](docs/detail-buku.png) |

## Yang dibutuhkan

- PHP 8.3 atau lebih baru
- Composer
- MySQL
- Ekstensi PHP `gd` dan `zip`, untuk Excel
- [Mailpit](https://github.com/axllent/mailpit), untuk melihat email saat latihan (tidak wajib)

## Cara memasang

1. Unduh project:

   ```bash
   git clone https://github.com/bayicoding/laravel-katalog-buku.git
   cd laravel-katalog-buku
   composer install
   ```

2. Salin pengaturan dan buat kunci aplikasi:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Buat database `katalog_buku` di phpMyAdmin. Sesuaikan bagian `DB_` di `.env`. Bawaan MAMP memakai port `8889` dengan username dan password `root`.

4. Buat tabel, isi data contoh, dan hubungkan folder gambar:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Jalankan, lalu buka `http://localhost:8000`:

   ```bash
   php artisan serve
   ```

6. Email dikirim lewat antrean. Jalankan di terminal lain:

   ```bash
   php artisan queue:listen
   ```

   Bawaannya email ditulis ke `storage/logs/laravel.log`. Untuk memakai Mailpit, isi `MAIL_MAILER=smtp` dan `MAIL_PORT=1025` di `.env`.

## Akun admin contoh

Email `admin@example.com`, password `rahasia123`. Ganti passwordnya di halaman Profil sebelum aplikasi dibuka orang lain.

## Menjalankan tes

```bash
php artisan test
```

## Versi per level

| Tag | Buku |
| --- | --- |
| `level-1` | Laravel Level 1: Merangkak |
| `level-2` | Laravel Level 2: Berjalan |
| `level-3` | Laravel Level 3: Berlari |

> Aplikasi ini dibuat untuk belajar. Pembayarannya masih transfer manual yang diperiksa admin.
