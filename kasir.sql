-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 19 Jan 2026 pada 07.12
-- Versi server: 8.0.30
-- Versi PHP: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kasir`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `unit_id` bigint UNSIGNED NOT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `qty` int NOT NULL,
  `harga` int NOT NULL,
  `subtotal` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_11_21_094155_create_users_table', 1),
(2, '2025_12_10_124403_create_kategoris_table', 1),
(3, '2025_12_10_124404_create_products_table', 1),
(4, '2025_12_10_124404_create_satuan_produk_table', 1),
(5, '2025_12_10_124405_create_detail_transaksis_table', 1),
(6, '2025_12_10_124405_create_transaksis_table', 1),
(7, '2025_12_10_131039_create_sessions_table', 1),
(9, '2025_12_29_074315_remove_category_from_products_table', 2),
(10, '2025_12_14_164157_create_product_units_table', 1),
(11, '2026_01_16_014920_add_stok_to_products_table', 3),
(12, '2026_01_16_024735_add_stok_to_product_units_table', 4),
(13, '2026_01_16_045757_add_unit_id_to_carts_table', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Rokok Surya 12', '2025-12-12 22:39:29', '2025-12-29 02:23:23'),
(2, 'Masako', NULL, NULL),
(3, 'Beras', NULL, '2025-12-30 05:01:37'),
(4, 'Rokok 76 Apel', '2025-12-14 10:21:51', '2025-12-14 10:21:51'),
(5, 'Royco', '2025-12-20 07:15:20', '2025-12-20 07:15:20'),
(6, 'Rokok 76 Mangga', '2025-12-29 01:22:41', '2025-12-29 01:22:41'),
(7, 'Gula', '2025-12-29 01:51:13', '2025-12-30 05:09:02'),
(8, 'Kopi Satu Satu', '2025-12-29 02:04:50', '2025-12-29 02:04:50'),
(9, 'Kopi Luwak Hitam', '2025-12-29 02:10:37', '2025-12-29 02:10:37'),
(10, 'Rokok Sampoerna Mild 16', '2025-12-29 02:22:27', '2025-12-29 02:22:27'),
(11, 'Tepung Sajiku', '2025-12-30 05:43:37', '2025-12-30 05:43:37'),
(12, 'Susu Indomilk Coklat Botol', '2025-12-30 06:00:21', '2025-12-30 06:00:21'),
(13, 'Rokok Gudang Garam Filter', '2025-12-30 14:15:48', '2025-12-30 14:15:48'),
(14, 'Rokok Gudang Garam Surya', '2025-12-30 14:15:48', '2025-12-30 14:15:48'),
(15, 'Rokok Djarum Super', '2025-12-30 14:15:48', '2025-12-30 14:15:48'),
(16, 'Rokok Djarum Black', '2025-12-30 14:15:48', '2025-12-30 14:15:48'),
(17, 'Rokok Marlboro Merah', '2025-12-30 14:15:48', '2025-12-30 14:15:48'),
(18, 'Rokok Marlboro Filter Hitam', '2025-12-30 14:15:48', '2025-12-30 14:15:48'),
(19, 'Rokok Sampoerna Mild 12', '2025-12-30 14:15:48', '2026-01-09 03:48:04'),
(20, 'Rokok LA Bold', '2025-12-30 14:15:48', '2025-12-30 14:15:48'),
(21, 'Aqua Botol 600ml', '2025-12-30 14:27:31', '2025-12-30 14:27:31'),
(22, 'Aqua Gelas', '2025-12-30 14:27:31', '2025-12-30 14:27:31'),
(23, 'Teh Pucuk Harum', '2025-12-30 14:27:31', '2025-12-30 14:27:31'),
(24, 'Teh Botol Sosro', '2025-12-30 14:27:31', '2025-12-30 14:27:31'),
(25, 'Yakult', '2025-12-30 14:27:31', '2025-12-30 14:27:31'),
(26, 'Coca Cola Kaleng', '2025-12-30 14:27:31', '2025-12-30 14:27:31'),
(27, 'Sprite Botol', '2025-12-30 14:27:31', '2025-12-30 14:27:31'),
(28, 'Fanta Strawberry', '2025-12-30 14:27:31', '2025-12-30 14:27:31'),
(29, 'Power F', '2026-01-06 17:46:02', '2026-01-06 17:46:02'),
(30, 'IndoMie Goreng', '2026-01-16 06:16:25', '2026-01-16 06:16:25'),
(31, 'IndoMie Aceh', '2026-01-16 06:18:37', '2026-01-16 06:18:37'),
(32, 'Aqua Botol 300 ml', '2026-01-17 21:50:42', '2026-01-17 21:50:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_units`
--

