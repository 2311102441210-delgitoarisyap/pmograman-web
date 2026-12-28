<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();
wajib_post();

$id = (int) ($_POST['id'] ?? 0);
try {
    $stmt = query($db, 'DELETE FROM anggota WHERE id = ?', 'i', [$id]);
    if ($stmt->affected_rows > 0) {
        flash('sukses', 'Anggota berhasil dihapus.');
    } else {
        flash('error', 'Anggota tidak ditemukan.');
    }
} catch (mysqli_sql_exception $ex) {
    flash('error', $ex->getCode() === 1451
        ? 'Anggota tidak bisa dihapus karena masih tercatat dalam riwayat peminjaman.'
        : 'Terjadi kesalahan saat menghapus anggota.');
}
redirect('pages/anggota.php');
