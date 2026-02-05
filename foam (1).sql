-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 05, 2026 at 02:55 PM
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
-- Database: `foam`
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
(1, 'mohamed123', 'mohamed123'),
(6, 'mohamed-bashir-nuh', 'mohamed'),
(9, 'mohamed5757', 'mohamed5757');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `branch_name` varchar(100) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_name`, `location`, `created_at`, `added_by`) VALUES
(9, 'shaakir', 'miisank dhuxusha', '2025-07-24 05:25:07', 'mohamed123');

-- --------------------------------------------------------

--
-- Table structure for table `buy_product`
--

CREATE TABLE `buy_product` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `purchase_price` decimal(10,2) NOT NULL,
  `image1` varchar(255) DEFAULT NULL,
  `payment_method` enum('evc','jeeb','zaad') NOT NULL,
  `payment_phone` varchar(15) NOT NULL,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `category` enum('pillows','cushion','mattress') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buy_product`
--

INSERT INTO `buy_product` (`id`, `user_id`, `product_id`, `quantity`, `purchase_price`, `image1`, `payment_method`, `payment_phone`, `purchase_date`, `status`, `created_at`, `updated_at`, `category`) VALUES
(13, 2, 12, 1, 35.00, 'uploads/production_batches/batch_image_6881c4abaf7da.jpeg', 'evc', '612636363', '2025-08-03 04:54:26', 'completed', '2025-08-03 04:54:26', '2025-08-03 05:12:25', 'pillows'),
(14, 8, 13, 1, 12.00, 'uploads/production_batches/batch_image_6889041bacc8b.jpeg', 'evc', '121212121212', '2025-08-04 05:08:40', 'pending', '2025-08-04 05:08:40', '2025-08-04 05:08:40', 'pillows');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `branch_id` int(11) NOT NULL,
  `added_by_admin` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `full_name`, `username`, `password`, `email`, `phone`, `branch_id`, `added_by_admin`, `created_at`) VALUES
(6, 'hamdi guuleed', 'hamdi', 'hamdi', 'hamdi@gmail.com', '45454545', 9, 'mohamed123', '2025-07-24 05:25:37');

-- --------------------------------------------------------

--
-- Table structure for table `our_products`
--

CREATE TABLE `our_products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` varchar(255) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `our_products`
--

INSERT INTO `our_products` (`id`, `product_name`, `created_at`, `added_by`, `branch_id`) VALUES
(12, 'Barkimo', '2025-07-24 04:26:06', 'hamdi', 9),
(13, 'sariiro1', '2025-07-24 04:26:09', 'hamdi', 9),
(15, 'mohamed1', '2025-07-29 08:11:00', 'hamdi', 9),
(17, 'pillow', '2025-07-31 04:44:37', 'hamdi', 9);

-- --------------------------------------------------------

--
-- Table structure for table `production_batch`
--

CREATE TABLE `production_batch` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `image1` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `added_by` varchar(100) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `product_description` text DEFAULT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `production_batch`
--

INSERT INTO `production_batch` (`id`, `product_id`, `quantity`, `image1`, `image2`, `image3`, `created_at`, `added_by`, `branch_id`, `product_description`, `purchase_price`) VALUES
(20, 12, 30, 'uploads/production_batches/batch_image_6881c4abaf7da.jpeg', 'uploads/production_batches/batch_image_6881c4abb0401.jpeg', 'uploads/production_batches/batch_image_6881c4abb0d8b.jpeg', '2025-07-24 07:29:15', 'hamdi', 9, 'brkimo fiican oo raaxo leh . hurdada uroon wll waa raqiis ka faaideeso', 35.00),
(22, 13, 13, 'uploads/production_batches/batch_image_6889041bacc8b.jpeg', NULL, NULL, '2025-07-29 19:25:47', 'hamdi', 9, 'sariir raaxoo leh oo qurxan lamaanaha loogu talagalay', 12.00);

-- --------------------------------------------------------

--
-- Table structure for table `product_sales`
--

CREATE TABLE `product_sales` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `given_by` varchar(100) NOT NULL,
  `sale_date` datetime DEFAULT current_timestamp(),
  `sale_status` varchar(20) DEFAULT 'completed',
  `payment_method` enum('EVC','Zaad','Edahab') NOT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `password`) VALUES
(1, 'Bashir The Dev', 'bashiira', '$2y$10$Fd6s9FDxqZnd49NBE699kensWg.km3eXsNJypvhz22bOsLinBQRy6'),
(2, 'mohamed bashir nuh', 'mohamed', '$2y$10$ywTc9w2C2tWo7v8jii/eQeRG1kDFANVrJBXzvCxkR98RtZY5wobHq'),
(3, 'hamid farah', 'hamdi', '$2y$10$jZJSr31ss3EGIeSwWkrwbe4MApW0cxzjA0PNwyQnVki8WPsWVbYhO'),
(4, 'hamdi gedi culusow', 'hamdi123', '$2y$10$HDmhwlxkhHUxgnYYZI28ce3FTSxTsPPdbv.1VCEXzdBMZrnW5Msw2'),
(6, 'abdi kaafi farah', 'abdi', '$2y$10$6HabceRiflbwa7CXLzY1UeEbvNqEm6hiFU5gpDo/tofrqHrnzIg4.'),
(7, 'waraaqad', 'waraaqad', '$2y$10$Ospp0CSfJl1oJgX6yDa2LOkC4AZQanlvjyny1TDD4yIXwUFQsSz8G'),
(8, 'naasir farah', 'naasir', '$2y$10$HK4EW5i12NNG11GHcC5iA.NFfD4omt9L.fIFzCZk/nrUtDlX4YRsa');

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
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buy_product`
--
ALTER TABLE `buy_product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_product_id` (`product_id`),
  ADD KEY `idx_purchase_date` (`purchase_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `our_products`
--
ALTER TABLE `our_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_batch`
--
ALTER TABLE `production_batch`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_batch` (`product_id`);

--
-- Indexes for table `product_sales`
--
ALTER TABLE `product_sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sales_product` (`product_id`);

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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `buy_product`
--
ALTER TABLE `buy_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `our_products`
--
ALTER TABLE `our_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `production_batch`
--
ALTER TABLE `production_batch`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `product_sales`
--
ALTER TABLE `product_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`);

--
-- Constraints for table `production_batch`
--
ALTER TABLE `production_batch`
  ADD CONSTRAINT `fk_product_batch` FOREIGN KEY (`product_id`) REFERENCES `our_products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_sales`
--
ALTER TABLE `product_sales`
  ADD CONSTRAINT `fk_sales_product` FOREIGN KEY (`product_id`) REFERENCES `our_products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
