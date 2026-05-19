<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Klinik Mutiara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Reset Dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* Gradient Biru Laut yang Segar */
            background: linear-gradient(135deg, #b7cfd5ff 0%, #718fb4ff 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Kartu Putih di Tengah */
        .welcome-card {
            background: rgba(255, 255, 255, 1);
            padding: 50px 40px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            /* Bayangan lembut */
            width: 90%;
            max-width: 420px;
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
            /* Animasi muncul */
            position: relative;
        }

        /* Animasi Muncul dari Bawah */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Icon Rumah Sakit di Atas */
        .icon-wrapper {
            background: #e0f2fe;
            color: #0284c7;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            margin: 0 auto 20px;
            font-size: 32px;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.2);
        }

        .logo-text {
            color: #1e293b;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        .sub-text {
            color: #64748b;
            font-size: 14px;
            font-weight: 300;
            margin-bottom: 35px;
            line-height: 1.5;
        }

        /* Style Umum Tombol */
        .btn {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 16px;
            border-radius: 50px;
            /* Bentuk Kapsul/Pill */
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            transform: translateY(-3px);
            /* Efek naik pas di-hover */
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        /* Tombol Hijau (Masuk) */
        .btn-login-pasien {
            background: linear-gradient(to right, #10b981, #059669);
            color: white;
        }

        /* Tombol Biru (Daftar) */
        .btn-register {
            background: linear-gradient(to right, #0ea5e9, #0284c7);
            color: white;
        }

        /* Link Admin */
        .admin-link {
            margin-top: 30px;
            font-size: 13px;
            color: #94a3b8;
        }

        .admin-link a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .admin-link a:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="welcome-card">
        <div class="icon-wrapper">
            <i class="fa-solid fa-house-medical"></i>
        </div>

        <div class="logo-text">KLINIK MUTIARA</div>
        <p class="sub-text">
            Selamat datang di layanan kesehatan digital.<br>Silakan pilih menu untuk melanjutkan.
        </p>

        <a href="pasien/login_pasien.php" class="btn btn-login-pasien">
            <i class="fa-solid fa-right-to-bracket"></i> MASUK SEBAGAI PASIEN
        </a>

        <a href="pasien/register_pasien.php" class="btn btn-register">
            <i class="fa-solid fa-user-plus"></i> PASIEN BARU (DAFTAR)
        </a>

        <div class="admin-link">
            Staff Medis & Admin? <a href="login.php">Login disini</a>
        </div>
    </div>

</body>

</html>