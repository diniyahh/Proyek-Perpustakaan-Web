-- Database Aplikasi Perpustakaan Sederhana
CREATE DATABASE IF NOT EXISTS db_perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_perpustakaan;

DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS anggota;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    sampul VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_buku_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    telepon VARCHAR(20) DEFAULT NULL
);

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buku_id INT NOT NULL,
    anggota_id INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    tanggal_kembali DATE DEFAULT NULL,
    status ENUM('Dipinjam','Dikembalikan') NOT NULL DEFAULT 'Dipinjam',
    CONSTRAINT fk_pinjam_buku FOREIGN KEY (buku_id) REFERENCES buku(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pinjam_anggota FOREIGN KEY (anggota_id) REFERENCES anggota(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- Data awal
-- Akun demo: username = admin, password = admin123
INSERT INTO users (nama, username, password) VALUES
('Administrator', 'admin', '$2y$12$28DefL8proobzLprp9/bPeYqso2yV.8W6gx2E66eKxh8TMPJ/b5iq');

INSERT INTO kategori (nama_kategori) VALUES
('Pemrograman'), ('Basis Data'), ('Jaringan Komputer'), ('Novel'), ('Sains');

INSERT INTO buku (kategori_id, judul, penulis, penerbit, tahun_terbit, stok) VALUES
(1, 'Belajar PHP dan MySQL untuk Pemula', 'Budi Raharjo', 'Informatika', 2021, 5),
(1, 'Dasar Pemrograman Web dengan HTML dan CSS', 'Andi Nugroho', 'Andi Offset', 2020, 4),
(2, 'Dasar-Dasar Sistem Basis Data', 'Siti Aminah', 'Graha Ilmu', 2019, 3),
(3, 'Jaringan Komputer untuk Pemula', 'Rahmat Hidayat', 'Elex Media', 2018, 2),
(4, 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 6),
(5, 'Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 'KPG', 2017, 3);

INSERT INTO anggota (nim, nama, email, telepon) VALUES
('2511102441001', 'Contoh Anggota Satu', 'anggota1@contoh.ac.id', '081234567890'),
('2511102441002', 'Contoh Anggota Dua', 'anggota2@contoh.ac.id', '081298765432');
