<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['status']) && $_SESSION['status'] == "login") {
    header("location:dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek user di database
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if ($password == $row['password']) {
            // PERBAIKAN BUG-004: Meregenerasi ID Session baru saat login berhasil demi keamanan
            session_regenerate_id(true);

            $_SESSION['username'] = $username;
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['status'] = "login";
            header("location:dashboard.php");
            exit;
        } else {
            $error = "Password yang Anda masukkan salah.";
        }
    } else {
        $error = "Username tidak terdaftar di sistem.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staff - Klinik Mutiara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"rel="stylesheet">
    <link rel="stylesheet" href="css/login-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="login-card">
        <div class="brand-logo"><i class="fa-solid fa-user-doctor"></i></div>
        <div class="login-title">Admin Portal</div>
        <div class="login-subtitle">Silakan login untuk mengelola klinik</div>

        <?php if ($error): ?>
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <input type="text" name="username" class="form-input" placeholder="Masukkan username" required
                        autocomplete="off">
                    <i class="fa-regular fa-user"></i>
                </div>
            </div>

            <div class="input-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>

            <button type="submit" name="login" class="btn-login">
                Masuk Dashboard <i class="fa-solid fa-arrow-right" style="margin-left:5px;"></i>
            </button>
        </form>

        <a href="index.php" class="back-link">&larr; Kembali ke Halaman Utama</a>
    </div>
</body>

</html>