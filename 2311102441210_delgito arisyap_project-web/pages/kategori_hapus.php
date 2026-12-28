<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();
wajib_post();

$id = (int) ($_POST['id'] ?? 0);
try {
    $stmt = query($db, 'DELETE FROM kategori WHERE id = ?', 'i', [$id]);
    flash($stmt->affected_rows > 0 ? 'sukses' : 'error',
          $stmt->affected_rows > 0 ? 'Kategori berhasil dihapus.' : 'Kategori tidak ditemukan.');
} catch (mysqli_sql_exception $ex) {
    // Kode 1451 = masih dipakai oleh tabel lain (foreign key)
    flash('error', $ex->getCode() === 1451
        ? 'Kategori tidak bisa dihapus karena masih dipakai oleh data buku.'
        : 'Terjadi kesalahan saat menghapus kategori.');
}
redirect('pages/kategori.php');
