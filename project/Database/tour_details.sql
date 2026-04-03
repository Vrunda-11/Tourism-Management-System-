-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2024 at 02:15 PM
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
-- Database: `tournest`
--

-- --------------------------------------------------------

--
-- Table structure for table `tour_details`
--

CREATE TABLE `tour_details` (
  `id` int(11) NOT NULL,
  `username` varchar(40) NOT NULL,
  `trip_type` varchar(30) NOT NULL,
  `departure_city` varchar(30) NOT NULL,
  `arrival_city` varchar(30) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_ot_date` date NOT NULL,
  `adutls` int(30) NOT NULL,
  `children` int(30) NOT NULL,
  `infants` int(30) NOT NULL,
  `class` varchar(30) NOT NULL,
  `Package_Amount` varchar(30) NOT NULL,
  `Room_Charges` varchar(30) NOT NULL,
  `Discount` varchar(30) NOT NULL,
  `Grand_Total` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tour_details`
--

INSERT INTO `tour_details` (`id`, `username`, `trip_type`, `departure_city`, `arrival_city`, `check_in_date`, `check_ot_date`, `adutls`, `children`, `infants`, `class`, `Package_Amount`, `Room_Charges`, `Discount`, `Grand_Total`) VALUES
(24, 'dash', 'rtrip', 'New York', 'Russia', '2024-10-10', '2024-11-10', 2, 1, 0, 'bclass', '$999', '$29.93', '-', '$1028.93'),
(34, 'Vrunda', 'rtrip', 'Rajkot', 'France', '0000-00-00', '0000-00-00', 2, 1, 0, 'bclass', '$999', '$29.93', '-', '$1028.93'),
(35, 'Ren', 'oneway', 'France', 'new york', '2024-10-20', '2024-10-21', 1, 0, 0, 'bclass', '$999', '$29.93', '-', '$1028.93'),
(36, 'Megha', 'oneway', 'New York', 'Rajkot', '2024-10-27', '2024-10-28', 2, 0, 0, 'bclass', '$999', '$29.93', '-', '$1028.93');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tour_details`
--
ALTER TABLE `tour_details`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tour_details`
--
ALTER TABLE `tour_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
