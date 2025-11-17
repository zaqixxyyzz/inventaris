<?php
include "koneksi.php";

// Validate input
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = (int)$_GET['id'];

if ($id <= 0) {
    die("ID tidak valid.");
}

// Use prepared statement to fetch data
$stmt = mysqli_prepare($koneksi, "SELECT * FROM barang WHERE id_barang=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$d = mysqli_fetch_assoc($result);

if (!$d) {
    die("Barang tidak ditemukan.");
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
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
    <div class="container">
        <h2>Edit Barang</h2>

        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?= $d['id_barang']; ?>">

            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" value="<?= htmlspecialchars($d['nama_barang']); ?>" required>

            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id" required>
                <?php
                $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
                while ($k = mysqli_fetch_array($kategori)) {
                    $sel = ($k['id_kategori'] == $d['kategori_id']) ? "selected" : "";
                    echo "<option value='$k[id_kategori]' $sel>$k[nama_kategori]</option>";
                }
                ?>
            </select>

            <label for="jumlah_stok">Jumlah Stok</label>
            <input type="number" id="jumlah_stok" name="jumlah_stok" value="<?= $d['jumlah_stok']; ?>" min="0" required>

            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" value="<?= $d['harga']; ?>" min="0" step="0.01" required>

            <label for="tanggal_masuk">Tanggal Masuk</label>
            <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="<?= $d['tanggal_masuk']; ?>" required>

            <button type="submit">Update</button>
        </form>

        <a href="index.php" class="back-link">Kembali ke Daftar Barang</a>
    </div>
</body>
</html>
