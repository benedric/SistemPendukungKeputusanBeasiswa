<?php
include '../config/db.php';
include '../partials/header.php';
include '../partials/sidebar.php';

/* ===========================
   1. Ambil kriteria
=========================== */
$kriteria = [];
$qk = $conn->query("SELECT * FROM kriteria ORDER BY id ASC");
while ($k = $qk->fetch_assoc()) {
    $kriteria[$k['id']] = $k;
}

/* ===========================
   2. Ambil nilai penilaian
=========================== */
$data = [];
$q = $conn->query("
    SELECT p.mahasiswa_id, m.nama, p.kriteria_id, p.nilai
    FROM penilaian p
    JOIN mahasiswa m ON p.mahasiswa_id = m.id
");

while ($row = $q->fetch_assoc()) {
    $data[$row['mahasiswa_id']]['nama'] = $row['nama'];
    $data[$row['mahasiswa_id']]['nilai'][$row['kriteria_id']] = $row['nilai'];
}

/* ===========================
   3. Cari max & min tiap kriteria
=========================== */
$max = $min = [];
foreach ($kriteria as $kid => $k) {
    $values = array_column(array_column($data, 'nilai'), $kid);
    $max[$kid] = max($values);
    $min[$kid] = min($values);
}

/* ===========================
   4. Normalisasi & Hitung V
=========================== */
$ranking = [];

foreach ($data as $mid => $m) {
    $total = 0;
    foreach ($kriteria as $kid => $k) {
        $x = $m['nilai'][$kid];
        $r = ($k['tipe'] == 'benefit')
            ? $x / $max[$kid]
            : $min[$kid] / $x;

        $total += $r * $k['bobot'];
    }
    $ranking[] = [
        'nama' => $m['nama'],
        'nilai' => round($total, 4)
    ];
}

/* ===========================
   5. Urutkan Ranking
=========================== */
usort($ranking, fn($a, $b) => $b['nilai'] <=> $a['nilai']);
?>

<div class="main-content">
    <h2>Hasil Perankingan Beasiswa (SAW)</h2>
    <div class="page-header">
        <a href="normalisasi.php" class="btn-detail">
            <i class='bx bx-calculator'></i>
            Detail Perhitungan SAW
        </a>
        <a href="export_pdf.php" class="btn-export">
            Export PDF Hasil Seleksi
        </a>

    </div>




    <div class="card">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Mahasiswa</th>
                    <th>Nilai SAW</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($ranking as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($r['nama']) ?></td>
                        <td><strong><?= $r['nilai'] ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    .main-content {
        margin-top: 80px;
        margin-left: 280px;
        padding: 30px;
        background: #f4f6fc;
        min-height: 100vh;
    }

    .card {
        background: #fff;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .06);
    }

    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .table-modern thead tr {
        background: #5865f2;
        color: #fff;
    }

    .table-modern th,
    .table-modern td {
        padding: 14px;
        text-align: center;
    }

    .table-modern tbody tr {
        background: #fff;
        transition: .2s;
    }

    .table-modern tbody tr:hover {
        background: #f0f2ff;
    }

    .btn-detail {
        background: linear-gradient(135deg, #6c5ce7, #4834d4);
        color: #fff;
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.3s ease;
    }

    .btn-detail:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    .btn-export {
        background: linear-gradient(135deg, #00b894, #019875);
        color: white;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
    }
</style>