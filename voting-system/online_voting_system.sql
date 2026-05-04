-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 06:08 AM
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
-- Database: `online_voting_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`log_id`, `user_id`, `action`, `description`, `ip_address`, `created_at`) VALUES
(1, 1, 'Login', 'User logged in successfully', '::1', '2026-02-11 05:46:44'),
(2, 1, 'Login', 'User logged in successfully', '::1', '2026-02-11 05:47:02'),
(3, 1, 'Login', 'User logged in successfully', '::1', '2026-02-11 05:47:34'),
(4, 1, 'Login', 'User logged in successfully', '::1', '2026-02-11 05:55:37'),
(5, 1, 'Login', 'User logged in successfully', '::1', '2026-02-12 03:42:25'),
(6, 1, 'Login', 'User logged in successfully', '::1', '2026-02-12 04:13:12'),
(7, 1, 'Login', 'User logged in successfully', '::1', '2026-02-13 03:43:15'),
(8, 1, 'Login', 'User logged in successfully', '::1', '2026-02-16 03:32:21'),
(9, 1, 'Logout', 'User logged out', '::1', '2026-02-16 03:54:37'),
(10, 1, 'Login', 'User logged in successfully', '::1', '2026-02-16 04:13:31'),
(11, 1, 'Login', 'User logged in successfully', '::1', '2026-02-17 03:27:30'),
(12, 1, 'Login', 'User logged in successfully', '::1', '2026-02-17 03:40:58'),
(13, 1, 'Role Deleted', 'Deleted role: Voter', '::1', '2026-02-17 04:15:51'),
(14, 1, 'Login', 'User logged in successfully', '::1', '2026-02-18 04:16:03'),
(15, 1, 'Login', 'User logged in successfully', '::1', '2026-02-19 03:49:12'),
(16, 1, 'Login', 'User logged in successfully', '::1', '2026-02-24 03:25:23');

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `candidate_id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `party_name` varchar(100) DEFAULT NULL,
  `symbol` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `elections`
--

