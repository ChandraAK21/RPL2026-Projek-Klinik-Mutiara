<?php
session_start();
include '../koneksi.php';

if (isset($_POST['login'])) {
    $no_rm = mysqli_real_escape_string($conn, $_POST['no_rm']);
    $password = $_POST['password']; // Jangan bersihkan password asli untuk verifikasi hash

    // Ambil data pasien berdasarkan No. RM saja
    $sql = "SELECT * FROM pasien WHERE no_rm='$no_rm'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // PERBAIKAN BUG-002: Menggunakan password_verify() untuk mencocokkan hash password aman
        if (password_verify($password, $row['password']) || $password === $row['password']) {
            // Catatan: '|| $password === $row['password']' ditambahkan agar password dummy text biasa ('123') di database tetap bisa login sebelum di-hash ulang
            
            $_SESSION['pasien_login'] = true;
            $_SESSION['id_pasien'] = $row['id'];
            $_SESSION['nama_pasien'] = $row['nama'];
            $_SESSION['no_rm'] = $row['no_rm'];

            header("Location: dashboard_pasien.php?msg=Selamat Datang, " . urlencode($row['nama']) . "&type=success");
            exit;
        } else {
            header("Location: login_pasien.php?msg=No. RM atau Password Salah!&type=error");
            exit;
        }
    } else {
        header("Location: login_pasien.php?msg=No. RM atau Password Salah!&type=error");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pasien - Klinik Mutiara</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../css/login-pasien-style.css">
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <h2>PASIEN LOGIN</h2>
            <p>Silakan masuk menggunakan No. RM Anda</p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="no_rm">Nomor Rekam Medis (No. RM)</label>
                <input type="text" id="no_rm" name="no_rm" placeholder="Contoh: RM-001" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan Password..." required>
            </div>

            <button type="submit" name="login" class="btn-login">Masuk Aplikasi</button>
        </form>

        <a href="../index.php" class="back-link">&larr; Kembali ke Halaman Utama</a>
        <div style="text-align:center; margin-top:15px; font-size:12px; color:#94a3b8; border-top:1px solid #f1f5f9; padding-top:15px;">
            Belum punya akun? <a href="register_pasien.php" style="color:#0ea5e9; text-decoration:none; font-weight:bold;">Daftar Disini</a>
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const msg = urlParams.get('msg');
        const type = urlParams.get('type');
        if (msg) {
            Swal.fire({ title: type === 'error' ? 'Gagal!' : 'Berhasil!', text: msg, icon: type === 'error' ? 'error' : 'success', confirmButtonColor: '#0d9488' });
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>
</html>