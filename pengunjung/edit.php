<?php
require '../config/koneksi.php';

if (!isset($_GET['id'])) {
    die("ID pengunjung tidak ditemukan");
}

$id = (int) $_GET['id'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM pengunjung WHERE id_pengunjung = $id"
);

if (mysqli_num_rows($query) == 0) {
    die("Data pengunjung tidak ditemukan");
}

$data = mysqli_fetch_assoc($query);
$wisata = mysqli_query($koneksi, "SELECT * FROM wisata");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pengunjung</title>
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

.form-control,
.form-select{
    border-radius:10px;
    padding:10px 14px;
}

.form-control:focus,
.form-select:focus{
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

.btn-warning{
    background:linear-gradient(135deg,#f6c23e,#f4b619);
    border:none;
    color:#212529;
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
<div class="col-md-7 col-lg-6">

<div class="card shadow-lg">
<div class="card-header text-center">
    <h5 class="mb-0">
        <i class="bi bi-people-fill me-2"></i>
        Edit Data Pengunjung
    </h5>
</div>

<div class="card-body p-4">

<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?= $data['id_pengunjung']; ?>">

<div class="mb-3">
    <label class="form-label">Nama Pengunjung</label>
    <input type="text"
           name="nama_pengunjung"
           class="form-control"
           value="<?= htmlspecialchars($data['nama_pengunjung']); ?>"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Tempat Wisata</label>
    <select name="id_wisata" class="form-select" required>
        <?php while($w=mysqli_fetch_assoc($wisata)): ?>
        <option value="<?= $w['id_wisata']; ?>"
            <?= $w['id_wisata']==$data['id_wisata']?'selected':''; ?>>
            <?= htmlspecialchars($w['nama_wisata']); ?>
        </option>
        <?php endwhile; ?>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Jumlah Tiket</label>
    <input type="number"
           name="jumlah_tiket"
           class="form-control"
           value="<?= $data['jumlah_tiket']; ?>"
           required>
</div>

<div class="mb-4">
    <label class="form-label">Tanggal Kunjungan</label>
    <input type="date"
           name="tanggal_kunjungan"
           class="form-control"
           value="<?= $data['tanggal_kunjungan']; ?>"
           required>
</div>

<div class="d-flex justify-content-between">
    <button type="submit" class="btn btn-primary">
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
