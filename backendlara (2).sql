-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 01:49 PM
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
-- Database: `backendlara`
--

-- --------------------------------------------------------

--
-- Table structure for table `confirmations`
--

CREATE TABLE `confirmations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `router_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `connected_devices`
--

CREATE TABLE `connected_devices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `router_id` bigint(20) UNSIGNED NOT NULL,
  `hostname` varchar(255) DEFAULT NULL,
  `mac_address` varchar(255) NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `last_seen_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `division_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `division_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'Dhaka', NULL, NULL),
(2, 1, 'Gazipur', NULL, NULL),
(3, 2, 'Comilla', NULL, NULL),
(4, 2, 'Noakhali', NULL, NULL),
(5, 3, 'Sylhet Sadar', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `divisions`
--

CREATE TABLE `divisions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `divisions`
--

INSERT INTO `divisions` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Dhaka', NULL, NULL),
(2, 'Chittagong', NULL, NULL),
(3, 'Sylhet', NULL, NULL);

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
-- Table structure for table `isps`
--

CREATE TABLE `isps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `isps`
--

INSERT INTO `isps` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'BTCL', '2025-09-14 22:26:11', '2025-09-14 22:26:11'),
(2, 'Grameenphone', '2025-09-14 22:26:11', '2025-09-14 22:26:11'),
(3, 'Robi Axiata', '2025-09-14 22:26:11', '2025-09-14 22:26:11'),
(4, 'Banglalink', '2025-09-14 22:26:11', '2025-09-14 22:26:11'),
(5, 'Amber IT', '2025-09-14 22:26:11', '2025-09-14 22:26:11'),
(6, 'Link3 Technologies', '2025-09-14 22:26:11', '2025-09-14 22:26:11'),
(7, 'Carnival Internet', '2025-09-14 22:26:11', '2025-09-14 22:26:11');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_09_03_024350_create_permission_tables', 1),
(6, '2025_09_03_031022_add_username_to_users_table', 1),
(7, '2025_09_03_042419_add_is_active_to_users_table', 1),
(8, '2025_09_03_043138_create_ministries_and_user_ministry_tables', 1),
(9, '2025_09_03_055821_create_ministries_table', 1),
(10, '2025_09_03_055846_create_user_ministry_table', 1),
(11, '2025_09_03_072546_add_password_plain_to_users_table', 1),
(12, '2025_09_06_225738_create_isps_table', 1),
(13, '2025_09_06_225901_add_isp_id_to_users_table', 1),
(14, '2025_09_06_233727_add_phone_numbers_to_users_table', 1),
(15, '2025_09_07_003108_create_routers_table', 1),
(16, '2025_09_07_003301_add_created_by_to_users_table', 1),
(17, '2025_09_07_031043_create_jobs_table', 1),
(18, '2025_09_07_041329_create_router_telemetry_table', 1),
(19, '2025_09_07_044518_add_details_to_routers_table', 1),
(20, '2025_09_07_044618_create_confirmations_table', 1),
(21, '2025_09_07_044650_create_connected_devices_table', 1),
(22, '2025_09_07_053510_add_status_to_router_telemetry_table', 1),
(23, '2025_09_07_081732_add_genieacs_keys_to_routers_table', 1),
(24, '2025_09_07_081855_fix_router_telemetry_timestamps_and_status', 1),
(25, '2025_09_07_123502_fix_router_telemetry_columns', 1),
(26, '2025_09_12_064557_create_router_outages_table', 1),
(27, '2025_09_13_115048_add_address_fields_to_users_table', 1),
(28, '2025_09_14_042612_divisions', 1),
(29, '2025_09_14_042659_districts', 1),
(30, '2025_09_14_042718_upazilas', 1),
(31, '2025_09_14_042736_unions', 1),
(32, '2025_09_14_090556_add_project_details_to_users_table', 1),
(33, '2025_09_15_035702_add_institution_details_to_routers_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ministries`
--

CREATE TABLE `ministries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ministries`
--

INSERT INTO `ministries` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Primary Education', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(2, 'Sec & Higher Edu', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(3, 'Health Service', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(4, 'Madrasa Education', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(5, 'Social Services', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(6, 'Land Reform Board', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(7, 'Diabetic Association', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(8, 'National University', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(9, 'Technical Education', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(10, 'Ministry of Law', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(11, 'Govt. Organization', '2025-09-14 22:26:10', '2025-09-14 22:26:10');

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_permissions`
--

INSERT INTO `model_has_permissions` (`permission_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 2),
(1, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 2),
(5, 'App\\Models\\User', 2),
(5, 'App\\Models\\User', 3),
(6, 'App\\Models\\User', 2),
(7, 'App\\Models\\User', 2),
(8, 'App\\Models\\User', 2),
(8, 'App\\Models\\User', 3),
(9, 'App\\Models\\User', 2),
(9, 'App\\Models\\User', 3),
(10, 'App\\Models\\User', 2),
(10, 'App\\Models\\User', 3),
(11, 'App\\Models\\User', 2),
(11, 'App\\Models\\User', 3),
(12, 'App\\Models\\User', 2),
(12, 'App\\Models\\User', 3),
(13, 'App\\Models\\User', 2),
(13, 'App\\Models\\User', 3),
(14, 'App\\Models\\User', 2),
(14, 'App\\Models\\User', 3),
(15, 'App\\Models\\User', 2),
(15, 'App\\Models\\User', 3),
(16, 'App\\Models\\User', 2),
(16, 'App\\Models\\User', 3),
(17, 'App\\Models\\User', 2),
(17, 'App\\Models\\User', 3),
(18, 'App\\Models\\User', 2),
(19, 'App\\Models\\User', 2),
(19, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3);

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
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view_dashboard', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(2, 'view_admins', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(3, 'view_project_admins', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(4, 'view_supervisors', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(5, 'view_project_supervisors', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(6, 'view_ministry_admins', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(7, 'view_ministry_managers', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(8, 'view_project_managers', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(9, 'view_institutions', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(10, 'view_reports', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(11, 'view_routers', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(12, 'view_qc', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(13, 'view_qos', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(14, 'create_users', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(15, 'edit_users', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(16, 'delete_users', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(17, 'activate_users', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(18, 'manage_permissions', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(19, 'user.create.ministry_manager', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(2, 'admin', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(3, 'project_admin', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(4, 'ministry_admin', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(5, 'project_manager', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(6, 'ministry_manager', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(7, 'project_supervisor', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10'),
(8, 'supervisor', 'web', '2025-09-14 22:26:10', '2025-09-14 22:26:10');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(5, 3),
(6, 1),
(7, 1),
(7, 4),
(8, 1),
(8, 3),
(9, 1),
(9, 3),
(9, 4),
(9, 5),
(9, 6),
(9, 7),
(9, 8),
(10, 1),
(10, 3),
(10, 4),
(10, 7),
(11, 1),
(11, 3),
(11, 4),
(11, 5),
(11, 6),
(11, 7),
(12, 1),
(12, 3),
(12, 4),
(12, 7),
(13, 1),
(13, 3),
(13, 4),
(13, 7),
(14, 1),
(14, 3),
(15, 1),
(15, 3),
(15, 4),
(16, 1),
(16, 3),
(16, 4),
(17, 1),
(17, 3),
(17, 4),
(18, 1),
(19, 1),
(19, 4);

