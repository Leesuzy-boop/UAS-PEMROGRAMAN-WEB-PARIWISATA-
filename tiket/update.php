<?php
require '../config/koneksi.php'; // pastikan path ini BENAR

// cek apakah form dikirim
if (isset($_POST['id'])) {

    $id         = $_POST['id'];
    $id_wisata  = $_POST['id_wisata'];
    $jenis      = $_POST['jenis_tiket'];
    $harga      = $_POST['harga'];
    $stok       = $_POST['stok'];

    $query = "
        UPDATE tiket SET
            id_wisata   = '$id_wisata',
            jenis_tiket = '$jenis',
            harga       = '$harga',
            stok        = '$stok'
        WHERE id_tiket = '$id'
    ";

    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit;
} else {
    echo "Data tidak valid";
}
