<?php
require '../config/koneksi.php';
mysqli_query($koneksi, "DELETE FROM tiket WHERE id_tiket='$_GET[id]'");
header("Location: index.php");
