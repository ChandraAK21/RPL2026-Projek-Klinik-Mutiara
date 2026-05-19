<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}
include 'koneksi.php';

$nama_admin = $_SESSION['nama_lengkap'] ?? 'Admin Medis';
$total_pasien = $conn->query("SELECT COUNT(*) as total FROM pasien")->fetch_assoc()['total'];
$pasien_hari_ini = $conn->query("SELECT COUNT(*) as total FROM jadwal WHERE DATE(waktu) = CURDATE()")->fetch_assoc()['total'];
$antrian = $conn->query("SELECT COUNT(*) as total FROM jadwal WHERE status = 'Menunggu' AND DATE(waktu) = CURDATE()")->fetch_assoc()['total'];
$sesi_minggu = $conn->query("SELECT COUNT(*) as total FROM jadwal WHERE YEARWEEK(waktu, 1) = YEARWEEK(CURDATE(), 1)")->fetch_assoc()['total'];
$jadwal_hari_ini = $conn->query("SELECT * FROM jadwal WHERE DATE(waktu) = CURDATE() ORDER BY waktu ASC");
?>
<?php include 'alerts.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Klinik Mutiara</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard-style.css">
</head>

<body>
    <?php include 'sidebar.php'; ?>
    <main class="main-content">
        <div class="header">
            <h2>Dashboard Utama</h2>
            <div class="user-info">Halo, <strong><?= $nama_admin; ?></strong></div>
        </div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Pasien</div>
                <div class="stat-number"><?= $total_pasien; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pasien Hari Ini</div>
                <div class="stat-number"><?= $pasien_hari_ini; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Antrian</div>
                <div class="stat-number"><?= $antrian; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Sesi Minggu Ini</div>
                <div class="stat-number"><?= $sesi_minggu; ?></div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3>Jadwal Terapi Hari Ini</h3>
            </div>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>RM</th>
                        <th>Nama</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $jadwal_hari_ini->fetch_assoc()): ?>
                        <tr>
                            <td>RM-<?= $row['id_pasien']; ?></td>
                            <td><?= $row['nama_pasien']; ?></td>
                            <td><?= date('H:i', strtotime($row['waktu'])); ?></td>
                            <td><span class="badge"><?= $row['status']; ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>