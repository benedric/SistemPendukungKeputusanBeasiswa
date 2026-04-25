<?php
include '../config/db.php';
include '../partials/header.php';
include '../partials/sidebar.php';

if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $ipk = $_POST['ipk'];
    $penghasilan = $_POST['penghasilan'];
    $nilai_tes = $_POST['nilai_tes'];
    $nilai_ibm = $_POST['nilai_ibm'];
    $rekomendasi = $_POST['rekomendasi'];

    $query = $conn->query("
        INSERT INTO mahasiswa 
        (nim, nama, ipk, penghasilan, nilai_tes, nilai_ibm, rekomendasi)
        VALUES 
        ('$nim','$nama','$ipk','$penghasilan','$nilai_tes','$nilai_ibm','$rekomendasi')
    ");

    if ($query) {
        echo "
            <script>
                localStorage.setItem('success', 'Data mahasiswa berhasil ditambahkan');
                window.location.href = 'index.php';
            </script>
        ";
        exit;
    } else {
        echo "
            <script>
                alert('Gagal menyimpan data!');
                window.history.back();
            </script>
        ";
    }
}
?>


<div class="main-content">
    <h2>Tambah Mahasiswa</h2>

    <div class="card">
        <form method="POST">
            <label>NIM</label>
            <input type="text" name="nim" required>

            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>IPK</label>
            <input type="number" step="0.01" name="ipk" required>

            <label>Penghasilan (Rp)</label>
            <input type="number" name="penghasilan" required>

            <label>Nilai Tes Seleksi (General + Teknis + Kepribadian)</label>
            <input type="number" name="nilai_tes" required>

            <label>Nilai IBM</label>
            <input type="number" name="nilai_ibm" required>

            <label>Rekomendasi Kampus (0-100)</label>
            <input type="number" name="rekomendasi" required>

            <button class="btn-add" name="submit">Simpan</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    if (localStorage.getItem('success')) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: localStorage.getItem('success'),
            timer: 2000,
            showConfirmButton: false
        });
        localStorage.removeItem('success');
    }
</script>


<style>
    .main-content {
        margin-top: 80px;
        margin-left: 280px;
        padding: 30px;
    }

    .card form {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .card input {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 10px;
    }

    .btn-add {
        padding: 7px 10px;
        border-radius: 10px;
        background-color: skyblue;
    }
</style>