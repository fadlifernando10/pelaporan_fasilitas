-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Bulan Mei 2026 pada 03.48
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
-- Database: `pelaporan_fasilitas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan`
--

CREATE TABLE `laporan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kategori` enum('Jalan Rusak','Trotoar Rusak','Lampu Jalan Mati','Drainase Tersumbat','Bangku Taman Rusak','Halte Rusak') NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Diproses','Selesai','Ditolak') DEFAULT 'Pending',
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan`
--

INSERT INTO `laporan` (`id`, `user_id`, `kategori`, `deskripsi`, `foto`, `latitude`, `longitude`, `alamat`, `status`, `tanggal`) VALUES
(1, 2, 'Jalan Rusak', 'Jalan berlubang cukup besar di depan pasar, berbahaya bagi pengendara motor.', NULL, -6.91750000, 107.61910000, 'Jl. Pasar Baru, Bandung', 'Selesai', '2024-11-01 01:00:00'),
(2, 3, 'Lampu Jalan Mati', 'Lampu jalan tidak menyala sudah 2 minggu, kawasan jadi gelap dan rawan.', NULL, -6.92000000, 107.61500000, 'Jl. Raya Utama, Bandung', 'Diproses', '2024-11-05 03:30:00'),
(3, 4, 'Drainase Tersumbat', 'Saluran air tersumbat sampah, banjir saat hujan deras.', NULL, -6.92200000, 107.61800000, 'Jl. Veteran No.12, Bandung', 'Pending', '2024-11-10 07:00:00'),
(4, 2, 'Trotoar Rusak', 'Trotoar retak dan berlubang, pejalan kaki kesulitan lewat.', NULL, -6.91800000, 107.62000000, 'Jl. Asia Afrika, Bandung', 'Pending', '2024-11-12 02:15:00'),
(5, 3, 'Bangku Taman Rusak', 'Bangku taman di alun-alun patah, tidak bisa digunakan.', NULL, -6.92100000, 107.61700000, 'Alun-Alun Kota Bandung', 'Ditolak', '2024-11-15 04:00:00'),
(6, 4, 'Halte Rusak', 'Atap halte bus bocor dan dinding retak, penumpang kehujanan.', NULL, -6.91900000, 107.61600000, 'Halte Jl. Sudirman, Bandung', 'Pending', '2024-11-18 09:45:00'),
(7, 2, 'Jalan Rusak', 'Aspal mengelupas sepanjang 20 meter, membahayakan.', NULL, -6.92300000, 107.61400000, 'Jl. Industri Blok C, Bandung', 'Diproses', '2024-11-20 00:30:00'),
(8, 3, 'Lampu Jalan Mati', '3 lampu PJU mati berurutan, jalan gelap gulita malam hari.', NULL, -6.92400000, 107.61300000, 'Jl. Gatot Subroto, Bandung', 'Pending', '2024-11-22 13:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `foto`, `created_at`) VALUES
(1, 'Administrator', 'admin@fasilitas.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, '2026-05-26 01:19:44'),
(2, 'Budi Santoso', 'budi@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', NULL, '2026-05-26 01:19:44'),
(3, 'Siti Rahayu', 'siti@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', NULL, '2026-05-26 01:19:44'),
(4, 'Ahmad Rizki', 'ahmad@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', NULL, '2026-05-26 01:19:44');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
