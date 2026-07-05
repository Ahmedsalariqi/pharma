-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2023 at 08:40 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `_medcin`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_medicine`
--

CREATE TABLE `tbl_medicine` (
  `medicine_id` int(11) NOT NULL,
  `batch_no` varchar(15) NOT NULL,
  `name` varchar(50) NOT NULL,
  `specification` varchar(100) NOT NULL,
  `image` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `measurement` varchar(15) NOT NULL,
  `remarks` varchar(100) NOT NULL,
  `price` float NOT NULL,
  `retail_price` float NOT NULL,
  `quantity_on_hand` int(6) NOT NULL,
  `expiry_date` date NOT NULL,
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_medicine`
--

INSERT INTO `tbl_medicine` (`medicine_id`, `batch_no`, `name`, `specification`, `image`, `category_id`, `type_id`, `supplier_id`, `measurement`, `remarks`, `price`, `retail_price`, `quantity_on_hand`, `expiry_date`, `created_by`) VALUES
(2, '123', 'Pandol', 'headache', 'upload/product_05.png', 1, 1, 6, '100 mg', 'rmk', 100, 90, 200, '2023-10-11', 17),
(3, '1', 'mitrovitch', 'this for people who can not talk', 'upload/product_05.png', 10, 1, 6, '200 mg', 'yes ', 200, 21, 9, '2023-10-18', 22),
(4, '1', 'aya moh', 'this for people who can not talk', 'upload/bowl-2.png', 6, 4, 7, '300 mg', 'yes ', 200, 180, 10000, '2023-10-30', 36);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_medicine_category`
--

CREATE TABLE `tbl_medicine_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(30) NOT NULL,
  `created_date` date NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_medicine_category`
--

INSERT INTO `tbl_medicine_category` (`category_id`, `category_name`, `created_date`, `created_by`) VALUES
(1, 'Heart', '2023-03-03', 1),
(6, 'h', '2023-03-03', 12),
(8, 'mohammed', '2023-03-03', 12),
(9, 'Aymen', '2023-03-04', 12),
(10, 'yemen', '2023-03-04', 12);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_medicine_type`
--

CREATE TABLE `tbl_medicine_type` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(30) NOT NULL,
  `created_date` date NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_medicine_type`
--

INSERT INTO `tbl_medicine_type` (`type_id`, `type_name`, `created_date`, `created_by`) VALUES
(1, 'Healthy', '2023-03-03', 1),
(4, 'jjlk', '2023-03-03', 12),
(5, 'jhjjjk', '2023-03-03', 12),
(6, 'jjkljlkjkkml', '2023-03-03', 12),
(8, '888', '2023-03-03', 12);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_receiving`
--

