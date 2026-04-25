<?php
require '../config/db.php';
$page = "kriteria";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM kriteria WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $tipe = $_POST['tipe'];
    $bobot = $_POST['bobot'];

    $stmt = $conn->prepare("UPDATE kriteria SET kode=?, nama=?, tipe=?, bobot=? WHERE id=?");
    $stmt->bind_param("sssdi", $kode, $nama, $tipe, $bobot, $id);
    $stmt->execute();

    header("Location: list-kriteria.php?updated=1");
}
?>

<?php include '../partials/header.php'; ?>
<?php include '../partials/sidebar.php'; ?>

<link rel="stylesheet" href="kriteria.css">

<div class="content">
    <div class="page-head">
        <h2>Edit Kriteria</h2>
    </div>

    <div class="form-card">
        <form method="POST" class="modern-form">
            <label>Kode</label>
            <input type="text" name="kode" value="<?= $data['kode']; ?>" required>

            <label>Nama Kriteria</label>
            <input type="text" name="nama" value="<?= $data['nama']; ?>" required>

            <label>Tipe</label>
            <select name="tipe">
                <option value="benefit" <?= $data['tipe'] == "benefit" ? "selected" : ""; ?>>Benefit</option>
                <option value="cost" <?= $data['tipe'] == "cost" ? "selected" : ""; ?>>Cost</option>
            </select>

            <label>Bobot</label>
            <input type="number" step="0.0001" name="bobot" value="<?= $data['bobot']; ?>" required>

            <button type="submit" name="update" class="btn-primary">Update</button>
        </form>
    </div>
</div>

