<?php
include "koneksi.php";

// Validate input
if (!isset($_POST['id'], $_POST['nama_barang'], $_POST['kategori_id'], $_POST['jumlah_stok'], $_POST['harga'], $_POST['tanggal_masuk'])) {
    die("Data tidak lengkap.");
}

$id = (int)$_POST['id'];
$nama = trim($_POST['nama_barang']);
$kategori = (int)$_POST['kategori_id'];
$stok = (int)$_POST['jumlah_stok'];
$harga = (float)$_POST['harga'];
$tgl = $_POST['tanggal_masuk'];

if ($id <= 0 || empty($nama) || $kategori <= 0 || $stok < 0 || $harga < 0 || empty($tgl)) {
    die("Data tidak valid.");
}

// Use prepared statement to prevent SQL injection
$stmt = mysqli_prepare($koneksi, "UPDATE barang SET nama_barang=?, kategori_id=?, jumlah_stok=?, harga=?, tanggal_masuk=? WHERE id_barang=?");
mysqli_stmt_bind_param($stmt, "siidsi", $nama, $kategori, $stok, $harga, $tgl, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php");
} else {
    die("Gagal update barang: " . mysqli_error($koneksi));
}

mysqli_stmt_close($stmt);
?>
