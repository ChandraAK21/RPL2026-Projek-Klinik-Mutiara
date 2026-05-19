<?php
include '../koneksi.php';

// Memunculkan error jika ada masalah di database agar tidak Error 500
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if(isset($_POST['daftar'])){
    // Mengambil data dari form
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $nik      = mysqli_real_escape_string($conn, $_POST['nik']);
    $hp       = mysqli_real_escape_string($conn, $_POST['hp']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); 
    $jk       = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']); // Ambil Jenis Kelamin

    // 1. Cek NIK ganda
    $cek = $conn->query("SELECT id FROM pasien WHERE nik='$nik'");
    if($cek->num_rows > 0){
        echo "<script>alert('NIK sudah terdaftar! Silakan login.'); window.location='login_pasien.php';</script>";
    } else {
        // 2. Generate No. RM Sementara
        $temp_rm = "RM-" . time(); 
        
        // Simpan ke database (Jenis Kelamin menggunakan variabel $jk)
        $sql = "INSERT INTO pasien (nama, nik, no_hp, password, no_rm, jenis_kelamin, usia, alamat) 
                VALUES ('$nama', '$nik', '$hp', '$password', '$temp_rm', '$jk', 0, '-')";
        
        if($conn->query($sql) === TRUE){
            $last_id = $conn->insert_id;
            // Format No RM otomatis: RM-001, RM-002, dst.
            $new_rm = "RM-" . str_pad($last_id, 3, '0', STR_PAD_LEFT);
            
            // Update No RM yang fix
            $conn->query("UPDATE pasien SET no_rm='$new_rm' WHERE id='$last_id'");

            echo "<script>
                    alert('Pendaftaran Berhasil! \\nNomor Rekam Medis Anda: $new_rm \\nSilakan Login menggunakan No. RM tersebut.');
                    window.location='login_pasien.php';
                </script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pasien Baru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Inter', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 15px; width: 100%; max-width: 400px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #0ea5e9; margin-top: 0; }
        label { font-size: 12px; font-weight: bold; display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 12px; background: #0ea5e9; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 15px; }
        .btn-submit:hover { background: #0284c7; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #64748b; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Pendaftaran Pasien</h2>
        <p style="text-align:center; font-size:14px; color:#64748b;">Isi data diri untuk mendapatkan No. Rekam Medis.</p>
        
        <form method="POST" action="">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required placeholder="Sesuai KTP">
            
            <label>NIK (Nomor KTP)</label>
            <input type="number" name="nik" required placeholder="16 digit NIK">

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
            
            <label>Nomor HP / WA</label>
            <input type="number" name="hp" required placeholder="08xxxxxxxxxx">
            
            <label>Buat Password</label>
            <input type="password" name="password" required placeholder="Minimal 6 karakter">
            
            <button type="submit" name="daftar" class="btn-submit">Daftar Sekarang</button>
        </form>
        
        <a href="../index.php" class="back-link">Kembali ke Halaman Utama</a>
    </div>
</body>
</html>