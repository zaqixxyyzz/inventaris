<?php
$koneksi = mysqli_connect("localhost", "root", "", "inventaris");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset to utf8 for proper encoding
mysqli_set_charset($koneksi, "utf8");
?>
