-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 10, 2026 at 02:42 AM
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
-- Database: `rolsa_technologies`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `appointment_type` enum('installation','maintenance') NOT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` time NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `appointment_type`, `preferred_date`, `preferred_time`, `notes`, `status`, `created_at`) VALUES
(1, 1, 'installation', '2026-02-27', '18:05:00', 'YEs', 'pending', '2026-02-10 00:03:10'),
(2, 1, 'installation', '2026-02-27', '18:05:00', 'YEs', 'pending', '2026-02-10 00:05:17'),
(3, 1, 'installation', '2026-02-11', '15:00:00', '4trw', 'pending', '2026-02-10 00:09:07');

-- --------------------------------------------------------

--
-- Table structure for table `carbon_footprint_results`
--

CREATE TABLE `carbon_footprint_results` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `week_start_date` date NOT NULL,
  `electricity_kwh` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gas_kwh` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vehicle_km` decimal(10,2) NOT NULL DEFAULT 0.00,
  `result_kgco2e` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carbon_footprint_results`
--

INSERT INTO `carbon_footprint_results` (`id`, `user_id`, `week_start_date`, `electricity_kwh`, `gas_kwh`, `vehicle_km`, `result_kgco2e`, `created_at`) VALUES
(1, 1, '2026-02-16', 0.02, 0.04, 0.04, 0.00, '2026-02-10 00:48:43');

-- --------------------------------------------------------

--
-- Table structure for table `energy_usage`
--

CREATE TABLE `energy_usage` (
  `ID` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `energy_input` decimal(10,2) NOT NULL,
  `energy_output` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `energy_usage`
--

INSERT INTO `energy_usage` (`ID`, `user_id`, `date`, `energy_input`, `energy_output`) VALUES
(1, 1, '2026-02-12', 0.06, 0.03),
(2, 1, '2026-02-13', 0.12, 0.10);

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `content` varchar(500) NOT NULL,
  `notice_date` datetime NOT NULL DEFAULT current_timestamp(),
  `type` enum('New','Important','Maintenance','Tip') NOT NULL,
  `posted_by` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `content`, `notice_date`, `type`, `posted_by`) VALUES
(1, 'Mainenance Scheduled', 'Maintenance has be scheduled for the 19th to the 20th. \r\n\r\n9am-10am UTC', '2026-02-09 00:00:00', 'Maintenance', 1);

-- --------------------------------------------------------

--
-- Table structure for table `support_queries`
--

CREATE TABLE `support_queries` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `subject` varchar(120) NOT NULL,
  `message` varchar(500) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'open',
  `response_text` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `responded_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `ID` int(10) UNSIGNED NOT NULL,
  `First_Name` varchar(100) NOT NULL,
  `Last_Name` varchar(100) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password_Hash` varchar(255) NOT NULL,
  `Date_Created` int(10) UNSIGNED NOT NULL,
  `is_admin` tinyint(1) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID`, `First_Name`, `Last_Name`, `Email`, `Password_Hash`, `Date_Created`, `is_admin`) VALUES
(1, 'Harvey', 'White', 'harvey.hw.white2007@gmail.com', '$2y$10$6evLp0ussSztvMIo1ak6aO07S.CNlAnJQkPmAu9KvyORzU49.wBlu', 1770509911, 1),
(2, 'Harvey', 'White', 'notjustgood2007@gmail.com', '$2y$10$be.nEJqBAAwrL513pyFoue8u5H1WBKXAEHIrXapuFKZbY0DjsdhUu', 1770509933, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_appointments_user` (`user_id`);

--
-- Indexes for table `carbon_footprint_results`
--
ALTER TABLE `carbon_footprint_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_carbon_user_week` (`user_id`,`week_start_date`);

--
-- Indexes for table `energy_usage`
--
ALTER TABLE `energy_usage`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `idx_energy_user_date` (`user_id`,`date`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notices_user` (`posted_by`);

--
-- Indexes for table `support_queries`
--
ALTER TABLE `support_queries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_support_queries_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `uq_users_email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `carbon_footprint_results`
--
ALTER TABLE `carbon_footprint_results`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `energy_usage`
--
ALTER TABLE `energy_usage`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `support_queries`
--
ALTER TABLE `support_queries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_appointments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `carbon_footprint_results`
--
ALTER TABLE `carbon_footprint_results`
  ADD CONSTRAINT `fk_carbon_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`ID`) ON DELETE CASCADE;

--
-- Constraints for table `energy_usage`
--
ALTER TABLE `energy_usage`
  ADD CONSTRAINT `fk_energy_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notices`
--
ALTER TABLE `notices`
  ADD CONSTRAINT `fk_notices_user` FOREIGN KEY (`posted_by`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `support_queries`
--
ALTER TABLE `support_queries`
  ADD CONSTRAINT `fk_support_queries_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
