-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 17, 2026 at 01:35 PM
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
-- Database: `garage_management_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin@gmail.com|127.0.0.1', 'i:1;', 1773093228),
('laravel-cache-admin@gmail.com|127.0.0.1:timer', 'i:1773093228;', 1773093228);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `id_number` varchar(255) DEFAULT NULL COMMENT 'National ID or Passport',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `email`, `address`, `id_number`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Robbin Ithai', '+254725153342', 'robbinithai@gmail.com', NULL, NULL, '2026-03-05 09:05:26', '2026-03-05 09:05:26', NULL),
(2, 'James Kamau', '0712345678', 'jkamau@gmail.com', 'Westlands, Nairobi', NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(3, 'Mary Wanjiru', '0723456789', 'mwanjiru@gmail.com', 'Langata, Nairobi', NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(4, 'Peter Omondi', '0734567890', 'pomondi@gmail.com', 'Kisumu', NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(5, 'Grace Achieng', '0745678901', 'gachieng@gmail.com', 'Mombasa', NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(6, 'David Mwangi', '0756789012', 'dmwangi@gmail.com', 'Thika', NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(7, 'david', '+25435471991', 'robbin@gmail.com', NULL, NULL, '2026-03-09 09:14:12', '2026-03-09 09:14:12', NULL),
(8, 'vivian', '+2543541991', 'vivian@gmail.com', NULL, NULL, '2026-03-09 09:34:11', '2026-03-09 09:34:11', NULL),
(9, 'rice', '+2543547177', 'rice@gmail.com', NULL, NULL, '2026-03-09 18:16:22', '2026-03-09 18:16:22', NULL),
(10, 'sisi', '072535522', 'sisi@gmail.com', NULL, NULL, '2026-03-09 18:28:12', '2026-03-09 18:28:12', NULL),
(11, 'Test Case 1', '0700000001', 'tast@gmail.com', NULL, NULL, '2026-03-09 18:59:33', '2026-03-09 18:59:33', NULL),
(12, 'Test User', '+254712345678', NULL, NULL, NULL, '2026-03-09 19:35:38', '2026-03-09 19:35:38', NULL),
(13, 'REAGAN ITHAI', '0719206429', 'reagan@gmail.com', NULL, NULL, '2026-03-11 09:19:55', '2026-03-11 09:19:55', NULL),
(14, 'nanis', '0722314528', 'nanis@gmail.com', NULL, NULL, '2026-03-11 12:50:04', '2026-03-11 12:50:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000001_create_customers_table', 1),
(5, '2024_01_01_000002_create_vehicles_table', 1),
(6, '2024_01_01_000003_create_services_table', 1),
(7, '2024_01_01_000004_create_service_checklists_table', 1),
(8, '2024_01_01_000005_create_repairs_table', 1),
(9, '2024_01_01_000006_create_parts_table', 1),
(10, '2024_01_01_000007_create_payments_table', 1),
(11, '2026_03_09_120314_create_service_types_table', 1),
(12, '2026_03_09_120336_add_service_type_id_to_services_table', 1),
(13, '2026_03_09_121310_make_service_type_nullable', 1),
(14, '2026_03_09_221255_add_mpesa_fields_to_payments_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `parts`
--

CREATE TABLE `parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `part_name` varchar(255) NOT NULL,
  `part_number` varchar(255) DEFAULT NULL COMMENT 'Manufacturer part number',
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) GENERATED ALWAYS AS (`quantity` * `unit_price`) STORED,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_method` enum('Cash','M-Pesa') NOT NULL,
  `mpesa_transaction_code` varchar(255) DEFAULT NULL COMMENT 'M-Pesa transaction code e.g. QGH7XK12AB',
  `mpesa_phone` varchar(255) DEFAULT NULL COMMENT 'M-Pesa phone number used',
  `merchant_request_id` varchar(255) DEFAULT NULL,
  `checkout_request_id` varchar(255) DEFAULT NULL,
  `payment_status` enum('Unpaid','Partial','Paid') NOT NULL DEFAULT 'Unpaid',
  `notes` text DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `received_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `service_id`, `amount_paid`, `payment_method`, `mpesa_transaction_code`, `mpesa_phone`, `merchant_request_id`, `checkout_request_id`, `payment_status`, `notes`, `paid_at`, `received_by`, `created_at`, `updated_at`) VALUES
