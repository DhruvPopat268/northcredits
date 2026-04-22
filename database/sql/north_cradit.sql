-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2022 at 08:01 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `north_cradit`
--

-- --------------------------------------------------------

--
-- Table structure for table `applied_coupons`
--

CREATE TABLE `applied_coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` bigint(20) UNSIGNED NOT NULL,
  `coupon_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applied_coupons`
--

INSERT INTO `applied_coupons` (`id`, `customer_id`, `loan_id`, `coupon_id`, `created_at`, `updated_at`) VALUES
(1, 1, 9, 1, '2022-08-31 11:58:23', '2022-08-31 11:58:23'),
(2, 1, 10, 3, '2022-08-31 11:58:41', '2022-08-31 11:58:41'),
(3, 1, 11, 3, '2022-08-31 12:17:46', '2022-08-31 12:17:46'),
(4, 1, 12, 3, '2022-08-31 12:19:36', '2022-08-31 12:19:36'),
(5, 1, 13, 3, '2022-08-31 12:19:50', '2022-08-31 12:19:50'),
(6, 1, 14, 3, '2022-08-31 12:23:18', '2022-08-31 12:23:18'),
(7, 1, 15, 3, '2022-08-31 12:26:22', '2022-08-31 12:26:22'),
(8, 1, 16, 3, '2022-08-31 12:28:26', '2022-08-31 12:28:26'),
(9, 1, 17, 3, '2022-08-31 12:29:11', '2022-08-31 12:29:11'),
(10, 1, 18, 3, '2022-08-31 12:29:29', '2022-08-31 12:29:29'),
(11, 1, 19, 3, '2022-08-31 12:29:40', '2022-08-31 12:29:40'),
(12, 1, 20, 3, '2022-08-31 12:30:17', '2022-08-31 12:30:17');

-- --------------------------------------------------------

--
-- Table structure for table `bank_accounts`
--

CREATE TABLE `bank_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bank_name_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_holder_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ifsc_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_accounts`
--

INSERT INTO `bank_accounts` (`id`, `customer_id`, `bank_name_id`, `account_holder_name`, `account_number`, `ifsc_code`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'dfghjkjhgfdsfghjkljhgfds', 'bnbn', 'hghj', '2022-08-17 12:02:10', '2022-08-17 12:02:10');

-- --------------------------------------------------------

--
-- Table structure for table `bank_names`
--

CREATE TABLE `bank_names` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_names`
--

INSERT INTO `bank_names` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'SBI', NULL, NULL),
(2, 'ICI', NULL, NULL),
(3, 'Axis', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `title`, `code`, `amount`, `created_at`, `updated_at`) VALUES
(1, 'Try New', 'TYRNEW', 50, NULL, NULL),
(2, 'Apply First', 'APLFST', 40, NULL, NULL),
(3, 'Get 50% Off', 'GET50P', 10, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` tinyint(4) DEFAULT NULL,
  `marital_status` tinyint(4) DEFAULT NULL,
  `employee_type` tinyint(4) DEFAULT NULL,
  `lu_company_name_id` bigint(20) UNSIGNED DEFAULT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lu_salary_mode_id` bigint(20) UNSIGNED DEFAULT NULL,
  `monthly_income` int(10) UNSIGNED DEFAULT NULL,
  `lu_education_id` bigint(20) UNSIGNED DEFAULT NULL,
  `lu_profession_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pin_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pan_card_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pan_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified_pan_number` tinyint(4) NOT NULL DEFAULT 0,
  `addhar_card_image_front` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `addhar_card_image_back` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `addhar_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified_addhar_number` tinyint(4) NOT NULL DEFAULT 0,
  `passport_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `family_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `family_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `friend_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `friend_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referral_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_referral` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `referral_by` bigint(20) UNSIGNED DEFAULT NULL,
  `is_complete_check_eligibility` tinyint(4) NOT NULL DEFAULT 0,
  `is_complete_kyc` tinyint(4) NOT NULL DEFAULT 0,
  `is_complete_profile_details` tinyint(4) NOT NULL DEFAULT 0,
  `is_complete_reference_details` tinyint(4) NOT NULL DEFAULT 0,
  `is_verified` tinyint(4) NOT NULL DEFAULT 0,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp` int(10) UNSIGNED DEFAULT NULL,
  `fcm_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `api_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `first_name`, `last_name`, `phone`, `email`, `birth_date`, `gender`, `marital_status`, `employee_type`, `lu_company_name_id`, `company_name`, `lu_salary_mode_id`, `monthly_income`, `lu_education_id`, `lu_profession_id`, `pin_code`, `address_line_1`, `address_line_2`, `city`, `pan_card_image`, `pan_number`, `is_verified_pan_number`, `addhar_card_image_front`, `addhar_card_image_back`, `addhar_number`, `is_verified_addhar_number`, `passport_image`, `father_name`, `mother_name`, `contact_reference`, `family_name`, `family_phone`, `friend_name`, `friend_phone`, `referral_code`, `total_referral`, `referral_by`, `is_complete_check_eligibility`, `is_complete_kyc`, `is_complete_profile_details`, `is_complete_reference_details`, `is_verified`, `token`, `otp`, `fcm_token`, `api_token`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'carlos', 'john', '5050050500', NULL, '2022-02-02', 1, NULL, 1, 1, 'custome company name', 1, 1, NULL, NULL, '562202', NULL, NULL, NULL, 'png_16611897279689244506303be5f0ab76872350404.png', 'BNZPM2501F', 0, NULL, NULL, NULL, 0, 'jpg_16611897274208149946303be5f0b2e7001845836.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2VR3A2', 0, NULL, 1, 1, 0, 0, 0, NULL, NULL, NULL, 'wOBDvO1661187074SQrdd41d8cd98f00b204e9800998ecf8427e32dc0700e1450d694a25eb85a6921edasEMEd0v7OfEZqV0382896001661187074174616d623d35b0dd34aa856d9e35218', 0, NULL, '2022-08-30 13:21:41'),
