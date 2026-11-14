-- XAMPP-Lite
-- version 8.5.5
-- https://xampplite.sf.net/
--
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 03, 2026 at 01:55 PM
-- Server version: 11.4.10-MariaDB-log
-- PHP Version: 8.5.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ngo_elearning`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `ip_address`, `created_at`) VALUES
(1, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:11:02'),
(2, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:15:43'),
(3, 5, 'login', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 11:16:15'),
(4, 5, 'logout', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 11:17:30'),
(5, 6, 'login', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 11:17:50'),
(6, 6, 'logout', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 11:18:41'),
(7, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:18:46'),
(8, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:22:37'),
(9, 5, 'login', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 11:22:44'),
(10, 5, 'logout', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 11:23:33'),
(11, 6, 'login', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 11:23:38'),
(12, 6, 'logout', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 11:24:17'),
(13, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:24:21'),
(14, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:25:09'),
(15, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 11:25:12'),
(16, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 11:26:13'),
(17, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:26:16'),
(18, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:27:28'),
(19, 6, 'login', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 11:27:36'),
(20, 6, 'logout', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 11:27:56'),
(21, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:27:59'),
(22, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:33:16'),
(23, 6, 'login', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 11:33:20'),
(24, 6, 'logout', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 11:34:15'),
(25, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:34:19'),
(26, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:50:08'),
(27, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:50:10'),
(28, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:54:40'),
(29, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 11:54:48'),
(30, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 11:56:21'),
(31, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:56:24'),
(32, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 11:58:08'),
(33, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 11:58:11'),
(34, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 12:06:03'),
(35, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 12:06:06'),
(36, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 12:16:01'),
(37, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 12:16:04'),
(38, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 12:17:21'),
(39, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 12:17:24'),
(40, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 13:05:50'),
(41, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 13:05:53'),
(42, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 13:07:47'),
(43, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 13:07:50'),
(44, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 13:12:43'),
(45, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 13:12:46'),
(46, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 13:14:39'),
(47, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 13:14:43'),
(48, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 13:19:01'),
(49, 5, 'login', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 13:19:05'),
(50, 5, 'logout', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 13:25:17'),
(51, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 13:25:20'),
(52, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 13:25:46'),
(53, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 13:25:51'),
(54, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:04:44'),
(55, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:04:47'),
(56, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:11:55'),
(57, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:11:59'),
(58, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:15:37'),
(59, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:15:40'),
(60, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:16:49'),
(61, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:16:52'),
(62, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:22:08'),
(63, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:22:10'),
(64, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:28:08'),
(65, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:28:13'),
(66, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:28:52'),
(67, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:28:55'),
(68, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:34:32'),
(69, 5, 'login', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 14:34:35'),
(70, 5, 'logout', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 14:35:42'),
(71, 7, 'login', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:35:45'),
(72, 7, 'logout', 'user', NULL, '{\"email\":\"emmaloic@edungo.org\"}', '127.0.0.1', '2026-06-08 14:37:49'),
(73, 6, 'login', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 14:37:54'),
(74, 6, 'logout', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 14:38:48'),
(75, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:38:53'),
(76, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:39:27'),
(77, 8, 'login', 'user', NULL, '{\"email\":\"demo@unitedgirlsfoundation.org\"}', '127.0.0.1', '2026-06-08 14:45:31'),
(78, 8, 'logout', 'user', NULL, '{\"email\":\"demo@unitedgirlsfoundation.org\"}', '127.0.0.1', '2026-06-08 14:48:16'),
(79, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:48:19'),
(80, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:49:04'),
(81, 8, 'login', 'user', NULL, '{\"email\":\"demo@unitedgirlsfoundation.org\"}', '127.0.0.1', '2026-06-08 14:49:07'),
(82, 8, 'logout', 'user', NULL, '{\"email\":\"demo@unitedgirlsfoundation.org\"}', '127.0.0.1', '2026-06-08 14:53:29'),
(83, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:53:32'),
(84, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 14:54:07'),
(85, 8, 'login', 'user', NULL, '{\"email\":\"demo@unitedgirlsfoundation.org\"}', '127.0.0.1', '2026-06-08 14:54:11'),
(86, 8, 'logout', 'user', NULL, '{\"email\":\"demo@unitedgirlsfoundation.org\"}', '127.0.0.1', '2026-06-08 15:04:42'),
(87, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 15:05:27'),
(88, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 15:49:32'),
(89, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 15:50:04'),
(90, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 15:50:32'),
(91, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 15:53:48'),
(92, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 15:56:20'),
(93, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 16:49:36'),
(94, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 16:50:15'),
(95, 5, 'login', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 16:50:37'),
(96, 5, 'logout', 'user', NULL, '{\"email\":\"staff@edungo.org\"}', '127.0.0.1', '2026-06-08 16:56:15'),
(97, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 16:56:19'),
(98, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 16:56:30'),
(99, 6, 'login', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 16:56:35'),
(100, 6, 'logout', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 17:34:55'),
(101, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 17:34:59'),
(102, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 17:36:13'),
(103, 6, 'login', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 17:36:24'),
(104, 6, 'logout', 'user', NULL, '{\"email\":\"manager@edungo.org\"}', '127.0.0.1', '2026-06-08 17:41:28'),
(105, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-08 17:41:31'),
(106, 4, 'login', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-11 09:04:42'),
(107, 4, 'logout', 'user', NULL, '{\"email\":\"admin@edungo.org\"}', '127.0.0.1', '2026-06-11 09:04:46');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `author_id` int(11) NOT NULL,
  `target_role` enum('all','super_admin','staff','training_manager','volunteer') DEFAULT 'all',
  `is_pinned` tinyint(1) DEFAULT 0,
  `expires_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `author_id`, `target_role`, `is_pinned`, `expires_at`, `created_at`) VALUES
