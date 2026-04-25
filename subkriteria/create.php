<?php
session_start();
require "../config/db.php";

// Ambil semua kriteria
$kriteria = $conn->query("SELECT * FROM kriteria")->fetch_all(MYSQLI_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kriteria_id = $_POST['kriteria_id'];
    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];

    $stmt = $conn->prepare("INSERT INTO subkriteria (kriteria_id, nama, nilai) VALUES (?,?,?)");
    $stmt->bind_param("isi", $kriteria_id, $nama, $nilai);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<?php include "../partials/header.php"; ?>
<?php include "../partials/sidebar.php"; ?>

<div class="content">
    <h2>Tambah Sub Kriteria</h2>

    <div class="form-card">
        <form method="POST">
            <label>Kriteria</label>
            <select name="kriteria_id" required>
                <option value="">--Pilih Kriteria--</option>
                <?php foreach ($kriteria as $k): ?>
                    <option value="<?= $k['id']; ?>"><?= $k['nama']; ?></option>
                <?php endforeach; ?>
            </select>

            <label>Nama Sub Kriteria</label>
            <input type="text" name="nama" required>

            <label>Nilai</label>
            <input type="number" name="nilai" required>

            <button class="btn-primary" type="submit">Simpan</button>
        </form>
    </div>
</div>

<style>
.content {
    margin-left: 260px;
    margin-top: 80px;
    padding: 30px;
}
.form-card {
    background: white;
    width: 450px;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    margin-top: 20px;
}
label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
}
input, select {
    width: 100%;
    padding: 12px;
    margin-bottom: 16px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
}
.btn-primary {
    background: #4c6fff;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    width: 100%;
}
</style>
