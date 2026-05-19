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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #0d9488;
            --danger: #ef4444;
            --bg: #f1f5f9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg);
            color: #1e293b;
            padding: 15px;
            line-height: 1.5;
        }

        .container {
            max-width: 500px;
            /* Ukuran ideal untuk tampilan mobile-first */
            margin: 0 auto;
        }

        /* Header Area */
        .header-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 10px 5px;
        }

        .btn-back {
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }

        /* Card Booking */
        .card-booking {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            /* Default HP: Elemen bertumpuk ke bawah */
            gap: 15px;
            border: 1px solid #e2e8f0;
        }

        /* Bagian Atas Card (Antrean & Info) */
        .card-top {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .antrean-circle {
            background: linear-gradient(135deg, var(--primary), #14b8a6);
            color: white;
            min-width: 65px;
            height: 65px;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .antrean-circle small {
            font-size: 9px;
            font-weight: 700;
            opacity: 0.8;
        }

        .antrean-circle b {
            font-size: 22px;
        }

        .info-detail h4 {
            font-size: 15px;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .info-detail p {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 2px;
        }

        .badge-status {
            display: inline-block;
            background: #f0fdf4;
            color: #166534;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 5px;
        }

        /* Tombol Batal */
        .btn-batal {
            width: 100%;
            /* Lebar penuh di HP agar mudah ditekan jempol */
            background: #fef2f2;
            color: var(--danger);
            border: 1px solid #fee2e2;
            padding: 12px;
            border-radius: 12px;
            text-decoration: none;
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-batal:active {
            background: #fee2e2;
            transform: scale(0.98);
        }

        /* Empty State */
        .empty-box {
            background: white;
            padding: 40px 20px;
            border-radius: 20px;
            text-align: center;
            border: 2px dashed #cbd5e1;
        }

        .empty-box i {
            font-size: 40px;
            color: #cbd5e1;
            margin-bottom: 10px;
        }

        .empty-box p {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 20px;
        }

        /* Tablet/Desktop Adjustments */
        @media (min-width: 480px) {
            .card-booking {
                flex-direction: row;
                /* Berubah jadi menyamping di layar yang agak lebar */
                justify-content: space-between;
                align-items: center;
            }

            .btn-batal {
                width: auto;
                padding: 10px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header-area">
            <a href="dashboard_pasien.php" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <h2 style="font-size: 18px; font-weight: 700;">Jadwal Saya</h2>
        </div>

        <?php if ($list_jadwal->num_rows > 0): while ($row = $list_jadwal->fetch_assoc()): ?>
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

                    <a href="proses_batal.php?id=<?= $row['id']; ?>"
                        class="btn-batal"
                        onclick="return confirm('Apakah Anda yakin ingin membatalkan jadwal ini?')">
                        <i class="fa-solid fa-circle-xmark"></i> Batalkan
                    </a>
                </div>
            <?php endwhile;
        else: ?>
            <div class="empty-box">
                <i class="fa-regular fa-calendar-times"></i>
                <p>Tidak ada jadwal booking aktif saat ini.</p>
                <a href="booking.php" style="color: var(--primary); font-weight: 600; text-decoration: none; font-size: 14px;">
                    Buat Jadwal Baru &rarr;
                </a>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>