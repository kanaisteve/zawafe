-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 07, 2025 at 12:20 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `luwsi`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `post_category_id` bigint(20) UNSIGNED NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `alert` varchar(255) NOT NULL DEFAULT 'warning',
  `bookmarked` tinyint(1) NOT NULL DEFAULT 0,
  `views` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `published_at` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_categories`
--

CREATE TABLE `post_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_comments`
--

CREATE TABLE `post_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_comment_replies`
--

CREATE TABLE `post_comment_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_comment_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_likes`
--

CREATE TABLE `post_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_tag`
--

CREATE TABLE `post_tag` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `post_tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_tags`
--

CREATE TABLE `post_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_types`
--

CREATE TABLE `post_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_user`
--

CREATE TABLE `post_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `previous_works`
--

CREATE TABLE `previous_works` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `product_category_id` int(11) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `garage` varchar(255) DEFAULT NULL,
  `store` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vat` int(11) DEFAULT NULL,
  `vat_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit_price` double DEFAULT NULL,
  `price_with_vat` double NOT NULL DEFAULT 0,
  `total_price` double DEFAULT NULL,
  `buying_price` double NOT NULL DEFAULT 0,
  `selling_price` double NOT NULL DEFAULT 0,
  `updated_by` int(11) DEFAULT NULL,
  `buying_date` varchar(255) DEFAULT NULL,
  `expire_date` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `tag` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_types`
--

CREATE TABLE `product_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `passport_no` varchar(255) DEFAULT NULL,
  `drivers_license_no` varchar(255) DEFAULT NULL,
  `nrc_front` text DEFAULT NULL,
  `nrc_back` text DEFAULT NULL,
  `payment_number` varchar(255) DEFAULT NULL,
  `degree` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `religion` varchar(255) DEFAULT NULL,
  `tribe` varchar(255) DEFAULT NULL,
  `marital_status` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `address_two` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `next_of_kin` varchar(255) DEFAULT NULL,
  `next_of_kin_mobile_no` varchar(255) DEFAULT NULL,
  `next_of_kin_mobile_no_2` varchar(255) DEFAULT NULL,
  `next_of_kin_address` varchar(255) DEFAULT NULL,
  `relationship_with_borrower` varchar(255) DEFAULT NULL,
  `ethnic_grouping` varchar(255) DEFAULT NULL,
  `co_worker` varchar(255) DEFAULT NULL,
  `co_worker_mobile_no` varchar(255) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `business_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `avatar`, `about`, `passport_no`, `drivers_license_no`, `nrc_front`, `nrc_back`, `payment_number`, `degree`, `company`, `occupation`, `religion`, `tribe`, `marital_status`, `country_id`, `province_id`, `district_id`, `address`, `address_two`, `city`, `website`, `facebook`, `linkedin`, `twitter`, `instagram`, `next_of_kin`, `next_of_kin_mobile_no`, `next_of_kin_mobile_no_2`, `next_of_kin_address`, `relationship_with_borrower`, `ethnic_grouping`, `co_worker`, `co_worker_mobile_no`, `company_id`, `business_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:30', '2025-02-21 18:26:30'),
(2, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:30', '2025-02-21 18:26:30'),
(3, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:31', '2025-02-21 18:26:31'),
(4, 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:31', '2025-02-21 18:26:31'),
(5, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:32', '2025-02-21 18:26:32'),
(6, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:32', '2025-02-21 18:26:32'),
(7, 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:33', '2025-02-21 18:26:33'),
(8, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:34', '2025-02-21 18:26:34'),
(9, 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:34', '2025-02-21 18:26:34'),
(10, 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:35', '2025-02-21 18:26:35'),
(11, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:35', '2025-02-21 18:26:35'),
(12, 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:35', '2025-02-21 18:26:35'),
(13, 13, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:36', '2025-02-21 18:26:36'),
(14, 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:36', '2025-02-21 18:26:36'),
(15, 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:37', '2025-02-21 18:26:37'),
(16, 16, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:37', '2025-02-21 18:26:37'),
(17, 17, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:38', '2025-02-21 18:26:38'),
(18, 18, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:38', '2025-02-21 18:26:38');

-- --------------------------------------------------------

--
-- Table structure for table `programmes`
--

CREATE TABLE `programmes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `problem` varchar(255) DEFAULT NULL,
  `scope` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `budget` varchar(255) DEFAULT NULL,
  `assumptions` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programme_categories`
--

CREATE TABLE `programme_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programme_goals`
--

CREATE TABLE `programme_goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programme_key_results`
--

CREATE TABLE `programme_key_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programme_objectives`
--

CREATE TABLE `programme_objectives` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programme_output_indicators`
--

