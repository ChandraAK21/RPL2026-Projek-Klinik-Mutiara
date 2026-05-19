<?php
session_start();
include '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['pasien_login'])) {
    header("location:login_pasien.php");
    exit;
}

// Cek apakah data dikirim dari form
if (isset($_POST['no_hp'])) {
    $id = $_SESSION['id_pasien'];

    // Ambil data dari form dengan proteksi injection
    $hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $bpjs = mysqli_real_escape_string($conn, $_POST['no_bpjs']);

    // Update ke Database
    $sql = "UPDATE pasien SET no_hp='$hp', alamat='$alamat', no_bpjs='$bpjs' WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        // Redirect ke dashboard dengan pesan sukses
        header("Location: dashboard_pasien.php?msg=Profil Anda berhasil diperbarui!&type=success");
        exit;
    } else {
        // Redirect ke dashboard dengan pesan error jika database bermasalah
        header("Location: dashboard_pasien.php?msg=Gagal memperbarui profil: " . $conn->error . "&type=error");
        exit;
    }
} else {
    // Kalau akses langsung tanpa form, balikkan ke dashboard
    header("location:dashboard_pasien.php");
    exit;
}
