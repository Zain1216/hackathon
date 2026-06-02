-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2025 at 05:38 AM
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
-- Database: `green`
--

-- --------------------------------------------------------

--
-- Table structure for table `charging_sessions`
--

CREATE TABLE `charging_sessions` (
  `id` int(11) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `bay_id` varchar(10) NOT NULL,
  `start_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `end_time` timestamp NULL DEFAULT NULL,
  `energy` decimal(5,2) DEFAULT 0.00,
  `cost` decimal(10,2) DEFAULT 0.00,
  `status` enum('active','completed') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `charging_sessions`
--

INSERT INTO `charging_sessions` (`id`, `user_id`, `bay_id`, `start_time`, `end_time`, `energy`, `cost`, `status`) VALUES
(1, '12345', 'A-03', '2025-11-03 10:55:26', '2025-11-03 12:58:52', -38.11, -747.11, 'completed'),
(2, '67890', 'B-02', '2025-11-03 10:35:26', NULL, 1.50, 30.00, 'active'),
(3, '12345', 'A-05', '2025-11-03 12:59:12', '2025-11-03 12:59:29', -79.91, -1598.11, 'completed'),
(4, '12345', 'A-01', '2025-11-03 12:59:46', '2025-11-03 12:59:52', -79.97, -1599.33, 'completed'),
(5, '12345', 'A-03', '2025-11-03 13:06:24', '2025-11-03 13:06:30', -79.97, -1599.33, 'completed'),
(6, '12345', 'A-01', '2025-11-03 13:48:18', '2025-11-03 13:48:35', -79.91, -1598.11, 'completed'),
(7, '12345', 'A-03', '2025-11-03 13:54:08', '2025-11-03 13:54:14', -79.97, -1599.33, 'completed'),
(8, '12345', 'A-03', '2025-11-03 13:54:31', '2025-11-03 14:00:56', -77.86, -1557.22, 'completed'),
(9, '12345', 'A-03', '2025-11-03 14:01:18', '2025-11-03 14:02:13', -79.69, -1593.89, 'completed'),
(10, '12345', 'A-01', '2025-11-03 14:02:29', '2025-11-03 14:04:44', -79.25, -1585.00, 'completed'),
(11, '12345', 'A-03', '2025-11-03 14:04:52', '2025-11-03 14:06:41', -79.39, -1587.89, 'completed'),
(12, '12345', 'A-03', '2025-11-03 14:10:04', '2025-11-03 14:10:07', -79.98, -1599.67, 'completed'),
(13, '12345', 'A-03', '2025-11-03 14:11:41', '2025-11-03 14:11:45', -79.98, -1599.56, 'completed'),
(14, '12345', 'A-03', '2025-11-03 14:13:00', '2025-11-03 14:13:07', -79.96, -1599.22, 'completed'),
(15, '12345', 'A-03', '2025-11-03 14:13:59', '2025-11-03 14:22:03', -77.31, -1546.22, 'completed'),
(16, '12345', 'A-03', '2025-11-03 14:22:23', '2025-11-03 14:24:43', -79.22, -1584.44, 'completed'),
(17, '12345', 'A-03', '2025-11-03 14:24:57', '2025-11-03 14:48:38', -72.11, -1442.11, 'completed'),
(18, '12345', 'A-03', '2025-11-03 14:50:27', '2025-11-03 14:52:36', -79.28, -1585.67, 'completed'),
(19, '12345', 'A-03', '2025-11-03 14:54:36', '2025-11-03 15:03:59', -76.87, -1537.44, 'completed'),
(20, '12345', 'A-01', '2025-11-03 15:04:16', '2025-11-03 15:06:42', -79.19, -1583.78, 'completed'),
(21, '12345', 'A-01', '2025-11-03 15:06:56', '2025-11-03 15:08:37', -79.44, -1588.78, 'completed'),
(22, '12345', 'A-03', '2025-11-03 15:08:52', '2025-11-03 15:10:22', -79.50, -1590.00, 'completed'),
(23, '12345', 'A-03', '2025-11-03 15:10:35', '2025-11-03 15:26:31', -74.69, -1493.78, 'completed'),
(24, '12345', 'A-01', '2025-11-03 15:26:50', '2025-11-03 15:27:20', -79.83, -1596.67, 'completed'),
(25, '12345', 'A-03', '2025-11-03 15:28:44', '2025-11-03 15:28:45', -79.99, -1599.89, 'completed'),
(26, '12345', 'A-03', '2025-11-03 15:28:56', '2025-11-03 15:28:57', -79.99, -1599.89, 'completed'),
(27, '12345', 'A-03', '2025-11-03 15:29:45', '2025-11-03 15:31:41', -79.36, -1587.11, 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `parking_bays`
--

CREATE TABLE `parking_bays` (
  `id` varchar(10) NOT NULL,
  `status` enum('available','charging','unavailable','reserved') DEFAULT 'available',
  `user_id` varchar(20) DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parking_bays`
--

INSERT INTO `parking_bays` (`id`, `status`, `user_id`, `last_updated`) VALUES
('A-01', 'available', NULL, '2025-11-03 15:27:20'),
('A-02', 'charging', NULL, '2025-11-03 11:05:26'),
('A-03', 'available', NULL, '2025-11-03 15:31:41'),
('A-04', 'unavailable', NULL, '2025-11-03 11:05:26'),
('A-05', 'available', NULL, '2025-11-03 12:59:29'),
('A-06', 'charging', NULL, '2025-11-03 11:05:26'),
('B-01', 'available', NULL, '2025-11-03 11:05:26'),
('B-02', 'available', '67890', '2025-11-03 11:05:26'),
('B-03', 'charging', NULL, '2025-11-03 11:05:26'),
('B-04', 'available', NULL, '2025-11-03 11:05:26'),
('B-05', 'unavailable', NULL, '2025-11-03 11:05:26'),
('B-06', 'available', NULL, '2025-11-03 11:05:26'),
('C-01', 'charging', NULL, '2025-11-03 11:05:26'),
('C-02', 'available', NULL, '2025-11-03 11:05:26'),
('C-03', 'available', NULL, '2025-11-03 11:05:26'),
('C-04', 'charging', NULL, '2025-11-03 11:05:26'),
('C-05', 'available', NULL, '2025-11-03 11:05:26'),
('C-06', 'available', NULL, '2025-11-03 11:05:26');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `type` enum('credit','debit') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `type`, `amount`, `description`, `date`) VALUES
(1, '12345', 'credit', 500.00, 'Top Up (Online)', '2023-10-29 05:00:00'),
(2, '12345', 'debit', 50.00, 'Charge at Bay C-01', '2023-10-28 09:00:00'),
(3, '67890', 'debit', 75.00, 'Charge at Bay B-02', '2023-10-30 04:00:00'),
(4, '67890', 'debit', 75.00, 'Charge at Bay A-01', '2023-10-29 11:00:00'),
(5, '12345', 'debit', 10.00, 'Reservation fee for bay A-01', '2025-11-03 12:15:09'),
(6, '12345', 'debit', 10.00, 'Reservation fee for bay A-05', '2025-11-03 12:55:14'),
(7, '12345', 'debit', -747.11, 'Charging at bay A-03', '2025-11-03 12:58:52'),
(8, '12345', 'debit', -1598.11, 'Charging at bay A-05', '2025-11-03 12:59:29'),
(9, '12345', 'debit', -1599.33, 'Charging at bay A-01', '2025-11-03 12:59:52'),
(10, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 13:06:20'),
(11, '12345', 'debit', -1599.33, 'Charging at bay A-03', '2025-11-03 13:06:30'),
(12, '12345', 'debit', 10.00, 'Reservation fee for bay A-01', '2025-11-03 13:48:12'),
(13, '12345', 'debit', -1598.11, 'Charging at bay A-01', '2025-11-03 13:48:35'),
(14, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 13:54:02'),
(15, '12345', 'debit', -1599.33, 'Charging at bay A-03', '2025-11-03 13:54:14'),
(16, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 13:54:24'),
(17, '12345', 'debit', -1557.22, 'Charging at bay A-03', '2025-11-03 14:00:56'),
(18, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:01:12'),
(19, '12345', 'debit', -1593.89, 'Charging at bay A-03', '2025-11-03 14:02:13'),
(20, '12345', 'debit', 10.00, 'Reservation fee for bay A-01', '2025-11-03 14:02:24'),
(21, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:04:38'),
(22, '12345', 'debit', -1585.00, 'Charging at bay A-01', '2025-11-03 14:04:44'),
(23, '12345', 'debit', -1587.89, 'Charging at bay A-03', '2025-11-03 14:06:41'),
(24, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:09:59'),
(25, '12345', 'debit', -1599.67, 'Charging at bay A-03', '2025-11-03 14:10:07'),
(26, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:11:36'),
(27, '12345', 'debit', -1599.56, 'Charging at bay A-03', '2025-11-03 14:11:45'),
(28, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:12:56'),
(29, '12345', 'debit', -1599.22, 'Charging at bay A-03', '2025-11-03 14:13:07'),
(30, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:13:54'),
(31, '12345', 'debit', -1546.22, 'Charging at bay A-03', '2025-11-03 14:22:03'),
(32, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:22:19'),
(33, '12345', 'debit', -1584.44, 'Charging at bay A-03', '2025-11-03 14:24:43'),
(34, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:24:52'),
(35, '12345', 'debit', -1442.11, 'Charging at bay A-03', '2025-11-03 14:48:38'),
(36, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:50:23'),
(37, '12345', 'debit', -1585.67, 'Charging at bay A-03', '2025-11-03 14:52:36'),
(38, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 14:54:31'),
(39, '12345', 'debit', -1537.44, 'Charging at bay A-03', '2025-11-03 15:03:59'),
(40, '12345', 'debit', 10.00, 'Reservation fee for bay A-01', '2025-11-03 15:04:11'),
(41, '12345', 'debit', -1583.78, 'Charging at bay A-01', '2025-11-03 15:06:42'),
(42, '12345', 'debit', 10.00, 'Reservation fee for bay A-01', '2025-11-03 15:06:52'),
(43, '12345', 'debit', -1588.78, 'Charging at bay A-01', '2025-11-03 15:08:37'),
(44, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 15:08:48'),
(45, '12345', 'debit', -1590.00, 'Charging at bay A-03', '2025-11-03 15:10:22'),
(46, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 15:10:32'),
(47, '12345', 'debit', -1493.78, 'Charging at bay A-03', '2025-11-03 15:26:31'),
(48, '12345', 'debit', 10.00, 'Reservation fee for bay A-01', '2025-11-03 15:26:48'),
(49, '12345', 'debit', -1596.67, 'Charging at bay A-01', '2025-11-03 15:27:20'),
(50, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 15:28:40'),
(51, '12345', 'debit', -1599.89, 'Charging at bay A-03', '2025-11-03 15:28:45'),
(52, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 15:28:53'),
(53, '12345', 'debit', -1599.89, 'Charging at bay A-03', '2025-11-03 15:28:57'),
(54, '12345', 'debit', 10.00, 'Reservation fee for bay A-03', '2025-11-03 15:29:42'),
(55, '12345', 'debit', -1587.11, 'Charging at bay A-03', '2025-11-03 15:31:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `balance` decimal(10,2) DEFAULT 0.00,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `display_name` varchar(100) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `password`, `balance`, `email`, `created_at`, `display_name`, `profile_image`, `updated_at`) VALUES
('12345', 'zain', '$2y$10$3TolVk3XrXy3y4NKLrTMh.b15YacTM8fCJPnb/Lohsm1Y5Tfeo1ni', 40449.55, 'ali@example.com', '2025-11-03 11:05:26', '', 'profile_69089ad7d07780.74003173.jpeg', '2025-11-03 15:31:41'),
('67890', 'yousuf', '$2y$10$9f1iQ7aM8qS/98tqPu8R7eATsRes/6GWqZJOSfNiz47Cr3ZarRMOS', -150.00, 'yousuf@example.com', '2025-11-03 11:05:26', NULL, NULL, '2025-11-03 12:40:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `charging_sessions`
--
ALTER TABLE `charging_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `bay_id` (`bay_id`);

--
-- Indexes for table `parking_bays`
--
ALTER TABLE `parking_bays`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `charging_sessions`
--
ALTER TABLE `charging_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `charging_sessions`
--
ALTER TABLE `charging_sessions`
  ADD CONSTRAINT `charging_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `charging_sessions_ibfk_2` FOREIGN KEY (`bay_id`) REFERENCES `parking_bays` (`id`);

--
-- Constraints for table `parking_bays`
--
ALTER TABLE `parking_bays`
  ADD CONSTRAINT `parking_bays_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
