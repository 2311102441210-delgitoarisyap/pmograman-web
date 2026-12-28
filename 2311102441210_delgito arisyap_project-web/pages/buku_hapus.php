<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();
wajib_post();

$id = (int) ($_POST['id'] ?? 0);
$buku = ambil_satu($db, 'SELECT id, cover FROM buku WHERE id = ?', 'i', [$id]);

if (!$buku) {
    flash('error', 'Buku tidak ditemukan.');
    redirect('pages/buku.php');
}

try {
    query($db, 'DELETE FROM buku WHERE id = ?', 'i', [$id]);
    hapus_gambar($buku['cover']);
    flash('sukses', 'Buku berhasil dihapus.');
} catch (mysqli_sql_exception $ex) {
    flash('error', $ex->getCode() === 1451
        ? 'Buku tidak bisa dihapus karena masih tercatat dalam riwayat peminjaman.'
        : 'Terjadi kesalahan saat menghapus buku.');
}
redirect('pages/buku.php');
