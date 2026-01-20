<?php
require '../vendor/autoload.php';
require '../config/koneksi.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

$data = mysqli_query($koneksi, "SELECT * FROM wisata");

$action = $_GET['export'] ?? '';

/* ================= EXPORT PDF ================= */
if ($action === 'pdf') {
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, 'Data Tempat Wisata', 0, 1, 'C');
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', '', 11);

    $html = '<style>
        table { border-collapse: collapse; width:100%; font-family:helvetica; }
        th { background-color:#1c3c63; color:#fff; padding:8px; text-align:center;}
        td { border-bottom:1px solid #eee; padding:8px; text-align:center;}
        tr:nth-child(even){ background-color:#f0f4f8; }
    </style>';

    $html .= '<table>
        <tr>
            <th>Nama</th>
            <th>Lokasi</th>
            <th>Kategori</th>
            <th>Harga Tiket</th>
        </tr>';

    while ($w = mysqli_fetch_assoc($data)) {
        $html .= '<tr>
            <td>'.htmlspecialchars($w['nama_wisata']).'</td>
            <td>'.htmlspecialchars($w['lokasi']).'</td>
            <td>'.htmlspecialchars($w['kategori']).'</td>
            <td>Rp '.number_format($w['harga_tiket'],0,',','.').'</td>
        </tr>';
    }
    $html .= '</table>';

    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('data_wisata.pdf', 'I');
    exit;
}

/* ================= EXPORT WORD ================= */
elseif ($action === 'word') {
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();

    $section->addText(
        'Data Tempat Wisata',
        ['bold'=>true,'size'=>16],
        ['align'=>'center']
    );
    $section->addTextBreak(1);

    $table = $section->addTable([
        'borderSize'=>6,
        'cellMargin'=>80
    ]);

    $table->addRow();
    $table->addCell(3000)->addText('Nama');
    $table->addCell(3000)->addText('Lokasi');
    $table->addCell(2000)->addText('Kategori');
    $table->addCell(1500)->addText('Harga Tiket');

    mysqli_data_seek($data, 0);
    while ($w = mysqli_fetch_assoc($data)) {
        $table->addRow();
        $table->addCell(3000)->addText($w['nama_wisata']);
        $table->addCell(3000)->addText($w['lokasi']);
        $table->addCell(2000)->addText($w['kategori']);
        $table->addCell(1500)->addText('Rp '.number_format($w['harga_tiket'],0,',','.'));
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment;filename="data_wisata.docx"');
    header('Cache-Control: max-age=0');

    $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
    $objWriter->save('php://output');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Wisata</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family:'Poppins',sans-serif;
    background: linear-gradient(120deg,#fdfbfb,#ebedee);
    padding:30px 0;
}

.card {
    border:none;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

.card-header {
    background: linear-gradient(135deg,#1c3c63,#2a4d7c);
    color:white;
    font-weight:600;
    border-radius:16px 16px 0 0;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.table thead {
    background:#1c3c63;
    color:white;
}

.table-hover tbody tr:hover {
    background: rgba(28,60,99,0.08);
}

.btn {
    border-radius:10px;
}

.btn-primary {
    background:#1c3c63;
    border:none;
}

.btn-warning {
    background:#f6c23e;
    border:none;
    color:#212529;
}

.btn-danger {
    background:#e74c3c;
    border:none;
}

.btn-secondary {
    background:#6c757d;
    border:none;
}

.btn-export-pdf {
    background:#c0392b;
    color:white;
}

.btn-export-word {
    background:#1c3c63;
    color:white;
}

.d-flex {
    gap:8px;
    flex-wrap:wrap;
}

@media(max-width:768px){
    .card-header {
        flex-direction:column;
        align-items:flex-start;
        gap:10px;
    }
}
</style>
</head>

<body>

<div class="container">

<div class="card">
<div class="card-header">
    <span>
        <i class="bi bi-geo-alt-fill me-2"></i>
        Data Tempat Wisata
    </span>

    <div class="d-flex">
        <a href="?export=pdf" class="btn btn-export-pdf btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> PDF
        </a>
        <a href="?export=word" class="btn btn-export-word btn-sm">
            <i class="bi bi-file-earmark-word"></i> Word
        </a>
        <a href="tambah.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah
        </a>
    </div>
</div>

<div class="card-body">
<div class="table-responsive">
<table class="table table-bordered table-hover text-center align-middle">
<thead>
<tr>
    <th>Nama</th>
    <th>Lokasi</th>
    <th>Kategori</th>
    <th>Harga Tiket</th>
    <th width="160">Aksi</th>
</tr>
</thead>

<tbody>
<?php if(mysqli_num_rows($data) > 0): ?>
<?php mysqli_data_seek($data,0); while($w=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= htmlspecialchars($w['nama_wisata']); ?></td>
    <td><?= htmlspecialchars($w['lokasi']); ?></td>
    <td><?= htmlspecialchars($w['kategori']); ?></td>
    <td>Rp <?= number_format($w['harga_tiket'],0,',','.'); ?></td>
    <td>
        <a href="edit.php?id=<?= $w['id_wisata']; ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil-square"></i>
        </a>
        <a href="hapus.php?id=<?= $w['id_wisata']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin hapus data wisata?')">
            <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="5" class="text-muted">Data wisata belum tersedia</td>
</tr>
<?php endif; ?>
</tbody>

</table>
</div>

<a href="../dashboard.php" class="btn btn-secondary mt-3">
    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
</a>

</div>
</div>

</div>

</body>
</html>
