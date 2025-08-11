-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2025 at 06:03 AM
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
-- Database: `webdata`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `course` varchar(100) NOT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `added_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `name`, `email`, `course`, `updated_by`, `added_by`, `deleted_at`, `deleted_by`) VALUES
('', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', NULL, '2025-07-27 11:05:02', 25),
('', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', NULL, '2025-07-27 11:05:02', 25),
('', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', NULL, '2025-07-27 11:05:02', 25),
('', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', NULL, '2025-07-27 11:05:02', 25),
('', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', NULL, '2025-07-27 11:05:02', 25),
('', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', NULL, '2025-07-27 11:05:02', 25),
('', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', NULL, '2025-07-27 11:05:02', 25),
('', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', NULL, '2025-07-27 11:05:02', 25),
('s1', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', NULL, '2025-07-27 11:05:02', 25),
('123', 'abc', 'abc@gmail.com', 'bsit', '', NULL, '2025-07-26 22:03:53', 16),
('123', 'abc', 'abc@gmail.com', 'bsit', NULL, NULL, '2025-07-26 22:03:53', 16),
('421', 'Gundaya', 'gundaya@gmail.com', 'BSIT', NULL, 2, '2025-07-18 02:26:46', 8),
('c23-0131', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 10, '2025-07-27 11:05:02', 25),
('123', 'abc', 'abc@gmail.com', 'bsit', NULL, 3, '2025-07-26 22:03:53', 16),
('111', 'joan', 'joan@gmail.com', 'ss', NULL, 4, '2025-07-18 02:30:47', 8),
('2', 'lol', 'lol@gmail.com', 'lol', NULL, 8, '2025-07-18 02:30:48', 8),
('1', 'aiah ', 'aiah@gmail.com', 'law', 'p', 8, '2025-07-23 18:55:01', 14),
('kk', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 13, '2025-07-27 11:05:02', 25),
('05', 'Jovan Ocliaman', 'jovan@gmail.com', 'BSBA-2', 'Neville', 13, NULL, NULL),
('10', 'Jomari Ocliaman', 'jomari@gmail.com', 'BSAB-4', 'sigma', 13, NULL, NULL),
('10', 'Jomari Ocliaman', 'jomari@gmail.com', 'BSAB-4', 'sigma', 3, NULL, NULL),
('13', 'Joan Mae Ocliaman', 'joanmae@gmail.com', 'Graduated', 'Neville', 3, NULL, NULL),
('11', 'Jhoshxian', 'xian@gmail.com', 'GT', 'Lola C', 23, NULL, NULL),
('22', 'Elizabeth S. Rebonza', 'elizabethsrebonza@gmail.com', 'BSIT', 'Neville', 24, '2025-07-27 10:15:16', 25),
('00', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 25, '2025-07-27 11:05:02', 25),
('000', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 25, '2025-07-27 11:05:02', 25),
('0000', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 25, '2025-07-27 11:05:02', 25),
('03', 'Theo', 'theo@gmail.com', 'BSIT', NULL, 24, '2025-07-26 21:54:28', 24),
('099', 'nova', 'nova@gmail.com', 'BSIT', NULL, 25, '2025-07-26 22:03:52', 16),
('0123', 'abcd', 'abcd@gmail.com', 'LAW', NULL, 24, '2025-07-26 22:03:53', 16),
('12345', 'kapoyna', 'kapoy@gmail.com', 'bsa', NULL, 16, '2025-07-26 22:03:36', 16),
('357', 'sfff', 'regg@gg', 'adwsd', NULL, 16, '2025-07-26 22:27:27', 24),
('C25-0131', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 24, '2025-07-27 11:05:02', 25),
('123456', 'full name', 'email@gmail.com', 'course', NULL, 24, '2025-07-27 00:27:10', 27),
('c1', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 24, '2025-07-27 11:05:02', 25),
('147', 'Renzo Rubin', 'renzo@gmail.com', 'BSIT', NULL, 27, '2025-07-27 01:00:25', 25),
('741', 'gwen apuli', 'gwen@gmail.com', 'sw', NULL, 27, '2025-07-27 01:00:27', 25),
('258', 'Nova Canada', 'novas@gmail.com', 'BSIT', 'Carlito', 25, '2025-07-27 11:05:53', 25),
('369', 'patpat', 'pat@gmail.com', 'BSIT', NULL, 25, '2025-07-27 11:05:54', 25),
('963', 'alyka', 'lalays@gmail.com', 'BSIT', 'Carlito', 25, '2025-07-27 11:05:54', 25),
('c23-123', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 28, '2025-07-27 11:05:02', 25),
('789', 'pat', 'patrick@gmail.com', 'BSIT', NULL, 25, '2025-07-27 01:49:07', 25),
('a1', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 25, '2025-07-27 11:05:02', 25),
('a3', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 24, '2025-07-27 11:05:02', 25),
('c23-001', 'Rolimer Kirk Mercado', 'kirk@gmail.com', 'BSIT', 'Paul', 29, '2025-07-27 11:05:02', 25);

-- --------------------------------------------------------

--
-- Table structure for table `users_tbl`
--

CREATE TABLE `users_tbl` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('faculty','student') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_tbl`
--

