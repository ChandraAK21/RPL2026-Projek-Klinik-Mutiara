<?php
session_start();
// 1. Proteksi Keamanan Akses Admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}
include 'koneksi.php';

// 2. Validasi Ketersediaan Parameter ID di URL
if (isset($_GET['id'])) {
    // Amankan parameter dari celah SQL Injection
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Eksekusi pembaruan status ke database
    $sql = "UPDATE jadwal SET status = 'Selesai' WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        // 3. Dialihkan kembali dengan format parameter teks yang didukung penuh oleh alerts.php
        header("Location: jadwal.php?msg=Sesi terapi telah berhasil diselesaikan!&type=success");
        exit;
    } else {
        header("Location: jadwal.php?msg=Gagal memperbarui status: " . $conn->error . "&type=error");
        exit;
    }
} else {
    // Jika diakses ilegal tanpa ID, lempar balik ke jadwal
    header("location:jadwal.php");
    exit;
}
?>