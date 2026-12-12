-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2026 pada 15.27
-- Versi server: 10.1.37-MariaDB
-- Versi PHP: 7.3.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_mds_gorden`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `name`) VALUES
(1, 'admin', '$2y$10$aIKqIbVHVWBx3jFG/6LpKemULPBXvHJrUkageDXJQ8QzcgLwelkLO', 'Administrator');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Kawat Gorden', 'kawat-gorden'),
(2, 'Aksesoris Gorden', 'aksesoris-gorden'),
(3, 'Baut dan Skrup', 'baut-dan-skrup'),
(4, 'Kawat Paku dan Kawat Duri', 'kawat-paku-dan-kawat-duri');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gallery`
--

CREATE TABLE `gallery` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `image`, `created_at`) VALUES
(1, '', 'eecf3f6dff5bff969da5895a87591875.jpeg', '2026-12-12 03:57:13'),
(2, '', 'a9f605cbdda000dc04b5264435f1dec1.jpeg', '2026-12-12 03:57:25'),
(3, '', '72fb3e894692a9785775c3db960ad6ff.jpeg', '2026-12-12 03:57:39'),
(4, '', '07946689b70b5f04f4e6e85480aff7d2.jpeg', '2026-12-12 03:58:32'),
(5, '', 'e09231b9685f33c451ff4a18b57121e5.jpeg', '2026-12-12 03:58:40'),
(6, '', '560b42766300949bea12eace3c9d940f.jpeg', '2026-12-12 03:58:46'),
(7, '', 'bb37102ef3720230b2ec4c2ffec2cbb6.jpeg', '2026-12-12 03:58:58'),
(8, '', '8e5af355ae8fd8047ab7c9ba8cad8529.jpeg', '2026-12-12 03:59:05'),
(9, '', '49394c750389607462d8d47b6bf942c3.jpeg', '2026-12-12 03:59:13'),
(10, '', '95f553269c59c879c773b7282709a104.jpeg', '2026-12-12 03:59:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `description` text,
  `price` decimal(14,0) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `image`, `is_featured`, `created_at`) VALUES
(1, 1, 'Kawat Gorden', 'kawat-gorden-2', 'Contoh produk. Ubah nama, deskripsi, harga, dan foto melalui admin dashboard.', NULL, '81b3aa406a5725956435486d12558903.jpeg', 1, '2026-12-12 03:03:17'),
(2, 1, 'Kawat Gorden', 'kawat-gorden', 'Contoh produk. Ubah nama, deskripsi, harga, dan foto melalui admin dashboard.', NULL, '3b635507f742ecb6cb45f40b1735f440.jpeg', 0, '2026-12-12 03:03:17'),
(3, 2, 'Braket Kaki Gorden', 'braket-kaki-gorden', 'Contoh produk. Ubah nama, deskripsi, harga, dan foto melalui admin dashboard.', NULL, '3aefbe38bb52188bb4f46eac767bcb4f.jpeg', 1, '2026-12-12 03:03:17'),
(4, 2, 'Braket Pipa Gorden', 'braket-pipa-gorden', 'Contoh produk. Ubah nama, deskripsi, harga, dan foto melalui admin dashboard.', NULL, '477c74caf2688d8ad6379c2e5426005d.jpeg', 0, '2026-12-12 03:03:17'),
(5, 3, 'Skrup Gypsum', 'skrup-gypsum', 'Contoh produk. Ubah nama, deskripsi, harga, dan foto melalui admin dashboard.', NULL, 'a6af5bfff0a0a0021e50ed8fb5db6851.jpeg', 1, '2026-12-12 03:03:17'),
(6, 3, 'Baut Otomotif', 'baut-otomotif', 'Contoh produk. Ubah nama, deskripsi, harga, dan foto melalui admin dashboard.', NULL, '92bd38e68ce3feea78f827e554b5bea3.jpeg', 0, '2026-12-12 03:03:17'),
(7, 3, 'Baut Untuk Gorden', 'baut-untuk-gorden', 'Contoh produk. Ubah nama, deskripsi, harga, dan foto melalui admin dashboard.', NULL, 'c678c97c5ca79d4882959ccacb327bbc.jpeg', 1, '2026-12-12 03:03:17'),
(8, 3, 'Baut JBC', 'baut-jbc', 'Contoh produk. Ubah nama, deskripsi, harga, dan foto melalui admin dashboard.', NULL, '52a7e5d5b466aa35361fdad8b54a6aee.jpeg', 0, '2026-12-12 03:03:17'),
(11, 3, 'Baut Tutup oli', 'baut-tutup-oli', '', NULL, '2a40c7e82e8847e5c79f9986b32dd693.jpeg', 0, '2026-12-12 03:56:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `skey` varchar(50) NOT NULL,
  `svalue` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`skey`, `svalue`) VALUES
('about_text', 'MDS GORDEN adalah usaha yang bergerak di bidang produksi, perdagangan, dan pengadaan berbagai kebutuhan perlengkapan gorden, furniture, serta industri.\n\nBerfokus pada produksi kawat gorden dan penyediaan berbagai jenis aksesoris serta komponen pendukung untuk kebutuhan toko gorden, distributor, toko bangunan, industri furniture, maupun kebutuhan industri lainnya.'),
('address', 'Jalan Putra Utama Raya, Pasar Kemis, Tangerang, Banten'),
('company_name', 'MDS GORDEN'),
('description', 'Produsen dan Supplier Kawat, Aksesoris Gorden, serta Perlengkapan Industri.'),
('email', ''),
('tagline', 'Mengutamakan Kualitas dan Pelayanan'),
('whatsapp', '0838-9374-9330'),
('work_hours', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_cat` (`category_id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`skey`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
