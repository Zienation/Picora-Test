-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 14, 2025 at 06:26 AM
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
-- Database: `picora`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_paket` int(11) NOT NULL,
  `tanggal_booking` datetime DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id_booking`, `id_pelanggan`, `id_paket`, `tanggal_booking`, `status`) VALUES
(1, 29, 2, '2025-11-04 11:19:40', 'pending'),
(2, 30, 3, '2025-11-04 11:29:57', 'pending'),
(3, 31, 6, '2025-11-04 11:32:03', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `paket`
--

CREATE TABLE `paket` (
  `id_paket` int(11) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `deksripsi` mediumtext NOT NULL,
  `harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket`
--

INSERT INTO `paket` (`id_paket`, `nama_paket`, `deksripsi`, `harga`) VALUES
(1, 'Couple Box', '(2 Orang) - 2 cetak foto 4R + soft file', 30000.00),
(2, 'Besties Box', '(5 Orang) - 5 cetak foto 4R + soft file', 75000.00),
(3, 'Couple Package', '(2 Orang) - 20 menit sesi foto + soft file', 60000.00),
(4, 'Besties Package', '(20 Orang) - 20 menit sesi foto + soft file', 150000.00),
(5, 'Squad Package', '(8 Orang) - 40 menit sesi foto + soft file', 250000.00),
(6, 'Party Package', '(11 Orang) - 40 menit sesi foto + soft file', 350000.00);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `telepon` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `telepon`, `email`) VALUES
(1, 'kia', '082244609300', 'kia@gmail.com'),
(2, 'kia 2', '0912304257', 'cobalagi@gmail.com'),
(3, 'kia 2', '0912304257', 'cobalagi@gmail'),
(4, 'kia 4', '0912304257', 'cobalagi@gmail'),
(5, 'kialagi', '0219313571', 'cobalagi2@gmail.com'),
(6, 'kialagi', '0219313571', 'cobalagi2@gmail.com'),
(7, 'kia 2', '0912304257', 'cobalagi2@gmail.com'),
(8, 'kialagi', '082244609300', 'kia@gmail.com'),
(9, 'kialagiw', '0912304257', 'cobalagi@gmail'),
(10, 'kialagi', '082244609300', 'cobalagi@gmail.com'),
(11, 'kialagi', '082244609300', 'kia@gmail.com'),
(12, 'kialagi', '082244609300', 'cobalagi@gmail'),
(13, 'kialagi', '082244609300', 'cobalagi2@gmail.com'),
(14, 'kia 2', '082244609300', 'cobalagi2@gmail.com'),
(15, 'aku', '092425130984', 'aku@gmail.com'),
(16, 'aku', '092425130984', 'aku@gmail.com'),
(17, 'kialagiw', '0912304257', 'aku@gmail.com'),
(18, 'kia 2', '082244609300', 'aku@gmail.com'),
(19, 'zakia', '091315139431', 'zakia@gmail.com'),
(20, 'bismillah', '021335q3914844', 'kiaaa@gmail.com'),
(21, 'kialagi', '0219313571', ''),
(22, 'zakia', '0219313571', 'cobalagi2@gmail.com'),
(23, 'zakiara', '082244609300', 'cobalagi@gmail.com'),
(24, 'anjay', '09213512349', 'akjaif@gmail.com'),
(25, 'nency', '0913131418219', 'nency@gmail.com'),
(26, 'kialagiw', '082244609300', 'aku@gmail.com'),
(27, 'coba', '012317412317', 'zakia@gmail.com'),
(28, 'coba', '012317412317', 'zakia@gmail.com'),
(29, 'nawa', '12334678423', 'gatau@gmail.com'),
(30, 'anggik', '010293940505', 'cobalagi@gmail'),
(31, 'nawa', '0219313571', 'cobalagi2@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `id_paket` (`id_paket`);

--
-- Indexes for table `paket`
--
ALTER TABLE `paket`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `paket`
--
ALTER TABLE `paket`
  MODIFY `id_paket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`id_paket`) REFERENCES `paket` (`id_paket`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
