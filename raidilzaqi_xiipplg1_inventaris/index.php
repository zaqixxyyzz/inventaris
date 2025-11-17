<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Barang</title>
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
            max-width: 1200px;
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
        h3 {
            color: #555;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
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
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .aksi a {
            margin-right: 10px;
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
        <h2>Inventaris Barang</h2>

        <h3>Cari dan Filter Barang</h3>
        <form method="GET" style="margin-bottom: 30px;">
            <label for="search">Cari Barang:</label>
            <input type="text" id="search" name="search" value="<?= htmlspecialchars($_GET['search'] ?? ''); ?>" placeholder="Nama Barang">

            <label for="filter_kategori">Filter Kategori:</label>
            <select id="filter_kategori" name="filter_kategori">
                <option value="">Semua Kategori</option>
                <?php
                $kategori_filter = mysqli_query($koneksi, "SELECT * FROM kategori");
                while ($kf = mysqli_fetch_array($kategori_filter)) {
                    $sel = (isset($_GET['filter_kategori']) && $_GET['filter_kategori'] == $kf['id_kategori']) ? "selected" : "";
                    echo "<option value='$kf[id_kategori]' $sel>$kf[nama_kategori]</option>";
                }
                ?>
            </select>

            <button type="submit">Cari/Filter</button>
            <a href="index.php" style="margin-left: 10px; color: #007bff;">Reset</a>
        </form>

        <?php if (isset($_GET['search']) || isset($_GET['filter_kategori'])): ?>
        <h3>Hasil Pencarian</h3>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Tanggal Masuk</th>
                <th>Aksi</th>
            </tr>
            <?php
            $no = 1;

            // Build query with search and filter
            $query = "SELECT barang.*, kategori.nama_kategori
                      FROM barang
                      JOIN kategori ON kategori.id_kategori = barang.kategori_id
                      WHERE 1=1";

            $params = [];
            $types = "";

            if (!empty($_GET['search'])) {
                $query .= " AND barang.nama_barang LIKE ?";
                $params[] = "%" . $_GET['search'] . "%";
                $types .= "s";
            }

            if (!empty($_GET['filter_kategori'])) {
                $query .= " AND barang.kategori_id = ?";
                $params[] = (int)$_GET['filter_kategori'];
                $types .= "i";
            }

            $stmt = mysqli_prepare($koneksi, $query);

            if (!empty($params)) {
                mysqli_stmt_bind_param($stmt, $types, ...$params);
            }

            mysqli_stmt_execute($stmt);
            $data = mysqli_stmt_get_result($stmt);

            while ($d = mysqli_fetch_array($data)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($d['nama_barang']); ?></td>
                <td><?= htmlspecialchars($d['nama_kategori']); ?></td>
                <td><?= $d['jumlah_stok']; ?></td>
                <td>Rp <?= number_format($d['harga']); ?></td>
                <td><?= $d['tanggal_masuk']; ?></td>
                <td class="aksi">
                    <a href="edit.php?id=<?= $d['id_barang']; ?>">Edit</a> |
                    <a href="hapus.php?id=<?= $d['id_barang']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>
