<?php
session_start();
require_once "../config/db.php";

// Ambil data subkriteria + relasi ke kriteria
$query = $conn->query("
    SELECT subkriteria.*, kriteria.nama AS nama_kriteria 
    FROM subkriteria
    JOIN kriteria ON kriteria.id = subkriteria.kriteria_id
    ORDER BY kriteria.id ASC
");
$subkriterias = $query->fetch_all(MYSQLI_ASSOC);

?>
<?php include "../partials/header.php"; ?>
<?php include "../partials/sidebar.php"; ?>

<div class="content">
    <div class="page-header">
        <h2>Sub Kriteria</h2>
        <a href="create.php" class="btn-primary">+ Tambah Sub Kriteria</a>
    </div>

    <div class="card">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kriteria</th>
                    <th>Sub Kriteria</th>
                    <th>Nilai</th>
                    <th class="actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($subkriterias) == 0): ?>
                    <tr><td colspan="5" style="text-align:center;">Belum ada data</td></tr>
                <?php endif; ?>

                <?php foreach($subkriterias as $i => $row): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= $row['nama_kriteria'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['nilai'] ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete"
                           onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.content {
    margin-left: 260px;
    margin-top: 80px;
    padding: 30px;
}
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.btn-primary {
    background: #4c6fff;
    color: white;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}
.card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    margin-top: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
}
.table-modern {
    width: 100%;
    border-collapse: collapse;
}
.table-modern th {
    background: #f3f4f7;
    padding: 12px;
    text-align: left;
}
.table-modern td {
    padding: 12px;
    border-bottom: 1px solid #e5e7eb;
}
.actions a {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 14px;
    text-decoration: none;
}
.btn-edit {
    background: #4c6fff;
    color: white;
}
.btn-delete {
    background: #ff5050;
    color: white;
}
</style>
