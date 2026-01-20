<?php
require '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama_wisata'];
    $lokasi   = $_POST['lokasi'];
    $kategori = $_POST['kategori'];
    $harga    = $_POST['harga_tiket'];

    mysqli_query($koneksi, "
        INSERT INTO wisata (nama_wisata, lokasi, kategori, harga_tiket)
        VALUES ('$nama', '$lokasi', '$kategori', '$harga')
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Wisata</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ICON -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(120deg,#fdfbfb,#ebedee);
    min-height:100vh;
}

.page-title{
    font-weight:600;
    color:#1c3c63;
}

.card{
    border-radius:16px;
    border:none;
}

.card-header{
    background:linear-gradient(135deg,#1c3c63,#2a4d7c);
    color:white;
    border-radius:16px 16px 0 0;
}

.form-label{
    font-weight:500;
}

.form-control{
    border-radius:10px;
    padding:10px 14px;
}

.form-control:focus{
    border-color:#1c3c63;
    box-shadow:0 0 0 .2rem rgba(28,60,99,.25);
}

.btn{
    border-radius:10px;
    font-size:14px;
}

.btn-primary{
    background:linear-gradient(135deg,#1c3c63,#2a4d7c);
    border:none;
}

.btn-primary:hover{
    opacity:.95;
}

.btn-secondary{
    background:#95a5a6;
    border:none;
}

.btn-secondary:hover{
    background:#7f8c8d;
}
</style>
</head>

<body>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-8 col-lg-7">

<div class="card shadow-lg">
<div class="card-header text-center">
    <h5 class="mb-0">
        <i class="bi bi-geo-alt-fill me-2"></i>
        Tambah Tempat Wisata
    </h5>
</div>

<div class="card-body p-4">

<form method="post">

<div class="mb-3">
    <label class="form-label">Nama Wisata</label>
    <input type="text"
           name="nama_wisata"
           class="form-control"
           placeholder="Contoh: Pantai pink"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text"
           name="lokasi"
           class="form-control"
           placeholder="Lokasi wisata"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <input type="text"
           name="kategori"
           class="form-control"
           placeholder="Pantai / Gunung / Air Terjun"
           required>
</div>

<div class="mb-4">
    <label class="form-label">Harga Tiket</label>
    <input type="number"
           name="harga_tiket"
           class="form-control"
           placeholder="Harga tiket masuk"
           required>
</div>

<div class="d-flex justify-content-between">
    <button type="submit" name="simpan" class="btn btn-primary">
        <i class="bi bi-save me-1"></i> Simpan
    </button>

    <a href="index.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
