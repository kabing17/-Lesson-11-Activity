-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2026 at 04:42 AM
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
-- Database: `online_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `payment_reference` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `payment_status`, `payment_reference`, `created_at`) VALUES
(4, 1, 798.00, 'failed', '', '2026-03-18 20:07:35'),
(5, 1, 1197.00, 'failed', '', '2026-03-18 20:17:08'),
(6, 1, 1596.00, 'failed', '', '2026-03-18 21:02:03'),
(7, 1, 2244.00, 'paid', '', '2026-03-19 02:56:42'),
(8, 1, 898.00, 'paid', '', '2026-03-19 03:00:20'),
(9, 1, 1696.00, 'failed', '', '2026-03-19 03:07:24'),
(10, 1, 1596.00, 'paid', '', '2026-03-19 03:07:52'),
(11, 1, 898.00, 'paid', '', '2026-03-19 03:12:26'),
(12, 1, 1197.00, 'paid', '', '2026-03-19 03:14:48'),
(13, 1, 947.00, 'paid', '', '2026-03-19 03:17:13');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 4, 12, 2, 399.00),
(2, 5, 12, 3, 399.00),
(3, 6, 12, 4, 399.00),
(4, 7, 12, 5, 399.00),
(5, 7, 16, 1, 249.00),
(6, 8, 19, 1, 399.00),
(7, 8, 13, 1, 499.00),
(8, 9, 13, 1, 499.00),
(9, 9, 12, 3, 399.00),
(10, 10, 12, 3, 399.00),
(11, 10, 15, 1, 399.00),
(12, 11, 17, 1, 599.00),
(13, 11, 14, 1, 299.00),
(14, 12, 15, 1, 399.00),
(15, 12, 19, 1, 399.00),
(16, 12, 21, 1, 399.00),
(17, 13, 14, 1, 299.00),
(18, 13, 16, 1, 249.00),
(19, 13, 15, 1, 399.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`) VALUES
(12, 'Blush', 'Fit Me Blush', 399.00, 'Blush.png'),
(13, 'Bronzer', 'Fit Me Bronzer', 499.00, 'Bronzer.png'),
(14, 'Concealer', 'Fit Me Concealer', 299.00, 'Concealer.png'),
(15, 'Contour', 'Fit Me Contour Stick', 399.00, 'Contour.png'),
(16, 'Eyeliner', 'Fit Me Eyeliner', 249.00, 'Eyeliner.png'),
(17, 'Eyeshadow Palette', 'Fit Me Eyeshadow Palette', 599.00, 'Eyeshadow Palette.png'),
(18, 'Foundation', 'Fit Me Matte + Poreless Foundation', 399.00, 'Foundation.png'),
(19, 'Highlighter', 'Fit Me Highlighter', 399.00, 'Highlighter.png'),
(20, 'Primer', 'Fit Me Primer', 499.00, 'primer.png'),
(21, 'Setting Powder', 'Fit Me Loose Finishing Powder', 399.00, 'Setting Powder.png'),
(22, 'Setting Spray', 'Fit Me Setting Spray', 499.00, 'Setting Spray.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Marianne', 'mariannepantinople45@gmail.com', '$2y$10$9oMuYsK7ArJhBppzPuhtYOrJ8ciVHO6yTDzUGs5/Pj2XQaroMyODy', '2026-03-18 20:07:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
