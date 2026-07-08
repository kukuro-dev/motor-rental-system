-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 06:18 AM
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
-- Database: `motor_rental_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `motor`
--

CREATE TABLE `motor` (
  `motor_id` varchar(10) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `motor_type` varchar(50) DEFAULT NULL,
  `availability` varchar(20) NOT NULL DEFAULT 'Available',
  `date_created` datetime DEFAULT current_timestamp(),
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `motor`
--

INSERT INTO `motor` (`motor_id`, `owner_id`, `motor_type`, `availability`, `date_created`, `price`, `quantity`) VALUES
('MRID0001', 1, 'Scooter', 'Available', '2025-10-14 05:41:26', 600.00, 4),
('MRID0002', 1, 'Scooter', 'Available', '2025-10-14 05:51:44', 600.00, 4),
('MRID0003', 1, 'Off-Road', 'Available', '2025-10-14 05:53:20', 900.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `motor_image`
--

CREATE TABLE `motor_image` (
  `image_id` varchar(12) NOT NULL,
  `motor_id` varchar(10) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `date_uploaded` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `motor_image`
--

INSERT INTO `motor_image` (`image_id`, `motor_id`, `image_path`, `date_uploaded`) VALUES
('IMRID000001', 'MRID0001', 'uploads/motors/1760420486_91678621edc26e85c0cb.jpg', '2025-10-14 05:41:26'),
('IMRID000002', 'MRID0001', 'uploads/motors/1760420497_68fea69dc21f1c1b26a3.jpg', '2025-10-14 05:41:37'),
('IMRID000003', 'MRID0001', 'uploads/motors/1760420501_c79a116de1e6356a7404.jpg', '2025-10-14 05:41:41'),
('IMRID000004', 'MRID0001', 'uploads/motors/1760420506_2868347b45a8b662044a.jpg', '2025-10-14 05:41:46'),
('IMRID000005', 'MRID0002', 'uploads/motors/1760421104_4c4cb1e7e6fe8a840e27.jpg', '2025-10-14 05:51:44'),
('IMRID000006', 'MRID0002', 'uploads/motors/1760421117_c2f0db90ee12d2eff921.jpg', '2025-10-14 05:51:57'),
('IMRID000007', 'MRID0002', 'uploads/motors/1760421123_219d50c56e190145b925.jpg', '2025-10-14 05:52:03'),
('IMRID000008', 'MRID0002', 'uploads/motors/1760421136_0f73e40a05258070477f.jpg', '2025-10-14 05:52:16'),
('IMRID000009', 'MRID0002', 'uploads/motors/1760421148_bd89c11aa05e061fef2f.jpg', '2025-10-14 05:52:28'),
('IMRID000010', 'MRID0003', 'uploads/motors/1760421200_795ee683c2488852e694.jpg', '2025-10-14 05:53:20'),
('IMRID000011', 'MRID0003', 'uploads/motors/1760421211_36166f30ad1831c34aa3.jpg', '2025-10-14 05:53:32'),
('IMRID000012', 'MRID0003', 'uploads/motors/1760421216_b98d1d9fa7ab480a5bfb.jpg', '2025-10-14 05:53:36'),
('IMRID000013', 'MRID0003', 'uploads/motors/1760421223_ece97b27308e5b82cfc7.jpg', '2025-10-14 05:53:43'),
('IMRID000014', 'MRID0003', 'uploads/motors/1760421227_286a8ac78fcaeabc289b.jpg', '2025-10-14 05:53:47');

-- --------------------------------------------------------

--
-- Table structure for table `owner`
--

CREATE TABLE `owner` (
  `owner_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `business_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `business_address` varchar(150) DEFAULT NULL,
  `total_motors_available` int(11) DEFAULT 0,
  `date_created` datetime DEFAULT current_timestamp(),
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owner`
--

INSERT INTO `owner` (`owner_id`, `full_name`, `business_name`, `email`, `contact_number`, `business_address`, `total_motors_available`, `date_created`, `username`, `password`) VALUES
(1, 'Camiguin Rentals', 'Island Motors', 'owner@gmail.com', '09533591578', 'Mambajao, Camiguin', 5, '2025-10-02 18:47:16', 'user', '123');

-- --------------------------------------------------------

--
-- Table structure for table `rental`
--

