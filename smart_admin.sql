-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 04:53 PM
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
('laravel-cache-57133b3c244ce39ed7b17d841736ad2c', 'i:1;', 1763528926),
('laravel-cache-57133b3c244ce39ed7b17d841736ad2c:timer', 'i:1763528926;', 1763528926),
('laravel-cache-779e6cc6c947cb1851d18f67ba2d56a1', 'i:1;', 1763446806),
('laravel-cache-779e6cc6c947cb1851d18f67ba2d56a1:timer', 'i:1763446806;', 1763446806),
('laravel-cache-9d40fab3d315729879c3d43c7471e048', 'i:1;', 1762953240),
('laravel-cache-9d40fab3d315729879c3d43c7471e048:timer', 'i:1762953240;', 1762953240),
('laravel-cache-f2203b98fbe3f8e46bb3125e7f8571b9', 'i:1;', 1763449142),
('laravel-cache-f2203b98fbe3f8e46bb3125e7f8571b9:timer', 'i:1763449142;', 1763449142),
('laravel-cache-smart_krishi@gmail.com|127.0.0.1', 'i:1;', 1762953242),
('laravel-cache-smart_krishi@gmail.com|127.0.0.1:timer', 'i:1762953242;', 1762953242);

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
  `farmer_product_price` varchar(50) DEFAULT NULL,
  `farmer_phone_number` varchar(20) DEFAULT NULL,
  `farmer_post_date&time` datetime(6) DEFAULT NULL,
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

INSERT INTO `farmers` (`farmer_product_id`, `farmer_product_image`, `farmer_product_name`, `farmer_product_Details`, `farmer_product_price`, `farmer_phone_number`, `farmer_post_date&time`, `farmer_product_slug`, `farmer_product_creator`, `farmer_product_editor`, `farmer_product_status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-11-17 23:41:40', NULL),
(2, NULL, 'tometo', 'good product', '300taka', '01644260678', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-17 23:44:29', NULL),
(3, NULL, 'fullkopi', 'good product', '300taka', '01821918908', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-17 23:47:08', NULL),
(4, NULL, 'tracter', 'good product', '20000taka', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-11-18 00:06:24', NULL),
(5, NULL, 'misti kumra', 'good product', '200taka', '01821918908', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-18 00:19:50', NULL),
(6, NULL, 'trakter', 'good product', '20000taka', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-11-18 00:20:14', NULL),
(7, NULL, 'alo', 'good product', '10 taka', '01644260678', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-19 00:08:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `fertilizers`
--

CREATE TABLE `fertilizers` (
  `fertilizer_product_id` bigint(20) UNSIGNED NOT NULL,
  `fertilizer_product_image` varchar(50) DEFAULT NULL,
  `fertilizer_product_name` varchar(50) DEFAULT NULL,
  `fertilizer_product_Details` varchar(200) DEFAULT NULL,
  `fertilizer_product_price` varchar(50) DEFAULT NULL,
  `fertilizer_post_date&time` datetime(6) DEFAULT NULL,
  `fertilizer_product_slug` varchar(30) DEFAULT NULL,
  `fertilizer_product_creator` int(11) DEFAULT NULL,
  `fertilizer_product_editor` int(11) DEFAULT NULL,
  `fertilizer_product_status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fertilizers`
--

INSERT INTO `fertilizers` (`fertilizer_product_id`, `fertilizer_product_image`, `fertilizer_product_name`, `fertilizer_product_Details`, `fertilizer_product_price`, `fertilizer_post_date&time`, `fertilizer_product_slug`, `fertilizer_product_creator`, `fertilizer_product_editor`, `fertilizer_product_status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'fertilizer', 'good product', '140taka', NULL, NULL, NULL, NULL, NULL, '2025-11-18 00:35:41', NULL),
(2, NULL, 'Fertilizer-wellgrow', 'good product', '180taka', NULL, NULL, NULL, NULL, NULL, '2025-11-19 07:37:27', NULL);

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
  `machinery_product_price` varchar(50) DEFAULT NULL,
  `machinery_post_date&time` datetime(6) DEFAULT NULL,
  `machinery_product_slug` varchar(30) DEFAULT NULL,
  `machinery_product_creator` int(11) DEFAULT NULL,
  `machinery_product_editor` int(11) DEFAULT NULL,
  `machinery_product_status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machineries`
