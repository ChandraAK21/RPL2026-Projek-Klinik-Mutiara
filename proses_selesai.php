<?php
include 'koneksi.php';
$id = $_GET['id'];
$sql = "UPDATE jadwal SET status = 'Selesai' WHERE id = '$id'";

echo "<html><head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head><body>";
if ($conn->query($sql) === TRUE) {
    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Status telah diperbarui!',
            confirmButtonColor: '#0d9488'
        }).then(() => { window.location.href = 'jadwal.php'; });
    </script>";
}
echo "</body></html>";
