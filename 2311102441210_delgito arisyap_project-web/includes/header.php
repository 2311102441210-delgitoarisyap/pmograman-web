<?php
/** Header + navigasi bersama. Set $judul sebelum meng-include file ini. */
$judul   = $judul ?? 'Perpustakaan';
$halaman = $halaman ?? '';
$menu = [
    'dashboard'  => ['Dashboard',  'pages/dashboard.php'],
    'buku'       => ['Buku',       'pages/buku.php'],
    'kategori'   => ['Kategori',   'pages/kategori.php'],
    'anggota'    => ['Anggota',    'pages/anggota.php'],
    'peminjaman' => ['Peminjaman', 'pages/peminjaman.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Perpustakaan Pustaka Kita</title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<a class="lompat" href="#konten">Lewati ke konten</a>
<header class="situs-header">
    <div class="wadah header-isi">
        <a class="merek" href="<?= e(url('index.php')) ?>">
            <span class="merek-punggung" aria-hidden="true"></span>
            <span class="merek-teks">Pustaka Kita</span>
        </a>

        <input type="checkbox" id="menu-toggle" class="menu-toggle" aria-label="Buka menu">
        <label for="menu-toggle" class="menu-tombol" aria-hidden="true"><span></span><span></span><span></span></label>

        <nav class="navigasi" aria-label="Navigasi utama">
            <?php if (sudah_login()): ?>
                <?php foreach ($menu as $kunci => [$label, $tujuan]): ?>
                    <a href="<?= e(url($tujuan)) ?>" class="<?= $halaman === $kunci ? 'aktif' : '' ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
                <span class="nav-pengguna">
                    <span class="nama"><?= e($_SESSION['nama'] ?? '') ?></span>
                    <a class="tombol tombol-kecil tombol-garis" href="<?= e(url('auth/logout.php')) ?>">Keluar</a>
                </span>
            <?php else: ?>
                <a href="<?= e(url('index.php')) ?>" class="<?= $halaman === 'beranda' ? 'aktif' : '' ?>">Katalog</a>
                <a href="<?= e(url('auth/login.php')) ?>" class="<?= $halaman === 'login' ? 'aktif' : '' ?>">Masuk</a>
                <a class="tombol tombol-kecil" href="<?= e(url('auth/register.php')) ?>">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main id="konten" class="wadah utama">
<?php foreach (ambil_flash() as $f): ?>
    <div class="notifikasi notifikasi-<?= e($f['tipe']) ?>" role="status"><?= e($f['pesan']) ?></div>
<?php endforeach; ?>
