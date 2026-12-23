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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`ma_hang_hoa`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
