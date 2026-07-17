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

    // PERBAIKAN BUG-009: Mengaktifkan Transaction demi mencegah Race Condition / Double Booking
    $conn->begin_transaction();

    try {
        // Lakukan penguncian baris (FOR UPDATE) agar slot tidak bisa dibaca oleh proses paralel lain saat pengecekan berlangsung
        $stmt_cek = $conn->prepare("SELECT id FROM jadwal WHERE waktu = ? AND terapis = ? AND status != 'Dibatalkan' FOR UPDATE");
        $stmt_cek->bind_param("ss", $waktu_fix, $terapis);
        $stmt_cek->execute();
        $cek = $stmt_cek->get_result();

        if ($cek->num_rows > 0) {
            $conn->rollback(); // Batalkan transaksi
            header("Location: booking.php?msg=" . urlencode("Maaf, slot waktu untuk terapis tersebut sudah terisi!") . "&type=error");
            exit;
        } else {
            $query_antrean = $conn->query("SELECT MAX(no_antrian) as max_antrean FROM jadwal WHERE DATE(waktu) = '$tgl'");
            $data_antrean = $query_antrean->fetch_assoc();
            $no_antrean = ($data_antrean['max_antrean'] != NULL) ? $data_antrean['max_antrean'] + 1 : 1;

            $stmt_ins = $conn->prepare("INSERT INTO jadwal (id_pasien, nama_pasien, waktu, jenis_terapi, terapis, status, no_antrian) VALUES (?, ?, ?, ?, ?, 'Menunggu', ?)");
            $stmt_ins->bind_param("issssi", $id_pasien, $nama_pasien, $waktu_fix, $jenis, $terapis, $no_antrean);

            if ($stmt_ins->execute()) {
                $conn->commit(); // Kunci data berhasil disimpan
                header("Location: dashboard_pasien.php?msg=" . urlencode("Booking Berhasil! Nomor Antrean Anda: #$no_antrean") . "&type=success");
                exit;
            } else {
                throw new Exception($conn->error);
            }
        }
    } catch (Exception $e) {
        $conn->rollback(); // Batalkan jika ada kegagalan query
        header("Location: booking.php?msg=" . urlencode("Gagal melakukan booking: " . $e->getMessage()) . "&type=error");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Booking - Klinik Mutiara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/booking-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

            <button type="submit" name="booking" class="btn-submit">Konfirmasi Sekarang</button>
        </form>

        <a href="dashboard_pasien.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>

    <script>
        // PERBAIKAN BUG-007: SweetAlert2 Terpasang rapi membaca parameter URL di sini
        const urlParams = new URLSearchParams(window.location.search);
        const msg = urlParams.get('msg');
        const type = urlParams.get('type');
        if (msg) {
            Swal.fire({ text: msg, icon: type === 'error' ? 'error' : 'success', confirmButtonColor: '#0d9488' });
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>

</html>