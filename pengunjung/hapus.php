<?php
require '../config/koneksi.php';
mysqli_query($koneksi, "DELETE FROM pengunjung WHERE id_pengunjung='$_GET[id]'");
header("Location: index.php");
