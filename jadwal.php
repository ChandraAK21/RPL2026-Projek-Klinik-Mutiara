<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}
include 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

$waktu_sekarang = date('Y-m-d H:i:s');

// Otomatis update status ke database jika waktu sudah tiba
$conn->query("UPDATE jadwal SET status = 'Sedang Berjalan' WHERE status = 'Menunggu' AND waktu <= '$waktu_sekarang'");

// 1. Ambil data pasien untuk dropdown modal
$pasien_query = $conn->query("SELECT id, nama, no_rm FROM pasien ORDER BY nama ASC");

// 2. Query Jadwal dengan JOIN
$sql = "SELECT j.*, p.no_rm, p.nama as nama_pasien_db 
        FROM jadwal j 
        LEFT JOIN pasien p ON j.id_pasien = p.id 
        ORDER BY 
            CASE 
                WHEN j.status = 'Sedang Berjalan' THEN 1
                WHEN j.status = 'Menunggu' THEN 2
                WHEN j.status = 'Selesai' THEN 3
                ELSE 4 
            END, 
            j.waktu ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Terapi - Klinik Mutiara</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/jadwal-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Perapihan badge status */
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .bg-menunggu {
            background: #f1f5f9;
            color: #64748b;
        }

        .bg-berjalan {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .bg-selesai {
            background: #f0fdf4;
            color: #16a34a;
        }

        /* Gaya tombol Set Selesai */
        .btn-finish {
            background-color: #10b981;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }

        .btn-finish:hover {
            background-color: #059669;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Perapihan Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 16px;
            width: 450px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <div>
                <h2 style="font-weight: 800; color: #0f172a; margin: 0;">Jadwal Terapi</h2>
                <p style="color: #64748b; font-size: 14px; margin: 5px 0 0 0;">Total Jadwal: <?= $result->num_rows; ?></p>
            </div>
            <button class="btn-add" onclick="toggleModal()" style="background: #0d9488; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 600;">
                <i class="fa-solid fa-plus"></i> Tambah Jadwal
            </button>
        </div>

        <div class="card" style="background: white; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
            <table class="custom-table" style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th style="padding: 15px; text-align: left; color: #64748b; font-size: 12px; text-transform: uppercase;">Pasien</th>
                        <th style="padding: 15px; text-align: left; color: #64748b; font-size: 12px; text-transform: uppercase;">Waktu</th>
                        <th style="padding: 15px; text-align: left; color: #64748b; font-size: 12px; text-transform: uppercase;">Terapi & Terapis</th>
                        <th style="padding: 15px; text-align: left; color: #64748b; font-size: 12px; text-transform: uppercase;">Status</th>
                        <th style="padding: 15px; text-align: center; color: #64748b; font-size: 12px; text-transform: uppercase;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr style="border-top: 1px solid #f1f5f9;">
                                <td style="padding: 15px;">
                                    <div style="font-weight:700; color: #334155;"><?= htmlspecialchars($row['nama_pasien_db'] ?? $row['nama_pasien']); ?></div>
                                    <div style="color:#0d9488; font-size:12px; font-weight: 600;"><?= htmlspecialchars($row['no_rm'] ?? 'Umum'); ?></div>
                                </td>
                                <td style="padding: 15px;">
                                    <div style="font-weight:600; color: #334155;"><?= date('H:i', strtotime($row['waktu'])); ?></div>
                                    <div style="font-size:11px; color:#94a3b8"><?= date('d M Y', strtotime($row['waktu'])); ?></div>
                                </td>
                                <td style="padding: 15px;">
                                    <div style="color: #475569; font-size: 14px;"><?= htmlspecialchars($row['jenis_terapi']); ?></div>
                                    <div style="font-size:12px; color:#64748b"><i class="fa-solid fa-user-doctor" style="font-size: 10px;"></i> <?= htmlspecialchars($row['terapis']); ?></div>
                                </td>
                                <td style="padding: 15px;">
                                    <?php
                                    if ($row['status'] == 'Menunggu') echo '<span class="badge bg-menunggu">Menunggu</span>';
                                    elseif ($row['status'] == 'Sedang Berjalan') echo '<span class="badge bg-berjalan"><i class="fa-solid fa-spinner fa-spin"></i> Sedang Terapi</span>';
                                    elseif ($row['status'] == 'Selesai') echo '<span class="badge bg-selesai"><i class="fa-solid fa-check"></i> Selesai</span>';
                                    ?>
                                </td>
                                <td style="padding: 15px; text-align:center">
                                    <?php if ($row['status'] != 'Selesai'): ?>
                                        <button onclick="pencetSelesai('<?= $row['id']; ?>', '<?= htmlspecialchars($row['nama_pasien_db'] ?? $row['nama_pasien']); ?>')"
                                            class="btn-finish">
                                            Set Selesai
                                        </button>
                                    <?php else: ?>
                                        <i class="fa-solid fa-circle-check" style="color:#10b981; font-size: 18px;"></i>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 50px; color: #94a3b8;">Tidak ada jadwal terapi ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div id="modalJadwal" class="modal">
        <div class="modal-content">
            <h3 style="margin-top:0; color: #0f172a;">Tambah Jadwal</h3>
            <form action="proses_jadwal.php" method="POST">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-size:13px; color:#64748b;">Pilih Pasien</label>
                    <select name="id_pasien" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:8px;">
                        <option value="">-- Cari Pasien --</option>
                        <?php
                        $pasien_query->data_seek(0);
                        while ($p = $pasien_query->fetch_assoc()):
                        ?>
                            <option value="<?= $p['id']; ?>"><?= $p['no_rm']; ?> - <?= htmlspecialchars($p['nama']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-size:13px; color:#64748b;">Waktu</label>
                    <input type="datetime-local" name="waktu" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-size:13px; color:#64748b;">Jenis Terapi</label>
                    <input type="text" name="jenis" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:8px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:5px; font-size:13px; color:#64748b;">Terapis</label>
                    <select name="terapis" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:8px;">
                        <option value="Chandra Aurian">Chandra Aurian</option>
                        <option value="Fadhil Firmansyah Razak">Fadhil Firmansyah Razak</option>
                    </select>
                </div>
                <div style="display:flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="toggleModal()" style="padding:10px 20px; border:none; background:#f1f5f9; color:#64748b; border-radius:8px; cursor:pointer;">Batal</button>
                    <button type="submit" style="padding:10px 20px; border:none; background:#0d9488; color:white; border-radius:8px; cursor:pointer;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal() {
            const m = document.getElementById('modalJadwal');
            m.style.display = (m.style.display === 'flex') ? 'none' : 'flex';
        }

        // FUNGSI POPUP YANG BAGUS
        function pencetSelesai(id, nama) {
            Swal.fire({
                title: 'Selesaikan Sesi?',
                html: "Apakah pasien <b>" + nama + "</b> telah selesai melakukan terapi?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Selesai!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                padding: '2em',
                borderRadius: '16px'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "update_status_jadwal.php?id=" + id + "&st=Selesai";
                }
            })
        }
    </script>
    <?php include 'alerts.php'; ?>
</body>

</html>