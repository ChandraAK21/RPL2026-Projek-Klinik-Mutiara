<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "klinik_mutiara";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi Error: " . $conn->connect_error);
}


date_default_timezone_set('Asia/Jakarta');
$waktu_sekarang = date('Y-m-d H:i:s');

$sql_auto_update = "UPDATE jadwal 
                    SET status = 'Sedang Berjalan' 
                    WHERE status = 'Menunggu' 
                    AND waktu <= '$waktu_sekarang'";

$conn->query($sql_auto_update);
