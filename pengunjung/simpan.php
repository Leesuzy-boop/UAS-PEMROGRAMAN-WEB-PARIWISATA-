<?php
require '../config/koneksi.php';
mysqli_query($koneksi, "
    INSERT INTO pengunjung VALUES (
        NULL,
        '$_POST[nama_pengunjung]',
        '$_POST[email]',
        '$_POST[no_hp]',
        '$_POST[id_wisata]',
        '$_POST[jumlah_tiket]',
        '$_POST[tanggal_kunjungan]'
    )
");

header("Location: index.php");
