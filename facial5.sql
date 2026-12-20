-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 20, 2026 at 02:49 PM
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
-- Database: `facial`
--

-- --------------------------------------------------------

--
-- Table structure for table `absent_application`
--

CREATE TABLE `absent_application` (
  `app_id` bigint(20) UNSIGNED NOT NULL,
  `absent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `absent_approval`
--

CREATE TABLE `absent_approval` (
  `approval_id` bigint(20) UNSIGNED NOT NULL,
  `absent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `approved_by` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `absent_monthly_summary`
--

CREATE TABLE `absent_monthly_summary` (
  `abs_sum_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `month` varchar(20) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `total_absent_days` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `absent_reason`
--

CREATE TABLE `absent_reason` (
  `reason_id` bigint(20) UNSIGNED NOT NULL,
  `absent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `absent_records`
--

CREATE TABLE `absent_records` (
  `absent_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `reason` varchar(100) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `month` int(11) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `subject_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absent_records`
--

INSERT INTO `absent_records` (`absent_id`, `student_id`, `date`, `reason`, `type`, `month`, `year`, `subject_name`) VALUES
(5, 2, '2026-12-17', 'Sick', 'Full Day', NULL, NULL, NULL),
(6, 2, '2026-12-18', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organisation_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('SuperAdmin','OrganisationAdmin') NOT NULL DEFAULT 'OrganisationAdmin',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `organisation_id`, `name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(2, 3, 'Parthib Ghosh', 'parthibghosh380@gmail.com', '$2y$12$8kF/pN1dOmH26MXl.UO23OpU7lI0a3ZaPWwtOJzfLQ/i4lQxhIouu', '', 'active', '2026-12-19 15:16:28', '2026-12-19 15:16:28');

-- --------------------------------------------------------

--
-- Table structure for table `admin_absent_application`
--

CREATE TABLE `admin_absent_application` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `reason_id` bigint(20) UNSIGNED NOT NULL,
  `absent_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `reason_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `admin_absent_approval`
--

CREATE TABLE `admin_absent_approval` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` bigint(20) UNSIGNED NOT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `remarks` text DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `admin_absent_monthly_summary`
--

CREATE TABLE `admin_absent_monthly_summary` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `month_year` varchar(7) NOT NULL,
  `total_absent` int(11) DEFAULT 0,
  `total_approved` int(11) DEFAULT 0,
  `total_pending` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `admin_absent_monthly_summary`
--

INSERT INTO `admin_absent_monthly_summary` (`id`, `admin_id`, `month_year`, `total_absent`, `total_approved`, `total_pending`, `created_at`, `updated_at`) VALUES
(1, 2, '2026-12', 2, 2, 0, '2026-12-19 09:55:02', '2026-12-19 09:55:02');

-- --------------------------------------------------------

--
-- Table structure for table `admin_absent_reason`
--

CREATE TABLE `admin_absent_reason` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reason_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_absent_records`
--

CREATE TABLE `admin_absent_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `application_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reason_id` bigint(20) UNSIGNED NOT NULL,
  `absent_date` date NOT NULL,
  `status` varchar(20) DEFAULT 'Absent',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_monthly_attendance`
--

CREATE TABLE `admin_monthly_attendance` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `month_year` varchar(7) NOT NULL,
  `total_days` int(11) DEFAULT 0,
  `present_days` int(11) DEFAULT 0,
  `absent_days` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_monthly_attendance`
--

INSERT INTO `admin_monthly_attendance` (`id`, `admin_id`, `month_year`, `total_days`, `present_days`, `absent_days`, `created_at`, `updated_at`) VALUES
(4, 2, '2027-12', 27, 25, 2, '2026-12-18 16:32:43', NULL),
(5, 2, '2026-12', 27, 25, 2, '2026-12-19 15:19:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_monthly_leave`
--

CREATE TABLE `admin_monthly_leave` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `month_year` varchar(7) NOT NULL,
  `casual_leave` int(11) DEFAULT 0,
  `sick_leave` int(11) DEFAULT 0,
  `total_leave` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_monthly_leave`
--

INSERT INTO `admin_monthly_leave` (`id`, `admin_id`, `month_year`, `casual_leave`, `sick_leave`, `total_leave`, `created_at`, `updated_at`) VALUES
(1, 2, '2027-12', 0, 0, 0, '2026-12-19 09:48:33', '2026-12-19 09:48:33');

-- --------------------------------------------------------

--
-- Table structure for table `admin_monthly_performance`
--

CREATE TABLE `admin_monthly_performance` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `month_year` varchar(7) NOT NULL,
  `rating` decimal(3,1) DEFAULT 0.0,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_monthly_performance`
--

INSERT INTO `admin_monthly_performance` (`id`, `admin_id`, `month_year`, `rating`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 2, '2027-12', 0.0, NULL, '2026-12-19 09:48:33', '2026-12-19 09:48:33');

-- --------------------------------------------------------

--
-- Table structure for table `admin_monthly_salary`
--

CREATE TABLE `admin_monthly_salary` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `month_year` varchar(7) NOT NULL,
  `base_salary` decimal(10,2) DEFAULT 0.00,
  `bonus` decimal(10,2) DEFAULT 0.00,
  `deduction` decimal(10,2) DEFAULT 0.00,
  `net_salary` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_monthly_salary`
--

INSERT INTO `admin_monthly_salary` (`id`, `admin_id`, `month_year`, `base_salary`, `bonus`, `deduction`, `net_salary`, `created_at`, `updated_at`) VALUES
(2, 2, '2027-12', 0.00, 0.00, 0.00, 0.00, '2026-12-19 09:48:33', '2026-12-19 09:48:33');

-- --------------------------------------------------------

--
-- Table structure for table `admin_monthly_summary`
--

CREATE TABLE `admin_monthly_summary` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `month_year` varchar(7) NOT NULL,
  `present_days` int(11) DEFAULT 0,
  `absent_days` int(11) DEFAULT 0,
  `total_salary` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_monthly_summary`
--

INSERT INTO `admin_monthly_summary` (`id`, `admin_id`, `month_year`, `present_days`, `absent_days`, `total_salary`, `created_at`, `updated_at`) VALUES
(1, 2, '2027-12', 25, 2, 0.00, '2026-12-19 09:48:33', '2026-12-19 09:48:33');

-- --------------------------------------------------------

--
-- Table structure for table `admin_yearly_attendances`
--

CREATE TABLE `admin_yearly_attendances` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `year` int(11) NOT NULL,
  `total_days` int(11) DEFAULT 0,
  `working_days` int(11) DEFAULT 0,
  `present_days` int(11) DEFAULT 0,
  `absent_days` int(11) DEFAULT 0,
  `holiday` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_yearly_attendances`
--

INSERT INTO `admin_yearly_attendances` (`id`, `admin_id`, `year`, `total_days`, `working_days`, `present_days`, `absent_days`, `holiday`, `created_at`, `updated_at`) VALUES
(5, 2, 2026, 365, 313, 311, 2, 52, '2026-12-19 09:46:38', '2026-12-19 09:46:38');

-- --------------------------------------------------------

--
-- Table structure for table `admin_yearly_leave`
--

CREATE TABLE `admin_yearly_leave` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `year` int(11) NOT NULL,
  `total_leave` int(11) DEFAULT 0,
  `casual_leave` int(11) DEFAULT 0,
  `sick_leave` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_yearly_performance`
--

CREATE TABLE `admin_yearly_performance` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `year` int(11) NOT NULL,
  `avg_rating` decimal(3,1) DEFAULT 0.0,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_yearly_salary`
--

CREATE TABLE `admin_yearly_salary` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `year` int(11) NOT NULL,
  `total_salary` decimal(12,2) DEFAULT 0.00,
  `total_bonus` decimal(10,2) DEFAULT 0.00,
  `total_deduction` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_yearly_summary`
--

CREATE TABLE `admin_yearly_summary` (
  `id` int(11) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `year` int(11) NOT NULL,
  `present_days` int(11) DEFAULT 0,
  `absent_days` int(11) DEFAULT 0,
  `total_salary` decimal(12,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organisation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `status` varchar(255) DEFAULT 'PRESENT',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `attendance_window_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `marked_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `organisation_id`, `student_id`, `date`, `time`, `status`, `created_at`, `updated_at`, `attendance_window_id`, `subject`, `photo`, `marked_at`) VALUES
(1, 3, 1, '2026-11-04', '18:29:38', 'PRESENT', '2026-11-04 12:33:51', '2026-11-04 12:59:38', NULL, NULL, NULL, NULL),
(2, 3, 2, '2026-11-04', '18:29:26', 'PRESENT', '2026-11-04 12:58:38', '2026-11-04 12:59:26', NULL, NULL, NULL, NULL),
(3, 3, 2, '2026-11-05', '07:52:45', 'PRESENT', '2026-11-05 00:46:03', '2026-11-05 02:22:45', 1, 'Math', 'attendance/attendance_2_1_1793859363.jpg', '2026-11-05 00:46:03'),
(4, 3, 1, '2026-11-05', '07:00:40', 'PRESENT', '2026-11-05 01:30:40', '2026-11-05 01:30:40', NULL, NULL, NULL, NULL),
(5, 3, 1, '2026-11-05', NULL, 'present', '2026-11-05 01:50:25', '2026-11-05 01:50:25', 1, 'Math', 'attendance/attendance_1_1_1793863225.jpg', '2026-11-05 01:50:25'),
(6, 3, 2, '2026-11-07', NULL, 'present', '2026-11-07 09:58:02', '2026-11-07 09:58:02', 5, 'Math', 'attendance/attendance_2_5_1794065279.jpg', '2026-11-07 09:58:02'),
(7, 3, 2, '2026-11-14', NULL, 'present', '2026-11-14 12:14:45', '2026-11-14 12:14:45', 6, 'Math', 'attendance/attendance_2_6_1794678282.jpg', '2026-11-14 12:14:45'),
(8, 3, 3, '2026-11-22', NULL, 'present', '2026-11-22 01:26:31', '2026-11-22 01:26:31', 6, 'Math', 'attendance/attendance_3_6_1795330588.jpg', '2026-11-22 01:26:31'),
(9, 3, 3, '2026-11-27', NULL, 'present', '2026-11-27 10:39:01', '2026-11-27 10:39:01', 12, 'Math', 'attendance/attendance_3_12_1795795741.jpg', '2026-11-27 10:39:01'),
(10, 3, 2, '2026-12-18', NULL, 'present', '2026-12-18 11:07:59', '2026-12-18 11:07:59', 13, 'Math', 'attendance/attendance_2_13_1797611876.jpg', '2026-12-18 11:07:59');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_windows`
--

CREATE TABLE `attendance_windows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organisation_id` bigint(20) UNSIGNED NOT NULL,
  `supervisor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT 10,
  `is_open` tinyint(1) NOT NULL DEFAULT 1,
  `opened_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_windows`
--

INSERT INTO `attendance_windows` (`id`, `organisation_id`, `supervisor_id`, `subject`, `duration_minutes`, `is_open`, `opened_at`, `closed_at`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 'Math', 10, 0, '2026-11-05 00:30:18', '2026-11-05 02:24:06', '2026-11-05 00:30:18', '2026-11-05 02:24:06'),
(2, 1, 1, 'Math', 10, 0, '2026-11-05 01:51:07', '2026-11-05 01:51:21', '2026-11-05 01:51:07', '2026-11-05 01:51:21'),
(3, 3, 2, 'Math', 10, 0, '2026-11-05 02:24:15', '2026-11-05 02:24:21', '2026-11-05 02:24:15', '2026-11-05 02:24:21'),
(4, 3, 2, 'Math', 10, 0, '2026-11-05 02:24:33', '2026-11-05 02:24:49', '2026-11-05 02:24:33', '2026-11-05 02:24:49'),
(5, 3, 2, 'Math', 10, 0, '2026-11-07 09:56:51', '2026-11-07 11:11:52', '2026-11-07 09:56:51', '2026-11-07 11:11:52'),
(6, 3, 2, 'Math', 10, 0, '2026-11-14 12:14:11', '2026-11-27 10:24:09', '2026-11-14 12:14:11', '2026-11-27 10:24:09'),
(7, 3, 2, 'Math', 10, 0, '2026-11-27 10:26:48', '2026-11-27 10:26:52', '2026-11-27 10:26:48', '2026-11-27 10:26:52'),
(8, 3, 2, 'Math', 10, 0, '2026-11-27 10:26:58', '2026-11-27 10:26:59', '2026-11-27 10:26:58', '2026-11-27 10:26:59'),
(9, 3, 2, 'Math', 10, 0, '2026-11-27 10:26:59', '2026-11-27 10:27:51', '2026-11-27 10:26:59', '2026-11-27 10:27:51'),
(10, 3, 2, 'Math', 10, 0, '2026-11-27 10:28:05', '2026-11-27 10:28:05', '2026-11-27 10:28:05', '2026-11-27 10:28:05'),
(11, 3, 2, 'Math', 10, 0, '2026-11-27 10:28:05', '2026-11-27 10:36:54', '2026-11-27 10:28:05', '2026-11-27 10:36:54'),
(12, 3, 2, 'Math', 10, 1, '2026-11-27 10:37:01', NULL, '2026-11-27 10:37:01', '2026-11-27 10:37:01'),
(13, 3, 3, 'Math', 10, 1, '2026-11-27 11:51:36', NULL, '2026-11-27 11:51:36', '2026-11-27 11:51:36');

-- --------------------------------------------------------

--
-- Table structure for table `daily_attendance`
--

CREATE TABLE `daily_attendance` (
  `daily_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `monthly_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date` date NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `early_departures`
--

CREATE TABLE `early_departures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `organisation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `requester_role` varchar(20) DEFAULT 'student',
  `date` date NOT NULL,
  `departure_time` time NOT NULL,
  `reason` text NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `early_departures`
--

INSERT INTO `early_departures` (`id`, `student_id`, `user_id`, `organisation_id`, `requester_role`, `date`, `departure_time`, `reason`, `status`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, NULL, 2, 1, 'super_admin', '2026-11-28', '05:51:00', 'Fever-Sick', 'pending', NULL, '2026-11-28 00:25:31', '2026-11-28 06:11:27'),
(2, NULL, 2, 1, 'super_admin', '2026-11-28', '08:59:00', 'Fever Sick', 'pending', NULL, '2026-11-28 00:25:56', '2026-11-28 06:11:27'),
(3, NULL, 3, 3, 'student', '2026-11-28', '13:27:00', 'Fever-Sick', 'pending', NULL, '2026-11-28 01:26:18', '2026-11-28 01:26:18'),
(4, NULL, 3, 3, 'student', '2026-11-28', '15:30:00', 'Fever-Sick', 'pending', NULL, '2026-11-28 01:27:44', '2026-11-28 01:27:44'),
(5, NULL, 3, 3, 'student', '2026-11-28', '15:44:00', 'Personal reason', 'pending', NULL, '2026-11-28 01:41:55', '2026-11-28 01:41:55'),
(6, NULL, 3, 3, 'organization admin', '2026-11-28', '14:46:00', 'Fever-Sick', 'rejected', NULL, '2026-11-28 01:44:13', '2026-12-18 09:20:30'),
(7, NULL, 3, 3, 'organization admin', '2026-12-07', '21:55:00', 'Fever', 'approved', NULL, '2026-12-07 07:51:34', '2026-12-18 09:20:24');

-- --------------------------------------------------------

--
-- Table structure for table `faces`
--

CREATE TABLE `faces` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `organisation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `photo` longtext NOT NULL,
  `class_status` varchar(255) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faces`
--

INSERT INTO `faces` (`id`, `student_id`, `organisation_id`, `photo`, `class_status`, `action`, `created_at`, `updated_at`) VALUES
(1, 6, 1, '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', 'active', 'enrolled', '2026-11-29 12:34:04', '2026-11-29 12:34:04');
INSERT INTO `faces` (`id`, `student_id`, `organisation_id`, `photo`, `class_status`, `action`, `created_at`, `updated_at`) VALUES
(2, 7, 1, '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', 'active', 'enrolled', '2026-11-29 12:34:24', '2026-11-29 12:34:24');

-- --------------------------------------------------------

--
-- Table structure for table `face_embeddings`
--

CREATE TABLE `face_embeddings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `embedding` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`embedding`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leaves_table`
--

CREATE TABLE `leaves_table` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `number_of_days` int(11) NOT NULL,
  `reason` text NOT NULL,
  `granted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leaves_table`
--

INSERT INTO `leaves_table` (`id`, `user_id`, `number_of_days`, `reason`, `granted_by`, `created_at`, `updated_at`, `status`) VALUES
(1, 3, 20, 'Fever-Sick', NULL, '2026-11-28 12:24:37', '2026-11-28 12:49:53', 'Approved'),
(2, 3, 30, 'Personal Reason', NULL, '2026-11-28 12:59:43', '2026-11-28 13:00:00', 'Approved');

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
(1, '2026_09_22_070520_create_personal_access_tokens_table', 1),
(3, '2026_11_05_013148_create_attendance_windows_table', 2),
(4, '2026_11_04_163553_create_students_table', 1),
(5, '2026_11_05_113600_fix_attendances_table', 3),
(6, '2025_11_04_163627_create_attendances_table', 1),
(7, '2026_11_22_170050_create_leaves_table', 4),
(8, '2026_11_22_181729_add_leave_date_to_leaves_table', 5),
(9, '2026_11_23_150015_create_grant_authorities_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `monthly_attendance`
--

CREATE TABLE `monthly_attendance` (
  `monthly_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `month` varchar(20) NOT NULL,
  `year` int(11) NOT NULL,
  `total_days` int(11) DEFAULT NULL,
  `total_working_days` int(11) DEFAULT NULL,
  `holiday_days` int(11) DEFAULT NULL,
  `total_present_days` int(11) DEFAULT NULL,
  `total_absent_days` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `monthly_attendance`
--

INSERT INTO `monthly_attendance` (`monthly_id`, `student_id`, `month`, `year`, `total_days`, `total_working_days`, `holiday_days`, `total_present_days`, `total_absent_days`) VALUES
(1, 1, 'January', 2026, NULL, 30, NULL, 25, 5),
(5, 2, '1', 2026, NULL, 27, NULL, 24, 3),
(6, 2, '1', 2027, NULL, 26, NULL, 24, 2);

-- --------------------------------------------------------

--
-- Table structure for table `monthly_leave`
--

CREATE TABLE `monthly_leave` (
  `leave_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `monthly_id` bigint(20) UNSIGNED DEFAULT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `monthly_subject_wise`
--

CREATE TABLE `monthly_subject_wise` (
  `ms_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `monthly_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subject_name` varchar(100) DEFAULT NULL,
  `present_days` int(11) DEFAULT NULL,
  `total_days` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `monthly_summary`
--

CREATE TABLE `monthly_summary` (
  `summary_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `monthly_id` bigint(20) UNSIGNED DEFAULT NULL,
  `attendance_percent` decimal(5,2) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `teacher_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organisations`
--

CREATE TABLE `organisations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organisations`
--

INSERT INTO `organisations` (`id`, `uuid`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, '01a1a4ea-08d4-724c-9e29-50c41541084d', 'College A', 'college-a-gngc7c', 'active', '2026-11-03 23:26:03', '2026-11-03 23:26:03'),
(2, '01a1a4ea-09e6-7013-8fc4-3481ba48ae65', 'College B', 'college-b-6jhviv', 'active', '2026-11-03 23:26:03', '2026-11-03 23:26:03'),
(3, '01a1a762-c586-7377-a004-c37bebe31ee0', 'RCC Institute of Information Technology', 'rcc-institute-of-information-technology-rt1fz2', 'active', '2026-11-04 10:57:10', '2026-11-04 10:57:10');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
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
  `id` tinyint(3) UNSIGNED NOT NULL,
  `slug` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `slug`, `name`, `created_at`) VALUES
(0, 'super_admin', 'Super Admin', '2026-09-22 07:00:14'),
(1, 'organisation_admin', 'Organisation Admin', '2026-09-22 07:00:14'),
(2, 'supervisor', 'Supervisor', '2026-09-22 07:00:14'),
(3, 'user', 'User', '2026-09-22 07:00:14');

-- --------------------------------------------------------

--
-- Table structure for table `routines`
--

CREATE TABLE `routines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organisation_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stream_id` bigint(20) UNSIGNED DEFAULT NULL,
  `semester` tinyint(2) UNSIGNED NOT NULL,
  `day_of_week` enum('mon','tue','wed','thu','fri','sat','sun') NOT NULL,
  `period_number` tinyint(3) UNSIGNED NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routines`
--

INSERT INTO `routines` (`id`, `organisation_id`, `subject_id`, `teacher_id`, `stream_id`, `semester`, `day_of_week`, `period_number`, `start_time`, `end_time`, `room`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 3, 1, NULL, 1, 7, 'tue', 2, '03:23:00', '05:25:00', '311', 1, '2026-12-15 13:26:15', '2026-12-15 13:26:15');

-- --------------------------------------------------------

--
-- Table structure for table `streams`
--

CREATE TABLE `streams` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT 'Primary key',
  `uuid` char(36) NOT NULL,
  `organisation_id` bigint(20) UNSIGNED NOT NULL COMMENT 'Owning organisation (FK to organisations.id); streams are per-institute',
  `code` varchar(50) NOT NULL COMMENT 'Short stream code, unique within an organisation (e.g. BCA)',
  `name` varchar(100) NOT NULL COMMENT 'Full stream name (e.g. Bachelor of Computer Applications)',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active' COMMENT 'Stream status',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Academic streams/courses defined by each organisation';

--
-- Dumping data for table `streams`
--

INSERT INTO `streams` (`id`, `uuid`, `organisation_id`, `code`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, '01a1e33d-050c-70b7-a9ef-89544d507a05', 3, 'BTECH', 'Computer Science & Engineering', 'active', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organisation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'student',
  `roll` varchar(255) NOT NULL,
  `face_image` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `organisation_id`, `created_by`, `name`, `role`, `roll`, `face_image`, `created_at`, `updated_at`) VALUES
(1, 3, NULL, 'Parthib Ghosh', 'superadmin', '45', NULL, '2026-11-04 12:32:14', '2026-11-04 12:57:58'),
(2, 3, NULL, 'Rahul Das', 'student', '101', NULL, '2026-11-04 12:36:46', '2026-11-04 12:52:13'),
(5, 3, 2, 'Ramesh Das', 'student', '101', NULL, '2026-11-22 01:19:46', '2026-11-22 01:19:46'),
(6, 1, 3, 'PARTHIB GHOSH', 'student', '101', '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', '2026-11-29 12:34:03', '2026-11-29 12:34:03');
INSERT INTO `students` (`id`, `organisation_id`, `created_by`, `name`, `role`, `roll`, `face_image`, `created_at`, `updated_at`) VALUES
(7, 1, 3, 'PARTHIB GHOSH', 'student', '101', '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', '2026-11-29 12:34:24', '2026-11-29 12:34:24');

-- --------------------------------------------------------

--
-- Table structure for table `student_monthly_performance`
--

CREATE TABLE `student_monthly_performance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `month_year` varchar(7) NOT NULL,
  `avg_marks` decimal(5,2) DEFAULT 0.00,
  `grade` varchar(10) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `student_profiles`
--

CREATE TABLE `student_profiles` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `roll_number` varchar(100) NOT NULL,
  `semester` tinyint(2) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organisation_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `organisation_id`, `name`, `code`, `created_at`, `updated_at`) VALUES
(1, 3, 'English', 'BTECH', '2026-12-07 09:26:20', '2026-12-07 09:26:20');

-- --------------------------------------------------------

--
-- Table structure for table `super_admin`
--

CREATE TABLE `super_admin` (
  `admin_id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `grant_level` varchar(50) DEFAULT 'full_access',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `super_admin`
--

INSERT INTO `super_admin` (`admin_id`, `user_id`, `username`, `password`, `grant_level`, `created_at`) VALUES
(1, 1, 'parthib_admin', '1234', 'full_access', '2026-11-21 12:16:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `organisation_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) DEFAULT 'student',
  `role_id` tinyint(3) UNSIGNED NOT NULL DEFAULT 3,
  `stream_id` bigint(20) UNSIGNED DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `employee_id` varchar(100) DEFAULT NULL,
  `status` enum('pending','active','inactive','suspended') NOT NULL DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `uuid`, `organisation_id`, `role`, `role_id`, `stream_id`, `first_name`, `last_name`, `email`, `password`, `remember_token`, `employee_id`, `status`, `email_verified_at`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, '01a1a4ea-0dd9-7266-8d07-13e47cff78bd', 1, 'super_admin', 1, NULL, 'Admin A', NULL, 'adminA@test.com', '$2y$12$7S.5EvPkmQubDaoetMf9ReoGdoh/AQRkgsHr/cnLGa4VWyIuccu8W', NULL, NULL, 'active', NULL, NULL, '2026-11-03 23:26:04', '2026-11-21 12:16:03'),
(2, '01a1a762-cb39-73b0-ac65-cf83d3e34edb', 3, 'super_admin', 0, NULL, 'Parthib', 'Ghosh', 'parthibghosh380@gmail.com', '$2y$12$8kF/pN1dOmH26MXl.UO23OpU7lI0a3ZaPWwtOJzfLQ/i4lQxhIouu', '2JEIzW81G2YpACHOQV97otsgSvc2KIwZR8PPEniGX18B5JVNxz52Wtwasdl4', NULL, 'active', NULL, '2026-12-20 01:21:43', '2026-11-04 10:57:12', '2026-12-20 01:21:43'),
(3, '01a20206-f884-71e9-92b0-0f49739a5e29', 3, 'student', 3, NULL, 'Ramesh', 'Das', 'ramesh@test.com', '$2y$12$eVLH57VAkrjg0XyFwtQ8KO188BHFo2C/Vu3TSBnKEyUeDQoulrI5q', 'b26clsXAJeDVb8a3hT5ubaKrFwx7mRWarrQI08g0ZhdDQZPNJaav6nteecDU', NULL, 'active', NULL, '2026-12-18 09:22:51', '2026-11-22 01:22:20', '2026-12-18 09:22:51'),
(4, '15edfccf-de64-45d4-b137-6aae19189ed9', 1, 'organisation_admin', 3, NULL, 'New', 'Admin', 'newadmin2@test.com', '$2y$12$rS1i/Vzg1JiGaTGNsF5FCu3FYEvzEJnEcCSOUEnBssqis.NrSy.ea', NULL, NULL, 'active', NULL, NULL, '2026-11-22 10:13:05', '2026-11-22 10:13:05');

-- --------------------------------------------------------

--
-- Table structure for table `yearly_attendance`
--

CREATE TABLE `yearly_attendance` (
  `yearly_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `year` int(11) NOT NULL,
  `total_working_days` int(11) DEFAULT NULL,
  `total_present_days` int(11) DEFAULT NULL,
  `total_absent_days` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `yearly_attendance`
--

INSERT INTO `yearly_attendance` (`yearly_id`, `student_id`, `year`, `total_working_days`, `total_present_days`, `total_absent_days`) VALUES
(3, 2, 2027, 313, 300, 13);

-- --------------------------------------------------------

--
-- Table structure for table `yearly_month_wise`
--

CREATE TABLE `yearly_month_wise` (
  `ym_id` bigint(20) UNSIGNED NOT NULL,
  `yearly_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `month` varchar(20) DEFAULT NULL,
  `present_days` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `yearly_remarks`
--

CREATE TABLE `yearly_remarks` (
  `y_remark_id` bigint(20) UNSIGNED NOT NULL,
  `yearly_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `remarks` text DEFAULT NULL,
  `teacher_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `yearly_result`
--

CREATE TABLE `yearly_result` (
  `result_id` bigint(20) UNSIGNED NOT NULL,
  `yearly_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `total_percent` decimal(5,2) DEFAULT NULL,
  `grade` varchar(10) DEFAULT NULL,
  `promotion_status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `yearly_subject_wise`
--

CREATE TABLE `yearly_subject_wise` (
  `ys_id` bigint(20) UNSIGNED NOT NULL,
  `yearly_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `subject_name` varchar(100) DEFAULT NULL,
  `present_days` int(11) DEFAULT NULL,
  `total_days` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absent_application`
--
ALTER TABLE `absent_application`
  ADD PRIMARY KEY (`app_id`),
  ADD KEY `absent_id` (`absent_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `absent_approval`
--
ALTER TABLE `absent_approval`
  ADD PRIMARY KEY (`approval_id`),
  ADD KEY `absent_approval_absent_fk` (`absent_id`),
  ADD KEY `absent_approval_student_fk` (`student_id`);

--
-- Indexes for table `absent_monthly_summary`
--
ALTER TABLE `absent_monthly_summary`
  ADD PRIMARY KEY (`abs_sum_id`),
  ADD KEY `absent_monthly_summary_student_fk` (`student_id`);

--
-- Indexes for table `absent_reason`
--
ALTER TABLE `absent_reason`
  ADD PRIMARY KEY (`reason_id`),
  ADD KEY `absent_reason_absent_fk` (`absent_id`),
  ADD KEY `absent_reason_student_fk` (`student_id`);

--
-- Indexes for table `absent_records`
--
ALTER TABLE `absent_records`
  ADD PRIMARY KEY (`absent_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`),
  ADD KEY `admins_organisation_id_foreign` (`organisation_id`);

--
-- Indexes for table `admin_absent_application`
--
ALTER TABLE `admin_absent_application`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_absent_app` (`admin_id`,`absent_date`),
  ADD KEY `admin_absent_application_reason_fk` (`reason_id`);

--
-- Indexes for table `admin_absent_approval`
--
ALTER TABLE `admin_absent_approval`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_absent_approval_app` (`application_id`),
  ADD KEY `admin_absent_approval_approved_by_fk` (`approved_by`);

--
-- Indexes for table `admin_absent_monthly_summary`
--
ALTER TABLE `admin_absent_monthly_summary`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_absent_monthly` (`admin_id`,`month_year`);

--
-- Indexes for table `admin_absent_reason`
--
ALTER TABLE `admin_absent_reason`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_absent_reason_name` (`reason_name`),
  ADD KEY `admin_absent_reason_admin_fk` (`admin_id`);

--
-- Indexes for table `admin_absent_records`
--
ALTER TABLE `admin_absent_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_absent_records` (`admin_id`,`absent_date`),
  ADD KEY `admin_absent_records_application_fk` (`application_id`),
  ADD KEY `admin_absent_records_reason_fk` (`reason_id`);

--
-- Indexes for table `admin_monthly_attendance`
--
ALTER TABLE `admin_monthly_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_id` (`admin_id`,`month_year`);

--
-- Indexes for table `admin_monthly_leave`
--
ALTER TABLE `admin_monthly_leave`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_monthly_leave` (`admin_id`,`month_year`);

--
-- Indexes for table `admin_monthly_performance`
--
ALTER TABLE `admin_monthly_performance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_monthly_performance` (`admin_id`,`month_year`);

--
-- Indexes for table `admin_monthly_salary`
--
ALTER TABLE `admin_monthly_salary`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_monthly_salary` (`admin_id`,`month_year`);

--
-- Indexes for table `admin_monthly_summary`
--
ALTER TABLE `admin_monthly_summary`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_monthly_summary` (`admin_id`,`month_year`);

--
-- Indexes for table `admin_yearly_attendances`
--
ALTER TABLE `admin_yearly_attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_yearly_attendance` (`admin_id`,`year`);

--
-- Indexes for table `admin_yearly_leave`
--
ALTER TABLE `admin_yearly_leave`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_yearly_leave` (`admin_id`,`year`);

--
-- Indexes for table `admin_yearly_performance`
--
ALTER TABLE `admin_yearly_performance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_yearly_performance` (`admin_id`,`year`);

--
-- Indexes for table `admin_yearly_salary`
--
ALTER TABLE `admin_yearly_salary`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_yearly_salary` (`admin_id`,`year`);

--
-- Indexes for table `admin_yearly_summary`
--
ALTER TABLE `admin_yearly_summary`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_yearly_summary` (`admin_id`,`year`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendances_organisation_fk` (`organisation_id`);

--
-- Indexes for table `attendance_windows`
--
ALTER TABLE `attendance_windows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_windows_organisation_fk` (`organisation_id`),
  ADD KEY `attendance_windows_supervisor_fk` (`supervisor_id`);

--
-- Indexes for table `daily_attendance`
--
ALTER TABLE `daily_attendance`
  ADD PRIMARY KEY (`daily_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `monthly_id` (`monthly_id`);

--
-- Indexes for table `early_departures`
--
ALTER TABLE `early_departures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_early_student` (`student_id`),
  ADD KEY `fk_early_user` (`user_id`),
  ADD KEY `fk_early_approved_by` (`approved_by`);

--
-- Indexes for table `faces`
--
ALTER TABLE `faces`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_faces_student` (`student_id`),
  ADD KEY `idx_faces_student_id` (`student_id`);

--
-- Indexes for table `face_embeddings`
--
ALTER TABLE `face_embeddings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_face` (`user_id`);

--
-- Indexes for table `leaves_table`
--
ALTER TABLE `leaves_table`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_leaves_table_granted_by` (`granted_by`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monthly_attendance`
--
ALTER TABLE `monthly_attendance`
  ADD PRIMARY KEY (`monthly_id`),
  ADD KEY `monthly_attendance_student_fk` (`student_id`);

--
-- Indexes for table `monthly_leave`
--
ALTER TABLE `monthly_leave`
  ADD PRIMARY KEY (`leave_id`),
  ADD KEY `monthly_leave_student_fk` (`student_id`),
  ADD KEY `monthly_leave_monthly_fk` (`monthly_id`);

--
-- Indexes for table `monthly_subject_wise`
--
ALTER TABLE `monthly_subject_wise`
  ADD PRIMARY KEY (`ms_id`),
  ADD KEY `monthly_subject_wise_student_fk` (`student_id`),
  ADD KEY `monthly_subject_wise_monthly_fk` (`monthly_id`);

--
-- Indexes for table `monthly_summary`
--
ALTER TABLE `monthly_summary`
  ADD PRIMARY KEY (`summary_id`),
  ADD KEY `monthly_summary_student_fk` (`student_id`),
  ADD KEY `monthly_summary_monthly_fk` (`monthly_id`);

--
-- Indexes for table `organisations`
--
ALTER TABLE `organisations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `routines`
--
ALTER TABLE `routines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_monthly_performance`
--
ALTER TABLE `student_monthly_performance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_monthly_perf` (`student_id`,`month_year`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `yearly_attendance`
--
ALTER TABLE `yearly_attendance`
  ADD PRIMARY KEY (`yearly_id`),
  ADD KEY `yearly_attendance_student_fk` (`student_id`);

--
-- Indexes for table `yearly_month_wise`
--
ALTER TABLE `yearly_month_wise`
  ADD PRIMARY KEY (`ym_id`),
  ADD KEY `yearly_month_wise_student_fk` (`student_id`),
  ADD KEY `yearly_month_wise_yearly_fk` (`yearly_id`);

--
-- Indexes for table `yearly_remarks`
--
ALTER TABLE `yearly_remarks`
  ADD PRIMARY KEY (`y_remark_id`),
  ADD KEY `yearly_remarks_student_fk` (`student_id`),
  ADD KEY `yearly_remarks_yearly_fk` (`yearly_id`);

--
-- Indexes for table `yearly_result`
--
ALTER TABLE `yearly_result`
  ADD PRIMARY KEY (`result_id`),
  ADD KEY `yearly_result_student_fk` (`student_id`),
  ADD KEY `yearly_result_yearly_fk` (`yearly_id`);

--
-- Indexes for table `yearly_subject_wise`
--
ALTER TABLE `yearly_subject_wise`
  ADD PRIMARY KEY (`ys_id`),
  ADD KEY `yearly_subject_wise_student_fk` (`student_id`),
  ADD KEY `yearly_subject_wise_yearly_fk` (`yearly_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absent_application`
--
ALTER TABLE `absent_application`
  MODIFY `app_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `absent_approval`
--
ALTER TABLE `absent_approval`
  MODIFY `approval_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `absent_monthly_summary`
--
ALTER TABLE `absent_monthly_summary`
  MODIFY `abs_sum_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `absent_reason`
--
ALTER TABLE `absent_reason`
  MODIFY `reason_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `absent_records`
--
ALTER TABLE `absent_records`
  MODIFY `absent_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `admin_absent_application`
--
ALTER TABLE `admin_absent_application`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_absent_approval`
--
ALTER TABLE `admin_absent_approval`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_absent_monthly_summary`
--
ALTER TABLE `admin_absent_monthly_summary`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_absent_reason`
--
ALTER TABLE `admin_absent_reason`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_absent_records`
--
ALTER TABLE `admin_absent_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_monthly_attendance`
--
ALTER TABLE `admin_monthly_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin_monthly_leave`
--
ALTER TABLE `admin_monthly_leave`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_monthly_performance`
--
ALTER TABLE `admin_monthly_performance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_monthly_salary`
--
ALTER TABLE `admin_monthly_salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_monthly_summary`
--
ALTER TABLE `admin_monthly_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_yearly_attendances`
--
ALTER TABLE `admin_yearly_attendances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin_yearly_leave`
--
ALTER TABLE `admin_yearly_leave`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_yearly_performance`
--
ALTER TABLE `admin_yearly_performance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_yearly_salary`
--
ALTER TABLE `admin_yearly_salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_yearly_summary`
--
ALTER TABLE `admin_yearly_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `attendance_windows`
--
ALTER TABLE `attendance_windows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `daily_attendance`
--
ALTER TABLE `daily_attendance`
  MODIFY `daily_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `early_departures`
--
ALTER TABLE `early_departures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `faces`
--
ALTER TABLE `faces`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leaves_table`
--
ALTER TABLE `leaves_table`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `monthly_attendance`
--
ALTER TABLE `monthly_attendance`
  MODIFY `monthly_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `monthly_leave`
--
ALTER TABLE `monthly_leave`
  MODIFY `leave_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `monthly_subject_wise`
--
ALTER TABLE `monthly_subject_wise`
  MODIFY `ms_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `monthly_summary`
--
ALTER TABLE `monthly_summary`
  MODIFY `summary_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `routines`
--
ALTER TABLE `routines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `student_monthly_performance`
--
ALTER TABLE `student_monthly_performance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `yearly_attendance`
--
ALTER TABLE `yearly_attendance`
  MODIFY `yearly_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `yearly_month_wise`
--
ALTER TABLE `yearly_month_wise`
  MODIFY `ym_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `yearly_remarks`
--
ALTER TABLE `yearly_remarks`
  MODIFY `y_remark_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `yearly_result`
--
ALTER TABLE `yearly_result`
  MODIFY `result_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `yearly_subject_wise`
--
ALTER TABLE `yearly_subject_wise`
  MODIFY `ys_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absent_application`
--
ALTER TABLE `absent_application`
  ADD CONSTRAINT `absent_application_ibfk_1` FOREIGN KEY (`absent_id`) REFERENCES `absent_records` (`absent_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `absent_application_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `absent_approval`
--
ALTER TABLE `absent_approval`
  ADD CONSTRAINT `absent_approval_absent_fk` FOREIGN KEY (`absent_id`) REFERENCES `absent_records` (`absent_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `absent_approval_ibfk_1` FOREIGN KEY (`absent_id`) REFERENCES `absent_records` (`absent_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `absent_approval_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `absent_approval_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `absent_monthly_summary`
--
ALTER TABLE `absent_monthly_summary`
  ADD CONSTRAINT `absent_monthly_summary_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `absent_monthly_summary_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `absent_reason`
--
ALTER TABLE `absent_reason`
  ADD CONSTRAINT `absent_reason_absent_fk` FOREIGN KEY (`absent_id`) REFERENCES `absent_records` (`absent_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `absent_reason_ibfk_1` FOREIGN KEY (`absent_id`) REFERENCES `absent_records` (`absent_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `absent_reason_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `absent_reason_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `absent_records`
--
ALTER TABLE `absent_records`
  ADD CONSTRAINT `absent_records_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`organisation_id`) REFERENCES `organisations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_absent_application`
--
ALTER TABLE `admin_absent_application`
  ADD CONSTRAINT `admin_absent_application_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `admin_absent_application_reason_fk` FOREIGN KEY (`reason_id`) REFERENCES `admin_absent_reason` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_admin_absent_app_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_admin_absent_app_reason` FOREIGN KEY (`reason_id`) REFERENCES `admin_absent_reason` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `admin_absent_approval`
--
ALTER TABLE `admin_absent_approval`
  ADD CONSTRAINT `admin_absent_approval_application_fk` FOREIGN KEY (`application_id`) REFERENCES `admin_absent_application` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `admin_absent_approval_approved_by_fk` FOREIGN KEY (`approved_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_admin_absent_approval_app` FOREIGN KEY (`application_id`) REFERENCES `admin_absent_application` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_admin_absent_approval_by` FOREIGN KEY (`approved_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `admin_absent_monthly_summary`
--
ALTER TABLE `admin_absent_monthly_summary`
  ADD CONSTRAINT `admin_absent_monthly_summary_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_admin_absent_monthly_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_absent_reason`
--
ALTER TABLE `admin_absent_reason`
  ADD CONSTRAINT `admin_absent_reason_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `admin_absent_records`
--
ALTER TABLE `admin_absent_records`
  ADD CONSTRAINT `admin_absent_records_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `admin_absent_records_application_fk` FOREIGN KEY (`application_id`) REFERENCES `admin_absent_application` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `admin_absent_records_reason_fk` FOREIGN KEY (`reason_id`) REFERENCES `admin_absent_reason` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_admin_absent_records_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_admin_absent_records_app` FOREIGN KEY (`application_id`) REFERENCES `admin_absent_application` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_admin_absent_records_reason` FOREIGN KEY (`reason_id`) REFERENCES `admin_absent_reason` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `admin_monthly_attendance`
--
ALTER TABLE `admin_monthly_attendance`
  ADD CONSTRAINT `admin_monthly_attendance_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_monthly_leave`
--
ALTER TABLE `admin_monthly_leave`
  ADD CONSTRAINT `admin_monthly_leave_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_monthly_leave_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_monthly_performance`
--
ALTER TABLE `admin_monthly_performance`
  ADD CONSTRAINT `admin_monthly_performance_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_monthly_performance_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_monthly_salary`
--
ALTER TABLE `admin_monthly_salary`
  ADD CONSTRAINT `admin_monthly_salary_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_monthly_salary_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_monthly_summary`
--
ALTER TABLE `admin_monthly_summary`
  ADD CONSTRAINT `admin_monthly_summary_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_monthly_summary_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_yearly_attendances`
--
ALTER TABLE `admin_yearly_attendances`
  ADD CONSTRAINT `admin_yearly_attendances_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_yearly_attendance_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_yearly_leave`
--
ALTER TABLE `admin_yearly_leave`
  ADD CONSTRAINT `admin_yearly_leave_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_yearly_leave_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_yearly_performance`
--
ALTER TABLE `admin_yearly_performance`
  ADD CONSTRAINT `admin_yearly_performance_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_yearly_performance_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_yearly_salary`
--
ALTER TABLE `admin_yearly_salary`
  ADD CONSTRAINT `admin_yearly_salary_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`),
  ADD CONSTRAINT `fk_yearly_salary_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `admin_yearly_summary`
--
ALTER TABLE `admin_yearly_summary`
  ADD CONSTRAINT `admin_yearly_summary_admin_fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_yearly_summary_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_organisation_fk` FOREIGN KEY (`organisation_id`) REFERENCES `organisations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `attendance_windows`
--
ALTER TABLE `attendance_windows`
  ADD CONSTRAINT `attendance_windows_organisation_fk` FOREIGN KEY (`organisation_id`) REFERENCES `organisations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `attendance_windows_supervisor_fk` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `daily_attendance`
--
ALTER TABLE `daily_attendance`
  ADD CONSTRAINT `daily_attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `daily_attendance_ibfk_2` FOREIGN KEY (`monthly_id`) REFERENCES `monthly_attendance` (`monthly_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `early_departures`
--
ALTER TABLE `early_departures`
  ADD CONSTRAINT `early_departures_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `faces`
--
ALTER TABLE `faces`
  ADD CONSTRAINT `fk_faces_student_id2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `leaves_table`
--
ALTER TABLE `leaves_table`
  ADD CONSTRAINT `fk_leaves_table_granted_by` FOREIGN KEY (`granted_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `monthly_attendance`
--
ALTER TABLE `monthly_attendance`
  ADD CONSTRAINT `monthly_attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_attendance_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `monthly_leave`
--
ALTER TABLE `monthly_leave`
  ADD CONSTRAINT `monthly_leave_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_leave_ibfk_2` FOREIGN KEY (`monthly_id`) REFERENCES `monthly_attendance` (`monthly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_leave_monthly_fk` FOREIGN KEY (`monthly_id`) REFERENCES `monthly_attendance` (`monthly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_leave_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `monthly_subject_wise`
--
ALTER TABLE `monthly_subject_wise`
  ADD CONSTRAINT `monthly_subject_wise_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_subject_wise_ibfk_2` FOREIGN KEY (`monthly_id`) REFERENCES `monthly_attendance` (`monthly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_subject_wise_monthly_fk` FOREIGN KEY (`monthly_id`) REFERENCES `monthly_attendance` (`monthly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_subject_wise_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `monthly_summary`
--
ALTER TABLE `monthly_summary`
  ADD CONSTRAINT `monthly_summary_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_summary_ibfk_2` FOREIGN KEY (`monthly_id`) REFERENCES `monthly_attendance` (`monthly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_summary_monthly_fk` FOREIGN KEY (`monthly_id`) REFERENCES `monthly_attendance` (`monthly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `monthly_summary_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `student_monthly_performance`
--
ALTER TABLE `student_monthly_performance`
  ADD CONSTRAINT `fk_student_monthly_perf` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `student_monthly_performance_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `yearly_attendance`
--
ALTER TABLE `yearly_attendance`
  ADD CONSTRAINT `yearly_attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_attendance_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `yearly_month_wise`
--
ALTER TABLE `yearly_month_wise`
  ADD CONSTRAINT `yearly_month_wise_ibfk_1` FOREIGN KEY (`yearly_id`) REFERENCES `yearly_attendance` (`yearly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_month_wise_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_month_wise_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_month_wise_yearly_fk` FOREIGN KEY (`yearly_id`) REFERENCES `yearly_attendance` (`yearly_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `yearly_remarks`
--
ALTER TABLE `yearly_remarks`
  ADD CONSTRAINT `yearly_remarks_ibfk_1` FOREIGN KEY (`yearly_id`) REFERENCES `yearly_attendance` (`yearly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_remarks_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_remarks_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_remarks_yearly_fk` FOREIGN KEY (`yearly_id`) REFERENCES `yearly_attendance` (`yearly_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `yearly_result`
--
ALTER TABLE `yearly_result`
  ADD CONSTRAINT `yearly_result_ibfk_1` FOREIGN KEY (`yearly_id`) REFERENCES `yearly_attendance` (`yearly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_result_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_result_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_result_yearly_fk` FOREIGN KEY (`yearly_id`) REFERENCES `yearly_attendance` (`yearly_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `yearly_subject_wise`
--
ALTER TABLE `yearly_subject_wise`
  ADD CONSTRAINT `yearly_subject_wise_ibfk_1` FOREIGN KEY (`yearly_id`) REFERENCES `yearly_attendance` (`yearly_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_subject_wise_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_subject_wise_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yearly_subject_wise_yearly_fk` FOREIGN KEY (`yearly_id`) REFERENCES `yearly_attendance` (`yearly_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
