-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 30, 2026 at 10:46 AM
-- Server version: 11.8.9-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u542108356_mz_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `log_type` enum('info','warning','error','debug') NOT NULL DEFAULT 'info',
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `module` varchar(100) DEFAULT NULL,
  `reference_type` varchar(100) DEFAULT NULL,
  `reference_id` varchar(100) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `log_type`, `action`, `description`, `module`, `reference_type`, `reference_id`, `ip_address`, `user_agent`, `metadata`, `created_at`) VALUES
(1, NULL, 'info', 'cart_item_removed', 'Removed 10101973601 from cart', 'cart', 'item', '10101973601', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '{\"item_no\":\"10101973601\",\"uom\":\"EA\",\"barcode\":\"6281091002850\"}', '2026-09-24 11:28:19'),
(2, NULL, 'info', 'product_viewed', 'Viewed product: Nestle Fitness Cereals 375G', 'catalog', 'item', '10100009701', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '{\"item_no\":\"10100009701\",\"name\":\"Nestle Fitness Cereals 375G\",\"price\":\"29.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-24 11:48:16'),
(3, NULL, 'info', 'product_viewed', 'Viewed product: Nestle Sterlzd Crem Orgnl 170G', 'catalog', 'item', '10100005701', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '{\"item_no\":\"10100005701\",\"name\":\"Nestle Sterlzd Crem Orgnl 170G\",\"price\":\"6.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-24 11:48:27'),
(4, 37, 'info', 'user_registered', 'User +966559563675 registered as customer', 'auth', NULL, NULL, '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, '2026-09-24 11:50:41'),
(5, 37, 'info', 'user_logged_in', 'User  logged in', 'auth', NULL, NULL, '66.212.122.160', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_7_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/439.4.980558000 Mobile/15E148 Safari/604.1', NULL, '2026-09-24 11:52:23'),
(6, 37, 'info', 'address_saved', 'User saved address: Home - Al Quds Street, Qatif', 'address', NULL, NULL, '66.212.122.160', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_7_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/439.4.980558000 Mobile/15E148 Safari/604.1', NULL, '2026-09-24 11:52:56'),
(7, 37, 'info', 'cart_item_added', 'Added Golden Chair Pure Butter Ghee to cart', 'cart', 'item', '10103113401', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '{\"item_no\":\"10103113401\",\"uom\":\"EA\",\"barcode\":\"6281091008616\",\"qty\":1,\"price\":24.9}', '2026-09-24 11:53:25'),
(8, 37, 'info', 'cart_item_added', 'Added Zaiqa Black Forest Honey 375G to cart', 'cart', 'item', '10103450801', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '{\"item_no\":\"10103450801\",\"uom\":\"EA\",\"barcode\":\"4891460222745\",\"qty\":1,\"price\":43.49}', '2026-09-24 11:53:28'),
(9, 37, 'info', 'cart_item_added', 'Added Nestle Fitness Cereals 375G to cart', 'cart', 'item', '10100009701', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '{\"item_no\":\"10100009701\",\"uom\":\"EA\",\"barcode\":\"3387390339499\",\"qty\":1,\"price\":29.5}', '2026-09-24 11:53:30'),
(10, 37, 'info', 'phone_verified', 'User +966559563675 verified their phone via OTP', 'profile', NULL, NULL, '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, '2026-09-24 11:54:00'),
(11, 37, 'info', 'order_placed', 'Placed order HYM-260000001', 'order', 'order', '1', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '{\"order_id\":1,\"order_number\":\"HYM-260000001\",\"total\":107.89,\"subtotal\":97.89,\"shipping\":10,\"delivery_type\":\"delivery\",\"payment_method\":\"cod\",\"item_count\":3,\"items\":[{\"item_no\":\"10100009701\",\"name\":\"Nestle Fitness Cereals 375G\",\"qty\":1,\"price\":29.5},{\"item_no\":\"10103113401\",\"name\":\"Golden Chair Pure Butter Ghee\",\"qty\":1,\"price\":24.9},{\"item_no\":\"10103450801\",\"name\":\"Zaiqa Black Forest Honey 375G\",\"qty\":1,\"price\":43.49}]}', '2026-09-24 11:54:12'),
(12, NULL, 'info', 'product_viewed', 'Viewed product: Saudi Vermi  Nest 1X250G', 'catalog', 'item', '10100211401', '66.249.66.194', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100211401\",\"name\":\"Saudi Vermi  Nest 1X250G\",\"price\":\"3.25 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:19:03'),
(13, NULL, 'info', 'product_viewed', 'Viewed product: Affco Coco Mlk Pwd 1X300G', 'catalog', 'item', '10100166101', '66.249.66.194', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100166101\",\"name\":\"Affco Coco Mlk Pwd 1X300G\",\"price\":\"16.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:19:05'),
(14, NULL, 'info', 'product_viewed', 'Viewed product: Parachute Coco Oil 1X500Ml', 'catalog', 'item', '10100201201', '66.249.66.194', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100201201\",\"name\":\"Parachute Coco Oil 1X500Ml\",\"price\":\"21.49 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:19:12'),
(15, NULL, 'info', 'product_viewed', 'Viewed product: Saudi Vermi  Nest 1X250G', 'catalog', 'item', '10100211401', '66.249.66.194', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100211401\",\"name\":\"Saudi Vermi  Nest 1X250G\",\"price\":\"3.25 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:19:13'),
(16, NULL, 'info', 'product_viewed', 'Viewed product: Dream Whp Vanilla 1X72G', 'catalog', 'item', '10100179901', '66.249.66.193', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100179901\",\"name\":\"Dream Whp Vanilla 1X72G\",\"price\":\"7.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:19:14'),
(17, NULL, 'info', 'product_viewed', 'Viewed product: Affco Coco Mlk Pwd 1X300G', 'catalog', 'item', '10100166101', '66.249.66.193', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100166101\",\"name\":\"Affco Coco Mlk Pwd 1X300G\",\"price\":\"16.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:19:29'),
(18, NULL, 'info', 'product_viewed', 'Viewed product: An Kabsa Spices 300G', 'catalog', 'item', '10100045901', '66.249.66.193', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100045901\",\"name\":\"An Kabsa Spices 300G\",\"price\":\"9.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:20:03'),
(19, NULL, 'info', 'product_viewed', 'Viewed product: Parachute Coco Oil 1X500Ml', 'catalog', 'item', '10100201201', '66.249.66.206', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100201201\",\"name\":\"Parachute Coco Oil 1X500Ml\",\"price\":\"21.49 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:20:41'),
(20, NULL, 'info', 'product_viewed', 'Viewed product: Parachute Coco Oil 1X500Ml', 'catalog', 'item', '10100201201', '66.249.66.206', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100201201\",\"name\":\"Parachute Coco Oil 1X500Ml\",\"price\":\"21.49 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:20:55'),
(21, NULL, 'info', 'product_viewed', 'Viewed product: Dream Whp Vanilla 1X72G', 'catalog', 'item', '10100179901', '66.249.66.206', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100179901\",\"name\":\"Dream Whp Vanilla 1X72G\",\"price\":\"7.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:21:07'),
(22, NULL, 'info', 'product_viewed', 'Viewed product: Gody Thousand Island1X237M', 'catalog', 'item', '10100254701', '66.249.66.206', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100254701\",\"name\":\"Gody Thousand Island1X237M\",\"price\":\"8.89 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:21:38'),
(23, NULL, 'info', 'product_viewed', 'Viewed product: Foster Baking Pow 1X100G', 'catalog', 'item', '10100219501', '66.249.66.34', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100219501\",\"name\":\"Foster Baking Pow 1X100G\",\"price\":\"5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:28:23'),
(24, NULL, 'info', 'search_performed', 'Searched for \"Nestle Swt Condensed Milk 397G\"', 'search', 'search', 'Nestle Swt Condensed Milk 397G', '66.249.66.195', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"query\":\"Nestle Swt Condensed Milk 397G\",\"results\":1}', '2026-09-26 21:32:20'),
(25, NULL, 'info', 'product_viewed', 'Viewed product: Darna Cucum Pick 1X1000G', 'catalog', 'item', '10100258201', '66.249.66.192', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100258201\",\"name\":\"Darna Cucum Pick 1X1000G\",\"price\":\"11.99 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:45:07'),
(26, NULL, 'info', 'product_viewed', 'Viewed product: Affco Pancit Bihon 1X227G', 'catalog', 'item', '10100204001', '66.249.66.206', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100204001\",\"name\":\"Affco Pancit Bihon 1X227G\",\"price\":\"6.9 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:46:32'),
(27, NULL, 'info', 'product_viewed', 'Viewed product: Fares Garam Msl 1X250G', 'catalog', 'item', '10100233301', '66.249.66.205', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100233301\",\"name\":\"Fares Garam Msl 1X250G\",\"price\":\"16.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:46:35'),
(28, NULL, 'info', 'product_viewed', 'Viewed product: Gody Thousand Island1X237M', 'catalog', 'item', '10100254701', '66.249.66.205', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100254701\",\"name\":\"Gody Thousand Island1X237M\",\"price\":\"8.89 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:46:37'),
(29, NULL, 'info', 'product_viewed', 'Viewed product: Gody Lite Mayonise1X946Ml', 'catalog', 'item', '10100251801', '66.249.66.206', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100251801\",\"name\":\"Gody Lite Mayonise1X946Ml\",\"price\":\"30.9 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:46:39'),
(30, NULL, 'info', 'product_viewed', 'Viewed product: An Kabsa Spices 300G', 'catalog', 'item', '10100045901', '66.249.66.205', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100045901\",\"name\":\"An Kabsa Spices 300G\",\"price\":\"9.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 21:46:41'),
(31, NULL, 'info', 'search_performed', 'Searched for \"Nestle Swt Condensed Milk 397G\"', 'search', 'search', 'Nestle Swt Condensed Milk 397G', '66.249.66.198', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"query\":\"Nestle Swt Condensed Milk 397G\",\"results\":1}', '2026-09-26 21:50:16'),
(32, NULL, 'info', 'product_viewed', 'Viewed product: السعودية شعيرية 4×250 غ1x4', 'catalog', 'item', '10100211401', '66.249.66.197', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100211401\",\"name\":\"\\u0627\\u0644\\u0633\\u0639\\u0648\\u062f\\u064a\\u0629 \\u0634\\u0639\\u064a\\u0631\\u064a\\u0629 4\\u00d7250 \\u063a1x4\",\"price\":\"3.25 \\u0631\\u064a\\u0627\\u0644\",\"category\":\"ECAT02\"}', '2026-09-26 21:59:12'),
(33, NULL, 'info', 'product_viewed', 'Viewed product: Fares Aptsr Dqse Pwd 1X250G', 'catalog', 'item', '10100234101', '66.249.66.196', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100234101\",\"name\":\"Fares Aptsr Dqse Pwd 1X250G\",\"price\":\"12.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 22:09:43'),
(34, NULL, 'info', 'product_viewed', 'Viewed product: Affco Pancit Bihon 1X227G', 'catalog', 'item', '10100204001', '66.249.66.198', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100204001\",\"name\":\"Affco Pancit Bihon 1X227G\",\"price\":\"6.9 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 22:09:46'),
(35, NULL, 'info', 'product_viewed', 'Viewed product: Darna Cucum Pick 1X1000G', 'catalog', 'item', '10100258201', '66.249.66.196', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100258201\",\"name\":\"Darna Cucum Pick 1X1000G\",\"price\":\"11.99 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 22:09:52'),
(36, NULL, 'info', 'product_viewed', 'Viewed product: Gody Lite Mayonise1X946Ml', 'catalog', 'item', '10100251801', '66.249.66.198', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100251801\",\"name\":\"Gody Lite Mayonise1X946Ml\",\"price\":\"30.9 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 22:09:57'),
(37, NULL, 'info', 'product_viewed', 'Viewed product: Fares Garam Msl 1X250G', 'catalog', 'item', '10100233301', '66.249.66.197', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100233301\",\"name\":\"Fares Garam Msl 1X250G\",\"price\":\"16.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 22:10:02'),
(38, NULL, 'info', 'product_viewed', 'Viewed product: An Spices Sumak 300G Jar', 'catalog', 'item', '10100047601', '66.249.66.197', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100047601\",\"name\":\"An Spices Sumak 300G Jar\",\"price\":\"8.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 22:10:11'),
(39, NULL, 'info', 'product_viewed', 'Viewed product: Nakheel Albalad Dates 1Kg Aprx', 'catalog', 'item', '100044335901', '66.249.66.198', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"100044335901\",\"name\":\"Nakheel Albalad Dates 1Kg Aprx\",\"price\":\"11.25 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 22:10:53'),
(40, NULL, 'info', 'product_viewed', 'Viewed product: Fares Aptsr Dqse Pwd 1X250G', 'catalog', 'item', '10100234101', '66.249.66.199', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100234101\",\"name\":\"Fares Aptsr Dqse Pwd 1X250G\",\"price\":\"12.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 22:16:07'),
(41, NULL, 'info', 'product_viewed', 'Viewed product: An Spices Sumak 300G Jar', 'catalog', 'item', '10100047601', '66.249.66.198', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100047601\",\"name\":\"An Spices Sumak 300G Jar\",\"price\":\"8.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 22:16:12'),
(42, NULL, 'info', 'product_viewed', 'Viewed product: Fares Garam Msl 1X250G', 'catalog', 'item', '10100233301', '66.249.66.203', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100233301\",\"name\":\"Fares Garam Msl 1X250G\",\"price\":\"16.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-26 23:55:54'),
(43, NULL, 'info', 'product_viewed', 'Viewed product: An Spices Sumak 300G Jar', 'catalog', 'item', '10100047601', '66.249.66.193', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100047601\",\"name\":\"An Spices Sumak 300G Jar\",\"price\":\"8.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 00:00:43'),
(44, NULL, 'info', 'product_viewed', 'Viewed product: السعودية شعيرية 4×250 غ1x4', 'catalog', 'item', '10100211401', '66.249.66.196', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100211401\",\"name\":\"\\u0627\\u0644\\u0633\\u0639\\u0648\\u062f\\u064a\\u0629 \\u0634\\u0639\\u064a\\u0631\\u064a\\u0629 4\\u00d7250 \\u063a1x4\",\"price\":\"3.25 \\u0631\\u064a\\u0627\\u0644\",\"category\":\"ECAT02\"}', '2026-09-27 00:03:55'),
(45, NULL, 'info', 'product_viewed', 'Viewed product: Affco Pancit Bihon 1X227G', 'catalog', 'item', '10100204001', '66.249.66.204', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100204001\",\"name\":\"Affco Pancit Bihon 1X227G\",\"price\":\"6.9 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 00:05:05'),
(46, NULL, 'info', 'product_viewed', 'Viewed product: Gody Lite Mayonise1X946Ml', 'catalog', 'item', '10100251801', '66.249.66.199', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100251801\",\"name\":\"Gody Lite Mayonise1X946Ml\",\"price\":\"30.9 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 00:11:52'),
(47, NULL, 'info', 'product_viewed', 'Viewed product: Dream Whp Vanilla 1X72G', 'catalog', 'item', '10100179901', '66.249.66.200', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100179901\",\"name\":\"Dream Whp Vanilla 1X72G\",\"price\":\"7.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 00:12:29'),
(48, NULL, 'info', 'product_viewed', 'Viewed product: Gody Thousand Island1X237M', 'catalog', 'item', '10100254701', '66.249.66.204', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100254701\",\"name\":\"Gody Thousand Island1X237M\",\"price\":\"8.89 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 00:14:45'),
(49, NULL, 'info', 'product_viewed', 'Viewed product: Darna Cucum Pick 1X1000G', 'catalog', 'item', '10100258201', '66.249.66.203', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100258201\",\"name\":\"Darna Cucum Pick 1X1000G\",\"price\":\"11.99 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 00:14:49'),
(50, NULL, 'info', 'product_viewed', 'Viewed product: Foster Baking Pow 1X100G', 'catalog', 'item', '10100219501', '66.249.66.42', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100219501\",\"name\":\"Foster Baking Pow 1X100G\",\"price\":\"5 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 00:17:49'),
(51, NULL, 'info', 'product_viewed', 'Viewed product: Nakheel Albalad Dates 1Kg Aprx', 'catalog', 'item', '100044335901', '66.249.66.203', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"100044335901\",\"name\":\"Nakheel Albalad Dates 1Kg Aprx\",\"price\":\"11.25 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 00:21:02'),
(52, NULL, 'info', 'product_viewed', 'Viewed product: Fares Aptsr Dqse Pwd 1X250G', 'catalog', 'item', '10100234101', '66.249.66.204', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100234101\",\"name\":\"Fares Aptsr Dqse Pwd 1X250G\",\"price\":\"12.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 01:11:53'),
(53, NULL, 'info', 'product_viewed', 'Viewed product: Nestle Honey Nuts Cheeros 375G', 'catalog', 'item', '10100009501', '66.249.66.206', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100009501\",\"name\":\"Nestle Honey Nuts Cheeros 375G\",\"price\":\"29.24 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 03:46:08'),
(54, NULL, 'info', 'product_viewed', 'Viewed product: Nestle Honey Nuts Cheeros 375G', 'catalog', 'item', '10100009501', '66.249.66.202', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100009501\",\"name\":\"Nestle Honey Nuts Cheeros 375G\",\"price\":\"29.24 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 06:06:55'),
(55, NULL, 'info', 'product_viewed', 'Viewed product: قودي مايونيز لايت 12×946 مل1x12', 'catalog', 'item', '10100251801', '66.249.66.192', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100251801\",\"name\":\"\\u0642\\u0648\\u062f\\u064a \\u0645\\u0627\\u064a\\u0648\\u0646\\u064a\\u0632 \\u0644\\u0627\\u064a\\u062a 12\\u00d7946 \\u0645\\u06441x12\",\"price\":\"30.9 \\u0631\\u064a\\u0627\\u0644\",\"category\":\"ECAT02\"}', '2026-09-27 06:13:33'),
(56, NULL, 'info', 'product_viewed', 'Viewed product: Nestle Country Corn Flake 375G', 'catalog', 'item', '10100009201', '2001:41d0:367:cab::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"10100009201\",\"name\":\"Nestle Country Corn Flake 375G\",\"price\":\"19.25 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 07:51:02'),
(57, NULL, 'info', 'product_viewed', 'Viewed product: Nestle Country Corn Flake 500G', 'catalog', 'item', '10100009301', '2001:41d0:367:cab::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"10100009301\",\"name\":\"Nestle Country Corn Flake 500G\",\"price\":\"24.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 07:58:25'),
(58, NULL, 'info', 'product_viewed', 'Viewed product: Nakheel Albalad Dates 1Kg Aprx', 'catalog', 'item', '100044335901', '2001:41d0:367:cab::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"100044335901\",\"name\":\"Nakheel Albalad Dates 1Kg Aprx\",\"price\":\"11.25 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 08:01:55'),
(59, NULL, 'info', 'product_viewed', 'Viewed product: Nestle Swt Condensed Milk 397G', 'catalog', 'item', '10100005501', '2001:41d0:305:2100::7cbc', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"10100005501\",\"name\":\"Nestle Swt Condensed Milk 397G\",\"price\":\"9.75 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 08:12:23'),
(60, NULL, 'info', 'search_performed', 'Searched for \"Jabal Plain Halawah 1000G\"', 'search', 'search', 'Jabal Plain Halawah 1000G', '66.249.66.205', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"query\":\"Jabal Plain Halawah 1000G\",\"results\":120}', '2026-09-27 14:29:19'),
(61, NULL, 'info', 'product_viewed', 'Viewed product: Nestle Fitness Cereals 375G', 'catalog', 'item', '10100009701', '2001:41d0:305:2100::4e79', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"10100009701\",\"name\":\"Nestle Fitness Cereals 375G\",\"price\":\"29.5 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 15:53:53'),
(62, NULL, 'info', 'product_viewed', 'Viewed product: نستلة كونتري كورن فليكس 500 غ1x2', 'catalog', 'item', '10100009301', '2001:41d0:305:2100::5f38', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"10100009301\",\"name\":\"\\u0646\\u0633\\u062a\\u0644\\u0629 \\u0643\\u0648\\u0646\\u062a\\u0631\\u064a \\u0643\\u0648\\u0631\\u0646 \\u0641\\u0644\\u064a\\u0643\\u0633 500 \\u063a1x2\",\"price\":\"24.5 \\u0631\\u064a\\u0627\\u0644\",\"category\":\"ECAT02\"}', '2026-09-27 16:02:12'),
(63, NULL, 'info', 'product_viewed', 'Viewed product: نستلة تشيربوز بالعسل 10×375غ1x10', 'catalog', 'item', '10100009501', '2001:41d0:367:cab::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"10100009501\",\"name\":\"\\u0646\\u0633\\u062a\\u0644\\u0629 \\u062a\\u0634\\u064a\\u0631\\u0628\\u0648\\u0632 \\u0628\\u0627\\u0644\\u0639\\u0633\\u0644 10\\u00d7375\\u063a1x10\",\"price\":\"29.24 \\u0631\\u064a\\u0627\\u0644\",\"category\":\"ECAT02\"}', '2026-09-27 16:34:46'),
(64, NULL, 'info', 'product_viewed', 'Viewed product: نستلة قشطة الطعم الاصلي 170غ1x2', 'catalog', 'item', '10100005701', '2001:41d0:367:cae::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"10100005701\",\"name\":\"\\u0646\\u0633\\u062a\\u0644\\u0629 \\u0642\\u0634\\u0637\\u0629 \\u0627\\u0644\\u0637\\u0639\\u0645 \\u0627\\u0644\\u0627\\u0635\\u0644\\u064a 170\\u063a1x2\",\"price\":\"6.5 \\u0631\\u064a\\u0627\\u0644\",\"category\":\"ECAT02\"}', '2026-09-27 16:47:30'),
(65, NULL, 'info', 'search_performed', 'Searched for \"Jabal Plain Halawah 1000G\"', 'search', 'search', 'Jabal Plain Halawah 1000G', '66.249.66.73', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"query\":\"Jabal Plain Halawah 1000G\",\"results\":120}', '2026-09-27 16:57:51'),
(66, NULL, 'info', 'product_viewed', 'Viewed product: Jabal Liquid Tahina 1Kg', 'catalog', 'item', '10100012301', '66.249.66.198', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100012301\",\"name\":\"Jabal Liquid Tahina 1Kg\",\"price\":\"32.25 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 20:13:17'),
(67, NULL, 'info', 'product_viewed', 'Viewed product: Zaiqa Biryani Masalah 60G', 'catalog', 'item', '10103452701', '66.249.66.203', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10103452701\",\"name\":\"Zaiqa Biryani Masalah 60G\",\"price\":\"3.75 SAR\",\"category\":\"ECAT02\"}', '2026-09-27 21:34:33'),
(68, NULL, 'info', 'product_viewed', 'Viewed product: Zaiqa Biryani Masalah 60G', 'catalog', 'item', '10103452701', '66.249.66.201', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10103452701\",\"name\":\"Zaiqa Biryani Masalah 60G\",\"price\":\"3.75 SAR\",\"category\":\"ECAT02\"}', '2026-09-28 00:06:26'),
(69, NULL, 'info', 'product_viewed', 'Viewed product: نستلةفتنس رقائق حبوب كاملة375غ1x14', 'catalog', 'item', '10100009701', '2001:41d0:404:200::5843', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"10100009701\",\"name\":\"\\u0646\\u0633\\u062a\\u0644\\u0629\\u0641\\u062a\\u0646\\u0633 \\u0631\\u0642\\u0627\\u0626\\u0642 \\u062d\\u0628\\u0648\\u0628 \\u0643\\u0627\\u0645\\u0644\\u0629375\\u063a1x14\",\"price\":\"29.5 \\u0631\\u064a\\u0627\\u0644\",\"category\":\"ECAT02\"}', '2026-09-28 00:18:09'),
(70, NULL, 'info', 'product_viewed', 'Viewed product: نخيل البلد تمر 1كغ1x8', 'catalog', 'item', '100044335901', '2001:41d0:367:cad::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '{\"item_no\":\"100044335901\",\"name\":\"\\u0646\\u062e\\u064a\\u0644 \\u0627\\u0644\\u0628\\u0644\\u062f \\u062a\\u0645\\u0631 1\\u0643\\u063a1x8\",\"price\":\"11.25 \\u0631\\u064a\\u0627\\u0644\",\"category\":\"ECAT02\"}', '2026-09-28 00:20:31'),
(71, NULL, 'info', 'product_viewed', 'Viewed product: Riyadh Food Corn Flour 100G', 'catalog', 'item', '10100040201', '66.249.66.194', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100040201\",\"name\":\"Riyadh Food Corn Flour 100G\",\"price\":\"14.25 SAR\",\"category\":\"ECAT02\"}', '2026-09-28 01:30:30'),
(72, NULL, 'info', 'product_viewed', 'Viewed product: Al Rifai Salted Peanuts 250G', 'catalog', 'item', '10100619401', '66.249.66.200', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"item_no\":\"10100619401\",\"name\":\"Al Rifai Salted Peanuts 250G\",\"price\":\"14.89 SAR\",\"category\":\"ECAT02\"}', '2026-09-28 01:58:09'),
(73, NULL, 'info', 'product_viewed', 'Viewed product: Foster Clark Crystal Lemon 80G', 'catalog', 'item', '10100177901', '66.249.66.193', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', '{\"item_no\":\"10100177901\",\"name\":\"Foster Clark Crystal Lemon 80G\",\"price\":\"18.95 SAR\",\"category\":\"ECAT02\"}', '2026-09-28 19:21:44'),
(74, NULL, 'info', 'product_viewed', 'Viewed product: Doritos (Box) Nacho Cheese 21G', 'catalog', 'item', '10102982601', '2.88.245.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', '{\"item_no\":\"10102982601\",\"name\":\"Doritos (Box) Nacho Cheese 21G\",\"price\":\"17.75 SAR\",\"category\":\"ECAT02\"}', '2026-09-29 07:46:45'),
(75, NULL, 'info', 'search_performed', 'Searched for \"Nestle Country Corn Flake 375G\"', 'search', 'search', 'Nestle Country Corn Flake 375G', '66.249.66.201', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.8010.52 Mobile Safari/537.36 (compatible; GoogleOther)', '{\"query\":\"Nestle Country Corn Flake 375G\",\"results\":1}', '2026-09-30 08:43:09'),
(76, NULL, 'info', 'product_viewed', 'Viewed product: S/Steel Candy Box Medium', 'catalog', 'item', '50505105901', '2.88.245.118', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '{\"item_no\":\"50505105901\",\"name\":\"S\\/Steel Candy Box Medium\",\"price\":\"51.5 SAR\",\"category\":\"ECAT11\"}', '2026-09-30 10:33:00'),
(77, NULL, 'info', 'cart_item_added', 'Added S/Steel Candy Box Medium to cart', 'cart', 'item', '50505105901', '2.88.245.118', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '{\"item_no\":\"50505105901\",\"uom\":\"EA\",\"barcode\":\"07867820086032\",\"qty\":1,\"price\":51.5}', '2026-09-30 10:33:05'),
(78, NULL, 'info', 'cart_item_added', 'Added Kiri Chef Bloc1X1Kg to cart', 'cart', 'item', '10250204701', '2.88.245.118', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '{\"item_no\":\"10250204701\",\"uom\":\"EA\",\"barcode\":\"3073780853545\",\"qty\":1,\"price\":51.5}', '2026-09-30 10:33:08'),
(79, NULL, 'info', 'cart_item_updated', 'Updated quantity of 10250204701 to 2', 'cart', 'item', '10250204701', '2.88.245.118', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '{\"item_no\":\"10250204701\",\"uom\":\"EA\",\"barcode\":\"3073780853545\",\"qty\":2}', '2026-09-30 10:33:10'),
(80, NULL, 'info', 'cart_item_updated', 'Updated quantity of 10250204701 to 3', 'cart', 'item', '10250204701', '2.88.245.118', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '{\"item_no\":\"10250204701\",\"uom\":\"EA\",\"barcode\":\"3073780853545\",\"qty\":3}', '2026-09-30 10:33:10'),
(81, NULL, 'info', 'cart_item_updated', 'Updated quantity of 10250204701 to 4', 'cart', 'item', '10250204701', '2.88.245.118', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '{\"item_no\":\"10250204701\",\"uom\":\"EA\",\"barcode\":\"3073780853545\",\"qty\":4}', '2026-09-30 10:33:10'),
(82, NULL, 'info', 'cart_item_updated', 'Updated quantity of 10250204701 to 5', 'cart', 'item', '10250204701', '2.88.245.118', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '{\"item_no\":\"10250204701\",\"uom\":\"EA\",\"barcode\":\"3073780853545\",\"qty\":5}', '2026-09-30 10:33:11'),
(83, NULL, 'info', 'cart_item_updated', 'Updated quantity of 10250204701 to 6', 'cart', 'item', '10250204701', '2.88.245.118', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '{\"item_no\":\"10250204701\",\"uom\":\"EA\",\"barcode\":\"3073780853545\",\"qty\":6}', '2026-09-30 10:33:11'),
(84, NULL, 'info', 'product_viewed', 'Viewed product: Kasih Xtr Halawa Pistachio 1Kg', 'catalog', 'item', '10102845001', '2.88.245.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '{\"item_no\":\"10102845001\",\"name\":\"Kasih Xtr Halawa Pistachio 1Kg\",\"price\":\"32.75 SAR\",\"category\":\"ECAT02\"}', '2026-09-30 10:35:51');

-- --------------------------------------------------------

--
-- Table structure for table `api_keys`
--

CREATE TABLE `api_keys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `key_hash` varchar(255) NOT NULL,
  `last_five` varchar(5) NOT NULL,
  `service` varchar(100) DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `rate_limit` int(11) NOT NULL DEFAULT 60,
  `allowed_ips` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_ips`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `expires_at` timestamp NULL DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `device_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_type` enum('created','updated','deleted','restored','imported','exported','logged_in','logged_out','failed_login','permission_denied','password_changed','email_changed','2fa_enabled','2fa_disabled','settings_changed','api_key_created','api_key_revoked') NOT NULL,
  `table_name` varchar(255) DEFAULT NULL,
  `record_id` varchar(100) DEFAULT NULL,
  `field_name` varchar(255) DEFAULT NULL,
  `old_value` text DEFAULT NULL,
  `new_value` text DEFAULT NULL,
  `change_summary` text DEFAULT NULL,
  `request_method` varchar(10) DEFAULT NULL,
  `request_url` text DEFAULT NULL,
  `request_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`request_payload`)),
  `response_status_code` int(11) DEFAULT NULL,
  `duration_ms` int(11) DEFAULT NULL,
  `location_city` varchar(100) DEFAULT NULL,
  `location_country` varchar(100) DEFAULT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `company_id`, `user_id`, `session_id`, `ip_address`, `user_agent`, `device_id`, `event_type`, `table_name`, `record_id`, `field_name`, `old_value`, `new_value`, `change_summary`, `request_method`, `request_url`, `request_payload`, `response_status_code`, `duration_ms`, `location_city`, `location_country`, `is_anonymous`, `created_at`) VALUES
(1, 1, 37, NULL, '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, 'updated', 'users', '37', 'phone_verified_at', NULL, '2026-09-24 11:54:00', 'Phone verified via OTP', 'POST', 'https://hypermazaya.com/auth/verify-phone/confirm', NULL, NULL, NULL, NULL, NULL, 0, '2026-09-24 11:54:00');

-- --------------------------------------------------------

--
-- Table structure for table `backup_logs`
--

CREATE TABLE `backup_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `database_name` varchar(100) NOT NULL,
  `file_name` varchar(500) NOT NULL,
  `file_size` bigint(20) DEFAULT NULL COMMENT 'File size in bytes',
  `file_path` varchar(1000) DEFAULT NULL,
  `checksum` varchar(64) DEFAULT NULL,
  `status` enum('running','success','failed') NOT NULL DEFAULT 'running',
  `type` enum('full','incremental','schema') NOT NULL DEFAULT 'full',
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `logo` varchar(500) DEFAULT NULL,
  `domain` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `currency_code` varchar(3) NOT NULL DEFAULT 'SAR',
  `timezone` varchar(50) NOT NULL DEFAULT 'UTC',
  `locale` varchar(10) NOT NULL DEFAULT 'en',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_sandbox` tinyint(1) NOT NULL DEFAULT 0,
  `parent_company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `code`, `slug`, `logo`, `domain`, `email`, `phone`, `address`, `city`, `state`, `country`, `currency_code`, `timezone`, `locale`, `is_active`, `is_sandbox`, `parent_company_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Mazaya Hypermarket', 'MAZAYA', 'mazaya-hypermarket', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'SAR', 'Asia/Riyadh', 'en', 1, 0, NULL, NULL, '2026-07-13 09:16:32', '2026-07-13 09:16:32');

-- --------------------------------------------------------

--
-- Table structure for table `customer_notifications`
--

CREATE TABLE `customer_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(100) NOT NULL,
  `channel` varchar(30) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('queued','sent','failed') NOT NULL DEFAULT 'sent',
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `sent_at` timestamp NULL DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_notifications`
--

INSERT INTO `customer_notifications` (`id`, `user_id`, `type`, `channel`, `title`, `message`, `status`, `metadata`, `sent_at`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 37, 'phone_verification', 'sms', 'Phone Verification', 'Phone verification OTP sent to +966559563675', 'sent', '{\"phone\":\"+966559563675\",\"sms_sent\":true,\"gateway\":\"Success\"}', '2026-09-24 11:53:43', NULL, '2026-09-24 11:53:43', '2026-09-24 11:53:43');

-- --------------------------------------------------------

--
-- Table structure for table `email_logs`
--

CREATE TABLE `email_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `from_email` varchar(255) DEFAULT NULL,
  `to_email` varchar(255) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `body_preview` text DEFAULT NULL,
  `template_key` varchar(100) DEFAULT NULL,
  `status` enum('queued','sent','failed','bounced') NOT NULL DEFAULT 'queued',
  `error_message` text DEFAULT NULL,
  `opens_count` int(11) NOT NULL DEFAULT 0,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

CREATE TABLE `email_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `template_key` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `body_html` text DEFAULT NULL,
  `body_text` text DEFAULT NULL,
  `variables` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`variables`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ip_whitelist`
--

CREATE TABLE `ip_whitelist` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `cidr_range` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `purpose` enum('admin','integration','sftp','api') NOT NULL DEFAULT 'admin',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `device_fingerprint` varchar(255) DEFAULT NULL,
  `attempt_type` enum('login','2fa','otp','social') NOT NULL DEFAULT 'login',
  `status` enum('success','failure','locked','blocked') NOT NULL DEFAULT 'failure',
  `failure_reason` varchar(255) DEFAULT NULL,
  `location_city` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `company_id`, `user_id`, `email`, `ip_address`, `user_agent`, `device_fingerprint`, `attempt_type`, `status`, `failure_reason`, `location_city`, `created_at`) VALUES
(1, 1, NULL, 'rafiq', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, 'login', 'failure', 'invalid_credentials', NULL, '2026-09-24 11:49:41'),
(2, 1, NULL, 'rafiq', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, 'login', 'failure', 'invalid_credentials', NULL, '2026-09-24 11:49:49'),
(3, 1, 37, NULL, '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, 'login', 'success', NULL, NULL, '2026-09-24 11:50:41'),
(4, 1, 37, NULL, '66.212.122.160', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_7_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/439.4.980558000 Mobile/15E148 Safari/604.1', NULL, 'login', 'success', NULL, NULL, '2026-09-24 11:52:23');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_07_13_000001_create_companies_table', 1),
(2, '2026_07_13_000002_create_users_table', 1),
(3, '2026_07_13_000003_create_user_profiles_table', 1),
(4, '2026_07_13_000004_create_user_addresses_table', 1),
(5, '2026_07_13_000005_create_user_devices_table', 1),
(6, '2026_07_13_000006_create_user_sessions_table', 1),
(7, '2026_07_13_000007_create_roles_table', 1),
(8, '2026_07_13_000008_create_permissions_table', 1),
(9, '2026_07_13_000009_create_role_has_permissions_table', 1),
(10, '2026_07_13_000010_create_model_has_roles_table', 1),
(11, '2026_07_13_000011_create_model_has_permissions_table', 1),
(12, '2026_07_13_000012_create_audit_logs_table', 1),
(13, '2026_07_13_000013_create_login_attempts_table', 1),
(14, '2026_07_13_000014_create_activity_logs_table', 1),
(15, '2026_07_13_000015_create_api_keys_table', 1),
(16, '2026_07_13_000016_create_ip_whitelist_table', 1),
(17, '2026_07_13_000017_create_security_events_table', 1),
(18, '2026_07_13_000018_create_settings_table', 1),
(19, '2026_07_13_000019_create_email_templates_table', 1),
(20, '2026_07_13_000020_create_email_logs_table', 1),
(21, '2026_07_13_000021_create_scheduled_tasks_table', 1),
(22, '2026_07_13_000022_create_task_logs_table', 1),
(23, '2026_07_13_000023_create_backup_logs_table', 1),
(24, '2026_07_13_000024_create_system_errors_table', 1),
(25, '2026_07_13_000025_alter_users_make_name_email_nullable', 2),
(26, '2026_08_08_000001_create_customer_notifications_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `guard_name` varchar(50) NOT NULL DEFAULT 'web',
  `display_name` varchar(255) DEFAULT NULL,
  `group` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `guard_name` varchar(50) NOT NULL DEFAULT 'web',
  `display_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `scheduled_tasks`
--

CREATE TABLE `scheduled_tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `command` varchar(500) NOT NULL,
  `description` text DEFAULT NULL,
  `frequency` varchar(100) NOT NULL,
  `cron_expression` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_run_at` timestamp NULL DEFAULT NULL,
  `last_status` enum('running','success','failed','never') NOT NULL DEFAULT 'never',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `security_events`
--

CREATE TABLE `security_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_type` varchar(100) NOT NULL,
  `severity` enum('low','medium','high','critical') NOT NULL DEFAULT 'medium',
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `is_resolved` tinyint(1) NOT NULL DEFAULT 0,
  `resolved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `security_events`
--

INSERT INTO `security_events` (`id`, `company_id`, `user_id`, `event_type`, `severity`, `description`, `ip_address`, `user_agent`, `location`, `metadata`, `is_resolved`, `resolved_by`, `resolved_at`, `created_at`, `updated_at`) VALUES
(1, 1, 37, 'suspicious_login', 'low', 'New user registration: +966559563675', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, NULL, 0, NULL, NULL, '2026-09-24 11:50:41', '2026-09-24 11:50:41'),
(2, 1, 37, 'new_device_detected', 'medium', 'New device detected for ', '66.212.122.160', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_7_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/439.4.980558000 Mobile/15E148 Safari/604.1', NULL, '{\"device_name\":\"iPhone\",\"device_type\":\"mobile\",\"device_os\":\"macOS\",\"browser\":\"Safari\",\"device_id\":29}', 0, NULL, NULL, '2026-09-24 11:52:23', '2026-09-24 11:52:23'),
(3, 1, 37, 'phone_verified', 'medium', 'Phone +966559563675 verified via OTP', '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, '{\"phone\":\"+966559563675\"}', 0, NULL, NULL, '2026-09-24 11:54:00', '2026-09-24 11:54:00');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `group` varchar(100) NOT NULL DEFAULT 'general',
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` enum('string','boolean','integer','json','encrypted') NOT NULL DEFAULT 'string',
  `description` text DEFAULT NULL,
  `is_encrypted` tinyint(1) NOT NULL DEFAULT 0,
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_errors`
--

CREATE TABLE `system_errors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `level` enum('debug','info','warning','error','critical') NOT NULL DEFAULT 'error',
  `message` text NOT NULL,
  `stack_trace` longtext DEFAULT NULL,
  `file` varchar(500) DEFAULT NULL,
  `line` int(11) DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `url` text DEFAULT NULL,
  `request_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`request_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `task_logs`
--

CREATE TABLE `task_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `scheduled_task_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('running','success','failed') NOT NULL DEFAULT 'running',
  `started_at` timestamp NULL DEFAULT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `duration_ms` int(11) DEFAULT NULL,
  `memory_peak` int(11) DEFAULT NULL COMMENT 'Peak memory usage in bytes',
  `output` text DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `phone_country_code` varchar(5) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(500) DEFAULT NULL,
  `type` enum('customer','staff','admin') NOT NULL DEFAULT 'customer',
  `status` enum('active','inactive','suspended','banned') NOT NULL DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `last_user_agent` text DEFAULT NULL,
  `is_super_admin` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `locale` varchar(10) NOT NULL DEFAULT 'en',
  `timezone` varchar(50) NOT NULL DEFAULT 'UTC',
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `remember_token` varchar(100) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `company_id`, `uuid`, `name`, `username`, `email`, `phone`, `phone_country_code`, `password`, `avatar`, `type`, `status`, `email_verified_at`, `phone_verified_at`, `last_login_at`, `last_login_ip`, `last_user_agent`, `is_super_admin`, `two_factor_enabled`, `locale`, `timezone`, `metadata`, `remember_token`, `deleted_at`, `created_at`, `updated_at`) VALUES
(9, 1, '4dd8b7c5-cf44-4b66-8dc6-612a15211108', 'Sayed Imrose Abbas', 'user-nQXe', 'imrose@mazayahyper.com', '+966572218728', NULL, '$2y$12$7PbnonSfwQRUMwTuxZ.P6.oWBJqj4TDgDDj2MMjhqbnAnOluc7kRm', NULL, 'customer', 'active', '2026-07-15 12:34:06', '2026-09-15 09:11:17', '2026-09-22 07:03:28', '192.100.100.59', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 0, 0, 'en', 'Asia/Riyadh', '{\"email_notifications\":true,\"sms_notifications\":true}', NULL, NULL, '2026-07-13 07:52:22', '2026-09-22 07:03:28'),
(37, 1, 'd845d3ad-94c0-47f5-9a0f-b7994a9c70af', 'Mohd Rafiq Basha', 'mohd-rafiq-basha-LuJH', NULL, '+966559563675', NULL, '$2y$12$t9erWUttpPos3kSxYmuSm.a9GF/5wIyxDrSPnLza3yMKGVdIZ5vg2', NULL, 'customer', 'active', NULL, '2026-09-24 11:54:00', '2026-09-24 11:52:23', '66.212.122.160', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_7_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/439.4.980558000 Mobile/15E148 Safari/604.1', 0, 0, 'en', 'Asia/Riyadh', NULL, NULL, NULL, '2026-09-24 11:50:41', '2026-09-24 11:54:00');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('billing','shipping','both') NOT NULL DEFAULT 'both',
  `label` varchar(100) DEFAULT NULL,
  `address_line1` varchar(500) NOT NULL,
  `address_line2` varchar(500) DEFAULT NULL,
  `house_apt` varchar(100) DEFAULT NULL,
  `room_office` varchar(100) DEFAULT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `type`, `label`, `address_line1`, `address_line2`, `house_apt`, `room_office`, `landmark`, `city`, `state`, `postal_code`, `country`, `latitude`, `longitude`, `is_default`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 37, 'both', 'Home', 'Al Quds Street', NULL, NULL, NULL, NULL, 'Qatif', 'Eastern Province', '31911', 'Saudi Arabia', 26.5494773, 50.0153163, 1, NULL, '2026-09-24 11:52:56', '2026-09-24 11:52:56');

-- --------------------------------------------------------

--
-- Table structure for table `user_devices`
--

CREATE TABLE `user_devices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `device_type` enum('mobile','desktop','tablet','unknown') NOT NULL DEFAULT 'unknown',
  `device_os` varchar(100) DEFAULT NULL,
  `os_version` varchar(50) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `browser_version` varchar(50) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `mac_address` varchar(100) DEFAULT NULL,
  `fingerprint` varchar(255) DEFAULT NULL,
  `is_trusted` tinyint(1) NOT NULL DEFAULT 0,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_devices`
--

INSERT INTO `user_devices` (`id`, `user_id`, `device_name`, `device_type`, `device_os`, `os_version`, `browser`, `browser_version`, `ip_address`, `mac_address`, `fingerprint`, `is_trusted`, `last_used_at`, `created_at`, `updated_at`) VALUES
(2, 9, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Chrome', NULL, '127.0.0.1', NULL, 'b2ed54e088f9e9f048053a8c931661e9', 1, '2026-08-03 05:51:25', '2026-07-13 07:52:22', '2026-08-03 05:51:25'),
(4, 9, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Edge', NULL, '192.100.100.59', NULL, 'f9f08c338a39acf34253fb542aff9860', 0, '2026-07-14 08:06:37', '2026-07-14 08:06:37', '2026-07-14 08:06:37'),
(6, 9, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Chrome', NULL, '192.100.100.24', NULL, 'e3d430a51ffb4cfef7fd0eda65ec4c38', 0, '2026-08-01 13:26:42', '2026-07-15 03:29:41', '2026-08-01 13:26:42'),
(7, 9, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Edge', NULL, '127.0.0.1', NULL, 'bede555ab2688f074babc1992343a3d0', 0, '2026-07-27 06:40:40', '2026-07-20 09:12:37', '2026-07-27 06:40:40'),
(14, 9, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Edge', NULL, '127.0.0.1', NULL, 'a35c131ec58a633b1cbc5b926c281768', 0, '2026-08-03 08:38:33', '2026-08-03 08:37:43', '2026-08-03 08:38:33'),
(20, 9, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Chrome', NULL, '127.0.0.1', NULL, 'fda132d3fc6f8d6cbb8e9f0e2fb4e240', 0, '2026-08-31 05:18:26', '2026-08-11 05:11:52', '2026-08-31 05:18:26'),
(21, 9, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Edge', NULL, '192.100.100.59', NULL, 'a8c9671c2059df24222dd5ff8b930428', 0, '2026-09-02 08:54:47', '2026-09-02 08:54:47', '2026-09-02 08:54:47'),
(22, 9, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Chrome', NULL, '192.100.100.59', NULL, 'f9be547689bf46021ccf007fa9c23a7b', 0, '2026-09-16 10:00:32', '2026-09-14 15:49:26', '2026-09-16 10:00:32'),
(27, 9, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Chrome', NULL, '192.100.100.59', NULL, 'c70a685d459f8ec93a759e755c190d58', 0, '2026-09-22 07:03:28', '2026-09-21 07:59:16', '2026-09-22 07:03:28'),
(28, 37, 'Windows PC', 'desktop', 'Windows 10', NULL, 'Chrome', NULL, '87.109.226.178', NULL, '6e154ab0daaf281d73d167051c624db5', 1, '2026-09-24 11:50:41', '2026-09-24 11:50:41', '2026-09-24 11:50:41'),
(29, 37, 'iPhone', 'mobile', 'macOS', NULL, 'Safari', NULL, '66.212.122.160', NULL, '5874871430640cde205d24f6f4b71a51', 0, '2026-09-24 11:52:23', '2026-09-24 11:52:23', '2026-09-24 11:52:23');

-- --------------------------------------------------------

--
-- Table structure for table `user_payment_methods`
--

CREATE TABLE `user_payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `brand` varchar(50) NOT NULL,
  `masked_number` varchar(20) NOT NULL,
  `expiry` varchar(10) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `id_number` varchar(100) DEFAULT NULL,
  `id_type` varchar(50) DEFAULT NULL,
  `passport_number` varchar(50) DEFAULT NULL,
  `tax_number` varchar(50) DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_contact_phone` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `user_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `nationality`, `id_number`, `id_type`, `passport_number`, `tax_number`, `emergency_contact_name`, `emergency_contact_phone`, `created_at`, `updated_at`) VALUES
(2, 9, NULL, NULL, '1995-09-15', 'male', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-13 07:52:22', '2026-09-15 06:12:37'),
(18, 37, 'Mohd Rafiq Basha', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-24 11:50:41', '2026-09-24 11:50:41');

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `session_token_hash` varchar(255) NOT NULL,
  `token` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `device_id` bigint(20) UNSIGNED DEFAULT NULL,
  `location_city` varchar(100) DEFAULT NULL,
  `location_country` varchar(100) DEFAULT NULL,
  `location_lat` decimal(10,7) DEFAULT NULL,
  `location_lng` decimal(10,7) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `login_at` timestamp NULL DEFAULT NULL,
  `last_activity_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `logout_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_sessions`
--

INSERT INTO `user_sessions` (`id`, `company_id`, `user_id`, `session_id`, `session_token_hash`, `token`, `ip_address`, `user_agent`, `device_id`, `location_city`, `location_country`, `location_lat`, `location_lng`, `is_active`, `login_at`, `last_activity_at`, `expires_at`, `logout_at`, `updated_at`, `created_at`) VALUES
(1, 1, 37, NULL, 'd2f35893110a47aa7af91638687a4decaf151bb64fe1e87ff4811807a2dd0e84', NULL, '87.109.226.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 28, NULL, NULL, NULL, NULL, 1, '2026-09-24 11:50:41', '2026-09-24 11:50:41', '2026-10-24 11:50:41', NULL, '2026-09-24 11:50:41', '2026-09-24 11:50:41'),
(2, 1, 37, NULL, 'c8b0c5efb7fff265b8a5df36da6bc21ce8558deef84208dab7bc3bdc4b030025', NULL, '66.212.122.160', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_7_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/439.4.980558000 Mobile/15E148 Safari/604.1', 29, NULL, NULL, NULL, NULL, 1, '2026-09-24 11:52:23', '2026-09-24 11:52:23', '2026-10-24 11:52:23', NULL, '2026-09-24 11:52:23', '2026-09-24 11:52:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `activity_logs_module_action_index` (`module`,`action`),
  ADD KEY `activity_logs_log_type_created_at_index` (`log_type`,`created_at`),
  ADD KEY `activity_logs_created_at_index` (`created_at`);

--
-- Indexes for table `api_keys`
--
ALTER TABLE `api_keys`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `api_keys_key_hash_unique` (`key_hash`),
  ADD KEY `api_keys_company_id_is_active_index` (`company_id`,`is_active`),
  ADD KEY `api_keys_key_hash_is_active_index` (`key_hash`,`is_active`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_device_id_foreign` (`device_id`),
  ADD KEY `audit_logs_company_id_event_type_created_at_index` (`company_id`,`event_type`,`created_at`),
  ADD KEY `audit_logs_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `audit_logs_table_name_record_id_index` (`table_name`,`record_id`),
  ADD KEY `audit_logs_created_at_index` (`created_at`),
  ADD KEY `audit_logs_ip_address_index` (`ip_address`);

--
-- Indexes for table `backup_logs`
--
ALTER TABLE `backup_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `backup_logs_company_id_database_name_status_index` (`company_id`,`database_name`,`status`),
  ADD KEY `backup_logs_company_id_type_created_at_index` (`company_id`,`type`,`created_at`),
  ADD KEY `backup_logs_status_index` (`status`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `companies_code_unique` (`code`),
  ADD UNIQUE KEY `companies_slug_unique` (`slug`),
  ADD KEY `companies_parent_company_id_foreign` (`parent_company_id`),
  ADD KEY `companies_is_active_is_sandbox_index` (`is_active`,`is_sandbox`),
  ADD KEY `companies_code_index` (`code`);

--
-- Indexes for table `customer_notifications`
--
ALTER TABLE `customer_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_notifications_user_id_index` (`user_id`),
  ADD KEY `customer_notifications_channel_index` (`channel`),
  ADD KEY `customer_notifications_type_index` (`type`),
  ADD KEY `customer_notifications_status_index` (`status`),
  ADD KEY `customer_notifications_created_at_index` (`created_at`);

--
-- Indexes for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_logs_company_id_status_created_at_index` (`company_id`,`status`,`created_at`),
  ADD KEY `email_logs_to_email_created_at_index` (`to_email`,`created_at`),
  ADD KEY `email_logs_status_index` (`status`),
  ADD KEY `email_logs_created_at_index` (`created_at`);

--
-- Indexes for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_templates_company_id_template_key_unique` (`company_id`,`template_key`),
  ADD KEY `email_templates_company_id_is_active_index` (`company_id`,`is_active`);

--
-- Indexes for table `ip_whitelist`
--
ALTER TABLE `ip_whitelist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ip_whitelist_company_id_ip_address_purpose_unique` (`company_id`,`ip_address`,`purpose`),
  ADD KEY `ip_whitelist_company_id_is_active_index` (`company_id`,`is_active`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `login_attempts_company_id_status_created_at_index` (`company_id`,`status`,`created_at`),
  ADD KEY `login_attempts_user_id_status_index` (`user_id`,`status`),
  ADD KEY `login_attempts_ip_address_index` (`ip_address`),
  ADD KEY `login_attempts_email_index` (`email`),
  ADD KEY `login_attempts_created_at_index` (`created_at`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_company_id_name_guard_name_unique` (`company_id`,`name`,`guard_name`),
  ADD KEY `permissions_company_id_group_index` (`company_id`,`group`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_company_id_name_guard_name_unique` (`company_id`,`name`,`guard_name`),
  ADD KEY `roles_company_id_is_system_index` (`company_id`,`is_system`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `scheduled_tasks`
--
ALTER TABLE `scheduled_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scheduled_tasks_is_active_index` (`is_active`),
  ADD KEY `scheduled_tasks_last_status_index` (`last_status`);

--
-- Indexes for table `security_events`
--
ALTER TABLE `security_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `security_events_resolved_by_foreign` (`resolved_by`),
  ADD KEY `security_events_company_id_severity_is_resolved_index` (`company_id`,`severity`,`is_resolved`),
  ADD KEY `security_events_user_id_event_type_index` (`user_id`,`event_type`),
  ADD KEY `security_events_event_type_created_at_index` (`event_type`,`created_at`),
  ADD KEY `security_events_is_resolved_index` (`is_resolved`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_company_id_group_key_unique` (`company_id`,`group`,`key`),
  ADD KEY `settings_company_id_is_public_index` (`company_id`,`is_public`),
  ADD KEY `settings_group_index` (`group`);

--
-- Indexes for table `system_errors`
--
ALTER TABLE `system_errors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `system_errors_user_id_foreign` (`user_id`),
  ADD KEY `system_errors_company_id_level_created_at_index` (`company_id`,`level`,`created_at`),
  ADD KEY `system_errors_level_index` (`level`),
  ADD KEY `system_errors_created_at_index` (`created_at`);

--
-- Indexes for table `task_logs`
--
ALTER TABLE `task_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_logs_scheduled_task_id_status_index` (`scheduled_task_id`,`status`),
  ADD KEY `task_logs_scheduled_task_id_started_at_index` (`scheduled_task_id`,`started_at`),
  ADD KEY `task_logs_status_index` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_uuid_unique` (`uuid`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`),
  ADD KEY `users_company_id_type_status_index` (`company_id`,`type`,`status`),
  ADD KEY `users_email_status_index` (`email`,`status`),
  ADD KEY `users_uuid_index` (`uuid`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_addresses_user_id_is_default_index` (`user_id`,`is_default`),
  ADD KEY `user_addresses_user_id_type_index` (`user_id`,`type`);

--
-- Indexes for table `user_devices`
--
ALTER TABLE `user_devices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_devices_user_id_fingerprint_index` (`user_id`,`fingerprint`),
  ADD KEY `user_devices_user_id_is_trusted_index` (`user_id`,`is_trusted`),
  ADD KEY `user_devices_ip_address_index` (`ip_address`);

--
-- Indexes for table `user_payment_methods`
--
ALTER TABLE `user_payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_payment_methods_user_id_is_default_index` (`user_id`,`is_default`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_profiles_user_id_foreign` (`user_id`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_sessions_session_id_unique` (`session_id`),
  ADD KEY `user_sessions_device_id_foreign` (`device_id`),
  ADD KEY `user_sessions_user_id_is_active_index` (`user_id`,`is_active`),
  ADD KEY `user_sessions_user_id_last_activity_index` (`user_id`,`last_activity_at`),
  ADD KEY `user_sessions_session_id_index` (`session_id`),
  ADD KEY `user_sessions_company_id_foreign` (`company_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `api_keys`
--
ALTER TABLE `api_keys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `backup_logs`
--
ALTER TABLE `backup_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer_notifications`
--
ALTER TABLE `customer_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_templates`
--
ALTER TABLE `email_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ip_whitelist`
--
ALTER TABLE `ip_whitelist`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `scheduled_tasks`
--
ALTER TABLE `scheduled_tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `security_events`
--
ALTER TABLE `security_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_errors`
--
ALTER TABLE `system_errors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `task_logs`
--
ALTER TABLE `task_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_devices`
--
ALTER TABLE `user_devices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `user_payment_methods`
--
ALTER TABLE `user_payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `api_keys`
--
ALTER TABLE `api_keys`
  ADD CONSTRAINT `api_keys_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `audit_logs_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `user_devices` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `backup_logs`
--
ALTER TABLE `backup_logs`
  ADD CONSTRAINT `backup_logs_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `companies_parent_company_id_foreign` FOREIGN KEY (`parent_company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD CONSTRAINT `email_logs_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD CONSTRAINT `email_templates_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ip_whitelist`
--
ALTER TABLE `ip_whitelist`
  ADD CONSTRAINT `ip_whitelist_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD CONSTRAINT `login_attempts_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `login_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permissions`
--
ALTER TABLE `permissions`
  ADD CONSTRAINT `permissions_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `roles`
--
ALTER TABLE `roles`
  ADD CONSTRAINT `roles_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `security_events`
--
ALTER TABLE `security_events`
  ADD CONSTRAINT `security_events_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `security_events_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `security_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `settings_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_errors`
--
ALTER TABLE `system_errors`
  ADD CONSTRAINT `system_errors_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `system_errors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `task_logs`
--
ALTER TABLE `task_logs`
  ADD CONSTRAINT `task_logs_scheduled_task_id_foreign` FOREIGN KEY (`scheduled_task_id`) REFERENCES `scheduled_tasks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_devices`
--
ALTER TABLE `user_devices`
  ADD CONSTRAINT `user_devices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_payment_methods`
--
ALTER TABLE `user_payment_methods`
  ADD CONSTRAINT `user_payment_methods_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `user_sessions_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_sessions_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `user_devices` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
