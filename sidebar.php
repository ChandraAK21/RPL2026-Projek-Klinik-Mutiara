<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="css/sidebar.css">

<nav class="sidebar">
    <div class="sidebar-header">
        <div class="logo-area">
            <div class="logo-icon">
                <i class="fa-solid fa-house-medical"></i>
            </div>
            <div class="logo-info">
                <span class="logo-text">KLINIK MUTIARA</span>
                <span class="logo-sub">Physio & Wellness</span>
            </div>
        </div>
    </div>

    <div class="menu-container">
        <?php $cp = basename($_SERVER['PHP_SELF']); ?>

        <p class="menu-label">Menu Utama</p>

        <a href="dashboard.php" class="menu-item <?= $cp == 'dashboard.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-grip-vertical"></i> Dashboard
        </a>
        <a href="data_pasien.php" class="menu-item <?= $cp == 'data_pasien.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-users-viewfinder"></i> Data Pasien
        </a>
        <a href="jadwal.php" class="menu-item <?= $cp == 'jadwal.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-calendar-check"></i> Jadwal Terapi
        </a>

        <p class="menu-label" style="margin-top: 20px;">Layanan Medis</p>

        <a href="rme.php" class="menu-item <?= $cp == 'rme.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-file-medical"></i> Input Medis (RME)
        </a>
        <a href="riwayat_rme.php" class="menu-item <?= $cp == 'riwayat_rme.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-clock-rotate-left"></i> Riwayat RME
        </a>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span>Keluar Akun</span>
        </a>
    </div>
</nav>