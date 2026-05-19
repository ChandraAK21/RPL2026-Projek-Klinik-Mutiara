<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['pasien_login'])) {
    header("location:login_pasien.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_jadwal = mysqli_real_escape_string($conn, $_GET['id']);
    $id_pasien = $_SESSION['id_pasien'];

    // Update status ke 'Dibatalkan' hanya jika jadwal milik pasien tersebut dan status masih 'Menunggu'
    $sql = "UPDATE jadwal SET status = 'Dibatalkan' WHERE id = '$id_jadwal' AND id_pasien = '$id_pasien' AND status = 'Menunggu'";

    if ($conn->query($sql)) {
        echo "<script>alert('Booking berhasil dibatalkan.'); window.location='dashboard_pasien.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
