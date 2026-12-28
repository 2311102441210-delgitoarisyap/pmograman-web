<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT k.id, k.nama_kategori, k.deskripsi, COUNT(b.id) AS jumlah_buku
        FROM kategori k LEFT JOIN buku b ON b.kategori_id = k.id';
$tipe = '';
$param = [];
if ($q !== '') {
    $sql .= ' WHERE k.nama_kategori LIKE ? OR k.deskripsi LIKE ?';
    $tipe = 'ss';
    $param = ["%$q%", "%$q%"];
}
$sql .= ' GROUP BY k.id, k.nama_kategori, k.deskripsi ORDER BY k.nama_kategori';
$data = ambil_semua($db, $sql, $tipe, $param);

$judul = 'Kategori';
$halaman = 'kategori';
require __DIR__ . '/../includes/header.php';
?>
<div class="judul-halaman">
    <h1>Kategori buku</h1>
    <a class="tombol" href="<?= e(url('pages/kategori_form.php')) ?>">Tambah kategori</a>
</div>

<form class="cari-bar cari-bar-kecil" method="get">
    <label class="sr-only" for="q">Cari kategori</label>
    <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Cari nama atau deskripsi kategori">
    <button type="submit" class="tombol tombol-garis">Cari</button>
    <?php if ($q !== ''): ?><a class="tombol tombol-teks" href="<?= e(url('pages/kategori.php')) ?>">Reset</a><?php endif; ?>
</form>

<?php if (!$data): ?>
    <div class="kosong"><p>Kategori tidak ditemukan.</p></div>
<?php else: ?>
<div class="tabel-bungkus">
    <table class="tabel">
        <thead><tr><th>Nama kategori</th><th>Deskripsi</th><th class="angka-kol">Jumlah buku</th><th class="aksi-kol">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($data as $k): ?>
            <tr>
                <td data-label="Kategori"><strong><?= e($k['nama_kategori']) ?></strong></td>
                <td data-label="Deskripsi"><?= e($k['deskripsi'] ?: '-') ?></td>
                <td data-label="Jumlah buku" class="angka-kol"><?= (int) $k['jumlah_buku'] ?></td>
                <td data-label="Aksi" class="aksi-kol">
                    <a class="tombol tombol-kecil tombol-garis" href="<?= e(url('pages/kategori_form.php?id=' . (int) $k['id'])) ?>">Edit</a>
                    <form method="post" action="<?= e(url('pages/kategori_hapus.php')) ?>" class="inline"
                          onsubmit="return confirm('Hapus kategori <?= e(addslashes($k['nama_kategori'])) ?>?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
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
