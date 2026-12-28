<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$q = trim($_GET['q'] ?? '');
$kat = (int) ($_GET['kategori'] ?? 0);

$sql = 'SELECT b.id, b.judul, b.penulis, b.tahun_terbit, b.stok, b.cover, k.nama_kategori
        FROM buku b JOIN kategori k ON k.id = b.kategori_id WHERE 1=1';
$tipe = '';
$param = [];
if ($q !== '') {
    $sql .= ' AND (b.judul LIKE ? OR b.penulis LIKE ? OR b.isbn LIKE ?)';
    $tipe .= 'sss';
    array_push($param, "%$q%", "%$q%", "%$q%");
}
if ($kat > 0) {
    $sql .= ' AND b.kategori_id = ?';
    $tipe .= 'i';
    $param[] = $kat;
}
$sql .= ' ORDER BY b.id DESC';

$data = ambil_semua($db, $sql, $tipe, $param);
$daftarKategori = ambil_semua($db, 'SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori');

$judul = 'Data buku';
$halaman = 'buku';
require __DIR__ . '/../includes/header.php';
?>
<div class="judul-halaman">
    <h1>Data buku</h1>
    <a class="tombol" href="<?= e(url('pages/buku_form.php')) ?>">Tambah buku</a>
</div>

<form class="cari-bar cari-bar-kecil" method="get">
    <label class="sr-only" for="q">Cari buku</label>
    <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Cari judul, penulis, atau ISBN">
    <label class="sr-only" for="kategori">Filter kategori</label>
    <select id="kategori" name="kategori">
        <option value="0">Semua kategori</option>
        <?php foreach ($daftarKategori as $k): ?>
            <option value="<?= (int) $k['id'] ?>" <?= $kat === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="tombol tombol-garis">Terapkan</button>
    <?php if ($q !== '' || $kat > 0): ?><a class="tombol tombol-teks" href="<?= e(url('pages/buku.php')) ?>">Reset</a><?php endif; ?>
</form>

<p class="info-hasil"><?= count($data) ?> buku</p>

<?php if (!$data): ?>
    <div class="kosong">
        <p>Belum ada buku yang cocok. Coba kata kunci lain atau tambahkan buku baru.</p>
    </div>
<?php else: ?>
<div class="tabel-bungkus">
    <table class="tabel">
        <thead><tr><th>Sampul</th><th>Judul</th><th>Kategori</th><th>Tahun</th><th class="angka-kol">Stok</th><th class="aksi-kol">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($data as $b): ?>
            <tr>
                <td data-label="Sampul">
                    <?php if ($b['cover']): ?>
                        <img class="mini-sampul" src="<?= e(url('assets/uploads/' . $b['cover'])) ?>" alt="Sampul <?= e($b['judul']) ?>">
                    <?php else: ?>
                        <span class="mini-sampul mini-kosong" aria-label="Belum ada sampul"></span>
                    <?php endif; ?>
                </td>
                <td data-label="Judul"><div><strong><?= e($b['judul']) ?></strong><br><span class="redup"><?= e($b['penulis']) ?></span></div></td>
                <td data-label="Kategori"><span class="lencana"><?= e($b['nama_kategori']) ?></span></td>
                <td data-label="Tahun"><?= $b['tahun_terbit'] ? (int) $b['tahun_terbit'] : '-' ?></td>
                <td data-label="Stok" class="angka-kol">
                    <span class="lencana <?= (int) $b['stok'] === 0 ? 'lencana-bahaya' : 'lencana-ok' ?>"><?= (int) $b['stok'] ?></span>
                </td>
                <td data-label="Aksi" class="aksi-kol">
                    <a class="tombol tombol-kecil tombol-garis" href="<?= e(url('pages/buku_form.php?id=' . (int) $b['id'])) ?>">Edit</a>
                    <form method="post" action="<?= e(url('pages/buku_hapus.php')) ?>" class="inline"
                          onsubmit="return confirm('Hapus buku <?= e(addslashes($b['judul'])) ?>?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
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