CREATE TABLE `rental` (
  `rental_id` int(11) NOT NULL,
  `tourist_id` int(11) NOT NULL,
  `motor_id` varchar(10) NOT NULL,
  `rental_date` datetime NOT NULL,
  `return_date` datetime DEFAULT NULL,
  `rental_days` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `rental_status` enum('Ongoing','Accepted','Returned','Cancelled') NOT NULL DEFAULT 'Ongoing',
  `total_amount` decimal(10,2) DEFAULT NULL,
  `date_created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental`
--

INSERT INTO `rental` (`rental_id`, `tourist_id`, `motor_id`, `rental_date`, `return_date`, `rental_days`, `quantity`, `rental_status`, `total_amount`, `date_created`) VALUES
(1, 1, 'MRID0001', '2025-10-22 00:00:00', '2025-10-25 00:00:00', 3, 1, 'Accepted', 1500.00, '2025-10-22 15:35:15'),
(2, 1, 'MRID0001', '2025-10-25 00:00:00', '2025-10-27 00:00:00', 2, 1, 'Ongoing', 2400.00, '2025-10-24 14:39:31'),
(3, 1, 'MRID0003', '2025-10-23 00:00:00', '2025-10-26 00:00:00', 3, 1, 'Ongoing', 5400.00, '2025-10-24 14:41:52'),
(4, 1, 'MRID0001', '2025-10-25 00:00:00', '2025-10-26 00:00:00', 1, 3, 'Ongoing', 1800.00, '2025-10-24 14:45:20'),
(5, 1, 'MRID0003', '2025-11-08 00:00:00', '2025-11-24 00:00:00', 16, 3, 'Accepted', 43200.00, '2025-11-08 03:34:58'),
(6, 2, 'MRID0001', '2025-12-08 00:00:00', '2025-12-12 00:00:00', 4, 2, 'Accepted', 4800.00, '2025-12-07 04:27:19');

-- --------------------------------------------------------

--
-- Table structure for table `tourist`
--

CREATE TABLE `tourist` (
  `tourist_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `place_stayed` varchar(100) DEFAULT NULL,
  `pickup_location` varchar(100) DEFAULT NULL,
  `date_created` datetime DEFAULT current_timestamp(),
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tourist`
--

INSERT INTO `tourist` (`tourist_id`, `full_name`, `email`, `contact_number`, `place_stayed`, `pickup_location`, `date_created`, `username`, `password`) VALUES
(1, 'Aaron Tourist', 'tourist123@gmail.com', '09123456789', 'Camiguin Beach Resort', 'Port Terminal', '2025-10-02 18:47:16', 'tourist', '123'),
(2, 'aaron', 'aaronaranas04@gmail.com', '09533591578', NULL, NULL, '2025-12-07 04:12:36', 'aaron', '$2y$10$UODVMXiilnrN0DAl9V/qcO4R9k8vfjWpYnKTmUe.44XDo9n2QhkNq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `motor`
--
ALTER TABLE `motor`
  ADD PRIMARY KEY (`motor_id`),
  ADD KEY `idx_owner_id` (`owner_id`);

--
-- Indexes for table `motor_image`
--
ALTER TABLE `motor_image`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `idx_motor_id` (`motor_id`);

--
-- Indexes for table `owner`
--
ALTER TABLE `owner`
  ADD PRIMARY KEY (`owner_id`);

--
-- Indexes for table `rental`
--
ALTER TABLE `rental`
  ADD PRIMARY KEY (`rental_id`),
  ADD KEY `idx_tourist_id` (`tourist_id`),
  ADD KEY `idx_motor_id` (`motor_id`);

--
-- Indexes for table `tourist`
--
ALTER TABLE `tourist`
  ADD PRIMARY KEY (`tourist_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `owner`
--
ALTER TABLE `owner`
  MODIFY `owner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rental`
--
ALTER TABLE `rental`
  MODIFY `rental_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tourist`
--
ALTER TABLE `tourist`
  MODIFY `tourist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `motor`
--
ALTER TABLE `motor`
  ADD CONSTRAINT `fk_owner` FOREIGN KEY (`owner_id`) REFERENCES `owner` (`owner_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `motor_image`
--
ALTER TABLE `motor_image`
  ADD CONSTRAINT `fk_motor` FOREIGN KEY (`motor_id`) REFERENCES `motor` (`motor_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `rental`
--
ALTER TABLE `rental`
  ADD CONSTRAINT `fk_rental_motor` FOREIGN KEY (`motor_id`) REFERENCES `motor` (`motor_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rental_tourist` FOREIGN KEY (`tourist_id`) REFERENCES `tourist` (`tourist_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