-- --------------------------------------------------------

--
-- Table structure for table `routers`
--

CREATE TABLE `routers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `institution_name` varchar(255) DEFAULT NULL,
  `internet_id` varchar(255) DEFAULT NULL,
  `connection_code` varchar(255) DEFAULT NULL,
  `edc_book_sl_no` varchar(255) DEFAULT NULL,
  `pop_code` varchar(255) DEFAULT NULL,
  `has_electricity` tinyint(1) NOT NULL DEFAULT 1,
  `emis_code` varchar(255) DEFAULT NULL,
  `head_name` varchar(255) DEFAULT NULL,
  `head_mobile` varchar(255) DEFAULT NULL,
  `assistant_name` varchar(255) DEFAULT NULL,
  `assistant_mobile` varchar(255) DEFAULT NULL,
  `division` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `upazila` varchar(255) DEFAULT NULL,
  `union` varchar(255) DEFAULT NULL,
  `village` varchar(255) DEFAULT NULL,
  `address_direction` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `genieacs_id` varchar(255) DEFAULT NULL,
  `ministry_id` bigint(20) UNSIGNED NOT NULL,
  `manager_id` bigint(20) UNSIGNED NOT NULL COMMENT 'Project Manager User ID',
  `creator_id` bigint(20) UNSIGNED NOT NULL COMMENT 'Project Admin User ID',
  `mac_address` varchar(255) NOT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `gateway` varchar(255) DEFAULT NULL,
  `subnet_mask` varchar(255) DEFAULT NULL,
  `dns_primary` varchar(255) DEFAULT NULL,
  `dns_secondary` varchar(255) DEFAULT NULL,
  `ipv4_address` varchar(255) DEFAULT NULL,
  `icmp_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `router_model` varchar(255) DEFAULT NULL,
  `software_version` varchar(255) DEFAULT NULL,
  `hardware_version` varchar(255) DEFAULT NULL,
  `ssid` varchar(255) DEFAULT NULL,
  `tr069_username` varchar(255) DEFAULT NULL,
  `oui` varchar(255) DEFAULT NULL,
  `tj_box_quantity` int(11) DEFAULT NULL,
  `tj_box_remarks` text DEFAULT NULL,
  `patch_cord_quantity` int(11) DEFAULT NULL,
  `patch_cord_remarks` text DEFAULT NULL,
  `other_remarks` text DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `warranty_period_months` int(11) NOT NULL DEFAULT 12,
  `activation_date` timestamp NULL DEFAULT NULL,
  `tr069_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `routers`
--

INSERT INTO `routers` (`id`, `institution_name`, `internet_id`, `connection_code`, `edc_book_sl_no`, `pop_code`, `has_electricity`, `emis_code`, `head_name`, `head_mobile`, `assistant_name`, `assistant_mobile`, `division`, `district`, `upazila`, `union`, `village`, `address_direction`, `latitude`, `longitude`, `genieacs_id`, `ministry_id`, `manager_id`, `creator_id`, `mac_address`, `serial_number`, `gateway`, `subnet_mask`, `dns_primary`, `dns_secondary`, `ipv4_address`, `icmp_enabled`, `router_model`, `software_version`, `hardware_version`, `ssid`, `tr069_username`, `oui`, `tj_box_quantity`, `tj_box_remarks`, `patch_cord_quantity`, `patch_cord_remarks`, `other_remarks`, `comments`, `warranty_period_months`, `activation_date`, `tr069_status`, `created_at`, `updated_at`) VALUES
(1, 'kbhigh school', '123456', '121', '12345', '45', 1, '23', 'mia vai', '01234567811', NULL, NULL, 'Chittagong', 'Dhaka', 'Dhamrai', 'Aminbazar', '12', 'direc', 23.30000000, 142.00000000, NULL, 7, 1, 1, '412:45:65:75:CD', NULL, '2.2.2.2', '0.0.0.0', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'test', 12, '2025-09-15 05:41:00', 'pending', '2025-09-14 23:42:44', '2025-09-14 23:42:44'),
(2, 'test', '12345678', '01', '01', '01', 1, '01', 'nam nei', '010000000', NULL, NULL, 'Chittagong', 'Comilla', 'Dhamrai', 'Aminbazar', 'aminbazar', 'dan pashe', 1.10000000, 22.20000000, NULL, 7, 1, 1, '20:23:51:75:A0:AD', NULL, '10.222.214.1', '255.255.255.0', '103.131.144.273', '103.131.144.273', '10.222.214.63', 1, 'ax123', NULL, NULL, NULL, NULL, NULL, 2, NULL, 4, NULL, NULL, '222', 12, '2025-09-16 10:05:00', 'error', '2025-09-16 04:13:30', '2025-09-16 05:28:36');

-- --------------------------------------------------------

--
-- Table structure for table `router_outages`
--

CREATE TABLE `router_outages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `router_id` bigint(20) UNSIGNED NOT NULL,
  `outage_started_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `outage_ended_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `router_telemetry`