(1, 13, 5000.00, 'Cash', NULL, NULL, NULL, NULL, 'Paid', NULL, '2026-03-09 19:25:09', 5, '2026-03-09 19:25:09', '2026-03-09 19:25:09'),
(2, 2, 1500.00, 'Cash', NULL, NULL, NULL, NULL, 'Paid', NULL, '2026-03-09 19:32:10', 5, '2026-03-09 19:32:10', '2026-03-09 19:32:10'),
(3, 14, 5000.00, 'Cash', NULL, NULL, NULL, NULL, 'Paid', NULL, '2026-03-09 19:36:35', 5, '2026-03-09 19:36:35', '2026-03-09 19:36:35'),
(4, 15, 10000.00, 'M-Pesa', NULL, '+254725153342', '39e9-4f5c-aad7-965ade3b6911399', 'ws_CO_11032026150008283725153342', 'Unpaid', 'STK Push Initiated', '2026-03-11 09:00:11', 3, '2026-03-11 09:00:11', '2026-03-11 09:00:11'),
(5, 16, 10000.00, 'M-Pesa', NULL, '0719206429', '39e9-4f5c-aad7-965ade3b6911915', 'ws_CO_11032026152007317719206429', 'Unpaid', 'STK Push Initiated', '2026-03-11 09:20:09', 3, '2026-03-11 09:20:09', '2026-03-11 09:20:09'),
(6, 17, 5000.00, 'M-Pesa', NULL, '0722314528', '39e9-4f5c-aad7-965ade3b69118898', 'ws_CO_11032026185031961722314528', 'Unpaid', 'STK Push Initiated', '2026-03-11 12:50:31', 3, '2026-03-11 12:50:31', '2026-03-11 12:50:31');

-- --------------------------------------------------------

--
-- Table structure for table `repairs`
--

CREATE TABLE `repairs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `diagnosis` varchar(255) NOT NULL COMMENT 'Problem identified',
  `repair_action` text NOT NULL COMMENT 'Action taken to fix the problem',
  `repair_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `garage_entry_no` varchar(255) NOT NULL COMMENT 'Auto-generated entry number e.g. AGMS-2024-0001',
  `vehicle_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `service_type` varchar(255) DEFAULT NULL,
  `driver_name` varchar(255) NOT NULL,
  `driver_phone` varchar(255) NOT NULL,
  `driver_email` varchar(255) DEFAULT NULL,
  `mileage_at_service` int(10) UNSIGNED NOT NULL COMMENT 'Odometer reading at time of service',
  `next_service_mileage` int(10) UNSIGNED DEFAULT NULL COMMENT 'Mileage for next service',
  `next_service_date` date DEFAULT NULL,
  `status` enum('Open','In Progress','Completed','Closed') NOT NULL DEFAULT 'Open',
  `notes` text DEFAULT NULL,
  `labour_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `parts_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `service_type_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `garage_entry_no`, `vehicle_id`, `customer_id`, `service_type`, `driver_name`, `driver_phone`, `driver_email`, `mileage_at_service`, `next_service_mileage`, `next_service_date`, `status`, `notes`, `labour_cost`, `parts_cost`, `total_cost`, `created_by`, `created_at`, `updated_at`, `deleted_at`, `service_type_id`) VALUES
