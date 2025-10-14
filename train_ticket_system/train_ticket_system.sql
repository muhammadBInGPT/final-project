-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2025 at 01:55 PM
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
-- Database: `train_ticket_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `seat_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `schedule_id`, `seat_id`, `class_id`, `price`, `booking_date`, `status`) VALUES
(2, 2, 1, 1, 1, 120.00, '2025-09-28 08:02:48', 'Confirmed'),
(3, 2, 1, 7, 1, 120.00, '2025-09-28 08:06:20', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `class_id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`class_id`, `class_name`, `price`) VALUES
(1, 'ธรรมดา', 120.00),
(2, 'แอร์', 180.00),
(3, 'นอน', 250.00);

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `schedule_id` int(11) NOT NULL,
  `train_id` int(11) NOT NULL,
  `origin_station` int(11) NOT NULL,
  `destination_station` int(11) NOT NULL,
  `schedule_date` date NOT NULL,
  `departure_time` time NOT NULL,
  `arrival_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`schedule_id`, `train_id`, `origin_station`, `destination_station`, `schedule_date`, `departure_time`, `arrival_time`) VALUES
(1, 1, 1, 2, '2025-09-24', '08:00:00', '09:30:00'),
(2, 2, 2, 3, '2025-09-24', '10:00:00', '11:10:00'),
(3, 3, 3, 1, '2025-09-24', '13:00:00', '14:45:00'),
(4, 1, 1, 3, '2025-09-25', '08:00:00', '10:00:00'),
(5, 2, 3, 2, '2025-09-25', '11:00:00', '12:20:00'),
(6, 3, 2, 1, '2025-09-25', '14:00:00', '15:40:00');

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `seat_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `seat_number` varchar(5) NOT NULL,
  `is_booked` tinyint(1) DEFAULT 0,
  `booked_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`seat_id`, `schedule_id`, `seat_number`, `is_booked`, `booked_by`) VALUES
