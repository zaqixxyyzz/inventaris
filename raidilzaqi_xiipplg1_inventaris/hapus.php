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

// Use prepared statement to prevent SQL injection
$stmt = mysqli_prepare($koneksi, "DELETE FROM barang WHERE id_barang=?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php");
} else {
    die("Gagal hapus barang: " . mysqli_error($koneksi));
}

mysqli_stmt_close($stmt);
?>
