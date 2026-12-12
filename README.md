# Perpustakaan Digital

Sistem Manajemen Buku Perpustakaan berbasis **Laravel 11**, dibuat sebagai Capstone Project 1 mata kuliah Pemrograman Web.

## Fitur

- CRUD data buku (kode, judul, penulis, tahun terbit, stok)
- Upload, ganti, hapus, dan download cover buku
- Pencarian dan pagination daftar buku
- Login, register, dan logout
- Role access (admin, petugas, anggota) memakai middleware
- Validasi form dua lapis (browser dan server) serta batas percobaan login
- Pencatatan akses halaman buku (log)
- Tampilan responsive dengan Bootstrap 5

## Hak Akses

| Fitur | Admin | Petugas | Anggota |
|---|:---:|:---:|:---:|
| Lihat daftar, detail, dan download cover | Ya | Ya | Ya |
| Ubah data buku | Ya | Ya | - |
| Tambah dan hapus buku | Ya | - | - |

## Teknologi

Laravel 11, PHP 8.2+, MySQL/MariaDB, Bootstrap 5, Bootstrap Icons.

## Cara Menjalankan

1. Clone repository dan masuk ke foldernya.
2. Instal dependensi: `composer install`
3. Salin konfigurasi: `copy .env.example .env`, lalu `php artisan key:generate`
4. Buat database kosong bernama `perpustakaan_praktikum` di MySQL/phpMyAdmin.
5. Buat tabel dan isi data contoh: `php artisan migrate:fresh --seed`
6. Hubungkan folder penyimpanan: `php artisan storage:link`
7. Jalankan server: `php artisan serve`, lalu buka `http://127.0.0.1:8000`

## Akun Demo

Password semua akun: `password123`

| Role | Email |
|---|---|
| Admin | admin@perpus.com |
| Petugas | petugas@perpus.com |
| Anggota | anggota@perpus.com |

## Struktur Penting

- `app/Http/Controllers` : BukuController, AuthController, HomeController
- `app/Http/Requests` : aturan validasi (BukuRequest, RegisterRequest, LoginRequest)
- `app/Http/Middleware` : CheckRole dan LogAksesBuku
- `database/seeders` : data awal akun dan buku (beserta cover)
- `resources/views` : tampilan Blade (layout, buku, auth, errors)

## Penulis

Kirana Yasya Rayya Raharja (251111020)