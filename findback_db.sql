-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 16 نوفمبر 2025 الساعة 22:58
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `findback_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `activity_log`
--

CREATE TABLE `activity_log` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action_type` varchar(50) NOT NULL,
  `action_details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `activity_log`
--
-- بيانات للتجربه
INSERT INTO `activity_log` (`log_id`, `user_id`, `action_type`, `action_details`, `ip_address`, `created_at`) VALUES
(1, 1, 'verified_report', 'Verified report #6', '127.0.0.1', '2025-11-16 21:21:20'),
(2, 1, 'verified_report', 'Verified report #5', '127.0.0.1', '2025-11-16 21:21:44'),
(3, 1, 'verified_report', 'Verified report #4', '127.0.0.1', '2025-11-16 21:21:47');

-- --------------------------------------------------------

--
-- بنية الجدول `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `created_at`) VALUES
(1, 'Electronics', '2025-11-15 22:52:37'),
(2, 'Wallets & Bags', '2025-11-15 22:52:37'),
(3, 'ID Cards', '2025-11-15 22:52:37'),
(4, 'Keys', '2025-11-15 22:52:37'),
(5, 'Books & Notebooks', '2025-11-15 22:52:37'),
(6, 'Mobile Devices', '2025-11-15 22:52:37'),
(7, 'Glasses', '2025-11-15 22:52:37'),
(8, 'Other', '2025-11-15 22:52:37');

-- --------------------------------------------------------

--
-- بنية الجدول `matches`
--

CREATE TABLE `matches` (
  `match_id` int(11) NOT NULL,
  `lost_report_id` int(11) NOT NULL,
  `found_report_id` int(11) NOT NULL,
  `similarity_score` decimal(5,2) DEFAULT NULL,
  `match_status` enum('potential','confirmed','dismissed') DEFAULT 'potential',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `report_id` int(11) DEFAULT NULL,
  `message_text` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `report_type` enum('lost','found') NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `category_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `date_reported` date NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','verified','claimed','rejected') DEFAULT 'pending',
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `reports`
--

INSERT INTO `reports` (`report_id`, `user_id`, `report_type`, `item_name`, `category_id`, `description`, `location`, `date_reported`, `image_path`, `status`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'lost', 'iPhone 13 Pro', 6, 'Black iPhone 13 Pro with a blue case. Lost near Central Park.', 'Central Park, New York', '2024-01-15', NULL, 'verified', 1, '2025-11-15 23:53:17', '2025-11-15 22:52:38', '2025-11-15 23:53:17'),
(2, 3, 'found', 'Black Wallet', 2, 'Found a black leather wallet with credit cards inside.', 'Times Square', '2024-01-16', NULL, 'verified', NULL, NULL, '2025-11-15 22:52:38', '2025-11-15 22:52:38'),
(3, 2, 'lost', 'Car Keys', 4, 'Set of car keys with a Toyota keychain.', 'Parking Lot A', '2024-01-17', NULL, 'rejected', 1, '2025-11-15 23:53:20', '2025-11-15 22:52:38', '2025-11-15 23:53:20'),
(4, 4, 'found', 'Sunglasses', 7, 'Ray-Ban sunglasses in a black case.', 'Coffee Shop Downtown', '2024-01-18', NULL, 'verified', 1, '2025-11-16 21:21:47', '2025-11-15 22:52:38', '2025-11-16 21:21:47'),
(5, 3, 'lost', 'Laptop Bag', 2, 'Gray laptop bag with Dell logo.', 'University Library', '2024-01-19', NULL, 'verified', 1, '2025-11-16 21:21:44', '2025-11-15 22:52:38', '2025-11-16 21:21:44'),
(6, 3, 'lost', 'GADS', 2, 'ASDGADSGASDGGFDGFD', 'G', '2025-11-16', 'uploads/items/69191ae157584.png', 'verified', 1, '2025-11-16 21:21:20', '2025-11-16 00:29:21', '2025-11-16 21:21:20'),
(7, 5, 'lost', 'GASDG', 3, 'GASDGAG', 'GASDGA', '2025-11-17', 'uploads/items/item_691a443d5f05b1.39847661.png', 'pending', NULL, NULL, '2025-11-16 21:38:05', '2025-11-16 21:38:05'),
(8, 5, 'found', 'ASDGAG', 3, 'GASDGASD', 'FASDG', '2025-11-17', 'uploads/items/item_691a44597b7c63.34126966.png', 'pending', NULL, NULL, '2025-11-16 21:38:33', '2025-11-16 21:38:33');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `phone`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@findback.com', '$2y$10$NVoX8W.4jJW8tp1iuBfeKeewoqtGUdozHuFvNSmr/6mvj17ANf0Nu', NULL, 'admin', '2025-11-15 22:52:38', '2025-11-15 23:30:03'),
(2, 'John Doe', 'john@example.com', '$2y$10$NVoX8W.4jJW8tp1iuBfeKeewoqtGUdozHuFvNSmr/6mvj17ANf0Nu', NULL, 'user', '2025-11-15 22:52:38', '2025-11-15 23:30:03'),
(3, 'Jane Smith', 'jane@example.com', '$2y$10$NVoX8W.4jJW8tp1iuBfeKeewoqtGUdozHuFvNSmr/6mvj17ANf0Nu', NULL, 'user', '2025-11-15 22:52:38', '2025-11-15 23:30:03'),
(4, 'Mike Johnson', 'mike@example.com', '$2y$10$NVoX8W.4jJW8tp1iuBfeKeewoqtGUdozHuFvNSmr/6mvj17ANf0Nu', NULL, 'user', '2025-11-15 22:52:38', '2025-11-15 23:30:03'),
(5, 'AMAGLGK', 'AMAGLGK@GMAIL.COM', '$2y$10$BpE6xwkoIFrxQpe24l6V3OyJ9C9qszslOweHSwa5kHLf/y1e5U8Xu', '79798798797', 'user', '2025-11-16 21:22:58', '2025-11-16 21:22:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_action` (`action_type`),
  ADD KEY `idx_date` (`created_at`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `matches`
--
ALTER TABLE `matches`
  ADD PRIMARY KEY (`match_id`),
  ADD KEY `idx_lost` (`lost_report_id`),
  ADD KEY `idx_found` (`found_report_id`),
  ADD KEY `idx_status` (`match_status`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `report_id` (`report_id`),
  ADD KEY `idx_sender` (`sender_id`),
  ADD KEY `idx_receiver` (`receiver_id`),
  ADD KEY `idx_read` (`is_read`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `verified_by` (`verified_by`),
  ADD KEY `idx_report_type` (`report_type`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_date` (`date_reported`),
  ADD KEY `idx_category` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4; --زياده تلقائيه من العدد 4 وفوق

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `matches`
--
ALTER TABLE `matches`
  MODIFY `match_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `activity_log`
-- عمود يربط الجداولFOREIGN KEY
-- الجدول المستهدف REFERENCES
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- قيود الجداول `matches`
--
ALTER TABLE `matches`
  ADD CONSTRAINT `matches_ibfk_1` FOREIGN KEY (`lost_report_id`) REFERENCES `reports` (`report_id`) ON DELETE CASCADE,--حذف تلقائي
  ADD CONSTRAINT `matches_ibfk_2` FOREIGN KEY (`found_report_id`) REFERENCES `reports` (`report_id`) ON DELETE CASCADE;

--
-- قيود الجداول `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`report_id`) REFERENCES `reports` (`report_id`) ON DELETE SET NULL;

--
-- قيود الجداول `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `reports_ibfk_3` FOREIGN KEY (`verified_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