(2, NULL, NULL, '8080080800', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'GYIPWC', 0, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL, 'my_token_is_8080080800', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `loan_purpose_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bank_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_purpose_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` double UNSIGNED NOT NULL DEFAULT 0,
  `total_interest` double UNSIGNED NOT NULL DEFAULT 0,
  `insurance_premium` double UNSIGNED NOT NULL DEFAULT 0,
  `process_fees` double UNSIGNED NOT NULL DEFAULT 0,
  `loan_sign_fees` double UNSIGNED NOT NULL DEFAULT 0,
  `gst` double UNSIGNED NOT NULL DEFAULT 0,
  `transfer_to_bank` double UNSIGNED NOT NULL DEFAULT 0,
  `tenure_month` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `tenure_days` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `coupon_amount` double UNSIGNED NOT NULL DEFAULT 0,
  `coin` double UNSIGNED NOT NULL DEFAULT 0,
  `accident_cover` double UNSIGNED NOT NULL DEFAULT 0,
  `final_amount` double UNSIGNED NOT NULL DEFAULT 0,
  `total_pay_amount` double UNSIGNED NOT NULL DEFAULT 0,
  `passport_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `customer_id`, `loan_purpose_id`, `bank_account_id`, `transaction_id`, `device_id`, `ip_address`, `loan_purpose_title`, `name`, `description`, `amount`, `total_interest`, `insurance_premium`, `process_fees`, `loan_sign_fees`, `gst`, `transfer_to_bank`, `tenure_month`, `tenure_days`, `coupon_amount`, `coin`, `accident_cover`, `final_amount`, `total_pay_amount`, `passport_image`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'TI_UI1D17M08Y2022H5I46S55', 'fdsffgfsd', '6546466', 'Personal Loans', 'Silver', 'Use the Personal Loan Eligibility calculator to get pre-qualified for a loan.', 3000, 50, 50, 50, 30, 100, 2500, 2, 31, 50, 0, 1, 2500, 0, NULL, '2022-08-17 12:16:55', '2022-08-17 12:16:55'),
(2, 1, 1, 1, 'TI_UI1D31M08Y2022H5I26S44', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 50, 0, 1, 962, 0, NULL, '2022-08-31 11:56:44', '2022-08-31 11:56:44'),
(3, 1, 1, 1, 'TI_UI1D31M08Y2022H5I27S00', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 50, 8, 1, 970, 0, NULL, '2022-08-31 11:57:00', '2022-08-31 11:57:00'),
(4, 1, 1, 1, 'TI_UI1D31M08Y2022H5I27S13', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 0, 8, 1, 920, 0, NULL, '2022-08-31 11:57:13', '2022-08-31 11:57:13'),
(5, 1, 1, 1, 'TI_UI1D31M08Y2022H5I27S17', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 50, 8, 1, 970, 0, NULL, '2022-08-31 11:57:17', '2022-08-31 11:57:17'),
(6, 1, 1, 1, 'TI_UI1D31M08Y2022H5I27S26', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 50, 8, 1, 970, 0, NULL, '2022-08-31 11:57:26', '2022-08-31 11:57:26'),
(7, 1, 1, 1, 'TI_UI1D31M08Y2022H5I27S52', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 50, 8, 1, 970, 0, NULL, '2022-08-31 11:57:52', '2022-08-31 11:57:52'),
(8, 1, 1, 1, 'TI_UI1D31M08Y2022H5I28S17', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 50, 8, 1, 970, 0, NULL, '2022-08-31 11:58:17', '2022-08-31 11:58:17'),
(9, 1, 1, 1, 'TI_UI1D31M08Y2022H5I28S23', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 50, 8, 1, 970, 0, NULL, '2022-08-31 11:58:23', '2022-08-31 11:58:23'),
(10, 1, 1, 1, 'TI_UI1D31M08Y2022H5I28S41', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 10, 8, 1, 930, 0, NULL, '2022-08-31 11:58:41', '2022-08-31 11:58:41'),
(11, 1, 1, 1, 'TI_UI1D31M08Y2022H5I47S46', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 10, 8, 1, 930, 1010, NULL, '2022-08-31 12:17:46', '2022-08-31 12:17:46'),
(12, 1, 1, 1, 'TI_UI1D31M08Y2022H5I49S36', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 10, 8, 1, 930, 1010, NULL, '2022-08-31 12:19:36', '2022-08-31 12:19:36'),
(13, 1, 1, 1, 'TI_UI1D31M08Y2022H5I49S50', 'fdsffgfsd', '6546466', 'Personal Loans', 'l1', 'd10', 1000, 10, 20, 50, 30, 10, 912, 1, 31, 10, 8, 1, 930, 1010, NULL, '2022-08-31 12:19:50', '2022-08-31 12:19:50'),
(14, 1, 1, 1, 'TI_UI1D31M08Y2022H5I53S18', 'fdsffgfsd', '6546466', 'Personal Loans', 'dfdfdgdssddf', 'fgfdfg', 1000, 100, 10, 11, 1, 10, 775.7, 10, 310, 10, 8, 1, 793.7, 1100, NULL, '2022-08-31 12:23:18', '2022-08-31 12:23:18'),
(15, 1, 1, 1, 'TI_UI1D31M08Y2022H5I56S22', 'fdsffgfsd', '6546466', 'Personal Loans', 'dfdfdgdssddf', 'fgfdfg', 1000, 100, 10, 11, 1, 10, 775.7, 10, 310, 10, 8, 1, 793.7, 1100, NULL, '2022-08-31 12:26:22', '2022-08-31 12:26:22'),
(16, 1, 1, 1, 'TI_UI1D31M08Y2022H5I58S26', 'fdsffgfsd', '6546466', 'Personal Loans', 'dfdfdgdssddf', 'fgfdfg', 1000, 100, 10, 11, 1, 10, 775.7, 10, 310, 10, 8, 1, 793.7, 1100, NULL, '2022-08-31 12:28:26', '2022-08-31 12:28:26'),
(17, 1, 1, 1, 'TI_UI1D31M08Y2022H5I59S11', 'fdsffgfsd', '6546466', 'Personal Loans', 'dfdfdgdssddf', 'fgfdfg', 1000, 100, 10, 11, 1, 10, 775.7, 10, 310, 10, 8, 1, 793.7, 1100, NULL, '2022-08-31 12:29:11', '2022-08-31 12:29:11'),
(18, 1, 1, 1, 'TI_UI1D31M08Y2022H5I59S29', 'fdsffgfsd', '6546466', 'Personal Loans', 'dfdfdgdssddf', 'fgfdfg', 1000, 100, 10, 11, 1, 10, 775.7, 10, 310, 10, 8, 1, 793.7, 1100, NULL, '2022-08-31 12:29:29', '2022-08-31 12:29:29'),
(19, 1, 1, 1, 'TI_UI1D31M08Y2022H5I59S40', 'fdsffgfsd', '6546466', 'Personal Loans', 'dfdfdgdssddf', 'fgfdfg', 1000, 100, 10, 11, 1, 10, 775.7, 10, 310, 10, 8, 1, 793.7, 1100, NULL, '2022-08-31 12:29:40', '2022-08-31 12:29:40'),
(20, 1, 1, 1, 'TI_UI1D31M08Y2022H6I00S17', 'fdsffgfsd', '6546466', 'Personal Loans', 'dfdfdgdssddf', 'fgfdfg', 1000, 100, 10, 11, 1, 10, 775.7, 10, 310, 10, 8, 1, 793.7, 1100, NULL, '2022-08-31 12:30:17', '2022-08-31 12:30:17');

-- --------------------------------------------------------

--
-- Table structure for table `loan_documents`
--

CREATE TABLE `loan_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_documents`
--

INSERT INTO `loan_documents` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Pan card', '2022-08-26 11:52:12', '2022-08-26 11:52:12'),
(2, 'Addhar Card', '2022-08-26 11:52:25', '2022-08-26 11:52:25');

-- --------------------------------------------------------

--
-- Table structure for table `loan_document_maps`
--

CREATE TABLE `loan_document_maps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_type_id` bigint(20) UNSIGNED NOT NULL,
  `loan_document_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_document_maps`
--

INSERT INTO `loan_document_maps` (`id`, `loan_type_id`, `loan_document_id`, `created_at`, `updated_at`) VALUES
(10, 10, 1, NULL, NULL),
(11, 11, 2, NULL, NULL),
(12, 12, 1, NULL, NULL),
(13, 12, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `loan_eligibllity_criterias`
--

CREATE TABLE `loan_eligibllity_criterias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_eligibllity_criterias`
--

INSERT INTO `loan_eligibllity_criterias` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'age 18', '2022-08-26 11:56:35', '2022-08-26 11:56:35');

-- --------------------------------------------------------

--
-- Table structure for table `loan_eligibllity_criteria_maps`
--

CREATE TABLE `loan_eligibllity_criteria_maps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_type_id` bigint(20) UNSIGNED NOT NULL,
  `loan_eligibllity_criteria_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_eligibllity_criteria_maps`
--

INSERT INTO `loan_eligibllity_criteria_maps` (`id`, `loan_type_id`, `loan_eligibllity_criteria_id`, `created_at`, `updated_at`) VALUES
(7, 10, 1, NULL, NULL),
(8, 11, 1, NULL, NULL),
(9, 12, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `loan_installments`
--

CREATE TABLE `loan_installments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` bigint(20) UNSIGNED NOT NULL,
  `amount` double UNSIGNED NOT NULL,
  `end_date` date NOT NULL,
  `isCompleted` tinyint(4) NOT NULL DEFAULT 0,
  `complete_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_installments`
--

INSERT INTO `loan_installments` (`id`, `loan_id`, `amount`, `end_date`, `isCompleted`, `complete_date`, `created_at`, `updated_at`) VALUES
(1, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(2, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(3, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(4, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(5, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(6, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(7, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(8, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(9, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(10, 15, 110, '0000-00-00', 0, NULL, NULL, NULL),
(11, 20, 110, '2022-08-31', 0, NULL, NULL, NULL),
(12, 20, 110, '2022-10-01', 0, NULL, NULL, NULL),
(13, 20, 110, '2022-11-01', 0, NULL, NULL, NULL),
(14, 20, 110, '2022-12-02', 0, NULL, NULL, NULL),
(15, 20, 110, '2023-01-02', 0, NULL, NULL, NULL),
(16, 20, 110, '2023-02-02', 0, NULL, NULL, NULL),
(17, 20, 110, '2023-03-05', 0, NULL, NULL, NULL),
(18, 20, 110, '2023-04-05', 0, NULL, NULL, NULL),
(19, 20, 110, '2023-05-06', 0, NULL, NULL, NULL),
(20, 20, 110, '2023-06-06', 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `loan_purposes`
--

CREATE TABLE `loan_purposes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_purposes`
--

INSERT INTO `loan_purposes` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Personal Loans', NULL, NULL),
(2, 'Auto Loans', NULL, NULL),
(3, 'Student Loans', NULL, NULL),
(4, 'Mortgage Loans', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `loan_types`
--

CREATE TABLE `loan_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` double UNSIGNED NOT NULL DEFAULT 0,
  `interest_rate` int(10) UNSIGNED NOT NULL,
  `employee_types` tinyint(4) DEFAULT NULL,
  `total_interest` double UNSIGNED NOT NULL DEFAULT 0,
  `insurance_premium` double UNSIGNED NOT NULL DEFAULT 0,
  `process_fees` double UNSIGNED NOT NULL DEFAULT 0,
  `loan_sign_fees` double UNSIGNED NOT NULL DEFAULT 0,
  `gst` double UNSIGNED NOT NULL DEFAULT 0,
  `gst_amount` double UNSIGNED NOT NULL,
  `transfer_to_bank` double UNSIGNED NOT NULL DEFAULT 0,
  `tenure_month` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `tenure_days` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_types`
--

INSERT INTO `loan_types` (`id`, `name`, `description`, `amount`, `interest_rate`, `employee_types`, `total_interest`, `insurance_premium`, `process_fees`, `loan_sign_fees`, `gst`, `gst_amount`, `transfer_to_bank`, `tenure_month`, `tenure_days`, `created_at`, `updated_at`) VALUES
(1, 'Silver', 'Use the Personal Loan Eligibility calculator to get pre-qualified for a loan.', 3000, 0, 1, 50, 50, 50, 30, 100, 0, 2500, 2, 31, NULL, NULL),
(2, 'Online Purchase Loan', 'A final, personal loan amount that you can get from a lender depends on your salary', 5000, 0, 1, 50, 50, 50, 30, 100, 0, 4500, 2, 31, NULL, NULL),
(3, 'gfghfggh', 'gfdfh', 1000, 1, 2, 1.1, 1.32, 1, 1, 1.5555574412414, 17.33, 868.57, 1, 34, '2022-08-20 06:28:43', '2022-08-20 06:28:43'),
(4, 'ghghh', 'ghgh', 3000, 101, 2, 303, 10, 10, 100, 10, 351.3, 2135.7, 1, 31, '2022-08-24 10:58:50', '2022-08-24 10:59:03'),
(5, 'dfdfdg', 'fgfdfg', 1000, 10, 2, 100, 10, 11, 1, 10, 111.3, 775.7, 10, 310, '2022-08-29 10:20:05', '2022-08-29 10:20:05'),
(6, 'dfdfdgds', 'fgfdfg', 1000, 10, 2, 100, 10, 11, 1, 10, 111.3, 775.7, 10, 310, '2022-08-29 10:20:42', '2022-08-29 10:20:42'),
(7, 'dfdfdgdssd', 'fgfdfg', 1000, 10, 2, 100, 10, 11, 1, 10, 111.3, 775.7, 10, 310, '2022-08-29 10:23:28', '2022-08-29 10:23:28'),
(8, 'dfdfdgdssddf', 'fgfdfg', 1000, 10, 2, 100, 10, 11, 1, 10, 111.3, 775.7, 10, 310, '2022-08-29 10:24:06', '2022-08-29 10:24:06'),
(9, 'fd', 'dfdfdf', 1000, 1, 1, 1, 1, 1, 1, 1, 10.14, 975.86, 1, 31, '2022-08-29 10:26:20', '2022-08-29 10:26:20'),
(10, 'fdre', 'dfdfdf', 1000, 1, 1, 1, 1, 1, 1, 1, 10.14, 975.86, 1, 31, '2022-08-29 10:26:42', '2022-08-29 10:26:42'),
(11, 'fdf', 'dgfdfg', 3000, 1, 1, 3, 56, 5, 5, 1, 35.59, 2405.41, 1, 31, '2022-08-29 11:38:08', '2022-08-29 11:38:08'),
(12, 'l1', 'd10', 1000, 10, 1, 10, 20, 50, 30, 10, 8, 912, 1, 31, '2022-08-30 10:35:40', '2022-08-30 10:35:40');

-- --------------------------------------------------------

--
-- Table structure for table `loan_type_criterias`
--

CREATE TABLE `loan_type_criterias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_type_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_type_criterias`
--

INSERT INTO `loan_type_criterias` (`id`, `loan_type_id`, `title`, `created_at`, `updated_at`) VALUES
(1, 1, 'Above 21 years of age.', NULL, NULL),
(2, 1, 'Residence of india', NULL, NULL),
(3, 1, 'Minimum family income of 15000', NULL, NULL),
(4, 2, 'Above 21 years of age.', NULL, NULL),
(5, 2, 'Residence of india', NULL, NULL),
(6, 2, 'Minimum family income of 15000', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `loan_type_documents`
--

CREATE TABLE `loan_type_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_type_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_type_documents`
--

INSERT INTO `loan_type_documents` (`id`, `loan_type_id`, `title`, `created_at`, `updated_at`) VALUES
(1, 1, 'PAN Card', NULL, NULL),
(2, 1, 'Address Proof', NULL, NULL),
(3, 2, 'PAN Card', NULL, NULL),
(4, 2, 'Address Proof', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lu_company_names`
--

CREATE TABLE `lu_company_names` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lu_company_names`
--

INSERT INTO `lu_company_names` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Runolfsson Ltd', 1, NULL, NULL),
(2, 'Bergstrom PLC', 1, NULL, NULL),
(3, 'Wuckert LLC', 1, NULL, NULL),
(4, 'Mills Wehner', 1, NULL, NULL),
(5, 'Windler Ankunding', 1, NULL, NULL),
(6, 'Schuster Ltd', 1, NULL, NULL),
(7, 'Howe and Sons', 1, NULL, NULL),
(8, 'Nicolas Group', 1, NULL, NULL),
(9, 'Hettinger Ltd', 1, NULL, NULL),
(10, 'Veum Ltd', 1, NULL, NULL),
(11, 'Cronin PLC', 1, NULL, NULL),
(12, 'Wolf Inc', 1, NULL, NULL),
(13, 'mmm', 1, '2022-08-19 05:32:31', '2022-08-19 05:32:47');

-- --------------------------------------------------------

--
-- Table structure for table `lu_education`
--

CREATE TABLE `lu_education` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lu_education`
--

INSERT INTO `lu_education` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Advanced Diploma Courses', 1, NULL, NULL),
(2, 'Aeronautical Engineering', 1, NULL, NULL),
(3, 'Automation and Robotics', 1, NULL, NULL),
(4, 'Automobile Engineering', 1, NULL, NULL),
(5, 'Aviation Courses', 1, NULL, NULL),
(6, 'B.Com (Hons.)', 1, NULL, NULL),
(7, 'B.Com- Bachelor of Commerce', 1, NULL, NULL),
(8, 'B.Sc- Interior Design', 1, NULL, NULL),
(9, 'B.Sc.- Hospitality and Hotel Administration', 1, NULL, NULL),
(10, 'BA (Hons.) in Economics', 1, NULL, NULL),
(11, 'BA in Histor', 1, NULL, NULL),
(12, 'BBA- Bachelor of Business Administration', 1, NULL, NULL),
(13, 'BBA- Bachelor of Business Administration', 1, NULL, NULL),
(14, 'BBS- Bachelor of Business Studies', 1, NULL, NULL),
(15, 'BEM- Bachelor of Event Management', 1, NULL, NULL),
(16, 'BFA- Bachelor of Fine Arts', 1, NULL, NULL),
(17, 'BFD- Bachelor of Fashion Designing', 1, NULL, NULL),
(18, 'BJMC- Bachelor of Journalism and Mass Communication', 1, NULL, NULL),
(19, 'BMS- Bachelor of Management Science', 1, NULL, NULL),
(20, 'BSW- Bachelor of Social Work', 1, NULL, NULL),
(21, 'BTTM- Bachelor of Travel and Tourism Management', 1, NULL, NULL),
(22, 'Bachelor in Foreign Language', 1, NULL, NULL),
(23, 'Bachelor of Design', 1, NULL, NULL),
(24, 'Bachelor of Design (B. Design)', 1, NULL, NULL),
(25, 'Bachelor of Performing Arts', 1, NULL, NULL),
(26, 'Biotechnology Engineering', 1, NULL, NULL),
(27, 'CA- Chartered Accountancy', 1, NULL, NULL),
(28, 'CS- Company Secretary', 1, NULL, NULL),
(29, 'Ceramic Engineering', 1, NULL, NULL),
(30, 'Certificate Courses', 1, NULL, NULL),
(31, 'Chemical Engineering', 1, NULL, NULL),
(32, 'Civil Engineering', 1, NULL, NULL),
(33, 'Computer Science and Engineering', 1, NULL, NULL),
(34, 'Construction Engineering', 1, NULL, NULL),
(35, 'Diploma Courses', 1, NULL, NULL),
(36, 'Electrical and Electronics Engineering', 1, NULL, NULL),
(37, 'Electronics and Communication Engineering', 1, NULL, NULL),
(38, 'Instrumentation Engineering', 1, NULL, NULL),
(39, 'Integarted Law Program- BBA LL.B', 1, NULL, NULL),
(40, 'Integrated Law Course- BA + LL.B', 1, NULL, NULL),
(41, 'Integrated Law Program- B.Com LL.B.', 1, NULL, NULL),
(42, 'Petroleum Engineering', 1, NULL, NULL),
(43, 'Power Engineering', 1, NULL, NULL),
(44, 'Robotics Engineering', 1, NULL, NULL),
(45, 'Smart Manufacturing & Automation', 1, NULL, NULL),
(46, 'Structural Engineering', 1, NULL, NULL),
(47, 'Textile Engineering', 1, NULL, NULL),
(48, 'Transportation Engineering', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lu_professions`
--

CREATE TABLE `lu_professions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lu_professions`
--

INSERT INTO `lu_professions` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Medical', 1, NULL, NULL),
(2, 'Merchant Navy', 1, NULL, NULL),
(3, 'Engineering', 1, NULL, NULL),
(4, 'Teaching', 1, NULL, NULL),
(5, 'Chartered Accountant', 1, NULL, NULL),
(6, 'Management', 1, NULL, NULL),
(7, 'Business Man', 1, NULL, NULL),
(8, 'Legal profession', 1, NULL, NULL),
(9, 'Management Consultant', 1, NULL, NULL),
(10, 'Civil Service', 1, NULL, NULL),
(11, 'Law Enforcement', 1, NULL, NULL),
(12, 'Scientist', 1, NULL, NULL),
(13, 'Entertainment Industry', 1, NULL, NULL),
(14, 'Designer', 1, NULL, NULL),
(15, 'Hotel Management', 1, NULL, NULL),
(16, 'Fashion Industry', 1, NULL, NULL),
(17, 'Technology Careers', 1, NULL, NULL),
(18, 'NGO/ Charity Careers', 1, NULL, NULL),
(19, 'Hair or makeup or beauty artists', 1, NULL, NULL),
(20, 'Artist', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lu_salary_modes`
--

CREATE TABLE `lu_salary_modes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lu_salary_modes`
--

INSERT INTO `lu_salary_modes` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Bank Transfer', 1, NULL, NULL),
(2, 'Cash', 1, NULL, NULL),
(3, 'Cheque', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_07_31_132450_create_lu_company_names_table', 1),
(6, '2022_07_31_132501_create_lu_salary_modes_table', 1),
(7, '2022_07_31_132515_create_lu_education_table', 1),
(8, '2022_07_31_132528_create_lu_professions_table', 1),
(9, '2022_07_31_132706_create_customers_table', 1),
(10, '2022_08_10_175209_create_loan_types_table', 1),
(11, '2022_08_11_184103_create_loan_purposes_table', 1),
(12, '2022_08_11_191408_create_bank_names_table', 1),
(13, '2022_08_11_194833_create_bank_accounts_table', 1),
(14, '2022_08_16_162542_create_loan_type_documents_table', 1),
(15, '2022_08_16_163039_create_loan_type_criterias_table', 1),
(16, '2022_08_16_171956_create_coupons_table', 1),
(17, '2022_08_17_170311_create_loans_table', 1),
(18, '2022_08_26_170608_create_loan_eligibllity_criterias_table', 2),
(19, '2022_08_26_171612_create_loan_documents_table', 2),
(20, '2022_08_26_173231_create_loan_eligibllity_criteria_maps_table', 3),
(21, '2022_08_26_173240_create_loan_document_maps_table', 3),
(22, '2022_08_31_165419_create_applied_coupons_table', 4),
(23, '2022_08_31_173518_create_loan_installments_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_admin` tinyint(4) NOT NULL DEFAULT 0,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `image`, `is_admin`, `is_active`, `remember_token`, `password`, `email_verified_at`, `created_at`, `updated_at`) VALUES
(1, 'Hello', 'hello@gmail.com', NULL, 1, 1, NULL, '$2y$10$2MH/7yL1XiQg.CUjF4EPi.75d1haACiukRbyqlk.RaARrnjE6CpCG', NULL, NULL, NULL),
(2, 'Black', 'black@gmail.com', NULL, 1, 1, NULL, '$2y$10$6iouit8GtWAsOzEsheSh1.vva7/C83hZorA2op.xzydnUprG4t/2W', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applied_coupons`
--
ALTER TABLE `applied_coupons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `applied_coupons_customer_id_foreign` (`customer_id`),
  ADD KEY `applied_coupons_loan_id_foreign` (`loan_id`),
  ADD KEY `applied_coupons_coupon_id_foreign` (`coupon_id`);

--
-- Indexes for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bank_accounts_customer_id_foreign` (`customer_id`),
  ADD KEY `bank_accounts_bank_name_id_foreign` (`bank_name_id`);

--
-- Indexes for table `bank_names`
--
ALTER TABLE `bank_names`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customers_lu_company_name_id_foreign` (`lu_company_name_id`),
  ADD KEY `customers_lu_salary_mode_id_foreign` (`lu_salary_mode_id`),
  ADD KEY `customers_lu_education_id_foreign` (`lu_education_id`),
  ADD KEY `customers_lu_profession_id_foreign` (`lu_profession_id`),
  ADD KEY `customers_referral_by_foreign` (`referral_by`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loans_customer_id_foreign` (`customer_id`),
  ADD KEY `loans_loan_purpose_id_foreign` (`loan_purpose_id`),
  ADD KEY `loans_bank_account_id_foreign` (`bank_account_id`);

--
-- Indexes for table `loan_documents`
--
ALTER TABLE `loan_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_document_maps`
--
ALTER TABLE `loan_document_maps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_document_maps_loan_type_id_foreign` (`loan_type_id`),
  ADD KEY `loan_document_maps_loan_document_id_foreign` (`loan_document_id`);

--
-- Indexes for table `loan_eligibllity_criterias`
--
ALTER TABLE `loan_eligibllity_criterias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_eligibllity_criteria_maps`
--
ALTER TABLE `loan_eligibllity_criteria_maps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_eligibllity_criteria_maps_loan_type_id_foreign` (`loan_type_id`),
  ADD KEY `loan_criterias` (`loan_eligibllity_criteria_id`);

--
-- Indexes for table `loan_installments`
--
ALTER TABLE `loan_installments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_installments_loan_id_foreign` (`loan_id`);

--
-- Indexes for table `loan_purposes`
--
ALTER TABLE `loan_purposes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_types`
--
ALTER TABLE `loan_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_type_criterias`
--
ALTER TABLE `loan_type_criterias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_type_criterias_loan_type_id_foreign` (`loan_type_id`);

--
-- Indexes for table `loan_type_documents`
--
ALTER TABLE `loan_type_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_type_documents_loan_type_id_foreign` (`loan_type_id`);

--
-- Indexes for table `lu_company_names`
--
ALTER TABLE `lu_company_names`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lu_education`
--
ALTER TABLE `lu_education`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lu_professions`
--
ALTER TABLE `lu_professions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lu_salary_modes`
--
ALTER TABLE `lu_salary_modes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applied_coupons`
--
ALTER TABLE `applied_coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bank_names`
--
ALTER TABLE `bank_names`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `loan_documents`
--
ALTER TABLE `loan_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `loan_document_maps`
--
ALTER TABLE `loan_document_maps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `loan_eligibllity_criterias`
--
ALTER TABLE `loan_eligibllity_criterias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loan_eligibllity_criteria_maps`
--
ALTER TABLE `loan_eligibllity_criteria_maps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `loan_installments`
--
ALTER TABLE `loan_installments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `loan_purposes`
--
ALTER TABLE `loan_purposes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `loan_types`
--
ALTER TABLE `loan_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `loan_type_criterias`
--
ALTER TABLE `loan_type_criterias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `loan_type_documents`
--
ALTER TABLE `loan_type_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lu_company_names`
--
ALTER TABLE `lu_company_names`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `lu_education`
--
ALTER TABLE `lu_education`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `lu_professions`
--
ALTER TABLE `lu_professions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `lu_salary_modes`
--
ALTER TABLE `lu_salary_modes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applied_coupons`
--
ALTER TABLE `applied_coupons`
  ADD CONSTRAINT `applied_coupons_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `applied_coupons_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `applied_coupons_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD CONSTRAINT `bank_accounts_bank_name_id_foreign` FOREIGN KEY (`bank_name_id`) REFERENCES `bank_names` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `bank_accounts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_lu_company_name_id_foreign` FOREIGN KEY (`lu_company_name_id`) REFERENCES `lu_company_names` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `customers_lu_education_id_foreign` FOREIGN KEY (`lu_education_id`) REFERENCES `lu_education` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `customers_lu_profession_id_foreign` FOREIGN KEY (`lu_profession_id`) REFERENCES `lu_professions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `customers_lu_salary_mode_id_foreign` FOREIGN KEY (`lu_salary_mode_id`) REFERENCES `lu_salary_modes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `customers_referral_by_foreign` FOREIGN KEY (`referral_by`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `loans_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `loans_loan_purpose_id_foreign` FOREIGN KEY (`loan_purpose_id`) REFERENCES `loan_purposes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `loan_document_maps`
--
ALTER TABLE `loan_document_maps`
  ADD CONSTRAINT `loan_document_maps_loan_document_id_foreign` FOREIGN KEY (`loan_document_id`) REFERENCES `loan_documents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `loan_document_maps_loan_type_id_foreign` FOREIGN KEY (`loan_type_id`) REFERENCES `loan_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `loan_eligibllity_criteria_maps`
--
ALTER TABLE `loan_eligibllity_criteria_maps`
  ADD CONSTRAINT `loan_criterias` FOREIGN KEY (`loan_eligibllity_criteria_id`) REFERENCES `loan_eligibllity_criterias` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `loan_eligibllity_criteria_maps_loan_type_id_foreign` FOREIGN KEY (`loan_type_id`) REFERENCES `loan_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `loan_installments`
--
ALTER TABLE `loan_installments`
  ADD CONSTRAINT `loan_installments_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `loan_type_criterias`
--
ALTER TABLE `loan_type_criterias`
  ADD CONSTRAINT `loan_type_criterias_loan_type_id_foreign` FOREIGN KEY (`loan_type_id`) REFERENCES `loan_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `loan_type_documents`
--
ALTER TABLE `loan_type_documents`
  ADD CONSTRAINT `loan_type_documents_loan_type_id_foreign` FOREIGN KEY (`loan_type_id`) REFERENCES `loan_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
