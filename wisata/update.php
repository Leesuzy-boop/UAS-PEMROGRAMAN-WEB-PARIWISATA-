<?php
require '../config/koneksi.php';
mysqli_query($koneksi, " 

    UPDATE wisata SET
        nama_wisata='$_POST[nama_wisata]',
        lokasi='$_POST[lokasi]',
        kategori='$_POST[kategori]',
        deskripsi='$_POST[deskripsi]',
        harga_tiket='$_POST[harga_tiket]'
    WHERE id_wisata='$_POST[id]'
");

header("Location: index.php");
