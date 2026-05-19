<?php
session_start();
include '../koneksi.php';
include '../alerts.php';
// Logic Login
if (isset($_POST['login'])) {
    $no_rm = mysqli_real_escape_string($conn, $_POST['no_rm']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM pasien WHERE no_rm='$no_rm' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $_SESSION['pasien_login'] = true;
        $_SESSION['id_pasien'] = $row['id'];
        $_SESSION['nama_pasien'] = $row['nama'];
        $_SESSION['no_rm'] = $row['no_rm'];

        // Redirect dengan parameter sukses
        header("Location: dashboard_pasien.php?msg=Selamat Datang, " . $row['nama'] . "&type=success");
        exit;
    } else {
        // Redirect balik dengan parameter error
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
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: #0d9488;
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }

        .login-header p {
            color: #64748b;
            font-size: 14px;
            margin-top: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        .form-group input:focus {
            border-color: #0d9488;
            outline: none;
        }

        .btn-login {
            background-color: #0d9488;
            color: white;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-login:hover {
            background-color: #0f766e;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #64748b;
            font-size: 13px;
        }

        .back-link:hover {
            color: #0d9488;
        }

        /* Custom SweetAlert Style */
        .swal2-popup {
            font-family: 'Inter', sans-serif;
            border-radius: 15px;
        }
    </style>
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
            Swal.fire({
                title: type === 'error' ? 'Gagal!' : 'Berhasil!',
                text: msg,
                icon: type === 'error' ? 'error' : 'success',
                confirmButtonColor: '#0d9488'
            });
            // Hapus parameter dari URL agar tidak muncul lagi saat refresh
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>

</body>

</html>