(1, 'Public Holiday', 'Public Holiday', 5, 'all', 1, '2026-06-08 16:55:00', '2026-06-08 16:55:54');

-- --------------------------------------------------------

--
-- Table structure for table `assessments`
--

CREATE TABLE `assessments` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('quiz','assignment','exam') DEFAULT 'quiz',
  `time_limit_minutes` int(11) DEFAULT 0,
  `passing_score` int(11) DEFAULT 70,
  `max_attempts` int(11) DEFAULT 3,
  `is_published` tinyint(1) DEFAULT 0,
  `due_date` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assessments`
--

INSERT INTO `assessments` (`id`, `course_id`, `title`, `description`, `type`, `time_limit_minutes`, `passing_score`, `max_attempts`, `is_published`, `due_date`, `created_at`) VALUES
(1, 1, 'Leadership Essentials Quiz', 'Test your knowledge of leadership principles', 'quiz', 30, 70, 2, 1, '2026-06-08 13:22:00', '2026-06-08 13:12:30'),
(2, 1, 'Leadership Essentials Exam', 'N/A', 'exam', 60, 70, 2, 1, '2026-06-08 13:50:00', '2026-06-08 13:18:52'),
(3, 1, 'Leadership Quiz', 'Test your knowledge on leadership essentials', 'quiz', 0, 70, 2, 1, NULL, '2026-06-08 14:18:34');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `color` varchar(20) DEFAULT '#3B82F6',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `icon`, `color`, `created_at`) VALUES
(1, 'Leadership', 'Leadership and management skills development', 'users', '#8B5CF6', '2026-06-08 10:55:22'),
(2, 'Technical Skills', 'Technical and IT-related training', 'code', '#3B82F6', '2026-06-08 10:55:22'),
(3, 'Communication', 'Communication and interpersonal skills', 'message-square', '#10B981', '2026-06-08 10:55:22'),
(4, 'Project Management', 'Project planning and execution', 'clipboard-list', '#F59E0B', '2026-06-08 10:55:22'),
(5, 'Health & Safety', 'Health, safety and well-being', 'shield', '#EF4444', '2026-06-08 10:55:22'),
(6, 'Fundraising', 'Fundraising and donor management', 'heart', '#EC4899', '2026-06-08 10:55:22');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `certificate_number` varchar(50) NOT NULL,
  `issue_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `user_id`, `course_id`, `certificate_number`, `issue_date`) VALUES
(1, 7, 1, 'CERT-A924039A', '2026-06-08 11:55:05'),
(3, 5, 1, 'CERT-6522CB1C', '2026-06-08 13:20:22'),
(4, 8, 1, 'CERT-B674FEF5', '2026-06-08 14:56:15');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `instructor_id` int(11) NOT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `difficulty` enum('beginner','intermediate','advanced') DEFAULT 'beginner',
  `duration_hours` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `passing_score` int(11) DEFAULT 70,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `short_description`, `image`, `category_id`, `instructor_id`, `status`, `difficulty`, `duration_hours`, `is_featured`, `passing_score`, `created_at`, `updated_at`) VALUES
(1, 'Leadership Essentials for NGO Volunteers', 'This comprehensive course covers essential leadership concepts tailored specifically for NGO volunteers and community leaders. Topics include:\r\n- Understanding leadership styles\r\n- Effective team communication\r\n- Conflict resolution\r\n- Decision making under pressure\r\n- Motivating volunteers\r\n- Strategic planning for community projects', 'Develop core leadership skills to effectively guide teams and drive positive change in communities.', '6a267bafbb946_logo.png', 1, 4, 'published', 'beginner', 12, 1, 70, '2026-06-08 11:22:07', '2026-06-08 11:22:07');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `status` enum('enrolled','in_progress','completed','dropped') DEFAULT 'enrolled',
  `progress_percent` int(11) DEFAULT 0,
  `enrolled_at` datetime DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `course_id`, `status`, `progress_percent`, `enrolled_at`, `completed_at`) VALUES
(1, 7, 1, 'in_progress', 83, '2026-06-08 11:25:27', NULL),
(2, 5, 1, 'completed', 100, '2026-06-08 13:19:52', '2026-06-08 13:20:22'),
(3, 8, 1, 'completed', 100, '2026-06-08 14:45:58', '2026-06-08 14:56:15');

