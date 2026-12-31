# Katalog Buku

Aplikasi CRUD katalog buku dengan Laravel 13, MySQL, dan Bootstrap 5. Ini project studi kasus dari buku **Laravel Level 1: Merangkak** oleh Bayi Coding.

![Daftar buku](docs/daftar-buku.png)

## Fitur

- Menampilkan daftar buku dengan nomor halaman
- Menambah, melihat, mengedit, dan menghapus buku
- Mengunggah gambar sampul
- Kategori buku dengan relasi One to Many
- Validasi isian dengan pesan berbahasa Indonesia

| Detail buku | Validasi |
| --- | --- |
| ![Detail buku](docs/detail-buku.png) | ![Validasi](docs/validasi.png) |

## Yang dibutuhkan

- PHP 8.3 atau lebih baru
- Composer
- MySQL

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

4. Buat tabel, isi kategori, dan hubungkan folder gambar:

   ```bash
   php artisan migrate
   php artisan db:seed --class=KategoriSeeder
   php artisan storage:link
   ```

5. Jalankan, lalu buka `http://localhost:8000`:

   ```bash
   php artisan serve
   ```

## Versi per level

| Tag | Buku |
| --- | --- |
| `level-1` | Laravel Level 1: Merangkak |

> Aplikasi ini dibuat untuk belajar dan belum punya login. Siapa pun yang membukanya bisa mengubah data, jadi jangan dipasang di internet apa adanya.
