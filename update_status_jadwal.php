<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Pastikan kolom status di database adalah ENUM('Pending', 'Selesai')
    $sql = "UPDATE jadwal SET status = 'Selesai' WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        // Berhasil, kembalikan ke halaman jadwal
        header("location:jadwal.php?msg=success");
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("location:jadwal.php");
}
