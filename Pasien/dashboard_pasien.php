<?php
session_start();
if (!isset($_SESSION['pasien_login'])) {
    header("location:login_pasien.php");
    exit;
}
include '../koneksi.php';

$id_pasien = $_SESSION['id_pasien'];
$pasien = $conn->query("SELECT * FROM pasien WHERE id='$id_pasien'")->fetch_assoc();

$today = date('Y-m-d');
$jadwal_saya = $conn->query("SELECT * FROM jadwal WHERE id_pasien='$id_pasien' AND status != 'Dibatalkan' AND DATE(waktu) >= '$today' ORDER BY waktu ASC LIMIT 1");
$row_jadwal = $jadwal_saya->fetch_assoc();

// PERBAIKAN BUG BARIS 16: Menggunakan INNER JOIN ke tabel pasien agar mengambil kolom 'nama' yang valid
$sedang_dilayani = $conn->query("SELECT p.nama FROM jadwal j INNER JOIN pasien p ON j.id_pasien = p.id WHERE j.status='Sedang Berjalan' AND DATE(j.waktu) = '$today' LIMIT 1")->fetch_assoc();
$pasien_sekarang = $sedang_dilayani ? $sedang_dilayani['nama'] : "- Belum ada -";

$history = $conn->query("SELECT * FROM rekam_medis WHERE id_pasien='$id_pasien' ORDER BY tanggal_periksa DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard - Klinik Mutiara</title>
    <link rel="stylesheet" href="../css/dashboard-pasien-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <nav class="navbar">
        <div class="brand">
            <i class="fa-solid fa-house-medical"></i> <span>Klinik Mutiara</span>
        </div>
        <div class="nav-buttons">
            <a href="kelola_booking.php" class="btn-kelola"><i class="fa-solid fa-calendar"></i> <span>Jadwal</span></a>
            <a href="booking.php" class="btn-booking"><i class="fa-solid fa-plus"></i> <span>Booking</span></a>
            <a href="logout_pasien.php" class="btn-logout"><i class="fa-solid fa-power-off"></i></a>
        </div>
    </nav>

    <div class="container">
        <header style="margin-bottom: 20px;">
            <h2 style="font-size: 1.2rem;">Halo, <?= explode(' ', $pasien['nama'])[0]; ?>!</h2>
            <p style="color: var(--text-gray); font-size: 13px;">Ringkasan aktivitas medis Anda hari ini.</p>
        </header>

        <div class="main-layout">
            <aside style="display: flex; flex-direction: column; gap: 20px;">
                <div class="card card-id-digital">
                    <p style="font-size: 9px; letter-spacing: 1px; opacity: 0.8;">ID PASIEN DIGITAL</p>
                    <h3 style="margin: 5px 0; font-size: 1.1rem;"><?= $pasien['nama']; ?></h3>
                    <div style="background: white; display: inline-block; padding: 8px; border-radius: 12px; margin: 10px 0;">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data=<?= $pasien['no_rm']; ?>" width="90">
                    </div>
                    <p style="font-size: 12px; font-weight: 600;"><?= $pasien['no_rm']; ?></p>
                </div>

                <div class="card" style="text-align: center;">
                    <p style="font-size: 12px; color: var(--text-gray); margin-bottom: 10px;">
                        <span class="pulse"></span> Sedang Dilayani: <br>
                        <b style="color: var(--text-dark)"><?= $pasien_sekarang; ?></b>
                    </p>
                    <hr style="border: none; border-top: 1px dashed #e2e8f0; margin-bottom: 15px;">

                    <?php if ($row_jadwal): ?>
                        <div style="background: #f0fdf4; padding: 15px; border-radius: 12px;">
                            <p style="font-size: 10px; color: #166534; font-weight: 700;">NOMOR ANTREAN ANDA</p>
                            <h1 class="nomor-antrean-besar" style="font-size: 45px; color: var(--primary);">#<?= $row_jadwal['no_antrian']; ?></h1>
                            <p style="font-size: 12px; color: #15803d;"><?= date('H:i', strtotime($row_jadwal['waktu'])); ?> WIB</p>
                        </div>
                    <?php else: ?>
                        <p style="font-size: 12px; color: #94a3b8; padding: 10px;">Tidak ada jadwal hari ini.</p>
                    <?php endif; ?>
                </div>
            </aside>

            <main style="display: flex; flex-direction: column; gap: 20px;">
                <div class="card">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                        <h4 style="font-size: 14px;">Riwayat Periksa</h4>
                        <a href="cetak_riwayat.php" target="_blank" style="font-size:11px; color:var(--primary); font-weight:700; text-decoration:none;">CETAK</a>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Tgl</th>
                                    <th>Diagnosis & Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($history->num_rows > 0): while ($rm = $history->fetch_assoc()): ?>
                                        <tr>
                                            <td style="white-space:nowrap; vertical-align:top; font-weight:600; color:var(--text-gray);">
                                                <?= date('d/m/y', strtotime($rm['tanggal_periksa'])); ?>
                                            </td>
                                            <td>
                                                <div style="font-weight: 600;"><?= $rm['diagnosis']; ?></div>
                                                <div style="font-size: 11px; color: var(--text-gray); line-height:1.4;"><?= $rm['tindakan']; ?></div>
                                            </td>
                                        </tr>
                                    <?php endwhile;
                                else: ?>
                                    <tr>
                                        <td colspan="2" style="text-align:center; padding:20px; color:#94a3b8;">Kosong.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <h4 style="font-size: 14px; margin-bottom: 15px;">Update Profil</h4>
                    <form action="update_profil.php" method="POST">
                        <div class="form-grid">
                            <input type="text" name="no_hp" value="<?= $pasien['no_hp']; ?>" placeholder="No. WA">
                            <input type="number" name="no_bpjs" value="<?= $pasien['no_bpjs']; ?>" placeholder="No. BPJS">
                            <input type="text" name="alamat" value="<?= $pasien['alamat']; ?>" placeholder="Alamat Lengkap">
                        </div>
                        <button type="submit" style="width:100%; background: var(--text-dark); color:white; border:none; padding:12px; border-radius:10px; font-weight:600; margin-top:15px; cursor:pointer;">Update Data</button>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('msg')) {
            Swal.fire({
                text: urlParams.get('msg'),
                icon: urlParams.get('type'),
                confirmButtonColor: '#0d9488'
            });
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>

</html>