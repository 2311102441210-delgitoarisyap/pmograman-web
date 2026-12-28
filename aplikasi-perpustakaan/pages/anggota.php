<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT a.id, a.nomor_anggota, a.nama, a.email, a.telepon, a.tgl_daftar,
               (SELECT COUNT(*) FROM peminjaman p WHERE p.anggota_id = a.id AND p.status = \'Dipinjam\') AS aktif
        FROM anggota a';
$tipe = '';
$param = [];
if ($q !== '') {
    $sql .= ' WHERE a.nama LIKE ? OR a.nomor_anggota LIKE ? OR a.email LIKE ?';
    $tipe = 'sss';
    $param = ["%$q%", "%$q%", "%$q%"];
}
$sql .= ' ORDER BY a.nomor_anggota';
$data = ambil_semua($db, $sql, $tipe, $param);

$judul = 'Anggota';
$halaman = 'anggota';
require __DIR__ . '/../includes/header.php';
?>
<div class="judul-halaman">
    <h1>Anggota perpustakaan</h1>
    <a class="tombol" href="<?= e(url('pages/anggota_form.php')) ?>">Tambah anggota</a>
</div>

<form class="cari-bar cari-bar-kecil" method="get">
    <label class="sr-only" for="q">Cari anggota</label>
    <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Cari nama, nomor anggota, atau email">
    <button type="submit" class="tombol tombol-garis">Cari</button>
    <?php if ($q !== ''): ?><a class="tombol tombol-teks" href="<?= e(url('pages/anggota.php')) ?>">Reset</a><?php endif; ?>
</form>

<?php if (!$data): ?>
    <div class="kosong"><p>Anggota tidak ditemukan.</p></div>
<?php else: ?>
<div class="tabel-bungkus">
    <table class="tabel">
        <thead><tr><th>No. anggota</th><th>Nama</th><th>Kontak</th><th>Terdaftar</th><th class="angka-kol">Pinjaman aktif</th><th class="aksi-kol">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($data as $a): ?>
            <tr>
                <td data-label="No. anggota"><?= e($a['nomor_anggota']) ?></td>
                <td data-label="Nama"><strong><?= e($a['nama']) ?></strong></td>
                <td data-label="Kontak"><div><?= e($a['email'] ?: '-') ?><br><span class="redup"><?= e($a['telepon'] ?: '') ?></span></div></td>
                <td data-label="Terdaftar"><?= e(tgl($a['tgl_daftar'])) ?></td>
                <td data-label="Pinjaman aktif" class="angka-kol"><?= (int) $a['aktif'] ?></td>
                <td data-label="Aksi" class="aksi-kol">
                    <a class="tombol tombol-kecil tombol-garis" href="<?= e(url('pages/anggota_form.php?id=' . (int) $a['id'])) ?>">Edit</a>
                    <form method="post" action="<?= e(url('pages/anggota_hapus.php')) ?>" class="inline"
                          onsubmit="return confirm('Hapus anggota <?= e(addslashes($a['nama'])) ?>?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                        <button type="submit" class="tombol tombol-kecil tombol-bahaya">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
