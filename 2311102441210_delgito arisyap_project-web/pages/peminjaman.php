<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
if (!in_array($status, ['Dipinjam', 'Dikembalikan', 'Terlambat'], true)) {
    $status = '';
}

$sql = 'SELECT p.id, p.tgl_pinjam, p.tgl_jatuh_tempo, p.tgl_kembali, p.status, p.denda,
               b.judul, a.nama, a.nomor_anggota
        FROM peminjaman p
        JOIN buku b ON b.id = p.buku_id
        JOIN anggota a ON a.id = p.anggota_id WHERE 1=1';
$tipe = '';
$param = [];
if ($q !== '') {
    $sql .= ' AND (b.judul LIKE ? OR a.nama LIKE ? OR a.nomor_anggota LIKE ?)';
    $tipe .= 'sss';
    array_push($param, "%$q%", "%$q%", "%$q%");
}
if ($status === 'Terlambat') {
    $sql .= " AND p.status = 'Dipinjam' AND p.tgl_jatuh_tempo < CURDATE()";
} elseif ($status !== '') {
    $sql .= ' AND p.status = ?';
    $tipe .= 's';
    $param[] = $status;
}
$sql .= ' ORDER BY p.status ASC, p.tgl_jatuh_tempo ASC, p.id DESC';
$data = ambil_semua($db, $sql, $tipe, $param);

$judul = 'Peminjaman';
$halaman = 'peminjaman';
require __DIR__ . '/../includes/header.php';
?>
<div class="judul-halaman">
    <h1>Peminjaman &amp; pengembalian</h1>
    <a class="tombol" href="<?= e(url('pages/peminjaman_tambah.php')) ?>">Catat peminjaman</a>
</div>

<form class="cari-bar cari-bar-kecil" method="get">
    <label class="sr-only" for="q">Cari transaksi</label>
    <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Cari judul buku atau nama anggota">
    <label class="sr-only" for="status">Status</label>
    <select id="status" name="status">
        <option value="">Semua status</option>
        <?php foreach (['Dipinjam', 'Terlambat', 'Dikembalikan'] as $s): ?>
            <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="tombol tombol-garis">Terapkan</button>
    <?php if ($q !== '' || $status !== ''): ?><a class="tombol tombol-teks" href="<?= e(url('pages/peminjaman.php')) ?>">Reset</a><?php endif; ?>
</form>

<p class="info-hasil"><?= count($data) ?> transaksi. Denda keterlambatan <?= e(rupiah(DENDA_PER_HARI)) ?> per hari.</p>

<?php if (!$data): ?>
    <div class="kosong"><p>Tidak ada transaksi yang cocok.</p></div>
<?php else: ?>
<div class="tabel-bungkus">
    <table class="tabel">
        <thead><tr><th>Buku</th><th>Peminjam</th><th>Dipinjam</th><th>Jatuh tempo</th><th>Status</th><th class="aksi-kol">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($data as $p):
            $dipinjam = $p['status'] === 'Dipinjam';
            $telat = $dipinjam ? hari_terlambat($p['tgl_jatuh_tempo']) : hari_terlambat($p['tgl_jatuh_tempo'], $p['tgl_kembali']); ?>
            <tr>
                <td data-label="Buku"><strong><?= e($p['judul']) ?></strong></td>
                <td data-label="Peminjam"><div><?= e($p['nama']) ?><br><span class="redup"><?= e($p['nomor_anggota']) ?></span></div></td>
                <td data-label="Dipinjam"><?= e(tgl($p['tgl_pinjam'])) ?></td>
                <td data-label="Jatuh tempo"><?= e(tgl($p['tgl_jatuh_tempo'])) ?></td>
                <td data-label="Status"><div><?php if (!$dipinjam): ?>
                        <span class="lencana lencana-ok">Kembali <?= e(tgl($p['tgl_kembali'])) ?></span>
                        <?php if ((int) $p['denda'] > 0): ?><br><span class="redup">Denda <?= e(rupiah((int) $p['denda'])) ?></span><?php endif; ?>
                    <?php elseif ($telat > 0): ?>
                        <span class="lencana lencana-bahaya">Terlambat <?= $telat ?> hari</span>
                        <br><span class="redup">Denda berjalan <?= e(rupiah($telat * DENDA_PER_HARI)) ?></span>
                    <?php else: ?>
                        <span class="lencana lencana-info">Dipinjam</span>
                    <?php endif; ?></div></td>
                <td data-label="Aksi" class="aksi-kol">
                    <?php if ($dipinjam): ?>
                        <form method="post" action="<?= e(url('pages/peminjaman_kembali.php')) ?>" class="inline"
                              onsubmit="return confirm('Catat pengembalian buku ini?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button type="submit" class="tombol tombol-kecil">Kembalikan</button>
                        </form>
                    <?php endif; ?>
                    <form method="post" action="<?= e(url('pages/peminjaman_hapus.php')) ?>" class="inline"
                          onsubmit="return confirm('Hapus transaksi ini?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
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
