<?php
require '../vendor/autoload.php'; // Pastikan composer sudah terinstall TCPDF & PHPWord
require '../config/koneksi.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

// Ambil data pengunjung
$data = mysqli_query($koneksi, "
    SELECT pengunjung.*, wisata.nama_wisata
    FROM pengunjung
    JOIN wisata ON pengunjung.id_wisata = wisata.id_wisata
");

// Tentukan jenis export
$action = $_GET['export'] ?? '';

if ($action === 'pdf') {
    // ===== Export PDF =====
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, 'Data Pengunjung', 0, 1, 'C');
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', '', 12);

    // Buat tabel HTML
    $html = '<table border="1" cellpadding="5">
        <tr style="background-color:#ddd;">
            <th>Nama Pengunjung</th>
            <th>Wisata</th>
            <th>Jumlah Tiket</th>
            <th>Tanggal Kunjungan</th>
        </tr>';

    while ($p = mysqli_fetch_assoc($data)) {
        $html .= '<tr>
            <td>'.htmlspecialchars($p['nama_pengunjung']).'</td>
            <td>'.htmlspecialchars($p['nama_wisata']).'</td>
            <td>'.$p['jumlah_tiket'].'</td>
            <td>'.$p['tanggal_kunjungan'].'</td>
        </tr>';
    }

    $html .= '</table>';
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('data_pengunjung.pdf', 'I');
    exit;

} elseif ($action === 'word') {
    // ===== Export Word =====
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();

    $section->addText('Data Pengunjung', ['bold'=>true,'size'=>14], ['align'=>'center']);
    $section->addTextBreak(1);

    $table = $section->addTable(['borderSize'=>6,'cellMargin'=>80]);

    // Header
    $table->addRow();
    foreach (['Nama Pengunjung','Wisata','Jumlah Tiket','Tanggal Kunjungan'] as $h) {
        $table->addCell(4000)->addText($h);
    }

    // Data
    mysqli_data_seek($data,0); // reset pointer
    while($p = mysqli_fetch_assoc($data)) {
        $table->addRow();
        $table->addCell(4000)->addText($p['nama_pengunjung']);
        $table->addCell(4000)->addText($p['nama_wisata']);
        $table->addCell(4000)->addText($p['jumlah_tiket']);
        $table->addCell(4000)->addText($p['tanggal_kunjungan']);
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment;filename="data_pengunjung.docx"');
    header('Cache-Control: max-age=0');

    $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
    $objWriter->save('php://output');
    exit;
}

?>
