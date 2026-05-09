-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 02:14 AM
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
-- Database: `beasiswa_kampus`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `terakhir_login` datetime DEFAULT NULL,
  `password_terakhir` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `created_at`, `terakhir_login`, `password_terakhir`) VALUES
(3, 'Itsneinfah', '$2y$10$6EqaqKgwB9hAdVKXNCBSe.NRQFd4GZLQVOHMAGqRmMbk7IpkEMAe2', '2025-12-10 01:23:28', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `beasiswa`
--

CREATE TABLE `beasiswa` (
  `id_beasiswa` int(11) NOT NULL,
  `nama_beasiswa` varchar(100) NOT NULL,
  `deskripsi` varchar(250) NOT NULL,
  `penyelenggara` varchar(150) NOT NULL,
  `deadline` date NOT NULL,
  `video_profile` varchar(100) NOT NULL,
  `link_pendaftaran` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beasiswa`
--

INSERT INTO `beasiswa` (`id_beasiswa`, `nama_beasiswa`, `deskripsi`, `penyelenggara`, `deadline`, `video_profile`, `link_pendaftaran`, `created_at`) VALUES
(1, 'Pertamina Fondation', 'masing kosong', 'Pertamina Fondation', '2025-12-03', 'https://www.youtube.com/live/hMoElOZdvCM?si=QRnLHFBeuLzQ167m', 'https://', '2025-12-03 02:07:31'),
(2, 'KIP', 'masih kosong', 'Kartu Indonesia Pintar', '2025-12-03', 'https://', 'https://', '2025-12-03 02:01:19'),
(3, 'IOM', 'masih kosong', 'Ikatan Orangtua Mahasiswa', '2025-12-03', 'https://', 'https://', '2025-12-03 02:01:56');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_beasiswa`
--

CREATE TABLE `laporan_beasiswa` (
  `id` int(11) NOT NULL,
  `nama_mahasiswa` varchar(150) DEFAULT NULL,
  `nim` varchar(50) DEFAULT NULL,
  `prodi` varchar(100) DEFAULT NULL,
  `nama_beasiswa` varchar(100) DEFAULT NULL,
  `penyelenggara` varchar(150) DEFAULT NULL,
  `periode` varchar(50) DEFAULT NULL,
  `status` enum('Lolos','Tidak Lolos') DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `surat_generated` tinyint(1) DEFAULT NULL,
  `surat_file` varchar(255) DEFAULT NULL,
  `surat_no` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan_beasiswa`
--

INSERT INTO `laporan_beasiswa` (`id`, `nama_mahasiswa`, `nim`, `prodi`, `nama_beasiswa`, `penyelenggara`, `periode`, `status`, `foto`, `surat_generated`, `surat_file`, `surat_no`, `created_at`) VALUES
(0, 'Itsneinfah Nur Iffatun', '240102018', 'Teknik Informatika', 'KIPK', 'Kemdikbud', '2024-02-11', 'Lolos', '1765329970_3af40b853ff98a9837a5.png', 1, 'Surat_240102018.pdf', NULL, '2025-12-10 01:26:10');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id_mahasiswa` int(11) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `prodi` varchar(100) NOT NULL,
  `tahun_masuk` year(4) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id_mahasiswa`, `nama_mahasiswa`, `nim`, `prodi`, `tahun_masuk`, `password`, `created_at`) VALUES
(2, 'Itsneinfah Nur Iffatun', '240102018', 'Teknik Informatika', '2024', '$2y$10$wDQ4pvs7aZ0gRGvLyUfK/ekGYgNkK92N43hjLhfB8q91aQrI..FPO', '2025-12-10 01:24:32');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar`
--

CREATE TABLE `pendaftar` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `prodi` varchar(100) NOT NULL,
  `beasiswa` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `nim` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftar`
--

INSERT INTO `pendaftar` (`id`, `nama`, `prodi`, `beasiswa`, `created_at`, `nim`) VALUES
(0, 'Itsneinfah Nur Iffatun', 'Teknik Informatika', 'KIPK', '2025-12-09 18:25:21', '240102018');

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
-- Indexes for table `beasiswa`
--
ALTER TABLE `beasiswa`
  ADD PRIMARY KEY (`id_beasiswa`);

--
-- Indexes for table `laporan_beasiswa`
--
ALTER TABLE `laporan_beasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`);

--
-- Indexes for table `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `beasiswa`
--
ALTER TABLE `beasiswa`
  MODIFY `id_beasiswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id_mahasiswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
