<?php
require_once '../config/Database.php';
require_once '../models/Event.php';
require('/fpdf/fpdf.php'); // pastikan FPDF sudah ada

$db = new Database();
$conn = $db->getConnection();
$event = new Event($conn);
$stats = $event->countByUser();

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'Laporan Statistik Event per Mahasiswa',0,1,'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',10);
        $this->Cell(0,10,'Halaman '.$this->PageNo(),0,0,'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'NIM',1);
$pdf->Cell(80,10,'Jumlah Event',1);
$pdf->Ln();

$pdf->SetFont('Arial','',12);
while ($row = $stats->fetch_assoc()) {
    $pdf->Cell(40,10, $row['id'],1);
    $pdf->Cell(80,10, $row['total'],1);
    $pdf->Ln();
}

$pdf->Output('I', 'statistik_event.pdf');
