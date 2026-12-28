
<?php
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $sql = "INSERT INTO mahasiswa (nim, nama, jurusan)
            VALUES (:nim, :nama, :jurusan)";

    $data = $pdo->prepare($sql);

    $data->execute([
        ':nim' => $nim,
        ':nama' => $nama,
        ':jurusan' => $jurusan
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
</head>
<body>

<h2>Tambah Data Mahasiswa</h2>

<form method="POST">
    <label>NIM</label>
    <input type="text" name="nim" required>

    <br><br>

    <label>Nama</label>
    <input type="text" name="nama" required>

    <br><br>

    <label>Jurusan</label>
    <input type="text" name="jurusan" required>

    <br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
