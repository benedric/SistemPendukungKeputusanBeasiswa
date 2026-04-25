<?php
session_start();
require "../config/db.php";

$id = $_GET['id'];
$sub = $conn->query("SELECT * FROM subkriteria WHERE id=$id")->fetch_assoc();
$kriteria = $conn->query("SELECT * FROM kriteria")->fetch_all(MYSQLI_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kriteria_id = $_POST['kriteria_id'];
    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];

    $stmt = $conn->prepare("UPDATE subkriteria SET kriteria_id=?, nama=?, nilai=? WHERE id=?");
    $stmt->bind_param("isii", $kriteria_id, $nama, $nilai, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<?php include "../partials/header.php"; ?>
<?php include "../partials/sidebar.php"; ?>

<div class="content">
    <div class="page-header">
        <h2>Edit Sub Kriteria</h2>
    </div>

    <div class="form-card">
        <form method="POST">

            <div class="form-group">
                <label>Kriteria</label>
                <select name="kriteria_id" required>
                    <?php foreach ($kriteria as $k): ?>
                        <option value="<?= $k['id']; ?>"
                            <?= $k['id'] == $sub['kriteria_id'] ? 'selected' : '' ?>>
                            <?= $k['nama']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Sub Kriteria</label>
                <input type="text" name="nama" value="<?= $sub['nama'] ?>" required>
            </div>

            <div class="form-group">
                <label>Nilai</label>
                <input type="number" name="nilai" value="<?= $sub['nilai'] ?>" required>
            </div>

            <button class="btn-primary" type="submit">
                <i class='bx bx-save'></i> Update Sub Kriteria
            </button>

        </form>
    </div>
</div>

<style>
    /* Konten Utama */
    .content {
        padding: 25px;
        margin-left: 260px;
        margin-top: 80px;
    }

    /* Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-size: 24px;
        font-weight: 700;
        color: #333;
    }

    /* Kartu Form */
    .form-card {
        background: #ffffff;
        padding: 30px;
        max-width: 550px;
        border-radius: 18px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        border: 1px solid #f0f0f0;
    }

    /* Grup Input */
    .form-group {
        display: flex;
        flex-direction: column;
        margin-bottom: 18px;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #555;
    }

    /* Input dan Select */
    .form-card input,
    .form-card select {
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #dcdcdc;
        background: #fafafa;
        font-size: 15px;
        outline: none;
        transition: 0.2s;
    }

    .form-card input:focus,
    .form-card select:focus {
        border-color: #6c63ff;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.15);
    }

    /* Tombol */
    .btn-primary {
        margin-top: 15px;
        width: 100%;
        padding: 12px;
        background: #6c63ff;
        color: white;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        transition: 0.25s;
    }

    .btn-primary:hover {
        background: #5a54e3;
        transform: translateY(-2px);
    }

    .btn-primary i {
        font-size: 18px;
    }
</style>