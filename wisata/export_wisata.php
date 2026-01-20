<?php
require '../vendor/autoload.php'; // Composer autoload
require '../config/koneksi.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

// Ambil data wisata
$data = mysqli_query($koneksi, "SELECT * FROM wisata");

$action = $_GET['export'] ?? '';

if($action === 'pdf'){
    // ================= PDF =================
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, 'Data Tempat Wisata', 0, 1, 'C');
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', '', 12);

    $html = '<style>
        table { border-collapse: collapse; width:100%; }
        th { background-color:#eee; }
        td, th { border:1px solid #000; padding:5px; }
    </style>';

    $html .= '<table>
        <tr>
            <th>Nama</th>
            <th>Lokasi</th>
            <th>Kategori</th>
            <th>Harga Tiket</th>
        </tr>';

    while($w = mysqli_fetch_assoc($data)){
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

}elseif($action === 'word'){
    // ================= Word =================
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();
    $section->addText('Data Tempat Wisata', ['bold'=>true,'size'=>16], ['align'=>'center']);
    $section->addTextBreak(1);

    $table = $section->addTable(['borderSize'=>6, 'cellMargin'=>80]);
    $table->addRow();
    $table->addCell(3000)->addText('Nama');
    $table->addCell(3000)->addText('Lokasi');
    $table->addCell(2000)->addText('Kategori');
    $table->addCell(1500)->addText('Harga Tiket');

    mysqli_data_seek($data, 0); // reset pointer data
    while($w = mysqli_fetch_assoc($data)){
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

}else{
    // ================= Halaman tombol =================
    echo '<h2>Export Data Wisata</h2>';
    echo '<a href="?export=pdf"><button style="margin-right:5px;padding:10px 20px;background:#c0392b;color:white;border:none;border-radius:5px;">Export PDF</button></a>';
    echo '<a href="?export=word"><button style="padding:10px 20px;background:#2980b9;color:white;border:none;border-radius:5px;">Export Word</button></a>';
}
?>