CREATE TABLE `product_units` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `satuan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `product_units`
--

INSERT INTO `product_units` (`id`, `product_id`, `satuan`, `harga`, `stok`, `created_at`, `updated_at`) VALUES
(3, 3, 'kg', 10000, 83, NULL, '2026-01-18 00:05:40'),
(4, 4, 'pcs', 15000, 997, '2025-12-14 10:21:51', '2026-01-18 05:37:21'),
(5, 4, 'pack', 130000, 900, '2025-12-14 10:21:51', '2026-01-16 06:20:46'),
(7, 6, 'pcs', 14500, 1993, '2025-12-29 01:41:59', '2026-01-18 06:17:57'),
(8, 6, 'pack', 140000, 70, '2025-12-29 01:50:18', '2026-01-16 06:21:11'),
(15, 10, 'PCS', 34000, 0, '2025-12-29 02:22:27', '2025-12-30 05:12:05'),
(22, 3, 'sak', 111000, 80, '2025-12-30 05:01:37', '2026-01-16 07:20:52'),
(23, 2, 'pcs', 500, 800, '2025-12-30 05:02:19', '2026-01-18 23:47:47'),
(24, 8, 'pcs', 1000, 84, '2025-12-30 05:02:48', '2026-01-18 06:34:02'),
(25, 9, 'pcs', 750, 998, '2025-12-30 05:02:59', '2026-01-18 05:37:21'),
(26, 7, 'Kg', 9000, 997, '2025-12-30 05:09:02', '2026-01-18 06:17:57'),
(27, 7, 'dos', 165000, 5, '2025-12-30 05:09:02', '2026-01-16 06:21:27'),
(28, 7, 'sak', 225000, 12, '2025-12-30 05:09:02', '2026-01-16 06:21:27'),
(29, 10, 'PACK', 335000, 0, '2025-12-30 05:12:05', '2025-12-30 05:12:05'),
(31, 11, 'pcs', 1500, 0, '2025-12-30 05:43:37', '2026-01-09 03:46:41'),
(35, 13, 'PCS', 28000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(36, 13, 'PACK', 270000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(37, 14, 'PCS', 25000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(38, 14, 'PACK', 240000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(39, 15, 'PCS', 26000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(40, 15, 'PACK', 250000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(41, 16, 'PCS', 30000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(42, 16, 'PACK', 290000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(43, 17, 'PCS', 32000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(44, 17, 'PACK', 310000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(45, 18, 'PCS', 34000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(46, 18, 'PACK', 330000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(47, 19, 'PCS', 34000, 0, '2025-12-30 14:16:27', '2026-01-09 03:48:04'),
(48, 19, 'PACK', 330000, 0, '2025-12-30 14:16:27', '2026-01-09 03:48:04'),
(49, 20, 'PCS', 28000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(50, 20, 'PACK', 270000, 0, '2025-12-30 14:16:27', '2025-12-30 14:16:27'),
(51, 21, 'PCS', 4000, 0, '2025-12-30 14:27:48', '2025-12-30 14:27:48'),
(52, 21, 'DOS', 48000, 0, '2025-12-30 14:27:48', '2025-12-30 14:27:48'),
(53, 22, 'PCS', 1000, 0, '2025-12-30 14:27:48', '2025-12-30 14:27:48'),
(54, 22, 'DOS', 48000, 0, '2025-12-30 14:27:48', '2025-12-30 14:27:48'),
(55, 23, 'PCS', 5000, 0, '2025-12-30 14:27:48', '2025-12-30 14:27:48'),
(56, 23, 'DOS', 58000, 0, '2025-12-30 14:27:48', '2025-12-30 14:27:48'),
(57, 24, 'PCS', 6000, 0, '2025-12-30 14:27:48', '2025-12-30 14:27:48'),
(58, 24, 'DOS', 70000, 0, '2025-12-30 14:27:48', '2025-12-30 14:27:48'),
(59, 25, 'PCS', 3000, 55, '2025-12-30 14:27:48', '2026-01-17 22:13:33'),
(60, 25, 'PACK', 20000, 45, '2025-12-30 14:27:48', '2026-01-17 22:13:33'),
(61, 26, 'PCS', 7000, 80, '2025-12-30 14:27:48', '2026-01-17 22:09:33'),
(62, 26, 'DOS', 80000, 77, '2025-12-30 14:27:48', '2026-01-17 22:09:33'),
(63, 27, 'PCS', 6000, 66, '2025-12-30 14:27:48', '2026-01-17 22:09:16'),
(64, 27, 'DOS', 70000, 34, '2025-12-30 14:27:48', '2026-01-17 22:09:16'),
(65, 28, 'PCS', 6000, 800, '2025-12-30 14:27:48', '2026-01-16 19:51:03'),
(66, 28, 'DOS', 70000, 79, '2025-12-30 14:27:48', '2026-01-16 19:51:03'),
(67, 29, 'pcs', 750, 7991, '2026-01-06 17:46:02', '2026-01-17 23:02:31'),
(68, 29, 'dos', 19000, 400, '2026-01-06 17:46:02', '2026-01-16 19:50:47'),
(70, 5, 'pcs', 750, 1997, '2026-01-09 03:44:16', '2026-01-18 05:37:21'),
(71, 5, 'renteng', 7000, 800, '2026-01-09 03:44:42', '2026-01-16 06:20:59'),
(72, 2, 'renteng', 6000, 86, '2026-01-09 03:45:16', '2026-01-17 21:49:05'),
(73, 2, 'pack', 13500, 50, '2026-01-09 03:45:16', '2026-01-16 06:20:21'),
(74, 8, 'renteng', 11000, 68, '2026-01-09 03:45:53', '2026-01-18 06:34:02'),
(75, 8, 'dos', 63000, 12, '2026-01-09 03:45:53', '2026-01-16 19:50:14'),
(76, 9, 'renteng', 9000, 77, '2026-01-09 03:46:15', '2026-01-18 05:25:03'),
(77, 9, 'dos', 70000, 14, '2026-01-09 03:46:15', '2026-01-16 19:50:32'),
(78, 11, 'renteng', 12000, 0, '2026-01-09 03:46:41', '2026-01-09 03:46:41'),
(79, 11, 'dos', 35000, 0, '2026-01-09 03:46:41', '2026-01-09 03:46:41'),
(80, 12, 'pcs', 3500, 0, '2026-01-09 03:47:17', '2026-01-09 03:47:17'),
(81, 12, 'dos', 142000, 0, '2026-01-09 03:47:17', '2026-01-09 03:47:17'),
(82, 30, 'pcs', 24000, 50, '2026-01-16 06:16:25', '2026-01-16 06:19:20'),
(83, 30, 'DOS', 2000, 20, '2026-01-16 06:16:25', '2026-01-16 06:19:20'),
(84, 31, 'pcs', 2750, 80, '2026-01-16 06:18:37', '2026-01-16 06:18:37'),
(85, 31, 'DOS', 26000, 15, '2026-01-16 06:18:37', '2026-01-16 06:18:37'),
(92, 1, 'pcs', 40000, 449, '2026-01-16 06:57:43', '2026-01-18 19:29:35'),
(93, 1, 'PACK', 400000, 44, '2026-01-16 06:57:43', '2026-01-18 19:29:35'),
(94, 32, 'pcs', 2400, 17, '2026-01-17 21:50:42', '2026-01-17 21:50:57'),
(95, 32, 'DOS', 220000, 7, '2026-01-17 21:50:42', '2026-01-17 21:50:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `total` int NOT NULL,
  `bayar` int NOT NULL,
  `kembalian` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `total`, `bayar`, `kembalian`, `created_at`) VALUES
(1, 1, 255000, 300000, 45000, '2025-12-20 17:33:09'),
(2, 1, 263000, 300000, 37000, '2025-12-20 17:49:11'),
(3, 1, 250000, 260000, 10000, '2025-12-20 17:54:54'),
(4, 1, 390000, 400000, 10000, '2025-12-29 04:11:47'),
(5, 1, 1310000, 1350000, 40000, '2025-12-29 04:19:21'),
(6, 1, 1600000, 1600000, 0, '2025-12-30 11:38:03'),
(7, 1, 1470000, 1500000, 30000, '2025-12-30 14:19:46'),
(8, 1, 400000, 400000, 0, '2025-12-30 14:35:16'),
(9, 1, 400000, 400000, 0, '2025-12-30 14:41:15'),
(10, 1, 352000, 355000, 3000, '2025-12-30 14:41:55'),
(11, 1, 72000, 80000, 8000, '2026-01-07 00:46:33'),
(12, 1, 3796250, 3800000, 3750, '2026-01-09 11:26:07'),
(13, 1, 623000, 650000, 27000, '2026-01-09 11:46:30'),
(14, 1, 539000, 550000, 11000, '2026-01-14 03:16:59'),
(15, 1, 110000, 110000, 0, '2026-01-14 09:15:09'),
(16, 1, 1310000, 1310000, 0, '2026-01-14 10:23:30'),
(17, 1, 287500, 300000, 12500, '2026-01-14 10:33:22'),
(18, 1, 540000, 550000, 10000, '2026-01-14 10:45:21'),
(19, 1, 257500, 270000, 12500, '2026-01-14 10:47:52'),
(20, 1, 21000, 21000, 0, '2026-01-14 10:49:22'),
(21, 1, 200000, 200000, 0, '2026-01-14 11:02:12'),
(22, 1, 516000, 520000, 4000, '2026-01-15 03:35:31'),
(23, 1, 96000, 100000, 4000, '2026-01-15 04:31:27'),
(24, 1, 230000, 250000, 20000, '2026-01-16 03:26:41'),
(25, 1, 470000, 500000, 30000, '2026-01-16 03:41:34'),
(26, 1, 810000, 820000, 10000, '2026-01-16 03:49:05'),
(27, 1, 1064000, 1100000, 36000, '2026-01-16 03:56:25'),
(28, 1, 762000, 780000, 18000, '2026-01-16 04:09:14'),
(29, 1, 690000, 700000, 10000, '2026-01-16 04:17:55'),
(30, 1, 1840000, 1900000, 60000, '2026-01-16 05:10:27'),
(31, 1, 48000, 50000, 2000, '2026-01-16 05:11:07'),
(32, 1, 460000, 480000, 20000, '2026-01-16 05:16:27'),
(33, 1, 1001500, 1002000, 500, '2026-01-16 11:47:26'),
(34, 1, 12500, 15000, 2500, '2026-01-16 11:48:11'),
(35, 1, 920000, 1000000, 80000, '2026-01-16 12:00:13'),
(36, 1, 140000, 150000, 10000, '2026-01-16 12:00:46'),
(37, 1, 230000, 250000, 20000, '2026-01-16 12:18:35'),
(38, 1, 96000, 100000, 4000, '2026-01-16 12:23:20'),
(39, 1, 920000, 950000, 30000, '2026-01-16 12:33:29'),
(40, 1, 48000, 50000, 2000, '2026-01-16 12:33:47'),
(41, 1, 461500, 462000, 500, '2026-01-16 13:21:49'),
(42, 1, 21000, 22000, 1000, '2026-01-16 13:30:50'),
(43, 1, 770000, 770000, 0, '2026-01-16 14:36:18'),
(44, 1, 2400000, 2400000, 0, '2026-01-16 14:36:52'),
(45, 1, 480000, 500000, 20000, '2026-01-16 14:37:58'),
(46, 1, 480000, 480000, 0, '2026-01-16 14:46:15'),
(47, 1, 125000, 150000, 25000, '2026-01-16 14:47:06'),
(48, 1, 50000, 50000, 0, '2026-01-16 14:51:14'),
(49, 1, 480000, 480000, 0, '2026-01-16 14:56:38'),
(50, 1, 125000, 150000, 25000, '2026-01-16 15:23:31'),
(51, 1, 960000, 1000000, 40000, '2026-01-17 02:47:43'),
(52, 1, 99500, 100000, 500, '2026-01-17 15:52:52'),
(53, 1, 125000, 125000, 0, '2026-01-17 16:13:56'),
(54, 1, 2559000, 2600000, 41000, '2026-01-18 04:49:05'),
(55, 1, 756750, 760000, 3250, '2026-01-18 06:02:31'),
(56, 1, 170000, 170000, 0, '2026-01-18 07:05:40'),
(57, 1, 267000, 300000, 33000, '2026-01-18 12:25:03'),
(58, 1, 121250, 122000, 750, '2026-01-18 12:37:21'),
(59, 1, 131000, 131000, 0, '2026-01-18 13:17:57'),
(60, 1, 28000, 30000, 2000, '2026-01-18 13:34:02'),
(61, 1, 440000, 450000, 10000, '2026-01-19 02:29:35'),
(62, 1, 500, 1000, 500, '2026-01-19 06:47:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaction_details`
--

