
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum PHP GET dan POST</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
        }

        .form-box {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h1, h2 {
            text-align: center;
            color: black;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #222;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #444;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Praktikum PHP Method GET dan POST</h1>

    <!-- FORM METHOD GET -->
    <div class="form-box">

        <h2>Formulir Method GET</h2>

        <form action="proses_get.php" method="GET">

            <label>Nama:</label>
            <input type="text" name="nama" required>

            <label>Kota:</label>
            <input type="text" name="kota" required>

            <button type="submit">Kirim GET</button>

        </form>

    </div>

    <!-- FORM METHOD POST -->
    <div class="form-box">

        <h2>Formulir Method POST</h2>

        <form action="proses_post.php" method="POST">

            <label>Nama:</label>
            <input type="text" name="nama" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <button type="submit">Kirim POST</button>

        </form>

    </div>

</div>

</body>
</html>