--

CREATE TABLE `router_telemetry` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `router_id` bigint(20) UNSIGNED NOT NULL,
  `bytes_sent` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `bytes_received` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `uptime_seconds` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `connected_clients` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'unknown',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `router_telemetry`
--

INSERT INTO `router_telemetry` (`id`, `router_id`, `bytes_sent`, `bytes_received`, `uptime_seconds`, `connected_clients`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 0, 0, 0, 0, 'error', '2025-09-16 05:28:36', '2025-09-16 05:28:36'),
(2, 2, 0, 0, 0, 0, 'error', '2025-09-16 05:41:10', '2025-09-16 05:41:10'),
(3, 2, 0, 0, 0, 0, 'error', '2025-09-16 05:42:47', '2025-09-16 05:42:47'),
(4, 2, 0, 0, 0, 0, 'error', '2025-09-16 05:42:57', '2025-09-16 05:42:57'),
(5, 2, 0, 0, 0, 0, 'error', '2025-09-16 05:43:40', '2025-09-16 05:43:40'),
(6, 2, 0, 0, 0, 0, 'error', '2025-09-16 05:43:48', '2025-09-16 05:43:48');

-- --------------------------------------------------------

--
-- Table structure for table `unions`
--

CREATE TABLE `unions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `upazila_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unions`
--

INSERT INTO `unions` (`id`, `upazila_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'Aminbazar', NULL, NULL),
(2, 1, 'Tetuljhora', NULL, NULL),
(3, 3, 'Telihati', NULL, NULL),
(4, 3, 'Gazipur', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `upazilas`
--

CREATE TABLE `upazilas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `district_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `upazilas`
--

INSERT INTO `upazilas` (`id`, `district_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'Savar', NULL, NULL),
(2, 1, 'Dhamrai', NULL, NULL),
(3, 2, 'Sreepur', NULL, NULL),
(4, 2, 'Kaliakair', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `isp_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile_number` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `password_plain` text DEFAULT NULL,
  `installation_cost` decimal(10,2) DEFAULT NULL,
  `division` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `upazila` varchar(255) DEFAULT NULL,
  `union` varchar(255) DEFAULT NULL,
  `village` varchar(255) DEFAULT NULL,
  `address_direction` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `proprietor_name` varchar(255) DEFAULT NULL,
  `proprietor_mobile` varchar(255) DEFAULT NULL,
  `proprietor_email` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_account_name` varchar(255) DEFAULT NULL,
  `bank_account_number` varchar(255) DEFAULT NULL,
  `bank_branch_address` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `created_by_user_id`, `isp_id`, `name`, `username`, `email`, `mobile_number`, `whatsapp_number`, `email_verified_at`, `password`, `password_plain`, `installation_cost`, `division`, `district`, `upazila`, `union`, `village`, `address_direction`, `latitude`, `longitude`, `proprietor_name`, `proprietor_mobile`, `proprietor_email`, `bank_name`, `bank_account_name`, `bank_account_number`, `bank_branch_address`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'Super Admin', 'admin', 'admin@example.com', NULL, NULL, NULL, '$2y$10$fEnOiz2fW5GM25CU4NIaTevMt07VborjNFEmpTXXVoXyBPGew6b.6', 'eyJpdiI6ImxKR01ySG53bkZweUIxNnJUVkdQWGc9PSIsInZhbHVlIjoiUjgwRzhOTnE4SHgraTJ1V0FFQXJ2dz09IiwibWFjIjoiN2U0MTJjMjM0ZmQ3MTcxNmU1YzIzOGIzMmU2OGExN2Y5MWMwZTE4ZjQ5ZWIxOWM3MzMwOTAxYjUxZTg3OGJmZSIsInRhZyI6IiJ9', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-09-14 22:26:11', '2025-09-14 22:26:11'),
(2, NULL, NULL, 'subadmin', 'subadmin', 'sub@mail.com', '01521109057', '01521109057', NULL, '$2y$10$XqDpBX7xQYZkfZziBk3WR.dI6Dl6pyW3g9ClmbQwH0AK99fISE/8.', 'eyJpdiI6Ik9xTXV0cmM2YzVjVVNvekdOOW9zUkE9PSIsInZhbHVlIjoiaS9kbS9IUGV1azMrQ1Z1dS9aL2h2dz09IiwibWFjIjoiNjVkZWEzZjI5YTM5YTc3NzQ0OGVhYjQ4OWI1ODE1ZWZkNWVlZTIyNmJiNjk3MjEwY2QxMTlhZTMwMjk2M2ViOCIsInRhZyI6IiJ9', NULL, 'dhaka', 'Gazipur', 'Maona', 'Turag', 'chimta', 'chimtabari', 23.75934333, 90.44257188, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-09-16 04:01:11', '2025-09-16 04:01:19'),
(3, NULL, 5, 'Edc', 'edcadmin', 'edcadmin@gmail.com', '0165898958', '0165898958', NULL, '$2y$10$W5q0JLYG6sAaOBWEEtOT3.VIzD/daeg7810uNWHKYh85r9EmwDHxO', 'eyJpdiI6InhNbWJEQWgwQWxwZ3NWblp6MEpGMlE9PSIsInZhbHVlIjoicjVnWmt3T0liWnJraVpxQnZXTGhTZz09IiwibWFjIjoiODEzMDQyMzA4ODU2MmNjYjViODY5NDE5M2ZiMTAxNjZiZWFhYzc4YzE2MWY1NjUwOGYxNjBiMTVlMTY2NTI3NCIsInRhZyI6IiJ9', 4000.00, 'Chittagong', 'Comilla', 'Dhamrai', 'Aminbazar', 'pro', 'directionary', 23.77986150, 90.40015870, 'edcadmin', '0165898958', 'edcpro@gmail.com', 'project', 'test', '123454548', 'branching', 1, NULL, '2025-09-16 05:47:46', '2025-09-16 05:47:46');

-- --------------------------------------------------------

--
-- Table structure for table `user_ministry`
--

CREATE TABLE `user_ministry` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `ministry_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_ministry`
--

INSERT INTO `user_ministry` (`id`, `user_id`, `ministry_id`, `created_at`, `updated_at`) VALUES
(1, 2, 7, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `confirmations`
--
ALTER TABLE `confirmations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `confirmations_router_id_foreign` (`router_id`),
  ADD KEY `confirmations_user_id_foreign` (`user_id`);

--
-- Indexes for table `connected_devices`
--
ALTER TABLE `connected_devices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `connected_devices_router_id_foreign` (`router_id`);

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `districts_division_id_foreign` (`division_id`);

--
-- Indexes for table `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `divisions_name_unique` (`name`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `isps`
--
ALTER TABLE `isps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isps_name_unique` (`name`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ministries`
--
ALTER TABLE `ministries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ministries_name_unique` (`name`);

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
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `routers`
--
ALTER TABLE `routers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `routers_mac_address_unique` (`mac_address`),
  ADD UNIQUE KEY `routers_genieacs_id_unique` (`genieacs_id`),
  ADD KEY `routers_ministry_id_foreign` (`ministry_id`),
  ADD KEY `routers_manager_id_foreign` (`manager_id`),
  ADD KEY `routers_creator_id_foreign` (`creator_id`);

--
-- Indexes for table `router_outages`
--
ALTER TABLE `router_outages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `router_outages_router_id_foreign` (`router_id`);

--
-- Indexes for table `router_telemetry`
--
ALTER TABLE `router_telemetry`
  ADD PRIMARY KEY (`id`),
  ADD KEY `router_telemetry_router_id_foreign` (`router_id`);

--
-- Indexes for table `unions`
--
ALTER TABLE `unions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `unions_upazila_id_foreign` (`upazila_id`);

--
-- Indexes for table `upazilas`
--
ALTER TABLE `upazilas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `upazilas_district_id_foreign` (`district_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_isp_id_foreign` (`isp_id`),
  ADD KEY `users_created_by_user_id_foreign` (`created_by_user_id`);

--
-- Indexes for table `user_ministry`
--
ALTER TABLE `user_ministry`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_ministry_user_id_ministry_id_unique` (`user_id`,`ministry_id`),
  ADD KEY `user_ministry_ministry_id_foreign` (`ministry_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `confirmations`
--
ALTER TABLE `confirmations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `connected_devices`
--
ALTER TABLE `connected_devices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `divisions`
--
ALTER TABLE `divisions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `isps`
--
ALTER TABLE `isps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `ministries`
--
ALTER TABLE `ministries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `routers`
--
ALTER TABLE `routers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `router_outages`
--
ALTER TABLE `router_outages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `router_telemetry`
--
ALTER TABLE `router_telemetry`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `unions`
--
ALTER TABLE `unions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `upazilas`
--
ALTER TABLE `upazilas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_ministry`
--
ALTER TABLE `user_ministry`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `confirmations`
--
ALTER TABLE `confirmations`
  ADD CONSTRAINT `confirmations_router_id_foreign` FOREIGN KEY (`router_id`) REFERENCES `routers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `confirmations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `connected_devices`
--
ALTER TABLE `connected_devices`
  ADD CONSTRAINT `connected_devices_router_id_foreign` FOREIGN KEY (`router_id`) REFERENCES `routers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `districts`
--
ALTER TABLE `districts`
  ADD CONSTRAINT `districts_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `routers`
--
ALTER TABLE `routers`
  ADD CONSTRAINT `routers_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `routers_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `routers_ministry_id_foreign` FOREIGN KEY (`ministry_id`) REFERENCES `ministries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `router_outages`
--
ALTER TABLE `router_outages`
  ADD CONSTRAINT `router_outages_router_id_foreign` FOREIGN KEY (`router_id`) REFERENCES `routers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `router_telemetry`
--
ALTER TABLE `router_telemetry`
  ADD CONSTRAINT `router_telemetry_router_id_foreign` FOREIGN KEY (`router_id`) REFERENCES `routers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `unions`
--
ALTER TABLE `unions`
  ADD CONSTRAINT `unions_upazila_id_foreign` FOREIGN KEY (`upazila_id`) REFERENCES `upazilas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `upazilas`
--
ALTER TABLE `upazilas`
  ADD CONSTRAINT `upazilas_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_isp_id_foreign` FOREIGN KEY (`isp_id`) REFERENCES `isps` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `user_ministry`
--
ALTER TABLE `user_ministry`
  ADD CONSTRAINT `user_ministry_ministry_id_foreign` FOREIGN KEY (`ministry_id`) REFERENCES `ministries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_ministry_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
