<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}
include 'koneksi.php';
?>
<?php include 'alerts.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Rekam Medis - Klinik Mutiara</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/rme-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

</head>

<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="header">
            <h2>Input Rekam Medis</h2>
            <p>Silakan lengkapi hasil pemeriksaan pasien di bawah ini.</p>
        </div>

        <div class="card">
            <form action="proses_rme.php" method="POST">

                <div class="section-header">
                    <i class="fa-solid fa-file-invoice"></i> Identitas & Vital Sign
                </div>

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Nama Pasien / No. RM</label>
                        <div class="input-box">
                            <i class="fa-solid fa-user-tag"></i>
                            <input type="text" name="nama_pasien" placeholder="Masukkan nama pasien atau No. RM..." required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tekanan Darah (mmHg)</label>
                        <div class="input-box">
                            <i class="fa-solid fa-heart-pulse"></i>
                            <input type="text" name="tensi" placeholder="Contoh: 120/80">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Suhu Tubuh (°C)</label>
                        <div class="input-box">
                            <i class="fa-solid fa-temperature-high"></i>
                            <input type="number" step="0.1" name="suhu" placeholder="Contoh: 36.5">
                        </div>
                    </div>
                </div>

                <div class="section-header second">
                    <i class="fa-solid fa-stethoscope"></i> Hasil Pemeriksaan
                </div>

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Keluhan Utama</label>
                        <div class="input-box">
                            <i class="fa-solid fa-comment-medical"></i>
                            <textarea name="keluhan" placeholder="Apa yang dikeluhkan pasien?"></textarea>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label>Diagnosis Medis</label>
                        <div class="input-box">
                            <i class="fa-solid fa-notes-medical"></i>
                            <textarea name="diagnosis" placeholder="Hasil analisa dokter/fisioterapis..."></textarea>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label>Tindakan / Terapi</label>
                        <div class="input-box">
                            <i class="fa-solid fa-hand-holding-medical"></i>
                            <input type="text" name="tindakan" placeholder="Contoh: Terapi IR, Manual Exercise, dll.">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label>Resep Obat / Saran</label>
                        <div class="input-box">
                            <i class="fa-solid fa-pills"></i>
                            <textarea name="resep_obat" placeholder="Instruksi obat atau latihan di rumah..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="data_pasien.php" class="btn btn-cancel">Batal</a>
                    <button type="submit" class="btn btn-save">
                        <i class="fa-solid fa-save"></i> Simpan Rekam Medis
                    </button>
                </div>

            </form>
        </div>

        <div class="footer" style="text-align: center; color: #94a3b8; font-size: 13px;">
            &copy; 2026 Klinik Mutiara. Developed by Kelompok Nur Ichsan.
        </div>
    </main>

</body>

</html>