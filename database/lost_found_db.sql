-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 31 أكتوبر 2025 الساعة 14:56
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lost_found_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `found_items`
--

CREATE TABLE `found_items` (
  `id` int(11) NOT NULL,
  `reference_id` varchar(30) NOT NULL,
  `reporter_name` varchar(100) DEFAULT NULL,
  `reporter_contact` varchar(100) DEFAULT NULL,
  `item_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `color` varchar(30) DEFAULT NULL,
  `location_found` varchar(100) NOT NULL,
  `date_found` date NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('New','Reviewed','Matched','Delivered','Archived') DEFAULT 'New',
  `staff_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `found_items`
--

INSERT INTO `found_items` (`id`, `reference_id`, `reporter_name`, `reporter_contact`, `item_type`, `description`, `color`, `location_found`, `date_found`, `image_path`, `status`, `staff_id`, `created_at`, `updated_at`) VALUES
(1, 'FND-2025-00001', 'Sara', 'sara@gmail.com', 'Bag/Luggage', 'found it', 'Black', 'Arrival Gate', '2025-10-29', 'assets/images/found/FND-2025-00001.png', 'Archived', 2, '2025-10-31 13:39:13', '2025-10-31 13:43:44');

-- --------------------------------------------------------

--
-- بنية الجدول `lost_items`
--

CREATE TABLE `lost_items` (
  `id` int(11) NOT NULL,
  `reference_id` varchar(30) NOT NULL,
  `passenger_name` varchar(100) NOT NULL,
  `passenger_email` varchar(100) NOT NULL,
  `passenger_phone` varchar(20) DEFAULT NULL,
  `flight_number` varchar(10) DEFAULT NULL,
  `item_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `color` varchar(30) DEFAULT NULL,
  `location_lost` varchar(100) DEFAULT NULL,
  `date_lost` date NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Under Review','Found','Ready for Pickup','Closed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `lost_items`
--

INSERT INTO `lost_items` (`id`, `reference_id`, `passenger_name`, `passenger_email`, `passenger_phone`, `flight_number`, `item_type`, `description`, `color`, `location_lost`, `date_lost`, `image_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 'LST-2025-00001', 'Mohammed Al-anzi', 'mohammed.alanzi@gmail.com', '699555555', 'EK201', 'Bag/Luggage', 'There are cloths, and some important things.', 'Black', 'Arrival Gate', '2025-10-14', 'assets/images/lost/LST-2025-00001.png', 'Found', '2025-10-31 13:29:40', '2025-10-31 13:37:38');

-- --------------------------------------------------------

--
-- بنية الجدول `matches`
--

CREATE TABLE `matches` (
  `id` int(11) NOT NULL,
  `lost_item_id` int(11) NOT NULL,
  `found_item_id` int(11) NOT NULL,
  `match_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `match_status` enum('Pending Verification','Verified','Item Delivered') DEFAULT 'Pending Verification',
  `staff_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('accent_color', '#4cb0bd'),
('airport_name', 'Hail Airport'),
('primary_color', '#5c9bd6');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `full_name`, `email`, `phone`, `created_at`) VALUES
(1, 'admin', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'admin', 'System Administrator', 'admin@airport.com', NULL, '2025-10-31 13:20:12'),
(2, 'staff1', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'staff', 'Ahmed Ali', 'ahmed.ali@airport.com', NULL, '2025-10-31 13:20:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `found_items`
--
ALTER TABLE `found_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference_id` (`reference_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference_id` (`reference_id`);

--
-- Indexes for table `matches`
--
ALTER TABLE `matches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_match` (`lost_item_id`,`found_item_id`),
  ADD KEY `found_item_id` (`found_item_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `matches`
--
ALTER TABLE `matches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `found_items`
--
ALTER TABLE `found_items`
  ADD CONSTRAINT `found_items_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `matches`
--
ALTER TABLE `matches`
  ADD CONSTRAINT `matches_ibfk_1` FOREIGN KEY (`lost_item_id`) REFERENCES `lost_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `matches_ibfk_2` FOREIGN KEY (`found_item_id`) REFERENCES `found_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `matches_ibfk_3` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
