<?php
require '../config/koneksi.php';

// validasi sederhana
if (
    isset($_POST['id_wisata']) &&
    isset($_POST['jenis_tiket']) &&
    isset($_POST['harga']) &&
    isset($_POST['stok'])
) {

    $id_wisata   = $_POST['id_wisata'];
    $jenis_tiket = $_POST['jenis_tiket'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    mysqli_query($koneksi, "
        INSERT INTO tiket (id_wisata, jenis_tiket, harga, stok)
        VALUES ('$id_wisata', '$jenis_tiket', '$harga', '$stok')
    ");

    header("Location: index.php");
    exit;
} else {
    echo "Data tidak lengkap!";
}
