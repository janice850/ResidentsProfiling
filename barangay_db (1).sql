-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2026 at 08:57 AM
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
-- Database: `barangay_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `activity_name` varchar(255) NOT NULL,
  `activity_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `activity_name`, `activity_date`, `description`, `created_at`) VALUES
(1, 'TUPAD', '2026-08-09', 'uw23', '2026-05-04 12:46:42');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `activity_id` int(11) NOT NULL,
  `resident_id` int(11) NOT NULL,
  `status` varchar(50) DEFAULT 'Received',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `activity_participants`
--

CREATE TABLE `activity_participants` (
  `id` int(11) NOT NULL,
  `activity_id` int(11) NOT NULL,
  `resident_id` int(11) NOT NULL,
  `household_no` varchar(50) DEFAULT NULL,
  `status` enum('Pending','Received') DEFAULT 'Received',
  `received_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_participants`
--

INSERT INTO `activity_participants` (`id`, `activity_id`, `resident_id`, `household_no`, `status`, `received_at`) VALUES
(1, 1, 65, NULL, 'Received', '2026-05-13 01:25:12'),
(2, 1, 66, NULL, 'Received', '2026-05-13 01:25:30'),
(3, 1, 71, NULL, 'Received', '2026-05-13 01:25:33'),
(4, 1, 68, NULL, 'Received', '2026-05-13 01:25:34'),
(5, 1, 72, NULL, 'Received', '2026-05-13 01:31:18');

-- --------------------------------------------------------

--
-- Table structure for table `community_activities`
--

CREATE TABLE `community_activities` (
  `id` int(11) NOT NULL,
  `activity_name` varchar(255) NOT NULL,
  `activity_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `beneficiaries_count` int(11) DEFAULT 0,
  `status` enum('Upcoming','Ongoing','Completed') DEFAULT 'Upcoming',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `households`
--

CREATE TABLE `households` (
  `id` int(11) NOT NULL,
  `household_no` varchar(50) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `purok` varchar(50) DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `head_of_family` varchar(100) NOT NULL,
  `members` int(11) NOT NULL,
  `survey_date` date NOT NULL,
  `house_type` varchar(50) NOT NULL,
  `electricity` varchar(10) NOT NULL,
  `toilet` varchar(50) NOT NULL,
  `vulnerability` varchar(50) NOT NULL,
  `water` varchar(100) NOT NULL,
  `house` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `households`
--

INSERT INTO `households` (`id`, `household_no`, `address`, `purok`, `registration_date`, `status`, `head_of_family`, `members`, `survey_date`, `house_type`, `electricity`, `toilet`, `vulnerability`, `water`, `house`) VALUES
(101, '643284', 'Lot 1, Block 6', 'Maya', '2026-05-04 15:11:30', 'Active', '', 0, '2026-05-04', 'Concrete', 'Yes', 'Flushed', 'Flood', 'Metro Dumaguete City Water District', 'Owned'),
(102, '47347', 'Block 6, Lot 3', 'Salampati', '2026-05-04 15:13:01', 'Active', '', 0, '2026-05-04', 'Concrete', 'Yes', 'Flushed', 'Flood', 'Metro Dumaguete City Water District', 'Owned'),
(103, '534', '34243', 'Tikling', '2026-05-04 15:31:16', 'Active', '', 0, '2026-05-04', 'Concrete', 'Yes', 'Flushed', 'Flood', 'Metro Dumaguete City Water District', 'Owned'),
(104, '324', 'Lot 1, Block 5', 'Perico', '2026-05-04 15:37:37', 'Active', '', 0, '2026-05-04', 'Concrete', 'Yes', 'Flushed', 'Flood', 'Metro Dumaguete City Water District', 'Owned'),
(105, '3432', 'Purok Maya,fdh', 'Perico', '2026-05-04 15:39:38', 'Active', '', 0, '2026-05-04', 'Concrete', 'Yes', 'Flushed', 'Flood', 'Metro Dumaguete City Water District', 'Owned'),
(106, '453444', 'Lot 1, Block 5', 'Tikling', '2026-05-04 15:41:28', 'Active', '', 0, '2026-05-04', 'Concrete', 'Yes', 'Flushed', 'Flood', 'Metro Dumaguete City Water District', 'Owned'),
(107, '34232', 'Block 6, Lot 3', 'Punay', '2026-05-04 15:44:02', 'Active', '', 0, '2026-05-04', 'Concrete', 'Yes', 'Flushed', 'Flood', 'Metro Dumaguete City Water District', 'Owned');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `id` int(11) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `employment_status` varchar(50) DEFAULT NULL,
  `civil_status` varchar(50) DEFAULT NULL,
  `education` varchar(100) DEFAULT NULL,
  `purok` varchar(50) DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_4ps` tinyint(1) DEFAULT 0,
  `is_pwd` tinyint(1) DEFAULT 0,
  `status` varchar(20) DEFAULT 'Active',
  `archive_reason` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) NOT NULL,
  `is_voter` tinyint(1) NOT NULL,
  `is_solo` tinyint(1) NOT NULL,
  `is_senior` tinyint(1) NOT NULL,
  `is_minor` tinyint(1) NOT NULL,
  `household_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`id`, `age`, `gender`, `dob`, `relationship`, `employment_status`, `civil_status`, `education`, `purok`, `registration_date`, `is_4ps`, `is_pwd`, `status`, `archive_reason`, `photo_path`, `last_name`, `first_name`, `middle_name`, `is_voter`, `is_solo`, `is_senior`, `is_minor`, `household_no`) VALUES
(65, 20, 'Female', '2005-09-01', 'Head', 'Yes', 'Single', 'Elementary', NULL, '2026-05-04 15:12:40', 0, 0, 'Active', NULL, 'uploads/res_1777907560_0.jpg', 'Andaya', 'Janice', 'Contad', 1, 0, 0, 0, '643284'),
(66, 19, 'Female', '2006-09-09', 'Daughter', 'Yes', 'Single', 'Elementary', NULL, '2026-05-04 15:12:40', 0, 0, 'Active', NULL, 'uploads/res_1777907560_1.jpg', 'Andaya', 'Crisha', 'Contad', 1, 1, 0, 0, '643284'),
(67, 19, 'Male', '2006-09-09', 'Head', 'Yes', 'Single', 'High School', NULL, '2026-05-04 15:13:41', 0, 1, 'Active', NULL, 'uploads/res_1777907621_0.jpg', 'Galleno', 'Alden', 'Pancho', 0, 0, 0, 0, '47347'),
(68, 39, 'Male', '1987-03-31', 'Head', 'Yes', 'Single', 'Elementary', NULL, '2026-05-04 15:31:41', 0, 0, 'Active', NULL, 'uploads/res_1777908701_0.jpg', 'Andaya', 'Janice', 'weqe3', 0, 0, 1, 0, '534'),
(69, 17, 'Male', '2009-05-04', 'Head', 'Yes', 'Single', 'Post-Graduate', NULL, '2026-05-04 15:38:12', 0, 0, 'Active', NULL, 'uploads/res_1777909092_0.jpg', 'fare', 'fewreq', 'weq', 0, 0, 0, 1, '324'),
(70, 76, 'Male', '1950-03-04', 'Head', 'Yes', 'Single', 'College', NULL, '2026-05-04 15:40:35', 1, 0, 'Active', NULL, 'uploads/res_1777909235_0.jpg', 'wefds', 'sedfes', 'dsdfs', 0, 1, 1, 0, '3432'),
(71, 14, 'Male', '2012-04-05', 'Head', 'No', 'Single', 'Vocational', NULL, '2026-05-04 15:42:16', 0, 0, 'Active', NULL, 'uploads/res_1777909336_0.jpg', 'erwr', 'rewerw', 'rewrw', 0, 0, 0, 1, '453444'),
(72, 7, 'Male', '2018-05-05', 'Head', 'No', 'Single', 'Elementary', NULL, '2026-05-04 15:44:45', 0, 0, 'Active', NULL, 'uploads/res_1777909485_0.jpg', 'Andaya', 'Jane', 'Contad', 0, 1, 0, 1, '34232');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `role`, `username`, `password`, `email`) VALUES
(1, 'Janice Andaya', 'Secretary', 'captain', '$2y$10$6ywJO.ERzTMAGz62YzT66.G9vA9nG.i2jkT/DBscIV8I9ydQM6x56', 'jcandaya.student@asiancollege.edu.ph'),
(10, 'Alden Galleno', 'Barangay Captain', 'kapitan', '$2y$10$SHkFHOe6B2pno1fU9lbXlOgPYzrAAP9yQJkDuAW2IAD3SxmRf6wre', NULL),
(11, 'Pia Neca', 'Secretary', 'Kap', '$2y$10$Verc.493Tj42mwRtt/VyVedGut.T4BAVEXMHuxWDxrr9.9kFhO3km', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity_participants`
--
ALTER TABLE `activity_participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_id` (`activity_id`),
  ADD KEY `resident_id` (`resident_id`);

--
-- Indexes for table `community_activities`
--
ALTER TABLE `community_activities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `households`
--
ALTER TABLE `households`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `household_no` (`household_no`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `activity_participants`
--
ALTER TABLE `activity_participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `community_activities`
--
ALTER TABLE `community_activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `households`
--
ALTER TABLE `households`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_participants`
--
ALTER TABLE `activity_participants`
  ADD CONSTRAINT `activity_participants_ibfk_1` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `activity_participants_ibfk_2` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
