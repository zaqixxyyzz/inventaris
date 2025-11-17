<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Inventaris Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 {
            margin: 0;
            font-size: 24px;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            text-align: center;
        }
        form {
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #218838;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>Inventaris Barang</h1>
        <div>
            <a href="index.php">Beranda</a>
            <a href="tambah_barang.php">Tambah Barang</a>
            <a href="data_barang.php">Data Barang</a>
        </div>
    </nav>
    <div class="container">
        <h2>Tambah Barang Baru</h2>

        <form action="tambah.php" method="POST">
            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" placeholder="Nama Barang" required>

            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id" required>
                <option value="">Pilih Kategori</option>
                <?php
                $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
                while ($k = mysqli_fetch_array($kategori)) {
                    echo "<option value='$k[id_kategori]'>$k[nama_kategori]</option>";
                }
                ?>
            </select>

            <label for="jumlah_stok">Jumlah Stok</label>
            <input type="number" id="jumlah_stok" name="jumlah_stok" placeholder="Jumlah Stok" min="0" required>

            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" placeholder="Harga" min="0" step="0.01" required>

            <label for="tanggal_masuk">Tanggal Masuk</label>
            <input type="date" id="tanggal_masuk" name="tanggal_masuk" required>

            <button type="submit">Tambah Barang</button>
        </form>

        <a href="index.php" class="back-link">Kembali ke Beranda</a>
    </div>
</body>
</html>
