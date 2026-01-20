<?php
require '../config/koneksi.php';

$data = mysqli_query($koneksi, "
    SELECT tiket.*, wisata.nama_wisata
    FROM tiket
    JOIN wisata ON tiket.id_wisata = wisata.id_wisata
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Tiket</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ICON -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(120deg, #fdfbfb, #ebedee);
    min-height: 100vh;
}

.page-title {
    font-weight: 600;
    color: #1c3c63;
}

.card {
    border-radius: 16px;
    border: none;
}

.card-header {
    background: linear-gradient(135deg, #1c3c63, #2a4d7c);
    color: white;
    border-radius: 16px 16px 0 0;
}

.table th {
    vertical-align: middle;
}

.table td {
    vertical-align: middle;
}

.btn {
    border-radius: 10px;
    font-size: 14px;
}

.btn-primary {
    background: linear-gradient(135deg, #1c3c63, #2a4d7c);
    border: none;
}

.btn-warning {
    background: linear-gradient(135deg, #f6c23e, #f4b619);
    border: none;
    color: #212529;
}

.btn-danger {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    border: none;
}

.btn-export-pdf {
    background: #c0392b;
    color: white;
}

.btn-export-word {
    background: #2980b9;
    color: white;
}

.btn-export-pdf:hover,
.btn-export-word:hover {
    opacity: 0.9;
}

@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
        width: 100%;
    }
    .action-buttons a {
        width: 100%;
    }
}
</style>
</head>

<body>

<div class="container py-4">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h4 class="page-title">
        <i class="bi bi-ticket-perforated-fill me-2"></i>
        Data Tiket Wisata
    </h4>

    <div class="d-flex gap-2 action-buttons">
        <a href="export_tiket.php?export=pdf" class="btn btn-export-pdf">
            <i class="bi bi-file-earmark-pdf"></i> PDF
        </a>
        <a href="export_tiket.php?export=word" class="btn btn-export-word">
            <i class="bi bi-file-earmark-word"></i> Word
        </a>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Tiket
        </a>
    </div>
</div>

<!-- CARD TABLE -->
<div class="card shadow-lg">
<div class="card-header">
    <h6 class="mb-0">Daftar Tiket</h6>
</div>

<div class="card-body p-0">
<div class="table-responsive">

<table class="table table-hover table-bordered text-center mb-0">
<thead class="table-dark">
<tr>
    <th>Tempat Wisata</th>
    <th>Jenis Tiket</th>
    <th>Harga</th>
    <th>Stok</th>
    <th width="170">Aksi</th>
</tr>
</thead>

<tbody>
<?php if (mysqli_num_rows($data) > 0) : ?>
<?php while ($t = mysqli_fetch_assoc($data)) : ?>
<tr>
    <td><?= htmlspecialchars($t['nama_wisata']); ?></td>
    <td><?= htmlspecialchars($t['jenis_tiket']); ?></td>
    <td>Rp <?= number_format($t['harga'], 0, ',', '.'); ?></td>
    <td><?= $t['stok']; ?></td>
    <td>
        <a href="edit.php?id=<?= $t['id_tiket']; ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil-square"></i>
        </a>
        <a href="hapus.php?id=<?= $t['id_tiket']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin hapus data tiket?')">
            <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php endwhile; ?>
<?php else : ?>
<tr>
    <td colspan="5" class="text-muted py-3">
        <i class="bi bi-info-circle"></i> Data tiket belum tersedia
    </td>
</tr>
<?php endif; ?>
</tbody>

</table>

</div>
</div>
</div>

<a href="../dashboard.php" class="btn btn-secondary mt-4">
    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
</a>

</div>

</body>
</html>
