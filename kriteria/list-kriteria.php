<?php
require '../config/db.php';
$page = "kriteria";

$query = $conn->query("SELECT * FROM kriteria ORDER BY id ASC");
?>

<?php include '../partials/header.php'; ?>
<?php include '../partials/sidebar.php'; ?>

<link rel="stylesheet" href="kriteria.css">

<div class="content">
    <div class="page-head">
        <h2>Kriteria & Bobot</h2>
        <a href="tambah-kriteria.php" class="btn-primary">+ Tambah Kriteria</a>
    </div>

    <div class="card">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Tipe</th>
                    <th>Bobot</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['kode']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><span class="tag <?= $row['tipe']; ?>"><?= ucfirst($row['tipe']); ?></span></td>
                        <td><?= $row['bobot']; ?></td>
                        <td class="action-col">
                            <a href="edit-kriteria.php?id=<?= $row['id']; ?>" class="btn-warning">Edit</a>
                            <a href="hapus-kriteria.php?id=<?= $row['id']; ?>" class="btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

