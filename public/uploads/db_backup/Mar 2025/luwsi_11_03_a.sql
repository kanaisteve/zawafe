-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 11, 2025 at 06:49 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `luwsi`
--

-- --------------------------------------------------------

--
-- Table structure for table `abbreviations`
--

CREATE TABLE `abbreviations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doc_type` varchar(255) DEFAULT NULL,
  `period` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `initial` varchar(255) DEFAULT NULL,
  `meaning` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `abbreviations`
--

INSERT INTO `abbreviations` (`id`, `doc_type`, `period`, `slug`, `initial`, `meaning`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Strategic Plan', '2021-2025', 'afdb', 'AfDB', 'Africa Development Bank', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 'Strategic Plan', '2021-2025', 'afur', 'AFUR', 'African Forum for Utility Regulators', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 'Strategic Plan', '2021-2025', 'agm', 'AGM', 'Annual General Meeting', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 'Strategic Plan', '2021-2025', 'bmgf', 'BMGF', 'Bill & Melinda Gates Foundation', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 'Strategic Plan', '2021-2025', 'cbu', 'CBU', 'Copperbelt University', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 'Strategic Plan', '2021-2025', 'ccpc', 'CCPC', 'Consumer Competition and Protection Commission', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, 'Strategic Plan', '2021-2025', 'cps', 'CP’s', 'Cooperating Partners', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(8, 'Strategic Plan', '2021-2025', 'cus', 'CUs', 'Commercial Utilities', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(9, 'Strategic Plan', '2021-2025', 'dcl', 'DCL', 'Dynamic Concepts Ltd', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(10, 'Strategic Plan', '2021-2025', 'erb', 'ERB', 'Energy Regulation Board', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(11, 'Strategic Plan', '2021-2025', 'esawas', 'ESAWAS', 'Eastern and Southern Africa Water and Sanitation', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(12, '2021-2025', NULL, 'fsm', 'FSM', 'Energy Regulation Board', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(13, 'Strategic Plan', '2021-2025', 'giz', 'GIZ', 'German International Agency', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(14, 'Strategic Plan', '2021-2025', 'grz', 'GRZ', 'Government of Republic of Zambia', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(15, 'Strategic Plan', '2021-2025', 'ict', 'ICT', 'Information, Communication Technology', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(16, 'Strategic Plan', '2021-2025', 'jica', 'JICA', 'Japan International Cooperation Agency', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(17, 'Strategic Plan', '2021-2025', 'kpis', 'KPIs', 'Key Performance Indicators', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(18, 'Strategic Plan', '2021-2025', 'la', 'LA', 'Local Authority', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(19, 'Strategic Plan', '2021-2025', 'la', 'LA', 'Local Authority', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(20, 'Strategic Plan', '2021-2025', 'me', 'M&E', 'Monitoring and Evaluation', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(21, 'Strategic Plan', '2021-2025', 'mis', 'MIS', 'Management Information System', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(22, 'Strategic Plan', '2021-2025', 'mlg', 'MLG', 'Ministry of Local Government', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(23, 'Strategic Plan', '2021-2025', 'mof', 'MOF', 'Ministry of Finance', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(24, 'Strategic Plan', '2021-2025', 'moh', 'MOH', 'Ministry of Health', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(25, 'Strategic Plan', '2021-2025', 'mol', 'MOL', 'Ministry of Lands', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(26, 'Strategic Plan', '2021-2025', 'mous', 'MoUs', 'Memorandum of Understanding', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(27, 'Strategic Plan', '2021-2025', 'mwdsep', 'MWDSEP', 'Ministry of Water Development, Sanitation and Environmental Protection', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(28, 'Strategic Plan', '2021-2025', 'na', 'N/A', 'Not Applicable', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(29, 'Strategic Plan', '2021-2025', 'ndp', 'NDP', 'National Development Plan', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(30, 'Strategic Plan', '2021-2025', 'nrdc', 'NRDC', 'Natural Resource Development College', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(31, 'Strategic Plan', '2021-2025', 'nwasco', 'NWASCO', 'National Water Supply and Sanitation Council', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(32, 'Strategic Plan', '2021-2025', 'odf', 'ODF', 'Open Defecation Free', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(33, 'Strategic Plan', '2021-2025', 'oss', 'OSS', 'On-Site Sanitation', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(34, 'Strategic Plan', '2021-2025', 'pestel', 'PESTEL', 'Political, Economic, Social, Technological, Environmental and Legal', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(35, 'Strategic Plan', '2021-2025', 'rd', 'R&D', 'Research and Development', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(36, 'Strategic Plan', '2021-2025', 'rwss', 'RWSS', 'Rural Water Supply Sanitation', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(37, 'Strategic Plan', '2021-2025', 'sdg', 'SDG', 'Sustainable Development Goal', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(38, 'Strategic Plan', '2021-2025', 'sla', 'SLA', 'Service Level Agreement', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(39, 'Strategic Plan', '2021-2025', 'slg', 'SLG', 'Service Level Guarantee', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(40, 'Strategic Plan', '2021-2025', 'snv', 'SNV', 'Netherlands Development Organisation', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(41, 'Strategic Plan', '2021-2025', 'sos', 'SOs', 'Strategic Objectives', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(42, 'Strategic Plan', '2021-2025', 'sp', 'SP', 'Strategic Plan', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(43, 'Strategic Plan', '2021-2025', 'swot', 'SWOT', 'Strengths, Weaknesses, Opportunities and Threats', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(44, 'Strategic Plan', '2021-2025', 'unicef', 'UNICEF', 'The United Nations Children’s Fund', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(45, 'Strategic Plan', '2021-2025', 'unza', 'UNZA', 'University of Zambia', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(46, 'Strategic Plan', '2021-2025', 'warma', 'WARMA', 'Water Resources Management Authority', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(47, 'Strategic Plan', '2021-2025', 'wss', 'WSS', 'Water Supply and Sanitation', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(48, 'Strategic Plan', '2021-2025', 'wq', 'WQ', 'Water Quality', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(49, 'Strategic Plan', '2021-2025', 'zabs', 'ZABS', 'Zambia Bureau of Standards', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(50, 'Strategic Plan', '2021-2025', 'zema', 'ZEMA', 'Zambia Environmental Management Agency', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_1` varchar(255) DEFAULT NULL,
  `about_img` text DEFAULT NULL,
  `about_content` text DEFAULT NULL,
  `title_2` varchar(255) DEFAULT NULL,
  `what_we_do_img` text DEFAULT NULL,
  `what_we_do_content` text DEFAULT NULL,
  `title_3` varchar(255) DEFAULT NULL,
  `vision_img` text DEFAULT NULL,
  `vision_content` text DEFAULT NULL,
  `title_4` varchar(255) DEFAULT NULL,
  `mission_img` text DEFAULT NULL,
  `mission_content` text DEFAULT NULL,
  `title_5` varchar(255) DEFAULT NULL,
  `values_img` text DEFAULT NULL,
  `values_content` text DEFAULT NULL,
  `title_6` varchar(255) DEFAULT NULL,
  `client_img` text DEFAULT NULL,
  `client_content` text DEFAULT NULL,
  `title_7` varchar(255) DEFAULT NULL,
  `intro_img` varchar(255) DEFAULT NULL,
  `intro_content` varchar(255) DEFAULT NULL,
  `happy_clients_count` varchar(255) DEFAULT NULL,
  `projects_count` varchar(255) DEFAULT NULL,
  `hour_of_support_count` varchar(255) DEFAULT NULL,
  `hard_workers_count` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `account_type_id` bigint(20) UNSIGNED NOT NULL,
  `account_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `purpose` varchar(255) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `vendor` varchar(255) DEFAULT NULL,
  `vendor_number` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `income_percentage` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `user_id`, `account_type_id`, `account_category_id`, `name`, `slug`, `number`, `balance`, `purpose`, `company_id`, `organization_id`, `status`, `vendor`, `vendor_number`, `updated_by`, `income_percentage`, `date`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Cash', 'cash', '1001', '0.00', 'Petty Cash', NULL, NULL, 'active', NULL, '', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 1, 1, 2, 'Petty Cash', 'petty-cash', '1002', '0.00', 'Petty Cash', NULL, NULL, 'active', 'Airtel Wallet', '975651046', NULL, 50, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 1, 1, 1, 'Zamtel Wallet', 'zamtel-wallet', '1003', '0.00', 'Savings', NULL, NULL, 'active', 'Zamtel Wallet', '953337792', NULL, 10, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, 1, 1, 12, 'MTN Wallet', 'mtn-wallet', '1004', '0.00', 'Savings', NULL, NULL, 'active', 'MTN Wallet', '766195460', NULL, 10, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, 1, 1, 2, 'Absa Current Account', 'absa-current-account', '1005', '0.00', 'Wants', NULL, NULL, 'active', NULL, NULL, NULL, 20, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, 1, 1, 2, 'FNB', 'fnb', '1006', '0.00', 'Family Trust', NULL, NULL, 'active', NULL, NULL, NULL, 10, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, 1, 1, 19, 'Charity Account', 'charity-account', '1007', '0.00', 'Charity', NULL, NULL, 'active', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, 1, 1, 2, 'Airtel Wallet', 'airtel-wallet', '1008', '0.00', 'Needs', NULL, NULL, 'active', 'Airtel Wallet', '973937485', NULL, 50, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, 1, 2, 20, 'Kanaitech Account', 'kanaitech-account', '1009', '0.00', 'Business', NULL, NULL, 'active', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `account_categories`
--

CREATE TABLE `account_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `account_type_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `account_categories`
--

INSERT INTO `account_categories` (`id`, `name`, `description`, `slug`, `status`, `user_id`, `account_type_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Savings Account', 'A place to save your access funds and earn interest on it. There is no specific upper limit on the amount you can save. Banks offer several types of Savings Accounts link Joint Savings Accounts, Family Savings Accounts, Senior Citizens Savings Account, Kids Savings Account, etc.\n            ', 'savings-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 'Checking Account', 'Accountholders also enjoy a higher number of daily transactions.', 'checking-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 'Salary Account', '', 'salary-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, 'Checking Account', '', 'checking-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, 'Retirement Account', '', 'retirement-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, 'Trust Account', '', 'trust-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, 'Joint Account', '', 'joint-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, 'Child Savings Account', NULL, 'child-savings-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, 'Education Savings Account', NULL, 'education-savings-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(10, 'Health Savings Account', NULL, 'health-savings-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(11, 'Fixed Deposit Account', NULL, 'fixed-deposit-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(12, 'Investment Account', NULL, 'investment-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(13, 'Money Market Account', NULL, 'money-market-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(14, 'Certificate of Deposit Account', NULL, 'certificate-of-deposit-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(15, 'Vacation Fund Account', NULL, 'vacation-fund-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(16, 'Wedding Fund Account', NULL, 'wedding-fund-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(17, 'Prepaid Card Account', NULL, 'prepaid-card-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(18, 'Home Renovation Savings Account', NULL, 'home-renovation-savings-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(19, 'Charity Account', NULL, 'charity-account', 'draft', NULL, 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(20, 'Current Account', NULL, 'current-account', 'draft', NULL, 2, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(21, 'Asset Account', NULL, 'asset-account', 'draft', NULL, 2, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(22, 'Expense Account', NULL, 'expense-account', 'draft', NULL, 2, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(23, 'Income Account', NULL, 'income-account', 'draft', NULL, 2, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(24, 'Liabilities Account', NULL, 'liabilities-account', 'draft', NULL, 2, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(25, 'Equity Account', NULL, 'equity-account', 'draft', NULL, 2, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `account_types`
--

CREATE TABLE `account_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `account_types`
--

INSERT INTO `account_types` (`id`, `name`, `slug`, `description`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Personal', 'personal', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 'Business', 'business', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `allowances`
--

CREATE TABLE `allowances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `areas`
--

CREATE TABLE `areas` (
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

-- --------------------------------------------------------

--
-- Table structure for table `artists`
--

CREATE TABLE `artists` (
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
-- Table structure for table `artist_categories`
--

CREATE TABLE `artist_categories` (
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
-- Table structure for table `artist_types`
--

CREATE TABLE `artist_types` (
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
-- Table structure for table `assets`
--

CREATE TABLE `assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `asset_type_id` int(11) DEFAULT NULL,
  `asset_category_id` int(11) DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `assignee` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `model` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `date_of_installation` date DEFAULT NULL,
  `date_of_purchase` date DEFAULT NULL,
  `date_of_disposal` date DEFAULT NULL,
  `purchased_from` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asset_categories`
--

CREATE TABLE `asset_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `asset_type_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_categories`
--

INSERT INTO `asset_categories` (`id`, `asset_type_id`, `name`, `slug`, `description`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 7, 'Desktop', 'desktop', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 7, 'Laptop', 'laptop', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 7, 'Tablet', 'tablet', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 7, 'Phone', 'phone', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 7, 'Server', 'server', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 7, 'Router', 'router', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, 7, 'Firewall', 'firewall', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(8, 7, 'Switch', 'switch', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(9, 7, 'UPS', 'ups', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(10, 6, 'Printer', 'printer', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(11, 6, 'Scanner', 'scanner', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(12, 6, 'Mouse', 'mouse', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(13, 6, 'Keyboard', 'keyboard', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(14, 6, 'Monitor', 'monitor', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(15, 6, 'WebCam', 'webcam', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(16, 6, 'Headphone', 'headphone', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(17, 6, 'Speakers', 'speakers', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(18, 6, 'Microphone', 'microphone', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(19, 6, 'External HDD', 'external-hdd', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(20, 6, 'USB Flash Drive', 'usb-flash-drive', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `asset_depreciations`
--

CREATE TABLE `asset_depreciations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `asset_id` bigint(20) UNSIGNED NOT NULL,
  `depreciation_method_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date` date NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asset_types`
--

CREATE TABLE `asset_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_types`
--

INSERT INTO `asset_types` (`id`, `name`, `slug`, `description`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Furniture', 'furniture', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 'Equipment', 'equipment', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 'Property', 'property', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 'Vehicle', 'vehicle', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 'ICT Infrasture', 'ict-infrasture', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 'Peripherals', 'peripherals', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, 'Hardware', 'hardware', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(8, 'Software', 'software', NULL, NULL, 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `awards`
--

CREATE TABLE `awards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `year` varchar(255) DEFAULT NULL,
  `excerpt` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `doc` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `address_two` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `town_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bank_accounts`
--

CREATE TABLE `bank_accounts` (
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
-- Table structure for table `bank_statements`
--

CREATE TABLE `bank_statements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `basins`
--

CREATE TABLE `basins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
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
-- Table structure for table `benefits`
--

CREATE TABLE `benefits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `type` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `board_members`
--

CREATE TABLE `board_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `account_holder` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_branch` varchar(255) DEFAULT NULL,
  `branch_code` varchar(255) DEFAULT NULL,
  `swift_code` varchar(255) DEFAULT NULL,
  `tpin` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `board_members`
--

INSERT INTO `board_members` (`id`, `title`, `name`, `email`, `institution`, `phone`, `address`, `street`, `area`, `city`, `province`, `country`, `image`, `account_holder`, `account_number`, `bank_name`, `bank_branch`, `branch_code`, `swift_code`, `tpin`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Dr.', 'Philip Mubanga', NULL, 'Lusaka Adventist Clinic', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, NULL, 'Laurian Himwaami Haangala', NULL, 'Active Business Solutions Limited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, NULL, 'Ngoza Chilonga Munthali', NULL, 'Ministry of Local Government', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, NULL, 'Tobias Musonda', NULL, 'Ministry of Water Development, Sanitation and Environmental Protection', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, NULL, 'Luyamba Kizito Mpamba Kapembwa ', NULL, 'Competition and Consumer Protection Commission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, NULL, 'Matilda Shatunka ', NULL, 'Water and Sanitation Association', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, NULL, 'Joe H Simachela', NULL, 'Ministry of Justice', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `borrowers`
--

CREATE TABLE `borrowers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand_type_id` int(11) DEFAULT NULL,
  `brand_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brand_categories`
--

CREATE TABLE `brand_categories` (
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
-- Table structure for table `brand_types`
--

CREATE TABLE `brand_types` (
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
-- Table structure for table `budgets`
--

CREATE TABLE `budgets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `budgets`
--

INSERT INTO `budgets` (`id`, `name`, `description`, `slug`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `amount`, `balance`, `date`, `created_at`, `updated_at`) VALUES
(1, 'Budget for Feb 2022', NULL, 'budget-for-feb-2022', 'draft', 1, NULL, NULL, NULL, '5000.00', '0.00', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 'Budget for Mar 2022', NULL, 'budget-for-mar-2022', 'draft', 1, NULL, NULL, NULL, '5000.00', '0.00', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 'Budget for Apr 2022', NULL, 'budget-for-apr-2022', 'draft', 1, NULL, NULL, NULL, '5000.00', '0.00', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `budget_categories`
--

CREATE TABLE `budget_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `budget_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `budget_categories`
--

INSERT INTO `budget_categories` (`id`, `budget_id`, `name`, `description`, `slug`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `amount`, `balance`, `date`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Weekly', NULL, 'weekly', 'draft', NULL, NULL, NULL, NULL, '0.00', '0.00', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, NULL, 'Monthly', NULL, 'monthly', 'draft', NULL, NULL, NULL, NULL, '0.00', '0.00', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, NULL, 'Quaterly', NULL, 'quaterly', 'draft', NULL, NULL, NULL, NULL, '0.00', '0.00', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, NULL, '6 Month', NULL, '6-month', 'draft', NULL, NULL, NULL, NULL, '0.00', '0.00', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, NULL, 'Annually', NULL, 'annually', 'draft', NULL, NULL, NULL, NULL, '0.00', '0.00', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `budget_narratives`
--

CREATE TABLE `budget_narratives` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `budget_transactions`
--

CREATE TABLE `budget_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `budget_category_id` int(11) DEFAULT NULL,
  `budget_id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `repeat` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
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

--
-- Dumping data for table `budget_transactions`
--

INSERT INTO `budget_transactions` (`id`, `budget_category_id`, `budget_id`, `date`, `repeat`, `name`, `description`, `slug`, `debit_account`, `credit_account`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `quantity`, `amount`, `balance`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, NULL, NULL, 'House Rent', NULL, 'house-rent', NULL, NULL, 'draft', 1, NULL, NULL, NULL, '1.00', '2000.00', '0.00', '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, NULL, 1, NULL, NULL, 'Maid', NULL, 'maid', NULL, NULL, 'draft', 1, NULL, NULL, NULL, '1.00', '300.00', '0.00', '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, NULL, 1, NULL, NULL, 'Electricity', NULL, 'electricity', NULL, NULL, 'draft', 1, NULL, NULL, NULL, '1.00', '150.00', '0.00', '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, NULL, 1, NULL, NULL, 'Personal Debt (Moya)', NULL, 'personal-debt-moya', NULL, NULL, 'draft', 1, NULL, NULL, NULL, '1.00', '690.00', '0.00', '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, NULL, 1, NULL, NULL, 'Personal Debt (Lwambula)', NULL, 'personal-debt-lwambula', NULL, NULL, 'draft', 1, NULL, NULL, NULL, '1.00', '400.00', '0.00', '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, NULL, 1, NULL, NULL, 'Moya Chilangi', NULL, 'moya-chilangi', NULL, NULL, 'draft', 1, NULL, NULL, NULL, '1.00', '337.50', '0.00', '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, NULL, 1, NULL, NULL, 'Lwambula', NULL, 'lwambula', NULL, NULL, 'draft', 1, NULL, NULL, NULL, '1.00', '400.00', '0.00', '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, NULL, 1, NULL, NULL, 'Groceries', NULL, 'groceries', NULL, NULL, 'draft', 1, NULL, NULL, NULL, '1.00', '500.00', '0.00', '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, NULL, 1, NULL, NULL, 'Savings', NULL, 'savings', NULL, NULL, 'draft', 1, NULL, NULL, NULL, '1.00', '500.00', '0.00', '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `budget_types`
--

CREATE TABLE `budget_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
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
-- Table structure for table `business_cards`
--

CREATE TABLE `business_cards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `call_to_actions`
--

CREATE TABLE `call_to_actions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `btn_name` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carters`
--

CREATE TABLE `carters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carter_categories`
--

CREATE TABLE `carter_categories` (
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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `catchments`
--

CREATE TABLE `catchments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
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
-- Table structure for table `certifications`
--

CREATE TABLE `certifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `challenges`
--

CREATE TABLE `challenges` (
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
-- Table structure for table `chiefdoms`
--

CREATE TABLE `chiefdoms` (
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

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `time_zone_id` bigint(20) UNSIGNED NOT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `user_id`, `time_zone_id`, `country_id`, `name`, `slug`, `status`, `district_id`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 1, 'Lusaka', 'lusaka', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(2, 1, 1, 38, 'New York', 'new-york', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(3, 1, 1, 38, 'Washingston', 'washingston', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(4, 1, 2, 83, 'London', 'london', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(5, 1, 3, 70, 'Paris', 'paris', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(6, 1, 3, 71, 'Berlin', 'berlin', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(7, 1, 3, 75, 'Rome', 'rome', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(8, 1, 3, 81, 'Madrid', 'madrid', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(9, 1, 3, 81, 'Barcelona', 'barcelona', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(10, 1, 5, 87, 'Moscow', 'moscow', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(11, 1, 6, 54, 'Mumbai', 'mumbai', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(12, 1, 7, 52, 'Beijin', 'beijin', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(13, 1, 7, 52, 'Shanghai', 'shanghai', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(14, 1, 7, 52, 'Shenzhen', 'shenzhen', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(15, 1, 7, 52, 'Hong Kong', 'hong-kong', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(16, 1, 8, 59, 'Singapore', 'singapore', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(17, 1, 9, 53, 'Tokyo', 'tokyo', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(18, 1, 10, 92, 'Sydney', 'sydney', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(19, 1, 11, 93, 'Wellington', 'wellington', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_id` bigint(20) UNSIGNED NOT NULL,
  `company_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `company_category_id` int(11) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `address_two` text DEFAULT NULL,
  `city` text DEFAULT NULL,
  `country` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_categories`
--

CREATE TABLE `client_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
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
-- Table structure for table `collaborators`
--

CREATE TABLE `collaborators` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `organization_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collaterals`
--

CREATE TABLE `collaterals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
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
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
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
  `certified_invoicing_system` varchar(255) DEFAULT NULL,
  `zra_representative` varchar(255) DEFAULT NULL,
  `zra_representative_email` varchar(255) DEFAULT NULL,
  `zra_representative_phone_1` varchar(255) DEFAULT NULL,
  `zra_representative_phone_2` varchar(255) DEFAULT NULL,
  `efd_solution` varchar(255) DEFAULT NULL,
  `efd_accredited` varchar(255) DEFAULT NULL,
  `zra_smart_invoice` varchar(255) DEFAULT NULL,
  `boz_operator_institution` varchar(255) DEFAULT NULL,
  `month_year_of_designation` varchar(255) DEFAULT NULL,
  `boz_designation` varchar(255) DEFAULT NULL,
  `payment_system_category` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `specialties` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `company_categories`
--

CREATE TABLE `company_categories` (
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
-- Table structure for table `company_types`
--

CREATE TABLE `company_types` (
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
-- Table structure for table `compensation`
--

CREATE TABLE `compensation` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `competitors`
--

CREATE TABLE `competitors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_id` bigint(20) UNSIGNED NOT NULL,
  `company_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `company_category_id` int(11) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `address_two` text DEFAULT NULL,
  `city` text DEFAULT NULL,
  `country` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `competitor_categories`
--

CREATE TABLE `competitor_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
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
-- Table structure for table `constituencies`
--

CREATE TABLE `constituencies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `contact_category_id` int(11) DEFAULT NULL,
  `contact_type_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `fax_number` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `next_of_kin` varchar(255) DEFAULT NULL,
  `next_of_kin_number` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `contract` varchar(255) DEFAULT NULL,
  `box_number` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `town` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `user_id`, `contact_category_id`, `contact_type_id`, `name`, `first_name`, `last_name`, `mobile_number`, `telephone`, `fax_number`, `email`, `position`, `next_of_kin`, `next_of_kin_number`, `status`, `updated_by`, `company_id`, `organization_id`, `organization`, `contract`, `box_number`, `address`, `town`, `city`, `country`, `about`, `photo`, `dob`, `date`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, 'Mr. Kelvin Chitumbo', NULL, NULL, '0977 766647/0967 766647', NULL, NULL, NULL, 'Director', 'Mrs. Chitumbo', '0977 610399/840786', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 1, NULL, NULL, 'Mr. Andrew Mwansa', NULL, NULL, '0962 219859/0953 823777', NULL, NULL, NULL, 'SC', '', '', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 1, NULL, NULL, 'Mr. Peter Mutale', NULL, NULL, '0977 702013', NULL, NULL, NULL, 'CI', 'Mrs. Mutale', '0977 633186', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, 1, NULL, NULL, 'Mrs. Chola Mbilima', NULL, NULL, '0977 723853/0954 171094', NULL, NULL, NULL, 'SIFCM', 'Mr. Mbilima', '0977 826856', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, 1, NULL, NULL, 'Mr. Kasenga Hara', NULL, NULL, '0955 751982/0967 108246', NULL, NULL, NULL, 'SIT', 'Mrs. Hara', '0976 108246', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, 1, NULL, NULL, 'Mr. James Kasongo', NULL, NULL, '0978 280463', NULL, NULL, NULL, 'FCMI', 'Mr. Kasongo', '0977 245797', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, 1, NULL, NULL, 'Mrs. Mpunga Simukwai', NULL, NULL, '0979 849713', NULL, NULL, NULL, 'PRCM', '', '', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, 1, NULL, NULL, 'Mr. Chongo Chileshe', NULL, NULL, '0968 076912', NULL, NULL, NULL, 'FAM', 'Mrs. Chileshe', '0966 192711', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, 1, NULL, NULL, 'Mr. Cosam Siwale', NULL, NULL, '0977/0966 621800/0955 721800', NULL, NULL, NULL, 'ACC', 'Mrs. Siwale', '0977590081', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(10, 1, NULL, NULL, 'Mr. Lloyd Beensi', NULL, NULL, '0977 418489', NULL, NULL, NULL, 'TISA', 'Mrs. Beensi', '0975 264776', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(11, 1, NULL, NULL, 'Mr. Curtis Muleya', NULL, NULL, '0969 560859/0977 685997', NULL, NULL, NULL, 'TISA', 'Mrs. Muleya', '0965 004200/0977 476867', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(12, 1, NULL, NULL, 'Mrs. Mwila Kaseba', NULL, NULL, '0977 872358/0955 872358/0962 822358', NULL, NULL, NULL, 'EA', '', '0972 423367', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(13, 1, NULL, NULL, 'Ms. Nchimunya Mazila', NULL, NULL, '0977 403185/0955 403185/0965 403185 ', NULL, NULL, NULL, 'PO', '', '0972 423367', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(14, 1, NULL, NULL, 'Mr. Chrispin Lukwanda', NULL, NULL, '0971 591498/0955465579/0969 191371', NULL, NULL, NULL, 'RCIO', 'Mrs.  Lukwanda', '0979 279733', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(15, 1, NULL, NULL, 'Ms. Pamela Nkhowani', NULL, NULL, '0977 521395/0955 446032', NULL, NULL, NULL, 'Rec', '', '', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(16, 1, NULL, NULL, 'Mrs. Ruth Mwiinga', NULL, NULL, '0979 799583/0967 318192/0954 087176', NULL, NULL, NULL, 'CAO', 'Ms. Mwenya Sichula', '0979 513013', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(17, 1, NULL, NULL, 'Mrs. Annie Chileshe', NULL, NULL, '0966 744368/0974 343719', NULL, NULL, NULL, 'OA', 'Ms. Chanda Chileshe', '0969 173320/0976329570', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(18, 1, NULL, NULL, 'Mr. Katumbi Nyundu', NULL, NULL, '0975 283003', NULL, NULL, NULL, 'SO', 'Home', '0966 780120', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(19, 1, NULL, NULL, 'Ms. Mandamu Mayowe', NULL, NULL, '0977 484906', NULL, NULL, NULL, 'PRO', 'Mother - Ms. Rhoda Banda/Ruth Manda', '0977 623584/0976252814', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(20, 1, NULL, NULL, 'Ms. Kalusha Sakala', NULL, NULL, '0975 858920', NULL, NULL, NULL, 'OSSI', 'Mother - Mrs. Sakala', '0977 802156', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(21, 1, NULL, NULL, 'Mrs. Clara Zulu', NULL, NULL, '0977 110556', NULL, NULL, NULL, 'RWSSI', 'Home', '0962 225607', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(22, 1, NULL, NULL, 'Mr. Emmanuel Nshinga', NULL, NULL, '0977 677841/0973 313623/0963 518813', NULL, NULL, NULL, 'Driver', 'Mrs. Nshinga', '0975 600635', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(23, 1, NULL, NULL, 'Mr. Thomas Phiri', NULL, NULL, '0977 419276/0969 216449', NULL, NULL, NULL, 'Driver', '', '', NULL, NULL, NULL, 1, 'NWASCO', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(24, 1, NULL, NULL, 'Mr. Julio Tembo', NULL, NULL, '0971 742739', NULL, NULL, NULL, 'Relief Accounts Assistant', '', '', NULL, NULL, NULL, 1, 'NWASCO', 'relief', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(25, 1, NULL, NULL, 'Mr. Jackson Samba', NULL, NULL, '0977 589693', NULL, NULL, NULL, 'Relief Driver', '', '', NULL, NULL, NULL, 1, 'NWASCO', 'relief', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(26, 1, NULL, NULL, 'Ms. Cynthia Kapasa', NULL, NULL, '0974 296642/0968 959541', NULL, NULL, NULL, 'Relief OA', '', '', NULL, NULL, NULL, 1, 'NWASCO', 'relief', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(27, 1, NULL, NULL, 'Ms. Violet Tembo', NULL, NULL, '0977 622970', NULL, NULL, NULL, 'Relief OA', '', '', NULL, NULL, NULL, NULL, 'NWASCO', 'relief', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(28, 1, NULL, NULL, 'Ms. Mavis Yamfwa', NULL, NULL, '0978 575835/0965 442440', NULL, NULL, NULL, 'Cleaner', '', '', NULL, NULL, NULL, NULL, 'Twatasha Cleaners', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(29, 1, NULL, NULL, 'Ms. Fostina', NULL, NULL, '', NULL, NULL, NULL, 'Cleaner', '', '', NULL, NULL, NULL, NULL, 'Twatasha Cleaners', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(30, 1, NULL, NULL, 'Ms. Ruth Mpombanya', NULL, NULL, '0770 280 111', NULL, NULL, NULL, 'Cleaner', '', '', NULL, NULL, NULL, 1, 'Twatasha Cleaners', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(31, 1, NULL, NULL, 'Mr. Richard Mwanza', NULL, NULL, '0979 794688/0964 336260', NULL, NULL, NULL, 'Gardener', '', '', NULL, NULL, NULL, 1, 'NWASCO', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(32, 1, NULL, NULL, 'Mr. Angelo Mukupo', NULL, NULL, '0979 794688', NULL, NULL, NULL, 'Gardener', '', '', NULL, NULL, NULL, 1, 'NWASCO', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(33, 1, NULL, NULL, 'Ms. Yvonne Magawa', NULL, NULL, '0977 481277/0955 032821', NULL, NULL, NULL, '', '', '', NULL, NULL, NULL, NULL, 'ESAWAS', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(34, 1, NULL, NULL, 'Ms. Mwanika Banda', NULL, NULL, '0977 392731', NULL, NULL, NULL, '', '', '', NULL, NULL, NULL, NULL, 'ESAWAS', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(35, 1, NULL, NULL, 'Dr. Chongo Mukuzo', NULL, NULL, '0977 495560', NULL, NULL, NULL, '', '', '', NULL, NULL, NULL, NULL, 'Zambia Water Partnership', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(36, 1, NULL, NULL, 'Ms. Pherile Phiri', NULL, NULL, '0971 172151', NULL, NULL, NULL, '', '', '', NULL, NULL, NULL, NULL, 'Zambia Water Partnership', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(37, 1, NULL, NULL, 'Memory Phiri', NULL, NULL, '0974 268356', NULL, NULL, NULL, '', '', '', NULL, NULL, NULL, NULL, 'LuWSI Secretariat', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(38, 1, NULL, NULL, 'Sandra Ngozo', NULL, NULL, '0975 007122', NULL, NULL, NULL, '', '', '', NULL, NULL, NULL, NULL, 'LuWSI Secretariat', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(39, 1, NULL, NULL, 'Rosemary N\'cube', NULL, NULL, '0978 476685', NULL, NULL, NULL, '', '', '', NULL, NULL, NULL, NULL, 'SAG Secretariat', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(40, 1, NULL, NULL, 'Kanai Steve W.', NULL, NULL, '0975 651046', NULL, NULL, NULL, 'Assistant Systems Officer', '', '', NULL, NULL, NULL, NULL, 'NWASCO', 'consultant', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `contact_categories`
--

CREATE TABLE `contact_categories` (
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
-- Table structure for table `contact_types`
--

CREATE TABLE `contact_types` (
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
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `body` text DEFAULT NULL,
  `status` text NOT NULL DEFAULT 'pending',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cooperating_partners`
--

CREATE TABLE `cooperating_partners` (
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
  `photo` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cooperating_partner_categories`
--

CREATE TABLE `cooperating_partner_categories` (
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
-- Table structure for table `core_functions`
--

CREATE TABLE `core_functions` (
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

--
-- Dumping data for table `core_functions`
--

INSERT INTO `core_functions` (`id`, `name`, `slug`, `description`, `image`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Licence providers', 'licence-providers', NULL, NULL, 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 'Establish and enforce sector standards and guidelines', 'establish-and-enforce-sector-standards-and-guidelines', NULL, NULL, 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 'Advise providers on procedures for handling complaints from consumers', 'advise-providers-on-procedures-for-handling-complaints-from-consumers', NULL, NULL, 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 'Disseminate information to consumers on water supply and sanitation issues', 'disseminate-information-to-consumers-on-water-supply-and-sanitation-issues', NULL, NULL, 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 'Advise the Government on water supply and sanitation matters', 'advise-the-government-on-water-supply-and-sanitation-matters', NULL, NULL, 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 'Business', 'business', NULL, NULL, 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `core_values`
--

CREATE TABLE `core_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `concept` varchar(255) DEFAULT NULL,
  `value_proposition` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `core_values`
--

INSERT INTO `core_values` (`id`, `concept`, `value_proposition`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Integrity', 'Putting the obligations of NWASCO above one\\’s personal interests and conducting oneself in a manner that is beyond reproach', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 'Innovation', 'Taking initiative to regulate while ensuring that much is achieved amid limited resources among Licensed WSS Providers', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 'Transparency', 'Openness in the course of discharging all our functions while maintaining predictability, fairness and confidentiality', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 'Accountability', 'Being responsible to NWASCO and the public for decisions and actions taken and being open to appropriate scrutiny', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 'Respect', 'Being considerate to the needs, beliefs, opinions and rights of other staff and the general public', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 'Gallantry', 'Being brave, couragous and bold in execution of our duties', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, 'Equality', 'Promoting social inclusion by treating everyone with fairness', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(8, 'Teamwork and professionalism.', 'Promote unity of purpose, mutual respect and ethical/professional conduct at all times', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `country_region_id` bigint(20) UNSIGNED NOT NULL,
  `currency_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `flag` text DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `population` double DEFAULT NULL,
  `gdp` double DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `user_id`, `country_region_id`, `currency_id`, `name`, `slug`, `status`, `flag`, `code`, `population`, `gdp`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Zambia', 'zambia', NULL, NULL, '260', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(2, 1, 1, 32, 'Burundi', 'burundi', NULL, NULL, '257', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(3, 1, 1, 30, 'Ethiopia', 'ethiopia', NULL, NULL, '251', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(4, 1, 1, 19, 'Kenya', 'kenya', NULL, NULL, '254', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(5, 1, 1, 37, 'Madagascar', 'madagascar', NULL, NULL, '261', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(6, 1, 1, 24, 'Malawi', 'malawi', NULL, NULL, '265', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(7, 1, 1, 34, 'Mozambique', 'mozambique', NULL, NULL, '258', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(8, 1, 1, 29, 'Rwanda', 'rwanda', NULL, NULL, '250', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(9, 1, 1, 20, 'Tanzania', 'tanzania', NULL, NULL, '255', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(10, 1, 1, 21, 'Uganda', 'uganda', NULL, NULL, '256', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(11, 1, 1, 25, 'Zimbabwe', 'zimbabwe', NULL, NULL, '263', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(12, 1, 1, NULL, 'Ivory Coast', 'ivory-coast', NULL, NULL, '225', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(13, 1, 1, 62, 'Ghana', 'ghana', NULL, NULL, '233', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(14, 1, 1, 28, 'Nigera', 'nigera', NULL, NULL, '234', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(15, 1, 1, 35, 'Senegal', 'senegal', NULL, NULL, '221', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(16, 1, 1, 22, 'Angola', 'angola', NULL, NULL, '244', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(17, 1, 1, 35, 'Cameroon', 'cameron', NULL, NULL, '237', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(18, 1, 1, 35, 'Congo', 'congo', NULL, NULL, '242', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(19, 1, 1, 36, 'Congo DR', 'congo-dr', NULL, NULL, '243', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(20, 1, 1, 63, 'Algeria', 'algeria', NULL, NULL, '213', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(21, 1, 1, 30, 'Egypt', 'egypt', NULL, NULL, '20', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(22, 1, 1, NULL, 'Sudan', 'sudan', NULL, NULL, '249', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(23, 1, 1, 33, 'South Sudan', 'south-sudan', NULL, NULL, '211', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(24, 1, 1, 23, 'Botswana', 'botswana', NULL, NULL, '267', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(25, 1, 1, NULL, 'Lesotho', 'lesotho', NULL, NULL, '266', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(26, 1, 1, 26, 'Namibia', 'namibia', NULL, NULL, '264', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(27, 1, 1, 27, 'South Africa', 'south-africa', NULL, NULL, '27', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(28, 1, 1, NULL, 'Swaziland', 'swaziland', NULL, NULL, '268', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(29, 1, 2, 16, 'Cuba', 'cuba', NULL, NULL, '53', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(30, 1, 2, 42, 'Jamaica', 'jamaica', NULL, NULL, '1-876', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(31, 1, 2, NULL, 'Costa Rica', 'costa-rica', NULL, NULL, '506', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(32, 1, 2, 12, 'Mexico', 'mexico', NULL, NULL, '52', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(33, 1, 2, 18, 'Brazil', 'brazil', NULL, NULL, '55', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(34, 1, 2, 15, 'Colombia', 'colombia', NULL, NULL, '57', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(35, 1, 2, 13, 'Argentina', 'argentina', NULL, NULL, '54', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(36, 1, 2, 64, 'Peru', 'peru', NULL, NULL, '51', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(37, 1, 2, 5, 'Canada', 'canada', NULL, NULL, '1', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(38, 1, 2, 4, 'United States', 'united-states', NULL, NULL, '1', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(39, 1, 3, 54, 'Iraq', 'iraq', NULL, NULL, '964', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(40, 1, 3, 53, 'Iran', 'iran', NULL, NULL, '98', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(41, 1, 3, 55, 'Israel', 'israel', NULL, NULL, '972', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(42, 1, 3, NULL, 'Jordan', 'jordan', NULL, NULL, '962', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(43, 1, 3, 65, 'Kuwait', 'kuwait', NULL, NULL, '965', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(44, 1, 3, NULL, 'Lebanon', 'lebanon', NULL, NULL, '961', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(45, 1, 3, NULL, 'Palestine', 'palestine', NULL, NULL, '970', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(46, 1, 3, 51, 'Qatar', 'qatar', NULL, NULL, '974', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(47, 1, 3, 50, 'Saudi Arabia', 'saudi-arabia', NULL, NULL, '966', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(48, 1, 3, NULL, 'Syria', 'syria', NULL, NULL, '963', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(49, 1, 3, 52, 'United Arab Emirates', 'united-arab-emirates', NULL, NULL, '971', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(50, 1, 3, 69, 'Yamen', 'yamen', NULL, NULL, '967', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(51, 1, 4, 66, 'Afganistan', 'afganistan', NULL, NULL, '93', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(52, 1, 4, 10, 'China', 'china', NULL, NULL, '86', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(53, 1, 4, 8, 'Japan', 'japan', NULL, NULL, '81', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(54, 1, 4, NULL, 'India', '91', NULL, NULL, '261', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(55, 1, 4, 45, 'Indonesia', 'indonesia', NULL, NULL, '62', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(56, 1, 4, 43, 'Malayasia', 'malayasia', NULL, NULL, '60', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(57, 1, 4, 46, 'Pakistan', 'pakistan', NULL, NULL, '92', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(58, 1, 4, 17, 'Phillipine', 'phillipine', NULL, NULL, '63', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(59, 1, 4, 41, 'Singapore', 'singapore', NULL, NULL, '65', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(60, 1, 4, NULL, 'Taiwan', 'taiwan', NULL, NULL, '886', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(61, 1, 4, 58, 'Thailand', 'thailand', NULL, NULL, '66', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(62, 1, 4, NULL, 'Vietnam', 'vietnam', NULL, NULL, '84', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(63, 1, 5, 3, 'Austia', 'austia', NULL, NULL, '47', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(64, 1, 5, 3, 'Belgium', 'belgium', NULL, NULL, '32', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(65, 1, 5, NULL, 'Bulgaria', 'bulgaria', NULL, NULL, '359', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(66, 1, 5, 3, 'Cyprus', 'cyprus', NULL, NULL, '357', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(67, 1, 5, 39, 'Denmark', 'denmark', NULL, NULL, '45', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(68, 1, 5, 3, 'Estonia', 'estonia', NULL, NULL, '372', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(69, 1, 5, 3, 'Finland', 'finland', NULL, NULL, '358', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(70, 1, 5, 3, 'France', 'france', NULL, NULL, '33', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(71, 1, 5, 3, 'Germany', 'germany', NULL, NULL, '49', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(72, 1, 5, 3, 'Greece', 'greece', NULL, NULL, '30', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(73, 1, 5, 67, 'Hyngary', 'hyngary', NULL, NULL, '36', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(74, 1, 5, 3, 'Ireland', 'ireland', NULL, NULL, '353', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(75, 1, 5, 3, 'Italy', 'italy', NULL, NULL, '39', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(76, 1, 5, 3, 'Luxembourg', 'luxembourg', NULL, NULL, '352', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(77, 1, 5, 3, 'Netherlands', 'netherlands', NULL, NULL, '31', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(78, 1, 5, 47, 'Poland', 'poland', NULL, NULL, '48', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(79, 1, 5, 3, 'Portugal', 'portugal', NULL, NULL, '351', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(80, 1, 5, 68, 'Romania', 'romania', NULL, NULL, '40', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(81, 1, 5, 3, 'Spain', 'spain', NULL, NULL, '34', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(82, 1, 5, 11, 'Sweden', 'sweden', NULL, NULL, '46', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(83, 1, 5, 2, 'United Kingdom', 'united-kingdom', NULL, NULL, '44', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(84, 1, 6, 70, 'Croatia', 'croatia', NULL, NULL, '385', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(85, 1, 6, 71, 'Iceland', 'iceland', NULL, NULL, '', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(86, 1, 6, 38, 'Norway', 'norway', NULL, NULL, '47', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(87, 1, 6, 44, 'Russia', 'russia', NULL, NULL, '7', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(88, 1, 6, 9, 'Switzerland', 'switzerland', NULL, NULL, '41', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(89, 1, 6, 60, 'Turkey', 'turkey', NULL, NULL, '90', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(90, 1, 6, 61, 'Ukraine', 'ukraine', NULL, NULL, '380', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(91, 1, 6, 3, 'Vatican City State', 'vatican-city-state', NULL, NULL, '379', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(92, 1, 4, 6, 'Australia', 'australia', NULL, NULL, '61', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(93, 1, 4, 7, 'New Zealand', 'new-zealand', NULL, NULL, '64', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `country_language`
--

CREATE TABLE `country_language` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `language_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `country_regions`
--

CREATE TABLE `country_regions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `country_regions`
--

INSERT INTO `country_regions` (`id`, `name`, `slug`, `description`, `user_id`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Africa', 'africa', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(2, 'America', 'america', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(3, 'Middle East', 'middle-east', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(4, 'Asia', 'asia', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(5, 'European Union', 'european-union', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(6, 'Europe', 'europe', NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `country_timezone`
--

CREATE TABLE `country_timezone` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `time_zone_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `co_founders`
--

CREATE TABLE `co_founders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`id`, `name`, `slug`, `code`, `description`, `status`, `user_id`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Zambian Kwacha', 'zambian-kwacha', 'ZMW', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(2, 'Bristish Pound Sterling', 'bristish-pound-sterling', 'GBP', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(3, 'Euro', 'euro', 'Euro', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(4, 'United States Dollar', 'united-states-dollar', 'USD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(5, 'Canadian Dollar', 'canadian-dollar', 'CAD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(6, 'Australian Dollar', 'australian-dollar', 'AUD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(7, 'New Zealand Dollar', 'new-zealand-dollar', 'NZD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(8, 'Japanese Yen', 'japanese-yen', 'JPY', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(9, 'Swiss Franc', 'swiss-franc', 'CHF', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(10, 'Chinese Yuan', 'chinese-yuan', 'Yen', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(11, 'Swedish Krona', 'swedish-krona', 'SEK', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(12, 'Mexican Peso', 'mexican-peso', 'MXN', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(13, 'Argentine Peso', 'argentine-peso', 'ARS', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(14, 'Chilean Peso', 'chilean-peso', 'CLP', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(15, 'Colombia Peso', 'colombia-peso', 'COP', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(16, 'Cuba Peso', 'cuba-peso', 'CUP', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(17, 'Philippine Peso', 'philippine-peso', 'PHP', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(18, 'Brazilian Real', 'brazilian-real', 'BRL', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(19, 'Kenyan Shilling', 'kenyan-shilling', 'KES', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(20, 'Tanzanian Shilling', 'tanzanian-shilling', 'TZS', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(21, 'Uganda Shilling', 'uganda-shilling', 'UGX', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(22, 'Angolan Kwanza', 'angolan-kwanza', 'AOA', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(23, 'Botswanan Pula', 'botswanan-pula', 'BWP', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(24, 'Kwacha', 'kwacha', 'MWK', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(25, 'Zimbabwe Dollar', 'zimbabwe-dollar', 'ZWD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(26, 'Namibia Dollar', 'namibia-dollar', 'NAD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(27, 'South African Rand', 'south-african-rand', 'ZAR', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(28, 'Nigerian Naira', 'nigerian-naira', 'NGN', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(29, 'Rwanda Franc', 'rwanda-franc', 'RWD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(30, 'Egyptian Pound', 'egyptian-pound', 'EGP', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(31, 'Ethiopian Birr', 'ethiopian-birr', 'ETB', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(32, 'Burundi Franc', 'burundi-franc', 'BIF', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(33, 'South Sudanese pound', 'south-sudanese-pound', 'SSP', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(34, 'Mozambican Metical', 'mozambican-metical', 'MZM', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(35, 'CFA Franc BEAC', 'cfa-franc-beac', 'XAF', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(36, 'Franc Congolais', 'franc-congolais', 'CDF', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(37, 'Malagasy Franc', 'malagasy-franc', 'MDF', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(38, 'Norwegian Krone', 'norwegian-krone', 'NOK', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(39, 'Danish Kroner', 'danish-kroner', 'DKK', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(40, 'Hong Kong Dollar', 'hong-kong-dollar', 'HKD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(41, 'Singapore Dolla', 'singapore-dolla', 'SGD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(42, 'Jamaican Dollar', 'jamaican-dollar', 'JMD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(43, 'Malaysian Ringgit', 'malaysian-ringgit', 'MYR', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(44, 'Russian Ruble', 'russian-ruble', 'RUR', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(45, 'Indian Rupee', 'indian-rupee', 'INR', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(46, 'Pakistan Rupee', 'pakistan-rupee', 'PKR', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(47, 'Polish Zloty', 'polish-zloty', 'PLN', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(48, 'Saudi Riyal', 'saudi-riyal', 'SAR', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(49, 'Qatari Rial', 'qatari-rial', 'QAR', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(50, 'UAE Dirham', 'uae-dirham', 'AED', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(51, '	Iranian Rial', 'iranian-rial', 'IDR', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(52, 'Iraqi Dinar', 'iraqi-dinar', 'IQD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(53, 'Israel', 'new-israeli-sheqel', 'ILS', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(54, 'North Korean Won', 'north-korean-won', 'NPW', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(55, 'Won', 'won', 'Won', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(56, 'Thai Baht', 'thai-baht', 'THB', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(57, 'Tunisian Dinar', 'tunisian-dinar', 'TND', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(58, 'Yeni Türk Liras', 'yeni-turk-liras', 'TRY', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(59, 'Ukrainian Hryvnia', 'ukrainian-hryvnia', 'UAH', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(60, 'Cedi', 'cedi', 'GHC', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(61, 'Algerian Dinar', 'algerian-dinar', 'AGD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(62, 'Peruvian', 'peruvian', 'PEN', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(63, 'Kuwaiti Dinar', 'kuwaiti-dinar', 'KWD', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(64, 'Afghan Afghani', 'afghan-afghani', 'AFN', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(65, 'Forint', 'forint', 'HUF', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(66, 'Leu', 'leu', 'ROL', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(67, 'Yameni Rial', 'yameni-rial', 'YML', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(68, 'Croatian Kuna', 'croatian-kuna', 'CRC', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(69, 'Iceland Krona', 'iceland-krona', 'ISK', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_segment_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `shop_name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `account_holder` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_branch` varchar(255) DEFAULT NULL,
  `branch_code` varchar(255) DEFAULT NULL,
  `swift_code` varchar(255) DEFAULT NULL,
  `tpin` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_queries`
--

CREATE TABLE `customer_queries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `body` text DEFAULT NULL,
  `status` text NOT NULL DEFAULT 'pending',
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_segments`
--

CREATE TABLE `customer_segments` (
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
-- Table structure for table `customer_segment_categories`
--

CREATE TABLE `customer_segment_categories` (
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
-- Table structure for table `debts`
--

CREATE TABLE `debts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `debt_category_id` int(11) DEFAULT NULL,
  `debt_type_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `lender` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `rate` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `interest` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `debt_categories`
--

CREATE TABLE `debt_categories` (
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
-- Table structure for table `debt_payments`
--

CREATE TABLE `debt_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `debt_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `lender` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `rate` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `interest` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `debt_types`
--

CREATE TABLE `debt_types` (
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
-- Table structure for table `deductions`
--

CREATE TABLE `deductions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `type`, `icon`, `image`, `name`, `slug`, `excerpt`, `description`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, '', 'Finance', 'finance', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, NULL, NULL, '', 'Accounting', 'accounting', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, NULL, NULL, '', 'Compliance', 'compliance', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, NULL, NULL, '', 'Marketing', 'marketing', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, NULL, NULL, '', 'Sales', 'sales', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, NULL, NULL, '', 'Research and Development', 'research-and-development', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, NULL, NULL, '', 'IT', 'it', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(8, NULL, NULL, '', 'Procurement', 'procurement', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(9, NULL, NULL, '', 'Human Resources', 'human-resources', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(10, NULL, NULL, '', 'Customer Service', 'customer-service', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(11, NULL, NULL, '', 'Inspectorate', 'inspectorate', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(12, NULL, NULL, '', 'Legal', 'legal', '', '', 'published', 1, NULL, 1, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `department_functions`
--

CREATE TABLE `department_functions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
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
-- Table structure for table `department_resources`
--

CREATE TABLE `department_resources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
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
-- Table structure for table `depreciation_methods`
--

CREATE TABLE `depreciation_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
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
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `province_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `user_id`, `province_id`, `name`, `slug`, `status`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 'Chibombo', 'chibombo', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(2, NULL, 1, 'Chisamba', 'chisamba', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(3, NULL, 1, 'Chitambo', 'chitambo', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(4, NULL, 1, 'Kabwe', 'kabwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(5, NULL, 1, 'Kapiri Mposhi', 'kapiri-mposhi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(6, NULL, 1, 'Luano', 'luano', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(7, NULL, 1, 'Mkushi', 'mkushi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(8, NULL, 1, 'Mumbwa', 'mumbwa', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(9, NULL, 1, 'Ngabwe', 'ngabwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(10, NULL, 1, 'Serenje', 'serenje', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(11, NULL, 1, 'Shibuyunji', 'shibuyunji', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(12, NULL, 2, 'Chililabombwe', 'chililabombwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(13, NULL, 2, 'Chingola', 'chingola', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(14, NULL, 2, 'Kalulushi', 'kalulushi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(15, NULL, 2, 'Kitwe', 'kitwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(16, NULL, 2, 'Luanshya', 'luanshya', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(17, NULL, 2, 'Lufwanyama', 'lufwanyama', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(18, NULL, 2, 'Masaiti', 'masaiti', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(19, NULL, 2, 'Mpongwe', 'mpongwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(20, NULL, 2, 'Mufulira', 'mufulira', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(21, NULL, 2, 'Ndola', 'ndola', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(22, NULL, 3, 'Chadiza', 'chadiza', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(23, NULL, 3, 'Chama', 'chama', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(24, NULL, 3, 'Chasefu', 'chasefu', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(25, NULL, 3, 'Chipangali', 'chipangali', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(26, NULL, 3, 'Chipata', 'chipata', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(27, NULL, 3, 'Kasenengwa', 'kasenengwa', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(28, NULL, 3, 'Katete', 'katete', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(29, NULL, 3, 'Lumezi', 'lumezi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(30, NULL, 3, 'Lundazi', 'lundazi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(31, NULL, 3, 'Lusangazi', 'lusangazi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(32, NULL, 3, 'Mambwe', 'mambwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(33, NULL, 3, 'Nyimba', 'nyimba', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(34, NULL, 3, 'Petauke', 'petauke', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(35, NULL, 3, 'Sinda', 'sinda', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(36, NULL, 3, 'Vubwi', 'vubwi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(37, NULL, 4, 'Chembe', 'chembe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(38, NULL, 4, 'Chiengi', 'chiengi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(39, NULL, 4, 'Chifunabuli', 'chifunabuli', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(40, NULL, 4, 'Chipili', 'chipili', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(41, NULL, 4, 'Kawambwa', 'kawambwa', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(42, NULL, 4, 'Lunga', 'lunga', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(43, NULL, 4, 'Mansa', 'mansa', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(44, NULL, 4, 'Milenge', 'milenge', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(45, NULL, 4, 'Mwansabombwe', 'mwansabombwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(46, NULL, 4, 'Mwense', 'mwense', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(47, NULL, 4, 'Nchelenge', 'nchelenge', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(48, NULL, 4, 'Samfya', 'samfya', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(49, NULL, 5, 'Chilanga', 'chilanga', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(50, NULL, 5, 'Chongwe', 'chongwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(51, NULL, 5, 'Kafue', 'kafue', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(52, NULL, 5, 'Luangwa', 'luangwa', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(53, NULL, 5, 'Lusaka', 'lusaka', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(54, NULL, 5, 'Rufunsa', 'rufunsa', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(55, NULL, 6, 'Chisali', 'chisali', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(56, NULL, 6, 'Isoka', 'isoka', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(57, NULL, 6, 'Kanchibiya', 'kanchibiya', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(58, NULL, 6, 'Lavushimanda', 'lavushimanda', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(59, NULL, 6, 'Mafinga', 'mafinga', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(60, NULL, 6, 'Mpika', 'mpika', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(61, NULL, 6, 'Nakonde', 'nakonde', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(62, NULL, 6, 'Shiwang\'andu', 'shiwangandu', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(63, NULL, 7, 'Chavuma', 'chavuma', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(64, NULL, 7, 'Ikelenge', 'ikelenge', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(65, NULL, 7, 'Kabompo', 'kabompo', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(66, NULL, 7, 'Kasempa', 'kasempa', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(67, NULL, 7, 'Kalumbila', 'kalumbila', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(68, NULL, 7, 'Manyinga', 'manyinga', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(69, NULL, 7, 'Mufumbwe', 'mufumbwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(70, NULL, 7, 'Mushindamo', 'mushindamo', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(71, NULL, 7, 'Mwinilunga', 'mwinilunga', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(72, NULL, 7, 'Solwezi', 'solwezi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(73, NULL, 7, 'Zambezi', 'zambezi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(74, NULL, 8, 'Chilubi', 'chilubi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(75, NULL, 8, 'Kaputa', 'kaputa', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(76, NULL, 8, 'Kasama', 'kasama', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(77, NULL, 8, 'Lunte', 'lunte', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(78, NULL, 8, 'Lupososhi', 'lupososhi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(79, NULL, 8, 'Luwingu', 'luwingu', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(80, NULL, 8, 'Mbala', 'mbala', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(81, NULL, 8, 'Mporokoso', 'mporokoso', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(82, NULL, 8, 'Mpulungu', 'mpulungu', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(83, NULL, 8, 'Mungwi', 'mungwi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(84, NULL, 8, 'Nsama', 'nsama', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(85, NULL, 8, 'Senga', 'senga', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(86, NULL, 9, 'Chikankata', 'chikankata', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(87, NULL, 9, 'Chirundu', 'chirundu', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(88, NULL, 9, 'Choma', 'choma', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(89, NULL, 9, 'Gwembe', 'gwembe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(90, NULL, 9, 'Itezhi-Tezhi', 'itezhi-tezhi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(91, NULL, 9, 'Kalomo', 'kalomo', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(92, NULL, 9, 'Kazungula', 'kazungula', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(93, NULL, 9, 'Livingstone', 'livingstone', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(94, NULL, 9, 'Mazabuka', 'mazabuka', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(95, NULL, 9, 'Monze', 'monze', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(96, NULL, 9, 'Namwala', 'namwala', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(97, NULL, 9, 'Pemba', 'pemba', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(98, NULL, 9, 'Siavonga', 'siavonga', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(99, NULL, 9, 'Sinazongwe', 'sinazongwe', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(100, NULL, 9, 'Zimba', 'zimba', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(101, NULL, 10, 'Kalabo', 'kalabo', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(102, NULL, 10, 'Kaoma', 'kaoma', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(103, NULL, 10, 'Limulunga', 'limulunga', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(104, NULL, 10, 'Luampa', 'luampa', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(105, NULL, 10, 'Lukulu', 'lukulu', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(106, NULL, 10, 'Mitete', 'mitete', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(107, NULL, 10, 'Mongu', 'mongu', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(108, NULL, 10, 'Mulobezi', 'mulobezi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(109, NULL, 10, 'Mwandi', 'mwandi', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(110, NULL, 10, 'Nalolo', 'nalolo', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(111, NULL, 10, 'Nkeyema', 'nkeyema', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(112, NULL, 10, 'Senanga', 'senanga', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(113, NULL, 10, 'Sesheke', 'sesheke', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(114, NULL, 10, 'Shang\'ombo', 'shangombo', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(115, NULL, 10, 'Shikongo', 'shikongo', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(116, NULL, 10, 'Sioma', 'sioma', NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `document_type_id` int(11) DEFAULT NULL,
  `document_category_id` int(11) DEFAULT NULL,
  `folder_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `shelf_reference` varchar(255) DEFAULT NULL,
  `abstract` text DEFAULT NULL,
  `edition` varchar(255) DEFAULT NULL,
  `cover_photo` varchar(255) DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `file_size` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `starred` tinyint(1) NOT NULL DEFAULT 0,
  `bookmarked` tinyint(1) NOT NULL DEFAULT 0,
  `views` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `downloads` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `shared_with` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`shared_with`)),
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `published_at` date DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `document_categories`
--

CREATE TABLE `document_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
-- Table structure for table `document_sub_categories`
--

CREATE TABLE `document_sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `document_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `document_types`
--

CREATE TABLE `document_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
-- Table structure for table `donors`
--

CREATE TABLE `donors` (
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
  `photo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donor_categories`
--

CREATE TABLE `donor_categories` (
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
-- Table structure for table `education`
--

CREATE TABLE `education` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `year` varchar(255) DEFAULT NULL,
  `excerpt` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `address_two` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `education`
--

INSERT INTO `education` (`id`, `user_id`, `title`, `slug`, `year`, `excerpt`, `content`, `institution`, `address`, `address_two`, `city`, `country`, `status`, `logo`, `created_at`, `updated_at`) VALUES
(1, 1, 'Junior Secondary School Leaving Certificate', 'junior-secondary-school-leaving-certificate', '2008-2010', '2008-2010', 'Some content here', 'St. Johns Secondary School', NULL, NULL, 'Mongu', 'Zambia', 'draft', NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 1, 'Grade 12 School Certificate', 'grade-12-school-certificate', '2010-2012', NULL, 'Some content here', 'St. Johns Secondary School', NULL, NULL, 'Mongu', 'Zambia', 'draft', NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 1, 'Bachelor of Engineering in Computer Science', 'bachelor-of-engineering-in-computer-science', '2013-2017', NULL, 'Some content here', 'DMI St. Eugene University', NULL, NULL, 'Chibombo', 'Zambia', 'draft', NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `emails`
--

CREATE TABLE `emails` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `parent_email_id` int(11) DEFAULT NULL,
  `receivers` text DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `body` text DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `company_website` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `starred` tinyint(1) NOT NULL DEFAULT 0,
  `bookmarked` tinyint(1) NOT NULL DEFAULT 0,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_important` tinyint(1) NOT NULL DEFAULT 0,
  `is_draft` tinyint(1) NOT NULL DEFAULT 0,
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attachments`)),
  `sent_at` timestamp NULL DEFAULT NULL,
  `date` date DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employer_id` int(11) DEFAULT NULL,
  `supervisor_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `persona_email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `nrc` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `salary` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vacation` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `town` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `exit_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_contracts`
--

CREATE TABLE `employee_contracts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `contract_text` text DEFAULT NULL,
  `terms_and_conditions` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `gross_pay` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `type` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_documents`
--

CREATE TABLE `employee_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_size` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `venue_id` int(11) DEFAULT NULL,
  `event_type_id` int(11) DEFAULT NULL,
  `event_category_id` int(11) DEFAULT NULL,
  `organizer_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `theme` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `map` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `speakers` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `directions` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `fieldtrip_start_date` datetime DEFAULT NULL,
  `fieldtrip_end_date` datetime DEFAULT NULL,
  `deadline` datetime DEFAULT NULL,
  `inquiries` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `protective_equipment` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `user_id`, `venue_id`, `event_type_id`, `event_category_id`, `organizer_id`, `title`, `theme`, `slug`, `venue`, `map`, `image`, `speakers`, `description`, `directions`, `price`, `start_date`, `end_date`, `fieldtrip_start_date`, `fieldtrip_end_date`, `deadline`, `inquiries`, `status`, `protective_equipment`, `updated_by`, `company_id`, `organization_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 3, NULL, NULL, 5, 3, 'LuWSI Run 2024', NULL, 'luwsi-run-2024', NULL, NULL, 'uploads/events/1824735335217740.jpg', NULL, 'Some description about the event that is been descripiton here to the text descripiton', NULL, NULL, '2024-08-23 07:46:00', '2024-08-23 17:46:00', NULL, NULL, NULL, NULL, 'pending', '', NULL, NULL, NULL, NULL, '2025-02-22 03:47:03', '2025-02-22 03:47:03'),
(2, 3, NULL, NULL, 5, 3, 'LuWSI Run 2025', NULL, 'luwsi-run-2025', NULL, NULL, 'uploads/events/1824735485469554.jpg', NULL, 'Some description about this event here to start with and let the participant to attend this event with joy and happiness', NULL, NULL, '2025-03-15 08:00:00', '2025-03-15 17:00:00', NULL, NULL, NULL, NULL, 'pending', '', NULL, NULL, NULL, NULL, '2025-02-22 03:49:26', '2025-02-22 03:49:26'),
(3, 3, NULL, NULL, 2, 3, 'ZB Workshop', NULL, 'zb-workshop', NULL, NULL, 'uploads/events/1824736281260699.JPG', NULL, 'Some description about the event here', NULL, NULL, '2024-12-11 08:01:00', '2024-12-13 15:05:00', NULL, NULL, NULL, NULL, 'pending', '', NULL, NULL, NULL, NULL, '2025-02-22 04:02:05', '2025-02-22 04:02:05'),
(4, 3, NULL, NULL, 1, 3, 'Discussion Forum 2024', NULL, 'discussion-forum-2024', NULL, NULL, 'uploads/events/1824736391250428.jpg', NULL, 'Some description bout the discussion forum here in the text  descipiton here in the luwsi system', NULL, NULL, '2024-11-05 08:02:00', '2024-11-07 08:03:00', NULL, NULL, NULL, NULL, 'pending', '', NULL, NULL, NULL, NULL, '2025-02-22 04:03:50', '2025-02-22 04:03:50'),
(5, 3, NULL, NULL, 2, 3, 'GIZ Workshop', NULL, 'giz-workshop', NULL, NULL, 'uploads/events/1824736506490840.jpg', NULL, 'Some descripiton about the event management system that deals with the working of the GIZ workshop here', NULL, NULL, '2025-02-25 08:04:00', '2025-02-27 08:04:00', NULL, NULL, NULL, NULL, 'pending', '', NULL, NULL, NULL, NULL, '2025-02-22 04:05:40', '2025-02-22 04:05:40'),
(6, 3, NULL, NULL, 6, 3, 'LuWSI Strategic Plan Launch', NULL, 'luwsi-strategic-plan-launch', NULL, NULL, 'uploads/events/1824736667745297.jpg', NULL, 'Some discription about the strategic plan event to be described here to start with and see how things go like in the system to be stated here, keep adding words to fill in this text description field been seen here', NULL, NULL, '2024-12-31 08:06:00', '2024-12-31 08:06:00', NULL, NULL, NULL, NULL, 'pending', '', NULL, NULL, NULL, NULL, '2025-02-22 04:08:14', '2025-02-22 04:08:14'),
(7, 3, NULL, NULL, 2, 3, 'Alliance for Water Stewardship Foundation Workshop', NULL, 'alliance-for-water-stewardship-foundation-workshop', 'Mk’ango Golfview Hotel, Great East Road', NULL, 'uploads/events/1826009240839380.jpg', NULL, 'The workshop is aimed at private companies operating in Zambia, the public sector, civil soiety groups, and NGOs interested in water and environmental stewardship in Zambia and promoting the Alliance for Water Stewardship Standards in Zambia.', NULL, '0.00', '2025-03-13 08:00:00', '2025-03-13 16:00:00', '2025-03-14 08:00:00', '2025-03-14 16:30:00', '2025-03-12 23:59:00', NULL, 'pending', '', NULL, NULL, NULL, NULL, '2025-03-08 07:15:14', '2025-03-08 07:15:14');

-- --------------------------------------------------------

--
-- Table structure for table `event_attendances`
--

CREATE TABLE `event_attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_registration_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_categories`
--

CREATE TABLE `event_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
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

--
-- Dumping data for table `event_categories`
--

INSERT INTO `event_categories` (`id`, `user_id`, `name`, `slug`, `image`, `status`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Forum', 'forum', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 1, 'Workshop', 'workshop', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 1, 'Webinar', 'webinar', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, 1, 'Seminar', 'seminar', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, 1, 'Marathon', 'marathon', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, 1, 'General', 'general', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `event_fees`
--

CREATE TABLE `event_fees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `registration` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `no_of_days` int(11) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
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
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `place_of_birth` varchar(255) DEFAULT NULL,
  `nrc_number` varchar(255) DEFAULT NULL,
  `nrc_front` text DEFAULT NULL,
  `nrc_back` text DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `address_two` varchar(255) DEFAULT NULL,
  `town` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `github` varchar(255) DEFAULT NULL,
  `skype` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `hear_about_us` varchar(255) DEFAULT NULL,
  `attend_field_trip` varchar(255) DEFAULT NULL,
  `protective_equipment` varchar(255) DEFAULT NULL,
  `paid` tinyint(1) NOT NULL DEFAULT 0,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `terms_agreed` tinyint(1) NOT NULL DEFAULT 0,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_registrations`
--

INSERT INTO `event_registrations` (`id`, `event_id`, `title`, `name`, `first_name`, `last_name`, `gender`, `email`, `phone`, `telephone`, `photo`, `place_of_birth`, `nrc_number`, `nrc_front`, `nrc_back`, `dob`, `age`, `address`, `address_two`, `town`, `street`, `area`, `province`, `city`, `country`, `company`, `organization`, `job_title`, `website`, `facebook`, `twitter`, `instagram`, `linkedin`, `github`, `skype`, `about`, `role`, `type`, `hear_about_us`, `attend_field_trip`, `protective_equipment`, `paid`, `payment_status`, `terms_agreed`, `total_amount`, `paid_amount`, `balance`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 7, NULL, NULL, 'Mary', 'Phiri', 'female', 'mary@gmail.com', '975651022', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Off Nationalist Road, Kamwala South', NULL, NULL, NULL, NULL, NULL, 'Lusaka', 'Zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'participant', NULL, 'social media', 'yes', '', 0, 'pending', 0, '0.00', '0.00', '0.00', NULL, '2025-03-08 14:37:50', '2025-03-08 14:37:50'),
(2, 2, NULL, NULL, 'John', 'Banda', 'male', 'j.banda@gmail.com', '975654577', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Off Mozi-o-Tunya Road, Chalala', NULL, NULL, NULL, NULL, NULL, 'Lusaka', 'Zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'participant', NULL, 'invited', 'maybe', '', 0, 'pending', 0, '0.00', '0.00', '0.00', NULL, '2025-03-08 15:54:02', '2025-03-08 15:54:02'),
(3, 7, NULL, NULL, 'Lisa', 'Ngoma', 'female', 'ngozosandra94@gmail.com', '0975007123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rhodespark', NULL, NULL, NULL, NULL, NULL, 'Lusaka', 'Zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'participant', NULL, 'invited', 'yes', '', 0, 'pending', 0, '0.00', '0.00', '0.00', NULL, '2025-03-08 16:03:00', '2025-03-08 16:03:00'),
(4, 7, NULL, NULL, 'Mark', 'Chisanga', 'male', 'm.chisanga@gmail.com', '975651043', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Off Shantumbu Road, Chalala', NULL, NULL, NULL, NULL, NULL, 'Lusaka', 'Zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'participant', NULL, 'refered', 'yes', 'yes', 0, 'pending', 0, '0.00', '0.00', '0.00', NULL, '2025-03-10 14:21:27', '2025-03-10 14:21:27'),
(7, 7, NULL, NULL, 'Memory', 'Phiri', 'female', 'memoryphiri3010@gmail.com', '0974268356', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Mushili Ndola', NULL, NULL, NULL, NULL, NULL, 'Lusaka', 'Zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'organizer', NULL, 'invited', 'yes', 'no', 0, 'pending', 0, '0.00', '0.00', '0.00', NULL, '2025-03-10 14:42:47', '2025-03-10 14:42:47'),
(8, 7, NULL, NULL, 'Webby', 'Simwayi', 'male', 'wmsimwayi@gmail.com', '0976973492', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ZEMA cnr Suez and church roads', NULL, NULL, NULL, NULL, NULL, 'Lusaka', 'Zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'participant', NULL, 'invited', 'maybe', 'yes', 0, 'pending', 0, '0.00', '0.00', '0.00', NULL, '2025-03-10 16:47:23', '2025-03-10 16:47:23'),
(9, 7, NULL, NULL, 'Owen', 'Micho', 'male', 'owenmicho@gmail.com', '0979705837', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '095/915 lilayi', NULL, NULL, NULL, NULL, NULL, 'Lusaka', 'Zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'participant', NULL, 'invited', 'yes', 'no', 0, 'pending', 0, '0.00', '0.00', '0.00', NULL, '2025-03-10 17:32:53', '2025-03-10 17:32:53'),
(11, 7, NULL, NULL, 'Kanai', 'Steve', 'male', 'kanaistevew@gmail.com', '976761944', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'off nationalist road, kamwala south', NULL, NULL, NULL, NULL, NULL, 'lusaka', 'zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'participant', NULL, 'social media', 'yes', 'yes', 0, 'pending', 0, '0.00', '0.00', '0.00', NULL, '2025-03-11 03:39:30', '2025-03-11 03:39:30');

-- --------------------------------------------------------

--
-- Table structure for table `event_schedules`
--

CREATE TABLE `event_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_types`
--

CREATE TABLE `event_types` (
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
-- Table structure for table `exchange_rates`
--

CREATE TABLE `exchange_rates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `currency_id` int(11) DEFAULT NULL,
  `base_currency` varchar(255) NOT NULL,
  `quote_currency` varchar(255) NOT NULL,
  `rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) DEFAULT NULL,
  `rate_date` date NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exhibitors`
--

CREATE TABLE `exhibitors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `phone_2` varchar(255) DEFAULT NULL,
  `phone_3` varchar(255) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exhibitor_categories`
--

CREATE TABLE `exhibitor_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exhibitor_fees`
--

CREATE TABLE `exhibitor_fees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `type_slug` varchar(255) DEFAULT NULL,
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
-- Table structure for table `exhibitor_types`
--

CREATE TABLE `exhibitor_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exit_attachments`
--

CREATE TABLE `exit_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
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
-- Table structure for table `exit_interviews`
--

CREATE TABLE `exit_interviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `interview_id` int(11) DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `feedback` text DEFAULT NULL,
  `interview_date` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expected_outcomes`
--

CREATE TABLE `expected_outcomes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenditures`
--

CREATE TABLE `expenditures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `expense_type_id` int(11) DEFAULT NULL,
  `expense_category_id` int(11) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `month` varchar(255) DEFAULT NULL,
  `year` varchar(255) DEFAULT NULL,
  `full_date` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `code`, `icon`, `name`, `slug`, `description`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, '10', NULL, 'Housing', 'housing', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, '20', NULL, 'Utilities', 'utilities', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, '30', NULL, 'Food', 'food', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, '40', NULL, 'Transportation', 'transportation', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, '50', NULL, 'Medical', 'medical', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, '60', NULL, 'Insurance', 'insurance', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, '70', NULL, 'Clothing & Laundry', 'clothing-laundry', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, '80', NULL, 'Personal Care', 'personal-care', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, '90', NULL, 'Personal Care', 'personal-care', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(10, '100', NULL, 'Pet Care', 'pet-care', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(11, '110', NULL, 'Entertainmente', 'entertainment', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(12, '120', NULL, 'Education', 'education', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(13, '130', NULL, 'Debt Payment', 'debt-payment', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(14, '140', NULL, 'Emergency Funds', 'emergency-funds', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(15, '150', NULL, 'Savings', 'savings', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(16, '160', NULL, 'Taxes', 'taxes', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(17, '170', NULL, 'Investments', 'investments', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(18, '180', NULL, 'Miscellaneous', 'miscellaneous', '', 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `expense_sub_catgories`
--

CREATE TABLE `expense_sub_catgories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expense_category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `class` varchar(255) DEFAULT NULL,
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
-- Table structure for table `experiences`
--

CREATE TABLE `experiences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `year` varchar(255) DEFAULT NULL,
  `excerpt` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `address_two` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `town_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) DEFAULT NULL,
  `answer` text DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faq_categories`
--

CREATE TABLE `faq_categories` (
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
-- Table structure for table `faq_items`
--

CREATE TABLE `faq_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `field_trip_fees`
--

CREATE TABLE `field_trip_fees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `site` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `type_slug` varchar(255) DEFAULT NULL,
  `activities` text DEFAULT NULL,
  `fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `venue` varchar(255) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `document_id` int(11) DEFAULT NULL,
  `folder_id` int(11) DEFAULT NULL,
  `folder` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `path` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `starred` tinyint(1) NOT NULL DEFAULT 0,
  `bookmarked` tinyint(1) NOT NULL DEFAULT 0,
  `views` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `downloads` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `shared_with` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`shared_with`)),
  `published_at` varchar(255) DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `file_versions`
--

CREATE TABLE `file_versions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `financial_priorities`
--

CREATE TABLE `financial_priorities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `financial_tags`
--

CREATE TABLE `financial_tags` (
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
-- Table structure for table `focus_areas`
--

CREATE TABLE `focus_areas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `folders`
--

CREATE TABLE `folders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fundings`
--

CREATE TABLE `fundings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `funding_sources`
--

CREATE TABLE `funding_sources` (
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
-- Table structure for table `funding_types`
--

CREATE TABLE `funding_types` (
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
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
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
-- Table structure for table `goals`
--

CREATE TABLE `goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `goal_type_id` bigint(20) UNSIGNED NOT NULL,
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
  `quarter` int(11) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `account_number` int(11) DEFAULT NULL,
  `is_archieved` tinyint(1) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `goals`
--

INSERT INTO `goals` (`id`, `user_id`, `goal_type_id`, `name`, `description`, `slug`, `duration`, `area_of_focus`, `cost_estimate`, `amount_saved`, `amount_needed_monthly_to_reach_goal`, `status`, `priority`, `start_date`, `due_date`, `current_amount`, `target_amount`, `quarter`, `account_id`, `account_number`, `is_archieved`, `updated_by`, `department_id`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, 3, '3-6 months living expenses', NULL, '3-6-months-living-expenses', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 1, 3, 'Develop a personal financial/investment plan', NULL, 'develop-a-personal-financialinvestment-plan', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 1, 3, 'Starting a savings and investment program', NULL, 'starting-a-savings-and-investment-program', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, 1, 3, 'Banking, Savings & loan or credit union account', NULL, 'banking-savings-loan-or-credit-union-account', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, 1, 4, 'Periods of unemployment', NULL, 'periods-of-unemployment', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, 1, 1, 'Having money for entertainment', NULL, 'having-money-for-entertainment', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, 1, 4, 'Trip to Europe', NULL, 'trip-to-europe', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, 1, 3, 'Build a rainy day fund for emergencies', NULL, 'build-a-rainy-day-fund-for-emergencies', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, 1, 3, 'Medical or other emergencies', NULL, 'medical-or-other-emergencies', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(10, 1, 4, 'Caring for parents', NULL, 'caring-for-parents', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(11, 1, 4, 'Buy first car', NULL, 'buy-first-car', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(12, 1, 4, 'Buy first plot', NULL, 'buy-first-plot', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(13, 1, 5, 'Buy first house', NULL, 'buy-first-house', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(14, 1, 4, 'Mutual funds', NULL, 'mutual-funds', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(15, 1, 6, 'An early comfortable retirement', NULL, 'an-early-comfortable-retirement', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(16, 1, 7, 'A colledge education for my children', NULL, 'a-colledge-education-for-my-children', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(17, 1, 5, 'Stocks', NULL, 'stocks', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(18, 1, 5, 'Bonds', NULL, 'bonds', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(19, 1, 7, '$500,000 net worth by age 40', NULL, '500000-net-worth-by-age-40', NULL, NULL, '0.00', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `goal_action_plans`
--

CREATE TABLE `goal_action_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `goal_id` int(11) DEFAULT NULL,
  `sub_goal_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `resources` text DEFAULT NULL,
  `challenges` text DEFAULT NULL,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `target_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `current_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) DEFAULT NULL,
  `priority` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `goal_categories`
--

CREATE TABLE `goal_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `goal_types`
--

CREATE TABLE `goal_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `goal_types`
--

INSERT INTO `goal_types` (`id`, `user_id`, `name`, `slug`, `description`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Weekly', 'weekly', '', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, NULL, 'Monthly', 'monthly', '', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, NULL, 'Quarterly', 'quarterly', '', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, NULL, 'Yearly', 'yearly', '', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, NULL, '3 Years', '3-years', '', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, NULL, '5 Years', '5-years', '', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, NULL, '10 Years', '10-years', '', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, NULL, '20 Years', '20-years', '', NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `google_my_businesses`
--

CREATE TABLE `google_my_businesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `google_my_business_category_id` int(11) DEFAULT NULL,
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
-- Table structure for table `google_my_business_categories`
--

CREATE TABLE `google_my_business_categories` (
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
-- Table structure for table `grants`
--

CREATE TABLE `grants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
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
-- Table structure for table `grant_categories`
--

CREATE TABLE `grant_categories` (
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
-- Table structure for table `grant_types`
--

CREATE TABLE `grant_types` (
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
-- Table structure for table `groceries`
--

CREATE TABLE `groceries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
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
-- Table structure for table `grocery_categories`
--

CREATE TABLE `grocery_categories` (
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
-- Table structure for table `grocery_types`
--

CREATE TABLE `grocery_types` (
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
-- Table structure for table `guidelines`
--

CREATE TABLE `guidelines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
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
-- Table structure for table `guideline_categories`
--

CREATE TABLE `guideline_categories` (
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
-- Table structure for table `g_i_c_s`
--

CREATE TABLE `g_i_c_s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `sector_code` int(11) DEFAULT NULL,
  `sector` varchar(255) DEFAULT NULL,
  `industry_group_code` int(11) DEFAULT NULL,
  `industry_group` varchar(255) DEFAULT NULL,
  `industry_code` int(11) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `sub_industry_code` int(11) DEFAULT NULL,
  `sub_industry` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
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
-- Table structure for table `hires`
--

CREATE TABLE `hires` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hire_attachments`
--

CREATE TABLE `hire_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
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
-- Table structure for table `incomes`
--

CREATE TABLE `incomes` (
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
-- Table structure for table `income_categories`
--

CREATE TABLE `income_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `income_categories`
--

INSERT INTO `income_categories` (`id`, `image`, `name`, `slug`, `description`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Monthly Salary', 'monthly-salary', '', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, NULL, 'Wages', 'wages', '', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, NULL, 'Freelance', 'freelance', '', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, NULL, 'Gifts', 'gifts', '', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, NULL, 'Interest', 'interest', '', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, NULL, 'Earnings', 'earnings', '', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, NULL, 'Fees', 'fees', '', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, NULL, 'Credit', 'credit', '', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, NULL, 'Other Income', 'other-income', '', NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `income_sources`
--

CREATE TABLE `income_sources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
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
-- Table structure for table `industries`
--

CREATE TABLE `industries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_type_id` int(11) DEFAULT NULL,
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

--
-- Dumping data for table `industries`
--

INSERT INTO `industries` (`id`, `user_id`, `industry_type_id`, `name`, `slug`, `image`, `status`, `created_by`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Technology', 'technology', NULL, 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 1, NULL, 'Banking and Finance', 'banking-and-finance', NULL, 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 1, NULL, 'Financial Services', 'financial-services', NULL, 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 1, NULL, 'Media & Marketing', 'media-marketing', NULL, 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 1, NULL, 'Entertainment', 'entertainment', NULL, 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 1, NULL, 'Government', 'government', NULL, 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, 1, NULL, 'Statutory Body', 'statutory-body', NULL, 'draft', NULL, NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `industry_activities`
--

CREATE TABLE `industry_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `industry_needs`
--

CREATE TABLE `industry_needs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `industry_need_items`
--

CREATE TABLE `industry_need_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_need_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `industry_types`
--

CREATE TABLE `industry_types` (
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
-- Table structure for table `industry_workers`
--

CREATE TABLE `industry_workers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interests`
--

CREATE TABLE `interests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interests`
--

INSERT INTO `interests` (`id`, `user_id`, `name`, `slug`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Coding', 'coding', NULL, 'draft', '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(2, 1, 'Working Out', 'working-out', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 1, 'FOREX', 'forex', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 1, 'Farming', 'farming', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 1, 'Reading', 'reading', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 1, 'Teaching', 'teaching', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, 1, 'Travelling', 'travelling', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(8, 1, 'Chess', 'chess', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(9, 1, 'Music', 'music', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(10, 1, 'Learning New Things', 'learning-new-things', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `interest_rates`
--

CREATE TABLE `interest_rates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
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
-- Table structure for table `interviews`
--

CREATE TABLE `interviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_vancancy_id` int(11) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `scheduled_date` date NOT NULL,
  `scheduled_time` time NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interview_answers`
--

CREATE TABLE `interview_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `interview_question_id` bigint(20) UNSIGNED NOT NULL,
  `answer` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interview_questions`
--

CREATE TABLE `interview_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `question` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `investors`
--

CREATE TABLE `investors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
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
-- Table structure for table `investor_categories`
--

CREATE TABLE `investor_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `number` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `ref` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `invoice_id` int(11) DEFAULT NULL,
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
-- Table structure for table `i_c_b_guides`
--

CREATE TABLE `i_c_b_guides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `industry_code` int(11) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `supersector_code` int(11) DEFAULT NULL,
  `supersector` varchar(255) DEFAULT NULL,
  `sector_code` int(11) DEFAULT NULL,
  `sector` varchar(255) DEFAULT NULL,
  `sub_sector_code` int(11) DEFAULT NULL,
  `sub_sector` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `definition` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `i_c_b_levels`
--

CREATE TABLE `i_c_b_levels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `level` varchar(255) DEFAULT NULL,
  `code` int(11) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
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
-- Table structure for table `i_c_b_s`
--

CREATE TABLE `i_c_b_s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `i_c_t_assets`
--

CREATE TABLE `i_c_t_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `asset_id` int(11) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `anydesk` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `operating_system` varchar(255) DEFAULT NULL,
  `operating_system_state` varchar(255) DEFAULT NULL,
  `office_packages` varchar(255) DEFAULT NULL,
  `office_packages_state` varchar(255) DEFAULT NULL,
  `rom` varchar(255) DEFAULT NULL,
  `rom_state` varchar(255) DEFAULT NULL,
  `ram` varchar(255) DEFAULT NULL,
  `ram_state` varchar(255) DEFAULT NULL,
  `processor` varchar(255) DEFAULT NULL,
  `processor_state` varchar(255) DEFAULT NULL,
  `processor_generation` varchar(255) DEFAULT NULL,
  `antivirus` varchar(255) DEFAULT NULL,
  `backup` varchar(255) DEFAULT NULL,
  `antivirus_state` varchar(255) DEFAULT NULL,
  `backup_state` varchar(255) DEFAULT NULL,
  `backup_update_at` varchar(255) DEFAULT NULL,
  `hardware_casing_state` varchar(255) DEFAULT NULL,
  `server_purpose` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `i_s_i_c_categroys`
--

CREATE TABLE `i_s_i_c_categroys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `section` varchar(255) DEFAULT NULL,
  `divison` varchar(255) DEFAULT NULL,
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
-- Table structure for table `i_s_i_c_s`
--

CREATE TABLE `i_s_i_c_s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `isic_category_id` int(11) DEFAULT NULL,
  `divison` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `group` varchar(255) DEFAULT NULL,
  `class` varchar(255) DEFAULT NULL,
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
-- Table structure for table `job_positions`
--

CREATE TABLE `job_positions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_qualifications`
--

CREATE TABLE `job_qualifications` (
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
-- Table structure for table `job_responsibilities`
--

CREATE TABLE `job_responsibilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_position_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_skills`
--

CREATE TABLE `job_skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_position_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_titles`
--

CREATE TABLE `job_titles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_vancancies`
--

CREATE TABLE `job_vancancies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_vancancy_attachments`
--

CREATE TABLE `job_vancancy_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_vancancy_categories`
--

CREATE TABLE `job_vancancy_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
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
-- Table structure for table `job_vancancy_details`
--

CREATE TABLE `job_vancancy_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_vancancy_responsibilities`
--

CREATE TABLE `job_vancancy_responsibilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_vancancy_skills`
--

CREATE TABLE `job_vancancy_skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_vancancy_types`
--

CREATE TABLE `job_vancancy_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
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
-- Table structure for table `journals`
--

CREATE TABLE `journals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `expense_category_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `debit_account` varchar(255) DEFAULT NULL,
  `credit_account` varchar(255) DEFAULT NULL,
  `income` decimal(10,2) NOT NULL DEFAULT 0.00,
  `expense` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` decimal(8,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `doc_no` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `repeat` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `journal_items`
--

CREATE TABLE `journal_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `key_activities`
--

CREATE TABLE `key_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `priority_action_id` int(11) DEFAULT NULL,
  `key_output_id` int(11) DEFAULT NULL,
  `strategy_goal_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `measure_of_verification` varchar(255) DEFAULT NULL,
  `key_performance_indicators` varchar(255) DEFAULT NULL,
  `assumption` varchar(255) DEFAULT NULL,
  `driver` varchar(255) DEFAULT NULL,
  `budget_1` varchar(255) DEFAULT NULL,
  `budget_2` varchar(255) DEFAULT NULL,
  `budget_3` varchar(255) DEFAULT NULL,
  `budget_4` varchar(255) DEFAULT NULL,
  `budget_5` varchar(255) DEFAULT NULL,
  `total_budget` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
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
-- Table structure for table `key_outputs`
--

CREATE TABLE `key_outputs` (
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
-- Table structure for table `key_performance_indicators`
--

CREATE TABLE `key_performance_indicators` (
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
-- Table structure for table `key_terms`
--

CREATE TABLE `key_terms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doc_type` varchar(255) DEFAULT NULL,
  `period` varchar(255) DEFAULT NULL,
  `term` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `meaning` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `key_terms`
--

INSERT INTO `key_terms` (`id`, `doc_type`, `period`, `term`, `slug`, `meaning`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Strategic Plan', '2021-2025', 'Baseline', 'baseline', 'The existing metrics or situation of the quantitative or qualitative indicator in the planned activities that will be used as the basis for tracking and measuring progress.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 'Strategic Plan', '2021-2025', 'Key Result Area', 'key-result-area', 'Grouping or a number related activities or areas from which the main result is expected.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 'Strategic Plan', '2021-2025', 'Institutional Governance', 'institutional-governance', 'The style of organisational order which NWASCO will use during the implementation of the Strategic Plan in order to ensure unity of purpose towards achievement of the planned activities.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 'Strategic Plan', '2021-2025', 'Mission', 'mission', 'The fundamental purpose of NWASCO that describes the reason for its existence, what it does and how it does its business to achieve its vision.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 'Strategic Plan', '2021-2025', 'Performance Indicator', 'performance-indicator', 'A pointer that will be used to measure the attainment /achievement of strategic directions and objectives.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 'Strategic Plan', '2021-2025', 'Outcome', 'outcome', 'A tangible result, product or service from the implementation of the stra-tegic objectives.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, 'Strategic Plan', '2021-2025', 'Pre-conditions', 'pre-conditions', 'Conditions which are internal in nature that will need to be put in place for effective implementation of NWASCO’s Strategic Plan.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(8, 'Strategic Plan', '2021-2025', 'Driver/Responsible Officer', 'driverresponsible-officer', 'An individual within NWASCO leadership or management system who will be assigned and be held accountable for carrying out a prescribed objective or any of its activities for attainment of desired results.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(9, 'Strategic Plan', '2021-2025', 'Strategic Assumptions/Risks/Critical Factors', 'strategic-assumptionsriskscritical-factors', 'Extenuating factors outside the control of NWASCO that need to be present for NWASCO to be able to effectively implement the Strategic Plan.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(10, '2021-2025', NULL, 'Strategic Direction', 'strategic-direction', 'Area of focus which defines the direction NWASCO will take in order to realize the mission and vision as described for the period 2021-2025.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(11, 'Strategic Plan', '2021-2025', 'Strategic Plan', 'strategic-plan', 'The compilation of situational analysis outcomes; all the strategic objec-tives and their respective desired outcomes, key activities, performance indicators, means of verification and respective timelines; and budget-ary information for organizational implementation', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(12, 'Strategic Plan', '2021-2025', 'Key Activities', 'key-activities', 'Broad and detailed actions that will be undertaken in order to realize the strategic objectives.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(13, 'Strategic Plan', '2021-2025', 'Key Performance Indicator or Target', 'key-performance-indicator-or-target', 'A defined measure of performance towards which individual or group effort will be directed during the implementation of the Strategic Plan.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(14, 'Strategic Plan', '2021-2025', 'Theme', 'theme', 'The approach/thrust/area of emphasis that will guide the operations and programmes of NWASCO during the Strategic Plan period.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(15, 'Strategic Plan', '2021-2025', 'Republic', 'republic', 'Government of the Republic of Zambia.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(16, 'Strategic Plan', '2021-2025', 'Values', 'values', 'Used synonymously with NWASCO culture and governing beliefs through which NWASCO will behave, make decisions, and relate with its clients and society at large during the implementation of the Strategic Plan.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(17, 'Strategic Plan', '2021-2025', 'Vision', 'vision', 'A long-term projection of desired contribution that NWASCO would like to make in the Water Supply and Sanitation sector in Zambia and be-yond.', 'draft', 1, NULL, NULL, 1, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE `languages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `late_loan_payments`
--

CREATE TABLE `late_loan_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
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
-- Table structure for table `laws`
--

CREATE TABLE `laws` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `contact_category` int(11) DEFAULT NULL,
  `contact_type` int(11) DEFAULT NULL,
  `name` int(11) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `about` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `industry_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `town_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `founded` date DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lead_categories`
--

CREATE TABLE `lead_categories` (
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
-- Table structure for table `leave_balances`
--

CREATE TABLE `leave_balances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `vacation_days` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sick_days` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `updated_by` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `leave_type_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `updated_by` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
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
-- Table structure for table `lenders`
--

CREATE TABLE `lenders` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `certified_invoicing_system` varchar(255) DEFAULT NULL,
  `zra_representative` varchar(255) DEFAULT NULL,
  `zra_representative_email` varchar(255) DEFAULT NULL,
  `zra_representative_phone_1` varchar(255) DEFAULT NULL,
  `zra_representative_phone_2` varchar(255) DEFAULT NULL,
  `efd_solution` varchar(255) DEFAULT NULL,
  `efd_accredited` varchar(255) DEFAULT NULL,
  `zra_smart_invoice` varchar(255) DEFAULT NULL,
  `boz_operator_institution` varchar(255) DEFAULT NULL,
  `month_year_of_designation` varchar(255) DEFAULT NULL,
  `boz_designation` varchar(255) DEFAULT NULL,
  `payment_system_category` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `specialties` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lession_learnts`
--

CREATE TABLE `lession_learnts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_agreements`
--

CREATE TABLE `loan_agreements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_approvals`
--

CREATE TABLE `loan_approvals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_balances`
--

CREATE TABLE `loan_balances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_categories`
--

CREATE TABLE `loan_categories` (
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
-- Table structure for table `loan_collections`
--

CREATE TABLE `loan_collections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_collection_notes`
--

CREATE TABLE `loan_collection_notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_defaults`
--

CREATE TABLE `loan_defaults` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_documents`
--

CREATE TABLE `loan_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_histories`
--

CREATE TABLE `loan_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_payments`
--

CREATE TABLE `loan_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_payment_schedules`
--

CREATE TABLE `loan_payment_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_portfolios`
--

CREATE TABLE `loan_portfolios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_products`
--

CREATE TABLE `loan_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_rates`
--

CREATE TABLE `loan_rates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_reminders`
--

CREATE TABLE `loan_reminders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_reviews`
--

CREATE TABLE `loan_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` varchar(255) DEFAULT NULL,
  `content` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_tasks`
--

CREATE TABLE `loan_tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `assigned_to` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_task_items`
--

CREATE TABLE `loan_task_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_terms`
--

CREATE TABLE `loan_terms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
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
-- Table structure for table `loan_types`
--

CREATE TABLE `loan_types` (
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
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mail_categories`
--

CREATE TABLE `mail_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
-- Table structure for table `mail_types`
--

CREATE TABLE `mail_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `main_activities`
--

CREATE TABLE `main_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `main_activity_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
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
-- Table structure for table `main_activity_categories`
--

CREATE TABLE `main_activity_categories` (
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
-- Table structure for table `main_activity_details`
--

CREATE TABLE `main_activity_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message_attachments`
--

CREATE TABLE `message_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `message_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message_categories`
--

CREATE TABLE `message_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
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
-- Table structure for table `message_types`
--

CREATE TABLE `message_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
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
(4, '2025_02_08_185419_create_profiles_table', 1),
(5, '2025_02_08_194028_create_roles_table', 1),
(6, '2025_02_08_194146_create_role_user_table', 1),
(7, '2025_02_08_194221_create_site_settings_table', 1),
(8, '2025_02_08_194304_create_languages_table', 1),
(9, '2025_02_08_194319_create_payment_gateways_table', 1),
(10, '2025_02_08_194326_create_payment_methods_table', 1),
(11, '2025_02_08_194338_create_currencies_table', 1),
(12, '2025_02_08_194350_create_exchange_rates_table', 1),
(13, '2025_02_08_194359_create_time_zones_table', 1),
(14, '2025_02_08_194414_create_package_durations_table', 1),
(15, '2025_02_08_194428_create_country_regions_table', 1),
(16, '2025_02_08_194436_create_countries_table', 1),
(17, '2025_02_08_194502_create_country_timezone_table', 1),
(18, '2025_02_08_194513_create_country_language_table', 1),
(19, '2025_02_08_194534_create_provinces_table', 1),
(20, '2025_02_08_194541_create_districts_table', 1),
(21, '2025_02_08_194642_create_constituencies_table', 1),
(22, '2025_02_08_194655_create_wards_table', 1),
(23, '2025_02_08_194702_create_cities_table', 1),
(24, '2025_02_08_194707_create_towns_table', 1),
(25, '2025_02_08_194716_create_chiefdoms_table', 1),
(26, '2025_02_08_194724_create_villages_table', 1),
(27, '2025_02_08_194730_create_areas_table', 1),
(28, '2025_02_08_194739_create_zones_table', 1),
(29, '2025_02_08_194743_create_streets_table', 1),
(30, '2025_02_08_194755_create_tribes_table', 1),
(31, '2025_02_08_194802_create_locations_table', 1),
(32, '2025_02_08_194816_create_catchments_table', 1),
(33, '2025_02_08_194823_create_sub_catchments_table', 1),
(34, '2025_02_08_194836_create_basins_table', 1),
(35, '2025_02_08_194849_create_personal_attributes_table', 1),
(36, '2025_02_08_194859_create_interests_table', 1),
(37, '2025_02_08_194906_create_education_table', 1),
(38, '2025_02_08_194919_create_certifications_table', 1),
(39, '2025_02_08_194933_create_references_table', 1),
(40, '2025_02_08_194945_create_awards_table', 1),
(41, '2025_02_08_194955_create_skills_table', 1),
(42, '2025_02_08_194959_create_sub_skills_table', 1),
(43, '2025_02_08_195011_create_experiences_table', 1),
(44, '2025_02_08_195028_create_i_s_i_c_categroys_table', 1),
(45, '2025_02_08_195039_create_i_s_i_c_s_table', 1),
(46, '2025_02_08_195050_create_g_i_c_s_table', 1),
(47, '2025_02_08_195103_create_i_c_b_levels_table', 1),
(48, '2025_02_08_195111_create_i_c_b_s_table', 1),
(49, '2025_02_08_195117_create_i_c_b_guides_table', 1),
(50, '2025_02_08_195221_create_sectors_table', 1),
(51, '2025_02_08_195228_create_sub_sectors_table', 1),
(52, '2025_02_08_195245_create_industry_types_table', 1),
(53, '2025_02_08_195257_create_industries_table', 1),
(54, '2025_02_08_195328_create_sub_industries_table', 1),
(55, '2025_02_08_203303_create_industry_workers_table', 1),
(56, '2025_02_08_203314_create_industry_activities_table', 1),
(57, '2025_02_08_203324_create_industry_needs_table', 1),
(58, '2025_02_08_203327_create_industry_need_items_table', 1),
(59, '2025_02_08_203337_create_zed_industries_table', 1),
(60, '2025_02_08_203400_create_sustainable_development_goal_types_table', 1),
(61, '2025_02_08_203420_create_sustainable_development_goals_table', 1),
(62, '2025_02_08_203444_create_google_my_business_categories_table', 1),
(63, '2025_02_08_203450_create_google_my_businesses_table', 1),
(64, '2025_02_08_203511_create_technology_types_table', 1),
(65, '2025_02_08_203518_create_technology_categories_table', 1),
(66, '2025_02_08_203525_create_technologies_table', 1),
(67, '2025_02_08_203539_create_grocery_types_table', 1),
(68, '2025_02_08_203551_create_grocery_categories_table', 1),
(69, '2025_02_08_203559_create_groceries_table', 1),
(70, '2025_02_08_203631_create_organization_types_table', 1),
(71, '2025_02_08_203638_create_organization_categories_table', 1),
(72, '2025_02_08_203650_create_organizations_table', 1),
(73, '2025_02_08_203714_create_national_strategies_table', 1),
(74, '2025_02_08_203726_create_policy_types_table', 1),
(75, '2025_02_08_203735_create_policy_categories_table', 1),
(76, '2025_02_08_203745_create_policies_table', 1),
(77, '2025_02_08_203800_create_guideline_categories_table', 1),
(78, '2025_02_08_203808_create_guidelines_table', 1),
(79, '2025_02_08_203821_create_standard_types_table', 1),
(80, '2025_02_08_203827_create_standards_table', 1),
(81, '2025_02_08_203852_create_regulatory_types_table', 1),
(82, '2025_02_08_203859_create_regulatory_categories_table', 1),
(83, '2025_02_08_204129_create_regulators_table', 1),
(84, '2025_02_08_204140_create_regulatory_requirements_table', 1),
(85, '2025_02_08_204148_create_regulations_table', 1),
(86, '2025_02_08_204200_create_laws_table', 1),
(87, '2025_02_08_204213_create_company_types_table', 1),
(88, '2025_02_08_204220_create_company_categories_table', 1),
(89, '2025_02_08_204237_create_companies_table', 1),
(90, '2025_02_08_204305_create_startup_categories_table', 1),
(91, '2025_02_08_204310_create_startups_table', 1),
(92, '2025_02_08_204340_create_co_founders_table', 1),
(93, '2025_02_09_031240_create_work_hours_table', 1),
(94, '2025_02_09_031258_create_past_performances_table', 1),
(95, '2025_02_09_031658_create_previous_works_table', 1),
(96, '2025_02_09_031710_create_portfolios_table', 1),
(97, '2025_02_09_031741_create_organization_experiences_table', 1),
(98, '2025_02_09_031753_create_organization_fincial_goals_table', 1),
(99, '2025_02_09_031812_create_organization_operational_goals_table', 1),
(100, '2025_02_09_031934_create_organization_photos_table', 1),
(101, '2025_02_09_032034_create_organization_capacities_table', 1),
(102, '2025_02_09_032110_create_social_links_table', 1),
(103, '2025_02_09_032841_create_service_categories_table', 1),
(104, '2025_02_09_032849_create_services_table', 1),
(105, '2025_02_09_032900_create_service_items_table', 1),
(106, '2025_02_09_032916_create_quotation_categories_table', 1),
(107, '2025_02_09_032922_create_quotations_table', 1),
(108, '2025_02_09_032928_create_quotation_items_table', 1),
(109, '2025_02_09_032948_create_abbreviations_table', 1),
(110, '2025_02_09_032959_create_key_terms_table', 1),
(111, '2025_02_09_033009_create_board_members_table', 1),
(112, '2025_02_09_033024_create_stakeholder_categories_table', 1),
(113, '2025_02_09_033032_create_stakeholders_table', 1),
(114, '2025_02_09_033045_create_stakeholder_expectations_table', 1),
(115, '2025_02_09_033058_create_stakeholder_concerns_table', 1),
(116, '2025_02_09_033108_create_strategic_plans_table', 1),
(117, '2025_02_09_033129_create_core_values_table', 1),
(118, '2025_02_09_033136_create_core_functions_table', 1),
(119, '2025_02_09_033154_create_stakeholder_mappings_table', 1),
(120, '2025_02_09_033223_create_strategic_objectives_table', 1),
(121, '2025_02_09_033249_create_strategic_goals_table', 1),
(122, '2025_02_09_033309_create_key_outputs_table', 1),
(123, '2025_02_09_033324_create_expected_outcomes_table', 1),
(124, '2025_02_09_033341_create_key_activities_table', 1),
(125, '2025_02_09_033354_create_timeframes_table', 1),
(126, '2025_02_09_033452_create_key_performance_indicators_table', 1),
(127, '2025_02_09_033516_create_lession_learnts_table', 1),
(128, '2025_02_09_033527_create_challenges_table', 1),
(129, '2025_02_09_033537_create_risks_table', 1),
(130, '2025_02_09_033556_create_risk_mitigations_table', 1),
(131, '2025_02_09_033657_create_s_w_o_t_s_table', 1),
(132, '2025_02_09_033711_create_p_e_s_t_e_l_s_table', 1),
(133, '2025_02_09_033732_create_p_e_s_t_e_l_positive_factors_table', 1),
(134, '2025_02_09_033740_create_p_e_s_t_e_l_negative_factors_table', 1),
(135, '2025_02_09_033757_create_focus_areas_table', 1),
(136, '2025_02_09_033858_create_investor_categories_table', 1),
(137, '2025_02_09_033903_create_investors_table', 1),
(138, '2025_02_09_033921_create_grant_types_table', 1),
(139, '2025_02_09_033930_create_grant_categories_table', 1),
(140, '2025_02_09_033935_create_grants_table', 1),
(141, '2025_02_09_033946_create_funding_types_table', 1),
(142, '2025_02_09_033952_create_funding_sources_table', 1),
(143, '2025_02_09_033957_create_fundings_table', 1),
(144, '2025_02_09_034033_create_sponsorship_categories_table', 1),
(145, '2025_02_09_034044_create_sponsorship_packages_table', 1),
(146, '2025_02_09_034105_create_sponsor_types_table', 1),
(147, '2025_02_09_034112_create_sponsor_categories_table', 1),
(148, '2025_02_09_034122_create_sponsors_table', 1),
(149, '2025_02_09_034150_create_donor_categories_table', 1),
(150, '2025_02_09_034155_create_donors_table', 1),
(151, '2025_02_09_034311_create_cooperating_partner_categories_table', 1),
(152, '2025_02_09_034320_create_cooperating_partners_table', 1),
(153, '2025_02_09_034352_create_partner_categories_table', 1),
(154, '2025_02_09_034358_create_partners_table', 1),
(155, '2025_02_09_034409_create_sub_partners_table', 1),
(156, '2025_02_09_034428_create_venue_types_table', 1),
(157, '2025_02_09_034445_create_venue_categories_table', 1),
(158, '2025_02_09_034456_create_venues_table', 1),
(159, '2025_02_09_034525_create_session_fees_table', 1),
(160, '2025_02_09_034539_create_speaker_categories_table', 1),
(161, '2025_02_09_034547_create_speakers_table', 1),
(162, '2025_02_09_034607_create_exhibitor_fees_table', 1),
(163, '2025_02_09_034616_create_exhibitor_types_table', 1),
(164, '2025_02_09_034623_create_exhibitor_categories_table', 1),
(165, '2025_02_09_034628_create_exhibitors_table', 1),
(166, '2025_02_09_034642_create_genres_table', 1),
(167, '2025_02_09_034659_create_artist_types_table', 1),
(168, '2025_02_09_034707_create_artist_categories_table', 1),
(169, '2025_02_09_034712_create_artists_table', 1),
(170, '2025_02_09_034746_create_carter_categories_table', 1),
(171, '2025_02_09_034752_create_carters_table', 1),
(172, '2025_02_09_034813_create_event_fees_table', 1),
(173, '2025_02_09_034832_create_field_trip_fees_table', 1),
(174, '2025_02_09_034901_create_event_types_table', 1),
(175, '2025_02_09_034908_create_event_categories_table', 1),
(176, '2025_02_09_034916_create_events_table', 1),
(177, '2025_02_09_034927_create_event_schedules_table', 1),
(178, '2025_02_09_034937_create_event_registrations_table', 1),
(179, '2025_02_09_035021_create_participants_table', 1),
(180, '2025_02_09_035221_create_event_attendances_table', 1),
(181, '2025_02_09_035235_create_ticket_types_table', 1),
(182, '2025_02_09_035244_create_ticket_categories_table', 1),
(183, '2025_02_09_035250_create_tickets_table', 1),
(184, '2025_02_09_035301_create_tax_authorities_table', 1),
(185, '2025_02_09_035308_create_tax_types_table', 1),
(186, '2025_02_09_035317_create_tax_categories_table', 1),
(187, '2025_02_09_035327_create_tax_rates_table', 1),
(188, '2025_02_09_035333_create_taxes_table', 1),
(189, '2025_02_09_035341_create_account_types_table', 1),
(190, '2025_02_09_035349_create_account_categories_table', 1),
(191, '2025_02_09_035401_create_bank_accounts_table', 1),
(192, '2025_02_09_035408_create_accounts_table', 1),
(193, '2025_02_09_035423_create_bank_statements_table', 1),
(194, '2025_02_09_035436_create_wallet_types_table', 1),
(195, '2025_02_09_035444_create_wallet_categories_table', 1),
(196, '2025_02_09_035450_create_wallets_table', 1),
(197, '2025_02_09_035502_create_asset_types_table', 1),
(198, '2025_02_09_035508_create_asset_categories_table', 1),
(199, '2025_02_09_035518_create_assets_table', 1),
(200, '2025_02_09_035523_create_i_c_t_assets_table', 1),
(201, '2025_02_09_035539_create_depreciation_methods_table', 1),
(202, '2025_02_09_035553_create_asset_depreciations_table', 1),
(203, '2025_02_09_035613_create_budget_types_table', 1),
(204, '2025_02_09_035629_create_budgets_table', 1),
(205, '2025_02_09_035638_create_budget_categories_table', 1),
(206, '2025_02_09_035645_create_budget_transactions_table', 1),
(207, '2025_02_09_035704_create_budget_narratives_table', 1),
(208, '2025_02_09_035719_create_expenditures_table', 1),
(209, '2025_02_09_035729_create_revenue_sources_table', 1),
(210, '2025_02_09_035738_create_revenues_table', 1),
(211, '2025_02_09_035753_create_financial_tags_table', 1),
(212, '2025_02_09_035759_create_goals_table', 1),
(213, '2025_02_09_035843_create_goal_types_table', 1),
(214, '2025_02_09_035853_create_goals_table', 1),
(215, '2025_02_09_035858_create_sub_goals_table', 1),
(216, '2025_02_09_035911_create_goal_action_plans_table', 1),
(217, '2025_02_09_035925_create_financial_priorities_table', 1),
(218, '2025_02_09_035954_create_saving_types_table', 1),
(219, '2025_02_09_040000_create_saving_goals_table', 1),
(220, '2025_02_09_040009_create_saving_products_table', 1),
(221, '2025_02_09_040024_create_savings_table', 1),
(222, '2025_02_09_040042_create_retirement_categories_table', 1),
(223, '2025_02_09_040051_create_retirement_plans_table', 1),
(224, '2025_02_09_040103_create_income_categories_table', 1),
(225, '2025_02_09_040110_create_income_sources_table', 1),
(226, '2025_02_09_040117_create_incomes_table', 1),
(227, '2025_02_09_040132_create_debt_types_table', 1),
(228, '2025_02_09_040138_create_debt_categories_table', 1),
(229, '2025_02_09_040142_create_debts_table', 1),
(230, '2025_02_09_040154_create_debt_payments_table', 1),
(231, '2025_02_09_040359_create_expense_categories_table', 1),
(232, '2025_02_09_040410_create_expense_sub_catgories_table', 1),
(233, '2025_02_09_040421_create_expenses_table', 1),
(234, '2025_02_09_040429_create_journals_table', 1),
(235, '2025_02_09_040435_create_journal_items_table', 1),
(236, '2025_02_09_040446_create_brand_types_table', 1),
(237, '2025_02_09_040453_create_brand_categories_table', 1),
(238, '2025_02_09_040501_create_brands_table', 1),
(239, '2025_02_09_040523_create_supplier_types_table', 1),
(240, '2025_02_09_040534_create_supplier_categories_table', 1),
(241, '2025_02_09_040546_create_suppliers_table', 1),
(242, '2025_02_09_040558_create_vendor_types_table', 1),
(243, '2025_02_09_040608_create_vendor_categories_table', 1),
(244, '2025_02_09_040612_create_vendors_table', 1),
(245, '2025_02_09_040629_create_customer_segment_categories_table', 1),
(246, '2025_02_09_040634_create_customer_segments_table', 1),
(247, '2025_02_09_040643_create_customers_table', 1),
(248, '2025_02_09_040650_create_units_table', 1),
(249, '2025_02_09_040701_create_product_types_table', 1),
(250, '2025_02_09_040708_create_product_categories_table', 1),
(251, '2025_02_09_040714_create_products_table', 1),
(252, '2025_02_09_040723_create_carts_table', 1),
(253, '2025_02_09_040728_create_orders_table', 1),
(254, '2025_02_09_040739_create_order_items_table', 1),
(255, '2025_02_09_040755_create_purchase_requisitions_table', 1),
(256, '2025_02_09_040811_create_purchase_requisition_items_table', 1),
(257, '2025_02_09_040818_create_purchase_orders_table', 1),
(258, '2025_02_09_040822_create_purchase_order_items_table', 1),
(259, '2025_02_09_040839_create_sales_orders_table', 1),
(260, '2025_02_09_040848_create_sales_order_items_table', 1),
(261, '2025_02_09_040904_create_invoices_table', 1),
(262, '2025_02_09_040914_create_invoice_items_table', 1),
(263, '2025_02_09_040928_create_voucher_categories_table', 1),
(264, '2025_02_09_040933_create_vouchers_table', 1),
(265, '2025_02_09_040937_create_voucher_items_table', 1),
(266, '2025_02_09_041033_create_departments_table', 1),
(267, '2025_02_09_041049_create_department_functions_table', 1),
(268, '2025_02_09_041057_create_department_resources_table', 1),
(269, '2025_02_09_041106_create_shifts_table', 1),
(270, '2025_02_09_041123_create_job_positions_table', 1),
(271, '2025_02_09_041128_create_job_types_table', 1),
(272, '2025_02_09_041144_create_job_responsibilities_table', 1),
(273, '2025_02_09_041155_create_job_skills_table', 1),
(274, '2025_02_09_041204_create_job_qualifications_table', 1),
(275, '2025_02_09_041221_create_employees_table', 1),
(276, '2025_02_09_041226_create_employee_documents_table', 1),
(277, '2025_02_09_041246_create_attendances_table', 1),
(278, '2025_02_09_041257_create_salaries_table', 1),
(279, '2025_02_09_041303_create_salary_advances_table', 1),
(280, '2025_02_09_041314_create_payrolls_table', 1),
(281, '2025_02_09_041326_create_performance_goals_table', 1),
(282, '2025_02_09_041332_create_performance_metrics_table', 1),
(283, '2025_02_09_041351_create_performance_reviews_table', 1),
(284, '2025_02_09_041415_create_organization_reviews_table', 1),
(285, '2025_02_09_041443_create_leave_types_table', 1),
(286, '2025_02_09_041450_create_leave_requests_table', 1),
(287, '2025_02_09_041457_create_leave_balances_table', 1),
(288, '2025_02_09_041520_create_timesheets_table', 1),
(289, '2025_02_09_041528_create_compensation_table', 1),
(290, '2025_02_09_041541_create_deductions_table', 1),
(291, '2025_02_09_041557_create_allowances_table', 1),
(292, '2025_02_09_041602_create_benefits_table', 1),
(293, '2025_02_09_041616_create_employee_contracts_table', 1),
(294, '2025_02_09_041633_create_job_vancancy_types_table', 1),
(295, '2025_02_09_041642_create_job_vancancy_categories_table', 1),
(296, '2025_02_09_041653_create_job_vancancies_table', 1),
(297, '2025_02_09_041658_create_job_vancancy_details_table', 1),
(298, '2025_02_09_041709_create_job_vancancy_responsibilities_table', 1),
(299, '2025_02_09_041718_create_job_vancancy_skills_table', 1),
(300, '2025_02_09_041729_create_job_vancancy_attachments_table', 1),
(301, '2025_02_09_041743_create_interviews_table', 1),
(302, '2025_02_09_041755_create_interview_questions_table', 1),
(303, '2025_02_09_041804_create_interview_answers_table', 1),
(304, '2025_02_09_041820_create_hires_table', 1),
(305, '2025_02_09_041825_create_hire_attachments_table', 1),
(306, '2025_02_09_041838_create_exit_interviews_table', 1),
(307, '2025_02_09_041849_create_exit_attachments_table', 1),
(308, '2025_02_09_042007_create_training_programs_table', 1),
(309, '2025_02_09_042030_create_training_instructors_table', 1),
(310, '2025_02_09_042044_create_training_modules_table', 1),
(311, '2025_02_09_042052_create_training_lessions_table', 1),
(312, '2025_02_09_042102_create_training_resources_table', 1),
(313, '2025_02_09_042109_create_training_videos_table', 1),
(314, '2025_02_09_042121_create_training_enrollments_table', 1),
(315, '2025_02_09_042130_create_training_progress_table', 1),
(316, '2025_02_09_042141_create_training_participants_table', 1),
(317, '2025_02_09_042156_create_training_assessments_table', 1),
(318, '2025_02_09_042203_create_training_feedback_table', 1),
(319, '2025_02_09_042212_create_training_certificates_table', 1),
(320, '2025_02_09_042220_create_training_surveys_table', 1),
(321, '2025_02_09_042237_create_training_survey_responses_table', 1),
(322, '2025_02_09_042248_create_lenders_table', 1),
(323, '2025_02_09_042301_create_borrowers_table', 1),
(324, '2025_02_09_042311_create_loan_types_table', 1),
(325, '2025_02_09_042323_create_loan_categories_table', 1),
(326, '2025_02_09_042332_create_loan_products_table', 1),
(327, '2025_02_09_042337_create_loan_rates_table', 1),
(328, '2025_02_09_042345_create_loan_terms_table', 1),
(329, '2025_02_09_042403_create_loan_payment_schedules_table', 1),
(330, '2025_02_09_042412_create_interest_rates_table', 1),
(331, '2025_02_09_042421_create_loans_table', 1),
(332, '2025_02_09_042434_create_collaterals_table', 1),
(333, '2025_02_09_042444_create_loan_documents_table', 1),
(334, '2025_02_09_042455_create_loan_agreements_table', 1),
(335, '2025_02_09_042507_create_loan_approvals_table', 1),
(336, '2025_02_09_042513_create_loan_balances_table', 1),
(337, '2025_02_09_042525_create_loan_payments_table', 1),
(338, '2025_02_09_042533_create_late_loan_payments_table', 1),
(339, '2025_02_09_042542_create_loan_defaults_table', 1),
(340, '2025_02_09_042554_create_loan_collections_table', 1),
(341, '2025_02_09_042558_create_loan_collection_notes_table', 1),
(342, '2025_02_09_042611_create_loan_reminders_table', 1),
(343, '2025_02_09_042620_create_loan_histories_table', 1),
(344, '2025_02_09_042627_create_loan_tasks_table', 1),
(345, '2025_02_09_042632_create_loan_task_items_table', 1),
(346, '2025_02_09_042642_create_loan_reviews_table', 1),
(347, '2025_02_09_042657_create_loan_portfolios_table', 1),
(348, '2025_02_09_042709_create_transaction_types_table', 1),
(349, '2025_02_09_042716_create_sage_transaction_types_table', 1),
(350, '2025_02_09_042724_create_transactions_table', 1),
(351, '2025_02_09_042738_create_payment_types_table', 1),
(352, '2025_02_09_042741_create_payments_table', 1),
(353, '2025_02_09_042748_create_payment_items_table', 1),
(354, '2025_02_09_042803_create_competitor_categories_table', 1),
(355, '2025_02_09_042808_create_competitors_table', 1),
(356, '2025_02_09_042830_create_business_cards_table', 1),
(357, '2025_02_09_042841_create_client_categories_table', 1),
(358, '2025_02_09_042845_create_clients_table', 1),
(359, '2025_02_09_042903_create_collaborators_table', 1),
(360, '2025_02_09_042912_create_message_types_table', 1),
(361, '2025_02_09_042919_create_message_categories_table', 1),
(362, '2025_02_09_042923_create_messages_table', 1),
(363, '2025_02_09_042929_create_message_attachments_table', 1),
(364, '2025_02_09_042944_create_contact_us_table', 1),
(365, '2025_02_09_042956_create_customer_queries_table', 1),
(366, '2025_02_09_043016_create_faq_categories_table', 1),
(367, '2025_02_09_043024_create_faqs_table', 1),
(368, '2025_02_09_043029_create_faq_items_table', 1),
(369, '2025_02_09_043036_create_teams_table', 1),
(370, '2025_02_09_043044_create_testimonials_table', 1),
(371, '2025_02_09_043058_create_post_tags_table', 1),
(372, '2025_02_09_043102_create_post_types_table', 1),
(373, '2025_02_09_043107_create_post_categories_table', 1),
(374, '2025_02_09_043113_create_posts_table', 1),
(375, '2025_02_09_043116_create_post_likes_table', 1),
(376, '2025_02_09_043143_create_post_tag_table', 1),
(377, '2025_02_09_043151_create_post_user_table', 1),
(378, '2025_02_09_043220_create_post_comments_table', 1),
(379, '2025_02_09_043224_create_post_comment_replies_table', 1),
(380, '2025_02_09_043235_create_galleries_table', 1),
(381, '2025_02_09_043250_create_slide_banners_table', 1),
(382, '2025_02_09_043259_create_why_us_table', 1),
(383, '2025_02_09_043305_create_web_sections_table', 1),
(384, '2025_02_09_043317_create_web_section_items_table', 1),
(385, '2025_02_09_043326_create_call_to_actions_table', 1),
(386, '2025_02_09_043340_create_value_prop_types_table', 1),
(387, '2025_02_09_043348_create_value_prop_categories_table', 1),
(388, '2025_02_09_043406_create_value_propositions_table', 1),
(389, '2025_02_09_043421_create_main_activity_categories_table', 1),
(390, '2025_02_09_043425_create_main_activities_table', 1),
(391, '2025_02_09_043430_create_main_activity_details_table', 1),
(392, '2025_02_09_043441_create_about_us_table', 1),
(393, '2025_02_09_043455_create_workspaces_table', 1),
(394, '2025_02_09_043506_create_programme_types_table', 1),
(395, '2025_02_09_043514_create_programme_categories_table', 1),
(396, '2025_02_09_043518_create_programmes_table', 1),
(397, '2025_02_09_043527_create_sub_programmes_table', 1),
(398, '2025_02_09_043549_create_programme_goals_table', 1),
(399, '2025_02_09_043555_create_programme_objectives_table', 1),
(400, '2025_02_09_043612_create_programme_key_results_table', 1),
(401, '2025_02_09_043625_create_programme_output_indicators_table', 1),
(402, '2025_02_09_043748_create_programme_targets_table', 1),
(403, '2025_02_09_043818_create_project_groups_table', 1),
(404, '2025_02_09_043825_create_project_types_table', 1),
(405, '2025_02_09_043835_create_project_categories_table', 1),
(406, '2025_02_09_043847_create_project_tags_table', 1),
(407, '2025_02_09_043854_create_projects_table', 1),
(408, '2025_02_09_043912_create_project_tag_table', 1),
(409, '2025_02_09_043917_create_project_images_table', 1),
(410, '2025_02_09_043929_create_project_stakeholders_table', 1),
(411, '2025_02_09_043938_create_project_milestones_table', 1),
(412, '2025_02_09_043947_create_project_deliverables_table', 1),
(413, '2025_02_09_043956_create_project_teams_table', 1),
(414, '2025_02_09_044007_create_project_requirements_table', 1),
(415, '2025_02_09_044020_create_project_budgets_table', 1),
(416, '2025_02_09_044034_create_project_budget_categories_table', 1),
(417, '2025_02_09_044041_create_project_budget_transactions_table', 1),
(418, '2025_02_09_044056_create_project_risks_table', 1),
(419, '2025_02_09_044206_create_project_challenges_table', 1),
(420, '2025_02_09_044220_create_project_change_requests_table', 1),
(421, '2025_02_09_044233_create_project_resources_table', 1),
(422, '2025_02_09_044242_create_project_attachments_table', 1),
(423, '2025_02_09_044250_create_project_comments_table', 1),
(424, '2025_02_09_044255_create_project_comment_replies_table', 1),
(425, '2025_02_09_044311_create_task_groups_table', 1),
(426, '2025_02_09_044320_create_task_types_table', 1),
(427, '2025_02_09_044328_create_task_categories_table', 1),
(428, '2025_02_09_044333_create_tasks_table', 1),
(429, '2025_02_09_044340_create_sub_tasks_table', 1),
(430, '2025_02_09_044350_create_task_attachments_table', 1),
(431, '2025_02_09_044359_create_task_comments_table', 1),
(432, '2025_02_09_044403_create_task_comment_replies_table', 1),
(433, '2025_02_09_044415_create_contact_types_table', 1),
(434, '2025_02_09_044421_create_contact_categories_table', 1),
(435, '2025_02_09_044426_create_contacts_table', 1),
(436, '2025_02_09_044442_create_opportunity_categories_table', 1),
(437, '2025_02_09_044445_create_opportunities_table', 1),
(438, '2025_02_09_044455_create_lead_categories_table', 1),
(439, '2025_02_09_044502_create_leads_table', 1),
(440, '2025_02_16_025128_create_document_types_table', 1),
(441, '2025_02_16_025139_create_document_categories_table', 1),
(442, '2025_02_16_025148_create_document_sub_categories_table', 1),
(443, '2025_02_16_025213_create_folders_table', 1),
(444, '2025_02_16_025220_create_sub_folders_table', 1),
(445, '2025_02_16_025234_create_documents_table', 1),
(446, '2025_02_16_025252_create_files_table', 1),
(447, '2025_02_16_025303_create_file_versions_table', 1),
(448, '2025_02_16_025318_create_audit_logs_table', 1),
(449, '2025_02_16_025603_create_mail_types_table', 1),
(450, '2025_02_16_025619_create_mail_categories_table', 1),
(451, '2025_02_16_025643_create_emails_table', 1),
(452, '2025_03_11_014113_create_notifications_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `national_strategies`
--

CREATE TABLE `national_strategies` (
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
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `opportunities`
--

CREATE TABLE `opportunities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `contact_category` int(11) DEFAULT NULL,
  `contact_type` int(11) DEFAULT NULL,
  `name` int(11) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `about` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `industry_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `town_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `founded` date DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `opportunity_categories`
--

CREATE TABLE `opportunity_categories` (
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
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `number` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `ref` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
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
-- Table structure for table `organizations`
--

CREATE TABLE `organizations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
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
  `certified_invoicing_system` varchar(255) DEFAULT NULL,
  `zra_representative` varchar(255) DEFAULT NULL,
  `zra_representative_email` varchar(255) DEFAULT NULL,
  `zra_representative_phone_1` varchar(255) DEFAULT NULL,
  `zra_representative_phone_2` varchar(255) DEFAULT NULL,
  `efd_solution` varchar(255) DEFAULT NULL,
  `efd_accredited` varchar(255) DEFAULT NULL,
  `zra_smart_invoice` varchar(255) DEFAULT NULL,
  `boz_operator_institution` varchar(255) DEFAULT NULL,
  `month_year_of_designation` varchar(255) DEFAULT NULL,
  `boz_designation` varchar(255) DEFAULT NULL,
  `payment_system_category` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `specialties` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization_capacities`
--

CREATE TABLE `organization_capacities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization_categories`
--

CREATE TABLE `organization_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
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
-- Table structure for table `organization_experiences`
--

CREATE TABLE `organization_experiences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization_fincial_goals`
--

CREATE TABLE `organization_fincial_goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization_operational_goals`
--

CREATE TABLE `organization_operational_goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization_photos`
--

CREATE TABLE `organization_photos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization_reviews`
--

CREATE TABLE `organization_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reviewer_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `review_date` date DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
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
-- Table structure for table `organization_types`
--

CREATE TABLE `organization_types` (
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
-- Table structure for table `package_durations`
--

CREATE TABLE `package_durations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_fee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `exhibitor_fee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_fee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sponsorship_package_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_method` varchar(255) NOT NULL,
  `proof_of_payment` varchar(255) DEFAULT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `student_id_back` varchar(255) DEFAULT NULL,
  `field_trips` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`field_trips`)),
  `field_trip_fees` varchar(255) DEFAULT NULL,
  `paid` tinyint(1) NOT NULL DEFAULT 0,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `terms_agreed` tinyint(1) NOT NULL DEFAULT 0,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `partner_category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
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
  `photo` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `initials` varchar(255) DEFAULT NULL,
  `status` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `partners`
--

INSERT INTO `partners` (`id`, `partner_category_id`, `name`, `slug`, `email`, `phone`, `address`, `street`, `area`, `city`, `province`, `country`, `country_id`, `province_id`, `city_id`, `logo`, `photo`, `about`, `initials`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 3, 'Action for Water', 'action-for-water', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/action-for-water.png', NULL, 'Action for Water (AfW) is a Zambian non-profit organisation where water and development experts take action and advocate for better water resources management. Its vision is a water secure Zambia where water is managed equitably and sustainably for human well-being and socio-economic development. Action for Water is a LuWSI partner that supports and advocates for flexible, effective and innovative water governance and management.', 'AfW', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 3, 'BORDA Zambia', 'borda-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/borda_zambia_office_rgb.png', NULL, 'The Bremen Overseas Research and Development Association Zambia (BORDA Zambia) is a Zambian civil society organisation specialised in the fields of sustainable environmental protection through development of integrative sanitation solutions in solid waste management, wastewater treatment, faecal sludge management and capacity building in operations, maintenance and management of sanitation projects. The organisation’s activities extend to all levels of interventions of fostering sustainable and attentive handling of natural resources, securing basic human rights and making neighbourhoods more liveable by strengthening social structures, developing and implementing on-site innovative approaches in order to promote project ownership thereby contribute towards the attainment of the Sustainable Development Goals (SDG\'s).', 'BORDA', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 2, 'Coca Cola Beverages Africa', 'coca-cola-beverages-africa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/coca-cola.png', NULL, 'Coca-Cola Beverages Africa (CCBA) is the  eighth largest Coca-Cola bottling partner worldwide and the biggest on the African continent serving 13 countries in sub-Saharan Africa. CCBA is leading the way as a responsible business in Africa by focusing on accelerating growth and social development in thier value chain and making clear commitments on waste, energy, water and land use.', 'Coca Cola', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, 2, 'Drillers Association In Zambia', 'drillers-association-in-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/daz.png', NULL, 'Drillers Association of Zambia is a consortium that represents the interests of drilling companies. There are over 300 registered drilling companies in Zambia which has led to very high competition. Hence the need for an association that can make sure that drilling companies adhere to the groundwater regulations and provisions of the Water Resources Management Act which was adopted in 2011. DAZ also provides Water Resources Management Authority (WARMA) with monitoring data so as to analyse the groundwater situation.', 'DAZ', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, 4, 'Deutsche Gesellschaft für Internationale Zusammenarbeit', 'deutsche-gesellschaft-fur-internationale-zusammenarbeit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/giz.png', NULL, 'The Deutsche Gesellschaft für Internationale Zusammenarbeit (GIZ) is the implementing agency of the German Federal Ministry for Economic Cooperation and Development and has been working in Zambia since 1966. GIZ has been involved in LuWSI from its inception supporting in the implementation of projects and the running of the secretariat.', 'GIZ', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, 4, 'Habitat for Humanity Zambia', 'habitat-for-humanity-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/habitat-for-humanity.jpg', NULL, 'Habitat for Humanity Zambia is a Non-Profit, Non-Governmental Housing Organization whose mandate is to enable the low income families in Zambia access decent and affordable shelter. Habitat Zambia runs a number of programs to address the housing, water and sanitation needs in the country which include construction of housing for the vulnerable in society and installation of boreholes and water kiosks', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, 2, 'Lusaka Water And Sewerage Company', 'lusaka-water-and-sewerage-company', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/lwsc.png', NULL, 'Lusaka Water and Sewerage Company (LWSC) is a Commercial Water Utility providing water and sanitation services to Lusaka Province. The Company was established in 1988 under the Companies Act and commenced operations in 1990. LWSC aims to provide quality water and sanitation services at a commercially and environmentally sustainable level to the delight of customers and other stakeholders. LWSC is involved in the Wellfield Protection Projects and the Education and Awareness campaign being done under LuWSI.', 'LWSC', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, 1, 'Lusaka City Council', 'lusaka-city-council', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/lusaka-city.png', NULL, 'Lusaka City Council (LCC) is a corporate body and agent of central government that provides services to residents of Lusaka city under the Local Government Act CAP 281 of 1991. LCC provides services in order to improve the quality of life for residents, workers, visitors or business owners in the City of Lusaka. LCC is a LuWSI partner that is committed to water security.', 'LCC', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, 1, 'National Water Supply and Sanitation Council', 'national-water-supply-and-sanitation-council', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/nwasco.png', NULL, 'The National Water Supply and Sanitation Council (NWASCO) was established by the Water Supply and Sanitation Act No. 28 of 1997, to regulate water providers for efficiency and sustainability of water supply and sanitation service provision. NWASCO has a role of ensuring safe, affordable and sustainable water supply and sanitation services for all. As a LuWSI partner, NWASCO is hosting the LuWSI secretariat and is involved in all LuWSI Projects.', 'NWASCO', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(10, 2, 'Natural Valley Limited', 'natural-valley-limited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/manzi-valley.png', NULL, 'Natural Valley Ltd is a bottled water manufacturer and distributor. It was established in 2000, with the aim of providing an exceptional hydration and refreshment experience through its bottled water. It is the producer of the renowned bottled water MANZIVALLEY® which was one of the first bottled water products in Zambia and is the leading product on the Zambian bottle water market. Natural Valley Ltd is committed to be a financially successful company that is a premier provider of highest quality products and services, with a commitment to total customer satisfaction and contribution towards improvement of our society and environment', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(11, 3, 'NGO WASH Forum', 'ngo-wash-forum', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/ngo-wash-forum.png', NULL, 'The Zambia NGO WASH FORUM is a membership network of NGOs and CSOs working in water, sanitation and hygiene in Zambia. Since its inception in 2007, the Forum’s mandate has been to influence and support improved and sustainable service delivery of water, sanitation and hygiene facilities through advocacy and strengthening civil society participation and coordination. The Zambia NGO WASH Forum seeks to influence and support improved performance of the water and sanitation sector for equitable and sustainable service delivery in Zambia.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(12, 4, 'OXFAM', 'oxfam', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/oxfam.png', NULL, 'Oxfam has been active in Zambia since the early 1980s and its goal is to reduce poverty and inequality by transforming Zambia’s growth model in favour of people living in poverty and significantly advance women’s rights. Working with partners and stakeholders through networks Oxfam in Zambia direction for work is set in four domains of change; Agriculture, Resource Governance, Women\'s Rights and Humanitarian preparedness and response.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(13, 3, 'Plant A Million Zambia', 'plant-a-million-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/plant-a-million-zambia.png', NULL, 'Plant A Million Zambia is an organisation tackling deforestation and climate change by planting trees and fighting poverty through economic empowerment of communities. The work pillars are centred around the 3Es: 1. Education – change starts with knowledge 2. Economy - value chains around plants, and 3. Ecology - water protection for living, drinking, agriculture, and energy). The mission is greening Zambia and leaving a lasting impact for our future our children and youth.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(14, 3, 'People\'s Process on Housing and Poverty in Zambia', 'peoples-process-on-housing-and-poverty-in-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/people-process-on-housing-and-poverty-in-zambia.png', NULL, 'People\'s Process on Housing and Poverty in Zambia (PPHPZ) was established in 2005 to support the work of the Zambia Homeless and Poor People’s Federation (ZHPPF); a grassroots movement of people living in informal settlements. The PPHPZ-ZHPPF alliance strives to empower grassroots communities have access to decent and affordable land, housing, basic services including water and sanitation and promote sustainable livelhoods. Through its work, the alliance has supported over 1,000 households gain access to decent and affordable water and sanitation services through its community-led water and sanitation interventions.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(15, 4, 'ROCKBlue', 'rockblue', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/rockblue.png', NULL, 'ROCKBlue is a South African Based non –profit organization registered in the United States and South Africa. They focus on the provision of water and sanitation in large population centers of the developing world and making a serious contribution to SDG 6. They are currently working in five countries, with 18 towns/cities. ROCKBlue provides management-level advisory and mentorship support to their partners.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(16, 3, 'Sunshine Group Zambia', 'sunshine-group-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/sunshine-zambia.png', NULL, 'Sunshine Group Zambia (SGZ) dreams of zero waste towns and cities throughout Zambia. The vision of Sunshine group Zambia is to Create Zero Waste Living Spaces throughout Zambia by 2030 and targets to hit 100 000kgs of recyclable waste. SGZ hopes to create a platform that seeks to bring together government, academics, scientists, sector experts and youths to discuss environmental sustainability mainstreaming as a solution to land degradation, improved solid waste management and climate change, in the context of 7NDP and 2030 Sustainable Development Goals. SGZ is managing solid waste in the Zambia Agricultural and Commercial Show Society grounds as part of their research work to improve the waste management sector. SGZ plans on ensuring that solid waste particularly plastic waste (PET, HDPE and LDPE) is not burnt or taken to Chunga damp site through the point gen waste sorting program (Waste Transfer Stations). SGZ major objectives are: to ensure recyclable waste DOES NOT end up at the Chunga Dump Site or burnt; Promote the best practices of sustainable solid waste management and Bridge the existing gaps in the solid waste management sector', 'SGZ', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(17, 4, 'The Nature Conservancy', 'the-nature-conservancy', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/the-nature-conservancy.png', NULL, 'The Nature Conservancy (TNC) is the leading conservation organization working in Zambia and in more than 70 countries to conserve the lands and waters on which all life depends. TNC envisions a world where the diversity of life thrives, and people act to conserve nature for its own sake and its ability to fulfil our needs and enrich our lives. TNC has collaborated with LuWSI to promote water security in Lusaka.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(18, 1, 'The University of Zambia', 'the-university-of-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/unza.png', NULL, 'The University of Zambia (UNZA) is the oldest and largest university in Zambia. LuWSI has collaborated with UNZA through the Integrated Water Resources Management Unit and the Department of Geography and Environmental Studies. The Department is part of the multidisciplinary Future Resilience in Cities and Lands (FRACTAL) project. It is through UNZA that LuWSI is linked to FRACTAL. UNZA as a LuWSI partner is involved in knowledge management and capacity building.', 'UNZA', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(19, 4, 'United Nations Children\'s Fund', 'united-nations-childrens-fund', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/unicef.png', NULL, 'The United Nations Children\'s Fund (UNICEF) is a United Nations (UN) programme that provides humanitarian and developmental assistance to children and mothers in developing countries. UNICEF defends the rights of every child across the globe. UNICEF is a LuWSI partner that is concerned about limited access to water and sanitation facilities by children. The rights of children are being disregarded when they have the colossal task of collecting water, which is a high cost with far reaching effects on them. This is because water collection can take time away from their education and sometimes even prevent their attending school altogether. When the children do attend school, water and sanitation facilities are often poor. A lack of access to clean and safe water leads to diseases like diarrhoea and cholera, among others. The task of collecting water can also affect the health of the whole family and particularly of children. When water is collected from a safe source, the fact that it has to be transported and stored increases the risk of faecal contamination by the time it is consumed.', 'UNICEF', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(20, 3, 'Village Water Zambia', 'village-water-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/vwz.png', NULL, 'Village Water Zambia is a non-governmental organisation (NGO) that centres on water, sanitation, health and livelihoods in the rural and peri-urban communities and schools in Zambia. Village Water Zambia is a LuWSI partner that seeks to make safe water accessible to poor people by facilitating and increasing access to reliable, safe, clean, drinking water supply and sanitation facilities', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(21, 4, 'WaterAid Zambia', 'wateraid-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/water_aid.png', NULL, 'WaterAid is an international independent organisation dedicated exclusively to the provision of safe domestic water supply, sanitation and hygiene education to the world\'s poorest. WaterAid works with their partners to realise their vision of a world where everyone has access to these basic human rights. These basic human rights underpin health, education and livelihoods and form the first, essential step in overcoming poverty. WaterAid works with local partners, who understand local issues, and provide them with the skills and support to help communities set up and manage practical and sustainable projects that meet their real needs. WaterAid also works locally and internationally to influence policy and practice and ensure water and sanitation\'s vital role in reducing poverty is recognised.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(22, 4, 'Water and Sanitation for the Urban Poor', 'water-and-sanitation-for-the-urban-poor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/water_aid.png', NULL, 'Water and Sanitation for the Urban Poor Water and Sanitation for the Urban Poor is an organisation working in Zambia with water companies, service providers and governing bodies to improve access to safe water and sanitation for urban communities. WSUP\'s goal is to mobilise more resources that will benefit residents in the lowest-income urban areas. This includes public and private investment and improving the targeting and effectiveness of large-scale investment by international organisations', 'WSUP', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(23, 3, 'Water and Sanitation Association of Zambia', 'water-and-sanitation-association-of-zambia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/wasaza.png', NULL, 'The Water and Sanitation Association of Zambia (WASAZA) was established IN 1999 with the vision of achieving a well-managed and efficient water and sanitation sector with competent water professionals and researchers. WASAZA has played a pivotal role in advocating for the development, effective management and scale-up of water and sanitation technologies in urban, peri-urban, and rural communities of Zambia. WASAZA is a LuWSI Partner who aims to be a pioneer in enhancing capacity in the water sector through training, collaboration, networking, and research.', 'WASAZA ', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(24, 3, 'Women for Change', 'women-for-change', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/wfc.png', NULL, 'Women for Change (WfC) is a Zambian gender-focused non-governmental organisation (NGO) which works with rural communities, especially women and children in order to contribute towards sustainable development. WfC is a LuWSI partner that sees the need to improve the quality of life for women and girls and so demand that they have their basic rights such as access to adequate clean water', 'WfC ', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(25, 4, 'World Wide Fund for Nature', 'world-wide-fund-for-nature', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/wwf.jpg', NULL, 'World Wide Fund for Nature (WWF) Zambia was established in 1962 to support conservation of natural resources in Zambia. WWF has a vision to secure the environment, natural resources and biodiversity in Zambia and ensure sustainable management of these for people and nature. Thus they have collaborated with LuWSI in their mission to conserve Zambia\'s biodiversity upon which the nation\'s economy and livelihoods largely depend', 'WWF ', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(26, 1, 'Zambia Environmental Management Agency', 'zambia-environmental-management-agency', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/zema.png', NULL, 'Zambia Environmental Management Agency (ZEMA) is an independent environmental regulator and coordinating agency, established through an Act of Parliament, the Environmental Management Act no 12 of 2011. It is mandated to do all such things as are necessary to protect the environment and control pollution, so as to provide for the health and welfare of persons, animals, plants and the environment.', 'ZEMA ', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(27, 2, 'Zambian Breweries Plc', 'zambian-breweries-plc', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/zb.png', NULL, 'Zambian Breweries Plc produces clear beers such as Mosi, Castle, Carling Black Label and Eagle as well as the Coca-Cola brands. ZB is a LuWSI partner that is committed to the protection of nature, demonstrated by its preservation of the Itawa Springs in Ndola. ZB is also working to create a Better World through its Manja Pamodzi initiative to clean up packaging waste in Lusaka, partnering with LuWSI, Lusaka City Council, Millennium Challenge Account, ZEMA and others.', 'ZB ', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(28, 2, 'Zambia Association of Manufacturers', 'zambia-association-of-manufacturers', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/zam.jpg', NULL, '', 'ZAM', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(29, 1, 'Zambia Institute of Mass Communication', 'zambia-institute-of-mass-communication', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/zamcom.png', NULL, 'The Zambia institute of Mass Communication (ZAMCOM) is an independent professional media training institute that provides excellent communication and media professional standards and skills. ZAMCOM effectively uses the media and renders support for the realization of national, cultural, economic, social and political development goals including access to adequate safe water. ZAMCOM has trained a group of journalists, the WASHE Network, who have the right skills and knowledge to report efficiently on issues in the water sector.', 'ZAMCOM', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(30, 2, 'Zambia Chamber of Commerce and Industry', 'zambia-chamber-of-commerce-and-industry', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/zcci.png', NULL, 'The Zambia Chamber of Commerce and Industry (ZACCI) represent several thousand businesses in the country in various sizes and sectors. ZACCI offers a range of services to its members and represents private sector interests in continuous dialogue with government for the benefit of Zambia’s business community as a whole. As a partner of LuWSI, ZACCI co-hosts the Zambia National Water Stewardship Award.', 'ZACCI', NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(31, 3, 'Zambia WASHE Advocacy Network', 'zambia-washe-advocacy-network', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/partners/zambia_washe.jpg', NULL, 'The Zambia WASHE Advocacy Network is Non-Governmental Organization implementing Water Sanitation and Hygiene Education in Zambia. Since its inception in 2013, ZAWN has been implementing Hygiene Promotion activities in schools and Rural/Urban Communities to improve Sanitation and Hygiene behavior Change among Communities; this has been done through advocacy and strengthening Community Engagement in Hygiene Promotion and fully participate. The Zambia WASHE Advocacy Network, intend to support improved Water Sanitation and Hygiene Promotion by 2030 agenda in Zambia and beyond.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `partner_categories`
--

CREATE TABLE `partner_categories` (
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

--
-- Dumping data for table `partner_categories`
--

INSERT INTO `partner_categories` (`id`, `name`, `slug`, `image`, `status`, `user_id`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 'Public Sector', 'public-sector', NULL, 'draft', 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 'Private Sector', 'private-sector', NULL, 'draft', 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 'Civil Society', 'civil-society', NULL, 'draft', 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, 'International', 'international', NULL, 'draft', 1, NULL, NULL, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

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
-- Table structure for table `past_performances`
--

CREATE TABLE `past_performances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` int(11) DEFAULT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `account` varchar(255) DEFAULT NULL,
  `method` varchar(255) DEFAULT NULL,
  `gateway` varchar(255) DEFAULT NULL,
  `currency` varchar(255) DEFAULT NULL,
  `plan` varchar(255) DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `token` varchar(255) NOT NULL,
  `paid_amount` double DEFAULT NULL,
  `due_amount` double DEFAULT NULL,
  `discount_amount` double DEFAULT NULL,
  `total_amount` double DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_gateways`
--

CREATE TABLE `payment_gateways` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_gateways`
--

INSERT INTO `payment_gateways` (`id`, `name`, `slug`, `image`, `status`, `user_id`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Stripe', 'stripe', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(2, 'PayPal', 'paypal', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(3, 'LendMePay', 'lendmepay', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(4, 'Sampay', 'sampay', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(5, 'Tumeny', 'tumeny', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `slug`, `description`, `status`, `user_id`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Cash', 'cash', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(2, 'Credit Card', 'credit-card', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(3, 'Cheque', 'cheque', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(4, 'Point Of Sale', 'point-of-sale', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(5, 'Automated Teller Machines', 'automated-teller-machines', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07'),
(6, 'Mobile Payment System', 'mobile-payment-system', NULL, NULL, NULL, NULL, '2025-03-11 01:58:07', '2025-03-11 01:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `payment_types`
--

CREATE TABLE `payment_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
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
-- Table structure for table `payrolls`
--

CREATE TABLE `payrolls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `gross_salary` double NOT NULL DEFAULT 0,
  `bonuses` double NOT NULL DEFAULT 0,
  `allowances` double NOT NULL DEFAULT 0,
  `taxes_deduction` double NOT NULL DEFAULT 0,
  `other_deductions` double DEFAULT 0,
  `paid_amount` double DEFAULT 0,
  `salary_adavance` double DEFAULT 0,
  `pay_period_date` date DEFAULT NULL,
  `pay_period_end` date DEFAULT NULL,
  `pay_date` date DEFAULT NULL,
  `salary_month` varchar(255) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `salary_due` varchar(255) DEFAULT NULL,
  `due_salary` varchar(255) DEFAULT NULL,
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
-- Table structure for table `performance_goals`
--

CREATE TABLE `performance_goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `target_date` date DEFAULT NULL,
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
-- Table structure for table `performance_metrics`
--

CREATE TABLE `performance_metrics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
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
-- Table structure for table `performance_reviews`
--

CREATE TABLE `performance_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `reviewer_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `review_date` date DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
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
-- Table structure for table `personal_attributes`
--

CREATE TABLE `personal_attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_attributes`
--

INSERT INTO `personal_attributes` (`id`, `user_id`, `name`, `slug`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Strong desire to learn', 'strong-desire-to-learn', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 1, 'Team Player', 'team-player', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 1, 'Keep up to date with fast changing trends', 'keep-up-to-date-with-fast-changing-trends', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 1, 'Accuracy and attention to detail', 'accuracy-and-attention-to-detail', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 1, 'Organization and classification of large amount of infromation.', 'organization-and-classification-of-large-amount-of-infromation', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 1, 'Interpersonal and Intrapersonal Skills.', 'interpersonal-and-intrapersonal-skills', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, 1, 'Ability to plan and meet deadlines.', 'ability-to-plan-and-meet-deadlines', NULL, 'draft', '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `policies`
--

CREATE TABLE `policies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `doc` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `updated_by` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `policy_categories`
--

CREATE TABLE `policy_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `policy_types`
--

CREATE TABLE `policy_types` (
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

--
-- Dumping data for table `policy_types`
--

INSERT INTO `policy_types` (`id`, `user_id`, `name`, `slug`, `image`, `status`, `updated_by`, `company_id`, `organization_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Customs and Excise (Amendment), 2018', 'customs-and-excise-amendment-2018', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(2, 1, 'Food and Drugs (Marketing of Breast Milk Substitutes) Regulations, 2006 (Statutory Instrument No. 48 of 2006)', 'food-and-drugs-marketing-of-breast-milk-substitutes-regulations-2006-statutory-instrument-no-48-of-2006', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(3, 1, 'Mandatory Food Fortification Standards for Salt', 'mandatory-food-fortification-standards-for-salt', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(4, 1, 'Mandatory Fortification of Household Sugar with Vitamin A', 'mandatory-fortification-of-household-sugar-with-vitamin-a', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(5, 1, 'Food Reserve Agency Act', 'food-reserve-agency-act', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(6, 1, 'Zambia Bureau of Standards Act', 'zambia-bureau-of-standards-act', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(7, 1, 'Maternity Protection Law – CAP 268 of the Laws of Zambia,', 'maternity-protection-law-cap-268-of-the-laws-of-zambia', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(8, 1, 'Food and Drugs Act', 'food-and-drugs-act', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(9, 1, 'National Food and Nutrition Commission Act', 'national-food-and-nutrition-commission-act', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(10, 1, 'Employment Act', 'employment-act', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(11, 1, 'Public Health Act', 'public-health-act', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(12, 1, 'Roadmap for Accelerating Reduction of Maternal, Newborn and Child Mortality, 2013-2016', 'roadmap-for-accelerating-reduction-of-maternal-newborn-and-child-mortality-2013-2016', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(13, 1, 'National AIDS Strategic Framework', 'national-aids-strategic-framework', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(14, 1, 'National Health Strategic Plan', 'national-health-strategic-plan', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(15, 1, 'National Food and Nutrition Strategic Plan for Zambia 2011-2016', 'national-food-and-nutrition-strategic-plan-for-zambia-2011-2016', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(16, 1, 'National Food & Nutrition Policy', 'national-food-nutrition-policy', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(17, 1, 'National Food and Nutrition Implementation Plan', 'national-food-and-nutrition-implementation-plan', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08'),
(18, 1, 'National Agricultural Policy (NAP)', 'national-agricultural-policy-nap', NULL, 'draft', NULL, NULL, NULL, '2025-03-11 01:58:08', '2025-03-11 01:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `portfolios`
--

CREATE TABLE `portfolios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:02', '2025-03-11 01:58:02'),
(2, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:02', '2025-03-11 01:58:02'),
(3, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:02', '2025-03-11 01:58:02'),
(4, 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:03', '2025-03-11 01:58:03'),
(5, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:03', '2025-03-11 01:58:03'),
(6, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:03', '2025-03-11 01:58:03'),
(7, 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:04', '2025-03-11 01:58:04'),
(8, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:04', '2025-03-11 01:58:04'),
(9, 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:04', '2025-03-11 01:58:04'),
(10, 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:04', '2025-03-11 01:58:04'),
(11, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:05', '2025-03-11 01:58:05'),
(12, 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:05', '2025-03-11 01:58:05'),
(13, 13, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:05', '2025-03-11 01:58:05'),
(14, 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:05', '2025-03-11 01:58:05'),
(15, 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:06', '2025-03-11 01:58:06'),
(16, 16, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:06', '2025-03-11 01:58:06'),
(17, 17, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:06', '2025-03-11 01:58:06'),
(18, 18, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-11 01:58:06', '2025-03-11 01:58:06');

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
(1, 2, 2, 'MyWatSan Quick Fix', 'mywatsan-quick-fix', NULL, 'MyWatSan Quick Fix is designed to help organiztions effectively manage and resolve customer compliants.  The application allows customers to lodge in compliants and check the status of the compliants. The compliants once lodged in are escalated automatically within the CU\'s resolution workflow to NWASCO. For CUs whose billing systems have been integrated with MyWatSan, customers are able to check their bills and payment status. Features include: Compliants lodging; Tracking and monitoring; Notifications and alert; Resolution workflow; Reporting and analytics; Integration with other systems; and Feedback collection. NWASCO has ensured that all CUs without a compliants platform, as well as those opting to use the platform independently, have successfully integrated it into their operations.', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL, Dart, Flutter', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://mywatsan.com', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 1, 2, 'Geographic Information System', 'geographic-information-system', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'mWater, Kobot', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '2000000.00', 'https://nwasco.org.zm/gis', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 1, 2, 'Resource Centre Application', 'resource-centre-application', NULL, 'This is a one stop online document management hub that hosts WSS sector information. It is intended for the generatl public to view and download WSS sector and related documents. NWASCO established the resource centre in 2011 which is a library for WSS and other related sector information. The centre is stocked with hard copy documents. Recognising that paper storage requires significant physical space and has limitations in access, the application was developed in 2023 to provide greater control, enhance access and process efficiency for sharing of infromation. Links to other information sources within the institution have ben embedded in the resource centre application for ease of access.', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, 1, 2, 'Peer to Peer Application', 'peer-to-peer-application', NULL, 'NWASCO\' Peer-to-Peer Online application is a strategic initiative aimed at enhancing the performance of water utilities through knowledge exchange. This online platform faciliates staff members from various CUs to apply for exchange learning visits, fostering collaborative knowledge-sharing. The platform is open to all staff members employed by the 11 CUs and particularly operatives. The objective is to provide them with an opportunity to learn fro their counterparts in other water utilities, promoting a dynamic and cooperative approach to advancing skills and knowledge within the sector. So, far about 43 staff have participated in peer to peer learning visits.', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/peer-to-peer', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, 1, 2, 'ZAWAFE App', 'zawafe-app', NULL, 'The Zambia Water Forum and Exhibition (ZAWAFE) is the largest water Forum in the country. Since 2011, ZAWAFE has hosted eleven (11) successful fora in a quest to raise awareness on the importance of water, sanitation and good hygiene practices. As known, water is critical for achieving Vision 2030 and plays an important role in all sectors of the economy. Its criticality is acknowledged in different sectors and as such, it should be well managed. To achieve this, the forum brings together various national and international stakeholders to share best practices on water management and mainstreaming water as a core component of social and economic development.', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/zawafe', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, 1, 2, 'RWSS App', 'rwss-app', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'Dart, Flutter, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/rwss', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, 1, 2, 'NWASCO Information System', 'nwasco-information-system', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'HTML, CSS, JavaScript, jQuery, PHP, CodeIgnitor, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/nis', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, 1, 2, 'IMIS App', 'imis-app', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, CodeIgnitor, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/imis', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, 1, 2, 'Water Meter Reading App', 'water-meter-reading-app', NULL, 'A water meter reading application is a technology that can be used by meter readers to record water usage and transit the data to a central server for analysis and billing in real time. This technology is designed to address and overcome billing challenges linked to precise meter reading. The development and deployment of a meter reading application has revolusionalized the billing process by providing real-time data on water consumption patterns. With support from Cooperating Partners such as VEI and AfDB and through internatlly generated resouces, a number of CUs namely NWSC SWSC, MWSC, CHWSC, EWSC and LPWSC, have embraced the technology and have since began to implement it.', NULL, NULL, 'work-in-progress', NULL, 1, 'low', 'Java, Dart, Android', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '100000.00', 'https://watermeter.com', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(10, 1, 2, 'Electronic Billing System', 'electronic-billing-system', NULL, 'Electronic Billing System is a digital solution that facilitates the electronic generation, dispatch and tracking of invoices. It eliminates the need for tradiitonal paper based billing methods and enables electronic billing (e-billing), which not only contributes to substantial cost savings and promotes environmental sustainability. Electronic billing provides multiple modes of sending bills such as emails, SMS WhatsApp and online through web browser. Almost all the CUs in Zambia utilise e-billing and transmit monthly water and sanitation bill via emails, text messages, mobile applications and through web based platforms such as MyWatSan Quick Fix. This reduces the time taken to deliver bills, thus allowing customers to make payments in good time.', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/electronic-billing', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(11, 1, 2, 'Electronic Payment System', 'electronic-payment-system', NULL, 'Electronic payment systems (e-payment) allow customers to pay for goods and services without using cash or cheques. With accelerated digitisation brought about by the aftermath of the COVID-19 pandemic, water and sanitation service providers are increasingly adopting cashless payment methods which have been embraced by consumers. The introduction of mobile payment options, digital wallets and online platform have notably enhanced the efficiency and transparency of financial transactions in the sector. For the customer it is more convenient as it reduces waiting time and makes it easy for payments to be made. For the CU, it reduces costs associated with to human resources, mitigates the risk of errors and theft during cash handling and receipting and reduces paperwork. ', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '1000000.00', 'https://resource.nwasco.net/electronic-payment', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(12, 1, 2, 'ERP System', 'erp-system', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'medium', 'HTML, CSS, JavaScript, jQuery, PHP, Laravel, MySQL', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '5000000.00', 'https://resource.nwasco.net/erp', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(13, 1, 1, 'ICT Infrastructure', 'ict-infrastructure', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'CCNA', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '5000000.00', 'https://resource.nwasco.net/network', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(14, 1, 1, 'Server Maintenance', 'server-maintenance', NULL, '', NULL, NULL, 'work-in-progress', NULL, 1, 'high', 'Windows Servers, Networking', 'NWASCO', NULL, NULL, NULL, NULL, NULL, NULL, '5000000.00', 'https://resource.nwasco.net/servers', NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, '2025-01-25', '2025-01-30', NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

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
(1, 1, 'ICT Infrastructure', 'ict-infrastructure', '', NULL, NULL, 1, 1, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 1, 'Software', 'software', '', NULL, NULL, 1, 1, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 1, 'Hardware', 'hardware', '', NULL, NULL, 1, 1, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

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
(1, 1, 'Administrative', 'administrative', 'Tasks involving documentation, reporting, or managing resources (e.g purchasing equipment, tracking budgets)', NULL, NULL, 1, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(2, 1, 'Operational', 'operational', 'Day-to-day tasks that keep systems running smoothly (e.g. server checks (monitoring servers), monitoring network performance, system backups)', NULL, NULL, 1, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(3, 1, 'Finance', 'finance', '', NULL, NULL, 1, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(4, 1, 'Accounts', 'accounts', '', NULL, NULL, 2, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(5, 1, 'Human Resources', 'human-resources', 'Tasks related to personnel management, hiring, or training.', NULL, NULL, 9, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(6, 1, 'Marketing', 'marketing', '', NULL, NULL, 4, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(7, 1, 'Sales', 'sales', '', NULL, NULL, 1, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(8, 1, 'Customer Service', 'customer-service', '', NULL, NULL, 10, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(9, 1, 'IT/Technical', 'ittechnical', 'Tasks related to technical support, system maintenance, network performance reports or setting new infrastructure)', NULL, NULL, 7, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(10, 1, 'Maintenance', 'maintenance', 'For tasks related to system or equipment maintenance.', NULL, NULL, 7, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(11, 1, 'Support/Helpdesk', 'supporthelpdesk', 'User or client support or maintenance issues (e.g., troubleshooting user issues, fixing bugs, responding to helpdesk tickets).', NULL, NULL, 7, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(12, 1, 'Development', 'development', 'Tasks focused on improvements, enhancements, or new implementations (e.g., deploying new software, system integrations).', NULL, NULL, 7, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(13, 1, 'Events', 'events', '', NULL, NULL, 1, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(14, 1, 'Inspectorate', 'inspectorate', '', NULL, NULL, 11, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(15, 1, 'Procurement', 'procurement', '', NULL, NULL, 8, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(16, 1, 'Research and Development', 'research-and-development', '', NULL, NULL, 6, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09'),
(17, 1, 'Legal', 'legal', '', NULL, NULL, 12, 1, NULL, '2025-03-11 01:58:09', '2025-03-11 01:58:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abbreviations`
--
ALTER TABLE `abbreviations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `accounts_slug_unique` (`slug`),
  ADD UNIQUE KEY `accounts_number_unique` (`number`);

--
-- Indexes for table `account_categories`
--
ALTER TABLE `account_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_types`
--
ALTER TABLE `account_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `account_types_name_unique` (`name`),
  ADD UNIQUE KEY `account_types_slug_unique` (`slug`);

--
-- Indexes for table `allowances`
--
ALTER TABLE `allowances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `areas_name_unique` (`name`),
  ADD UNIQUE KEY `areas_slug_unique` (`slug`),
  ADD KEY `areas_user_id_foreign` (`user_id`),
  ADD KEY `areas_district_id_foreign` (`district_id`);

--
-- Indexes for table `artists`
--
ALTER TABLE `artists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `artist_categories`
--
ALTER TABLE `artist_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `artist_categories_slug_unique` (`slug`);

--
-- Indexes for table `artist_types`
--
ALTER TABLE `artist_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `artist_types_slug_unique` (`slug`);

--
-- Indexes for table `assets`
--
ALTER TABLE `assets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asset_categories`
--
ALTER TABLE `asset_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `asset_categories_name_unique` (`name`),
  ADD UNIQUE KEY `asset_categories_slug_unique` (`slug`);

--
-- Indexes for table `asset_depreciations`
--
ALTER TABLE `asset_depreciations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asset_types`
--
ALTER TABLE `asset_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `asset_types_name_unique` (`name`),
  ADD UNIQUE KEY `asset_types_slug_unique` (`slug`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `awards_user_id_foreign` (`user_id`);

--
-- Indexes for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bank_accounts_name_unique` (`name`),
  ADD UNIQUE KEY `bank_accounts_slug_unique` (`slug`),
  ADD UNIQUE KEY `bank_accounts_number_unique` (`number`);

--
-- Indexes for table `bank_statements`
--
ALTER TABLE `bank_statements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `basins`
--
ALTER TABLE `basins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `basins_name_unique` (`name`),
  ADD UNIQUE KEY `basins_slug_unique` (`slug`),
  ADD UNIQUE KEY `basins_description_unique` (`description`) USING HASH,
  ADD KEY `basins_user_id_foreign` (`user_id`);

--
-- Indexes for table `benefits`
--
ALTER TABLE `benefits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `board_members`
--
ALTER TABLE `board_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `borrowers`
--
ALTER TABLE `borrowers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `borrowers_user_id_foreign` (`user_id`),
  ADD KEY `borrowers_company_id_foreign` (`company_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_name_unique` (`name`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`);

--
-- Indexes for table `brand_categories`
--
ALTER TABLE `brand_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brand_categories_name_unique` (`name`),
  ADD UNIQUE KEY `brand_categories_slug_unique` (`slug`);

--
-- Indexes for table `brand_types`
--
ALTER TABLE `brand_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brand_types_name_unique` (`name`),
  ADD UNIQUE KEY `brand_types_slug_unique` (`slug`);

--
-- Indexes for table `budgets`
--
ALTER TABLE `budgets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `budgets_slug_unique` (`slug`);

--
-- Indexes for table `budget_categories`
--
ALTER TABLE `budget_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `budget_categories_slug_unique` (`slug`);

--
-- Indexes for table `budget_narratives`
--
ALTER TABLE `budget_narratives`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `budget_transactions`
--
ALTER TABLE `budget_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `budget_transactions_slug_unique` (`slug`),
  ADD KEY `budget_transactions_budget_id_foreign` (`budget_id`);

--
-- Indexes for table `budget_types`
--
ALTER TABLE `budget_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `budget_types_slug_unique` (`slug`);

--
-- Indexes for table `business_cards`
--
ALTER TABLE `business_cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `call_to_actions`
--
ALTER TABLE `call_to_actions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `call_to_actions_title_unique` (`title`),
  ADD UNIQUE KEY `call_to_actions_slug_unique` (`slug`),
  ADD KEY `call_to_actions_user_id_foreign` (`user_id`);

--
-- Indexes for table `carters`
--
ALTER TABLE `carters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carter_categories`
--
ALTER TABLE `carter_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carter_categories_slug_unique` (`slug`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `catchments`
--
ALTER TABLE `catchments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `catchments_name_unique` (`name`),
  ADD UNIQUE KEY `catchments_slug_unique` (`slug`),
  ADD UNIQUE KEY `catchments_description_unique` (`description`) USING HASH,
  ADD KEY `catchments_user_id_foreign` (`user_id`);

--
-- Indexes for table `certifications`
--
ALTER TABLE `certifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `challenges`
--
ALTER TABLE `challenges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chiefdoms`
--
ALTER TABLE `chiefdoms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `chiefdoms_name_unique` (`name`),
  ADD UNIQUE KEY `chiefdoms_slug_unique` (`slug`),
  ADD KEY `chiefdoms_user_id_foreign` (`user_id`),
  ADD KEY `chiefdoms_country_id_foreign` (`country_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cities_name_unique` (`name`),
  ADD UNIQUE KEY `cities_slug_unique` (`slug`),
  ADD KEY `cities_user_id_foreign` (`user_id`),
  ADD KEY `cities_time_zone_id_foreign` (`time_zone_id`),
  ADD KEY `cities_country_id_foreign` (`country_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_categories`
--
ALTER TABLE `client_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `client_categories_slug_unique` (`slug`);

--
-- Indexes for table `collaborators`
--
ALTER TABLE `collaborators`
  ADD PRIMARY KEY (`id`),
  ADD KEY `collaborators_user_id_foreign` (`user_id`),
  ADD KEY `collaborators_organization_id_foreign` (`organization_id`);

--
-- Indexes for table `collaterals`
--
ALTER TABLE `collaterals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company_categories`
--
ALTER TABLE `company_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_categories_slug_unique` (`slug`);

--
-- Indexes for table `company_types`
--
ALTER TABLE `company_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_types_slug_unique` (`slug`);

--
-- Indexes for table `compensation`
--
ALTER TABLE `compensation`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `compensation_name_unique` (`name`),
  ADD UNIQUE KEY `compensation_slug_unique` (`slug`),
  ADD UNIQUE KEY `compensation_type_unique` (`type`),
  ADD UNIQUE KEY `compensation_description_unique` (`description`) USING HASH;

--
-- Indexes for table `competitors`
--
ALTER TABLE `competitors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `competitor_categories`
--
ALTER TABLE `competitor_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `competitor_categories_slug_unique` (`slug`);

--
-- Indexes for table `constituencies`
--
ALTER TABLE `constituencies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `constituencies_name_unique` (`name`),
  ADD UNIQUE KEY `constituencies_slug_unique` (`slug`),
  ADD KEY `constituencies_user_id_foreign` (`user_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_user_id_foreign` (`user_id`);

--
-- Indexes for table `contact_categories`
--
ALTER TABLE `contact_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contact_categories_name_unique` (`name`),
  ADD UNIQUE KEY `contact_categories_slug_unique` (`slug`),
  ADD KEY `contact_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `contact_types`
--
ALTER TABLE `contact_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contact_types_name_unique` (`name`),
  ADD UNIQUE KEY `contact_types_slug_unique` (`slug`),
  ADD KEY `contact_types_user_id_foreign` (`user_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cooperating_partners`
--
ALTER TABLE `cooperating_partners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cooperating_partner_categories`
--
ALTER TABLE `cooperating_partner_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cooperating_partner_categories_slug_unique` (`slug`);

--
-- Indexes for table `core_functions`
--
ALTER TABLE `core_functions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `core_functions_slug_unique` (`slug`);

--
-- Indexes for table `core_values`
--
ALTER TABLE `core_values`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `countries_name_unique` (`name`),
  ADD UNIQUE KEY `countries_slug_unique` (`slug`),
  ADD KEY `countries_country_region_id_foreign` (`country_region_id`);

--
-- Indexes for table `country_language`
--
ALTER TABLE `country_language`
  ADD PRIMARY KEY (`id`),
  ADD KEY `country_language_country_id_foreign` (`country_id`),
  ADD KEY `country_language_language_id_foreign` (`language_id`);

--
-- Indexes for table `country_regions`
--
ALTER TABLE `country_regions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `country_regions_name_unique` (`name`),
  ADD UNIQUE KEY `country_regions_slug_unique` (`slug`);

--
-- Indexes for table `country_timezone`
--
ALTER TABLE `country_timezone`
  ADD PRIMARY KEY (`id`),
  ADD KEY `country_timezone_country_id_foreign` (`country_id`),
  ADD KEY `country_timezone_time_zone_id_foreign` (`time_zone_id`);

--
-- Indexes for table `co_founders`
--
ALTER TABLE `co_founders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `currencies_name_unique` (`name`),
  ADD UNIQUE KEY `currencies_slug_unique` (`slug`),
  ADD UNIQUE KEY `currencies_code_unique` (`code`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_queries`
--
ALTER TABLE `customer_queries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_segments`
--
ALTER TABLE `customer_segments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_segments_name_unique` (`name`),
  ADD UNIQUE KEY `customer_segments_slug_unique` (`slug`);

--
-- Indexes for table `customer_segment_categories`
--
ALTER TABLE `customer_segment_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_segment_categories_slug_unique` (`slug`);

--
-- Indexes for table `debts`
--
ALTER TABLE `debts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `debt_categories`
--
ALTER TABLE `debt_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `debt_categories_slug_unique` (`slug`);

--
-- Indexes for table `debt_payments`
--
ALTER TABLE `debt_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `debt_types`
--
ALTER TABLE `debt_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `debt_types_slug_unique` (`slug`);

--
-- Indexes for table `deductions`
--
ALTER TABLE `deductions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_slug_unique` (`slug`);

--
-- Indexes for table `department_functions`
--
ALTER TABLE `department_functions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `department_resources`
--
ALTER TABLE `department_resources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `department_resources_slug_unique` (`slug`);

--
-- Indexes for table `depreciation_methods`
--
ALTER TABLE `depreciation_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `depreciation_methods_name_unique` (`name`),
  ADD UNIQUE KEY `depreciation_methods_slug_unique` (`slug`);

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `districts_name_unique` (`name`),
  ADD UNIQUE KEY `districts_slug_unique` (`slug`),
  ADD KEY `districts_province_id_foreign` (`province_id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_views_index` (`views`),
  ADD KEY `documents_downloads_index` (`downloads`);
ALTER TABLE `documents` ADD FULLTEXT KEY `documents_title_description_fulltext` (`title`,`description`);

--
-- Indexes for table `document_categories`
--
ALTER TABLE `document_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `document_categories_slug_unique` (`slug`);

--
-- Indexes for table `document_sub_categories`
--
ALTER TABLE `document_sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `document_sub_categories_slug_unique` (`slug`);

--
-- Indexes for table `document_types`
--
ALTER TABLE `document_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `document_types_slug_unique` (`slug`);

--
-- Indexes for table `donors`
--
ALTER TABLE `donors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donor_categories`
--
ALTER TABLE `donor_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `donor_categories_slug_unique` (`slug`);

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`),
  ADD KEY `education_user_id_foreign` (`user_id`);

--
-- Indexes for table `emails`
--
ALTER TABLE `emails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_contracts`
--
ALTER TABLE `employee_contracts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_contracts_company_id_foreign` (`company_id`);

--
-- Indexes for table `employee_documents`
--
ALTER TABLE `employee_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_documents_employee_id_foreign` (`employee_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `events_slug_unique` (`slug`);

--
-- Indexes for table `event_attendances`
--
ALTER TABLE `event_attendances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_categories`
--
ALTER TABLE `event_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `event_categories_slug_unique` (`slug`);

--
-- Indexes for table `event_fees`
--
ALTER TABLE `event_fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_fees_user_id_foreign` (`user_id`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_schedules`
--
ALTER TABLE `event_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_types`
--
ALTER TABLE `event_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `event_types_slug_unique` (`slug`);

--
-- Indexes for table `exchange_rates`
--
ALTER TABLE `exchange_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exchange_rates_base_currency_unique` (`base_currency`),
  ADD UNIQUE KEY `exchange_rates_quote_currency_unique` (`quote_currency`),
  ADD UNIQUE KEY `exchange_rates_rate_date_unique` (`rate_date`);

--
-- Indexes for table `exhibitors`
--
ALTER TABLE `exhibitors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exhibitor_categories`
--
ALTER TABLE `exhibitor_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exhibitor_categories_name_unique` (`name`),
  ADD UNIQUE KEY `exhibitor_categories_slug_unique` (`slug`),
  ADD KEY `exhibitor_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `exhibitor_fees`
--
ALTER TABLE `exhibitor_fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exhibitor_fees_user_id_foreign` (`user_id`);

--
-- Indexes for table `exhibitor_types`
--
ALTER TABLE `exhibitor_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exhibitor_types_name_unique` (`name`),
  ADD UNIQUE KEY `exhibitor_types_slug_unique` (`slug`),
  ADD KEY `exhibitor_types_user_id_foreign` (`user_id`);

--
-- Indexes for table `exit_attachments`
--
ALTER TABLE `exit_attachments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exit_attachments_name_unique` (`name`),
  ADD UNIQUE KEY `exit_attachments_file_path_unique` (`file_path`),
  ADD KEY `exit_attachments_employee_id_foreign` (`employee_id`);

--
-- Indexes for table `exit_interviews`
--
ALTER TABLE `exit_interviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exit_interviews_employee_id_foreign` (`employee_id`);

--
-- Indexes for table `expected_outcomes`
--
ALTER TABLE `expected_outcomes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenditures`
--
ALTER TABLE `expenditures`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expense_sub_catgories`
--
ALTER TABLE `expense_sub_catgories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `expense_sub_catgories_slug_unique` (`slug`);

--
-- Indexes for table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `experiences_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faqs_user_id_foreign` (`user_id`);

--
-- Indexes for table `faq_categories`
--
ALTER TABLE `faq_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `faq_categories_name_unique` (`name`),
  ADD UNIQUE KEY `faq_categories_slug_unique` (`slug`),
  ADD KEY `faq_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `faq_items`
--
ALTER TABLE `faq_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `field_trip_fees`
--
ALTER TABLE `field_trip_fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `field_trip_fees_user_id_foreign` (`user_id`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `files_views_index` (`views`),
  ADD KEY `files_downloads_index` (`downloads`);
ALTER TABLE `files` ADD FULLTEXT KEY `files_title_description_fulltext` (`title`,`description`);

--
-- Indexes for table `file_versions`
--
ALTER TABLE `file_versions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `financial_priorities`
--
ALTER TABLE `financial_priorities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `financial_tags`
--
ALTER TABLE `financial_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `financial_tags_name_unique` (`name`),
  ADD UNIQUE KEY `financial_tags_slug_unique` (`slug`),
  ADD KEY `financial_tags_user_id_foreign` (`user_id`);

--
-- Indexes for table `focus_areas`
--
ALTER TABLE `focus_areas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `folders`
--
ALTER TABLE `folders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `folders_slug_unique` (`slug`);

--
-- Indexes for table `fundings`
--
ALTER TABLE `fundings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `funding_sources`
--
ALTER TABLE `funding_sources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `funding_sources_slug_unique` (`slug`);

--
-- Indexes for table `funding_types`
--
ALTER TABLE `funding_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `funding_types_slug_unique` (`slug`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `galleries_name_unique` (`name`),
  ADD UNIQUE KEY `galleries_slug_unique` (`slug`),
  ADD KEY `galleries_user_id_foreign` (`user_id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `genres_slug_unique` (`slug`);

--
-- Indexes for table `goals`
--
ALTER TABLE `goals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `goals_user_id_foreign` (`user_id`),
  ADD KEY `goals_goal_type_id_foreign` (`goal_type_id`);

--
-- Indexes for table `goal_action_plans`
--
ALTER TABLE `goal_action_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `goal_action_plans_name_unique` (`name`),
  ADD UNIQUE KEY `goal_action_plans_slug_unique` (`slug`),
  ADD KEY `goal_action_plans_user_id_foreign` (`user_id`);

--
-- Indexes for table `goal_categories`
--
ALTER TABLE `goal_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `goal_categories_name_unique` (`name`),
  ADD UNIQUE KEY `goal_categories_slug_unique` (`slug`);

--
-- Indexes for table `goal_types`
--
ALTER TABLE `goal_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `goal_types_name_unique` (`name`),
  ADD UNIQUE KEY `goal_types_slug_unique` (`slug`);

--
-- Indexes for table `google_my_businesses`
--
ALTER TABLE `google_my_businesses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `google_my_businesses_slug_unique` (`slug`),
  ADD KEY `google_my_businesses_user_id_foreign` (`user_id`);

--
-- Indexes for table `google_my_business_categories`
--
ALTER TABLE `google_my_business_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `google_my_business_categories_slug_unique` (`slug`),
  ADD KEY `google_my_business_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `grants`
--
ALTER TABLE `grants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `grants_slug_unique` (`slug`);

--
-- Indexes for table `grant_categories`
--
ALTER TABLE `grant_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `grant_categories_slug_unique` (`slug`);

--
-- Indexes for table `grant_types`
--
ALTER TABLE `grant_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `grant_types_slug_unique` (`slug`);

--
-- Indexes for table `groceries`
--
ALTER TABLE `groceries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `groceries_slug_unique` (`slug`),
  ADD UNIQUE KEY `groceries_description_unique` (`description`) USING HASH,
  ADD KEY `groceries_user_id_foreign` (`user_id`);

--
-- Indexes for table `grocery_categories`
--
ALTER TABLE `grocery_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `grocery_categories_slug_unique` (`slug`);

--
-- Indexes for table `grocery_types`
--
ALTER TABLE `grocery_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `grocery_types_slug_unique` (`slug`);

--
-- Indexes for table `guidelines`
--
ALTER TABLE `guidelines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guidelines_slug_unique` (`slug`),
  ADD UNIQUE KEY `guidelines_excerpt_unique` (`excerpt`) USING HASH,
  ADD UNIQUE KEY `guidelines_description_unique` (`description`) USING HASH,
  ADD KEY `guidelines_user_id_foreign` (`user_id`);

--
-- Indexes for table `guideline_categories`
--
ALTER TABLE `guideline_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guideline_categories_slug_unique` (`slug`),
  ADD KEY `guideline_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `g_i_c_s`
--
ALTER TABLE `g_i_c_s`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `g_i_c_s_slug_unique` (`slug`),
  ADD KEY `g_i_c_s_user_id_foreign` (`user_id`);

--
-- Indexes for table `hires`
--
ALTER TABLE `hires`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hire_attachments`
--
ALTER TABLE `hire_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hire_attachments_user_id_foreign` (`user_id`),
  ADD KEY `hire_attachments_department_id_foreign` (`department_id`);

--
-- Indexes for table `incomes`
--
ALTER TABLE `incomes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `income_categories`
--
ALTER TABLE `income_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `income_sources`
--
ALTER TABLE `income_sources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `income_sources_name_unique` (`name`),
  ADD UNIQUE KEY `income_sources_slug_unique` (`slug`);

--
-- Indexes for table `industries`
--
ALTER TABLE `industries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `industries_slug_unique` (`slug`),
  ADD KEY `industries_user_id_foreign` (`user_id`);

--
-- Indexes for table `industry_activities`
--
ALTER TABLE `industry_activities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `industry_activities_slug_unique` (`slug`),
  ADD KEY `industry_activities_user_id_foreign` (`user_id`),
  ADD KEY `industry_activities_industry_id_foreign` (`industry_id`);

--
-- Indexes for table `industry_needs`
--
ALTER TABLE `industry_needs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `industry_needs_slug_unique` (`slug`),
  ADD KEY `industry_needs_user_id_foreign` (`user_id`),
  ADD KEY `industry_needs_industry_id_foreign` (`industry_id`);

--
-- Indexes for table `industry_need_items`
--
ALTER TABLE `industry_need_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `industry_need_items_slug_unique` (`slug`),
  ADD KEY `industry_need_items_user_id_foreign` (`user_id`),
  ADD KEY `industry_need_items_industry_need_id_foreign` (`industry_need_id`);

--
-- Indexes for table `industry_types`
--
ALTER TABLE `industry_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `industry_types_slug_unique` (`slug`),
  ADD KEY `industry_types_user_id_foreign` (`user_id`);

--
-- Indexes for table `industry_workers`
--
ALTER TABLE `industry_workers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `industry_workers_slug_unique` (`slug`),
  ADD KEY `industry_workers_user_id_foreign` (`user_id`),
  ADD KEY `industry_workers_industry_id_foreign` (`industry_id`);

--
-- Indexes for table `interests`
--
ALTER TABLE `interests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `interests_name_unique` (`name`),
  ADD UNIQUE KEY `interests_slug_unique` (`slug`),
  ADD KEY `interests_user_id_foreign` (`user_id`);

--
-- Indexes for table `interest_rates`
--
ALTER TABLE `interest_rates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interviews`
--
ALTER TABLE `interviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `interviews_user_id_foreign` (`user_id`);

--
-- Indexes for table `interview_answers`
--
ALTER TABLE `interview_answers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interview_questions`
--
ALTER TABLE `interview_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `investors`
--
ALTER TABLE `investors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `investor_categories`
--
ALTER TABLE `investor_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `i_c_b_guides`
--
ALTER TABLE `i_c_b_guides`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `i_c_b_guides_slug_unique` (`slug`),
  ADD KEY `i_c_b_guides_user_id_foreign` (`user_id`);

--
-- Indexes for table `i_c_b_levels`
--
ALTER TABLE `i_c_b_levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `i_c_b_levels_slug_unique` (`slug`),
  ADD KEY `i_c_b_levels_user_id_foreign` (`user_id`);

--
-- Indexes for table `i_c_b_s`
--
ALTER TABLE `i_c_b_s`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `i_c_t_assets`
--
ALTER TABLE `i_c_t_assets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `i_s_i_c_categroys`
--
ALTER TABLE `i_s_i_c_categroys`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `i_s_i_c_categroys_slug_unique` (`slug`);

--
-- Indexes for table `i_s_i_c_s`
--
ALTER TABLE `i_s_i_c_s`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `i_s_i_c_s_slug_unique` (`slug`),
  ADD KEY `i_s_i_c_s_user_id_foreign` (`user_id`);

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
-- Indexes for table `job_positions`
--
ALTER TABLE `job_positions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_qualifications`
--
ALTER TABLE `job_qualifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_qualifications_slug_unique` (`slug`);

--
-- Indexes for table `job_responsibilities`
--
ALTER TABLE `job_responsibilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_skills`
--
ALTER TABLE `job_skills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_titles`
--
ALTER TABLE `job_titles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_vancancies`
--
ALTER TABLE `job_vancancies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_vancancy_attachments`
--
ALTER TABLE `job_vancancy_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_vancancy_attachments_user_id_foreign` (`user_id`),
  ADD KEY `job_vancancy_attachments_company_id_foreign` (`company_id`),
  ADD KEY `job_vancancy_attachments_department_id_foreign` (`department_id`);

--
-- Indexes for table `job_vancancy_categories`
--
ALTER TABLE `job_vancancy_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_vancancy_categories_slug_unique` (`slug`);

--
-- Indexes for table `job_vancancy_details`
--
ALTER TABLE `job_vancancy_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_vancancy_responsibilities`
--
ALTER TABLE `job_vancancy_responsibilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_vancancy_skills`
--
ALTER TABLE `job_vancancy_skills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_vancancy_types`
--
ALTER TABLE `job_vancancy_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_vancancy_types_slug_unique` (`slug`);

--
-- Indexes for table `journals`
--
ALTER TABLE `journals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_items`
--
ALTER TABLE `journal_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `key_activities`
--
ALTER TABLE `key_activities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `key_outputs`
--
ALTER TABLE `key_outputs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `key_performance_indicators`
--
ALTER TABLE `key_performance_indicators`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key_performance_indicators_slug_unique` (`slug`);

--
-- Indexes for table `key_terms`
--
ALTER TABLE `key_terms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `languages_name_unique` (`name`),
  ADD UNIQUE KEY `languages_slug_unique` (`slug`);

--
-- Indexes for table `late_loan_payments`
--
ALTER TABLE `late_loan_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laws`
--
ALTER TABLE `laws`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leads_user_id_foreign` (`user_id`);

--
-- Indexes for table `lead_categories`
--
ALTER TABLE `lead_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lead_categories_name_unique` (`name`),
  ADD UNIQUE KEY `lead_categories_slug_unique` (`slug`),
  ADD KEY `lead_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `leave_balances`
--
ALTER TABLE `leave_balances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `leave_types_slug_unique` (`slug`);

--
-- Indexes for table `lenders`
--
ALTER TABLE `lenders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lession_learnts`
--
ALTER TABLE `lession_learnts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_agreements`
--
ALTER TABLE `loan_agreements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_approvals`
--
ALTER TABLE `loan_approvals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_balances`
--
ALTER TABLE `loan_balances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_categories`
--
ALTER TABLE `loan_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_categories_slug_unique` (`slug`);

--
-- Indexes for table `loan_collections`
--
ALTER TABLE `loan_collections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_collection_notes`
--
ALTER TABLE `loan_collection_notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_defaults`
--
ALTER TABLE `loan_defaults`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_documents`
--
ALTER TABLE `loan_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_histories`
--
ALTER TABLE `loan_histories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_payments`
--
ALTER TABLE `loan_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_payment_schedules`
--
ALTER TABLE `loan_payment_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_portfolios`
--
ALTER TABLE `loan_portfolios`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_products`
--
ALTER TABLE `loan_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_products_slug_unique` (`slug`);

--
-- Indexes for table `loan_rates`
--
ALTER TABLE `loan_rates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_reminders`
--
ALTER TABLE `loan_reminders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_reviews`
--
ALTER TABLE `loan_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_tasks`
--
ALTER TABLE `loan_tasks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_task_items`
--
ALTER TABLE `loan_task_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_terms`
--
ALTER TABLE `loan_terms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_types`
--
ALTER TABLE `loan_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_types_slug_unique` (`slug`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `locations_name_unique` (`name`),
  ADD UNIQUE KEY `locations_slug_unique` (`slug`);

--
-- Indexes for table `mail_categories`
--
ALTER TABLE `mail_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mail_categories_slug_unique` (`slug`);

--
-- Indexes for table `mail_types`
--
ALTER TABLE `mail_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mail_types_slug_unique` (`slug`);

--
-- Indexes for table `main_activities`
--
ALTER TABLE `main_activities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `main_activities_name_unique` (`name`),
  ADD KEY `main_activities_user_id_foreign` (`user_id`);

--
-- Indexes for table `main_activity_categories`
--
ALTER TABLE `main_activity_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `main_activity_categories_slug_unique` (`slug`);

--
-- Indexes for table `main_activity_details`
--
ALTER TABLE `main_activity_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message_attachments`
--
ALTER TABLE `message_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `message_attachments_user_id_foreign` (`user_id`);

--
-- Indexes for table `message_categories`
--
ALTER TABLE `message_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `message_categories_slug_unique` (`slug`);

--
-- Indexes for table `message_types`
--
ALTER TABLE `message_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `message_types_slug_unique` (`slug`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `national_strategies`
--
ALTER TABLE `national_strategies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `national_strategies_slug_unique` (`slug`),
  ADD KEY `national_strategies_user_id_foreign` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `opportunities`
--
ALTER TABLE `opportunities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `opportunities_user_id_foreign` (`user_id`);

--
-- Indexes for table `opportunity_categories`
--
ALTER TABLE `opportunity_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `opportunity_categories_name_unique` (`name`),
  ADD UNIQUE KEY `opportunity_categories_slug_unique` (`slug`),
  ADD KEY `opportunity_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organizations`
--
ALTER TABLE `organizations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `organizations_user_id_foreign` (`user_id`);

--
-- Indexes for table `organization_capacities`
--
ALTER TABLE `organization_capacities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organization_categories`
--
ALTER TABLE `organization_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `organization_categories_slug_unique` (`slug`),
  ADD UNIQUE KEY `organization_categories_excerpt_unique` (`excerpt`) USING HASH,
  ADD UNIQUE KEY `organization_categories_description_unique` (`description`) USING HASH,
  ADD KEY `organization_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `organization_experiences`
--
ALTER TABLE `organization_experiences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organization_fincial_goals`
--
ALTER TABLE `organization_fincial_goals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organization_operational_goals`
--
ALTER TABLE `organization_operational_goals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organization_photos`
--
ALTER TABLE `organization_photos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organization_reviews`
--
ALTER TABLE `organization_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organization_types`
--
ALTER TABLE `organization_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `organization_types_slug_unique` (`slug`);

--
-- Indexes for table `package_durations`
--
ALTER TABLE `package_durations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participants_user_id_foreign` (`user_id`),
  ADD KEY `participants_event_id_foreign` (`event_id`),
  ADD KEY `participants_event_fee_id_foreign` (`event_fee_id`),
  ADD KEY `participants_exhibitor_fee_id_foreign` (`exhibitor_fee_id`),
  ADD KEY `participants_session_fee_id_foreign` (`session_fee_id`),
  ADD KEY `participants_sponsorship_package_id_foreign` (`sponsorship_package_id`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `partners_partner_category_id_foreign` (`partner_category_id`);

--
-- Indexes for table `partner_categories`
--
ALTER TABLE `partner_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `partner_categories_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `past_performances`
--
ALTER TABLE `past_performances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_token_unique` (`token`),
  ADD KEY `payments_user_id_foreign` (`user_id`);

--
-- Indexes for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_gateways_slug_unique` (`slug`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_methods_name_unique` (`name`),
  ADD UNIQUE KEY `payment_methods_slug_unique` (`slug`);

--
-- Indexes for table `payment_types`
--
ALTER TABLE `payment_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_types_slug_unique` (`slug`);

--
-- Indexes for table `payrolls`
--
ALTER TABLE `payrolls`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `performance_goals`
--
ALTER TABLE `performance_goals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `performance_metrics`
--
ALTER TABLE `performance_metrics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `performance_reviews`
--
ALTER TABLE `performance_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_attributes`
--
ALTER TABLE `personal_attributes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_attributes_name_unique` (`name`),
  ADD UNIQUE KEY `personal_attributes_slug_unique` (`slug`),
  ADD KEY `personal_attributes_user_id_foreign` (`user_id`);

--
-- Indexes for table `policies`
--
ALTER TABLE `policies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `policies_description_unique` (`description`) USING HASH,
  ADD KEY `policies_user_id_foreign` (`user_id`);

--
-- Indexes for table `policy_categories`
--
ALTER TABLE `policy_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `policy_types`
--
ALTER TABLE `policy_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `policy_types_slug_unique` (`slug`),
  ADD KEY `policy_types_user_id_foreign` (`user_id`);

--
-- Indexes for table `portfolios`
--
ALTER TABLE `portfolios`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abbreviations`
--
ALTER TABLE `abbreviations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `account_categories`
--
ALTER TABLE `account_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `account_types`
--
ALTER TABLE `account_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `allowances`
--
ALTER TABLE `allowances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `areas`
--
ALTER TABLE `areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `artists`
--
ALTER TABLE `artists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `artist_categories`
--
ALTER TABLE `artist_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `artist_types`
--
ALTER TABLE `artist_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assets`
--
ALTER TABLE `assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asset_categories`
--
ALTER TABLE `asset_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `asset_depreciations`
--
ALTER TABLE `asset_depreciations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asset_types`
--
ALTER TABLE `asset_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `awards`
--
ALTER TABLE `awards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bank_statements`
--
ALTER TABLE `bank_statements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `basins`
--
ALTER TABLE `basins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `benefits`
--
ALTER TABLE `benefits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `board_members`
--
ALTER TABLE `board_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `borrowers`
--
ALTER TABLE `borrowers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brand_categories`
--
ALTER TABLE `brand_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brand_types`
--
ALTER TABLE `brand_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `budgets`
--
ALTER TABLE `budgets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `budget_categories`
--
ALTER TABLE `budget_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `budget_narratives`
--
ALTER TABLE `budget_narratives`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `budget_transactions`
--
ALTER TABLE `budget_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `budget_types`
--
ALTER TABLE `budget_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `business_cards`
--
ALTER TABLE `business_cards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `call_to_actions`
--
ALTER TABLE `call_to_actions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carters`
--
ALTER TABLE `carters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carter_categories`
--
ALTER TABLE `carter_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `catchments`
--
ALTER TABLE `catchments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certifications`
--
ALTER TABLE `certifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `challenges`
--
ALTER TABLE `challenges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chiefdoms`
--
ALTER TABLE `chiefdoms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_categories`
--
ALTER TABLE `client_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `collaborators`
--
ALTER TABLE `collaborators`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `collaterals`
--
ALTER TABLE `collaterals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `company_categories`
--
ALTER TABLE `company_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `company_types`
--
ALTER TABLE `company_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `compensation`
--
ALTER TABLE `compensation`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `competitors`
--
ALTER TABLE `competitors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `competitor_categories`
--
ALTER TABLE `competitor_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `constituencies`
--
ALTER TABLE `constituencies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `contact_categories`
--
ALTER TABLE `contact_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_types`
--
ALTER TABLE `contact_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cooperating_partners`
--
ALTER TABLE `cooperating_partners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cooperating_partner_categories`
--
ALTER TABLE `cooperating_partner_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `core_functions`
--
ALTER TABLE `core_functions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `core_values`
--
ALTER TABLE `core_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `country_language`
--
ALTER TABLE `country_language`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `country_regions`
--
ALTER TABLE `country_regions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `country_timezone`
--
ALTER TABLE `country_timezone`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `co_founders`
--
ALTER TABLE `co_founders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_queries`
--
ALTER TABLE `customer_queries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_segments`
--
ALTER TABLE `customer_segments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_segment_categories`
--
ALTER TABLE `customer_segment_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `debts`
--
ALTER TABLE `debts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `debt_categories`
--
ALTER TABLE `debt_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `debt_payments`
--
ALTER TABLE `debt_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `debt_types`
--
ALTER TABLE `debt_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deductions`
--
ALTER TABLE `deductions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `department_functions`
--
ALTER TABLE `department_functions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department_resources`
--
ALTER TABLE `department_resources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `depreciation_methods`
--
ALTER TABLE `depreciation_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `document_categories`
--
ALTER TABLE `document_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `document_sub_categories`
--
ALTER TABLE `document_sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `document_types`
--
ALTER TABLE `document_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donors`
--
ALTER TABLE `donors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donor_categories`
--
ALTER TABLE `donor_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `education`
--
ALTER TABLE `education`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `emails`
--
ALTER TABLE `emails`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_contracts`
--
ALTER TABLE `employee_contracts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_documents`
--
ALTER TABLE `employee_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `event_attendances`
--
ALTER TABLE `event_attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_categories`
--
ALTER TABLE `event_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `event_fees`
--
ALTER TABLE `event_fees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `event_schedules`
--
ALTER TABLE `event_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_types`
--
ALTER TABLE `event_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exchange_rates`
--
ALTER TABLE `exchange_rates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exhibitors`
--
ALTER TABLE `exhibitors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exhibitor_categories`
--
ALTER TABLE `exhibitor_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exhibitor_fees`
--
ALTER TABLE `exhibitor_fees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exhibitor_types`
--
ALTER TABLE `exhibitor_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exit_attachments`
--
ALTER TABLE `exit_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exit_interviews`
--
ALTER TABLE `exit_interviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expected_outcomes`
--
ALTER TABLE `expected_outcomes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenditures`
--
ALTER TABLE `expenditures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `expense_sub_catgories`
--
ALTER TABLE `expense_sub_catgories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faq_categories`
--
ALTER TABLE `faq_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faq_items`
--
ALTER TABLE `faq_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `field_trip_fees`
--
ALTER TABLE `field_trip_fees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `file_versions`
--
ALTER TABLE `file_versions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `financial_priorities`
--
ALTER TABLE `financial_priorities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `financial_tags`
--
ALTER TABLE `financial_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `focus_areas`
--
ALTER TABLE `focus_areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `folders`
--
ALTER TABLE `folders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fundings`
--
ALTER TABLE `fundings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `funding_sources`
--
ALTER TABLE `funding_sources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `funding_types`
--
ALTER TABLE `funding_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `goals`
--
ALTER TABLE `goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `goal_action_plans`
--
ALTER TABLE `goal_action_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `goal_categories`
--
ALTER TABLE `goal_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `goal_types`
--
ALTER TABLE `goal_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `google_my_businesses`
--
ALTER TABLE `google_my_businesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `google_my_business_categories`
--
ALTER TABLE `google_my_business_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grants`
--
ALTER TABLE `grants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grant_categories`
--
ALTER TABLE `grant_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grant_types`
--
ALTER TABLE `grant_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `groceries`
--
ALTER TABLE `groceries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grocery_categories`
--
ALTER TABLE `grocery_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grocery_types`
--
ALTER TABLE `grocery_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guidelines`
--
ALTER TABLE `guidelines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guideline_categories`
--
ALTER TABLE `guideline_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `g_i_c_s`
--
ALTER TABLE `g_i_c_s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hires`
--
ALTER TABLE `hires`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hire_attachments`
--
ALTER TABLE `hire_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incomes`
--
ALTER TABLE `incomes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `income_categories`
--
ALTER TABLE `income_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `income_sources`
--
ALTER TABLE `income_sources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `industries`
--
ALTER TABLE `industries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `industry_activities`
--
ALTER TABLE `industry_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `industry_needs`
--
ALTER TABLE `industry_needs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `industry_need_items`
--
ALTER TABLE `industry_need_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `industry_types`
--
ALTER TABLE `industry_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `industry_workers`
--
ALTER TABLE `industry_workers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interests`
--
ALTER TABLE `interests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `interest_rates`
--
ALTER TABLE `interest_rates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interviews`
--
ALTER TABLE `interviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interview_answers`
--
ALTER TABLE `interview_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interview_questions`
--
ALTER TABLE `interview_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `investors`
--
ALTER TABLE `investors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `investor_categories`
--
ALTER TABLE `investor_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `i_c_b_guides`
--
ALTER TABLE `i_c_b_guides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `i_c_b_levels`
--
ALTER TABLE `i_c_b_levels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `i_c_b_s`
--
ALTER TABLE `i_c_b_s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `i_c_t_assets`
--
ALTER TABLE `i_c_t_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `i_s_i_c_categroys`
--
ALTER TABLE `i_s_i_c_categroys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `i_s_i_c_s`
--
ALTER TABLE `i_s_i_c_s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_positions`
--
ALTER TABLE `job_positions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_qualifications`
--
ALTER TABLE `job_qualifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_responsibilities`
--
ALTER TABLE `job_responsibilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_skills`
--
ALTER TABLE `job_skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_titles`
--
ALTER TABLE `job_titles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_vancancies`
--
ALTER TABLE `job_vancancies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_vancancy_attachments`
--
ALTER TABLE `job_vancancy_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_vancancy_categories`
--
ALTER TABLE `job_vancancy_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_vancancy_details`
--
ALTER TABLE `job_vancancy_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_vancancy_responsibilities`
--
ALTER TABLE `job_vancancy_responsibilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_vancancy_skills`
--
ALTER TABLE `job_vancancy_skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_vancancy_types`
--
ALTER TABLE `job_vancancy_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `journals`
--
ALTER TABLE `journals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `journal_items`
--
ALTER TABLE `journal_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `key_activities`
--
ALTER TABLE `key_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `key_outputs`
--
ALTER TABLE `key_outputs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `key_performance_indicators`
--
ALTER TABLE `key_performance_indicators`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `key_terms`
--
ALTER TABLE `key_terms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `languages`
--
ALTER TABLE `languages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `late_loan_payments`
--
ALTER TABLE `late_loan_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `laws`
--
ALTER TABLE `laws`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lead_categories`
--
ALTER TABLE `lead_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_balances`
--
ALTER TABLE `leave_balances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_types`
--
ALTER TABLE `leave_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lenders`
--
ALTER TABLE `lenders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lession_learnts`
--
ALTER TABLE `lession_learnts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_agreements`
--
ALTER TABLE `loan_agreements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_approvals`
--
ALTER TABLE `loan_approvals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_balances`
--
ALTER TABLE `loan_balances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_categories`
--
ALTER TABLE `loan_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_collections`
--
ALTER TABLE `loan_collections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_collection_notes`
--
ALTER TABLE `loan_collection_notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_defaults`
--
ALTER TABLE `loan_defaults`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_documents`
--
ALTER TABLE `loan_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_histories`
--
ALTER TABLE `loan_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_payments`
--
ALTER TABLE `loan_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_payment_schedules`
--
ALTER TABLE `loan_payment_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_portfolios`
--
ALTER TABLE `loan_portfolios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_products`
--
ALTER TABLE `loan_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_rates`
--
ALTER TABLE `loan_rates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_reminders`
--
ALTER TABLE `loan_reminders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_reviews`
--
ALTER TABLE `loan_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_tasks`
--
ALTER TABLE `loan_tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_task_items`
--
ALTER TABLE `loan_task_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_terms`
--
ALTER TABLE `loan_terms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_types`
--
ALTER TABLE `loan_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mail_categories`
--
ALTER TABLE `mail_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mail_types`
--
ALTER TABLE `mail_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `main_activities`
--
ALTER TABLE `main_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `main_activity_categories`
--
ALTER TABLE `main_activity_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `main_activity_details`
--
ALTER TABLE `main_activity_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message_attachments`
--
ALTER TABLE `message_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message_categories`
--
ALTER TABLE `message_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message_types`
--
ALTER TABLE `message_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=453;

--
-- AUTO_INCREMENT for table `national_strategies`
--
ALTER TABLE `national_strategies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `opportunities`
--
ALTER TABLE `opportunities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `opportunity_categories`
--
ALTER TABLE `opportunity_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organizations`
--
ALTER TABLE `organizations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization_capacities`
--
ALTER TABLE `organization_capacities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization_categories`
--
ALTER TABLE `organization_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization_experiences`
--
ALTER TABLE `organization_experiences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization_fincial_goals`
--
ALTER TABLE `organization_fincial_goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization_operational_goals`
--
ALTER TABLE `organization_operational_goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization_photos`
--
ALTER TABLE `organization_photos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization_reviews`
--
ALTER TABLE `organization_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization_types`
--
ALTER TABLE `organization_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `package_durations`
--
ALTER TABLE `package_durations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `partner_categories`
--
ALTER TABLE `partner_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `past_performances`
--
ALTER TABLE `past_performances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment_types`
--
ALTER TABLE `payment_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payrolls`
--
ALTER TABLE `payrolls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `performance_goals`
--
ALTER TABLE `performance_goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `performance_metrics`
--
ALTER TABLE `performance_metrics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `performance_reviews`
--
ALTER TABLE `performance_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_attributes`
--
ALTER TABLE `personal_attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `policies`
--
ALTER TABLE `policies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `policy_categories`
--
ALTER TABLE `policy_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `policy_types`
--
ALTER TABLE `policy_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `portfolios`
--
ALTER TABLE `portfolios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- Constraints for dumped tables
--

--
-- Constraints for table `areas`
--
ALTER TABLE `areas`
  ADD CONSTRAINT `areas_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `areas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `awards`
--
ALTER TABLE `awards`
  ADD CONSTRAINT `awards_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `basins`
--
ALTER TABLE `basins`
  ADD CONSTRAINT `basins_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `borrowers`
--
ALTER TABLE `borrowers`
  ADD CONSTRAINT `borrowers_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `borrowers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `budget_transactions`
--
ALTER TABLE `budget_transactions`
  ADD CONSTRAINT `budget_transactions_budget_id_foreign` FOREIGN KEY (`budget_id`) REFERENCES `budgets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `call_to_actions`
--
ALTER TABLE `call_to_actions`
  ADD CONSTRAINT `call_to_actions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `catchments`
--
ALTER TABLE `catchments`
  ADD CONSTRAINT `catchments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chiefdoms`
--
ALTER TABLE `chiefdoms`
  ADD CONSTRAINT `chiefdoms_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chiefdoms_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `cities_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cities_time_zone_id_foreign` FOREIGN KEY (`time_zone_id`) REFERENCES `time_zones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `collaborators`
--
ALTER TABLE `collaborators`
  ADD CONSTRAINT `collaborators_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collaborators_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `constituencies`
--
ALTER TABLE `constituencies`
  ADD CONSTRAINT `constituencies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_categories`
--
ALTER TABLE `contact_categories`
  ADD CONSTRAINT `contact_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_types`
--
ALTER TABLE `contact_types`
  ADD CONSTRAINT `contact_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `countries`
--
ALTER TABLE `countries`
  ADD CONSTRAINT `countries_country_region_id_foreign` FOREIGN KEY (`country_region_id`) REFERENCES `country_regions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `country_language`
--
ALTER TABLE `country_language`
  ADD CONSTRAINT `country_language_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `country_language_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `country_timezone`
--
ALTER TABLE `country_timezone`
  ADD CONSTRAINT `country_timezone_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `country_timezone_time_zone_id_foreign` FOREIGN KEY (`time_zone_id`) REFERENCES `time_zones` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `districts`
--
ALTER TABLE `districts`
  ADD CONSTRAINT `districts_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `education`
--
ALTER TABLE `education`
  ADD CONSTRAINT `education_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_contracts`
--
ALTER TABLE `employee_contracts`
  ADD CONSTRAINT `employee_contracts_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_documents`
--
ALTER TABLE `employee_documents`
  ADD CONSTRAINT `employee_documents_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_fees`
--
ALTER TABLE `event_fees`
  ADD CONSTRAINT `event_fees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exhibitor_categories`
--
ALTER TABLE `exhibitor_categories`
  ADD CONSTRAINT `exhibitor_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exhibitor_fees`
--
ALTER TABLE `exhibitor_fees`
  ADD CONSTRAINT `exhibitor_fees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exhibitor_types`
--
ALTER TABLE `exhibitor_types`
  ADD CONSTRAINT `exhibitor_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exit_attachments`
--
ALTER TABLE `exit_attachments`
  ADD CONSTRAINT `exit_attachments_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exit_interviews`
--
ALTER TABLE `exit_interviews`
  ADD CONSTRAINT `exit_interviews_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `experiences`
--
ALTER TABLE `experiences`
  ADD CONSTRAINT `experiences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `faqs`
--
ALTER TABLE `faqs`
  ADD CONSTRAINT `faqs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `faq_categories`
--
ALTER TABLE `faq_categories`
  ADD CONSTRAINT `faq_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `field_trip_fees`
--
ALTER TABLE `field_trip_fees`
  ADD CONSTRAINT `field_trip_fees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `financial_tags`
--
ALTER TABLE `financial_tags`
  ADD CONSTRAINT `financial_tags_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `galleries`
--
ALTER TABLE `galleries`
  ADD CONSTRAINT `galleries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `goals`
--
ALTER TABLE `goals`
  ADD CONSTRAINT `goals_goal_type_id_foreign` FOREIGN KEY (`goal_type_id`) REFERENCES `goal_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `goals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `goal_action_plans`
--
ALTER TABLE `goal_action_plans`
  ADD CONSTRAINT `goal_action_plans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `google_my_businesses`
--
ALTER TABLE `google_my_businesses`
  ADD CONSTRAINT `google_my_businesses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `google_my_business_categories`
--
ALTER TABLE `google_my_business_categories`
  ADD CONSTRAINT `google_my_business_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `groceries`
--
ALTER TABLE `groceries`
  ADD CONSTRAINT `groceries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `guidelines`
--
ALTER TABLE `guidelines`
  ADD CONSTRAINT `guidelines_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `guideline_categories`
--
ALTER TABLE `guideline_categories`
  ADD CONSTRAINT `guideline_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `g_i_c_s`
--
ALTER TABLE `g_i_c_s`
  ADD CONSTRAINT `g_i_c_s_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hire_attachments`
--
ALTER TABLE `hire_attachments`
  ADD CONSTRAINT `hire_attachments_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hire_attachments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `industries`
--
ALTER TABLE `industries`
  ADD CONSTRAINT `industries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `industry_activities`
--
ALTER TABLE `industry_activities`
  ADD CONSTRAINT `industry_activities_industry_id_foreign` FOREIGN KEY (`industry_id`) REFERENCES `industries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `industry_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `industry_needs`
--
ALTER TABLE `industry_needs`
  ADD CONSTRAINT `industry_needs_industry_id_foreign` FOREIGN KEY (`industry_id`) REFERENCES `industries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `industry_needs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `industry_need_items`
--
ALTER TABLE `industry_need_items`
  ADD CONSTRAINT `industry_need_items_industry_need_id_foreign` FOREIGN KEY (`industry_need_id`) REFERENCES `industry_needs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `industry_need_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `industry_types`
--
ALTER TABLE `industry_types`
  ADD CONSTRAINT `industry_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `industry_workers`
--
ALTER TABLE `industry_workers`
  ADD CONSTRAINT `industry_workers_industry_id_foreign` FOREIGN KEY (`industry_id`) REFERENCES `industries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `industry_workers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `interests`
--
ALTER TABLE `interests`
  ADD CONSTRAINT `interests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `interviews`
--
ALTER TABLE `interviews`
  ADD CONSTRAINT `interviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `i_c_b_guides`
--
ALTER TABLE `i_c_b_guides`
  ADD CONSTRAINT `i_c_b_guides_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `i_c_b_levels`
--
ALTER TABLE `i_c_b_levels`
  ADD CONSTRAINT `i_c_b_levels_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `i_s_i_c_s`
--
ALTER TABLE `i_s_i_c_s`
  ADD CONSTRAINT `i_s_i_c_s_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_vancancy_attachments`
--
ALTER TABLE `job_vancancy_attachments`
  ADD CONSTRAINT `job_vancancy_attachments_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `job_vancancy_attachments_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `job_vancancy_attachments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lead_categories`
--
ALTER TABLE `lead_categories`
  ADD CONSTRAINT `lead_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `main_activities`
--
ALTER TABLE `main_activities`
  ADD CONSTRAINT `main_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_attachments`
--
ALTER TABLE `message_attachments`
  ADD CONSTRAINT `message_attachments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `national_strategies`
--
ALTER TABLE `national_strategies`
  ADD CONSTRAINT `national_strategies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `opportunities`
--
ALTER TABLE `opportunities`
  ADD CONSTRAINT `opportunities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `opportunity_categories`
--
ALTER TABLE `opportunity_categories`
  ADD CONSTRAINT `opportunity_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `organizations`
--
ALTER TABLE `organizations`
  ADD CONSTRAINT `organizations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `organization_categories`
--
ALTER TABLE `organization_categories`
  ADD CONSTRAINT `organization_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_event_fee_id_foreign` FOREIGN KEY (`event_fee_id`) REFERENCES `event_fees` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `participants_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `participants_exhibitor_fee_id_foreign` FOREIGN KEY (`exhibitor_fee_id`) REFERENCES `exhibitor_fees` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `participants_session_fee_id_foreign` FOREIGN KEY (`session_fee_id`) REFERENCES `session_fees` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `participants_sponsorship_package_id_foreign` FOREIGN KEY (`sponsorship_package_id`) REFERENCES `sponsorship_packages` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `participants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `partners`
--
ALTER TABLE `partners`
  ADD CONSTRAINT `partners_partner_category_id_foreign` FOREIGN KEY (`partner_category_id`) REFERENCES `partner_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `personal_attributes`
--
ALTER TABLE `personal_attributes`
  ADD CONSTRAINT `personal_attributes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `policies`
--
ALTER TABLE `policies`
  ADD CONSTRAINT `policies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `policy_types`
--
ALTER TABLE `policy_types`
  ADD CONSTRAINT `policy_types_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
