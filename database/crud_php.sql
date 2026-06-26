-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Jun 2026 pada 04.45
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
-- Database: `crud_php`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `no_hp` char(13) NOT NULL,
  `alamat` text NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nama`, `jurusan`, `no_hp`, `alamat`, `foto`) VALUES
(1, 'Arif Udin udin', 'Ilmu Komunikasi', '081234567891', 'Link. Maju maju', '224.jpg'),
(2, 'Udin', 'Ilmu Komunikasi', '081234567890', 'Lin. Suka Maju Mundur', 'microsoft-excel-mobile-apps-logo-free-png.webp'),
(6, 'Aisyah Putri', 'Pendidikan Agama ', '081234567890', 'Link. Suka suka', ''),
(11, 'Arif Udin', 'Ilmu Komunikasi', '081234567891', 'Link. Maju maju mundur', ''),
(12, 'Udin', 'Ilmu Komunikasi', '081234567890', 'Lin. Suka Maju Mundur', ''),
(13, 'awe', 'Ilmu Agama', '081234567890', 'Suka suka kamu saja lah Ya', ''),
(14, 'Junior', 'Komunikasi', '081234567890', 'Suka suka kamu saja lah Ya', ''),
(15, 'Putri', 'Pendidikan Agama Islam', '081234567822', 'Utara', 'avatar.png');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
