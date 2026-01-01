-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 03:37 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webdailyjournal`
--

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

CREATE TABLE `article` (
  `id` int(11) NOT NULL,
  `judul` text DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `article`
--

INSERT INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
(1, 'Kesehatan Mental di Tengah Kesibukan', 'Menjaga kesehatan mental sama pentingnya dengan kesehatan fisik. Luangkan waktu untuk istirahat, hindari stres berlebih, dan jangan ragu untuk mencari bantuan profesional jika diperlukan.\r\n\r\n', 'alat.jpeg', '2025-12-10 13:23:01', 'admin'),
(2, 'Manfaat Air Putih', 'Minum air putih minimal 8 gelas per hari membantu menjaga fungsi organ dan meningkatkan metabolisme', 'minum.jpeg', '2025-12-10 13:23:01', 'admin'),
(3, 'Pentingnya Olahraga Rutin', 'Aktivitas fisik teratur membantu menjaga berat badan ideal dan memperkuat sistem kekebalan tubuh.', 'olahraga.jpeg', '2025-12-10 12:23:01', 'admin'),
(4, 'Pola Tidur Sehat', 'Tidur yang cukup 7–8 jam setiap malam penting untuk pemulihan energi dan kesehatan otak.', 'tidur.jpeg', '2025-12-10 13:23:01', 'admin'),
(5, 'Konsumsi Sayur dan Buah', 'Makanan kaya serat dan vitamin membantu mencegah penyakit kronis dan meningkatkan daya tahan tubuh.', 'sayur.jpeg', '2025-12-10 13:23:01', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `foto`) VALUES
(1, 'admin', 'e10adc3949ba59abbe56e057f20f883e', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
