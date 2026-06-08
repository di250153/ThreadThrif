-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 08, 2026 at 10:46 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_threadthrif`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pakaian`
--

CREATE TABLE `pakaian` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kerosakan` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `rating_penjual` decimal(2,1) DEFAULT 5.0,
  `gambar1` varchar(255) NOT NULL,
  `gambar2` varchar(255) DEFAULT NULL,
  `gambar3` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Available',
  `pembeli_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pakaian`
--

INSERT INTO `pakaian` (`id`, `user_id`, `nama`, `kerosakan`, `deskripsi`, `harga`, `rating_penjual`, `gambar1`, `gambar2`, `gambar3`, `status`, `pembeli_id`) VALUES
(8, 2, 'botol', 'calar sikit', 'masih boleh cat baru', 15.00, 4.1, 'uploads/1780497830_1_1778137074_69fc37f2b1939.jpg', 'uploads/1780497830_2_1778137125_69fc38259096c.jpg', '', 'Sold Out', 2),
(11, 1, 'JAM TANGAN', 'TALI PUTUS', 'BRAND CASIO JAM MASIH FUNCTION', 15.00, 3.9, 'uploads/1780906877_1_EkYQwPAU0AIi08R.jpg', '', '', 'Available', NULL),
(12, 1, 'JAM TANGAN', 'TALI PUTUS', 'BRAND ALBA JAM STILL FUNCTION', 20.00, 3.5, 'uploads/1780907001_1_images (2).jpg', 'uploads/1780907001_2_images (1).jpg', '', 'Available', NULL),
(13, 1, 'RADIO LAMA', 'BATTERY ROSAK', 'PERLU TUKAR BATTERY YANG MASIH BOLEH DIPAKAI', 35.00, 4.8, 'uploads/1780907101_1_images (3).jpg', '', '', 'Available', NULL),
(14, 1, 'SELUAR JEANS', 'KOYAK DI LUTUT', 'SIZE 30, WAIST (79) LENGTH (101)', 20.00, 3.6, 'uploads/1780907295_1_seluar_jeans_koyak_japanese_br_1634600342_5aa345bd_progressive.jpg', '', '', 'Available', NULL),
(15, 1, 'SELUAR JEANS', 'KOYAK', 'BRAND LEVIS, SIZE 28 MASIH BOLEH DIJAHIT', 15.00, 3.6, 'uploads/1780907388_1_koyak.jpg', '', '', 'Available', NULL),
(16, 1, 'RANTAI MOTOR', 'RANTAI PUTUS ', 'RANTAI MOTOR Y15, MASIH BOLEH REPAIR ATAU HANTAR KEPADA POMEN', 39.00, 4.7, 'uploads/1780907510_1_images (4).jpg', '', '', 'Available', NULL),
(17, 1, 'IPHONE 14 PRO MAX', 'LCD ROSAK', 'MASIH BOLEH REPAIR DAN MASIH ADA WARRANTY', 1000.00, 3.6, 'uploads/1780907662_1_images (5).jpg', '', '', 'Available', NULL),
(18, 2, 'IPAD 10TH GENERATION', 'BATTERY ', 'BATTERY PERLU TUKAR, YANG LAIN MASIH OKAY', 850.00, 4.1, 'uploads/1780907800_1_images (6).jpg', '', '', 'Available', NULL),
(19, 2, 'IPHONE 14 PRO MAX', 'BACK GLASS PECAH', 'MASIH BOLEH REPAIR, YANG LAIN MASIH ELOK', 900.00, 4.6, 'uploads/1780907909_1_eng_pl_Apple-iPhone-14-Pro-Max-A2894-6GB-512GB-Deep-Purple-Class-C-iOS-272748_7.jpg', '', '', 'Available', NULL),
(20, 2, 'BOTOL MONTIGO', 'KEMEK', 'KEMEK SIKIT SEPERTI DALAM GAMBAR', 34.00, 3.5, 'uploads/1780908062_1_images (7).jpg', '', '', 'Available', NULL),
(21, 2, 'BOTOL AIR HYDROFLASK', 'KEMEK', 'KEMEK SEDIKIT TAPI MASIH BOLEH REPAIR', 28.00, 4.9, 'uploads/1780908145_1_any-way-to-fix-these-dents-v0-swvq4e5a6bxd1.jpg', '', '', 'Available', NULL),
(22, 2, 'KIPAS SYILING', 'BILAH PATAH', 'MASIH BOLEH TUKAR BILAH KALAU HANTAR DI KEDAI', 77.00, 4.5, 'uploads/1780908268_1_images (8).jpg', '', '', 'Available', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `penjual_id` int(11) NOT NULL,
  `pembeli_id` int(11) NOT NULL,
  `pakaian_id` int(11) NOT NULL,
  `bintang` int(11) NOT NULL,
  `ulasan` text DEFAULT NULL,
  `tarikh` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `penjual_id`, `pembeli_id`, `pakaian_id`, `bintang`, `ulasan`, `tarikh`) VALUES
(1, 2, 1, 4, 4, 'terbaik', '2026-06-03 14:34:10'),
(2, 1, 2, 1, 1, 'macam tu la', '2026-06-03 14:45:15'),
(3, 1, 2, 6, 3, 'terbaik', '2026-06-03 14:45:41'),
(4, 1, 1, 7, 4, 'terbaik', '2026-06-03 15:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sold_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gambar_profil` varchar(255) DEFAULT 'uploads/default_avatar.png',
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `gambar_profil`, `bio`) VALUES
(1, 'izzat', '$2y$10$rRBD678S78N.E78T7W42mev9hhQBHx85BNDTGypNA81qkM23j7Esq', 'uploads/avatar_1780497627_download.jpg', ''),
(2, 'test', '$2y$10$3lrBZnEpSXTS0fdcFz6bBOd2C558bxUgsLhMnT.GzGFba531qy3xy', 'uploads/avatar_1780497793_1778137184_69fc3860a3661.jpg', ''),
(3, 'DI250153@student.uthm.edu.my', '$2y$10$s8uGzaHi/RLEvwjLsJ9YAudwJdkGlXu9bRcWOe5sRsWlw0zbxIo2e', 'uploads/default_avatar.png', NULL),
(4, 'useer', '$2y$10$HiNqTrBSAKW/07m0QrGyZ.bMm69bFFcGD7VdcWIvLTnzzCRFw.68G', 'uploads/default_avatar.png', NULL),
(5, 'student', '$2y$10$f/Ac5m.iVCAbBJadL5.BCOm7hZD/i4bhZ5tkb1gPWRl.4eLTYOuzC', 'uploads/default_avatar.png', NULL),
(6, 'amer', '123', 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=150&h=150&q=80', '');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pakaian`
--
ALTER TABLE `pakaian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pakaian`
--
ALTER TABLE `pakaian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
