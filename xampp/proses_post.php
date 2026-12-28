
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Method POST</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

        p {
            padding: 10px;
            background: #eee;
            border-radius: 5px;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            color: black;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Hasil Pengiriman Method POST</h2>

    <?php
        $nama = htmlspecialchars($_POST["nama"] ?? "");
        $email = htmlspecialchars($_POST["email"] ?? "");
    ?>

    <p>Nama: <?php echo $nama; ?></p>

    <p>Email: <?php echo $email; ?></p>

    <a href="index.php">Kembali ke Halaman Utama</a>

</div>

</body>
</html>
