-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 19, 2026 at 05:06 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `duta_outdoor_collection`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `nama`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Duta Pandu', 'duta@gmail.com', '$2y$12$MC22BRvuR9XIoahdsUz2Fu2/yTAMe0rjFgAACwl6kahxOVbW5CvbC', '2026-01-18 22:08:29', '2026-01-18 22:08:29');

-- --------------------------------------------------------

--
-- Table structure for table `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint UNSIGNED NOT NULL,
  `kategori_id` bigint UNSIGNED NOT NULL,
  `nama_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stok` int NOT NULL,
  `harga_sewa` int NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barangs`
--

INSERT INTO `barangs` (`id`, `kategori_id`, `nama_barang`, `stok`, `harga_sewa`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 1, 'kursi 1', 5, 15000, 'barang/zQo5D0eGA601IxCCGAhqQdFqRbKVAZLAaVjWl0J5.jpg', '2026-01-19 02:06:05', '2026-01-19 07:30:52'),
(2, 1, 'kursi 2', 6, 18000, 'barang/0FQwQHhWFttf3NkX62K0VTL9uYSdzpZgWdg9jQbm.jpg', '2026-01-19 02:06:35', '2026-01-19 02:06:35'),
(3, 1, 'kursi 3', 6, 21000, 'barang/p74uIiFHa4JADurnnbb8vdBiFNv2aSvbSG33XKYf.jpg', '2026-01-19 02:08:03', '2026-01-19 02:08:03'),
(4, 2, 'meja 1', 5, 20000, 'barang/TxDqVop8HE2gekLFawgi40om54dJBYF0LFN39hU0.jpg', '2026-01-19 02:08:51', '2026-01-19 02:08:51'),
(5, 2, 'meja 2', 4, 23000, 'barang/ga9Ft2vOcCEbnGuCHDF73wsg9u2lOCxuanUZM4Wm.jpg', '2026-01-19 02:10:17', '2026-01-19 02:44:59'),
(6, 2, 'meja 3', 5, 26000, 'barang/lCurOSzx5jwBLPv2K8IEQpWfoRdTwFIi56jN48t6.jpg', '2026-01-19 02:10:44', '2026-01-19 02:10:44'),
(7, 2, 'meja 4', 6, 29500, 'barang/dUDscCLYPLg3zRqZPBRujEQwjimunbz6BQOJFChJ.jpg', '2026-01-19 02:11:16', '2026-01-19 02:11:16'),
(8, 3, 'carrier 1', 4, 45000, 'barang/Bn9EgTtqe6D0TY3b6jbqS1hDYi7uX7ES4AbfUYk6.jpg', '2026-01-19 02:12:55', '2026-01-19 02:41:07'),
(9, 3, 'carrier 2', 6, 46000, 'barang/RqLWvXmBhIwWkuNdinpVk8viGkiBgl2gY2Bu2K0b.jpg', '2026-01-19 02:13:24', '2026-01-19 02:13:24'),
(10, 3, 'carrier 3', 5, 49000, 'barang/WEZyBvehK9rMzCoKYooohqEWUjMyf1XcBP7Xovxm.jpg', '2026-01-19 02:14:06', '2026-01-19 02:14:06'),
(11, 3, 'carrier 4', 3, 55000, 'barang/A9xwEpqw38rjqQN9xFhOOgmmS2TsWpme3MihZdNj.jpg', '2026-01-19 02:14:43', '2026-01-19 02:14:43'),
(12, 4, 'Tracking Pool 1', 5, 35000, 'barang/hzV1TOSlsgqJ6akM65enEEFmwWdaGILPhwYoeIV6.jpg', '2026-01-19 02:16:03', '2026-01-19 02:16:03'),
(13, 5, 'Nesting 1', 5, 16000, 'barang/gvOpCcRBjyk23ibxoL62e8fZQkOsRJ8i58HQaDRX.jpg', '2026-01-19 02:17:15', '2026-01-19 09:50:19'),
(14, 5, 'Nesting 2', 7, 17000, 'barang/iLO1UznHaP48pumSHlYvuNq0VvWKjt1TVIPfg8Oo.jpg', '2026-01-19 02:19:03', '2026-01-19 02:19:03'),
(15, 6, 'senter 1', 12, 12000, 'barang/M0CNZ5B05mk4W7Jygc5lo2CLmRe9pL22flu0H9u9.jpg', '2026-01-19 02:21:06', '2026-01-19 02:21:06'),
(16, 6, 'Senter 2', 14, 135000, 'barang/nZfkUm5R4HFxJNpdz1bk8JnTuy1R7nnIARfpYMkm.jpg', '2026-01-19 02:21:53', '2026-01-19 02:21:53'),
(17, 6, 'senter 3', 6, 14500, 'barang/w2pR51t2uBI3JMX9RR5YNiqAYDzC5qxVuyw2S0xi.jpg', '2026-01-19 02:23:08', '2026-01-19 02:23:08'),
(18, 6, 'senter 4', 7, 15000, 'barang/HPlU8H5XVusFfn8bz2hcrCsChEGm07vr50oqtYZN.jpg', '2026-01-19 02:23:38', '2026-01-19 02:23:38'),
(19, 7, 'tenda 1', 5, 40000, 'barang/6qp3OPbzzB9onasOMzcMv7eTjWjV6EWd67AXDcmH.jpg', '2026-01-19 02:25:26', '2026-01-19 02:25:26'),
(20, 7, 'tenda 2', 6, 41000, 'barang/SikH6vezmhvddxiD0TXXjxXZ2ae5XQpntxZc9BTL.jpg', '2026-01-19 02:26:02', '2026-01-19 02:52:04'),
(21, 7, 'tenda 3', 4, 46000, 'barang/1te1jrPPDHbECbOfjeIvZB9S3X5Ml6DVYfmOxqAo.jpg', '2026-01-19 02:26:35', '2026-01-19 02:26:35'),
(22, 7, 'tenda 4', 6, 38000, 'barang/upO3apC7FjxXyTOvcQRTGAsaNjtUq6LTNTbt75kv.jpg', '2026-01-19 02:28:36', '2026-01-19 02:28:36'),
(23, 8, 'Sleeping Bag 1', 5, 30000, 'barang/nL5JqKwCdU6tJ8xKoCLbbDO3RIxk1XE2F2085pEN.jpg', '2026-01-19 02:29:15', '2026-01-19 02:41:07'),
(24, 8, 'Sleeping Bag 2', 7, 34000, 'barang/mXnUPrlmiZuN49WgOyvVMRZcEnGYxMrOPLbl45jp.jpg', '2026-01-19 02:29:50', '2026-01-19 02:29:50'),
(25, 9, 'Kompor Portable 1', 6, 23000, 'barang/SEERVd822mZzNF9c2VdNMirh78yAHaX5Nazh0rkK.jpg', '2026-01-19 02:30:39', '2026-01-19 02:30:39'),
(26, 9, 'Kompor Portable 2', 6, 24500, 'barang/x1tXRsujRbK6XntbBMROjBkNPDoTbVCXxfvnYLq1.jpg', '2026-01-19 02:31:09', '2026-01-19 02:31:09');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'kursi', '2026-01-19 02:02:05', '2026-01-19 02:02:05'),
(2, 'meja', '2026-01-19 02:02:12', '2026-01-19 02:02:12'),
(3, 'carrier', '2026-01-19 02:02:18', '2026-01-19 02:02:18'),
(4, 'tracking pool', '2026-01-19 02:02:28', '2026-01-19 02:02:28'),
(5, 'nesting', '2026-01-19 02:02:34', '2026-01-19 02:02:34'),
(6, 'senter', '2026-01-19 02:02:44', '2026-01-19 02:02:44'),
(7, 'tenda', '2026-01-19 02:03:33', '2026-01-19 02:03:33'),
(8, 'sleeping bag', '2026-01-19 02:19:14', '2026-01-19 02:19:14'),
(9, 'kompor', '2026-01-19 02:19:42', '2026-01-19 02:19:42'),
(10, 'sepatu hiking', '2026-01-19 02:31:19', '2026-01-19 02:31:19');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_15_134419_create_admins_table', 1),
(5, '2025_12_15_142200_create_kategoris_table', 1),
(6, '2025_12_17_123547_create_barangs_table', 1),
(7, '2025_12_17_130843_create_persewaans_table', 1),
(8, '2025_12_17_999999_create_persewaan_details_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `persewaans`
--

CREATE TABLE `persewaans` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_penyewa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_sewa` date NOT NULL,
  `tgl_kembali` date NOT NULL,
  `lama_sewa` int NOT NULL,
  `total_harga` int NOT NULL,
  `jaminan_sewa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('disewa','kembali') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'disewa',
  `metode_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uang_bayar` int NOT NULL DEFAULT '0',
  `kembalian` int NOT NULL DEFAULT '0',
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `persewaans`
--

INSERT INTO `persewaans` (`id`, `nama_penyewa`, `no_hp`, `tgl_sewa`, `tgl_kembali`, `lama_sewa`, `total_harga`, `jaminan_sewa`, `status`, `metode_pembayaran`, `uang_bayar`, `kembalian`, `bukti_pembayaran`, `created_at`, `updated_at`) VALUES
(1, 'duta', '087764194231', '2026-01-02', '2026-01-04', 2, 150000, 'KTP', 'kembali', 'tunai', 200000, 50000, NULL, '2026-01-19 02:40:12', '2026-01-19 02:41:07'),
(2, 'ambon', '0877641942334', '2026-01-29', '2026-01-31', 2, 186000, 'SIM', 'kembali', 'non_tunai', 0, 0, 'bukti-pembayaran/aWr8hSkLLn7G4BX5k6p0AyR4ncryIUeSPZubgMw2.jpg', '2026-01-19 02:43:47', '2026-01-19 02:44:59'),
(3, 'dhani', '087764194233', '2026-01-14', '2026-01-16', 2, 82000, 'KTP', 'kembali', 'non_tunai', 0, 0, NULL, '2026-01-19 02:47:13', '2026-01-19 02:52:04'),
(5, 'bayu', '087764194233', '2026-01-19', '2026-01-21', 2, 32000, 'KTP', 'kembali', 'tunai', 40000, 8000, NULL, '2026-01-19 09:49:03', '2026-01-19 09:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `persewaan_details`
--

CREATE TABLE `persewaan_details` (
  `id` bigint UNSIGNED NOT NULL,
  `persewaan_id` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED DEFAULT NULL,
  `nama_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_sewa` int NOT NULL,
  `qty` int NOT NULL,
  `subtotal` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `persewaan_details`
--

INSERT INTO `persewaan_details` (`id`, `persewaan_id`, `barang_id`, `nama_barang`, `harga_sewa`, `qty`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 8, 'carrier 1', 45000, 1, 90000, '2026-01-19 02:40:12', '2026-01-19 02:40:12'),
(2, 1, 23, 'Sleeping Bag 1', 30000, 1, 60000, '2026-01-19 02:40:12', '2026-01-19 02:40:12'),
(3, 2, 27, 'sepatu 1', 35000, 2, 140000, '2026-01-19 02:43:47', '2026-01-19 02:43:47'),
(4, 2, 5, 'meja 2', 23000, 1, 46000, '2026-01-19 02:43:47', '2026-01-19 02:43:47'),
(5, 3, 20, 'tenda 2', 41000, 1, 82000, '2026-01-19 02:47:13', '2026-01-19 02:47:13'),
(6, 5, 13, 'Nesting 1', 16000, 1, 32000, '2026-01-19 09:49:03', '2026-01-19 09:49:03');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5IuU7d6bNmIiqqNuoM5aosqx8PWX6kA1jweXltIJ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRXZ4YVlsR05sYmt2SnJoako4ejNKZG9ZUUc5b1liOUEweE42d1czWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9iYXJhbmciO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1768833149),
('gGVA3BDQuSeRpv5dWJM4vIbNUQqx8KJKPPEMTwvX', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUVF6YVZEZTc2c1REaTRETXdoWkIwWDNNaVB1NUlTOTNuV2taZTdndCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wZXJzZXdhYW4vcml3YXlhdCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1768842036),
('oPIaPxqmrBdz5QfMLZQfkuerlMWOhuLrXEO9amCt', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWHpraVVJUnBFVDI3R2tTT3ZyNUw4a2FHNW5JNVM1OFdmZ2RGSzJaZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wZXJzZXdhYW4vcml3YXlhdCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1768816559);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2026-01-18 22:08:29', '$2y$12$TeESH42tiYnBBudOh849werc7mH4tPN1wfdIGoVg9yMnp2XjClZSm', 'gmBjQy6oKH', '2026-01-18 22:08:29', '2026-01-18 22:08:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barangs_kategori_id_foreign` (`kategori_id`);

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
-- Indexes for table `kategoris`
--
ALTER TABLE `kategoris`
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
-- Indexes for table `persewaans`
--
ALTER TABLE `persewaans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `persewaan_details`
--
ALTER TABLE `persewaan_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `persewaan_details_persewaan_id_foreign` (`persewaan_id`),
  ADD KEY `persewaan_details_barang_id_foreign` (`barang_id`);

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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `persewaans`
--
ALTER TABLE `persewaans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `persewaan_details`
--
ALTER TABLE `persewaan_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barangs`
--
ALTER TABLE `barangs`
  ADD CONSTRAINT `barangs_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `persewaan_details`
--
ALTER TABLE `persewaan_details`
  ADD CONSTRAINT `persewaan_details_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `persewaan_details_persewaan_id_foreign` FOREIGN KEY (`persewaan_id`) REFERENCES `persewaans` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
