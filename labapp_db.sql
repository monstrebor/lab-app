-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 20, 2026 at 05:37 PM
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
-- Database: `labapp`
--

-- --------------------------------------------------------

--
-- Table structure for table `borrow_requests`
--

CREATE TABLE `borrow_requests` (
  `id` int(11) NOT NULL,
  `borrower_id` int(11) DEFAULT NULL,
  `equipment_id` int(11) DEFAULT NULL,
  `date_borrowed` date NOT NULL,
  `date_returned` date DEFAULT NULL,
  `status` enum('pending','approved','returned','overdue') NOT NULL DEFAULT 'pending',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_requests`
--

INSERT INTO `borrow_requests` (`id`, `borrower_id`, `equipment_id`, `date_borrowed`, `date_returned`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-02-20', '2026-02-22', 'pending', 1, '2026-02-20 13:46:28', '2026-02-20 15:45:45'),
(2, 2, 2, '2026-02-19', '2026-02-21', 'pending', 1, '2026-02-20 13:46:28', '2026-02-20 15:45:48'),
(3, 3, 3, '2026-02-18', '2026-02-20', 'pending', 1, '2026-02-20 13:46:28', '2026-02-20 15:45:50'),
(4, 4, 4, '2026-02-17', '2026-02-19', 'pending', 1, '2026-02-20 13:46:28', '2026-02-20 15:45:55'),
(5, 5, 5, '2026-02-16', '2026-02-18', 'pending', 1, '2026-02-20 13:46:28', '2026-02-20 15:46:00');

-- --------------------------------------------------------

--
-- Table structure for table `equipments`
--

CREATE TABLE `equipments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `laboratory_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipments`
--

INSERT INTO `equipments` (`id`, `name`, `quantity`, `laboratory_id`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Fingerprint Scanner', 3, 1, 1, '2026-02-20 13:46:11', '2026-02-20 15:44:57'),
(2, 'Crime Scene Kit', 5, 1, 1, '2026-02-20 13:46:11', '2026-02-20 15:45:02'),
(3, 'Police Radio', 2, 1, 1, '2026-02-20 13:46:11', '2026-02-20 15:45:06'),
(4, 'Forensic Microscope', 2, 1, 1, '2026-02-20 13:46:11', '2026-02-20 15:45:09'),
(5, 'Fingerprint Powder', 10, 1, 1, '2026-02-20 13:46:11', '2026-02-20 15:45:13'),
(56, 'Magnetic Field Sensor', 5, 2, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(57, 'Thermometer', 8, 2, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(58, 'Oscilloscope', 4, 2, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(59, 'Rods and Ramps', 6, 2, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(60, 'Electromagnetic Coils', 3, 2, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(61, 'Cognitive Testing Kit', 4, 3, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(62, 'Brainwave Monitoring Headset', 5, 3, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(63, 'Survey Software', 3, 3, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(64, 'Stress Ball', 15, 3, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(65, 'Reaction Timer', 6, 3, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(66, 'Blender', 3, 4, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(67, 'Microwave Oven', 2, 4, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(68, 'Sewing Machine', 4, 4, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(69, 'Cooking Pots', 10, 4, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(70, 'Cutlery Set', 20, 4, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(71, 'Desktop Computer', 10, 5, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(72, 'Laptop', 5, 5, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(73, 'Server Rack', 2, 5, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(74, 'Router', 4, 5, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11'),
(75, 'Projector', 3, 5, 1, '2026-02-20 13:46:11', '2026-02-20 13:46:11');

-- --------------------------------------------------------

--
-- Table structure for table `equipment_reports`
--

CREATE TABLE `equipment_reports` (
  `id` int(11) NOT NULL,
  `equipment_id` int(11) DEFAULT NULL,
  `reported_by` int(11) NOT NULL,
  `date_reported` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `report_type` enum('maintenance','damaged') NOT NULL DEFAULT 'maintenance'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment_reports`
--

INSERT INTO `equipment_reports` (`id`, `equipment_id`, `reported_by`, `date_reported`, `created_by`, `created_at`, `updated_at`, `report_type`) VALUES
(11, 1, 1, '2026-02-20 13:50:01', 1, '2026-02-20 13:50:01', '2026-02-20 15:46:09', 'maintenance'),
(12, 2, 1, '2026-02-20 13:50:01', 1, '2026-02-20 13:50:01', '2026-02-20 15:46:14', 'damaged'),
(13, 3, 1, '2026-02-20 13:50:01', 1, '2026-02-20 13:50:01', '2026-02-20 15:46:17', 'maintenance'),
(14, 4, 1, '2026-02-20 13:50:01', 1, '2026-02-20 13:50:01', '2026-02-20 15:46:20', 'damaged'),
(15, 5, 1, '2026-02-20 13:50:01', 1, '2026-02-20 13:50:01', '2026-02-20 15:46:23', 'maintenance');

-- --------------------------------------------------------

--
-- Table structure for table `laboratories`
--

CREATE TABLE `laboratories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `assigned_user_id` int(11) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive','under maintenance') DEFAULT 'active',
  `availability` tinyint(1) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laboratories`
--

INSERT INTO `laboratories` (`id`, `name`, `assigned_user_id`, `location`, `capacity`, `description`, `status`, `availability`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'CRIM Lab', 1, 'Building A, Room 101', 30, 'Laboratory for criminology students, featuring investigation tools and crime scene setups.', 'active', 1, 1, '2026-02-20 13:42:02', '2026-02-20 15:43:55'),
(2, 'Physics Lab', 2, 'Building B, Room 202', 25, 'Physics lab for experiments in mechanics, electromagnetism, and thermodynamics.', 'active', 1, 1, '2026-02-20 13:42:02', '2026-02-20 15:43:59'),
(3, 'Psychology Lab', 3, 'Building C, Room 303', 20, 'Psychology lab for psychological assessments, behavior studies, and experiments.', 'active', 1, 1, '2026-02-20 13:42:02', '2026-02-20 15:44:06'),
(4, 'HE Lab', 4, 'Building D, Room 404', 15, 'Home economics lab with kitchen setups, sewing stations, and culinary equipment.', 'active', 1, 1, '2026-02-20 13:42:02', '2026-02-20 15:44:09'),
(5, 'IT Lab', 5, 'Building E, Room 505', 40, 'IT lab with computers and software tools for programming and IT-related tasks.', 'active', 1, 1, '2026-02-20 13:42:02', '2026-02-20 15:44:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `isNew` tinyint(1) DEFAULT 0,
  `isAdmin` tinyint(1) DEFAULT 0,
  `isActive` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `isNew`, `isAdmin`, `isActive`, `created_at`, `reset_token`, `reset_expires`) VALUES
(1, 'Justin Hereda', 'r@gmail.com', '$2y$10$fMGCg6aurb7c8TVxMgr1TOv9tNoPJsIxENWzyqbehO.ailZVilk.m', 1, 1, 1, '2026-01-03 10:31:11', NULL, NULL),
(2, 'Carl James Langres', 'monstreborvinsmoke025@gmail.com', '$2y$10$./VwBMBVY8U8/kxdbFawaOXCc7SBJbBHRVFc2i.0ZRQ1u5tv8ghq2', 0, 1, 1, '2026-01-10 12:26:26', NULL, NULL),
(3, 'Aika Yumeno', 'itoayakingpangalan@gmail.com', '$2y$10$25PxzP6/wmHu1pRhJBSwq.rbI4atMsH2nzywSJIugT8HkHF1YejQe', 0, 1, 1, '2026-01-14 02:23:09', NULL, NULL),
(4, 'Robert Janssen T. Campos', 'rohoh59030@mustaer.com', '$2y$10$umcNH/Mmh2341qnS6tK4bOGexcLpxEmiG1INT/9xucHXAvJ/rlBIi', 0, 0, 1, '2026-01-19 14:54:11', NULL, NULL),
(5, 'Albert Camus', 'slypoyrporjzfglpbw@xfavaj.com', '$2y$10$ZLR8CXbMDIkebITmEEmjN.xgNkoUr18dpxNgYgbZDzR7QZ7bjOipa', 0, 0, 1, '2026-02-01 09:45:11', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `equipments`
--
ALTER TABLE `equipments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laboratory_id` (`laboratory_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `equipment_reports`
--
ALTER TABLE `equipment_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reported_by` (`reported_by`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `equipment_reports_ibfk_3` (`equipment_id`);

--
-- Indexes for table `laboratories`
--
ALTER TABLE `laboratories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `laboratories_ibfk_2` (`assigned_user_id`);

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
-- AUTO_INCREMENT for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `equipments`
--
ALTER TABLE `equipments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `equipment_reports`
--
ALTER TABLE `equipment_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `laboratories`
--
ALTER TABLE `laboratories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD CONSTRAINT `borrow_requests_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `equipments`
--
ALTER TABLE `equipments`
  ADD CONSTRAINT `equipments_ibfk_1` FOREIGN KEY (`laboratory_id`) REFERENCES `laboratories` (`id`),
  ADD CONSTRAINT `equipments_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `equipment_reports`
--
ALTER TABLE `equipment_reports`
  ADD CONSTRAINT `equipment_reports_ibfk_1` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `equipment_reports_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `equipment_reports_ibfk_3` FOREIGN KEY (`equipment_id`) REFERENCES `equipments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `laboratories`
--
ALTER TABLE `laboratories`
  ADD CONSTRAINT `laboratories_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `laboratories_ibfk_2` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
