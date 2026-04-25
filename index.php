<?php
include 'config/db.php';

// ==========================
// STATISTIK SIDEBAR & DASHBOARD
// ==========================
$totalMahasiswa   = $conn->query("SELECT COUNT(*) total FROM mahasiswa")->fetch_assoc()['total'];
$totalKriteria    = $conn->query("SELECT COUNT(*) total FROM kriteria")->fetch_assoc()['total'];
$totalSubkriteria = $conn->query("SELECT COUNT(*) total FROM subkriteria")->fetch_assoc()['total'];

// ==========================
// DATA RANKING (TOP 5)
// ==========================
$rankingQuery = $conn->query("
    SELECT 
        m.nama,
        SUM(p.nilai * k.bobot) AS nilai_akhir
    FROM penilaian p
    JOIN mahasiswa m ON p.mahasiswa_id = m.id
    JOIN kriteria k ON p.kriteria_id = k.id
    GROUP BY m.id
    ORDER BY nilai_akhir DESC
    LIMIT 5
");

$labels = [];
$values = [];

while ($row = $rankingQuery->fetch_assoc()) {
    $labels[] = $row['nama'];
    $values[] = round($row['nilai_akhir'], 4);
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        /* TITLE */
        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: #333;
        }

        .page-subtitle {
            margin-top: -8px;
            color: #666;
            margin-bottom: 25px;
        }

        /* STAT CARD */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.07);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }

        .stat-icon.pink {
            background: #ff2f71;
        }

        .stat-icon.blue {
            background: #2aa4f4;
        }

        .stat-icon.purple {
            background: #8c52ff;
        }

        .stat-icon.orange {
            background: #ff8e2a;
        }

        .stat-info h3 {
            font-size: 17px;
            margin-bottom: 4px;
        }

        .stat-info p {
            font-size: 22px;
            font-weight: bold;
        }

        /* GRAFIK SECTION */
        .graph-section {
            background: #fff;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.07);
        }

        .graph-section h3 {
            margin-bottom: 20px;
            font-size: 20px;
        }
    </style>
</head>

<body>

    <?php include 'partials/sidebar.php'; ?>
    <?php include 'partials/header.php'; ?>

    <!-- DASHBOARD CONTENT -->
    <div class="content">
        <h2 class="page-title">Dashboard Sistem Pendukung Keputusan Beasiswa</h2>
        <p class="page-subtitle">Overview statistik dan hasil perangkingan menggunakan metode SAW.</p>

        <!-- CARD STATISTIK -->
        <div class="stats-container">

            <div class="stat-card">
                <div class="stat-icon pink">
                    <i class='bx bxs-user'></i>
                </div>
                <div class="stat-info">
                    <h3>Mahasiswa</h3>
                    <p><?= $totalMahasiswa ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class='bx bx-slider-alt'></i>
                </div>
                <div class="stat-info">
                    <h3>Kriteria</h3>
                    <p><?= $totalKriteria ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class='bx bx-list-check'></i>
                </div>
                <div class="stat-info">
                    <h3>Sub Kriteria</h3>
                    <p><?= $totalSubkriteria ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class='bx bxs-data'></i>
                </div>
                <div class="stat-info">
                    <h3>Metode</h3>
                    <p>SAW</p>
                </div>
            </div>

        </div>

        <!-- GRAFIK PERANKINGAN -->
        <div class="graph-section">
            <h3>Grafik Perangkingan Mahasiswa</h3>
            <canvas id="rankingChart"></canvas>
        </div>

    </div>
    <!-- CHART.JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('rankingChart').getContext('2d');

        const rankingChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Nilai Akhir SAW',
                    data: <?= json_encode($values) ?>,
                    borderWidth: 2,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.5)',
                        'rgba(54, 162, 235, 0.5)',
                        'rgba(153, 102, 255, 0.5)',
                        'rgba(255, 159, 64, 0.5)',
                        'rgba(46, 204, 113, 0.5)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(46, 204, 113, 1)'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1
                    }
                }
            }
        });
    </script>

</body>

</html>