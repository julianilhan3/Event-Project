<?php
require_once '../fpdf186/fpdf.php';
require_once '../config/Database.php';
require_once '../models/Event.php';

$db = new Database();
$conn = $db->getConnection();
$event = new Event($conn);
$data = $event->getAll();

// Buat PDF landscape
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'LAPORAN EVENT', 0, 1, 'C');
$pdf->Ln(5);

$rowHeight = 6; // default tinggi baris

$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(230,230,230);
$pdf->Cell(20, 10, 'No', 1, 0, 'C');
$pdf->Cell(15, 10, 'ID Event', 1, 0, 'C');
$pdf->Cell(50, 10, 'Nama Event', 1, 0, 'C');
$pdf->Cell(30, 10, 'Tanggal', 1, 0, 'C');
$pdf->Cell(50, 10, 'Lokasi Event', 1, 0, 'C');
$pdf->Cell(130, 10, 'Deskripsi', 1, 1, 'C');


$pdf->SetFont('Arial','',9);
$no = 1;
$cellHeight = 6;

while ($row = $data->fetch_assoc()) {
    // Hitung tinggi baris deskripsi (perkirakan panjang teks dibagi lebar kolom)
    $desc = $row['deskripsi'];
    $descWidth = 130;
    $charPerLine = 80; // kira-kira karakter per baris di lebar 130mm
    $lineCount = ceil(strlen($desc) / $charPerLine);
    $rowHeight = max(6, $lineCount * $cellHeight); // default 6mm, atau kelipatan

    // Simpan posisi awal
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // Cetak Cell biasa
    $pdf->Cell(20, $rowHeight, $no++, 1, 0, 'C');
    $pdf->Cell(15, $rowHeight, $row['id'], 1, 0);
    $pdf->Cell(50, $rowHeight, $row['nama_event'], 1, 0);
    $pdf->Cell(30, $rowHeight, date('d-m-Y', strtotime($row['tanggal_event'])), 1, 0);
    $pdf->Cell(50, $rowHeight, $row['lokasi_event'], 1, 0);

    // Cetak deskripsi pakai MultiCell di kolom paling kanan
    $xDesc = $pdf->GetX();
    $yDesc = $pdf->GetY();
    $pdf->MultiCell($descWidth, $cellHeight, $desc, 1);

    // Pindah ke baris berikutnya
    $pdf->SetXY($x, $y + $rowHeight);
}



$pdf->Output();
?>
