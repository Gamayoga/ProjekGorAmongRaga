-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2025 at 08:12 AM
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
-- Database: `db_gor`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$8Zzy9hs6RSZ9Mq.XL8nMEumosoI7bZQ5J0YiKSjk/M5VXLMjVmPIq');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id_jadwal` int(11) NOT NULL,
  `id_lapangan` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `status` enum('tersedia','dipesan') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `id_lapangan`, `tanggal`, `jam_mulai`, `jam_selesai`, `status`) VALUES
(1, 1, '2025-10-31', '07:00:00', '09:00:00', 'dipesan'),
(2, 1, '2025-10-31', '09:30:00', '11:30:00', 'dipesan'),
(3, 2, '2025-10-31', '08:00:00', '10:00:00', 'dipesan'),
(4, 3, '2025-10-31', '07:30:00', '09:30:00', 'tersedia'),
(5, 4, '2025-10-31', '10:00:00', '12:00:00', 'tersedia'),
(6, 5, '2025-10-31', '13:00:00', '15:00:00', 'tersedia'),
(7, 6, '2025-10-31', '15:30:00', '17:30:00', 'dipesan'),
(8, 7, '2025-10-31', '09:00:00', '11:00:00', 'dipesan'),
(9, 8, '2025-10-31', '08:00:00', '10:00:00', 'tersedia'),
(10, 9, '2025-10-31', '16:00:00', '18:00:00', 'tersedia'),
(11, 10, '2026-02-02', '19:08:00', '21:00:00', 'tersedia'),
(12, 2, '2025-11-05', '07:00:00', '11:30:00', 'tersedia'),
(13, 4, '2025-12-02', '06:00:00', '09:00:00', 'tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `lapangan`
--

CREATE TABLE `lapangan` (
  `id_lapangan` int(11) NOT NULL,
  `nama_lapangan` varchar(100) NOT NULL,
  `harga_per_jam` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lapangan`
--

INSERT INTO `lapangan` (`id_lapangan`, `nama_lapangan`, `harga_per_jam`, `deskripsi`) VALUES
(1, 'Futsal Indoor', 100000, 'Lapangan futsal berlantai vinyl dengan pencahayaan LED dan ventilasi udara yang baik.'),
(2, 'Futsal Outdoor', 80000, 'Lapangan futsal dengan rumput sintetis dan area parkir luas.'),
(3, 'Badminton Court A', 75000, 'Lapangan badminton dengan lantai kayu dan pencahayaan LED.'),
(4, 'Badminton Court B', 70000, 'Lapangan badminton semi indoor dengan ventilasi alami.'),
(5, 'Lapangan Basket Indoor', 120000, 'Lapangan basket ukuran standar dengan ring profesional dan lantai kayu.'),
(6, 'Lapangan Basket Outdoor', 90000, 'Lapangan basket outdoor dengan permukaan beton dan marka jelas.'),
(7, 'Lapangan Voli Indoor', 85000, 'Lapangan voli indoor berlantai vinyl, cocok untuk turnamen.'),
(8, 'Lapangan Voli Outdoor', 70000, 'Lapangan voli outdoor dengan net standar dan area penonton.'),
(9, 'Lapangan Tenis Outdoor', 110000, 'Lapangan tenis outdoor dengan permukaan beton anti slip dan pencahayaan malam.'),
(10, 'Mini Soccer', 130000, 'Lapangan mini soccer rumput sintetis ukuran 40x25 meter dengan tribun kecil.');

-- --------------------------------------------------------

--
-- Table structure for table `penyewa`
--

CREATE TABLE `penyewa` (
  `id_penyewa` int(11) NOT NULL,
  `nama_penyewa` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penyewa`
--

INSERT INTO `penyewa` (`id_penyewa`, `nama_penyewa`, `no_hp`) VALUES
(1, 'yogaa', '082381818'),
(2, 'MOHD. GAMAYOGYA ANFAHRIS', '08284711648'),
(3, 'GamaGGGanteng', '081275900592'),
(4, 'GamaGGGanteng', '081275900592'),
(5, 'sigit', '0876524523'),
(6, 'dani', '08233333333'),
(7, 'joo', '081'),
(8, 'ewr', '234'),
(9, 'yogaa', '081275900592');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int(11) NOT NULL,
  `id_penyewa` int(11) DEFAULT NULL,
  `id_jadwal` int(11) DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','diterima','ditolak') DEFAULT 'menunggu',
  `refund_keterangan` varchar(255) DEFAULT NULL,
  `refund_status` enum('diajukan','disetujui','ditolak') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `id_penyewa`, `id_jadwal`, `bukti_bayar`, `status`, `refund_keterangan`, `refund_status`) VALUES
(6, 6, 2, 'activity diagram.drawio.png', 'ditolak', NULL, 'disetujui'),
(7, 7, 12, 'Screenshot (1).png', 'ditolak', NULL, NULL),
(8, 8, 12, 'Screenshot 2024-10-02 175153.png', 'ditolak', NULL, 'disetujui'),
(9, 9, 2, 'mountainous-landscape-with-fog.jpg', 'menunggu', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_lapangan` (`id_lapangan`);

--
-- Indexes for table `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id_lapangan`);

--
-- Indexes for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`id_penyewa`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `id_penyewa` (`id_penyewa`),
  ADD KEY `id_jadwal` (`id_jadwal`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `lapangan`
--
ALTER TABLE `lapangan`
  MODIFY `id_lapangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `penyewa`
--
ALTER TABLE `penyewa`
  MODIFY `id_penyewa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`id_lapangan`) REFERENCES `lapangan` (`id_lapangan`);

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_ibfk_1` FOREIGN KEY (`id_penyewa`) REFERENCES `penyewa` (`id_penyewa`),
  ADD CONSTRAINT `reservasi_ibfk_2` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
