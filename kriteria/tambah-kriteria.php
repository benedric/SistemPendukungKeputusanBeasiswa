<?php
require '../config/db.php';
$page = "kriteria";

if (isset($_POST['save'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $tipe = $_POST['tipe'];
    $bobot = $_POST['bobot'];

    $stmt = $conn->prepare("INSERT INTO kriteria(kode, nama, tipe, bobot) VALUES (?,?,?,?)");
    $stmt->bind_param("sssd", $kode, $nama, $tipe, $bobot);

    if ($stmt->execute()) {
        header("Location: list-kriteria.php?success=1");
    }
}
?>

<?php include '../partials/header.php'; ?>
<?php include '../partials/sidebar.php'; ?>

<link rel="stylesheet" href="kriteria.css">

<div class="content">
    <div class="page-head">
        <h2>Tambah Kriteria</h2>
    </div>

    <div class="form-card">
        <form method="POST" class="modern-form">
            <label>Kode Kriteria</label>
            <input type="text" name="kode" placeholder="Contoh: C1" required>

            <label>Nama Kriteria</label>
            <input type="text" name="nama" placeholder="Contoh: IPK / Penghasilan" required>

            <label>Tipe</label>
            <select name="tipe">
                <option value="benefit">Benefit</option>
                <option value="cost">Cost</option>
            </select>

            <label>Bobot</label>
            <input type="number" step="0.0001" name="bobot" required>

            <button type="submit" name="save" class="btn-primary">Simpan</button>
        </form>
    </div>
</div>