-- --------------------------------------------------------

--
-- Table structure for table `forum_categories`
--

CREATE TABLE `forum_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT 'message-circle',
  `color` varchar(20) DEFAULT '#6366F1',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `forum_categories`
--

INSERT INTO `forum_categories` (`id`, `name`, `description`, `icon`, `color`, `created_at`) VALUES
(1, 'General Discussion', 'General topics and introductions', 'message-circle', '#6366F1', '2026-06-08 10:55:22'),
(2, 'Course Help', 'Get help with course content', 'help-circle', '#3B82F6', '2026-06-08 10:55:22'),
(3, 'Volunteer Corner', 'Space for volunteers to connect', 'users', '#10B981', '2026-06-08 10:55:22'),
(4, 'Announcements', 'Important updates and announcements', 'bell', '#F59E0B', '2026-06-08 10:55:22'),
(5, 'Resources', 'Share useful resources and materials', 'book-open', '#8B5CF6', '2026-06-08 10:55:22'),
(6, 'AI Discussions', 'N/A', 'message-circle', '#245b46', '2026-06-08 16:11:00'),
(7, 'AI Discussions', 'N/A', 'message-circle', '#245b46', '2026-06-08 16:11:35');

-- --------------------------------------------------------

--
-- Table structure for table `forum_posts`
--

CREATE TABLE `forum_posts` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `is_pinned` tinyint(1) DEFAULT 0,
  `is_locked` tinyint(1) DEFAULT 0,
  `views` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `forum_posts`
--

INSERT INTO `forum_posts` (`id`, `category_id`, `user_id`, `title`, `content`, `is_pinned`, `is_locked`, `views`, `created_at`, `updated_at`) VALUES
(1, 2, 5, 'We are creating a new course', 'N/A', 0, 0, 12, '2026-06-08 14:35:23', '2026-06-08 16:54:58');

-- --------------------------------------------------------

--
-- Table structure for table `forum_replies`
--

CREATE TABLE `forum_replies` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `parent_reply_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `forum_replies`
--

INSERT INTO `forum_replies` (`id`, `post_id`, `user_id`, `content`, `parent_reply_id`, `created_at`) VALUES
(1, 1, 7, 'well\r\nthat what i was waiting for', NULL, '2026-06-08 14:36:29'),
(2, 1, 7, 'well\r\nthat what i was waiting for', NULL, '2026-06-08 14:37:31'),
(3, 1, 7, 'thats it', NULL, '2026-06-08 14:37:44'),
(4, 1, 6, 'well', NULL, '2026-06-08 14:38:23');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `is_starred` tinyint(1) DEFAULT 0,
  `is_important` tinyint(1) DEFAULT 0,
  `sender_deleted` tinyint(1) DEFAULT 0,
  `recipient_deleted` tinyint(1) DEFAULT 0,
  `sent_at` datetime DEFAULT current_timestamp(),
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `recipient_id`, `subject`, `content`, `is_read`, `is_starred`, `is_important`, `sender_deleted`, `recipient_deleted`, `sent_at`, `read_at`) VALUES
(1, 4, 7, 'volunteer', 'yes', 1, 0, 0, 0, 0, '2026-06-08 13:05:38', '2026-06-08 13:06:06'),
(2, 7, 4, 'Re: volunteer', 'ok', 1, 0, 0, 0, 0, '2026-06-08 13:06:17', '2026-06-08 15:07:29'),
(3, 6, 4, 'Re: volunteer', 'What\'s going on?', 1, 0, 0, 0, 0, '2026-06-08 14:38:46', '2026-06-08 14:39:08'),
(4, 4, 6, 'Re: Re: volunteer', 'i dont know really', 1, 0, 0, 0, 0, '2026-06-08 14:39:18', '2026-06-08 17:37:42');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `duration_minutes` int(11) DEFAULT 0,
  `is_published` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `course_id`, `title`, `description`, `content`, `video_url`, `document_path`, `sort_order`, `duration_minutes`, `is_published`, `created_at`) VALUES
(1, 1, 'Module 1: Introduction to Leadership', 'Understanding what leadership means in an NGO context', 'Detailed lesson content about leadership principles', '', '6a2683439705e_KIU_Library_System_Complete_Specification.pdf', 1, 20, 1, '2026-06-08 11:54:27'),
(2, 1, 'Module 2: Communication Skills for Leaders', 'Essential communication techniques for effective leadership', 'Verbal and non-verbal communication, active listening, giving feedback', 'https://www.youtube.com/watch?v=8uCF_1GTW-s&list=RDCIfas6vx-nQ&index=2', '6a26841c8df63_KIU_Library_System_Complete_Specification.pdf', 2, 25, 1, '2026-06-08 11:58:04'),
(3, 1, 'Module 3: Team Building & Motivation', 'Build and motivate volunteer teams effectively', '<h3>Building Strong Teams</h3>\r\n<p>Learn strategies for recruiting, training, and retaining dedicated volunteers who share your organization\'s vision.</p>\r\n\r\n<h3>Motivation Strategies</h3>\r\n<ul>\r\n<li>Recognition and appreciation programs</li>\r\n<li>Creating growth opportunities</li>\r\n<li>Building community among volunteers</li>\r\n<li>Setting clear expectations and goals</li>\r\n<li>Celebrating team achievements</li>\r\n</ul>', 'https://www.youtube.com/watch?v=8uCF_1GTW-s&list=RDCIfas6vx-nQ&index=2', '6a26884dcd320_KIU_Library_System_Complete_Specification.pdf', 3, 25, 1, '2026-06-08 12:15:57');

