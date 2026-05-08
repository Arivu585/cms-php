-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 01, 2025 at 09:51 AM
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
-- Database: `db_cms_php`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `aid` int(11) NOT NULL,
  `aname` varchar(100) NOT NULL,
  `apass` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`aid`, `aname`, `apass`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_assignment`
--

CREATE TABLE `tbl_assignment` (
  `asgid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `descp` varchar(1000) NOT NULL,
  `clsid` int(11) NOT NULL,
  `subjid` int(11) NOT NULL,
  `stfid` int(11) NOT NULL,
  `agdate` date NOT NULL,
  `aedate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_assignment`
--

INSERT INTO `tbl_assignment` (`asgid`, `title`, `descp`, `clsid`, `subjid`, `stfid`, `agdate`, `aedate`) VALUES
(2, 'tst', 'tst', 4, 3, 1, '2025-02-01', '2025-02-28'),
(3, 'ugu', 'ugu', 4, 2, 1, '2025-02-01', '2025-02-03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_assignment_submit`
--

CREATE TABLE `tbl_assignment_submit` (
  `asgsmid` int(11) NOT NULL,
  `asgid` int(11) NOT NULL,
  `stdid` int(11) NOT NULL,
  `assignment` varchar(100) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_assignment_submit`
--

INSERT INTO `tbl_assignment_submit` (`asgsmid`, `asgid`, `stdid`, `assignment`, `date`) VALUES
(5, 3, 3, './assignments/08c74ab5f2d1d2f5201b76e6cfb59eea.pdf', '2025-02-01 06:02:40');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_attendance`
--

CREATE TABLE `tbl_attendance` (
  `attid` int(11) NOT NULL,
  `stdid` varchar(100) NOT NULL,
  `stfid` varchar(100) NOT NULL,
  `class_date` varchar(100) NOT NULL,
  `period` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL COMMENT '1=Present, 2=Late, 3=Absent, 4=Holiday',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_attendance`
--

INSERT INTO `tbl_attendance` (`attid`, `stdid`, `stfid`, `class_date`, `period`, `status`, `created_at`, `updated_at`) VALUES
(1, '3', '2', '2025-01-18', '3', '2', '2025-01-18 15:47:06', '2025-01-27 14:18:10'),
(2, '8', '2', '2025-01-18', '3', '2', '2025-01-18 15:47:06', '2025-01-27 14:18:10'),
(3, '14', '2', '2025-01-18', '3', '2', '2025-01-18 15:47:06', '2025-01-27 14:18:10'),
(4, '3', '1', '2025-01-18', '2', '3', '2025-01-20 16:06:47', '2025-01-26 14:50:06'),
(5, '8', '1', '2025-01-18', '2', '2', '2025-01-20 16:06:47', '2025-01-26 14:50:06'),
(6, '14', '1', '2025-01-18', '2', '1', '2025-01-20 16:06:47', '0000-00-00 00:00:00'),
(7, '3', '2', '2025-01-18', '1', '2', '2025-01-20 16:06:54', '2025-01-27 14:17:59'),
(8, '8', '2', '2025-01-18', '1', '2', '2025-01-20 16:06:54', '2025-01-27 14:17:59'),
(9, '14', '2', '2025-01-18', '1', '2', '2025-01-20 16:06:54', '2025-01-27 14:17:59'),
(10, '3', '1', '2025-01-18', '4', '3', '2025-01-20 16:07:04', '2025-01-26 15:13:17'),
(11, '8', '1', '2025-01-18', '4', '3', '2025-01-20 16:07:04', '2025-01-26 15:13:17'),
(12, '14', '1', '2025-01-18', '4', '3', '2025-01-20 16:07:04', '2025-01-26 15:13:17'),
(13, '3', '2', '2025-01-18', '5', '3', '2025-01-20 16:07:09', '2025-01-27 14:18:18'),
(14, '8', '2', '2025-01-18', '5', '1', '2025-01-20 16:07:09', '2025-01-27 14:18:18'),
(15, '14', '2', '2025-01-18', '5', '2', '2025-01-20 16:07:09', '2025-01-27 14:18:21'),
(16, '3', '1', '2025-01-19', '5', '3', '2025-01-20 16:07:34', '0000-00-00 00:00:00'),
(17, '8', '1', '2025-01-19', '5', '3', '2025-01-20 16:07:34', '0000-00-00 00:00:00'),
(18, '14', '1', '2025-01-19', '5', '3', '2025-01-20 16:07:34', '0000-00-00 00:00:00'),
(19, '3', '1', '2025-01-19', '4', '3', '2025-01-20 16:07:42', '0000-00-00 00:00:00'),
(20, '8', '1', '2025-01-19', '4', '3', '2025-01-20 16:07:42', '0000-00-00 00:00:00'),
(21, '14', '1', '2025-01-19', '4', '3', '2025-01-20 16:07:42', '0000-00-00 00:00:00'),
(22, '3', '1', '2025-01-19', '3', '3', '2025-01-20 16:07:45', '0000-00-00 00:00:00'),
(23, '8', '1', '2025-01-19', '3', '3', '2025-01-20 16:07:45', '0000-00-00 00:00:00'),
(24, '14', '1', '2025-01-19', '3', '3', '2025-01-20 16:07:45', '0000-00-00 00:00:00'),
(25, '3', '1', '2025-01-19', '2', '1', '2025-01-20 16:07:49', '0000-00-00 00:00:00'),
(26, '8', '1', '2025-01-19', '2', '1', '2025-01-20 16:07:49', '0000-00-00 00:00:00'),
(27, '14', '1', '2025-01-19', '2', '1', '2025-01-20 16:07:49', '0000-00-00 00:00:00'),
(28, '3', '1', '2025-01-19', '1', '2', '2025-01-20 16:07:53', '0000-00-00 00:00:00'),
(29, '8', '1', '2025-01-19', '1', '2', '2025-01-20 16:07:53', '0000-00-00 00:00:00'),
(30, '14', '1', '2025-01-19', '1', '2', '2025-01-20 16:07:53', '0000-00-00 00:00:00'),
(31, '2', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(32, '7', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(33, '9', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(34, '15', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(35, '17', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(36, '21', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(37, '22', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(38, '24', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(39, '25', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(40, '27', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(41, '33', '1', '2025-01-26', '1', '1', '2025-01-26 15:08:58', '0000-00-00 00:00:00'),
(42, '1', '2', '2025-01-27', '1', '1', '2025-01-27 15:11:42', '2025-01-27 15:13:09'),
(43, '4', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(44, '5', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(45, '6', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(46, '10', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(47, '11', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(48, '12', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(49, '13', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(50, '18', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(51, '19', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(52, '20', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(53, '29', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(54, '30', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(55, '31', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(56, '37', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(57, '38', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(58, '39', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(59, '40', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(60, '41', '2', '2025-01-27', '1', '4', '2025-01-27 15:11:42', '0000-00-00 00:00:00'),
(61, '1', '2', '2025-01-27', '2', '1', '2025-01-27 15:11:49', '2025-01-27 15:13:04'),
(62, '4', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(63, '5', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(64, '6', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(65, '10', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(66, '11', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(67, '12', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(68, '13', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(69, '18', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(70, '19', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(71, '20', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(72, '29', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(73, '30', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(74, '31', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(75, '37', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(76, '38', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(77, '39', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(78, '40', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(79, '41', '2', '2025-01-27', '2', '4', '2025-01-27 15:11:49', '0000-00-00 00:00:00'),
(80, '1', '2', '2025-01-27', '3', '1', '2025-01-27 15:11:56', '2025-01-27 15:13:14'),
(81, '4', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(82, '5', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(83, '6', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(84, '10', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(85, '11', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(86, '12', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(87, '13', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(88, '18', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(89, '19', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(90, '20', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(91, '29', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(92, '30', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(93, '31', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(94, '37', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(95, '38', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(96, '39', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(97, '40', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(98, '41', '2', '2025-01-27', '3', '4', '2025-01-27 15:11:56', '0000-00-00 00:00:00'),
(99, '1', '2', '2025-01-27', '4', '3', '2025-01-27 15:12:02', '2025-01-27 15:13:28'),
(100, '4', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(101, '5', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(102, '6', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(103, '10', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(104, '11', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(105, '12', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(106, '13', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(107, '18', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(108, '19', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(109, '20', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(110, '29', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(111, '30', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(112, '31', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(113, '37', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(114, '38', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(115, '39', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(116, '40', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(117, '41', '2', '2025-01-27', '4', '4', '2025-01-27 15:12:02', '0000-00-00 00:00:00'),
(118, '1', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(119, '4', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(120, '5', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(121, '6', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(122, '10', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(123, '11', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(124, '12', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(125, '13', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(126, '18', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(127, '19', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(128, '20', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(129, '29', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(130, '30', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(131, '31', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(132, '37', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(133, '38', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(134, '39', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(135, '40', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00'),
(136, '41', '2', '2025-01-27', '5', '4', '2025-01-27 15:12:09', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_class`
--

CREATE TABLE `tbl_class` (
  `clsid` int(11) NOT NULL,
  `clsname` varchar(100) NOT NULL,
  `depid` int(11) NOT NULL,
  `stfid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_class`
--

INSERT INTO `tbl_class` (`clsid`, `clsname`, `depid`, `stfid`) VALUES
(1, 'III - B.Sc CS - A', 1, 1),
(3, 'I - BCA', 2, 1),
(4, 'III - B.Sc Physics - A', 3, 1),
(5, 'II - B.Sc Physics - A', 3, 1),
(6, 'I - B.Sc Maths', 4, 1),
(7, 'I - B.Sc Physics - A', 3, 1),
(8, 'II - B.Sc CS - A', 1, 1),
(9, 'III - BCA', 2, 1),
(10, 'II - BCA', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_department`
--

CREATE TABLE `tbl_department` (
  `depid` int(11) NOT NULL,
  `depname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_department`
--

INSERT INTO `tbl_department` (`depid`, `depname`) VALUES
(1, 'Computer Science'),
(2, 'Computer Applications'),
(3, 'Physics'),
(4, 'Maths');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_material`
--

CREATE TABLE `tbl_material` (
  `mtlid` int(11) NOT NULL,
  `mtlname` varchar(100) NOT NULL,
  `subjid` int(11) NOT NULL,
  `clsid` int(11) NOT NULL,
  `stfid` int(11) NOT NULL,
  `mtl` varchar(150) NOT NULL,
  `mtldate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_material`
--

INSERT INTO `tbl_material` (`mtlid`, `mtlname`, `subjid`, `clsid`, `stfid`, `mtl`, `mtldate`) VALUES
(1, 'test', 2, 4, 1, './materials/196efed1b9c0772750478d519aac4a92.pdf', '2025-02-01 03:43:27'),
(2, 'net', 3, 4, 1, './materials/700551dc484057c821c4d835d54f15df.pdf', '2025-02-01 03:45:58');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_period`
--

CREATE TABLE `tbl_period` (
  `periodid` int(11) NOT NULL,
  `period` varchar(150) NOT NULL,
  `start` time NOT NULL,
  `end` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_period`
--

INSERT INTO `tbl_period` (`periodid`, `period`, `start`, `end`) VALUES
(1, '1', '09:45:00', '10:44:59'),
(2, '2', '10:45:00', '11:44:59'),
(3, '3', '12:05:00', '13:04:59'),
(4, '4', '14:00:00', '14:44:59'),
(5, '5', '14:45:00', '15:29:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_staff`
--

CREATE TABLE `tbl_staff` (
  `stfid` int(11) NOT NULL,
  `stfname` varchar(100) NOT NULL,
  `stfreg` varchar(100) NOT NULL,
  `stfpass` varchar(100) NOT NULL,
  `stfdep` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_staff`
--

INSERT INTO `tbl_staff` (`stfid`, `stfname`, `stfreg`, `stfpass`, `stfdep`) VALUES
(1, 'ARIVAZHAGAN M', '22UCA9072', 'arivazhaganmani2005@gmail.com', '1'),
(2, 'ARJUN K', '22UCA9324', 'arjunofficial0408@gmail.com', '2'),
(4, 'ARUN S', '22UCA9056', 'arunbca@gmail.com', '1'),
(5, 'ASHOK.S', '22UCA9482', 'aka62514@gmail.com', '1'),
(6, 'DEEPAK KUMAR.J', '22UCA9172', 'jega3086@gmail.com', '1'),
(7, 'FAYAJ', '22UCA9551', 'kfayaj786@gmail.com', '2'),
(8, 'GOGULAKANNAN T', '22UCA9041', 'viratgogul0418@gmail.com', '3'),
(10, 'HARI PRASATH A', '22UCA9782', 'yecriminal@gmail.com', '1'),
(11, 'HARISH S', '22UCA9118', 'skharsha2004@gmail.com', '1'),
(12, 'JAGADEESWARAN P', '22UCA9611', 'jagadeeswaran1552003@gmail.com', '1'),
(13, 'KALAIMANI.M', '22UCA9409', 'kalaimani356@gmail.com', '1'),
(14, 'KARTHIC V', '22UCA9116', 'karthicvijayan43@gmail.com', '3'),
(15, 'KHADAR SHERIFF H', '22UCA9086', 'mrsherry723@gmail.com', '2'),
(16, 'KRISHNA KUMAR V', '22UCA9810', 'vvmk303@gmail.com', '3'),
(17, 'LOKESHWARAN R', '22UCA9166', 'lokeshrock3494@gmail.com', '2'),
(18, 'MADHAN R', '22UCA9058', 'madhanrbca@gmail.com', '1'),
(19, 'MADHESH.M', '22UCA9423', 'madheshmanikandan@gmail.com', '1'),
(20, 'MOHANRAJ M', '22UCA9245', 'mohanraj1279@gmail.com', '1'),
(21, 'NANDARASAN.M', '22UCA9421', 'nandarasan333@gmail.com', '2'),
(22, 'NIRMAL K', '22UCA9542', 'nirmalkumar1143@gmail.com', '2'),
(23, 'POOVARASAN K', '22UCA9184', 'starsimbu1234@gmail.com', '4'),
(24, 'PRASANTH S', '22UCA9047', 'srinivasanprasanth@gmail.com', '2'),
(25, 'PRATHEESH.S', '22UCA9471', 'pratheeshunni2004@gmail.com', '2'),
(26, 'PRAVEENKUMAR C', '22UCA9162', 'praveenc0574@gmail.com', '3'),
(27, 'RAM PRAKASH J.S', '22UCA9060', 'jayaseelanramprakash@gmail.com', '2'),
(28, 'RISHVAN A', '22UCA9135', 'rishvan2005@gmail.com', '1'),
(29, 'SAKTHEESWARAN.M.P', '22UCA9389', 'kingmakersakthee@gmail.com', '1'),
(30, 'SANJAY V', '22UCA9377', 'sanjayv01092004@gmail.com', '1'),
(31, 'SANJAY.V', '22UCA9690', 'vsanjayvsanjay54@gmail.com', '1'),
(32, 'SANTHOSH S', '22UCA9588', 'santhoshsbca@gmail.com', '2'),
(33, 'SATHEESHKUMAR M', '22UCA9117', 'satheeshkumarmbca', '2'),
(34, 'SOUNDAR T', '22UCA9841', 'soundarthirumurugan@gmail.com', '2'),
(35, 'SOUNDARRAJ T', '22UCA9500', 'rajsoundar9779@gmail.com', '2'),
(36, 'SOUNDHARRAJAN V', '22UCA9437', 'saundarrajan26@gmail.com', '2'),
(37, 'SRINATH S', '22UCA9147', 'srinath1406@gmail.com', '1'),
(38, 'TAMILSELVAN T', '22UCA9240', 'tamilselvanrbca@gmail.com', '1'),
(39, 'VENKATESH R', '22UCA9226', 'sarkarvenkat621@gmail.com', '1'),
(40, 'VIJAY S', '22UCA9192', 'vijayshanmugam27112004@gmail.com', '1'),
(41, 'VISHWAPERUMAL', '22UCA9508', 'vishwaperumal12@gmail.com', '1'),
(42, 'VISWA M', '22UCA9121', 'masterviswa3@gmail.com', '2'),
(43, 'YUVANSHANKAR E', '22UCA9167', 'yuvansankar133@gmail.com', '2'),
(44, 'ARNALD', '22UCA9905', 'arnaldbca@gmail.com', '3'),
(45, 'GOWTHAM G', '22UCA9710', 'gowthamgbca@gmail.com', '2');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

CREATE TABLE `tbl_student` (
  `stdid` int(11) NOT NULL,
  `stdname` varchar(100) NOT NULL,
  `stdreg` varchar(100) NOT NULL,
  `stdpass` varchar(100) NOT NULL,
  `stdcls` int(11) NOT NULL,
  `stddep` int(11) NOT NULL,
  `stfid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`stdid`, `stdname`, `stdreg`, `stdpass`, `stdcls`, `stddep`, `stfid`) VALUES
(1, 'ARIVAZHAGAN M', '22UCA9000', 'arivazhaganmani2005@gmail.com', 1, 1, 1),
(2, 'ARJUN K', '22UCA9001', 'arjunofficial0408@gmail.com', 3, 2, 1),
(3, 'ARNALD', '22UCA9002', 'arnaldbca@gmail.com', 4, 3, 1),
(4, 'ARUN S', '22UCA9003', 'arunbca@gmail.com', 1, 1, 1),
(5, 'ASHOK.S', '22UCA9004', 'aka62514@gmail.com', 1, 1, 1),
(6, 'DEEPAK KUMAR.J', '22UCA9005', 'jega3086@gmail.com', 1, 1, 1),
(7, 'FAYAJ', '22UCA9006', 'kfayaj786@gmail.com', 3, 2, 1),
(8, 'GOGULAKANNAN T', '22UCA9007', 'viratgogul0418@gmail.com', 4, 3, 1),
(9, 'GOWTHAM G', '22UCA9008', 'gowthamgbca@gmail.com', 3, 2, 1),
(10, 'HARI PRASATH A', '22UCA9009', 'yecriminal@gmail.com', 1, 1, 1),
(11, 'HARISH S', '22UCA9010', 'skharsha2004@gmail.com', 1, 1, 1),
(12, 'JAGADEESWARAN P', '22UCA9011', 'jagadeeswaran1552003@gmail.com', 1, 1, 1),
(13, 'KALAIMANI.M', '22UCA9012', 'kalaimani356@gmail.com', 1, 1, 1),
(14, 'KARTHIC V', '22UCA9013', 'karthicvijayan43@gmail.com', 4, 3, 1),
(15, 'KHADAR SHERIFF H', '22UCA9014', 'mrsherry723@gmail.com', 3, 2, 1),
(16, 'KRISHNA KUMAR V', '22UCA9015', 'vvmk303@gmail.com', 5, 3, 1),
(17, 'LOKESHWARAN R', '22UCA9016', 'lokeshrock3494@gmail.com', 3, 2, 1),
(18, 'MADHAN R', '22UCA9017', 'madhanrbca@gmail.com', 1, 1, 1),
(19, 'MADHESH.M', '22UCA9018', 'madheshmanikandan@gmail.com', 1, 1, 1),
(20, 'MOHANRAJ M', '22UCA9019', 'mohanraj1279@gmail.com', 1, 1, 1),
(21, 'NANDARASAN.M', '22UCA9020', 'nandarasan333@gmail.com', 3, 2, 1),
(22, 'NIRMAL K', '22UCA9021', 'nirmalkumar1143@gmail.com', 3, 2, 1),
(23, 'POOVARASAN K', '22UCA9022', 'starsimbu1234@gmail.com', 6, 4, 1),
(24, 'PRASANTH S', '22UCA9023', 'srinivasanprasanth@gmail.com', 3, 2, 1),
(25, 'PRATHEESH.S', '22UCA9024', 'pratheeshunni2004@gmail.com', 3, 2, 1),
(26, 'PRAVEENKUMAR C', '22UCA9025', 'praveenc0574@gmail.com', 7, 3, 1),
(27, 'RAM PRAKASH J.S', '22UCA9026', 'jayaseelanramprakash@gmail.com', 3, 2, 1),
(28, 'RISHVAN A', '22UCA9027', 'rishvan2005@gmail.com', 8, 1, 1),
(29, 'SAKTHEESWARAN.M.P', '22UCA9028', 'kingmakersakthee@gmail.com', 1, 1, 1),
(30, 'SANJAY V', '22UCA9029', 'sanjayv01092004@gmail.com', 1, 1, 1),
(31, 'SANJAY.V', '22UCA9030', 'vsanjayvsanjay54@gmail.com', 1, 1, 1),
(32, 'SANTHOSH S', '22UCA9031', 'santhoshsbca@gmail.com', 9, 2, 1),
(33, 'SATHEESHKUMAR M', '22UCA9032', 'satheeshkumarmbca', 3, 2, 1),
(34, 'SOUNDAR T', '22UCA9033', 'soundarthirumurugan@gmail.com', 9, 2, 1),
(35, 'SOUNDARRAJ T', '22UCA9034', 'rajsoundar9779@gmail.com', 10, 2, 1),
(36, 'SOUNDHARRAJAN V', '22UCA9035', 'saundarrajan26@gmail.com', 9, 2, 1),
(37, 'SRINATH S', '22UCA9036', 'srinath1406@gmail.com', 1, 1, 1),
(38, 'TAMILSELVAN T', '22UCA9037', 'tamilselvanrbca@gmail.com', 1, 1, 1),
(39, 'VENKATESH R', '22UCA9038', 'sarkarvenkat621@gmail.com', 1, 1, 1),
(40, 'VIJAY S', '22UCA9039', 'vijayshanmugam27112004@gmail.com', 1, 1, 1),
(41, 'VISHWAPERUMAL', '22UCA9040', 'vishwaperumal12@gmail.com', 1, 1, 1),
(42, 'VISWA M', '22UCA9041', 'masterviswa3@gmail.com', 9, 2, 1),
(43, 'YUVANSHANKAR E', '22UCA9042', 'yuvansankar133@gmail.com', 9, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subject`
--

CREATE TABLE `tbl_subject` (
  `subjid` int(11) NOT NULL,
  `subjname` varchar(100) NOT NULL,
  `subjcode` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subject`
--

INSERT INTO `tbl_subject` (`subjid`, `subjname`, `subjcode`) VALUES
(1, 'TAMIL - I', '21UTAN01'),
(2, 'TAMIL - II', '21UTAN02'),
(3, 'C - PROGRAMMING', '22UCA01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `tbl_assignment`
--
ALTER TABLE `tbl_assignment`
  ADD PRIMARY KEY (`asgid`);

--
-- Indexes for table `tbl_assignment_submit`
--
ALTER TABLE `tbl_assignment_submit`
  ADD PRIMARY KEY (`asgsmid`);

--
-- Indexes for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  ADD PRIMARY KEY (`attid`);

--
-- Indexes for table `tbl_class`
--
ALTER TABLE `tbl_class`
  ADD PRIMARY KEY (`clsid`);

--
-- Indexes for table `tbl_department`
--
ALTER TABLE `tbl_department`
  ADD PRIMARY KEY (`depid`);

--
-- Indexes for table `tbl_material`
--
ALTER TABLE `tbl_material`
  ADD PRIMARY KEY (`mtlid`);

--
-- Indexes for table `tbl_period`
--
ALTER TABLE `tbl_period`
  ADD PRIMARY KEY (`periodid`);

--
-- Indexes for table `tbl_staff`
--
ALTER TABLE `tbl_staff`
  ADD PRIMARY KEY (`stfid`);

--
-- Indexes for table `tbl_student`
--
ALTER TABLE `tbl_student`
  ADD PRIMARY KEY (`stdid`);

--
-- Indexes for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  ADD PRIMARY KEY (`subjid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_assignment`
--
ALTER TABLE `tbl_assignment`
  MODIFY `asgid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_assignment_submit`
--
ALTER TABLE `tbl_assignment_submit`
  MODIFY `asgsmid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  MODIFY `attid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `tbl_class`
--
ALTER TABLE `tbl_class`
  MODIFY `clsid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_department`
--
ALTER TABLE `tbl_department`
  MODIFY `depid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_material`
--
ALTER TABLE `tbl_material`
  MODIFY `mtlid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_period`
--
ALTER TABLE `tbl_period`
  MODIFY `periodid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_staff`
--
ALTER TABLE `tbl_staff`
  MODIFY `stfid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `tbl_student`
--
ALTER TABLE `tbl_student`
  MODIFY `stdid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  MODIFY `subjid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
