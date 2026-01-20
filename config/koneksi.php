<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pariwisata_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
