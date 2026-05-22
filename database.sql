-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql
-- Generation Time: Jan 18, 2026 at 10:35 AM
-- Server version: 12.0.2-MariaDB-ubu2404
-- PHP Version: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `developmentdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `technician_id` int(11) DEFAULT NULL,
  `service_id` int(11) NOT NULL,
  `device_type` varchar(120) NOT NULL,
  `device_model` varchar(150) DEFAULT NULL,
  `issue_text` text NOT NULL,
  `appointment_time` datetime NOT NULL,
  `status` enum('pending','approved','rejected','in_progress','ready','completed','cancelled') NOT NULL DEFAULT 'pending',
  `admin_note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `technician_id`, `service_id`, `device_type`, `device_model`, `issue_text`, `appointment_time`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
(3, 6, 8, 2, 'computer', '', 'edfr', '2026-01-01 21:54:00', 'completed', NULL, '2026-01-16 18:54:49', '2026-01-17 17:36:26'),
(4, 7, NULL, 2, 'mobile', '', 'k', '2026-01-16 10:58:00', 'rejected', 'Cancelled by customer', '2026-01-16 18:56:04', '2026-01-17 17:28:02'),
(5, 7, NULL, 2, 'computer', '', 'fg', '2026-02-08 10:49:00', 'pending', NULL, '2026-01-17 17:47:54', '2026-01-17 17:48:10'),
(6, 7, 8, 2, 'c', 'd', 'd', '2025-12-29 02:18:00', 'rejected', '', '2026-01-18 09:18:35', '2026-01-18 10:32:47');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `estimated_minutes` int(11) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `estimated_minutes`, `active`) VALUES
(1, 'Screen Repair', 'Fix cracked or unresponsive screens', NULL, 1),
(2, 'Battery Replacement', 'Replace battery and test charging', NULL, 1),
(3, 'Water Damage Check', 'Inspect and clean water damage', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `surname` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `role` enum('client','technician','admin') NOT NULL DEFAULT 'client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `surname`, `email`, `password_hash`, `date_of_birth`, `role`) VALUES
(6, 'Hamza', '', 'hamzasultan610@gmail.com', '$2y$12$9uylasMo85DybZYqG.GR7uNz6hIkFwoynjET/M1yptQ9qaktchvD.', NULL, 'admin'),
(7, 'John Smith', '', 'johnsmith@gmail.com', '$2y$12$K94E9Kz/x8xL4w6sETWA9e.NLBdItf4/1GCcF8nE1LWenb87b6ryu', NULL, 'client'),
(8, 'Ling', 'tian', 'ling@gmail.com', '$2y$12$.0jxrEaoZi6HHS8zVvKDKOVexYnrET58/WYIpacTBKykNLHs7i4JW', '1900-01-01', 'technician');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_appointments_user` (`user_id`),
  ADD KEY `fk_appointments_service` (`service_id`),
  ADD KEY `idx_appointments_time` (`appointment_time`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_appointments_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`),
  ADD CONSTRAINT `fk_appointments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- --------------------------------------------------------
-- Feature additions
-- --------------------------------------------------------

ALTER TABLE `appointments` ADD COLUMN IF NOT EXISTS `photo_path` VARCHAR(255) NULL AFTER `issue_text`;

ALTER TABLE `appointments` ADD COLUMN IF NOT EXISTS `tracking_token` VARCHAR(64) NULL AFTER `admin_note`;

CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `appointment_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `body` TEXT NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_messages_appointment` (`appointment_id`),
  CONSTRAINT `fk_messages_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`),
  CONSTRAINT `fk_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
