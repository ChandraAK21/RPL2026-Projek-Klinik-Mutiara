<?php
session_start();
if (!isset($_SESSION['pasien_login'])) {
    header("location:login_pasien.php");
    exit;
}
include '../koneksi.php';

if (isset($_POST['booking'])) {
    $id_pasien = $_SESSION['id_pasien'];
    $nama_pasien = $_SESSION['nama_pasien'];
    $tgl = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $waktu_fix = $tgl . ' ' . $jam;
    $jenis = $_POST['jenis'];
    $terapis = $_POST['terapis'];

    $cek = $conn->query("SELECT id FROM jadwal WHERE waktu = '$waktu_fix' AND terapis = '$terapis' AND status != 'Dibatalkan'");

    if ($cek->num_rows > 0) {
        echo "<script>alert('Maaf, slot waktu tersebut sudah terisi!');</script>";
    } else {
        $query_antrean = $conn->query("SELECT COUNT(*) as total FROM jadwal WHERE DATE(waktu) = '$tgl' AND status != 'Dibatalkan'");
        $data_antrean = $query_antrean->fetch_assoc();
        $no_antrean = $data_antrean['total'] + 1;

        $sql = "INSERT INTO jadwal (id_pasien, nama_pasien, waktu, jenis_terapi, terapis, status, no_antrian) 
                VALUES ('$id_pasien', '$nama_pasien', '$waktu_fix', '$jenis', '$terapis', 'Menunggu', '$no_antrean')";

        if ($conn->query($sql)) {
            echo "<script>alert('Berhasil! Antrean Anda: $no_antrean'); window.location='dashboard_pasien.php';</script>";
        }
    }
}
?>
<?php include 'alerts.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Booking - Klinik Mutiara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0d9488;
            --bg: #f1f5f9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            overflow-x: hidden;
            /* Cegah geser kanan kiri */
            background-color: var(--bg);
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            /* Tengah secara vertikal di desktop */
            padding: 20px 15px;
        }

        /* Card Container */
        .booking-card {
            background: white;
            width: 100%;
            max-width: 400px;
            /* Lebar maksimal di desktop */
            padding: 24px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            margin: auto;
        }

        .header-area {
            text-align: center;
            margin-bottom: 25px;
        }

        .header-area i {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .header-area h2 {
            font-size: 1.25rem;
            color: #1e293b;
            font-weight: 700;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 6px;
            padding-left: 2px;
        }

        input,
        select {
            width: 100%;
            height: 50px;
            /* Standar jempol di HP */
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 0 15px;
            font-size: 15px;
            font-family: inherit;
            color: #1e293b;
            outline: none;
            transition: all 0.2s;
            appearance: none;
            /* Hilangkan default arrow di iOS */
        }

        /* Custom Arrow untuk Select agar rapi di HP */
        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 18px;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
        }

        .btn-submit {
            width: 100%;
            height: 54px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
            transition: transform 0.2s, background 0.2s;
        }

        .btn-submit:active {
            transform: scale(0.97);
            background: #0f766e;
        }

        .btn-back {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            text-decoration: none;
            color: #94a3b8;
            font-size: 14px;
            font-weight: 500;
        }

        /* Perbaikan di HP Kecil */
        @media (max-width: 375px) {
            .booking-card {
                padding: 18px;
            }

            .header-area h2 {
                font-size: 1.1rem;
            }
        }
    </style>
</head>

<body>

    <div class="booking-card">
        <div class="header-area">
            <i class="fa-solid fa-calendar-check"></i>
            <h2>Booking Jadwal</h2>
        </div>

        <form method="POST">
            <div class="form-group">
                <label><i class="fa-regular fa-calendar"></i> Tanggal Periksa</label>
                <input type="date" name="tanggal" required min="<?= date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label><i class="fa-regular fa-clock"></i> Jam Layanan</label>
                <select name="jam" required>
                    <option value="" disabled selected>Pilih Jam</option>
                    <option value="09:00:00">09:00 - Pagi</option>
                    <option value="11:00:00">11:00 - Siang</option>
                    <option value="14:00:00">14:00 - Sore</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-stethoscope"></i> Jenis Terapi</label>
                <select name="jenis" required>
                    <option>Konsultasi Umum</option>
                    <option>Fisioterapi</option>
                    <option>Terapi Wicara</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-user-doctor"></i> Pilih Terapis</label>
                <select name="terapis" required>
                    <option>Chandra Aurian</option>
                    <option>Fadhil Firmansyah</option>
                    <option>Gilang Jafar</option>
                </select>
            </div>

            <button type="submit" name="booking" class="btn-submit">
                Konfirmasi Sekarang
            </button>
        </form>

        <a href="dashboard_pasien.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

</body>

</html>