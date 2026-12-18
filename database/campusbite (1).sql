-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 03:50 AM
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
-- Database: `campusbite`
--

-- --------------------------------------------------------

--
-- Table structure for table `cafeteria_settings`
--

CREATE TABLE `cafeteria_settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `cafeteria_name` varchar(100) NOT NULL,
  `location` varchar(150) NOT NULL,
  `operating_status` enum('Open','Closed','Maintenance') NOT NULL DEFAULT 'Open',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cafeteria_settings`
--

INSERT INTO `cafeteria_settings` (`id`, `cafeteria_name`, `location`, `operating_status`, `updated_at`) VALUES
(1, 'CampusBite Cafeteria', 'Main Cafeteria / Food Court', 'Open', '2026-10-13 07:33:34');

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `vegetarian` tinyint(1) NOT NULL DEFAULT 1,
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `name`, `description`, `category`, `price`, `image`, `vegetarian`, `available`, `created_at`) VALUES
(1, 'Veg Cheese Burger', 'Crispy vegetable patty with cheese and fresh salad.', 'Burgers', 80.00, 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 1, '2026-10-13 06:54:04'),
(2, 'Paneer Wrap', 'Spiced paneer with crunchy vegetables in a soft wrap.', 'Meals', 70.00, 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=700&q=80', 1, 1, '2026-10-13 06:54:04'),
(3, 'Margherita Pizza', 'Tomato, mozzarella and basil on a crisp base.', 'Pizza', 120.00, 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=700&q=80', 1, 1, '2026-10-13 06:54:04'),
(4, 'Masala Dosa', 'Golden dosa with potato masala and chutneys.', 'Breakfast', 60.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRofcVMhxFwDS1PzCCaYtn6S9v27B4xmvk0FgIScIvnbA&s=10', 1, 1, '2026-10-13 06:54:04'),
(5, 'Cold Coffee', 'Chilled, creamy coffee with a cocoa dusting.', 'Drinks', 50.00, 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=700&q=80', 1, 1, '2026-10-13 06:54:04'),
(6, 'Chicken Burger', 'Grilled chicken with lettuce and signature sauce.', 'Burgers', 110.00, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=700&q=80', 0, 0, '2026-10-13 06:54:04'),
(7, 'Chocolate Brownie', 'Fudgy chocolate brownie, baked fresh today.', 'Desserts', 65.00, 'https://plus.unsplash.com/premium_photo-1716152295675-595f7a5a1d54?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 1, '2026-10-13 06:54:04'),
(9, 'Fresh pepperoni sausage pizza', 'Fresh pepperoni sausage pizza', 'Pizza', 300.00, 'https://images.unsplash.com/photo-1700760934249-93efbb574d23?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 1, '2026-10-15 14:29:41'),
(10, 'french fries with salt', 'french fries with salt', 'Meals', 70.00, 'https://plus.unsplash.com/premium_photo-1672774750509-bc9ff226f3e8?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 1, '2026-10-15 14:32:58');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_number` varchar(30) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_phone` varchar(30) NOT NULL,
  `pickup_location` varchar(100) NOT NULL,
  `pickup_time` varchar(50) NOT NULL,
  `special_instructions` text DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `student_id`, `customer_email`, `customer_phone`, `pickup_location`, `pickup_time`, `special_instructions`, `payment_method`, `subtotal`, `fee`, `total`, `status`, `created_at`) VALUES
(1, 'CB-20261015172612-305D16', 1, 'CampusBite Admin', '11499', 'admin@campus.edu', '7867797809', 'Main Cafeteria', 'ASAP', '', 'Pay at Counter', 50.00, 0.00, 50.00, 'Completed', '2026-10-15 15:26:12'),
(2, 'CB-20261021084915-000615', 7, 'Chirag Sapara', '11499', 'chiagsapara405@gmail.com', '7867797809', 'Main Cafeteria', 'ASAP', '', 'Pay at Counter', 500.00, 0.00, 500.00, 'Completed', '2026-10-21 06:49:15'),
(3, 'CB-20261021085621-B653BC', 7, 'Chirag Sapara', '11499', 'chiagsapara405@gmail.com', '7867797809', 'Main Cafeteria', 'ASAP', '', 'Pay at Counter', 80.00, 0.00, 80.00, 'Completed', '2026-10-21 06:56:21'),
(4, 'CB-20261126050607-47D774', 7, 'Chirag Sapara', '11499', 'chiagsapara405@gmail.com', '7867797809', 'Main Cafeteria', 'ASAP', '', 'Pay at Counter', 170.00, 0.00, 170.00, 'Completed', '2026-11-26 04:06:07'),
(5, 'CB-20261128144932-67DEFD', 8, 'Chirag Sapara', '1010', 'chiagsapara@gmail.com', '7867797809', 'Main Cafeteria', 'ASAP', '', 'Pay at Counter', 70.00, 0.00, 70.00, 'Completed', '2026-11-28 13:49:32'),
(6, 'CB-20261128154110-B2F503', 1, 'CampusBite Admin', '1010', 'admin@campus.edu', '5464754789', 'Main Cafeteria', 'ASAP', '', 'Pay at Counter', 80.00, 0.00, 80.00, 'Completed', '2026-11-28 14:41:10'),
(7, 'CB-20261128161019-7E2D0F', 1, 'CampusBite Admin', '1010', 'admin@campus.edu', '7867797809', 'Main Cafeteria', 'ASAP', '', 'Pay at Counter', 80.00, 0.00, 80.00, 'Completed', '2026-11-28 15:10:19'),
(8, 'CB-20261128161543-50409A', 8, 'Chirag Sapara', '1010', 'chiagsapara@gmail.com', '7867797809', 'Main Cafeteria', 'ASAP', '', 'Pay at Counter', 60.00, 0.00, 60.00, 'Completed', '2026-11-28 15:15:43'),
(9, 'CB-20261214090617-DDE349', 8, 'Chirag Sapara', '1010', 'chiagsapara@gmail.com', '7867797809', 'Main Cafeteria', 'ASAP', '', 'Pay at Counter', 120.00, 0.00, 120.00, 'Preparing', '2026-12-14 08:06:17');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `food_id` int(10) UNSIGNED DEFAULT NULL,
  `food_name` varchar(100) NOT NULL,
  `food_image` varchar(255) DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `item_total` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `food_id`, `food_name`, `food_image`, `quantity`, `unit_price`, `item_total`, `created_at`) VALUES
(1, 1, 5, 'Cold Coffee', 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=700&q=80', 1, 50.00, 50.00, '2026-10-15 15:26:12'),
(2, 2, 1, 'Veg Cheese Burger', 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 80.00, 80.00, '2026-10-21 06:49:15'),
(3, 2, 10, 'french fries with salt', 'https://plus.unsplash.com/premium_photo-1672774750509-bc9ff226f3e8?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 70.00, 70.00, '2026-10-21 06:49:15'),
(4, 2, 9, 'Fresh pepperoni sausage pizza', 'https://images.unsplash.com/photo-1700760934249-93efbb574d23?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 300.00, 300.00, '2026-10-21 06:49:15'),
(5, 2, 5, 'Cold Coffee', 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=700&q=80', 1, 50.00, 50.00, '2026-10-21 06:49:15'),
(6, 3, 1, 'Veg Cheese Burger', 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 80.00, 80.00, '2026-10-21 06:56:21'),
(7, 4, 5, 'Cold Coffee', 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=700&q=80', 2, 50.00, 100.00, '2026-11-26 04:06:07'),
(8, 4, 2, 'Paneer Wrap', 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=700&q=80', 1, 70.00, 70.00, '2026-11-26 04:06:07'),
(9, 5, 2, 'Paneer Wrap', 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=700&q=80', 1, 70.00, 70.00, '2026-11-28 13:49:32'),
(10, 6, 1, 'Veg Cheese Burger', 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 80.00, 80.00, '2026-11-28 14:41:10'),
(11, 7, 1, 'Veg Cheese Burger', 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 1, 80.00, 80.00, '2026-11-28 15:10:19'),
(12, 8, 4, 'Masala Dosa', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRofcVMhxFwDS1PzCCaYtn6S9v27B4xmvk0FgIScIvnbA&s=10', 1, 60.00, 60.00, '2026-11-28 15:15:43'),
(13, 9, 3, 'Margherita Pizza', 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=700&q=80', 1, 120.00, 120.00, '2026-12-14 08:06:17');

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `pickup_location` varchar(100) DEFAULT 'Main Cafeteria',
  `dietary_preference` enum('No Preference','Vegetarian') NOT NULL DEFAULT 'No Preference',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `student_id`, `phone`, `course`, `pickup_location`, `dietary_preference`, `created_at`, `updated_at`) VALUES
(1, 7, '', '', 'BCA', 'Main Cafeteria', 'Vegetarian', '2026-10-13 07:20:42', '2026-10-13 07:20:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','staff','admin') NOT NULL DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'CampusBite Admin', 'admin@campus.edu', '$2y$10$TJURVdjGxTmwP3pa3YrJW.cX7G1mLx4M1k8UzF6wyC.AEGMjcAUFi', 'admin', '2026-10-13 04:50:49'),
(7, 'Chirag Sapara', 'chiagsapara405@gmail.com', '$2y$10$Szj6Qk0M6Udr8nTJfo.sa.G87Agk.J4wB0tFuC8LiDFR9.xrkU7YK', 'staff', '2026-10-13 05:17:53'),
(8, 'Chirag Sapara', 'chiagsapara@gmail.com', '$2y$10$sOfpr3DDPxH0dfh8g8Hl6OWQBk3VTcEbT3RZUhRBd2My/cb5mVrwu', 'student', '2026-11-28 13:48:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cafeteria_settings`
--
ALTER TABLE `cafeteria_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_orders_order_number` (`order_number`),
  ADD KEY `idx_orders_user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_food` (`food_id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_food` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
