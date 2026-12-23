-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 05:05 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop_db`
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
(4, '2026_11_26_070113_create_products_table', 1),
(5, '2026_12_14_000000_add_catalog_fields_to_products_table', 1),
(6, '2026_12_16_000000_add_product_fields_to_san_pham_table', 1),
(7, '2026_12_22_000000_create_store_orders_table', 2),
(8, '2026_12_22_000001_add_customer_email_to_store_orders_table', 3);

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
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `category` varchar(30) DEFAULT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `description` longtext DEFAULT NULL,
  `specifications` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specifications`)),
  `colors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`colors`)),
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `exit_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `san_pham`
--

CREATE TABLE `san_pham` (
  `ma_hang_hoa` varchar(20) NOT NULL,
  `ten_hang_hoa` varchar(255) NOT NULL,
  `thong_so_ky_thuat` text DEFAULT NULL,
  `thong_tin_san_pham` text DEFAULT NULL,
  `gia_ca` decimal(15,2) NOT NULL DEFAULT 0.00,
  `so_luong_trong_kho` int(11) NOT NULL DEFAULT 0,
  `trang_thai_mau_sac` varchar(255) DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `the_loai` enum('iphone','ipad','mac','watch','tai_nghe_loa','phu_kien') NOT NULL COMMENT 'Thể loại sản phẩm',
  `ngay_nhap_hang` date DEFAULT NULL,
  `ngay_xuat_hang` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `colors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`colors`)),
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `san_pham`
--

INSERT INTO `san_pham` (`ma_hang_hoa`, `ten_hang_hoa`, `thong_so_ky_thuat`, `thong_tin_san_pham`, `gia_ca`, `so_luong_trong_kho`, `trang_thai_mau_sac`, `hinh_anh`, `the_loai`, `ngay_nhap_hang`, `ngay_xuat_hang`, `created_at`, `updated_at`, `status`, `colors`, `images`) VALUES
('PRD-000001', 'Iphone', '[]', NULL, 0.00, 0, NULL, NULL, 'iphone', '2026-12-17', '2026-12-18', '2026-12-16 01:05:09', '2026-12-16 01:05:09', 'draft', '[]', '[]'),
('PRD-000002', 'Iphone', '[{\"name\":\"Dung lượng\",\"value\":\"256GB\"},{\"name\":\"Dung lượng\",\"value\":\"256GB\"}]', '<b>dưefrgthsyjufkiyou</b>', 0.00, 0, NULL, 'http://127.0.0.1:8000/storage/products/images/RIxy7xxE7aOrv7scO7vkvaMbHsBonmgFQ5ujBD7J.png', 'iphone', '2026-12-17', '2026-12-18', '2026-12-16 01:16:55', '2026-12-20 02:09:19', 'draft', '[{\"name\":\"#5145FF\",\"hex\":\"#5145ff\",\"images\":[\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/colors\\/2VXHqKyEUVlPsmM9gDmRvvyczzyFCM70yrbKaSTz.png\"]}]', '[\"http://127.0.0.1:8000/storage/products/images/RIxy7xxE7aOrv7scO7vkvaMbHsBonmgFQ5ujBD7J.png\"]'),
('PRD-000003', 'Iphone', '[{\"name\":\"Dung lượng\",\"value\":\"256GB\"},{\"name\":\"Dung lượng\",\"value\":\"256GB\"}]', '<b>e23rw4e5rh6jt7kylu;pio</b>', 500000.00, 0, NULL, 'http://127.0.0.1:8000/storage/products/images/Wg4l5AZVCE18zLT9iYXySbFfZiuaQ7zNcqkADOPQ.png', 'iphone', '2026-12-21', '2026-12-22', '2026-12-20 20:49:09', '2026-12-20 21:01:16', 'active', '[{\"name\":\"Xanh Ng\\u1ecdc\",\"hex\":\"#5145FF\",\"images\":[\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/colors\\/59wHqtMK8TINlt89pz5dH5bznMIyLj9VdMSgvKNn.png\"]},{\"name\":\"H\\u1ed3ng\",\"hex\":\"#E1337E\",\"images\":[\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/colors\\/qJq5XSEno16RfwKFLHqovCjYr20YfEMnQsymB2XI.png\"]}]', '[\"http://127.0.0.1:8000/storage/products/images/Wg4l5AZVCE18zLT9iYXySbFfZiuaQ7zNcqkADOPQ.png\"]'),
('PRD-000004', 'ipad', '[{\"name\":\"Dung lượng\",\"value\":\"256GB\"},{\"name\":\"Dung lượng\",\"value\":\"123GB\"}]', NULL, 5000000.00, 2, NULL, 'http://127.0.0.1:8000/storage/products/images/EhJJaxznFGENSlCi5QCPhYUtIB0hGUFyvv75SPJW.png', 'ipad', '2026-12-17', '2027-01-01', '2026-12-20 21:44:38', '2026-12-22 00:23:39', 'active', '[{\"name\":\"Cam h\\u1ed3ng\",\"hex\":\"#FF47CE\",\"images\":[\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/colors\\/p4vdEbN2tZwQ9TQA8rN5Z2jM5mqq8qsPDCXh8onH.png\"]}]', '[\"http://127.0.0.1:8000/storage/products/images/EhJJaxznFGENSlCi5QCPhYUtIB0hGUFyvv75SPJW.png\"]'),
('PRD-000005', 'Iphone', '[{\"name\":\"Dung lượng\",\"value\":\"123GB\"}]', NULL, 1000000.00, 2, NULL, 'http://127.0.0.1:8000/storage/products/images/uqdXIr8RIdCwDXuglY2XXYXbZgfECDpDABCnxwQZ.png', 'iphone', '2026-12-26', '2026-12-18', '2026-12-21 00:59:44', '2026-12-22 00:23:39', 'active', '[{\"name\":\"X\\u00e1m nh\\u1ea1t\",\"hex\":\"#514F69\",\"images\":[\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/colors\\/OFilnahmBU7XnnhjPX7U8kEKb21j6OW4r9mSSam8.png\"]}]', '[\"http://127.0.0.1:8000/storage/products/images/uqdXIr8RIdCwDXuglY2XXYXbZgfECDpDABCnxwQZ.png\",\"http://127.0.0.1:8000/storage/products/images/sxfC5UMLBSw72VRAY4L6fNIpjwjqrNIVDbb5aGUf.png\"]'),
('PRD-000006', 'laravel backend', '[]', NULL, 0.00, 0, NULL, NULL, 'tai_nghe_loa', NULL, NULL, '2026-12-21 01:13:30', '2026-12-21 01:50:58', 'active', '[]', '[]'),
('PRD-000007', 'tai nghe', '[]', NULL, 5000000.00, 0, NULL, NULL, 'tai_nghe_loa', '2026-12-26', '2026-12-23', '2026-12-21 07:25:34', '2026-12-21 07:25:34', 'active', '[{\"name\":\"M\\u00e0u 1\",\"hex\":\"#5145FF\",\"images\":[\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/colors\\/CdwfeOm0E2Ojh0qVNkVjgXHon8qu5IaVi4vgU22d.png\"]},{\"name\":\"M\\u00e0u 2\",\"hex\":\"#5145FF\",\"images\":[\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/colors\\/VuomYcu3BCBQu6dR6tUZYYUoK67ECrZ7cJWAPypo.png\"]}]', '[]');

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

-- --------------------------------------------------------

--
-- Table structure for table `store_orders`
--

CREATE TABLE `store_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `request_id` char(36) NOT NULL,
  `request_payload` text NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(11) NOT NULL,
  `delivery_method` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `coupon_code` varchar(20) DEFAULT NULL,
  `items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`items`)),
  `subtotal` decimal(18,2) NOT NULL,
  `discount` decimal(18,2) NOT NULL,
  `total` decimal(18,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `store_orders`
--

INSERT INTO `store_orders` (`id`, `request_id`, `request_payload`, `customer_name`, `customer_phone`, `delivery_method`, `address`, `city`, `note`, `coupon_code`, `items`, `subtotal`, `discount`, `total`, `status`, `created_at`, `updated_at`, `customer_email`) VALUES
(1, 'e03ffd26-d58f-4af6-872e-fd4fd6bbba91', '{\"request_id\":\"e03ffd26-d58f-4af6-872e-fd4fd6bbba91\",\"customer_name\":\"Arcadia MEME\",\"customer_phone\":\"0987654321\",\"delivery_method\":\"delivery\",\"address\":\"307, khu 1 chung cư Trần Văn Kiểu\",\"city\":\"Thành phố Hồ Chí Minh\",\"note\":null,\"coupon_code\":null,\"items\":[{\"product_id\":\"PRD-000005\",\"quantity\":2,\"storage\":\"123GB\",\"color\":\"Xám nhạt\",\"unit_price\":1000000},{\"product_id\":\"PRD-000004\",\"quantity\":1,\"storage\":\"256GB\",\"color\":\"Cam hồng\",\"unit_price\":5000000}]}', 'Arcadia MEME', '0987654321', 'delivery', '307, khu 1 chung cư Trần Văn Kiểu', 'Thành phố Hồ Chí Minh', NULL, NULL, '[{\"product_id\":\"PRD-000005\",\"name\":\"Iphone\",\"unit_price\":1000000,\"quantity\":2,\"storage\":\"123GB\",\"color\":\"Xám nhạt\"},{\"product_id\":\"PRD-000004\",\"name\":\"ipad\",\"unit_price\":5000000,\"quantity\":1,\"storage\":\"256GB\",\"color\":\"Cam hồng\"}]', 7000000.00, 0.00, 7000000.00, 'pending', '2026-12-22 00:23:39', '2026-12-22 00:23:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `the_loai`
--

CREATE TABLE `the_loai` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `the_loai`
--

INSERT INTO `the_loai` (`id`, `slug`, `name`, `created_at`, `updated_at`) VALUES
(1, 'iphone', 'Iphone', NULL, NULL),
(2, 'ipad', 'Ipad', NULL, NULL),
(3, 'mac', 'Mac', NULL, NULL),
(4, 'watch', 'Watch', NULL, NULL),
(5, 'tai_nghe_loa', 'Tai nghe - Loa', NULL, NULL),
(6, 'phu_kien', 'Phụ kiện', NULL, NULL);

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_code_unique` (`code`),
  ADD KEY `products_category_index` (`category`);

--
-- Indexes for table `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`ma_hang_hoa`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `store_orders`
--
ALTER TABLE `store_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `store_orders_request_id_unique` (`request_id`);

--
-- Indexes for table `the_loai`
--
ALTER TABLE `the_loai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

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
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `store_orders`
--
ALTER TABLE `store_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `the_loai`
--
ALTER TABLE `the_loai`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
