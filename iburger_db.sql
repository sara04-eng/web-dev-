-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 18 أغسطس 2026 الساعة 18:28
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
-- Database: `iburger_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$sVruLqz7FhJIX3KWHFycL.X1j9ys7CESvUUkzYhkEu3vaALOVbthq', '2026-08-18 15:16:32');

-- --------------------------------------------------------

--
-- بنية الجدول `burgers`
--

CREATE TABLE `burgers` (
  `id` int(10) UNSIGNED NOT NULL,
  `burger_name` varchar(150) NOT NULL,
  `meal_price` decimal(10,2) NOT NULL,
  `sandwich_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `burgers`
--

INSERT INTO `burgers` (`id`, `burger_name`, `meal_price`, `sandwich_price`, `created_at`, `updated_at`) VALUES
(1, 'Beef Burger', 7.00, 5.00, '2026-08-18 15:10:28', '2026-08-18 15:10:28'),
(2, 'Crispy Burger', 6.00, 5.00, '2026-08-18 15:10:28', '2026-08-18 15:10:28'),
(3, 'Shawarma Burger', 6.00, 5.00, '2026-08-18 15:10:28', '2026-08-18 15:10:28'),
(4, 'Mash Burger', 6.00, 4.00, '2026-08-18 15:10:28', '2026-08-18 15:10:28');

-- --------------------------------------------------------

--
-- بنية الجدول `locations`
--

CREATE TABLE `locations` (
  `id` int(10) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `phone_number` varchar(30) NOT NULL,
  `location_text` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `locations`
--

INSERT INTO `locations` (`id`, `image`, `title`, `phone_number`, `location_text`, `created_at`, `updated_at`) VALUES
(1, 'abdoun.jpg', 'Abdoun', '0795347341', 'Amman - Abdoun', '2026-08-18 15:12:20', '2026-08-18 15:12:20'),
(2, 'sweifieh.jpg', 'Sweifieh', '0795000000', 'Amman - Sweifieh', '2026-08-18 15:12:20', '2026-08-18 15:12:20'),
(3, 'Khalda.jpg', 'Khalda', '0795111111', 'Amman - Khalda', '2026-08-18 15:12:20', '2026-08-18 15:12:20'),
(5, 'location_6a8487daeb3d10.69110591.jpg', 'shafabadran', '22222', 'ةىىىىىىىىلا', '2026-08-18 16:27:06', '2026-08-18 16:27:06');

-- --------------------------------------------------------

--
-- بنية الجدول `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `user_name` varchar(150) NOT NULL,
  `phone_number` varchar(30) NOT NULL,
  `location` varchar(255) NOT NULL,
  `order_name` varchar(150) NOT NULL,
  `order_type` enum('Meal','Sandwich') NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `qrt` varchar(255) DEFAULT NULL,
  `order_status` enum('Pending','Confirmed','Preparing','Completed','Cancelled') DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `user_name`, `phone_number`, `location`, `order_name`, `order_type`, `total_price`, `qrt`, `order_status`, `order_date`, `updated_at`) VALUES
(1, 1, 'Sara Aboudeh', '0790000000', 'Amman - Abdoun', 'Beef Burger', 'Meal', 7.00, 'QRT-1001', 'Pending', '2026-08-18 15:11:17', '2026-08-18 15:11:17'),
(2, 2, 'Ahmad Ali', '0791111111', 'Amman - Sweifieh', 'Hot Dog', 'Sandwich', 4.00, 'QRT-1002', 'Confirmed', '2026-08-18 15:11:17', '2026-08-18 15:11:17'),
(3, 3, 'Lina Omar', '0792222222', 'Amman - Khalda121212', 'Crispy Burger', 'Meal', 6.00, 'QRT-1003', 'Preparing', '2026-08-18 15:11:17', '2026-08-18 16:26:19');

-- --------------------------------------------------------

--
-- بنية الجدول `snacks`
--

CREATE TABLE `snacks` (
  `id` int(10) UNSIGNED NOT NULL,
  `snack_name` varchar(150) NOT NULL,
  `meal_price` decimal(10,2) NOT NULL,
  `sandwich_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `snacks`
--

INSERT INTO `snacks` (`id`, `snack_name`, `meal_price`, `sandwich_price`, `created_at`, `updated_at`) VALUES
(1, 'Hot Dog', 6.00, 4.00, '2026-08-18 15:09:52', '2026-08-18 15:09:52'),
(2, 'Shawarma', 6.00, 5.00, '2026-08-18 15:09:52', '2026-08-18 15:09:52'),
(3, 'Faheta', 7.00, 5.00, '2026-08-18 15:09:52', '2026-08-18 15:09:52'),
(4, 'Fries', 4.00, 3.00, '2026-08-18 15:09:52', '2026-08-18 15:09:52');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `phone_number` varchar(30) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `username`, `phone_number`, `date_of_birth`, `location`, `password`, `created_at`) VALUES
(1, 'Sara Aboudeh', 'sara@example.com', 'sara', '0790000000', '2004-10-30', 'Amman - Abdoun', 'demo_password', '2026-08-18 15:08:37'),
(2, 'Ahmad Ali', 'ahmad@example.com', 'ahmad', '0791111111', '2003-05-15', 'Amman - Sweifieh', 'demo_password', '2026-08-18 15:08:37'),
(3, 'Lina Omar', 'lina@example.com', 'lina', '0792222222', '2005-02-20', 'Amman - Khalda11', 'demo_password', '2026-08-18 15:08:37');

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
-- Indexes for table `burgers`
--
ALTER TABLE `burgers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `snacks`
--
ALTER TABLE `snacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `burgers`
--
ALTER TABLE `burgers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `snacks`
--
ALTER TABLE `snacks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
