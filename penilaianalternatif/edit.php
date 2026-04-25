<?php
include '../config/db.php';
include '../partials/header.php';
include '../partials/sidebar.php';

$m_id = intval($_GET['id'] ?? 0);
$mahasiswa = $conn->query("SELECT * FROM mahasiswa WHERE id=$m_id")->fetch_assoc();
$kriteria = $conn->query("SELECT * FROM kriteria ORDER BY id ASC");

// Ambil nilai existing
$nilai = [];
$result = $conn->query("SELECT * FROM penilaian WHERE mahasiswa_id=$m_id");
while ($row = $result->fetch_assoc()) {
    $nilai[$row['kriteria_id']] = $row['nilai'];
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nilai'])) {
    foreach ($_POST['nilai'] as $k_id => $val) {
        $val = floatval($val);
        $check = $conn->query("SELECT * FROM penilaian WHERE mahasiswa_id=$m_id AND kriteria_id=$k_id")->fetch_assoc();
        if ($check) {
            $stmt = $conn->prepare("UPDATE penilaian SET nilai=? WHERE id=?");
            $stmt->bind_param("di", $val, $check['id']);
            $stmt->execute();
        } else {
            $stmt = $conn->prepare("INSERT INTO penilaian (mahasiswa_id,kriteria_id,nilai) VALUES (?,?,?)");
            $stmt->bind_param("iid", $m_id, $k_id, $val);
            $stmt->execute();
        }
    }
    $success = "Penilaian berhasil diperbarui!";
}
?>

<link rel="stylesheet" href="style.css">

<div class="main-content">
    <h2>Edit Penilaian: <?= htmlspecialchars($mahasiswa['nama']) ?></h2>

    <?php if ($errors): ?>
        <div class="alert-error">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <?php
        $kriteria->data_seek(0);
        while ($k = $kriteria->fetch_assoc()):
            $val = $nilai[$k['id']] ?? '';
        ?>
            <label><?= htmlspecialchars($k['nama']) ?> (1-5)</label>
            <input type="number" step="1" min="1" max="5" name="nilai[<?= $k['id'] ?>]" value="<?= $val ?>" required>
        <?php endwhile; ?>
        <button type="submit" class="btn-save">Update</button>
    </form>
</div>

