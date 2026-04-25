<?php
include '../config/db.php';
include '../partials/header.php';
include '../partials/sidebar.php';

$mahasiswa = $conn->query("SELECT * FROM mahasiswa ORDER BY nama ASC");
$kriteria = $conn->query("SELECT * FROM kriteria ORDER BY id ASC");

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nilai'])) {
    $m_id = intval($_POST['mahasiswa_id']);
    foreach ($_POST['nilai'] as $k_id => $val) {
        $val = floatval($val);
        $stmt = $conn->prepare("INSERT INTO penilaian (mahasiswa_id,kriteria_id,nilai) VALUES (?,?,?)");
        $stmt->bind_param("iid", $m_id, $k_id, $val);
        $stmt->execute();
    }
    $success = "Penilaian berhasil ditambahkan!";
}
?>

<link rel="stylesheet" href="style.css">

<div class="main-content">
    <h2>Tambah Penilaian Alternatif</h2>

    <?php if ($errors): ?>
        <div class="alert-error">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Mahasiswa:</label>
        <select name="mahasiswa_id" required>
            <option value="">-- Pilih Mahasiswa --</option>
            <?php while ($m = $mahasiswa->fetch_assoc()): ?>
                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nama']) ?></option>
            <?php endwhile; ?>
        </select>

        <?php
        $kriteria->data_seek(0);
        while ($k = $kriteria->fetch_assoc()):
        ?>
            <label><?= htmlspecialchars($k['nama']) ?> (1-5)</label>
            <input type="number" step="1" min="1" max="5" name="nilai[<?= $k['id'] ?>]" required>
        <?php endwhile; ?>

        <button type="submit" class="btn-save">Simpan</button>
    </form>
</div>