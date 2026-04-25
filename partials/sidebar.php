<!-- SIDEBAR MODERN -->
<?php
require_once __DIR__ . "/../config/base_url.php";
?>

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
    .sidebar {
        position: fixed;
        top: 70px;
        left: 0;
        width: 240px;
        height: calc(100vh - 70px);
        background: #ff2f71;
        padding: 20px 15px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top-right-radius: 20px;
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.08);
        transition: width 0.3s ease;
        z-index: 900;
    }

    .sidebar a {
        padding: 14px 18px;
        border-radius: 12px;
        color: #fff;
        font-size: 15px;
        font-weight: 500;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
    }

    .sidebar a:hover {
        background: rgba(255, 255, 255, 0.22);
        transform: translateX(5px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .sidebar a.active {
        background: #ffffff;
        color: #ff2f71;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(255, 47, 113, 0.3);
    }

    .sidebar a i {
        font-size: 20px;
        transition: 0.3s ease;
    }

    .sidebar a:hover i {
        transform: scale(1.2) rotate(4deg);
    }

    .content {
        margin-left: 260px;
        padding: 100px 30px;
    }
</style>

<div class="sidebar">

    <a href="<?= $BASE_URL ?>index.php">
        <i class='bx bxs-dashboard'></i>
        Dashboard
    </a>

    <a href="<?= $BASE_URL ?>kriteria/list-kriteria.php">
        <i class='bx bx-slider-alt'></i>
        Kriteria & Bobot
    </a>

    <a href="<?= $BASE_URL ?>subkriteria/index.php">
        <i class='bx bx-list-check'></i>
        Sub Kriteria
    </a>

    <a href="<?= $BASE_URL ?>mahasiswa/index.php">
        <i class='bx bxs-user-detail'></i>
        Data Mahasiswa
    </a>

    <a href="<?= $BASE_URL ?>penilaianalternatif/index.php">
        <i class='bx bx-edit-alt'></i>
        Penilaian Alternatif
    </a>

    <a href="<?= $BASE_URL ?>ranking/index.php">
        <i class='bx bxs-star'></i>
        Perangkingan
    </a>

    <a href="<?= $BASE_URL ?>logout.php">
        <i class='bx bx-log-out'></i>
        Logout
    </a>

</div>