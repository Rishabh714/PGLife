-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 12:03 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pglife`
--

-- --------------------------------------------------------

--
-- Table structure for table `amenities`
--

CREATE TABLE `amenities` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `type` varchar(30) NOT NULL,
  `icon` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `amenities`
--

INSERT INTO `amenities` (`id`, `name`, `type`, `icon`) VALUES
(1, 'Power Backup', 'Building', 'powerbackup'),
(2, 'Wifi', 'Common Area', 'wifi'),
(3, 'Bed with Mattress', 'Bedroom', 'bed'),
(4, 'Geyser', 'Washroom', 'geyser');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`) VALUES
(3, 'Bangalore'),
(1, 'Delhi'),
(4, 'Hyderabad'),
(2, 'Mumbai');

-- --------------------------------------------------------

--
-- Table structure for table `interested_users_properties`
--

CREATE TABLE `interested_users_properties` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `gender` varchar(10) NOT NULL,
  `rent` int(11) NOT NULL,
  `rating_clean` float NOT NULL,
  `rating_food` float NOT NULL,
  `rating_safety` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `city_id`, `name`, `address`, `description`, `gender`, `rent`, `rating_clean`, `rating_food`, `rating_safety`) VALUES
(1, 1, 'Sample PG Delhi', 'Sample address, Delhi', 'Demo PG listing.', 'male', 8000, 4.2, 3.9, 4.5),
(2, 2, 'Sample PG Mumbai', 'Sample address, Mumbai', 'Demo PG listing.', 'female', 10000, 4, 4.1, 4.6),
(3, 3, 'Sample PG Bengaluru', 'Sample address, Bengaluru', 'Demo PG listing.', 'unisex', 9000, 4.3, 4, 4.2),
(4, 4, 'Sample PG Hyderabad', 'Sample address, Hyderabad', 'Demo PG listing.', 'male', 7500, 3.8, 4.2, 4),
(5, 1, 'Sample PG 2', 'Delhi', 'Demo PG', 'female', 6000, 4, 4, 4),
(6, 2, 'Sample PG 2 Mumbai', 'Mumbai', 'Demo PG', 'male', 7000, 4, 4, 4),
(7, 3, 'Sample PG 2 Bangalore', 'Bangalore', 'Demo PG', 'female', 6500, 4, 4, 4),
(8, 4, 'Sample PG 2 Hyderabad', 'Hyderabad', 'Demo PG', 'unisex', 9500, 4, 4, 4),
(9, 2, 'Sample PG 9', 'Mumbai', 'Demo PG', 'male', 10500, 4, 4, 4),
(10, 3, 'Sample PG 10', 'Bangalore', 'Demo PG', 'female', 6000, 4, 4, 4),
(11, 4, 'Sample PG 11', 'Hyderabad', 'Demo PG', 'unisex', 6500, 4, 4, 4),
(12, 1, 'Sample PG 12', 'Delhi', 'Demo PG', 'male', 7000, 4, 4, 4),
(13, 2, 'Sample PG 13', 'Mumbai', 'Demo PG', 'female', 7500, 4, 4, 4),
(14, 3, 'Sample PG 14', 'Bangalore', 'Demo PG', 'unisex', 8000, 4, 4, 4),
(15, 4, 'Sample PG 15', 'Hyderabad', 'Demo PG', 'male', 8500, 4, 4, 4),
(16, 1, 'Sample PG 16', 'Delhi', 'Demo PG', 'female', 9000, 4, 4, 4),
(17, 2, 'Sample PG 17', 'Mumbai', 'Demo PG', 'unisex', 9500, 4, 4, 4),
(18, 3, 'Sample PG 18', 'Bangalore', 'Demo PG', 'male', 10000, 4, 4, 4),
(19, 4, 'Sample PG 19', 'Hyderabad', 'Demo PG', 'female', 10500, 4, 4, 4),
(20, 1, 'Sample PG 20', 'Delhi', 'Demo PG', 'unisex', 6000, 4, 4, 4),
(21, 2, 'Sample PG 21', 'Mumbai', 'Demo PG', 'male', 6500, 4, 4, 4),
(22, 3, 'Sample PG 22', 'Bangalore', 'Demo PG', 'female', 7000, 4, 4, 4),
(23, 4, 'Sample PG 23', 'Hyderabad', 'Demo PG', 'unisex', 7500, 4, 4, 4),
(24, 1, 'Sample PG 24', 'Delhi', 'Demo PG', 'male', 8000, 4, 4, 4),
(25, 2, 'Sample PG 25', 'Mumbai', 'Demo PG', 'female', 8500, 4, 4, 4),
(26, 3, 'Sample PG 26', 'Bangalore', 'Demo PG', 'unisex', 9000, 4, 4, 4),
(27, 4, 'Sample PG 27', 'Hyderabad', 'Demo PG', 'male', 9500, 4, 4, 4),
(28, 1, 'Sample PG 28', 'Delhi', 'Demo PG', 'female', 10000, 4, 4, 4),
(29, 2, 'Sample PG 29', 'Mumbai', 'Demo PG', 'unisex', 10500, 4, 4, 4),
(30, 3, 'Sample PG 30', 'Bangalore', 'Demo PG', 'male', 6000, 4, 4, 4),
(31, 4, 'Sample PG 31', 'Hyderabad', 'Demo PG', 'female', 6500, 4, 4, 4),
(32, 1, 'Sample PG 32', 'Delhi', 'Demo PG', 'unisex', 7000, 4, 4, 4),
(33, 2, 'Sample PG 33', 'Mumbai', 'Demo PG', 'male', 7500, 4, 4, 4),
(34, 3, 'Sample PG 34', 'Bangalore', 'Demo PG', 'female', 8000, 4, 4, 4),
(35, 4, 'Sample PG 35', 'Hyderabad', 'Demo PG', 'unisex', 8500, 4, 4, 4),
(36, 1, 'Sample PG 36', 'Delhi', 'Demo PG', 'male', 9000, 4, 4, 4),
(37, 2, 'Sample PG 37', 'Mumbai', 'Demo PG', 'female', 9500, 4, 4, 4);

