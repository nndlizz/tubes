-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2026 at 03:36 PM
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
-- Database: `webkosan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(50) NOT NULL,
  `username` varchar(255) NOT NULL,
  `kontak` int(25) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `kontak`, `email`, `password`) VALUES
(1, 'nanda', 2147483647, 'nanda@gmail.com', '$2y$10$ZGaVReuhomKvWeBkma4/1.qMu4.gylXhSQ439n0npLhSKZfTeTv2u');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `id_penghuni` int(11) NOT NULL,
  `id_kamar` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `no_hp` int(25) NOT NULL,
  `status` enum('aktif','selesai') NOT NULL,
  `tgl_masuk` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id_booking`, `id_penghuni`, `id_kamar`, `nama`, `no_hp`, `status`, `tgl_masuk`) VALUES
(1, 18, 1, 'Ananda Aulia Fauziah', 2147483647, 'aktif', '2026-01-02 17:00:00'),
(2, 18, 16, 'Aul', 0, 'aktif', '2026-01-03 17:00:00'),
(3, 18, 15, 'Aul', 0, 'aktif', '2026-01-03 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id` int(50) NOT NULL,
  `nama_fasilitas` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `tgl_input` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `aksi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `fasilitas`
--

INSERT INTO `fasilitas` (`id`, `nama_fasilitas`, `gambar`, `deskripsi`, `tgl_input`, `aksi`) VALUES
(1, 'Dapur Bersama', 'dapur.jpeg', 'Dapur bersama yang dilengkapi dengan kitchen set serta gas, bisa dipakai untuk memasak berat atau ringan. Gunakan seperlunya dan jangan lupa dibersihkan kembali', '2025-12-22 15:04:45', ''),
(2, 'Area Parkir', 'parkir.jpeg', 'Tempat parkir ini dilengkapi dengan gerbang dan kunci yang hanya bisa diakses oleh Acces Card masing-masing, serta dipantau CCTV 24 jam. Hanya parkir motor dengan kapasitas 15 motor', '2025-12-22 15:04:45', ''),
(3, 'Jemuran', 'tempat jemur.jpeg', 'Area jemuran ini dilengkapi dengan mesin cuci bersama yang bisa kamu akses sepuasnya serta area atas yang tertutup, sehingga memungkinkan kamu tetap menjemur meski sedang hujan', '2025-12-22 15:04:45', ''),
(4, 'Air Pam', 'Air Pam.jpeg', 'Fasilitas ini kamu dapatkan dalam pembayaran uang sewa, airnya bersih dan juga selalu menyala otomatis.', '2025-12-29 14:29:58', ''),
(5, 'Token', 'Token.jpeg', 'Uang sewa include listrik', '2026-01-03 10:38:18', '');

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id` int(50) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tipe` varchar(255) NOT NULL,
  `harga` int(255) NOT NULL,
  `status` enum('tersedia','tidak tersedia') NOT NULL DEFAULT 'tersedia',
  `tgl_input` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `aksi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id`, `nama`, `gambar`, `tipe`, `harga`, `status`, `tgl_input`, `aksi`) VALUES
(1, 'premium', 'kamar premium.jpeg', 'AC, KM dalam, dan Lemari', 1000000, 'tidak tersedia', '2026-01-04 11:29:36', ''),
(2, 'reguler', 'kamar reguler.jpeg', 'Non-AC dan KM dalam ', 600000, 'tersedia', '2026-01-03 07:03:14', ''),
(14, 'thbkgjgjg', 'thbkgjgjg.jpeg', 'mkfc', 111999, 'tersedia', '2026-01-03 18:07:02', ''),
(15, 'Paket Khusus', 'Paket Khusus.jpeg', 'mkfc', 99999, 'tidak tersedia', '2026-01-04 14:22:38', ''),
(16, '22', '22222.png', '222', 888, 'tidak tersedia', '2026-01-04 14:22:04', '');

-- --------------------------------------------------------

--
-- Table structure for table `penghuni`
--

CREATE TABLE `penghuni` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `kontak` int(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `penghuni`
--

INSERT INTO `penghuni` (`id`, `nama`, `alamat`, `kontak`, `email`, `password`) VALUES
(15, 'nanda', 'kkk', 0, 'halo@gmail.com', '$2y$10$5pjCQhPnwN/ZA5fi6JNG2.Ui6Ri0c3cIo8BFhZD6s8VUd3nNCeB1K'),
(16, 'nanda', 'kkk', 0, 'hai@gmail.com', '$2y$10$5BjcoHYKNMQu1/xAP64NBu0nLnPeQVFtWEFE6PTJT3wUCXUj87/vy'),
(18, 'sa', 'jhkl', 123, 'sa@gmail.com', '$2y$10$23eCiAbTlutG24plxcpnleINiVv6yWhnEbnN6ud3.onotnT9t2w.e');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD KEY `fk_booking_kamar` (`id_kamar`),
  ADD KEY `fk_booking_penghuni` (`id_penghuni`);

--
-- Indexes for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penghuni`
--
ALTER TABLE `penghuni`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `penghuni`
--
ALTER TABLE `penghuni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `fk_booking_kamar` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_booking_penghuni` FOREIGN KEY (`id_penghuni`) REFERENCES `penghuni` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
