-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 19, 2025 at 02:29 PM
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
-- Database: `barbershop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(5) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `client_id` int(5) NOT NULL,
  `employee_id` int(2) NOT NULL,
  `start_time` datetime NOT NULL DEFAULT current_timestamp(),
  `end_time_expected` datetime DEFAULT NULL,
  `canceled` tinyint(1) NOT NULL DEFAULT 0,
  `cancellation_reason` text DEFAULT NULL,
  `appointment_for_name` varchar(255) DEFAULT NULL,
  `paid` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `date_created`, `client_id`, `employee_id`, `start_time`, `end_time_expected`, `canceled`, `cancellation_reason`, `appointment_for_name`, `paid`) VALUES
(34, '2025-06-13 16:33:24', 24, 2, '2025-06-14 14:30:00', '2025-06-14 15:00:00', 0, NULL, 'Hazim', 1),
(35, '2025-06-13 17:02:42', 24, 1, '2025-06-14 17:00:00', '2025-06-14 18:00:00', 0, NULL, 'Akif Adli', 1),
(36, '2025-06-13 19:19:00', 24, 1, '2025-06-14 21:45:00', '2025-06-14 22:00:00', 0, NULL, 'Amir', 1),
(37, '2025-06-13 19:26:18', 25, 1, '2025-06-14 14:30:00', '2025-06-14 15:00:00', 0, NULL, '', 1),
(38, '2025-06-13 19:31:15', 25, 1, '2025-06-14 15:15:00', '2025-06-14 15:45:00', 0, NULL, 'Muhammad Wafiq', 1),
(39, '2025-06-14 10:03:16', 24, 2, '2025-06-16 14:30:00', '2025-06-16 15:00:00', 0, NULL, 'Haziq Salim', 1),
(40, '2025-06-14 14:57:58', 26, 2, '2025-06-16 15:15:00', '2025-06-16 16:05:00', 0, NULL, 'Danial Amsyar', 1),
(43, '2025-06-17 08:41:52', 28, 2, '2025-06-18 14:30:00', '2025-06-18 15:20:00', 0, NULL, '', 1),
(44, '2025-06-17 08:42:32', 28, 2, '2025-06-18 15:30:00', '2025-06-18 16:20:00', 1, 'Not coming', 'Wafiq', 0),
(45, '2025-06-17 08:54:13', 29, 1, '2025-06-19 11:00:00', '2025-06-19 11:30:00', 1, '', '', 0),
(46, '2025-06-17 09:21:23', 30, 2, '2025-06-18 15:30:00', '2025-06-18 16:10:00', 0, NULL, 'Haziq', 1),
(47, '2025-06-17 14:08:58', 31, 2, '2025-06-18 16:15:00', '2025-06-18 16:55:00', 0, NULL, '', 0),
(48, '2025-06-17 20:24:31', 31, 2, '2025-06-18 17:00:00', '2025-06-18 17:40:00', 1, 'Not coming', 'Alif Irfan', 0),
(49, '2025-06-18 13:56:23', 31, 1, '2025-06-19 10:30:00', '2025-06-19 11:10:00', 0, NULL, 'Muhd Fazlin', 1),
(51, '2025-06-19 15:24:26', 34, 1, '2025-06-20 14:30:00', '2025-06-20 15:20:00', 0, NULL, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `barbers`
--

CREATE TABLE `barbers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `barber_admin`
--

