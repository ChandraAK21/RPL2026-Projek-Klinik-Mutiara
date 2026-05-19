<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['status']) && $_SESSION['status'] == "login") {
    header("location:dashboard.php");
    exit;
}

$error = ""; // Variabel buat nampung pesan error

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek user di database
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Cek password (sesuai data dummy lu)
        if ($password == $row['password']) {
            $_SESSION['username'] = $username;
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['status'] = "login";
            header("location:dashboard.php");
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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* Background Gradient Gelap biar kesan 'Admin' terasa */
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .brand-logo {
            font-size: 40px;
            color: #0d9488;
            margin-bottom: 10px;
        }

        .login-title {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 5px;
        }

        .login-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 30px;
        }

        /* Input Group dengan Icon */
        .input-group {
            position: relative;
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group label {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 5px;
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: 0.3s;
        }

        .form-input {
            width: 100%;
            padding: 12px 12px 12px 45px;
            /* Padding kiri besar buat Icon */
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            transition: 0.3s;
            font-family: inherit;
        }

        .form-input:focus {
            border-color: #0d9488;
            outline: none;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
        }

        .form-input:focus+i {
            color: #0d9488;
        }

        /* Tombol Login */
        .btn-login {
            background: #0d9488;
            color: white;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #0f766e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 148, 136, 0.3);
        }

        /* Alert Error */
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-link {
            display: block;
            margin-top: 25px;
            font-size: 13px;
            text-decoration: none;
            color: #64748b;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #0d9488;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="brand-logo">
            <i class="fa-solid fa-user-doctor"></i>
        </div>
        <div class="login-title">Admin Portal</div>
        <div class="login-subtitle">Silakan login untuk mengelola klinik</div>

        <?php if ($error): ?>
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <input type="text" name="username" class="form-input" placeholder="Masukkan username" required autocomplete="off">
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

        <a href="index.php" class="back-link">
            &larr; Kembali ke Halaman Utama
        </a>
    </div>

</body>

</html>