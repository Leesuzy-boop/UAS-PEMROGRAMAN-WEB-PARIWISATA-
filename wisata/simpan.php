<?php
require '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    // ambil data
    $nama      = $_POST['nama_wisata'];
    $lokasi    = $_POST['lokasi'];
    $kategori  = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $harga     = $_POST['harga_tiket'];

    // prepared statement
    $stmt = mysqli_prepare($koneksi, "INSERT INTO wisata (nama_wisata, lokasi, kategori, deskripsi, harga_tiket) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssi", $nama, $lokasi, $kategori, $deskripsi, $harga);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    // redirect
    header("Location: index.php");
    exit;
}
