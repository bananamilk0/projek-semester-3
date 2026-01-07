-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2025 at 11:43 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `herbal`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `nama_lengkap`, `email`, `password`, `created_at`) VALUES
(1, 'Syafiq Ownerr', 'syafiq@gmail.com', '123456', '2025-12-07 13:52:45'),
(2, 'wira', 'wir@gmail.com', '1234', '2025-12-07 14:44:08'),
(3, 'Syafiq Admin', 'M.syafiq@gmail.com', '123456', '2025-12-07 14:45:03');

-- --------------------------------------------------------

--
-- Table structure for table `album_galeri`
--

CREATE TABLE `album_galeri` (
  `id` int NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `kategori` varchar(50) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `album_galeri`
--

INSERT INTO `album_galeri` (`id`, `judul`, `kategori`, `gambar`, `created_at`) VALUES
(1, 'gojo', 'gojo', '6933f583e9811.jpg', '2025-12-06 09:21:07'),
(2, 'hehe', 'kakashi', '6933f592b20ca.jpg', '2025-12-06 09:21:22');

-- --------------------------------------------------------

--
-- Table structure for table `pesan_kontak`
--

CREATE TABLE `pesan_kontak` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesan_kontak`
--

INSERT INTO `pesan_kontak` (`id`, `nama`, `email`, `telepon`, `pesan`, `tanggal`) VALUES
(1, 'Wira', 'wira@gmail.com', '089516792463', 'Laper', '2025-12-03 00:25:30'),
(2, 'Wira', 'wira@gmail.com', '089516792463', 'Gimana Kabar ?', '2025-12-03 00:28:21'),
(4, 'syafiq', 'm@gmail.com', '085777413707', 'tolong saya mau beli produk', '2025-12-06 17:22:23'),
(5, 'syafiqqqq', 'm@gmail.com', '0857774137078', 'latihan', '2025-12-07 14:26:37');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `deskripsi` text,
  `harga_asli` decimal(10,2) NOT NULL,
  `harga_diskon` decimal(10,2) DEFAULT '0.00',
  `kategori` enum('promo','bestseller','biasa') NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `rating` decimal(2,1) DEFAULT '5.0',
  `stok` int DEFAULT '10',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `in_slider` tinyint DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `deskripsi`, `harga_asli`, `harga_diskon`, `kategori`, `gambar`, `rating`, `stok`, `created_at`, `in_slider`) VALUES
(1, 'madu', 'produk madu', '20000.00', '1.00', 'promo', '692fcdd621b2a.jpg', '5.0', 10, '2025-12-03 05:42:46', 0),
(2, 'gojo', 'gojo story', '100000.00', '0.00', 'bestseller', '692fd6cce81fc.jpg', '5.0', 10, '2025-12-03 06:21:00', 1),
(3, 'gojo', '', '100000.00', '1.00', 'promo', '692fd7e7ce69f.jpg', '5.0', 10, '2025-12-03 06:25:31', 0),
(4, 'gojo', '', '700000.00', '90.00', 'biasa', '692fd80624581.jpg', '5.0', 10, '2025-12-03 06:26:14', 0),
(5, 'gojo', '', '789800.00', '70.00', 'promo', '692fd859be09d.jpg', '5.0', 10, '2025-12-03 06:27:27', 1),
(6, 'naruto', 'cihuyy', '89437.00', '0.00', 'biasa', '693008e68ff3d.jpg', '5.0', 10, '2025-12-03 09:54:46', 1),
(7, 'naruto', '', '89437.00', '100.00', 'promo', '6930b98d12dc8.jpg', '5.0', 10, '2025-12-03 22:28:29', 1),
(8, '1', '', '600000.00', '0.00', 'bestseller', '69319177732de.jpg', '5.0', 10, '2025-12-04 13:49:43', 1),
(9, '2', '', '780000.00', '0.00', 'biasa', '6931918801d91.jpg', '5.0', 10, '2025-12-04 13:50:00', 0),
(10, '3', '', '890000.00', '0.00', 'biasa', '6931919933c68.jpg', '5.0', 10, '2025-12-04 13:50:17', 0),
(11, 'apa', 'obat hitam', '100000.00', '0.00', 'biasa', '693463a98a30d.jpg', '5.0', 10, '2025-12-06 17:11:05', 0);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_login`
--

CREATE TABLE `riwayat_login` (
  `id` int NOT NULL,
  `admin_id` int DEFAULT NULL,
  `waktu_login` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `riwayat_login`
--

INSERT INTO `riwayat_login` (`id`, `admin_id`, `waktu_login`, `ip_address`) VALUES
(1, 1, '2025-12-08 06:27:50', '::1'),
(2, 1, '2025-12-08 06:28:56', '::1'),
(3, 1, '2025-12-08 07:30:58', '::1'),
(4, 2, '2025-12-08 07:56:30', '::1'),
(5, 1, '2025-12-08 07:57:32', '::1'),
(6, 2, '2025-12-08 08:00:56', '::1'),
(7, 1, '2025-12-08 08:14:17', '::1'),
(8, 2, '2025-12-08 10:56:35', '::1'),
(9, 1, '2025-12-08 10:58:33', '::1'),
(10, 2, '2025-12-08 17:22:05', '::1'),
(11, 1, '2025-12-08 17:24:32', '::1'),
(12, 1, '2025-12-08 22:09:48', '::1'),
(13, 2, '2025-12-08 22:12:38', '::1'),
(14, 1, '2025-12-08 22:12:50', '::1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `album_galeri`
--
ALTER TABLE `album_galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `riwayat_login`
--
ALTER TABLE `riwayat_login`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `album_galeri`
--
ALTER TABLE `album_galeri`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `riwayat_login`
--
ALTER TABLE `riwayat_login`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `riwayat_login`
--
ALTER TABLE `riwayat_login`
  ADD CONSTRAINT `riwayat_login_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