CREATE TABLE `tbl_receiving` (
  `receiving_id` int(11) NOT NULL,
  `batch_no` varchar(30) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `price` float NOT NULL,
  `quantity` int(6) NOT NULL,
  `amount` float NOT NULL,
  `remarks` varchar(50) NOT NULL,
  `reference_no` varchar(30) NOT NULL,
  `date_received` date NOT NULL,
  `processed_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_request`
--

CREATE TABLE `tbl_request` (
  `request_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `measurement` varchar(15) NOT NULL,
  `price` float NOT NULL,
  `quantity` int(6) NOT NULL,
  `amount` float NOT NULL,
  `date_processed` date NOT NULL,
  `processed_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_return`
--

CREATE TABLE `tbl_return` (
  `return_id` int(11) NOT NULL,
  `batch_no` varchar(15) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `price` float NOT NULL,
  `quantity` int(6) NOT NULL,
  `amount` float NOT NULL,
  `remarks` varchar(50) NOT NULL,
  `reference_no` varchar(30) NOT NULL,
  `date_returned` date NOT NULL,
  `processed_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_role`
--

CREATE TABLE `tbl_role` (
  `id` int(11) NOT NULL,
  `name` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_role`
--

INSERT INTO `tbl_role` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stock_out`
--

CREATE TABLE `tbl_stock_out` (
  `stock_out_id` int(11) NOT NULL,
  `batch_no` varchar(15) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `price` float NOT NULL,
  `quantity` int(6) NOT NULL,
  `amount` float NOT NULL,
  `reference_no` varchar(30) NOT NULL,
  `date_processed` date NOT NULL,
  `processed_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_supplier`
--

CREATE TABLE `tbl_supplier` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  `status` int(1) NOT NULL DEFAULT 1,
  `created_date` date NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `last_modified_date` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`supplier_id`, `supplier_name`, `description`, `status`, `created_date`, `created_by`, `updated_by`, `last_modified_date`) VALUES
(6, 'mohammed', 'asasasd', 0, '2023-10-09', 17, 22, '2023-10-20'),
(7, 'waleed', 'he is our main supplier for tramadol', 1, '2023-10-18', 22, 22, '2023-10-18'),
(8, 'marwan', 'he is from maron company', 1, '2023-10-20', 22, 22, '2023-10-20');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(30) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `password` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `role_id` int(1) NOT NULL DEFAULT 2,
  `account_status` int(1) NOT NULL DEFAULT 1,
  `phone_number` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `brithdata` date DEFAULT NULL,
  `aboutme` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `username`, `email`, `password`, `role_id`, `account_status`, `phone_number`, `address`, `brithdata`, `aboutme`, `image`) VALUES
(32, 'massive', 'massive@gmail.com', '$2y$10$wuTOI8LXwnL0.6XhWaMd2ePufgAdIxXZYTPKp5SfiMsDxy9/b135q', 1, 1, NULL, NULL, NULL, NULL, NULL),
(33, 'antony', 'antony@gmail.com', '$2y$10$emBxjUU5x4rdkImszxh5ZuBMqyYGdAIE9B92qSLMIj0ksBwtNnZwK', 2, 1, NULL, NULL, NULL, NULL, NULL),
(34, 'mosalah', 'mosalah@gmail.com', '$2y$10$cOYYi3OFY5PCkvXSxjFSUuunUb2QS0mcm3pR5X85VjisdxNcpx1hW', 2, 1, NULL, NULL, NULL, NULL, NULL),
(35, 'mm', 'mm@gmail.com', '$2y$10$vdf/X26Utv4C1G9PKhawC.q.3hDW4AyOdNT/JnibEV.CoK84cwog6', 2, 1, NULL, NULL, NULL, NULL, NULL),
(36, 'waleed', 'waleedalabsi71@gmail.com', '$2y$10$idvd2XdP/OsRQ/ZBU4603OQgjqoJDHcJWf4syM17qC74g0Gr.pC0a', 1, 1, NULL, NULL, NULL, NULL, NULL),
(37, 'Ahmed', 'aj3504791@gmail.com', '$2y$10$RiwQZhZSBHRrxFbTeX0ig.LXoX.Y.JwhTCeIul.YRKjMwQH1ujmeW', 1, 1, NULL, NULL, NULL, NULL, NULL),
(38, 'messi', 'messi@yahoo.com', '$2y$10$lmejpEoUHFll/OwlX8dAj.HHOj4i32VY.dCIg.3s5D0sMvIhWvNXy', 2, 1, NULL, NULL, NULL, NULL, NULL),
(39, 'Alseeni', 'Alseeni@gmail.com', '$2y$10$Us9RI3UPuJIY3mWs2BJvJuqCe0W755J30.NZgzrDJ4b1Ts2byEr5e', 2, 1, NULL, NULL, NULL, NULL, NULL),
(40, 'mmm', 'mmm@gmail.com', '$2y$10$Kzivzx6p/IAlon4F.LbkYeWCKXgkYHJKLxDvCSSNBKKuOELhcrWva', 2, 1, NULL, NULL, NULL, NULL, NULL),
(41, 'nymar', 'nymar@gmail.com', '$2y$10$AwFvzmUq4NtAJPmgKX8w2OjasbvTCQnmxD8SAnsdZPzz6DF81bHw.', 2, 1, NULL, NULL, NULL, NULL, NULL),
(42, 'moussa', 'moussa@gmail.com', '$2y$10$WOjRcqgXg/Tu8tVTmIUZ0OPYoqoORq8S06fmABDeFEnABDQ8YXJEK', 2, 1, NULL, NULL, NULL, NULL, NULL),
(43, 'narmin', 'narmin@gmail.com', '$2y$10$orHnCwwp4la7FDv/5JEoPOXiJRNiNh6O4K48aNtkX4LaF2ImM/Jdi', 2, 0, NULL, NULL, NULL, NULL, NULL),
(44, 'moh', 'moh@gmail.com', '$2y$10$tGRFiAkaYZKKSlRjmY15pu3htuWFfWvqohtkiv6Fi86N8D/J58HNy', 2, 1, '0736365137', 'kk', '2023-10-17', 'ggggggggg', 'img-grid-3.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_medicine`
--
ALTER TABLE `tbl_medicine`
  ADD PRIMARY KEY (`medicine_id`);

--
-- Indexes for table `tbl_medicine_category`
--
ALTER TABLE `tbl_medicine_category`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `tbl_medicine_type`
--
ALTER TABLE `tbl_medicine_type`
  ADD PRIMARY KEY (`type_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `tbl_receiving`
--
ALTER TABLE `tbl_receiving`
  ADD PRIMARY KEY (`receiving_id`),
  ADD UNIQUE KEY `batch_no` (`batch_no`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `tbl_role`
--
ALTER TABLE `tbl_role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_email` (`email`),
  ADD UNIQUE KEY `uq_pass` (`password`) USING HASH,
  ADD KEY `fk_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_medicine`
--
ALTER TABLE `tbl_medicine`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_medicine_category`
--
ALTER TABLE `tbl_medicine_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_medicine_type`
--
ALTER TABLE `tbl_medicine_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
