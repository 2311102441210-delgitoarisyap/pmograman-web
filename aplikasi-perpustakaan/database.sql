-- ============================================================
-- Database  : perpustakaan
-- Proyek    : Aplikasi Perpustakaan Sederhana (Pemrograman Web Dasar)
-- Cara pakai: import file ini lewat phpMyAdmin (tab Import)
--             atau jalankan: mysql -u root < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS perpustakaan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan;

DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS anggota;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

-- Akun petugas yang dapat login ke sistem
CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_lengkap  VARCHAR(100) NOT NULL,
  username      VARCHAR(30)  NOT NULL,
  password      VARCHAR(255) NOT NULL,   -- hasil password_hash()
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

-- Tabel 1 (induk): kategori buku
CREATE TABLE kategori (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_kategori  VARCHAR(60) NOT NULL,
  deskripsi      VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_kategori_nama (nama_kategori)
) ENGINE=InnoDB;

-- Tabel 2 (anak dari kategori): data buku
CREATE TABLE buku (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kategori_id   INT UNSIGNED NOT NULL,
  judul         VARCHAR(150) NOT NULL,
  penulis       VARCHAR(100) NOT NULL,
  penerbit      VARCHAR(100) DEFAULT NULL,
  tahun_terbit  SMALLINT UNSIGNED DEFAULT NULL,
  isbn          VARCHAR(20)  DEFAULT NULL,
  stok          INT UNSIGNED NOT NULL DEFAULT 0,
  cover         VARCHAR(255) DEFAULT NULL,  -- nama file di assets/uploads
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_buku_kategori (kategori_id),
  CONSTRAINT fk_buku_kategori FOREIGN KEY (kategori_id)
    REFERENCES kategori (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabel 3: anggota perpustakaan
CREATE TABLE anggota (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nomor_anggota  VARCHAR(20)  NOT NULL,
  nama           VARCHAR(100) NOT NULL,
  email          VARCHAR(100) DEFAULT NULL,
  telepon        VARCHAR(20)  DEFAULT NULL,
  alamat         VARCHAR(255) DEFAULT NULL,
  tgl_daftar     DATE NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_anggota_nomor (nomor_anggota)
) ENGINE=InnoDB;

-- Tabel 4: transaksi peminjaman (menghubungkan buku dan anggota)
CREATE TABLE peminjaman (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  buku_id          INT UNSIGNED NOT NULL,
  anggota_id       INT UNSIGNED NOT NULL,
  tgl_pinjam       DATE NOT NULL,
  tgl_jatuh_tempo  DATE NOT NULL,
  tgl_kembali      DATE DEFAULT NULL,
  status           ENUM('Dipinjam','Dikembalikan') NOT NULL DEFAULT 'Dipinjam',
  denda            INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_pinjam_buku (buku_id),
  KEY idx_pinjam_anggota (anggota_id),
  CONSTRAINT fk_pinjam_buku FOREIGN KEY (buku_id)
    REFERENCES buku (id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pinjam_anggota FOREIGN KEY (anggota_id)
    REFERENCES anggota (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------- DATA AWAL -------------------------

-- Akun demo -> username: admin | password: admin123
INSERT INTO users (nama_lengkap, username, password) VALUES
('Administrator', 'admin', '$2y$10$yV7EUKlAHUWU7pR76Nr8zeZncXxdsfjdqF08L.6z/xD9bTv9edTVC');

INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Novel', 'Karya fiksi berbentuk prosa panjang'),
('Teknologi', 'Pemrograman, jaringan, dan ilmu komputer'),
('Sains', 'Ilmu pengetahuan alam dan penelitian'),
('Sejarah', 'Peristiwa dan tokoh sejarah'),
('Bisnis', 'Manajemen, ekonomi, dan kewirausahaan');

INSERT INTO buku (kategori_id, judul, penulis, penerbit, tahun_terbit, isbn, stok) VALUES
(1, 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, '9789793062792', 4),
(1, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 1980, '9789799731234', 3),
(2, 'Pemrograman Web dengan PHP dan MySQL', 'Budi Raharjo', 'Informatika', 2019, '9786026231123', 5),
(2, 'Dasar-Dasar HTML dan CSS', 'Rina Wulandari', 'Andi Offset', 2021, '9786230112345', 2),
(3, 'Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 'KPG', 2017, '9786024811234', 2),
(3, 'Kosmos', 'Carl Sagan', 'Gramedia', 2013, '9786020312345', 1),
(4, 'Sejarah Indonesia Modern', 'M.C. Ricklefs', 'Serambi', 2008, '9789790241234', 3),
(5, 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Gramedia', 2011, '9789792295123', 2);

INSERT INTO anggota (nomor_anggota, nama, email, telepon, alamat, tgl_daftar) VALUES
('AGT-0001', 'Aulia Rahmawati', 'aulia@example.com', '081234567801', 'Jl. Pahlawan No. 12, Samarinda', '2026-01-10'),
('AGT-0002', 'Bagas Prasetyo', 'bagas@example.com', '081234567802', 'Jl. Juanda No. 5, Samarinda', '2026-02-03'),
('AGT-0003', 'Citra Lestari', 'citra@example.com', '081234567803', 'Jl. Ahmad Yani No. 21, Samarinda', '2026-03-15'),
('AGT-0004', 'Dimas Saputra', 'dimas@example.com', '081234567804', 'Jl. KH. Wahid Hasyim No. 8, Samarinda', '2026-04-22');

-- Stok pada tabel buku sudah memperhitungkan buku yang sedang dipinjam
INSERT INTO peminjaman (buku_id, anggota_id, tgl_pinjam, tgl_jatuh_tempo, tgl_kembali, status, denda) VALUES
(3, 1, '2026-12-01', '2026-12-08', NULL, 'Dipinjam', 0),
(6, 2, '2026-12-10', '2026-12-17', NULL, 'Dipinjam', 0),
(1, 3, '2026-11-20', '2026-11-27', '2026-11-26', 'Dikembalikan', 0);
