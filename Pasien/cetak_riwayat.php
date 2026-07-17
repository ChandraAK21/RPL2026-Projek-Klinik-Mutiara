<?php
session_start();
if (!isset($_SESSION['pasien_login'])) {
    header("location:login_pasien.php");
    exit;
}
include '../koneksi.php';

$id_pasien = $_SESSION['id_pasien'];
$pasien = $conn->query("SELECT * FROM pasien WHERE id='$id_pasien'")->fetch_assoc();
$history = $conn->query("SELECT * FROM rekam_medis WHERE id_pasien='$id_pasien' ORDER BY tanggal_periksa DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="../css/cetak-riwayat-style.css">
    <title>Riwayat Medis - <?= htmlspecialchars($pasien['nama']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <div class="nav-print">
        <a href="dashboard_pasien.php" class="btn btn-back">Kembali</a>
        <button onclick="jalankanCetak()" class="btn btn-print">Cetak Dokumen</button>
    </div>

    <!-- PERBAIKAN UX-001: Wadah tombol popup pasca cetak ditutup -->
    <div id="postPrintNav">
        <a href="dashboard_pasien.php">&larr; Kembali ke Dashboard Utama</a>
    </div>

    <div class="paper">
        <div class="header">
            <h1>KLINIK MUTIARA</h1>
            <p>Jl. Raya Kesehatan No. 123, Banguntapan, Bantul, Yogyakarta</p>
            <p>Telp: (0274) 123456 | info@klinikmutiara.com</p>
        </div>

        <h3 style="text-align:center; font-size:15px; margin-bottom:15px; text-decoration:underline;">RIWAYAT REKAM MEDIS</h3>

        <div class="info-grid">
            <div class="info-box"><span class="label">Nama</span><span>: <?= htmlspecialchars($pasien['nama']); ?></span></div>
            <div class="info-box"><span class="label">No. RM</span><span>: <b><?= htmlspecialchars($pasien['no_rm']); ?></b></span></div>
            <div class="info-box"><span class="label">No. BPJS</span><span>: <?= !empty($pasien['no_bpjs']) ? htmlspecialchars($pasien['no_bpjs']) : '-'; ?></span></div>
            <div class="info-box"><span class="label">Tgl Cetak</span><span>: <?= date('d/m/Y'); ?></span></div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px; text-align:center;">No</th>
                        <th style="width: 90px;">Tanggal</th>
                        <th>Diagnosis & Keluhan</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($history->num_rows > 0):
                        while ($row = $history->fetch_assoc()):
                    ?>
                            <tr>
                                <td style="text-align:center;"><?= $no++; ?></td>
                                <td style="white-space:nowrap;"><?= date('d-m-Y', strtotime($row['tanggal_periksa'])); ?></td>
                                <td>
                                    <b><?= htmlspecialchars($row['diagnosis']); ?></b><br>
                                    <span style="font-size:11px; color:#64748b;">Keluhan: <?= htmlspecialchars($row['keluhan']); ?></span>
                                </td>
                                <td><?= htmlspecialchars($row['tindakan']); ?></td>
                            </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="4" style="text-align:center; padding:20px;">Data kosong.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="footer-sign">
            <p style="font-size: 12px;">Yogyakarta, <?= date('d F Y'); ?></p>
            <p style="font-size: 12px; margin-bottom: 50px;">Petugas Medis,</p>
            <p style="font-weight:bold; text-decoration:underline;">Admin Klinik Mutiara</p>
        </div>
    </div>

    <script>
        function jalankanCetak() {
            window.print();
            // PERBAIKAN UX-001: Mendeteksi aksi kembalinya fokus setelah jendela cetak ditutup
            setTimeout(function() {
                document.getElementById("postPrintNav").style.display = "block";
            }, 500);
        }
    </script>
</body>
</html>