-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 04:44 AM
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
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE buku (
  id_buku INT PRIMARY KEY AUTO_INCREMENT,
  judul VARCHAR(255) NOT NULL,
  sinopsis TEXT NOT NULL,
  id_kategori INT NOT NULL,
  penulis VARCHAR(255) NOT NULL,
  penerbit VARCHAR(255) NOT NULL,
  tahun_terbit INT NOT NULL,
  gambat VARCHAR(255) NOT NULL,
  tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

INSERT INTO buku (judul, id_kategori, sinopsis, penulis, penerbit, tahun_terbit, gambar) VALUES
--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul_buku`, `deskripsi`, `nama_penulis`, `nama_penerbit`, `tahun_terbit`, `id_kategori`, `gambar`, `tgl_input`, `aksi`) VALUES
(13, 'Laskar Pelangi 2', 'fgdfsd', 'dtgrfae', 'tdgrsfe', 543, 1, 'Laskar Pelangi 2.jpg', '2025-11-28 09:38:14', ''),
(14, 'Himpunan', 'Kisah perjalanan Dimas dan Naya sebagai Ketua dan Wakil Ketua himpunan, akankah Dimas mengingkari perjanjian \"dilarang berpacaran dengan sesama pengurus.\" karena menyukai Naya?', 'Citra Saras', 'Sunset Road', 2018, 1, 'Himpunan.jpg', '2025-11-28 10:03:22', ''),
(15, 'Bahasa Indonesia', 'Buku paket Bahasa Indonesia kelas 10 Kurikulum Merdeka', 'Ananda Aulia', 'Erlangga', 3025, 1, 'Bahasa Indonesia.jpeg', '2025-11-28 18:26:32', ''),
(16, 'Sukses', 'Menyambut menit sukses di perjalanan hidup', 'saya', 'coco', 2025, 1, 'Sukses.jpg', '2025-11-28 18:45:34', ''),
(17, 'Siksa Dunia', 'penderitaan di dunia', 'unknown', 'stttt', 1945, 4, 'Siksa Dunia.png', '2025-11-28 19:01:38', ''),
(18, 'Bumi Manusia', 'Sosok Minke yang kurang disukai kare sifatnya yang revolusioner', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 1, 'Bumi Manusia.jpg', '2025-11-28 21:18:15', ''),
(19, 'Bumi Manusia', '', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1981, 1, 'Bumi Manusia.png', '2025-11-29 02:06:09', '');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `tgl_input` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `tgl_input`) VALUES
(1, 'fiksi', '2025-11-28 07:00:04'),
(2, 'Non-fiksi', '2025-11-28 07:00:04'),
(3, 'Ilmiah', '2025-11-28 07:00:04'),
(105, 'Kitab', '2025-11-28 18:07:35'),
(106, 'cerpen', '2025-11-29 03:22:19');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`) VALUES
(9, 'saski', 'saski@gmail.com', '$2y$10$Y50yhACQxuXa/FUyboUQqOCQwfBXh5PpiP5XQiVmjrYYLh9kgCM7.'),
(10, 'nnd', 'nnd@gmail.com', '$2y$10$5g/LJv5n7ux9vm1VYZQE1eYqVf2Rb5UG8Nmb5oPNEAht/9UIiDpJu'),
(11, 'nanz', 'nanz@gmail.com', '$2y$10$jCHaDkuFSoxqn9ony/RaNeysTPP/.jJuqVlUsEEw9t9/2TTe1CW/m'),
(12, 'nanda', 'nanda@gmail.com', '$2y$10$vPKsm9AuaR52QpLI1lQPGeVXZZfusC3FPzqlQZOBoFdX0AMRQbNby'),
(13, 'fau', 'fau@gmail.com', '$2y$10$q9RmvKMkenqbs/.rUDzunu8yafsPSZ4ADlJxVuXJJ6/kmXaSFGN5W');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
