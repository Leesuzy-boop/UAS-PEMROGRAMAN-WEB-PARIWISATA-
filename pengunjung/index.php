<?php
require '../vendor/autoload.php';
require '../config/koneksi.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

$data = mysqli_query($koneksi, "
    SELECT pengunjung.*, wisata.nama_wisata
    FROM pengunjung
    JOIN wisata ON pengunjung.id_wisata = wisata.id_wisata
");

$action = $_GET['export'] ?? '';

/* ================= EXPORT PDF ================= */
if ($action === 'pdf') {
    $pdf = new TCPDF('P','mm','A4',true,'UTF-8',false);
    $pdf->AddPage();
    $pdf->SetFont('helvetica','B',14);
    $pdf->Cell(0,10,'Data Pengunjung Wisata',0,1,'C');
    $pdf->Ln(5);

    $html = '
    <style>
        table { border-collapse:collapse; width:100%; }
        th {
            background:#1c3c63;
            color:white;
            padding:8px;
            text-align:center;
        }
        td {
            border-bottom:1px solid #ddd;
            padding:8px;
            text-align:center;
        }
        tr:nth-child(even){ background:#f4f6f9; }
    </style>
    <table>
        <tr>
            <th>Nama Pengunjung</th>
            <th>Wisata</th>
            <th>Jumlah Tiket</th>
            <th>Tanggal</th>
        </tr>';

    while($p=mysqli_fetch_assoc($data)){
        $html .= '
        <tr>
            <td>'.htmlspecialchars($p['nama_pengunjung']).'</td>
            <td>'.htmlspecialchars($p['nama_wisata']).'</td>
            <td>'.$p['jumlah_tiket'].'</td>
            <td>'.$p['tanggal_kunjungan'].'</td>
        </tr>';
    }

    $html .= '</table>';
    $pdf->writeHTML($html);
    $pdf->Output('data_pengunjung.pdf','I');
    exit;
}

/* ================= EXPORT WORD ================= */
if ($action === 'word') {
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();
    $section->addText('Data Pengunjung Wisata',['bold'=>true,'size'=>16],['align'=>'center']);
    $section->addTextBreak(1);

    $table = $section->addTable(['borderSize'=>6,'cellMargin'=>80]);
    $table->addRow();
    $table->addCell(3500)->addText('Nama Pengunjung');
    $table->addCell(3000)->addText('Wisata');
    $table->addCell(2000)->addText('Jumlah Tiket');
    $table->addCell(2000)->addText('Tanggal');

    mysqli_data_seek($data,0);
    while($p=mysqli_fetch_assoc($data)){
        $table->addRow();
        $table->addCell(3500)->addText($p['nama_pengunjung']);
        $table->addCell(3000)->addText($p['nama_wisata']);
        $table->addCell(2000)->addText($p['jumlah_tiket']);
        $table->addCell(2000)->addText($p['tanggal_kunjungan']);
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment;filename="data_pengunjung.docx"');
    IOFactory::createWriter($phpWord,'Word2007')->save('php://output');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pengunjung</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

.btn-danger{
    background:linear-gradient(135deg,#e74c3c,#c0392b);
    border:none;
}

.btn-export-pdf{
    background:#c0392b;
    color:white;
}

.btn-export-word{
    background:#2980b9;
    color:white;
}

.table th,
.table td{
    vertical-align:middle;
}

@media(max-width:768px){
    .action-buttons{
        flex-direction:column;
        width:100%;
    }
    .action-buttons a{
        width:100%;
    }
}
</style>
</head>

<body>

<div class="container py-4">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h4 class="page-title">
        <i class="bi bi-people-fill me-2"></i>
        Data Pengunjung
    </h4>

    <div class="d-flex gap-2 action-buttons">
        <a href="?export=pdf" class="btn btn-export-pdf">
            <i class="bi bi-file-earmark-pdf"></i> PDF
        </a>
        <a href="?export=word" class="btn btn-export-word">
            <i class="bi bi-file-earmark-word"></i> Word
        </a>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pengunjung
        </a>
    </div>
</div>

<div class="card shadow-lg">
<div class="card-header">
    <h6 class="mb-0">Daftar Pengunjung</h6>
</div>

<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-hover table-bordered text-center mb-0">
<thead class="table-dark">
<tr>
    <th>Nama Pengunjung</th>
    <th>Wisata</th>
    <th>Jumlah Tiket</th>
    <th>Tanggal</th>
    <th width="170">Aksi</th>
</tr>
</thead>
<tbody>
<?php if(mysqli_num_rows($data)>0): ?>
<?php while($p=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= htmlspecialchars($p['nama_pengunjung']); ?></td>
    <td><?= htmlspecialchars($p['nama_wisata']); ?></td>
    <td><?= $p['jumlah_tiket']; ?></td>
    <td><?= $p['tanggal_kunjungan']; ?></td>
    <td>
        <a href="edit.php?id=<?= $p['id_pengunjung']; ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil-square"></i>
        </a>
        <a href="hapus.php?id=<?= $p['id_pengunjung']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin hapus data?')">
            <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="5" class="text-muted py-3">
        <i class="bi bi-info-circle"></i> Data pengunjung belum tersedia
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
