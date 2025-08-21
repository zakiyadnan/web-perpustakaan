<?php
session_start();
require('../vendor/fpdf/fpdf.php');
require('../config/db.php');

// Pastikan user sudah login dan levelnya adalah 'user' (misalnya admin/petugas)
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

// Mengambil data peminjaman dengan informasi denda, keterlambatan, dan gambar buku
$data = db()->prepare("
    SELECT 
        p.*, 
        b.judul, 
        b.gambar,
        a.nama,
        COALESCE(pg.denda, 0) AS denda,
        COALESCE(pg.keterlambatan, 0) AS keterlambatan
    FROM peminjaman p
    JOIN peminjaman_detail pd ON p.id = pd.id_peminjaman
    JOIN buku b ON pd.id_buku = b.id
    JOIN anggota a ON p.id_anggota = a.id
    LEFT JOIN pengembalian pg ON p.id = pg.id_peminjaman
    ORDER BY p.id DESC
");
$data->execute();
$result = $data->fetchAll(PDO::FETCH_ASSOC);

$pdf = new FPDF();
$pdf->AddPage('L'); // Menggunakan orientasi Landscape
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Laporan Peminjaman Buku',0,1,'C');
$pdf->Ln(5);

// Header Tabel
$pdf->SetFont('Arial','B',8);
// Mengatur lebar kolom agar lebih rapi
$headerWidths = [25, 35, 45, 30, 30, 25, 30, 30];
$headers = ['Gambar', 'Nama Anggota', 'Judul Buku', 'Tgl Pinjam', 'Tgl Kembali', 'Status', 'Keterlambatan (Hari)', 'Denda (Rp)'];
for ($i=0; $i<count($headers); $i++) {
    $pdf->Cell($headerWidths[$i], 8, $headers[$i], 1, 0, 'C');
}
$pdf->Ln();

// Isi Tabel
$pdf->SetFont('Arial','',8);
$rowHeight = 25; // Menentukan tinggi baris yang tetap untuk menampung gambar
$imageSize = 20; // Ukuran gambar (lebar dan tinggi)

if (count($result) > 0) {
    foreach($result as $row) {
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        
        // Cek jika baris baru diperlukan
        if ($y + $rowHeight > $pdf->GetPageHeight() - 10) {
            $pdf->AddPage('L');
            // Cetak ulang header tabel
            $pdf->SetFont('Arial','B',8);
            for ($i=0; $i<count($headers); $i++) {
                $pdf->Cell($headerWidths[$i], 8, $headers[$i], 1, 0, 'C');
            }
            $pdf->Ln();
            $pdf->SetFont('Arial','',8);
            $y = $pdf->GetY();
        }

        // --- Kolom Gambar ---
        $imagePath = '../assets/images/buku/' . htmlspecialchars($row['gambar']);
        $imageExists = !empty($row['gambar']) && file_exists($imagePath);
        
        if ($imageExists) {
            // Posisi gambar agar di tengah secara vertikal
            $imageY = $y + ($rowHeight - $imageSize) / 2;
            $pdf->Image($imagePath, $x + ($headerWidths[0] - $imageSize) / 2, $imageY, $imageSize, $imageSize);
            $pdf->Cell($headerWidths[0], $rowHeight, '', 1, 0, 'C');
        } else {
            $pdf->Cell($headerWidths[0], $rowHeight, 'Tidak ada', 1, 0, 'C');
        }
        
        // --- Kolom Nama Anggota ---
        $pdf->Cell($headerWidths[1], $rowHeight, htmlspecialchars($row['nama']), 1, 0, 'C');
        
        // --- Kolom Judul Buku ---
        // Menggunakan MultiCell untuk judul yang panjang
        $judulText = htmlspecialchars($row['judul']);
        $pdf->MultiCell($headerWidths[2], $rowHeight, $judulText, 1, 'L', 0, 0, '', '', true);
        
        // Mengatur posisi kursor untuk sel berikutnya
        $pdf->SetXY($x + array_sum(array_slice($headerWidths, 0, 3)), $y);
        
        // --- Kolom Tanggal Pinjam ---
        $pdf->Cell($headerWidths[3], $rowHeight, htmlspecialchars($row['tanggal_pinjam']), 1, 0, 'C');

        // --- Kolom Tanggal Kembali ---
        $pdf->Cell($headerWidths[4], $rowHeight, htmlspecialchars($row['tanggal_kembali'] ?: '-'), 1, 0, 'C');
        
        // --- Kolom Status ---
        $pdf->Cell($headerWidths[5], $rowHeight, ucfirst(htmlspecialchars($row['status'])), 1, 0, 'C');
        
        // --- Kolom Keterlambatan ---
        $pdf->Cell($headerWidths[6], $rowHeight, htmlspecialchars($row['keterlambatan']) . ' hari', 1, 0, 'C');
        
        // --- Kolom Denda ---
        $pdf->Cell($headerWidths[7], $rowHeight, $row['denda'] > 0 ? number_format(htmlspecialchars($row['denda']), 0, ',', '.') : '-', 1, 0, 'R');
        
        $pdf->Ln(); // Pindah ke baris baru
    }
} else {
    // Tampilkan pesan jika tidak ada data
    $pdf->Cell(0, 10, 'Tidak ada data peminjaman yang tersedia.', 1, 1, 'C');
}

$pdf->Output();
?>