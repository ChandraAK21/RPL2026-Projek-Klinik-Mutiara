-- Membuat database
CREATE DATABASE IF NOT EXISTS `klinik_mutiara` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `klinik_mutiara`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- ========================================================
-- 1. TABEL: JADWAL
-- Digunakan untuk menyimpan data jadwal dan antrian terapi
-- ========================================================
CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `nama_pasien` varchar(100) DEFAULT NULL,
  `no_antrian` int(11) DEFAULT NULL,
  `waktu` datetime NOT NULL,
  `jenis_terapi` varchar(50) NOT NULL,
  `terapis` varchar(50) NOT NULL,
  `status` enum('Menunggu','Sedang Berjalan','Selesai','Dibatalkan') DEFAULT 'Menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jadwal` (`id`, `id_pasien`, `nama_pasien`, `no_antrian`, `waktu`, `jenis_terapi`, `terapis`, `status`, `created_at`) VALUES
(1, 1, 'Farhan Nur Ichsan', 1, '2024-05-20 09:00:00', 'Fisioterapi', 'Chandra Aurian', 'Selesai', '2026-05-08 07:43:56'),
(2, 1, 'Farhan Nur Ichsan', 1, '2026-06-05 11:00:00', 'Terapi Wicara', 'Fadhil Firmansyah', 'Sedang Berjalan', '2026-06-05 06:27:48');


-- ========================================================
-- 2. TABEL: PASIEN
-- Digunakan untuk menyimpan biodata pasien yang terdaftar
-- ========================================================
CREATE TABLE `pasien` (
  `id` int(11) NOT NULL,
  `no_rm` varchar(20) NOT NULL,
  `password` varchar(255) DEFAULT '123',
  `nama` varchar(100) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `no_bpjs` varchar(25) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `usia` int(11) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.png',
  `tanggal_daftar` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pasien` (`id`, `no_rm`, `password`, `nama`, `nik`, `no_bpjs`, `jenis_kelamin`, `usia`, `alamat`, `no_hp`, `foto_profil`, `tanggal_daftar`) VALUES
(1, 'RM-001', '123', 'Farhan Nur Ichsan', '34040120001', '00012345678', 'L', 25, 'Banguntapan, Bantul', '081234567890', 'default.png', '2026-05-08'),
(2, 'RM-002', '123', 'Siti Aminah', '34040120002', '', 'P', 22, 'Gondokusuman, Yogyakarta', '089876543210', 'default.png', '2026-05-08');


-- ========================================================
-- 3. TABEL: REKAM_MEDIS
-- Digunakan untuk mencatat diagnosis dan resep obat pasien
-- ========================================================
CREATE TABLE `rekam_medis` (
  `id` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `tensi` varchar(20) DEFAULT NULL,
  `suhu` varchar(10) DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `tindakan` varchar(255) DEFAULT NULL,
  `resep_obat` text DEFAULT NULL,
  `tanggal_periksa` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ========================================================
-- 4. TABEL: USERS
-- Digunakan untuk data login Admin atau staf Medis
-- ========================================================
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','medis') DEFAULT 'admin',
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `password`, `role`, `last_login`) VALUES
(1, 'Admin Utama', 'admin', 'admin', 'admin', NULL),
(2, 'Chandra Aurian', 'chandra', '123', 'medis', NULL),
(3, 'Fadhil Firmansyah Razak', 'fadhil', '123', 'medis', NULL);


-- ========================================================
-- PENGATURAN INDEX & PRIMARY KEY UNTUK SEMUA TABEL
-- ========================================================
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pasien` (`id_pasien`);

ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_rm` (`no_rm`),
  ADD UNIQUE KEY `nik` (`nik`);

ALTER TABLE `rekam_medis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pasien` (`id_pasien`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);


-- ========================================================
-- PENGATURAN AUTO_INCREMENT UNTUK SEMUA TABEL
-- ========================================================
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `pasien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `rekam_medis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;


-- ========================================================
-- PENGATURAN FOREIGN KEY (RELASI ANTAR TABEL)
-- ========================================================
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id`) ON DELETE CASCADE;

ALTER TABLE `rekam_medis`
  ADD CONSTRAINT `rekam_medis_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id`) ON DELETE CASCADE;

COMMIT;