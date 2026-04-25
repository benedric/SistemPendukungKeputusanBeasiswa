<?php
include '../config/db.php';
include '../partials/header.php';
include '../partials/sidebar.php';

$mahasiswa = $conn->query("SELECT * FROM mahasiswa ORDER BY id DESC");
?>

<div class="main-content">
    <div class="page-header">
        <h2>Data Mahasiswa</h2>
        <a href="add.php" class="btn-add">
            <i class='bx bx-plus'></i> Tambah Mahasiswa
        </a>
    </div>

    <div class="card">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>IPK</th>
                    <th>Penghasilan</th>
                    <th>Nilai Tes</th>
                    <th>Nilai IBM</th>
                    <th>Rekomendasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($m = $mahasiswa->fetch_assoc()) : ?>
                    <tr>
                        <td><?= $m['nim'] ?></td>
                        <td><?= $m['nama'] ?></td>
                        <td><?= $m['ipk'] ?></td>
                        <td><?= number_format($m['penghasilan']) ?></td>
                        <td><?= $m['nilai_tes'] ?></td>
                        <td><?= $m['nilai_ibm'] ?></td>
                        <td><?= $m['rekomendasi'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $m['id'] ?>" class="btn-edit">
                                <i class='bx bx-edit'></i>
                            </a>
                            <a
                                href="delete.php?id=<?= $m['id'] ?>"
                                class="btn-delete"
                                onclick="return confirm('Hapus data ini?')">
                                <i class='bx bx-trash'></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    .main-content {
        margin-top: 80px;
        margin-left: 280px;
        padding: 30px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-add {
        background: #5865f2;
        padding: 10px 16px;
        border-radius: 10px;
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-add:hover {
        background: #4752c4;
    }

    .card {
        margin-top: 20px;
        padding: 25px;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .table-modern thead tr {
        background: #f0f2ff;
        color: #444;
        font-weight: bold;
    }

    .table-modern th {
        padding: 12px;
    }

    .table-modern tbody tr {
        background: #fff;
        transition: .2s;
    }

    .table-modern tbody tr:hover {
        background: #f6f7ff;
    }

    .table-modern td {
        padding: 12px;
    }

    .btn-edit,
    .btn-delete {
        padding: 7px 10px;
        border-radius: 10px;
        color: #fff;
    }

    .btn-edit {
        background: #ffba00;
    }

    .btn-delete {
        background: #e7515a;
    }
</style>