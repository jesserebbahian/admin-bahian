-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2026 at 03:49 AM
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
-- Database: `auth-jb`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'jessereb', 'micaellabacalso.202400826@gmail.com', '$2y$10$V2M3zWHWgxD5KtMAqM4zfOMKTWQ787PgQp2ufJTG7IjoXVZzB1OPy', 'admin', '2026-06-22 01:51:53'),
(7, 'jboyskie', 'jboy@gmail.com', '$2y$10$q5E.j.vYtWHJtltbBwiFdeQtQSqIBR3/hy1ufQu4qNTj5f.CalnQ.', 'staff', '2026-06-23 01:13:19'),
(8, 'salman', 'salman@gmail.com', '$2y$10$IgHeaEE2BGDq59.5LnEgd.5jmuzRYGuyRNIgpnVMWpgcSeKtCUNoC', 'staff', '2026-06-23 01:16:50'),
(9, 'admin', 'admin@gmail.com', '$2y$10$hpatobSGNnFcyug.U21RdObfiONSzpNuiedSxUAWhCpVlO0nSTCYy', 'admin', '2026-06-23 01:18:00'),
(10, 'jesserebb', 'jesserebb@gmail.com', '$2y$10$58lRmehZR9i/nGFkdJI.8OR4FbVCslnzIAXDArIhP6DBO/GB0DOZm', 'admin', '2026-06-23 01:26:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
