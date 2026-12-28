
<?php
include 'koneksi.php';

$query = $pdo->query("SELECT * FROM mahasiswa");
$mahasiswa = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>

    <h2>Data Mahasiswa</h2>

    <a href="create.php">Tambah Data</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nim</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
            foreach ($mahasiswa as $mhs):
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($mhs['nim']); ?></td>
                <td><?= htmlspecialchars($mhs['nama']); ?></td>
                <td><?= htmlspecialchars($mhs['jurusan']); ?></td>
                <td>
                    <a href="edit.php?nim=<?= urlencode($mhs['nim']); ?>">
                        Edit
                    </a>

                    <a href="delete.php?nim=<?= urlencode($mhs['nim']); ?>"
                       onclick="return confirm('Apakah data ingin dihapus?')">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
