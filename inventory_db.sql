-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 07:06 AM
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
-- Database: `inventory_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `quantity`) VALUES
(6, 't', 'erf', 999.00, -2088),
(7, 'sadf', '', 2.00, 15),
(8, 'asdfasd', 'asdxc', 12.00, 2),
(9, 'sabon', 'fgh', 123.00, 2),
(10, 'werf', '3', 12.00, 14),
(17, 'fr', 'fr', 1.00, 0),
(18, '2w', 's2', 1.00, 0),
(19, 'd', 'f', 2.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `stock_logs`
--

CREATE TABLE `stock_logs` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `type` varchar(10) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_logs`
--

INSERT INTO `stock_logs` (`id`, `product_id`, `type`, `quantity`, `date`) VALUES
(1, 1, 'IN', 8, '2026-05-04 06:29:44'),
(2, 1, 'OUT', 2, '2026-05-04 06:37:11'),
(3, 1, 'OUT', 2, '2026-05-04 06:37:17'),
(4, 1, 'IN', 6566, '2026-05-04 06:37:24'),
(5, 2, 'IN', 1000, '2026-05-04 06:38:41'),
(6, 2, 'OUT', 999, '2026-05-04 06:38:57'),
(7, 2, 'IN', 123, '2026-05-04 06:39:30'),
(8, 3, 'IN', 10000, '2026-05-04 06:39:39'),
(9, 2, 'IN', 123456789, '2026-05-04 06:39:47'),
(10, 2, 'OUT', 100000, '2026-05-04 06:40:02'),
(11, 2, 'OUT', 1000000, '2026-05-04 06:40:11'),
(12, 2, 'OUT', 122356913, '2026-05-04 06:40:30'),
(13, 2, 'IN', 70, '2026-05-04 06:41:08'),
(14, 4, 'IN', 149, '2026-05-04 06:42:28'),
(15, 2, 'IN', 123451234, '2026-05-04 06:54:34'),
(16, 4, 'OUT', 44, '2026-05-04 06:58:13'),
(17, 4, 'OUT', 8, '2026-05-04 06:58:18'),
(18, 2, 'OUT', 1234567, '2026-05-04 08:03:05'),
(19, 2, 'OUT', 123456789, '2026-05-04 08:03:16'),
(20, 2, 'IN', 123456789, '2026-05-04 08:03:22'),
(21, 2, 'OUT', 1234567, '2026-05-04 08:03:26'),
(22, 2, 'OUT', 23456, '2026-05-04 08:03:32'),
(23, 2, 'OUT', 234567, '2026-05-04 08:03:36'),
(24, 2, 'OUT', 12072414, '2026-05-04 08:03:48'),
(25, 2, 'OUT', 108651733, '2026-05-04 08:04:03'),
(26, 2, 'IN', 100, '2026-05-04 08:04:30'),
(27, 5, 'IN', 4045, '2026-05-04 08:16:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, NULL, NULL, '$2y$10$YgZv4ZIoDXQ4Sy4PSKKAP.OfUp70TKOC.bGnGFR2eMG3x2vHU04Hu', 'admin'),
(2, 'ver', 'ver@gmail.com', '$2y$10$IMRqPTV0EI36hJzWI7nKdeAEWd.2Qf7oj0ze4xizeLaNxxhJMVoRK', 'admin'),
(3, 'jp', 'pj@gmail.com', '$2y$10$C7jxrA3.GV5UTyUahitTNuyQ9EGX/zyRMwwQToJZ3QgkdzGP.ZCli', 'admin'),
(4, 'mitch', 'm@gmail.com', '$2y$10$vemTyWwd4.VwBIPUlKKEQO4HDqC1iBq.VWZUcdIUab5vO8Tj2OoCK', 'admin'),
(5, 'v', 'v@gmail.com', '$2y$10$ma1YmST0KZTz.beqRHgH1e24sDnZUpH/jLgwQ7i7vCZqaTPanzcX6', 'user'),
(6, 'yu', 'r@gmail.com', '$2y$10$Ze.zpJbjttS2R5cfRycaCOETWd8Kc5wRrXGkQ.Sqd7tuh7Jciq4eO', 'user'),
(7, 'njk', 'vr@gmail.com', '$2y$10$Tyy0XfxU081miOvnDTp.8uprgu1BRfceKMqA7yQKPDepRrNtvAXYG', 'user'),
(8, 'dfn', 'verto@gmail.com', '$2y$10$FZeC5su18XYkyARDiwXKcOhaXlLTP5l0o1ugpzw5pzPcIK4/x6lPe', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_logs`
--
ALTER TABLE `stock_logs`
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
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `stock_logs`
--
ALTER TABLE `stock_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
