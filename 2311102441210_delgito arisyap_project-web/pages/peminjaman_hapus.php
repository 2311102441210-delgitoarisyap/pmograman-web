<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();
wajib_post();

$id = (int) ($_POST['id'] ?? 0);
$p = ambil_satu($db, 'SELECT id, buku_id, status FROM peminjaman WHERE id = ?', 'i', [$id]);

if (!$p) {
    flash('error', 'Transaksi tidak ditemukan.');
    redirect('pages/peminjaman.php');
}

$db->begin_transaction();
try {
    if ($p['status'] === 'Dipinjam') {
        // Buku belum kembali: batalkan transaksi dan kembalikan stok
        query($db, 'UPDATE buku SET stok = stok + 1 WHERE id = ?', 'i', [$p['buku_id']]);
    }
    query($db, 'DELETE FROM peminjaman WHERE id = ?', 'i', [$id]);
    $db->commit();
    flash('sukses', 'Transaksi peminjaman dihapus.');
} catch (mysqli_sql_exception $ex) {
    $db->rollback();
    flash('error', 'Gagal menghapus transaksi.');
}
redirect('pages/peminjaman.php');
