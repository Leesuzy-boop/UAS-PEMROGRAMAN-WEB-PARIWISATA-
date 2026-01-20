<?php
require '../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM wisata WHERE id_wisata = '$id'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data wisata tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Wisata</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(120deg, #fdfbfb, #ebedee);
    min-height: 100vh;
}

.container {
    max-width: 720px;
}

.card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.card-header {
    background: linear-gradient(135deg, #1c3c63, #2a4d7c);
    color: white;
    border-radius: 16px 16px 0 0;
}

.form-label {
    font-weight: 600;
}

.form-control,
textarea {
    border-radius: 10px;
    padding: 10px 14px;
}

.form-control:focus,
textarea:focus {
    border-color: #1c3c63;
    box-shadow: 0 0 0 0.2rem rgba(28, 60, 99, .25);
}

textarea {
    resize: none;
}

.btn {
    border-radius: 10px;
    padding: 10px 18px;
}

.btn-success {
    background: linear-gradient(135deg, #220c5d, #12084a);
    border: none;
}

.btn-secondary {
    background: #6c757d;
    border: none;
}
</style>

</head>
<body>

<div class="container py-5">

<div class="card">
<div class="card-header text-center">
    <h5 class="mb-0">
        <i class="bi bi-pencil-square me-2"></i>
        Edit Tempat Wisata
    </h5>
</div>

<div class="card-body p-4">

<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?= $data['id_wisata']; ?>">

<div class="mb-3">
<label class="form-label">Nama Wisata</label>
<input type="text" name="nama_wisata" class="form-control"
value="<?= htmlspecialchars($data['nama_wisata']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Lokasi</label>
<input type="text" name="lokasi" class="form-control"
value="<?= htmlspecialchars($data['lokasi']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Kategori</label>
<input type="text" name="kategori" class="form-control"
value="<?= htmlspecialchars($data['kategori']); ?>" required>
</div>

<div class="mb-4">
<label class="form-label">Harga Tiket</label>
<div class="input-group">
<span class="input-group-text bg-dark text-white">Rp</span>
<input type="number" name="harga_tiket" class="form-control"
value="<?= htmlspecialchars($data['harga_tiket']); ?>" required>
</div>
</div>

<div class="d-flex justify-content-between">
<button class="btn btn-success">
<i class="bi bi-save me-1"></i> Update
</button>

<a href="index.php" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i> Kembali
</a>
</div>

</form>

</div>
</div>

</div>

</body>
</html>
