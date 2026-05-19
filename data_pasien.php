<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}
include 'koneksi.php';

$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : "";
$sql = "SELECT * FROM pasien WHERE nama LIKE '%$search%' OR no_rm LIKE '%$search%' ORDER BY no_rm ASC";
$result = $conn->query($sql);
?>
<?php include 'alerts.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - Klinik Mutiara</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary: #0d9488;
            --primary-dark: #0f766e;
            --danger: #ef4444;
            --sidebar-width: 260px;
        }

        /* Layout Utama agar tidak tertutup Sidebar */
        .main-content {
            margin-left: var(--sidebar-width) !important;
            padding: 40px 50px !important;
        }

        .header h2 {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 25px;
        }

        /* Container Kartu */
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
        }

        /* Navigasi Atas (Search & Tombol) */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .search-box {
            position: relative;
            flex: 1;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .search-box input {
            width: 100%;
            max-width: 400px;
            padding: 12px 15px 12px 45px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            outline: none;
            transition: 0.3s;
        }

        .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
        }

        /* Tombol Tambah Pasien (Menuju rme.php) */
        .btn-tambah {
            background: var(--primary);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
        }

        .btn-tambah:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(13, 148, 136, 0.3);
            color: white;
        }

        /* Desain Tabel */
        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }

        .custom-table th {
            text-align: left;
            padding: 15px;
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #f1f5f9;
        }

        .custom-table td {
            padding: 18px 15px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
        }

        .no-rm {
            color: var(--primary);
            font-weight: 700;
        }

        /* Badge L/P */
        .badge-lp {
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 11px;
        }

        .lp-l {
            background: #e0f2fe;
            color: #0369a1;
        }

        .lp-p {
            background: #fce7f3;
            color: #be185d;
        }

        /* Tombol Hapus Modern */
        .btn-delete {
            background: #fee2e2;
            color: var(--danger);
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
            transform: scale(1.1);
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="header">
            <h2>Manajemen Pasien</h2>
        </div>

        <div class="card">
            <div class="toolbar">
                <form method="GET" class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" placeholder="Cari nama atau No. RM..." value="<?= htmlspecialchars($search); ?>">
                </form>

                <a href="rme.php" class="btn-tambah">
                    <i class="fa-solid fa-plus-circle" style="font-size: 18px;"></i>
                    <span>Tambah Pasien Baru</span>
                </a>
            </div>

            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="120">No. RM</th>
                        <th>Nama Lengkap</th>
                        <th width="80" style="text-align:center">L/P</th>
                        <th>Alamat</th>
                        <th width="80" style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="no-rm"><?= $row['no_rm']; ?></td>
                                <td style="font-weight: 600; color: #334155;"><?= htmlspecialchars($row['nama']); ?></td>
                                <td style="text-align:center">
                                    <span class="badge-lp <?= strtolower($row['jenis_kelamin']) == 'l' ? 'lp-l' : 'lp-p'; ?>">
                                        <?= strtoupper($row['jenis_kelamin']); ?>
                                    </span>
                                </td>
                                <td style="color: #64748b;"><?= htmlspecialchars($row['alamat']); ?></td>
                                <td style="text-align:center">
                                    <a href="hapus_pasien.php?id=<?= $row['no_rm']; ?>"
                                        class="btn-delete"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data pasien ini?')"
                                        title="Hapus Pasien">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile;
                    else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 40px; color: #94a3b8;">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="footer" style="margin-top: 30px; text-align: center; color: #94a3b8; font-size: 12px;">
            &copy; 2026 Klinik Mutiara. Developed by Kelompok Nur Ichsan.
        </div>
    </main>
</body>

</html>