INSERT INTO `users_tbl` (`id`, `firstname`, `lastname`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Janna', 'Ocliaman', 'admin1', '$2y$10$yM9loAxQc7pp3efFXnOg1.Vn4PcFEvkXHKmIrwXtFLfCEm9dvh7Mu', 'faculty', '2025-07-17 17:01:05'),
(2, 'Janna', 'Ocliaman', 'admin123', '$2y$10$uFQqu8a5K69y/apMCg6yueNXChhp9UNM6cX5GYrQsDa8j4CBDBImu', 'faculty', '2025-07-17 17:01:24'),
(3, 'sigma', 'yeah', 'sigma', '$2y$10$qRzUg8rWyqj9iziE9nbhY.gr/.Rg.36QExChbZt5UagGXciCO9O16', 'faculty', '2025-07-17 17:51:04'),
(4, 'lola', 'gwapa', 'lolag', '$2y$10$J.f46vJEexytdg9a1Qo56OMu0LGS0aVI4P7hQ9BkMUWv9I6PFglVi', 'faculty', '2025-07-17 18:04:10'),
(5, 'x', 'x', 'x', '$2y$10$bvrmo1dVXeq1wO31eRxz6O8XR1Ig.kzC8wtDMS8yhR9b39kHPHt6O', 'faculty', '2025-07-17 18:15:36'),
(7, 'm', 'm', 'm', '$2y$10$3W2q4XpGN0dro1mR6h4rQ.jifRITunpWg2eweh/das7Do82hO2hx2', 'faculty', '2025-07-17 18:16:12'),
(8, 'vv', 'vv', 'vv', '$2y$10$Jaxs1MOsD0NuLFi01UcuBe3jpQhCpNloOCXVlbLLq154cWCurkp2K', 'faculty', '2025-07-17 18:17:42'),
(9, 'bb', 'bb', 'bb', '$2y$10$SXt7TTS.5ep0rx93pSMZKe6.MfhFvGjtaf9lR67PhrAhf7LILf9f.', 'faculty', '2025-07-17 18:39:36'),
(13, 'p', 'p', 'p', '$2y$10$Qk0TAtIh6tAYLDpLB4507eflVJMeje3avlDKkNv3bswhvPXYSNQEi', 'faculty', '2025-07-17 18:41:13'),
(14, 'Carmen', 'Gaylawan', 'Lola C', '$2y$10$SCC7Yi9KJJ0NiHWS0bO/L.k0kiwCTgsjpdcl8rGBTEnT0Ytf5DXuG', 'faculty', '2025-07-23 10:24:32'),
(16, 'Neville', 'Idol', 'Neville', '$2y$10$/GyR06vqj65xKTy4VgP2Yuev/ZL3dKjIskPdiCVeRjHrVj8Ln4Dd2', 'faculty', '2025-07-23 10:26:09'),
(18, '', '', 'Ana', '$2y$10$w3CJ22pmo..OWClVg5LwweuL4RWQmk3nmqa0abKZSRYzfEsjKlNSe', 'faculty', '2025-07-23 10:31:22'),
(23, 'Jaina', 'Ocliaman', 'Jaina', '$2y$10$I6z/hoIZz4acVkYl/icpg.l7SkbloO1ja73iS6NZfFbPmQ7/IWqr6', 'faculty', '2025-07-23 10:49:21'),
(24, 'Janna', 'Ocliaman', 'Janna', '$2y$10$PzHJtqBHncSnAtjfXHoAeeybpcvHLLsJRZ0XPVdcc9XhHG5kbtaMS', 'faculty', '2025-07-23 10:58:16'),
(25, 'Carlito', 'Cabasag', 'Carlito', '$2y$10$4PBkjyfwzbKy22cAhRyEsujR.syIVkn.Ernsdnt2bcDD76y3zqIxq', 'faculty', '2025-07-26 13:17:21'),
(26, 'kapoy', 'na', 'kayo', '$2y$10$ybSbhmZuaj5Nrf/jyuB2ouVS/4teiTgVv/p5GbqhIbekEUSweBGby', 'faculty', '2025-07-26 14:44:56'),
(27, 'Adrian Pol', 'Peligrino', 'Adrian', '$2y$10$Oy87P.oprfwPMvyPgLpHguaJZf5ZGUK1a7xTdnvMriEuXYotqvSg2', 'faculty', '2025-07-26 16:24:46'),
(28, 'Maria Lyn', 'Saludes', 'Maria', '$2y$10$9Lqy3rQpjCeYwyK6qOYpaOfTNtzM6nAU8n0QTjKk2/ubsYyQS0mgO', 'faculty', '2025-07-26 17:33:08'),
(29, 'Paul', 'Diaz', 'Paul', '$2y$10$1ssPHV4p0Ys5ROGePJ2/l.tYIaYMTzvta1zYpVPE0.5WNyjITGVB6', 'faculty', '2025-07-27 02:05:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users_tbl`
--
ALTER TABLE `users_tbl`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users_tbl`
--
ALTER TABLE `users_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
