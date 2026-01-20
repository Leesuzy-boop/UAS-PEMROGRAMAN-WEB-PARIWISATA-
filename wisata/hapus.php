<?php
require '../config/koneksi.php';
mysqli_query($koneksi, "DELETE FROM wisata WHERE id_wisata='$_GET[id]'");
header("Location: index.php");
