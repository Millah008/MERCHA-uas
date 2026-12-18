-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Des 2026 pada 23.07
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
-- Database: `merchadb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota_grup`
--

CREATE TABLE `anggota_grup` (
  `id` int(11) NOT NULL,
  `grup_id` int(11) NOT NULL,
  `nama_idol` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota_grup`
--

INSERT INTO `anggota_grup` (`id`, `grup_id`, `nama_idol`) VALUES
(1, 2, 'Yang Jungwon'),
(2, 2, 'Park Jong-seong'),
(3, 2, 'Sim Jaeyun'),
(4, 2, 'KIm Sunoo'),
(5, 2, 'Park Sunghoon'),
(6, 2, 'Nishimura Riki'),
(7, 6, 'Lee Wonhee'),
(8, 6, 'Noh Yunah'),
(9, 6, 'Park Minju'),
(10, 6, 'Sakai Moka'),
(11, 6, 'Hokazono Iroha');

-- --------------------------------------------------------

--
-- Struktur dari tabel `grup_idol`
--

CREATE TABLE `grup_idol` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis` enum('Grup','Soloist') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `grup_idol`
--

INSERT INTO `grup_idol` (`id`, `nama`, `jenis`) VALUES
(2, 'ENHYPEN', 'Grup'),
(3, 'Evan', 'Soloist'),
(6, 'ILLIT', 'Grup');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'Photocard'),
(2, 'Album'),
(3, 'Lightstick');

-- --------------------------------------------------------

--
-- Struktur dari tabel `koleksi`
--

CREATE TABLE `koleksi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `grup_idol_id` int(11) DEFAULT NULL,
  `anggota_grup_id` int(11) DEFAULT NULL,
  `nama_merchandise` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `foto` varchar(255) DEFAULT NULL,
  `tanggal_ditambahkan` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `koleksi`
--

INSERT INTO `koleksi` (`id`, `user_id`, `kategori_id`, `grup_idol_id`, `anggota_grup_id`, `nama_merchandise`, `deskripsi`, `jumlah`, `foto`, `tanggal_ditambahkan`) VALUES
(2, 1, 2, 2, NULL, 'THE SIN : VANISH', 'Album pertama di comeback THE SIN : VANISH', 1, '2da4aafcc9a7ee1eb867aba35966ff51.png', '2026-12-10 14:15:43'),
(3, 1, 1, NULL, 1, 'THE SIN : VANISH', 'pc jungwon', 2, '0108aa66e3bd95d189b33c225de6eb5e.jpg', '2026-12-10 14:16:36'),
(4, 1, 2, 3, NULL, 'DEATH OF ME (1st Mini Album)', 'mini album pertama evan!', 1, 'b2e5d80ba1c797aa06a3bb70ef6fe9bf.jpg', '2026-12-10 14:18:04'),
(5, 1, 1, NULL, 7, 'Collaboration', 'wonhee slai \'olai', 2, '627f9b52262fdbe7705d9f76350963e5.jpg', '2026-12-13 15:12:23'),
(6, 4, 3, 6, NULL, 'ILLIT lightstick', '', 1, 'e089350e605c818c96b36d1434767033.jpg', '2026-12-15 20:11:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('admin','collector') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `user`, `pass`, `role`) VALUES
(1, 'engene', '$2y$10$uITjorjViSEFyL3ARMJ.gOqJq2RxIimcO4HcwS2PkIte4TIl6ILQG', 'collector'),
(2, 'admin', '$2y$10$WrFUy8Ag8PIIY/iqeF46huyYeeXmRgOhMb4pC44MlvV.mcV1Yk9yC', 'admin'),
(3, 'millah', '$2y$10$8lAccH6.illlYgFL09HLEuM8N.S3Wx53mKD/alZdlzTw8xE1AQAZq', 'collector'),
(4, 'putri', '$2y$10$q0MumaabUUAFAWRrYONwc.TJyGplQRMbWocuRnxxTdIPN3wBOmRgy', 'collector');

-- --------------------------------------------------------

--
-- Struktur dari tabel `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `grup_idol_id` int(11) DEFAULT NULL,
  `anggota_grup_id` int(11) DEFAULT NULL,
  `nama_merchandise` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `tanggal_ditambahkan` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `kategori_id`, `grup_idol_id`, `anggota_grup_id`, `nama_merchandise`, `deskripsi`, `foto`, `tanggal_ditambahkan`) VALUES
(3, 1, 3, 2, NULL, 'ENHYPEN lightstick', 'wishlist tahun ini', 'ce1cf49023c0fa4aac99dfdfe77e627f.jpg', '2026-12-13 19:09:48');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggota_grup`
--
ALTER TABLE `anggota_grup`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grup_id` (`grup_id`);

--
-- Indeks untuk tabel `grup_idol`
--
ALTER TABLE `grup_idol`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `koleksi`
--
ALTER TABLE `koleksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `fk_koleksi_grup` (`grup_idol_id`),
  ADD KEY `fk_koleksi_anggota` (`anggota_grup_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user` (`user`);

--
-- Indeks untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `fk_wishlist_grup` (`grup_idol_id`),
  ADD KEY `fk_wishlist_anggota` (`anggota_grup_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggota_grup`
--
ALTER TABLE `anggota_grup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `grup_idol`
--
ALTER TABLE `grup_idol`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `koleksi`
--
ALTER TABLE `koleksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `anggota_grup`
--
ALTER TABLE `anggota_grup`
  ADD CONSTRAINT `anggota_grup_ibfk_1` FOREIGN KEY (`grup_id`) REFERENCES `grup_idol` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `koleksi`
--
ALTER TABLE `koleksi`
  ADD CONSTRAINT `fk_koleksi_anggota` FOREIGN KEY (`anggota_grup_id`) REFERENCES `anggota_grup` (`id`),
  ADD CONSTRAINT `fk_koleksi_grup` FOREIGN KEY (`grup_idol_id`) REFERENCES `grup_idol` (`id`),
  ADD CONSTRAINT `koleksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `koleksi_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);

--
-- Ketidakleluasaan untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wishlist_anggota` FOREIGN KEY (`anggota_grup_id`) REFERENCES `anggota_grup` (`id`),
  ADD CONSTRAINT `fk_wishlist_grup` FOREIGN KEY (`grup_idol_id`) REFERENCES `grup_idol` (`id`),
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;