CREATE TABLE `programme_output_indicators` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programme_targets`
--

CREATE TABLE `programme_targets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programme_types`
--

CREATE TABLE `programme_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `objective` text DEFAULT NULL,
  `project_duration` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `assignee` varchar(255) DEFAULT NULL,
  `team_lead` int(11) DEFAULT NULL,
  `priority` varchar(255) DEFAULT NULL,
  `technologies` varchar(255) DEFAULT NULL,
  `client` varchar(255) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `assumptions` varchar(255) DEFAULT NULL,
  `expected_benefits` varchar(255) DEFAULT NULL,
  `resourses` varchar(255) DEFAULT NULL,
  `success_criteria` varchar(255) DEFAULT NULL,
  `dependencies` varchar(255) DEFAULT NULL,
  `budget` decimal(10,2) NOT NULL DEFAULT 0.00,
  `url` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `submitted_to` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `programme_id` int(11) DEFAULT NULL,
  `sub_programme_id` int(11) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `user_id`, `category_id`, `title`, `slug`, `excerpt`, `description`, `objective`, `project_duration`, `status`, `assignee`, `team_lead`, `priority`, `technologies`, `client`, `purpose`, `assumptions`, `expected_benefits`, `resourses`, `success_criteria`, `dependencies`, `budget`, `url`, `thumbnail`, `submitted_to`, `updated_by`, `programme_id`, `sub_programme_id`, `type_id`, `department_id`, `company_id`, `organization_id`, `start_date`, `due_date`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 'MyWatSan Quick Fix', 'mywatsan-quick-fix', NULL, 'MyWatSan Quick Fix is designed to help organiztions effectively manage and resolve customer compliants.  The application allows customers to lodge in compliants and check the status of the compliants. The compliants once lodged in are escalated automatically within the CU\'s resolution workflow to NWASCO. For CUs whose billing systems have been integrated with MyWatSan, customers are able to check their bills and payment status. Features include: Compliants lodging; Tracking and monitoring; Notifications and alert; Resolution workflow; Reporting and analytics; Integration with other systems; and Feedback collection. NWASCO has ensured that all CUs without a compliants platform, as well as those opting to use the platform independently, have successfully integrated it into their operations.', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL, Dart, Flutter', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://mywatsan.com', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(2, 1, 2, 'Geographic Information System', 'geographic-information-system', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'mWater, Kobot', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '2000000.00', 'https://nwasco.org.zm/gis', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(3, 1, 2, 'Resource Centre Application', 'resource-centre-application', NULL, 'This is a one stop online document management hub that hosts WSS sector information. It is intended for the generatl public to view and download WSS sector and related documents. NWASCO established the resource centre in 2011 which is a library for WSS and other related sector information. The centre is stocked with hard copy documents. Recognising that paper storage requires significant physical space and has limitations in access, the application was developed in 2023 to provide greater control, enhance access and process efficiency for sharing of infromation. Links to other information sources within the institution have ben embedded in the resource centre application for ease of access.', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(4, 1, 2, 'Peer to Peer Application', 'peer-to-peer-application', NULL, 'NWASCO\' Peer-to-Peer Online application is a strategic initiative aimed at enhancing the performance of water utilities through knowledge exchange. This online platform faciliates staff members from various CUs to apply for exchange learning visits, fostering collaborative knowledge-sharing. The platform is open to all staff members employed by the 11 CUs and particularly operatives. The objective is to provide them with an opportunity to learn fro their counterparts in other water utilities, promoting a dynamic and cooperative approach to advancing skills and knowledge within the sector. So, far about 43 staff have participated in peer to peer learning visits.', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/peer-to-peer', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(5, 1, 2, 'ZAWAFE App', 'zawafe-app', NULL, 'The Zambia Water Forum and Exhibition (ZAWAFE) is the largest water Forum in the country. Since 2011, ZAWAFE has hosted eleven (11) successful fora in a quest to raise awareness on the importance of water, sanitation and good hygiene practices. As known, water is critical for achieving Vision 2030 and plays an important role in all sectors of the economy. Its criticality is acknowledged in different sectors and as such, it should be well managed. To achieve this, the forum brings together various national and international stakeholders to share best practices on water management and mainstreaming water as a core component of social and economic development.', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/zawafe', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(6, 1, 2, 'RWSS App', 'rwss-app', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'Dart, Flutter, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/rwss', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(7, 1, 2, 'NWASCO Information System', 'nwasco-information-system', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'HTML, CSS, JavaScript, jQuery, PHP, CodeIgnitor, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/nis', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(8, 1, 2, 'IMIS App', 'imis-app', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, CodeIgnitor, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/imis', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(9, 1, 2, 'Water Meter Reading App', 'water-meter-reading-app', NULL, 'A water meter reading application is a technology that can be used by meter readers to record water usage and transit the data to a central server for analysis and billing in real time. This technology is designed to address and overcome billing challenges linked to precise meter reading. The development and deployment of a meter reading application has revolusionalized the billing process by providing real-time data on water consumption patterns. With support from Cooperating Partners such as VEI and AfDB and through internatlly generated resouces, a number of CUs namely NWSC SWSC, MWSC, CHWSC, EWSC and LPWSC, have embraced the technology and have since began to implement it.', NULL, NULL, 'work-in-progress', NULL, 1, 'low', 'Java, Dart, Android', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '100000.00', 'https://watermeter.com', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(10, 1, 2, 'Electronic Billing System', 'electronic-billing-system', NULL, 'Electronic Billing System is a digital solution that facilitates the electronic generation, dispatch and tracking of invoices. It eliminates the need for tradiitonal paper based billing methods and enables electronic billing (e-billing), which not only contributes to substantial cost savings and promotes environmental sustainability. Electronic billing provides multiple modes of sending bills such as emails, SMS WhatsApp and online through web browser. Almost all the CUs in Zambia utilise e-billing and transmit monthly water and sanitation bill via emails, text messages, mobile applications and through web based platforms such as MyWatSan Quick Fix. This reduces the time taken to deliver bills, thus allowing customers to make payments in good time.', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/electronic-billing', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(11, 1, 2, 'Electronic Payment System', 'electronic-payment-system', NULL, 'Electronic payment systems (e-payment) allow customers to pay for goods and services without using cash or cheques. With accelerated digitisation brought about by the aftermath of the COVID-19 pandemic, water and sanitation service providers are increasingly adopting cashless payment methods which have been embraced by consumers. The introduction of mobile payment options, digital wallets and online platform have notably enhanced the efficiency and transparency of financial transactions in the sector. For the customer it is more convenient as it reduces waiting time and makes it easy for payments to be made. For the CU, it reduces costs associated with to human resources, mitigates the risk of errors and theft during cash handling and receipting and reduces paperwork. ', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/electronic-payment', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(12, 1, 2, 'ERP System', 'erp-system', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, Laravel, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '5000000.00', 'https://resource.nwasco.net/erp', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(13, 1, 1, 'ICT Infrastructure', 'ict-infrastructure', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'CCNA', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '5000000.00', 'https://resource.nwasco.net/network', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(14, 1, 1, 'Server Maintenance', 'server-maintenance', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'Windows Servers, Networking', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '5000000.00', 'https://resource.nwasco.net/servers', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `project_attachments`
--

CREATE TABLE `project_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_budgets`
--

CREATE TABLE `project_budgets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `budget_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_budget_categories`
--

CREATE TABLE `project_budget_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `project_budget_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `repeat` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `debit_account` varchar(255) DEFAULT NULL,
  `credit_account` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `quantity` decimal(8,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_budget_transactions`
--

CREATE TABLE `project_budget_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `project_budget_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `repeat` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `debit_account` varchar(255) DEFAULT NULL,
  `credit_account` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `quantity` decimal(8,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_categories`
--

CREATE TABLE `project_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_categories`
--

INSERT INTO `project_categories` (`id`, `user_id`, `name`, `slug`, `description`, `image`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'ICT Infrastructure', 'ict-infrastructure', '', NULL, NULL, 1, 1, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(2, 1, 'Software', 'software', '', NULL, NULL, 1, 1, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(3, 1, 'Hardware', 'hardware', '', NULL, NULL, 1, 1, '2025-02-21 18:26:42', '2025-02-21 18:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `project_challenges`
--

CREATE TABLE `project_challenges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_change_requests`
--

CREATE TABLE `project_change_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_comments`
--

CREATE TABLE `project_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_comment_replies`
--

CREATE TABLE `project_comment_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_comment_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '0=Pending, 1=Approved',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_deliverables`
--

CREATE TABLE `project_deliverables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_groups`
--

CREATE TABLE `project_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_images`
--

CREATE TABLE `project_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_milestones`
--

CREATE TABLE `project_milestones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_requirements`
--

CREATE TABLE `project_requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_resources`
--

CREATE TABLE `project_resources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_risks`
--

CREATE TABLE `project_risks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_stakeholders`
--

CREATE TABLE `project_stakeholders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_tag`
--

CREATE TABLE `project_tag` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `project_tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_tags`
--

CREATE TABLE `project_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_teams`
--

CREATE TABLE `project_teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_types`
--

CREATE TABLE `project_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_types`
--

INSERT INTO `project_types` (`id`, `user_id`, `name`, `slug`, `description`, `image`, `updated_by`, `department_id`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Administrative', 'administrative', 'Tasks involving documentation, reporting, or managing resources (e.g purchasing equipment, tracking budgets)', NULL, NULL, 1, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(2, 1, 'Operational', 'operational', 'Day-to-day tasks that keep systems running smoothly (e.g. server checks (monitoring servers), monitoring network performance, system backups)', NULL, NULL, 1, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(3, 1, 'Finance', 'finance', '', NULL, NULL, 1, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(4, 1, 'Accounts', 'accounts', '', NULL, NULL, 2, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(5, 1, 'Human Resources', 'human-resources', 'Tasks related to personnel management, hiring, or training.', NULL, NULL, 9, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(6, 1, 'Marketing', 'marketing', '', NULL, NULL, 4, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(7, 1, 'Sales', 'sales', '', NULL, NULL, 1, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(8, 1, 'Customer Service', 'customer-service', '', NULL, NULL, 10, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(9, 1, 'IT/Technical', 'ittechnical', 'Tasks related to technical support, system maintenance, network performance reports or setting new infrastructure)', NULL, NULL, 7, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(10, 1, 'Maintenance', 'maintenance', 'For tasks related to system or equipment maintenance.', NULL, NULL, 7, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(11, 1, 'Support/Helpdesk', 'supporthelpdesk', 'User or client support or maintenance issues (e.g., troubleshooting user issues, fixing bugs, responding to helpdesk tickets).', NULL, NULL, 7, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(12, 1, 'Development', 'development', 'Tasks focused on improvements, enhancements, or new implementations (e.g., deploying new software, system integrations).', NULL, NULL, 7, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(13, 1, 'Events', 'events', '', NULL, NULL, 1, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(14, 1, 'Inspectorate', 'inspectorate', '', NULL, NULL, 11, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(15, 1, 'Procurement', 'procurement', '', NULL, NULL, 8, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(16, 1, 'Research and Development', 'research-and-development', '', NULL, NULL, 6, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(17, 1, 'Legal', 'legal', '', NULL, NULL, 12, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `provinces`
--

CREATE TABLE `provinces` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `provinces`
--

INSERT INTO `provinces` (`id`, `user_id`, `country_id`, `name`, `slug`, `status`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Central Province', 'central-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(2, 1, 1, 'Copperbelt Province', 'copperbelt-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(3, 1, 1, 'Eastern Province', 'eastern-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(4, 1, 1, 'Luapula Province', 'luapula-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(5, 1, 1, 'Lusaka Province', 'lusaka-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(6, 1, 1, 'Muchinga Province', 'muchinga-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(7, 1, 1, 'North-Western Province', 'north-western-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(8, 1, 1, 'Northern Province', 'northern-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(9, 1, 1, 'Southern Province', 'southern-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(10, 1, 1, 'Western Province', 'western-province', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `number` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` double DEFAULT NULL,
  `unit_price` double DEFAULT NULL,
  `total_price` double DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `ref` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_items`
--

CREATE TABLE `purchase_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `purchase_order_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vat` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit_price` double DEFAULT NULL,
  `price_with_vat` double DEFAULT NULL,
  `total_price` double DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_requisitions`
--

CREATE TABLE `purchase_requisitions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_requisition_items`
--

CREATE TABLE `purchase_requisition_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `p_e_s_t_e_l_negative_factors`
--

CREATE TABLE `p_e_s_t_e_l_negative_factors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pestel_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `p_e_s_t_e_l_positive_factors`
--

CREATE TABLE `p_e_s_t_e_l_positive_factors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pestel_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `p_e_s_t_e_l_s`
--

CREATE TABLE `p_e_s_t_e_l_s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `strategic_plan_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `number` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `ref` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotation_categories`
--

CREATE TABLE `quotation_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotation_items`
--

CREATE TABLE `quotation_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `quotation_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` double DEFAULT NULL,
  `vat` double DEFAULT NULL,
  `unit_price` double DEFAULT NULL,
  `price_with_vat` double DEFAULT NULL,
  `total_price` double DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `references`
--

CREATE TABLE `references` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `regulations`
--

CREATE TABLE `regulations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `regulators`
--

CREATE TABLE `regulators` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `regulatory_categories`
--

CREATE TABLE `regulatory_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `regulatory_requirements`
--

CREATE TABLE `regulatory_requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `regulatorytype_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `regulatory_types`
--

CREATE TABLE `regulatory_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `retirement_categories`
--

CREATE TABLE `retirement_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `retirement_plans`
--

CREATE TABLE `retirement_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `revenues`
--

CREATE TABLE `revenues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `income_source_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `frequency` enum('irregular','daily','weekly','monthly','yearly') NOT NULL,
  `date_received` date NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `revenue_sources`
--

CREATE TABLE `revenue_sources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `risks`
--

CREATE TABLE `risks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `strategic_plan_id` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `mitigation_strategies` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `impact` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `risk_mitigations`
--

CREATE TABLE `risk_mitigations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'super-admin', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(2, 'Admin', 'admin', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(3, 'CEO', 'ceo', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(4, 'Director', 'director', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(5, 'Finance Manager', 'finance-manager', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(6, 'Accountant', 'accountant', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(7, 'Chief Operating Officer', 'chief-operating-officer', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(8, 'Chief Technical Officer', 'chief-technical-officer', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(9, 'Legal Officer', 'legal-officer', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(10, 'Compliance Officer', 'compliance-officer', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(11, 'Human Resources', 'human-resources', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(12, 'IT Manager', 'it-manager', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(13, 'Accountant', 'accountant', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(14, 'Customer Service', 'customer-service', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(15, 'Marketing', 'marketing', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(16, 'Sales', 'sales', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(17, 'Secretary', 'secretary', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(18, 'Logistics', 'logistics', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(19, 'Driver', 'driver', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(20, 'Resource Center', 'resource-center', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(21, 'Procurement Officer', 'procurement-officer', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(22, 'Organizer', 'organizer', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(23, 'Sponsor', 'sponsor', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(24, 'Partner', 'partner', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(25, 'Exhibitor', 'exhibitor', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(26, 'Speaker', 'speaker', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(27, 'Student', 'student', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(28, 'Instructor', 'instructor', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(29, 'Participant', 'participant', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(30, 'Receptionist', 'receptionist', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(31, 'Office Assistant', 'office-assistant', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(32, 'Monitoring and Evaluation Officer', 'monitoring-and-evaluation-officer', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29'),
(33, 'Communications Officer', 'communications-officer', NULL, 1, NULL, 1, NULL, '2025-02-21 18:26:29', '2025-02-21 18:26:29');

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_user`
--

INSERT INTO `role_user` (`id`, `role_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 4, 2, NULL, NULL),
(3, 32, 3, NULL, NULL),
(4, 33, 4, NULL, NULL),
(5, 29, 5, NULL, NULL),
(6, 27, 6, NULL, NULL),
(7, 23, 7, NULL, NULL),
(8, 24, 8, NULL, NULL),
(9, 25, 9, NULL, NULL),
(10, 26, 10, NULL, NULL),
(11, 5, 11, NULL, NULL),
(12, 7, 12, NULL, NULL),
(13, 12, 13, NULL, NULL),
(14, 10, 14, NULL, NULL),
(15, 16, 15, NULL, NULL),
(16, 15, 16, NULL, NULL),
(17, 14, 17, NULL, NULL),
(18, 28, 18, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sage_transaction_types`
--

CREATE TABLE `sage_transaction_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sage_transaction_types`
--

INSERT INTO `sage_transaction_types` (`id`, `code`, `name`, `slug`, `description`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'JC', 'Journal Credit', 'journal-credit', 'Credit side of a journal', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(2, 'JD', 'Journal Debit', 'journal-debit', 'Debit side of a journal', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(3, 'SI', 'Sales Invoice', 'sales-invoice', 'Customer invoice', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(4, 'SC', 'Sales Credit', 'sales-credit', 'Customer credit', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(5, 'SD', 'Sales Discount', 'sales-discount', 'Customer discount', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(6, 'SA', 'Sales Payment on Account', 'sales-payment-on-account', 'Money from customers with no invoice to link to', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(7, 'SR', 'Sales Receipt', 'sales-receipt', 'Money from customers which is linked to other transactions', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(8, 'SP', 'Sales Payment', 'sales-payment', 'Customer refund', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(9, 'PI', 'Purchase Invoice', 'purchase-invoice', 'Supplier invoice', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(10, 'PI', 'Purchase Credit', 'purchase-credit', 'Supplier credit', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(11, 'PA', 'Purchase Payment on Account', 'purchase-payment-on-account', 'Money paid to supplier with no invoice to allocate', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(12, 'PD', 'Purchase Discount', 'purchase-discount', 'Supplier discount', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(13, 'PP', 'Purchase Payment', 'purchase-payment', 'Money paid to supplier which is linked to other transactions', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(14, 'PR', 'Purchase Receipt', 'purchase-receipt', 'Supplier refund', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(15, 'BP', 'Bank Payment', 'bank-payment', 'Money out from your bank account directly linked to a nominal code', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(16, 'BR', 'Bank Receipt', 'bank-receipt', 'Money into your bank account directl linked to a nominal code', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(17, 'CP', 'Cash Payment', 'cash-payment', 'Money out from your cash account directly linked to a nominal code', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(18, 'CR', 'Cash Receipt', 'cash-receipt', 'Money into your cash account directly linked to a nominal code', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(19, 'VP', 'Visa Payment', 'visa-payment', 'Money out from your credit card account directly linked to a nominal code', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(20, 'VR', 'Visa Receipt', 'visa-receipt', 'Money into your credit card account directly linked to a nominal code', 'draft', NULL, NULL, NULL, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41');

-- --------------------------------------------------------

--
-- Table structure for table `salaries`
--

CREATE TABLE `salaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `amount` double NOT NULL DEFAULT 0,
  `bonus` double NOT NULL DEFAULT 0,
  `allowances` double NOT NULL DEFAULT 0,
  `taxes_deducted` double NOT NULL DEFAULT 0,
  `deductions` double NOT NULL DEFAULT 0,
  `net_amount` double NOT NULL DEFAULT 0,
  `pay_date` date DEFAULT NULL,
  `effective_date` date DEFAULT NULL,
  `expiration_date` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salary_advances`
--

CREATE TABLE `salary_advances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `month` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `amount` double NOT NULL DEFAULT 0,
  `advance_date` date DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `approval_date` date DEFAULT NULL,
  `deduction_period_start` date DEFAULT NULL,
  `deduction_period_end` date DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_orders`
--

CREATE TABLE `sales_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `number` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `ref` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_order_items`
--

CREATE TABLE `sales_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `sale_order_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vat` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit_price` double DEFAULT NULL,
  `price_with_vat` double DEFAULT NULL,
  `total_price` double DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `savings`
--

CREATE TABLE `savings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `deadline` date DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saving_goals`
--

CREATE TABLE `saving_goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saving_products`
--

CREATE TABLE `saving_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saving_types`
--

CREATE TABLE `saving_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sectors`
--

CREATE TABLE `sectors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `excerpt` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `price` double DEFAULT NULL,
  `delay` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `service_category_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_items`
--

CREATE TABLE `service_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('8oTl9a2AYq1ACy7CNeDTlH6j4bLf3rKyT7kLzhLf', 3, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaDZZMUZtVXlmMVBOSGR6Rlo3OUtTQlJGTG1PRlZ0SnA0MXBPbldMUyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTY6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9wYWdlcy9ldmVudHMvZGlzY3Vzc2lvbi1mb3J1bS0yMDI0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mzt9', 1740218240),
('D09QjJvVteNlVvrPO5GUawsWhheQdjBzzzKEetrH', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVFB5QUZCTFR3TWM5VDJWUzhSWjUwWEExTklFTkVtTFFJMnZtOTNaYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MzM6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi91c2VycyI7fX0=', 1740172328),
('Wy3nVy2R3gkcs1f8PyJbxVym6XGwvPlkF5d9BPoI', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOUVPOFdwQWVxSU5ZY2k0dEZZRE5OMzdlc1E5V2NSRG5xUG0xbVRlNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMS9wYWdlcy9ldmVudHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1741345214);

-- --------------------------------------------------------

--
-- Table structure for table `session_fees`
--

CREATE TABLE `session_fees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `format` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `shedule` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `fav_icon` varchar(255) DEFAULT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact_number` varchar(255) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `location_map` text DEFAULT NULL,
  `business_hours` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `skype` varchar(255) DEFAULT NULL,
  `github` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `banner_title` varchar(255) DEFAULT NULL,
  `banner_message` varchar(255) DEFAULT NULL,
  `banner_image` text DEFAULT NULL,
  `default_color` varchar(255) DEFAULT NULL,
  `hover_color` varchar(255) DEFAULT NULL,
  `primary_color` varchar(255) DEFAULT NULL,
  `secondary_color` varchar(255) DEFAULT NULL,
  `tertiary_color` varchar(255) DEFAULT NULL,
  `neutral_color` varchar(255) DEFAULT NULL,
  `neutral_variant_color` varchar(255) DEFAULT NULL,
  `origin` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `about_image` varchar(255) DEFAULT NULL,
  `why_us` text DEFAULT NULL,
  `vision` varchar(255) DEFAULT NULL,
  `vision_image` varchar(255) DEFAULT NULL,
  `mission` varchar(255) DEFAULT NULL,
  `mission_image` varchar(255) DEFAULT NULL,
  `objective` varchar(255) DEFAULT NULL,
  `week_starts_on` varchar(255) DEFAULT NULL,
  `date_format` varchar(255) DEFAULT NULL,
  `time_format` varchar(255) DEFAULT NULL,
  `language_id` int(11) DEFAULT NULL,
  `timezone_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `author_logo` varchar(255) DEFAULT NULL,
  `author_url` varchar(255) DEFAULT NULL,
  `author_number` varchar(255) DEFAULT NULL,
  `author_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `site_name`, `logo`, `fav_icon`, `tagline`, `url`, `phone`, `email`, `contact_number`, `contact_email`, `address`, `city`, `district`, `province`, `country`, `location_map`, `business_hours`, `facebook`, `twitter`, `linkedin`, `whatsapp`, `instagram`, `skype`, `github`, `youtube`, `banner_title`, `banner_message`, `banner_image`, `default_color`, `hover_color`, `primary_color`, `secondary_color`, `tertiary_color`, `neutral_color`, `neutral_variant_color`, `origin`, `about`, `about_image`, `why_us`, `vision`, `vision_image`, `mission`, `mission_image`, `objective`, `week_starts_on`, `date_format`, `time_format`, `language_id`, `timezone_id`, `city_id`, `district_id`, `province_id`, `country_id`, `author`, `author_logo`, `author_url`, `author_number`, `author_email`, `created_at`, `updated_at`) VALUES
(1, 'LendMePay Microfinance', NULL, NULL, 'Unlock Financial Freedom with Ease', 'https://lmp.kanaitech.com', '+260975651046', 'support@lendmepay.com', '+260953337792', 'support@kanaitech.com', '2 Kabulonga Road, Kabulonga', 'Lusaka', NULL, 'Lusaka', 'Zambia', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3714.695512550847!2d28.344308531785114!3d-15.447084133415226!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19408c555b1bdebd%3A0xc9d1672c39135351!2sWoodlands%20Stadium!5e0!3m2!1sen!2szm!4v1694752073272!5m2!1sen!2szm', 'Mon - Fri 9am - 5pm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Unlock Financial Freedom with Ease', 'Unlock Your Dreams with LMP Microfinance. Where Loans Spark Possibilities!e', '', '#212529', '#1c84e3', '#1977cc', '#32353a', '#badaf7', '#f1f7fd', NULL, 'October, 2023', 'At LendMePay Microfinance, we\'ve designed a user-friendly platform to put you in control of your financial future. Our borrower interface is built with your convenience in mind, offering an effortless way to access the funds you need.', 'assets/healthlab/img/about.jpg', 'At eHealthCare, we are passionate about transforming the healthcare landscape through innovation and technology. Our Hospital Information System (HIS) is more than just software; it\'s a commitment to improving the lives of both patients and healthcare providers. We believe in a future where healthcare is accessible, efficient, and patient-centered.', '', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Kanai Technologies Inc.', NULL, 'https://kanaitech.com', '+260975651046', 'support@kanaitech.com', '2025-02-21 18:26:38', '2025-02-21 18:26:38');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `scale` int(11) DEFAULT NULL,
  `url` int(11) DEFAULT NULL,
  `delay` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `user_id`, `image`, `name`, `slug`, `excerpt`, `content`, `icon`, `scale`, `url`, `delay`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'ICT', 'ict', NULL, NULL, NULL, NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `slide_banners`
--

CREATE TABLE `slide_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `slider_banner_type_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `speakers`
--

CREATE TABLE `speakers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `speaker_categories`
--

CREATE TABLE `speaker_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sponsors`
--

CREATE TABLE `sponsors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sponsorship_categories`
--

CREATE TABLE `sponsorship_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sponsorship_packages`
--

CREATE TABLE `sponsorship_packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sponsor_categories`
--

CREATE TABLE `sponsor_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sponsor_types`
--

CREATE TABLE `sponsor_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stakeholders`
--

CREATE TABLE `stakeholders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `stakeholder_category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stakeholders`
--

INSERT INTO `stakeholders` (`id`, `name`, `slug`, `logo`, `status`, `user_id`, `updated_by`, `stakeholder_category_id`, `created_at`, `updated_at`) VALUES
(1, 'MWDSEP', 'mwdsep', NULL, 'draft', 1, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(2, 'MLG', 'mlg', NULL, 'draft', 1, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(3, 'CUs', 'cus', NULL, 'draft', 1, NULL, 2, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(4, 'Private Schemes', 'private-schemes', NULL, 'draft', 1, NULL, 2, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(5, 'Local Authorities', 'local-authorities', NULL, 'draft', 1, NULL, 2, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(6, 'Households', 'households', NULL, 'draft', 1, NULL, 3, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(7, 'Commercial', 'commercial', NULL, 'draft', 1, NULL, 3, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(8, 'Institutions', 'institutions', NULL, 'draft', 1, NULL, 3, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(9, 'WARMA', 'warma', NULL, 'draft', 1, NULL, 4, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(10, 'ZEMA', 'zema', NULL, 'draft', 1, NULL, 4, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(11, 'BRRA', 'brra', NULL, 'draft', 1, NULL, 4, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(12, 'CCPC', 'ccpc', NULL, 'draft', 1, NULL, 4, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(13, 'ZMA', 'zma', NULL, 'draft', 1, NULL, 4, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(14, 'ERB', 'erb', NULL, 'draft', 1, NULL, 4, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(15, 'Zambia Compulsory Standards', 'zambia-compulsory-standards', NULL, 'draft', 1, NULL, 4, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(16, 'ZABS', 'zabs', NULL, 'draft', 1, NULL, 4, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(17, 'GIZ', 'giz', NULL, 'draft', 1, NULL, 5, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(18, 'UNICEF', 'unicef', NULL, 'draft', 1, NULL, 5, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(19, 'World Bank', 'world-bank', NULL, 'draft', 1, NULL, 5, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(20, 'AFDB', 'afdb', NULL, 'draft', 1, NULL, 5, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(21, 'JICA', 'jica', NULL, 'draft', 1, NULL, 5, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(22, 'Bill & Melinda Gates Foundation (BMGF)', 'bill-melinda-gates-foundation-bmgf', NULL, 'draft', 1, NULL, 5, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(23, 'BORDA Zambia', 'borda-zambia', NULL, 'draft', 1, NULL, 6, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(24, 'Water Aid', 'water-aid', NULL, 'draft', 1, NULL, 6, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(25, 'WSUP', 'wsup', NULL, 'draft', 1, NULL, 6, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(26, 'SNV', 'snv', NULL, 'draft', 1, NULL, 6, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(27, 'WASAZA', 'wasaza', NULL, 'draft', 1, NULL, 6, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(28, 'NGO Wash Forum', 'ngo-wash-forum', NULL, 'draft', 1, NULL, 6, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(29, 'Village Water Zambia', 'village-water-zambia', NULL, 'draft', 1, NULL, 6, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(30, 'World Vision', 'world-vision', NULL, 'draft', 1, NULL, 6, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(31, 'Plan International', 'plan-international', NULL, 'draft', 1, NULL, 6, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(32, 'ESAWAS', 'esawas', NULL, 'draft', 1, NULL, 7, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(33, 'AFWA', 'afwa', NULL, 'draft', 1, NULL, 7, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(34, 'AFUR', 'afur', NULL, 'draft', 1, NULL, 7, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(35, 'AMCOW', 'amcow', NULL, 'draft', 1, NULL, 7, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(36, 'ZNBC', 'znbc', NULL, 'draft', 1, NULL, 8, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(37, 'Community Radio stations', 'community-radio-stations', NULL, 'draft', 1, NULL, 8, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(38, 'Private radio stations', 'private-radio-stations', NULL, 'draft', 1, NULL, 8, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(39, 'Social', 'social', NULL, 'draft', 1, NULL, 8, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(40, 'UNZA', 'unza', NULL, 'draft', 1, NULL, 9, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(41, 'NRDC', 'nrdc', NULL, 'draft', 1, NULL, 9, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(42, 'LBTC', 'lbtc', NULL, 'draft', 1, NULL, 9, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(43, 'CBU', 'cbu', NULL, 'draft', 1, NULL, 9, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(44, 'Development Banks ( i.e AFDB, World Bank)', 'development-banks-ie-afdb-world-bank', NULL, 'draft', 1, NULL, 10, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(45, 'Commercial Banks', 'commercial-banks', NULL, 'draft', 1, NULL, 10, '2025-02-21 18:26:41', '2025-02-21 18:26:41'),
(46, 'Insurance Companies', 'insurance-companies', NULL, 'draft', 1, NULL, 10, '2025-02-21 18:26:41', '2025-02-21 18:26:41');

-- --------------------------------------------------------

--
-- Table structure for table `stakeholder_categories`
--

CREATE TABLE `stakeholder_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `powers` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stakeholder_categories`
--

INSERT INTO `stakeholder_categories` (`id`, `name`, `slug`, `powers`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Policy Makers', 'policy-makers', 'Policy Formulation, Sector Financing', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(2, 'Service Providers', 'service-providers', 'Service Provision', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(3, 'Consumers', 'consumers', 'Feedback on service delivery, Payment for services', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(4, 'Regulators', 'regulators', 'Regulatory enhancement and enforcement, Consumer protection', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(5, 'Cooperating Partners', 'cooperating-partners', 'Financial resources, Technical support, Influence internation policy', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(6, 'Civil society/ NGOs', 'civil-society-ngos', 'Consumer representation, Comprehensive and timely information', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(7, 'Regulatory Associations', 'regulatory-associations', 'Global regulatory trends and requirements, Benchmarking, Capacity development', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(8, 'Media', 'media', 'Information dissemination', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(9, 'Learning Institutions and Academia', 'learning-institutions-and-academia', '', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(10, 'Private Sector/Financial Institutions', 'private-sectorfinancial-institutions', '', 'draft', 1, NULL, NULL, 1, '2025-02-21 18:26:40', '2025-02-21 18:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `stakeholder_concerns`
--

CREATE TABLE `stakeholder_concerns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `stakeholder_category_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stakeholder_expectations`
--

CREATE TABLE `stakeholder_expectations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `stakeholder_category_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stakeholder_expectations`
--

INSERT INTO `stakeholder_expectations` (`id`, `stakeholder_category_id`, `title`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Implement Government policy on WSS', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(2, 1, 'Provide timely and professional advice to the sector', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(3, 1, 'Report on the sector performance', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(4, 1, 'Ensure efficient and sustainable WSS service provision', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(5, 1, 'Affordable services to the citizenry', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(6, 1, 'Efficient and effective regulator', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(7, 2, 'Fair, transparent and predictable regulations', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(8, 2, 'Fair and accurate reporting on performance of providers', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(9, 2, 'Promote viability and sustainability', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(10, 2, 'Professionalism, transparency, credibility, consistency and objectivity in discharging regulatory functions.', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(11, 2, 'Promote adoption of technology appropriate for the sector', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(12, 2, 'Lobbying', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(13, 2, 'Facilitate capacity development', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(14, 3, 'Improved service delivery', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(15, 3, 'Value for money - affordable, quality and reliable services.', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(16, 3, 'Protection from exploitation by service providers.', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(17, 3, 'Prompt resolution of complaints.', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(18, 3, 'Improved information dissemination.', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(19, 4, 'Collaboration in enforcement to ensure compliance to various standards, regulations and requirements', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(20, 4, 'Exchange of knowledge, experiences and good practices', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(21, 4, 'Harmonisation of procedures and standards', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(22, 5, 'Drive improved and extended service delivery', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(23, 5, 'Ensure financial viability and sustainability of the sector', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(24, 5, 'Independence and innovation in regulation', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(25, 5, 'Transparency, credibility, consistency and objectivity in discharging regulatory functions', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(26, 5, 'Influence sector policy', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(27, 5, 'Accurate and timely information on the performance of the sector.', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(28, 5, 'Provide guidance to sector players.', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(29, 5, 'Efficient and effective regulator.', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(30, 6, 'Improved and extended service delivery', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(31, 6, 'Engagement of the public in regulatory decisions', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(32, 6, 'Collaboration in coordination of sector information and advocacy', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(33, 6, 'Taking care of the interests of the marginalised – pro poor', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(34, 6, 'Transparency and fairness in discharging NWASCO\\’s functions', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(35, 7, 'Regulatory Experience; Impacts; Good Practices.', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(36, 8, 'Timely and accurate information on WSS', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(37, 8, 'Timely response and feedback on sector issues', 'draft', 1, NULL, NULL, NULL, '2025-02-21 18:26:40', '2025-02-21 18:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `stakeholder_mappings`
--

CREATE TABLE `stakeholder_mappings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `standards`
--

CREATE TABLE `standards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `standard_types`
--

CREATE TABLE `standard_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `startups`
--

CREATE TABLE `startups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `short_name` varchar(255) DEFAULT NULL,
  `sector` varchar(255) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `sub_category` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `no_of_employees` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `town` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `post_office_no` varchar(255) DEFAULT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `map` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `founded` varchar(255) DEFAULT NULL,
  `pacra_name` varchar(255) DEFAULT NULL,
  `pacra_entity_no` varchar(255) DEFAULT NULL,
  `business_status` varchar(255) DEFAULT NULL,
  `incorporated_on` varchar(255) DEFAULT NULL,
  `entity_category` varchar(255) DEFAULT NULL,
  `form_of_entity` varchar(255) DEFAULT NULL,
  `annual_return_filling` varchar(255) DEFAULT NULL,
  `nominal_capital` varchar(255) DEFAULT NULL,
  `share_structure` varchar(255) DEFAULT NULL,
  `beneficial_ownership` varchar(255) DEFAULT NULL,
  `isic_classification` varchar(255) DEFAULT NULL,
  `isic_description` text DEFAULT NULL,
  `tpin` varchar(255) DEFAULT NULL,
  `taxpayer_name` varchar(255) DEFAULT NULL,
  `registration_date` varchar(255) DEFAULT NULL,
  `tpin_status` varchar(255) DEFAULT NULL,
  `tax_types_registered` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `specialties` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `startup_categories`
--

CREATE TABLE `startup_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `strategic_goals`
--

CREATE TABLE `strategic_goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `strategic_objective_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `total_budget` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `strategic_objectives`
--

CREATE TABLE `strategic_objectives` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `strategic_plan_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `perspective` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `strategic_plans`
--

CREATE TABLE `strategic_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `period` varchar(255) DEFAULT NULL,
  `mandate` varchar(255) DEFAULT NULL,
  `vision` varchar(255) DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `commitment` text DEFAULT NULL,
  `executive_summary_photo` varchar(255) DEFAULT NULL,
  `executive_summary` text DEFAULT NULL,
  `forward_photo` varchar(255) DEFAULT NULL,
  `forward` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `streets`
--

CREATE TABLE `streets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `town_id` bigint(20) UNSIGNED NOT NULL,
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_catchments`
--

CREATE TABLE `sub_catchments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `catchment_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_folders`
--

CREATE TABLE `sub_folders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `folder_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_goals`
--

CREATE TABLE `sub_goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `goal_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `area_of_focus` varchar(255) DEFAULT NULL,
  `cost_estimate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount_saved` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount_needed_monthly_to_reach_goal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) DEFAULT NULL,
  `priority` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `current_amount` int(11) DEFAULT NULL,
  `target_amount` int(11) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `account_number` int(11) DEFAULT NULL,
  `is_archieved` tinyint(1) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_industries`
--

CREATE TABLE `sub_industries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_partners`
--

CREATE TABLE `sub_partners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `partner_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_programmes`
--

CREATE TABLE `sub_programmes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `programme_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `problem` varchar(255) DEFAULT NULL,
  `scope` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `budget` varchar(255) DEFAULT NULL,
  `assumptions` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_sectors`
--

CREATE TABLE `sub_sectors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `sector_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_skills`
--

CREATE TABLE `sub_skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `scale` int(11) DEFAULT NULL,
  `url` int(11) DEFAULT NULL,
  `delay` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_skills`
--

INSERT INTO `sub_skills` (`id`, `user_id`, `skill_id`, `image`, `name`, `slug`, `excerpt`, `content`, `icon`, `scale`, `url`, `delay`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 'HTML', 'html', 'Basic HTML fundamentals', NULL, 'bx bxl-html5', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(2, 1, 1, NULL, 'CSS', 'css', 'Basic CSS fundamentals', NULL, 'bx bxl-css3', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(3, 1, 1, NULL, 'JavaScript', 'javascript', 'Basic JavaScript fundamentals', NULL, 'bx bxl-javascript', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(4, 1, 1, NULL, 'Web Stack', 'frontend-basics', 'Basic Web stack fundamentals', NULL, 'bx bxl-code-block', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(5, 1, 1, NULL, 'Boostrap 5', 'bootstrap-5', 'Basic Bootstrap 5 fundamentals', NULL, 'bx bxl-bootstrap', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(6, 1, 1, NULL, 'Tailwind CSS', 'tailwind-css', 'Basic JavaScript fundamentals', NULL, 'bx bxl-tailwind-css', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(7, 1, 1, NULL, 'Github', 'github', 'Basic Github fundamentals', NULL, 'bx bxl-github', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(8, 1, 1, NULL, 'PHP', 'php', 'Basic PHP fundamentals', NULL, 'bx bxl-php', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(9, 1, 1, NULL, 'Wordpress', 'wordpress', 'Basic Wordpress fundamentals', NULL, 'bx bxl-wordpress', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(10, 1, 1, NULL, 'Laravel', 'laravel', 'Basic Laravel fundamentals', NULL, 'bx bxl-laravel', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(11, 1, 1, NULL, 'Symfony', 'symfony', 'Basic Symfony fundamentals', NULL, 'bx bxl-symfony', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(12, 1, 1, NULL, 'MySQL', 'mysql', 'Basic Symfony fundamentals', NULL, 'data-feather=\"database\"', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(13, 1, 1, NULL, 'Postgresql', 'postgresql', 'Basic Postgresql fundamentals', NULL, 'dbx bxl-postgresql', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(14, 1, 1, NULL, 'JQuery', 'jquery', 'Basic JQuery fundamentals', NULL, 'dbx bxl-jquery', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(15, 1, 1, NULL, 'NodeJS', 'nodejs', 'Basic NodeJS fundamentals', NULL, 'dbx bxl-nodejs', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(16, 1, 1, NULL, 'VueJS', 'vuejs', 'Basic VueJS fundamentals', NULL, 'dbx bxl-vuejs', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(17, 1, 1, NULL, 'ReactJS', 'reactjs', 'Basic ReactJS fundamentals', NULL, 'dbx bxl-vuejs', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(18, 1, 1, NULL, 'Linux', 'linux', 'Basic Linux fundamentals', NULL, 'dbx bxl-ubuntu', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(19, 1, 1, NULL, 'Python', 'python', 'Basic Python fundamentals', NULL, 'dbx bxl-python', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(20, 1, 1, NULL, 'Django', 'django', 'Basic Django fundamentals', NULL, 'dbx bxl-django', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(21, 1, 1, NULL, 'Java', 'java', 'Basic Java fundamentals', NULL, 'dbx bxl-java', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(22, 1, 1, NULL, 'Spring Framework', 'spring-framework', 'Basic Spring Framework fundamentals', NULL, 'dbx bxl-spring', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(23, 1, 1, NULL, 'Kotlin', 'kotlin', 'Basic Kotlin fundamentals', NULL, 'dbx bxl-android', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40'),
(24, 1, 1, NULL, 'Dart', 'dart', 'Basic Dart fundamentals', NULL, 'dbx bxl-dart', NULL, NULL, NULL, 'draft', '2025-02-21 18:26:40', '2025-02-21 18:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `sub_tasks`
--

CREATE TABLE `sub_tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `task_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `supplier_type_id` int(11) DEFAULT NULL,
  `supplier_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `shop_name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `town` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `founded` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `account_holder` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_branch` varchar(255) DEFAULT NULL,
  `branch_code` varchar(255) DEFAULT NULL,
  `swift_code` varchar(255) DEFAULT NULL,
  `tpin` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_categories`
--

CREATE TABLE `supplier_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_types`
--

CREATE TABLE `supplier_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sustainable_development_goals`
--

CREATE TABLE `sustainable_development_goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `sustainable_development_goal_type` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sustainable_development_goal_types`
--

CREATE TABLE `sustainable_development_goal_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `s_w_o_t_s`
--

CREATE TABLE `s_w_o_t_s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `strategic_plan_id` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `factor` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type_to` int(11) DEFAULT NULL,
  `category_to` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `priority` varchar(255) DEFAULT NULL,
  `impact` varchar(255) DEFAULT NULL,
  `urgency` varchar(255) DEFAULT NULL,
  `complexity` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `project_id`, `type_to`, `category_to`, `name`, `slug`, `description`, `status`, `assigned_to`, `start_date`, `due_date`, `priority`, `impact`, `urgency`, `complexity`, `location`, `updated_by`, `company_id`, `organization_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, NULL, NULL, 'Update mWater Questionaire for WASH Survey', 'update-mwater-questionaire-for-wash-survey', '', 'work-in-progress', 1, '2025-01-01', '2025-01-28', 'high', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(2, 1, 13, NULL, NULL, 'Reconfigure NWASCO network and produce Network register', 'reconfigure-nwasco-network-and-produce-network-register', '', 'upcoming', 1, '2025-01-01', '2025-01-28', 'high', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(3, 1, 1, NULL, NULL, 'Develop user manuals for MyWatSan Quick Fix', 'develop-user-manuals-for-mywatsan-quick-fix', '', 'work-in-progress', 1, '2025-01-01', '2025-01-28', 'high', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(4, 1, 1, NULL, NULL, 'Develop APIs for MyWatSan Quick Fix', 'develop-apis-for-mywatsan-quick-fix', '', 'work-in-progress', 1, '2025-01-01', '2025-01-30', 'high', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(5, 1, 5, NULL, NULL, 'Upgrade backend features for the ZAWAFE platform', 'upgrade-backend-features-for-the-zawafe-platform', '', 'upcoming', 1, '2025-01-01', '2025-01-31', 'high', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(6, 1, 4, NULL, NULL, 'Upgrade backend features for the Peer-to-Peer platform', 'upgrade-backend-features-for-the-peer-to-pee-platform', '', 'upcoming', 1, '2025-02-01', '2025-02-14', 'medium', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(7, 1, 13, NULL, NULL, 'Check software (MS Office & Antivirus) on all NWASCO computers', 'check-software-ms-office-antivirus-on-all-nwasco-computers', '', 'upcoming', 1, '2025-02-01', '2025-02-28', 'high', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(8, 1, 14, NULL, NULL, 'Setup and configure the backup finance server', 'setup-and-configure-the-backup-finance-server', '', 'upcoming', 1, '2025-02-01', '2025-02-28', 'high', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(9, 1, 14, NULL, NULL, 'Coordinate, review, & document all processes in dev. of IMIS', 'coordinate-review-document-all-processes-in-dev-of-imis', '', 'upcoming', 1, '2025-03-01', '2025-03-24', 'medium', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(10, 1, 12, NULL, NULL, 'Develop the user interface for NWASCO\' internal ERP system', 'develop-the-user-interface-for-nwasco-internal-erp-system', '', 'upcoming', 1, '2025-03-01', '2025-03-26', 'medium', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(11, 1, 12, NULL, NULL, 'Conduct user testing for the internal ERP', 'conduct-user-testing-for-the-internal-erp', '', 'upcomig', 1, '2025-03-01', '2025-03-28', 'medium', NULL, 'urgent-and-important', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `task_attachments`
--

CREATE TABLE `task_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `task_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `file_size` varchar(255) DEFAULT NULL,
  `downloads` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `task_categories`
--

CREATE TABLE `task_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `task_type_id` int(11) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `task_categories`
--

INSERT INTO `task_categories` (`id`, `task_type_id`, `user_id`, `name`, `slug`, `description`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Documentation', 'documentation', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(2, 1, 1, 'Meetings', 'meetings', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(3, 1, 1, 'Logistics', 'logistics', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(4, 1, 1, 'Purchase of Equipment', 'purchase-of-equipment', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(5, 2, 1, 'Server Check', 'server-check', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(6, 2, 1, 'Internet Check', 'internet-check', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(7, 2, 1, 'Network Performance', 'network-performance', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(8, 2, 1, 'System Backups', 'system-backups', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(9, 5, 1, 'Personnel Management', 'personnel-management', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(10, 5, 1, 'Training', 'training', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(11, 5, 1, 'Hiring', 'hiring', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(12, 9, 1, 'Network Performance Report', 'network-performance-report', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(13, 9, 1, 'Setting New Infrastructure', 'setting-new-infrastructure', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(14, 10, 1, 'System Maintenance', 'system-maintenance', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(15, 10, 1, 'Backup', 'backup', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(16, 10, 1, 'Equipment Maintenance', 'equipment-maintenance', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(17, 11, 1, 'Troubleshooting User Issues', 'troubleshooting-user-issues', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(18, 11, 1, 'Fixing Bugs', 'fixing-bugs', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(19, 11, 1, 'Responding to Helpdesk Tickets', 'responding-to-helpdesk-tickets', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(20, 12, 1, 'Web Development', 'web-development', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(21, 12, 1, 'Mobile Development', 'mobile-development', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(22, 12, 1, 'API Development', 'api-development', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(23, 12, 1, 'Enterprise Resource Planning (ERP) Development', 'enterprise-resource-planning-erp-development', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(24, 12, 1, 'Database Development', 'database-development', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(25, 16, 1, 'Market Research', 'market-research', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(26, 16, 1, 'User Research', 'user-research', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(27, 16, 1, 'Technical Research', 'technical-research', NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `task_comments`
--

CREATE TABLE `task_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `task_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `task_comment_replies`
--

CREATE TABLE `task_comment_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `task_comment_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '0=Pending, 1=Approved',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `task_groups`
--

CREATE TABLE `task_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `task_types`
--

CREATE TABLE `task_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `task_group_id` bigint(20) UNSIGNED DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `task_types`
--

INSERT INTO `task_types` (`id`, `user_id`, `task_group_id`, `department_id`, `name`, `slug`, `description`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 1, 'Administrative', 'administrative', 'Tasks involving documentation, reporting, or managing resources (e.g purchasing equipment, tracking budgets)', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(2, 1, NULL, 1, 'Operational', 'operational', 'Day-to-day tasks that keep systems running smoothly (e.g. server checks (monitoring servers), monitoring network performance, system backups)', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(3, 1, NULL, 1, 'Finance', 'finance', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(4, 1, NULL, 2, 'Accounts', 'accounts', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(5, 1, NULL, 9, 'Human Resources', 'human-resources', 'Tasks related to personnel management, hiring, or training.', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(6, 1, NULL, 4, 'Marketing', 'marketing', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(7, 1, NULL, 1, 'Sales', 'sales', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(8, 1, NULL, 10, 'Customer Service', 'customer-service', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(9, 1, NULL, 7, 'IT/Technical', 'ittechnical', 'Tasks related to technical support, system maintenance, network performance reports or setting new infrastructure)', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(10, 1, NULL, 7, 'Maintenance', 'maintenance', 'For tasks related to system or equipment maintenance.', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(11, 1, NULL, 7, 'Support/Helpdesk', 'supporthelpdesk', 'User or client support or maintenance issues (e.g., troubleshooting user issues, fixing bugs, responding to helpdesk tickets).', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(12, 1, NULL, 7, 'Development', 'development', 'Tasks focused on improvements, enhancements, or new implementations (e.g., deploying new software, system integrations).', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(13, 1, NULL, 1, 'Events', 'events', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(14, 1, NULL, 11, 'Inspectorate', 'inspectorate', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(15, 1, NULL, 8, 'Procurement', 'procurement', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(16, 1, NULL, 6, 'Research and Development', 'research-and-development', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(17, 1, NULL, 12, 'Legal', 'legal', '', NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `taxes`
--

CREATE TABLE `taxes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tax_type_id` int(11) DEFAULT NULL,
  `tax_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tax_authorities`
--

CREATE TABLE `tax_authorities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `intials` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tax_authorities`
--

INSERT INTO `tax_authorities` (`id`, `user_id`, `name`, `slug`, `image`, `intials`, `website`, `description`, `status`, `created_by`, `updated_by`, `company_id`, `country_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Zambia Revenue Authority', 'zambia-revenue-authority', NULL, 'ZRA', 'https://www.zra.org.zm/', 'To optimize and sustain revenue collection and administration for a prosperous Zambia.', 'draft', NULL, NULL, NULL, 1, NULL, '2025-02-21 18:26:41', '2025-02-21 18:26:41');

-- --------------------------------------------------------

--
-- Table structure for table `tax_categories`
--

CREATE TABLE `tax_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tax_authority_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `intials` varchar(255) DEFAULT NULL,
  `date_due` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tax_rates`
--

CREATE TABLE `tax_rates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tax_type_id` int(11) DEFAULT NULL,
  `tax_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tax_types`
--

CREATE TABLE `tax_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `technologies`
--

CREATE TABLE `technologies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `technology_type_id` int(11) DEFAULT NULL,
  `technology_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `technology_categories`
--

CREATE TABLE `technology_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `technology_types`
--

CREATE TABLE `technology_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vat` int(11) DEFAULT NULL,
  `vat_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit_price` double DEFAULT NULL,
  `price_with_vat` double NOT NULL DEFAULT 0,
  `total_price` double DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ticket_categories`
--

CREATE TABLE `ticket_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ticket_types`
--

CREATE TABLE `ticket_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `timeframes`
--

CREATE TABLE `timeframes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `timesheets`
--

CREATE TABLE `timesheets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `time_zones`
--

CREATE TABLE `time_zones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `zone` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `time_zones`
--

INSERT INTO `time_zones` (`id`, `name`, `zone`, `slug`, `status`, `user_id`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Eastern Daylight Time (EDT)', 'GMT -4', 'eastern-daylight-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(2, 'Greenwich Mean Time (GMT)', 'GMT', 'greenwich-mean-time-gmt', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(3, 'Central European Standard Time', 'GMT +1', 'central-european-standard-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(4, 'Central Africa Time (CAT)', 'GMT +2', 'central-africa-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(5, 'Moscow Standard Time', 'GMT +3', 'moscow-standard-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(6, 'Indian Standard Time', 'GMT +4', 'indian-standard-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(7, 'China Standard Time', 'GMT +8', 'china-standard-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(8, 'Singapore Standard Time', 'GMT +8', 'singapore-standard-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(9, 'Japan Standard Time', 'GMT +9', 'japan-standard-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(10, 'Australian Eastern Daylight Time', 'GMT +11', 'australian-eastern-daylight-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(11, 'New Zealand Daylight Time', 'GMT +13', 'new-zealand-daylight-time', NULL, NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39');

-- --------------------------------------------------------

--
-- Table structure for table `towns`
--

CREATE TABLE `towns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `district_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_assessments`
--

CREATE TABLE `training_assessments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_certificates`
--

CREATE TABLE `training_certificates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `training_program_id` bigint(20) UNSIGNED DEFAULT NULL,
  `completion` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_enrollments`
--

CREATE TABLE `training_enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `training_program_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_feedback`
--

CREATE TABLE `training_feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_instructors`
--

CREATE TABLE `training_instructors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_lessions`
--

CREATE TABLE `training_lessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_modules`
--

CREATE TABLE `training_modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_participants`
--

CREATE TABLE `training_participants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_programs`
--

CREATE TABLE `training_programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_progress`
--

CREATE TABLE `training_progress` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `training_enrollment_id` bigint(20) UNSIGNED NOT NULL,
  `completed_modules` int(11) DEFAULT NULL,
  `total_modules` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_resources`
--

CREATE TABLE `training_resources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `training_program_id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_surveys`
--

CREATE TABLE `training_surveys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_survey_responses`
--

CREATE TABLE `training_survey_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `training_survey_id` bigint(20) UNSIGNED NOT NULL,
  `response_date` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_videos`
--

CREATE TABLE `training_videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `number` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `expense_category_id` int(11) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `debit_account` int(11) DEFAULT NULL,
  `credit_account` int(11) DEFAULT NULL,
  `debit_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `credit_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` decimal(8,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vat_amount` decimal(10,2) DEFAULT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid_with` varchar(255) DEFAULT NULL,
  `doc_no` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `repeat` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` double DEFAULT NULL,
  `vat` double DEFAULT NULL,
  `unit_price` double DEFAULT NULL,
  `price_with_vat` double DEFAULT NULL,
  `total_price` double DEFAULT NULL,
  `total_vat` double DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction_types`
--

CREATE TABLE `transaction_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `description` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tribes`
--

CREATE TABLE `tribes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `district_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tribes`
--

INSERT INTO `tribes` (`id`, `user_id`, `country_id`, `district_id`, `name`, `slug`, `status`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 'Luvale', 'luvale', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(2, 1, 1, NULL, 'Lozi', 'lozi', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(3, 1, 1, NULL, 'Bemba', 'bemba', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(4, 1, 1, NULL, 'Ngoni', 'ngoni', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(5, 1, 1, NULL, 'Tonga', 'tonga', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(6, 1, 1, NULL, 'Kaonde', 'kaonde', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(7, 1, 1, NULL, 'Ambo', 'ambo', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(8, 1, 1, NULL, 'Aushi', 'aushi', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(9, 1, 1, NULL, 'Bisa', 'bisa', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(10, 1, 1, NULL, 'Chewa', 'chewa', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(11, 1, 1, NULL, 'Chikunda', 'chikunda', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(12, 1, 1, NULL, 'Cishinga', 'cishinga', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(13, 1, 1, NULL, 'Chokwe', 'chokwe', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(14, 1, 1, NULL, 'Gova', 'gova', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(15, 1, 1, NULL, 'Ila', 'ila', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(16, 1, 1, NULL, 'Iwa', 'iwa', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(17, 1, 1, NULL, 'Kabende', 'kabende', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(18, 1, 1, NULL, 'Kosa', 'kosa', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(19, 1, 1, NULL, 'Kundai', 'kundai', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(20, 1, 1, NULL, 'Kwandi', 'kwandi', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(21, 1, 1, NULL, 'Kwandu', 'kwandu', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(22, 1, 1, NULL, 'Kwangwa', 'kwangwa', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(23, 1, 1, NULL, 'Lala', 'lala', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(24, 1, 1, NULL, 'Lamba', 'lamba', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(25, 1, 1, NULL, 'Lenje', 'lenje', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(26, 1, 1, NULL, 'Leya', 'leya', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(27, 1, 1, NULL, 'Lima', 'lima', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(28, 1, 1, NULL, 'Lyuwa', 'lyuwa', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(29, 1, 1, NULL, 'Luano', 'luano', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(30, 1, 1, NULL, 'Luchazi', 'luchazi', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(31, 1, 1, NULL, 'Lumbu', 'lumbu', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(32, 1, 1, NULL, 'Lunda', 'lunda', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(33, 1, 1, NULL, 'Lundwe', 'lundwe', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(34, 1, 1, NULL, 'Lungu', 'lungu', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(35, 1, 1, NULL, 'Luunda', 'luunda', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(36, 1, 1, NULL, 'Makoma', 'makoma', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(37, 1, 1, NULL, 'Mambwe', 'mambwe', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(38, 1, 1, NULL, 'Mashasha', 'mashasha', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(39, 1, 1, NULL, 'Mashi', 'mashi', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(40, 1, 1, NULL, 'Mbowe', 'mbowe', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(41, 1, 1, NULL, 'Mbukushu', 'mbukushu', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(42, 1, 1, NULL, 'Mbumi', 'mbumi', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(43, 1, 1, NULL, 'Mbunda', 'mbunda', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(44, 1, 1, NULL, 'Mbwela', 'mbwela', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(45, 1, 1, NULL, 'Mukulu', 'mukulu', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(46, 1, 1, NULL, 'Mulonga', 'mulonga', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(47, 1, 1, NULL, 'Namwanga', 'namwanga', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(48, 1, 1, NULL, 'Ndembu', 'ndembu', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(49, 1, 1, NULL, 'Ng\'umbo', 'ngumbo', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(50, 1, 1, NULL, 'Nkoya', 'nkoya', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(51, 1, 1, NULL, 'Nsenga', 'nsenga', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(52, 1, 1, NULL, 'Nyengo', 'nyengo', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(53, 1, 1, NULL, 'Nyika', 'nyika', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(54, 1, 1, NULL, 'Sala', 'sala', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(55, 1, 1, NULL, 'Seba', 'seba', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(56, 1, 1, NULL, 'Senga', 'senga', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(57, 1, 1, NULL, 'Shanjo', 'shanjo', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(58, 1, 1, NULL, 'Shila', 'shila', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(59, 1, 1, NULL, 'Simaa', 'simaa', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(60, 1, 1, NULL, 'Soli', 'soli', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(61, 1, 1, NULL, 'Subiya', 'subiya', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(62, 1, 1, NULL, 'Swaka', 'swaka', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(63, 1, 1, NULL, 'Swahili', 'swahili', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(64, 1, 1, NULL, 'Tabwa', 'tabwa', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(65, 1, 1, NULL, 'Tambo', 'tambo', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(66, 1, 1, NULL, 'Toka', 'toka', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(67, 1, 1, NULL, 'Totela', 'totela', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(68, 1, 1, NULL, 'Tumbuka', 'tumbuka', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(69, 1, 1, NULL, 'Twa', 'twa', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(70, 1, 1, NULL, 'Unga', 'unga', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(71, 1, 1, NULL, 'Wandya', 'wandya', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39'),
(72, 1, 1, NULL, 'Yombe', 'yombe', NULL, NULL, '2025-02-21 18:26:39', '2025-02-21 18:26:39');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `nrc_number` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `address_two` varchar(255) DEFAULT NULL,
  `town` varchar(255) DEFAULT NULL,
  `place_of_birth` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `nhima` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `github` varchar(255) DEFAULT NULL,
  `skype` varchar(255) DEFAULT NULL,
  `social_security` varchar(255) DEFAULT NULL,
  `insurance_company` varchar(255) DEFAULT NULL,
  `business` varchar(255) DEFAULT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `business_type` varchar(255) DEFAULT NULL,
  `avatar` text DEFAULT NULL,
  `about` text DEFAULT NULL,
  `nrc_front` text DEFAULT NULL,
  `nrc_back` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'inactive',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `platform` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `title`, `name`, `first_name`, `last_name`, `email`, `phone`, `photo`, `telephone`, `nrc_number`, `dob`, `age`, `gender`, `address`, `address_two`, `town`, `place_of_birth`, `street`, `area`, `province`, `city`, `country`, `nhima`, `company`, `job_title`, `website`, `facebook`, `twitter`, `instagram`, `linkedin`, `github`, `skype`, `social_security`, `insurance_company`, `business`, `business_name`, `business_type`, `avatar`, `about`, `nrc_front`, `nrc_back`, `status`, `email_verified_at`, `password`, `platform`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Kanai Wamulwange', 'Kanai', 'Wamulwange', 'support@kanaitech.com', '975651046', NULL, NULL, '341905/82/1', '1994-09-24', NULL, NULL, 'Plot 2403/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'Kanai Technologies', 'Software Engineer', 'https://www.kanaitech.com/', NULL, NULL, NULL, 'https://www.linkedin.com/in/kanai-steve-wamulwange-341905821/', 'https://github.com/kanaisteve', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Hi, I\'m Kanai. I\'m the developer behind Kisu Loans and spend most of my days building the system and thinking of ways provide great insightful content. I enjoy spending time with my loved ones, staying active through fitness, and pursuing opportunities for personal growth through learning.', NULL, NULL, 'inactive', NULL, '$2y$12$9d6R/0aWAAAuzi0qviN.6.4hVtUlNSS4bK5pZL2XLQ9iwV/3kKSs2', NULL, NULL, '2025-02-21 18:26:30', '2025-02-21 18:26:30'),
(2, NULL, 'Kasenga Hara', 'Kasenga', 'Hara', 'khara@nwasco.org.zm', '766192299', 'uploads/employees/kasenga_hara.jpg', NULL, NULL, NULL, NULL, NULL, 'Plot 164', NULL, 'Lusaka', NULL, 'Mulombwa', 'Rhodes Park', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Acting Coordinator', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$.bIBD.oh/kYqSmNj4ibt2OLwfeHIUxEct94ZekegBee3lQIIn2Daa', NULL, NULL, '2025-02-21 18:26:30', '2025-02-21 18:26:30'),
(3, NULL, 'Sandra Ngozo', 'Sandra', 'Ngozo', 'sandra@luwsi.org', '766196669', '', NULL, NULL, NULL, NULL, NULL, 'Plot 164', NULL, 'Lusaka', NULL, 'Mulombwa', 'Rhodes Park', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Monitoring & Evaluation Officer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$ZsgFsRwO0xnjoH0WbFIjkeGJZan45RpTORixkMWQrT6oDE0ZVEygK', NULL, 'SXEj3dAh6alyZrX0cXLgdpoWJtijrk34vF17knOEiY5epvHndGx81aCtpQAU', '2025-02-21 18:26:31', '2025-02-21 18:26:31'),
(4, NULL, 'Memory Phiri', 'Memory', 'Phiri', 'memory@luwsi.org', '777196779', '', NULL, NULL, NULL, NULL, NULL, 'Plot 164', NULL, 'Lusaka', NULL, 'Mulombwa', 'Rhodes Park', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Communications Officer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$UH/pltLcl7DBQX3gj0W2B.JPPXur/04jWpgGZ6KoIYUonLDc0Seqi', NULL, NULL, '2025-02-21 18:26:31', '2025-02-21 18:26:31'),
(5, NULL, 'LuWSI Participant', 'LuWSI', 'Participant', 'participant@luwsi.org', '953337799', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 2503/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'LuWSI Participant', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$ja/lg.2yxnxMrDQi0uOnEObxqYeUXjUWjZ5dL53LORD0uSt7wb3hu', 'zawafe', NULL, '2025-02-21 18:26:32', '2025-02-21 18:26:32'),
(6, NULL, 'Local Student', 'Local', 'Student', 'student@luwsi.org', '75514754', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 2503/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Student', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$oZFo/hGTZJ7vxiL2Lg5Vc.d6IA0.7W0GODYyJkGNptdL2czYo3i/q', NULL, NULL, '2025-02-21 18:26:32', '2025-02-21 18:26:32'),
(7, NULL, 'LuWSI Sponsor', 'LuWSI', 'Sponsor', 'sponsor@luwsi.org', '77518090', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 2503/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'LuWSI', 'LuWSI Sponsor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$IBP..sF6blBn45LmY7AvQeqbQbrkdM3wFplA0us.X5k8vz0LfNWb6', NULL, NULL, '2025-02-21 18:26:33', '2025-02-21 18:26:33'),
(8, NULL, 'LuWSI Partner', 'LuWSI', 'Partner', 'partner@luwsi.org', '77514994', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 2503/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'LuWSI', 'LuWSI Partner', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$tMEN1jAb/8Gb0gcUGkhyMurS01Rp/F/JVP2LDlAnmiJekl9PCnuvG', NULL, NULL, '2025-02-21 18:26:34', '2025-02-21 18:26:34'),
(9, NULL, 'LuWSI Exhibitor', 'LuWSI', 'Exhibitor', 'exhibitor@luwsi.org', '77514754', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 2503/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'LuWSI', 'LuWSI Exhibitor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$a01QwIVdktuK/YQjORNlQe57yb19jNAmvPu.4km02jR9FzDEsl2D2', NULL, NULL, '2025-02-21 18:26:34', '2025-02-21 18:26:34'),
(10, NULL, 'LuWSI Speaker', 'LuWSI', 'Speaker', 'speaker@luwsi.org', '77512233', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 2503/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'LuWSI', 'LuWSI Speaker', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$0vIUwyf9S6QQAReekK/z9OQhdAsdOeN9TLEZFtUUbWx3i44CFtljC', NULL, NULL, '2025-02-21 18:26:35', '2025-02-21 18:26:35'),
(11, NULL, 'Chongo Chileshe', 'Chongo', 'Chileshe', 'finance@luwsi.org', '766192299', 'uploads/employees/chongo_chileshe.jpg', NULL, NULL, NULL, NULL, NULL, 'Plot 164', NULL, 'Lusaka', NULL, 'Mulombwa', 'Rhodes Park', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Finance and Administration Manager', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$a7H4/eqgM7nPU9VY6Ro0ke5EPKe2WOWw1gqEWj5MW7ryMFQv0X3b.', NULL, NULL, '2025-02-21 18:26:35', '2025-02-21 18:26:35'),
(12, NULL, 'Operations Officer', 'Operations', 'Officer', 'operations@luwsi.org', '763231465', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 94', NULL, 'Lusaka', NULL, 'Mulombwa', 'Rhodes Park', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Operations Officer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$Sy9PGyLfuHqAsjAlwovKXu3eU0TZ/yGCqXXCZvGG7Gia2cNnu5oMu', NULL, NULL, '2025-02-21 18:26:35', '2025-02-21 18:26:35'),
(13, NULL, 'ICT Officer', 'ICT', 'Officer', 'ict@luwsi.org', '763299465', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 94', NULL, 'Lusaka', NULL, 'Mulombwa', 'Rhodes Park', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Operations Officer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$62kLe3J6AfaEiTBwI5/y9e8VYU4oUSQ/liUZo2D6SstmFG0cxN.4O', NULL, NULL, '2025-02-21 18:26:36', '2025-02-21 18:26:36'),
(14, NULL, 'Compliance Officer', 'Compliance', 'Officer', 'compliance@luwsi.org', '763231465', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 2503/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Compliance Officer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$0U6jzu1pc3tLGUKe6ouIqOjYkaHskKNNl604UKaa0Y7ubzL0usITu', NULL, NULL, '2025-02-21 18:26:36', '2025-02-21 18:26:36'),
(15, NULL, 'Sales Manager', 'Sales', 'Manager', 'sales@luwsi.org', '763269469', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 64', NULL, 'Lusaka', NULL, '1st Street', 'Salama Paark', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Sales Manager', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$Ze65E4V9UXDRaVeKicpSzuJqPaCywRURJcruT3kBCABq41b76PLMq', NULL, NULL, '2025-02-21 18:26:37', '2025-02-21 18:26:37'),
(16, NULL, 'Marketing Officer', 'Marketing', 'Manager', 'marketing@luwsi.org', '763277669', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 14', NULL, 'Lusaka', NULL, '1st Street', 'Salama Paark', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Sales Manager', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$VdCoQm0iRwY.JtntqtK2recByH2JQdXZ.mGVDoI3fZn8AgKBAad5G', NULL, NULL, '2025-02-21 18:26:37', '2025-02-21 18:26:37'),
(17, NULL, 'Customer Care', 'Customer', 'Care', 'customercare@luwsi.org', '75515755', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 2503/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Customer Service Manager', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$OAePMX4DI0SF56wqR9VoD.ACmNWRgHrKNzwtyjnAZCUx5rYucKHiC', NULL, NULL, '2025-02-21 18:26:38', '2025-02-21 18:26:38'),
(18, NULL, 'LuWSI Instructor', 'LuWSI', 'Instructor', 'instructor@luwsi.org', '75515111', NULL, NULL, NULL, NULL, NULL, NULL, 'Plot 2503/M/L', NULL, 'Lusaka', NULL, '1st Street', 'Ibex Hill', NULL, NULL, 'Zambia', NULL, 'Lusaka Water Security Initiative', 'Instructor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', NULL, '$2y$12$tsi4yamS.u3FECIEPpd5OOqedk5ZHxmCAcGya7hg31IBtOH6yd8bi', NULL, NULL, '2025-02-21 18:26:38', '2025-02-21 18:26:38');

-- --------------------------------------------------------

--
-- Table structure for table `value_propositions`
--

CREATE TABLE `value_propositions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `value_prop_type_id` int(11) DEFAULT NULL,
  `value_prop_category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `intro` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `value_prop_categories`
--

CREATE TABLE `value_prop_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `value_prop_types`
--

CREATE TABLE `value_prop_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `supplier_type_id` int(11) DEFAULT NULL,
  `supplier_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `shop_name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `town` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `founded` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `account_holder` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_branch` varchar(255) DEFAULT NULL,
  `branch_code` varchar(255) DEFAULT NULL,
  `swift_code` varchar(255) DEFAULT NULL,
  `tpin` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vendor_categories`
--

CREATE TABLE `vendor_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vendor_types`
--

CREATE TABLE `vendor_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `venues`
--

CREATE TABLE `venues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `venue_categories`
--

CREATE TABLE `venue_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `venue_types`
--

CREATE TABLE `venue_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `villages`
--

CREATE TABLE `villages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `chiefdom_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `voucher_categories`
--

CREATE TABLE `voucher_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `voucher_items`
--

CREATE TABLE `voucher_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `account_type_id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wallet_categories`
--

CREATE TABLE `wallet_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wallet_types`
--

CREATE TABLE `wallet_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wards`
--

CREATE TABLE `wards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `district_id` bigint(20) UNSIGNED NOT NULL,
  `constituency_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `web_sections`
--

CREATE TABLE `web_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `intro` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `web_section_items`
--

CREATE TABLE `web_section_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `web_section_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `why_us`
--

CREATE TABLE `why_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `delay` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `workspaces`
--

CREATE TABLE `workspaces` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `workspaces`
--

INSERT INTO `workspaces` (`id`, `user_id`, `name`, `slug`, `description`, `icon`, `image`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Work', 'work', NULL, NULL, NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(2, 1, 'Personal', 'personal', NULL, NULL, NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42'),
(3, 1, 'Home', 'home', NULL, NULL, NULL, NULL, 1, NULL, '2025-02-21 18:26:42', '2025-02-21 18:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `work_hours`
--

CREATE TABLE `work_hours` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `zed_industries`
--

CREATE TABLE `zed_industries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `zones`
--

CREATE TABLE `zones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `district_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`),
  ADD KEY `posts_user_id_foreign` (`user_id`),
  ADD KEY `posts_views_index` (`views`);

--
-- Indexes for table `post_categories`
--
ALTER TABLE `post_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `post_categories_name_unique` (`name`),
  ADD UNIQUE KEY `post_categories_slug_unique` (`slug`),
  ADD KEY `post_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `post_comments`
--
ALTER TABLE `post_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_comments_post_id_foreign` (`post_id`),
  ADD KEY `post_comments_user_id_foreign` (`user_id`);

--
-- Indexes for table `post_comment_replies`
--
ALTER TABLE `post_comment_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_comment_replies_post_comment_id_foreign` (`post_comment_id`),
  ADD KEY `post_comment_replies_user_id_foreign` (`user_id`);

--
-- Indexes for table `post_likes`
--
ALTER TABLE `post_likes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_likes_user_id_foreign` (`user_id`),
  ADD KEY `post_likes_post_id_foreign` (`post_id`);

--
-- Indexes for table `post_tag`
--
ALTER TABLE `post_tag`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_tag_post_id_foreign` (`post_id`),
  ADD KEY `post_tag_post_tag_id_foreign` (`post_tag_id`);

--
-- Indexes for table `post_tags`
--
ALTER TABLE `post_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `post_tags_name_unique` (`name`),
  ADD UNIQUE KEY `post_tags_slug_unique` (`slug`),
  ADD KEY `post_tags_user_id_foreign` (`user_id`);

--
-- Indexes for table `post_types`
--
ALTER TABLE `post_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `post_types_name_unique` (`name`),
  ADD UNIQUE KEY `post_types_slug_unique` (`slug`),
  ADD KEY `post_types_user_id_foreign` (`user_id`);

--
-- Indexes for table `post_user`
--
ALTER TABLE `post_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_user_post_id_foreign` (`post_id`),
  ADD KEY `post_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `previous_works`
--
ALTER TABLE `previous_works`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_categories_slug_unique` (`slug`);

--
-- Indexes for table `product_types`
--
ALTER TABLE `product_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_types_slug_unique` (`slug`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programmes`
--
ALTER TABLE `programmes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `programmes_name_unique` (`name`),
  ADD UNIQUE KEY `programmes_slug_unique` (`slug`),
  ADD KEY `programmes_user_id_foreign` (`user_id`);

--
-- Indexes for table `programme_categories`
--
ALTER TABLE `programme_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `programme_categories_name_unique` (`name`),
  ADD UNIQUE KEY `programme_categories_slug_unique` (`slug`),
  ADD KEY `programme_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `programme_goals`
--
ALTER TABLE `programme_goals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programme_key_results`
--
ALTER TABLE `programme_key_results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programme_objectives`
--
ALTER TABLE `programme_objectives`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programme_output_indicators`
--
ALTER TABLE `programme_output_indicators`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programme_targets`
--
ALTER TABLE `programme_targets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `programme_targets_name_unique` (`name`),
  ADD UNIQUE KEY `programme_targets_slug_unique` (`slug`),
  ADD KEY `programme_targets_user_id_foreign` (`user_id`);

--
-- Indexes for table `programme_types`
--
ALTER TABLE `programme_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `programme_types_name_unique` (`name`),
  ADD UNIQUE KEY `programme_types_slug_unique` (`slug`),
  ADD UNIQUE KEY `programme_types_description_unique` (`description`),
  ADD UNIQUE KEY `programme_types_icon_unique` (`icon`),
  ADD UNIQUE KEY `programme_types_image_unique` (`image`),
  ADD KEY `programme_types_user_id_foreign` (`user_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `projects_title_unique` (`title`),
  ADD UNIQUE KEY `projects_slug_unique` (`slug`),
  ADD UNIQUE KEY `projects_url_unique` (`url`),
  ADD KEY `projects_user_id_foreign` (`user_id`),
  ADD KEY `projects_category_id_foreign` (`category_id`);

--
-- Indexes for table `project_attachments`
--
ALTER TABLE `project_attachments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_attachments_name_unique` (`name`),
  ADD UNIQUE KEY `project_attachments_slug_unique` (`slug`),
  ADD KEY `project_attachments_user_id_foreign` (`user_id`),
  ADD KEY `project_attachments_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_budgets`
--
ALTER TABLE `project_budgets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_budgets_slug_unique` (`slug`),
  ADD KEY `project_budgets_user_id_foreign` (`user_id`),
  ADD KEY `project_budgets_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_budget_categories`
--
ALTER TABLE `project_budget_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_budget_categories_slug_unique` (`slug`);

--
-- Indexes for table `project_budget_transactions`
--
ALTER TABLE `project_budget_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_budget_transactions_slug_unique` (`slug`);

--
-- Indexes for table `project_categories`
--
ALTER TABLE `project_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_categories_slug_unique` (`slug`),
  ADD UNIQUE KEY `project_categories_name_unique` (`name`),
  ADD KEY `project_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `project_challenges`
--
ALTER TABLE `project_challenges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_challenges_name_unique` (`name`),
  ADD UNIQUE KEY `project_challenges_slug_unique` (`slug`),
  ADD KEY `project_challenges_user_id_foreign` (`user_id`),
  ADD KEY `project_challenges_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_change_requests`
--
ALTER TABLE `project_change_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_change_requests_name_unique` (`name`),
  ADD UNIQUE KEY `project_change_requests_slug_unique` (`slug`),
  ADD KEY `project_change_requests_user_id_foreign` (`user_id`),
  ADD KEY `project_change_requests_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_comments`
--
ALTER TABLE `project_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_comments_project_id_foreign` (`project_id`),
  ADD KEY `project_comments_user_id_foreign` (`user_id`);

--
-- Indexes for table `project_comment_replies`
--
ALTER TABLE `project_comment_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_comment_replies_project_comment_id_foreign` (`project_comment_id`),
  ADD KEY `project_comment_replies_user_id_foreign` (`user_id`);

--
-- Indexes for table `project_deliverables`
--
ALTER TABLE `project_deliverables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_deliverables_name_unique` (`name`),
  ADD KEY `project_deliverables_user_id_foreign` (`user_id`),
  ADD KEY `project_deliverables_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_groups`
--
ALTER TABLE `project_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_groups_slug_unique` (`slug`),
  ADD UNIQUE KEY `project_groups_image_unique` (`image`),
  ADD UNIQUE KEY `project_groups_name_unique` (`name`),
  ADD KEY `project_groups_user_id_foreign` (`user_id`);

--
-- Indexes for table `project_images`
--
ALTER TABLE `project_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_milestones`
--
ALTER TABLE `project_milestones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_milestones_name_unique` (`name`),
  ADD KEY `project_milestones_user_id_foreign` (`user_id`),
  ADD KEY `project_milestones_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_requirements`
--
ALTER TABLE `project_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_requirements_user_id_foreign` (`user_id`),
  ADD KEY `project_requirements_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_resources`
--
ALTER TABLE `project_resources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_resources_name_unique` (`name`),
  ADD UNIQUE KEY `project_resources_slug_unique` (`slug`),
  ADD KEY `project_resources_user_id_foreign` (`user_id`),
  ADD KEY `project_resources_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_risks`
--
ALTER TABLE `project_risks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_risks_name_unique` (`name`),
  ADD UNIQUE KEY `project_risks_slug_unique` (`slug`),
  ADD KEY `project_risks_user_id_foreign` (`user_id`),
  ADD KEY `project_risks_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_stakeholders`
--
ALTER TABLE `project_stakeholders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_stakeholders_name_unique` (`name`),
  ADD KEY `project_stakeholders_user_id_foreign` (`user_id`),
  ADD KEY `project_stakeholders_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_tag`
--
ALTER TABLE `project_tag`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_tag_project_id_foreign` (`project_id`),
  ADD KEY `project_tag_project_tag_id_foreign` (`project_tag_id`);

--
-- Indexes for table `project_tags`
--
ALTER TABLE `project_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_tags_slug_unique` (`slug`),
  ADD UNIQUE KEY `project_tags_name_unique` (`name`),
  ADD KEY `project_tags_user_id_foreign` (`user_id`);

--
-- Indexes for table `project_teams`
--
ALTER TABLE `project_teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_teams_user_id_foreign` (`user_id`),
  ADD KEY `project_teams_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_types`
--
ALTER TABLE `project_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_types_slug_unique` (`slug`),
  ADD UNIQUE KEY `project_types_name_unique` (`name`),
  ADD KEY `project_types_user_id_foreign` (`user_id`);

--
-- Indexes for table `provinces`
--
ALTER TABLE `provinces`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `provinces_name_unique` (`name`),
  ADD UNIQUE KEY `provinces_slug_unique` (`slug`),
  ADD KEY `provinces_country_id_foreign` (`country_id`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_requisitions`
--
ALTER TABLE `purchase_requisitions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_requisition_items`
--
ALTER TABLE `purchase_requisition_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `p_e_s_t_e_l_negative_factors`
--
ALTER TABLE `p_e_s_t_e_l_negative_factors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `p_e_s_t_e_l_positive_factors`
--
ALTER TABLE `p_e_s_t_e_l_positive_factors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `p_e_s_t_e_l_s`
--
ALTER TABLE `p_e_s_t_e_l_s`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotation_categories`
--
ALTER TABLE `quotation_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `quotation_categories_slug_unique` (`slug`);

--
-- Indexes for table `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `references`
--
ALTER TABLE `references`
  ADD PRIMARY KEY (`id`),
  ADD KEY `references_user_id_foreign` (`user_id`);

--
-- Indexes for table `regulations`
--
ALTER TABLE `regulations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `regulators`
--
ALTER TABLE `regulators`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `regulatory_categories`
--
ALTER TABLE `regulatory_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `regulatory_requirements`
--
ALTER TABLE `regulatory_requirements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `regulatory_requirements_slug_unique` (`slug`);

--
-- Indexes for table `regulatory_types`
--
ALTER TABLE `regulatory_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `regulatory_types_slug_unique` (`slug`);

--
-- Indexes for table `retirement_categories`
--
ALTER TABLE `retirement_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `retirement_categories_slug_unique` (`slug`);

--
-- Indexes for table `retirement_plans`
--
ALTER TABLE `retirement_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `retirement_plans_name_unique` (`name`),
  ADD KEY `retirement_plans_user_id_foreign` (`user_id`);

--
-- Indexes for table `revenues`
--
ALTER TABLE `revenues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `revenue_sources`
--
ALTER TABLE `revenue_sources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `revenue_sources_name_unique` (`name`),
  ADD UNIQUE KEY `revenue_sources_slug_unique` (`slug`);

--
-- Indexes for table `risks`
--
ALTER TABLE `risks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `risk_mitigations`
--
ALTER TABLE `risk_mitigations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_user_role_id_foreign` (`role_id`),
  ADD KEY `role_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `sage_transaction_types`
--
ALTER TABLE `sage_transaction_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sage_transaction_types_slug_unique` (`slug`);

--
-- Indexes for table `salaries`
--
ALTER TABLE `salaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_advances`
--
ALTER TABLE `salary_advances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `savings`
--
ALTER TABLE `savings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `savings_name_unique` (`name`),
  ADD KEY `savings_user_id_foreign` (`user_id`);

--
-- Indexes for table `saving_goals`
--
ALTER TABLE `saving_goals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `saving_products`
--
ALTER TABLE `saving_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `saving_products_name_unique` (`name`),
  ADD KEY `saving_products_user_id_foreign` (`user_id`);

--
-- Indexes for table `saving_types`
--
ALTER TABLE `saving_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `saving_types_slug_unique` (`slug`);

--
-- Indexes for table `sectors`
--
ALTER TABLE `sectors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sectors_slug_unique` (`slug`),
  ADD KEY `sectors_user_id_foreign` (`user_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_categories_slug_unique` (`slug`);

--
-- Indexes for table `service_items`
--
ALTER TABLE `service_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `session_fees`
--
ALTER TABLE `session_fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_fees_user_id_foreign` (`user_id`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shifts_name_unique` (`name`),
  ADD UNIQUE KEY `shifts_shedule_unique` (`shedule`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `skills_user_id_foreign` (`user_id`);

--
-- Indexes for table `slide_banners`
--
ALTER TABLE `slide_banners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slide_banners_title_unique` (`title`),
  ADD UNIQUE KEY `slide_banners_slug_unique` (`slug`),
  ADD KEY `slide_banners_user_id_foreign` (`user_id`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `speakers`
--
ALTER TABLE `speakers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `speaker_categories`
--
ALTER TABLE `speaker_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `speaker_categories_slug_unique` (`slug`);

--
-- Indexes for table `sponsors`
--
ALTER TABLE `sponsors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sponsorship_categories`
--
ALTER TABLE `sponsorship_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sponsorship_categories_slug_unique` (`slug`);

--
-- Indexes for table `sponsorship_packages`
--
ALTER TABLE `sponsorship_packages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sponsorship_packages_user_id_foreign` (`user_id`);

--
-- Indexes for table `sponsor_categories`
--
ALTER TABLE `sponsor_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sponsor_categories_slug_unique` (`slug`);

--
-- Indexes for table `sponsor_types`
--
ALTER TABLE `sponsor_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sponsor_types_slug_unique` (`slug`);

--
-- Indexes for table `stakeholders`
--
ALTER TABLE `stakeholders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stakeholders_slug_unique` (`slug`);

--
-- Indexes for table `stakeholder_categories`
--
ALTER TABLE `stakeholder_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stakeholder_categories_slug_unique` (`slug`);

--
-- Indexes for table `stakeholder_concerns`
--
ALTER TABLE `stakeholder_concerns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stakeholder_expectations`
--
ALTER TABLE `stakeholder_expectations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stakeholder_mappings`
--
ALTER TABLE `stakeholder_mappings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stakeholder_mappings_slug_unique` (`slug`);

--
-- Indexes for table `standards`
--
ALTER TABLE `standards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `standards_slug_unique` (`slug`),
  ADD KEY `standards_user_id_foreign` (`user_id`);

--
-- Indexes for table `standard_types`
--
ALTER TABLE `standard_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `standard_types_slug_unique` (`slug`),
  ADD KEY `standard_types_user_id_foreign` (`user_id`);

--
-- Indexes for table `startups`
--
ALTER TABLE `startups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `startup_categories`
--
ALTER TABLE `startup_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `startup_categories_slug_unique` (`slug`);

--
-- Indexes for table `strategic_goals`
--
ALTER TABLE `strategic_goals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `strategic_objectives`
--
ALTER TABLE `strategic_objectives`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `strategic_plans`
--
ALTER TABLE `strategic_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `streets`
--
ALTER TABLE `streets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `streets_name_unique` (`name`),
  ADD UNIQUE KEY `streets_slug_unique` (`slug`),
  ADD KEY `streets_user_id_foreign` (`user_id`),
  ADD KEY `streets_town_id_foreign` (`town_id`),
  ADD KEY `streets_city_id_foreign` (`city_id`);

--
-- Indexes for table `sub_catchments`
--
ALTER TABLE `sub_catchments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_catchments_name_unique` (`name`),
  ADD UNIQUE KEY `sub_catchments_slug_unique` (`slug`),
  ADD UNIQUE KEY `sub_catchments_description_unique` (`description`) USING HASH,
  ADD KEY `sub_catchments_catchment_id_foreign` (`catchment_id`);

--
-- Indexes for table `sub_folders`
--
ALTER TABLE `sub_folders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_folders_slug_unique` (`slug`);

--
-- Indexes for table `sub_goals`
--
ALTER TABLE `sub_goals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_goals_user_id_foreign` (`user_id`),
  ADD KEY `sub_goals_goal_id_foreign` (`goal_id`);

--
-- Indexes for table `sub_industries`
--
ALTER TABLE `sub_industries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_industries_slug_unique` (`slug`),
  ADD KEY `sub_industries_user_id_foreign` (`user_id`),
  ADD KEY `sub_industries_industry_id_foreign` (`industry_id`);

--
-- Indexes for table `sub_partners`
--
ALTER TABLE `sub_partners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_programmes`
--
ALTER TABLE `sub_programmes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_programmes_name_unique` (`name`),
  ADD UNIQUE KEY `sub_programmes_slug_unique` (`slug`),
  ADD KEY `sub_programmes_user_id_foreign` (`user_id`),
  ADD KEY `sub_programmes_programme_id_foreign` (`programme_id`);

--
-- Indexes for table `sub_sectors`
--
ALTER TABLE `sub_sectors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_sectors_slug_unique` (`slug`),
  ADD KEY `sub_sectors_user_id_foreign` (`user_id`),
  ADD KEY `sub_sectors_sector_id_foreign` (`sector_id`);

--
-- Indexes for table `sub_skills`
--
ALTER TABLE `sub_skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_skills_user_id_foreign` (`user_id`),
  ADD KEY `sub_skills_skill_id_foreign` (`skill_id`);

--
-- Indexes for table `sub_tasks`
--
ALTER TABLE `sub_tasks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_tasks_name_unique` (`name`),
  ADD UNIQUE KEY `sub_tasks_slug_unique` (`slug`),
  ADD KEY `sub_tasks_user_id_foreign` (`user_id`),
  ADD KEY `sub_tasks_task_id_foreign` (`task_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `suppliers_slug_unique` (`slug`);

--
-- Indexes for table `supplier_categories`
--
ALTER TABLE `supplier_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `supplier_categories_name_unique` (`name`),
  ADD UNIQUE KEY `supplier_categories_slug_unique` (`slug`);

--
-- Indexes for table `supplier_types`
--
ALTER TABLE `supplier_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `supplier_types_name_unique` (`name`),
  ADD UNIQUE KEY `supplier_types_slug_unique` (`slug`);

--
-- Indexes for table `sustainable_development_goals`
--
ALTER TABLE `sustainable_development_goals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sustainable_development_goals_slug_unique` (`slug`),
  ADD KEY `sustainable_development_goals_user_id_foreign` (`user_id`);

--
-- Indexes for table `sustainable_development_goal_types`
--
ALTER TABLE `sustainable_development_goal_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sustainable_development_goal_types_slug_unique` (`slug`),
  ADD KEY `sustainable_development_goal_types_user_id_foreign` (`user_id`);

--
-- Indexes for table `s_w_o_t_s`
--
ALTER TABLE `s_w_o_t_s`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tasks_name_unique` (`name`),
  ADD UNIQUE KEY `tasks_slug_unique` (`slug`),
  ADD KEY `tasks_user_id_foreign` (`user_id`),
  ADD KEY `tasks_project_id_foreign` (`project_id`);

--
-- Indexes for table `task_attachments`
--
ALTER TABLE `task_attachments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `task_attachments_name_unique` (`name`),
  ADD UNIQUE KEY `task_attachments_slug_unique` (`slug`),
  ADD KEY `task_attachments_user_id_foreign` (`user_id`),
  ADD KEY `task_attachments_task_id_foreign` (`task_id`),
  ADD KEY `task_attachments_downloads_index` (`downloads`);

--
-- Indexes for table `task_categories`
--
ALTER TABLE `task_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `task_categories_name_unique` (`name`),
  ADD UNIQUE KEY `task_categories_slug_unique` (`slug`),
  ADD KEY `task_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `task_comments`
--
ALTER TABLE `task_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_comments_task_id_foreign` (`task_id`),
  ADD KEY `task_comments_user_id_foreign` (`user_id`);

--
-- Indexes for table `task_comment_replies`
--
ALTER TABLE `task_comment_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_comment_replies_task_comment_id_foreign` (`task_comment_id`),
  ADD KEY `task_comment_replies_user_id_foreign` (`user_id`);

--
-- Indexes for table `task_groups`
--
ALTER TABLE `task_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `task_groups_name_unique` (`name`),
  ADD UNIQUE KEY `task_groups_slug_unique` (`slug`),
  ADD KEY `task_groups_user_id_foreign` (`user_id`);

--
-- Indexes for table `task_types`
--
ALTER TABLE `task_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `task_types_name_unique` (`name`),
  ADD UNIQUE KEY `task_types_slug_unique` (`slug`),
  ADD KEY `task_types_user_id_foreign` (`user_id`),
  ADD KEY `task_types_task_group_id_foreign` (`task_group_id`),
  ADD KEY `task_types_department_id_foreign` (`department_id`);

--
-- Indexes for table `taxes`
--
ALTER TABLE `taxes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `taxes_slug_unique` (`slug`),
  ADD UNIQUE KEY `taxes_excerpt_unique` (`excerpt`) USING HASH,
  ADD UNIQUE KEY `taxes_description_unique` (`description`) USING HASH;

--
-- Indexes for table `tax_authorities`
--
ALTER TABLE `tax_authorities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tax_authorities_slug_unique` (`slug`);

--
-- Indexes for table `tax_categories`
--
ALTER TABLE `tax_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tax_categories_slug_unique` (`slug`);

--
-- Indexes for table `tax_rates`
--
ALTER TABLE `tax_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tax_rates_slug_unique` (`slug`),
  ADD UNIQUE KEY `tax_rates_excerpt_unique` (`excerpt`) USING HASH,
  ADD UNIQUE KEY `tax_rates_description_unique` (`description`) USING HASH;

--
-- Indexes for table `tax_types`
--
ALTER TABLE `tax_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tax_types_slug_unique` (`slug`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teams_user_id_foreign` (`user_id`);

--
-- Indexes for table `technologies`
--
ALTER TABLE `technologies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `technologies_slug_unique` (`slug`),
  ADD UNIQUE KEY `technologies_excerpt_unique` (`excerpt`) USING HASH,
  ADD UNIQUE KEY `technologies_description_unique` (`description`) USING HASH,
  ADD KEY `technologies_user_id_foreign` (`user_id`);

--
-- Indexes for table `technology_categories`
--
ALTER TABLE `technology_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `technology_categories_slug_unique` (`slug`),
  ADD UNIQUE KEY `technology_categories_excerpt_unique` (`excerpt`) USING HASH,
  ADD UNIQUE KEY `technology_categories_description_unique` (`description`) USING HASH;

--
-- Indexes for table `technology_types`
--
ALTER TABLE `technology_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `technology_types_slug_unique` (`slug`),
  ADD UNIQUE KEY `technology_types_excerpt_unique` (`excerpt`) USING HASH,
  ADD UNIQUE KEY `technology_types_description_unique` (`description`) USING HASH;

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `testimonials_user_id_foreign` (`user_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ticket_categories`
--
ALTER TABLE `ticket_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_categories_slug_unique` (`slug`);

--
-- Indexes for table `ticket_types`
--
ALTER TABLE `ticket_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_types_slug_unique` (`slug`);

--
-- Indexes for table `timeframes`
--
ALTER TABLE `timeframes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `timesheets`
--
ALTER TABLE `timesheets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `time_zones`
--
ALTER TABLE `time_zones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `time_zones_name_unique` (`name`),
  ADD UNIQUE KEY `time_zones_slug_unique` (`slug`);

--
-- Indexes for table `towns`
--
ALTER TABLE `towns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `towns_name_unique` (`name`),
  ADD UNIQUE KEY `towns_slug_unique` (`slug`),
  ADD KEY `towns_user_id_foreign` (`user_id`),
  ADD KEY `towns_country_id_foreign` (`country_id`),
  ADD KEY `towns_district_id_foreign` (`district_id`);

--
-- Indexes for table `training_assessments`
--
ALTER TABLE `training_assessments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_certificates`
--
ALTER TABLE `training_certificates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_certificates_employee_id_foreign` (`employee_id`);

--
-- Indexes for table `training_enrollments`
--
ALTER TABLE `training_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_enrollments_training_program_id_foreign` (`training_program_id`);

--
-- Indexes for table `training_feedback`
--
ALTER TABLE `training_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_instructors`
--
ALTER TABLE `training_instructors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_lessions`
--
ALTER TABLE `training_lessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_modules`
--
ALTER TABLE `training_modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_participants`
--
ALTER TABLE `training_participants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_programs`
--
ALTER TABLE `training_programs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_programs_user_id_foreign` (`user_id`),
  ADD KEY `training_programs_department_id_foreign` (`department_id`);

--
-- Indexes for table `training_progress`
--
ALTER TABLE `training_progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_progress_training_enrollment_id_foreign` (`training_enrollment_id`);

--
-- Indexes for table `training_resources`
--
ALTER TABLE `training_resources`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_resources_training_program_id_foreign` (`training_program_id`),
  ADD KEY `training_resources_company_id_foreign` (`company_id`),
  ADD KEY `training_resources_department_id_foreign` (`department_id`);

--
-- Indexes for table `training_surveys`
--
ALTER TABLE `training_surveys`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_surveys_user_id_foreign` (`user_id`),
  ADD KEY `training_surveys_department_id_foreign` (`department_id`);

--
-- Indexes for table `training_survey_responses`
--
ALTER TABLE `training_survey_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_survey_responses_employee_id_foreign` (`employee_id`),
  ADD KEY `training_survey_responses_training_survey_id_foreign` (`training_survey_id`);

--
-- Indexes for table `training_videos`
--
ALTER TABLE `training_videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_types`
--
ALTER TABLE `transaction_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_types_slug_unique` (`slug`);

--
-- Indexes for table `tribes`
--
ALTER TABLE `tribes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tribes_name_unique` (`name`),
  ADD UNIQUE KEY `tribes_slug_unique` (`slug`),
  ADD KEY `tribes_user_id_foreign` (`user_id`),
  ADD KEY `tribes_country_id_foreign` (`country_id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `units_slug_unique` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_nrc_number_unique` (`nrc_number`),
  ADD UNIQUE KEY `users_nhima_unique` (`nhima`),
  ADD UNIQUE KEY `users_social_security_unique` (`social_security`);

--
-- Indexes for table `value_propositions`
--
ALTER TABLE `value_propositions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `value_propositions_title_unique` (`title`),
  ADD UNIQUE KEY `value_propositions_slug_unique` (`slug`),
  ADD KEY `value_propositions_user_id_foreign` (`user_id`);

--
-- Indexes for table `value_prop_categories`
--
ALTER TABLE `value_prop_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `value_prop_categories_slug_unique` (`slug`);

--
-- Indexes for table `value_prop_types`
--
ALTER TABLE `value_prop_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `value_prop_types_slug_unique` (`slug`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vendor_categories`
--
ALTER TABLE `vendor_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_categories_name_unique` (`name`),
  ADD UNIQUE KEY `vendor_categories_slug_unique` (`slug`);

--
-- Indexes for table `vendor_types`
--
ALTER TABLE `vendor_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_types_name_unique` (`name`),
  ADD UNIQUE KEY `vendor_types_slug_unique` (`slug`);

--
-- Indexes for table `venues`
--
ALTER TABLE `venues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `venue_categories`
--
ALTER TABLE `venue_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `venue_categories_slug_unique` (`slug`);

--
-- Indexes for table `venue_types`
--
ALTER TABLE `venue_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `venue_types_slug_unique` (`slug`);

--
-- Indexes for table `villages`
--
ALTER TABLE `villages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `villages_name_unique` (`name`),
  ADD UNIQUE KEY `villages_slug_unique` (`slug`),
  ADD KEY `villages_user_id_foreign` (`user_id`),
  ADD KEY `villages_chiefdom_id_foreign` (`chiefdom_id`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `voucher_categories`
--
ALTER TABLE `voucher_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `voucher_categories_slug_unique` (`slug`);

--
-- Indexes for table `voucher_items`
--
ALTER TABLE `voucher_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wallets_name_unique` (`name`),
  ADD UNIQUE KEY `wallets_slug_unique` (`slug`),
  ADD UNIQUE KEY `wallets_number_unique` (`number`);

--
-- Indexes for table `wallet_categories`
--
ALTER TABLE `wallet_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wallet_types`
--
ALTER TABLE `wallet_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wards`
--
ALTER TABLE `wards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wards_name_unique` (`name`),
  ADD UNIQUE KEY `wards_slug_unique` (`slug`),
  ADD KEY `wards_user_id_foreign` (`user_id`),
  ADD KEY `wards_district_id_foreign` (`district_id`),
  ADD KEY `wards_constituency_id_foreign` (`constituency_id`);

--
-- Indexes for table `web_sections`
--
ALTER TABLE `web_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `web_sections_title_unique` (`title`),
  ADD UNIQUE KEY `web_sections_slug_unique` (`slug`),
  ADD KEY `web_sections_user_id_foreign` (`user_id`);

--
-- Indexes for table `web_section_items`
--
ALTER TABLE `web_section_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `web_section_items_name_unique` (`name`),
  ADD KEY `web_section_items_web_section_id_foreign` (`web_section_id`);

--
-- Indexes for table `why_us`
--
ALTER TABLE `why_us`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `why_us_title_unique` (`title`),
  ADD UNIQUE KEY `why_us_slug_unique` (`slug`),
  ADD KEY `why_us_user_id_foreign` (`user_id`);

--
-- Indexes for table `workspaces`
--
ALTER TABLE `workspaces`
  ADD PRIMARY KEY (`id`),
  ADD KEY `workspaces_user_id_foreign` (`user_id`);

--
-- Indexes for table `work_hours`
--
ALTER TABLE `work_hours`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `zed_industries`
--
ALTER TABLE `zed_industries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `zed_industries_slug_unique` (`slug`),
  ADD KEY `zed_industries_user_id_foreign` (`user_id`);

--
-- Indexes for table `zones`
--
ALTER TABLE `zones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `zones_name_unique` (`name`),
  ADD UNIQUE KEY `zones_slug_unique` (`slug`),
  ADD KEY `zones_user_id_foreign` (`user_id`),
  ADD KEY `zones_district_id_foreign` (`district_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_categories`
--
ALTER TABLE `post_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_comments`
--
ALTER TABLE `post_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_comment_replies`
--
ALTER TABLE `post_comment_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_likes`
--
ALTER TABLE `post_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_tag`
--
ALTER TABLE `post_tag`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_tags`
--
ALTER TABLE `post_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_types`
--
ALTER TABLE `post_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_user`
--
ALTER TABLE `post_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `previous_works`
--
ALTER TABLE `previous_works`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_types`
--
ALTER TABLE `product_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `programmes`
--
ALTER TABLE `programmes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programme_categories`
--
ALTER TABLE `programme_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programme_goals`
--
ALTER TABLE `programme_goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programme_key_results`
--
ALTER TABLE `programme_key_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programme_objectives`
--
ALTER TABLE `programme_objectives`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programme_output_indicators`
--
ALTER TABLE `programme_output_indicators`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programme_targets`
--
ALTER TABLE `programme_targets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programme_types`
--
ALTER TABLE `programme_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `project_attachments`
--
ALTER TABLE `project_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_budgets`
--
ALTER TABLE `project_budgets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_budget_categories`
--
ALTER TABLE `project_budget_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_budget_transactions`
--
ALTER TABLE `project_budget_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_categories`
--
ALTER TABLE `project_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `project_challenges`
--
ALTER TABLE `project_challenges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_change_requests`
--
ALTER TABLE `project_change_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_comments`
--
ALTER TABLE `project_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_comment_replies`
--
ALTER TABLE `project_comment_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_deliverables`
--
ALTER TABLE `project_deliverables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_groups`
--
ALTER TABLE `project_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_images`
--
ALTER TABLE `project_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_milestones`
--
ALTER TABLE `project_milestones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_requirements`
--
ALTER TABLE `project_requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_resources`
--
ALTER TABLE `project_resources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_risks`
--
ALTER TABLE `project_risks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_stakeholders`
--
ALTER TABLE `project_stakeholders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_tag`
--
ALTER TABLE `project_tag`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_tags`
--
ALTER TABLE `project_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_teams`
--
ALTER TABLE `project_teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_types`
--
ALTER TABLE `project_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `provinces`
--
ALTER TABLE `provinces`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_requisitions`
--
ALTER TABLE `purchase_requisitions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_requisition_items`
--
ALTER TABLE `purchase_requisition_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `p_e_s_t_e_l_negative_factors`
--
ALTER TABLE `p_e_s_t_e_l_negative_factors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `p_e_s_t_e_l_positive_factors`
--
ALTER TABLE `p_e_s_t_e_l_positive_factors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `p_e_s_t_e_l_s`
--
ALTER TABLE `p_e_s_t_e_l_s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotation_categories`
--
ALTER TABLE `quotation_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotation_items`
--
ALTER TABLE `quotation_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `references`
--
ALTER TABLE `references`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `regulations`
--
ALTER TABLE `regulations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `regulators`
--
ALTER TABLE `regulators`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `regulatory_categories`
--
ALTER TABLE `regulatory_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `regulatory_requirements`
--
ALTER TABLE `regulatory_requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `regulatory_types`
--
ALTER TABLE `regulatory_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `retirement_categories`
--
ALTER TABLE `retirement_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `retirement_plans`
--
ALTER TABLE `retirement_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `revenues`
--
ALTER TABLE `revenues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `revenue_sources`
--
ALTER TABLE `revenue_sources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `risks`
--
ALTER TABLE `risks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `risk_mitigations`
--
ALTER TABLE `risk_mitigations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `role_user`
--
ALTER TABLE `role_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `sage_transaction_types`
--
ALTER TABLE `sage_transaction_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `salaries`
--
ALTER TABLE `salaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `salary_advances`
--
ALTER TABLE `salary_advances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_orders`
--
ALTER TABLE `sales_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `savings`
--
ALTER TABLE `savings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `saving_goals`
--
ALTER TABLE `saving_goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `saving_products`
--
ALTER TABLE `saving_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `saving_types`
--
ALTER TABLE `saving_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sectors`
--
ALTER TABLE `sectors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_items`
--
ALTER TABLE `service_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `session_fees`
--
ALTER TABLE `session_fees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `slide_banners`
--
ALTER TABLE `slide_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `speakers`
--
ALTER TABLE `speakers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `speaker_categories`
--
ALTER TABLE `speaker_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sponsors`
--
ALTER TABLE `sponsors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sponsorship_categories`
--
ALTER TABLE `sponsorship_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sponsorship_packages`
--
ALTER TABLE `sponsorship_packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sponsor_categories`
--
ALTER TABLE `sponsor_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sponsor_types`
--
ALTER TABLE `sponsor_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stakeholders`
--
ALTER TABLE `stakeholders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `stakeholder_categories`
--
ALTER TABLE `stakeholder_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `stakeholder_concerns`
--
ALTER TABLE `stakeholder_concerns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stakeholder_expectations`
--
ALTER TABLE `stakeholder_expectations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `stakeholder_mappings`
--
ALTER TABLE `stakeholder_mappings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `standards`
--
ALTER TABLE `standards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `standard_types`
--
ALTER TABLE `standard_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `startups`
--
ALTER TABLE `startups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `startup_categories`
--
ALTER TABLE `startup_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `strategic_goals`
--
ALTER TABLE `strategic_goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `strategic_objectives`
--
ALTER TABLE `strategic_objectives`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `strategic_plans`
--
ALTER TABLE `strategic_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `streets`
--
ALTER TABLE `streets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_catchments`
--
ALTER TABLE `sub_catchments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_folders`
--
ALTER TABLE `sub_folders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_goals`
--
ALTER TABLE `sub_goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_industries`
--
ALTER TABLE `sub_industries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_partners`
--
ALTER TABLE `sub_partners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_programmes`
--
ALTER TABLE `sub_programmes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_sectors`
--
ALTER TABLE `sub_sectors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_skills`
--
ALTER TABLE `sub_skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `sub_tasks`
--
ALTER TABLE `sub_tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_categories`
--
ALTER TABLE `supplier_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_types`
--
ALTER TABLE `supplier_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sustainable_development_goals`
--
ALTER TABLE `sustainable_development_goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sustainable_development_goal_types`
--
ALTER TABLE `sustainable_development_goal_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `s_w_o_t_s`
--
ALTER TABLE `s_w_o_t_s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `task_attachments`
--
ALTER TABLE `task_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `task_categories`
--
ALTER TABLE `task_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `task_comments`
--
ALTER TABLE `task_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `task_comment_replies`
--
ALTER TABLE `task_comment_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `task_groups`
--
ALTER TABLE `task_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `task_types`
--
ALTER TABLE `task_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `taxes`
--
ALTER TABLE `taxes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tax_authorities`
--
ALTER TABLE `tax_authorities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tax_categories`
--
ALTER TABLE `tax_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tax_rates`
--
ALTER TABLE `tax_rates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tax_types`
--
ALTER TABLE `tax_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `technologies`
--
ALTER TABLE `technologies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `technology_categories`
--
ALTER TABLE `technology_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `technology_types`
--
ALTER TABLE `technology_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ticket_categories`
--
ALTER TABLE `ticket_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ticket_types`
--
ALTER TABLE `ticket_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `timeframes`
--
ALTER TABLE `timeframes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `timesheets`
--
ALTER TABLE `timesheets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `time_zones`
--
ALTER TABLE `time_zones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `towns`
--
ALTER TABLE `towns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_assessments`
--
ALTER TABLE `training_assessments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_certificates`
--
ALTER TABLE `training_certificates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_enrollments`
--
ALTER TABLE `training_enrollments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_feedback`
--
ALTER TABLE `training_feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_instructors`
--
ALTER TABLE `training_instructors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_lessions`
--
ALTER TABLE `training_lessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_modules`
--
ALTER TABLE `training_modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_participants`
--
ALTER TABLE `training_participants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_programs`
--
ALTER TABLE `training_programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_progress`
--
ALTER TABLE `training_progress`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_resources`
--
ALTER TABLE `training_resources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_surveys`
--
ALTER TABLE `training_surveys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_survey_responses`
--
ALTER TABLE `training_survey_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_videos`
--
ALTER TABLE `training_videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction_types`
--
ALTER TABLE `transaction_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tribes`
--
ALTER TABLE `tribes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `value_propositions`
--
ALTER TABLE `value_propositions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `value_prop_categories`
--
ALTER TABLE `value_prop_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `value_prop_types`
--
ALTER TABLE `value_prop_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendor_categories`
--
ALTER TABLE `vendor_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendor_types`
--
ALTER TABLE `vendor_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `venues`
--
ALTER TABLE `venues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `venue_categories`
--
ALTER TABLE `venue_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `venue_types`
--
ALTER TABLE `venue_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `villages`
--
ALTER TABLE `villages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `voucher_categories`
--
ALTER TABLE `voucher_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `voucher_items`
--
ALTER TABLE `voucher_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wallet_categories`
--
ALTER TABLE `wallet_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wallet_types`
--
ALTER TABLE `wallet_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wards`
--
ALTER TABLE `wards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `web_sections`
--
ALTER TABLE `web_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `web_section_items`
--
ALTER TABLE `web_section_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `why_us`
--
ALTER TABLE `why_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `workspaces`
--
ALTER TABLE `workspaces`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `work_hours`
--
ALTER TABLE `work_hours`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `zed_industries`
--
ALTER TABLE `zed_industries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `zones`
--
ALTER TABLE `zones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_categories`
--
ALTER TABLE `post_categories`
  ADD CONSTRAINT `post_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_comments`
--
ALTER TABLE `post_comments`
  ADD CONSTRAINT `post_comments_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_comment_replies`
--
ALTER TABLE `post_comment_replies`
  ADD CONSTRAINT `post_comment_replies_post_comment_id_foreign` FOREIGN KEY (`post_comment_id`) REFERENCES `post_comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_comment_replies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_likes`
--
ALTER TABLE `post_likes`
  ADD CONSTRAINT `post_likes_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_tag`
--
ALTER TABLE `post_tag`
  ADD CONSTRAINT `post_tag_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_tag_post_tag_id_foreign` FOREIGN KEY (`post_tag_id`) REFERENCES `post_tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_tags`
--
ALTER TABLE `post_tags`
  ADD CONSTRAINT `post_tags_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_types`
--
ALTER TABLE `post_types`
  ADD CONSTRAINT `post_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_user`
--
ALTER TABLE `post_user`
  ADD CONSTRAINT `post_user_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programmes`
--
ALTER TABLE `programmes`
  ADD CONSTRAINT `programmes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programme_categories`
--
ALTER TABLE `programme_categories`
  ADD CONSTRAINT `programme_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programme_targets`
--
ALTER TABLE `programme_targets`
  ADD CONSTRAINT `programme_targets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programme_types`
--
ALTER TABLE `programme_types`
  ADD CONSTRAINT `programme_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `project_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `projects_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_attachments`
--
ALTER TABLE `project_attachments`
  ADD CONSTRAINT `project_attachments_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_attachments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_budgets`
--
ALTER TABLE `project_budgets`
  ADD CONSTRAINT `project_budgets_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_budgets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_categories`
--
ALTER TABLE `project_categories`
  ADD CONSTRAINT `project_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_challenges`
--
ALTER TABLE `project_challenges`
  ADD CONSTRAINT `project_challenges_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_challenges_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_change_requests`
--
ALTER TABLE `project_change_requests`
  ADD CONSTRAINT `project_change_requests_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_change_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_comments`
--
ALTER TABLE `project_comments`
  ADD CONSTRAINT `project_comments_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_comment_replies`
--
ALTER TABLE `project_comment_replies`
  ADD CONSTRAINT `project_comment_replies_project_comment_id_foreign` FOREIGN KEY (`project_comment_id`) REFERENCES `project_comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_comment_replies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_deliverables`
--
ALTER TABLE `project_deliverables`
  ADD CONSTRAINT `project_deliverables_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_deliverables_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_groups`
--
ALTER TABLE `project_groups`
  ADD CONSTRAINT `project_groups_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_milestones`
--
ALTER TABLE `project_milestones`
  ADD CONSTRAINT `project_milestones_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_milestones_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_requirements`
--
ALTER TABLE `project_requirements`
  ADD CONSTRAINT `project_requirements_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_requirements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_resources`
--
ALTER TABLE `project_resources`
  ADD CONSTRAINT `project_resources_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_resources_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_risks`
--
ALTER TABLE `project_risks`
  ADD CONSTRAINT `project_risks_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_risks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_stakeholders`
--
ALTER TABLE `project_stakeholders`
  ADD CONSTRAINT `project_stakeholders_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_stakeholders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_tag`
--
ALTER TABLE `project_tag`
  ADD CONSTRAINT `project_tag_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_tag_project_tag_id_foreign` FOREIGN KEY (`project_tag_id`) REFERENCES `project_tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_tags`
--
ALTER TABLE `project_tags`
  ADD CONSTRAINT `project_tags_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_teams`
--
ALTER TABLE `project_teams`
  ADD CONSTRAINT `project_teams_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_teams_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_types`
--
ALTER TABLE `project_types`
  ADD CONSTRAINT `project_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `provinces`
--
ALTER TABLE `provinces`
  ADD CONSTRAINT `provinces_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `references`
--
ALTER TABLE `references`
  ADD CONSTRAINT `references_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `retirement_plans`
--
ALTER TABLE `retirement_plans`
  ADD CONSTRAINT `retirement_plans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_user`
--
ALTER TABLE `role_user`
  ADD CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `savings`
--
ALTER TABLE `savings`
  ADD CONSTRAINT `savings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `saving_products`
--
ALTER TABLE `saving_products`
  ADD CONSTRAINT `saving_products_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sectors`
--
ALTER TABLE `sectors`
  ADD CONSTRAINT `sectors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `session_fees`
--
ALTER TABLE `session_fees`
  ADD CONSTRAINT `session_fees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `skills_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `slide_banners`
--
ALTER TABLE `slide_banners`
  ADD CONSTRAINT `slide_banners_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sponsorship_packages`
--
ALTER TABLE `sponsorship_packages`
  ADD CONSTRAINT `sponsorship_packages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `standards`
--
ALTER TABLE `standards`
  ADD CONSTRAINT `standards_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `standard_types`
--
ALTER TABLE `standard_types`
  ADD CONSTRAINT `standard_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `streets`
--
ALTER TABLE `streets`
  ADD CONSTRAINT `streets_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `streets_town_id_foreign` FOREIGN KEY (`town_id`) REFERENCES `towns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `streets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_catchments`
--
ALTER TABLE `sub_catchments`
  ADD CONSTRAINT `sub_catchments_catchment_id_foreign` FOREIGN KEY (`catchment_id`) REFERENCES `catchments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_goals`
--
ALTER TABLE `sub_goals`
  ADD CONSTRAINT `sub_goals_goal_id_foreign` FOREIGN KEY (`goal_id`) REFERENCES `goals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sub_goals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_industries`
--
ALTER TABLE `sub_industries`
  ADD CONSTRAINT `sub_industries_industry_id_foreign` FOREIGN KEY (`industry_id`) REFERENCES `industries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sub_industries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_programmes`
--
ALTER TABLE `sub_programmes`
  ADD CONSTRAINT `sub_programmes_programme_id_foreign` FOREIGN KEY (`programme_id`) REFERENCES `programmes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sub_programmes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_sectors`
--
ALTER TABLE `sub_sectors`
  ADD CONSTRAINT `sub_sectors_sector_id_foreign` FOREIGN KEY (`sector_id`) REFERENCES `sectors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sub_sectors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_skills`
--
ALTER TABLE `sub_skills`
  ADD CONSTRAINT `sub_skills_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sub_skills_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_tasks`
--
ALTER TABLE `sub_tasks`
  ADD CONSTRAINT `sub_tasks_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sub_tasks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sustainable_development_goals`
--
ALTER TABLE `sustainable_development_goals`
  ADD CONSTRAINT `sustainable_development_goals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sustainable_development_goal_types`
--
ALTER TABLE `sustainable_development_goal_types`
  ADD CONSTRAINT `sustainable_development_goal_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `task_attachments`
--
ALTER TABLE `task_attachments`
  ADD CONSTRAINT `task_attachments_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_attachments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `task_categories`
--
ALTER TABLE `task_categories`
  ADD CONSTRAINT `task_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `task_comments`
--
ALTER TABLE `task_comments`
  ADD CONSTRAINT `task_comments_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `task_comment_replies`
--
ALTER TABLE `task_comment_replies`
  ADD CONSTRAINT `task_comment_replies_task_comment_id_foreign` FOREIGN KEY (`task_comment_id`) REFERENCES `task_comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_comment_replies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `task_groups`
--
ALTER TABLE `task_groups`
  ADD CONSTRAINT `task_groups_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `task_types`
--
ALTER TABLE `task_types`
  ADD CONSTRAINT `task_types_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_types_task_group_id_foreign` FOREIGN KEY (`task_group_id`) REFERENCES `task_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `technologies`
--
ALTER TABLE `technologies`
  ADD CONSTRAINT `technologies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `towns`
--
ALTER TABLE `towns`
  ADD CONSTRAINT `towns_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `towns_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `towns_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `training_certificates`
--
ALTER TABLE `training_certificates`
  ADD CONSTRAINT `training_certificates_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `training_enrollments`
--
ALTER TABLE `training_enrollments`
  ADD CONSTRAINT `training_enrollments_training_program_id_foreign` FOREIGN KEY (`training_program_id`) REFERENCES `training_programs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `training_programs`
--
ALTER TABLE `training_programs`
  ADD CONSTRAINT `training_programs_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `training_programs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `training_progress`
--
ALTER TABLE `training_progress`
  ADD CONSTRAINT `training_progress_training_enrollment_id_foreign` FOREIGN KEY (`training_enrollment_id`) REFERENCES `training_enrollments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `training_resources`
--
ALTER TABLE `training_resources`
  ADD CONSTRAINT `training_resources_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `training_resources_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `training_resources_training_program_id_foreign` FOREIGN KEY (`training_program_id`) REFERENCES `training_programs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `training_surveys`
--
ALTER TABLE `training_surveys`
  ADD CONSTRAINT `training_surveys_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `training_surveys_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `training_survey_responses`
--
ALTER TABLE `training_survey_responses`
  ADD CONSTRAINT `training_survey_responses_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `training_survey_responses_training_survey_id_foreign` FOREIGN KEY (`training_survey_id`) REFERENCES `training_surveys` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tribes`
--
ALTER TABLE `tribes`
  ADD CONSTRAINT `tribes_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tribes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `value_propositions`
--
ALTER TABLE `value_propositions`
  ADD CONSTRAINT `value_propositions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `villages`
--
ALTER TABLE `villages`
  ADD CONSTRAINT `villages_chiefdom_id_foreign` FOREIGN KEY (`chiefdom_id`) REFERENCES `chiefdoms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `villages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wards`
--
ALTER TABLE `wards`
  ADD CONSTRAINT `wards_constituency_id_foreign` FOREIGN KEY (`constituency_id`) REFERENCES `constituencies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wards_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wards_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `web_sections`
--
ALTER TABLE `web_sections`
  ADD CONSTRAINT `web_sections_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `web_section_items`
--
ALTER TABLE `web_section_items`
  ADD CONSTRAINT `web_section_items_web_section_id_foreign` FOREIGN KEY (`web_section_id`) REFERENCES `web_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `why_us`
--
ALTER TABLE `why_us`
  ADD CONSTRAINT `why_us_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workspaces`
--
ALTER TABLE `workspaces`
  ADD CONSTRAINT `workspaces_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `zed_industries`
--
ALTER TABLE `zed_industries`
  ADD CONSTRAINT `zed_industries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `zones`
--
ALTER TABLE `zones`
  ADD CONSTRAINT `zones_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `zones_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
