<?php
session_start();
// Pastikan hanya admin yang bisa mengakses
// Perhatikan: Kode asli Anda menggunakan 'user', saya mengembalikannya ke 'admin'
// seperti kode pertama, karena ini adalah laporan admin. Sesuaikan jika perlu.
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require('../vendor/fpdf/fpdf.php');
require('../config/db.php');

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Laporan Peminjaman Perpustakaan', 0, 1, 'C');
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 10, 'Tanggal Cetak: ' . date('d F Y'), 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
    
    // Metode untuk mencetak header tabel
    function TampilkanTableHeader($header, $w)
    {
        $this->SetFont('Arial', 'B', 9);
        $this->SetFillColor(200, 220, 255);
        for ($i = 0; $i < count($header); $i++) {
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
        }
        $this->Ln();
    }
    
    function TampilkanTabel($header, $data)
    {
        // Lebar kolom yang disesuaikan untuk orientasi Landscape
        $w = [30, 40, 55, 25, 25, 20, 25, 15]; 

        // Panggil metode untuk mencetak header
        $this->TampilkanTableHeader($header, $w);
        
        // Data
        $this->SetFont('Arial', '', 9);
        $image_height = 15; // Tinggi gambar dalam mm

        foreach ($data as $row) {
            $nama_text = htmlspecialchars($row['nama']);
            $judul_text = htmlspecialchars($row['judul_buku']);
            
            // Hitung tinggi yang dibutuhkan oleh MultiCell untuk nama dan judul
            $this->SetFont('Arial', '', 9);
            // Tambahkan padding 2mm untuk memastikan teks tidak menempel di border
            $nama_lines = $this->GetStringWidth($nama_text) > ($w[1] - 2) ? ceil($this->GetStringWidth($nama_text) / ($w[1] - 2)) : 1;
            $judul_lines = $this->GetStringWidth($judul_text) > ($w[2] - 2) ? ceil($this->GetStringWidth($judul_text) / ($w[2] - 2)) : 1;
            $text_height = max($nama_lines, $judul_lines) * 5; // 5 adalah tinggi per baris teks

            // Tentukan tinggi baris akhir, ambil yang tertinggi antara gambar dan teks
            $finalCellHeight = max($image_height, $text_height);

            // Periksa apakah baris baru akan melebihi batas halaman
            if ($this->GetY() + $finalCellHeight > $this->PageBreakTrigger) {
                $this->AddPage('L');
                $this->TampilkanTableHeader($header, $w);
            }
            
            $startX = $this->GetX();
            $startY = $this->GetY();
            
            // --- Bagian 1: Cetak bingkai/border untuk seluruh baris ---
            $currentX = $startX;
            for ($i = 0; $i < count($w); $i++) {
                $this->Rect($currentX, $startY, $w[$i], $finalCellHeight);
                $currentX += $w[$i];
            }
            
            // --- Bagian 2: Isi konten di dalam bingkai yang sudah dibuat ---
            $this->SetXY($startX, $startY);
            
            // Kolom Gambar
            $image_path = '../assets/images/buku/' . htmlspecialchars(explode(', ', $row['gambar_buku'])[0]);
            if (!empty(explode(', ', $row['gambar_buku'])[0]) && file_exists($image_path)) {
                $image_y = $startY + ($finalCellHeight - $image_height) / 2; // Pusatkan gambar secara vertikal
                // Perubahan: Mengatur lebar (parameter ke-4) ke 0 agar FPDF menyesuaikan secara proporsional.
                $this->Image($image_path, $startX + 1, $image_y, 0, $image_height);
            }
            
            // Kolom Nama Anggota
            $this->SetXY($startX + $w[0], $startY);
            // MultiCell untuk teks multi-baris
            $this->MultiCell($w[1], 5, $nama_text, 0, 'L');
            
            // Kolom Judul Buku
            $this->SetXY($startX + $w[0] + $w[1], $startY);
            // MultiCell untuk teks multi-baris
            $this->MultiCell($w[2], 5, $judul_text, 0, 'L');
            
            // Kolom Tgl Pinjam
            // Mengubah Cell agar tingginya sesuai dengan tinggi baris, untuk memastikan vertikal rata tengah
            $this->SetXY($startX + $w[0] + $w[1] + $w[2], $startY);
            $this->Cell($w[3], $finalCellHeight, htmlspecialchars($row['tanggal_pinjam']), 0, 0, 'C');
            
            // Kolom Tgl Kembali
            // Mengubah Cell agar tingginya sesuai dengan tinggi baris
            $this->SetXY($startX + $w[0] + $w[1] + $w[2] + $w[3], $startY);
            $this->Cell($w[4], $finalCellHeight, htmlspecialchars($row['tanggal_kembali'] ?? '-'), 0, 0, 'C');
            
            // Kolom Status
            // Mengubah Cell agar tingginya sesuai dengan tinggi baris
            $this->SetXY($startX + $w[0] + $w[1] + $w[2] + $w[3] + $w[4], $startY);
            $this->Cell($w[5], $finalCellHeight, ucfirst(htmlspecialchars($row['status'])), 0, 0, 'C');
            
            // Kolom Keterlambatan
            // Mengubah Cell agar tingginya sesuai dengan tinggi baris
            $this->SetXY($startX + $w[0] + $w[1] + $w[2] + $w[3] + $w[4] + $w[5], $startY);
            $this->Cell($w[6], $finalCellHeight, htmlspecialchars($row['keterlambatan']) . ' hari', 0, 0, 'R');
            
            // Kolom Denda
            // Mengubah Cell agar tingginya sesuai dengan tinggi baris
            $this->SetXY($startX + $w[0] + $w[1] + $w[2] + $w[3] + $w[4] + $w[5] + $w[6], $startY);
            $this->Cell($w[7], $finalCellHeight, 'Rp ' . number_format(htmlspecialchars($row['denda']), 0, ',', '.'), 0, 0, 'R');
            
            $this->Ln($finalCellHeight);
        }
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage('L'); // Menggunakan orientasi Landscape

// Modifikasi query untuk mengambil judul dan gambar sebagai string yang digabungkan
$data = db()->query("
    SELECT 
        p.id, 
        a.nama, 
        GROUP_CONCAT(b.judul SEPARATOR ', ') AS judul_buku,
        GROUP_CONCAT(b.gambar SEPARATOR ', ') AS gambar_buku,
        p.tanggal_pinjam, 
        p.tanggal_kembali, 
        p.status,
        COALESCE(pg.denda, 0) AS denda,
        COALESCE(pg.keterlambatan, 0) AS keterlambatan
    FROM peminjaman p
    JOIN peminjaman_detail dp ON p.id = dp.id_peminjaman
    JOIN buku b ON dp.id_buku = b.id
    JOIN anggota a ON p.id_anggota = a.id
    LEFT JOIN pengembalian pg ON p.id = pg.id_peminjaman
    GROUP BY 
        p.id, 
        a.nama, 
        p.tanggal_pinjam, 
        p.tanggal_kembali, 
        p.status,
        pg.denda, 
        pg.keterlambatan
    ORDER BY p.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$header = ['Gambar', 'Nama Anggota', 'Judul Buku', 'Tgl Pinjam', 'Tgl Kembali', 'Status', 'Keterlambatan', 'Denda'];
$pdf->TampilkanTabel($header, $data);

$pdf->Output('I', 'LaporanPeminjaman.pdf');
?>
