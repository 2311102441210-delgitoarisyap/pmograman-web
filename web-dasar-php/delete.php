
<?php
require_once 'koneksi.php';

// Pastikan parameter ID ada dan berupa angka
if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = (int) $_GET['id'];

    try {
        $data = $pdo->prepare(
            "DELETE FROM mahasiswa WHERE id = :id"
        );

        $data->execute([
            ':id' => $id
        ]);

        // Kembali ke halaman utama jika berhasil
        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        die("Gagal menghapus data: " . $e->getMessage());
    }

} else {
    die("Error: ID tidak ditemukan atau tidak valid.");
}
?>