CREATE TABLE `elections` (
  `election_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `status` enum('draft','scheduled','active','completed','cancelled') DEFAULT 'draft',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `election_voter_map`
--

CREATE TABLE `election_voter_map` (
  `map_id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `assigned_by` int(11) NOT NULL,
  `voted_status` tinyint(1) DEFAULT 0,
  `voted_at` timestamp NULL DEFAULT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_access`
--

CREATE TABLE `role_access` (
  `access_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `page_id` int(11) NOT NULL,
  `can_view` tinyint(1) DEFAULT 1,
  `can_edit` tinyint(1) DEFAULT 0,
  `can_delete` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_access`
--

INSERT INTO `role_access` (`access_id`, `role_id`, `page_id`, `can_view`, `can_edit`, `can_delete`, `created_at`) VALUES
(1, 1, 1, 1, 1, 1, '2026-02-11 05:15:47'),
(2, 1, 2, 1, 1, 1, '2026-02-11 05:15:47'),
(3, 1, 3, 1, 1, 1, '2026-02-11 05:15:47'),
(4, 1, 4, 1, 1, 1, '2026-02-11 05:15:47'),
(5, 1, 5, 1, 1, 1, '2026-02-11 05:15:47'),
(6, 1, 6, 1, 1, 1, '2026-02-11 05:15:47'),
(7, 1, 7, 1, 1, 1, '2026-02-11 05:15:47'),
(8, 1, 8, 1, 1, 1, '2026-02-11 05:15:47'),
(9, 1, 9, 1, 1, 1, '2026-02-11 05:15:47'),
(10, 1, 10, 1, 1, 1, '2026-02-11 05:15:47'),
(11, 1, 11, 1, 1, 1, '2026-02-11 05:15:47'),
(12, 1, 12, 1, 1, 1, '2026-02-11 05:15:47'),
(13, 1, 13, 1, 1, 1, '2026-02-11 05:15:47'),
(14, 1, 14, 1, 1, 1, '2026-02-11 05:15:47'),
(15, 1, 15, 1, 1, 1, '2026-02-11 05:15:47'),
(16, 1, 16, 1, 1, 1, '2026-02-11 05:15:47'),
(17, 2, 1, 1, 0, 0, '2026-02-11 05:15:47'),
(18, 2, 6, 1, 1, 1, '2026-02-11 05:15:47'),
(19, 2, 7, 1, 1, 1, '2026-02-11 05:15:47'),
(20, 2, 8, 1, 1, 1, '2026-02-11 05:15:47'),
(21, 2, 9, 1, 1, 1, '2026-02-11 05:15:47'),
(22, 2, 10, 1, 1, 0, '2026-02-11 05:15:47'),
(23, 2, 14, 1, 0, 0, '2026-02-11 05:15:47'),
(24, 2, 15, 1, 0, 0, '2026-02-11 05:15:47'),
(25, 2, 16, 1, 0, 0, '2026-02-11 05:15:47'),
(30, 4, 1, 1, 0, 0, '2026-02-11 05:15:47'),
(31, 4, 14, 1, 0, 0, '2026-02-11 05:15:47'),
(32, 4, 15, 1, 0, 0, '2026-02-11 05:15:47'),
(33, 4, 16, 1, 0, 0, '2026-02-11 05:15:47');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `app_name` varchar(100) DEFAULT 'Online Voting System',
  `app_logo` varchar(255) DEFAULT NULL,
  `footer_text` varchar(255) DEFAULT '© 2026 Voting System',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `app_name`, `app_logo`, `footer_text`, `created_at`, `updated_at`) VALUES
(1, 'Dynamic Role-Based Online Voting System', NULL, '© 2026 Voting System', '2026-02-11 05:15:48', '2026-02-11 05:15:48');

-- --------------------------------------------------------

--
-- Table structure for table `sys_pages`
--

CREATE TABLE `sys_pages` (
  `page_id` int(11) NOT NULL,
  `page_name` varchar(100) NOT NULL,
  `page_slug` varchar(100) NOT NULL,
  `page_icon` varchar(50) DEFAULT 'fa-circle',
  `parent_page_id` int(11) DEFAULT NULL,
  `page_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sys_pages`
--

INSERT INTO `sys_pages` (`page_id`, `page_name`, `page_slug`, `page_icon`, `parent_page_id`, `page_order`, `is_active`, `created_at`) VALUES
(1, 'Dashboard', 'dashboard', 'fa-tachometer-alt', NULL, 1, 1, '2026-02-11 05:15:45'),
(2, 'System Management', 'system', 'fa-cog', NULL, 2, 1, '2026-02-11 05:15:45'),
(3, 'Manage Roles', 'manage_roles', 'fa-user-tag', 2, 1, 1, '2026-02-11 05:15:45'),
(4, 'Manage Users', 'manage_users', 'fa-users', 2, 2, 1, '2026-02-11 05:15:45'),
(5, 'System Settings', 'system_settings', 'fa-cogs', 2, 3, 1, '2026-02-11 05:15:45'),
(6, 'Elections', 'elections', 'fa-vote-yea', NULL, 3, 1, '2026-02-11 05:15:45'),
(7, 'Create Election', 'create_election', 'fa-plus-circle', 6, 1, 1, '2026-02-11 05:15:45'),
(8, 'Manage Candidates', 'manage_candidates', 'fa-user-check', 6, 2, 1, '2026-02-11 05:15:45'),
(9, 'Assign Voters', 'assign_voters', 'fa-user-friends', 6, 3, 1, '2026-02-11 05:15:45'),
(10, 'Election Status', 'election_status', 'fa-toggle-on', 6, 4, 1, '2026-02-11 05:15:45'),
(11, 'My Elections', 'my_elections', 'fa-list', NULL, 4, 1, '2026-02-11 05:15:45'),
(12, 'Cast Vote', 'cast_vote', 'fa-vote-yea', 10, 1, 1, '2026-02-11 05:15:45'),
(13, 'Vote History', 'vote_history', 'fa-history', 10, 2, 1, '2026-02-11 05:15:45'),
(14, 'Results', 'results', 'fa-chart-bar', NULL, 5, 1, '2026-02-11 05:15:45'),
(15, 'View Results', 'view_results', 'fa-poll', 13, 1, 1, '2026-02-11 05:15:45'),
(16, 'Analytics', 'analytics', 'fa-chart-line', 13, 2, 1, '2026-02-11 05:15:45');

-- --------------------------------------------------------

--
-- Table structure for table `sys_roles`
--

CREATE TABLE `sys_roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `role_key` varchar(50) NOT NULL,
  `role_description` text DEFAULT NULL,
  `role_color` varchar(20) DEFAULT 'secondary',
  `is_protected` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sys_roles`
--

INSERT INTO `sys_roles` (`role_id`, `role_name`, `role_key`, `role_description`, `role_color`, `is_protected`, `created_at`) VALUES
(1, 'Super Admin', 'super_admin', 'Full system control', 'danger', 1, '2026-02-11 05:15:43'),
(2, 'Election Admin', 'election_admin', 'Manage elections and candidates', 'primary', 0, '2026-02-11 05:15:43'),
(4, 'Observer', 'observer', 'View results only', 'info', 0, '2026-02-11 05:15:43'),
(5, 'Suspended', 'suspended', 'No access', 'dark', 1, '2026-02-11 05:15:43'),
(7, 'Librarian', 'librarian', 'Full system access with all permissions', 'danger', 0, '2026-02-19 04:31:32'),
(8, 'Debug Role', 'debug_role', 'Testing', 'primary', 0, '2026-02-19 04:59:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `full_name`, `role_id`, `status`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'admin', 'admin@voting.com', '$2y$10$qMb4QTHIpGhExrovqLfH7Oj6mxTe6e22CEbgsxbFEQrUIlO6jShQu', 'System Administrator', 1, 'active', '2026-02-11 05:15:46', '2026-02-24 03:25:23', '2026-02-24 03:25:23');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `vote_id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `voted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`candidate_id`),
  ADD KEY `election_id` (`election_id`);

--
-- Indexes for table `elections`
--
ALTER TABLE `elections`
  ADD PRIMARY KEY (`election_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `election_voter_map`
--
ALTER TABLE `election_voter_map`
  ADD PRIMARY KEY (`map_id`),
  ADD UNIQUE KEY `unique_election_voter` (`election_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `assigned_by` (`assigned_by`);

--
-- Indexes for table `role_access`
--
ALTER TABLE `role_access`
  ADD PRIMARY KEY (`access_id`),
  ADD UNIQUE KEY `unique_role_page` (`role_id`,`page_id`),
  ADD KEY `page_id` (`page_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sys_pages`
--
ALTER TABLE `sys_pages`
  ADD PRIMARY KEY (`page_id`),
  ADD UNIQUE KEY `page_slug` (`page_slug`),
  ADD KEY `parent_page_id` (`parent_page_id`);

--
-- Indexes for table `sys_roles`
--
ALTER TABLE `sys_roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_name` (`role_name`),
  ADD UNIQUE KEY `role_key` (`role_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`vote_id`),
  ADD UNIQUE KEY `unique_vote` (`election_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `candidate_id` (`candidate_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `candidate_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `elections`
--
ALTER TABLE `elections`
  MODIFY `election_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `election_voter_map`
--
ALTER TABLE `election_voter_map`
  MODIFY `map_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role_access`
--
ALTER TABLE `role_access`
  MODIFY `access_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sys_pages`
--
ALTER TABLE `sys_pages`
  MODIFY `page_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sys_roles`
--
ALTER TABLE `sys_roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `vote_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `candidates_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE;

--
-- Constraints for table `elections`
--
ALTER TABLE `elections`
  ADD CONSTRAINT `elections_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `election_voter_map`
--
ALTER TABLE `election_voter_map`
  ADD CONSTRAINT `election_voter_map_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `election_voter_map_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `election_voter_map_ibfk_3` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `role_access`
--
ALTER TABLE `role_access`
  ADD CONSTRAINT `role_access_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `sys_roles` (`role_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_access_ibfk_2` FOREIGN KEY (`page_id`) REFERENCES `sys_pages` (`page_id`) ON DELETE CASCADE;

--
-- Constraints for table `sys_pages`
--
ALTER TABLE `sys_pages`
  ADD CONSTRAINT `sys_pages_ibfk_1` FOREIGN KEY (`parent_page_id`) REFERENCES `sys_pages` (`page_id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `sys_roles` (`role_id`);

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_3` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`candidate_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
