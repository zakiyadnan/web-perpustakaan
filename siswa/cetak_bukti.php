<?php
require('../library/fpdf/fpdf.php');
session_start();
include '../config/db.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT p.*, b.judul, s.nama FROM peminjaman p JOIN buku b ON p.id_buku = b.id JOIN siswa s ON p.nis = s.nis WHERE p.id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Bukti Peminjaman Buku', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(50, 10, 'Nama Siswa', 0, 0);
$pdf->Cell(5, 10, ':', 0, 0);
$pdf->Cell(100, 10, $data['nama'], 0, 1);

$pdf->Cell(50, 10, 'Judul Buku', 0, 0);
$pdf->Cell(5, 10, ':', 0, 0);
$pdf->Cell(100, 10, $data['judul'], 0, 1);

$pdf->Cell(50, 10, 'Tanggal Pinjam', 0, 0);
$pdf->Cell(5, 10, ':', 0, 0);
$pdf->Cell(100, 10, $data['tanggal_pinjam'], 0, 1);

$pdf->Output('I', 'bukti_pinjam.pdf');
exit;
