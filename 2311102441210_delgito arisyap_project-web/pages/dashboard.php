<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$stat = ambil_satu($db, "SELECT
    (SELECT COUNT(*) FROM buku)                                           AS total_judul,
    (SELECT COALESCE(SUM(stok),0) FROM buku)                              AS total_stok,
    (SELECT COUNT(*) FROM kategori)                                       AS total_kategori,
    (SELECT COUNT(*) FROM anggota)                                        AS total_anggota,
    (SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam')           AS dipinjam,
    (SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam'
        AND tgl_jatuh_tempo < CURDATE())                                  AS terlambat");

$terbaru = ambil_semua($db, "SELECT p.id, p.tgl_pinjam, p.tgl_jatuh_tempo, p.status, b.judul, a.nama
    FROM peminjaman p
    JOIN buku b ON b.id = p.buku_id
    JOIN anggota a ON a.id = p.anggota_id
    ORDER BY p.id DESC LIMIT 5");

$menipis = ambil_semua($db, 'SELECT id, judul, stok FROM buku WHERE stok <= 1 ORDER BY stok ASC, judul ASC LIMIT 5');

$judul = 'Dashboard';
$halaman = 'dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="judul-halaman">
    <h1>Dashboard</h1>
    <a class="tombol" href="<?= e(url('pages/peminjaman_tambah.php')) ?>">Catat peminjaman</a>
</div>

<section class="statistik" aria-label="Ringkasan">
    <div class="stat"><span class="angka"><?= (int) $stat['total_judul'] ?></span><span class="label">Judul buku</span></div>
    <div class="stat"><span class="angka"><?= (int) $stat['total_stok'] ?></span><span class="label">Eksemplar tersedia</span></div>
    <div class="stat"><span class="angka"><?= (int) $stat['total_anggota'] ?></span><span class="label">Anggota</span></div>
    <div class="stat"><span class="angka"><?= (int) $stat['dipinjam'] ?></span><span class="label">Sedang dipinjam</span></div>
    <div class="stat <?= (int) $stat['terlambat'] > 0 ? 'stat-peringatan' : '' ?>"><span class="angka"><?= (int) $stat['terlambat'] ?></span><span class="label">Terlambat</span></div>
</section>

<div class="dua-kolom">
    <section class="kartu">
        <h2>Peminjaman terbaru</h2>
        <?php if (!$terbaru): ?>
            <p class="kosong-teks">Belum ada transaksi peminjaman.</p>
        <?php else: ?>
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead><tr><th>Buku</th><th>Peminjam</th><th>Jatuh tempo</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($terbaru as $p):
                    $telat = $p['status'] === 'Dipinjam' && hari_terlambat($p['tgl_jatuh_tempo']) > 0; ?>
                    <tr>
                        <td data-label="Buku"><?= e($p['judul']) ?></td>
                        <td data-label="Peminjam"><?= e($p['nama']) ?></td>
                        <td data-label="Jatuh tempo"><?= e(tgl($p['tgl_jatuh_tempo'])) ?></td>
                        <td data-label="Status">
                            <?php if ($p['status'] === 'Dikembalikan'): ?><span class="lencana lencana-ok">Dikembalikan</span>
                            <?php elseif ($telat): ?><span class="lencana lencana-bahaya">Terlambat</span>
                            <?php else: ?><span class="lencana lencana-info">Dipinjam</span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        <p class="catatan"><a href="<?= e(url('pages/peminjaman.php')) ?>">Lihat semua peminjaman</a></p>
    </section>

    <section class="kartu">
        <h2>Stok menipis</h2>
        <?php if (!$menipis): ?>
            <p class="kosong-teks">Semua buku punya stok lebih dari 1.</p>
        <?php else: ?>
            <ul class="daftar-polos">
                <?php foreach ($menipis as $b): ?>
                    <li>
                        <a href="<?= e(url('pages/buku_form.php?id=' . (int) $b['id'])) ?>"><?= e($b['judul']) ?></a>
                        <span class="lencana <?= (int) $b['stok'] === 0 ? 'lencana-bahaya' : 'lencana-peringatan' ?>">Stok <?= (int) $b['stok'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
