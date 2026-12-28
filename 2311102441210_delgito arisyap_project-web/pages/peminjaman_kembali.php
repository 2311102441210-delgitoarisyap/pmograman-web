<?php
/** Catat pengembalian: status -> Dikembalikan, stok +1, hitung denda. */
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();
wajib_post();

$id = (int) ($_POST['id'] ?? 0);
$p = ambil_satu($db, "SELECT id, buku_id, tgl_jatuh_tempo FROM peminjaman WHERE id = ? AND status = 'Dipinjam'", 'i', [$id]);

if (!$p) {
    flash('error', 'Transaksi tidak ditemukan atau sudah dikembalikan.');
    redirect('pages/peminjaman.php');
}

$hariTelat = hari_terlambat($p['tgl_jatuh_tempo']);
$denda = $hariTelat * DENDA_PER_HARI;

$db->begin_transaction();
try {
    query($db, "UPDATE peminjaman SET status = 'Dikembalikan', tgl_kembali = CURDATE(), denda = ? WHERE id = ?", 'ii', [$denda, $id]);
    query($db, 'UPDATE buku SET stok = stok + 1 WHERE id = ?', 'i', [$p['buku_id']]);
    $db->commit();
    flash('sukses', $denda > 0
        ? "Buku dikembalikan. Terlambat $hariTelat hari, denda " . rupiah($denda) . '.'
        : 'Buku dikembalikan tepat waktu.');
} catch (mysqli_sql_exception $ex) {
    $db->rollback();
    flash('error', 'Gagal mencatat pengembalian.');
}
redirect('pages/peminjaman.php');
