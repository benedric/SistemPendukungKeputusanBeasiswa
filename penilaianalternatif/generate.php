<?php
include '../config/db.php';

// ===============================
// 1. Ambil seluruh mahasiswa
// ===============================
$mahasiswa = $conn->query("SELECT * FROM mahasiswa");

// ===============================
// 2. Ambil kriteria
// ===============================
$kriteria = [];
$qk = $conn->query("SELECT * FROM kriteria");
while ($k = $qk->fetch_assoc()) {
    $kriteria[$k['kode']] = $k['id'];
}

// ===============================
// 3. Fungsi konversi SAW
// ===============================

// C1 - IPK (Benefit)
function nilaiIPK($ipk)
{
    if ($ipk >= 3.75) return 5;
    elseif ($ipk >= 3.50) return 4;
    elseif ($ipk >= 3.00) return 3;
    elseif ($ipk >= 2.75) return 2;
    else return 1;
}

// C2 - Penghasilan (Cost)
function nilaiPenghasilan($gaji)
{
    if ($gaji < 2000000) return 5;
    elseif ($gaji < 3000000) return 4;
    elseif ($gaji < 4000000) return 3;
    elseif ($gaji < 5000000) return 2;
    else return 1;
}

// C3 - IBM SkillsBuild
function nilaiIBM($jumlah)
{
    if ($jumlah >= 4) return 5;
    elseif ($jumlah == 3) return 4;
    elseif ($jumlah == 2) return 3;
    elseif ($jumlah == 1) return 2;
    else return 1;
}

// C4 - Nilai Tes
function nilaiTes($nilai)
{
    if ($nilai >= 86) return 5;
    elseif ($nilai >= 76) return 4;
    elseif ($nilai >= 66) return 3;
    elseif ($nilai >= 56) return 2;
    else return 1;
}

// ===============================
// 4. Proses Generate
// ===============================
while ($m = $mahasiswa->fetch_assoc()) {

    $mid = $m['id'];

    // Hitung nilai SAW
    $nilai = [
        'C1' => nilaiIPK($m['ipk']),
        'C2' => nilaiPenghasilan($m['penghasilan']),
        'C3' => nilaiIBM($m['nilai_ibm']),
        'C4' => nilaiTes($m['nilai_tes']),
        'C5' => $m['rekomendasi'] // sudah 1–5
    ];

    foreach ($nilai as $kode => $val) {

        $kid = $kriteria[$kode];

        // Cek apakah sudah ada
        $cek = $conn->query("
            SELECT id FROM penilaian 
            WHERE mahasiswa_id = $mid 
            AND kriteria_id = $kid
        ");

        if ($cek->num_rows > 0) {
            // Update
            $conn->query("
                UPDATE penilaian 
                SET nilai = $val
                WHERE mahasiswa_id = $mid 
                AND kriteria_id = $kid
            ");
        } else {
            // Insert
            $conn->query("
                INSERT INTO penilaian (mahasiswa_id, kriteria_id, nilai)
                VALUES ($mid, $kid, $val)
            ");
        }
    }
}

header("Location: index.php?status=generated");
exit;
