<?php
include '../koneksi.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$msg_url = "";
$type_url = "";

if (isset($_POST['daftar'])) {
    $nama     = $_POST['nama'];
    $nik      = $_POST['nik'];
    $hp       = $_POST['hp'];
    $password = $_POST['password']; 
    $jk       = $_POST['jenis_kelamin'];

    // PERBAIKAN BUG-002: Enkripsi kata sandi menggunakan model hashing yang aman
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // PERBAIKAN BUG-001: Implementasi Prepared Statement pada pencarian data
    $stmt_cek = $conn->prepare("SELECT id FROM pasien WHERE nik = ?");
    $stmt_cek->bind_param("s", $nik);
    $stmt_cek->execute();
    $cek = $stmt_cek->get_result();

    if ($cek->num_rows > 0) {
        header("Location: login_pasien.php?msg=" . urlencode("NIK sudah terdaftar! Silakan login.") . "&type=error");
        exit;
    } else {
        $temp_rm = "RM-" . time(); 
        
        // PERBAIKAN BUG-001: Implementasi Prepared Statement pada kueri INSERT data
        $stmt_ins = $conn->prepare("INSERT INTO pasien (nama, nik, no_hp, password, no_rm, jenis_kelamin, usia, alamat) VALUES (?, ?, ?, ?, ?, ?, 0, '-')");
        $stmt_ins->bind_param("ssssss", $nama, $nik, $hp, $password_hashed, $temp_rm, $jk);
        
        if ($stmt_ins->execute()) {
            $last_id = $conn->insert_id;
            $new_rm = "RM-" . str_pad($last_id, 3, '0', STR_PAD_LEFT);
            
            $stmt_upd = $conn->prepare("UPDATE pasien SET no_rm = ? WHERE id = ?");
            $stmt_upd->bind_param("si", $new_rm, $last_id);
            $stmt_upd->execute();

            header("Location: login_pasien.php?msg=" . urlencode("Pendaftaran Berhasil! No. RM Anda: $new_rm. Silakan login.") . "&type=success");
            exit;
        } else {
            header("Location: register_pasien.php?msg=" . urlencode("Terjadi kegagalan sistem pendaftaran.") . "&type=error");
            exit;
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../css/register-pasien-style.css">
</head>
<body>
    <div class="card">
        <h2>Pendaftaran Pasien</h2>
        <p style="text-align:center; font-size:14px; color:#64748b;">Isi data diri untuk mendapatkan No. Rekam Medis.</p>
        
        <form method="POST" action="">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required placeholder="Sesuai KTP">
            
            <label>NIK (Nomor KTP)</label>
            <!-- PERBAIKAN BUG-008: Menambahkan aturan pengetikan min/max 16 karakter -->
            <input type="number" name="nik" required minlength="16" maxlength="16" placeholder="16 digit NIK" oninput="if(this.value.length > 16) this.value = this.value.slice(0,16);">

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
            
            <label>Nomor HP / WA</label>
            <input type="number" name="hp" required placeholder="08xxxxxxxxxx">
            
            <label>Buat Password</label>
            <!-- PERBAIKAN UX-002: Menambahkan wadah pembungkus toggle mata -->
            <div class="pass-wrapper">
                <input type="password" id="inputPassword" name="password" required placeholder="Minimal 6 karakter">
                <i class="fa-solid fa-eye" id="toggleEye" onclick="togglePassView()"></i>
            </div>
            
            <button type="submit" name="daftar" class="btn-submit">Daftar Sekarang</button>
        </form>
        
        <a href="../index.php" class="back-link">Kembali ke Halaman Utama</a>
    </div>

    <script>
        // PERBAIKAN UX-002: Fungsi pemicu toggle show/hide password
        function togglePassView() {
            const passInput = document.getElementById("inputPassword");
            const eyeIcon = document.getElementById("toggleEye");
            if (passInput.type === "password") {
                passInput.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passInput.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('msg')) {
            Swal.fire({ text: urlParams.get('msg'), icon: urlParams.get('type'), confirmButtonColor: '#0ea5e9' });
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>
</html>