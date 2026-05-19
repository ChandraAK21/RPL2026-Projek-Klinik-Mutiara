<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}
include 'koneksi.php';

// Fitur Pencarian Aman
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : "";
$sql = "SELECT rm.*, p.nama AS nama_pasien, p.no_rm 
        FROM rekam_medis rm 
        JOIN pasien p ON rm.id_pasien = p.id 
        WHERE p.nama LIKE '%$search%' OR p.no_rm LIKE '%$search%'
        ORDER BY rm.tanggal_periksa DESC";

$result = $conn->query($sql);
?>
<?php include 'alerts.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Rekam Medis - Klinik Mutiara</title>

    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/riwayat-rme-style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="header">
            <h2>Riwayat Rekam Medis</h2>
        </div>

        <div class="card">
            <div class="toolbar">
                <form method="GET" class="search-container">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" value="<?= htmlspecialchars($search); ?>" placeholder="Cari nama pasien atau No. RM...">
                </form>

                <a href="rme.php" class="btn-new">
                    <i class="fa-solid fa-plus-circle"></i> Input Rekam Medis
                </a>
            </div>

            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="180">Tanggal</th>
                        <th width="100">No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Diagnosis</th>
                        <th width="100" style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="row-date"><?= date('d M Y, H:i', strtotime($row['tanggal_periksa'])); ?></td>
                                <td class="row-rm"><?= $row['no_rm']; ?></td>
                                <td class="row-nama"><?= $row['nama_pasien']; ?></td>
                                <td style="color: #64748b;">
                                    <?= (strlen($row['diagnosis']) > 45) ? substr($row['diagnosis'], 0, 45) . '...' : $row['diagnosis']; ?>
                                </td>
                                <td style="text-align:center;">
                                    <button class="btn-detail"
                                        onclick="lihatDetail(this)"
                                        data-tgl="<?= date('d F Y, H:i', strtotime($row['tanggal_periksa'])); ?>"
                                        data-rm="<?= $row['no_rm']; ?>"
                                        data-nama="<?= $row['nama_pasien']; ?>"
                                        data-tensi="<?= $row['tensi']; ?>"
                                        data-suhu="<?= $row['suhu']; ?>"
                                        data-keluhan="<?= htmlspecialchars($row['keluhan']); ?>"
                                        data-diagnosis="<?= htmlspecialchars($row['diagnosis']); ?>"
                                        data-tindakan="<?= htmlspecialchars($row['tindakan']); ?>">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile;
                    else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 50px; color: #94a3b8;">Belum ada riwayat rekam medis.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div id="modalDetail" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 style="color: #0f172a;"><i class="fa-solid fa-file-medical" style="color: var(--primary);"></i> Laporan Pemeriksaan</h3>
                <span class="btn-detail" onclick="tutupModalDetail()" style="padding: 5px 10px; cursor: pointer;">&times; Close</span>
            </div>
            <div class="modal-body">
                <div class="detail-section-title"><i class="fa-solid fa-user"></i> Data Pasien</div>
                <div class="detail-row"><span class="detail-label">No. Rekam Medis</span><span class="detail-value" id="detRM"></span></div>
                <div class="detail-row"><span class="detail-label">Nama Lengkap</span><span class="detail-value" id="detNama"></span></div>
                <div class="detail-row"><span class="detail-label">Waktu Periksa</span><span class="detail-value" id="detTgl"></span></div>

                <div class="detail-section-title" style="margin-top: 25px;"><i class="fa-solid fa-vials"></i> Vital Signs</div>
                <div class="detail-row"><span class="detail-label">Tekanan Darah</span><span class="detail-value" id="detTensi"></span> mmHg</div>
                <div class="detail-row"><span class="detail-label">Suhu Tubuh</span><span class="detail-value" id="detSuhu"></span> °C</div>

                <div class="detail-section-title" style="margin-top: 25px;"><i class="fa-solid fa-notes-medical"></i> Analisa Medis</div>
                <div class="detail-label">Keluhan Utama:</div>
                <p id="detKeluhan" style="font-size: 14px; color: #475569; margin-bottom: 15px;"></p>

                <div class="detail-label">Diagnosis:</div>
                <div class="diagnosis-box" id="detDiagnosis"></div>

                <div class="detail-label" style="margin-top: 15px;">Tindakan / Terapi:</div>
                <div class="tindakan-box" id="detTindakan"></div>

                <div style="margin-top: 30px; display: flex; gap: 10px; justify-content: flex-end;">
                    <button class="btn-detail" onclick="window.print()" style="background: #e2e8f0; color: #475569; border: none;">
                        <i class="fa-solid fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function lihatDetail(btn) {
            document.getElementById('detTgl').innerText = btn.getAttribute('data-tgl');
            document.getElementById('detRM').innerText = btn.getAttribute('data-rm');
            document.getElementById('detNama').innerText = btn.getAttribute('data-nama');
            document.getElementById('detTensi').innerText = btn.getAttribute('data-tensi');
            document.getElementById('detSuhu').innerText = btn.getAttribute('data-suhu');
            document.getElementById('detKeluhan').innerText = btn.getAttribute('data-keluhan');
            document.getElementById('detDiagnosis').innerText = btn.getAttribute('data-diagnosis');
            document.getElementById('detTindakan').innerText = btn.getAttribute('data-tindakan');
            document.getElementById('modalDetail').style.display = 'flex';
        }

        function tutupModalDetail() {
            document.getElementById('modalDetail').style.display = 'none';
        }
        window.onclick = function(e) {
            if (e.target == document.getElementById('modalDetail')) tutupModalDetail();
        }
    </script>
</body>

</html>