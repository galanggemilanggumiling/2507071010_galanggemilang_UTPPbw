-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 01:49 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uap_simevent`
--

-- --------------------------------------------------------

--
-- Table structure for table `peserta_event`
--

CREATE TABLE `peserta_event` (
  `id` int NOT NULL,
  `kode_tiket` varchar(20) NOT NULL,
  `nama_peserta` varchar(100) NOT NULL,
  `instansi` varchar(100) NOT NULL,
  `jumlah_tiket` int NOT NULL,
  `jenis_peserta` varchar(30) NOT NULL,
  `fasilitas` varchar(150) NOT NULL,
  `tanggal_daftar` date NOT NULL,
  `jam_sesi` time NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peserta_event`
--

INSERT INTO `peserta_event` (`id`, `kode_tiket`, `nama_peserta`, `instansi`, `jumlah_tiket`, `jenis_peserta`, `fasilitas`, `tanggal_daftar`, `jam_sesi`, `created_at`) VALUES
(1, 'EVT-VIP-01', 'Galang Gemilang', 'Universitas Lampung', 1, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-14', '08:30:00', '2026-12-14 13:14:37'),
(2, 'EVT-REG-02', 'Nadia Putri', 'Institut Teknologi Sumatera', 2, 'Umum', 'Sertifikat Cetak, Makan Siang', '2026-12-14', '13:00:00', '2026-12-14 13:14:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`) VALUES
(1, 'galang gemilang', 'galanggemilang002@gmail.com', '$2y$10$k2N7UNkFKF8oUef6WVSsmuwIa6IASartLrK0HFF8UAyQ2PBx4vfvu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `peserta_event`
--
ALTER TABLE `peserta_event`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `peserta_event`
--
ALTER TABLE `peserta_event`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
