
<?php
require 'koneksi.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data lama
$data = $pdo->prepare(
    "SELECT * FROM mahasiswa WHERE id = :id"
);

$data->execute([':id' => $id]);

$mhs = $data->fetch(PDO::FETCH_ASSOC);

if (!$mhs) {
    die("Data tidak ditemukan!");
}

// Proses update saat form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $sql = "UPDATE mahasiswa SET
            nim = :nim,
            nama = :nama,
            jurusan = :jurusan
            WHERE id = :id";

    $data = $pdo->prepare($sql);

    $data->execute([
        ':nim' => $nim,
        ':nama' => $nama,
        ':jurusan' => $jurusan,
        ':id' => $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form method="POST">

    <label>NIM</label><br>
    <input type="text" name="nim"
        value="<?= htmlspecialchars($mhs['nim']) ?>"
        required>

    <br><br>

    <label>Nama</label><br>
    <input type="text" name="nama"
        value="<?= htmlspecialchars($mhs['nama']) ?>"
        required>

    <br><br>

    <label>Jurusan</label><br>
    <input type="text" name="jurusan"
        value="<?= htmlspecialchars($mhs['jurusan']) ?>"
        required>

    <br><br>

    <button type="submit">Update Data</button>

</form>

</body>
</html>
