<?php
require '../config/koneksi.php';

if (isset($_POST['id'])) {

    $id       = $_POST['id'];
    $nama     = $_POST['nama_pengunjung'];
    $id_wisata = $_POST['id_wisata'];
    $jumlah   = $_POST['jumlah_tiket'];
    $tanggal  = $_POST['tanggal_kunjungan'];

    $query = "UPDATE pengunjung SET
                nama_pengunjung = '$nama',
                id_wisata = '$id_wisata',
                jumlah_tiket = '$jumlah',
                tanggal_kunjungan = '$tanggal'
              WHERE id_pengunjung = '$id'";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Data berhasil diupdate');
                window.location='index.php';
              </script>";
    } else {
        echo "Gagal update data: " . mysqli_error($koneksi);
    }

} else {
    echo "ID tidak ditemukan";
}
