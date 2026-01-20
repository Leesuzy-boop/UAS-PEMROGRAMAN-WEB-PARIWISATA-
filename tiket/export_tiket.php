<?php
require '../vendor/autoload.php'; // Composer autoload
require '../config/koneksi.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

// Ambil data tiket
$data = mysqli_query($koneksi, "
    SELECT tiket.*, wisata.nama_wisata
    FROM tiket
    JOIN wisata ON tiket.id_wisata = wisata.id_wisata
");

$action = $_GET['export'] ?? '';

if($action === 'pdf'){
    // ================= PDF =================
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, 'Data Tiket Wisata', 0, 1, 'C');
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', '', 12);

    $html = '<style>
        table { border-collapse: collapse; width:100%; }
        th { background-color:#eee; }
        td, th { border:1px solid #000; padding:5px; }
    </style>';

    $html .= '<table>
        <tr>
            <th>Wisata</th>
            <th>Jenis Tiket</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>';

    while($t = mysqli_fetch_assoc($data)){
        $html .= '<tr>
            <td>'.htmlspecialchars($t['nama_wisata']).'</td>
            <td>'.htmlspecialchars($t['jenis_tiket']).'</td>
            <td>Rp '.number_format($t['harga'],0,',','.').'</td>
            <td>'.$t['stok'].'</td>
        </tr>';
    }
    $html .= '</table>';

    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('data_tiket.pdf', 'I');

}elseif($action === 'word'){
    // ================= Word =================
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();
    $section->addText('Data Tiket Wisata', ['bold'=>true,'size'=>16], ['align'=>'center']);
    $section->addTextBreak(1);

    $table = $section->addTable(['borderSize'=>6, 'cellMargin'=>80]);
    $table->addRow();
    $table->addCell(3000)->addText('Wisata');
    $table->addCell(3000)->addText('Jenis Tiket');
    $table->addCell(2000)->addText('Harga');
    $table->addCell(1000)->addText('Stok');

    mysqli_data_seek($data, 0); // reset pointer data
    while($t = mysqli_fetch_assoc($data)){
        $table->addRow();
        $table->addCell(3000)->addText($t['nama_wisata']);
        $table->addCell(3000)->addText($t['jenis_tiket']);
        $table->addCell(2000)->addText('Rp '.number_format($t['harga'],0,',','.'));
        $table->addCell(1000)->addText($t['stok']);
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment;filename="data_tiket.docx"');
    header('Cache-Control: max-age=0');

    $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
    $objWriter->save('php://output');
    exit;

}else{
    // ================= Halaman tombol =================
    echo '<h2>Export Data Tiket Wisata</h2>';
    echo '<a href="?export=pdf"><button style="margin-right:5px;padding:10px 20px;background:#c0392b;color:white;border:none;border-radius:5px;">Export PDF</button></a>';
    echo '<a href="?export=word"><button style="padding:10px 20px;background:#2980b9;color:white;border:none;border-radius:5px;">Export Word</button></a>';
}
?>
