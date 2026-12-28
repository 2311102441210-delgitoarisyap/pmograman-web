<?php
/** Halaman utama: katalog buku publik (tanpa login) dengan pencarian & filter kategori. */
require_once __DIR__ . '/includes/fungsi.php';

$q = trim($_GET['q'] ?? '');
$kat = (int) ($_GET['kategori'] ?? 0);

$sql = 'SELECT b.id, b.judul, b.penulis, b.tahun_terbit, b.stok, b.cover, b.kategori_id, k.nama_kategori
        FROM buku b JOIN kategori k ON k.id = b.kategori_id WHERE 1=1';
$tipe = '';
$param = [];
if ($q !== '') {
    $sql .= ' AND (b.judul LIKE ? OR b.penulis LIKE ?)';
    $tipe .= 'ss';
    $param[] = "%$q%";
    $param[] = "%$q%";
}
if ($kat > 0) {
    $sql .= ' AND b.kategori_id = ?';
    $tipe .= 'i';
    $param[] = $kat;
}
$sql .= ' ORDER BY b.judul ASC';

$daftarBuku = ambil_semua($db, $sql, $tipe, $param);
$daftarKategori = ambil_semua($db, 'SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori');

$judul = 'Katalog Buku';
$halaman = 'beranda';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Temukan buku berikutnya</h1>
    <p>Telusuri koleksi perpustakaan berdasarkan judul, penulis, atau kategori. Peminjaman dilayani oleh petugas di meja layanan.</p>
    <form class="cari-bar" method="get" action="<?= e(url('index.php')) ?>">
        <label class="sr-only" for="q">Cari judul atau penulis</label>
        <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau penulis">
        <label class="sr-only" for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
            <option value="0">Semua kategori</option>
            <?php foreach ($daftarKategori as $k): ?>
                <option value="<?= (int) $k['id'] ?>" <?= $kat === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="tombol">Cari</button>
    </form>
</section>

<section aria-labelledby="judul-hasil">
    <h2 id="judul-hasil" class="judul-seksi"><?= count($daftarBuku) ?> buku ditemukan</h2>
    <?php if (!$daftarBuku): ?>
        <div class="kosong">
            <p>Tidak ada buku yang cocok dengan pencarian Anda.</p>
            <a class="tombol tombol-garis" href="<?= e(url('index.php')) ?>">Tampilkan semua buku</a>
        </div>
    <?php else: ?>
        <div class="grid-buku">
            <?php foreach ($daftarBuku as $b): ?>
                <article class="buku-kartu">
                    <?php if ($b['cover']): ?>
                        <img class="sampul" src="<?= e(url('assets/uploads/' . $b['cover'])) ?>" alt="Sampul buku <?= e($b['judul']) ?>" loading="lazy">
                    <?php else: ?>
                        <div class="sampul sampul-kosong warna-<?= (int) $b['kategori_id'] % 6 ?>" aria-hidden="true">
                            <span><?= e($b['judul']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="buku-info">
                        <h3><?= e($b['judul']) ?></h3>
                        <p class="penulis"><?= e($b['penulis']) ?><?= $b['tahun_terbit'] ? ', ' . (int) $b['tahun_terbit'] : '' ?></p>
                        <p>
                            <span class="lencana"><?= e($b['nama_kategori']) ?></span>
                            <?php if ((int) $b['stok'] > 0): ?>
                                <span class="lencana lencana-ok">Tersedia (<?= (int) $b['stok'] ?>)</span>
                            <?php else: ?>
                                <span class="lencana lencana-bahaya">Sedang dipinjam</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