CREATE TABLE `barber_admin` (
  `admin_id` int(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `barber_admin`
--

INSERT INTO `barber_admin` (`admin_id`, `username`, `email`, `full_name`, `password`) VALUES
(1, 'admin', 'admin.admin@gmail.com', 'Admin Admin', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(5) NOT NULL,
  `first_name` varchar(30) NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `phone_number` varchar(30) NOT NULL,
  `client_email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `first_name`, `last_name`, `phone_number`, `client_email`, `password`) VALUES
(24, 'Muhammad', 'Wafiq', '0122044548', 'wafiq@gmail.com', '$2y$10$dzbTE/RW0wi6KJjH14kCqei0gjnyX.b5tAFur015rDNTN.yeuEL9G'),
(25, 'Abdul', 'Raziq', '0111245455', 'raziq@gmail.com', '$2y$10$ZSu2MCR7ljzsDNorx.t.ket2aFEyjMo3YRZ.nDeo/kfMIRfVKrDcq'),
(26, 'Danish', 'Ulya', '0142444548', 'danishulya@gmail.com', '$2y$10$J83nOlHeLGeb8klSofAbBeY7jMlzzwi1.tNVZqE0y2wESe36Td26O'),
(27, 'Amir', 'Fauzi', '0124242525', 'amir@gmail.com', '$2y$10$kLlYNHGRdiPBHccFO8QdouryYdxLGeYEoM22hEO0WwgusjU1LwjZq'),
(28, 'Muhd', 'Fikri', '01255510011', 'fikri@gmail.com', '$2y$10$WRtUAnNdc943xT3oWw1iw.eb7V2dTO0uWcZsGK/i2oKAK7m//F6q6'),
(29, 'MUHAMMAD', 'FADZLIN', '0124023214', 'fadz@gmail.com', '$2y$10$85YiGqaESJbl8ZR1w/umVutI2n17sexJe8Md3zjQET2vWo4gqW2ym'),
(30, 'Muhd', 'Hakim', '012204548', 'hakim@gmail.com', '$2y$10$O/hTE/m.lvNfUdAJ2PP4m.UzQP5Pakdsji1b8ZySGEH89Csn/7umK'),
(31, 'Muhd ', 'Azeem', '0142444548', 'azeem@gmail.com', '$2y$10$9mmhqEj7g0vzGOhOU6RH4Oa9.wfwUx5mlLcoPA/iUB5oq.C3Ow1sK'),
(34, 'Danial', 'Amsyar', '0142555565', 'danial@gmail.com', '$2y$10$rk814oTSQtc4ROuo8qZ74OU2xf/prNlifnwX2tdb04zREG9PlxIEy');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(29, 'Amir', 'amir@gmail.com', 'Feedback', 'So nice and fast service', '2025-06-16 06:06:27'),
(30, 'MUHAMMAD FADZLIN', 'fadz@gmail.com', 'Feedback', 'Thorbaik', '2025-06-17 00:56:02'),
(32, 'MUHAMMAD FADZLIN', 'fathulhaziq53@gmail.com', 'Feedback', 'The best website', '2025-06-17 06:07:23');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(2) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `phone_number` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `first_name`, `last_name`, `phone_number`, `email`, `password`) VALUES
(1, 'Fathul', 'Haziq', '0122204548', 'fathulhaziq@gmail.com', '$2y$10$igz1AbDx9SetKWXgQv8wAegHnfhH6SooEnSKDGHQ01308Ux34V3KG'),
(2, 'Haikal', 'Ariff', '01222425272', 'haikalariff12@gmail.com', '$2y$10$ZtVyTCpuAis3kzUEX3D3o.ZDYhRNX31GDnXfV/fsT3KEPmptS8Fzi');

-- --------------------------------------------------------

--
-- Table structure for table `employees_schedule`
--

CREATE TABLE `employees_schedule` (
  `id` int(5) NOT NULL,
  `employee_id` int(2) NOT NULL,
  `day_id` tinyint(1) NOT NULL,
  `from_hour` time NOT NULL,
  `to_hour` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `employees_schedule`
--

INSERT INTO `employees_schedule` (`id`, `employee_id`, `day_id`, `from_hour`, `to_hour`) VALUES
(59, 2, 1, '14:30:00', '22:30:00'),
(60, 2, 2, '14:30:00', '22:30:00'),
(61, 2, 3, '14:30:00', '22:30:00'),
(62, 2, 4, '14:30:00', '22:30:00'),
(63, 2, 5, '14:30:00', '22:30:00'),
(64, 2, 6, '14:30:00', '22:30:00'),
(65, 1, 1, '10:30:00', '18:30:00'),
(66, 1, 2, '10:30:00', '18:30:00'),
(67, 1, 3, '10:30:00', '18:30:00'),
(68, 1, 4, '10:30:00', '18:30:00'),
(69, 1, 5, '14:30:00', '22:30:00'),
(70, 1, 6, '14:30:00', '22:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(5) NOT NULL,
  `service_name` varchar(50) NOT NULL,
  `service_description` varchar(255) NOT NULL,
  `service_price` decimal(6,2) NOT NULL,
  `service_duration` int(5) NOT NULL,
  `category_id` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `service_description`, `service_price`, `service_duration`, `category_id`) VALUES
(1, 'Fade', 'Barber is a person whose occupation is mainly to cut dress groom style and shave men', 20.00, 30, 6),
(2, 'Undercut', 'Barber is a person whose occupation is mainly to cut dress groom style and shave men', 20.00, 30, 6),
(3, 'Quiff', 'Barber is a person whose occupation is mainly to cut dress groom style and shave men', 20.00, 30, 6),
(4, 'Comb Over', 'Barber is a person whose occupation is mainly to cut dress groom style and shave men', 20.00, 30, 6),
(5, 'Pompadour', 'Barber is a person whose occupation is mainly to cut dress groom style and shave men', 20.00, 30, 6),
(6, 'Slicked Back', 'Barber is a person whose occupation is mainly to cut dress groom style and shave men', 20.00, 30, 6),
(7, 'Brushed Up', 'Barber is a person whose occupation is mainly to cut dress groom style and shave men', 20.00, 30, 6),
(11, 'Shave Mustache', 'Shave', 10.00, 15, 2),
(12, 'Shave Beard', 'Shave', 10.00, 10, 2),
(13, 'Shave Sideburns', 'Shave', 10.00, 10, 2),
(14, 'Wash Short Hair', 'Service wash for the short hair', 25.00, 20, 4),
(15, 'Wash Long Hair', 'Service wash for the long hair', 30.00, 20, 4);

-- --------------------------------------------------------

--
-- Table structure for table `services_booked`
--

CREATE TABLE `services_booked` (
  `appointment_id` int(5) NOT NULL,
  `service_id` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `services_booked`
--

INSERT INTO `services_booked` (`appointment_id`, `service_id`) VALUES
(34, 1),
(35, 2),
(35, 13),
(35, 14),
(36, 11),
(37, 6),
(38, 2),
(39, 4),
(40, 2),
(40, 14),
(43, 1),
(43, 14),
(44, 2),
(44, 14),
(45, 1),
(46, 1),
(46, 13),
(47, 1),
(47, 13),
(48, 1),
(48, 12),
(49, 1),
(49, 13),
(51, 1),
(51, 14);

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `category_id` int(2) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`category_id`, `category_name`) VALUES
(2, 'Shaving'),
(3, 'Face Masking'),
(4, 'Wash Hair'),
(6, 'Hair Cut');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `FK_client_appointment` (`client_id`),
  ADD KEY `FK_employee_appointment` (`employee_id`);

--
-- Indexes for table `barbers`
--
ALTER TABLE `barbers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `barber_admin`
--
ALTER TABLE `barber_admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`,`email`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`),
  ADD UNIQUE KEY `client_email` (`client_email`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `employees_schedule`
--
ALTER TABLE `employees_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_emp` (`employee_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`),
  ADD KEY `FK_service_category` (`category_id`);

--
-- Indexes for table `services_booked`
--
ALTER TABLE `services_booked`
  ADD PRIMARY KEY (`appointment_id`,`service_id`),
  ADD KEY `FK_SB_service` (`service_id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`category_id`);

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
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `barbers`
--
ALTER TABLE `barbers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `barber_admin`
--
ALTER TABLE `barber_admin`
  MODIFY `admin_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employees_schedule`
--
ALTER TABLE `employees_schedule`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `category_id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `FK_client_appointment` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_employee_appointment` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `employees_schedule`
--
ALTER TABLE `employees_schedule`
  ADD CONSTRAINT `FK_emp` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `FK_service_category` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`category_id`) ON DELETE CASCADE;

--
-- Constraints for table `services_booked`
--
ALTER TABLE `services_booked`
  ADD CONSTRAINT `FK_SB_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_SB_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
