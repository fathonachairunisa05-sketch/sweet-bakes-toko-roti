-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 14, 2026 at 07:04 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_toko`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `harga`, `stok`, `deskripsi`) VALUES
(1, 'Croissant Cokelat Lumer', 18000, 25, 'Pastry renyah khas Prancis dengan isian cokelat Belgia murni yang meleleh di dalam.'),
(2, 'Roti Tawar Gandum Sehat', 22000, 15, 'Roti tawar padat berserat tinggi yang dibuat dari gandum utuh pilihan, sangat cocok untuk menu sarapan sehat dan diet.'),
(3, 'Roti Sobek Kombinasi', 25000, 20, 'Roti sobek kasur yang super lembut dengan dua varian isian premium, cokelat lumer dan keju cheddar gurih dalam satu kemasan.'),
(4, 'Almond Croissant Premium', 28000, 12, 'Pastry khas Prancis yang renyah di luar, lembut di dalam, dengan isian krim almond manis dan taburan kacang almond panggang di atasnya.'),
(5, 'Sweet Coffee Bun', 12000, 37, 'Roti bulat dengan topping mentega aroma kopi yang renyah saat digigit, ditambah isian *salted butter* gurih di dalamnya.'),
(6, 'Danis Keju Manis', 18000, 15, 'Pastry berlapis dengan tekstur *flaky* yang dipadukan dengan *cream cheese* manis melimpah di bagian tengahnya.'),
(7, 'Roti Gulung Abon Sapi', 15000, 30, 'Roti lembut dengan olesan mayones spesial dan taburan abon sapi asli yang melimpah, memberikan cita rasa gurih yang memanjakan lidah.'),
(8, 'Cinnamon Roll Klasik', 16000, 18, 'Roti gulung aroma kayu manis premium yang disajikan hangat dengan siraman *cream cheese frosting* meleleh di atasnya.'),
(9, 'Roti Sisir Mentega Jadul', 14000, 25, 'Roti sisir tradisional bertekstur sangat lembut dengan olesan mentega manis yang wangi, membawa nuansa nostalgia di setiap gigitan.'),
(10, 'Korean Garlic Cheese Bread', 24000, 7, 'Roti bun yang dicelupkan ke dalam saus bawang putih mentega, lalu diisi dengan *cream cheese* gurih melimpah di setiap sela potongannya.'),
(11, 'Fudgy Brownies Panggang', 45000, 8, 'Brownies cokelat panggang dengan tekstur bagian dalam yang padat, cokelat pekat (fudgy), serta permukaan atas yang mengilap dan renyah (*shiny crust*).');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int NOT NULL,
  `nama_pembeli` varchar(100) NOT NULL,
  `nomor_hp` varchar(20) NOT NULL,
  `id_barang` int NOT NULL,
  `jumlah` int NOT NULL,
  `tgl_pesan` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `nama_pembeli`, `nomor_hp`, `id_barang`, `jumlah`, `tgl_pesan`) VALUES
(1, 'yona', '081374160692', 5, 3, '2026-07-13 21:59:46'),
(2, 'yona', '081374160692', 10, 3, '2026-07-13 22:12:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_barang` (`id_barang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