(1, 'AGMS-2026-0001', 1, 1, 'Regular', 'ROBBIN', '+254725153342', 'robbinithai@gmail.com', 1838183818, 1838188818, '2026-06-03', 'In Progress', NULL, 10000.00, 0.00, 0.00, 2, '2026-03-05 09:05:26', '2026-03-05 09:07:06', NULL, NULL),
(2, 'AGMS-2024-0001', 2, 2, 'Regular', 'James Kamau', '0712345678', NULL, 40000, 45000, '2026-03-04', 'Closed', NULL, 1500.00, 0.00, 1500.00, 4, '2025-12-04 08:29:26', '2026-03-09 08:29:26', NULL, NULL),
(3, 'AGMS-2026-0002', 1, 1, 'Full', 'ROBBIN', '+254725153342', 'robbinithai@gmail.com', 100000, 110000, '2026-09-05', 'In Progress', 'FRONT MOUNT INTERCOOLER', 30000.00, 0.00, 0.00, 3, '2026-03-09 08:57:37', '2026-03-09 08:57:55', NULL, NULL),
(4, 'AGMS-2026-0003', 7, 1, 'Full', 'ROBBIN', '+25435471991', 'RIVV@GMAIL.COM', 100000, 110000, '2026-09-05', 'In Progress', NULL, 10000.00, 0.00, 0.00, 3, '2026-03-09 09:00:29', '2026-03-09 09:00:43', NULL, NULL),
(5, 'AGMS-2026-0004', 8, 7, NULL, 'ROBBIN', '+25435471991', 'robbinithai@gmail.com', 200000, 205000, '2026-06-07', 'In Progress', NULL, 8000.00, 0.00, 0.00, 3, '2026-03-09 09:14:12', '2026-03-09 09:14:30', NULL, 4),
(6, 'AGMS-2026-0005', 9, 1, NULL, 'ROBBIN', '+2543544491', NULL, 1000, 6000, '2026-06-07', 'In Progress', NULL, 15000.00, 0.00, 0.00, 3, '2026-03-09 09:18:10', '2026-03-09 09:18:25', NULL, 5),
(7, 'AGMS-2026-0006', 10, 8, NULL, 'David', '+25471233010', NULL, 50000, 55000, '2026-06-07', 'In Progress', NULL, 10000.00, 0.00, 0.00, 3, '2026-03-09 09:34:11', '2026-03-09 09:35:04', NULL, 2),
(8, 'AGMS-2026-0007', 10, 8, NULL, 'vivian', '+2543544491', 'robbinithai@gmail.com', 50000, 55000, '2026-06-07', 'In Progress', 'ttt', 8000.00, 0.00, 0.00, 3, '2026-03-09 17:28:55', '2026-03-09 17:29:04', NULL, 4),
(9, 'AGMS-2026-0008', 11, 9, NULL, 'rice', '+25435471991', NULL, 100000, 105000, '2026-06-07', 'Open', 'rt546trfg', 20000.00, 0.00, 0.00, 3, '2026-03-09 18:16:23', '2026-03-09 18:16:23', NULL, 6),
(10, 'AGMS-2026-0009', 12, 10, NULL, 'sisi', '075255262', NULL, 100000, 105000, '2026-06-07', 'Open', 'paint correction', 10000.00, 0.00, 0.00, 3, '2026-03-09 18:28:12', '2026-03-09 18:28:12', NULL, 2),
(11, 'AGMS-2026-0010', 13, 1, NULL, 'tir', '+25435471991', NULL, 1480000, 1485000, '2026-06-07', 'Open', 'knocking sound', 20000.00, 0.00, 0.00, 3, '2026-03-09 18:33:45', '2026-03-09 18:33:45', NULL, 6),
(12, 'AGMS-2026-0011', 14, 1, NULL, 'robbi', '+254356691', NULL, 258000, 263000, '2026-06-07', 'Open', NULL, 6000.00, 0.00, 0.00, 3, '2026-03-09 18:40:30', '2026-03-09 18:40:30', NULL, 7),
(13, 'AGMS-2026-0012', 15, 11, NULL, 'Test Driver', '0711111111', NULL, 50000, 55000, '2026-06-07', 'Open', NULL, 5000.00, 0.00, 5000.00, 5, '2026-03-09 18:59:33', '2026-03-09 18:59:33', NULL, 1),
(14, 'AGMS-2026-0013', 16, 12, NULL, 'Test Driver', '0712345678', NULL, 50000, 55000, '2026-06-07', 'Open', NULL, 5000.00, 0.00, 5000.00, 5, '2026-03-09 19:35:38', '2026-03-09 19:35:38', NULL, 1),
(15, 'AGMS-2026-0014', 16, 12, NULL, 'Test Driver', '0712345678', 'klllll@gmail.com', 50000, 60000, '2026-09-05', 'Open', NULL, 10000.00, 0.00, 10000.00, 5, '2026-03-09 19:51:17', '2026-03-09 19:51:17', NULL, 2),
(16, 'AGMS-2026-0015', 17, 13, NULL, 'reagan', '0719206429', NULL, 100, 10100, '2026-09-07', 'Open', 'check everything', 10000.00, 0.00, 10000.00, 3, '2026-03-11 09:19:55', '2026-03-11 09:19:55', NULL, 2),
(17, 'AGMS-2026-0016', 18, 14, NULL, 'nanis', '0722314528', NULL, 1, 5001, '2026-06-09', 'Open', NULL, 5000.00, 0.00, 5000.00, 3, '2026-03-11 12:50:04', '2026-03-11 12:50:04', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `service_checklists`
--

CREATE TABLE `service_checklists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `oil_and_filter` tinyint(1) NOT NULL DEFAULT 0,
  `oil_and_filter_note` varchar(255) DEFAULT NULL,
  `all_fluids` tinyint(1) NOT NULL DEFAULT 0,
  `all_fluids_note` varchar(255) DEFAULT NULL,
  `tires` tinyint(1) NOT NULL DEFAULT 0,
  `tires_note` varchar(255) DEFAULT NULL,
  `belts_and_hoses` tinyint(1) NOT NULL DEFAULT 0,
  `belts_and_hoses_note` varchar(255) DEFAULT NULL,
  `lubricate_chassis` tinyint(1) NOT NULL DEFAULT 0,
  `lubricate_chassis_note` varchar(255) DEFAULT NULL,
  `brakes_and_wheel_bearings` tinyint(1) NOT NULL DEFAULT 0,
  `brakes_and_wheel_bearings_note` varchar(255) DEFAULT NULL,
  `engine_thermostat` tinyint(1) NOT NULL DEFAULT 0,
  `engine_thermostat_note` varchar(255) DEFAULT NULL,
  `spark_plugs` tinyint(1) NOT NULL DEFAULT 0,
  `spark_plugs_note` varchar(255) DEFAULT NULL,
  `cooling_system` tinyint(1) NOT NULL DEFAULT 0,
  `cooling_system_note` varchar(255) DEFAULT NULL,
  `leaks_check` tinyint(1) NOT NULL DEFAULT 0,
  `leaks_check_note` varchar(255) DEFAULT NULL,
  `air_filter` tinyint(1) NOT NULL DEFAULT 0,
  `air_filter_note` varchar(255) DEFAULT NULL,
  `battery` tinyint(1) NOT NULL DEFAULT 0,
  `battery_note` varchar(255) DEFAULT NULL,
  `brake_fluid` tinyint(1) NOT NULL DEFAULT 0,
  `brake_fluid_note` varchar(255) DEFAULT NULL,
  `washer_fluid` tinyint(1) NOT NULL DEFAULT 0,
  `washer_fluid_note` varchar(255) DEFAULT NULL,
  `wiper_blades` tinyint(1) NOT NULL DEFAULT 0,
  `wiper_blades_note` varchar(255) DEFAULT NULL,
  `lights` tinyint(1) NOT NULL DEFAULT 0,
  `lights_note` varchar(255) DEFAULT NULL,
  `exhaust` tinyint(1) NOT NULL DEFAULT 0,
  `exhaust_note` varchar(255) DEFAULT NULL,
  `shock_absorbers` tinyint(1) NOT NULL DEFAULT 0,
  `shock_absorbers_note` varchar(255) DEFAULT NULL,
  `transmission_fluid` tinyint(1) NOT NULL DEFAULT 0,
  `transmission_fluid_note` varchar(255) DEFAULT NULL,
  `general_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_checklists`
--

INSERT INTO `service_checklists` (`id`, `service_id`, `oil_and_filter`, `oil_and_filter_note`, `all_fluids`, `all_fluids_note`, `tires`, `tires_note`, `belts_and_hoses`, `belts_and_hoses_note`, `lubricate_chassis`, `lubricate_chassis_note`, `brakes_and_wheel_bearings`, `brakes_and_wheel_bearings_note`, `engine_thermostat`, `engine_thermostat_note`, `spark_plugs`, `spark_plugs_note`, `cooling_system`, `cooling_system_note`, `leaks_check`, `leaks_check_note`, `air_filter`, `air_filter_note`, `battery`, `battery_note`, `brake_fluid`, `brake_fluid_note`, `washer_fluid`, `washer_fluid_note`, `wiper_blades`, `wiper_blades_note`, `lights`, `lights_note`, `exhaust`, `exhaust_note`, `shock_absorbers`, `shock_absorbers_note`, `transmission_fluid`, `transmission_fluid_note`, `general_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 'TIRE', '2026-03-05 09:05:26', '2026-03-05 09:07:06'),
(2, 2, 1, 'Changed 5W-30', 1, 'All topped up', 1, 'Pressure set to 32 PSI', 1, 'OK', 1, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26'),
(3, 3, 1, NULL, 1, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 08:57:37', '2026-03-09 08:57:55'),
(4, 4, 1, NULL, 1, NULL, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 09:00:29', '2026-03-09 09:00:43'),
(5, 5, 1, NULL, 0, NULL, 1, NULL, 1, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 09:14:12', '2026-03-09 09:14:30'),
(6, 6, 1, NULL, 1, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 09:18:10', '2026-03-09 09:18:25'),
(7, 7, 1, NULL, 1, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 09:34:11', '2026-03-09 09:35:04'),
(8, 8, 1, NULL, 1, NULL, 1, NULL, 0, NULL, 1, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 17:28:55', '2026-03-09 17:29:04'),
(9, 9, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 18:16:23', '2026-03-09 18:16:23'),
(10, 10, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 18:28:12', '2026-03-09 18:28:12'),
(11, 11, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 18:33:45', '2026-03-09 18:33:45'),
(12, 12, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 18:40:30', '2026-03-09 18:40:30'),
(13, 13, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 18:59:33', '2026-03-09 18:59:33'),
(14, 14, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 19:35:38', '2026-03-09 19:35:38'),
(15, 15, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-09 19:51:17', '2026-03-09 19:51:17'),
(16, 16, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-11 09:19:55', '2026-03-11 09:19:55'),
(17, 17, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '2026-03-11 12:50:04', '2026-03-11 12:50:04');

-- --------------------------------------------------------

--
-- Table structure for table `service_types`
--

CREATE TABLE `service_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `labour_cost` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `estimated_duration_minutes` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_types`
--

INSERT INTO `service_types` (`id`, `name`, `description`, `labour_cost`, `is_active`, `estimated_duration_minutes`, `created_at`, `updated_at`) VALUES
(1, 'Regular Service', 'Standard vehicle maintenance including oil change, filter replacement, and fluid checks', 5000.00, 1, 60, '2026-03-09 09:05:43', '2026-03-09 09:05:43'),
(2, 'Full Service', 'Comprehensive service including regular service plus spark plugs, air filter, and battery check', 10000.00, 1, 120, '2026-03-09 09:05:43', '2026-03-09 09:05:43'),
(3, 'Oil Change', 'Oil and oil filter replacement', 2000.00, 1, 30, '2026-03-09 09:05:43', '2026-03-09 09:05:43'),
(4, 'Electrical Repair', 'Diagnosis and repair of electrical system faults', 8000.00, 1, 90, '2026-03-09 09:05:43', '2026-03-09 09:05:43'),
(5, 'Body Work', 'Dent removal, panel replacement, and paint work', 15000.00, 1, 240, '2026-03-09 09:05:43', '2026-03-09 09:05:43'),
(6, 'Engine Repair', 'Major engine repairs and overhaul', 20000.00, 1, 300, '2026-03-09 09:05:43', '2026-03-09 09:05:43'),
(7, 'Brake Service', 'Brake pad replacement, disc machining, and fluid flush', 6000.00, 1, 75, '2026-03-09 09:05:43', '2026-03-09 09:05:43'),
(8, 'Transmission Repair', 'Transmission fluid change, filter replacement, or major repair', 18000.00, 1, 180, '2026-03-09 09:05:43', '2026-03-09 09:05:43');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('N7kw4nj6x0m7nKhewu4wqurtl5zqP359VUxOtz0O', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU3VRUzQzR1A1M0p3ZnIxWkZ5T2ZPNGlpbk9ZdHhmdGVXcE1UdEJGMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1773243977),
('RDUgLH9lG2n57XbFpMu9v90eOuM0vXtBQF2p5U8o', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYkRFR3RIQUM3clZybkZtUldabGtQRmpkdEkxOEhQNHppdGdvRUxpdSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQyOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvc2VydmljZXMvMTcvcGF5bWVudHMiO3M6NToicm91dGUiO3M6MjQ6InBheW1lbnRzLmluZGV4Rm9yU2VydmljZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1773244231);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Robbin Ithai', 'robbinithai@gmail.com', NULL, '$2y$12$/ta.i8z2vawRsu3i9dy9LuDdJFLn.TVPRqY9hNkMNEa1VfbXIYpH6', NULL, '2026-03-04 09:46:02', '2026-03-04 09:46:02'),
(2, 'Robbin Ithai', 'robbin@gmail.com', NULL, '$2y$12$4MGZ6T/nkZI7gOOK6jeycud24w6qerWpggjqh5NMzXb6SoWCp/VVK', NULL, '2026-03-05 08:30:48', '2026-03-05 08:30:48'),
(3, 'Admin User', 'admin@agms.co.ke', NULL, '$2y$12$1OX5hpbxEqTZKzBzFADue.47QTBys3fUAFn7Suskwir4gtad5ibgi', NULL, '2026-03-09 08:29:25', '2026-03-09 08:29:25'),
(4, 'John Mechanic', 'john@agms.co.ke', NULL, '$2y$12$t3C8QZydZITRDz.wadHNGOLnYLw3tIBkPlLse7Po1MrPi8yuBZu7G', NULL, '2026-03-09 08:29:25', '2026-03-09 08:29:25'),
(5, 'Test Admin', 'testadmin@example.com', NULL, '$2y$12$Havl5h5TJCOTbcOq89JwvOVw1I5hIgpSDwWCp4dE3Ow8DHQrbWvkm', NULL, '2026-03-09 18:54:30', '2026-03-09 18:54:30');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `plate_number` varchar(255) NOT NULL,
  `make` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `category` enum('Car','Van','Mini Truck','Truck','Trailer') NOT NULL,
  `chassis_number` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `year_of_manufacture` year(4) DEFAULT NULL,
  `current_mileage` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Odometer reading in KMs',
  `next_service_mileage` int(10) UNSIGNED DEFAULT NULL,
  `next_service_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `customer_id`, `plate_number`, `make`, `model`, `category`, `chassis_number`, `color`, `year_of_manufacture`, `current_mileage`, `next_service_mileage`, `next_service_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'KBR 377V', 'toyota', 'Noah', 'Car', '28883882', NULL, NULL, 100000, 110000, '2026-09-05', '2026-03-05 09:05:26', '2026-03-09 08:57:37', NULL),
(2, 2, 'KDA 123A', 'Toyota', 'Hilux', 'Truck', 'TN12345678', 'White', '2019', 45000, NULL, NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(3, 3, 'KCB 456B', 'Nissan', 'X-Trail', 'Car', 'NS23456789', 'Silver', '2020', 30000, NULL, NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(4, 4, 'KBZ 789C', 'Toyota', 'Premio', 'Car', 'TP34567890', 'Black', '2018', 78000, NULL, NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(5, 5, 'KDF 321D', 'Isuzu', 'NKR', 'Mini Truck', 'IZ45678901', 'Blue', '2017', 95000, NULL, NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(6, 6, 'KCA 654E', 'Subaru', 'Forester', 'Car', 'SB56789012', 'Red', '2021', 15000, NULL, NULL, '2026-03-09 08:29:26', '2026-03-09 08:29:26', NULL),
(7, 1, 'KDD 456T', 'RANGE ROVER', 'SVR', 'Car', '43242241', NULL, NULL, 100000, 110000, '2026-09-05', '2026-03-09 09:00:29', '2026-03-09 09:00:29', NULL),
(8, 7, 'KDR 445V', 'mazda', 'axela', 'Car', '44848484', NULL, NULL, 200000, 205000, '2026-06-07', '2026-03-09 09:14:12', '2026-03-09 09:14:12', NULL),
(9, 1, 'KDR 456T', 'toyota', 'crown athlete', 'Car', '31231313', NULL, NULL, 1000, 6000, '2026-06-07', '2026-03-09 09:18:10', '2026-03-09 09:18:10', NULL),
(10, 8, 'KDR 333Z', 'Toyota', 'Vellfire', 'Car', '5699999', NULL, NULL, 50000, 55000, '2026-06-07', '2026-03-09 09:34:11', '2026-03-09 09:34:11', NULL),
(11, 9, 'DRR 334R', 'mazda', 'crown athlete', 'Car', '43231155145', NULL, NULL, 100000, 105000, '2026-06-07', '2026-03-09 18:16:23', '2026-03-09 18:16:23', NULL),
(12, 10, 'KAV 331A', 'Toyota', 'Noah', 'Car', '76182409', NULL, NULL, 100000, 105000, '2026-06-07', '2026-03-09 18:28:12', '2026-03-09 18:28:12', NULL),
(13, 1, 'KDV 111T', 'Dodge', 'SRT', 'Car', '4567890-000', NULL, NULL, 1480000, 1485000, '2026-06-07', '2026-03-09 18:33:45', '2026-03-09 18:33:45', NULL),
(14, 1, 'KDR 122T', 'Dodge', 'Vellfire', 'Car', '456543234567', NULL, NULL, 258000, 263000, '2026-06-07', '2026-03-09 18:40:30', '2026-03-09 18:40:30', NULL),
(15, 11, 'KCC 001X', 'Toyota', 'hilux', 'Car', '234445', NULL, NULL, 50000, 55000, '2026-06-07', '2026-03-09 18:59:33', '2026-03-09 18:59:33', NULL),
(16, 12, 'KCA 123T', 'Acura', 'Hilux', 'Car', NULL, NULL, NULL, 50000, 60000, '2026-09-05', '2026-03-09 19:35:38', '2026-03-09 19:51:17', NULL),
(17, 13, 'KDX 111O', 'Mercedes-Benz', 'G wagon', 'Car', '679978979', NULL, NULL, 100, 10100, '2026-09-07', '2026-03-11 09:19:55', '2026-03-11 09:19:55', NULL),
(18, 14, 'KDX 100T', 'Ferrari', 'LA ferarii', 'Car', '67798888', NULL, NULL, 1, 5001, '2026-06-09', '2026-03-11 12:50:04', '2026-03-11 12:50:04', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_phone_unique` (`phone`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parts`
--
ALTER TABLE `parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parts_service_id_foreign` (`service_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_service_id_foreign` (`service_id`),
  ADD KEY `payments_received_by_foreign` (`received_by`);

--
-- Indexes for table `repairs`
--
ALTER TABLE `repairs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `repairs_service_id_foreign` (`service_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_garage_entry_no_unique` (`garage_entry_no`),
  ADD KEY `services_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `services_customer_id_foreign` (`customer_id`),
  ADD KEY `services_created_by_foreign` (`created_by`),
  ADD KEY `services_service_type_id_foreign` (`service_type_id`);

--
-- Indexes for table `service_checklists`
--
ALTER TABLE `service_checklists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_checklists_service_id_unique` (`service_id`);

--
-- Indexes for table `service_types`
--
ALTER TABLE `service_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_types_name_unique` (`name`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehicles_plate_number_unique` (`plate_number`),
  ADD UNIQUE KEY `vehicles_chassis_number_unique` (`chassis_number`),
  ADD KEY `vehicles_customer_id_foreign` (`customer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `parts`
--
ALTER TABLE `parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `repairs`
--
ALTER TABLE `repairs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `service_checklists`
--
ALTER TABLE `service_checklists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `service_types`
--
ALTER TABLE `service_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `parts`
--
ALTER TABLE `parts`
  ADD CONSTRAINT `parts_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `repairs`
--
ALTER TABLE `repairs`
  ADD CONSTRAINT `repairs_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `services_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `services_service_type_id_foreign` FOREIGN KEY (`service_type_id`) REFERENCES `service_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `services_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `service_checklists`
--
ALTER TABLE `service_checklists`
  ADD CONSTRAINT `service_checklists_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