-- --------------------------------------------------------

--
-- Table structure for table `properties_amenities`
--

CREATE TABLE `properties_amenities` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties_amenities`
--

INSERT INTO `properties_amenities` (`id`, `property_id`, `amenity_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 2, 1),
(6, 2, 2),
(7, 2, 3),
(8, 2, 4),
(9, 3, 1),
(10, 3, 2),
(11, 3, 3),
(12, 3, 4),
(13, 4, 1),
(14, 4, 2),
(15, 4, 3),
(16, 4, 4),
(17, 5, 1),
(18, 5, 2),
(19, 5, 3),
(20, 5, 4),
(21, 6, 1),
(22, 6, 2),
(23, 6, 3),
(24, 6, 4),
(25, 7, 1),
(26, 7, 2),
(27, 7, 3),
(28, 7, 4),
(29, 8, 1),
(30, 8, 2),
(31, 8, 3),
(32, 8, 4),
(33, 9, 1),
(34, 9, 2),
(35, 9, 3),
(36, 9, 4),
(37, 10, 1),
(38, 10, 2),
(39, 10, 3),
(40, 10, 4),
(41, 11, 1),
(42, 11, 2),
(43, 11, 3),
(44, 11, 4),
(45, 12, 1),
(46, 12, 2),
(47, 12, 3),
(48, 12, 4),
(49, 13, 1),
(50, 13, 2),
(51, 13, 3),
(52, 13, 4),
(53, 14, 1),
(54, 14, 2),
(55, 14, 3),
(56, 14, 4),
(57, 15, 1),
(58, 15, 2),
(59, 15, 3),
(60, 15, 4),
(61, 16, 1),
(62, 16, 2),
(63, 16, 3),
(64, 16, 4),
(65, 17, 1),
(66, 17, 2),
(67, 17, 3),
(68, 17, 4),
(69, 18, 1),
(70, 18, 2),
(71, 18, 3),
(72, 18, 4),
(73, 19, 1),
(74, 19, 2),
(75, 19, 3),
(76, 19, 4),
(77, 20, 1),
(78, 20, 2),
(79, 20, 3),
(80, 20, 4),
(81, 21, 1),
(82, 21, 2),
(83, 21, 3),
(84, 21, 4),
(85, 22, 1),
(86, 22, 2),
(87, 22, 3),
(88, 22, 4),
(89, 23, 1),
(90, 23, 2),
(91, 23, 3),
(92, 23, 4),
(93, 24, 1),
(94, 24, 2),
(95, 24, 3),
(96, 24, 4),
(97, 25, 1),
(98, 25, 2),
(99, 25, 3),
(100, 25, 4),
(101, 26, 1),
(102, 26, 2),
(103, 26, 3),
(104, 26, 4),
(105, 27, 1),
(106, 27, 2),
(107, 27, 3),
(108, 27, 4),
(109, 28, 1),
(110, 28, 2),
(111, 28, 3),
(112, 28, 4),
(113, 29, 1),
(114, 29, 2),
(115, 29, 3),
(116, 29, 4),
(117, 30, 1),
(118, 30, 2),
(119, 30, 3),
(120, 30, 4),
(121, 31, 1),
(122, 31, 2),
(123, 31, 3),
(124, 31, 4),
(125, 32, 1),
(126, 32, 2),
(127, 32, 3),
(128, 32, 4),
(129, 33, 1),
(130, 33, 2),
(131, 33, 3),
(132, 33, 4),
(133, 34, 1),
(134, 34, 2),
(135, 34, 3),
(136, 34, 4),
(137, 35, 1),
(138, 35, 2),
(139, 35, 3),
(140, 35, 4),
(141, 36, 1),
(142, 36, 2),
(143, 36, 3),
(144, 36, 4),
(145, 37, 1),
(146, 37, 2),
(147, 37, 3),
(148, 37, 4);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `property_id`, `user_name`, `content`) VALUES
(1, 1, 'Demo User', 'Sample review.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(30) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `college_name` varchar(150) NOT NULL,
  `gender` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `amenities`
--
ALTER TABLE `amenities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `interested_users_properties`
--
ALTER TABLE `interested_users_properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `properties_amenities`
--
ALTER TABLE `properties_amenities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `amenities`
--
ALTER TABLE `amenities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `interested_users_properties`
--
ALTER TABLE `interested_users_properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `properties_amenities`
--
ALTER TABLE `properties_amenities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