-- --------------------------------------------------------

--
-- Table structure for table `module_progress`
--

CREATE TABLE `module_progress` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `completed_at` datetime DEFAULT NULL,
  `time_spent_minutes` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `module_progress`
--

INSERT INTO `module_progress` (`id`, `enrollment_id`, `module_id`, `is_completed`, `completed_at`, `time_spent_minutes`) VALUES
(1, 1, 1, 1, '2026-06-08 11:55:05', 0),
(2, 1, 2, 1, '2026-06-08 11:58:24', 0),
(3, 1, 3, 1, '2026-06-08 12:16:33', 0),
(4, 2, 1, 1, '2026-06-08 13:19:58', 0),
(5, 2, 2, 1, '2026-06-08 13:20:18', 0),
(6, 2, 3, 1, '2026-06-08 13:20:22', 0),
(7, 3, 1, 1, '2026-06-08 14:46:56', 0),
(8, 3, 2, 1, '2026-06-08 14:47:01', 0),
(9, 3, 3, 1, '2026-06-08 14:47:02', 0);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('course_enrollment','course_completion','new_message','forum_reply','assessment_due','assessment_graded','announcement','certificate_issued') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(500) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 7, 'course_enrollment', 'Course Enrolled', 'You enrolled in: \"Leadership Essentials for NGO Volunteers\"', 'course-learn.php?id=1', 1, '2026-06-08 11:25:27'),
(2, 7, 'course_completion', 'Course Completed!', 'Congratulations! You completed \"Leadership Essentials for NGO Volunteers\"', 'certificates.php', 1, '2026-06-08 11:55:05'),
(3, 7, 'course_enrollment', 'New Module Added!', 'A new module \"Module 3: Team Building & Motivation\" has been added to \"Leadership Essentials for NGO Volunteers\". Continue learning!', 'course-learn.php?id=1', 1, '2026-06-08 12:15:57'),
(4, 7, 'course_completion', 'Course Completed!', 'Congratulations! You completed \"Leadership Essentials for NGO Volunteers\"', 'certificates.php', 1, '2026-06-08 12:16:33'),
(5, 7, 'new_message', 'New Message', 'You received a message from Super Admin', 'messages.php', 1, '2026-06-08 13:05:38'),
(6, 4, 'new_message', 'New Message', 'You received a message from Emma Loic', 'messages.php', 1, '2026-06-08 13:06:17'),
(7, 5, 'course_enrollment', 'Course Enrolled', 'You enrolled in: \"Leadership Essentials for NGO Volunteers\"', 'course-learn.php?id=1', 1, '2026-06-08 13:19:52'),
(8, 5, 'course_completion', 'Course Completed!', 'Congratulations! You completed \"Leadership Essentials for NGO Volunteers\"', 'certificates.php', 1, '2026-06-08 13:20:22'),
(9, 7, 'assessment_graded', 'Assessment Result', 'Leadership Quiz: You scored 60%. The passing score is 70%.', 'course-detail.php?id=1', 1, '2026-06-08 14:24:09'),
(10, 7, 'assessment_graded', 'Assessment Result', 'Leadership Quiz: You scored 60%. The passing score is 70%.', 'course-detail.php?id=1', 1, '2026-06-08 14:27:31'),
(11, 7, 'assessment_graded', 'Assessment Result', 'Leadership Quiz: You passed with 100%!', 'course-detail.php?id=1', 1, '2026-06-08 14:29:07'),
(12, 7, 'assessment_graded', 'Assessment Result', 'Leadership Essentials Exam: You passed with 100%!', 'course-detail.php?id=1', 1, '2026-06-08 14:29:31'),
(13, 7, 'assessment_graded', 'Assessment Result', 'Leadership Essentials Quiz: You scored 50%. The passing score is 70%.', 'course-detail.php?id=1', 1, '2026-06-08 14:30:00'),
(14, 7, 'assessment_graded', 'Assessment Result', 'Leadership Essentials Quiz: You scored 50%. The passing score is 70%.', 'course-detail.php?id=1', 1, '2026-06-08 14:30:29'),
(15, 7, 'assessment_graded', 'Assessment Result', 'Leadership Essentials Quiz: You scored 50%. The passing score is 70%.', 'course-detail.php?id=1', 1, '2026-06-08 14:30:46'),
(16, 5, 'forum_reply', 'New Reply', 'Someone replied to your post: \"We are creating a new course\"', 'forum-topic.php?id=1', 0, '2026-06-08 14:36:29'),
(17, 5, 'forum_reply', 'New Reply', 'Someone replied to your post: \"We are creating a new course\"', 'forum-topic.php?id=1', 0, '2026-06-08 14:37:31'),
(18, 5, 'forum_reply', 'New Reply', 'Someone replied to your post: \"We are creating a new course\"', 'forum-topic.php?id=1', 0, '2026-06-08 14:37:44'),
(19, 5, 'forum_reply', 'New Reply', 'Someone replied to your post: \"We are creating a new course\"', 'forum-topic.php?id=1', 1, '2026-06-08 14:38:23'),
(20, 4, 'new_message', 'New Message', 'You received a message from Training Manager', 'messages.php', 1, '2026-06-08 14:38:46'),
(21, 6, 'new_message', 'New Message', 'You received a message from Super Admin', 'messages.php', 0, '2026-06-08 14:39:18'),
(22, 8, 'announcement', 'Welcome to EduNGO!', 'Your account has been created successfully. Start exploring courses!', 'courses.php', 1, '2026-06-08 14:45:23'),
(23, 8, 'course_enrollment', 'Course Enrolled', 'You enrolled in: \"Leadership Essentials for NGO Volunteers\"', 'course-learn.php?id=1', 1, '2026-06-08 14:45:58'),
(24, 8, 'assessment_graded', 'Assessment Result', 'Leadership Quiz: 🎉 You passed! Score: 100%', 'course-detail.php?id=1', 1, '2026-06-08 14:47:26'),
(25, 8, 'assessment_graded', 'Assessment Result', 'Leadership Essentials Exam: 🎉 You passed! Score: 100%', 'course-detail.php?id=1', 1, '2026-06-08 14:47:55'),
(26, 8, 'assessment_graded', 'Assessment Result', 'Leadership Essentials Quiz: ❌ You scored 50%. Passing score is 70%. You have 2 attempt(s) remaining.', 'course-detail.php?id=1', 1, '2026-06-08 14:51:10'),
(27, 8, 'assessment_graded', 'Assessment Result', 'Leadership Essentials Quiz: ❌ You scored 50%. Passing score is 70%. You have 1 attempt(s) remaining.', 'course-detail.php?id=1', 1, '2026-06-08 14:51:42'),
(28, 8, 'assessment_graded', 'Assessment Result', 'Leadership Essentials Quiz: ❌ You scored 50%. You have used all 3 attempts. This assessment is locked.', 'course-detail.php?id=1', 1, '2026-06-08 14:53:11'),
(29, 8, 'course_completion', 'Course Completed!', 'Congratulations! You completed the course \"Leadership Essentials for NGO Volunteers\"', 'certificates.php', 1, '2026-06-08 14:56:15'),
(30, 8, 'assessment_graded', 'Assessment Result', 'Leadership Essentials Quiz: 🎉 You passed! Score: 100%', 'course-detail.php?id=1', 1, '2026-06-08 14:56:15'),
(31, 4, 'announcement', 'Public Holiday', 'Public Holiday', 'announcements.php', 0, '2026-06-08 16:55:54'),
(32, 6, 'announcement', 'Public Holiday', 'Public Holiday', 'announcements.php', 0, '2026-06-08 16:55:54'),
(33, 7, 'announcement', 'Public Holiday', 'Public Holiday', 'announcements.php', 0, '2026-06-08 16:55:54'),
(34, 8, 'announcement', 'Public Holiday', 'Public Holiday', 'announcements.php', 0, '2026-06-08 16:55:54'),
(38, 8, 'assessment_graded', 'Assessment Graded', 'Leadership Essentials Quiz: You passed with 70%!\n\nFeedback: passed', 'course-detail.php?id=1', 0, '2026-06-08 17:35:45'),
(39, 8, 'assessment_graded', 'Assessment Graded', 'Leadership Essentials Quiz: You passed with 70%!\n\nFeedback: passed', 'course-detail.php?id=1', 0, '2026-06-08 17:35:54');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `assessment_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('multiple_choice','true_false','short_answer','essay') DEFAULT 'multiple_choice',
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `correct_answer` text DEFAULT NULL,
  `points` int(11) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `assessment_id`, `question_text`, `question_type`, `options`, `correct_answer`, `points`, `sort_order`) VALUES
(1, 1, 'What is the most important quality of a good leader in an NGO?', 'multiple_choice', '[\"Vision and purpose\", \"Technical skills\", \"Personal wealth\", \"Political connections\"]', '0', 2, 1),
(2, 1, 'Effective communication is essential for leadership.', 'true_false', '[\"True\", \"False\"]', '0', 1, 2),
(3, 1, 'What does SWOT analysis stand for?', 'short_answer', NULL, 'Strengths, Weaknesses, Opportunities, Threats', 2, 3),
(5, 2, 'What is your name', 'short_answer', '[\"\",\"\"]', 'Emmanuel', 1, 1),
(6, 2, 'How did you hear us', 'short_answer', '[\"\",\"\"]', 'WhatsApp', 1, 2),
(7, 3, 'What is the most important quality of a good leader?', 'multiple_choice', '[\"Vision and purpose\",\"Technical skills\",\"Personal wealth\",\"Political connections\"]', '0', 2, 1),
(8, 3, 'Effective communication is essential for leadership.', 'true_false', '[\"True\",\"False\"]', '0', 1, 2),
(9, 3, 'What does SWOT analysis stand for?', 'short_answer', NULL, 'Strengths, Weaknesses, Opportunities, Threats', 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'UGF E-Learning Platform', '2026-06-08 10:55:22', '2026-06-08 15:49:57'),
(2, 'site_description', 'Empowering communities through education', '2026-06-08 10:55:22', '2026-06-08 10:55:22'),
(3, 'enable_registration', 'true', '2026-06-08 10:55:22', '2026-06-08 10:55:22'),
(4, 'enable_forum', 'true', '2026-06-08 10:55:22', '2026-06-08 10:55:22'),
(5, 'enable_messaging', 'true', '2026-06-08 10:55:22', '2026-06-08 10:55:22'),
(6, 'default_course_access', 'enrollment', '2026-06-08 10:55:22', '2026-06-08 10:55:22'),
(7, 'items_per_page', '10', '2026-06-08 10:55:22', '2026-06-08 10:55:22');

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `id` int(11) NOT NULL,
  `assessment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`answers`)),
  `score` int(11) DEFAULT NULL,
  `is_passed` tinyint(1) DEFAULT NULL,
  `attempt_number` int(11) DEFAULT 1,
  `submitted_at` datetime DEFAULT current_timestamp(),
  `graded_at` datetime DEFAULT NULL,
  `graded_by` int(11) DEFAULT NULL,
  `feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `assessment_id`, `user_id`, `answers`, `score`, `is_passed`, `attempt_number`, `submitted_at`, `graded_at`, `graded_by`, `feedback`) VALUES
(1, 3, 7, '{\"7\":\"Vision and purpose\",\"8\":\"True\",\"9\":\"Strenght Weakness Opportunity threats\"}', 60, 0, 1, '2026-06-08 14:24:09', NULL, NULL, NULL),
(2, 3, 7, '{\"7\":\"Vision and purpose\",\"8\":\"True\",\"9\":\"Strength Weakness Opportunities and Threats\"}', 60, 0, 2, '2026-06-08 14:27:31', NULL, NULL, NULL),
(3, 3, 7, '{\"7\":\"Vision and purpose\",\"8\":\"True\",\"9\":\"Strengths, Weaknesses, Opportunities, Threats\"}', 100, 1, 3, '2026-06-08 14:29:07', NULL, NULL, NULL),
(4, 2, 7, '{\"5\":\"Emmanuel\",\"6\":\"WhatsApp\"}', 100, 1, 1, '2026-06-08 14:29:31', NULL, NULL, NULL),
(5, 1, 7, '{\"1\":\"Vision and purpose\",\"2\":\"True\",\"3\":\"Strengths, Weaknesses, Opportunities, Threats\",\"4\":\"I don\'t know\"}', 50, 0, 1, '2026-06-08 14:30:00', NULL, NULL, NULL),
(6, 1, 7, '{\"1\":\"Vision and purpose\",\"2\":\"True\",\"3\":\"Strengths, Weaknesses, Opportunities, Threats\",\"4\":\"N\\/A\"}', 50, 0, 2, '2026-06-08 14:30:29', NULL, NULL, NULL),
(7, 1, 7, '{\"1\":\"Vision and purpose\",\"2\":\"True\",\"3\":\"Strengths, Weaknesses, Opportunities, Threats\",\"4\":\"N\\/A\"}', 50, 0, 3, '2026-06-08 14:30:46', NULL, NULL, NULL),
(8, 3, 8, '{\"answers\":{\"7\":\"Vision and purpose\",\"8\":\"True\",\"9\":\"Strengths, Weaknesses, Opportunities, Threats\"},\"results\":[{\"question_id\":7,\"question_text\":\"What is the most important quality of a good leader?\",\"user_answer\":\"Vision and purpose\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2},{\"question_id\":8,\"question_text\":\"Effective communication is essential for leadership.\",\"user_answer\":\"True\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":1,\"points_possible\":1},{\"question_id\":9,\"question_text\":\"What does SWOT analysis stand for?\",\"user_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"correct_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2}],\"score\":5,\"total_points\":5,\"percentage\":100}', 100, 1, 1, '2026-06-08 14:47:26', NULL, NULL, NULL),
(9, 2, 8, '{\"answers\":{\"5\":\"Emmanuel\",\"6\":\"WhatsApp\"},\"results\":[{\"question_id\":5,\"question_text\":\"What is your name\",\"user_answer\":\"Emmanuel\",\"correct_answer\":\"Emmanuel\",\"is_correct\":true,\"points_earned\":1,\"points_possible\":1},{\"question_id\":6,\"question_text\":\"How did you hear us\",\"user_answer\":\"WhatsApp\",\"correct_answer\":\"WhatsApp\",\"is_correct\":true,\"points_earned\":1,\"points_possible\":1}],\"score\":2,\"total_points\":2,\"percentage\":100}', 100, 1, 1, '2026-06-08 14:47:55', NULL, NULL, NULL),
(10, 1, 8, '{\"answers\":{\"1\":\"Vision and purpose\",\"2\":\"True\",\"3\":\"Strengths, Weaknesses, Opportunities, Threats\",\"4\":\"0\"},\"results\":[{\"question_id\":1,\"question_text\":\"What is the most important quality of a good leader in an NGO?\",\"user_answer\":\"Vision and purpose\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2},{\"question_id\":2,\"question_text\":\"Effective communication is essential for leadership.\",\"user_answer\":\"True\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":1,\"points_possible\":1},{\"question_id\":3,\"question_text\":\"What does SWOT analysis stand for?\",\"user_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"correct_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2},{\"question_id\":4,\"question_text\":\"Explain the difference between a leader and a manager in an NGO context.\",\"user_answer\":\"0\",\"correct_answer\":\"\",\"is_correct\":false,\"points_earned\":0,\"points_possible\":5}],\"score\":5,\"total_points\":10,\"percentage\":50}', 50, 0, 1, '2026-06-08 14:51:10', NULL, NULL, NULL),
(11, 1, 8, '{\"answers\":{\"1\":\"Vision and purpose\",\"2\":\"True\",\"3\":\"Strengths, Weaknesses, Opportunities, Threats\",\"4\":\"o\"},\"results\":[{\"question_id\":1,\"question_text\":\"What is the most important quality of a good leader in an NGO?\",\"user_answer\":\"Vision and purpose\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2},{\"question_id\":2,\"question_text\":\"Effective communication is essential for leadership.\",\"user_answer\":\"True\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":1,\"points_possible\":1},{\"question_id\":3,\"question_text\":\"What does SWOT analysis stand for?\",\"user_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"correct_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2},{\"question_id\":4,\"question_text\":\"Explain the difference between a leader and a manager in an NGO context.\",\"user_answer\":\"o\",\"correct_answer\":\"\",\"is_correct\":false,\"points_earned\":0,\"points_possible\":5}],\"score\":5,\"total_points\":10,\"percentage\":50}', 50, 0, 2, '2026-06-08 14:51:42', NULL, NULL, NULL),
(12, 1, 8, '{\"answers\":{\"1\":\"Vision and purpose\",\"2\":\"True\",\"3\":\"Strengths, Weaknesses, Opportunities, Threats\",\"4\":\"Since I don\'t have your exact lessons table structure, I have designed this script based on a standard, production-ready schema that matches the style of your courses table (including ordering, content types, and status tracking).\"},\"results\":[{\"question_id\":1,\"question_text\":\"What is the most important quality of a good leader in an NGO?\",\"user_answer\":\"Vision and purpose\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2},{\"question_id\":2,\"question_text\":\"Effective communication is essential for leadership.\",\"user_answer\":\"True\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":1,\"points_possible\":1},{\"question_id\":3,\"question_text\":\"What does SWOT analysis stand for?\",\"user_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"correct_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2},{\"question_id\":4,\"question_text\":\"Explain the difference between a leader and a manager in an NGO context.\",\"user_answer\":\"Since I don\'t have your exact lessons table structure, I have designed this script based on a standard, production-ready schema that matches the style of your courses table (including ordering, content types, and status tracking).\",\"correct_answer\":\"\",\"is_correct\":false,\"points_earned\":0,\"points_possible\":5}],\"score\":5,\"total_points\":10,\"percentage\":50}', 70, 1, 3, '2026-06-08 14:53:11', '2026-06-08 17:35:54', 4, 'passed'),
(13, 1, 8, '{\"answers\":{\"1\":\"Vision and purpose\",\"2\":\"True\",\"3\":\"Strengths, Weaknesses, Opportunities, Threats\"},\"results\":[{\"question_id\":1,\"question_text\":\"What is the most important quality of a good leader in an NGO?\",\"user_answer\":\"Vision and purpose\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2},{\"question_id\":2,\"question_text\":\"Effective communication is essential for leadership.\",\"user_answer\":\"True\",\"correct_answer\":\"0\",\"is_correct\":true,\"points_earned\":1,\"points_possible\":1},{\"question_id\":3,\"question_text\":\"What does SWOT analysis stand for?\",\"user_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"correct_answer\":\"Strengths, Weaknesses, Opportunities, Threats\",\"is_correct\":true,\"points_earned\":2,\"points_possible\":2}],\"score\":5,\"total_points\":5,\"percentage\":100}', 70, 1, 4, '2026-06-08 14:56:15', '2026-06-08 17:35:45', 4, 'passed');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('super_admin','staff','training_manager','volunteer') NOT NULL DEFAULT 'volunteer',
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `department` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `last_ip` varchar(45) DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `password_hash`, `first_name`, `last_name`, `phone`, `avatar`, `role`, `status`, `department`, `bio`, `last_login`, `last_ip`, `remember_token`, `created_at`, `updated_at`) VALUES
(4, 'admin@edungo.org', '$2y$12$whS6sG8ezWl049JECNlmQeSmOUrha9hWhjGIckCZgiByEHlKNMVMC', '$2y$12$whS6sG8ezWl049JECNlmQeSmOUrha9hWhjGIckCZgiByEHlKNMVMC', 'Super', 'Admin', '+1234567890', '6a267a1d14e95_default-avatar.png', 'super_admin', 'active', '', '', '2026-06-11 09:04:42', NULL, NULL, '2026-06-08 11:10:22', '2026-08-03 15:48:24'),
(5, 'staff@edungo.org', '$2y$12$eyokgepUm1GFrAf1gRF4DOHBz3b4XhEUqztFImJLavQipEUqN3U.O', '$2y$12$eyokgepUm1GFrAf1gRF4DOHBz3b4XhEUqztFImJLavQipEUqN3U.O', 'Staff', 'User', '+1234567891', NULL, 'staff', 'active', 'Operations', NULL, '2026-06-08 16:50:37', NULL, NULL, '2026-06-08 11:10:22', '2026-08-03 15:48:24'),
(6, 'manager@edungo.org', '$2y$12$D6mnow9wPzo1EVgElkZUzu9cWquTZIUUd6DhyMCYxqCwdJSHmXXP2', '$2y$12$D6mnow9wPzo1EVgElkZUzu9cWquTZIUUd6DhyMCYxqCwdJSHmXXP2', 'Training', 'Manager', '+1234567892', NULL, 'training_manager', 'active', 'Education', NULL, '2026-06-08 17:36:24', NULL, NULL, '2026-06-08 11:10:22', '2026-08-03 15:48:24'),
(7, 'emmaloic@edungo.org', '$2y$12$7IejrtOfhoTOLfdDFFerkuh/yliFV.J1jvE4adZKtmKdiLukzFAyS', '$2y$12$7IejrtOfhoTOLfdDFFerkuh/yliFV.J1jvE4adZKtmKdiLukzFAyS', 'Emma', 'Loic', '0706131928', NULL, 'volunteer', 'active', 'Operations', NULL, '2026-06-08 14:35:45', NULL, NULL, '2026-06-08 11:25:04', '2026-08-03 15:48:24'),
(8, 'demo@unitedgirlsfoundation.org', '$2y$12$yWyxws8R99uZ11lsuvu0Ue4H9HUzFhXbtFWLyX13n42ynOsy.Bj8K', '$2y$12$yWyxws8R99uZ11lsuvu0Ue4H9HUzFhXbtFWLyX13n42ynOsy.Bj8K', 'Super', 'Loic', '+1234567867', NULL, 'volunteer', 'active', 'Education', NULL, '2026-06-08 14:54:11', NULL, NULL, '2026-06-08 14:45:23', '2026-08-03 15:48:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `assessments`
--
ALTER TABLE `assessments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `certificate_number` (`certificate_number`),
  ADD UNIQUE KEY `unique_cert` (`user_id`,`course_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `instructor_id` (`instructor_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_category` (`category_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_enrollment` (`user_id`,`course_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_course` (`course_id`);

--
-- Indexes for table `forum_categories`
--
ALTER TABLE `forum_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forum_posts`
--
ALTER TABLE `forum_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_category` (`category_id`);

--
-- Indexes for table `forum_replies`
--
ALTER TABLE `forum_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `parent_reply_id` (`parent_reply_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_recipient` (`recipient_id`),
  ADD KEY `idx_sender` (`sender_id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_course` (`course_id`);

--
-- Indexes for table `module_progress`
--
ALTER TABLE `module_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_progress` (`enrollment_id`,`module_id`),
  ADD KEY `module_id` (`module_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_read` (`is_read`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assessment_id` (`assessment_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assessment_id` (`assessment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `graded_by` (`graded_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `assessments`
--
ALTER TABLE `assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `forum_categories`
--
ALTER TABLE `forum_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `forum_posts`
--
ALTER TABLE `forum_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `forum_replies`
--
ALTER TABLE `forum_replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `module_progress`
--
ALTER TABLE `module_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assessments`
--
ALTER TABLE `assessments`
  ADD CONSTRAINT `assessments_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `certificates_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `courses_ibfk_2` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `forum_posts`
--
ALTER TABLE `forum_posts`
  ADD CONSTRAINT `forum_posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `forum_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `forum_posts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `forum_replies`
--
ALTER TABLE `forum_replies`
  ADD CONSTRAINT `forum_replies_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `forum_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_replies_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_replies_ibfk_3` FOREIGN KEY (`parent_reply_id`) REFERENCES `forum_replies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `modules_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `module_progress`
--
ALTER TABLE `module_progress`
  ADD CONSTRAINT `module_progress_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `module_progress_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`assessment_id`) REFERENCES `assessments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`assessment_id`) REFERENCES `assessments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_ibfk_3` FOREIGN KEY (`graded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
