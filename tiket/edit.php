<?php
require '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM tiket WHERE id_tiket = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: index.php");
    exit;
}

$wisata = mysqli_query($koneksi, "SELECT * FROM wisata");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Tiket</title>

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
    border-radius: 16px 16px 0 0;
    background: linear-gradient(135deg, #1c3c63, #2a4d7c);
    color: white;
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
    box-shadow: 0 0 0 0.2rem rgba(28, 60, 99, .25);
}

.input-group-text {
    background: #1c3c63;
    color: white;
    border: none;
}

.btn {
    border-radius: 10px;
    padding: 10px 18px;
}

.btn-success {
    background: linear-gradient(135deg, #080f36, #160635);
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
<div class="row justify-content-center">
<div class="col-md-7 col-lg-6">

<div class="card shadow-lg">
<div class="card-header text-center">
    <h5 class="mb-0">
        <i class="bi bi-ticket-perforated-fill me-2"></i>
        Edit Data Tiket
    </h5>
</div>

<div class="card-body p-4">

<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?= $data['id_tiket']; ?>">

<div class="mb-3">
<label class="form-label">Tempat Wisata</label>
<select name="id_wisata" class="form-select" required>
<?php while ($w = mysqli_fetch_assoc($wisata)) : ?>
<option value="<?= $w['id_wisata']; ?>"
<?= ($w['id_wisata'] == $data['id_wisata']) ? 'selected' : ''; ?>>
<?= htmlspecialchars($w['nama_wisata']); ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">Jenis Tiket</label>
<select name="jenis_tiket" class="form-select" required>
<option value="">-- Pilih Jenis Tiket --</option>
<option value="Individu" <?= ($data['jenis_tiket']=='Individu')?'selected':''; ?>>Individu</option>
<option value="Kelompok" <?= ($data['jenis_tiket']=='Kelompok')?'selected':''; ?>>Kelompok</option>
<option value="Dewasa" <?= ($data['jenis_tiket']=='Dewasa')?'selected':''; ?>>Dewasa</option>
<option value="Anak-anak" <?= ($data['jenis_tiket']=='Anak-anak')?'selected':''; ?>>Anak-anak</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Harga Tiket</label>
<div class="input-group">
<span class="input-group-text">Rp</span>
<input type="number" name="harga" class="form-control"
value="<?= $data['harga']; ?>" required>
</div>
</div>

<div class="mb-4">
<label class="form-label">Stok Tiket</label>
<input type="number" name="stok" class="form-control"
value="<?= $data['stok']; ?>" required>
</div>

<div class="d-flex justify-content-between">
<button type="submit" class="btn btn-success">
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
</div>
</div>

</body>
</html>