--

INSERT INTO `machineries` (`machinery_product_id`, `machinery_product_image`, `machinery_product_name`, `machinery_product_Details`, `machinery_product_price`, `machinery_post_date&time`, `machinery_product_slug`, `machinery_product_creator`, `machinery_product_editor`, `machinery_product_status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'trakter', 'good product', '20000taka', NULL, NULL, NULL, NULL, NULL, '2025-11-18 00:26:19', NULL),
(2, NULL, 'watter pamp', 'good product', '20000taka', NULL, NULL, NULL, NULL, NULL, '2025-11-19 01:38:54', NULL);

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
(5, '2025_11_17_134312_create_farmers_table', 2),
(6, '2025_11_17_134337_create_machineries_table', 2),
(7, '2025_11_17_134353_create_fertilizers_table', 2),
(8, '2025_11_17_134406_create_seeds_table', 2);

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
  `seed_product_price` varchar(50) DEFAULT NULL,
  `seed_post_date&time` datetime(6) DEFAULT NULL,
  `seed_product_slug` varchar(30) DEFAULT NULL,
  `seed_product_creator` int(11) DEFAULT NULL,
  `seed_product_editor` int(11) DEFAULT NULL,
  `seed_product_status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seeds`
--

INSERT INTO `seeds` (`seed_product_id`, `seed_product_image`, `seed_product_name`, `seed_product_Details`, `seed_product_price`, `seed_post_date&time`, `seed_product_slug`, `seed_product_creator`, `seed_product_editor`, `seed_product_status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'apple seed', 'good product', '20taka', NULL, NULL, NULL, NULL, NULL, '2025-11-18 00:43:46', NULL),
(2, NULL, 'Mango Seed', 'good product', '10 taka', NULL, NULL, NULL, NULL, NULL, '2025-11-19 07:49:21', NULL);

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
('7f1SnBEaXZRbB7i4smMh5FcNAMpkZ8zD66SsV3Og', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNmM5ZzFSaWxBMk5SVDUyODkyeFJWVTdPVHcwajQ0cG1LbUxFVmI4ZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1763567252);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(30) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` int(11) NOT NULL DEFAULT 5,
  `photo` varchar(50) DEFAULT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `email`, `username`, `email_verified_at`, `password`, `role`, `photo`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'smart_admin', NULL, 'smart_admin@gmail.com', NULL, NULL, '$2y$12$8x7QDRFaGFrihX3Xbj/PGu4zYF/naPDYaTQ8OhUjXIihDXXvBZ806', 5, NULL, NULL, NULL, NULL, NULL, '2025-11-11 23:50:30', '2025-11-11 23:50:30'),
(2, 'nishan', '01644260678', 'admin2@gmail.com', 'shag', NULL, '$2y$12$CCTYMxPeV6HHctYrNFyCFOnm1F39mGwbXhM8rP6ipsJaJS9lwzmU6', 5, NULL, NULL, NULL, NULL, NULL, '2025-11-17 00:43:22', NULL),
(3, 'Nishan Khan', '01821918908', 'aktaruzzaman012nishan@gmail.com', 'Amit', NULL, '$2y$12$TlD/a0CEyTO3XbHUNeDuteJWlbzYWKZtImo/cAyxsPmjHqfMFYRjy', 5, NULL, NULL, NULL, NULL, NULL, '2025-11-17 00:48:14', NULL),
(4, 'nabil morshed', '01821918908', 'nabil@gmail.com', 'nabil', NULL, '$2y$12$32izZsBLV1jNUhLKR3VhFOfsdAa81Vh5sNxkZBWDO2oeJWZYTiN5u', 5, NULL, NULL, NULL, NULL, NULL, '2025-11-17 00:50:45', NULL),
(5, 'priyanka', '01821918908', 'priyanka@gmail.com', 'priu', NULL, '$2y$12$AJE3GEVqNkTUKr59FKNTQu3tNtxFpm13QB4BF2Fm66ehf/5p4SQtq', 5, NULL, NULL, NULL, NULL, NULL, '2025-11-18 00:53:26', NULL);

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
  MODIFY `farmer_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `fertilizers`
--
ALTER TABLE `fertilizers`
  MODIFY `fertilizer_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
  MODIFY `seed_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
