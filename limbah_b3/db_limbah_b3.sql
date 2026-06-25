-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Jun 2026 pada 23.36
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_limbah_b3`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kemasan`
--

CREATE TABLE `kemasan` (
  `kode_kemasan` varchar(50) NOT NULL,
  `jenis_limbah` varchar(100) NOT NULL,
  `asal_b3` varchar(255) NOT NULL,
  `jenis_kemasan` varchar(50) NOT NULL,
  `lokasi_penyimpanan` varchar(100) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `no_transmital` varchar(100) DEFAULT NULL,
  `berat_ton` decimal(10,3) DEFAULT 0.000,
  `status` enum('Belum Penuh','Penuh','Keluar') DEFAULT 'Belum Penuh',
  `diinput_oleh` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `waktu_keluar` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kemasan`
--

INSERT INTO `kemasan` (`kode_kemasan`, `jenis_limbah`, `asal_b3`, `jenis_kemasan`, `lokasi_penyimpanan`, `tanggal_masuk`, `no_transmital`, `berat_ton`, `status`, `diinput_oleh`, `created_at`, `waktu_keluar`) VALUES
('B3-20260616-152549', 'oli bekas', 'maintenance', 'Drum Metal', NULL, NULL, NULL, 0.180, 'Keluar', NULL, '2026-06-16 13:25:49', '2026-06-16 21:32:34'),
('B3-20260616-154457', 'Majun Terkontaminasi', 'Area Maintenance, Area Produksi', 'Drum Metal', 'TPS B3 Blok B', NULL, NULL, 0.300, 'Keluar', NULL, '2026-06-16 13:44:57', '2026-06-16 21:48:26'),
('B3-20260617-224150', 'Oli Bekas', 'Area Produksi', 'Drum Metal', 'TPS B3 Blok A', NULL, NULL, 0.180, 'Penuh', NULL, '2026-06-17 20:41:50', NULL),
('B3-20260617-224250', 'Majun Terkontaminasi', 'Area Utility', 'Drum Metal', 'TPS B3 Blok B', NULL, NULL, 0.125, 'Penuh', NULL, '2026-06-17 20:42:50', NULL),
('B3-20260617-224356', 'Majun Terkontaminasi', 'Area Maintenance, Area Gudang', 'Drum Metal', 'TPS B3 Blok B', NULL, NULL, 0.140, 'Penuh', NULL, '2026-06-17 20:43:56', NULL),
('B3-20260617-224618', 'Lampu TL Bekas', 'Area Produksi', 'Drum Metal', 'TPS B3 Blok C', NULL, NULL, 0.045, 'Penuh', NULL, '2026-06-17 20:46:18', NULL),
('B3-20260617-232722', 'Filter Bekas', 'Area Produksi', 'Drum Metal', 'TPS B3 Blok A', NULL, NULL, 0.115, 'Penuh', NULL, '2026-06-17 21:27:22', NULL),
('B3-20260617-232949', 'Aki Bekas', 'Area Produksi', 'Drum Plastik', 'TPS B3 Blok B', NULL, NULL, 1.230, 'Penuh', NULL, '2026-06-17 21:29:49', NULL),
('B3-20260617-233037', 'Majun Terkontaminasi', 'Area Utility', 'Drum Metal', 'TPS B3 Blok B', NULL, NULL, 0.125, 'Penuh', NULL, '2026-06-17 21:30:37', NULL),
('B3-20260617-233539', 'Oli Bekas', 'Area Produksi', 'Jumbo Bag', 'TPS B3 Blok C', NULL, NULL, 0.180, 'Penuh', NULL, '2026-06-17 21:35:39', NULL),
('B3-20260618-234528', 'Aki Bekas', 'Area Gudang', 'Karton', 'TPS B3 Blok C', NULL, NULL, 1.210, 'Penuh', 'Administrator', '2026-06-18 21:45:28', NULL),
('B3-20260619-135250', 'Filter Bekas', 'Area Produksi', 'Drum Metal', 'TPS B3 Blok A', '2026-06-19', '2121', 0.150, 'Penuh', 'wahid', '2026-06-19 11:52:50', NULL),
('B3-20260619-141319', 'Oli Bekas', 'Area Produksi', 'Drum Metal', 'TPS B3 Blok B', '2026-06-18', '2122, 2123', 0.180, 'Penuh', 'Administrator', '2026-06-19 12:13:19', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'Administrator', '2026-06-18 10:09:38'),
(2, 'suhid', '123', 'supriadi hidayat', '2026-06-18 14:23:52'),
(3, 'adi', '202cb962ac59075b964b07152d234b70', 'wahid', '2026-06-19 11:32:54');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kemasan`
--
ALTER TABLE `kemasan`
  ADD PRIMARY KEY (`kode_kemasan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
