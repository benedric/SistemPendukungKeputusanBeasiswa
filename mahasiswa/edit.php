<?php
// edit.php
require_once '../config/base_url.php';
require_once '../config/db.php';

// Ambil ID dari parameter GET
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Ambil data mahasiswa dari database
$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit;
}

$mahasiswa = $result->fetch_assoc();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $ipk = trim($_POST['ipk']);
    $penghasilan = trim($_POST['penghasilan']);
    $nilai_tes = trim($_POST['nilai_tes']);
    $nilai_ibm = trim($_POST['nilai_ibm']);
    $rekomendasi = trim($_POST['rekomendasi']);

    if (empty($nama)) $errors[] = "Nama tidak boleh kosong";
    if (!is_numeric($ipk) || $ipk < 0 || $ipk > 4) $errors[] = "IPK harus antara 0.00 - 4.00";
    if (!is_numeric($penghasilan) || $penghasilan < 0) $errors[] = "Penghasilan harus angka positif";
    if (!is_numeric($nilai_tes) || $nilai_tes < 0) $errors[] = "Nilai tes harus angka positif";
    if (!is_numeric($nilai_ibm) || $nilai_ibm < 0) $errors[] = "Nilai IBM harus angka positif";
    if (!is_numeric($rekomendasi) || $rekomendasi < 0) $errors[] = "Rekomendasi harus angka positif";

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE mahasiswa SET nama=?, ipk=?, penghasilan=?, nilai_tes=?, nilai_ibm=?, rekomendasi=? WHERE id=?");
        $stmt->bind_param("sdddddi", $nama, $ipk, $penghasilan, $nilai_tes, $nilai_ibm, $rekomendasi, $id);
        if ($stmt->execute()) {
            header("Location: index.php?status=success&msg=" . urlencode("Data mahasiswa berhasil diperbarui!"));
            exit;
        } else {
            $errors[] = "Gagal memperbarui data: " . $stmt->error;
        }
    }
}
?>

<?php include '../partials/header.php'; ?>
<?php include '../partials/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>Edit Mahasiswa</h2>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="form-card">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" value="<?= htmlspecialchars($mahasiswa['nim']) ?>" disabled>
        </div>

        <div class="form-group">
            <label>Nama</label>
            <input name="nama" type="text" value="<?= htmlspecialchars($mahasiswa['nama']) ?>" required>
        </div>

        <div class="form-group">
            <label>IPK</label>
            <input name="ipk" type="number" step="0.01" min="0" max="4" value="<?= htmlspecialchars($mahasiswa['ipk']) ?>" required>
        </div>

        <div class="form-group">
            <label>Penghasilan (ribuan)</label>
            <input name="penghasilan" type="number" min="0" value="<?= htmlspecialchars($mahasiswa['penghasilan']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nilai Tes</label>
            <input name="nilai_tes" type="number" min="0" value="<?= htmlspecialchars($mahasiswa['nilai_tes']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nilai IBM</label>
            <input name="nilai_ibm" type="number" min="0" value="<?= htmlspecialchars($mahasiswa['nilai_ibm']) ?>" required>
        </div>

        <div class="form-group">
            <label>Rekomendasi</label>
            <input name="rekomendasi" type="number" min="0" value="<?= htmlspecialchars($mahasiswa['rekomendasi']) ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">Simpan</button>
            <a href="index.php" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>

<style>
    /* Main Content */
    .main-content {
        margin-top: 80px;
        margin-left: 280px;
        padding: 30px;
        font-family: 'Poppins', sans-serif;
        background-color: #f4f6fc;
        min-height: calc(100vh - 80px);
    }

    /* Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .page-header h2 {
        font-size: 24px;
        font-weight: 600;
        color: #333;
    }

    .btn-cancel {
        background: #e0e0e0;
        color: #333;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-cancel:hover {
        background: #d5d5d5;
    }

    /* Alert Error */
    .alert-error {
        background: #ffe5e5;
        color: #d8000c;
        padding: 12px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    /* Form Card */
    .form-card {
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        max-width: 700px;        
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: #555;
    }

    .form-group input {
        width: 100%;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid #ccc;
        outline: none;
        font-size: 14px;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #5865f2;
        box-shadow: 0 0 5px rgba(88, 101, 242, 0.3);
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-save {
        background: #5865f2;
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-save:hover {
        background: #4752c4;
    }
</style>

