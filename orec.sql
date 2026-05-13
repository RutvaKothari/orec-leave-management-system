-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2023 at 03:26 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `orec`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` varchar(12) NOT NULL,
  `name` varchar(20) NOT NULL,
  `from` varchar(12) NOT NULL,
  `to` varchar(12) NOT NULL,
  `days` int(3) NOT NULL,
  `email` varchar(20) NOT NULL,
  `reason` varchar(33) NOT NULL,
  `action` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `emp`
--

CREATE TABLE `emp` (
  `no` int(11) NOT NULL,
  `id` varchar(12) NOT NULL,
  `name` varchar(25) NOT NULL,
  `from` varchar(15) NOT NULL,
  `to` varchar(15) NOT NULL,
  `email` varchar(25) NOT NULL,
  `days` int(3) NOT NULL,
  `reason` varchar(33) NOT NULL,
  `status` varchar(10) NOT NULL,
  `head` varchar(25) NOT NULL,
  `available` int(3) NOT NULL,
  `used` int(3) NOT NULL,
  `designation` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emp`
--

INSERT INTO `emp` (`no`, `id`, `name`, `from`, `to`, `email`, `days`, `reason`, `status`, `head`, `available`, `used`, `designation`) VALUES
(1, 'cemp12345', '', '', '', '', 0, '', '', '', 45, 0, ''),
(2, 'adm12345', '', '', '', '', 0, '', '', '', 45, 0, ''),
(3, 'mng12345', '', '', '', '', 0, '', '', '', 45, 0, ''),
(46, 'cemp12345', 'rutva kothari', '2023-09-06', '2023-09-08', 'ritvasuki@gmail.com', 2, 'Sick leave ', 'approve', 'mahi shah', 43, 2, 'cemp'),
(47, 'cemp12345', 'rutva kothari', '2023-09-12', '2023-09-13', 'ritvasuki@gmail.com', 1, 'casual leave', 'pending', 'mahi shah', 43, 2, 'cemp'),
(48, '', '', '', '', '', 0, '', '', '', 45, 0, ''),
(49, 'cemp12345', '', '', '', '', 0, '', '', '', 45, 0, ''),
(50, 'cemp12345', '', '', '', '', 0, '', '', '', 45, 0, ''),
(51, 'cemp12346', '', '', '', '', 0, '', '', '', 45, 0, ''),
(52, 'cemp12349', '', '', '', '', 0, '', '', '', 45, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` varchar(12) NOT NULL,
  `psd` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `psd`) VALUES
('cemp12345', '12345'),
('adm12345', '12345'),
('mng12345', '12345'),
('', ''),
('cemp12345', '12345'),
('cemp12345', '12345'),
('cemp12346', '12345'),
('cemp12349', '12345');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `emp`
--
ALTER TABLE `emp`
  ADD PRIMARY KEY (`no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `emp`
--
ALTER TABLE `emp`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
