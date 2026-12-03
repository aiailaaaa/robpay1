-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2026 at 04:18 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `robpay_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `d1_pengguna`
--

CREATE TABLE `d1_pengguna` (
  `id_user` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','merchant','admin') DEFAULT 'user',
  `status_kyc` enum('belum','pending','verified') DEFAULT 'belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `d1_pengguna`
--

INSERT INTO `d1_pengguna` (`id_user`, `nama`, `email`, `no_hp`, `password`, `role`, `status_kyc`) VALUES
(1, 'Admin RobPay', 'admin@robpay.id', '0811000001', '123456', 'admin', 'verified'),
(2, 'Budi Santoso', 'budi@mail.com', '0812000002', '123456', 'user', 'verified'),
(3, 'Siti Aminah', 'siti@mail.com', '0812000003', '123456', 'user', 'belum'),
(4, 'Kopi Senja', 'merchant@robpay.id', '0813000004', '123456', 'merchant', 'verified');

-- --------------------------------------------------------

--
-- Table structure for table `d2_saldo`
--

CREATE TABLE `d2_saldo` (
  `id_saldo` int NOT NULL,
  `id_user` int NOT NULL,
  `saldo` decimal(15,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `d2_saldo`
--

INSERT INTO `d2_saldo` (`id_saldo`, `id_user`, `saldo`) VALUES
(1, 1, '0.00'),
(2, 2, '450000.00'),
(3, 3, '200000.00'),
(4, 4, '1200000.00');

-- --------------------------------------------------------

--
-- Table structure for table `d3_transaksi`
--

CREATE TABLE `d3_transaksi` (
  `id_transaksi` int NOT NULL,
  `id_pengirim` int DEFAULT NULL,
  `id_penerima` int DEFAULT NULL,
  `jenis` enum('topup','transfer','merchant') NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` varchar(150) DEFAULT NULL,
  `status` varchar(30) DEFAULT 'Berhasil',
  `tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `d3_transaksi`
--

INSERT INTO `d3_transaksi` (`id_transaksi`, `id_pengirim`, `id_penerima`, `jenis`, `nominal`, `keterangan`, `status`, `tanggal`) VALUES
(1, 2, 3, 'transfer', '50000.00', 'Transfer ke Siti Aminah', 'Berhasil', '2026-12-03 04:15:21');

-- --------------------------------------------------------

--
-- Table structure for table `d4_verifikasi`
--

CREATE TABLE `d4_verifikasi` (
  `id_verifikasi` int NOT NULL,
  `id_user` int NOT NULL,
  `nik` varchar(20) NOT NULL,
  `status` enum('pending','verified','ditolak') DEFAULT 'pending',
  `tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `d5_merchant`
--

CREATE TABLE `d5_merchant` (
  `id_merchant` int NOT NULL,
  `id_user` int NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `kode_merchant` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `d5_merchant`
--

INSERT INTO `d5_merchant` (`id_merchant`, `id_user`, `nama_toko`, `kode_merchant`) VALUES
(1, 4, 'Kopi Senja Sukabumi', 'MRC-001');

-- --------------------------------------------------------

--
-- Table structure for table `d6_pengaduan`
--

CREATE TABLE `d6_pengaduan` (
  `id_pengaduan` int NOT NULL,
  `id_user` int NOT NULL,
  `pesan` text NOT NULL,
  `balasan_admin` text,
  `status` enum('terbuka','selesai') DEFAULT 'terbuka',
  `tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `d1_pengguna`
--
ALTER TABLE `d1_pengguna`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `no_hp` (`no_hp`);

--
-- Indexes for table `d2_saldo`
--
ALTER TABLE `d2_saldo`
  ADD PRIMARY KEY (`id_saldo`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `d3_transaksi`
--
ALTER TABLE `d3_transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indexes for table `d4_verifikasi`
--
ALTER TABLE `d4_verifikasi`
  ADD PRIMARY KEY (`id_verifikasi`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `d5_merchant`
--
ALTER TABLE `d5_merchant`
  ADD PRIMARY KEY (`id_merchant`),
  ADD UNIQUE KEY `kode_merchant` (`kode_merchant`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `d6_pengaduan`
--
ALTER TABLE `d6_pengaduan`
  ADD PRIMARY KEY (`id_pengaduan`),
  ADD KEY `id_user` (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `d1_pengguna`
--
ALTER TABLE `d1_pengguna`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `d2_saldo`
--
ALTER TABLE `d2_saldo`
  MODIFY `id_saldo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `d3_transaksi`
--
ALTER TABLE `d3_transaksi`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `d4_verifikasi`
--
ALTER TABLE `d4_verifikasi`
  MODIFY `id_verifikasi` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `d5_merchant`
--
ALTER TABLE `d5_merchant`
  MODIFY `id_merchant` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `d6_pengaduan`
--
ALTER TABLE `d6_pengaduan`
  MODIFY `id_pengaduan` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `d2_saldo`
--
ALTER TABLE `d2_saldo`
  ADD CONSTRAINT `d2_saldo_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `d1_pengguna` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `d4_verifikasi`
--
ALTER TABLE `d4_verifikasi`
  ADD CONSTRAINT `d4_verifikasi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `d1_pengguna` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `d5_merchant`
--
ALTER TABLE `d5_merchant`
  ADD CONSTRAINT `d5_merchant_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `d1_pengguna` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `d6_pengaduan`
--
ALTER TABLE `d6_pengaduan`
  ADD CONSTRAINT `d6_pengaduan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `d1_pengguna` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
