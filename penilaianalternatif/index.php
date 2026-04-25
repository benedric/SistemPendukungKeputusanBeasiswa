<?php
include '../config/db.php';
include '../partials/header.php';
include '../partials/sidebar.php';

// Ambil semua mahasiswa
$mahasiswa = $conn->query("SELECT * FROM mahasiswa ORDER BY nama ASC");

// Ambil semua kriteria
$kriteria = $conn->query("SELECT * FROM kriteria ORDER BY id ASC");

// Ambil semua penilaian
$nilai = [];
$result = $conn->query("SELECT * FROM penilaian");
while ($row = $result->fetch_assoc()) {
    $nilai[$row['mahasiswa_id']][$row['kriteria_id']] = $row['nilai'];
}
?>

<link rel="stylesheet" href="style.css">
<div class="main-content">
    <div class="page-header">
        <h2>Penilaian Alternatif</h2>
        <a href="add.php" class="btn-add"><i class='bx bx-plus'></i> Tambah Penilaian</a>
    </div>

    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Nama Mahasiswa</th>
                    <a href="generate.php" class="btn-add">
                        <i class='bx bx-refresh'></i> Generate Penilaian
                    </a>

                    <?php while ($k = $kriteria->fetch_assoc()): ?>
                        <th><?= htmlspecialchars($k['nama']) ?></th>
                    <?php endwhile; ?>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($m = $mahasiswa->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['nama']) ?></td>
                        <?php
                        $kriteria->data_seek(0);
                        while ($k = $kriteria->fetch_assoc()):
                            $val = isset($nilai[$m['id']][$k['id']]) ? $nilai[$m['id']][$k['id']] : '';
                        ?>
                            <td><?= $val ?></td>
                        <?php endwhile; ?>
                        <td>
                            <a href="edit.php?id=<?= $m['id'] ?>" class="btn-edit"><i class='bx bx-edit'></i></a>
                            <a href="delete.php?id=<?= $m['id'] ?>" class="btn-delete" onclick="return confirm('Hapus semua penilaian mahasiswa ini?')"><i class='bx bx-trash'></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>