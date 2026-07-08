-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2025 at 04:55 PM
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
('MRID0001', 1, 'Scooter', 'Available', '2025-10-14 05:41:26', 600.00, 0),
('MRID0002', 1, 'Scooter', 'Available', '2025-10-14 05:51:44', 600.00, 4),
('MRID0003', 1, 'Off-Road', 'Available', '2025-10-14 05:53:20', 900.00, 0),
('MRID0004', 1, 'Scooter', 'Available', '2025-12-07 07:36:50', 600.00, 0);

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
('IMRID000014', 'MRID0003', 'uploads/motors/1760421227_286a8ac78fcaeabc289b.jpg', '2025-10-14 05:53:47'),
('IMRID000015', 'MRID0004', 'uploads/motors/1765093011_9f4be7ffcaaae14be2b6.jpg', '2025-12-07 07:36:51'),
('IMRID000016', 'MRID0004', 'uploads/motors/1765093040_b02005dc522cdd54a276.jpg', '2025-12-07 07:37:20'),
('IMRID000017', 'MRID0004', 'uploads/motors/1765093072_e94b43af22252fa76af5.jpg', '2025-12-07 07:37:52'),
('IMRID000018', 'MRID0004', 'uploads/motors/1765093090_755b3a64b1e7ce0c25c5.jpg', '2025-12-07 07:38:10'),
('IMRID000019', 'MRID0004', 'uploads/motors/1765093103_fc3c1c3818eb0418a658.jpg', '2025-12-07 07:38:23');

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
(1, 'Camiguin Rentals', 'Island Motors', 'owner@gmail.com', '09533591578', 'Mambajao, Camiguin', 5, '2025-10-02 18:47:16', 'user', '123'),
(2, 'Kevin ', NULL, 'jv@gmail.com', '09123456789', NULL, 0, '2025-12-13 14:29:51', 'kevin', '$2y$10$3tMTE4gku6L2EklgTfOju.cjULjfrPOnDyBw3u0MChtCB4YnS8GRW'),
(3, 'aaron', NULL, 'aaron04@gmail.com', '09533591578', NULL, 0, '2025-12-16 01:31:59', 'aaron', '$2y$10$zIPIpynm2JDw9/w1P/Mg0.mBEXla1SN6erNIdoHbQ1wsJlzypzfQy');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`, `created_at`) VALUES
(1, 'aaron04@gmail.com', '9301243a4aedfdb32a482bb2d05e43d938555d3bed623e142be0b761ed99aec8', '2025-12-18 16:44:23', '2025-12-18 23:44:23'),
(2, 'aaron04@gmail.com', '78ccfe42cff17c3da224b56345402c01049df453b1763b4b2b8d1603e631ae41', '2025-12-18 16:45:07', '2025-12-18 23:45:07'),
(3, 'aaron04@gmail.com', 'f8a7e20c521b9610ba284083c98670f845c34b564f80637c8d1883225c478e52', '2025-12-18 16:45:14', '2025-12-18 23:45:14'),
(4, 'aaron04@gmail.com', '1d881a32a514ccf511903b73835186b1a359286715ecbd53aafd48315edf9279', '2025-12-18 16:50:34', '2025-12-18 23:50:34'),
(5, 'aaron04@gmail.com', 'e0a0729462edc95c61d2995fe20b64066544a1301e4568844ca06de08d5018ab', '2025-12-18 16:50:39', '2025-12-18 23:50:39'),
(6, 'aaron04@gmail.com', '01e236a44b449c280111f461732a89b3eca23f4361c29c1c3a5301f7d21f053d', '2025-12-18 16:50:42', '2025-12-18 23:50:42'),
(7, 'aaron04@gmail.com', '72fa586c1cf4c10eb12617112225881a3b8118239fb1ad4fcf799aba9d686a2f', '2025-12-18 16:54:03', '2025-12-18 23:54:03');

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
  `rental_status` enum('Pending','Ongoing','Accepted','Completed','Returned','Cancelled') NOT NULL DEFAULT 'Pending',
  `total_amount` decimal(10,2) DEFAULT NULL,
  `date_created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental`
--

INSERT INTO `rental` (`rental_id`, `tourist_id`, `motor_id`, `rental_date`, `return_date`, `rental_days`, `quantity`, `rental_status`, `total_amount`, `date_created`) VALUES
(1, 1, 'MRID0001', '2025-10-22 00:00:00', '2025-10-25 00:00:00', 3, 1, 'Pending', 1500.00, '2025-10-22 15:35:15'),
(2, 1, 'MRID0001', '2025-10-25 00:00:00', '2025-10-27 00:00:00', 2, 1, 'Accepted', 2400.00, '2025-10-24 14:39:31'),
(3, 1, 'MRID0003', '2025-10-23 00:00:00', '2025-10-26 00:00:00', 3, 1, 'Accepted', 5400.00, '2025-10-24 14:41:52'),
(4, 1, 'MRID0001', '2025-10-25 00:00:00', '2025-10-26 00:00:00', 1, 3, 'Completed', 1800.00, '2025-10-24 14:45:20'),
(5, 1, 'MRID0003', '2025-11-08 00:00:00', '2025-11-24 00:00:00', 16, 3, 'Accepted', 43200.00, '2025-11-08 03:34:58'),
(6, 2, 'MRID0001', '2025-12-08 00:00:00', '2025-12-12 00:00:00', 4, 2, 'Returned', 4800.00, '2025-12-07 04:27:19'),
(7, 2, 'MRID0001', '2025-12-07 00:00:00', '2025-12-23 00:00:00', 16, 2, 'Returned', 19200.00, '2025-12-07 06:47:45'),
(8, 2, 'MRID0003', '2025-12-07 00:00:00', '2025-12-11 00:00:00', 4, 1, 'Cancelled', 3600.00, '2025-12-07 07:25:49'),
(9, 2, 'MRID0004', '2025-12-07 00:00:00', '2025-12-11 00:00:00', 4, 2, 'Pending', 4800.00, '2025-12-07 08:31:34'),
(10, 2, 'MRID0003', '2025-12-13 00:00:00', '2025-12-14 00:00:00', 1, 1, 'Pending', 900.00, '2025-12-13 02:52:37'),
(11, 2, 'MRID0004', '2025-12-16 00:00:00', '2025-12-18 00:00:00', 2, 4, 'Pending', 4800.00, '2025-12-16 06:06:20'),
(12, 2, 'MRID0001', '2025-12-18 00:00:00', '2025-12-24 00:00:00', 6, 2, 'Pending', 7200.00, '2025-12-18 15:10:55');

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
(2, 'aaron', 'aranas04@gmail.com', '09533591578', 'Paras Beach Resort', 'White Island Terminal', '2025-12-07 04:12:36', 'aaron', '123');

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
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `owner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `rental`
--
ALTER TABLE `rental`
  MODIFY `rental_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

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
