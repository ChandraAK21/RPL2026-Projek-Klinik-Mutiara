<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login (Admin)
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ambil data dari form dan bersihkan input
    $nama_pasien = mysqli_real_escape_string($conn, trim($_POST['nama_pasien']));
    $tensi = mysqli_real_escape_string($conn, $_POST['tensi']);
    $suhu = mysqli_real_escape_string($conn, $_POST['suhu']);
    $keluhan = mysqli_real_escape_string($conn, $_POST['keluhan']);
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $tindakan = mysqli_real_escape_string($conn, $_POST['tindakan']);
    $resep_obat = mysqli_real_escape_string($conn, $_POST['resep_obat']);

    // 2. Cari ID Pasien berdasarkan Nama atau No. RM
    $cek_pasien = $conn->query("SELECT id FROM pasien WHERE nama = '$nama_pasien' OR no_rm = '$nama_pasien'");

    if ($cek_pasien->num_rows > 0) {
        $row = $cek_pasien->fetch_assoc();
        $id_pasien = $row['id'];

        // 3. Simpan ke Tabel rekam_medis
        $sql = "INSERT INTO rekam_medis (id_pasien, tensi, suhu, keluhan, diagnosis, tindakan, resep_obat, tanggal_periksa) 
                VALUES ('$id_pasien', '$tensi', '$suhu', '$keluhan', '$diagnosis', '$tindakan', '$resep_obat', NOW())";

        if ($conn->query($sql) === TRUE) {
            // Redirect ke Riwayat dengan parameter SUKSES
            header("Location: riwayat_rme.php?msg=Data Rekam Medis Berhasil Disimpan!&type=success");
            exit;
        } else {
            // Redirect ke RME dengan parameter ERROR
            header("Location: rme.php?msg=Terjadi kesalahan database!&type=error");
            exit;
        }
    } else {
        // Redirect balik jika pasien tidak ditemukan
        header("Location: rme.php?msg=Pasien tidak ditemukan! Periksa kembali Nama/No.RM.&type=error");
        exit;
    }
} else {
    // Jika akses tanpa POST
    header("location:rme.php");
    exit;
}