(1, 1, 'A1', 1, 2),
(2, 4, 'A1', 0, NULL),
(3, 2, 'A1', 0, NULL),
(4, 5, 'A1', 0, NULL),
(5, 3, 'A1', 0, NULL),
(6, 6, 'A1', 0, NULL),
(7, 1, 'A2', 1, 2),
(8, 4, 'A2', 0, NULL),
(9, 2, 'A2', 0, NULL),
(10, 5, 'A2', 0, NULL),
(11, 3, 'A2', 0, NULL),
(12, 6, 'A2', 0, NULL),
(13, 1, 'A3', 0, NULL),
(14, 4, 'A3', 0, NULL),
(15, 2, 'A3', 0, NULL),
(16, 5, 'A3', 0, NULL),
(17, 3, 'A3', 0, NULL),
(18, 6, 'A3', 0, NULL),
(19, 1, 'A4', 0, NULL),
(20, 4, 'A4', 0, NULL),
(21, 2, 'A4', 0, NULL),
(22, 5, 'A4', 0, NULL),
(23, 3, 'A4', 0, NULL),
(24, 6, 'A4', 0, NULL),
(25, 1, 'A5', 0, NULL),
(26, 4, 'A5', 0, NULL),
(27, 2, 'A5', 0, NULL),
(28, 5, 'A5', 0, NULL),
(29, 3, 'A5', 0, NULL),
(30, 6, 'A5', 0, NULL),
(31, 1, 'B1', 0, NULL),
(32, 4, 'B1', 0, NULL),
(33, 2, 'B1', 0, NULL),
(34, 5, 'B1', 0, NULL),
(35, 3, 'B1', 0, NULL),
(36, 6, 'B1', 0, NULL),
(37, 1, 'B2', 0, NULL),
(38, 4, 'B2', 0, NULL),
(39, 2, 'B2', 0, NULL),
(40, 5, 'B2', 0, NULL),
(41, 3, 'B2', 0, NULL),
(42, 6, 'B2', 0, NULL),
(43, 1, 'B3', 0, NULL),
(44, 4, 'B3', 0, NULL),
(45, 2, 'B3', 0, NULL),
(46, 5, 'B3', 0, NULL),
(47, 3, 'B3', 0, NULL),
(48, 6, 'B3', 0, NULL),
(49, 1, 'B4', 0, NULL),
(50, 4, 'B4', 0, NULL),
(51, 2, 'B4', 0, NULL),
(52, 5, 'B4', 0, NULL),
(53, 3, 'B4', 0, NULL),
(54, 6, 'B4', 0, NULL),
(55, 1, 'B5', 0, NULL),
(56, 4, 'B5', 0, NULL),
(57, 2, 'B5', 0, NULL),
(58, 5, 'B5', 0, NULL),
(59, 3, 'B5', 0, NULL),
(60, 6, 'B5', 0, NULL),
(61, 1, 'C1', 0, NULL),
(62, 4, 'C1', 0, NULL),
(63, 2, 'C1', 0, NULL),
(64, 5, 'C1', 0, NULL),
(65, 3, 'C1', 0, NULL),
(66, 6, 'C1', 0, NULL),
(67, 1, 'C2', 0, NULL),
(68, 4, 'C2', 0, NULL),
(69, 2, 'C2', 0, NULL),
(70, 5, 'C2', 0, NULL),
(71, 3, 'C2', 0, NULL),
(72, 6, 'C2', 0, NULL),
(73, 1, 'C3', 0, NULL),
(74, 4, 'C3', 0, NULL),
(75, 2, 'C3', 0, NULL),
(76, 5, 'C3', 0, NULL),
(77, 3, 'C3', 0, NULL),
(78, 6, 'C3', 0, NULL),
(79, 1, 'C4', 0, NULL),
(80, 4, 'C4', 0, NULL),
(81, 2, 'C4', 0, NULL),
(82, 5, 'C4', 0, NULL),
(83, 3, 'C4', 0, NULL),
(84, 6, 'C4', 0, NULL),
(85, 1, 'C5', 0, NULL),
(86, 4, 'C5', 0, NULL),
(87, 2, 'C5', 0, NULL),
(88, 5, 'C5', 0, NULL),
(89, 3, 'C5', 0, NULL),
(90, 6, 'C5', 0, NULL),
(91, 1, 'D1', 0, NULL),
(92, 4, 'D1', 0, NULL),
(93, 2, 'D1', 0, NULL),
(94, 5, 'D1', 0, NULL),
(95, 3, 'D1', 0, NULL),
(96, 6, 'D1', 0, NULL),
(97, 1, 'D2', 0, NULL),
(98, 4, 'D2', 0, NULL),
(99, 2, 'D2', 0, NULL),
(100, 5, 'D2', 0, NULL),
(101, 3, 'D2', 0, NULL),
(102, 6, 'D2', 0, NULL),
(103, 1, 'D3', 0, NULL),
(104, 4, 'D3', 0, NULL),
(105, 2, 'D3', 0, NULL),
(106, 5, 'D3', 0, NULL),
(107, 3, 'D3', 0, NULL),
(108, 6, 'D3', 0, NULL),
(109, 1, 'D4', 0, NULL),
(110, 4, 'D4', 0, NULL),
(111, 2, 'D4', 0, NULL),
(112, 5, 'D4', 0, NULL),
(113, 3, 'D4', 0, NULL),
(114, 6, 'D4', 0, NULL),
(115, 1, 'D5', 0, NULL),
(116, 4, 'D5', 0, NULL),
(117, 2, 'D5', 0, NULL),
(118, 5, 'D5', 0, NULL),
(119, 3, 'D5', 0, NULL),
(120, 6, 'D5', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `stations`
--

CREATE TABLE `stations` (
  `station_id` int(11) NOT NULL,
  `station_name` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stations`
--

INSERT INTO `stations` (`station_id`, `station_name`, `province`) VALUES
(1, 'ยะลา', 'ยะลา'),
(2, 'ปัตตานี', 'ปัตตานี'),
(3, 'นราธิวาส', 'นราธิวาส');

-- --------------------------------------------------------

--
-- Table structure for table `trains`
--

CREATE TABLE `trains` (
  `train_id` int(11) NOT NULL,
  `train_number` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trains`
--

INSERT INTO `trains` (`train_id`, `train_number`, `type`) VALUES
(1, 'YLP-101', 'รถธรรมดา'),
(2, 'PTN-202', 'รถด่วน'),
(3, 'NWT-303', 'รถนอน');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

CREATE TABLE visitors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ip_address VARCHAR(100),
  visit_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO `users` (`user_id`, `fullname`, `email`, `password`, `phone`, `role`) VALUES
(1, 'System Admin', 'admin@example.com', '$2b$12$90k8QZoFaBC0nZ6LumysRepJUviLtA1uTKmDMs7412.WxBu.wF.IK', '0800000000', 'admin'),
(2, 'muhammad BInGPT', 'mastertiger123098@gmail.com', '$2y$10$dCqlkmPV1omI3jO6XI2jBu.BZrfmounC3jbQQodb7KQ4OfvPyKjge', '1234567890', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `schedule_id` (`schedule_id`),
  ADD KEY `seat_id` (`seat_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `train_id` (`train_id`),
  ADD KEY `origin_station` (`origin_station`),
  ADD KEY `destination_station` (`destination_station`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`seat_id`),
  ADD UNIQUE KEY `uq_schedule_seat` (`schedule_id`,`seat_number`),
  ADD KEY `booked_by` (`booked_by`);

--
-- Indexes for table `stations`
--
ALTER TABLE `stations`
  ADD PRIMARY KEY (`station_id`);

--
-- Indexes for table `trains`
--
ALTER TABLE `trains`
  ADD PRIMARY KEY (`train_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `seat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `stations`
--
ALTER TABLE `stations`
  MODIFY `station_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `trains`
--
ALTER TABLE `trains`
  MODIFY `train_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`schedule_id`),
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`seat_id`),
  ADD CONSTRAINT `bookings_ibfk_4` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`);

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`train_id`) REFERENCES `trains` (`train_id`),
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`origin_station`) REFERENCES `stations` (`station_id`),
  ADD CONSTRAINT `schedules_ibfk_3` FOREIGN KEY (`destination_station`) REFERENCES `stations` (`station_id`);

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`schedule_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seats_ibfk_2` FOREIGN KEY (`booked_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
