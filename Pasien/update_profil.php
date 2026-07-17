<?php
session_start();
include '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['pasien_login'])) {
    header("location:login_pasien.php");
    exit;
}

if (isset($_POST['no_hp'])) {
    // PERBAIKAN BUG-011: Mengunci ID mutlak dari Session, memutus celah bypass manipulasi input IDOR
    $id = $_SESSION['id_pasien'];

    $hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $bpjs = mysqli_real_escape_string($conn, $_POST['no_bpjs']);

    $sql = "UPDATE pasien SET no_hp='$hp', alamat='$alamat', no_bpjs='$bpjs' WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: dashboard_pasien.php?msg=" . urlencode("Profil Anda berhasil diperbarui!") . "&type=success");
        exit;
    } else {
        header("Location: dashboard_pasien.php?msg=" . urlencode("Gagal memperbarui profil: " . $conn->error) . "&type=error");
        exit;
    }
} else {
    header("location:dashboard_pasien.php");
    exit;
}
?>