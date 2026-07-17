<?php
session_start();
if (!isset($_SESSION['pasien_login'])) {
    header("location:login_pasien.php");
    exit;
}
include '../koneksi.php';

$id_pasien = $_SESSION['id_pasien'];
$today = date('Y-m-d');

// Ambil jadwal yang akan datang
$list_jadwal = $conn->query("SELECT * FROM jadwal WHERE id_pasien='$id_pasien' AND status != 'Dibatalkan' AND DATE(waktu) >= '$today' ORDER BY waktu ASC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Jadwal Saya - Klinik Mutiara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../css/kelola-booking-style.css">
</head>

<body>

    <div class="container">
        <div class="header-area">
            <a href="dashboard_pasien.php" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <h2 style="font-size: 18px; font-weight: 700;">Jadwal Saya</h2>
        </div>

        <?php if ($list_jadwal->num_rows > 0):
            while ($row = $list_jadwal->fetch_assoc()): ?>
                <div class="card-booking">
                    <div class="card-top">
                        <div class="antrean-circle">
                            <small>NO.</small>
                            <b><?= $row['no_antrian']; ?></b>
                        </div>
                        <div class="info-detail">
                            <h4><?= $row['jenis_terapi']; ?></h4>
                            <p><i class="fa-regular fa-calendar-check"></i> <?= date('d M Y', strtotime($row['waktu'])); ?></p>
                            <p><i class="fa-regular fa-clock"></i> <?= date('H:i', strtotime($row['waktu'])); ?> WIB</p>
                            <span class="badge-status"><?= $row['status']; ?></span>
                        </div>
                    </div>

                    <a href="proses_batal.php?id=<?= $row['id']; ?>" class="btn-batal"
                        onclick="return confirm('Apakah Anda yakin ingin membatalkan jadwal ini?')">
                        <i class="fa-solid fa-circle-xmark"></i> Batalkan
                    </a>
                </div>
            <?php endwhile;
        else: ?>
            <div class="empty-box">
                <i class="fa-regular fa-calendar-times"></i>
                <p>Tidak ada jadwal booking aktif saat ini.</p>
                <a href="booking.php"
                    style="color: var(--primary); font-weight: 600; text-decoration: none; font-size: 14px;">
                    Buat Jadwal Baru &rarr;
                </a>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>