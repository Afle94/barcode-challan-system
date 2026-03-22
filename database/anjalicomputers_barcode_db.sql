-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 25, 2026 at 07:15 PM
-- Server version: 10.11.15-MariaDB-cll-lve
-- PHP Version: 8.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `anjalicomputers_barcode_db`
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
-- Table structure for table `challans`
--

CREATE TABLE `challans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `challan_no` int(11) NOT NULL,
  `date` date NOT NULL,
  `party` varchar(255) NOT NULL,
  `agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `challans`
--

INSERT INTO `challans` (`id`, `challan_no`, `date`, `party`, `agent`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-02-22', 'Deepak Kharpate', 'Suneel', '2026-02-22 02:56:13', '2026-02-22 02:56:13'),
(2, 2, '2026-02-22', 'Sameer Sharma', 'Raju', '2026-02-22 02:58:14', '2026-02-22 02:58:14');

-- --------------------------------------------------------

--
-- Table structure for table `challan_items`
--

CREATE TABLE `challan_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `challan_id` bigint(20) UNSIGNED NOT NULL,
  `batch_no` varchar(255) NOT NULL,
  `quality_no` varchar(255) NOT NULL,
  `gross_qty` decimal(10,2) NOT NULL DEFAULT 0.00,
  `w_flg_q` decimal(10,2) NOT NULL DEFAULT 0.00,
  `r_flg_q` decimal(10,2) NOT NULL DEFAULT 0.00,
  `meter` decimal(10,2) NOT NULL DEFAULT 0.00,
  `rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `mrp` decimal(10,2) NOT NULL DEFAULT 0.00,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `challan_items`
--

INSERT INTO `challan_items` (`id`, `challan_id`, `batch_no`, `quality_no`, `gross_qty`, `w_flg_q`, `r_flg_q`, `meter`, `rate`, `mrp`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 'X661793008', '4F97,922185-0005', 15.00, 0.00, 0.00, 15.00, 0.00, 0.00, NULL, '2026-02-22 02:56:13', '2026-02-22 02:56:13'),
(2, 2, 'O772302007', '4F97,922185-0005', 15.00, 0.00, 0.00, 15.00, 120.00, 0.00, NULL, '2026-02-22 02:58:14', '2026-02-24 03:35:44');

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
(4, '2026_02_16_104025_create_products_table', 2),
(5, '2026_02_16_145456_remove_shade_from_products_table', 3),
(6, '2026_02_16_151559_modify_mrp_default_in_products_table', 4),
(7, '2026_02_16_152603_modify_products_add_flag_quantities_remove_flag', 5),
(8, '2026_02_17_114728_add_gross_qty_to_products_table', 6),
(11, '2026_02_17_121150_create_challans_table', 7),
(12, '2026_02_17_121259_create_challan_items_table', 7);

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `batch_no` varchar(255) DEFAULT NULL,
  `quality_no` varchar(255) DEFAULT NULL,
  `mrp` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gross_qty` decimal(10,2) NOT NULL DEFAULT 0.00,
  `w_flg_q` decimal(10,2) NOT NULL DEFAULT 0.00,
  `r_flg_q` decimal(10,2) NOT NULL DEFAULT 0.00,
  `meter` decimal(10,2) DEFAULT NULL,
  `rate` decimal(10,2) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `batch_no`, `quality_no`, `mrp`, `gross_qty`, `w_flg_q`, `r_flg_q`, `meter`, `rate`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'Y481217007', '4F97,922185-0003', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-20 07:18:31'),
(2, 'O772302007', '4F97,922185-0005', 0.00, 15.00, 0.10, 0.10, 15.00, 0.00, 'OK', '2026-02-17 06:27:59', '2026-02-20 10:59:51'),
(3, 'Y703189005', '4F97,922185-0003', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-20 11:00:26'),
(4, 'X661793008', '4F97,922185-0005', 0.00, 15.00, 0.50, 0.50, 14.00, 0.00, 'OK', '2026-02-17 06:27:59', '2026-02-20 11:00:58'),
(5, 'Y869471005', '4F97,922185-0005', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-17 06:27:59'),
(6, 'Y869520007', '4F97,922185-0003', 0.00, 14.50, 0.00, 0.00, 14.50, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-17 06:27:59'),
(7, 'Y881571004', '4F97,922185-0003', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-17 06:27:59'),
(8, 'Y881571005', '4F97,922185-0003', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-17 06:27:59'),
(9, 'Y869468006', '4F97,922185-0005', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-17 06:27:59'),
(10, '123456', '4F97,922177-0002', 0.00, 12.00, 0.00, 0.00, 12.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-19 07:52:53'),
(11, 'O640430006', '4F97,922177-0002', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-17 06:27:59'),
(12, 'Y881571001', '4F97,922185-0003', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-17 06:27:59'),
(13, 'Y869468003', '4F97,922185-0005', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-17 06:27:59'),
(14, 'Y869520003', '4F97,922185-0003', 0.00, 15.00, 0.00, 0.00, 15.00, 0.00, NULL, '2026-02-17 06:27:59', '2026-02-17 06:27:59'),
(15, 'Y696879007', '4F97,922185-0005', 0.00, 11.20, 0.10, 0.10, 11.00, 0.00, 'OK', '2026-02-17 06:27:59', '2026-02-19 07:31:48');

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
('8EdLTbI44r2I6s0VqpKi2DBzIPFzhieHgf9RvtI0', 2, '1.187.172.17', 'Mozilla/5.0 (Linux; Android 12; V2029) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/123.0.6312.118 Mobile Safari/537.36 VivoBrowser/15.1.0.3', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSDQ3aVR2cHZyZGd1S0JHN210bmxnTE9KTVNoTFNvT0prbnc4TGQxSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHBzOi8vYmFyY29kZS5hbmphbGljb21wdXRlcnMuY29tL2NoYWxsYW4tbGlzdCI7czo1OiJyb3V0ZSI7czoxMzoiY2hhbGxhbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1771923945),
('bvdAkhNv31NycGlha0hsXlNAy8GtB9ngS3hjrNy6', NULL, '167.99.88.94', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2VnVDlYelRTMldzY2lBcEtYQldOWDdJVlZoODEzckRtNVVDTkduTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHBzOi8vd3d3LmJhcmNvZGUuYW5qYWxpY29tcHV0ZXJzLmNvbSI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771948581),
('c8N2Jek6UqhPSrczSJ7Wr1yBZ8mafIUuhFpylmzC', NULL, '74.7.242.43', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNjhyeW1vU0ZCMWtFNmFNUzUzYzZHRmdkVVhodjV2RUJ2V2pwdGs2SSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vYmFyY29kZS5hbmphbGljb21wdXRlcnMuY29tIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1771926596),
('dFbyVvPW3qOBLt4F2vjevuX2s1VCfsJGCvrLFBnA', NULL, '167.99.88.94', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYkhNQUgxa0JqR0ZCdlhIWWpERndnVWNtNGxWWVExU1hzTEIwYWRQZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly93d3cuYmFyY29kZS5hbmphbGljb21wdXRlcnMuY29tIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1771948579),
('gFBuEU3LE0PGivg68MQ733LJyLmsFPVnXq4oLA0x', NULL, '74.7.241.59', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWFJsandnODZUQVlmMXJBUjc5ZUVOQ01sQ2hQVmJLQW51VUtPYVAwZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHBzOi8vd3d3LmJhcmNvZGUuYW5qYWxpY29tcHV0ZXJzLmNvbSI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771920056),
('M6dcutDoaVrjeRWnNKDx0PVKMFmA9nki0ew7EJ01', NULL, '168.144.16.73', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS0trNVlOckpUM0hWWWdTWUM1TmdPNkwzTTV5RVRvcjRSZDRaUktMMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vYmFyY29kZS5hbmphbGljb21wdXRlcnMuY29tIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772023940),
('pUaSRSU4oHelrlOIi2iyJb0BA3S0HPkPrPROpP63', NULL, '168.144.16.73', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidTI2SHBNdWlGaExVTkVEdGpXRG1LSHoydTFkU2tCbWxHbUw3MXViRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9iYXJjb2RlLmFuamFsaWNvbXB1dGVycy5jb20iO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1772023939);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Abhishek Afle', 'afleabhishek@gmail.com', NULL, '$2y$12$bKdWP9sK.l7KDdibvHnZ9egSt410Dpk/RoZ7jUvVptIMOoBkSJyO2', NULL, '2026-02-16 04:53:30', '2026-02-16 04:53:30'),
(2, 'DEEPAK KHARPATE', 'deepakkharpate@gmail.com', NULL, '$2y$12$5zdKdtCIx3a7d3nBmH3/R.xN5qs1Up0caEQOGTI/NGsyHsSrlRF2u', NULL, '2026-02-21 10:50:09', '2026-02-21 10:50:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `challans`
--
ALTER TABLE `challans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `challans_challan_no_unique` (`challan_no`);

--
-- Indexes for table `challan_items`
--
ALTER TABLE `challan_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `challan_items_challan_id_foreign` (`challan_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `challans`
--
ALTER TABLE `challans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `challan_items`
--
ALTER TABLE `challan_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `challan_items`
--
ALTER TABLE `challan_items`
  ADD CONSTRAINT `challan_items_challan_id_foreign` FOREIGN KEY (`challan_id`) REFERENCES `challans` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
