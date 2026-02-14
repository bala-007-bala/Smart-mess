-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 03, 2025 at 03:44 PM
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
-- Database: `example`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123'),
(2, 'M.Ganeshkumar', 'ganesh@123');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_requests`
--

CREATE TABLE `complaint_requests` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `roll_number` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `complaint` text NOT NULL,
  `status` enum('Pending','Accepted','Rejected') DEFAULT 'Pending',
  `admin_remark` varchar(255) DEFAULT '',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint_requests`
--

INSERT INTO `complaint_requests` (`id`, `name`, `roll_number`, `department`, `complaint`, `status`, `admin_remark`, `submitted_at`) VALUES
(1, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'not good food', 'Accepted', 'ok', '2025-08-01 14:46:38'),
(2, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'hostel not quality', 'Rejected', 'no', '2025-08-03 13:49:14'),
(3, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'food not taste', 'Accepted', 'ok', '2025-08-07 06:56:02'),
(4, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'we want extra time for our project work', 'Pending', '', '2025-08-19 07:49:14');

-- --------------------------------------------------------

--
-- Table structure for table `food_requests`
--

CREATE TABLE `food_requests` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `roll_number` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `admin_remark` varchar(255) DEFAULT '',
  `submitted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_requests`
--

INSERT INTO `food_requests` (`id`, `name`, `roll_number`, `department`, `reason`, `status`, `admin_remark`, `submitted_at`) VALUES
(1, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'sambor', 'Rejected', 'no', '2025-08-01 20:02:55'),
(2, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'italy with sambor', 'Approved', 'ok ', '2025-08-03 18:41:13'),
(3, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'idaly with sambor', 'Pending', '', '2025-08-07 12:29:37');

-- --------------------------------------------------------

--
-- Table structure for table `gatepass_requests`
--

CREATE TABLE `gatepass_requests` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `roll_number` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `admin_remark` varchar(255) DEFAULT NULL,
  `submitted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gatepass_requests`
--

INSERT INTO `gatepass_requests` (`id`, `name`, `roll_number`, `department`, `from_date`, `to_date`, `reason`, `status`, `admin_remark`, `submitted_at`) VALUES
(1, 'M.Balamurugan', '23sbcs015', 'Computer Science', '2025-08-01', '2025-08-02', 'festival', 'Approved', 'ok', '2025-08-01 16:17:59'),
(2, 'M.Balamurugan', '23sbcs015', 'Computer Science', '2025-08-01', '2025-08-02', 'fever', 'Pending', NULL, '2025-08-02 09:17:05'),
(3, 'M.Balamurugan', '23sbcs015', 'Computer Science', '2025-08-03', '2025-08-03', 'fever sir', 'Approved', 'ok', '2025-08-03 15:06:38'),
(4, 'M.Balamurugan', '23sbcs015', 'Computer Science', '2025-08-07', '2025-08-08', 'festival', 'Approved', 'ok', '2025-08-07 08:58:26');

-- --------------------------------------------------------

--
-- Table structure for table `hostel_requests`
--

CREATE TABLE `hostel_requests` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `roll_number` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `admin_remark` varchar(255) DEFAULT '',
  `submitted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hostel_requests`
--

