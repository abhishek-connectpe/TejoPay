-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 23, 2026 at 05:00 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u557369798_app_tejo`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_managers`
--

CREATE TABLE `account_managers` (
  `id` int(11) NOT NULL,
  `name` varchar(190) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `mobile` varchar(190) DEFAULT NULL,
  `type` enum('account_manager','account_coordinator') DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `set_default` enum('0','1','2') NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `acc_validation_logs`
--

CREATE TABLE `acc_validation_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `root_type` varchar(25) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ref_no` varchar(55) DEFAULT NULL,
  `account_no` varchar(50) DEFAULT NULL,
  `ifsc` varchar(25) DEFAULT NULL,
  `beneficiary_name` varchar(190) DEFAULT NULL,
  `status` varchar(15) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) NOT NULL,
  `type` varchar(190) DEFAULT NULL,
  `url` varchar(190) DEFAULT NULL,
  `method` varchar(190) DEFAULT NULL,
  `ip` varchar(190) DEFAULT NULL,
  `agent` varchar(190) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `message` varchar(190) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `type`, `url`, `method`, `ip`, `agent`, `user_id`, `message`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'login', 'https://tejopay.com/auth_signup', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-04-25 17:27:45', '2026-04-25 17:27:45'),
(2, 'login', 'https://tejopay.com/auth_signup', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 3, '', 3, '2026-04-25 17:41:25', '2026-04-25 17:41:25'),
(3, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 1, '', 1, '2026-04-25 17:45:45', '2026-04-25 17:45:45'),
(4, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 1, '', 1, '2026-04-25 17:53:14', '2026-04-25 17:53:14'),
(5, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 1, '', 1, '2026-04-25 18:00:55', '2026-04-25 18:00:55'),
(6, 'login', 'https://tejopay.com/auth_login', 'POST', '2409:40d1:46c:541e:240:b80b:2e88:172', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 1, '', 1, '2026-04-25 22:39:13', '2026-04-25 22:39:13'),
(7, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 10:59:47', '2026-04-27 10:59:47'),
(8, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:36:12', '2026-04-27 11:36:12'),
(9, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 11:36:23', '2026-04-27 11:36:23'),
(10, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 11:36:37', '2026-04-27 11:36:37'),
(11, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:37:13', '2026-04-27 11:37:13'),
(12, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:38:01', '2026-04-27 11:38:01'),
(13, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:38:03', '2026-04-27 11:38:03'),
(14, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:38:45', '2026-04-27 11:38:45'),
(15, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:39:44', '2026-04-27 11:39:44'),
(16, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:39:49', '2026-04-27 11:39:49'),
(17, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 11:39:56', '2026-04-27 11:39:56'),
(18, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 11:40:05', '2026-04-27 11:40:05'),
(19, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:45:42', '2026-04-27 11:45:42'),
(20, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:48:10', '2026-04-27 11:48:10'),
(21, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 11:49:34', '2026-04-27 11:49:34'),
(22, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 11:54:35', '2026-04-27 11:54:35'),
(23, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 11:55:47', '2026-04-27 11:55:47'),
(24, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 11:57:43', '2026-04-27 11:57:43'),
(25, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:57:53', '2026-04-27 11:57:53'),
(26, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 11:58:16', '2026-04-27 11:58:16'),
(27, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 11:59:01', '2026-04-27 11:59:01'),
(28, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 12:02:02', '2026-04-27 12:02:02'),
(29, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 12:46:53', '2026-04-27 12:46:53'),
(30, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 13:00:42', '2026-04-27 13:00:42'),
(31, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 13:51:31', '2026-04-27 13:51:31'),
(32, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 16:08:58', '2026-04-27 16:08:58'),
(33, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 16:09:33', '2026-04-27 16:09:33'),
(34, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 16:46:45', '2026-04-27 16:46:45'),
(35, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 17:00:23', '2026-04-27 17:00:23'),
(36, 'login', 'https://tejopay.com/auth_login', 'POST', '49.36.213.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/109.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 21:30:33', '2026-04-27 21:30:33'),
(37, 'logout', 'https://tejopay.com/logout', 'POST', '49.36.213.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/109.0.0.0 Safari/537.36', 1, '', 1, '2026-04-27 22:06:11', '2026-04-27 22:06:11'),
(38, 'login', 'https://tejopay.com/auth_login', 'POST', '49.36.213.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/109.0.0.0 Safari/537.36', 2, '', 2, '2026-04-27 22:07:44', '2026-04-27 22:07:44'),
(39, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-28 11:04:46', '2026-04-28 11:04:46'),
(40, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-04-28 11:23:13', '2026-04-28 11:23:13'),
(41, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-04-28 11:27:09', '2026-04-28 11:27:09'),
(42, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-04-28 12:57:55', '2026-04-28 12:57:55'),
(43, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-05-04 13:26:04', '2026-05-04 13:26:04'),
(44, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-05-04 13:26:37', '2026-05-04 13:26:37'),
(45, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-05-04 13:27:39', '2026-05-04 13:27:39'),
(46, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-05-06 11:30:35', '2026-05-06 11:30:35'),
(47, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-05-06 11:32:09', '2026-05-06 11:32:09'),
(48, 'login', 'https://tejopay.com/auth_signup', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 4, '', 4, '2026-05-06 11:56:57', '2026-05-06 11:56:57'),
(49, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 4, '', 4, '2026-05-06 11:57:37', '2026-05-06 11:57:37'),
(50, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-05-06 11:58:38', '2026-05-06 11:58:38'),
(51, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-05-06 12:00:14', '2026-05-06 12:00:14'),
(52, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-05-06 12:02:06', '2026-05-06 12:02:06'),
(53, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-05-06 12:03:01', '2026-05-06 12:03:01'),
(54, 'user_active', 'https://tejopay.com/admin/users/statusChange', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, 'Active', 1, '2026-05-06 12:07:39', '2026-05-06 12:07:39'),
(55, 'business_profile_update', 'https://tejopay.com/user/accounts/business-profile-update', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, 'Business profile update by user', 2, '2026-05-06 12:10:06', '2026-05-06 12:10:06'),
(56, 'payout_activation', 'https://tejopay.com/admin/serviceActivate/1', 'GET', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 1, '2026-05-06 12:38:01', '2026-05-06 12:38:01'),
(57, 'api_key_generate', 'https://tejopay.com/user/accounts/api-key-generate', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, 'New API key generated for - Payouts', 2, '2026-05-06 12:41:42', '2026-05-06 12:41:42'),
(58, 'api_key_generate', 'https://tejopay.com/user/accounts/api-key-generate', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, 'New API key generated for - Payins', 2, '2026-05-06 12:41:56', '2026-05-06 12:41:56'),
(59, 'api_key_generate', 'https://tejopay.com/user/accounts/api-key-generate', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, 'New API key generated for - Payins', 2, '2026-05-06 12:42:08', '2026-05-06 12:42:08'),
(60, 'api_key_generate', 'https://tejopay.com/user/accounts/api-key-generate', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, 'New API key generated for - Payouts', 2, '2026-05-06 12:42:21', '2026-05-06 12:42:21'),
(61, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-05-06 14:15:19', '2026-05-06 14:15:19'),
(62, 'logout', 'https://tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-05-06 14:15:39', '2026-05-06 14:15:39'),
(63, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-05-06 14:15:47', '2026-05-06 14:15:47'),
(64, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-05-06 14:16:05', '2026-05-06 14:16:05'),
(65, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 2, '', 2, '2026-05-07 10:50:27', '2026-05-07 10:50:27'),
(66, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-05-07 10:51:22', '2026-05-07 10:51:22'),
(67, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 1, '', 1, '2026-05-15 10:54:05', '2026-05-15 10:54:05'),
(68, 'login', 'https://tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '', 1, '2026-05-15 10:55:04', '2026-05-15 10:55:04'),
(69, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-15 07:03:56', '2026-05-15 07:03:56'),
(70, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-18 06:58:52', '2026-05-18 06:58:52'),
(71, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-18 07:01:34', '2026-05-18 07:01:34'),
(72, 'business_profile_update', 'http://127.0.0.1:8000/user/accounts/business-profile-update', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, 'Business profile update by user', 2, '2026-05-18 10:15:49', '2026-05-18 10:15:49'),
(73, 'business_profile_update', 'http://127.0.0.1:8000/user/accounts/business-profile-update', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, 'Business profile update by user', 2, '2026-05-18 11:14:07', '2026-05-18 11:14:07'),
(74, 'business_profile_update', 'http://127.0.0.1:8000/user/accounts/business-profile-update', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, 'Business profile update by user', 2, '2026-05-18 11:16:04', '2026-05-18 11:16:04'),
(75, 'business_profile_update', 'http://127.0.0.1:8000/user/accounts/business-profile-update', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, 'Business profile update by user', 2, '2026-05-18 11:17:23', '2026-05-18 11:17:23'),
(76, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-18 12:06:55', '2026-05-18 12:06:55'),
(77, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-20 05:34:35', '2026-05-20 05:34:35'),
(78, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-20 05:50:11', '2026-05-20 05:50:11'),
(79, 'logout', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-20 05:53:21', '2026-05-20 05:53:21'),
(80, 'logout', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-20 05:53:51', '2026-05-20 05:53:51'),
(81, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-20 05:54:04', '2026-05-20 05:54:04'),
(82, 'logout', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-20 06:17:36', '2026-05-20 06:17:36'),
(83, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-20 06:41:09', '2026-05-20 06:41:09'),
(84, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-20 07:21:24', '2026-05-20 07:21:24'),
(85, 'logout', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-20 08:49:41', '2026-05-20 08:49:41'),
(86, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-20 08:49:51', '2026-05-20 08:49:51'),
(87, 'logout', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-20 08:50:31', '2026-05-20 08:50:31'),
(88, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-20 09:27:35', '2026-05-20 09:27:35'),
(89, 'logout', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-20 10:09:55', '2026-05-20 10:09:55'),
(90, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-20 10:10:10', '2026-05-20 10:10:10'),
(91, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 04:14:42', '2026-05-22 04:14:42'),
(92, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 04:15:53', '2026-05-22 04:15:53'),
(93, 'logout', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 04:18:20', '2026-05-22 04:18:20'),
(94, 'login', 'http://127.0.0.1:8000/auth_login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 04:18:34', '2026-05-22 04:18:34'),
(95, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 10:46:25', '2026-05-22 10:46:25'),
(96, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 10:51:35', '2026-05-22 10:51:35'),
(97, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:10:03', '2026-05-22 11:10:03'),
(98, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:10:07', '2026-05-22 11:10:07'),
(99, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:10:31', '2026-05-22 11:10:31'),
(100, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:10:42', '2026-05-22 11:10:42'),
(101, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:15:54', '2026-05-22 11:15:54'),
(102, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:16:32', '2026-05-22 11:16:32'),
(103, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:17:05', '2026-05-22 11:17:05'),
(104, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:17:33', '2026-05-22 11:17:33'),
(105, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:17:48', '2026-05-22 11:17:48'),
(106, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 11:17:53', '2026-05-22 11:17:53'),
(107, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:18:20', '2026-05-22 11:18:20'),
(108, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 11:18:34', '2026-05-22 11:18:34'),
(109, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:18:39', '2026-05-22 11:18:39'),
(110, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 11:20:38', '2026-05-22 11:20:38'),
(111, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 11:21:57', '2026-05-22 11:21:57'),
(112, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 11:22:19', '2026-05-22 11:22:19'),
(113, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 11:25:29', '2026-05-22 11:25:29'),
(114, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:25:35', '2026-05-22 11:25:35'),
(115, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:44:26', '2026-05-22 11:44:26'),
(116, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 11:44:31', '2026-05-22 11:44:31'),
(117, 'api_key_generate', 'https://app.tejopay.com/user/accounts/api-key-generate', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, 'New API key generated for - Payins', 2, '2026-05-22 11:44:51', '2026-05-22 11:44:51'),
(118, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 11:46:35', '2026-05-22 11:46:35'),
(119, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 11:46:42', '2026-05-22 11:46:42'),
(120, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 13:07:13', '2026-05-22 13:07:13'),
(121, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 16:39:27', '2026-05-22 16:39:27'),
(122, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 16:39:39', '2026-05-22 16:39:39'),
(123, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 16:40:01', '2026-05-22 16:40:01'),
(124, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 16:40:06', '2026-05-22 16:40:06'),
(125, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 16:40:41', '2026-05-22 16:40:41'),
(126, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 16:40:49', '2026-05-22 16:40:49'),
(127, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 16:43:27', '2026-05-22 16:43:27'),
(128, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 16:43:32', '2026-05-22 16:43:32'),
(129, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 17:00:09', '2026-05-22 17:00:09'),
(130, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 17:18:33', '2026-05-22 17:18:33'),
(131, 'login', 'https://app.tejopay.com/auth_signup', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 5, '', 5, '2026-05-22 17:19:54', '2026-05-22 17:19:54'),
(132, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 17:20:37', '2026-05-22 17:20:37'),
(133, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 17:25:30', '2026-05-22 17:25:30'),
(134, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 17:30:48', '2026-05-22 17:30:48'),
(135, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 17:38:22', '2026-05-22 17:38:22'),
(136, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 17:38:50', '2026-05-22 17:38:50'),
(137, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 5, '', 5, '2026-05-22 17:38:55', '2026-05-22 17:38:55'),
(138, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 17:42:45', '2026-05-22 17:42:45'),
(139, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 17:51:15', '2026-05-22 17:51:15'),
(140, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 17:57:24', '2026-05-22 17:57:24'),
(141, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 17:57:37', '2026-05-22 17:57:37'),
(142, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-22 17:57:44', '2026-05-22 17:57:44'),
(143, 'business_profile_update', 'https://app.tejopay.com/user/accounts/business-profile-update', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 5, 'Business profile update by user', 5, '2026-05-22 18:12:31', '2026-05-22 18:12:31'),
(144, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 5, '', 5, '2026-05-22 18:24:18', '2026-05-22 18:24:18'),
(145, 'login', 'https://app.tejopay.com/auth_login', 'POST', '2401:4900:c085:ad00:d8b0:6370:e87d:9fa1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', 5, '', 5, '2026-05-22 18:26:40', '2026-05-22 18:26:40'),
(146, 'login', 'https://app.tejopay.com/auth_login', 'POST', '2401:4900:c085:ad00:d8b0:6370:e87d:9fa1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', 5, '', 5, '2026-05-22 18:26:42', '2026-05-22 18:26:42'),
(147, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-22 18:28:00', '2026-05-22 18:28:00'),
(148, 'login', 'https://app.tejopay.com/auth_signup', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 6, '', 6, '2026-05-22 18:29:28', '2026-05-22 18:29:28'),
(149, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 6, '', 6, '2026-05-22 18:30:13', '2026-05-22 18:30:13'),
(150, 'login', 'https://app.tejopay.com/auth_login', 'POST', '2406:b400:28:f8c6:49a1:b238:84a4:f233', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Avast/147.0.0.0', 5, '', 5, '2026-05-22 18:35:49', '2026-05-22 18:35:49'),
(151, 'login', 'https://app.tejopay.com/auth_login', 'POST', '144.76.90.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 5, '', 5, '2026-05-22 20:18:51', '2026-05-22 20:18:51'),
(152, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 5, '', 5, '2026-05-23 09:53:23', '2026-05-23 09:53:23'),
(153, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 5, '', 5, '2026-05-23 09:54:41', '2026-05-23 09:54:41'),
(154, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 6, '', 6, '2026-05-23 09:55:15', '2026-05-23 09:55:15'),
(155, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-23 09:57:54', '2026-05-23 09:57:54'),
(156, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-23 09:58:24', '2026-05-23 09:58:24'),
(157, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-23 09:59:14', '2026-05-23 09:59:14'),
(158, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-23 09:59:20', '2026-05-23 09:59:20'),
(159, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 5, '', 5, '2026-05-23 10:02:12', '2026-05-23 10:02:12'),
(160, 'logout', 'https://app.tejopay.com/logout', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 2, '', 2, '2026-05-23 10:04:05', '2026-05-23 10:04:05'),
(161, 'login', 'https://app.tejopay.com/auth_login', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, '', 1, '2026-05-23 10:04:10', '2026-05-23 10:04:10'),
(162, 'user_active', 'https://app.tejopay.com/admin/users/statusChange', 'POST', '122.161.161.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 5, 'Active User', 1, '2026-05-23 10:04:31', '2026-05-23 10:04:31');

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` int(11) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `order_ref_id` varchar(255) DEFAULT NULL,
  `narration` longtext DEFAULT NULL,
  `remarks` longtext DEFAULT NULL,
  `admin_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_sessions`
--

CREATE TABLE `admin_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` varchar(255) DEFAULT NULL,
  `session_id` varchar(255) NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_sessions`
--

INSERT INTO `admin_sessions` (`id`, `user_id`, `role_id`, `session_id`, `ip_address`, `location`, `login_at`, `created_at`, `updated_at`) VALUES
(46, 1, '1', 'uPdgKuKTs1s6etmCOTZSR4uVtXtkWSFsgbbOtfP5', '122.161.161.28', 'Lucknow, Uttar Pradesh, IN (AS24560 Bharti Airtel Ltd., Telemedia Services) [26.8393,80.9231]', '2026-05-23 10:04:11', '2026-05-23 10:04:11', '2026-05-23 10:04:11');

-- --------------------------------------------------------

--
-- Table structure for table `aeps_callbacks`
--

CREATE TABLE `aeps_callbacks` (
  `id` bigint(20) NOT NULL,
  `client_ref_Id` varchar(190) DEFAULT NULL,
  `status` varchar(190) DEFAULT NULL,
  `type` enum('be','ms','ap','cw') DEFAULT NULL,
  `response` text DEFAULT NULL,
  `is_credit` enum('0','1') DEFAULT NULL,
  `process_time` varchar(190) DEFAULT NULL,
  `credit_at` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `aeps_commissions`
--

CREATE TABLE `aeps_commissions` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `commission_ref_id` varchar(222) DEFAULT NULL,
  `total_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `c_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `gst` double(18,2) NOT NULL DEFAULT 0.00,
  `tds` double(18,2) NOT NULL DEFAULT 0.00,
  `gst_ref_id` varchar(222) DEFAULT NULL,
  `is_gst_credit` enum('0','1') NOT NULL DEFAULT '0',
  `type` enum('aeps','matm') NOT NULL,
  `gst_credited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `aeps_transactions`
--

CREATE TABLE `aeps_transactions` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `merchant_code` varchar(190) DEFAULT NULL,
  `client_ref_id` varchar(190) DEFAULT NULL,
  `transaction_type` enum('ms','be','ap','cw') NOT NULL,
  `aadhaar_no` varchar(190) DEFAULT NULL,
  `mobile_no` varchar(190) DEFAULT NULL,
  `bankiin` varchar(190) DEFAULT NULL,
  `resp_stan_no` varchar(190) DEFAULT NULL,
  `ipayId` varchar(200) DEFAULT NULL,
  `resp_bank_code` varchar(190) DEFAULT NULL,
  `resp_bank_message` varchar(190) DEFAULT NULL,
  `transaction_amount` decimal(18,2) NOT NULL,
  `available_balance` decimal(18,2) NOT NULL,
  `is_webhook_sent` enum('0','1') DEFAULT '0',
  `webhook_sent_at` varchar(190) DEFAULT NULL,
  `is_trn_credited` enum('0','1') NOT NULL DEFAULT '0',
  `trn_credited_at` varchar(190) DEFAULT NULL,
  `is_trn_disputed` enum('0','1') NOT NULL DEFAULT '0',
  `trn_disputed_at` varchar(190) DEFAULT NULL,
  `trn_ref_id` varchar(190) DEFAULT NULL,
  `is_commission_credited` enum('0','1') NOT NULL DEFAULT '0',
  `commission_credited_at` varchar(190) DEFAULT NULL,
  `commission_ref_id` varchar(190) DEFAULT NULL,
  `rrn` varchar(190) DEFAULT NULL,
  `status` enum('pending','success','failed','disputed') NOT NULL,
  `failed_message` varchar(190) DEFAULT NULL,
  `ms_data` text DEFAULT NULL,
  `area` enum('00','11','22') NOT NULL DEFAULT '00',
  `sdk_version` varchar(190) DEFAULT NULL,
  `reference` text DEFAULT NULL,
  `transaction_date` varchar(190) DEFAULT NULL,
  `commission` double(18,2) NOT NULL DEFAULT 0.00,
  `tds` double(18,2) NOT NULL DEFAULT 0.00,
  `route_type` enum('icici','airtel','paytm','sbm') NOT NULL DEFAULT 'icici',
  `margin` varchar(190) DEFAULT NULL,
  `txn_1` varchar(190) DEFAULT NULL,
  `fee` double(18,2) DEFAULT NULL,
  `tax` double(18,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

CREATE TABLE `agents` (
  `id` int(11) NOT NULL,
  `merchant_code` varchar(190) DEFAULT NULL,
  `service` varchar(5) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `first_name` varchar(190) NOT NULL,
  `middle_name` varchar(190) DEFAULT NULL,
  `last_name` varchar(190) DEFAULT NULL,
  `mobile` bigint(20) NOT NULL,
  `email_id` varchar(190) DEFAULT NULL,
  `tid` varchar(190) DEFAULT NULL,
  `mid` varchar(190) DEFAULT NULL,
  `cpid` varchar(190) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `state` int(11) DEFAULT NULL,
  `district` int(11) DEFAULT NULL,
  `city` varchar(200) DEFAULT NULL,
  `pin_code` int(11) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `aadhar_number` bigint(20) DEFAULT NULL,
  `pan_no` varchar(190) DEFAULT NULL,
  `shop_name` varchar(190) DEFAULT NULL,
  `shop_address` varchar(190) DEFAULT NULL,
  `shop_pin` varchar(24) DEFAULT NULL,
  `ekyc` text DEFAULT NULL,
  `bankAccountNo` varchar(30) DEFAULT NULL,
  `bankIfsc` varchar(20) DEFAULT NULL,
  `is_ekyc_documents_uploaded` int(11) DEFAULT NULL,
  `ekyc_documents_uploaded_at` timestamp NULL DEFAULT NULL,
  `documents_status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `doc_accepted_at` timestamp NULL DEFAULT NULL,
  `doc_rejected_at` timestamp NULL DEFAULT NULL,
  `documents_remarks` text DEFAULT NULL,
  `is_credit_enable` enum('0','1') NOT NULL DEFAULT '0',
  `credit_value` varchar(190) DEFAULT NULL,
  `is_active` enum('0','1','2') NOT NULL DEFAULT '1',
  `is_attachment_send` enum('0','1') NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `apilogs`
--

CREATE TABLE `apilogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `integration_id` bigint(20) DEFAULT NULL,
  `product_id` bigint(20) DEFAULT NULL,
  `url` longtext DEFAULT NULL,
  `txnid` varchar(190) DEFAULT NULL,
  `modal` varchar(190) DEFAULT NULL,
  `method` varchar(190) DEFAULT NULL,
  `header` text DEFAULT NULL,
  `request` text DEFAULT NULL,
  `encrypt_request` text DEFAULT NULL,
  `response` text DEFAULT NULL,
  `encrypt_response` text DEFAULT NULL,
  `call_back_response` text DEFAULT NULL,
  `resp_type` varchar(190) DEFAULT NULL,
  `resp_code` varchar(190) DEFAULT NULL,
  `resp_message` text DEFAULT NULL,
  `event` varchar(190) DEFAULT NULL,
  `is_reversed` enum('0','1') NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `apilogs`
--

INSERT INTO `apilogs` (`id`, `user_id`, `integration_id`, `product_id`, `url`, `txnid`, `modal`, `method`, `header`, `request`, `encrypt_request`, `response`, `encrypt_response`, `call_back_response`, `resp_type`, `resp_code`, `resp_message`, `event`, `is_reversed`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '37870998721849065A0302', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"56564578006\",\"bankIfsc\":\"SBIN0017740\"},\"externalRef\":\"37870998721849065A0302\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 12:35:29\",\"ipay_uuid\":\"h000a1b67a98-1355-473d-b7aa-7d75e71a6750-aw5EtTq8cHlj\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 12:35:29', '2026-05-06 12:35:29'),
(2, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '37871009962124218F5944', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"56564578006\",\"bankIfsc\":\"SBIN0017740\"},\"externalRef\":\"37871009962124218F5944\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 12:35:40\",\"ipay_uuid\":\"h000a1b67aa9-3767-4545-a5e5-e0e6ca856171-0bmAUZizTmnR\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 12:35:40', '2026-05-06 12:35:40'),
(3, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '37871619201419130963C5', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"56564578005\",\"bankIfsc\":\"SBIN0017740\"},\"externalRef\":\"37871619201419130963C5\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 12:45:49\",\"ipay_uuid\":\"h000a1b67e4a-d717-403b-a7c1-2129f874a772-WfUkIjXkoo9K\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 12:45:49', '2026-05-06 12:45:49'),
(4, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '37882072086156913EE8C8', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"56564578005\",\"bankIfsc\":\"SBIN0017740\"},\"externalRef\":\"37882072086156913EE8C8\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 15:40:02\",\"ipay_uuid\":\"h000a1b6bc98-d4e6-4e19-8588-9e1fa862b638-QP24UjWqv7VQ\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 15:40:02', '2026-05-06 15:40:02'),
(5, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '378822700484245839254E', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"56564578005\",\"bankIfsc\":\"SBIN0017740\"},\"externalRef\":\"378822700484245839254E\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 15:43:20\",\"ipay_uuid\":\"h000a1b6bdc6-c11a-4ca6-a89e-9db8164d7e87-ezHOEwF9g6uW\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 15:43:20', '2026-05-06 15:43:20'),
(6, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '3788228906623031299051', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"56564578005\",\"bankIfsc\":\"SBIN0017740\"},\"externalRef\":\"3788228906623031299051\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 15:43:39\",\"ipay_uuid\":\"h000a1b6bde3-c1dc-4343-96b6-288d3aaf5bac-MD0cpzSPcaxe\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 15:43:39', '2026-05-06 15:43:39'),
(7, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '378835970751807787B17A', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"687218210004207\",\"bankIfsc\":\"BKID0006872\"},\"externalRef\":\"378835970751807787B17A\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 16:05:27\",\"ipay_uuid\":\"h000a1b6c5af-a32e-4625-abb0-0b3fe5d447c3-LJLpM5iRgfA4\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 16:05:27', '2026-05-06 16:05:27'),
(8, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '37884170514125147BC37E', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"687218210004207\",\"bankIfsc\":\"BKID0006872\"},\"externalRef\":\"37884170514125147BC37E\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 16:15:00\",\"ipay_uuid\":\"h000a1b6c91a-9e84-44ef-a22f-f6bed4fefe65-dlXJS6XP3AXB\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 16:15:00', '2026-05-06 16:15:00'),
(9, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '37884386870016912B08BD', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"687218210004207\",\"bankIfsc\":\"BKID0006872\"},\"externalRef\":\"37884386870016912B08BD\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 16:18:37\",\"ipay_uuid\":\"h000a1b6ca64-e9b7-44d9-93a3-39b4be23cf28-f3ed75Kcwvom\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 16:18:37', '2026-05-06 16:18:37'),
(10, NULL, NULL, NULL, 'https://api.instantpay.in/identity/verifyBankAccount', '37884441251247834FA5A8', 'instantpay', 'POST', '[\"X-Ipay-Auth-Code:1\",\"X-Ipay-Client-Id:YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=\",\"X-Ipay-Client-Secret:051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f\",\"X-Ipay-Endpoint-Ip:93.127.172.124\",\"Content-Type: application\\/json\"]', '{\"payee\":{\"accountNumber\":\"687218210004207\",\"bankIfsc\":\"BKID0006872\"},\"externalRef\":\"37884441251247834FA5A8\",\"consent\":\"Y\",\"isCached\":\"1\",\"latitude\":\"28.606260\",\"longitude\":\"77.434242\"}', NULL, '{\"statuscode\":\"SNA\",\"actcode\":null,\"status\":\"Access Not Found\",\"data\":null,\"timestamp\":\"2026-05-06 16:19:31\",\"ipay_uuid\":\"h000a1b6cab7-e4d1-4948-9579-8cdba46f0016-I9vTnqy4s57a\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}', NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-05-06 16:19:31', '2026-05-06 16:19:31');

-- --------------------------------------------------------

--
-- Table structure for table `banks`
--

CREATE TABLE `banks` (
  `id` int(11) NOT NULL,
  `bank` varchar(50) NOT NULL,
  `iin` int(11) NOT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banks`
--

INSERT INTO `banks` (`id`, `bank`, `iin`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Allahabad Bank', 608112, '1', '2021-09-07 20:06:10', NULL),
(2, 'Aryavart Bank / Gramin Bank of Aryavart', 607024, '1', '2021-09-07 20:06:10', NULL),
(4, 'Andhra Pradesh Grameena Vikash Bank', 607198, '1', '2021-09-07 20:06:10', NULL),
(5, 'Andhra Pragathi Grameena Bank', 607121, '1', '2021-09-07 20:06:10', NULL),
(6, 'Assam Gramin Vikash Bank', 607064, '1', '2021-09-07 20:06:10', NULL),
(7, 'Axis Bank', 607153, '1', '2021-09-07 20:06:10', NULL),
(8, 'Bangiya Gramin Vikash Bank', 607063, '1', '2021-09-07 20:06:10', NULL),
(9, 'Bank Of Baroda / Vijaya Bank / Dena Bank', 606985, '1', '2021-09-07 20:06:10', NULL),
(10, 'Bank of India', 508505, '1', '2021-09-07 20:06:10', NULL),
(11, 'Bank of Maharashtra', 607387, '1', '2021-09-07 20:06:10', NULL),
(12, 'Baroda Gujarat Gramin Bank', 606995, '1', '2021-09-07 20:06:10', NULL),
(13, 'Baroda Rajasthan Kshetriya Gramin Bank', 607280, '1', '2021-09-07 20:06:10', NULL),
(14, 'Baroda Uttar Pradesh Gramin Bank', 606993, '1', '2021-09-07 20:06:10', NULL),
(16, 'Canara Bank / Syndicate Bank', 607396, '1', '2021-09-07 20:06:10', NULL),
(17, 'Central Bank of India', 607264, '1', '2021-09-07 20:06:10', NULL),
(19, 'City Union Bank', 607324, '1', '2021-09-07 20:06:10', NULL),
(20, 'Chaitanya Godavari Gramin Bank', 607080, '1', '2021-09-07 20:06:10', NULL),
(21, 'Chhattisgarh Rajya Gramin Bank', 607214, '1', '2021-09-07 20:06:10', NULL),
(25, 'Equitas Small Finance Bank', 508998, '1', '2021-09-07 20:06:10', NULL),
(26, 'Ellaquai Dehati Bank', 607218, '1', '2021-09-07 20:06:10', NULL),
(27, 'Federal Bank', 607363, '1', '2021-09-07 20:06:10', NULL),
(28, 'Fino Payments Bank', 608001, '1', '2021-09-07 20:06:10', NULL),
(29, 'Paytm Payments Bank', 608032, '1', '2021-09-07 20:06:10', NULL),
(30, 'HDFC Bank', 607152, '1', '2021-09-07 20:06:10', NULL),
(31, 'Himachal Pradesh Gramin Bank', 607140, '1', '2021-09-07 20:06:10', NULL),
(32, 'ICICI Bank', 508534, '1', '2021-09-07 20:06:10', NULL),
(33, 'IDBI Bank', 607095, '1', '2021-09-07 20:06:10', NULL),
(35, 'Indian bank', 607105, '1', '2021-09-07 20:06:10', NULL),
(36, 'Indian Overseas Bank', 607126, '1', '2021-09-07 20:06:10', NULL),
(37, 'IndusInd Bank', 607189, '1', '2021-09-07 20:06:10', NULL),
(38, 'Jammu & Kashmir Bank', 607440, '1', '2021-09-07 20:06:10', NULL),
(40, 'Karnataka Bank', 607270, '1', '2021-09-07 20:06:10', NULL),
(41, 'Kashi Gomati Samyut Gramin Bank', 607365, '1', '2021-09-07 20:06:10', NULL),
(42, 'Karnataka Vikas Grameena Bank', 607122, '1', '2021-09-07 20:06:10', NULL),
(43, 'Karur Vysya Bank', 508662, '1', '2021-09-07 20:06:10', NULL),
(45, 'Kerala Gramin Bank', 607399, '1', '2021-09-07 20:06:10', NULL),
(46, 'Kotak Mahindra Bank', 990309, '1', '2021-09-07 20:06:10', NULL),
(49, 'Madhyanchal Gramin Bank', 607232, '1', '2021-09-07 20:06:10', NULL),
(50, 'Maharashtra Gramin Bank', 607000, '1', '2021-09-07 20:06:10', NULL),
(52, 'Manipur Rural Bank', 607062, '1', '2021-09-07 20:06:10', NULL),
(53, 'Meghalaya Rural Bank', 607206, '1', '2021-09-07 20:06:10', NULL),
(55, 'Odisha Gramya Bank', 607060, '1', '2021-09-07 20:06:10', NULL),
(57, 'TamilNadu Grama Bank / Pallavan Grama Bank', 607052, '1', '2021-09-07 20:06:10', NULL),
(59, 'Paschim Banga Gramin Bank', 607079, '1', '2021-09-07 20:06:10', NULL),
(61, 'Prathma UP Gramin Bank / Sarva UP Gramin Bank', 607135, '1', '2021-09-07 20:06:10', NULL),
(62, 'Puduvai Bharathiar Grama Bank', 607054, '1', '2021-09-07 20:06:10', NULL),
(63, 'Punjab & Sind Bank', 607087, '1', '2021-09-07 20:06:10', NULL),
(64, 'Punjab Gramin Bank', 607138, '1', '2021-09-07 20:06:10', NULL),
(65, 'Punjab National Bank / Oriental Bank of Commerce', 607027, '1', '2021-09-07 20:06:10', NULL),
(66, 'Purvanchal Gramin Bank', 607212, '1', '2021-09-07 20:06:10', NULL),
(67, 'Rajasthan Marudhara Gramin Bank', 607509, '1', '2021-09-07 20:06:10', NULL),
(68, 'Ratnakar Bank', 607393, '1', '2021-09-07 20:06:10', NULL),
(69, 'Saptagiri Grameena Bank', 607053, '1', '2021-09-07 20:06:10', NULL),
(70, 'Sarva Haryana Gramin Bank', 607139, '1', '2021-09-07 20:06:10', NULL),
(71, 'Saurashtra Gramin Bank', 607200, '1', '2021-09-07 20:06:10', NULL),
(72, 'Shivalik Mercantile Cooperative Bank', 607119, '1', '2021-09-07 20:06:10', NULL),
(74, 'State Bank of India', 607094, '1', '2021-09-07 20:06:10', NULL),
(77, 'Tamilnad Mercantile Bank', 607187, '1', '2021-09-07 20:06:10', NULL),
(78, 'Telangana Grameena Bank', 607195, '1', '2021-09-07 20:06:10', NULL),
(80, 'The Saraswat Co-operative Bank Ltd', 652150, '1', '2021-09-07 20:06:10', NULL),
(81, 'Tripura Gramin Bank', 607065, '1', '2021-09-07 20:06:10', NULL),
(82, 'UCO Bank', 607066, '1', '2021-09-07 20:06:10', NULL),
(85, 'Utkal Gramin Bank', 607234, '1', '2021-09-07 20:06:10', NULL),
(86, 'Uttar Banga Kshetriya Gramin Bank', 607073, '1', '2021-09-07 20:06:10', NULL),
(87, 'Uttar Bihar Grameen Bank', 607069, '1', '2021-09-07 20:06:10', NULL),
(88, 'Uttarakhand Gramin Bank', 607197, '1', '2021-09-07 20:06:10', NULL),
(89, 'Dharmapuri District Central Co op Bank Ltd', 508658, '1', '2021-09-07 20:06:10', NULL),
(90, 'Vidarbha Konkan Gramin Bank', 607020, '1', '2021-09-07 20:06:10', NULL),
(92, 'YES Bank', 607618, '1', '2021-09-07 20:06:10', NULL),
(93, 'IDFC First Bank', 608117, '1', '2021-09-07 20:06:10', NULL),
(94, 'Erode District Central Co-operative Bank', 508654, '1', '2021-09-07 20:06:10', NULL),
(95, 'Lakshmi Vilas Bank', 607058, '1', '2021-09-07 20:06:10', NULL),
(96, 'Catholic Syrian Bank', 607082, '1', '2021-09-07 20:06:10', NULL),
(97, 'AP Mahesh Coop Urban Bank Ltd', 607051, '1', '2021-09-07 20:06:10', NULL),
(98, 'Ujjivan Small Finance Bank Limited', 508991, '1', '2021-09-07 20:06:10', NULL),
(99, 'AU Small Finance Bank', 608087, '1', '2021-09-07 20:06:10', NULL),
(100, 'Airtel Payment Bank', 990320, '1', '2021-09-07 20:06:10', NULL),
(101, 'India Post Payment Bank', 608314, '1', '2021-09-07 20:06:10', NULL),
(102, 'ESAF Small Finance Bank', 652254, '1', '2021-09-07 20:06:10', NULL),
(103, 'Mizoram Rural Bank', 607230, '1', '2021-09-07 20:06:10', NULL),
(104, 'SBM Bank (INDIA) Limited', 607395, '1', '2021-09-07 20:06:10', NULL),
(105, 'Fincare Small Finance Bank', 817304, '1', '2021-09-07 20:06:10', NULL),
(106, 'South Indian Bank', 607439, '1', '2021-09-07 20:06:10', NULL),
(107, 'Suryoday Small Fianance Bank', 608022, '1', '2021-09-07 20:06:10', NULL),
(108, 'The Coimbatore District Central Co-op Bank Limited', 508646, '1', '2021-09-07 20:06:10', NULL),
(109, 'THE CUDDALORE DISTRICT CENTRAL COOPERATIVE BANK', 508647, '1', '2021-09-07 20:06:10', NULL),
(110, 'The Kanyakumari District Central Cooperative Bank', 508655, '1', '2021-09-07 20:06:10', NULL),
(111, 'The Kumbakonam Central Co-operative Bank Ltd', 508720, '1', '2021-09-07 20:06:10', NULL),
(112, 'The Thoothukudi District Central Coop Bank Ltd', 508678, '1', '2021-09-07 20:06:10', NULL),
(113, 'The Tirunelveli District Central Co-op Bank Ltd', 508677, '1', '2021-09-07 20:06:10', NULL),
(114, 'THE VILLUPURAM DISTRICT CENTRAL CO-OP BANK LTD', 508737, '1', '2021-09-07 20:06:10', NULL),
(115, 'J& K Grameen Bank', 607808, '1', '2021-09-07 20:06:10', NULL),
(116, 'Tamil Nadu State Apex Co-operative Bank Ltd', 607131, '1', '2021-09-07 20:06:10', NULL),
(117, 'THE VELLORE DISTRICT CENTRAL CO-OP BANK LTD.', 508679, '1', '2021-09-07 20:06:10', NULL),
(118, 'Union Bank of India', 607161, '1', '2021-09-07 20:06:10', NULL),
(119, 'Jharkhand Gramin Bank', 607210, '1', '2021-09-07 20:06:10', NULL),
(120, 'Karnataka Gramin Bank', 607400, '1', '2023-02-16 12:42:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bank_ifsc_infos`
--

CREATE TABLE `bank_ifsc_infos` (
  `id` int(10) UNSIGNED NOT NULL,
  `ifsc` varchar(25) NOT NULL,
  `json` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_ifsc_infos`
--

INSERT INTO `bank_ifsc_infos` (`id`, `ifsc`, `json`, `created_at`, `updated_at`) VALUES
(1, 'SBIN0002504', '{\"MICR\":\"226002004\",\"BRANCH\":\"SSI AISH BAGH\",\"ADDRESS\":\"MILL ROAD LUCKNOW,226005 226005\",\"STATE\":\"UTTAR PRADESH\",\"CONTACT\":\"\",\"UPI\":true,\"RTGS\":true,\"CITY\":\"LUCKNOW\",\"CENTRE\":\"LUCKNOW\",\"DISTRICT\":\"LUCKNOW\",\"NEFT\":true,\"IMPS\":true,\"SWIFT\":null,\"ISO3166\":\"IN-UP\",\"BANK\":\"State Bank of India\",\"BANKCODE\":\"SBIN\",\"IFSC\":\"SBIN0002504\"}', '2022-05-18 12:04:26', '2023-01-25 06:19:56'),
(2, 'PYTM0123456', '{\"MICR\":\"\",\"BRANCH\":\"Noida Branch\",\"ADDRESS\":\"B-121, Sector-5,Noida-201301\",\"STATE\":\"UTTAR PRADESH\",\"CONTACT\":\"+911133996699\",\"UPI\":true,\"RTGS\":true,\"CITY\":\"NOIDA\",\"CENTRE\":\"Gautam Buddh Nagar\",\"DISTRICT\":\"Gautam Buddh Nagar\",\"NEFT\":true,\"IMPS\":true,\"SWIFT\":\"\",\"ISO3166\":\"IN-UP\",\"BANK\":\"Paytm Payments Bank\",\"BANKCODE\":\"PYTM\",\"IFSC\":\"PYTM0123456\"}', '2022-05-18 12:34:11', '2022-05-18 12:34:11'),
(3, 'SBIN0009072', '{\"MICR\":\"227002103\",\"BRANCH\":\"IGFCC\",\"ADDRESS\":\"INDUSTRIAL.AREA,JAGDISHPUR,SULTANPUR,UTTAR.PRADESH,PIN.227817.\",\"STATE\":\"UTTAR PRADESH\",\"CONTACT\":\"\",\"UPI\":true,\"RTGS\":true,\"CITY\":\"JAGDISHPUR\",\"CENTRE\":\"LUCKNOW\",\"DISTRICT\":\"LUCKNOW\",\"NEFT\":true,\"IMPS\":true,\"SWIFT\":null,\"ISO3166\":\"IN-UP\",\"BANK\":\"State Bank of India\",\"BANKCODE\":\"SBIN\",\"IFSC\":\"SBIN0009072\"}', '2022-05-18 13:11:23', '2022-11-03 10:42:23'),
(4, 'KKBK0005316', '{\"MICR\":\"224485102\",\"IMPS\":true,\"CONTACT\":\"+9199999999999\",\"UPI\":true,\"CITY\":\"AKBARPUR\",\"ADDRESS\":\"1ST FLOOR HOUSE NUMBER 545 NEW RD SHAHZADPUR AKBARPUR DIST AMBEDKAR NAGAR UTTAR PRADESH PIN 224122\",\"BRANCH\":\"AMBEDKAR NAGAR BRANCH\",\"RTGS\":true,\"CENTRE\":\"AMBEDKAR NAGAR\",\"SWIFT\":\"\",\"DISTRICT\":\"AMBEDKAR NAGAR\",\"NEFT\":true,\"ISO3166\":\"IN-UP\",\"STATE\":\"UTTAR PRADESH\",\"BANK\":\"Kotak Mahindra Bank\",\"BANKCODE\":\"KKBK\",\"IFSC\":\"KKBK0005316\"}', '2022-05-31 06:29:29', '2022-05-31 06:29:29'),
(5, 'SBIN0004435', '{\"MICR\":\"110002930\",\"BRANCH\":\"MID CORPORATE REGION NEW DELHI\",\"ADDRESS\":\"JEEWAN BHARTI BUILDING, CONNAUGHT PLACE, NEW DELHI-110001.\",\"STATE\":\"DELHI\",\"CONTACT\":\"+918800755244\",\"UPI\":true,\"RTGS\":true,\"CITY\":\"NEW DELHI\",\"CENTRE\":\"NEW DELHI\",\"DISTRICT\":\"NEW DELHI\",\"NEFT\":true,\"IMPS\":true,\"SWIFT\":null,\"ISO3166\":\"IN-DL\",\"BANK\":\"State Bank of India\",\"BANKCODE\":\"SBIN\",\"IFSC\":\"SBIN0004435\"}', '2022-11-03 10:40:28', '2022-11-03 10:40:28'),
(6, 'SBIN0004431', '{\"MICR\":\"248002099\",\"BRANCH\":\"MICR DEHRADUN\",\"ADDRESS\":\"DEHRADUN UTTARANCHAL\",\"STATE\":\"UTTARAKHAND\",\"CONTACT\":\"\",\"UPI\":true,\"RTGS\":true,\"CITY\":\"DEHRADUN\",\"CENTRE\":\"DEHRADUN\",\"DISTRICT\":\"DEHRADUN\",\"NEFT\":true,\"IMPS\":true,\"SWIFT\":null,\"ISO3166\":\"IN-UT\",\"BANK\":\"State Bank of India\",\"BANKCODE\":\"SBIN\",\"IFSC\":\"SBIN0004431\"}', '2022-11-03 10:40:49', '2022-11-03 10:40:49'),
(7, 'AIRP0000001', '{\"MICR\":null,\"BRANCH\":\"AIRTEL PAYMENTS BRANCH\",\"ADDRESS\":\"AIRTEL CENTER, PLAT NO-16, UDYOG VIHAR, PHASE-4, GURGOAN\",\"STATE\":\"HARYANA\",\"CONTACT\":\"+911244222222\",\"UPI\":true,\"RTGS\":true,\"CITY\":\"GURGOAN\",\"CENTRE\":\"GURGOAN\",\"DISTRICT\":\"GURGOAN\",\"NEFT\":true,\"IMPS\":true,\"SWIFT\":null,\"ISO3166\":\"IN-HR\",\"BANK\":\"Airtel Payments Bank\",\"BANKCODE\":\"AIRP\",\"IFSC\":\"AIRP0000001\"}', '2022-11-03 10:41:55', '2022-11-03 10:41:55'),
(8, 'BARB0MUNSHI', '{\"MICR\":\"228012002\",\"BRANCH\":\"MUNSHIGANJ,SULTANPUR\",\"ADDRESS\":\"MUNSHIGANJ, SULTANPUR, UP 227412\",\"STATE\":\"UTTAR PRADESH\",\"CONTACT\":\"+910221800223344\",\"UPI\":true,\"RTGS\":true,\"CITY\":\"SULTANPUR\",\"CENTRE\":\"SULTANPUR\",\"DISTRICT\":\"SULTANPUR\",\"NEFT\":true,\"IMPS\":true,\"SWIFT\":null,\"ISO3166\":\"IN-UP\",\"BANK\":\"Bank of Baroda\",\"BANKCODE\":\"BARB\",\"IFSC\":\"BARB0MUNSHI\"}', '2022-11-03 11:55:43', '2023-03-17 12:33:42'),
(9, 'SBIN0002501', '{\"MICR\":\"192002201\",\"BRANCH\":\"VERINAG\",\"ADDRESS\":\"VERINAG\",\"STATE\":\"JAMMU AND KASHMIR\",\"CONTACT\":\"\",\"UPI\":true,\"RTGS\":true,\"CITY\":\"VERINAG\",\"CENTRE\":\"ANANTNAG\",\"DISTRICT\":\"ANANTNAG\",\"NEFT\":true,\"IMPS\":true,\"SWIFT\":null,\"ISO3166\":\"IN-JK\",\"BANK\":\"State Bank of India\",\"BANKCODE\":\"SBIN\",\"IFSC\":\"SBIN0002501\"}', '2023-01-25 06:21:45', '2023-01-25 06:21:45');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `excerpt` text DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `status` enum('published','draft','scheduled') DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `user_id`, `title`, `slug`, `content`, `excerpt`, `featured_image`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Fintech Reimagined: Pioneering Solutions for the Digital Age', 'fintech-reimagined-pioneering-solutions-for-the-digital-age', '<p><span style=\"font-family: __AeonikProVariableFont_d9c353, __AeonikProVariableFont_Fallback_d9c353, -apple-system, system-ui, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, Arial, sans-serif; font-size: 16.2024px; background-color: rgb(235, 235, 237);\">Financial institutions aren’t typically known for their scrappy agility. Between legacy systems, overhead concerns, and the high bars of regulatory and security compliance, banks and other financial service providers have historically been slow to embrace technological innovation. Fintech is changing all that.</span></p>', NULL, NULL, 'published', '2026-05-06 13:18:04', '2026-05-06 13:18:04', '2026-05-06 13:18:04');

-- --------------------------------------------------------

--
-- Table structure for table `blog_post_categories`
--

CREATE TABLE `blog_post_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_post_id` bigint(20) UNSIGNED NOT NULL,
  `blog_category_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_post_tags`
--

CREATE TABLE `blog_post_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_post_id` bigint(20) UNSIGNED NOT NULL,
  `blog_tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_tags`
--

CREATE TABLE `blog_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `branchx_callback`
--

CREATE TABLE `branchx_callback` (
  `id` int(11) NOT NULL,
  `response` text DEFAULT NULL,
  `method` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bulk_payouts`
--

CREATE TABLE `bulk_payouts` (
  `id` int(11) NOT NULL,
  `batch_id` varchar(190) NOT NULL,
  `filename` varchar(190) DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `total_amount` int(11) NOT NULL DEFAULT 0,
  `total_count` int(11) NOT NULL DEFAULT 0,
  `success_count` int(11) NOT NULL DEFAULT 0,
  `success_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `pending_count` int(11) NOT NULL DEFAULT 0,
  `pending_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `failed_count` int(11) NOT NULL DEFAULT 0,
  `failed_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `cancelled_count` int(11) NOT NULL DEFAULT 0,
  `cancelled_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `hold_count` int(11) NOT NULL DEFAULT 0,
  `hold_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `status` enum('hold','pending','processed','cancelled','failed') NOT NULL DEFAULT 'hold',
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bulk_payout_details`
--

CREATE TABLE `bulk_payout_details` (
  `id` int(11) NOT NULL,
  `batch_id` varchar(190) DEFAULT NULL,
  `order_ref_id` varchar(190) DEFAULT NULL,
  `user_id` varchar(190) DEFAULT NULL,
  `contact_first_name` varchar(190) DEFAULT NULL,
  `contact_last_name` varchar(190) DEFAULT NULL,
  `contact_email` varchar(190) DEFAULT NULL,
  `contact_phone` varchar(190) DEFAULT NULL,
  `contact_type` varchar(190) DEFAULT NULL,
  `account_type` enum('bank_account','vpa') DEFAULT NULL,
  `account_number` varchar(190) DEFAULT NULL,
  `account_ifsc` varchar(190) DEFAULT NULL,
  `account_vpa` varchar(190) DEFAULT NULL,
  `payout_mode` varchar(190) DEFAULT NULL,
  `payout_amount` double(18,2) DEFAULT NULL,
  `payout_reference` varchar(190) DEFAULT NULL,
  `payout_purpose` enum('SALARY_DISBURSEMENT','REIMBURSEMENT','BONUS','INCENTIVE','OTHERS') DEFAULT NULL,
  `payout_narration` text DEFAULT NULL,
  `status` enum('hold','pending','failed','success','cancelled') NOT NULL DEFAULT 'hold',
  `failed_from` enum('0','1') DEFAULT NULL COMMENT '0 : xettle , 1 : bank',
  `message` text DEFAULT NULL,
  `bank_reference` varchar(190) DEFAULT NULL,
  `note_1` varchar(190) DEFAULT NULL,
  `note_2` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `business_categories`
--

CREATE TABLE `business_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(190) DEFAULT NULL,
  `is_parent` enum('1','0') NOT NULL DEFAULT '1',
  `parent_id` int(11) DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `business_categories`
--

INSERT INTO `business_categories` (`id`, `name`, `is_parent`, `parent_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Ecommerce', '1', NULL, '1', '2021-06-16 08:10:43', NULL),
(2, 'Education', '1', NULL, '1', '2021-06-16 08:10:43', NULL),
(3, 'Fashion and Lifestyle', '1', NULL, '1', '2021-06-16 08:10:43', NULL),
(4, 'Food and Beverage', '1', NULL, '1', '2021-06-16 08:10:43', '2021-06-16 08:12:09'),
(5, 'Grocery', '1', NULL, '1', '2021-06-16 08:10:43', '2021-06-16 08:12:09'),
(6, 'IT and Software', '1', NULL, '1', '2021-06-16 08:10:43', '2021-06-16 08:12:09'),
(7, 'Healthcare', '1', NULL, '1', '2021-06-16 08:10:43', '2021-06-16 08:12:09'),
(8, 'Services', '1', NULL, '1', '2021-06-16 08:10:43', '2021-06-16 08:12:09'),
(9, 'Horizontal Commerce/Marketplace', '0', 1, '1', '2021-06-16 08:10:43', NULL),
(10, 'Agricultural products', '0', 1, '1', '2021-06-16 08:10:43', NULL),
(11, 'College', '0', 2, '1', '2021-06-16 08:10:43', NULL),
(12, 'Schools', '0', 2, '1', '2021-06-16 08:10:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `business_infos`
--

CREATE TABLE `business_infos` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `name` varchar(190) DEFAULT NULL,
  `mobile` bigint(20) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `business_name` varchar(190) DEFAULT NULL,
  `business_pan` varchar(190) DEFAULT NULL,
  `business_pan_image` varchar(255) DEFAULT NULL,
  `business_name_from_pan` varchar(150) DEFAULT NULL,
  `business_type` varchar(190) DEFAULT NULL,
  `business_category_id` int(11) DEFAULT NULL,
  `business_subcategory_id` int(11) DEFAULT NULL,
  `mcc` varchar(15) DEFAULT NULL COMMENT 'Category Code',
  `pan_number` varchar(190) DEFAULT NULL,
  `owner_pan_image` varchar(255) DEFAULT NULL,
  `pan_owner_name` varchar(190) DEFAULT NULL,
  `billing_label` varchar(190) DEFAULT NULL,
  `address` varchar(190) DEFAULT NULL,
  `pincode` int(11) DEFAULT NULL,
  `city` varchar(190) DEFAULT NULL,
  `state` varchar(190) DEFAULT NULL,
  `business_description` text DEFAULT NULL,
  `web_url` varchar(500) DEFAULT NULL,
  `app_url` varchar(500) DEFAULT NULL,
  `gstin` varchar(190) DEFAULT NULL,
  `beneficiary_name` varchar(190) DEFAULT NULL,
  `ifsc` varchar(190) DEFAULT NULL,
  `account_number` varchar(190) DEFAULT NULL,
  `aadhar_number` varchar(12) DEFAULT NULL,
  `aadhaar_name` varchar(155) DEFAULT NULL,
  `aadhar_front_image` varchar(255) DEFAULT NULL,
  `aadhar_back_image` varchar(255) DEFAULT NULL,
  `aadhar_verified_at` timestamp NULL DEFAULT NULL,
  `business_registration_proof` varchar(190) DEFAULT NULL,
  `pan_doc` varchar(190) DEFAULT NULL,
  `van` varchar(50) DEFAULT NULL,
  `van_ifsc` varchar(100) DEFAULT NULL,
  `van_2` varchar(50) DEFAULT NULL,
  `van_2_ifsc` varchar(50) DEFAULT NULL,
  `van_status` enum('1','0') DEFAULT NULL,
  `van_acc_id` varchar(25) DEFAULT NULL,
  `acc_manager_id` int(11) DEFAULT NULL,
  `acc_coordinator_id` int(11) DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '0',
  `is_kyc_updated` enum('0','1') NOT NULL DEFAULT '0',
  `is_bank_updated` enum('0','1') NOT NULL DEFAULT '0',
  `business_pan_response` text DEFAULT NULL,
  `owner_pan_response` text DEFAULT NULL,
  `owner_aadhaar_response` text DEFAULT NULL,
  `owner_match_percentage` float(5,2) DEFAULT NULL,
  `is_kyc_documents_uploaded` enum('0','1') NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `business_infos`
--

INSERT INTO `business_infos` (`id`, `user_id`, `name`, `mobile`, `email`, `business_name`, `business_pan`, `business_pan_image`, `business_name_from_pan`, `business_type`, `business_category_id`, `business_subcategory_id`, `mcc`, `pan_number`, `owner_pan_image`, `pan_owner_name`, `billing_label`, `address`, `pincode`, `city`, `state`, `business_description`, `web_url`, `app_url`, `gstin`, `beneficiary_name`, `ifsc`, `account_number`, `aadhar_number`, `aadhaar_name`, `aadhar_front_image`, `aadhar_back_image`, `aadhar_verified_at`, `business_registration_proof`, `pan_doc`, `van`, `van_ifsc`, `van_2`, `van_2_ifsc`, `van_status`, `van_acc_id`, `acc_manager_id`, `acc_coordinator_id`, `is_active`, `is_kyc_updated`, `is_bank_updated`, `business_pan_response`, `owner_pan_response`, `owner_aadhaar_response`, `owner_match_percentage`, `is_kyc_documents_uploaded`, `created_at`, `updated_at`) VALUES
(1, 2, 'Users', 9876543208, 'users.redwell@gmail.com', 'Software Development Company', 'GKDKF5693G', '1779099349pan-card.png', NULL, 'Private Limited', 6, NULL, NULL, 'DRJTN5673D', '1779103043pan-card.png', 'Sarvesh', 'NA', 'Lucknow Gomti Nagar', 226019, 'Lucknow', '34', NULL, 'https://www.software.com', NULL, '09AAACH7409R1ZZ', NULL, NULL, NULL, '565678903456', 'Sarvesh Singh', '1779099349aadhar-front.png', '1779099349aadhar-back.png', NULL, NULL, '1779102964pan-card.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '1', '0', NULL, NULL, NULL, NULL, '0', '2026-05-06 12:10:06', '2026-05-18 11:17:23'),
(2, 5, 'Avrotide Solutions Private Limited', 7388330600, 'avrotidesolutions@gmail.com', 'Avrotide Solutions Private Limited', 'AAZCA8378D', '1779453751Avrotide Pan_page-0001.jpg', NULL, 'Private Limited', 1, NULL, '5651', 'AQCPY8585E', '1779453751RAJENDRA PAN.jpg', 'RAJENDRA KUMAR YADAV', '123', 'S/O: Satai Ram Yadav, narpatpur, Kohara, PO: Pawai, DIST: Azamgarh Utar Pradesh-276288', 276288, 'Azamgarh', '34', NULL, 'https://avrotide.Com', 'https://avrotide.Com', '09AAZCA8378D2ZV', NULL, NULL, NULL, '852803015466', NULL, '1779453751{C1B979C0-2B8E-4CBD-AF3A-6091F62EA20E}.png', '1779453751{13653584-ED41-458E-843D-FF9268B31D51}.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '1', '1', NULL, NULL, NULL, NULL, '0', '2026-05-22 18:12:31', '2026-05-22 18:21:01');

-- --------------------------------------------------------

--
-- Table structure for table `cf_merchants`
--

CREATE TABLE `cf_merchants` (
  `id` bigint(20) NOT NULL,
  `request_id` varchar(190) NOT NULL,
  `service_type` char(3) DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `van_acc_id` int(10) UNSIGNED DEFAULT NULL,
  `v_account_id` varchar(100) DEFAULT NULL,
  `van_1` varchar(100) DEFAULT NULL,
  `van_1_ifsc` varchar(100) DEFAULT NULL,
  `van_2` varchar(100) DEFAULT NULL,
  `van_2_ifsc` varchar(100) DEFAULT NULL,
  `van_status` enum('0','1') DEFAULT NULL,
  `vpa_1` varchar(190) DEFAULT NULL,
  `vpa_2` varchar(190) DEFAULT NULL,
  `business_name` varchar(190) NOT NULL,
  `pan_no` varchar(55) DEFAULT NULL,
  `bank_account_no` varchar(25) DEFAULT NULL,
  `bank_ifsc` varchar(25) DEFAULT NULL,
  `contact_email` varchar(190) DEFAULT NULL,
  `gstn` varchar(55) DEFAULT NULL,
  `mobile` varchar(55) DEFAULT NULL,
  `address` varchar(190) DEFAULT NULL,
  `state` varchar(55) DEFAULT NULL,
  `city` varchar(55) DEFAULT NULL,
  `pin_code` varchar(55) DEFAULT NULL,
  `is_fee_charged` enum('0','1') NOT NULL DEFAULT '0',
  `fee_charged_at` datetime DEFAULT NULL,
  `process_time` varchar(190) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cf_merchants_fund_callbacks`
--

CREATE TABLE `cf_merchants_fund_callbacks` (
  `id` bigint(20) NOT NULL,
  `batch_id` varchar(55) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `amount` double(18,2) DEFAULT NULL,
  `fee` double(18,2) DEFAULT NULL,
  `tax` double(18,2) DEFAULT NULL,
  `cr_amount` double(18,2) DEFAULT NULL,
  `fee_rate` varchar(15) DEFAULT NULL,
  `ref_no` varchar(55) DEFAULT NULL,
  `utr` varchar(190) DEFAULT NULL,
  `v_account_id` varchar(190) DEFAULT NULL,
  `virtual_vpa_id` varchar(190) DEFAULT NULL,
  `is_vpa` enum('0','1') DEFAULT NULL,
  `v_account_number` varchar(190) DEFAULT NULL,
  `reference_id` varchar(190) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `phone` varchar(190) DEFAULT NULL,
  `credit_ref_no` varchar(190) DEFAULT NULL,
  `remitter_account` varchar(190) DEFAULT NULL,
  `remitter_ifsc` varchar(190) DEFAULT NULL,
  `remitter_name` varchar(190) DEFAULT NULL,
  `remitter_vpa` varchar(190) DEFAULT NULL,
  `transfer_type` varchar(25) DEFAULT NULL,
  `payment_time` timestamp NULL DEFAULT current_timestamp(),
  `is_trn_credited` enum('0','1') NOT NULL DEFAULT '0',
  `trn_credited_at` timestamp NULL DEFAULT NULL,
  `is_trn_disputed` enum('0','1') NOT NULL DEFAULT '0',
  `trn_disputed_at` datetime DEFAULT NULL,
  `is_webhook_sent` enum('0','1') NOT NULL DEFAULT '0',
  `webhook_sent_at` datetime DEFAULT NULL,
  `remarks` varchar(190) DEFAULT NULL,
  `process_time` varchar(190) DEFAULT NULL,
  `txn_id` varchar(100) DEFAULT NULL,
  `is_trn_settle` enum('0','1','2') NOT NULL DEFAULT '0',
  `trn_settled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cf_payout_callbacks`
--

CREATE TABLE `cf_payout_callbacks` (
  `id` int(10) UNSIGNED NOT NULL,
  `txnid` varchar(191) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `event` varchar(190) DEFAULT NULL,
  `is_reflected` enum('0','1') NOT NULL DEFAULT '0',
  `is_refunded` enum('0','1') NOT NULL DEFAULT '0',
  `is_reversed` enum('0','1') NOT NULL DEFAULT '0',
  `process_time` varchar(190) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cgpey_callback`
--

CREATE TABLE `cgpey_callback` (
  `id` int(255) NOT NULL,
  `order_id` varchar(255) NOT NULL,
  `utr` varchar(255) NOT NULL,
  `customer_mobile` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `checkoutlogs`
--

CREATE TABLE `checkoutlogs` (
  `id` int(11) NOT NULL,
  `event_type` enum('success','error') NOT NULL,
  `message` text NOT NULL,
  `context` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`context`)),
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `city_name` text DEFAULT NULL,
  `city_code` text DEFAULT NULL,
  `state_code` text DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `city_name`, `city_code`, `state_code`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Lucknow', 'LKO', '34', '1', '2021-06-29 07:21:59', NULL),
(2, 'Barabanki', 'BR', '34', '1', '2021-06-29 07:21:59', NULL),
(3, 'Faizabad', 'FZ', '34', '1', '2021-06-29 07:21:59', NULL),
(4, 'Sultanpur', 'SP', '34', '1', '2021-06-29 07:21:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `company_datas`
--

CREATE TABLE `company_datas` (
  `id` bigint(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `notice` text NOT NULL,
  `remark` varchar(255) DEFAULT NULL,
  `created_at` datetime(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` datetime(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `company_datas`
--

INSERT INTO `company_datas` (`id`, `user_id`, `notice`, `remark`, `created_at`, `updated_at`) VALUES
(1, '1', '2. Transaction & Payment NotificationsTransaction Confirmed (Push): \"? \\({Amount} spent at {Merchant}. Current balance: \\){Balance}. Tap to view receipt.\"Transaction Failed (Email):Subject: Action Required: {Company} Transaction FailedBody: Hello {Name}, Your payment of {Amount} to {Merchant} could not be completed due to {Reason, e.g., insufficient funds}. Please update your payment method: {Link}\"Low Balance Alert (SMS): \"Warning: Your account balance has fallen below ${Threshold}. Please add funds to avoid service fees.\"', NULL, '2026-05-06 10:07:25.504811', '2026-05-06 10:07:25.504811');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(10) UNSIGNED NOT NULL,
  `product` enum('recharge','billpay','dmt','aeps','utipancard','creditcard') NOT NULL,
  `subject` varchar(500) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `solution` longtext DEFAULT NULL,
  `transaction_id` int(11) NOT NULL,
  `complaint_id` varchar(225) DEFAULT NULL,
  `status` enum('pending','resolved') NOT NULL DEFAULT 'pending',
  `user_id` int(11) NOT NULL,
  `resolve_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaintsubjects`
--

CREATE TABLE `complaintsubjects` (
  `id` int(10) UNSIGNED NOT NULL,
  `subject` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaintsubjects`
--

INSERT INTO `complaintsubjects` (`id`, `subject`, `created_at`, `updated_at`) VALUES
(1, 'DMT', '2023-03-02 05:17:51', '2023-03-02 05:17:51'),
(2, 'RECHARGE', '2023-03-11 09:04:18', '2023-03-11 09:04:18'),
(3, 'CREDITCARD', '2023-03-11 09:04:18', '2023-03-11 09:04:18'),
(6, 'BILLPAY', '2024-07-03 11:37:02', '2024-07-03 11:37:02'),
(7, 'AEPS', '2024-07-03 11:37:02', '2024-07-03 11:37:02'),
(8, 'UTIPANCARD', '2024-07-03 11:37:28', '2024-07-03 11:37:28'),
(9, 'Technical Issue', '2024-09-11 04:25:55', '2024-09-11 04:25:55'),
(10, 'Transaction', '2025-02-04 14:43:25', NULL),
(11, 'demo', '2025-08-11 13:21:14', '2025-08-11 13:21:14');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `contact_id` varchar(190) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `first_name` varchar(190) NOT NULL,
  `last_name` varchar(55) DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(55) NOT NULL,
  `type` enum('vendor','customer','employee','self') NOT NULL,
  `account_type` enum('bank_account','vpa','card') NOT NULL,
  `account_number` varchar(55) DEFAULT NULL,
  `account_ifsc` varchar(55) DEFAULT NULL,
  `bank_name` varchar(200) NOT NULL,
  `vpa_address` varchar(55) DEFAULT NULL,
  `card_number` varchar(55) DEFAULT NULL,
  `address1` varchar(190) DEFAULT NULL,
  `address2` varchar(190) DEFAULT NULL,
  `city` varchar(190) DEFAULT NULL,
  `state` varchar(190) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `reference` varchar(190) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `udf1` varchar(190) DEFAULT NULL,
  `udf2` varchar(190) DEFAULT NULL,
  `udf3` varchar(190) DEFAULT NULL,
  `udf4` varchar(190) DEFAULT NULL,
  `is_active` enum('1','0') DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cphr_payout_callbacks`
--

CREATE TABLE `cphr_payout_callbacks` (
  `id` int(10) UNSIGNED NOT NULL,
  `txnid` varchar(191) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `event` varchar(190) DEFAULT NULL,
  `event_name` varchar(190) DEFAULT NULL,
  `is_reflected` enum('0','1') NOT NULL DEFAULT '0',
  `is_refunded` enum('0','1') NOT NULL DEFAULT '0',
  `is_reversed` enum('0','1') NOT NULL DEFAULT '0',
  `process_time` varchar(190) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cyro_callback`
--

CREATE TABLE `cyro_callback` (
  `id` int(11) NOT NULL,
  `method` varchar(200) NOT NULL,
  `response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `day_books`
--

CREATE TABLE `day_books` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `primary_opening_balance` double NOT NULL DEFAULT 0,
  `primary_closing_balance` double NOT NULL DEFAULT 0,
  `payout_opening_balance` double NOT NULL DEFAULT 0,
  `payout_opening_locked_amount` double NOT NULL,
  `payout_closing_balance` double NOT NULL DEFAULT 0,
  `payout_closing_locked_amount` double NOT NULL,
  `van_in` double NOT NULL DEFAULT 0,
  `smart_collect_van` double NOT NULL,
  `van_out` double NOT NULL DEFAULT 0,
  `smart_collect_van_tax` double NOT NULL,
  `smart_collect_vpa_tax` double NOT NULL,
  `upi_in` double NOT NULL DEFAULT 0,
  `smart_collect_vpa` double NOT NULL,
  `upi_collect_in` double NOT NULL DEFAULT 0,
  `order_processed_count` bigint(20) NOT NULL DEFAULT 0,
  `order_processed_amount` double NOT NULL DEFAULT 0,
  `order_failed_count` bigint(20) NOT NULL DEFAULT 0,
  `order_failed_amount` double NOT NULL DEFAULT 0,
  `order_processing_count` bigint(20) NOT NULL DEFAULT 0,
  `order_processing_amount` double NOT NULL DEFAULT 0,
  `order_queued_count` double NOT NULL DEFAULT 0,
  `order_queued_amount` double NOT NULL DEFAULT 0,
  `order_cancelled_count` double NOT NULL DEFAULT 0,
  `order_cancelled_amount` double NOT NULL DEFAULT 0,
  `order_reversed_count` double NOT NULL DEFAULT 0,
  `order_reversed_amount` double NOT NULL DEFAULT 0,
  `record_date` date DEFAULT NULL,
  `total_fee` double NOT NULL DEFAULT 0,
  `total_tax` double NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` int(11) NOT NULL,
  `district_title` varchar(100) NOT NULL,
  `state_id` int(11) DEFAULT NULL,
  `district_description` text DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `district_title`, `state_id`, `district_description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Nicobar', 1, NULL, '1', '2021-09-30 04:51:23', '2021-09-30 06:16:52'),
(2, 'North Middle Andaman', 1, NULL, '1', '2021-09-30 04:51:23', NULL),
(3, 'South Andaman', 1, NULL, '1', '2021-09-30 04:51:23', NULL),
(4, 'Anantapur', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(5, 'Chittoor', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(6, 'East Godavari', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(7, 'Guntur', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(8, 'Kadapa', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(9, 'Krishna', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(10, 'Kurnool', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(11, 'Nellore', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(12, 'Prakasam', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(13, 'Srikakulam', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(14, 'Visakhapatnam', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(15, 'Vizianagaram', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(16, 'West Godavari', 2, NULL, '1', '2021-09-30 04:57:36', NULL),
(17, 'Anjaw', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(18, 'Central Siang', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(19, 'Changlang', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(20, 'Dibang Valley', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(21, 'East Kameng', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(22, 'East Siang', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(23, 'Kra Daadi', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(24, 'Kurung Kumey', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(25, 'Lohit', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(26, 'Longding', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(27, 'Lower Dibang Valley', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(28, 'Lower Siang', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(29, 'Lower Subansiri', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(30, 'Namsai', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(31, 'Papum Pare', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(32, 'Tawang', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(33, 'Tirap', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(34, 'Upper Siang', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(35, 'Upper Subansiri', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(36, 'West Kameng', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(37, 'West Siang', 3, NULL, '1', '2021-09-30 04:59:28', NULL),
(38, 'Baksa', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(39, 'Barpeta', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(40, 'Biswanath', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(41, 'Bongaigaon', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(42, 'Cachar', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(43, 'Charaideo', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(44, 'Chirang', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(45, 'Darrang', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(46, 'Dhemaji', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(47, 'Dhubri', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(48, 'Dibrugarh', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(49, 'Dima Hasao', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(50, 'Goalpara', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(51, 'Golaghat', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(52, 'Hailakandi', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(53, 'Hojai', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(54, 'Jorhat', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(55, 'Kamrup', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(56, 'Kamrup Metropolitan', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(57, 'Karbi Anglong', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(58, 'Karimganj', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(59, 'Kokrajhar', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(60, 'Lakhimpur', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(61, 'Majuli', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(62, 'Morigaon', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(63, 'Nagaon', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(64, 'Nalbari', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(65, 'Sivasagar', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(66, 'Sonitpur', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(67, 'South Salmara-Mankachar', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(68, 'Tinsukia', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(69, 'Udalguri', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(70, 'West Karbi Anglong', 4, NULL, '1', '2021-09-30 05:03:56', NULL),
(71, 'Araria', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(72, 'Arwal', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(73, 'Aurangabad', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(74, 'Banka', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(75, 'Begusarai', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(76, 'Bhagalpur', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(77, 'Bhojpur', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(78, 'Buxar', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(79, 'Darbhanga', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(80, 'East Champaran', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(81, 'Gaya', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(82, 'Gopalganj', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(83, 'Jamui', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(84, 'Jehanabad', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(85, 'Kaimur', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(86, 'Katihar', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(87, 'Khagaria', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(88, 'Kishanganj', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(89, 'Lakhisarai', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(90, 'Madhepura', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(91, 'Madhubani', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(92, 'Munger', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(93, 'Muzaffarpur', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(94, 'Nalanda', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(95, 'Nawada', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(96, 'Patna', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(97, 'Purnia', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(98, 'Rohtas', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(99, 'Saharsa', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(100, 'Samastipur', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(101, 'Saran', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(102, 'Sheikhpura', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(103, 'Sheohar', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(104, 'Sitamarhi', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(105, 'Siwan', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(106, 'Supaul', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(107, 'Vaishali', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(108, 'West Champaran', 5, NULL, '1', '2021-09-30 05:10:21', NULL),
(109, 'Chandigarh', 6, NULL, '1', '2021-09-30 05:12:30', NULL),
(110, 'Balod', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(111, 'Baloda Bazar', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(112, 'Balrampur', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(113, 'Bastar', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(114, 'Bemetara', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(115, 'Bijapur', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(116, 'Bilaspur', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(117, 'Dantewada', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(118, 'Dhamtari', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(119, 'Durg', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(120, 'Gariaband', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(121, 'Janjgir Champa', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(122, 'Jashpur', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(123, 'Kabirdham', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(124, 'Kanker', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(125, 'Kondagaon', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(126, 'Korba', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(127, 'Koriya', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(128, 'Mahasamund', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(129, 'Mungeli', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(130, 'Narayanpur', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(131, 'Raigarh', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(132, 'Raipur', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(133, 'Rajnandgaon', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(134, 'Sukma', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(135, 'Surajpur', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(136, 'Surguja', 7, NULL, '1', '2021-09-30 05:13:41', NULL),
(137, 'Dadra Nagar Haveli', 8, NULL, '1', '2021-09-30 05:14:47', NULL),
(138, 'Daman', 9, NULL, '1', '2021-09-30 05:15:58', NULL),
(139, 'Diu', 9, NULL, '1', '2021-09-30 05:15:58', NULL),
(140, 'Central Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(141, 'East Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(142, 'New Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(143, 'North Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(144, 'North East Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(145, 'North West Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(146, 'Shahdara', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(147, 'South Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(148, 'South East Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(149, 'South West Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(150, 'West Delhi', 10, NULL, '1', '2021-09-30 05:17:27', NULL),
(151, 'North Goa', 11, NULL, '1', '2021-09-30 05:18:51', NULL),
(152, 'South Goa', 11, NULL, '1', '2021-09-30 05:18:51', NULL),
(153, 'Ahmedabad', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(154, 'Amreli', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(155, 'Anand', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(156, 'Aravalli', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(157, 'Banaskantha', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(158, 'Bharuch', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(159, 'Bhavnagar', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(160, 'Botad', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(161, 'Chhota Udaipur', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(162, 'Dahod', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(163, 'Dang', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(164, 'Devbhoomi Dwarka', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(165, 'Gandhinagar', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(166, 'Gir Somnath', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(167, 'Jamnagar', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(168, 'Junagadh', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(169, 'Kheda', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(170, 'Kutch', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(171, 'Mahisagar', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(172, 'Mehsana', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(173, 'Morbi', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(174, 'Narmada', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(175, 'Navsari', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(176, 'Panchmahal', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(177, 'Patan', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(178, 'Porbandar', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(179, 'Rajkot', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(180, 'Sabarkantha', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(181, 'Surat', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(182, 'Surendranagar', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(183, 'Tapi', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(184, 'Vadodara', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(185, 'Valsad', 12, NULL, '1', '2021-09-30 05:20:43', NULL),
(186, 'Ambala', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(187, 'Bhiwani', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(188, 'Charkhi Dadri', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(189, 'Faridabad', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(190, 'Fatehabad', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(191, 'Gurugram', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(192, 'Hisar', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(193, 'Jhajjar', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(194, 'Jind', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(195, 'Kaithal', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(196, 'Karnal', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(197, 'Kurukshetra', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(198, 'Mahendragarh', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(199, 'Mewat', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(200, 'Palwal', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(201, 'Panchkula', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(202, 'Panipat', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(203, 'Rewari', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(204, 'Rohtak', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(205, 'Sirsa', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(206, 'Sonipat', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(207, 'Yamunanagar', 13, NULL, '1', '2021-09-30 05:21:54', NULL),
(208, 'Bilaspur', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(209, 'Chamba', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(210, 'Hamirpur', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(211, 'Kangra', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(212, 'Kinnaur', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(213, 'Kullu', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(214, 'Lahaul Spiti', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(215, 'Mandi', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(216, 'Shimla', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(217, 'Sirmaur', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(218, 'Solan', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(219, 'Una', 14, NULL, '1', '2021-09-30 05:24:40', NULL),
(220, 'Anantnag', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(221, 'Bandipora', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(222, 'Baramulla', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(223, 'Budgam', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(224, 'Doda', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(225, 'Ganderbal', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(226, 'Jammu', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(227, 'Kargil', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(228, 'Kathua', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(229, 'Kishtwar', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(230, 'Kulgam', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(231, 'Kupwara', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(232, 'Leh', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(233, 'Poonch', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(234, 'Pulwama', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(235, 'Rajouri', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(236, 'Ramban', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(237, 'Reasi', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(238, 'Samba', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(239, 'Shopian', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(240, 'Srinagar', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(241, 'Udhampur', 15, NULL, '1', '2021-09-30 05:25:49', NULL),
(242, 'Bokaro', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(243, 'Chatra', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(244, 'Deoghar', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(245, 'Dhanbad', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(246, 'Dumka', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(247, 'East Singhbhum', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(248, 'Garhwa', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(249, 'Giridih', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(250, 'Godda', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(251, 'Gumla', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(252, 'Hazaribagh', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(253, 'Jamtara', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(254, 'Khunti', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(255, 'Koderma', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(256, 'Latehar', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(257, 'Lohardaga', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(258, 'Pakur', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(259, 'Palamu', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(260, 'Ramgarh', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(261, 'Ranchi', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(262, 'Sahebganj', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(263, 'Seraikela Kharsawan', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(264, 'Simdega', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(265, 'West Singhbhum', 16, NULL, '1', '2021-09-30 05:27:23', NULL),
(266, 'Bagalkot', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(267, 'Bangalore Rural', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(268, 'Bangalore Urban', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(269, 'Belgaum', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(270, 'Bellary', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(271, 'Bidar', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(272, 'Bijapur', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(273, 'Chamarajanagar', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(274, 'Chikkaballapur', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(275, 'Chikkamagaluru', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(276, 'Chitradurga', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(277, 'Dakshina Kannada', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(278, 'Davanagere', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(279, 'Dharwad', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(280, 'Gadag', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(281, 'Gulbarga', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(282, 'Hassan', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(283, 'Haveri', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(284, 'Kodagu', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(285, 'Kolar', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(286, 'Koppal', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(287, 'Mandya', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(288, 'Mysore', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(289, 'Raichur', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(290, 'Ramanagara', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(291, 'Shimoga', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(292, 'Tumkur', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(293, 'Udupi', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(294, 'Uttara Kannada', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(295, 'Yadgir', 17, NULL, '1', '2021-09-30 05:28:58', NULL),
(296, 'Alappuzha', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(297, 'Ernakulam', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(298, 'Idukki', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(299, 'Kannur', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(300, 'Kasaragod', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(301, 'Kollam', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(302, 'Kottayam', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(303, 'Kozhikode', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(304, 'Malappuram', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(305, 'Palakkad', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(306, 'Pathanamthitta', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(307, 'Thiruvananthapuram', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(308, 'Thrissur', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(309, 'Wayanad', 18, NULL, '1', '2021-09-30 05:31:50', NULL),
(310, 'Lakshadweep', 19, NULL, '1', '2021-09-30 05:34:40', NULL),
(311, 'Agar Malwa', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(312, 'Alirajpur', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(313, 'Anuppur', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(314, 'Ashoknagar', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(315, 'Balaghat', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(316, 'Barwani', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(317, 'Betul', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(318, 'Bhind', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(319, 'Bhopal', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(320, 'Burhanpur', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(321, 'Chhatarpur', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(322, 'Chhindwara', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(323, 'Damoh', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(324, 'Datia', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(325, 'Dewas', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(326, 'Dhar', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(327, 'Dindori', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(328, 'Guna', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(329, 'Gwalior', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(330, 'Harda', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(331, 'Hoshangabad', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(332, 'Indore', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(333, 'Jabalpur', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(334, 'Jhabua', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(335, 'Katni', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(336, 'Khandwa', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(337, 'Khargone', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(338, 'Mandla', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(339, 'Mandsaur', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(340, 'Morena', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(341, 'Narsinghpur', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(342, 'Neemuch', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(343, 'Panna', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(344, 'Raisen', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(345, 'Rajgarh', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(346, 'Ratlam', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(347, 'Rewa', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(348, 'Sagar', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(349, 'Satna', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(350, 'Sehore', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(351, 'Seoni', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(352, 'Shahdol', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(353, 'Shajapur', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(354, 'Sheopur', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(355, 'Shivpuri', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(356, 'Sidhi', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(357, 'Singrauli', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(358, 'Tikamgarh', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(359, 'Ujjain', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(360, 'Umaria', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(361, 'Vidisha', 20, NULL, '1', '2021-09-30 05:36:08', NULL),
(362, 'Ahmednagar', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(363, 'Akola', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(364, 'Amravati', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(365, 'Aurangabad', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(366, 'Beed', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(367, 'Bhandara', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(368, 'Buldhana', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(369, 'Chandrapur', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(370, 'Dhule', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(371, 'Gadchiroli', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(372, 'Gondia', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(373, 'Hingoli', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(374, 'Jalgaon', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(375, 'Jalna', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(376, 'Kolhapur', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(377, 'Latur', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(378, 'Mumbai City', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(379, 'Mumbai Suburban', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(380, 'Nagpur', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(381, 'Nanded', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(382, 'Nandurbar', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(383, 'Nashik', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(384, 'Osmanabad', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(385, 'Palghar', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(386, 'Parbhani', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(387, 'Pune', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(388, 'Raigad', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(389, 'Ratnagiri', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(390, 'Sangli', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(391, 'Satara', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(392, 'Sindhudurg', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(393, 'Solapur', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(394, 'Thane', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(395, 'Wardha', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(396, 'Washim', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(397, 'Yavatmal', 21, NULL, '1', '2021-09-30 05:37:22', NULL),
(398, 'Bishnupur', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(399, 'Chandel', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(400, 'Churachandpur', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(401, 'Imphal East', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(402, 'Imphal West', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(403, 'Jiribam', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(404, 'Kakching', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(405, 'Kamjong', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(406, 'Kangpokpi', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(407, 'Noney', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(408, 'Pherzawl', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(409, 'Senapati', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(410, 'Tamenglong', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(411, 'Tengnoupal', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(412, 'Thoubal', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(413, 'Ukhrul', 22, NULL, '1', '2021-09-30 05:38:25', NULL),
(414, 'East Garo Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(415, 'East Jaintia Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(416, 'East Khasi Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(417, 'North Garo Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(418, 'Ri Bhoi', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(419, 'South Garo Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(420, 'South West Garo Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(421, 'South West Khasi Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(422, 'West Garo Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(423, 'West Jaintia Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(424, 'West Khasi Hills', 23, NULL, '1', '2021-09-30 05:39:26', NULL),
(425, 'Aizawl', 24, NULL, '1', '2021-09-30 05:42:17', NULL),
(426, 'Champhai', 24, NULL, '1', '2021-09-30 05:42:17', NULL),
(427, 'Kolasib', 24, NULL, '1', '2021-09-30 05:42:17', NULL),
(428, 'Lawngtlai', 24, NULL, '1', '2021-09-30 05:42:17', NULL),
(429, 'Lunglei', 24, NULL, '1', '2021-09-30 05:42:17', NULL),
(430, 'Mamit', 24, NULL, '1', '2021-09-30 05:42:17', NULL),
(431, 'Saiha', 24, NULL, '1', '2021-09-30 05:42:17', NULL),
(432, 'Serchhip', 24, NULL, '1', '2021-09-30 05:42:17', NULL),
(433, 'Dimapur', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(434, 'Kiphire', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(435, 'Kohima', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(436, 'Longleng', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(437, 'Mokokchung', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(438, 'Mon', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(439, 'Peren', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(440, 'Phek', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(441, 'Tuensang', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(442, 'Wokha', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(443, 'Zunheboto', 25, NULL, '1', '2021-09-30 05:43:12', NULL),
(444, 'Angul', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(445, 'Balangir', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(446, 'Balasore', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(447, 'Bargarh', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(448, 'Bhadrak', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(449, 'Boudh', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(450, 'Cuttack', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(451, 'Debagarh', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(452, 'Dhenkanal', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(453, 'Gajapati', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(454, 'Ganjam', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(455, 'Jagatsinghpur', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(456, 'Jajpur', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(457, 'Jharsuguda', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(458, 'Kalahandi', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(459, 'Kandhamal', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(460, 'Kendrapara', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(461, 'Kendujhar', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(462, 'Khordha', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(463, 'Koraput', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(464, 'Malkangiri', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(465, 'Mayurbhanj', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(466, 'Nabarangpur', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(467, 'Nayagarh', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(468, 'Nuapada', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(469, 'Puri', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(470, 'Rayagada', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(471, 'Sambalpur', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(472, 'Subarnapur', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(473, 'Sundergarh', 26, NULL, '1', '2021-09-30 05:44:18', NULL),
(474, 'Karaikal', 27, NULL, '1', '2021-09-30 05:53:41', NULL),
(475, 'Mahe', 27, NULL, '1', '2021-09-30 05:53:41', NULL),
(476, 'Puducherry', 27, NULL, '1', '2021-09-30 05:53:41', NULL),
(477, 'Yanam', 27, NULL, '1', '2021-09-30 05:53:41', NULL),
(478, 'Amritsar', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(479, 'Barnala', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(480, 'Bathinda', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(481, 'Faridkot', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(482, 'Fatehgarh Sahib', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(483, 'Fazilka', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(484, 'Firozpur', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(485, 'Gurdaspur', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(486, 'Hoshiarpur', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(487, 'Jalandhar', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(488, 'Kapurthala', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(489, 'Ludhiana', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(490, 'Mansa', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(491, 'Moga', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(492, 'Mohali', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(493, 'Muktsar', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(494, 'Pathankot', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(495, 'Patiala', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(496, 'Rupnagar', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(497, 'Sangrur', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(498, 'Shaheed Bhagat Singh Nagar', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(499, 'Tarn Taran', 28, NULL, '1', '2021-09-30 05:54:59', NULL),
(500, 'Ajmer', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(501, 'Alwar', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(502, 'Banswara', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(503, 'Baran', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(504, 'Barmer', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(505, 'Bharatpur', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(506, 'Bhilwara', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(507, 'Bikaner', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(508, 'Bundi', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(509, 'Chittorgarh', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(510, 'Churu', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(511, 'Dausa', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(512, 'Dholpur', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(513, 'Dungarpur', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(514, 'Ganganagar', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(515, 'Hanumangarh', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(516, 'Jaipur', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(517, 'Jaisalmer', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(518, 'Jalore', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(519, 'Jhalawar', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(520, 'Jhunjhunu', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(521, 'Jodhpur', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(522, 'Karauli', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(523, 'Kota', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(524, 'Nagaur', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(525, 'Pali', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(526, 'Pratapgarh', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(527, 'Rajsamand', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(528, 'Sawai Madhopur', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(529, 'Sikar', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(530, 'Sirohi', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(531, 'Tonk', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(532, 'Udaipur', 29, NULL, '1', '2021-09-30 05:56:12', NULL),
(533, 'East Sikkim', 30, NULL, '1', '2021-09-30 05:57:28', NULL),
(534, 'North Sikkim', 30, NULL, '1', '2021-09-30 05:57:28', NULL),
(535, 'South Sikkim', 30, NULL, '1', '2021-09-30 05:57:28', NULL),
(536, 'West Sikkim', 30, NULL, '1', '2021-09-30 05:57:28', NULL),
(537, 'Ariyalur', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(538, 'Chennai', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(539, 'Coimbatore', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(540, 'Cuddalore', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(541, 'Dharmapuri', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(542, 'Dindigul', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(543, 'Erode', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(544, 'Kanchipuram', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(545, 'Kanyakumari', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(546, 'Karur', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(547, 'Krishnagiri', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(548, 'Madurai', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(549, 'Nagapattinam', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(550, 'Namakkal', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(551, 'Nilgiris', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(552, 'Perambalur', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(553, 'Pudukkottai', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(554, 'Ramanathapuram', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(555, 'Salem', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(556, 'Sivaganga', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(557, 'Thanjavur', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(558, 'Theni', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(559, 'Thoothukudi', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(560, 'Tiruchirappalli', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(561, 'Tirunelveli', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(562, 'Tiruppur', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(563, 'Tiruvallur', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(564, 'Tiruvannamalai', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(565, 'Tiruvarur', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(566, 'Vellore', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(567, 'Viluppuram', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(568, 'Virudhunagar', 31, NULL, '1', '2021-09-30 06:00:49', NULL),
(569, 'Adilabad', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(570, 'Bhadradri Kothagudem', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(571, 'Hyderabad', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(572, 'Jagtial', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(573, 'Jangaon', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(574, 'Jayashankar', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(575, 'Jogulamba', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(576, 'Kamareddy', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(577, 'Karimnagar', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(578, 'Khammam', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(579, 'Komaram Bheem', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(580, 'Mahabubabad', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(581, 'Mahbubnagar', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(582, 'Mancherial', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(583, 'Medak', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(584, 'Medchal', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(585, 'Nagarkurnool', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(586, 'Nalgonda', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(587, 'Nirmal', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(588, 'Nizamabad', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(589, 'Peddapalli', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(590, 'Rajanna Sircilla', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(591, 'Ranga Reddy', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(592, 'Sangareddy', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(593, 'Siddipet', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(594, 'Suryapet', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(595, 'Vikarabad', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(596, 'Wanaparthy', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(597, 'Warangal Rural', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(598, 'Warangal Urban', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(599, 'Yadadri Bhuvanagiri', 32, NULL, '1', '2021-09-30 06:02:03', NULL),
(600, 'Dhalai', 33, NULL, '1', '2021-09-30 06:03:16', NULL),
(601, 'Gomati', 33, NULL, '1', '2021-09-30 06:03:16', NULL),
(602, 'Khowai', 33, NULL, '1', '2021-09-30 06:03:16', NULL),
(603, 'North Tripura', 33, NULL, '1', '2021-09-30 06:03:16', NULL),
(604, 'Sepahijala', 33, NULL, '1', '2021-09-30 06:03:16', NULL),
(605, 'South Tripura', 33, NULL, '1', '2021-09-30 06:03:16', NULL),
(606, 'Unakoti', 33, NULL, '1', '2021-09-30 06:03:16', NULL),
(607, 'West Tripura', 33, NULL, '1', '2021-09-30 06:03:16', NULL),
(608, 'Agra', 34, '', '1', '2021-09-29 10:32:13', NULL),
(609, 'Aligarh', 34, '', '1', '2021-09-29 10:32:13', NULL),
(610, 'Allahabad', 34, '', '1', '2021-09-29 10:32:13', NULL),
(611, 'Ambedkar Nagar', 34, '', '1', '2021-09-29 10:32:13', NULL),
(612, 'Amethi', 34, '', '1', '2021-09-29 10:32:13', NULL),
(613, 'Amroha', 34, '', '1', '2021-09-29 10:32:13', NULL),
(614, 'Auraiya', 34, '', '1', '2021-09-29 10:32:13', NULL),
(615, 'Azamgarh', 34, '', '1', '2021-09-29 10:32:13', NULL),
(616, 'Baghpat', 34, '', '1', '2021-09-29 10:32:13', NULL),
(617, 'Bahraich', 34, '', '1', '2021-09-29 10:32:13', NULL),
(618, 'Ballia', 34, '', '1', '2021-09-29 10:32:13', NULL),
(619, 'Balrampur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(620, 'Banda', 34, '', '1', '2021-09-29 10:32:13', NULL),
(621, 'Barabanki', 34, '', '1', '2021-09-29 10:32:13', NULL),
(622, 'Bareilly', 34, '', '1', '2021-09-29 10:32:13', NULL),
(623, 'Basti', 34, '', '1', '2021-09-29 10:32:13', NULL),
(624, 'Bhadohi', 34, '', '1', '2021-09-29 10:32:13', NULL),
(625, 'Bijnor', 34, '', '1', '2021-09-29 10:32:13', NULL),
(626, 'Budaun', 34, '', '1', '2021-09-29 10:32:13', NULL),
(627, 'Bulandshahr', 34, '', '1', '2021-09-29 10:32:13', NULL),
(628, 'Chandauli', 34, '', '1', '2021-09-29 10:32:13', NULL),
(629, 'Chitrakoot', 34, '', '1', '2021-09-29 10:32:13', NULL),
(630, 'Deoria', 34, '', '1', '2021-09-29 10:32:13', NULL),
(631, 'Etah', 34, '', '1', '2021-09-29 10:32:13', NULL),
(632, 'Etawah', 34, '', '1', '2021-09-29 10:32:13', NULL),
(633, 'Faizabad', 34, '', '1', '2021-09-29 10:32:13', NULL),
(634, 'Farrukhabad', 34, '', '1', '2021-09-29 10:32:13', NULL),
(635, 'Fatehpur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(636, 'Firozabad', 34, '', '1', '2021-09-29 10:32:13', NULL),
(637, 'Gautam Buddha Nagar', 34, '', '1', '2021-09-29 10:32:13', NULL),
(638, 'Ghaziabad', 34, '', '1', '2021-09-29 10:32:13', NULL),
(639, 'Ghazipur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(640, 'Gonda', 34, '', '1', '2021-09-29 10:32:13', NULL),
(641, 'Gorakhpur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(642, 'Hamirpur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(643, 'Hapur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(644, 'Hardoi', 34, '', '1', '2021-09-29 10:32:13', NULL),
(645, 'Hathras', 34, '', '1', '2021-09-29 10:32:13', NULL),
(646, 'Jalaun', 34, '', '1', '2021-09-29 10:32:13', NULL),
(647, 'Jaunpur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(648, 'Jhansi', 34, '', '1', '2021-09-29 10:32:13', NULL),
(649, 'Kannauj', 34, '', '1', '2021-09-29 10:32:13', NULL),
(650, 'Kanpur Dehat', 34, '', '1', '2021-09-29 10:32:13', NULL),
(651, 'Kanpur Nagar', 34, '', '1', '2021-09-29 10:32:13', NULL),
(652, 'Kasganj', 34, '', '1', '2021-09-29 10:32:13', NULL),
(653, 'Kaushambi', 34, '', '1', '2021-09-29 10:32:13', NULL),
(654, 'Kheri', 34, '', '1', '2021-09-29 10:32:13', NULL),
(655, 'Kushinagar', 34, '', '1', '2021-09-29 10:32:13', NULL),
(656, 'Lalitpur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(657, 'Lucknow', 34, '', '1', '2021-09-29 10:32:13', NULL),
(658, 'Maharajganj', 34, '', '1', '2021-09-29 10:32:13', NULL),
(659, 'Mahoba', 34, '', '1', '2021-09-29 10:32:13', NULL),
(660, 'Mainpuri', 34, '', '1', '2021-09-29 10:32:13', NULL),
(661, 'Mathura', 34, '', '1', '2021-09-29 10:32:13', NULL),
(662, 'Mau', 34, '', '1', '2021-09-29 10:32:13', NULL),
(663, 'Meerut', 34, '', '1', '2021-09-29 10:32:13', NULL),
(664, 'Mirzapur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(665, 'Moradabad', 34, '', '1', '2021-09-29 10:32:13', NULL),
(666, 'Muzaffarnagar', 34, '', '1', '2021-09-29 10:32:13', NULL),
(667, 'Pilibhit', 34, '', '1', '2021-09-29 10:32:13', NULL),
(668, 'Pratapgarh', 34, '', '1', '2021-09-29 10:32:13', NULL),
(669, 'Raebareli', 34, '', '1', '2021-09-29 10:32:13', NULL),
(670, 'Rampur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(671, 'Saharanpur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(672, 'Sambhal', 34, '', '1', '2021-09-29 10:32:13', NULL),
(673, 'Sant Kabir Nagar', 34, '', '1', '2021-09-29 10:32:13', NULL),
(674, 'Shahjahanpur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(675, 'Shamli', 34, '', '1', '2021-09-29 10:32:13', NULL),
(676, 'Shravasti', 34, '', '1', '2021-09-29 10:32:13', NULL),
(677, 'Siddharthnagar', 34, '', '1', '2021-09-29 10:32:13', NULL),
(678, 'Sitapur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(679, 'Sonbhadra', 34, '', '1', '2021-09-29 10:32:13', NULL),
(680, 'Sultanpur', 34, '', '1', '2021-09-29 10:32:13', NULL),
(681, 'Unnao', 34, '', '1', '2021-09-29 10:32:13', NULL),
(682, 'Varanasi', 34, '', '1', '2021-09-29 10:32:13', NULL),
(683, 'Almora', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(684, 'Bageshwar', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(685, 'Chamoli', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(686, 'Champawat', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(687, 'Dehradun', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(688, 'Haridwar', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(689, 'Nainital', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(690, 'Pauri', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(691, 'Pithoragarh', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(692, 'Rudraprayag', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(693, 'Tehri', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(694, 'Udham Singh Nagar', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(695, 'Uttarkashi', 35, NULL, '1', '2022-03-11 12:40:46', NULL),
(696, 'Alipurduar', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(697, 'Bankura', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(698, 'Birbhum', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(699, 'Cooch Behar', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(700, 'Dakshin Dinajpur', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(701, 'Darjeeling', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(702, 'Hooghly', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(703, 'Howrah', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(704, 'Jalpaiguri', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(705, 'Jhargram', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(706, 'Kalimpong', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(707, 'Kolkata', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(708, 'Malda', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(709, 'Murshidabad', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(710, 'Nadia', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(711, 'North 24 Parganas', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(712, 'Paschim Bardhaman', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(713, 'Paschim Medinipur', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(714, 'Purba Bardhaman', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(715, 'Purba Medinipur', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(716, 'Purulia', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(717, 'South 24 Parganas', 36, NULL, '1', '2022-03-11 12:46:27', NULL),
(718, 'Uttar Dinajpur', 36, NULL, '1', '2022-03-11 12:46:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dmt_fund_transfers`
--

CREATE TABLE `dmt_fund_transfers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_ref_id` varchar(190) DEFAULT NULL,
  `order_ref_id` varchar(50) DEFAULT NULL,
  `merchant_code` varchar(190) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `outlet_id` varchar(190) DEFAULT NULL,
  `mobile` varchar(244) NOT NULL,
  `beni_id` varchar(190) DEFAULT NULL,
  `beni_name` varchar(190) DEFAULT NULL,
  `bank_account` varchar(190) DEFAULT NULL,
  `bank_ifsc` varchar(190) DEFAULT NULL,
  `latitude` varchar(190) DEFAULT NULL,
  `longitude` varchar(190) DEFAULT NULL,
  `utr` varchar(190) DEFAULT NULL,
  `failed_message` varchar(190) DEFAULT NULL,
  `is_api_call` varchar(5) DEFAULT NULL,
  `cron_status` varchar(5) DEFAULT NULL,
  `cron_date` varchar(30) DEFAULT NULL,
  `mode` enum('IMPS','NEFT','RTGS') NOT NULL DEFAULT 'IMPS',
  `status` enum('queued','processing','processed','failed','reversed') NOT NULL,
  `amount` double(18,2) NOT NULL DEFAULT 0.00,
  `tax` double(18,2) NOT NULL DEFAULT 0.00,
  `fee` double(18,2) NOT NULL DEFAULT 0.00,
  `margin` varchar(190) DEFAULT NULL,
  `cashback` double(18,2) NOT NULL,
  `is_cashback_credited` enum('0','1') DEFAULT '0',
  `cashback_credited_at` varchar(190) DEFAULT NULL,
  `txt_1` varchar(190) DEFAULT NULL,
  `txt_2` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dmt_outlets`
--

CREATE TABLE `dmt_outlets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mobile` varchar(190) DEFAULT NULL,
  `outlet_id` varchar(190) DEFAULT NULL,
  `merchant_code` varchar(190) DEFAULT NULL,
  `name` varchar(190) DEFAULT NULL,
  `dob` varchar(190) DEFAULT NULL,
  `gender` varchar(190) DEFAULT NULL,
  `state` varchar(190) DEFAULT NULL,
  `district_name` varchar(190) DEFAULT NULL,
  `pincode` varchar(190) DEFAULT NULL,
  `aadhaar` varchar(190) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `address` varchar(190) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `pan` varchar(190) DEFAULT NULL,
  `latitude` varchar(190) DEFAULT NULL,
  `longitude` varchar(190) DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dmt_remitters`
--

CREATE TABLE `dmt_remitters` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `outlet_id` varchar(190) DEFAULT NULL,
  `first_name` varchar(190) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `last_name` varchar(190) DEFAULT NULL,
  `mobile` varchar(190) DEFAULT NULL,
  `pin` int(11) DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eb_payout_callbacks`
--

CREATE TABLE `eb_payout_callbacks` (
  `id` int(10) UNSIGNED NOT NULL,
  `txnid` varchar(191) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `event` varchar(190) DEFAULT NULL,
  `event_name` varchar(190) DEFAULT NULL,
  `is_reflected` enum('0','1') NOT NULL DEFAULT '0',
  `is_refunded` enum('0','1') NOT NULL DEFAULT '0',
  `is_reversed` enum('0','1') NOT NULL DEFAULT '0',
  `process_time` varchar(190) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eko_callbacks`
--

CREATE TABLE `eko_callbacks` (
  `id` int(11) NOT NULL,
  `method` varchar(200) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ekyc_status_logs`
--

CREATE TABLE `ekyc_status_logs` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `merchant_code` varchar(190) NOT NULL,
  `ekyc_data` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_verification`
--

CREATE TABLE `email_verification` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(64) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `error_logs`
--

CREATE TABLE `error_logs` (
  `id` int(11) NOT NULL,
  `source` varchar(50) DEFAULT NULL,
  `reference_id` varchar(100) DEFAULT NULL,
  `error_message` text NOT NULL,
  `stack_trace` text DEFAULT NULL,
  `severity` varchar(20) DEFAULT 'error',
  `context` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`context`)),
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `excel_reports`
--

CREATE TABLE `excel_reports` (
  `id` int(11) NOT NULL,
  `temp_id` varchar(55) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `start_date` varchar(190) DEFAULT NULL,
  `end_date` varchar(190) DEFAULT NULL,
  `file_name` varchar(190) DEFAULT NULL,
  `file_url` varchar(190) DEFAULT NULL,
  `search_key` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `fund_receive_callbacks`
--

CREATE TABLE `fund_receive_callbacks` (
  `id` bigint(20) NOT NULL,
  `root_type` varchar(50) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `amount` double(18,2) DEFAULT NULL,
  `fee` double(18,2) DEFAULT NULL,
  `tax` double(18,2) DEFAULT NULL,
  `cr_amount` double(18,2) DEFAULT NULL,
  `fee_rate` varchar(15) DEFAULT NULL,
  `ref_no` varchar(100) DEFAULT NULL,
  `utr` varchar(190) DEFAULT NULL,
  `v_account_id` varchar(190) DEFAULT NULL,
  `virtual_vpa_id` varchar(190) DEFAULT NULL,
  `is_vpa` varchar(10) DEFAULT NULL,
  `v_account_number` varchar(190) DEFAULT NULL,
  `reference_id` varchar(190) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `phone` varchar(190) DEFAULT NULL,
  `credit_ref_no` varchar(190) DEFAULT NULL,
  `remitter_account` varchar(190) DEFAULT NULL,
  `remitter_ifsc` varchar(190) DEFAULT NULL,
  `remitter_vpa` varchar(150) DEFAULT NULL,
  `remitter_name` varchar(190) DEFAULT NULL,
  `transfer_type` varchar(25) DEFAULT NULL,
  `remarks` varchar(250) DEFAULT NULL,
  `payment_time` timestamp NULL DEFAULT current_timestamp(),
  `webhook_sent_at` timestamp NULL DEFAULT NULL,
  `is_trn_credited` enum('0','1') NOT NULL DEFAULT '0',
  `trn_credited_at` timestamp NULL DEFAULT NULL,
  `amount_collected` enum('0','1') DEFAULT '0',
  `process_time` varchar(190) DEFAULT NULL,
  `transfer_rejected` enum('0','1') NOT NULL DEFAULT '0',
  `amount_settled` enum('0','1') NOT NULL DEFAULT '0',
  `reject_id` varchar(190) DEFAULT NULL,
  `transfer_time` timestamp NULL DEFAULT NULL,
  `settlement_id` varchar(190) DEFAULT NULL,
  `settlement_amount` double(18,2) DEFAULT NULL,
  `settle_count` varchar(190) DEFAULT NULL,
  `adjustment` double(18,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `global_config`
--

CREATE TABLE `global_config` (
  `id` bigint(20) NOT NULL,
  `name` varchar(55) NOT NULL,
  `slug` varchar(55) NOT NULL,
  `attribute_1` varchar(190) NOT NULL,
  `attribute_2` varchar(190) DEFAULT NULL,
  `attribute_3` varchar(190) DEFAULT NULL,
  `attribute_4` varchar(190) DEFAULT NULL,
  `attribute_5` varchar(190) DEFAULT NULL,
  `comments` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `global_config`
--

INSERT INTO `global_config` (`id`, `name`, `slug`, `attribute_1`, `attribute_2`, `attribute_3`, `attribute_4`, `attribute_5`, `comments`, `created_at`, `updated_at`) VALUES
(1, 'RBI Account', 'system_pool_account', '556000000556', NULL, NULL, NULL, NULL, NULL, '2021-07-12 10:42:42', NULL),
(2, 'Fee Account', 'system_fee_account', '556000000557', NULL, NULL, NULL, NULL, NULL, '2021-07-12 10:42:42', NULL),
(3, 'Tax Account', 'system_tax_account', '556000000558', NULL, NULL, NULL, NULL, NULL, '2021-07-12 10:42:42', NULL),
(4, 'Default Payout Route', 'default_payout_route', 'int_1673505988', NULL, NULL, NULL, NULL, NULL, '2021-07-12 10:42:42', '2024-04-07 22:00:15'),
(5, 'Secondary Payout Route', 'secondary_payout_route', 'int_1632375690', NULL, NULL, NULL, NULL, NULL, '2021-07-12 10:42:42', '2022-03-26 16:10:15'),
(7, 'Default API Payout Route', 'default_api_payout_route', 'int_16735059995', NULL, NULL, NULL, NULL, NULL, '2021-07-12 10:42:42', '2026-04-27 12:01:55'),
(8, 'Secondary API Payout Route', 'secondary_api_payout_route', 'int_1632375690', NULL, NULL, NULL, NULL, NULL, '2021-07-12 10:42:42', '2022-03-26 16:10:01'),
(11, 'Day Book Date', 'day_book_date', '', NULL, NULL, NULL, NULL, NULL, '2021-11-19 17:13:55', NULL),
(14, 'AEPS Avaible Route', 'aeps_active_routes', '1', 'sbm,airtel,paytm,icici', '{\"52\":\"sbm,airtel,paytm,icici\",\"95\":\"airtel,paytm\"}', NULL, NULL, NULL, '2022-01-07 06:19:30', '2022-06-28 12:29:27'),
(15, 'Payout Service Enable/Disable', 'payout', '1', '52,91,95,49,206,306', NULL, NULL, NULL, NULL, '2022-01-07 06:19:30', '2023-10-25 10:06:27'),
(16, 'Custom Fee Active/Inactive', 'is_custom_fee_active', '1', NULL, NULL, NULL, NULL, NULL, '2022-01-17 05:42:41', '2022-01-19 19:34:39'),
(17, 'Smart Collect Service Enable/Disable', 'smart_collect', '0', NULL, '{\"van\":10,\"upi\":10}', NULL, NULL, NULL, '2022-01-17 05:42:41', '2022-04-25 10:14:49'),
(18, 'Bulk Payout Service Enable/Disable', 'bulk_payout', '0', '52,95,49,206,96,306,95', '60', '60', NULL, 'a2=>enabled users, a3=>Default, a4=>for user id on a2', '2022-01-17 05:42:41', '2023-07-03 06:36:35'),
(19, 'UPI Stack Service Enable/Disable', 'upi_collect', '0', NULL, '{\"fpay\":10,\"ibl\":10}', '10:00:00', NULL, NULL, '2022-01-17 05:42:41', '2022-12-17 14:33:40'),
(20, 'AEPS Service Enable/Disable', 'aeps', '1', '', NULL, NULL, NULL, NULL, '2022-01-17 05:42:41', '2023-01-19 03:30:09'),
(21, 'Update Processing Orders Config', 'processing_order_count', '0', '50', '30', '0', 'a1=>offset,a2=>limit,a3=>time,a4=>true>hours,false>minutes', NULL, '2022-01-17 05:42:41', '2024-04-29 12:21:55'),
(22, 'Update Queued Orders Config', 'queued_order_count', '0', '10', '1', '1', 'a1=>offset,a2=>limit,a3=>time,a4=>true>hours,false>minutes', NULL, '2022-01-17 05:42:41', '2023-04-06 09:19:30'),
(23, 'Transactional Emails', 'admin_email', '', NULL, NULL, NULL, NULL, NULL, '2022-01-28 11:39:22', '2023-10-19 06:41:05'),
(24, 'Export Excel Send Email', 'export_excel_send_email', '1', 'orders', 'Smart Payout Report', '2022-01-28/2022-01-31', '', NULL, '2022-01-28 11:39:22', '2023-10-19 06:41:15'),
(25, 'Login Otp SMS', 'login_otp_sms', '0', '', '', '', '', NULL, '2022-01-28 11:39:22', '2024-02-08 07:36:52'),
(26, 'Login Otp Email', 'login_otp_email', '1', '', '', '', '', NULL, '2022-01-28 11:39:22', '2022-01-31 08:32:57'),
(27, 'AEPS Credit Transaction ', 'aeps_credit_transaction', '1', '500', '1', NULL, NULL, NULL, '2022-03-08 05:34:48', '2022-03-09 09:42:25'),
(28, 'CF Partner VAN Enable/Disable', 'cf_partner_van', '1', '91', NULL, NULL, NULL, NULL, '2022-03-11 06:19:52', '2022-03-26 16:48:15'),
(29, 'EB Partner VAN Enable/Disable', 'eb_partner_van', '1', NULL, NULL, NULL, NULL, NULL, '2022-03-11 06:19:52', '2022-03-14 08:02:40'),
(30, 'RazerPay Partner VAN Enable/Disable', 'raz_partner_van', '1', NULL, NULL, NULL, NULL, NULL, '2022-03-11 06:19:52', '2022-03-14 08:02:56'),
(31, 'Login Otp Whatsup', 'login_otp_whatsup', '0', NULL, NULL, NULL, NULL, NULL, '2022-03-11 06:19:52', '2022-08-02 04:57:18'),
(33, 'AEPS KYC Attachment', 'aeps_kyc_attachment', '1', 'admin.m@mahagram.in,shivam.v@mahagram.in', 'techsupport@mahagram.in', NULL, NULL, NULL, '2022-03-11 06:19:52', '2022-05-03 11:57:48'),
(34, 'db connection test', 'db_connection_test', '1', '', '', NULL, NULL, NULL, '2022-03-11 06:19:52', '2022-03-25 11:17:02'),
(36, 'Web Message for User Inactive or Suspended', 'user_login_message', 'Your account is in Initial stage. Please contact  to your Account Coordinator	', 'Your account is inactive. Please contact  to your Account Coordinator', 'Your account is suspended. Please contact  to your Account Coordinator', 'Your account is permanently blocked. Please contact  to your Account Coordinator', ' Your account dose not exists. Please contact  to your Account Coordinator', NULL, '2021-07-12 05:12:42', '2022-04-16 13:06:53'),
(37, 'Api Message for User Inactive or Suspended', 'user_suspended_message', 'Your account is in Initial stage. Please contact  to your Account Coordinator	', 'Your account is inactive. Please contact  to your Account Coordinator', 'Your account is suspended. Please contact  to your Account Coordinator', 'Your account is permanently blocked. Please contact  to your Account Coordinator', ' Your account dose not exists. Please contact  to your Account Coordinator', NULL, '2021-07-12 05:12:42', '2022-04-16 13:06:58'),
(38, 'User Status Update Send Email', 'user_account_update_send_balance', '1', 'rohan.j@mahagram.in,techsupport@mahagram.in,gaurav.tiwari@mahagram.in', '', '', '', NULL, '2021-07-12 05:12:42', '2023-01-13 09:45:11'),
(39, 'Virtual Account', 'va', '1', NULL, NULL, NULL, NULL, NULL, '2022-05-16 12:34:43', '2022-05-16 12:34:43'),
(40, 'Validation Suite', 'validate', '1', NULL, NULL, NULL, NULL, NULL, '2022-05-18 11:38:23', '2022-05-18 11:38:23'),
(41, 'Extra payout transaction delete', 'extra_payout_transaction_delete', '0', '1000', '1', NULL, NULL, NULL, '2022-05-18 12:40:07', '2022-05-21 12:49:20'),
(42, 'Show Unsettled Balance', 'show_unsettled_balance', '180', NULL, NULL, NULL, NULL, NULL, '2022-05-25 07:37:57', '2022-07-01 05:03:20'),
(43, 'Api Log Enable Disable use method name', 'api_log_enable_disable', '1', '{\"authorized\":0,\"Authorized\":0}', NULL, NULL, NULL, NULL, '2022-05-27 11:42:52', '2022-07-21 09:51:58'),
(44, 'Api Log Enable Header Enable/Disable use method name', 'api_log_header_enable_disable', '1', '{\"instantpayTransfer\":0,\"aepsMerchant\":0,\"sendOtp\":0,\"ekycFileUpload\":0,\"validateOTP\":0}', NULL, NULL, NULL, NULL, '2022-06-04 12:55:47', '2022-06-04 13:02:50'),
(45, 'Auto Settlement Order Create', 'auto_settlement_order_create', '1', '110', '', '', '', 'a1:is_active,a2:interval in minutes', '2022-01-17 00:12:41', '2023-01-19 03:30:33'),
(46, 'AEPS Commission Update', 'aeps_commission_update', '0', '10', '100', '1', '301', '1:is_active,2:offset,3:limit,4:time in hours,5:user_id', '2022-01-17 00:12:41', '2023-04-05 07:07:51'),
(47, 'AEPS Commission In Main Wallet ', 'aeps_commission_settle', '0', '0', '200', '2', '', '1:is_active,2:offset,3:limit,4:time in hours,5:user_id', '2022-01-17 00:12:41', '2022-07-20 11:06:59'),
(48, 'VAN/UPI Txn Settlement Email', 'txn_settlement_email', '1', '0', NULL, NULL, NULL, NULL, '2022-08-04 08:35:40', NULL),
(49, 'Internal Transfer Enable/Disable', 'internal_tranfer_enable', '1', '', '', '', '', NULL, '2022-01-07 00:49:30', '2022-09-09 11:54:42'),
(50, 'AEPS Transaction Update', 'aeps_transaction_update', '1', NULL, NULL, NULL, 'sbm,icici,airtel', NULL, '2022-09-13 07:17:03', '2022-09-17 07:07:23'),
(51, 'Api Services Enable Or Disable', 'is_api_services_enable', '1', 'aeps,payout', 'Service Unavailable', NULL, '', NULL, '2022-10-06 11:09:04', '2022-10-06 11:09:04'),
(52, 'Customer Video KYC', 'onboard_video_kyc', '1', '', '', NULL, '', NULL, '2022-10-06 11:09:04', '2022-10-06 11:09:04'),
(53, 'Verification API Root', 'verification_api_root', '1', '1', '2', '', '', 'attribute1 = PAN [1: idfy, 2: KD], attribute2 = BANK [1: idfy, 2: OpenBank], attribute3 = AADHAAR [1: KD, 2: ZOOP]', '2022-12-17 14:36:31', '2023-08-10 13:00:05'),
(54, 'Mongo Api log delete', 'mapi_log_delete', '1', '306', '1000', '', '', NULL, '2022-01-17 00:12:41', '2022-12-20 06:10:22'),
(55, 'Payout Partner Account Balance', 'partner_account_balance', '1', 'ipay', '4452.81', '1', '', 'a1:is_active,a2:partner,a3:balance,a4:payout', '2022-01-17 00:12:41', '2023-10-16 12:04:02'),
(56, 'OpenBank Partner VAN Enable/Disable', 'openbank_partner_van', '1', NULL, NULL, NULL, NULL, NULL, '2023-01-27 05:48:12', '2023-01-27 05:48:12'),
(57, 'DMT Processing Status Check', 'dmt_transaction_update', '1', '0', '10', '5', '1', NULL, '2023-03-18 09:37:19', NULL),
(58, 'MATM Commission In Main Wallet ', 'matm_commission_update', '0', '0', '200', '2', '52', '1:is_active,2:offset,3:limit,4:time in hours,5:user_id', '2022-01-17 00:12:41', '2023-04-06 07:29:53'),
(59, 'MATM Credit Transaction ', 'matm_credit_transaction', '1', '500', '1', NULL, NULL, NULL, '2022-03-08 05:34:48', '2022-03-09 09:42:25'),
(60, 'Default Payout Route', 'default_api_payout_route', 'int_16735059995', NULL, NULL, NULL, NULL, NULL, '2025-08-19 09:05:36', '2026-04-27 12:01:55'),
(61, 'Default Payout Route', 'default_api_payout_route', 'int_16735059995', NULL, NULL, NULL, NULL, NULL, '2025-11-03 07:24:15', '2026-04-27 12:01:55'),
(62, 'Payin Switch', 'default_payin_route', 'risexpay', NULL, NULL, NULL, NULL, NULL, '2025-11-14 10:23:49', '2026-05-22 11:28:21');

-- --------------------------------------------------------

--
-- Table structure for table `global_products`
--

CREATE TABLE `global_products` (
  `id` bigint(20) NOT NULL,
  `product_id` varchar(55) NOT NULL,
  `service_id` varchar(55) NOT NULL,
  `name` varchar(55) NOT NULL,
  `slug` varchar(55) NOT NULL,
  `min_order_value` double NOT NULL,
  `max_order_value` double NOT NULL,
  `type` varchar(55) NOT NULL,
  `req_params` text DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `is_fee_enabled` enum('0','1') NOT NULL DEFAULT '1',
  `is_tax_enabled` enum('0','1') NOT NULL DEFAULT '1',
  `tax_value` double DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `global_products`
--

INSERT INTO `global_products` (`id`, `product_id`, `service_id`, `name`, `slug`, `min_order_value`, `max_order_value`, `type`, `req_params`, `is_active`, `is_fee_enabled`, `is_tax_enabled`, `tax_value`, `created_at`, `updated_at`) VALUES
(1, 'pr_1626077095', 'srv_1626077095', 'IMPS', 'imps', 1, 200000, 'payout', NULL, '1', '1', '1', 18, '2021-06-10 12:04:17', '2026-04-16 06:00:59'),
(2, 'pr_1626079378', 'srv_1626077095', 'NEFT', 'neft', 1, 1000000, 'payout', NULL, '1', '1', '1', 18, '2021-06-10 12:04:17', '2025-12-09 10:53:30'),
(3, 'pr_1626079391', 'srv_1626077095', 'RTGS', 'rtgs', 200000, 3000000, 'payout', NULL, '1', '1', '1', 18, '2021-06-10 12:04:17', '2025-12-09 10:53:30'),
(4, 'pr_1626079407', 'srv_1626077095', 'UPI', 'upi', 100, 299, 'payout', NULL, '1', '1', '1', 18, '2021-06-10 12:04:17', '2025-12-09 10:53:30'),
(5, 'pr_1630484664', 'srv_1626344088', 'UPI Collect', 'upi_collect', 1, 25000, 'upi_collect', NULL, '1', '1', '1', 18, '2021-06-10 12:04:17', '2023-01-25 09:48:45'),
(6, 'pr_1635429299', 'srv_1635429299', 'Load via VAN', 'van_collect', 100, 1000000, 'van_collect', NULL, '1', '1', '1', 18, '2021-11-09 04:09:59', '2023-01-25 09:48:45'),
(7, 'pr_1639475949', 'srv_1639475949', 'VAN Collect', 'van_collect', 0, 0, 'smart_collect', NULL, '1', '1', '1', 18, '2021-12-14 12:36:33', '2023-01-25 09:48:45'),
(8, 'pr_1639475950', 'srv_1639475949', 'VPA Collect', 'vpa_collect', 0, 0, 'smart_collect', NULL, '1', '1', '1', 18, '2021-12-14 12:36:33', '2023-01-25 09:48:45'),
(9, 'pr_1639475951', 'srv_1639475949', 'VPA Creation', 'vpa_create', 0, 0, 'smart_collect', NULL, '1', '1', '1', 18, '2021-12-14 12:36:33', '2023-01-25 09:48:45'),
(10, 'pr_1639475952', 'srv_1639475949', 'VAN Creation', 'van_create', 0, 0, 'smart_collect', NULL, '1', '1', '1', 18, '2021-12-14 06:23:21', '2023-01-25 09:48:45'),
(11, 'pr_1640687279', 'srv_1640687279', 'Load Money', 'load_money', 0, 0, 'load_money', NULL, '1', '1', '1', 18, '2021-12-14 06:23:21', '2023-01-25 09:48:45'),
(15, 'pr_1630484665', 'srv_1626344088', 'UPI Create', 'upi_create', 0, 0, 'upi_collect', NULL, '1', '1', '1', 18, '2022-01-12 12:20:10', '2023-01-25 09:48:45'),
(16, 'pr_1630484666', 'srv_1626344088', 'UPI Verify', 'upi_verify', 0, 0, 'upi_collect', NULL, '1', '1', '1', 18, '2022-01-12 12:20:10', '2023-01-25 09:48:45'),
(17, 'pr_1652443818', 'srv_1652443818', 'Account Create', 'va_create', 1, 25000, 'va', NULL, '1', '1', '1', 18, '2022-05-16 12:34:43', '2023-01-25 09:48:45'),
(18, 'pr_1652443819', 'srv_1652443818', 'Account Credit', 'va_inward', 1, 25000, 'va', NULL, '1', '1', '1', 18, '2022-05-16 12:34:43', '2023-01-25 09:48:45'),
(19, 'pr_1652443820', 'srv_1652443818', 'Account Verify', 'va_verify', 1, 25000, 'va', NULL, '1', '1', '1', 18, '2022-05-16 12:34:43', '2023-01-25 09:48:45'),
(20, 'pr_1652770850', 'srv_1652770831', 'VPA Verification', 'vpa', 0, 0, 'verification', NULL, '1', '1', '1', 18, '2022-05-18 05:42:22', '2023-01-25 09:48:45'),
(21, 'pr_1652770851', 'srv_1652770831', 'Bank Verification', 'bank', 0, 0, 'verification', NULL, '1', '1', '1', 18, '2022-05-18 11:38:23', '2023-01-25 09:48:45'),
(22, 'pr_1652770852', 'srv_1652770831', 'IFSC Verification', 'ifsc', 0, 0, 'verification', NULL, '1', '1', '1', 18, '2022-05-18 11:38:23', '2023-01-25 09:48:45'),
(24, 'pr_1652770853', 'srv_1652770831', 'PAN Verification', 'pan', 0, 0, 'verification', NULL, '1', '1', '1', 18, '2022-05-18 05:42:22', '2023-01-25 09:48:45'),
(25, 'pr_1652770854', 'srv_1652770831', 'AADHAAR Verification', 'aadhaar', 0, 0, 'verification', NULL, '1', '1', '1', 18, '2022-05-18 05:42:22', '2023-01-25 09:48:45'),
(26, 'pr_1663916700', 'srv_1652770831', 'PAN OCR', 'ocr_pan', 0, 0, 'verification', NULL, '1', '1', '1', 18, '2022-09-05 07:28:03', '2023-01-31 13:07:42'),
(27, 'pr_1663916701', 'srv_1652770831', 'Aadhaar OCR', 'ocr_aadhaar', 0, 0, 'verification', NULL, '1', '1', '1', 18, '2022-09-05 07:28:03', '2023-01-31 13:07:42'),
(28, 'pr_1663916702', 'srv_1652770831', 'Cheque OCR', 'ocr_cheque', 0, 0, 'verification', NULL, '1', '1', '1', 18, '2022-12-17 14:31:06', '2023-01-31 13:07:42'),
(30, 'pr_1656398681', 'srv_1656398681', 'Auto Settlement', 'auto_settlement', 5000, 200000, 'auto_settlement', NULL, '1', '1', '1', 18, '2021-06-10 06:34:17', '2023-01-25 09:48:45'),
(31, 'pr_1641535652', 'srv_1626077390', 'Balance Enquiry', 'aeps_be', 0, 0, 'aeps', NULL, '1', '1', '0', 0, '2022-01-14 06:03:21', '2023-01-25 12:55:03'),
(32, 'pr_1641535653', 'srv_1626077390', 'Mini Statment', 'aeps_ms', 0, 0, 'aeps', NULL, '1', '1', '0', 0, '2022-01-14 06:03:21', '2023-01-25 12:55:03'),
(33, 'pr_1641535654', 'srv_1626077390', 'Cash Withddrawal', 'aeps_cw', 100, 10000, 'aeps', NULL, '1', '1', '0', 10, '2022-01-14 06:03:21', '2023-01-25 12:55:03'),
(34, 'pr_1641535655', 'srv_1626077390', 'Aadhaar Pay', 'aeps_ap', 50, 10000, 'aeps', NULL, '1', '1', '0', 18, '2022-01-14 06:03:21', '2023-01-25 12:55:03'),
(40, 'pr_1674628252', 'srv_1674209568', 'DMT', 'dmt_imps', 1, 5000, 'dmt', NULL, '1', '1', '1', 18, '2021-06-10 12:04:17', '2023-01-25 09:48:45'),
(43, 'pr_1674628253', 'srv_1674209568', 'DMT Cashback', 'dmt_cashback', 1, 5000, 'dmt', NULL, '1', '1', '1', 18, '2021-06-10 12:04:17', '2023-01-25 09:48:45'),
(44, 'pr_1680249103', 'srv_1680249103', 'Cash Withddrawal', 'matm', 100, 10000, 'matm', NULL, '1', '1', '1', 10, '2023-04-04 12:52:59', '2023-04-06 06:48:56'),
(45, 'pr_1681458051', 'srv_1681458055', 'Pan Digital', 'pan_digital', 1, 1, 'pan', NULL, '1', '1', '1', 1, '2023-05-02 06:15:19', '2023-05-08 11:23:09'),
(46, 'pr_1681458052', 'srv_1681458055', 'Pan Physical', 'pan_physical', 1, 1, 'pan', NULL, '1', '1', '1', 1, '2023-05-08 07:07:29', '2023-05-08 11:23:09'),
(47, 'pr_17619963960', 'srv_162607709190', 'UPI', 'imps', 1, 10000000000, 'payins', NULL, '1', '1', '1', 18, '2025-11-01 11:26:36', '2025-11-01 11:26:36'),
(48, 'pr_17652775910', 'srv_1626077095', 'UPI', 'qr', 300, 49999, 'payout', NULL, '1', '1', '1', 18, '2025-12-09 10:53:11', '2025-12-09 10:53:30'),
(49, 'pr_17762489960', 'srv_17762486419', 'imps', 'imps', 1, 2, 'test', NULL, '1', '1', '1', 18, '2026-04-15 10:29:56', '2026-04-15 10:51:57'),
(50, 'pr_17762503170', 'srv_17762486419', 'rtgs', 'rtgs', 100, 1000, 'test', NULL, '1', '1', '1', 18, '2026-04-15 10:51:57', '2026-04-16 04:56:24');

-- --------------------------------------------------------

--
-- Table structure for table `global_product_fees`
--

CREATE TABLE `global_product_fees` (
  `id` bigint(20) NOT NULL,
  `product_id` varchar(55) NOT NULL,
  `start_value` double(10,2) DEFAULT NULL,
  `end_value` double(10,2) DEFAULT NULL,
  `type` enum('fixed','percent') NOT NULL DEFAULT 'fixed',
  `fee` double(10,2) DEFAULT NULL,
  `min_fee` double(10,2) DEFAULT NULL,
  `max_fee` double(10,2) DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `global_product_fees`
--

INSERT INTO `global_product_fees` (`id`, `product_id`, `start_value`, `end_value`, `type`, `fee`, `min_fee`, `max_fee`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'pr_1626077095', 1.00, 1000.00, 'fixed', 10.00, NULL, NULL, '1', '2021-07-12 10:26:20', '2024-04-19 17:46:31'),
(2, 'pr_1626077095', 1000.01, 200000.00, 'percent', 1.00, NULL, NULL, '1', '2021-07-12 10:26:20', '2024-04-19 17:46:31'),
(3, 'pr_1626077095', 25000.01, 200000.00, 'fixed', 15.00, NULL, NULL, '1', '2021-07-12 10:26:20', '2024-04-19 17:46:31'),
(4, 'pr_1626079378', 1.00, 1000.00, 'fixed', 10.00, NULL, NULL, '1', '2021-07-12 10:26:20', '2024-04-19 17:48:09'),
(5, 'pr_1626079391', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2021-07-12 10:26:20', '2021-11-02 12:04:03'),
(8, 'pr_1635429299', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2021-11-09 04:20:04', '2021-11-09 04:20:04'),
(12, 'pr_1626079407', 1.00, 1000.00, 'fixed', 3.50, NULL, NULL, '1', '2021-07-12 04:56:20', '2021-12-21 11:32:45'),
(13, 'pr_1626079407', 1000.01, 25000.00, 'fixed', 6.00, NULL, NULL, '1', '2021-07-12 04:56:20', '2021-12-21 11:32:51'),
(14, 'pr_1626079407', 25000.01, 200000.00, 'fixed', 10.00, NULL, NULL, '1', '2021-07-12 04:56:20', '2021-12-21 11:31:09'),
(15, 'pr_1639475949', NULL, NULL, 'fixed', 10.00, NULL, NULL, '1', '2021-12-14 12:36:33', '2022-02-14 12:21:37'),
(16, 'pr_1639475950', NULL, NULL, 'percent', 0.20, 1.00, NULL, '1', '2021-12-14 12:36:33', '2022-02-08 11:55:23'),
(17, 'pr_1639475951', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2021-12-14 04:44:44', '2021-12-18 02:59:36'),
(18, 'pr_1639475952', NULL, NULL, 'fixed', 10.00, NULL, NULL, '1', '2021-12-14 04:44:44', '2021-12-18 02:59:58'),
(19, 'pr_1640687279', NULL, NULL, 'fixed', 0.00, NULL, NULL, '1', '2021-12-14 04:44:44', '2021-12-28 13:36:58'),
(20, 'pr_1630484665', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2022-01-12 12:20:10', '2022-01-12 12:20:10'),
(21, 'pr_1630484664', NULL, NULL, 'percent', 0.20, 1.00, NULL, '1', '2022-01-12 12:20:10', '2022-02-08 11:55:27'),
(22, 'pr_1630484666', NULL, NULL, 'fixed', 1.00, NULL, NULL, '1', '2022-01-12 12:20:10', '2022-01-12 12:33:49'),
(23, 'pr_1652443818', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2022-05-16 12:34:43', '2022-05-16 12:34:43'),
(24, 'pr_1652443819', NULL, NULL, 'percent', 0.20, 1.00, NULL, '1', '2022-05-16 12:34:43', '2022-05-16 12:34:43'),
(25, 'pr_1652443820', NULL, NULL, 'fixed', 1.00, NULL, NULL, '1', '2022-05-16 12:34:43', '2022-05-16 12:34:43'),
(26, 'pr_1652770850', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2022-05-18 11:38:23', '2022-12-17 14:58:14'),
(27, 'pr_1652770851', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2022-05-18 11:38:23', '2022-11-02 11:08:36'),
(28, 'pr_1652770852', NULL, NULL, 'fixed', 1.00, NULL, NULL, '1', '2022-05-18 11:38:23', '2022-12-17 14:58:14'),
(29, 'pr_1652770853', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2022-11-02 10:58:21', '2022-12-17 14:57:02'),
(30, 'pr_1652770854', NULL, NULL, 'fixed', 10.00, NULL, NULL, '1', '2022-11-02 10:58:21', '2022-12-17 14:57:19'),
(31, 'pr_1656398681', NULL, NULL, 'percent', 2.70, NULL, NULL, '1', '2021-07-12 04:56:20', '2025-10-15 11:09:48'),
(54, 'pr_1663916700', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2022-09-26 12:36:04', '2022-12-17 15:02:57'),
(56, 'pr_1663916701', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2022-12-17 14:31:06', '2022-12-17 15:02:43'),
(57, 'pr_1663916702', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2022-09-26 12:36:04', '2022-12-17 15:02:57'),
(58, 'pr_1641535655', 50.00, 10000.00, 'percent', 0.33, NULL, NULL, '1', '2022-09-26 12:36:04', '2023-04-03 12:32:49'),
(59, 'pr_1674628252', NULL, NULL, 'fixed', 5.00, NULL, NULL, '1', '2021-12-14 12:36:33', '2021-12-14 12:36:33'),
(60, 'pr_1674628253', NULL, NULL, 'fixed', 1.00, NULL, NULL, '1', '2021-12-14 12:36:33', '2023-03-16 13:06:15'),
(61, 'pr_1680249103', NULL, NULL, 'fixed', 1.00, NULL, NULL, '1', '2023-04-04 12:51:57', '2023-04-04 12:51:57'),
(62, 'pr_1681458051', NULL, NULL, 'fixed', 62.00, NULL, NULL, '1', '2023-05-02 06:18:20', '2023-05-08 07:09:52'),
(63, 'pr_1681458052', NULL, NULL, 'fixed', 97.00, NULL, NULL, '1', '2023-05-08 07:09:29', '2023-05-08 07:09:29'),
(64, 'pr_1626079378', 1000.01, 2000000.00, 'percent', 1.00, NULL, NULL, '1', '2024-04-19 17:47:57', '2024-04-19 17:48:09');

-- --------------------------------------------------------

--
-- Table structure for table `global_services`
--

CREATE TABLE `global_services` (
  `id` bigint(20) NOT NULL,
  `service_id` varchar(55) NOT NULL,
  `service_name` varchar(190) NOT NULL,
  `service_slug` varchar(190) NOT NULL,
  `is_active` enum('0','1') NOT NULL,
  `is_activation_allowed` enum('0','1') NOT NULL DEFAULT '0',
  `url` varchar(190) DEFAULT NULL,
  `service_type` enum('0','1') NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `global_services`
--

INSERT INTO `global_services` (`id`, `service_id`, `service_name`, `service_slug`, `is_active`, `is_activation_allowed`, `url`, `service_type`, `created_at`, `updated_at`) VALUES
(1, 'srv_1626077095', 'Payouts', 'payout', '1', '1', 'payout.svg', '1', '2021-06-17 04:51:19', '2026-01-22 02:02:14'),
(2, 'srv_1626077390', 'Aadhaar Banking', 'aeps', '0', '0', 'aeps.svg', '1', '2021-06-17 04:51:19', '2026-01-07 12:04:42'),
(3, 'srv_1626344088', 'UPI Stack', 'upi_collect', '0', '0', 'upi.svg', '0', '2021-06-17 04:51:19', '2023-09-06 08:07:07'),
(4, 'srv_1635429299', 'Virtual Account', 'van_collect', '0', '0', 'upi.svg', '1', '2021-10-29 08:42:21', '2024-05-01 12:08:50'),
(5, 'srv_1639475949', 'Smart Collect', 'smart_collect', '0', '0', 'smart-collect-icon.svg', '0', '2021-12-14 12:36:33', '2023-09-06 08:07:07'),
(6, 'srv_1640687279', 'Load Wallet', 'load_money', '0', '0', 'upi.svg', '0', '2021-12-14 10:00:28', '2024-05-01 12:09:18'),
(7, 'srv_1652443818', 'UPI TPV', 'va', '0', '0', 'upi.svg', '0', '2022-05-16 12:34:43', '2022-12-19 07:14:31'),
(8, 'srv_1656398681', 'Auto Settlement', 'auto_settlement', '1', '1', 'payout.svg', '0', '2022-07-06 10:47:23', '2025-10-15 11:09:24'),
(9, 'srv_1652770831', 'Verification Suite', 'verification', '0', '0', 'upi.svg', '1', '2022-05-18 11:38:23', '2024-05-01 12:07:52'),
(11, 'srv_1626077505', 'Recharge', 'recharge', '1', '1', 'aeps.svg', '1', '2022-09-23 07:05:24', '2026-01-10 06:59:28'),
(12, 'srv_1674209568', 'Money Transfer', 'dmt', '0', '0', 'aeps.svg', '1', '2022-09-23 07:05:24', '2026-01-07 10:27:29'),
(13, 'srv_1680249103', 'Micro ATM', 'matm', '0', '0', 'aeps.svg', '1', '2023-04-04 09:47:38', '2024-04-24 15:29:21'),
(14, 'srv_1679139459', 'Insurance', 'insurance', '0', '0', 'aeps.svg', '1', '2022-04-06 07:05:24', '2024-04-24 15:29:24'),
(21, 'srv_1688844888', 'Offers', 'offers', '0', '0', 'aeps.svg', '1', '2023-04-07 05:16:43', '2024-05-01 12:07:36'),
(22, 'srv_1681458055', 'Pan Card', 'pan', '0', '0', 'aeps.svg', '1', '2023-05-02 06:13:04', '2024-05-01 12:08:33'),
(23, 'srv_162607709190', 'Payins', 'payins', '1', '1', 'payout.svg', '1', '2025-11-01 09:45:22', '2026-01-22 02:02:04'),
(24, 'srv_17762486419', 'Test', 'test', '0', '0', NULL, '0', '2026-04-15 10:24:01', '2026-04-15 10:24:01');

-- --------------------------------------------------------

--
-- Table structure for table `instantpay_merchants`
--

CREATE TABLE `instantpay_merchants` (
  `id` int(11) NOT NULL,
  `otpReferenceID` varchar(255) NOT NULL,
  `mobile` varchar(12) DEFAULT NULL,
  `pan` varchar(255) DEFAULT NULL,
  `adhar` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `shopname` varchar(255) DEFAULT NULL,
  `bankAccountNumber` varchar(255) NOT NULL,
  `bankIfsc` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `outletId` varchar(250) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `districtName` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `ipay_uuid` varchar(255) NOT NULL,
  `status` enum('pending','success','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `insurance_agents`
--

CREATE TABLE `insurance_agents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(190) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `pan` varchar(20) NOT NULL,
  `agentId` varchar(190) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `integrations`
--

CREATE TABLE `integrations` (
  `id` int(11) NOT NULL,
  `integration_id` varchar(55) NOT NULL,
  `name` varchar(55) NOT NULL,
  `slug` varchar(190) DEFAULT NULL,
  `attribute_1` varchar(190) DEFAULT NULL,
  `attribute_2` text DEFAULT NULL,
  `attribute_3` varchar(190) DEFAULT NULL,
  `attribute_4` varchar(190) DEFAULT NULL,
  `attribute_5` varchar(190) DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `integrations`
--

INSERT INTO `integrations` (`id`, `integration_id`, `name`, `slug`, `attribute_1`, `attribute_2`, `attribute_3`, `attribute_4`, `attribute_5`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'int_1632375562', 'SafexPay', 'safexpay', NULL, NULL, NULL, NULL, NULL, '1', '2021-05-24 07:33:01', '2021-09-23 06:21:36'),
(2, 'int_1632375646', 'CashFree', 'cashfree', NULL, NULL, NULL, NULL, NULL, '1', '2021-05-24 07:33:01', '2022-02-21 11:36:32'),
(5, 'int_1632375690', 'Easebuzz', 'easebuzz', NULL, NULL, NULL, NULL, NULL, '1', '2022-02-21 11:36:18', '2022-02-21 11:36:32'),
(6, 'int_1632375999', 'RazorPay', 'razorpay', NULL, NULL, NULL, NULL, NULL, '1', '2022-02-21 11:36:18', '2022-02-21 11:36:32'),
(7, 'int_1654155017', 'InstantPay', 'instantpay', NULL, '', NULL, NULL, NULL, '1', '2021-05-23 20:33:01', '2024-03-23 10:59:04'),
(8, 'int_1673505987', 'BankOpen', 'bankopen', NULL, '', NULL, NULL, NULL, '1', '2023-01-27 12:11:12', '2023-01-27 12:11:12'),
(9, 'int_1673505988', 'EKO', 'ekoindia', NULL, '', NULL, NULL, NULL, '1', '2023-01-27 12:11:12', '2024-03-19 05:53:43'),
(10, 'int_1673505989', 'MMONEY', 'm2money', NULL, '', NULL, NULL, NULL, '1', '2023-01-27 12:11:12', '2025-11-10 06:41:09'),
(11, 'int_1673505990', 'BanchX', 'branchX', NULL, '', NULL, NULL, NULL, '1', '2023-01-27 12:11:12', '2024-03-19 05:53:43'),
(12, 'int_1673505991', 'Cyro', 'cyroPayout', NULL, NULL, NULL, NULL, NULL, '1', '2025-08-19 08:18:53', '2025-08-19 09:02:22'),
(13, 'int_16735059991', 'IDFC Payout', 'idfcpayout', NULL, NULL, NULL, NULL, NULL, '1', '2025-11-03 07:19:18', '2025-11-03 07:18:33'),
(14, 'int_16735059992', 'Quick Pay', 'quickpay', NULL, NULL, NULL, NULL, NULL, '1', '2025-11-11 07:21:27', '2025-11-11 07:21:42'),
(15, 'int_16735059994', 'Laraware', 'laraware', NULL, NULL, NULL, NULL, NULL, '1', '2025-12-05 05:52:01', '2025-12-05 05:52:27'),
(16, 'int_16735059995', 'Spiral Pay', 'spiralpay', NULL, NULL, NULL, NULL, NULL, '1', '2026-04-03 06:58:12', '2026-04-04 05:11:44');

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `id` int(11) NOT NULL,
  `invoice_id` varchar(190) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` varchar(190) NOT NULL,
  `fee_amount` double(10,2) NOT NULL,
  `fee_able_amount` double(10,2) NOT NULL,
  `record_date` varchar(190) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `udf1` varchar(190) NOT NULL,
  `udf2` varchar(190) NOT NULL,
  `udf3` varchar(190) NOT NULL,
  `udf4` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ip_whitelists`
--

CREATE TABLE `ip_whitelists` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `service_id` varchar(55) NOT NULL,
  `ip` varchar(190) DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ip_whitelists`
--

INSERT INTO `ip_whitelists` (`id`, `user_id`, `service_id`, `ip`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 2, 'srv_1626077095', '192.0.0.4', '1', '2026-05-06 12:38:26', '2026-05-06 12:38:26'),
(2, 2, 'srv_162607709190', '192.0.0.3', '1', '2026-05-06 12:38:40', '2026-05-06 12:38:40');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(190) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'primary_fund_queue', '{\"uuid\":\"c008ef90-a821-4b3a-865a-1563e575a8a4\",\"displayName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":400,\"maxExceptions\":null,\"failOnTimeout\":true,\"backoff\":null,\"timeout\":14400,\"retryUntil\":1778087961,\"data\":{\"commandName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"command\":\"O:26:\\\"App\\\\Jobs\\\\PrimaryFundCredit\\\":4:{s:7:\\\"jobData\\\";O:8:\\\"stdClass\\\":14:{s:2:\\\"id\\\";i:1;s:10:\\\"request_id\\\";s:22:\\\"37871687125907716EC554\\\";s:7:\\\"user_id\\\";i:2;s:6:\\\"txn_id\\\";N;s:6:\\\"amount\\\";d:100;s:3:\\\"utr\\\";s:11:\\\"UTR21345678\\\";s:6:\\\"status\\\";s:7:\\\"pending\\\";s:8:\\\"admin_id\\\";i:1;s:7:\\\"remarks\\\";N;s:15:\\\"is_trn_credited\\\";s:1:\\\"0\\\";s:15:\\\"trn_credited_at\\\";N;s:12:\\\"process_time\\\";N;s:10:\\\"created_at\\\";s:19:\\\"2026-05-06 12:46:57\\\";s:10:\\\"updated_at\\\";s:19:\\\"2026-05-06 12:46:57\\\";}s:5:\\\"route\\\";s:14:\\\"load_money_fee\\\";s:6:\\\"userId\\\";i:2;s:5:\\\"queue\\\";s:18:\\\"primary_fund_queue\\\";}\"}}', 0, NULL, 1778051961, 1778051961),
(2, 'primary_fund_queue', '{\"uuid\":\"eb3e9705-bb30-4172-998f-fb59cbe75fc2\",\"displayName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":400,\"maxExceptions\":null,\"failOnTimeout\":true,\"backoff\":null,\"timeout\":14400,\"retryUntil\":1778087974,\"data\":{\"commandName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"command\":\"O:26:\\\"App\\\\Jobs\\\\PrimaryFundCredit\\\":4:{s:7:\\\"jobData\\\";O:8:\\\"stdClass\\\":14:{s:2:\\\"id\\\";i:1;s:10:\\\"request_id\\\";s:22:\\\"37871687125907716EC554\\\";s:7:\\\"user_id\\\";i:2;s:6:\\\"txn_id\\\";N;s:6:\\\"amount\\\";d:100;s:3:\\\"utr\\\";s:11:\\\"UTR21345678\\\";s:6:\\\"status\\\";s:7:\\\"pending\\\";s:8:\\\"admin_id\\\";i:1;s:7:\\\"remarks\\\";N;s:15:\\\"is_trn_credited\\\";s:1:\\\"0\\\";s:15:\\\"trn_credited_at\\\";N;s:12:\\\"process_time\\\";N;s:10:\\\"created_at\\\";s:19:\\\"2026-05-06 12:46:57\\\";s:10:\\\"updated_at\\\";s:19:\\\"2026-05-06 12:46:57\\\";}s:5:\\\"route\\\";s:14:\\\"load_money_fee\\\";s:6:\\\"userId\\\";i:2;s:5:\\\"queue\\\";s:18:\\\"primary_fund_queue\\\";}\"}}', 0, NULL, 1778051974, 1778051974),
(3, 'primary_fund_queue', '{\"uuid\":\"7a3aad5b-62af-400b-b69e-f68bca86c5b1\",\"displayName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":400,\"maxExceptions\":null,\"failOnTimeout\":true,\"backoff\":null,\"timeout\":14400,\"retryUntil\":1778088010,\"data\":{\"commandName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"command\":\"O:26:\\\"App\\\\Jobs\\\\PrimaryFundCredit\\\":4:{s:7:\\\"jobData\\\";O:8:\\\"stdClass\\\":14:{s:2:\\\"id\\\";i:1;s:10:\\\"request_id\\\";s:22:\\\"37871687125907716EC554\\\";s:7:\\\"user_id\\\";i:2;s:6:\\\"txn_id\\\";N;s:6:\\\"amount\\\";d:100;s:3:\\\"utr\\\";s:11:\\\"UTR21345678\\\";s:6:\\\"status\\\";s:7:\\\"pending\\\";s:8:\\\"admin_id\\\";i:1;s:7:\\\"remarks\\\";N;s:15:\\\"is_trn_credited\\\";s:1:\\\"0\\\";s:15:\\\"trn_credited_at\\\";N;s:12:\\\"process_time\\\";N;s:10:\\\"created_at\\\";s:19:\\\"2026-05-06 12:46:57\\\";s:10:\\\"updated_at\\\";s:19:\\\"2026-05-06 12:46:57\\\";}s:5:\\\"route\\\";s:14:\\\"load_money_fee\\\";s:6:\\\"userId\\\";i:2;s:5:\\\"queue\\\";s:18:\\\"primary_fund_queue\\\";}\"}}', 0, NULL, 1778052010, 1778052010),
(4, 'primary_fund_queue', '{\"uuid\":\"42051b5d-e11e-4164-8aac-8442306fac90\",\"displayName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":400,\"maxExceptions\":null,\"failOnTimeout\":true,\"backoff\":null,\"timeout\":14400,\"retryUntil\":1778088445,\"data\":{\"commandName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"command\":\"O:26:\\\"App\\\\Jobs\\\\PrimaryFundCredit\\\":4:{s:7:\\\"jobData\\\";O:8:\\\"stdClass\\\":14:{s:2:\\\"id\\\";i:1;s:10:\\\"request_id\\\";s:22:\\\"37871687125907716EC554\\\";s:7:\\\"user_id\\\";i:2;s:6:\\\"txn_id\\\";N;s:6:\\\"amount\\\";d:100;s:3:\\\"utr\\\";s:11:\\\"UTR21345678\\\";s:6:\\\"status\\\";s:7:\\\"pending\\\";s:8:\\\"admin_id\\\";i:1;s:7:\\\"remarks\\\";N;s:15:\\\"is_trn_credited\\\";s:1:\\\"0\\\";s:15:\\\"trn_credited_at\\\";N;s:12:\\\"process_time\\\";N;s:10:\\\"created_at\\\";s:19:\\\"2026-05-06 12:46:57\\\";s:10:\\\"updated_at\\\";s:19:\\\"2026-05-06 12:46:57\\\";}s:5:\\\"route\\\";s:14:\\\"load_money_fee\\\";s:6:\\\"userId\\\";i:2;s:5:\\\"queue\\\";s:18:\\\"primary_fund_queue\\\";}\"}}', 0, NULL, 1778052445, 1778052445),
(5, 'default', '{\"uuid\":\"be4fdbab-62bc-4c2c-ba8a-d425312aae5c\",\"displayName\":\"App\\\\Jobs\\\\SendTransactionEmailJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendTransactionEmailJob\",\"command\":\"O:32:\\\"App\\\\Jobs\\\\SendTransactionEmailJob\\\":5:{s:8:\\\"\\u0000*\\u0000email\\\";s:23:\\\"users.redwell@gmail.com\\\";s:7:\\\"\\u0000*\\u0000data\\\";a:4:{s:5:\\\"email\\\";s:23:\\\"users.redwell@gmail.com\\\";s:4:\\\"name\\\";s:5:\\\"Users\\\";s:15:\\\"message_subject\\\";s:4:\\\"Test\\\";s:7:\\\"message\\\";s:23:\\\"<p>Test <b>Mail<\\/b><\\/p>\\\";}s:15:\\\"\\u0000*\\u0000upiCallbacks\\\";s:0:\\\"\\\";s:10:\\\"\\u0000*\\u0000service\\\";s:11:\\\"sendMessage\\\";s:11:\\\"\\u0000*\\u0000userName\\\";s:0:\\\"\\\";}\"}}', 0, NULL, 1778053514, 1778053514),
(6, 'primary_fund_queue', '{\"uuid\":\"3eb93695-170b-4614-8a9f-268ee92092d9\",\"displayName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":400,\"maxExceptions\":null,\"failOnTimeout\":true,\"backoff\":null,\"timeout\":14400,\"retryUntil\":1778101148,\"data\":{\"commandName\":\"App\\\\Jobs\\\\PrimaryFundCredit\",\"command\":\"O:26:\\\"App\\\\Jobs\\\\PrimaryFundCredit\\\":4:{s:7:\\\"jobData\\\";O:8:\\\"stdClass\\\":14:{s:2:\\\"id\\\";i:2;s:10:\\\"request_id\\\";s:22:\\\"3788469903864525666ACD\\\";s:7:\\\"user_id\\\";i:2;s:6:\\\"txn_id\\\";N;s:6:\\\"amount\\\";d:100;s:3:\\\"utr\\\";s:12:\\\"UTR213456700\\\";s:6:\\\"status\\\";s:7:\\\"pending\\\";s:8:\\\"admin_id\\\";i:1;s:7:\\\"remarks\\\";N;s:15:\\\"is_trn_credited\\\";s:1:\\\"0\\\";s:15:\\\"trn_credited_at\\\";N;s:12:\\\"process_time\\\";N;s:10:\\\"created_at\\\";s:19:\\\"2026-05-06 16:23:49\\\";s:10:\\\"updated_at\\\";s:19:\\\"2026-05-06 16:23:49\\\";}s:5:\\\"route\\\";s:14:\\\"load_money_fee\\\";s:6:\\\"userId\\\";i:2;s:5:\\\"queue\\\";s:18:\\\"primary_fund_queue\\\";}\"}}', 0, NULL, 1778065148, 1778065148);

-- --------------------------------------------------------

--
-- Table structure for table `jobs_process_time_temp`
--

CREATE TABLE `jobs_process_time_temp` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_ref_id` varchar(190) DEFAULT NULL,
  `process_time` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kavach_payins`
--

CREATE TABLE `kavach_payins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `client_txn_id` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `fee` varchar(255) DEFAULT NULL,
  `tax` varchar(255) DEFAULT NULL,
  `net_amount` varchar(255) DEFAULT NULL,
  `cust_name` varchar(255) NOT NULL,
  `cust_email` varchar(255) NOT NULL,
  `cust_mobile` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `order_id` varchar(255) NOT NULL,
  `txn_order_id` varchar(255) DEFAULT NULL,
  `txn_id` varchar(255) NOT NULL,
  `utr` varchar(255) NOT NULL,
  `account_no` varchar(255) DEFAULT NULL,
  `ifsc` varchar(255) DEFAULT NULL,
  `payer_upi_id` varchar(255) DEFAULT NULL,
  `payment_mode` varchar(255) DEFAULT NULL,
  `npcitxn_id` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `root` varchar(255) DEFAULT NULL,
  `is_auto_settlement` varchar(255) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kavach_payins`
--

INSERT INTO `kavach_payins` (`id`, `user_id`, `client_txn_id`, `amount`, `fee`, `tax`, `net_amount`, `cust_name`, `cust_email`, `cust_mobile`, `status`, `order_id`, `txn_order_id`, `txn_id`, `utr`, `account_no`, `ifsc`, `payer_upi_id`, `payment_mode`, `npcitxn_id`, `type`, `root`, `is_auto_settlement`, `created_at`, `updated_at`) VALUES
(1, '2', 'ORD_115_1779430891_2007', 10.00, '0.02', '0.0036', '9.9764', 'Vikas Kumar', 'users.redwell@gmail.com', '9236271188', 'INITIATED', '', 'TFDS5NGH6T9N0I5', '8943567655629123GH73', '', NULL, NULL, NULL, NULL, NULL, 'risexpay', NULL, '0', '2026-05-22 11:51:31', '2026-05-22 11:51:31'),
(2, '2', 'ORD_115_1779435647_2092', 10.00, '0.02', '0.0036', '9.9764', 'Vikas Kumar', 'users.redwell@gmail.com', '9236271188', 'INITIATED', '', 'WGG0EKYJPZVXMHU', '8943567655629123GH74', '', NULL, NULL, NULL, NULL, NULL, 'risexpay', NULL, '0', '2026-05-22 13:10:47', '2026-05-22 13:10:47'),
(3, '2', 'ORD_115_1779442696_9040', 10.00, '0.02', '0.0036', '9.9764', 'Vikas Kumar', 'users.redwell@gmail.com', '9236271188', 'INITIATED', '', 'A89U4AATDBAAWVM', '8943567655629123GH75', '', NULL, NULL, NULL, NULL, NULL, 'risexpay', NULL, '0', '2026-05-22 15:08:16', '2026-05-22 15:08:16'),
(4, '2', 'ORD_115_1779448541_4142', 10.00, '0.02', '0.0036', '9.9764', 'Vikas Kumar', 'users.redwell@gmail.com', '9236271188', 'INITIATED', '', 'YOKNZ3A47QBIRH0', '8943567655629123GH76', '', NULL, NULL, NULL, NULL, NULL, 'risexpay', NULL, '0', '2026-05-22 16:45:42', '2026-05-22 16:45:42'),
(5, '2', 'ORD_115_1779451883_7025', 10.00, '0.02', '0.0036', '9.9764', 'Vikas Kumar', 'users.redwell@gmail.com', '9236271188', 'INITIATED', '', 'N6CEI67JVLNYDLS', '8943567655629123GH76', '', NULL, NULL, NULL, NULL, NULL, 'risexpay', NULL, '0', '2026-05-22 17:41:23', '2026-05-22 17:41:23');

-- --------------------------------------------------------

--
-- Table structure for table `kavach_payin_logs`
--

CREATE TABLE `kavach_payin_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `response` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lean_mark_transactions`
--

CREATE TABLE `lean_mark_transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `txn_type` enum('dr','cr') NOT NULL,
  `amount` double(18,2) NOT NULL,
  `opening_balance` double(18,2) NOT NULL,
  `closing_balance` double(18,2) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '0',
  `narration` text DEFAULT NULL,
  `udf1` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `load_money_request`
--

CREATE TABLE `load_money_request` (
  `id` int(10) UNSIGNED NOT NULL,
  `request_id` varchar(100) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `txn_id` varchar(100) DEFAULT NULL,
  `amount` float(18,2) NOT NULL,
  `utr` varchar(190) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `is_trn_credited` enum('0','1') NOT NULL DEFAULT '0',
  `trn_credited_at` datetime DEFAULT NULL,
  `process_time` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `load_money_request`
--

INSERT INTO `load_money_request` (`id`, `request_id`, `user_id`, `txn_id`, `amount`, `utr`, `status`, `admin_id`, `remarks`, `is_trn_credited`, `trn_credited_at`, `process_time`, `created_at`, `updated_at`) VALUES
(1, '37871687125907716EC554', 2, NULL, 100.00, 'UTR21345678', 'rejected', 1, 'Reject', '0', NULL, NULL, '2026-05-06 12:46:57', '2026-05-06 12:57:46'),
(2, '3788469903864525666ACD', 2, NULL, 100.00, 'UTR213456700', 'pending', NULL, NULL, '0', NULL, NULL, '2026-05-06 16:23:49', '2026-05-06 16:23:49');

-- --------------------------------------------------------

--
-- Table structure for table `load_van_request`
--

CREATE TABLE `load_van_request` (
  `id` int(10) UNSIGNED NOT NULL,
  `request_id` varchar(100) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `txn_id` varchar(100) DEFAULT NULL,
  `amount` float(18,2) NOT NULL,
  `utr` varchar(190) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `is_trn_credited` enum('0','1') NOT NULL DEFAULT '0',
  `trn_credited_at` datetime DEFAULT NULL,
  `process_time` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `market_apis`
--

CREATE TABLE `market_apis` (
  `id` int(11) NOT NULL,
  `api` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `market_apis`
--

INSERT INTO `market_apis` (`id`, `api`, `created_at`, `updated_at`) VALUES
(1, 'AePS', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(2, 'BBPS', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(3, 'Utility bill payment', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(4, 'Recharge', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(5, 'Payin', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(6, 'Payout', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(7, 'QR Code', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(8, 'PAN Verification', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(9, 'Aadhar Verification', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(10, 'Bank Account Verification', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(11, 'DMT', '2025-03-26 10:40:59', '2025-03-26 10:40:59'),
(12, 'Virtual Accounts', '2025-03-26 10:40:59', '2025-03-26 10:40:59');

-- --------------------------------------------------------

--
-- Table structure for table `matm_transactions`
--

CREATE TABLE `matm_transactions` (
  `id` int(11) NOT NULL,
  `user_id` varchar(190) NOT NULL,
  `client_ref_id` varchar(190) NOT NULL,
  `service_id` varchar(190) NOT NULL,
  `order_ref_id` varchar(190) NOT NULL,
  `stanno` varchar(190) NOT NULL,
  `rrnno` varchar(190) NOT NULL,
  `tmlogid` varchar(190) NOT NULL,
  `merchant_code` varchar(190) NOT NULL,
  `serialno` varchar(190) NOT NULL,
  `status` enum('pending','processed','failed','disputed','reveresd') NOT NULL,
  `mid` varchar(190) NOT NULL,
  `tid` varchar(190) NOT NULL,
  `transaction_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `commission` double(18,2) NOT NULL,
  `tds` double(18,2) NOT NULL,
  `mac_address` varchar(190) NOT NULL,
  `commission_credited_at` varchar(190) DEFAULT NULL,
  `commission_ref_id` varchar(190) DEFAULT NULL,
  `is_commission_credited` enum('0','1') NOT NULL,
  `margin` varchar(190) DEFAULT NULL,
  `is_trn_credited` enum('0','1') DEFAULT '0',
  `trn_credited_at` varchar(190) DEFAULT NULL,
  `trn_ref_id` varchar(190) DEFAULT NULL,
  `route_type` varchar(190) NOT NULL,
  `transaction_type` enum('be','cw') NOT NULL,
  `imei` varchar(190) NOT NULL,
  `imsi` varchar(190) NOT NULL,
  `bank_ref_no` varchar(190) DEFAULT NULL,
  `bank_response_code` varchar(190) DEFAULT NULL,
  `failed_message` varchar(190) DEFAULT NULL,
  `auth_id` varchar(190) DEFAULT NULL,
  `invoice_no` varchar(190) DEFAULT NULL,
  `cardno` varchar(190) DEFAULT NULL,
  `microatm_bank_response` varchar(190) DEFAULT NULL,
  `batch_no` varchar(190) DEFAULT NULL,
  `bank_name` varchar(190) DEFAULT NULL,
  `card_type` varchar(190) DEFAULT NULL,
  `latitude` varchar(190) DEFAULT NULL,
  `longitude` varchar(244) DEFAULT NULL,
  `reference` text DEFAULT NULL,
  `udf_1` varchar(244) DEFAULT NULL,
  `udf_2` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `subject` varchar(190) NOT NULL,
  `message` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Test', '<p>Test <b>Mail</b></p>', '2026-05-06 13:15:03', '2026-05-06 13:15:03');

-- --------------------------------------------------------

--
-- Table structure for table `mgpl_transactions_list`
--

CREATE TABLE `mgpl_transactions_list` (
  `id` int(11) NOT NULL,
  `transaction_channel` varchar(190) NOT NULL,
  `journal_ref_Id` varchar(190) NOT NULL,
  `transactionId` varchar(190) NOT NULL,
  `customerId` int(11) NOT NULL,
  `product` varchar(190) DEFAULT NULL,
  `amount` double DEFAULT NULL,
  `gst` double DEFAULT NULL,
  `total_amount` double DEFAULT NULL,
  `analytical_tag` varchar(190) NOT NULL,
  `dr_account` varchar(190) DEFAULT NULL,
  `cr_account` varchar(190) DEFAULT NULL,
  `transaction_type` varchar(190) NOT NULL,
  `journal_type` varchar(190) NOT NULL,
  `debit_account_code` varchar(190) DEFAULT NULL,
  `credit_account_code` varchar(190) DEFAULT NULL,
  `from_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `api_type` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `microlog`
--

CREATE TABLE `microlog` (
  `id` int(11) NOT NULL,
  `product` varchar(250) DEFAULT NULL,
  `request` longtext DEFAULT NULL,
  `response` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2021_03_22_144618_create_permission_tables', 1),
(5, '2021_04_14_044507_create_settings_table', 1),
(6, '2021_08_04_145813_create_webhook_logs_table', 2),
(7, '2021_08_05_103550_create_jobs_table', 2),
(10, '2025_09_23_141322_kavach_payin', 3),
(11, '2025_09_23_151535_kavach_payin_log', 4),
(12, '2025_09_23_161350_add_columns_to_kavach_payin_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `mst_circles`
--

CREATE TABLE `mst_circles` (
  `id` int(11) NOT NULL,
  `name` varchar(27) NOT NULL,
  `state_code` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mst_circles`
--

INSERT INTO `mst_circles` (`id`, `name`, `state_code`) VALUES
(1, 'Andhra Pradesh Telangana', 'AP'),
(2, 'Assam', 'AS'),
(3, 'Bihar Jharkhand', 'BR'),
(4, 'Chennai', 'CH'),
(5, 'Delhi NCR', 'DL'),
(6, 'Gujarat', 'GJ'),
(7, 'Haryana', 'HR'),
(8, 'Himachal Pradesh', 'HP'),
(9, 'Jammu Kashmir', 'JK'),
(10, 'Karnataka', 'KA'),
(11, 'Kerala', 'KL'),
(12, 'Kolkata', 'KO'),
(13, 'Madhya Pradesh Chhattisgarh', 'MP'),
(14, 'Maharashtra Goa', 'MH'),
(15, 'Mumbai', 'MU'),
(16, 'North East', 'NE'),
(17, 'Orissa', 'OR'),
(18, 'Punjab', 'PB'),
(19, 'Rajasthan', 'RJ'),
(20, 'Tamil Nadu', 'TN'),
(21, 'UP East', 'UE'),
(22, 'UP West', 'UW'),
(23, 'West Bengal', 'WB');

-- --------------------------------------------------------

--
-- Table structure for table `mst_operators`
--

CREATE TABLE `mst_operators` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `code` varchar(200) DEFAULT NULL,
  `logo` varchar(100) NOT NULL,
  `type` enum('mobile','dth') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mst_operators`
--

INSERT INTO `mst_operators` (`id`, `name`, `code`, `logo`, `type`) VALUES
(1, 'AIRTEL UP EAST', 'AS', 'airtel.png', 'mobile'),
(2, 'AIRTEL', 'AT', 'airtel.png', 'mobile'),
(3, 'BSNL TOPUP', 'BS', 'BSNL_TOPUP.png', 'mobile'),
(4, 'BSNL VALIDITY', 'BR', 'bsnl_validity.png', 'mobile'),
(5, 'IDEA', 'ID', 'idea.png', 'mobile'),
(6, 'JIO', 'RJ', 'jio.png', 'mobile'),
(8, 'MTNL DELHI TOPUP', NULL, 'MTNL_DELHI_TOPUP.png', 'mobile'),
(9, 'MTNL DELHI VALIDITY', NULL, 'MTNL_DELHI_VALIDITYDELHI_TOPUP.png', 'mobile'),
(10, 'MTNL MUMBAI TOPUP', NULL, 'MTNL_MUMBAI_TOPUPDELHI_VALIDITYDELHI_TOPUP.png', 'mobile'),
(11, 'MTNL MUMBAI VALIDITY', NULL, 'MTNL_MUMBAI_VALIDITYMUMBAI_TOPUPDELHI_VALIDITYDELHI_TOPUP.png', 'mobile'),
(12, 'VODAFONE', 'VF', 'vodafone.png', 'mobile'),
(13, 'AIRTEL DIGITAL', 'AD', 'airtel_digital.png', 'dth'),
(14, 'DISH TV', 'DS', 'DISH_TV.png', 'dth'),
(16, 'SUN DIRECT TV', 'SD', 'SUN_DIRECT_TV.png', 'dth'),
(17, 'TATA SKY', 'TS', 'TATA_SKY.png', 'dth'),
(18, 'VIDEOCON D2H', 'VD', 'VIDEOCON_D2H.png', 'dth');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `service_id` varchar(55) DEFAULT NULL,
  `client_key` text DEFAULT NULL,
  `client_secret` longtext DEFAULT NULL,
  `scope` text DEFAULT NULL,
  `is_active` enum('0','1') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `user_id`, `service_id`, `client_key`, `client_secret`, `scope`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 2, 'srv_1626077095', 'PAYS_0dd86c5d7d099eef37871371913388122', '91228a90fa8c61cbb9d0f01355150f7833ea5c7df72dce1027d8923a8653deba1321bf431be45747899edac45328002016402cfb9d14c7f520280b666616e6f6', '*', '0', '2026-05-06 12:41:42', '2026-05-06 12:42:21'),
(2, 2, 'srv_162607709190', 'PAYS_17131de83b5fce7137871386348766036', '7a9565cb21c58dad696467d4b36b1bcd94470d482063a0365cda0e63992c51781ba0167640dbf054fa7bae409814d66d1ee5c27eae8a9197755ec767f71d20a1', '*', '0', '2026-05-06 12:41:56', '2026-05-06 12:42:08'),
(3, 2, 'srv_162607709190', 'PAYS_98d31149c21204e937871398298145662', '1c46a2960727b4e6723353917ff5f9540891f802452615b861db13c19abd6ea2f630ed330746a5dca349b6ee0f56ec2c75c3fe9c0833aa22fc05c830f36978ad', '*', '0', '2026-05-06 12:42:08', '2026-05-22 11:44:51'),
(4, 2, 'srv_1626077095', 'PAYS_804bb94d1dd7db9037871411280281939', '96c7f6907d60f1e455eb5a423d2953580fcb697f8c2687d1e3f131e04e9705a3d68a1fb31302cbddf555a4eddf7c488e201e1a9cd37af7e2c5c9cd9eb05a79da', '*', '1', '2026-05-06 12:42:21', '2026-05-06 12:42:21'),
(5, 2, 'srv_162607709190', 'PAYS_81a06fbe246da52e39250360931364394', 'dc5a0c649298efb2b5f927e5a2cba92d1bdba05dc5c09f1f96f57097b46c30add354fe3aa775dc6d579cd9edc49615b579c93237588598803e36660eab559896', '*', '1', '2026-05-22 11:44:51', '2026-05-22 11:44:51');

-- --------------------------------------------------------

--
-- Table structure for table `ocrs`
--

CREATE TABLE `ocrs` (
  `id` int(11) NOT NULL,
  `client_ref_id` varchar(190) DEFAULT NULL,
  `order_ref_id` varchar(190) DEFAULT NULL,
  `product_id` varchar(190) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fee` double(18,2) DEFAULT NULL,
  `tax` double(18,2) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `request_id` text DEFAULT NULL,
  `document1` varchar(190) DEFAULT NULL,
  `document2` varchar(190) DEFAULT NULL,
  `type` enum('pan','aadhaar','driving','other') DEFAULT NULL,
  `status` enum('queued','pending','failed','success','reject') NOT NULL DEFAULT 'queued',
  `failed_message` varchar(190) DEFAULT NULL,
  `margin` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ocr_image`
--

CREATE TABLE `ocr_image` (
  `id` int(11) NOT NULL,
  `name` varchar(190) DEFAULT NULL,
  `url` varchar(190) DEFAULT NULL,
  `type` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(10) UNSIGNED NOT NULL,
  `offer_id` varchar(25) NOT NULL,
  `title` varchar(190) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `button_text` varchar(190) DEFAULT NULL,
  `short_description` text NOT NULL,
  `shared_description` longtext DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `offer_logo` varchar(155) DEFAULT NULL,
  `offer_link` varchar(155) DEFAULT NULL,
  `track_url` varchar(190) DEFAULT NULL,
  `shared_image` varchar(190) DEFAULT NULL,
  `desc_image` varchar(190) DEFAULT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `expired_at` date DEFAULT NULL,
  `input_fields` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offer_category`
--

CREATE TABLE `offer_category` (
  `id` int(11) NOT NULL,
  `title` varchar(190) NOT NULL,
  `description` text NOT NULL,
  `status` enum('0','1') DEFAULT '1',
  `logo` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offer_leads`
--

CREATE TABLE `offer_leads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `offer_id` varchar(55) DEFAULT NULL,
  `user_full_name` varchar(155) DEFAULT NULL,
  `user_mobile` varchar(15) DEFAULT NULL,
  `customer_full_name` varchar(155) DEFAULT NULL,
  `customer_mobile` varchar(15) DEFAULT NULL,
  `customer_email` varchar(155) DEFAULT NULL,
  `customer_pincode` int(10) UNSIGNED DEFAULT NULL,
  `click_ip` varchar(155) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_id` varchar(55) DEFAULT NULL,
  `client_ref_id` varchar(190) DEFAULT NULL,
  `contact_id` varchar(55) NOT NULL,
  `product_id` varchar(190) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `integration_id` varchar(55) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT 1,
  `payout_id` varchar(190) DEFAULT NULL,
  `batch_id` varchar(190) DEFAULT NULL,
  `order_ref_id` varchar(190) DEFAULT NULL,
  `currency` varchar(190) DEFAULT NULL,
  `amount` double(18,2) DEFAULT NULL,
  `fee` double(18,2) DEFAULT NULL,
  `tax` double(18,2) DEFAULT NULL,
  `mode` enum('IMPS','NEFT','UPI','RTGS') DEFAULT NULL,
  `purpose` varchar(190) DEFAULT NULL,
  `narration` varchar(190) DEFAULT NULL,
  `remark` varchar(190) DEFAULT NULL,
  `status` enum('hold','queued','processing','processed','cancelled','reversed','failed') NOT NULL DEFAULT 'hold',
  `status_code` varchar(55) DEFAULT NULL,
  `status_response` varchar(190) DEFAULT NULL,
  `bank_reference` varchar(190) DEFAULT NULL,
  `failed_at` timestamp NULL DEFAULT NULL,
  `cancellation_reason` varchar(190) DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cron_status` enum('0','1') NOT NULL,
  `is_api_call` enum('0','1') NOT NULL DEFAULT '0',
  `cron_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `process_time` varchar(190) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `failed_status` varchar(190) DEFAULT NULL,
  `failed_status_code` varchar(190) DEFAULT NULL,
  `failed_message` varchar(190) DEFAULT NULL,
  `user_agent` varchar(190) DEFAULT NULL,
  `area` enum('00','11','22') DEFAULT '00' COMMENT 'web : 00 , android : 11, admin : 22',
  `ip` varchar(190) DEFAULT NULL,
  `trn_loc_refunded` enum('0','1') DEFAULT '0',
  `trn_loc_refunded_at` varchar(190) DEFAULT NULL,
  `trn_reflected` enum('0','1') DEFAULT '0',
  `trn_reflected_at` varchar(190) DEFAULT NULL,
  `trn_reversed` enum('0','1') DEFAULT '0',
  `trn_reversed_at` varchar(190) DEFAULT NULL,
  `reflect_count` int(11) DEFAULT 0,
  `refund_count` int(11) DEFAULT 0,
  `reversed_message` varchar(190) DEFAULT NULL,
  `txt_1` varchar(190) DEFAULT NULL,
  `txt_2` varchar(190) DEFAULT NULL,
  `txt_3` varchar(190) DEFAULT NULL,
  `udf1` varchar(190) DEFAULT NULL,
  `udf2` varchar(190) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otps`
--

CREATE TABLE `otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `otp` varchar(190) NOT NULL,
  `otp_ref_id` varchar(55) NOT NULL,
  `is_validated` enum('0','1') NOT NULL DEFAULT '0',
  `type` enum('login','approve_bulk_payout','forgotPassword') NOT NULL DEFAULT 'login',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pan_agents`
--

CREATE TABLE `pan_agents` (
  `id` int(11) NOT NULL,
  `user_id` varchar(244) DEFAULT NULL,
  `psa_id` varchar(24) DEFAULT NULL,
  `client_ref_id` varchar(24) DEFAULT NULL,
  `first_name` varchar(190) DEFAULT NULL,
  `middle_name` varchar(190) DEFAULT NULL,
  `last_name` varchar(190) DEFAULT NULL,
  `mobile` varchar(22) DEFAULT NULL,
  `email` varchar(56) DEFAULT NULL,
  `pin` varchar(6) DEFAULT NULL,
  `dob` varchar(16) DEFAULT NULL,
  `gender` enum('M','F') DEFAULT NULL,
  `state` int(11) DEFAULT NULL,
  `district` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pan` varchar(15) DEFAULT NULL,
  `aadhaar` varchar(12) DEFAULT NULL,
  `failed_message` varchar(190) DEFAULT NULL,
  `status` enum('0','1','2') DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pan_callbacks`
--

CREATE TABLE `pan_callbacks` (
  `id` bigint(20) NOT NULL,
  `order_ref_id` varchar(190) DEFAULT NULL,
  `status` varchar(190) DEFAULT NULL,
  `type` enum('PAN') DEFAULT NULL,
  `response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pan_txns`
--

CREATE TABLE `pan_txns` (
  `id` int(11) NOT NULL,
  `psa_code` varchar(100) DEFAULT NULL,
  `txn_id` varchar(100) DEFAULT NULL,
  `user_id` varchar(190) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `order_ref_id` varchar(50) DEFAULT NULL,
  `app_no` varchar(50) DEFAULT NULL,
  `ope_txn_id` varchar(50) DEFAULT NULL,
  `coupon_type` varchar(50) DEFAULT NULL,
  `name_on_pan` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `route_type` varchar(15) DEFAULT NULL,
  `txn_type` varchar(15) DEFAULT NULL,
  `txn_status` varchar(15) DEFAULT NULL,
  `status` enum('queued','pending','success','failed','dispute') DEFAULT NULL,
  `phy_pan_is_req` varchar(15) DEFAULT NULL,
  `pan_type` varchar(15) DEFAULT NULL,
  `failed_message` varchar(190) DEFAULT NULL,
  `margin` varchar(34) DEFAULT NULL,
  `pan` varchar(34) DEFAULT NULL,
  `fee` double(18,2) DEFAULT 0.00,
  `tax` double(18,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `payout_callbacks`
--

CREATE TABLE `payout_callbacks` (
  `id` int(10) UNSIGNED NOT NULL,
  `txnid` varchar(191) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `event` varchar(190) DEFAULT NULL,
  `is_reflected` enum('0','1') NOT NULL DEFAULT '0',
  `is_refunded` enum('0','1') NOT NULL DEFAULT '0',
  `is_reversed` enum('0','1') NOT NULL DEFAULT '0',
  `process_time` varchar(190) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payout_requests`
--

CREATE TABLE `payout_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `contact_id` varchar(255) NOT NULL,
  `amount` double NOT NULL,
  `status` enum('pending','approved','rejected','') NOT NULL,
  `narration` varchar(255) NOT NULL,
  `remarks` varchar(255) NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Create Task', 'create-task', NULL, '2022-01-04 06:04:00', NULL),
(2, 'Edit Task', 'edit-task', NULL, '2022-01-04 06:14:00', NULL),
(3, 'View Task', 'view-task', NULL, '2022-01-04 06:14:00', NULL),
(4, 'Laod Money Request', 'load-money-request', 'User Manager', '2025-08-27 07:41:09', '2025-08-27 07:41:09'),
(5, 'Payout Order', 'orders', 'Payout', '2025-08-27 07:41:09', '2025-08-27 07:41:09'),
(6, 'Api Logs', 'apilogs', 'Payout', '2025-08-27 07:42:56', '2025-08-27 07:42:56'),
(7, 'Ledger Transactions', 'transactions', 'Payout', '2025-08-28 07:07:21', '2025-08-28 07:07:21');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` int(11) NOT NULL,
  `name` varchar(190) NOT NULL,
  `token` text NOT NULL,
  `abilities` varchar(190) NOT NULL,
  `expires_at` varchar(190) DEFAULT NULL,
  `tokenable_id` int(11) NOT NULL,
  `tokenable_type` varchar(190) NOT NULL,
  `identifier_token` varchar(500) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_used_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `name`, `token`, `abilities`, `expires_at`, `tokenable_id`, `tokenable_type`, `identifier_token`, `updated_at`, `created_at`, `last_used_at`) VALUES
(333, 'auth_token', '236565d770d24fda88d2d112ad62be3bdb6cb6b85aad40e24dc4f89336aa315b', '[\"*\"]', NULL, 557, 'App\\Models\\User', NULL, '2025-06-10 12:37:32', '2025-06-10 12:37:32', NULL),
(337, 'auth_token', '2eeaa26037405ea7daa638aedc54ac43a6a83f7f50e892e3fa721f92da5ee9ba', '[\"*\"]', NULL, 557, 'App\\Models\\User', NULL, '2025-06-11 02:35:58', '2025-06-11 02:35:58', NULL),
(338, 'auth_token', 'f81aaf194a942ab2c67c44993a5c6f80cafc1a7314885c2a3d28dc3b18db93db', '[\"*\"]', NULL, 557, 'App\\Models\\User', NULL, '2025-06-11 02:55:13', '2025-06-11 02:55:13', NULL),
(347, 'auth_token', '6b78f38c4c06e7cf7db1ec62d1ce2422ed588c189db4974d7f83c1a6e9de5357', '[\"*\"]', NULL, 558, 'App\\Models\\User', NULL, '2025-06-11 07:30:01', '2025-06-11 07:30:01', NULL),
(349, 'auth_token', '3ee5b25fa0f00df17f43926f8905ebb16fb7918a6e8a0568c2ae9f3080ebb066', '[\"*\"]', NULL, 557, 'App\\Models\\User', NULL, '2025-06-11 15:47:37', '2025-06-11 15:47:37', NULL),
(350, 'auth_token', 'fb0d83c07bb5d85638edbd8b452ab2a838c317ff6d8b8dfae22952b36de9a576', '[\"*\"]', NULL, 557, 'App\\Models\\User', NULL, '2025-06-11 17:11:28', '2025-06-11 17:11:28', NULL),
(351, 'auth_token', 'a0d11bd69c350f2f2e91367c5550ab33a7b011c19df3a2ada33aacb4a056a2ec', '[\"*\"]', NULL, 557, 'App\\Models\\User', NULL, '2025-06-12 02:49:39', '2025-06-12 02:49:39', NULL),
(370, 'auth_token', '399d65f17cd03d78b8d36ce9891d98385120758308c196fa26f58eab55c1df17', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-06-13 09:10:19', '2025-06-13 09:10:19', NULL),
(420, 'auth_token', 'e90212f6826e1dceb3ade0be955cadc8605dc4df23ec24d10e07c617dbdbf74e', '[\"*\"]', NULL, 555, 'App\\Models\\User', NULL, '2025-06-18 12:05:41', '2025-06-18 12:05:41', NULL),
(421, 'auth_token', '90d0d5cb8cbaeade515cd97b0cbfdb8260288699aa31da5f299cd5f160bfee0f', '[\"*\"]', NULL, 558, 'App\\Models\\User', NULL, '2025-06-18 12:12:33', '2025-06-18 12:12:33', NULL),
(429, 'auth_token', '53bc58e21bc41b62c45272120c0eba8c38c7f76e15f22291807271ff9f2805b4', '[\"*\"]', NULL, 557, 'App\\Models\\User', NULL, '2025-06-20 10:16:06', '2025-06-20 10:16:06', NULL),
(491, 'auth_token', 'f6747478347dadf0f8ac45b34bd23e8f40b9148b4255a7b45d706ffaf5091383', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-06-27 12:06:40', '2025-06-27 12:06:40', NULL),
(509, 'auth_token', 'e0594162dda609bded70545b86ed16f9d09bbb2bbe5a1cf80d58dae068e2c7d7', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-06-28 11:35:31', '2025-06-28 11:35:31', NULL),
(773, 'auth_token', '3b6e85ee992e8802401e2454f7b782f9f054f685641e1bf355a6282bc486385d', '[\"*\"]', NULL, 561, 'App\\Models\\User', NULL, '2025-07-17 16:09:54', '2025-07-17 16:09:54', NULL),
(785, 'auth_token', '907a8fc5bb575c0887d5b6ed19f7a4ff42205c9f3d34e59262c46019ed48d0d4', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-18 06:00:53', '2025-07-18 06:00:53', NULL),
(787, 'auth_token', '173f0ca7fe05a0cac2065f6ff57383e20e1dae62535ebd5011d6d74c1d7cfd41', '[\"*\"]', NULL, 562, 'App\\Models\\User', NULL, '2025-07-18 06:51:51', '2025-07-18 06:51:51', NULL),
(812, 'auth_token', '4d20118109f2f68058a9834a95368405f1e81031a18a7c76ed34828110ea8157', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-19 03:46:40', '2025-07-19 03:46:40', NULL),
(834, 'auth_token', 'f67d16b8e9d65347b685d7753350ca21d4f6241175b4044f862c107da76466f5', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-20 08:28:16', '2025-07-20 08:28:16', NULL),
(847, 'auth_token', 'dbca1e6bdb33ae1afbf3584c51616b79a513cff564564d9ae312d123c1cbd021', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-20 20:28:03', '2025-07-20 20:28:03', NULL),
(852, 'auth_token', '669ff8f53ca417c7a8c81847c6eaca77ab9174c1f406f76bc938b1fd635121cf', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-21 03:23:18', '2025-07-21 03:23:18', NULL),
(872, 'auth_token', '717ccb6427900971d17944ede043b1f3997131b7c21ee91292f3bac0d4389eaa', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-21 13:19:40', '2025-07-21 13:19:40', NULL),
(879, 'auth_token', 'b2d722730c2d14e3e42b12d9b703e38b0a6b6859da702e2be749ac894017746a', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-22 03:17:49', '2025-07-22 03:17:49', NULL),
(903, 'auth_token', 'ffb16bd1c12979b26f39a8fbf01f82ff23a2b3233b0a84cbac126cfb9026392e', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-23 04:29:12', '2025-07-23 04:29:12', NULL),
(922, 'auth_token', '1ea48acd4257b36539e6dfe0db3147f3c331d4c1ecaff8772408c53e8f7c57f8', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-23 20:29:59', '2025-07-23 20:29:59', NULL),
(933, 'auth_token', '2de1115fe1815567ebe8f206c1833f2edc19c53b4abf843b1454bc4f8ceb83e8', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-24 05:33:50', '2025-07-24 05:33:50', NULL),
(951, 'auth_token', 'acf9977fedbb6159f3869fc4550086aa7a741cffad0dfe37db14b1b014a158c7', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-25 01:49:16', '2025-07-25 01:49:16', NULL),
(965, 'auth_token', '50d415fa31a9d2ece7357ebcca6e86cc4e78e2ff77967b28559e062b031f0b68', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-25 05:36:48', '2025-07-25 05:36:48', NULL),
(985, 'auth_token', 'fc8d29f8cc1ce6239c854a320db9bea5d23d3577d310c818ab8f257b746e8f09', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-26 02:16:24', '2025-07-26 02:16:24', NULL),
(1001, 'auth_token', 'fb2cf8e24f89c03c23524e421c19c482000f6df1bdf9bf9c1c716898a0ed971f', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-26 17:03:52', '2025-07-26 17:03:52', NULL),
(1010, 'auth_token', '388844aa0c1a006ddef90b5d0eccce3605b727836446c49af9aa5f46f9f3a46d', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-27 05:29:56', '2025-07-27 05:29:56', NULL),
(1027, 'auth_token', 'cde01463af253f2fe6978dbeafc1fe19ad898f1975cde9121ac223d5bc6f57b7', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-27 17:37:35', '2025-07-27 17:37:35', NULL),
(1029, 'auth_token', 'd10310001a91d2bc3073e2746395d4dafdbc1c42ac4192a7256d4c833bcc10ef', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-28 00:08:28', '2025-07-28 00:08:28', NULL),
(1040, 'auth_token', '37654cfc75430cb2c5ccd75ca56c13dccd56d0515e4ce8a40305850b08f760d3', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-28 05:43:58', '2025-07-28 05:43:58', NULL),
(1056, 'auth_token', '66b10cb9eddad285f2f5c4da35ffef1b96ee09349913fda82359db3841f20d10', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-28 20:19:12', '2025-07-28 20:19:12', NULL),
(1061, 'auth_token', 'ebc3185138eb5dcecd781e2a6d0d5eb5f9dd14882186d0e0ba477c7e5a00459d', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-29 04:00:22', '2025-07-29 04:00:22', NULL),
(1073, 'auth_token', '34980e79dbde9fe6da51f3732836cb1ebff75c4de469f6da80a898f08c5d3957', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-29 13:41:02', '2025-07-29 13:41:02', NULL),
(1085, 'auth_token', '752f0371bbe897b867bb528ed578c710d0fb09edbbec821500cfc9f3d1ded98f', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-30 05:57:58', '2025-07-30 05:57:58', NULL),
(1086, 'auth_token', 'a990396f1f00140231e04f622f6d0460625f53fc0ffd069df5e70f7a7f400d2f', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-30 08:48:25', '2025-07-30 08:48:25', NULL),
(1087, 'auth_token', 'b6acafc40c4a187afaa1fc90427ef7c17989a9198925239da05c0b226dbd6d32', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-30 13:16:56', '2025-07-30 13:16:56', NULL),
(1094, 'auth_token', '97a497fdede789658d159bd0a76bd2341f8ee7589dac5a23a520349d75a2d369', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-30 22:18:51', '2025-07-30 22:18:51', NULL),
(1105, 'auth_token', 'f18296660ae7d9ed9c51253d77641bb699cdd9dc84b8b7068e6ba98d733aa810', '[\"*\"]', NULL, 564, 'App\\Models\\User', NULL, '2025-07-31 09:23:08', '2025-07-31 09:23:08', NULL),
(1106, 'auth_token', 'ede2851d22818511f8135f5b9be1731be214fad1857a50f058a4a8f5a96f5e1c', '[\"*\"]', NULL, 564, 'App\\Models\\User', NULL, '2025-07-31 09:24:08', '2025-07-31 09:24:08', NULL),
(1113, 'auth_token', '02ee8c86cd4d5fdbea2e41fdddab23cfb421510c30674222137b26e77f60a831', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-07-31 14:58:20', '2025-07-31 14:58:20', NULL),
(1124, 'auth_token', 'e25983f992e1936f83904fc33510239753294b4ca4ae089d008ef6751e2e5aa0', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-01 11:52:40', '2025-08-01 11:52:40', NULL),
(1140, 'auth_token', '649831f5243ec65e161365490344c29599e213ab27b76fe5d0bb395dbee1dcd0', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-02 10:45:54', '2025-08-02 10:45:54', NULL),
(1192, 'auth_token', '785eec86638cce285c09090d7cf4ee6fbb628583d37b10b7b3a0e335fac840b2', '[\"*\"]', NULL, 565, 'App\\Models\\User', NULL, '2025-08-05 13:59:08', '2025-08-05 13:59:08', NULL),
(1201, 'auth_token', 'd9009b5580b4e2be2cbd8d71d1bcaf999278a06c5e3b4c290402693b343e4285', '[\"*\"]', NULL, 566, 'App\\Models\\User', NULL, '2025-08-06 05:01:33', '2025-08-06 05:01:33', NULL),
(1203, 'auth_token', 'ba01f69086d28219d98f8fffac4ae9283129063ca112f9ca8f244aa21e2ee510', '[\"*\"]', NULL, 566, 'App\\Models\\User', NULL, '2025-08-06 05:17:03', '2025-08-06 05:17:03', NULL),
(1258, 'auth_token', 'da4e4cd153727304d6b212369bfe132d70e7fba9182bcbd5fb7e387da0e2814a', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-09 07:38:02', '2025-08-09 07:38:02', NULL),
(1265, 'auth_token', 'f3e163c817198766a4c47378134b6e81c4ab8ff3547555ada1e6c0c6cef77c9b', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-09 17:18:58', '2025-08-09 17:18:58', NULL),
(1275, 'auth_token', '562741dce15ea4b1d7b9bae573935c10e1ff4d9c2dc045c1f454409820ce4814', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-10 06:03:21', '2025-08-10 06:03:21', NULL),
(1278, 'auth_token', 'bcfc597223d88d44373637057915dc6939cdfd322f107c086d713af94fd87701', '[\"*\"]', NULL, 567, 'App\\Models\\User', NULL, '2025-08-10 09:21:40', '2025-08-10 09:21:40', NULL),
(1280, 'auth_token', 'b86acb6892e9339785f5f1e9738587ea45c689569aaabe4694d7a5dabcb0515f', '[\"*\"]', NULL, 567, 'App\\Models\\User', NULL, '2025-08-10 09:29:07', '2025-08-10 09:29:07', NULL),
(1285, 'auth_token', 'bd13d9125cc6d39f8c7aab26edc81269728f2fb6a3f85ab04a2f56198b269d64', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-10 14:02:02', '2025-08-10 14:02:02', NULL),
(1296, 'auth_token', '587f89e88412a524db3bdba31408ad099470caa64a1aba9caca8fceaf50da88a', '[\"*\"]', NULL, 567, 'App\\Models\\User', NULL, '2025-08-11 06:07:58', '2025-08-11 06:07:58', NULL),
(1373, 'auth_token', '38f07afe940326c642c65237d7d5cae850ac63f79dc600fcd40ff2b6472a85f8', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-14 14:05:39', '2025-08-14 14:05:39', NULL),
(1387, 'auth_token', '244fb30b918aa814c556a07ec28dfc05ce8e3138b8d4106c05f64679cdcafcf1', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-15 08:02:06', '2025-08-15 08:02:06', NULL),
(1441, 'auth_token', 'a6b69f15aa9f919e07d5bb9622003900aec63b8e896f0ae8b04d78d372bbcb6c', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-18 12:21:08', '2025-08-18 12:21:08', NULL),
(1448, 'auth_token', 'b4d3f96f9ae8281ac8be33812f5211d66c2279c5536880ae70252c4b14303c59', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-18 18:49:49', '2025-08-18 18:49:49', NULL),
(1512, 'auth_token', 'd460be5481f205a6282ddabf5c6eb342d66c107831c12066d10730fe2794e679', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-22 09:44:22', '2025-08-22 09:44:22', NULL),
(1516, 'auth_token', '52d7dd53d78eb92a8ad3f6789810614bcc2a627f8f6908dc3bd2c261c46eebd3', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-08-22 15:51:57', '2025-08-22 15:51:57', NULL),
(1725, 'auth_token', 'd680f5678be69e9db70d89c18f9707e5a1a334e2afd1031f58a7f4991aa99388', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-02 09:17:43', '2025-09-02 09:17:43', NULL),
(1727, 'auth_token', '448c46218d2b873508c541ca0cacbee697694e6afcba33d5999700a81581f9bf', '[\"*\"]', NULL, 567, 'App\\Models\\User', NULL, '2025-09-02 11:18:11', '2025-09-02 11:18:11', NULL),
(1741, 'auth_token', 'e4d46d64275f8c32f84d71a4160444a5b7da43040609ffbf835a425a7907077e', '[\"*\"]', NULL, 567, 'App\\Models\\User', NULL, '2025-09-03 06:03:15', '2025-09-03 06:03:15', NULL),
(1781, 'auth_token', '5ccdbe0516836247e20670e2ed9671bb3a00a70a5e85a57a00b25ab03194e419', '[\"*\"]', NULL, 567, 'App\\Models\\User', NULL, '2025-09-05 11:04:36', '2025-09-05 11:04:36', NULL),
(1810, 'auth_token', '67b659b1759beff0c2e9eb7e3d9ee07983770903930a700ef1c8339b35881a4d', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-06 11:24:44', '2025-09-06 11:24:44', NULL),
(1848, 'auth_token', 'cee0008880bf11ea5447c8b6fd96d3006b3945a56baa442fb779c037b8c83815', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-08 06:47:41', '2025-09-08 06:47:41', NULL),
(1965, 'auth_token', '7a841881f68bfc30c730c202402d9fc2a8636d8c487134c051b2a8433b4a8f3d', '[\"*\"]', NULL, 559, 'App\\Models\\User', NULL, '2025-09-11 05:40:25', '2025-09-11 05:40:25', NULL),
(1968, 'auth_token', 'a8be979c8aab85a7dbf484791438b05ef18003024dbd5c6c54b597040d356457', '[\"*\"]', NULL, 559, 'App\\Models\\User', NULL, '2025-09-11 08:08:05', '2025-09-11 08:08:05', NULL),
(1971, 'auth_token', '71d59b83e3b332e44d50a14087cc25557b735301ef556cdc7fb7837750fa66e5', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-11 11:03:17', '2025-09-11 11:03:17', NULL),
(1976, 'auth_token', 'c622bc2daaa3459e6b749b7a4a22453cad58099e6e4f913ce45d28d9382324da', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-11 14:53:53', '2025-09-11 14:53:53', NULL),
(1991, 'auth_token', '1f76a90c7ef25b43b6d0f797a3887210976142d5083722dfa8b6bdff178af69c', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-12 07:38:33', '2025-09-12 07:38:33', NULL),
(2001, 'auth_token', '8640964006912976c892f6413e239e68512b43b08b8b822546faf48fb33095c6', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-12 16:38:02', '2025-09-12 16:38:02', NULL),
(2005, 'auth_token', '993a731d5436da2fdab8a68400bd18bc237daa6db91eea8a7874506243a7925f', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-13 05:05:30', '2025-09-13 05:05:30', NULL),
(2008, 'auth_token', '4e3683fcbb5b92ed10320282778508f80ba63c0639f00f4c1cc2b402d8bcdc4a', '[\"*\"]', NULL, 559, 'App\\Models\\User', NULL, '2025-09-13 07:20:00', '2025-09-13 07:20:00', NULL),
(2010, 'auth_token', '4270b1c69ef0299d7ce06bf03b9f60aef7e9a22028c9f57e65c2ab816a3881c9', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-13 09:04:51', '2025-09-13 09:04:51', NULL),
(2015, 'auth_token', '54fd79644be690611b6b5c3aaaa1b877f2f780c1bfe7679ef015f43a5f3214fa', '[\"*\"]', NULL, 559, 'App\\Models\\User', NULL, '2025-09-15 03:45:30', '2025-09-15 03:45:30', NULL),
(2024, 'auth_token', '593bf2ee6770010f17e09f09856050246b3d94d823a92899047a356e0d753211', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-15 08:28:28', '2025-09-15 08:28:28', NULL),
(2042, 'auth_token', 'a84942e44b45f02281597a79de7bb2c0ff69fb143c96ce76ecbbb3e4259df6a3', '[\"*\"]', NULL, 559, 'App\\Models\\User', NULL, '2025-09-17 03:00:20', '2025-09-17 03:00:20', NULL),
(2049, 'auth_token', '4db8cdad4cb0c53da1c4cdbeeea293a31b2a2c07ce3932c07f91be7196cf7a5b', '[\"*\"]', NULL, 559, 'App\\Models\\User', NULL, '2025-09-18 02:23:11', '2025-09-18 02:23:11', NULL),
(2059, 'auth_token', '27285e9abac233aa4a7c7d5b11ef8f4a8136882903efca601ee670ecc9d5ab22', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-18 12:29:01', '2025-09-18 12:29:01', NULL),
(2066, 'auth_token', '08cd2cdbcea7b0f29f46b7e5bb8fc911c966ed8d2ec8457187c8ea13fc5e0831', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-19 06:06:34', '2025-09-19 06:06:34', NULL),
(2076, 'auth_token', '79321d928f05959fc895413941268935862a079c95cd4c881cb27b60f50cf23f', '[\"*\"]', NULL, 559, 'App\\Models\\User', NULL, '2025-09-19 14:39:13', '2025-09-19 14:39:13', NULL),
(2077, 'auth_token', '659d458684353b85cb96e23f869ccb193c6a58f0704856faf1d20d0408553d8c', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-19 17:21:27', '2025-09-19 17:21:27', NULL),
(2090, 'auth_token', '7b02c80675989b921f318c67b8447fd9e123888ff61f230e4a1b651ff5844b04', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-20 07:24:56', '2025-09-20 07:24:56', NULL),
(2095, 'auth_token', '5d1cc89b03f6a6d4f946556aad6f1b609f689b4d624ff12f8f9af186d10d0439', '[\"*\"]', NULL, 559, 'App\\Models\\User', NULL, '2025-09-20 12:32:42', '2025-09-20 12:32:42', NULL),
(2096, 'auth_token', 'cd3cabd419f02fb39e5baaf841de41cbc9c9fa24ef6af4a8d4205274dafc8fc7', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-20 15:42:23', '2025-09-20 15:42:23', NULL),
(2098, 'auth_token', 'a6892818226951f9c022cfd0672c02e0470edcb642b02005c7647b5753e98512', '[\"*\"]', NULL, 559, 'App\\Models\\User', NULL, '2025-09-21 11:00:09', '2025-09-21 11:00:09', NULL),
(2099, 'auth_token', 'a788db0ff0f8371d3cb0043ae33e9966c9f2cf9c00a4348aee6d5c73aab9c0b3', '[\"*\"]', NULL, 571, 'App\\Models\\User', NULL, '2025-09-21 12:25:59', '2025-09-21 12:25:59', NULL),
(2100, 'auth_token', '8d58cc31475ec971adba669351b712562e60efe2635a58ccc7358ca3e1e973a3', '[\"*\"]', NULL, 571, 'App\\Models\\User', NULL, '2025-09-21 15:27:37', '2025-09-21 15:27:37', NULL),
(2107, 'auth_token', '847307f129bdda2b60be1a9c9793d7c2d11f01054729fe7a702c18b8917c4d8f', '[\"*\"]', NULL, 571, 'App\\Models\\User', NULL, '2025-09-22 12:09:29', '2025-09-22 12:09:29', NULL),
(2109, 'auth_token', 'b60aa19b411c195890ff3efd3f9e31f828b2732a46927312e17fa4e8d07016c9', '[\"*\"]', NULL, 560, 'App\\Models\\User', NULL, '2025-09-23 05:00:27', '2025-09-23 05:00:27', NULL),
(2112, 'auth_token', 'a6154ea435d78182aafd47ebb1a1cd0b82f8074aff2176b04a9da32c9c7581af', '[\"*\"]', NULL, 571, 'App\\Models\\User', NULL, '2025-09-23 05:17:10', '2025-09-23 05:17:10', NULL),
(2113, 'auth_token', 'e650e917079edfebf05e51c3e2152a74a2a1bfcef1c9e2d36e1f5968b1cadb88', '[\"*\"]', NULL, 571, 'App\\Models\\User', NULL, '2025-09-23 07:49:04', '2025-09-23 07:49:04', NULL),
(2116, 'auth_token', 'fb4fdc5977abcb8087e313128e9339d1b26f41c9d1c547e44e5d53ee1255961b', '[\"*\"]', NULL, 571, 'App\\Models\\User', NULL, '2025-09-23 13:50:28', '2025-09-23 13:50:28', NULL),
(2117, 'auth_token', 'aa5107f2a1041b808a600ce35aace291dc67d1056e9a64a9e7fc419d855a83cb', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-23 19:47:57', '2025-09-23 19:47:57', NULL),
(2119, 'auth_token', '86bb366a15b96ca5607b4c0e5a96a0d0f2851084cc86c79d2d67ecbf47a5b36d', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-24 05:33:33', '2025-09-24 05:33:33', NULL),
(2126, 'auth_token', '0ceed6549f9614dcbe7313a15a4fd196016d11aed6d8fee16ceb9b370c6137b9', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-24 11:03:00', '2025-09-24 11:03:00', NULL),
(2154, 'auth_token', '58f21a24ef3a3cac34056b9b6db49c190b77c1fce24577d6c1b8b715a2b0c50a', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-09-27 12:33:24', '2025-09-27 12:33:24', NULL),
(2162, 'auth_token', '1845214b8313fecfc06f1b1ed40368dad4dc1a524bc7735519a685d006731979', '[\"*\"]', NULL, 576, 'App\\Models\\User', NULL, '2025-10-01 12:57:00', '2025-10-01 12:57:00', NULL),
(2163, 'auth_token', 'af3a34d729f50177d4c1a64558d7344a233a95e14c136ae5562a9b15548ce0cb', '[\"*\"]', NULL, 576, 'App\\Models\\User', NULL, '2025-10-01 13:02:46', '2025-10-01 13:02:46', NULL),
(2170, 'auth_token', 'd5b8c81a48ccdcc4ca6d039b8d442a8ea3b17778399379e43816d9114eafaa66', '[\"*\"]', NULL, 576, 'App\\Models\\User', NULL, '2025-10-07 05:33:37', '2025-10-07 05:33:37', NULL),
(2233, 'auth_token', '0004f0b8e778025a62ca3d9a7f5e57cae2cea594db9b3e5cbbb9f28796349392', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-10-31 12:39:52', '2025-10-31 12:39:52', NULL),
(2286, 'auth_token', '21c23f883fa6b040acd9a03b411a70e6fafc7bb8471c04c421cb82095bcd2405', '[\"*\"]', NULL, 581, 'App\\Models\\User', NULL, '2025-11-04 10:39:09', '2025-11-04 10:39:09', NULL),
(2305, 'auth_token', '93c1fe54b4a011f72e3459d21b84a39be96ea4ae4bec72aee82d431f62b46043', '[\"*\"]', NULL, 582, 'App\\Models\\User', NULL, '2025-11-05 04:46:44', '2025-11-05 04:46:44', NULL),
(2309, 'auth_token', '1dc14e086e4e0e47cc636d7f41410b06946ef1aff93c0b63fa8e91752b3c0c1b', '[\"*\"]', NULL, 582, 'App\\Models\\User', NULL, '2025-11-05 05:04:35', '2025-11-05 05:04:35', NULL),
(2315, 'auth_token', '056c9c897b2ab0150d2efdbc4ba0897ddb2305d1c0e4d7338f698a99ce979af4', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-05 06:33:31', '2025-11-05 06:33:31', NULL),
(2319, 'auth_token', 'a955309827475ae7fa7629e786ef30bcbfd2019189a5aebe8af361b1add13e83', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-05 06:52:36', '2025-11-05 06:52:36', NULL),
(2331, 'auth_token', 'a0ce833335f59d96d902967308f3ecdee8233738de7986287981579303dbf3f2', '[\"*\"]', NULL, 582, 'App\\Models\\User', NULL, '2025-11-05 10:34:46', '2025-11-05 10:34:46', NULL),
(2332, 'auth_token', '7d607af254a38e5ececbb7dff30415d01ee026b4cedc5cd663c5603beea9239e', '[\"*\"]', NULL, 582, 'App\\Models\\User', NULL, '2025-11-05 10:34:54', '2025-11-05 10:34:54', NULL),
(2338, 'auth_token', 'fe879b474db5504446042abc0e057f0a8c88b131a23e204b04d38d5662bfc899', '[\"*\"]', NULL, 584, 'App\\Models\\User', NULL, '2025-11-05 10:55:57', '2025-11-05 10:55:57', NULL),
(2340, 'auth_token', '52cebe9883d395054017ee0b113e415f3ac032430a7799f0071837c2abf5b757', '[\"*\"]', NULL, 584, 'App\\Models\\User', NULL, '2025-11-05 10:57:33', '2025-11-05 10:57:33', NULL),
(2348, 'auth_token', 'ebf189bbf0592d16a48828750635627cb429b49a736f24e413ddb4f232d31c98', '[\"*\"]', NULL, 582, 'App\\Models\\User', NULL, '2025-11-05 12:34:28', '2025-11-05 12:34:28', NULL),
(2352, 'auth_token', '3ca1da076f1be97f5e3d9567d7a432f23292de2f1b477b1ccf83be668a8e38d6', '[\"*\"]', NULL, 583, 'App\\Models\\User', NULL, '2025-11-05 14:01:06', '2025-11-05 14:01:06', NULL),
(2395, 'auth_token', 'a35e93a3c5940c43891ac2d2065be4be02739dd7c0d8a2aed4a507555c0f90b8', '[\"*\"]', NULL, 585, 'App\\Models\\User', NULL, '2025-11-07 16:35:07', '2025-11-07 16:35:07', NULL),
(2396, 'auth_token', '89c87f2baad979750a5fa1743c891f400a8ac51d2ca90788b2f1202e558ad874', '[\"*\"]', NULL, 585, 'App\\Models\\User', NULL, '2025-11-07 16:42:47', '2025-11-07 16:42:47', NULL),
(2410, 'auth_token', '15ba9d29c5935538612f629469460ac968a606fa1a4c73fe028281f465ea4d67', '[\"*\"]', NULL, 586, 'App\\Models\\User', NULL, '2025-11-08 10:55:28', '2025-11-08 10:55:28', NULL),
(2411, 'auth_token', 'e02d266576a910f9584a565b4c03ce5937357f0f4db4e707fdbdf72ba69bd8e5', '[\"*\"]', NULL, 586, 'App\\Models\\User', NULL, '2025-11-08 10:58:12', '2025-11-08 10:58:12', NULL),
(2413, 'auth_token', '428c06a4d802c7492580942c206b6d71bb7bf54e415b90a6af2f3432f3e4bbe4', '[\"*\"]', NULL, 586, 'App\\Models\\User', NULL, '2025-11-08 12:43:23', '2025-11-08 12:43:23', NULL),
(2416, 'auth_token', '0d7574bd698853aebefa1ce16166d62ebfc2f4fdb4c59061fa3195fd4dbca6d9', '[\"*\"]', NULL, 586, 'App\\Models\\User', NULL, '2025-11-08 16:46:14', '2025-11-08 16:46:14', NULL),
(2423, 'auth_token', 'a9f74f4945941fc143246fb2ec4bd5fae4c7a161fb62daf7bceefcf7b0b1007c', '[\"*\"]', NULL, 586, 'App\\Models\\User', NULL, '2025-11-09 11:17:19', '2025-11-09 11:17:19', NULL),
(2441, 'auth_token', 'bdb3f84326dd86575944de34d67666613cc1292f38f423fa13ba43b60923a37f', '[\"*\"]', NULL, 586, 'App\\Models\\User', NULL, '2025-11-10 06:52:21', '2025-11-10 06:52:21', NULL),
(2451, 'auth_token', '1f09c9fe329bf634dc91d9384ed76360e0f6f763eac2c85f075ee4f52acaeb4b', '[\"*\"]', NULL, 586, 'App\\Models\\User', NULL, '2025-11-10 19:06:53', '2025-11-10 19:06:53', NULL),
(2466, 'auth_token', '8c529feff475a1faa5ee3913c9ddba72be0177e6ffd3fa2fc0466eeedcc73e34', '[\"*\"]', NULL, 587, 'App\\Models\\User', NULL, '2025-11-11 12:27:32', '2025-11-11 12:27:32', NULL),
(2470, 'auth_token', '9e88a3deb69142fe30b5001fd252d6b95912cefdee02b5212bd7a0cfec59c63c', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-11 13:57:53', '2025-11-11 13:57:53', NULL),
(2471, 'auth_token', '6403b3f7d1dab1d95e962e12ce76e01a3b409abca66df73faf12c7fbc58b615f', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-11 14:02:10', '2025-11-11 14:02:10', NULL),
(2482, 'auth_token', 'b331dc09cd25206da16e2a689e1780e58de2868fc34aa78f2d454f2631f95cc2', '[\"*\"]', NULL, 588, 'App\\Models\\User', NULL, '2025-11-12 02:23:58', '2025-11-12 02:23:58', NULL),
(2483, 'auth_token', '096fe30a13905ec55a6c2fcf7cbdad58d130d360f71b388d85b7e07a3d5eca18', '[\"*\"]', NULL, 588, 'App\\Models\\User', NULL, '2025-11-12 02:37:59', '2025-11-12 02:37:59', NULL),
(2495, 'auth_token', 'c72d9a339416b4a71ccb4790a28cee129517a8605020d4fcb06d3b905fbd713b', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-12 06:57:16', '2025-11-12 06:57:16', NULL),
(2502, 'auth_token', '5443452abeef8301e92367432c4396d2f8a3d137ffa2406008383a17003b9ae1', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-12 10:50:12', '2025-11-12 10:50:12', NULL),
(2517, 'auth_token', '136054b39b3e4b235508455c8153536b95ca5acecdd74e306e9de206c612840f', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-13 04:57:13', '2025-11-13 04:57:13', NULL),
(2518, 'auth_token', '8ddff3c2990f04d60fdd1c5256c0ad644ee6ed437af6b297de70e4a13c9ca3e0', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-13 05:02:19', '2025-11-13 05:02:19', NULL),
(2521, 'auth_token', '322f25df93280241b84ae9e64106de98f567ab0a8c77c5ca5e8388685f73249c', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-13 05:31:14', '2025-11-13 05:31:14', NULL),
(2531, 'auth_token', '9373aafefd65976d78d07f831dfca4904833986c17e70da85c008f963c66e52a', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-13 09:36:49', '2025-11-13 09:36:49', NULL),
(2534, 'auth_token', '45de580642b1cdff772d90b990f8d9cbfa1290b0f72eb372af89974525125d2d', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-13 12:11:44', '2025-11-13 12:11:44', NULL),
(2536, 'auth_token', '79d89489ddfbfc45543b9b7b0ca0923cb7f2b083cd0e0e1a31216e3b2565e9c1', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-13 13:56:59', '2025-11-13 13:56:59', NULL),
(2556, 'auth_token', 'fdaf881a00458034764321d01e19bc3e59f97ea9bd0b3139698e73e838029e02', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-14 04:16:46', '2025-11-14 04:16:46', NULL),
(2569, 'auth_token', '0d90bb06f63f1a2b8312b055e73cf8bd9b1936e0be20ffcaf657c4c09cf6d361', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-14 13:01:10', '2025-11-14 13:01:10', NULL),
(2587, 'auth_token', '0adc9125eb7ebf0944e57a6a7cf53b9486e80bfc7b9e3dc4735f9bababf6708c', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-15 04:18:10', '2025-11-15 04:18:10', NULL),
(2595, 'auth_token', '77731141047ed427879e941880cce9a8009b446ca461ce1752cfdf4c51ef1c36', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-15 06:25:04', '2025-11-15 06:25:04', NULL),
(2599, 'auth_token', 'ca24aad9d48f0c4c62c0dc4ae08af2213729b41e9e1bb99cb16e3d6c2a2f1611', '[\"*\"]', NULL, 589, 'App\\Models\\User', NULL, '2025-11-15 09:03:20', '2025-11-15 09:03:20', NULL),
(2606, 'auth_token', '9315549918c70a33321232d91aae6154e796f223d10dbb91202e3046611a4eaf', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-15 12:44:07', '2025-11-15 12:44:07', NULL),
(2607, 'auth_token', 'c840c18573f347b15c053f2aff9d474a7cbcc661cf8711959fdab052d0d9f4bb', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-15 13:40:17', '2025-11-15 13:40:17', NULL),
(2609, 'auth_token', '3eb252c269653353a990ea1d1f1500357e0ca17b3bc78b2492cd2e1c842cb34d', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-15 17:42:17', '2025-11-15 17:42:17', NULL),
(2610, 'auth_token', 'aae075db3d1049ba0978704a7e1baa93884d2e622d3f376cdb00d6658efde46a', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-15 20:25:47', '2025-11-15 20:25:47', NULL),
(2639, 'auth_token', 'ec3f149ee8e9477c3075a632365e7e19364561b953764cc8966960a6ba46fc51', '[\"*\"]', NULL, 586, 'App\\Models\\User', NULL, '2025-11-17 10:22:14', '2025-11-17 10:22:14', NULL),
(2658, 'auth_token', '561af991f21f0bac3978ab3431b085e29c21a54ba87bf956bc325cdf965bd7bc', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-18 06:42:40', '2025-11-18 06:42:40', NULL),
(2680, 'auth_token', 'a677c12184432edb39803d3b5ef78734fec7406810781389481e668d8ee647c0', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-19 05:46:49', '2025-11-19 05:46:49', NULL),
(2760, 'auth_token', '1b70cc330675c507a72b6495465832209c086aff477c421a7dc93c4ac2eead75', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-21 07:17:11', '2025-11-21 07:17:11', NULL),
(2765, 'auth_token', 'be416bb1ac4156441ce212077c303f3fd785e029a7a975952b53745ac5706562', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-21 09:59:22', '2025-11-21 09:59:22', NULL),
(2769, 'auth_token', '9e3a40e4c5016665f4a9987fe2d8c219523c41b93fc3ef0a9669a44f90355dc5', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-21 11:34:11', '2025-11-21 11:34:11', NULL),
(2774, 'auth_token', '19b1ac53959d760ebe53cdf4bd33c9527b70e5f40dc99690af5e8b5fa9234f08', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-21 13:52:10', '2025-11-21 13:52:10', NULL),
(2775, 'auth_token', '58e62efaf3d8f0d3d0d148f57f4695170d67abed563f12ccc1bcca9a30a30bfb', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-21 14:53:59', '2025-11-21 14:53:59', NULL),
(2789, 'auth_token', '9bdf3e815dda15052d307c798c21c42939dd84971f3a1d721a50986c5bc97473', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-22 04:05:44', '2025-11-22 04:05:44', NULL),
(2796, 'auth_token', '7f64c0a6c80548bcd93a0f7f4a03391578dbe20410ee78159ca9030d592d5d92', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-22 05:24:35', '2025-11-22 05:24:35', NULL),
(2799, 'auth_token', '15adbcfbb900d847e411d1eddfc46a6afb9513b8013c14f65677c5833c7f8969', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-22 06:04:48', '2025-11-22 06:04:48', NULL),
(2808, 'auth_token', '4b472769e27e9264dfa994f484c1605d282839a9b94d8c1d06d8947ce580df52', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-22 08:51:24', '2025-11-22 08:51:24', NULL),
(2809, 'auth_token', 'ab3195ee284370539804778cc853c37c17685c2bc6cc9d0674dfa12548ecc9d9', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-22 08:53:16', '2025-11-22 08:53:16', NULL),
(2821, 'auth_token', '386bb22ab2db05a4bd394e0a2bd1234de72c717d09612a0306f72e7a8f52a786', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-22 15:16:16', '2025-11-22 15:16:16', NULL),
(2830, 'auth_token', '40080df33c49b344423cec2ef91469d2e8e6257a7ee4fe626dbcabe2068fb4eb', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-23 05:36:11', '2025-11-23 05:36:11', NULL),
(2831, 'auth_token', 'ae044104a4d58c0a6f5b1e43cdf3a38078e05b970264f6b3bf20be5b9be3c83a', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-23 05:43:04', '2025-11-23 05:43:04', NULL),
(2844, 'auth_token', 'ff167dd35921bac133c0795539f606b54931225250ab08ff6fec20080371df27', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-23 14:29:55', '2025-11-23 14:29:55', NULL),
(2850, 'auth_token', '437db4caf5b2e932a7b118470c8e5e889eef660069b9f74c559e6a27b74ecf21', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-24 03:20:20', '2025-11-24 03:20:20', NULL),
(2852, 'auth_token', 'b489cad9e8600a10acfafc7c869231f6ff9614ae420c6e3a971b0a1c8631ab0d', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-24 03:58:12', '2025-11-24 03:58:12', NULL),
(2856, 'auth_token', '7a8ea6d646de63b28a5347a6c02608a731ac8370be2d30700c4467efa52113c6', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-24 05:31:41', '2025-11-24 05:31:41', NULL),
(2880, 'auth_token', 'd6bf70b7daac705c0e3cf3daccf3400abbf784e175c3d9bf37becc1d8b3d8f02', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-24 14:28:51', '2025-11-24 14:28:51', NULL),
(2881, 'auth_token', '2b3dc2e4518e0f0c61017d9d43e5a119177074c48bf12d23b89da23e1709f348', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-24 15:06:33', '2025-11-24 15:06:33', NULL),
(2885, 'auth_token', '9984f4c12c8081d61f053dae9b9a178a01214def4b999ecec95734ad56b1f33f', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-24 19:50:04', '2025-11-24 19:50:04', NULL),
(2891, 'auth_token', '3c73fa84cee8f6ee0dc5e2c01dae94f4cc713f0e47666d34478f00393bc643bc', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-25 04:34:04', '2025-11-25 04:34:04', NULL),
(2902, 'auth_token', '72a5401e8ba37e004cbb0c2c9adf009a1851313fdd46a43c023d4b1c81158c0a', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-25 08:26:05', '2025-11-25 08:26:05', NULL),
(2917, 'auth_token', '391a5413c9cd594fe63c2367a2f6659e68ea6f77c39c3086c6d067bb7986c596', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-25 14:40:50', '2025-11-25 14:40:50', NULL),
(2918, 'auth_token', '7732db260ce743e12a42b3b298cc0035e966de1cb342135fd3be9949c9920d9a', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-25 18:16:03', '2025-11-25 18:16:03', NULL),
(2924, 'auth_token', 'b222883f96f600e066313f40b20583af52df5db803af399ce4b19da3a83141eb', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-26 04:26:47', '2025-11-26 04:26:47', NULL),
(2930, 'auth_token', 'db566d6324f3ddce862aacf89bcb447c3d59cb0b12d3dedcc0d13bd1e92ca4f7', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-26 05:24:49', '2025-11-26 05:24:49', NULL),
(2931, 'auth_token', '5ccf7f4b32b47b58622963f1d886ab389ac52284cb482fd4ab290f4acade1b12', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-26 05:39:29', '2025-11-26 05:39:29', NULL),
(2944, 'auth_token', '5e3b157aa3bc72f1381f1f2743aaebf3fb5e4e4878ebcd376bcddbec33ceb824', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-26 14:50:58', '2025-11-26 14:50:58', NULL),
(2946, 'auth_token', '3094b92f6e5871fb43b466acaa3e52e74d63581f1249154d94fd4da486ddce9e', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-26 17:01:29', '2025-11-26 17:01:29', NULL),
(2948, 'auth_token', 'cb464e1fe5b675fb9fa91a75b74e811a49f23fae24e9a4bc415cb1cd3e6c4428', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-26 23:20:26', '2025-11-26 23:20:26', NULL),
(2951, 'auth_token', '9562080e962f08083891626c48e363f50127e6b83f4a10811fab307474360824', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-27 04:38:00', '2025-11-27 04:38:00', NULL),
(2959, 'auth_token', '9e27d28e3e734d04c53544c5241b37f7a6ce18e09b4b51c074e6aae06a734a31', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-27 05:40:48', '2025-11-27 05:40:48', NULL),
(2960, 'auth_token', '710cedc6128ec3d4aa65bc96ee3996a0ef5d6621086cdcf577dd8b165ed5e585', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-27 07:12:32', '2025-11-27 07:12:32', NULL),
(2965, 'auth_token', 'b90140be37853a898c9f1e1dbac357aab2707a7aafa95733d03cdb351b91ade9', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-27 09:10:02', '2025-11-27 09:10:02', NULL),
(2966, 'auth_token', 'df41e65faeb71efe28ed88638546a3229cc3a2531d64f5557ebf26f1bbe7e5fa', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-27 09:47:43', '2025-11-27 09:47:43', NULL),
(2971, 'auth_token', '93b525f668f61beaba69e59568693bacc2dc8cdcb40d81352d9d68dd504a14e6', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-27 14:51:23', '2025-11-27 14:51:23', NULL),
(2972, 'auth_token', '7913f99edeaecb64cbf0fa34e0da70db8dd589bae9128a15061ff44df8ad6eeb', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-27 15:11:00', '2025-11-27 15:11:00', NULL),
(2977, 'auth_token', '2bc2c86b272bbb830f04dc9fb49d25b965649797822c8149efb89547851316e0', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-28 03:57:47', '2025-11-28 03:57:47', NULL),
(2984, 'auth_token', '470ca22dcc6afcc1c5e1923ac016d1b9be1575c9dd84e70f43d8f96d0304da4f', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-28 05:16:41', '2025-11-28 05:16:41', NULL),
(2992, 'auth_token', 'e83e604a7da78e0c65af4eac2c9adbfe94fe54e1e9c196b4b659976e5eb69cb6', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-28 09:33:31', '2025-11-28 09:33:31', NULL),
(2997, 'auth_token', '9f7ad36dbbe76b926d7a19713c32d4b66ef3d45fc8b221ccbec7e154916a7ff3', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-28 12:04:30', '2025-11-28 12:04:30', NULL),
(3003, 'auth_token', '01ebb75774a20b21a50484188c16902558f74781781eb8f0df93034624f7cd9a', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-28 16:26:16', '2025-11-28 16:26:16', NULL),
(3013, 'auth_token', '89aae72aa13d7583ea1ff133cfd8cc0d461571f80d998c14990607efc26466cb', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-29 06:21:00', '2025-11-29 06:21:00', NULL),
(3017, 'auth_token', '875614fd218a3b5b1b6b32b4c541b1856a61499b7eed9e4e6af464940bfafdb9', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-29 07:56:29', '2025-11-29 07:56:29', NULL),
(3018, 'auth_token', 'c5bb42b59e8cf4a07bbe1e80aa2089f1504db3007e520bf47e0d6d9f91bb4ba5', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-29 08:31:48', '2025-11-29 08:31:48', NULL),
(3020, 'auth_token', '1aec8c3096321bf93c4b454611a91bd4784e4d4c56c13a0ab93c29f257e72200', '[\"*\"]', NULL, 575, 'App\\Models\\User', NULL, '2025-11-29 09:52:58', '2025-11-29 09:52:58', NULL),
(3021, 'auth_token', 'f6838ae0ac207c92fcb60919cdbc27b9304ea6f39e9843354287acb9b045000b', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-29 09:59:10', '2025-11-29 09:59:10', NULL),
(3022, 'auth_token', '7f7215cf255754c449f263b8eef1a6d237744abbd621cb44339043fd70d4143a', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-11-29 10:32:53', '2025-11-29 10:32:53', NULL),
(3027, 'auth_token', 'cdaca78812cc30d820044113ff3acd1c51c2ea31d3da4aa17c687c2d6e462e9c', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-29 16:30:00', '2025-11-29 16:30:00', NULL),
(3029, 'auth_token', '73b086cb01edaa86c085e90a99fe814d93de6282b9a8bff6d83658fe4ff95b5d', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-11-29 19:31:02', '2025-11-29 19:31:02', NULL),
(3043, 'auth_token', '4ae79252d76ef468e1f9cfc7744390fa48bb1018f3b5dd4d0deb2a9193c864ce', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-11-30 15:43:54', '2025-11-30 15:43:54', NULL),
(3052, 'auth_token', '1f9b7a4c7387e12eaef935daec54511b4e882dee872b7255d15b733573682e28', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-01 05:30:08', '2025-12-01 05:30:08', NULL),
(3055, 'auth_token', '185ee9548c9a3fce05bc00341703f35c542fab9f72d6d346e4feb925d05cdc05', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-01 05:51:20', '2025-12-01 05:51:20', NULL),
(3064, 'auth_token', '90671560f0a5ce1d34b53c6334657a0472c6c259812b4a53adfac3778e48a68c', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-01 08:56:12', '2025-12-01 08:56:12', NULL),
(3065, 'auth_token', '072b90d44bc6edd2ef11b9b77fd3a22cec0d6270f5d90ee235fd29685308f5d2', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-01 09:53:12', '2025-12-01 09:53:12', NULL),
(3073, 'auth_token', '0c6aa3a966f20b4a461c1d518d131a106548c69d408356303e31cf8d537c117e', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-01 13:57:06', '2025-12-01 13:57:06', NULL),
(3075, 'auth_token', '88fd93463a7bced85f4352d0b7ce624ab055088e3a29b31ea5d9bad2121639bf', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-01 14:59:39', '2025-12-01 14:59:39', NULL),
(3094, 'auth_token', 'de9f95ed8fc2d884dd9ef80d918b0d9f3aae1f3c07ee848fc407a574b582cf0f', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-02 08:47:16', '2025-12-02 08:47:16', NULL),
(3095, 'auth_token', '76552ec76c10623304bd46c6608d146ad6e354e238bc2d4215c78d5dab2b97be', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-02 08:55:18', '2025-12-02 08:55:18', NULL),
(3096, 'auth_token', '26318ffd252df410fa9c489babedd990e97274a6cb242606ea85d57f1b9daa49', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-02 09:11:14', '2025-12-02 09:11:14', NULL),
(3102, 'auth_token', '610804f2cfe4228ec6aa74efcd96fb799402c3568a822402c084ef726bee11a8', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-02 12:41:27', '2025-12-02 12:41:27', NULL),
(3103, 'auth_token', 'c48b5d82c01c71ce596a3fdf30927c38087408d508c9a0a710ec69f36a18a526', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-02 13:01:58', '2025-12-02 13:01:58', NULL),
(3104, 'auth_token', '96e348a12fb0a90cc27578813e2633000391655e356e362d86070b752f4bf3c8', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-02 13:24:05', '2025-12-02 13:24:05', NULL),
(3108, 'auth_token', '150e08b682417f91ab6c2220811c6a19a200cdd542b1676bc8eadfaa847ab48f', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-02 16:06:34', '2025-12-02 16:06:34', NULL),
(3109, 'auth_token', 'efbfcd8acf1d566d4dbbdb0dd0bda0bae94e653488eed5fb9b43446be8ba7bfb', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-02 17:00:03', '2025-12-02 17:00:03', NULL),
(3112, 'auth_token', 'adb99e52c03d97652cfea2ca3ffa3837cd77e3396704ea6ebe8ed728cc462f33', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-02 17:43:03', '2025-12-02 17:43:03', NULL),
(3118, 'auth_token', 'f8d8606d1adf344b563a673218e403c03b944b1e9091e436ce3240fce7297a60', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-03 03:52:23', '2025-12-03 03:52:23', NULL),
(3123, 'auth_token', '47d61c068af0b59675f1d546815d179dd3d7a0fbf95730858af1f20faeeb5944', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-03 06:22:34', '2025-12-03 06:22:34', NULL),
(3127, 'auth_token', '0d57968de88fbca29f69d0601190ad0df5cc3c80a937234603334d63ff343b37', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-03 07:32:39', '2025-12-03 07:32:39', NULL),
(3130, 'auth_token', '55f005dc22a92c69f950d0e7bc89561508a9042d80c4e7636fdf9e2c41d2787e', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-03 08:05:08', '2025-12-03 08:05:08', NULL),
(3136, 'auth_token', '8a077c1d2139edbad7adf312d6d83dade85acdbd967a7449baf5fcbaf552a68e', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-03 11:24:37', '2025-12-03 11:24:37', NULL),
(3137, 'auth_token', '75414e5f63f1ae21b9a5d5d5c5e879e7e6379a8534bc3baa3fa824f674fc1ec4', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-03 14:12:50', '2025-12-03 14:12:50', NULL),
(3139, 'auth_token', 'f7733214670f3ddcf1171775168220df55032564f6d3c3310141c0fd7a062bc7', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-03 15:48:33', '2025-12-03 15:48:33', NULL),
(3143, 'auth_token', '1131261a01dfdf2a366a33055f48696890bec78b2a2d50d0535ea9ca93fb5038', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-04 04:21:53', '2025-12-04 04:21:53', NULL),
(3160, 'auth_token', '6baf8360ff5baa6e4e8bbb6acebcbbcf16fa428b1d86f939097e569059a32657', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-04 10:00:56', '2025-12-04 10:00:56', NULL),
(3163, 'auth_token', 'c439ff06aa74c3e6ca1d7edd7a97a907aac5219fc17a11f046da0dd38d220c18', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-04 11:12:24', '2025-12-04 11:12:24', NULL),
(3166, 'auth_token', '626203013a6dd2f924316874006c671b558cb50077d721dce9bfa42a5bc36613', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-04 12:50:05', '2025-12-04 12:50:05', NULL),
(3169, 'auth_token', '11365e36383631e418e1d88dc462f19492ff3cf07d68ca93298baca220eddead', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-04 14:19:30', '2025-12-04 14:19:30', NULL),
(3171, 'auth_token', '6d5cd2385f8293cdbfed540a40ea1a5e2f8d8cb6f4c8c9fa6a13ca274e9a3cef', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-04 17:28:41', '2025-12-04 17:28:41', NULL),
(3176, 'auth_token', 'e0a33b303b0ace0c7de07541a738cd173d8b1d0af37a1c825a6f5cc01616ca87', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-05 03:02:57', '2025-12-05 03:02:57', NULL),
(3181, 'auth_token', '8e7989ea67d8731b86cf14c01d90dedbfa08f8f77b819d515d5e0ef7100fd4df', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-05 05:19:32', '2025-12-05 05:19:32', NULL),
(3183, 'auth_token', '6d4232c1270ed511b3c418f4fd5229946d84ecdf2b8cba4cc9f5c940414b20bb', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-05 05:43:46', '2025-12-05 05:43:46', NULL),
(3187, 'auth_token', 'bfb81d7f7e42542f75eafc48d32c28123b4b321ebb5c00f61f6a771d7be764b0', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-05 09:06:52', '2025-12-05 09:06:52', NULL),
(3193, 'auth_token', '28ada6d4bf3e6986288a72b35ae4a2d7d4b9e43bdfd2c108c0a9ab0e6efa7aa3', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-05 11:24:32', '2025-12-05 11:24:32', NULL),
(3194, 'auth_token', '8690eab315ebd05dd8723d8237bab537f0628d8415296c9216cf3a455fc07699', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-05 11:26:21', '2025-12-05 11:26:21', NULL),
(3208, 'auth_token', '82ee52020abe15128364af8ea3edfa849a5e9f09ac2c15d8d14c408a42232212', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-05 14:57:28', '2025-12-05 14:57:28', NULL),
(3221, 'auth_token', 'e84b9667694db8fcef409fc1580c78650e35a3dc94f8beab6a518f85fdfb5a8a', '[\"*\"]', NULL, 590, 'App\\Models\\User', NULL, '2025-12-06 04:57:04', '2025-12-06 04:57:04', NULL),
(3229, 'auth_token', 'be352b6fa8182d4bc2d4b978d80cb8ba30f66de1bcc46d04808fa7b0057360bf', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-06 14:44:38', '2025-12-06 14:44:38', NULL),
(3236, 'auth_token', '627f06accf0640b7fe98443b663d5bd5a036c4f21c2fc81d4b86e918722338a2', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-07 07:35:11', '2025-12-07 07:35:11', NULL),
(3238, 'auth_token', '643858fa1ad43e323faabb419a50a732930d12c3b7d35e11d48fd89a5c851220', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-07 10:12:10', '2025-12-07 10:12:10', NULL),
(3240, 'auth_token', '7d584818413d0d339bb2b42d024bedcae7297ce7b822ade64c0d4474c164ddb2', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-07 13:15:22', '2025-12-07 13:15:22', NULL),
(3250, 'auth_token', 'ce38d23d70deb84a4d0cac8279622fdeaa91d70b784c1986849a0743f0ef04ef', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-08 08:40:17', '2025-12-08 08:40:17', NULL),
(3255, 'auth_token', '7ccea1a3e30522e41cf4df3ef74a1592caf52c4ef6e93b353b3f4ed50c83139e', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-08 13:37:42', '2025-12-08 13:37:42', NULL),
(3259, 'auth_token', '4f182fe08753e63f2e7c7f88179b616c643eb251096277c6f4d40c18cd39aaa9', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-08 14:48:12', '2025-12-08 14:48:12', NULL),
(3263, 'auth_token', 'e4c82c13507d477c850ef956442e47be5edf87e01d0ba63252d23fb5e4b6ff10', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-08 18:09:44', '2025-12-08 18:09:44', NULL),
(3267, 'auth_token', '903d4124c8c9695694668cd262bb15e129facf435f1abe7347284a728395e2c8', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-09 02:30:28', '2025-12-09 02:30:28', NULL),
(3277, 'auth_token', '406e6388379ef77bd2b9f808c319330c31e1234466a6fadc9defb17a22bf68c1', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-09 06:57:42', '2025-12-09 06:57:42', NULL),
(3279, 'auth_token', '1b9ce8c6346916954f8010935a25642c811bc92ef0f960919cf2e55848b6d7c5', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-09 07:18:30', '2025-12-09 07:18:30', NULL),
(3280, 'auth_token', 'cd574cd09b53d93c19d022b7e325138a1f07a8b92232f36c267cb55994075f1b', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-09 07:31:49', '2025-12-09 07:31:49', NULL),
(3284, 'auth_token', '638acbdf6d34f6d8b1f10925bb578976246298b63a5b0711dd464afec5239460', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-09 12:09:12', '2025-12-09 12:09:12', NULL),
(3295, 'auth_token', '6a79fb912b782af36bc7178326f1faa432268929d39a05c3a84729358828c26b', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-09 16:13:18', '2025-12-09 16:13:18', NULL),
(3302, 'auth_token', 'e21ffddde634021172cb68ca4d03f730ba072b69d5e31aab00dc91a8fe0f4512', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-10 04:14:46', '2025-12-10 04:14:46', NULL),
(3317, 'auth_token', '316694056ef2ae98bee65f401eef98347f8e6cb7d29bccb49d99c43517209ec9', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-10 11:02:39', '2025-12-10 11:02:39', NULL),
(3319, 'auth_token', '31169903d2021ac9c0a8825b5d5b3790461c5f53b1ad7567f819240452964ed9', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-10 12:26:45', '2025-12-10 12:26:45', NULL),
(3340, 'auth_token', '0f36dd854e1cb70ab51bbc8e77fa71f6f3cea3e98e87f9f353a583d74a738a67', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-11 06:53:55', '2025-12-11 06:53:55', NULL),
(3348, 'auth_token', '56b818e18094a8e9af864a626a9343c4cdc6beba7a02be4307505955b7ad8638', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-11 09:18:12', '2025-12-11 09:18:12', NULL),
(3349, 'auth_token', 'cd460cd24db1db2fcfc94f458d16b0104fd4ece0a8d911ad9c2ad231d406be06', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-11 09:34:59', '2025-12-11 09:34:59', NULL),
(3352, 'auth_token', 'e5a1274106bc925630271b66b5c5c7fca21aadec0a0d0949857da3dbfb00fa0d', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-11 10:46:18', '2025-12-11 10:46:18', NULL),
(3355, 'auth_token', '60a0c4cd9650d5500c9b54d0d08cafb3008b079f757d29a340a1a8ecc6927300', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-11 11:42:42', '2025-12-11 11:42:42', NULL),
(3360, 'auth_token', 'a76af833ee3c640ad3b69827e6f31858e0ab6e7985455fc05b01463a44b3fddd', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-11 14:58:13', '2025-12-11 14:58:13', NULL),
(3363, 'auth_token', '765e35c1683a3b10898a1555df901c122cc633c2b262bcec7a0711f5b036a67b', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-11 21:25:45', '2025-12-11 21:25:45', NULL),
(3376, 'auth_token', '967087a27f011cada27e9c7cba7067e1754b2d2ea75c233a2cbc27c126b5591d', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-12 08:30:43', '2025-12-12 08:30:43', NULL),
(3380, 'auth_token', 'f4709736d4b19ad7e7921925a78101dab763e59899db1ccaedd13146733033dd', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-12 09:53:18', '2025-12-12 09:53:18', NULL),
(3405, 'auth_token', '987d492ede9df28fad903e1b8a388b272638f3b8d1e323e391fe1559d094766e', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-13 14:20:14', '2025-12-13 14:20:14', NULL),
(3424, 'auth_token', '5892f6f55a78b8d3113165750a1d4998cd32ad9209055e21e313b8968e95b493', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-15 06:35:20', '2025-12-15 06:35:20', NULL);
INSERT INTO `personal_access_tokens` (`id`, `name`, `token`, `abilities`, `expires_at`, `tokenable_id`, `tokenable_type`, `identifier_token`, `updated_at`, `created_at`, `last_used_at`) VALUES
(3427, 'auth_token', '713f7387a26bd6f48c2efe37be2f0c91f2319d9738def44ac7ce366c06cc0564', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-15 07:36:46', '2025-12-15 07:36:46', NULL),
(3428, 'auth_token', '404fc8a70580bb0c9c02b411355ca230f86c9d122cd6fbf1e8c432bbf33675ac', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-15 08:23:26', '2025-12-15 08:23:26', NULL),
(3429, 'auth_token', 'd29f294bfdd7839b9343ab4c309dedc211a60370ca9924c63cf29c81cbb379a7', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-15 08:24:56', '2025-12-15 08:24:56', NULL),
(3437, 'auth_token', 'c2e7f88748fe8dd1b162ed86c03787cab6800a3e63826d71ddbf15e5740bba57', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-15 09:38:51', '2025-12-15 09:38:51', NULL),
(3438, 'auth_token', '23fe06dabca83db003f2afbcc0587a8a6506dced0560bd609fdfabcf194ff176', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-15 10:14:53', '2025-12-15 10:14:53', NULL),
(3465, 'auth_token', 'be002280fed4169d1da06c74ad74672026a6297a4a5d6a15cf1adf2584518c7f', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-16 19:07:53', '2025-12-16 19:07:53', NULL),
(3479, 'auth_token', 'a922b139cbb7a6691ef7aa27680ba71a44f56ed9ed60fd6ea4c459fab432f59d', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-17 07:35:44', '2025-12-17 07:35:44', NULL),
(3480, 'auth_token', '8b158abe3e43cbe080793e427fca45fe62feec5ff90a04239ffcb3973a392eb8', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-17 07:43:04', '2025-12-17 07:43:04', NULL),
(3481, 'auth_token', '9985ee2e20a5645e7631da898cd1f02b257484aee04a319df617b177128620a2', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-17 07:43:22', '2025-12-17 07:43:22', NULL),
(3483, 'auth_token', '5acbe96137d0a9c0441c2ee253cb1bd06d748c1ba35500909cc3b2ce81c9f61e', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-17 10:16:29', '2025-12-17 10:16:29', NULL),
(3486, 'auth_token', 'd913db961bee412f20eaecbd24b9ea503fbd510035c6b0353753258f3fe9d647', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-17 13:01:23', '2025-12-17 13:01:23', NULL),
(3489, 'auth_token', '59e520ac37d35b32c160558919a5dfd85289f86539c34bf43d0a7379097c6f75', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-17 17:58:11', '2025-12-17 17:58:11', NULL),
(3498, 'auth_token', '2dbc365bf83d4f63144d4d837bad8ed90d5e006f4318e5510ca0a914ec70b6b5', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-18 05:54:12', '2025-12-18 05:54:12', NULL),
(3500, 'auth_token', 'cd082c8e31311b954a3834e80e65c8a977f76b8ab4a04d04bf8dcdd3baa230a6', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-18 06:07:57', '2025-12-18 06:07:57', NULL),
(3501, 'auth_token', '9b691dab48c4dc769da008955a194928766ba2ddcabce0fcfe72833278784927', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-18 06:30:39', '2025-12-18 06:30:39', NULL),
(3502, 'auth_token', 'f1348745b5a5c36c20980dc94b9702b13297d27e766c41c86de901fcd8433852', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-18 06:43:37', '2025-12-18 06:43:37', NULL),
(3508, 'auth_token', 'd0ad3aaf269c0d4919f2981e9b9b7bd7707e9415b6f38ef3d6b9dab49e83f6d8', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-18 11:15:46', '2025-12-18 11:15:46', NULL),
(3511, 'auth_token', '1e11f28ea108b1e02f345b5d67c6f6122d3ac3fec237d7db51d09dd4a3c1ff0f', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-19 03:21:47', '2025-12-19 03:21:47', NULL),
(3515, 'auth_token', 'fdb5421d5932baa282b6f2fe4901bc94ae59ff2f2f6f0233a77d360d5fd184b6', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-19 04:42:45', '2025-12-19 04:42:45', NULL),
(3520, 'auth_token', '18ef592cff0b635a5d2699d84236e460bdb7f936209d91cefe3a5dcad95e6489', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-19 07:07:10', '2025-12-19 07:07:10', NULL),
(3523, 'auth_token', 'e76aebcf06d8aed82ee6a85d49105213af6333efe7a996909b713af31b19ee00', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-19 09:58:57', '2025-12-19 09:58:57', NULL),
(3525, 'auth_token', '69bb3c269ac904f5250fd6e2973b16d136a24b7770a3753e3a025b7fdbafd8a5', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-19 13:08:28', '2025-12-19 13:08:28', NULL),
(3528, 'auth_token', '97d2d4a0f179fbe708c372fe36efd750b8d08e9291ebec4d4e0170c471a0c811', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-19 13:57:54', '2025-12-19 13:57:54', NULL),
(3529, 'auth_token', '01abd9db1d09114414c56adce95df491411d22e1f55b814609b210200eefeebd', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-19 19:01:41', '2025-12-19 19:01:41', NULL),
(3554, 'auth_token', '228366a18e2799be2910f1efa8e2776eaa7f324334a9a5b3a232fffa4f78ea06', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-20 16:22:21', '2025-12-20 16:22:21', NULL),
(3556, 'auth_token', 'eac292e1584fdbdc280bd4a1ff059823a8b8058f6338a4d7fce117b4c5fbc000', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-20 18:41:04', '2025-12-20 18:41:04', NULL),
(3557, 'auth_token', 'aa04afc683ffb7c01e11408de4cfb8f88a346ac53df299790fac854f27899eb2', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-20 19:02:20', '2025-12-20 19:02:20', NULL),
(3560, 'auth_token', '6ca01767988973aa1e64120fdcd2548be27efb89394e34071ff65e16ebd809c8', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-21 03:28:44', '2025-12-21 03:28:44', NULL),
(3563, 'auth_token', 'b7bf824aa14b0e3f884bfda018f57633ede64e5952b78fd1ea24255c84124576', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-21 05:58:10', '2025-12-21 05:58:10', NULL),
(3564, 'auth_token', 'd21d9081aa0bda6db103a7fb419721f8a03514ebaa4c0652dd709927137dc550', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-21 08:10:34', '2025-12-21 08:10:34', NULL),
(3568, 'auth_token', 'f651db436a414c184b6787e64c5464c0e75c3a7841cc281973c0a707eb8d8255', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-21 17:55:08', '2025-12-21 17:55:08', NULL),
(3571, 'auth_token', '7b0b1fcae0110a02ab90e91403572dc3fc7e311b2dccf2395397dfb51eb6ab3d', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-22 03:15:48', '2025-12-22 03:15:48', NULL),
(3577, 'auth_token', 'dbdea0c4422de7b7aff786d71b042046322bed29ec745864930e594a84ca7478', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-22 05:32:24', '2025-12-22 05:32:24', NULL),
(3579, 'auth_token', 'acd82ac3f6e913245b796963618d2707bc86a2495cc3d11740dbb0a499dea791', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-22 06:04:22', '2025-12-22 06:04:22', NULL),
(3589, 'auth_token', '5328e0839cceb4662d7717a972e82c74f835514fa77a5ce794ff3b112a9e3488', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-22 13:00:38', '2025-12-22 13:00:38', NULL),
(3591, 'auth_token', '81d550cd3cd1d815228b4bf4d323f19686a3d1329518c40adbc3633299a9f914', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-22 13:54:33', '2025-12-22 13:54:33', NULL),
(3592, 'auth_token', '6fbae4ceaf1e0d589f951fe220bb20cb06e7d822fbfafc6feb02c677c148fb7b', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-22 14:51:13', '2025-12-22 14:51:13', NULL),
(3593, 'auth_token', '4238943e24f90f7d8d6dbfee3ac3cb36e07031bfe1a4538c646d0a70d5479b7c', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-22 14:53:05', '2025-12-22 14:53:05', NULL),
(3595, 'auth_token', '8948c4e4f0747ad768b720bc6c897e92c3c4373b3927215f466e25b7feb89afb', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-22 16:03:10', '2025-12-22 16:03:10', NULL),
(3602, 'auth_token', 'd67e695a5ccf0d0316556389d4868a55dd35fd32c66dc715bbd0ec3e6ebd9070', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-23 02:59:19', '2025-12-23 02:59:19', NULL),
(3603, 'auth_token', '3d9aba40a9f5a8b7c703ca66774e6d1642349610ec23fea667eb26bf723af1ae', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-23 03:13:05', '2025-12-23 03:13:05', NULL),
(3604, 'auth_token', '12ce3defb59223615be381604b5e3492baa197b92acbb846a58c7baef58566f3', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-23 04:25:37', '2025-12-23 04:25:37', NULL),
(3608, 'auth_token', '984868c6628f70b6596a35fd3822026eaafc080bb0940aae6250de497e3e0e0c', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-23 05:19:27', '2025-12-23 05:19:27', NULL),
(3613, 'auth_token', '47381e088aff8987cf8c775efc29ed13305a578b3f485f5820e4a899558b5f5a', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-23 06:02:17', '2025-12-23 06:02:17', NULL),
(3614, 'auth_token', '644579561e61ffc3240a02756e1fb0c47cfbdf54eccfbb397f44459dd041e073', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-23 06:03:06', '2025-12-23 06:03:06', NULL),
(3615, 'auth_token', '87984ac684e6da1032fb9150e9f77d071fd07a5084f306f6ecfa69d567fd657b', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-23 06:51:46', '2025-12-23 06:51:46', NULL),
(3620, 'auth_token', '38f7a610a6a12351f61b9765c3e0a82802d55b4d28d102b658327db0d6e38513', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-23 09:18:25', '2025-12-23 09:18:25', NULL),
(3625, 'auth_token', '12430aca0ef8f0a1796a0dee05adc0e22ba0473bbc0dc959b4f6fad5f47c8065', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-23 11:34:11', '2025-12-23 11:34:11', NULL),
(3626, 'auth_token', '3e16c555a3d5c87a4a80710b02ae47704c56dbc08d494163ba71ac9bf314f8b2', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-23 11:34:41', '2025-12-23 11:34:41', NULL),
(3629, 'auth_token', '008c2f0f2ec3e1a4eafed9b39ca898e85c57f9372e4d615a31f629373ca2c677', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-23 13:21:58', '2025-12-23 13:21:58', NULL),
(3633, 'auth_token', '903c1addd7eb8d58a58b328ab8c06b18e0d6fe4c357951a2274c04b4ffd99bd3', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-23 15:28:01', '2025-12-23 15:28:01', NULL),
(3634, 'auth_token', '3add2133533edd5d7065099575eaed62ecf92b0b6aabcd640a7043116e68579b', '[\"*\"]', NULL, 593, 'App\\Models\\User', NULL, '2025-12-23 15:47:36', '2025-12-23 15:47:36', NULL),
(3635, 'auth_token', '2072a2c4576a681bf8d3e917334a9ed4f1be510edf5a272dba1a799da6f78574', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-23 18:56:13', '2025-12-23 18:56:13', NULL),
(3636, 'auth_token', '24b5b0c4358f66f0d409df2738f645f62be6a70dd392bb3e65c2c5c908a6d8e2', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-23 20:42:17', '2025-12-23 20:42:17', NULL),
(3638, 'auth_token', 'af61327dc40ed539479fea92dfe0ee3490e84613f48bbc25db7a5bc735c942cb', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-24 01:57:17', '2025-12-24 01:57:17', NULL),
(3641, 'auth_token', '7f130e460bcf74a0ed6424ee395226c3c893621f0f6b96700f4c4d4ded70f8f3', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-24 03:47:35', '2025-12-24 03:47:35', NULL),
(3642, 'auth_token', 'fd954bd0aa30a70d697c3554989351ddc8bf00f73dc92437d6a2a60e834f5bd4', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-24 04:31:14', '2025-12-24 04:31:14', NULL),
(3650, 'auth_token', '4cf837d71e6f2f877368cd33a1be89a2aaca006373d221120758db5baa49683c', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-24 06:48:00', '2025-12-24 06:48:00', NULL),
(3653, 'auth_token', '58352be37f7273dac541681ccb07c080b4afadc202a2a477eb722eb74ae3ff1d', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-24 12:06:21', '2025-12-24 12:06:21', NULL),
(3655, 'auth_token', '5af4607365fb015d895493dcc413c87fcfda6aa4f7caf61e6648615b1ee937d8', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-24 13:04:27', '2025-12-24 13:04:27', NULL),
(3659, 'auth_token', '135fbcea79e9c13f387d034feaa30cdc6775f309e45ad046795bfd4bd5e29f52', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-25 02:41:13', '2025-12-25 02:41:13', NULL),
(3660, 'auth_token', '4d4a8fb0cb07553c40b76c8b5bfe29ae960f50f243e14de16e73d2c41400278a', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-25 03:27:34', '2025-12-25 03:27:34', NULL),
(3661, 'auth_token', 'b09150ff61c42719234b10e17223a0ee90dd55ccdd1675492bb44d0efc4baee3', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-25 03:40:47', '2025-12-25 03:40:47', NULL),
(3664, 'auth_token', 'bf29c88eb28a249fb1a39c264d27119670ee66c642e4ea210b48ff05d765ed4a', '[\"*\"]', NULL, 593, 'App\\Models\\User', NULL, '2025-12-25 05:21:20', '2025-12-25 05:21:20', NULL),
(3666, 'auth_token', 'e050bd31e6b3e69535ba74d710ce53c1246a4d09c932dcf42ae4a00d77ab8bc7', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-25 06:14:18', '2025-12-25 06:14:18', NULL),
(3671, 'auth_token', '2c5bf68be9f27b2987de14fd485455d7d8023d55508b37bb3f1353705cb3b1ff', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-25 11:33:13', '2025-12-25 11:33:13', NULL),
(3674, 'auth_token', '3cfface7e3c1e5b76af1210cde1fecbf5756a5f2005a7f9f7f9adfc970d1c5ab', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-25 17:34:09', '2025-12-25 17:34:09', NULL),
(3677, 'auth_token', '3a1d8e72008b5266dbc7e3c982e77e5c4a67d43632460a9596a90deaf3c64bb2', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-26 03:11:03', '2025-12-26 03:11:03', NULL),
(3678, 'auth_token', '29ee7e7b2344d923a46ac5706c869e5bd3831869fe606e56d64923e6a1006d99', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-26 04:25:05', '2025-12-26 04:25:05', NULL),
(3706, 'auth_token', '0361e69c4a6b8f8471945c69ce6f24a04968c9433d87d715c274d8994b990386', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-26 12:03:27', '2025-12-26 12:03:27', NULL),
(3711, 'auth_token', '2c441da01a07737161553d74090323070dfc3ba03c765019accd0a5a327c6055', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2025-12-26 15:37:16', '2025-12-26 15:37:16', NULL),
(3713, 'auth_token', '5687a0f15821f82a582f5a1f5df6817c3ac14d001088bac21297fca01688415b', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-27 03:34:38', '2025-12-27 03:34:38', NULL),
(3716, 'auth_token', '695e743342ee52b9c59305c4b37131777fea8eec9d816f5cde814735cbbe8874', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-27 05:37:05', '2025-12-27 05:37:05', NULL),
(3726, 'auth_token', '1f7b08e332320f337ad02c11d61a37d8113b126aed7e8460a80c061f91a436ad', '[\"*\"]', NULL, 556, 'App\\Models\\User', NULL, '2025-12-28 14:57:54', '2025-12-28 14:57:54', NULL),
(3733, 'auth_token', '0df476052331e950681556ec0e149c2f50500244d0cce89dcb683c779b7fb6e2', '[\"*\"]', NULL, 580, 'App\\Models\\User', NULL, '2025-12-29 06:22:07', '2025-12-29 06:22:07', NULL),
(3737, 'auth_token', 'be4263edff1a5d8dc24e540f59d68679b04edc0622221a6263686e4514cf1977', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-29 07:02:38', '2025-12-29 07:02:38', NULL),
(3749, 'auth_token', '097c660afd13fc4d8cd4703836e27a1461116b6b1478f39e23093b2e02ef4176', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2025-12-29 14:57:09', '2025-12-29 14:57:09', NULL),
(3756, 'auth_token', 'ad24386194be03cf480bb84601cfdb19018c25c8fa75195ca27e933c391dc85b', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-30 03:24:31', '2025-12-30 03:24:31', NULL),
(3759, 'auth_token', '14709d789b56366778f7e4aaebbec37244483bc80a6ca544831b3b6050e4ca27', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-30 05:51:48', '2025-12-30 05:51:48', NULL),
(3773, 'auth_token', '8d332b836b8c19b87873b7e1603d0ab9d03c4d66f312e4dfbf9c48ffb6ff0ec4', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-31 03:28:06', '2025-12-31 03:28:06', NULL),
(3795, 'auth_token', '4adc170d868512470cf2e5930089b139ee4a682c28a95164ae259d46ff5272ca', '[\"*\"]', NULL, 597, 'App\\Models\\User', NULL, '2025-12-31 12:33:50', '2025-12-31 12:33:50', NULL),
(3796, 'auth_token', '8810faa51c9dd87e8c73402570e3d49508310c41afad455562241c0d465a58d9', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2025-12-31 12:55:37', '2025-12-31 12:55:37', NULL),
(3833, 'auth_token', '98769062571072c21e010402a44dc9fbf5a70ba969547d7f465e2a542dcdf5d9', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2026-01-03 11:43:34', '2026-01-03 11:43:34', NULL),
(3837, 'auth_token', '0906f5de2c377335927dbb51bb8af36ce30589631160ad70407f3dbffe8cd579', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2026-01-04 03:33:58', '2026-01-04 03:33:58', NULL),
(3841, 'auth_token', 'c0508585e8756178c981a3054ab0855cccc69c4b311e55656e93fb92d2d72760', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2026-01-05 03:32:52', '2026-01-05 03:32:52', NULL),
(3856, 'auth_token', 'f1fccde1bd7b80008667866ab9028508feb0eb2bfc9a286fb5ce99963e213a5c', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-05 10:45:58', '2026-01-05 10:45:58', NULL),
(3863, 'auth_token', 'b831b4536877c6cd37b28f4a58002fd5bec82a6af75fdb83f375516db5e2e98d', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-05 13:15:30', '2026-01-05 13:15:30', NULL),
(3869, 'auth_token', '78ae6a0b42ef23c721c75ddd9903ddf7d5a49a99117a46598095e66fcae783dc', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-06 02:19:12', '2026-01-06 02:19:12', NULL),
(3871, 'auth_token', '941fabb91edcb5991539f4f7339ce0517cba8dfca13fa5f33127a8a5a3642c97', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2026-01-06 03:10:29', '2026-01-06 03:10:29', NULL),
(3882, 'auth_token', 'eb7bd279c2c31bc29ef97f78c8cc63abcb1e0d475743f66c0f1f4ef098cfe9b3', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2026-01-06 10:21:41', '2026-01-06 10:21:41', NULL),
(3883, 'auth_token', '441675a568e3cd1e5ad339bd18a9d0d0281c3f7e80b0a09d357065f66be7307f', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-06 10:59:13', '2026-01-06 10:59:13', NULL),
(3886, 'auth_token', 'a05fde0ed6f2af0f50fabe16cb0111afb8c553fb125f347c383c5c0b4d7f15d0', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-06 15:48:19', '2026-01-06 15:48:19', NULL),
(3888, 'auth_token', 'f40026c7bff129477f7368fff3bcef9d19f2b47a8ba89fabf59eba66e9ac7687', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-06 18:15:03', '2026-01-06 18:15:03', NULL),
(3889, 'auth_token', '8f0f70d26ad710840ad88b66d1d6435f290b38133a14730c804585c2f950b7d7', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-07 01:22:53', '2026-01-07 01:22:53', NULL),
(3901, 'auth_token', '39a025c4cec3a36c785062432630d5c3afb5589bfa3ad9115196ace351fa5c4e', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-07 08:49:59', '2026-01-07 08:49:59', NULL),
(3905, 'auth_token', '0531bac8f53b3ade2785f1aca3bd10d8d246a942a38985606028ad0b5c8ac7ee', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-07 11:54:35', '2026-01-07 11:54:35', NULL),
(3906, 'auth_token', '53150bfe84dc990e7e433efa48036888dab58ec45d831a8f8a4e09d60d5157c9', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-07 20:59:02', '2026-01-07 20:59:02', NULL),
(3913, 'auth_token', '0af2cd3aa7fde1faf0663ffda9995948eb2586009f0b69005741ff389d5dc974', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-08 05:22:09', '2026-01-08 05:22:09', NULL),
(3919, 'auth_token', 'cbeb0818ec27007e0d8dab911764ca1d23aa17b58a95ea5932f622c3748e8d91', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-08 16:52:09', '2026-01-08 16:52:09', NULL),
(3920, 'auth_token', '2579f12639d7f797d4a78828d5b3ab45e1bc94426aacdcc1538492e5735cd8b7', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-08 19:05:01', '2026-01-08 19:05:01', NULL),
(3921, 'auth_token', 'f00897f3a13f8a976abecd56ea289eb4a6417429376feea32cb368d2ce47e587', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-09 02:06:34', '2026-01-09 02:06:34', NULL),
(3922, 'auth_token', '6d724ae424a0b20a42ade192ac7ac4cd78c725df15e70528b2be5541873624b7', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-09 04:15:41', '2026-01-09 04:15:41', NULL),
(3928, 'auth_token', '2504d5deada7de04aa66e37d4ba176e69ad55a81075d494a850410b4cb410c73', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-09 07:03:27', '2026-01-09 07:03:27', NULL),
(3932, 'auth_token', '8d82019f424176759fbd450acdd87d643b8a267f0799a696b7351bc3a6e745f3', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-09 08:55:51', '2026-01-09 08:55:51', NULL),
(3936, 'auth_token', '6f157d0187fe89aab4abcfc8abc47e8c888f66c83c2530d8f62ccfa711135dd0', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-09 11:24:20', '2026-01-09 11:24:20', NULL),
(3939, 'auth_token', '984d41d060c8aef2d61f8c1030adda32304add2bebbff156dc2f13b8aa54b776', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-09 15:34:54', '2026-01-09 15:34:54', NULL),
(3940, 'auth_token', '9df94af977bd71bec770aa67c0fc7a5da18bab278921edf77274cd435b348154', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-09 22:43:05', '2026-01-09 22:43:05', NULL),
(3948, 'auth_token', 'f56c2ece7fcfc85fbac0d9117d9e8f141e2535e73a3680a839d6be88cc9962d4', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-10 08:25:25', '2026-01-10 08:25:25', NULL),
(3955, 'auth_token', 'a98f5c42ec8188e1d3aa2d32886d848bf86801dcc3a3d96eafc9e324b2700450', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-11 02:46:47', '2026-01-11 02:46:47', NULL),
(3958, 'auth_token', 'a4b16191e0e52969f80cac3893921707cb1f12ed92654f504c023aed8cb2e0e8', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-11 09:40:16', '2026-01-11 09:40:16', NULL),
(3987, 'auth_token', 'f9e83bcff00e1ff47abda7557e2f8b586daf279e06100fbf22b28818891f38b6', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-12 12:11:03', '2026-01-12 12:11:03', NULL),
(3988, 'auth_token', 'bf9d851c8fec8bf25fc5dbe32ffad765ab76db7c5f116214bb21f64d56d35e89', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-12 15:24:16', '2026-01-12 15:24:16', NULL),
(3991, 'auth_token', '57a5d3af23104f21ae00c344fc42b44a71da5693e7024b92131ddc3eaf5e6d71', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-13 02:43:50', '2026-01-13 02:43:50', NULL),
(3995, 'auth_token', '5f9cf7a01c8e4c2b1e81bb04573f3544856e873134de3d839996f923f2ebd3bf', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-13 06:04:12', '2026-01-13 06:04:12', NULL),
(4004, 'auth_token', '6399ce8a3b32d6ec22fb4a44f7bf951f446178007840e0d0e2bd236b44cbf3e0', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2026-01-13 09:07:44', '2026-01-13 09:07:44', NULL),
(4009, 'auth_token', 'b7111891064fef9b29be43bd15bcfc6602861ad701aa20241a6f7b3e4e7b4bac', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-13 12:53:39', '2026-01-13 12:53:39', NULL),
(4017, 'auth_token', '547541f7b717cbf3e09df6d52b7267f1782d54831f85be5f57d27b1c3fd58083', '[\"*\"]', NULL, 573, 'App\\Models\\User', NULL, '2026-01-14 03:23:10', '2026-01-14 03:23:10', NULL),
(4019, 'auth_token', '2fa9822f3ce0bc3ec549ba587b38e3938f95227bb05d47db966d51a042f5811e', '[\"*\"]', NULL, 573, 'App\\Models\\User', NULL, '2026-01-14 06:27:32', '2026-01-14 06:27:32', NULL),
(4023, 'auth_token', '9ee9bf26fd3dcf99ecea57c41f4a981a3121e9144ca5ec1e54a9e180af77aa88', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-14 09:02:41', '2026-01-14 09:02:41', NULL),
(4024, 'auth_token', 'b501c86dfbd9b9f94cbde033c3524e8fa295d08258330089a4986e019001dfea', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-14 10:41:56', '2026-01-14 10:41:56', NULL),
(4025, 'auth_token', 'fdc9fd0cba2ba22cc3a1feea8b7a716a22f3b3d3d446c0c122c58d11d40c48ef', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-14 10:43:20', '2026-01-14 10:43:20', NULL),
(4027, 'auth_token', '59b018a76f02dbd3a1f1b60a277b3e32481dc78d68a71065d1b8e5c0e1045bf5', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-14 13:24:04', '2026-01-14 13:24:04', NULL),
(4031, 'auth_token', 'e310f1a408f16b41ff6b33f70d4f405398eb76de905b8f3b4147352c863f2477', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-15 01:21:06', '2026-01-15 01:21:06', NULL),
(4060, 'auth_token', 'a3fc92dc561ae41046dc06271ff0fac880a4f406fa2913a041fbcae5d023e422', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-15 11:36:03', '2026-01-15 11:36:03', NULL),
(4062, 'auth_token', 'acb32811221429072b81324d1328a0c14e8f79c576f28b90595c44b841b65a1d', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-15 12:11:56', '2026-01-15 12:11:56', NULL),
(4063, 'auth_token', 'a757204fb4bfd98c3a928ce9bdadb2e17fa7e883a2c1133c2a164ad5612a06cd', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-16 02:38:57', '2026-01-16 02:38:57', NULL),
(4068, 'auth_token', 'cbf426507a488af08eb477319a3b0fc80859a5b72b37bb42aca6384a52e2fd5d', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-16 07:25:31', '2026-01-16 07:25:31', NULL),
(4070, 'auth_token', 'e78e5eeac42aa60336400bb13ccb293dc8de0a31264b06c788c3aa0ba19387be', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-16 12:13:09', '2026-01-16 12:13:09', NULL),
(4072, 'auth_token', '09dd448f9e3d81e33c29145b20f9bbea79095d634fefc53b3a770655913d2bb6', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-16 13:33:24', '2026-01-16 13:33:24', NULL),
(4073, 'auth_token', 'e9137cf3a6f9f0c37691507d469c549527095e5b983bef28adea196180add8a1', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-16 13:57:26', '2026-01-16 13:57:26', NULL),
(4076, 'auth_token', '99bde79891ab4456036e09d0df555d20f2bd89e5379456a446749e6d086ec213', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-17 02:22:08', '2026-01-17 02:22:08', NULL),
(4093, 'auth_token', 'f45ff66394c14d4d3bad9d8b86d47e6ca729d3c627a3801fdab66ac82d4e346c', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-18 14:15:59', '2026-01-18 14:15:59', NULL),
(4094, 'auth_token', '56f8055956600e94b9cc0b34a9a50a4a8b2c4c52203d202a34f308063a2a5be5', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-18 18:43:32', '2026-01-18 18:43:32', NULL),
(4095, 'auth_token', 'c2769c8a919a9789f9de3c0458510aebfcdfce11149819b9f70043b78db77416', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-19 02:22:53', '2026-01-19 02:22:53', NULL),
(4096, 'auth_token', '5a859ec99eb3a05a8b092154da4de080c6166fc94742d6be8d55b21d7c63e5fa', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-19 04:06:50', '2026-01-19 04:06:50', NULL),
(4097, 'auth_token', 'a2dca1225cf2e98fd91fc126776dd44c032a07bc41c6daba3cfbfa3fb987142c', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-19 05:13:01', '2026-01-19 05:13:01', NULL),
(4103, 'auth_token', '81bb706c586b8f9c14c39d87b2712d93a68b583d17c13c8db7cdd7d0a73fb9d1', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-19 11:40:03', '2026-01-19 11:40:03', NULL),
(4104, 'auth_token', 'afcd0d127b2dc6742ee890ba0d9bb351e8a2ca6641fd93c91dbbd4b3d852e5a6', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-19 12:09:42', '2026-01-19 12:09:42', NULL),
(4105, 'auth_token', 'b40be0a3b70ebeb1ff5d55676d88cca15dfe0a85732b6bec8efdb2d1c093d72a', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-19 13:33:57', '2026-01-19 13:33:57', NULL),
(4109, 'auth_token', '2b878be0e2b145ba28dac30e5178cdb840f459b02a13760c3b046ab755fd902f', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-19 19:38:15', '2026-01-19 19:38:15', NULL),
(4110, 'auth_token', 'db475bf26b7e2420ef2f8e29fab5fe22d946378b688e09a579a77d725c29b726', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-20 02:02:35', '2026-01-20 02:02:35', NULL),
(4112, 'auth_token', '04f63ae207e2a627d5b12e55a4584fafeb6571b23ca84494e4d8eb23f9b69b50', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-20 03:17:37', '2026-01-20 03:17:37', NULL),
(4114, 'auth_token', '8692908e196cca3f94f47eaa798374d14f52c631e6dc91d6711fdf70a6977d57', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-20 05:59:23', '2026-01-20 05:59:23', NULL),
(4118, 'auth_token', '5b4d698325cbcb3842dfb3f68d1adda9c6a2219b14292a1357b63267adf8d4fb', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-20 06:57:42', '2026-01-20 06:57:42', NULL),
(4128, 'auth_token', '0b42d0d3a5de4f4d5b29ed76dec4115bb4a95bfe9ddc483df6c94416db508f11', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-20 09:26:53', '2026-01-20 09:26:53', NULL),
(4136, 'auth_token', '7d75d9cd1a08ba2b9fecffe0177a6819434a219868b0a2cee0b5edd3de9a495a', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-21 02:15:27', '2026-01-21 02:15:27', NULL),
(4138, 'auth_token', '5d7ea88777bb18cbb8ecb26c2d58b8bb5c3a3f6d66537909a2001da1845d1647', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-21 03:27:31', '2026-01-21 03:27:31', NULL),
(4139, 'auth_token', 'e4caec8bbb20324a12712d480ec4476f432d17381220282867eae8dcd3a4ce44', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-21 03:34:10', '2026-01-21 03:34:10', NULL),
(4151, 'auth_token', '33be9badc2cb8fcb11466495dc0161d385770ef1f3e6aeed471cd06ea4760ce7', '[\"*\"]', NULL, 592, 'App\\Models\\User', NULL, '2026-01-21 07:02:05', '2026-01-21 07:02:05', NULL),
(4152, 'auth_token', 'c3e4f149f62ee259bffd074728f0d859fa56189bc27a8e638da5fb59ed0985d1', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-21 07:20:08', '2026-01-21 07:20:08', NULL),
(4155, 'auth_token', '8d50e1b38cbf094ac07c06018e3c19ac1b5a350598c0abc341ee6516369dc40c', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-21 07:40:01', '2026-01-21 07:40:01', NULL),
(4157, 'auth_token', '96ce4ee47c27106263c71c19b5ececd58e2eb30ba4a14948b8983a68a6ca5f8f', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-21 09:14:06', '2026-01-21 09:14:06', NULL),
(4159, 'auth_token', '740d90fc3960dd766f757e0eaeedae4665eada6c68c3163f24b905ec7d6fdba5', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-21 11:27:00', '2026-01-21 11:27:00', NULL),
(4162, 'auth_token', 'c537ca2781ac4c6bc2c7fd5a3d82a682673d868102d26d8093a572899c9ab0fb', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-21 12:11:34', '2026-01-21 12:11:34', NULL),
(4164, 'auth_token', '9e506dbddfbb3e04f696c695d906095a1e591ae04c35a1a306dc56c4d493c78a', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-21 12:14:00', '2026-01-21 12:14:00', NULL),
(4170, 'auth_token', '5cfe78b77cc01052fce5474497c3af7aa06ba4083194c77a7c16a1fc6a4a189a', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-22 02:30:32', '2026-01-22 02:30:32', NULL),
(4171, 'auth_token', '62a4d9d7487feaa63d0c813405a4b09b0ba7a5683b9cd42881af5e34da94b970', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-22 03:28:31', '2026-01-22 03:28:31', NULL),
(4176, 'auth_token', '3ef7cef2d92b90cedb08a49dbc7857a751c5504d5e33e1f41e23a43783dc2d15', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-22 07:19:35', '2026-01-22 07:19:35', NULL),
(4178, 'auth_token', '55da58577288cff08fb9bc2f2179b169598a858b4c5da125bca6c97b89e63010', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-22 09:19:52', '2026-01-22 09:19:52', NULL),
(4182, 'auth_token', 'e7c24736ba1d6e0b494b8d14a202ee4af22899d6338d604248470c756f93d792', '[\"*\"]', NULL, 582, 'App\\Models\\User', NULL, '2026-01-22 11:08:30', '2026-01-22 11:08:30', NULL),
(4183, 'auth_token', '6cc0a6ba0a3896fc44dd7ee75a29254ce151fdbf51ef598510c4d9f3475223d3', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-23 00:04:42', '2026-01-23 00:04:42', NULL),
(4184, 'auth_token', 'bd1e096b161a2e865edac8b32fbcce27d230e53ba0e3ccea3bd1d8b78492abe3', '[\"*\"]', NULL, 579, 'App\\Models\\User', NULL, '2026-01-23 03:40:36', '2026-01-23 03:40:36', NULL),
(4187, 'auth_token', 'c5f1e3ec9256919e46aac3000b770e1f73229f9df408f94bed4011239c299776', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-23 07:04:46', '2026-01-23 07:04:46', NULL),
(4192, 'auth_token', 'fc5aa227e94657cd56644ebc8fd975014c9aa08c76a625f59fb4cce52b28efba', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-23 12:41:27', '2026-01-23 12:41:27', NULL),
(4214, 'auth_token', 'd5bd3910f431cabdee9205a0458723ec1c61f329571a7b8cca703f65eff2ebce', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-01-25 09:10:06', '2026-01-25 09:10:06', NULL),
(4215, 'auth_token', '716a6fd99df603bb6abf75394dea88677626ea9aac71831c3c3071c548b088c5', '[\"*\"]', NULL, 573, 'App\\Models\\User', NULL, '2026-01-26 02:15:46', '2026-01-26 02:15:46', NULL),
(4216, 'auth_token', 'd1eb34e07ed7a56ed52d354cdf7a38fccb5ea7ca232013c5a4ce7f4d03d3a6a9', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-26 04:24:27', '2026-01-26 04:24:27', NULL),
(4217, 'auth_token', 'beb253648b52a3404b2a1f33383d2f8c3cd09a5384157b35f3c26f35b1ef6c83', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-26 11:28:00', '2026-01-26 11:28:00', NULL),
(4218, 'auth_token', '2bc75c7bc815deebf41b458828f5f58089e63cfac772337ee25058d81b467270', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-01-27 04:25:33', '2026-01-27 04:25:33', NULL),
(4224, 'auth_token', 'b246d5612ea248138ad6fe83dffda0972bbabb183bb8a491302908e73f32f8a8', '[\"*\"]', NULL, 573, 'App\\Models\\User', NULL, '2026-01-27 08:15:28', '2026-01-27 08:15:28', NULL),
(4226, 'auth_token', 'e417c5f11d7c7a7c58d324fe5a2fe3662d0f20805bcbd835629d5c0bed8b9851', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2026-01-27 08:34:49', '2026-01-27 08:34:49', NULL),
(4227, 'auth_token', '8385566e6ae10b8972657fd59b72ef4ae67401e7705ae4ca225b2101dd69be43', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-01-27 11:31:07', '2026-01-27 11:31:07', NULL),
(4228, 'auth_token', '085ed3ab5cc8f381081bb1f53389edc32a321b42a51c1e2ca576015ded1d862e', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2026-01-27 11:56:20', '2026-01-27 11:56:20', NULL),
(4229, 'auth_token', '04464f92bddb7d7eeb2a2c7233a732a037a5966e9a16bc0750a5f4e06c24b03d', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-27 11:58:54', '2026-01-27 11:58:54', NULL),
(4231, 'auth_token', 'c9c6fe2cd5c6eb73743c2aae27beabc4466ca6b73faf3a4e247d3f4294ac672d', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-01-27 14:09:06', '2026-01-27 14:09:06', NULL),
(4233, 'auth_token', '742615fc11df8d09ace5ca30c34d01ddad33d1db83c8cbd0be26a0aad1f0717c', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-01-28 05:09:10', '2026-01-28 05:09:10', NULL),
(4234, 'auth_token', '9602767d86d011addcc9b0f3c3e32fdeb024b09fde3ee770e16167b2ce961efa', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-01-28 05:53:06', '2026-01-28 05:53:06', NULL),
(4236, 'auth_token', 'c1ee066bea2cad5b2ed9a2beba683fbb52263cef0b6123875b9ad4329b52fcb2', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-28 08:04:27', '2026-01-28 08:04:27', NULL),
(4237, 'auth_token', '7002c9e7b1e556b33743b384de13c4ae4d609e9747d578c56f5a8c510f4792c8', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-01-28 11:15:23', '2026-01-28 11:15:23', NULL),
(4243, 'auth_token', '13fc1a693f5bd308f87fcf842e94bb111982f32bb54df01bab01962c27ab8de0', '[\"*\"]', NULL, 578, 'App\\Models\\User', NULL, '2026-01-29 08:39:37', '2026-01-29 08:39:37', NULL),
(4244, 'auth_token', '9e2cbcd28fb50ce05e9d6c725d07d05b357b85c18bbcac2bc097dd7e520f73e3', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-01-29 11:48:03', '2026-01-29 11:48:03', NULL),
(4248, 'auth_token', '79ab4d9a82321c13f6357d7b019adce943537dbaf0152268eed652dacd8a864e', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-01-30 07:03:05', '2026-01-30 07:03:05', NULL),
(4252, 'auth_token', '02814d8fbd70bfaea622b351a08f2dedd078e49ffb1031137d2dc6d11a15dc4e', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-01-31 05:08:01', '2026-01-31 05:08:01', NULL),
(4263, 'auth_token', '899b49e4dec81fa7023866a4b42735ef5a4d9d94a0a16f1b0c69f001815c83fc', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-03 10:11:13', '2026-02-03 10:11:13', NULL),
(4264, 'auth_token', '1360a9623797f7652a92d840a3878a80cef6c1e1f3847e98d6ce269009458b69', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-04 09:43:46', '2026-02-04 09:43:46', NULL),
(4266, 'auth_token', 'd0f9f858d641511253846c8355a1a277fd7abe3aaec256c98277f5818773cef2', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-05 05:01:19', '2026-02-05 05:01:19', NULL),
(4269, 'auth_token', 'd6385d1fcefee63af4ecd91653a199fe2d4401c3524b72f6dec2832e198c3ae0', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-02-05 13:36:22', '2026-02-05 13:36:22', NULL),
(4276, 'auth_token', '8dc3f2b88e35934052f6d05ba0ba5a4bc92cc15be65efea5d6da287961a1ef9b', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-02-09 07:55:19', '2026-02-09 07:55:19', NULL),
(4277, 'auth_token', 'e8da774fe2f9c9ab96856d8223114a5b5ab44a39e61f93fcfd0cfdc3bbc153da', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-09 08:38:06', '2026-02-09 08:38:06', NULL),
(4282, 'auth_token', '110fa0783be3fc96a922c312ccd9684a2ede3d0869f0632c25c8d277adb70340', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-11 06:05:54', '2026-02-11 06:05:54', NULL),
(4285, 'auth_token', '2b3c614bb71563c2eb9e6cf5c3e4228bb90eabe964edbd3e4a9c0ec399aa07b1', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-02-11 07:31:58', '2026-02-11 07:31:58', NULL),
(4288, 'auth_token', '7388159c57c0baee434fb0e62f1f5748f011d65a0e4f7f5d1a18a09d1eb2bb6f', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-12 07:12:38', '2026-02-12 07:12:38', NULL),
(4290, 'auth_token', '1040ea367519a76348bffc23a554261c54a09e63dab8b5fc781b543e5a2190a8', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-13 04:55:12', '2026-02-13 04:55:12', NULL),
(4294, 'auth_token', '4ce91d07fac0712defdef503c99088725d391955a2accd49f7bf9e6e83b73f21', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-13 07:38:47', '2026-02-13 07:38:47', NULL),
(4295, 'auth_token', '95077ce40b72217e100587fad0df64e2706db83e33d73b8980eb7f31fea4078a', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-14 06:26:04', '2026-02-14 06:26:04', NULL),
(4298, 'auth_token', 'c5e1775b02f068d0aed799dde552435f7a956edcc65b6f1ceee0eb99a4f04780', '[\"*\"]', NULL, 570, 'App\\Models\\User', NULL, '2026-02-17 08:54:59', '2026-02-17 08:54:59', NULL),
(4299, 'auth_token', '3b4b5a646a269021a5a53acbdae9e95c479fa612baba2f8aa3fd4f379c3bf171', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-02-17 09:13:06', '2026-02-17 09:13:06', NULL),
(4303, 'auth_token', '70466cfe2c2f57fcc54a4da2a327bb4c053b960c0cf0f07af0afeb1aa4c43c6f', '[\"*\"]', NULL, 604, 'App\\Models\\User', NULL, '2026-02-23 10:59:35', '2026-02-23 10:59:35', NULL),
(4305, 'auth_token', '72af47d785f14880c6e6bd33cde044d25bfc180dacda78130906b18cbbbd3703', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-02-24 12:38:44', '2026-02-24 12:38:44', NULL),
(4306, 'auth_token', '57650d4b07f37d4134e99f18ee4da2be3d29d781b36cee84453f7df0bcde57fb', '[\"*\"]', NULL, 573, 'App\\Models\\User', NULL, '2026-02-26 03:19:20', '2026-02-26 03:19:20', NULL),
(4307, 'auth_token', '2d72dfce6acd3323ec2dd6e89283adb88b806ce18d44ed9d52264203565dbac0', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-02-26 07:51:08', '2026-02-26 07:51:08', NULL),
(4313, 'auth_token', '4368b5a0c58acea01128c86e2c43d8bca01f705e97fedfb257f9c2f6089c0d7e', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-03-01 03:58:22', '2026-03-01 03:58:22', NULL),
(4323, 'auth_token', 'c4172e986945237d36bade461123e67ee83734442a4240b1cc28e5baa2a342e1', '[\"*\"]', NULL, 577, 'App\\Models\\User', NULL, '2026-03-09 08:22:30', '2026-03-09 08:22:30', NULL),
(4324, 'auth_token', 'b587150a75997ea61f6887f49b597219b7a044c667652bf743758a28b4ff8706', '[\"*\"]', NULL, 573, 'App\\Models\\User', NULL, '2026-03-11 09:44:07', '2026-03-11 09:44:07', NULL),
(4325, 'auth_token', 'd22e668ea335d43d92a0c1deb8df69f5a86996577ef02aa5bb0187b5b3f2bb58', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-03-11 11:38:37', '2026-03-11 11:38:37', NULL),
(4333, 'auth_token', '57284907674f8a42f4fc4f2baaa1a9b62790c10bade87de9ed85bdd856c6be0e', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-03-19 07:45:05', '2026-03-19 07:45:05', NULL),
(4334, 'auth_token', '2dbfc07bcde5d1442aa84714b9583d1d780754e3c85e0c3e5748290243c71299', '[\"*\"]', NULL, 574, 'App\\Models\\User', NULL, '2026-03-25 10:27:16', '2026-03-25 10:27:16', NULL),
(4365, 'auth_token', '988ca6a5fb6c7245a0fa29d985a35d358ba6ee070cc36fd13fbda7c813b7512a', '[\"*\"]', NULL, 573, 'App\\Models\\User', NULL, '2026-03-30 03:07:29', '2026-03-30 03:07:29', NULL),
(4369, 'auth_token', 'db55f2977ec94e4ff853b2cd8e506e36c2d32250a4c752af1893a4e1b99e5a0e', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-03-30 08:28:51', '2026-03-30 08:28:51', NULL),
(4372, 'auth_token', '339b02a17f2c59cddd37858cc0a15e9dcf0ce35f4f31d04918ccce040b7389eb', '[\"*\"]', NULL, 602, 'App\\Models\\User', NULL, '2026-03-30 11:34:46', '2026-03-30 11:34:46', NULL),
(4420, 'auth_token', '17a947cd07ad3ed8b010334e6fc0496055e6f2264967c5159fd98ff97af3db47', '[\"*\"]', NULL, 606, 'App\\Models\\User', NULL, '2026-04-02 09:54:29', '2026-04-02 09:54:29', NULL),
(4425, 'auth_token', '7928b5a31e75c977b332c1e01f6778c1f6637c1d812157d4333c4a7ddb385e01', '[\"*\"]', NULL, 606, 'App\\Models\\User', NULL, '2026-04-03 09:16:19', '2026-04-03 09:16:19', NULL),
(4427, 'auth_token', '919a8e1e3f14216945f7ff8738f3fb1d36d42335bbd6915ce0593e226676521d', '[\"*\"]', NULL, 606, 'App\\Models\\User', NULL, '2026-04-03 10:04:17', '2026-04-03 10:04:17', NULL),
(4435, 'auth_token', '1e240325a8c405c5d65d033cfd776e84d755f3576d789278bd052fa666a309be', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-04 11:14:30', '2026-04-04 11:14:30', NULL),
(4436, 'auth_token', 'be54b0c993aee511757f9231181a7e046655fb1c6d77ddb170f163cde85c8c1b', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-06 05:18:10', '2026-04-06 05:18:10', NULL),
(4438, 'auth_token', '4902b9841d8fbe10cd68673e5aef8cd5b39ad2ba6d8bbdee6a89e24f52b4bec1', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-07 04:22:25', '2026-04-07 04:22:25', NULL),
(4439, 'auth_token', '2d2e3abe54e2422da33b7ac4b94c873ef9d8f66be7cb8fc1c2bccd035ffd289d', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-07 07:24:59', '2026-04-07 07:24:59', NULL),
(4441, 'auth_token', '992b469a09904fc51676f238e146f2adbcca8557e32d169968293ac9a038f29b', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-09 07:30:12', '2026-04-09 07:30:12', NULL),
(4443, 'auth_token', '6fe7243cafadfb0facaa31d342ba6a17aabd5307c121b96ec7f6d65a8655275b', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-10 05:25:10', '2026-04-10 05:25:10', NULL),
(4445, 'auth_token', '51fd977b16c1972466d429e364a79ceb920bf6bfebc3fb969e8dbb15f842d6f1', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-11 07:15:01', '2026-04-11 07:15:01', NULL),
(4446, 'auth_token', 'fd93f3dda1cbfb79d6464280185d67b1c44dd441dc509ee894f15fdf1796d032', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-11 07:37:36', '2026-04-11 07:37:36', NULL),
(4447, 'auth_token', '6a4e1cb8d26668b1a25a89734e744e67aa2162088784330dc93b82674a1bd9bf', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-13 06:57:20', '2026-04-13 06:57:20', NULL),
(4448, 'auth_token', '14b85a9528b670fe141cb8a7d03b9bb1572f2d46b560128e34615a1648ed0352', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-13 09:35:03', '2026-04-13 09:35:03', NULL),
(4449, 'auth_token', '7c02ff59db978d86bf21142bc141a8f26faa2c589b8ad2fd0112aea663c0e1d0', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-13 12:06:42', '2026-04-13 12:06:42', NULL),
(4450, 'auth_token', 'd3bce2011db5358fe6812e77119230409885fd89dd1d5a94f4bcb585fb96a7ec', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-15 10:20:29', '2026-04-15 10:20:29', NULL),
(4451, 'auth_token', '0677da8605ee475d997ea11c3e39879b424ba6d9eb96554d281932842b1dc968', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-16 04:53:22', '2026-04-16 04:53:22', NULL),
(4452, 'auth_token', 'a1f57b525ac10a05ad3f3f73f144b057b42d1546327e35945417b0f03e7b2e41', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-16 05:29:48', '2026-04-16 05:29:48', NULL),
(4453, 'auth_token', '31b95a84f8c18886924b4ae2c17f2e655cd583f7b2edc0a96b92995a4839ecb5', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-16 05:49:53', '2026-04-16 05:49:53', NULL),
(4454, 'auth_token', '95759ab07a81382798eebcc72a4f4374130b789b5d14fe6f714afd5908983196', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-16 09:17:54', '2026-04-16 09:17:54', NULL),
(4455, 'auth_token', 'e1a6f10ad9f20712166e7c37afad3ace29bf43efeb4cccd0bee2852557c2ccc5', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-18 06:05:16', '2026-04-18 06:05:16', NULL),
(4456, 'auth_token', '9eb02e49f0c18db96182622877f57a2d8d3352f0d02c941316ab12a4087dcfd9', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-20 05:43:41', '2026-04-20 05:43:41', NULL),
(4457, 'auth_token', '81e01d47f6260224a40bac9bbe1f2a7313301291aa3007da725da076f6420c75', '[\"*\"]', NULL, 508, 'App\\Models\\User', NULL, '2026-04-20 06:28:13', '2026-04-20 06:28:13', NULL),
(4459, 'auth_token', '0163d468523b1c221c800646f56ef032405bec8af355cea8b1bf1aed2cdae233', '[\"*\"]', NULL, 3, 'App\\Models\\User', NULL, '2026-04-25 17:41:25', '2026-04-25 17:41:25', NULL),
(4546, 'auth_token', 'f2d873056b78a579f39d7095e02c361c319f5c3141dcd39d9e4923ee3e9912f8', '[\"*\"]', NULL, 6, 'App\\Models\\User', NULL, '2026-05-23 09:55:15', '2026-05-23 09:55:15', NULL),
(4550, 'auth_token', '007eacdf0c491acf242f728f6108041addfc00cdacdd54300f3abd0b606318c8', '[\"*\"]', NULL, 5, 'App\\Models\\User', NULL, '2026-05-23 10:02:12', '2026-05-23 10:02:12', NULL),
(4551, 'auth_token', 'efb108389bcee465566ba54810b51569e4b4be1df23361652f0237f7faf41f39', '[\"*\"]', NULL, 1, 'App\\Models\\User', NULL, '2026-05-23 10:04:11', '2026-05-23 10:04:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `providers`
--

CREATE TABLE `providers` (
  `id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `recharge1` varchar(191) DEFAULT NULL,
  `recharge2` varchar(191) DEFAULT NULL,
  `recharge3` varchar(225) DEFAULT NULL,
  `logo` varchar(500) DEFAULT NULL,
  `api_id` int(11) DEFAULT NULL,
  `type` varchar(250) NOT NULL DEFAULT 'mobile',
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `paramcount` varchar(250) DEFAULT NULL,
  `manditcount` varchar(250) DEFAULT NULL,
  `paramname` varchar(250) DEFAULT NULL,
  `maxlength` varchar(250) DEFAULT NULL,
  `minlength` varchar(250) DEFAULT NULL,
  `regex` varchar(250) DEFAULT NULL,
  `ismandatory` varchar(100) DEFAULT NULL,
  `fieldtype` varchar(100) DEFAULT NULL,
  `state` int(11) DEFAULT NULL,
  `billermode` varchar(20) NOT NULL DEFAULT '1',
  `mode` varchar(20) DEFAULT 'online'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `providers`
--

INSERT INTO `providers` (`id`, `name`, `recharge1`, `recharge2`, `recharge3`, `logo`, `api_id`, `type`, `status`, `paramcount`, `manditcount`, `paramname`, `maxlength`, `minlength`, `regex`, `ismandatory`, `fieldtype`, `state`, `billermode`, `mode`) VALUES
(1, 'Vi', 'VFP', '5', '22', 'http://b2b.webtalkatmmini.com/assets/operatorlogos/voda.png', 15, 'mobile', '1', NULL, NULL, 'Null', NULL, NULL, NULL, NULL, NULL, 0, '1', 'online'),
(2, 'BSNL', 'BGP', '2', '13', 'http://b2b.webtalkatmmini.com/assets/operatorlogos/bsnl.png', 15, 'mobile', '1', NULL, NULL, 'Null', NULL, NULL, NULL, NULL, NULL, 0, '1', 'online'),
(3, 'BSNL SPECIAL', '5', '32', '13', 'http://b2b.webtalkatmmini.com/assets/operatorlogos/bsnl.png', 15, 'mobile', '0', NULL, NULL, 'Null', NULL, NULL, NULL, NULL, NULL, 0, '1', 'online'),
(4, 'JIO', 'RJP', '167', '18', 'http://b2b.webtalkatmmini.com/assets/operatorlogos/jio.png', 15, 'mobile', '1', NULL, NULL, 'Null', NULL, NULL, NULL, NULL, NULL, 0, '1', 'online'),
(5, 'Airtel', 'ATP', '1', '11', 'http://b2b.webtalkatmmini.com/assets/operatorlogos/airtel.png', 15, 'mobile', '1', NULL, NULL, 'Null', NULL, NULL, NULL, NULL, NULL, 0, '1', 'online'),
(6, 'MTNL', 'MMP', '1', '11', 'http://b2b.webtalkatmmini.com/assets/operatorlogos/airtel.png', 15, 'mobile', '1', NULL, NULL, 'Null', NULL, NULL, NULL, NULL, NULL, 0, '1', 'online');

-- --------------------------------------------------------

--
-- Table structure for table `rafifintech_contacts`
--

CREATE TABLE `rafifintech_contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `contact_reference_id` varchar(255) NOT NULL COMMENT 'Reference ID used in Rafifintech',
  `account_number` varchar(255) NOT NULL COMMENT 'Bank account number',
  `ifsc` varchar(20) NOT NULL,
  `contact_id` varchar(255) NOT NULL COMMENT 'Contact ID returned by Rafifintech API',
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `account_type` varchar(50) NOT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'active' COMMENT 'active, inactive, suspended',
  `response_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recharges`
--

CREATE TABLE `recharges` (
  `id` int(11) NOT NULL,
  `operator_id` varchar(190) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT 1,
  `service_id` varchar(190) DEFAULT NULL,
  `stan_no` varchar(190) DEFAULT NULL,
  `order_ref_id` varchar(190) DEFAULT NULL,
  `merchant_code` varchar(190) DEFAULT NULL,
  `phone` varchar(190) DEFAULT NULL,
  `amount` double DEFAULT NULL,
  `commission` double DEFAULT NULL,
  `tax` double DEFAULT NULL,
  `status` enum('hold','queued','processing','processed','cancelled','reversed','failed') NOT NULL DEFAULT 'hold',
  `status_code` varchar(55) DEFAULT NULL,
  `status_response` varchar(190) DEFAULT NULL,
  `bank_reference` varchar(190) DEFAULT NULL,
  `failed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `failed_message` varchar(190) DEFAULT NULL,
  `user_agent` varchar(190) DEFAULT NULL,
  `area` enum('00','11') DEFAULT '00' COMMENT 'web : 00 , android : 11',
  `cron_status` enum('0','1') DEFAULT NULL,
  `ip` varchar(190) DEFAULT NULL,
  `txt_1` varchar(190) DEFAULT NULL,
  `txt_2` varchar(190) DEFAULT NULL,
  `udf1` varchar(190) DEFAULT NULL,
  `udf2` varchar(190) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recharge_callbacks`
--

CREATE TABLE `recharge_callbacks` (
  `id` bigint(20) NOT NULL,
  `client_ref_Id` varchar(190) DEFAULT NULL,
  `status` varchar(190) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `is_credit` enum('0','1') DEFAULT NULL,
  `credit_at` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recharge_transactions`
--

CREATE TABLE `recharge_transactions` (
  `id` bigint(20) NOT NULL,
  `txn_id` varchar(190) DEFAULT NULL,
  `txn_ref_id` varchar(190) DEFAULT NULL,
  `account_number` varchar(55) DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `order_id` varchar(190) DEFAULT NULL,
  `tr_total_amount` varchar(190) NOT NULL,
  `tr_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `tr_tax` double(18,2) NOT NULL DEFAULT 0.00,
  `tr_fee` double(18,2) NOT NULL DEFAULT 0.00,
  `tr_commission` double(18,2) NOT NULL DEFAULT 0.00,
  `tr_tds` double(18,2) NOT NULL DEFAULT 0.00,
  `opening_balance` varchar(190) DEFAULT NULL,
  `closing_balance` double(18,2) NOT NULL,
  `tr_date` timestamp NULL DEFAULT current_timestamp(),
  `tr_type` enum('dr','cr') NOT NULL COMMENT '0 : debit , 1 : credit',
  `tr_identifiers` varchar(190) DEFAULT NULL,
  `tr_narration` varchar(190) DEFAULT NULL,
  `tr_reference` varchar(190) DEFAULT NULL,
  `service_id` varchar(55) NOT NULL,
  `remarks` text DEFAULT NULL,
  `tr_note` text DEFAULT NULL,
  `udf1` text DEFAULT NULL,
  `udf2` text DEFAULT NULL,
  `udf3` text DEFAULT NULL,
  `udf4` text DEFAULT NULL,
  `udf5` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `refund_transactions`
--

CREATE TABLE `refund_transactions` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `order_id` varchar(190) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `account_number` bigint(20) DEFAULT NULL,
  `refund_amount` double(18,2) DEFAULT NULL,
  `transaction_amount` double(18,2) DEFAULT NULL,
  `locked_amount` double(18,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reseller_db`
--

CREATE TABLE `reseller_db` (
  `id` bigint(255) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `reseller_id` varchar(255) DEFAULT NULL,
  `created_at` datetime(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` datetime(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `status` enum('active','inactive','delete') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'super-admin', 'active', '2022-01-04 06:03:00', NULL),
(2, 'Support', 'support', 'active', '2022-01-04 06:09:39', '2022-01-04 06:09:39'),
(3, 'Sales', 'sales', 'active', '2022-01-04 07:14:00', NULL),
(4, 'Accountant', 'accountant', 'active', '2022-01-04 07:14:00', '2025-08-14 07:42:47'),
(5, 'Finance', 'finance', 'active', '2022-02-21 13:27:00', '2022-02-21 13:27:00'),
(6, 'hhh', 'hhh', 'delete', '2022-03-15 10:47:13', '2022-03-15 11:34:25'),
(7, 'AEPS Support', 'aeps-support', 'active', '2022-04-29 08:18:49', '2022-04-29 08:18:49'),
(8, 'Log Viewer', 'log', 'active', '2022-01-04 07:14:00', NULL),
(9, 'Test', 'test', 'delete', '2023-02-24 09:05:07', '2023-02-24 09:05:23'),
(10, 'Employe', 'employe', 'active', '2025-08-14 07:43:02', '2025-08-14 07:43:02'),
(11, 'Enterprise', 'enterprise', 'active', '2025-12-08 09:43:37', '2025-12-08 09:43:37'),
(12, 'Reseller', 'reseller', 'active', '2025-12-26 09:40:38', '2025-12-26 09:40:38');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `rp_payout_callbacks`
--

CREATE TABLE `rp_payout_callbacks` (
  `id` int(10) UNSIGNED NOT NULL,
  `txnid` varchar(191) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `event` varchar(190) DEFAULT NULL,
  `is_reflected` enum('0','1') NOT NULL DEFAULT '0',
  `is_refunded` enum('0','1') NOT NULL DEFAULT '0',
  `is_reversed` enum('0','1') NOT NULL DEFAULT '0',
  `process_time` varchar(190) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schemes`
--

CREATE TABLE `schemes` (
  `id` int(10) UNSIGNED NOT NULL,
  `scheme_name` varchar(190) NOT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `user_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schemes`
--

INSERT INTO `schemes` (`id`, `scheme_name`, `is_active`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Biswajit Mallik', '1', NULL, '2024-05-01 11:13:39', '2025-09-11 11:06:07'),
(3, 'Mahendra Pratap Singh', '1', NULL, '2025-06-03 09:45:40', '2025-12-11 10:56:39'),
(4, 'APPHANY TECHNOLOGIES PVT LTD', '1', NULL, '2025-06-10 12:55:10', '2025-09-09 15:13:32'),
(5, 'Kanhaiya Lal', '1', NULL, '2025-06-25 12:34:56', '2025-09-10 08:09:16'),
(7, 'TOFEG LIFESTYLE PRIVATE LIMITED', '1', NULL, '2025-10-10 07:30:11', '2025-10-10 07:30:11'),
(8, 'Testing', '1', NULL, '2025-10-15 11:11:54', '2025-10-15 11:11:54'),
(9, 'Ashish Manoi Sakhare', '1', NULL, '2025-10-31 13:00:58', '2025-10-31 13:00:58'),
(10, 'EAZYWAY BUSINESS SOLUTION', '1', NULL, '2025-11-01 11:28:11', '2026-01-05 05:06:28'),
(11, 'Deepak', '0', NULL, '2025-11-03 07:06:12', '2025-12-09 11:28:37'),
(12, 'ORANAMICS TECHNOLOGY', '0', NULL, '2025-11-04 12:23:12', '2025-11-12 11:49:21'),
(13, 'Astrech Financial', '1', NULL, '2025-11-06 12:01:59', '2025-12-11 10:56:56'),
(14, 'ORANAMICS TECHNOLOGY Pvt Ltd', '1', NULL, '2025-11-12 11:51:19', '2025-12-11 10:57:05'),
(15, 'CGPEY INT PVT LTD', '1', NULL, '2025-11-21 06:58:12', '2025-12-22 09:16:58'),
(16, 'Curiobyte IT SOLUTIIONS', '1', NULL, '2025-12-03 05:37:29', '2025-12-22 09:11:10'),
(17, 'Omprakash', '1', NULL, '2025-12-03 10:56:28', '2026-01-05 05:06:03'),
(18, 'TECHRIUS TECHNOLOGIES', '1', NULL, '2025-12-17 06:55:12', '2025-12-23 07:03:16'),
(19, 'ATANU TECHNOLOGY', '1', NULL, '2025-12-23 08:49:51', '2025-12-23 08:49:51'),
(20, 'Lakhan', '1', NULL, '2026-01-02 10:37:07', '2026-01-02 10:37:07'),
(21, 'Reseller', '1', NULL, '2026-01-12 11:37:40', '2026-01-12 11:37:40'),
(22, 'Reseller2', '1', '600', '2026-01-12 11:49:30', '2026-01-12 11:49:30'),
(23, 'BUYONIC SERVICES PRIVATE LIMITED', '1', '508', '2026-01-21 06:39:53', '2026-01-21 06:44:50'),
(24, 'QUANTAMCRAFT PRIVATE LIMITED', '1', '508', '2026-01-24 11:09:01', '2026-01-24 11:09:01'),
(25, 'Florapex Wave', '1', '508', '2026-03-26 06:17:28', '2026-03-26 06:17:28'),
(26, 'POROZE TECHNOLOGY', '1', '508', '2026-03-26 09:17:48', '2026-03-26 09:17:48'),
(27, 'Demo', '1', '508', '2026-03-28 05:28:30', '2026-03-28 06:02:44'),
(28, 'UserDemo', '1', '1', '2026-05-22 11:50:57', '2026-05-22 11:50:57');

-- --------------------------------------------------------

--
-- Table structure for table `scheme_rules`
--

CREATE TABLE `scheme_rules` (
  `id` int(10) UNSIGNED NOT NULL,
  `scheme_id` int(10) UNSIGNED NOT NULL,
  `service_id` varchar(55) NOT NULL,
  `product_id` varchar(55) NOT NULL,
  `start_value` double(10,2) DEFAULT NULL,
  `end_value` double(10,2) DEFAULT NULL,
  `type` enum('fixed','percent') NOT NULL DEFAULT 'fixed',
  `fee` double(10,2) DEFAULT NULL,
  `min_fee` double(10,2) DEFAULT NULL,
  `max_fee` double(10,2) DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `scheme_rules`
--

INSERT INTO `scheme_rules` (`id`, `scheme_id`, `service_id`, `product_id`, `start_value`, `end_value`, `type`, `fee`, `min_fee`, `max_fee`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 15.00, NULL, NULL, '1', '2024-05-01 11:13:39', '2025-09-11 11:06:07'),
(2, 1, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 0.80, NULL, NULL, '1', '2024-05-01 11:14:36', '2025-09-11 11:06:07'),
(3, 1, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 0.80, NULL, NULL, '1', '2024-05-01 11:15:39', '2025-09-11 11:06:07'),
(4, 1, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 0.80, NULL, NULL, '1', '2024-05-01 11:17:11', '2025-09-11 11:06:07'),
(5, 1, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 0.80, NULL, NULL, '1', '2024-05-01 11:19:35', '2025-09-11 11:06:07'),
(6, 3, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 10.00, NULL, NULL, '1', '2025-06-03 09:45:40', '2025-12-11 10:56:39'),
(7, 3, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.00, NULL, NULL, '1', '2025-06-03 09:45:40', '2025-12-11 10:56:39'),
(8, 3, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.00, NULL, NULL, '1', '2025-06-03 09:45:40', '2025-12-11 10:56:39'),
(9, 3, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.00, NULL, NULL, '1', '2025-06-03 09:45:40', '2025-12-11 10:56:39'),
(10, 3, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.00, NULL, NULL, '1', '2025-06-03 09:45:40', '2025-12-11 10:56:39'),
(11, 4, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 10.00, NULL, NULL, '1', '2025-06-10 12:55:10', '2025-09-09 15:13:32'),
(12, 4, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 0.80, NULL, NULL, '1', '2025-06-10 12:55:10', '2025-09-09 15:13:32'),
(13, 4, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 0.80, NULL, NULL, '1', '2025-06-10 12:55:10', '2025-09-09 15:13:32'),
(14, 4, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 0.80, NULL, NULL, '1', '2025-06-10 12:55:10', '2025-09-09 15:13:32'),
(15, 4, 'srv_1626077095', 'pr_1626077095', 1000000.00, 9999999.00, 'percent', 0.80, NULL, NULL, '1', '2025-06-10 12:55:10', '2025-09-09 15:13:32'),
(16, 5, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 25.00, NULL, NULL, '1', '2025-06-25 12:34:56', '2025-09-10 08:09:16'),
(17, 5, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 0.85, NULL, NULL, '1', '2025-06-25 12:34:56', '2025-09-10 08:09:16'),
(18, 5, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 0.85, NULL, NULL, '1', '2025-06-25 12:34:56', '2025-09-10 08:09:16'),
(19, 5, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 0.85, NULL, NULL, '1', '2025-06-25 12:34:56', '2025-09-10 08:09:16'),
(20, 5, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 0.85, NULL, NULL, '1', '2025-06-25 12:34:56', '2025-09-10 08:09:16'),
(21, 7, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 25.00, NULL, NULL, '1', '2025-10-10 07:30:11', '2025-10-10 07:30:11'),
(22, 7, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.50, NULL, NULL, '1', '2025-10-10 07:30:11', '2025-10-10 07:30:11'),
(23, 7, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.50, NULL, NULL, '1', '2025-10-10 07:30:11', '2025-10-10 07:30:11'),
(24, 7, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.50, NULL, NULL, '1', '2025-10-10 07:30:11', '2025-10-10 07:30:11'),
(25, 7, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.50, NULL, NULL, '1', '2025-10-10 07:30:11', '2025-10-10 07:30:11'),
(26, 8, 'srv_1656398681', 'pr_1656398681', 100.00, 10000000.00, 'percent', 2.70, NULL, NULL, '1', '2025-10-15 11:11:54', '2025-10-15 11:11:54'),
(27, 9, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 25.00, NULL, NULL, '1', '2025-10-31 13:00:58', '2025-10-31 13:00:58'),
(28, 9, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.50, NULL, NULL, '1', '2025-10-31 13:00:58', '2025-10-31 13:00:58'),
(29, 9, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.50, NULL, NULL, '1', '2025-10-31 13:00:58', '2025-10-31 13:00:58'),
(30, 9, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.50, NULL, NULL, '1', '2025-10-31 13:00:58', '2025-10-31 13:00:58'),
(31, 9, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.50, NULL, NULL, '1', '2025-10-31 13:00:58', '2025-10-31 13:00:58'),
(32, 10, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 6.00, NULL, NULL, '1', '2025-11-01 11:28:11', '2026-01-05 05:06:28'),
(33, 10, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.70, NULL, NULL, '1', '2025-11-01 11:28:11', '2026-01-05 05:06:28'),
(34, 10, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.70, NULL, NULL, '1', '2025-11-01 11:28:11', '2026-01-05 05:06:28'),
(35, 10, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.70, NULL, NULL, '1', '2025-11-01 11:28:11', '2026-01-05 05:06:28'),
(36, 10, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.70, NULL, NULL, '1', '2025-11-01 11:28:11', '2026-01-05 05:06:28'),
(37, 10, 'srv_162607709190', 'pr_17619963960', 301.00, 1000.00, 'percent', 5.00, NULL, NULL, '1', '2025-11-01 11:28:11', '2026-01-05 05:06:28'),
(38, 11, 'srv_162607709190', 'pr_17619963960', 100.00, 499.00, 'fixed', 9.00, NULL, NULL, '1', '2025-11-03 07:06:12', '2025-12-09 11:28:37'),
(39, 12, 'srv_162607709190', 'pr_17619963960', 1.00, 99999999.99, 'percent', 2.75, NULL, NULL, '1', '2025-11-04 12:23:12', '2025-11-12 11:49:21'),
(40, 3, 'srv_162607709190', 'pr_17619963960', 501.00, 99999999.99, 'percent', 1.70, NULL, NULL, '1', '2025-11-06 10:37:29', '2025-12-11 10:56:39'),
(41, 13, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 9.00, NULL, NULL, '1', '2025-11-06 12:01:59', '2025-12-11 10:56:56'),
(42, 13, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 12.00, NULL, NULL, '1', '2025-11-06 12:01:59', '2025-12-11 10:56:56'),
(43, 13, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.70, NULL, NULL, '1', '2025-11-06 12:01:59', '2025-12-11 10:56:56'),
(44, 13, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.70, NULL, NULL, '1', '2025-11-06 12:01:59', '2025-12-11 10:56:56'),
(45, 13, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.70, NULL, NULL, '1', '2025-11-06 12:01:59', '2025-12-11 10:56:56'),
(46, 13, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.70, NULL, NULL, '1', '2025-11-06 12:01:59', '2025-12-11 10:56:56'),
(47, 14, 'srv_162607709190', 'pr_17619963960', 301.00, 49999.99, 'percent', 3.50, NULL, NULL, '1', '2025-11-12 11:51:19', '2025-12-11 10:57:05'),
(48, 14, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 12.00, NULL, NULL, '1', '2025-11-12 11:51:19', '2025-12-11 10:57:05'),
(49, 14, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.65, NULL, NULL, '1', '2025-11-12 11:51:19', '2025-12-11 10:57:05'),
(50, 14, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.65, NULL, NULL, '1', '2025-11-12 11:51:19', '2025-12-11 10:57:05'),
(51, 14, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.65, NULL, NULL, '1', '2025-11-12 11:51:19', '2025-12-11 10:57:05'),
(52, 14, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.65, NULL, NULL, '1', '2025-11-12 11:51:19', '2025-12-11 10:57:05'),
(53, 15, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 7.00, NULL, NULL, '1', '2025-11-21 06:58:12', '2025-12-22 09:16:58'),
(54, 15, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 0.50, NULL, NULL, '1', '2025-11-21 06:58:12', '2025-12-22 09:16:58'),
(55, 15, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 0.50, NULL, NULL, '1', '2025-11-21 06:58:12', '2025-12-22 09:16:58'),
(56, 15, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 0.50, NULL, NULL, '1', '2025-11-21 06:58:12', '2025-12-22 09:16:58'),
(57, 15, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 0.50, NULL, NULL, '1', '2025-11-21 06:58:12', '2025-12-22 09:16:58'),
(58, 16, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'percent', 1.53, NULL, NULL, '1', '2025-12-03 05:37:29', '2025-12-22 09:11:10'),
(59, 16, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.53, NULL, NULL, '1', '2025-12-03 05:37:29', '2025-12-22 09:11:10'),
(60, 16, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.53, NULL, NULL, '1', '2025-12-03 05:37:29', '2025-12-22 09:11:10'),
(61, 16, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.53, NULL, NULL, '1', '2025-12-03 05:37:29', '2025-12-22 09:11:10'),
(62, 16, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.53, NULL, NULL, '1', '2025-12-03 05:37:29', '2025-12-22 09:11:10'),
(63, 16, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 9.00, NULL, NULL, '1', '2025-12-03 05:37:29', '2025-12-22 09:11:10'),
(64, 17, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 5.00, NULL, NULL, '1', '2025-12-03 10:56:28', '2026-01-05 05:06:03'),
(65, 17, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 12.00, NULL, NULL, '1', '2025-12-03 10:56:28', '2026-01-05 05:06:03'),
(66, 17, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.75, NULL, NULL, '1', '2025-12-03 10:56:28', '2026-01-05 05:06:03'),
(67, 17, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.75, NULL, NULL, '1', '2025-12-03 10:56:28', '2026-01-05 05:06:03'),
(68, 17, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.75, NULL, NULL, '1', '2025-12-03 10:56:28', '2026-01-05 05:06:03'),
(69, 17, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.75, NULL, NULL, '1', '2025-12-03 10:56:28', '2026-01-05 05:06:03'),
(70, 17, 'srv_162607709190', 'pr_17619963960', 301.00, 1000.00, 'percent', 5.00, NULL, NULL, '1', '2025-12-04 09:31:10', '2026-01-05 05:06:03'),
(71, 17, 'srv_162607709190', 'pr_17619963960', 1001.00, 10000000.00, 'percent', 4.50, NULL, NULL, '1', '2025-12-04 09:31:10', '2026-01-05 05:06:03'),
(72, 16, 'srv_162607709190', 'pr_17619963960', 301.00, 49999.00, 'percent', 3.50, NULL, NULL, '1', '2025-12-04 09:31:53', '2025-12-22 09:11:10'),
(73, 16, 'srv_162607709190', 'pr_17619963960', 50000.00, 10000000.00, 'percent', 3.50, NULL, NULL, '1', '2025-12-04 09:31:53', '2025-12-22 09:11:10'),
(74, 14, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 9.00, NULL, NULL, '1', '2025-12-04 09:32:41', '2025-12-11 10:57:05'),
(75, 14, 'srv_162607709190', 'pr_17619963960', 50000.00, 10000000.00, 'percent', 3.50, NULL, NULL, '1', '2025-12-04 09:32:41', '2025-12-11 10:57:05'),
(76, 13, 'srv_162607709190', 'pr_17619963960', 301.00, 49999.00, 'percent', 4.50, NULL, NULL, '1', '2025-12-04 09:33:31', '2025-12-11 10:56:56'),
(77, 13, 'srv_162607709190', 'pr_17619963960', 50000.00, 100000.00, 'percent', 4.50, NULL, NULL, '1', '2025-12-04 09:33:31', '2025-12-11 10:56:56'),
(78, 10, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 5.00, NULL, NULL, '1', '2025-12-04 09:34:11', '2026-01-05 05:06:28'),
(79, 10, 'srv_162607709190', 'pr_17619963960', 1001.00, 10000000.00, 'percent', 4.50, NULL, NULL, '1', '2025-12-04 09:34:11', '2026-01-05 05:06:28'),
(80, 3, 'srv_162607709190', 'pr_17619963960', 100.00, 500.00, 'fixed', 10.00, NULL, NULL, '1', '2025-12-08 06:29:56', '2025-12-11 10:56:39'),
(81, 11, 'srv_162607709190', 'pr_17619963960', 500.00, 10000000.00, 'percent', 1.80, NULL, NULL, '1', '2025-12-09 11:10:21', '2025-12-09 11:28:37'),
(82, 18, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 9.00, NULL, NULL, '1', '2025-12-17 06:55:12', '2025-12-23 07:03:16'),
(83, 18, 'srv_162607709190', 'pr_17619963960', 301.00, 49999.00, 'percent', 2.50, NULL, NULL, '1', '2025-12-17 06:55:12', '2025-12-23 07:03:16'),
(84, 18, 'srv_162607709190', 'pr_17619963960', 50000.00, 10000000.00, 'percent', 2.50, NULL, NULL, '1', '2025-12-17 06:55:12', '2025-12-23 07:03:16'),
(85, 18, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 12.00, NULL, NULL, '1', '2025-12-17 06:55:12', '2025-12-23 07:03:16'),
(86, 18, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.00, NULL, NULL, '1', '2025-12-17 06:55:12', '2025-12-23 07:03:16'),
(87, 18, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.00, NULL, NULL, '1', '2025-12-17 06:55:12', '2025-12-23 07:03:16'),
(88, 18, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.00, NULL, NULL, '1', '2025-12-17 06:55:12', '2025-12-23 07:03:16'),
(89, 18, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.00, NULL, NULL, '1', '2025-12-17 06:55:12', '2025-12-23 07:03:16'),
(90, 15, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 9.00, NULL, NULL, '1', '2025-12-22 09:16:58', '2025-12-22 09:16:58'),
(91, 15, 'srv_162607709190', 'pr_17619963960', 301.00, 49999.00, 'percent', 4.50, NULL, NULL, '1', '2025-12-22 09:16:58', '2025-12-22 09:16:58'),
(92, 15, 'srv_162607709190', 'pr_17619963960', 50000.00, 99999999.99, 'percent', 4.50, NULL, NULL, '1', '2025-12-22 09:16:58', '2025-12-22 09:16:58'),
(93, 19, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 15.00, NULL, NULL, '1', '2025-12-23 08:49:51', '2025-12-23 08:49:51'),
(94, 19, 'srv_162607709190', 'pr_17619963960', 301.00, 49999.00, 'percent', 3.00, NULL, NULL, '1', '2025-12-23 08:49:51', '2025-12-23 08:49:51'),
(95, 19, 'srv_162607709190', 'pr_17619963960', 50000.00, 10000000.00, 'percent', 3.00, NULL, NULL, '1', '2025-12-23 08:49:51', '2025-12-23 08:49:51'),
(96, 20, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 15.00, NULL, NULL, '1', '2026-01-02 10:37:07', '2026-01-02 10:37:07'),
(97, 20, 'srv_162607709190', 'pr_17619963960', 301.00, 49999.00, 'percent', 3.50, NULL, NULL, '1', '2026-01-02 10:37:07', '2026-01-02 10:37:07'),
(98, 20, 'srv_162607709190', 'pr_17619963960', 50000.00, 100000.00, 'percent', 3.50, NULL, NULL, '1', '2026-01-02 10:37:07', '2026-01-02 10:37:07'),
(99, 21, 'srv_1626077095', 'pr_1626077095', 1.00, 1111.00, 'fixed', 22.00, NULL, NULL, '1', '2026-01-12 11:37:40', '2026-01-12 11:37:40'),
(100, 22, 'srv_162607709190', 'pr_17619963960', 1.00, 11.00, 'fixed', 1.00, NULL, NULL, '1', '2026-01-12 11:49:30', '2026-01-12 11:49:30'),
(101, 23, 'srv_162607709190', 'pr_17619963960', 100.00, 300.00, 'fixed', 9.00, NULL, NULL, '1', '2026-01-21 06:39:53', '2026-01-21 06:44:50'),
(102, 23, 'srv_162607709190', 'pr_17619963960', 301.00, 49999.00, 'percent', 4.50, NULL, NULL, '1', '2026-01-21 06:39:53', '2026-01-21 06:44:50'),
(103, 23, 'srv_162607709190', 'pr_17619963960', 50000.00, 99999999.99, 'percent', 4.50, NULL, NULL, '1', '2026-01-21 06:39:53', '2026-01-21 06:44:50'),
(104, 23, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 10.00, NULL, NULL, '1', '2026-01-21 06:39:53', '2026-01-21 06:44:50'),
(105, 23, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 0.60, NULL, NULL, '1', '2026-01-21 06:39:53', '2026-01-21 06:44:50'),
(106, 23, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 0.60, NULL, NULL, '1', '2026-01-21 06:39:53', '2026-01-21 06:44:50'),
(107, 23, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 0.60, NULL, NULL, '1', '2026-01-21 06:39:53', '2026-01-21 06:44:50'),
(108, 23, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 0.60, NULL, NULL, '1', '2026-01-21 06:39:53', '2026-01-21 06:44:50'),
(109, 24, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 10.00, NULL, NULL, '1', '2026-01-24 11:09:01', '2026-01-24 11:09:01'),
(110, 24, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 0.60, NULL, NULL, '1', '2026-01-24 11:09:01', '2026-01-24 11:09:01'),
(111, 24, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 0.60, NULL, NULL, '1', '2026-01-24 11:09:01', '2026-01-24 11:09:01'),
(112, 24, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 0.60, NULL, NULL, '1', '2026-01-24 11:09:01', '2026-01-24 11:09:01'),
(113, 25, 'srv_162607709190', 'pr_17619963960', 100.00, 99999999.99, 'percent', 4.50, NULL, NULL, '1', '2026-03-26 06:17:28', '2026-03-26 06:17:28'),
(114, 25, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 12.00, NULL, NULL, '1', '2026-03-26 06:17:28', '2026-03-26 06:17:28'),
(115, 25, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.75, NULL, NULL, '1', '2026-03-26 06:17:28', '2026-03-26 06:17:28'),
(116, 25, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.75, NULL, NULL, '1', '2026-03-26 06:17:28', '2026-03-26 06:17:28'),
(117, 25, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.75, NULL, NULL, '1', '2026-03-26 06:17:28', '2026-03-26 06:17:28'),
(118, 25, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.75, NULL, NULL, '1', '2026-03-26 06:17:28', '2026-03-26 06:17:28'),
(119, 26, 'srv_162607709190', 'pr_17619963960', 100.00, 99999999.99, 'percent', 4.50, NULL, NULL, '1', '2026-03-26 09:17:48', '2026-03-26 09:17:48'),
(120, 26, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 12.00, NULL, NULL, '1', '2026-03-26 09:17:48', '2026-03-26 09:17:48'),
(121, 26, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.75, NULL, NULL, '1', '2026-03-26 09:17:48', '2026-03-26 09:17:48'),
(122, 26, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.75, NULL, NULL, '1', '2026-03-26 09:17:48', '2026-03-26 09:17:48'),
(123, 26, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.75, NULL, NULL, '1', '2026-03-26 09:17:48', '2026-03-26 09:17:48'),
(124, 26, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.75, NULL, NULL, '1', '2026-03-26 09:17:48', '2026-03-26 09:17:48'),
(125, 27, 'srv_162607709190', 'pr_17619963960', 1.00, 999.00, 'percent', 0.20, NULL, NULL, '1', '2026-03-28 05:28:30', '2026-03-28 06:02:44'),
(126, 27, 'srv_162607709190', 'pr_17619963960', 100.00, 500.00, 'fixed', 1.00, NULL, NULL, '1', '2026-03-28 05:28:30', '2026-03-28 06:02:44'),
(127, 27, 'srv_1626077095', 'pr_1626077095', 1.00, 999.00, 'fixed', 10.00, NULL, NULL, '1', '2026-03-28 05:28:30', '2026-03-28 06:02:44'),
(128, 27, 'srv_1626077095', 'pr_1626077095', 1000.00, 9999.00, 'percent', 1.00, NULL, NULL, '1', '2026-03-28 05:28:30', '2026-03-28 06:02:44'),
(129, 27, 'srv_1626077095', 'pr_1626077095', 10000.00, 99999.00, 'percent', 1.00, NULL, NULL, '1', '2026-03-28 05:28:30', '2026-03-28 06:02:44'),
(130, 27, 'srv_1626077095', 'pr_1626077095', 100000.00, 999999.00, 'percent', 1.00, NULL, NULL, '1', '2026-03-28 05:28:30', '2026-03-28 06:02:44'),
(131, 27, 'srv_1626077095', 'pr_1626077095', 1000000.00, 99999999.00, 'percent', 1.00, NULL, NULL, '1', '2026-03-28 05:28:30', '2026-03-28 06:02:44'),
(132, 28, 'srv_162607709190', 'pr_17619963960', 1.00, 999.00, 'percent', 0.20, NULL, NULL, '1', '2026-05-22 11:50:57', '2026-05-22 11:50:57'),
(133, 28, 'srv_162607709190', 'pr_17619963960', 100.00, 500.00, 'fixed', 1.00, NULL, NULL, '1', '2026-05-22 11:50:57', '2026-05-22 11:50:57');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` int(11) NOT NULL,
  `state_name` varchar(25) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `is_active` enum('1','0') NOT NULL DEFAULT '1',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `state_name`, `country_id`, `is_active`, `updated_at`) VALUES
(1, 'Andaman & Nicobar Islands', 1, '1', '2021-06-16 08:25:10'),
(2, 'Andhra Pradesh', 1, '1', '2021-06-16 08:25:10'),
(3, 'Arunachal Pradesh', 1, '1', '2021-06-16 08:25:10'),
(4, 'Assam', 1, '1', '2021-06-16 08:25:10'),
(5, 'Bihar', 1, '1', '2021-06-16 08:25:10'),
(6, 'Chandigarh', 1, '1', '2021-06-16 08:25:10'),
(7, 'Chattisgarh', 1, '1', '2021-06-16 08:25:10'),
(8, 'Dadra & Nagar Haveli', 1, '1', '2021-06-16 08:25:10'),
(9, 'Daman & Diu', 1, '1', '2021-06-16 08:25:10'),
(10, 'Delhi', 1, '1', '2021-06-16 08:25:10'),
(11, 'Goa', 1, '1', '2021-06-16 08:25:10'),
(12, 'Gujarat', 1, '1', '2021-06-16 08:25:10'),
(13, 'Haryana', 1, '1', '2021-06-16 08:25:10'),
(14, 'Himachal Pradesh', 1, '1', '2021-06-16 08:25:10'),
(15, 'Jammu & Kashmir', 1, '1', '2021-06-16 08:25:10'),
(16, 'Jharkhand', 1, '1', '2021-06-16 08:25:10'),
(17, 'Karnataka', 1, '1', '2021-06-16 08:25:10'),
(18, 'Kerala', 1, '1', '2021-06-16 08:25:10'),
(19, 'Lakshadweep', 1, '1', '2021-06-16 08:25:10'),
(20, 'Madhya Pradesh', 1, '1', '2021-06-16 08:25:10'),
(21, 'Maharashtra', 1, '1', '2021-06-16 08:25:10'),
(22, 'Manipur', 1, '1', '2021-06-16 08:25:10'),
(23, 'Meghalaya', 1, '1', '2021-06-16 08:25:10'),
(24, 'Mizoram', 1, '1', '2021-06-16 08:25:10'),
(25, 'Nagaland', 1, '1', '2021-06-16 08:25:10'),
(26, 'Odisha', 1, '1', '2021-06-16 08:25:10'),
(27, 'Poducherry', 1, '1', '2021-06-16 08:25:10'),
(28, 'Punjab', 1, '1', '2021-06-16 08:25:10'),
(29, 'Rajasthan', 1, '1', '2021-06-16 08:25:10'),
(30, 'Sikkim', 1, '1', '2021-06-16 08:25:10'),
(31, 'Tamil Nadu', 1, '1', '2021-06-16 08:25:10'),
(32, 'Telangana', 1, '1', '2021-06-16 08:25:10'),
(33, 'Tripura', 1, '1', '2021-06-16 08:25:10'),
(34, 'Uttar Pradesh', 1, '1', '2021-06-16 08:25:10'),
(35, 'Uttarakhand', 1, '1', '2021-06-16 08:25:10'),
(36, 'West Bengal', 1, '1', '2021-06-16 08:25:10');

-- --------------------------------------------------------

--
-- Table structure for table `system_day_books`
--

CREATE TABLE `system_day_books` (
  `id` int(11) NOT NULL,
  `rbi_account` bigint(20) NOT NULL DEFAULT 0,
  `rbi_account_amount` double NOT NULL DEFAULT 0,
  `fee_account` bigint(20) NOT NULL DEFAULT 0,
  `fee_account_amount` double NOT NULL DEFAULT 0,
  `tax_account` bigint(20) NOT NULL DEFAULT 0,
  `tax_account_amount` double NOT NULL DEFAULT 0,
  `van_in` double NOT NULL DEFAULT 0,
  `van_tax` double NOT NULL DEFAULT 0,
  `van_fee` double NOT NULL DEFAULT 0,
  `upi_in` double NOT NULL DEFAULT 0,
  `upi_fee` double NOT NULL,
  `upi_tax` double NOT NULL,
  `smart_collect_vpa` double NOT NULL,
  `smart_collect_vpa_fee` double NOT NULL,
  `smart_collect_vpa_tax` double NOT NULL,
  `upi_collect_in` double NOT NULL DEFAULT 0,
  `order_processed_count` bigint(20) NOT NULL DEFAULT 0,
  `order_processed_amount` double NOT NULL DEFAULT 0,
  `order_failed_count` bigint(20) NOT NULL DEFAULT 0,
  `order_failed_amount` double NOT NULL DEFAULT 0,
  `order_processing_count` bigint(20) NOT NULL DEFAULT 0,
  `order_processing_amount` double NOT NULL DEFAULT 0,
  `order_queued_count` double NOT NULL DEFAULT 0,
  `order_queued_amount` double NOT NULL DEFAULT 0,
  `order_cancelled_count` double NOT NULL DEFAULT 0,
  `order_cancelled_amount` double NOT NULL DEFAULT 0,
  `order_reversed_count` double NOT NULL DEFAULT 0,
  `order_reversed_amount` double NOT NULL DEFAULT 0,
  `total_payout_amount` double NOT NULL,
  `total_order_tax` double NOT NULL DEFAULT 0,
  `total_order_fee` double NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) NOT NULL,
  `trans_id` varchar(190) DEFAULT NULL,
  `txn_id` varchar(190) DEFAULT NULL,
  `txn_ref_id` varchar(190) DEFAULT NULL,
  `account_number` varchar(55) DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `order_id` varchar(190) DEFAULT NULL,
  `tr_total_amount` varchar(100) DEFAULT NULL,
  `tr_amount` double(18,2) NOT NULL,
  `tr_fee` double(18,2) DEFAULT NULL,
  `tr_commission` double(18,2) NOT NULL DEFAULT 0.00,
  `tr_tds` double(18,2) NOT NULL DEFAULT 0.00,
  `tr_tax` double(18,2) DEFAULT NULL,
  `tr_date` timestamp NULL DEFAULT current_timestamp(),
  `tr_type` enum('dr','cr') NOT NULL,
  `tr_identifiers` varchar(190) DEFAULT NULL,
  `service_id` varchar(55) DEFAULT NULL,
  `opening_balance` double(18,2) DEFAULT NULL,
  `closing_balance` double(18,2) DEFAULT NULL,
  `tr_narration` text DEFAULT NULL,
  `tr_reference` varchar(190) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `udf1` varchar(190) DEFAULT NULL,
  `udf2` varchar(190) DEFAULT NULL,
  `udf3` varchar(190) DEFAULT NULL,
  `udf4` varchar(190) DEFAULT NULL,
  `fee_rate` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction_history`
--

CREATE TABLE `transaction_history` (
  `id` bigint(20) NOT NULL,
  `transaction_id` bigint(20) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` varchar(190) DEFAULT NULL,
  `type` enum('create_order','status_check') NOT NULL DEFAULT 'create_order',
  `header` text NOT NULL,
  `request` text NOT NULL,
  `response` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transfer_data`
--

CREATE TABLE `transfer_data` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `transaction_type` enum('transfer','return') NOT NULL,
  `amount` float(18,2) NOT NULL,
  `service_id` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `utr` varchar(190) NOT NULL,
  `bank_reference` varchar(190) DEFAULT NULL,
  `remark` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `upi_callbacks`
--

CREATE TABLE `upi_callbacks` (
  `id` bigint(20) NOT NULL,
  `root_type` varchar(25) DEFAULT NULL,
  `batch_id` varchar(55) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `payee_vpa` varchar(190) NOT NULL,
  `amount` double(18,2) NOT NULL,
  `fee` double(18,2) DEFAULT NULL,
  `tax` double(18,2) DEFAULT NULL,
  `cr_amount` double(18,2) DEFAULT NULL,
  `fee_rate` varchar(25) DEFAULT NULL,
  `txn_note` varchar(190) NOT NULL,
  `description` varchar(190) NOT NULL,
  `type` varchar(190) NOT NULL,
  `npci_txn_id` varchar(190) NOT NULL,
  `original_order_id` varchar(190) NOT NULL,
  `merchant_txn_ref_id` varchar(190) NOT NULL,
  `bank_txn_id` varchar(190) NOT NULL,
  `code` varchar(190) NOT NULL,
  `response_code` varchar(190) NOT NULL,
  `customer_ref_id` varchar(190) NOT NULL,
  `payer_vpa` varchar(190) NOT NULL,
  `payer_acc_name` varchar(190) NOT NULL,
  `payer_mobile` varchar(190) NOT NULL,
  `payer_acc_no` varchar(190) NOT NULL,
  `payer_ifsc` varchar(190) NOT NULL,
  `txn_date` varchar(190) NOT NULL,
  `is_webhook_sent` enum('0','1') NOT NULL DEFAULT '0',
  `webhook_sent_at` timestamp NULL DEFAULT NULL,
  `is_trn_credited` enum('0','1') NOT NULL DEFAULT '0',
  `process_time` varchar(190) DEFAULT NULL,
  `trn_credited_at` timestamp NULL DEFAULT NULL,
  `txn_id` varchar(100) DEFAULT NULL,
  `is_trn_disputed` enum('0','1') NOT NULL DEFAULT '0',
  `trn_disputed_at` datetime DEFAULT NULL,
  `is_trn_settle` enum('0','1','2') NOT NULL DEFAULT '0',
  `trn_settled_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `upi_collects`
--

CREATE TABLE `upi_collects` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `customer_ref_id` varchar(122) DEFAULT NULL,
  `merchant_txn_ref_id` varchar(190) DEFAULT NULL,
  `bank_txn_id` varchar(190) DEFAULT NULL,
  `original_order_id` varchar(30) DEFAULT NULL,
  `amount` varchar(190) NOT NULL,
  `resp_code` varchar(190) DEFAULT NULL,
  `description` varchar(190) DEFAULT NULL,
  `payee_vpa` varchar(166) DEFAULT NULL,
  `txn_id` varchar(166) DEFAULT NULL,
  `payer_vpa` varchar(141) DEFAULT NULL,
  `upi_txn_id` varchar(35) DEFAULT NULL,
  `txn_note` varchar(190) DEFAULT NULL,
  `status` varchar(71) NOT NULL,
  `resp_status` varchar(222) NOT NULL,
  `npci_txn_id` varchar(190) DEFAULT NULL,
  `payer_acc_name` varchar(190) DEFAULT NULL,
  `payer_mobile` varchar(190) DEFAULT NULL,
  `payer_acc_no` varchar(190) DEFAULT NULL,
  `payer_ifsc` varchar(190) DEFAULT NULL,
  `code` varchar(190) DEFAULT NULL,
  `txn_date` varchar(190) DEFAULT NULL,
  `type` varchar(190) DEFAULT NULL,
  `is_webhook_sent` enum('0','1') DEFAULT '0',
  `webhook_sent_at` timestamp NULL DEFAULT NULL,
  `is_trn_credited` enum('0','1') DEFAULT '0',
  `trn_credited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `upi_merchants`
--

CREATE TABLE `upi_merchants` (
  `id` bigint(20) NOT NULL,
  `root_type` varchar(25) DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `merchant_business_name` varchar(190) NOT NULL,
  `merchant_virtual_address` varchar(190) NOT NULL,
  `request_url` varchar(190) DEFAULT NULL,
  `pan_no` varchar(55) DEFAULT NULL,
  `contact_email` varchar(190) DEFAULT NULL,
  `gstn` varchar(55) DEFAULT NULL,
  `merchant_business_type` varchar(55) DEFAULT NULL,
  `per_day_txn_count` varchar(55) DEFAULT NULL,
  `per_day_txn_lmt` varchar(55) DEFAULT NULL,
  `per_day_txn_amt` varchar(55) DEFAULT NULL,
  `mobile` varchar(55) DEFAULT NULL,
  `address` varchar(190) DEFAULT NULL,
  `state` varchar(55) DEFAULT NULL,
  `city` varchar(55) DEFAULT NULL,
  `pin_code` varchar(55) DEFAULT NULL,
  `sub_merchant_id` varchar(190) DEFAULT NULL,
  `merchant_txn_ref_id` varchar(190) DEFAULT NULL,
  `mcc` varchar(55) DEFAULT NULL,
  `allowed_vpa` varchar(500) DEFAULT NULL,
  `allowed_bank` varchar(190) DEFAULT NULL,
  `request_id` varchar(190) DEFAULT NULL,
  `tpv_status` enum('0','1') NOT NULL DEFAULT '0',
  `is_fee_charged` enum('0','1') NOT NULL DEFAULT '0',
  `fee_charged_at` datetime DEFAULT NULL,
  `process_time` varchar(190) DEFAULT NULL,
  `crt_date` varchar(190) DEFAULT NULL,
  `is_active` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `upi_reverse_transactions`
--

CREATE TABLE `upi_reverse_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `root_type` varchar(25) DEFAULT NULL,
  `order_no` varchar(50) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `payee_vpa` varchar(190) NOT NULL,
  `amount` double(18,2) NOT NULL,
  `txn_note` varchar(190) NOT NULL,
  `description` varchar(190) NOT NULL,
  `type` varchar(190) NOT NULL,
  `npci_txn_id` varchar(190) NOT NULL,
  `original_order_id` varchar(190) NOT NULL,
  `merchant_txn_ref_id` varchar(190) NOT NULL,
  `bank_txn_id` varchar(190) NOT NULL,
  `code` varchar(190) NOT NULL,
  `response_code` varchar(190) NOT NULL,
  `customer_ref_id` varchar(190) NOT NULL,
  `payer_vpa` varchar(190) NOT NULL,
  `payer_acc_name` varchar(190) NOT NULL,
  `payer_mobile` varchar(190) NOT NULL,
  `payer_acc_no` varchar(190) NOT NULL,
  `payer_ifsc` varchar(190) NOT NULL,
  `txn_date` varchar(190) NOT NULL,
  `txn_id` varchar(100) DEFAULT NULL,
  `status` varchar(25) DEFAULT NULL,
  `is_trn_reversed` enum('0','1','2') NOT NULL DEFAULT '0',
  `trn_reversed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `upi_verify_requests`
--

CREATE TABLE `upi_verify_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `root_type` varchar(50) DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `request_id` varchar(190) DEFAULT NULL,
  `vpa` varchar(190) DEFAULT NULL,
  `udf1` varchar(190) DEFAULT NULL,
  `udf2` varchar(190) DEFAULT NULL,
  `udf3` varchar(190) DEFAULT NULL,
  `udf4` varchar(190) DEFAULT NULL,
  `process_time` varchar(190) DEFAULT NULL,
  `is_fee_charged` enum('0','1') NOT NULL DEFAULT '0',
  `fee_charged_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `webhook_url` varchar(255) DEFAULT NULL,
  `payin_webhook_url` varchar(255) DEFAULT NULL,
  `mobile` varchar(190) DEFAULT NULL,
  `avatar` varchar(190) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `last_login_at` varchar(255) DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `account_number` bigint(20) DEFAULT NULL,
  `locked_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `transaction_amount` double(18,2) NOT NULL DEFAULT 0.00,
  `remember_token` varchar(100) DEFAULT NULL,
  `is_admin` enum('0','1','2') NOT NULL,
  `is_theme_change` enum('0','1') NOT NULL DEFAULT '0',
  `otp` varchar(190) DEFAULT NULL,
  `otp_sent_at` varchar(190) DEFAULT NULL,
  `is_active` enum('1','0','2','3','4') NOT NULL DEFAULT '0',
  `signup_status` enum('0','1','2','3','4','5','10') NOT NULL DEFAULT '1',
  `is_profile_updated` enum('0','1') NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payin_switch` varchar(255) DEFAULT NULL,
  `paying_wallet_amount` varchar(255) DEFAULT NULL,
  `settlement_hold_percent` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `webhook_url`, `payin_webhook_url`, `mobile`, `avatar`, `email_verified_at`, `last_login_at`, `password`, `account_number`, `locked_amount`, `transaction_amount`, `remember_token`, `is_admin`, `is_theme_change`, `otp`, `otp_sent_at`, `is_active`, `signup_status`, `is_profile_updated`, `created_at`, `updated_at`, `payin_switch`, `paying_wallet_amount`, `settlement_hold_percent`) VALUES
(1, 'RedWell', 'admin.redwell@gmail.com', NULL, NULL, '9876543210', NULL, NULL, '2026-05-23 10:04:10', '$2y$10$aiAE9PemfJ4XfuVl3gXWKOgXR9vpAQxx0bBTpMlZ2sQ1ZUx6AOg6W', NULL, 0.00, 0.00, 'OeeLdSenOfeap8PbvZOOmzJ5vOJt7hazDr79f96ChDjG8VPEguxHr9If3SgX', '1', '0', NULL, NULL, '1', '1', '1', NULL, '2026-05-06 15:36:11', NULL, NULL, 0),
(2, 'Users', 'users.redwell@gmail.com', NULL, NULL, '9876543208', NULL, NULL, '2026-05-23 09:59:20', '$2y$10$aiAE9PemfJ4XfuVl3gXWKOgXR9vpAQxx0bBTpMlZ2sQ1ZUx6AOg6W', NULL, 0.00, 0.00, NULL, '0', '0', NULL, NULL, '1', '1', '1', '2026-04-25 17:27:45', '2026-05-06 12:07:46', NULL, '0', 0),
(3, 'Sneha', 'sneha.singh@connectpe.in', NULL, NULL, NULL, NULL, NULL, '2026-04-25 17:41:25', '$2y$10$ws0WwGer6nQqTV4KdbKhEu/kClKkB5O2ZBTWnap2mRPXbtTo0hm6a', NULL, 0.00, 0.00, NULL, '0', '0', NULL, NULL, '0', '1', '0', '2026-04-25 17:41:25', '2026-04-25 17:41:25', NULL, NULL, 0),
(4, 'Test', 'test@gmail.com', NULL, NULL, NULL, NULL, NULL, '2026-05-06 11:56:57', '$2y$10$xQytykQNmilE11LctZ5dXuPvJ3f0wIgmiNPjRKZ9JX0q8eKo8VBQ6', NULL, 0.00, 0.00, NULL, '0', '0', NULL, NULL, '0', '1', '0', '2026-05-06 11:56:57', '2026-05-06 11:56:57', NULL, NULL, 0),
(5, 'Avrotide Solutions Private Limited', 'avrotidesolutions@gmail.com', NULL, NULL, NULL, NULL, NULL, '2026-05-23 10:02:12', '$2y$10$a19sxpzPjNskAh100tbuJ.jt3Nm4MCK77XkIiGdBCJNF7EB2f.s4C', NULL, 0.00, 0.00, '3zuH6a6GcO2HbxZWV9CpUr6f42nY61ObY5T8OcxszHHX3s3IhBRGxUiAG9uF', '0', '0', NULL, NULL, '1', '1', '0', '2026-05-22 17:19:54', '2026-05-23 10:04:31', NULL, NULL, 0),
(6, 'ASTRECH FINANCIAL CONSULTANT PRIVATE LIMITED', 'askpayecommerce@gmail.com', NULL, NULL, NULL, NULL, NULL, '2026-05-23 09:55:15', '$2y$10$ontvZC0gNGMuIEJ23ad2de06LUaThuRlXnw5v4Hy1ZCwK4DrJ8cFm', NULL, 0.00, 0.00, NULL, '0', '0', NULL, NULL, '0', '1', '0', '2026-05-22 18:29:28', '2026-05-22 18:29:28', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users_permissions`
--

CREATE TABLE `users_permissions` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users_roles`
--

CREATE TABLE `users_roles` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users_roles`
--

INSERT INTO `users_roles` (`user_id`, `role_id`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_api_logs`
--

CREATE TABLE `user_api_logs` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `service` varchar(244) DEFAULT NULL,
  `method` varchar(244) DEFAULT NULL,
  `url` varchar(1024) DEFAULT NULL,
  `request` longtext DEFAULT NULL,
  `response` longtext DEFAULT NULL,
  `ip` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_api_requests`
--

CREATE TABLE `user_api_requests` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `api_id` int(11) NOT NULL,
  `payment` decimal(10,2) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `usecase` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_bank_infos`
--

CREATE TABLE `user_bank_infos` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `beneficiary_name` varchar(190) DEFAULT NULL,
  `account_number` varchar(190) DEFAULT NULL,
  `ifsc` varchar(190) DEFAULT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '0',
  `is_verified` enum('0','1') NOT NULL DEFAULT '0',
  `is_primary` enum('0','1') NOT NULL DEFAULT '0',
  `request_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_bank_infos`
--

INSERT INTO `user_bank_infos` (`id`, `user_id`, `beneficiary_name`, `account_number`, `ifsc`, `is_active`, `is_verified`, `is_primary`, `request_number`, `created_at`, `updated_at`) VALUES
(1, 2, 'Rohit Verma', '687218210004207', 'BKID0006872', '1', '0', '1', NULL, '2026-05-06 12:10:54', '2026-05-06 16:05:10'),
(2, 5, 'AVROTIDE SOLUTIONS PRIVATE LIMITED', '10255003620', 'IDFB0021252', '1', '0', '1', NULL, '2026-05-22 18:21:01', '2026-05-22 18:21:01');

-- --------------------------------------------------------

--
-- Table structure for table `user_config`
--

CREATE TABLE `user_config` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `api_integration_id` varchar(190) DEFAULT NULL,
  `web_integration_id` varchar(190) DEFAULT NULL,
  `is_payout_reversal` enum('0','1') NOT NULL DEFAULT '1',
  `scheme_id` int(10) UNSIGNED DEFAULT NULL,
  `user_salt` varchar(250) DEFAULT NULL,
  `load_money_request` enum('0','1') NOT NULL DEFAULT '0',
  `upi_stack_callbacks` varchar(190) DEFAULT 'fpay,ibl',
  `smart_collect_callbacks` varchar(190) DEFAULT 'van,upi',
  `upi_stack_settlements` varchar(190) DEFAULT 'fpay,ibl',
  `upi_stack_settlement_frequency` enum('daily','hourly') DEFAULT 'hourly',
  `va_callbacks` varchar(55) NOT NULL DEFAULT 'ibl_tpv',
  `va_settlements` varchar(150) NOT NULL DEFAULT 'ibl_tpv',
  `va_settlement_frequency` enum('daily','hourly') NOT NULL DEFAULT 'hourly',
  `upi_stack_vpa_limit` varchar(190) DEFAULT NULL,
  `smart_collect_settlements` varchar(190) DEFAULT 'van,upi',
  `smart_collect_apis` varchar(190) DEFAULT NULL,
  `smart_collect_vpa_van_limit` varchar(100) DEFAULT NULL,
  `api_key_limit` int(11) NOT NULL DEFAULT 5,
  `is_bbps_enable` enum('0','1') DEFAULT '0',
  `is_sdk_enable` enum('0','1') NOT NULL DEFAULT '0',
  `is_matm_enable` enum('0','1') NOT NULL,
  `threshold` double(18,2) NOT NULL DEFAULT 0.00,
  `is_auto_settlement` enum('0','1') NOT NULL DEFAULT '0',
  `is_paying_api_enable` enum('0','1') NOT NULL DEFAULT '0',
  `is_internal_transfer_enable` enum('0','1') NOT NULL DEFAULT '1',
  `app_id` varchar(190) DEFAULT NULL,
  `app_secret` varchar(190) DEFAULT NULL,
  `app_cred_created_at` varchar(190) DEFAULT NULL,
  `matm_app_id` varchar(190) DEFAULT NULL,
  `matm_app_secret` varchar(190) DEFAULT NULL,
  `matm_app_cred_created_at` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_config`
--

INSERT INTO `user_config` (`id`, `user_id`, `api_integration_id`, `web_integration_id`, `is_payout_reversal`, `scheme_id`, `user_salt`, `load_money_request`, `upi_stack_callbacks`, `smart_collect_callbacks`, `upi_stack_settlements`, `upi_stack_settlement_frequency`, `va_callbacks`, `va_settlements`, `va_settlement_frequency`, `upi_stack_vpa_limit`, `smart_collect_settlements`, `smart_collect_apis`, `smart_collect_vpa_van_limit`, `api_key_limit`, `is_bbps_enable`, `is_sdk_enable`, `is_matm_enable`, `threshold`, `is_auto_settlement`, `is_paying_api_enable`, `is_internal_transfer_enable`, `app_id`, `app_secret`, `app_cred_created_at`, `matm_app_id`, `matm_app_secret`, `matm_app_cred_created_at`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, NULL, '1', 28, 'MjQ5ZWUyNTE3NDM3ODcwMjQzMjAyMjI1MDQz', '1', 'fpay,ibl', 'van,upi', 'fpay,ibl', 'hourly', 'ibl_tpv', 'ibl_tpv', 'hourly', NULL, 'van,upi', NULL, NULL, 5, '0', '0', '0', 0.00, '1', '0', '1', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-06 12:22:53', '2026-05-22 11:51:21'),
(2, 5, NULL, NULL, '1', NULL, 'NGNjNTUyNzM0ODM5MjgxMjY2Nzk0NDI5NDE2', '1', 'fpay,ibl', 'van,upi', 'fpay,ibl', 'hourly', 'ibl_tpv', 'ibl_tpv', 'hourly', NULL, 'van,upi', NULL, NULL, 5, '0', '0', '0', 0.00, '1', '0', '1', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-22 20:19:57', '2026-05-23 10:06:08');

-- --------------------------------------------------------

--
-- Table structure for table `user_integrations`
--

CREATE TABLE `user_integrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `integration_id` int(11) NOT NULL,
  `access_status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` bigint(255) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_services`
--

CREATE TABLE `user_services` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `service_account_number` bigint(20) DEFAULT NULL,
  `locked_amount` double(18,2) DEFAULT NULL,
  `transaction_amount` double(18,2) DEFAULT NULL,
  `is_web_enable` enum('0','1') NOT NULL DEFAULT '0',
  `is_api_enable` enum('0','1') NOT NULL DEFAULT '0',
  `is_paying_api_enable` enum('0','1','2') NOT NULL DEFAULT '0',
  `web_value` varchar(190) DEFAULT NULL,
  `api_value` varchar(190) DEFAULT NULL,
  `is_active` enum('0','1','2') NOT NULL DEFAULT '1',
  `is_available_balance` enum('0','1') NOT NULL DEFAULT '1',
  `activation_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_services`
--

INSERT INTO `user_services` (`id`, `user_id`, `service_id`, `service_account_number`, `locked_amount`, `transaction_amount`, `is_web_enable`, `is_api_enable`, `is_paying_api_enable`, `web_value`, `api_value`, `is_active`, `is_available_balance`, `activation_date`, `created_at`, `updated_at`) VALUES
(1, 2, 'srv_1626077095', 100000000001, 0.00, 0.00, '1', '1', '0', NULL, 'imps,neft', '1', '1', '2026-05-06 12:38:01', '2026-05-06 12:22:53', '2026-05-20 07:42:25'),
(2, 2, 'srv_162607709190', NULL, 0.00, 0.00, '1', '1', '1', NULL, NULL, '1', '1', '2026-05-06 12:38:00', '2026-05-06 12:23:07', '2026-05-22 16:40:25'),
(3, 2, 'srv_1656398681', NULL, 0.00, 0.00, '0', '0', '0', NULL, NULL, '0', '1', NULL, '2026-05-22 17:13:01', '2026-05-22 17:13:01'),
(4, 5, 'srv_162607709190', NULL, 0.00, 0.00, '1', '1', '1', NULL, NULL, '1', '1', '2026-05-23 10:05:20', '2026-05-22 20:19:57', '2026-05-23 10:05:49');

-- --------------------------------------------------------

--
-- Table structure for table `user_settlements`
--

CREATE TABLE `user_settlements` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) DEFAULT 1,
  `settlement_ref_id` varchar(190) DEFAULT NULL,
  `mode` enum('imps','rtgs') DEFAULT NULL,
  `amount` double(18,2) DEFAULT NULL,
  `fee` double DEFAULT NULL,
  `tax` double DEFAULT NULL,
  `account_number` varchar(190) DEFAULT NULL,
  `account_ifsc` varchar(190) DEFAULT NULL,
  `beneficiary_name` varchar(190) DEFAULT NULL,
  `status` enum('hold','initiate','processing','processed','failed') NOT NULL DEFAULT 'initiate',
  `is_balance_debited` enum('0','1') NOT NULL DEFAULT '0',
  `from_wallet` varchar(190) DEFAULT NULL,
  `to_wallet` varchar(190) DEFAULT NULL,
  `net_amount` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_settlement_logs`
--

CREATE TABLE `user_settlement_logs` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `settlement_ref_id` varchar(190) DEFAULT NULL,
  `settlement_txn_id` varchar(190) DEFAULT NULL,
  `payout_ref_id` varchar(190) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `integration_id` varchar(190) DEFAULT NULL,
  `amount` double(18,2) DEFAULT NULL,
  `mode` enum('IMPS','NEFT') DEFAULT NULL,
  `status` enum('hold','initiate','processing','processed','failed') NOT NULL DEFAULT 'processing',
  `status_code` varchar(55) DEFAULT NULL,
  `status_response` varchar(190) DEFAULT NULL,
  `bank_reference` varchar(190) DEFAULT NULL,
  `failed_message` varchar(190) DEFAULT NULL,
  `cron_status` enum('0','1','2') NOT NULL,
  `is_api_call` enum('0','1') NOT NULL DEFAULT '0',
  `cron_date` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `txt_1` varchar(190) DEFAULT NULL,
  `txt_2` varchar(190) DEFAULT NULL,
  `txt_3` varchar(190) DEFAULT NULL,
  `udf1` varchar(190) DEFAULT NULL,
  `udf2` varchar(190) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_van_accounts`
--

CREATE TABLE `user_van_accounts` (
  `id` int(10) UNSIGNED NOT NULL,
  `root_type` varchar(50) DEFAULT NULL,
  `bank_name` varchar(200) DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `customer_id` varchar(100) DEFAULT NULL,
  `account_holder_name` varchar(100) DEFAULT NULL,
  `account_number_prefix` varchar(50) DEFAULT NULL,
  `account_id` varchar(100) NOT NULL,
  `account_number` varchar(100) DEFAULT NULL,
  `ifsc` varchar(50) DEFAULT NULL,
  `vpa_address` varchar(100) DEFAULT NULL,
  `authorized_remitters` text DEFAULT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `kyc_status` enum('0','1','2','3') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_video_kyc`
--

CREATE TABLE `user_video_kyc` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kyc_text` varchar(500) DEFAULT NULL,
  `video_path` varchar(150) DEFAULT NULL,
  `status` enum('0','1','2') NOT NULL DEFAULT '0' COMMENT '0 = pending,\r\n1 = success,\r\n2 = rejected',
  `longitude` varchar(100) DEFAULT NULL,
  `latitude` varchar(100) DEFAULT NULL,
  `remarks` varchar(250) DEFAULT NULL,
  `status_changed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `status_changed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `validations`
--

CREATE TABLE `validations` (
  `id` int(11) NOT NULL,
  `root_type` char(2) DEFAULT '1',
  `group_id` varchar(190) DEFAULT NULL,
  `client_ref_id` varchar(55) DEFAULT NULL,
  `order_ref_id` varchar(190) DEFAULT NULL,
  `product_id` varchar(190) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fee` double(18,2) DEFAULT NULL,
  `tax` double(18,2) DEFAULT NULL,
  `service_id` varchar(190) DEFAULT NULL,
  `request_id` text DEFAULT NULL,
  `param_1` varchar(190) DEFAULT NULL,
  `param_2` varchar(190) DEFAULT NULL,
  `query_status` enum('success','failed') DEFAULT NULL,
  `type` enum('pan','aadhaar','bank','ifsc','upi','aadhaar_lite','ocr_pan','ocr_aadhaar','ocr_cheque') DEFAULT NULL,
  `status` enum('queued','pending','failed','success','reject') NOT NULL DEFAULT 'queued',
  `previous_id` bigint(20) UNSIGNED DEFAULT NULL,
  `response` text DEFAULT NULL,
  `failed_message` varchar(190) DEFAULT NULL,
  `margin` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `validation_suite`
--

CREATE TABLE `validation_suite` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `root_type` varchar(50) DEFAULT NULL,
  `validation_type` varchar(50) DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `request_id` varchar(50) DEFAULT NULL,
  `bank_txn_id` varchar(50) DEFAULT NULL,
  `status` varchar(25) DEFAULT NULL,
  `vpa` varchar(100) DEFAULT NULL,
  `bank_number` varchar(50) DEFAULT NULL,
  `ifsc` varchar(25) DEFAULT NULL,
  `name_at_bank` varchar(100) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `is_fee_charged` enum('0','1') NOT NULL DEFAULT '0',
  `fee_charged_at` timestamp NULL DEFAULT NULL,
  `fee` float(10,2) DEFAULT NULL,
  `tax` float(10,2) DEFAULT NULL,
  `fee_rate` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `van_txn_logs`
--

CREATE TABLE `van_txn_logs` (
  `id` bigint(20) NOT NULL,
  `type` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0= REJECTED, 1= SETTLED',
  `reason` varchar(190) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `v_acc_id` varchar(50) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `remitter_acc` varchar(50) DEFAULT NULL,
  `amount` double(18,2) DEFAULT NULL,
  `utr` varchar(190) DEFAULT NULL,
  `transfer_time` timestamp NULL DEFAULT NULL,
  `txn_id` varchar(190) DEFAULT NULL,
  `settlement_amount` double(18,2) DEFAULT NULL,
  `settle_count` varchar(190) DEFAULT NULL,
  `adjustment` double(18,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `webhooks`
--

CREATE TABLE `webhooks` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `webhook_url` varchar(190) DEFAULT NULL,
  `secret` varchar(190) DEFAULT NULL,
  `payin_webhook_url` varchar(255) DEFAULT NULL,
  `payin_secret` varchar(255) DEFAULT NULL,
  `header_key` varchar(190) DEFAULT NULL,
  `header_value` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `webhooks`
--

INSERT INTO `webhooks` (`id`, `user_id`, `webhook_url`, `secret`, `payin_webhook_url`, `payin_secret`, `header_key`, `header_value`, `created_at`, `updated_at`) VALUES
(1, 2, 'https://tejopay.com/user/profile', '12345678', 'https://tejopay.com/user/profile', '12345678', 'Test Key', '12345', '2026-05-06 12:24:52', '2026-05-07 14:17:56');

-- --------------------------------------------------------

--
-- Table structure for table `webhook_logs`
--

CREATE TABLE `webhook_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(190) DEFAULT NULL,
  `httpVerb` varchar(500) DEFAULT NULL,
  `webhookUrl` varchar(500) DEFAULT NULL,
  `payload` text DEFAULT NULL,
  `headers` varchar(500) DEFAULT NULL,
  `meta` varchar(500) DEFAULT NULL,
  `tags` varchar(500) DEFAULT NULL,
  `attempt` varchar(500) DEFAULT NULL,
  `response` varchar(500) DEFAULT NULL,
  `errorType` varchar(500) DEFAULT NULL,
  `errorMessage` text DEFAULT NULL,
  `transferStats` varchar(500) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `web_agents`
--

CREATE TABLE `web_agents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `web_agent_tokens`
--

CREATE TABLE `web_agent_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `agent_id` bigint(20) NOT NULL,
  `agent_log_id` bigint(20) UNSIGNED DEFAULT NULL,
  `token` varchar(90) DEFAULT NULL,
  `expire_at` varchar(25) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `web_auth`
--

CREATE TABLE `web_auth` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token` text DEFAULT NULL,
  `agent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `type` enum('offer','pan') NOT NULL,
  `session_start` timestamp NULL DEFAULT NULL,
  `session_end` timestamp NULL DEFAULT NULL,
  `ip` varchar(55) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_managers`
--
ALTER TABLE `account_managers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `acc_validation_logs`
--
ALTER TABLE `acc_validation_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_sessions`
--
ALTER TABLE `admin_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_sessions_user_id_foreign` (`user_id`);

--
-- Indexes for table `aeps_callbacks`
--
ALTER TABLE `aeps_callbacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_ref_Id` (`client_ref_Id`);

--
-- Indexes for table `aeps_commissions`
--
ALTER TABLE `aeps_commissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `aeps_transactions`
--
ALTER TABLE `aeps_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `client_ref_id` (`client_ref_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `rrn` (`rrn`);

--
-- Indexes for table `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `merchant_code` (`merchant_code`),
  ADD UNIQUE KEY `user_id_aadhar_number_pan_no` (`user_id`,`aadhar_number`,`pan_no`);

--
-- Indexes for table `apilogs`
--
ALTER TABLE `apilogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `txnid` (`txnid`);

--
-- Indexes for table `banks`
--
ALTER TABLE `banks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `iin` (`iin`);

--
-- Indexes for table `bank_ifsc_infos`
--
ALTER TABLE `bank_ifsc_infos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ifsc` (`ifsc`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `blog_post_categories`
--
ALTER TABLE `blog_post_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_post_id` (`blog_post_id`,`blog_category_id`),
  ADD KEY `blog_category_id` (`blog_category_id`);

--
-- Indexes for table `blog_post_tags`
--
ALTER TABLE `blog_post_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_post_id` (`blog_post_id`,`blog_tag_id`),
  ADD KEY `blog_tag_id` (`blog_tag_id`);

--
-- Indexes for table `blog_tags`
--
ALTER TABLE `blog_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `branchx_callback`
--
ALTER TABLE `branchx_callback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bulk_payouts`
--
ALTER TABLE `bulk_payouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `bulk_payout_details`
--
ALTER TABLE `bulk_payout_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `order_ref_id` (`order_ref_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `business_categories`
--
ALTER TABLE `business_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `business_infos`
--
ALTER TABLE `business_infos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `van_acc_id` (`van_acc_id`);

--
-- Indexes for table `cf_merchants`
--
ALTER TABLE `cf_merchants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `v_account_id` (`v_account_id`),
  ADD KEY `van_acc_id` (`van_acc_id`);

--
-- Indexes for table `cf_merchants_fund_callbacks`
--
ALTER TABLE `cf_merchants_fund_callbacks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `utr` (`utr`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `txn_id` (`txn_id`);

--
-- Indexes for table `cf_payout_callbacks`
--
ALTER TABLE `cf_payout_callbacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `txnid` (`txnid`);

--
-- Indexes for table `cgpey_callback`
--
ALTER TABLE `cgpey_callback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `checkoutlogs`
--
ALTER TABLE `checkoutlogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company_datas`
--
ALTER TABLE `company_datas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaintsubjects`
--
ALTER TABLE `complaintsubjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_id` (`contact_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cphr_payout_callbacks`
--
ALTER TABLE `cphr_payout_callbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cyro_callback`
--
ALTER TABLE `cyro_callback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `day_books`
--
ALTER TABLE `day_books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dmt_fund_transfers`
--
ALTER TABLE `dmt_fund_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dmt_outlets`
--
ALTER TABLE `dmt_outlets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dmt_remitters`
--
ALTER TABLE `dmt_remitters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `eb_payout_callbacks`
--
ALTER TABLE `eb_payout_callbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `eko_callbacks`
--
ALTER TABLE `eko_callbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ekyc_status_logs`
--
ALTER TABLE `ekyc_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `email_verification`
--
ALTER TABLE `email_verification`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `error_logs`
--
ALTER TABLE `error_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `excel_reports`
--
ALTER TABLE `excel_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fund_receive_callbacks`
--
ALTER TABLE `fund_receive_callbacks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `utr` (`utr`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `v_account_id` (`v_account_id`),
  ADD KEY `virtual_vpa_id` (`virtual_vpa_id`);

--
-- Indexes for table `global_config`
--
ALTER TABLE `global_config`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slug` (`slug`);

--
-- Indexes for table `global_products`
--
ALTER TABLE `global_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `slug` (`slug`),
  ADD KEY `type` (`type`);

--
-- Indexes for table `global_product_fees`
--
ALTER TABLE `global_product_fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `global_services`
--
ALTER TABLE `global_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `service_slug` (`service_slug`);

--
-- Indexes for table `instantpay_merchants`
--
ALTER TABLE `instantpay_merchants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `insurance_agents`
--
ALTER TABLE `insurance_agents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `integrations`
--
ALTER TABLE `integrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slug` (`slug`),
  ADD KEY `integration_id` (`integration_id`),
  ADD KEY `is_active` (`is_active`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `ip_whitelists`
--
ALTER TABLE `ip_whitelists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `ip` (`ip`),
  ADD KEY `is_active` (`is_active`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs_process_time_temp`
--
ALTER TABLE `jobs_process_time_temp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `kavach_payins`
--
ALTER TABLE `kavach_payins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kavach_payin_logs`
--
ALTER TABLE `kavach_payin_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lean_mark_transactions`
--
ALTER TABLE `lean_mark_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `load_money_request`
--
ALTER TABLE `load_money_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `txn_id` (`txn_id`),
  ADD KEY `utr` (`utr`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `load_van_request`
--
ALTER TABLE `load_van_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `txn_id` (`txn_id`),
  ADD KEY `utr` (`utr`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `market_apis`
--
ALTER TABLE `market_apis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `matm_transactions`
--
ALTER TABLE `matm_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mgpl_transactions_list`
--
ALTER TABLE `mgpl_transactions_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `microlog`
--
ALTER TABLE `microlog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mst_circles`
--
ALTER TABLE `mst_circles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mst_operators`
--
ALTER TABLE `mst_operators`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `is_active` (`is_active`);

--
-- Indexes for table `ocrs`
--
ALTER TABLE `ocrs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ocr_image`
--
ALTER TABLE `ocr_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `offer_id` (`offer_id`);

--
-- Indexes for table `offer_category`
--
ALTER TABLE `offer_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offer_leads`
--
ALTER TABLE `offer_leads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_ref_id` (`order_ref_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`),
  ADD KEY `cron_status` (`cron_status`),
  ADD KEY `integration_id` (`integration_id`);

--
-- Indexes for table `otps`
--
ALTER TABLE `otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pan_agents`
--
ALTER TABLE `pan_agents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pan_callbacks`
--
ALTER TABLE `pan_callbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pan_txns`
--
ALTER TABLE `pan_txns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `payout_callbacks`
--
ALTER TABLE `payout_callbacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `txnid` (`txnid`);

--
-- Indexes for table `payout_requests`
--
ALTER TABLE `payout_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`slug`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `providers`
--
ALTER TABLE `providers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rafifintech_contacts`
--
ALTER TABLE `rafifintech_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recharges`
--
ALTER TABLE `recharges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_ref_id` (`order_ref_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `recharge_callbacks`
--
ALTER TABLE `recharge_callbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recharge_transactions`
--
ALTER TABLE `recharge_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `refund_transactions`
--
ALTER TABLE `refund_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reseller_db`
--
ALTER TABLE `reseller_db`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`slug`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `rp_payout_callbacks`
--
ALTER TABLE `rp_payout_callbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schemes`
--
ALTER TABLE `schemes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `scheme_name` (`scheme_name`);

--
-- Indexes for table `scheme_rules`
--
ALTER TABLE `scheme_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scheme_id` (`scheme_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `start_value` (`start_value`),
  ADD KEY `end_value` (`end_value`),
  ADD KEY `type` (`type`),
  ADD KEY `fee` (`fee`),
  ADD KEY `min_fee` (`min_fee`),
  ADD KEY `max_fee` (`max_fee`),
  ADD KEY `is_active` (`is_active`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD UNIQUE KEY `sessions_id_unique` (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_day_books`
--
ALTER TABLE `system_day_books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `txn_ref_id` (`txn_ref_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `transaction_history`
--
ALTER TABLE `transaction_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `transfer_data`
--
ALTER TABLE `transfer_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `upi_callbacks`
--
ALTER TABLE `upi_callbacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `customer_ref_id` (`customer_ref_id`),
  ADD KEY `is_trn_credited` (`is_trn_credited`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `txn_id` (`txn_id`),
  ADD KEY `batch_id_2` (`batch_id`),
  ADD KEY `txn_id_2` (`txn_id`),
  ADD KEY `batch_id_3` (`batch_id`),
  ADD KEY `txn_id_3` (`txn_id`);

--
-- Indexes for table `upi_collects`
--
ALTER TABLE `upi_collects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `upi_merchants`
--
ALTER TABLE `upi_merchants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `merchant_virtual_address` (`merchant_virtual_address`);

--
-- Indexes for table `upi_reverse_transactions`
--
ALTER TABLE `upi_reverse_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `customer_ref_id` (`customer_ref_id`),
  ADD KEY `txn_id` (`txn_id`),
  ADD KEY `txn_id_2` (`txn_id`),
  ADD KEY `txn_id_3` (`txn_id`);

--
-- Indexes for table `upi_verify_requests`
--
ALTER TABLE `upi_verify_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `mobile` (`mobile`);

--
-- Indexes for table `user_api_logs`
--
ALTER TABLE `user_api_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_api_requests`
--
ALTER TABLE `user_api_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `api_id` (`api_id`);

--
-- Indexes for table `user_bank_infos`
--
ALTER TABLE `user_bank_infos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user_config`
--
ALTER TABLE `user_config`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `scheme_id` (`scheme_id`),
  ADD KEY `api_integration_id` (`api_integration_id`),
  ADD KEY `web_integration_id` (`web_integration_id`);

--
-- Indexes for table `user_integrations`
--
ALTER TABLE `user_integrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `integration_id` (`integration_id`);

--
-- Indexes for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_services`
--
ALTER TABLE `user_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `user_settlements`
--
ALTER TABLE `user_settlements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `settlement_ref_id` (`settlement_ref_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user_settlement_logs`
--
ALTER TABLE `user_settlement_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `settlement_ref_id` (`settlement_ref_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user_van_accounts`
--
ALTER TABLE `user_van_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_video_kyc`
--
ALTER TABLE `user_video_kyc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `validations`
--
ALTER TABLE `validations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `validation_suite`
--
ALTER TABLE `validation_suite`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `van_txn_logs`
--
ALTER TABLE `van_txn_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `webhooks`
--
ALTER TABLE `webhooks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `webhook_logs`
--
ALTER TABLE `webhook_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `web_agents`
--
ALTER TABLE `web_agents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `web_agent_tokens`
--
ALTER TABLE `web_agent_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `web_auth`
--
ALTER TABLE `web_auth`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_managers`
--
ALTER TABLE `account_managers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `acc_validation_logs`
--
ALTER TABLE `acc_validation_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=163;

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_sessions`
--
ALTER TABLE `admin_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `aeps_callbacks`
--
ALTER TABLE `aeps_callbacks`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `aeps_commissions`
--
ALTER TABLE `aeps_commissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `aeps_transactions`
--
ALTER TABLE `aeps_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `agents`
--
ALTER TABLE `agents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `apilogs`
--
ALTER TABLE `apilogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `banks`
--
ALTER TABLE `banks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `bank_ifsc_infos`
--
ALTER TABLE `bank_ifsc_infos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blog_post_categories`
--
ALTER TABLE `blog_post_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_post_tags`
--
ALTER TABLE `blog_post_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_tags`
--
ALTER TABLE `blog_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `branchx_callback`
--
ALTER TABLE `branchx_callback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bulk_payouts`
--
ALTER TABLE `bulk_payouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bulk_payout_details`
--
ALTER TABLE `bulk_payout_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `business_categories`
--
ALTER TABLE `business_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `business_infos`
--
ALTER TABLE `business_infos`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cf_merchants`
--
ALTER TABLE `cf_merchants`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cf_merchants_fund_callbacks`
--
ALTER TABLE `cf_merchants_fund_callbacks`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cf_payout_callbacks`
--
ALTER TABLE `cf_payout_callbacks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cgpey_callback`
--
ALTER TABLE `cgpey_callback`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `checkoutlogs`
--
ALTER TABLE `checkoutlogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `company_datas`
--
ALTER TABLE `company_datas`
  MODIFY `id` bigint(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `complaintsubjects`
--
ALTER TABLE `complaintsubjects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cphr_payout_callbacks`
--
ALTER TABLE `cphr_payout_callbacks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cyro_callback`
--
ALTER TABLE `cyro_callback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `day_books`
--
ALTER TABLE `day_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=719;

--
-- AUTO_INCREMENT for table `dmt_fund_transfers`
--
ALTER TABLE `dmt_fund_transfers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dmt_outlets`
--
ALTER TABLE `dmt_outlets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dmt_remitters`
--
ALTER TABLE `dmt_remitters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `eb_payout_callbacks`
--
ALTER TABLE `eb_payout_callbacks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `eko_callbacks`
--
ALTER TABLE `eko_callbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ekyc_status_logs`
--
ALTER TABLE `ekyc_status_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_verification`
--
ALTER TABLE `email_verification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `error_logs`
--
ALTER TABLE `error_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `excel_reports`
--
ALTER TABLE `excel_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fund_receive_callbacks`
--
ALTER TABLE `fund_receive_callbacks`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `global_config`
--
ALTER TABLE `global_config`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `global_products`
--
ALTER TABLE `global_products`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `global_product_fees`
--
ALTER TABLE `global_product_fees`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `global_services`
--
ALTER TABLE `global_services`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `instantpay_merchants`
--
ALTER TABLE `instantpay_merchants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `insurance_agents`
--
ALTER TABLE `insurance_agents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `integrations`
--
ALTER TABLE `integrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ip_whitelists`
--
ALTER TABLE `ip_whitelists`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jobs_process_time_temp`
--
ALTER TABLE `jobs_process_time_temp`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kavach_payins`
--
ALTER TABLE `kavach_payins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kavach_payin_logs`
--
ALTER TABLE `kavach_payin_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lean_mark_transactions`
--
ALTER TABLE `lean_mark_transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `load_money_request`
--
ALTER TABLE `load_money_request`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `load_van_request`
--
ALTER TABLE `load_van_request`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `market_apis`
--
ALTER TABLE `market_apis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `matm_transactions`
--
ALTER TABLE `matm_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mgpl_transactions_list`
--
ALTER TABLE `mgpl_transactions_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `microlog`
--
ALTER TABLE `microlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ocrs`
--
ALTER TABLE `ocrs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ocr_image`
--
ALTER TABLE `ocr_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offer_category`
--
ALTER TABLE `offer_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offer_leads`
--
ALTER TABLE `offer_leads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otps`
--
ALTER TABLE `otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pan_agents`
--
ALTER TABLE `pan_agents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pan_callbacks`
--
ALTER TABLE `pan_callbacks`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pan_txns`
--
ALTER TABLE `pan_txns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payout_callbacks`
--
ALTER TABLE `payout_callbacks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payout_requests`
--
ALTER TABLE `payout_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4552;

--
-- AUTO_INCREMENT for table `providers`
--
ALTER TABLE `providers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rafifintech_contacts`
--
ALTER TABLE `rafifintech_contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recharges`
--
ALTER TABLE `recharges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recharge_callbacks`
--
ALTER TABLE `recharge_callbacks`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recharge_transactions`
--
ALTER TABLE `recharge_transactions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `refund_transactions`
--
ALTER TABLE `refund_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reseller_db`
--
ALTER TABLE `reseller_db`
  MODIFY `id` bigint(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `rp_payout_callbacks`
--
ALTER TABLE `rp_payout_callbacks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `schemes`
--
ALTER TABLE `schemes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `scheme_rules`
--
ALTER TABLE `scheme_rules`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `system_day_books`
--
ALTER TABLE `system_day_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction_history`
--
ALTER TABLE `transaction_history`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transfer_data`
--
ALTER TABLE `transfer_data`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `upi_callbacks`
--
ALTER TABLE `upi_callbacks`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `upi_collects`
--
ALTER TABLE `upi_collects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `upi_merchants`
--
ALTER TABLE `upi_merchants`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `upi_reverse_transactions`
--
ALTER TABLE `upi_reverse_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `upi_verify_requests`
--
ALTER TABLE `upi_verify_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_api_logs`
--
ALTER TABLE `user_api_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_api_requests`
--
ALTER TABLE `user_api_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_bank_infos`
--
ALTER TABLE `user_bank_infos`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_config`
--
ALTER TABLE `user_config`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_integrations`
--
ALTER TABLE `user_integrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` bigint(255) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_services`
--
ALTER TABLE `user_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_settlements`
--
ALTER TABLE `user_settlements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_settlement_logs`
--
ALTER TABLE `user_settlement_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_van_accounts`
--
ALTER TABLE `user_van_accounts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_video_kyc`
--
ALTER TABLE `user_video_kyc`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `validations`
--
ALTER TABLE `validations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `validation_suite`
--
ALTER TABLE `validation_suite`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `van_txn_logs`
--
ALTER TABLE `van_txn_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `webhooks`
--
ALTER TABLE `webhooks`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `webhook_logs`
--
ALTER TABLE `webhook_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `web_agents`
--
ALTER TABLE `web_agents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `web_agent_tokens`
--
ALTER TABLE `web_agent_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `web_auth`
--
ALTER TABLE `web_auth`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_sessions`
--
ALTER TABLE `admin_sessions`
  ADD CONSTRAINT `admin_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_post_categories`
--
ALTER TABLE `blog_post_categories`
  ADD CONSTRAINT `blog_post_categories_ibfk_1` FOREIGN KEY (`blog_post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_post_categories_ibfk_2` FOREIGN KEY (`blog_category_id`) REFERENCES `blog_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_post_tags`
--
ALTER TABLE `blog_post_tags`
  ADD CONSTRAINT `blog_post_tags_ibfk_1` FOREIGN KEY (`blog_post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_post_tags_ibfk_2` FOREIGN KEY (`blog_tag_id`) REFERENCES `blog_tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ekyc_status_logs`
--
ALTER TABLE `ekyc_status_logs`
  ADD CONSTRAINT `ekyc_status_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `email_verification`
--
ALTER TABLE `email_verification`
  ADD CONSTRAINT `email_verification_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_api_requests`
--
ALTER TABLE `user_api_requests`
  ADD CONSTRAINT `user_api_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_api_requests_ibfk_2` FOREIGN KEY (`api_id`) REFERENCES `market_apis` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_integrations`
--
ALTER TABLE `user_integrations`
  ADD CONSTRAINT `user_integrations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_integrations_ibfk_2` FOREIGN KEY (`integration_id`) REFERENCES `integrations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
