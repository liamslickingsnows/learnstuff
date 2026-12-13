-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Des 2026 pada 14.05
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `converse_store`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `converse_store`;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `converse_store`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_code` varchar(50) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(80) DEFAULT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive') DEFAULT 'active',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `product_code`, `name`, `category`, `short_description`, `description`, `price`, `status`, `created_at`, `updated_at`) VALUES
(5, 'CV01', 'Chuck Taylor All Star Hi', 'High top', 'Kanvas, Classic, dan Iconic', 'Help :3', 900000.00, 'active', '2026-12-10 15:37:05', '2026-12-10 15:37:05'),
(6, 'CV02', 'Chuck 70 Low', 'Low top', 'Minimalis, Classic, dan Iconic', '', 1090000.00, 'active', '2026-12-10 16:05:27', '2026-12-10 16:05:27'),
(7, 'CV03', 'One Star Suade', 'Low top', 'Suade, Fuzy dan Indoor', '', 1200000.00, 'active', '2026-12-10 16:11:50', '2026-12-11 04:01:20'),
(8, 'CV04', 'Run Star Hike', 'High top', 'Platform, Flashy, dan High', '', 1100000.00, 'active', '2026-12-10 16:13:58', '2026-12-10 16:13:58'),
(9, 'CV05', 'Run Star Trainer', 'Low top', 'Comfy, Daily, dan Walking', '', 1800000.00, 'active', '2026-12-10 16:17:15', '2026-12-10 16:17:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `variant_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `product_images`
--

INSERT INTO `product_images` (`id`, `variant_id`, `image_path`, `is_primary`, `sort_order`, `created_at`) VALUES
(1, 6, 'uploads/products/5/6/5a06ceb32b6787d553c554c07da94cd6.jpg', 1, 0, '2026-12-10 15:37:05'),
(2, 7, 'uploads/products/5/7/963c55e1aedc7693e691abb9d400510b.jpg', 1, 0, '2026-12-10 15:37:05'),
(3, 8, 'uploads/products/5/8/e63a63e015ad0aabc9e8af0eb696fd23.jpg', 1, 0, '2026-12-10 15:37:05'),
(4, 9, 'uploads/products/6/9/84fe7e18e212622687667355853d881d.jpg', 1, 0, '2026-12-10 16:05:27'),
(5, 10, 'uploads/products/6/10/2928fdb4e889d6d9fab5682994a71926.jpg', 1, 0, '2026-12-10 16:05:27'),
(6, 11, 'uploads/products/6/11/32d5da9cae2ed2749f4c77687b1f681c.jpg', 1, 0, '2026-12-10 16:05:27'),
(7, 12, 'uploads/products/7/12/74dd2fd81bf12c774979cda0fb13c047.jpg', 1, 0, '2026-12-10 16:11:50'),
(8, 13, 'uploads/products/7/13/4573089928c547623b1cbe6e733d120c.jpg', 1, 0, '2026-12-10 16:11:50'),
(9, 15, 'uploads/products/9/15/11c8acb91e22a6ad17788c6392989e09.jpg', 1, 0, '2026-12-10 16:17:15'),
(10, 16, 'uploads/products/9/16/c71cfb4b2026166b2decd14032f59ba7.jpg', 1, 0, '2026-12-10 16:17:15'),
(11, 14, 'uploads/products/8/14/80090e45e64b682bb4e70135e3d7d9db.jpg', 1, 0, '2026-12-10 16:18:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `color_name` varchar(80) NOT NULL,
  `color_code` varchar(20) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `color_name`, `color_code`, `stock`, `created_at`) VALUES
(6, 5, 'Black', '#242424', 67, '2026-12-10 15:37:05'),
(7, 5, 'White', '#f2f2f2', 67, '2026-12-10 15:37:05'),
(8, 5, 'Red', '#ed0c0c', 67, '2026-12-10 15:37:05'),
(9, 6, 'Black', '#222222', 67, '2026-12-10 16:05:27'),
(10, 6, 'White', '#fafafa', 67, '2026-12-10 16:05:27'),
(11, 6, 'Najwan', '#9e9a9a', 67, '2026-12-10 16:05:27'),
(12, 7, 'Black', '#222222', 41, '2026-12-10 16:11:50'),
(13, 7, 'Purple', '#9a18bf', 31, '2026-12-10 16:11:50'),
(14, 8, 'Black', '#222222', 20, '2026-12-10 16:13:58'),
(15, 9, 'White', '#f5f5f5', 30, '2026-12-10 16:17:15'),
(16, 9, 'Black', '#222222', 20, '2026-12-10 16:17:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$wQKodjpRKZZBIKDAWRHeDeN4Zd3DVE2.PwKDQ.sltlwG.xQQpr73O', 'Administrator Website', '2026-12-10 06:22:53');

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `customer_name` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` text NOT NULL,
  `province` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(20) NOT NULL,
  `payment_method` varchar(30) NOT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'paid',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Struktur dari tabel `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `color_name` varchar(80) NOT NULL,
  `size` varchar(20) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_code` (`product_code`);

--
-- Indeks untuk tabel `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_image_variant` (`variant_id`);

--
-- Indeks untuk tabel `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_product_color` (`product_id`,`color_name`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`);

--
-- Indeks untuk tabel `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_transaction_item_transaction` (`transaction_id`),
  ADD KEY `fk_transaction_item_product` (`product_id`),
  ADD KEY `fk_transaction_item_variant` (`variant_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT untuk tabel `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_image_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_variant_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `fk_transaction_item_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_transaction_item_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_transaction_item_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
