<?php
require '../config/koneksi.php';

// ambil data wisata untuk dropdown
$wisata = mysqli_query($koneksi, "SELECT * FROM wisata");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Tiket</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(120deg, #fdfbfb, #ebedee);
    min-height: 100vh;
}

.card {
    border: none;
    border-radius: 16px;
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
.form-select {
    border-radius: 10px;
    padding: 10px 14px;
}

.form-control:focus,
.form-select:focus {
    border-color: #1c3c63;
    box-shadow: 0 0 0 0.2rem rgba(28, 60, 99, .2);
}

.btn {
    border-radius: 10px;
    padding: 10px 18px;
}

.btn-primary {
    background: linear-gradient(135deg, #1c3c63, #2a4d7c);
    border: none;
}

.btn-success {
    background: linear-gradient(135deg, #110644, #1f0a51);
    border: none;
}

.btn-secondary {
    border: none;
}
</style>
</head>

<body>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-7 col-lg-6">

<div class="card shadow-lg">
<div class="card-header text-center">
    <h5 class="mb-0">
        <i class="bi bi-plus-circle-fill me-2"></i>
        Tambah Tiket Wisata
    </h5>
</div>

<div class="card-body p-4">

<form action="simpan.php" method="POST">

<div class="mb-3">
<label class="form-label">Tempat Wisata</label>
<select name="id_wisata" class="form-select" required>
<option value="">-- Pilih Wisata --</option>

<?php while ($w = mysqli_fetch_assoc($wisata)) : ?>
<option value="<?= $w['id_wisata']; ?>">
<?= htmlspecialchars($w['nama_wisata']); ?>
</option>
<?php endwhile; ?>

</select>
</div>

<div class="mb-3">
<label class="form-label">Jenis Tiket</label>
<select name="jenis_tiket" class="form-select" required>
<option value="">-- Pilih Jenis Tiket --</option>
<option value="Individu">Individu</option>
<option value="Kelompok">Kelompok</option>
<option value="Dewasa">Dewasa</option>
<option value="Anak-anak">Anak-anak</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Harga Tiket</label>
<div class="input-group">
<span class="input-group-text">Rp</span>
<input type="number" name="harga" class="form-control" required>
</div>
</div>

<div class="mb-4">
<label class="form-label">Stok Tiket</label>
<input type="number" name="stok" class="form-control" required>
</div>

<div class="d-flex justify-content-between">
<button type="submit" class="btn btn-success">
<i class="bi bi-save me-1"></i> Simpan
</button>

<a href="index.php" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i> Batal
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