INSERT INTO `hostel_requests` (`id`, `name`, `roll_number`, `department`, `reason`, `status`, `admin_remark`, `submitted_at`) VALUES
(1, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'bus late', 'Approved', 'ok', '2025-08-01 20:01:12'),
(2, 'S.Vishnu', '23sbcs042', 'Computer Science', 'bus late sir', 'Approved', 'ok', '2025-08-01 20:49:15'),
(3, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'personal issue sir', 'Approved', 'ok', '2025-08-03 18:33:36'),
(4, 'M.Balamurugan', '23sbcs015', 'Computer Science', 'personal issues', 'Rejected', 'no', '2025-08-03 18:59:08');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `roll_number` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `admin_remark` varchar(255) DEFAULT '-',
  `submitted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `student_name`, `roll_number`, `department`, `from_date`, `to_date`, `reason`, `status`, `admin_remark`, `submitted_at`) VALUES
(1, 'M.Balamurugan', '23sbcs015', 'Computer Science', '2025-08-01', '2025-08-02', 'fever', 'Approved', 'ok', '2025-08-01 16:08:53'),
(2, 'M.Balamurugan', '23sbcs015', 'Computer Science', '2025-08-08', '2025-08-10', 'fever', 'Approved', 'ok', '2025-08-07 08:18:20'),
(3, 'M.Balamurugan', '23sbcs015', 'Computer Science', '2025-08-07', '2025-08-08', 'going to temple', 'Rejected', 'exam', '2025-08-07 08:50:53'),
(4, 'M.Balamurugan', '23sbcs015', 'Computer Science', '2025-08-20', '2025-08-20', 'fever', 'Approved', 'ok', '2025-08-19 09:44:23');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `roll_number` varchar(20) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `txn_id` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `roll_number`, `name`, `amount`, `txn_id`, `status`, `created_at`) VALUES
(1, '23sbcs015', 'M.Balamurugan', 10, 'dhoni070488@okaxis', 'paid', '2025-08-24 12:44:46'),
(2, '23sbcs042', 'S.Vishnu', 10, '', 'paid', '2025-08-24 12:47:27'),
(3, '23sbcs042', 'S.Vishnu', 10, 'thalavishnu070488@okaxis', 'cheating', '2025-08-24 13:14:31'),
(4, '23sbcs015', 'M.Balamurugan', 10, 'dhoni070488@okaxis', 'cheating', '2025-08-26 06:28:15'),
(5, '23sbcs015', 'M.Balamurugan', 10, 'dhoni070489@okaxis', 'Pending', '2025-08-26 06:30:47'),
(6, '23sbcs015', 'M.Balamurugan', 10, '', 'paid', '2025-08-26 06:32:03');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_number` varchar(50) NOT NULL,
  `capacity` int(11) DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_number`, `capacity`) VALUES
(1, '1', 2),
(2, '2', 2),
(3, '3', 2);

-- --------------------------------------------------------

--
-- Table structure for table `room_assignments`
--

CREATE TABLE `room_assignments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_assignments`
--

INSERT INTO `room_assignments` (`id`, `student_id`, `room_id`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 4, 2),
(4, 3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `roll_number` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `image` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `roll_number`, `department`, `dob`, `image`) VALUES
(1, 'M.Balamurugan', '23sbcs015', 'Computer Science', '2006-01-01', 'uploads/balamurugan.jpeg'),
(2, 'M.Matheshwara kumar', '23sbcs026', 'Computer Science', '2006-03-18', 'uploads/matheshwara kumar.jpeg'),
(3, 'R.Murali kumar', '23sbcs027', 'Computer Science', '2006-05-20', 'uploads/muralikumar.jpeg'),
(4, 'S.Vishnu', '23sbcs042', 'Computer Science', '2006-03-26', 'uploads/vishnu.jpeg'),
(5, 'G.Venkatesh', '23SBCS040', 'Computer Science', '2005-01-01', 'uploads/1756306021_venkatesh.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `complaint_requests`
--
ALTER TABLE `complaint_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_requests`
--
ALTER TABLE `food_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gatepass_requests`
--
ALTER TABLE `gatepass_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hostel_requests`
--
ALTER TABLE `hostel_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_assignments`
--
ALTER TABLE `room_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roll_number` (`roll_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `complaint_requests`
--
ALTER TABLE `complaint_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `food_requests`
--
ALTER TABLE `food_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gatepass_requests`
--
ALTER TABLE `gatepass_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hostel_requests`
--
ALTER TABLE `hostel_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `room_assignments`
--
ALTER TABLE `room_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `room_assignments`
--
ALTER TABLE `room_assignments`
  ADD CONSTRAINT `room_assignments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `room_assignments_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
