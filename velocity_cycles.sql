-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 11, 2026 at 10:59 AM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `velocity_cycles`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `added_at`) VALUES
(1, 2, 1, 1, '2026-03-01 12:13:42'),
(2, 2, 3, 1, '2026-03-01 12:13:51'),
(3, 3, 1, 1, '2026-03-01 12:20:03'),
(4, 3, 4, 1, '2026-03-01 12:20:10');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`) VALUES
(1, 'What are your hours?', 'We are open 24/7 for online orders.'),
(2, 'Do you offer delivery?', 'Yes, we deliver to all cities locally.'),
(3, 'How can I track my order?', 'You can check your order status from the user dashboard.');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `department`, `message`, `created_at`) VALUES
(1, 'besan', 'besanmohammd4@gmail.com', '0555555555', 'Business', 'xxxx', '2026-03-01 12:14:21'),
(2, 'besan', 'besanmohammd4@gmail.com', '0555555555', 'Business', '0000000000000000', '2026-03-01 12:19:22');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `quantity` int DEFAULT '1',
  `status` varchar(50) DEFAULT 'Pending',
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `product_name`, `customer_name`, `phone`, `address`, `quantity`, `status`, `order_date`) VALUES
(1, 'General Inquiry', 'Besan Mohammd', '0597681377', 'Al-Shawka Area, near Girls School, Gaza', 1, 'Pending', '2026-03-01 12:17:58'),
(2, 'General Inquiry', 'mo', '05555555', '0000', 1, 'Pending', '2026-03-01 12:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `brand`, `price`, `image`, `description`) VALUES
(1, 'Hybrid Electric Bike', 'Bianchi', '999.00', 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?q=80&w=800', 'High quality hybrid electric bike for city tours.'),
(2, 'Parkwood Electric', 'Cannondale', '1200.00', 'https://images.unsplash.com/photo-1532298229144-0ee0557fb3c2?q=80&w=800', 'Power and comfort in one electric bike.'),
(3, 'Pro Bike Vortex', 'Specialized', '768.00', 'https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?q=80&w=800', 'Fast and light bike for professional riders.'),
(4, 'Mountain Warrior', 'Trek', '1550.00', 'https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?q=80&w=800', 'Best choice for mountain roads and off-road.'),
(5, 'Desert Stormer', 'Scott', '850.00', 'https://images.unsplash.com/photo-1532298229144-0ee0557fb3c2?q=80&w=800', 'Built to handle sand and rough desert tracks.'),
(6, 'Neon Speedster', 'Giant', '1100.00', 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?q=80&w=800', 'Ultra light frame for maximum street speed.'),
(7, 'Classic Urban', 'Canyon', '540.00', 'https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?q=80&w=800', 'Elegant and simple design for daily commuting.'),
(8, 'xx', 'xx', '0.09', 'https://share.google/images/PeQNIN3S07QQoEvAg', 'xxx');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'customer',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$cbaHkQX2K4i75zzetWT7wejF7uhXKXNTsxLwHLvfdwzFgbUXoeZX6', 'admin'),
(2, 'besan', '$2y$10$nH2Rj2b3Q4Vol7nxonL7VO5BubX16xbabnx9EOPDtW/tQHLD.E.IO', 'customer'),
(3, 'mo', '$2y$10$4vzaPaSUrn2SSDPPOYptoO6qbQtNuflSJ01UZZGlLeb5SofGLE2S2', 'customer');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
