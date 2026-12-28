<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

const DURASI_MAKS = 30;

$data = ['anggota_id' => 0, 'buku_id' => (int) ($_GET['buku'] ?? 0), 'tgl_pinjam' => date('Y-m-d'), 'durasi' => 7];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $data['anggota_id'] = (int) ($_POST['anggota_id'] ?? 0);
    $data['buku_id']    = (int) ($_POST['buku_id'] ?? 0);
    $data['tgl_pinjam'] = trim($_POST['tgl_pinjam'] ?? '');
    $data['durasi']     = (int) ($_POST['durasi'] ?? 0);

    if (!ambil_satu($db, 'SELECT id FROM anggota WHERE id = ?', 'i', [$data['anggota_id']])) {
        $errors[] = 'Pilih anggota yang valid.';
    }
    if (!ambil_satu($db, 'SELECT id FROM buku WHERE id = ?', 'i', [$data['buku_id']])) {
        $errors[] = 'Pilih buku yang valid.';
    }
    $tglOk = DateTime::createFromFormat('Y-m-d', $data['tgl_pinjam']);
    if (!$tglOk || $tglOk->format('Y-m-d') !== $data['tgl_pinjam']) {
        $errors[] = 'Tanggal pinjam tidak valid.';
    }
    if ($data['durasi'] < 1 || $data['durasi'] > DURASI_MAKS) {
        $errors[] = 'Durasi pinjam harus 1-' . DURASI_MAKS . ' hari.';
    }

    if (!$errors) {
        $jatuhTempo = (clone $tglOk)->modify('+' . $data['durasi'] . ' days')->format('Y-m-d');

        // Transaksi: stok berkurang & data peminjaman tersimpan bersama-sama atau tidak sama sekali
        $db->begin_transaction();
        try {
            $upd = query($db, 'UPDATE buku SET stok = stok - 1 WHERE id = ? AND stok > 0', 'i', [$data['buku_id']]);
            if ($upd->affected_rows === 0) {
                $db->rollback();
                $errors[] = 'Stok buku ini sedang habis.';
            } else {
                query($db, "INSERT INTO peminjaman (buku_id, anggota_id, tgl_pinjam, tgl_jatuh_tempo, status) VALUES (?,?,?,?,'Dipinjam')",
                      'iiss', [$data['buku_id'], $data['anggota_id'], $data['tgl_pinjam'], $jatuhTempo]);
                $db->commit();
                flash('sukses', 'Peminjaman dicatat. Jatuh tempo ' . tgl($jatuhTempo) . '.');
                redirect('pages/peminjaman.php');
            }
        } catch (mysqli_sql_exception $ex) {
            $db->rollback();
            $errors[] = 'Terjadi kesalahan saat menyimpan peminjaman.';
        }
    }
}

$daftarAnggota = ambil_semua($db, 'SELECT id, nomor_anggota, nama FROM anggota ORDER BY nama');
$daftarBuku = ambil_semua($db, 'SELECT id, judul, stok FROM buku WHERE stok > 0 ORDER BY judul');

$judul = 'Catat peminjaman';
$halaman = 'peminjaman';
require __DIR__ . '/../includes/header.php';
?>
<section class="kartu form-lebar">
    <h1>Catat peminjaman</h1>
    <?php if ($errors): ?>
        <div class="notifikasi notifikasi-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?php if (!$daftarAnggota || !$daftarBuku): ?>
        <div class="notifikasi notifikasi-info">Peminjaman butuh minimal satu anggota dan satu buku dengan stok tersedia.</div>
    <?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="grid-form">
            <div class="bidang">
                <label for="anggota_id">Anggota</label>
                <select id="anggota_id" name="anggota_id" required>
                    <option value="0">Pilih anggota</option>
                    <?php foreach ($daftarAnggota as $a): ?>
                        <option value="<?= (int) $a['id'] ?>" <?= $data['anggota_id'] === (int) $a['id'] ? 'selected' : '' ?>><?= e($a['nomor_anggota'] . ' - ' . $a['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="bidang">
                <label for="buku_id">Buku (hanya yang stoknya tersedia)</label>
                <select id="buku_id" name="buku_id" required>
                    <option value="0">Pilih buku</option>
                    <?php foreach ($daftarBuku as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= $data['buku_id'] === (int) $b['id'] ? 'selected' : '' ?>><?= e($b['judul'] . ' (stok ' . $b['stok'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="bidang">
                <label for="tgl_pinjam">Tanggal pinjam</label>
                <input type="date" id="tgl_pinjam" name="tgl_pinjam" value="<?= e($data['tgl_pinjam']) ?>" required>
            </div>
            <div class="bidang">
                <label for="durasi">Lama pinjam (hari)</label>
                <input type="number" id="durasi" name="durasi" value="<?= (int) $data['durasi'] ?>" min="1" max="<?= DURASI_MAKS ?>" required>
            </div>
        </div>
        <div class="aksi-form">
            <button type="submit" class="tombol">Simpan peminjaman</button>
            <a class="tombol tombol-garis" href="<?= e(url('pages/peminjaman.php')) ?>">Batal</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
