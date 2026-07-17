<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "klinik_mutiara";

// PERBAIKAN BUG-005: Menonaktifkan pelaporan error MySQLi bawaan ke layar UI
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    
    error_log("Koneksi Database Gagal: " . $conn->connect_error);
    die("Terjadi masalah pada koneksi layanan medis. Silakan hubungi administrator.");
}

date_default_timezone_set('Asia/Jakarta');
$waktu_sekarang = date('Y-m-d H:i:s');

// Mengotomatiskan pembaruan status berjalan
$sql_auto_update = "UPDATE jadwal 
                    SET status = 'Sedang Berjalan' 
                    WHERE status = 'Menunggu' 
                    AND waktu <= '$waktu_sekarang'";

$conn->query($sql_auto_update);
?>