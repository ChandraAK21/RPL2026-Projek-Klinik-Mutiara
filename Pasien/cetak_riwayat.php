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
    <title>Riwayat Medis - <?= $pasien['nama']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* --- CSS UNTUK TAMPILAN LAYAR (HP & DESKTOP) --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f5f9;
            padding: 15px;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Tombol Navigasi */
        .nav-print {
            max-width: 800px;
            margin: 0 auto 15px;
            display: flex;
            gap: 10px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-print {
            background: #0d9488;
            color: white;
        }

        .btn-back {
            background: #64748b;
            color: white;
        }

        /* Kertas Dokumen */
        .paper {
            background: white;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Kop Surat */
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 1.4rem;
            text-transform: uppercase;
        }

        .header p {
            font-size: 11px;
            color: #475569;
        }

        /* Info Pasien (Grid Responsive) */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr;
            /* Default HP: 1 kolom */
            gap: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .info-box {
            display: flex;
            border-bottom: 1px solid #f1f5f9;
            padding: 4px 0;
        }

        .label {
            font-weight: 600;
            width: 110px;
            flex-shrink: 0;
        }

        /* TABEL: Area ini yang sering bikin berantakan di HP */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            /* Tabel bisa digeser kiri-kanan jika kepanjangan */
            -webkit-overflow-scrolling: touch;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
            /* Menjaga teks tabel tetap terbaca */
        }

        th {
            background: #f8fafc;
            font-size: 11px;
            text-transform: uppercase;
            color: #64748b;
        }

        th,
        td {
            border: 1px solid #e2e8f0;
            padding: 12px 10px;
            font-size: 12px;
            text-align: left;
        }

        .footer-sign {
            margin-top: 30px;
            text-align: right;
        }

        /* --- CSS KHUSUS CETAK (PRINT) --- */
        @media print {
            .nav-print {
                display: none;
            }

            /* Sembunyikan tombol saat di-print */
            body {
                background: white;
                padding: 0;
            }

            .paper {
                box-shadow: none;
                padding: 0;
                width: 100%;
                max-width: 100%;
            }

            .table-responsive {
                overflow: visible;
                border: none;
            }

            table {
                min-width: 100%;
                border: 1px solid #000;
            }

            th,
            td {
                border: 1px solid #000;
                color: #000;
            }

            /* Ubah font ke Times New Roman agar resmi di kertas */
            body {
                font-family: 'Times New Roman', serif;
            }
        }

        /* Penyesuaian layar sedang (Tablet/PC) */
        @media (min-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr 1fr;
            }

            .header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>

    <div class="nav-print">
        <a href="dashboard_pasien.php" class="btn btn-back">Kembali</a>
        <button onclick="window.print()" class="btn btn-print">Cetak Dokumen</button>
    </div>

    <div class="paper">
        <div class="header">
            <h1>KLINIK MUTIARA</h1>
            <p>Jl. Raya Kesehatan No. 123, Banguntapan, Bantul, Yogyakarta</p>
            <p>Telp: (0274) 123456 | info@klinikmutiara.com</p>
        </div>

        <h3 style="text-align:center; font-size:15px; margin-bottom:15px; text-decoration:underline;">RIWAYAT REKAM MEDIS</h3>

        <div class="info-grid">
            <div class="info-box">
                <span class="label">Nama</span>
                <span>: <?= $pasien['nama']; ?></span>
            </div>
            <div class="info-box">
                <span class="label">No. RM</span>
                <span>: <b><?= $pasien['no_rm']; ?></b></span>
            </div>
            <div class="info-box">
                <span class="label">No. BPJS</span>
                <span>: <?= !empty($pasien['no_bpjs']) ? $pasien['no_bpjs'] : '-'; ?></span>
            </div>
            <div class="info-box">
                <span class="label">Tgl Cetak</span>
                <span>: <?= date('d/m/Y'); ?></span>
            </div>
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
                                    <b><?= $row['diagnosis']; ?></b><br>
                                    <span style="font-size:11px; color:#64748b;">Keluhan: <?= $row['keluhan']; ?></span>
                                </td>
                                <td><?= $row['tindakan']; ?></td>
                            </tr>
                        <?php endwhile;
                    else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding:20px;">Data kosong.</td>
                        </tr>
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

</body>

</html>