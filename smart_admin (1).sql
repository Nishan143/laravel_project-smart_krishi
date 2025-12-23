-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2025 at 07:54 PM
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
-- Database: `smart_admin`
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
('laravel-cache-779e6cc6c947cb1851d18f67ba2d56a1', 'i:1;', 1766472570),
('laravel-cache-779e6cc6c947cb1851d18f67ba2d56a1:timer', 'i:1766472570;', 1766472570),
('laravel-cache-9d40fab3d315729879c3d43c7471e048', 'i:1;', 1766472582),
('laravel-cache-9d40fab3d315729879c3d43c7471e048:timer', 'i:1766472582;', 1766472582),
('laravel-cache-smart_admin@gmail.com|127.0.0.1', 'i:1;', 1766472570),
('laravel-cache-smart_admin@gmail.com|127.0.0.1:timer', 'i:1766472570;', 1766472570);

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
-- Table structure for table `farmers`
--

CREATE TABLE `farmers` (
  `farmer_product_id` bigint(20) UNSIGNED NOT NULL,
  `farmer_product_image` varchar(50) DEFAULT NULL,
  `farmer_product_name` varchar(50) DEFAULT NULL,
  `farmer_product_Details` varchar(200) DEFAULT NULL,
  `farmer_product_price` double DEFAULT NULL,
  `farmer_phone_number` varchar(20) DEFAULT NULL,
  `farmer_post_date` date DEFAULT NULL,
  `farmer_product_slug` varchar(30) DEFAULT NULL,
  `farmer_product_creator` int(11) DEFAULT NULL,
  `farmer_product_editor` int(11) DEFAULT NULL,
  `farmer_product_status` int(11) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `farmers`
--

INSERT INTO `farmers` (`farmer_product_id`, `farmer_product_image`, `farmer_product_name`, `farmer_product_Details`, `farmer_product_price`, `farmer_phone_number`, `farmer_post_date`, `farmer_product_slug`, `farmer_product_creator`, `farmer_product_editor`, `farmer_product_status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '11766414800.jpg', 'Birds-chili pepper', 'good product', 20, '01821918908', '2025-12-22', NULL, NULL, NULL, 1, NULL, '2025-12-22 08:46:40', '2025-12-22 08:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `fertilizers`
--

CREATE TABLE `fertilizers` (
  `fertilizer_product_id` bigint(20) UNSIGNED NOT NULL,
  `fertilizer_product_image` varchar(50) DEFAULT NULL,
  `fertilizer_product_name` varchar(50) DEFAULT NULL,
  `fertilizer_product_Details` varchar(200) DEFAULT NULL,
  `fertilizer_product_price` double DEFAULT NULL,
  `fertilizer_post_date` date DEFAULT NULL,
  `fertilizer_product_slug` varchar(30) DEFAULT NULL,
  `fertilizer_product_creator` int(11) DEFAULT NULL,
  `fertilizer_product_editor` int(11) DEFAULT NULL,
  `fertilizer_product_status` int(11) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fertilizers`
--

INSERT INTO `fertilizers` (`fertilizer_product_id`, `fertilizer_product_image`, `fertilizer_product_name`, `fertilizer_product_Details`, `fertilizer_product_price`, `fertilizer_post_date`, `fertilizer_product_slug`, `fertilizer_product_creator`, `fertilizer_product_editor`, `fertilizer_product_status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '11766414900.jpg', 'Fertilizer-magec', 'good product', 140, '2025-12-01', NULL, NULL, NULL, 1, NULL, '2025-12-22 08:48:20', '2025-12-22 08:48:20');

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
-- Table structure for table `machineries`
--

CREATE TABLE `machineries` (
  `machinery_product_id` bigint(20) UNSIGNED NOT NULL,
  `machinery_product_image` varchar(50) DEFAULT NULL,
  `machinery_product_name` varchar(50) DEFAULT NULL,
  `machinery_product_Details` varchar(200) DEFAULT NULL,
  `machinery_product_price` double DEFAULT NULL,
  `machinery_post_date` date DEFAULT NULL,
  `machinery_product_slug` varchar(30) DEFAULT NULL,
  `machinery_product_creator` int(11) DEFAULT NULL,
  `machinery_product_editor` int(11) DEFAULT NULL,
  `machinery_product_status` int(11) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machineries`
--

INSERT INTO `machineries` (`machinery_product_id`, `machinery_product_image`, `machinery_product_name`, `machinery_product_Details`, `machinery_product_price`, `machinery_post_date`, `machinery_product_slug`, `machinery_product_creator`, `machinery_product_editor`, `machinery_product_status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '11766415152.jpg', 'Combine harvester', 'good product', 20000, '2025-12-02', NULL, NULL, NULL, 1, NULL, '2025-12-22 08:52:32', '2025-12-22 08:52:32'),
(2, '21766471669.jpg', 'Diesel engine', 'good product', 20000, '2025-12-23', NULL, NULL, NULL, 1, NULL, '2025-12-23 00:34:29', '2025-12-23 00:34:32');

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
(4, '2025_08_26_100418_add_two_factor_columns_to_users_table', 1),
(5, '2025_11_17_134312_create_farmers_table', 1),
(6, '2025_11_17_134337_create_machineries_table', 1),
(7, '2025_11_17_134353_create_fertilizers_table', 1),
(8, '2025_11_17_134406_create_seeds_table', 1);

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
-- Table structure for table `seeds`
--

CREATE TABLE `seeds` (
  `seed_product_id` bigint(20) UNSIGNED NOT NULL,
  `seed_product_image` varchar(50) DEFAULT NULL,
  `seed_product_name` varchar(50) DEFAULT NULL,
  `seed_product_Details` varchar(200) DEFAULT NULL,
  `seed_product_price` double DEFAULT NULL,
  `seed_post_date` date DEFAULT NULL,
  `seed_product_slug` varchar(30) DEFAULT NULL,
  `seed_product_creator` int(11) DEFAULT NULL,
  `seed_product_editor` int(11) DEFAULT NULL,
  `seed_product_status` int(11) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seeds`
--

INSERT INTO `seeds` (`seed_product_id`, `seed_product_image`, `seed_product_name`, `seed_product_Details`, `seed_product_price`, `seed_post_date`, `seed_product_slug`, `seed_product_creator`, `seed_product_editor`, `seed_product_status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '11766415286.jpg', 'Seed-carrot', 'good product', 20, '2025-12-09', NULL, NULL, NULL, 1, NULL, '2025-12-22 08:54:46', '2025-12-22 08:54:46');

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
('HOeaqL1cwQTX0K62Z6OxltI3BpLv14ZWK4m5IhKx', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiWlVLcjlnMWs0SHgydWZqaGI3WmJ1NGVIUWNYc2ZKRDVYSktlQ2dieiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kYXNoYm9hcmRzL2luZm9ybWF0aW9uIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YTowOnt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1766473378);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `username` varchar(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `role` int(11) NOT NULL DEFAULT 5,
  `image` varchar(50) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `email`, `username`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `email_verified_at`, `role`, `image`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'smart_krishi', NULL, 'smart_krishi@gmail.com', NULL, '$2y$12$2oOmDjZIJs2Sa.jPA.sc9ey2kzRvUy4ZR2gQfy/nshN/v3ndmdtJa', NULL, NULL, NULL, NULL, 5, NULL, NULL, '2025-12-22 08:41:16', '2025-12-22 08:41:16'),
(2, 'Aktaruzzaman', '01644260678', 'aktaruzzamannishan@gmail.com', 'Nishan', '$2y$12$Ac8K1ycnB7fKAlHLBEJV1u7OZ9/riu0JuaO0gYrsHAoxiKYdWR3rK', NULL, NULL, NULL, NULL, 5, NULL, NULL, '2025-12-22 08:42:14', NULL);

--
-- Indexes for dumped tables
--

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `farmers`
--
ALTER TABLE `farmers`
  ADD PRIMARY KEY (`farmer_product_id`);

--
-- Indexes for table `fertilizers`
--
ALTER TABLE `fertilizers`
  ADD PRIMARY KEY (`fertilizer_product_id`);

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
-- Indexes for table `machineries`
--
ALTER TABLE `machineries`
  ADD PRIMARY KEY (`machinery_product_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `seeds`
--
ALTER TABLE `seeds`
  ADD PRIMARY KEY (`seed_product_id`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `farmers`
--
ALTER TABLE `farmers`
  MODIFY `farmer_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fertilizers`
--
ALTER TABLE `fertilizers`
  MODIFY `fertilizer_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `machineries`
--
ALTER TABLE `machineries`
  MODIFY `machinery_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `seeds`
--
ALTER TABLE `seeds`
  MODIFY `seed_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
