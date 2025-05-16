-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2021 at 05:01 PM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 7.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `donetionweb`
--

-- --------------------------------------------------------

--
-- Table structure for table `money2`
--

CREATE TABLE `money2` (
  `id` int(10) UNSIGNED NOT NULL,
  `featured` varchar(50) NOT NULL,
  `titel` varchar(50) NOT NULL,
  `price` varchar(100) NOT NULL,
  `card` varchar(200) NOT NULL,
  `cvv` varchar(10) NOT NULL,
  `month` varchar(20) NOT NULL,
  `year` varchar(20) NOT NULL,
  `active` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `money2`
--

INSERT INTO `money2` (`id`, `featured`, `titel`, `price`, `card`, `cvv`, `month`, `year`, `active`) VALUES
(8, 'MasterCard', 'nimal athukorala', '399.99', '67890', '4567', 'Jul', '2022', 'Yes');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `money2`
--
ALTER TABLE `money2`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `money2`
--
ALTER TABLE `money2`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
