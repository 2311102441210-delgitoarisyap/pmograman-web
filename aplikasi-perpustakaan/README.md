# Pustaka Kita - Aplikasi Perpustakaan Sederhana

Proyek UAS mata kuliah **Pemrograman Web Dasar** (tugas individu).

## Deskripsi singkat

Aplikasi web perpustakaan untuk mengelola data buku, kategori, anggota, serta pencatatan
peminjaman dan pengembalian. Pengunjung umum dapat menelusuri **katalog buku** tanpa login,
sedangkan petugas yang sudah login dapat mengelola seluruh data.

Dibangun dengan **HTML5, CSS3 native (tanpa framework), PHP Native (tanpa framework), dan MySQL (mysqli)**.

## Fitur

| Kebutuhan tugas | Implementasi |
|---|---|
| HTML5 semantik | `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>` |
| Flexbox / Grid | Header & form memakai Flexbox, katalog/dashboard/form memakai CSS Grid |
| Responsif | Media Queries (960px, 820px, 640px); menu mobile & tabel berubah jadi kartu |
| Register, Login, Logout | `auth/` memakai `$_SESSION`, `password_hash()` dan `password_verify()` |
| CRUD 2+ tabel berelasi | `kategori` -> `buku` (FK), `anggota` + `buku` -> `peminjaman` (FK) |
| Pencarian & filter | `LIKE` pada judul/penulis/ISBN/nama, filter kategori dan status peminjaman |
| Upload gambar | Sampul buku: validasi ekstensi (jpg/jpeg/png/webp), ukuran maks 2 MB, dan isi file (finfo + getimagesize) |
| Keamanan dasar | Prepared Statements di semua query, `htmlspecialchars()` (fungsi `e()`), token CSRF, `session_regenerate_id()`, halaman diproteksi session |

Fitur tambahan: stok buku otomatis berkurang/bertambah (memakai transaksi database), denda
keterlambatan Rp1.000/hari, dashboard ringkasan, dan penghapusan data dilindungi relasi
(kategori/buku/anggota yang masih punya relasi tidak bisa dihapus).

## Cara instalasi di localhost (XAMPP / Laragon)

1. **Salin folder proyek**
   - XAMPP: ke `C:\xampp\htdocs\project-web`
   - Laragon: ke `C:\laragon\www\project-web`
2. **Nyalakan Apache dan MySQL** lewat XAMPP Control Panel / Laragon (Start All).
3. **Impor database**
   - Buka `http://localhost/phpmyadmin`
   - Tab **Import** -> pilih file `database.sql` -> **Import**
   (database `perpustakaan` akan dibuat otomatis beserta data contoh).
4. **Cek koneksi** di `config/koneksi.php`. Bawaan XAMPP/Laragon: user `root`, password kosong.
5. **Buka aplikasi**: `http://localhost/project-web/`

Jika ekstensi PHP `mysqli` dan `fileinfo` belum aktif, aktifkan di `php.ini` (di XAMPP/Laragon
keduanya sudah aktif secara bawaan). Folder `assets/uploads/` harus dapat ditulis oleh server.

> Jika nama folder proyek diubah atau link tidak sesuai, set `BASE_URL_MANUAL` di
> `config/koneksi.php` (contoh `'/project-web'`).

## Akun demo

| Peran | Username | Password |
|---|---|---|
| Admin/Petugas | `admin` | `admin123` |

Akun baru bisa dibuat lewat halaman **Daftar** (`auth/register.php`).

## Struktur direktori

```
project-web/
├── assets/
│   ├── css/style.css          # Seluruh styling (CSS native)
│   └── uploads/               # Sampul buku yang diunggah
├── config/
│   └── koneksi.php            # Koneksi database
├── includes/
│   ├── fungsi.php             # Helper: session, CSRF, escape, upload, query prepared
│   ├── header.php             # Header & navigasi
│   └── footer.php
├── auth/
│   ├── login.php  register.php  logout.php
├── pages/
│   ├── dashboard.php
│   ├── buku.php        buku_form.php (tambah & edit)        buku_hapus.php
│   ├── kategori.php    kategori_form.php (tambah & edit)    kategori_hapus.php
│   ├── anggota.php     anggota_form.php (tambah & edit)     anggota_hapus.php
│   └── peminjaman.php  peminjaman_tambah.php  peminjaman_kembali.php  peminjaman_hapus.php
├── database.sql               # Ekspor database + data contoh
├── index.php                  # Halaman utama: katalog publik
└── README.md
```

## Skema database (ternormalisasi)

```
kategori (id PK, nama_kategori UNIQUE, deskripsi)
buku (id PK, kategori_id FK -> kategori, judul, penulis, penerbit, tahun_terbit, isbn, stok, cover)
anggota (id PK, nomor_anggota UNIQUE, nama, email, telepon, alamat, tgl_daftar)
peminjaman (id PK, buku_id FK -> buku, anggota_id FK -> anggota,
            tgl_pinjam, tgl_jatuh_tempo, tgl_kembali, status, denda)
users (id PK, nama_lengkap, username UNIQUE, password [hash])
```

Semua tabel memakai InnoDB dengan foreign key `ON DELETE RESTRICT` agar riwayat data tetap konsisten.
