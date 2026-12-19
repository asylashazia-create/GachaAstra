-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2026 at 04:00 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gachaastra`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id_admin` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id_admin`, `username`, `kata_sandi`) VALUES
(1, 'admin', 'AdminAstra1234567890');

-- --------------------------------------------------------

--
-- Table structure for table `artists`
--

DROP TABLE IF EXISTS `artists`;
CREATE TABLE `artists` (
  `id_artist` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `kata_sandi` varchar(150) NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `bio` text,
  `kontak` varchar(255) DEFAULT NULL,
  `status_commission` enum('open','close') NOT NULL DEFAULT 'close',
  `tanggal_daftar` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `artists`
--

INSERT INTO `artists` (`id_artist`, `username`, `kata_sandi`, `foto_profil`, `bio`, `kontak`, `status_commission`, `tanggal_daftar`) VALUES
(1, 'LunaSketch', 'dummy123', 'artist_1_1797622555.jpg', 'Spesial Full Body', 'https://wa.aisensy.com/aab912?_gl=1*1q0ouqb*_gcl_au*MTg5NDA0MDE3Ny4xNzk3NjE4Njg4', 'open', '2026-12-17 11:08:11'),
(2, 'KiraArt', 'KIRA12345', NULL, 'Spesialis Half Body', '@kiraart', 'open', '2026-12-17 11:08:11'),
(3, 'MochiDraw', 'Chihi258', NULL, 'Spesialis Headshot', '@mochidraw', 'close', '2026-12-17 11:08:11');

-- --------------------------------------------------------

--
-- Table structure for table `artworks`
--

DROP TABLE IF EXISTS `artworks`;
CREATE TABLE `artworks` (
  `id_karya` int NOT NULL,
  `id_artist` int NOT NULL,
  `id_kategori` int DEFAULT NULL,
  `judul_karya` varchar(255) NOT NULL,
  `deskripsi` text,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `artworks`
--

INSERT INTO `artworks` (`id_karya`, `id_artist`, `id_kategori`, `judul_karya`, `deskripsi`, `gambar`) VALUES
(2, 1, 2, 'Midnight Blue Elegance', 'Shading OC Gacha, lebih menonjolkan ekspresi wajah, gaya rambut, serta detail pakaian dan aksesoris. Dibuat dengan perpaduan warna yang terkesan harmonis, nuansa lembut, elegan dan sedikit misterius serta shading yang mempercantik tampilan OC/ karakter kamu!', 'karya_1_1797614993.png'),
(3, 1, 2, 'Sweet Little Moments', 'Shading Gacha OC! Perpaduan warna yang soft dengan shading yang lembut, sehingga hasil gambarnya terlihat lebih hidup, manis, dan tetap estetik.\r\ncr: pin', 'karya_1_1797615563.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Full Body'),
(2, 'Half Body'),
(3, 'Headshot'),
(4, 'Bodysheet');

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

DROP TABLE IF EXISTS `layanan`;
CREATE TABLE `layanan` (
  `id_layanan` int NOT NULL,
  `id_artist` int NOT NULL,
  `nama_layanan` varchar(150) NOT NULL,
  `deskripsi` text,
  `harga` int NOT NULL,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `id_artist`, `nama_layanan`, `deskripsi`, `harga`, `keterangan`) VALUES
(1, 1, 'Half Body', NULL, 55000, '1 karakter, 5 kali revisi, dan pengerjaan tergantung');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `artists`
--
ALTER TABLE `artists`
  ADD PRIMARY KEY (`id_artist`);

--
-- Indexes for table `artworks`
--
ALTER TABLE `artworks`
  ADD PRIMARY KEY (`id_karya`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`),
  ADD KEY `id_artist` (`id_artist`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `artists`
--
ALTER TABLE `artists`
  MODIFY `id_artist` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `artworks`
--
ALTER TABLE `artworks`
  MODIFY `id_karya` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `layanan`
--
ALTER TABLE `layanan`
  ADD CONSTRAINT `layanan_ibfk_1` FOREIGN KEY (`id_artist`) REFERENCES `artists` (`id_artist`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
