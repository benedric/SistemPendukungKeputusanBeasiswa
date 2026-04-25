<?php
include '../config/db.php';
include '../partials/header.php';
include '../partials/sidebar.php';

/* =========================
   1. Ambil Kriteria
========================= */
$kriteria = [];
$qk = $conn->query("SELECT * FROM kriteria ORDER BY id ASC");
while ($k = $qk->fetch_assoc()) {
    $kriteria[$k['id']] = $k;
}

/* =========================
   2. Ambil Matriks Keputusan
========================= */
$data = [];
$q = $conn->query("
    SELECT p.mahasiswa_id, m.nama, p.kriteria_id, p.nilai
    FROM penilaian p
    JOIN mahasiswa m ON p.mahasiswa_id = m.id
");

while ($r = $q->fetch_assoc()) {
    $data[$r['mahasiswa_id']]['nama'] = $r['nama'];
    $data[$r['mahasiswa_id']]['nilai'][$r['kriteria_id']] = $r['nilai'];
}

/* =========================
   3. Hitung Max & Min
========================= */
$max = $min = [];
foreach ($kriteria as $kid => $k) {
    $vals = array_column(array_column($data, 'nilai'), $kid);
    $max[$kid] = max($vals);
    $min[$kid] = min($vals);
}

/* =========================
   4. Normalisasi
========================= */
$normalisasi = [];
$preferensi = [];

foreach ($data as $mid => $m) {
    $total = 0;
    foreach ($kriteria as $kid => $k) {
        $x = $m['nilai'][$kid];
        $r = ($k['tipe'] === 'benefit')
            ? $x / $max[$kid]
            : $min[$kid] / $x;

        $normalisasi[$mid][$kid] = round($r, 4);
        $total += $r * $k['bobot'];
    }
    $preferensi[$mid] = round($total, 4);
}
?>

<!--Table Matriks Keputusan (x)-->
<div class="main-content">
    <h2>Matriks Keputusan (X)</h2>
    <div class="card">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <?php foreach ($kriteria as $k): ?>
                        <th><?= $k['kode'] ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $m): ?>
                    <tr>
                        <td><?= $m['nama'] ?></td>
                        <?php foreach ($kriteria as $kid => $k): ?>
                            <td><?= $m['nilai'][$kid] ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!--TABEL MAX / MIN(x)-->
    <h2>Nilai Maksimum & Minimum</h2>
    <div class="card">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Kriteria</th>
                    <th>Tipe</th>
                    <th>Max</th>
                    <th>Min</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kriteria as $kid => $k): ?>
                    <tr>
                        <td><?= $k['kode'] ?></td>
                        <td><?= ucfirst($k['tipe']) ?></td>
                        <td><?= $max[$kid] ?></td>
                        <td><?= $min[$kid] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!--TABEL NORMALISASI (R)-->
    <h2>Matriks Normalisasi (R)</h2>
    <div class="card">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <?php foreach ($kriteria as $k): ?>
                        <th><?= $k['kode'] ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($normalisasi as $mid => $row): ?>
                    <tr>
                        <td><?= $data[$mid]['nama'] ?></td>
                        <?php foreach ($row as $r): ?>
                            <td><?= $r ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!--TABEL NILAI PREFERENSI (V)-->
    <h2>Nilai Preferensi (V)</h2>
    <div class="card">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Nilai SAW</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($preferensi as $mid => $v): ?>
                    <tr>
                        <td><?= $data[$mid]['nama'] ?></td>
                        <td><strong><?= $v ?></strong></td>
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
</style>