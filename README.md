# Aplikasi Perpustakaan Sederhana

Proyek tugas mata kuliah **Pemrograman Web Dasar** (individu).

## Deskripsi Singkat
Aplikasi web untuk mengelola perpustakaan: data buku (dengan sampul), kategori, anggota, serta pencatatan peminjaman dan pengembalian. Stok buku berkurang otomatis saat dipinjam dan bertambah saat dikembalikan.

**Teknologi:** HTML5 semantik, CSS3 native (Flexbox/Grid + Media Queries, tanpa framework), PHP native (PDO), MySQL/MariaDB.

## Fitur
- Register, Login, Logout (`$_SESSION`, `password_hash()` / `password_verify()`), semua halaman dilindungi session
- CRUD lengkap: **kategori** dan **buku** (berelasi lewat `kategori_id`), serta CRUD anggota dan peminjaman
- Pencarian (`LIKE`) dan filter kategori pada buku; pencarian dan filter status pada peminjaman
- Upload sampul buku (validasi ekstensi jpg/jpeg/png/webp, ukuran maks 2 MB, dan isi file gambar)
- Keamanan dasar: Prepared Statements (PDO), `htmlspecialchars()` pada semua output, token CSRF pada form POST, penghapusan lewat POST
- Tampilan responsif (desktop dan mobile)

## Cara Instalasi di Localhost (XAMPP / Laragon)
1. Salin folder proyek ini ke `htdocs` (XAMPP) atau `www` (Laragon), misalnya `htdocs/ProyekWeb`.
2. Jalankan **Apache** dan **MySQL**.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), pilih tab **Import**, lalu impor file `database.sql`. Database `db_perpustakaan` akan dibuat otomatis beserta data contoh.
4. Jika user/password MySQL berbeda dari default (`root` / kosong), ubah di `config/koneksi.php`.
5. Pastikan folder `assets/uploads/` dapat ditulis oleh web server.
6. Buka `http://localhost/ProyekWeb/` di browser.

## Akun Demo
| Username | Password   |
|----------|------------|
| admin    | admin123   |

Akun baru juga bisa dibuat lewat halaman Register.

## Struktur Direktori
```
ProyekWeb/
├── assets/
│   ├── css/style.css
│   └── uploads/            # sampul buku yang diunggah
├── config/
│   ├── koneksi.php         # koneksi database (PDO)
│   └── session.php         # session, proteksi login, CSRF, upload, helper
├── includes/               # header, footer, dan form yang dipakai bersama
├── auth/                   # login, register, logout
├── pages/                  # dashboard, buku, kategori, anggota, peminjaman
├── database.sql            # ekspor database
└── index.php
```
