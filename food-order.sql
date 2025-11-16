-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 31, 2025 at 05:21 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12
CREATE DATABASE IF NOT EXISTS `food-order` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `food-order`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- Database: `food-order`
-- Table structure for table `tbl_admin`


CREATE TABLE `tbl_admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;


-- Dumping data for table `tbl_admin`


INSERT INTO `tbl_admin` (`id`, `full_name`, `username`, `password`) VALUES
(23, 'Administrator', 'admin', '99d920cec4a374e56937082960bae31d');


-- Table structure for table `tbl_category`


CREATE TABLE `tbl_category` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;


-- Dumping data for table `tbl_category`

INSERT INTO `tbl_category` (`id`, `title`, `image_name`, `featured`, `active`) VALUES
(99, 'burger', 'Food_Category_554.jpg', 'Yes', 'Yes'),
(100, 'food', 'Food_Category_359.jpg', 'No', 'No'),
(130, 'snacks', 'Food_Category_754.jpg', 'Yes', 'Yes'),
(131, 'momo', 'Food_Category_305.jpg', 'Yes', 'Yes'),


;


-- Table structure for table `tbl_food`


CREATE TABLE `tbl_food` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;


-- Dumping data for table `tbl_food`


INSERT INTO `tbl_food` (`id`, `title`, `description`, `price`, `image_name`, `category_id`, `featured`, `active`) VALUES
(3, 'Pizza 4', '', 240, 'Food_4478.jpg', 99, 'Yes', 'No'),
(7, 'cotellet', '', 540, 'Food_1448.jpg', 99, 'Yes', 'No'),
(10, 'special', '', 780, 'Food_3776.jpg', 99, 'Yes', 'Yes'),
(13, 'snacks', '', 500, 'Food_8758.jpg', 99, 'No', 'No'),
(14, 'snacks', '', 500, 'Food_7762.jpg', 99, 'Yes', 'Yes');


-- Table structure for table `tb_order`


CREATE TABLE `tb_order` (
  `id` int(10) UNSIGNED NOT NULL,
  `food` varchar(150) NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `qty` int(11) NOT NULL,
  `total` decimal(10,0) NOT NULL,
  `order_date` datetime NOT NULL,
  `status` varchar(50) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `customer_contact` varchar(20) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;




INSERT INTO `tb_order` (`id`, `food`, `price`, `qty`, `total`, `order_date`, `status`, `customer_name`, `customer_contact`, `customer_email`, `customer_address`) VALUES
(1, 'special', 780, 1, 780, '2025-05-31 16:04:04', 'Ordered', 'suadfetudin', '0900000', 'suadfe@gmail.com', 'addis abeba');


-- Indexes for table `tbl_admin`

ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

-- Indexes for table `tbl_category`

ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`id`);

-- Indexes for table `tbl_food`

ALTER TABLE `tbl_food`
  ADD PRIMARY KEY (`id`);

-- Indexes for table `tb_order`

ALTER TABLE `tb_order`
  ADD PRIMARY KEY (`id`);


-- AUTO_INCREMENT for table `tbl_admin`

ALTER TABLE `tbl_admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;


-- AUTO_INCREMENT for table `tbl_category`

ALTER TABLE `tbl_category`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1048;


-- AUTO_INCREMENT for table `tbl_food`

ALTER TABLE `tbl_food`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;


-- AUTO_INCREMENT for table `tb_order`

ALTER TABLE `tb_order`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
