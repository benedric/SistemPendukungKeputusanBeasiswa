<?php
require '../config/db.php';
require '../assets/fpdf/fpdf.php';

// ==========================
// CONFIG
// ==========================
$kuota = 2; // jumlah penerima beasiswa

// ==========================
// AMBIL DATA NILAI SAW
// ==========================
$query = $conn->query("
    SELECT 
        m.nim,
        m.nama,
        SUM(
            p.nilai * k.bobot
        ) AS nilai_akhir
    FROM penilaian p
    JOIN mahasiswa m ON p.mahasiswa_id = m.id
    JOIN kriteria k ON p.kriteria_id = k.id
    GROUP BY m.id
    ORDER BY nilai_akhir DESC
");

$data = [];
while ($row = $query->fetch_assoc()) {
    $data[] = $row;
}

// ==========================
// GENERATE PDF
// ==========================
$pdf = new fpdf ('P', 'mm', 'A4');
$pdf->AddPage();

// Judul
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'HASIL SELEKSI BEASISWA', 0, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 7, 'Metode: Simple Additive Weighting (SAW)', 0, 1, 'C');
$pdf->Cell(0, 7, 'Tanggal Cetak: ' . date('d-m-Y'), 0, 1, 'C');

$pdf->Ln(8);

// Header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(10, 8, 'No', 1);
$pdf->Cell(35, 8, 'NIM', 1);
$pdf->Cell(60, 8, 'Nama', 1);
$pdf->Cell(35, 8, 'Nilai SAW', 1);
$pdf->Cell(40, 8, 'Status', 1);
$pdf->Ln();

// Isi tabel
$pdf->SetFont('Arial', '', 10);
$no = 1;

foreach ($data as $row) {
    $status = ($no <= $kuota) ? 'DITERIMA' : 'TIDAK DITERIMA';

    $pdf->Cell(10, 8, $no, 1);
    $pdf->Cell(35, 8, $row['nim'], 1);
    $pdf->Cell(60, 8, $row['nama'], 1);
    $pdf->Cell(35, 8, number_format($row['nilai_akhir'], 4), 1);
    $pdf->Cell(40, 8, $status, 1);
    $pdf->Ln();

    $no++;
}

$pdf->Output('I', 'Hasil_Seleksi_Beasiswa.pdf');
