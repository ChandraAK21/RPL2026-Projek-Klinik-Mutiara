<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap ID Pasien (Sesuaikan dengan name="id_pasien" di jadwal.php)
    $id_pasien = mysqli_real_escape_string($conn, $_POST['id_pasien']);

    // Menangkap Jenis Terapi (Sesuaikan dengan name="jenis" di jadwal.php)
    $jenis_terapi = mysqli_real_escape_string($conn, $_POST['jenis']);

    $terapis = mysqli_real_escape_string($conn, $_POST['terapis']);

    // Perbaikan format waktu untuk MySQL
    $waktu_raw = $_POST['waktu'];
    $waktu = str_replace('T', ' ', $waktu_raw);

    // Ambil nama pasien dari database untuk pengisian kolom nama_pasien (cadangan)
    $res = $conn->query("SELECT nama FROM pasien WHERE id = '$id_pasien'");

    if ($res && $res->num_rows > 0) {
        $p = $res->fetch_assoc();
        $nama_pasien = $p['nama'];

        // Query Insert
        $sql = "INSERT INTO jadwal (id_pasien, nama_pasien, waktu, jenis_terapi, terapis, status) 
                VALUES ('$id_pasien', '$nama_pasien', '$waktu', '$jenis_terapi', '$terapis', 'Menunggu')";

        if ($conn->query($sql) === TRUE) {
            header("Location: jadwal.php?msg=Jadwal Berhasil Disimpan&type=success");
            exit;
        } else {
            header("Location: jadwal.php?msg=Gagal Simpan: " . $conn->error . "&type=error");
            exit;
        }
    } else {
        header("Location: jadwal.php?msg=Data Pasien Tidak Ditemukan!&type=error");
        exit;
    }
}