CREATE TABLE `transaction_details` (
  `id` bigint UNSIGNED NOT NULL,
  `transaction_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `harga` int NOT NULL,
  `qty` int NOT NULL,
  `subtotal` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `transaction_details`
--

INSERT INTO `transaction_details` (`id`, `transaction_id`, `product_id`, `satuan`, `harga`, `qty`, `subtotal`) VALUES
(1, 1, 1, 'pack', 250000, 1, 250000),
(2, 1, 2, 'renteng', 5000, 1, 5000),
(3, 2, 4, 'pack', 130000, 1, 130000),
(4, 2, 5, 'renteng', 7000, 19, 133000),
(5, 3, 1, 'pack', 250000, 1, 250000),
(6, 4, 4, 'pack', 130000, 3, 390000),
(7, 5, 1, 'pack', 250000, 5, 1250000),
(8, 5, 3, 'pcs', 12000, 5, 60000),
(9, 6, 1, 'pack', 250000, 4, 1000000),
(10, 6, 4, 'pack', 130000, 2, 260000),
(11, 6, 10, 'pcs', 34000, 10, 340000),
(12, 7, 17, 'pack', 310000, 3, 930000),
(13, 7, 20, 'pack', 270000, 2, 540000),
(14, 8, 25, 'pack', 20000, 6, 120000),
(15, 9, 25, 'pack', 20000, 6, 120000),
(16, 9, 27, 'DOS', 70000, 2, 140000),
(17, 9, 28, 'DOS', 70000, 2, 140000),
(18, 10, 22, 'DOS', 48000, 4, 192000),
(19, 10, 26, 'DOS', 80000, 2, 160000),
(20, 11, 18, 'PCS', 34000, 1, 34000),
(21, 11, 29, 'dos', 19000, 2, 38000),
(22, 12, 11, 'RENTENG', 15000, 2, 30000),
(23, 12, 1, 'PACK', 230000, 13, 2990000),
(24, 12, 1, 'pcs', 24000, 2, 48000),
(25, 12, 2, 'pcs', 500, 3, 1500),
(26, 12, 6, 'pcs', 14500, 1, 14500),
(27, 12, 4, 'pack', 130000, 1, 130000),
(28, 12, 3, 'kg', 12000, 4, 48000),
(29, 12, 7, 'Kg', 9000, 1, 9000),
(30, 12, 11, 'pcs', 1500, 1, 1500),
(31, 12, 5, 'pcs', 750, 1, 750),
(32, 12, 8, 'renteng', 11000, 1, 11000),
(33, 12, 15, 'PACK', 250000, 1, 250000),
(34, 12, 21, 'DOS', 48000, 4, 192000),
(35, 12, 28, 'DOS', 70000, 1, 70000),
(36, 13, 7, 'dos', 165000, 1, 165000),
(37, 13, 8, 'dos', 63000, 1, 63000),
(38, 13, 10, 'PACK', 335000, 1, 335000),
(39, 13, 11, 'renteng', 12000, 5, 60000),
(40, 14, 1, 'PACK', 230000, 2, 460000),
(41, 14, 29, 'pcs', 750, 4, 3000),
(42, 14, 29, 'dos', 19000, 4, 76000),
(43, 15, 29, 'dos', 19000, 2, 38000),
(44, 15, 1, 'pcs', 24000, 3, 72000),
(45, 16, 15, 'PACK', 250000, 2, 500000),
(46, 16, 13, 'PACK', 270000, 3, 810000),
(47, 17, 3, 'sak', 110000, 2, 220000),
(48, 17, 2, 'pack', 13500, 5, 67500),
(49, 18, 13, 'PACK', 270000, 2, 540000),
(50, 19, 2, 'pcs', 500, 1, 500),
(51, 19, 4, 'pcs', 15000, 1, 15000),
(52, 19, 3, 'kg', 12000, 1, 12000),
(53, 19, 1, 'PACK', 230000, 1, 230000),
(54, 20, 3, 'kg', 12000, 1, 12000),
(55, 20, 7, 'Kg', 9000, 1, 9000),
(56, 21, 25, 'PACK', 20000, 2, 40000),
(57, 21, 26, 'DOS', 80000, 2, 160000),
(58, 22, 5, 'renteng', 7000, 8, 56000),
(59, 22, 1, 'PACK', 230000, 2, 460000),
(60, 23, 1, 'pcs', 24000, 4, 96000),
(61, 24, 1, 'PACK', 230000, 1, 230000),
(62, 25, 1, 'PACK', 230000, 1, 230000),
(63, 25, 1, 'pcs', 24000, 10, 240000),
(64, 26, 1, 'PACK', 230000, 3, 690000),
(65, 26, 1, 'pcs', 24000, 5, 120000),
(66, 27, 1, 'PACK', 230000, 4, 920000),
(67, 27, 1, 'pcs', 24000, 6, 144000),
(68, 28, 1, 'pcs', 24000, 3, 72000),
(69, 28, 1, 'PACK', 230000, 3, 690000),
(70, 29, 1, 'PACK', 230000, 3, 690000),
(71, 30, 1, NULL, 230000, 8, 1840000),
(72, 31, 1, NULL, 24000, 2, 48000),
(73, 32, 1, NULL, 230000, 2, 460000),
(74, 33, 1, NULL, 230000, 4, 920000),
(75, 33, 1, NULL, 24000, 3, 72000),
(76, 33, 2, NULL, 500, 3, 1500),
(77, 33, 21, NULL, 4000, 2, 8000),
(78, 34, 2, NULL, 500, 1, 500),
(79, 34, 3, NULL, 12000, 1, 12000),
(80, 35, 1, NULL, 230000, 4, 920000),
(81, 36, 15, NULL, 26000, 3, 78000),
(82, 36, 20, NULL, 28000, 2, 56000),
(83, 36, 24, NULL, 6000, 1, 6000),
(84, 37, 1, NULL, 230000, 1, 230000),
(85, 38, 1, NULL, 24000, 4, 96000),
(86, 39, 1, NULL, 230000, 4, 920000),
(87, 40, 1, NULL, 24000, 2, 48000),
(88, 41, 2, NULL, 500, 3, 1500),
(89, 41, 1, NULL, 230000, 2, 460000),
(90, 42, 5, NULL, 7000, 3, 21000),
(91, 43, 1, NULL, 25000, 2, 50000),
(92, 43, 1, NULL, 240000, 3, 720000),
(93, 44, 1, NULL, 240000, 10, 2400000),
(94, 45, 1, NULL, 240000, 2, 480000),
(95, 46, 1, NULL, 240000, 2, 480000),
(96, 47, 1, NULL, 25000, 5, 125000),
(97, 48, 1, NULL, 25000, 2, 50000),
(98, 49, 1, NULL, 240000, 2, 480000),
(99, 50, 1, NULL, 25000, 5, 125000),
(100, 51, 1, NULL, 240000, 4, 960000),
(101, 52, 2, NULL, 500, 199, 99500),
(102, 53, 1, 'pcs', 25000, 5, 125000),
(103, 54, 2, 'renteng', 6000, 14, 84000),
(104, 54, 1, 'pcs', 25000, 99, 2475000),
(105, 55, 29, 'pcs', 750, 1009, 756750),
(106, 56, 3, 'kg', 10000, 17, 170000),
(107, 57, 1, 'PACK', 240000, 1, 240000),
(108, 57, 9, 'renteng', 9000, 3, 27000),
(109, 58, 6, 'pcs', 14500, 5, 72500),
(110, 58, 5, 'pcs', 750, 3, 2250),
(111, 58, 4, 'pcs', 15000, 3, 45000),
(112, 58, 9, 'pcs', 750, 2, 1500),
(113, 59, 7, 'Kg', 9000, 3, 27000),
(114, 59, 6, 'pcs', 14500, 2, 29000),
(115, 59, 1, 'pcs', 25000, 3, 75000),
(116, 60, 8, 'renteng', 11000, 2, 22000),
(117, 60, 8, 'pcs', 1000, 6, 6000),
(118, 61, 1, 'pcs', 40000, 1, 40000),
(119, 61, 1, 'PACK', 400000, 1, 400000),
(120, 62, 2, 'pcs', 500, 1, 500);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','kasir') COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'farel', '2025-12-12 22:39:29', '$2y$12$ha9HAJdcBCCXtudjhw6Ik.NTbcRTXpI9JU9daWvuWxYxHdTyy7aLO', 'admin', 'C0bBvA0XOTpFHRNfWvqytwAceRjMRAxtzkfwzi63X7WRPcknFNlmnHjKfTN7', '2025-12-12 22:39:29', '2026-01-09 03:19:26'),
(2, 'Administrator', 'admin', NULL, '$2y$12$32.KzmkHkdNs2Hs//xTF8.m5ncEwXNET5tnZia8Y8de.pL8oUg.4S', 'admin', NULL, '2026-01-18 22:13:32', '2026-01-18 22:13:32'),
(3, 'Kasir Toko', 'kasir1', NULL, '$2y$12$Bp4tPjXFY6CdW9mi9kVae.7ML4T.I5BVd3Tlbmha5mhHOqA2xLYk2', 'kasir', NULL, '2026-01-18 22:13:33', '2026-01-18 22:13:33');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_carts_user` (`user_id`),
  ADD KEY `fk_carts_product` (`product_id`),
  ADD KEY `carts_unit_id_foreign` (`unit_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `product_units`
--
ALTER TABLE `product_units`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_units_product` (`product_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_transactions_user` (`user_id`);

--
-- Indeks untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_transaction_details_transaction` (`transaction_id`),
  ADD KEY `fk_transaction_details_product` (`product_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `product_units`
--
ALTER TABLE `product_units`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT untuk tabel `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `product_units` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_carts_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `product_units`
--
ALTER TABLE `product_units`
  ADD CONSTRAINT `fk_product_units_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transactions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD CONSTRAINT `fk_transaction_details_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `fk_transaction_details_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
