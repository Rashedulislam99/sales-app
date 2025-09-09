-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 09, 2025 at 04:31 AM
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
-- Database: `wdpf`
--

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `name`, `email`, `address`, `mobile`) VALUES
(2, 'Shagor', 'shagor@yahoo.com', 'Chittagong, Bangladesh', '01710000002'),
(3, 'Eunus Ali', 'Eunus ali@gmail.com', 'Villae Hall', '01570000008'),
(4, 'Sumaiya', 'sumaiya@gmail.com', 'Rajshahi, Bangladesh', '01710000004'),
(5, 'Arif', 'arif@gmail.com', 'Khulna, Bangladesh', '01710000005'),
(6, 'Rahman', 'rahman@gmail.com', 'Khulna, Bangladesh', '01710000006'),
(7, 'Shofiqul', 'shofiqul@gmail.com', 'Masters Hall', '01570000007'),
(9, 'MD Rashedul', 'shamim@Gmail.com', 'gaibandha', '0157100000009'),
(10, 'MD Rashedul', 'shamim@Gmail.com', 'gaibandha', '0157100000009'),
(11, 'MD Rashedul', 'shamim@Gmail.com', 'gaibandha', '0157100000009'),
(12, 'MD Rashedul', 'humayramougmail.com', 'Rangpur', '015700000011'),
(13, 'Shagor', 'shagor@yahoo.com', 'Chittagong', '01710000002'),
(14, 'Jillur Rahman', 'jillurrahhman@gmail.com', 'Dhaka', '01538460009'),
(15, 'Jillur Rahman', 'jillurrahhman@gmail.com', 'Dhaka', '01538460009'),
(16, 'Jillur Rahman', 'jillurrahhman@gmail.com', 'Dhaka', '01538460009'),
(17, 'Jillur Rahman', 'jillurrahhman@gmail.com', 'Dhaka', '01538460009'),
(18, 'Jillur Rahman', 'jillurrahhman@gmail.com', 'Dhaka', '01538460009');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
