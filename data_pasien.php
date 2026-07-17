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
    <link rel="stylesheet" href="css/data-pasien-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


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
                    <!-- PERBAIKAN BUG-003: Melindungi cetakan variabel dengan htmlspecialchars -->
                    <input type="text" name="q" placeholder="Cari nama atau No. RM..."
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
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
                    <?php if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()): ?>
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
                                    <a href="hapus_pasien.php?id=<?= $row['id']; ?>" class="btn-delete" title="Hapus Pasien">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 40px; color: #94a3b8;">Data tidak ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>