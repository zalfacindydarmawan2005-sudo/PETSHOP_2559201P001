-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Nov 2026 pada 08.06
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
-- Database: `dbpet_shop_2559201p001`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_detail_layanan_p001`
--

CREATE TABLE `tbl_detail_layanan_p001` (
  `id_detail` varchar(4) NOT NULL,
  `id_penitipan` varchar(4) NOT NULL,
  `id_layanan` varchar(4) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tarif` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_detail_layanan_p001`
--

INSERT INTO `tbl_detail_layanan_p001` (`id_detail`, `id_penitipan`, `id_layanan`, `jumlah`, `tarif`) VALUES
('20DT', '5HWN', '5LYN', 5, 4000000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_hewan_p001`
--

CREATE TABLE `tbl_hewan_p001` (
  `id_hewan` varchar(4) NOT NULL,
  `id_pemilik` varchar(4) NOT NULL,
  `jenis` varchar(15) NOT NULL,
  `nama_hewan` varchar(15) NOT NULL,
  `ras` varchar(15) NOT NULL,
  `umur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_hewan_p001`
--

INSERT INTO `tbl_hewan_p001` (`id_hewan`, `id_pemilik`, `jenis`, `nama_hewan`, `ras`, `umur`) VALUES
('5hwn', '100', 'anjing', 'titut', 'hustky', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kandang_hewan_p001`
--

CREATE TABLE `tbl_kandang_hewan_p001` (
  `id_kandang` varchar(4) NOT NULL,
  `kode_kandang` varchar(2) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `tarif_per_hari` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_kandang_hewan_p001`
--

INSERT INTO `tbl_kandang_hewan_p001` (`id_kandang`, `kode_kandang`, `kategori`, `kapasitas`, `tarif_per_hari`) VALUES
('5KND', 'p0', 'serigala premium', 10, 3000000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_layanan_p001`
--

CREATE TABLE `tbl_layanan_p001` (
  `id_layanan` varchar(4) NOT NULL,
  `nama_layanan` enum('potong kuku,potong bulu,bersihin kutu') NOT NULL,
  `tarif` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_layanan_p001`
--

INSERT INTO `tbl_layanan_p001` (`id_layanan`, `nama_layanan`, `tarif`) VALUES
('5LYN', 'potong kuku,potong bulu,bersihin kutu', 5000000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pembayaran_p001`
--

CREATE TABLE `tbl_pembayaran_p001` (
  `id_pembayaran` varchar(4) NOT NULL,
  `id_penitipan` varchar(4) NOT NULL,
  `tgl_bayar` date NOT NULL,
  `metode` enum('bank,ewallet,qris') NOT NULL,
  `status_bayar` enum('proses,berhasil,gagal') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_pembayaran_p001`
--

INSERT INTO `tbl_pembayaran_p001` (`id_pembayaran`, `id_penitipan`, `tgl_bayar`, `metode`, `status_bayar`) VALUES
('5BYR', '5HWN', '2026-11-06', 'bank,ewallet,qris', 'proses,berhasil,gagal');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pemilik_p001`
--

CREATE TABLE `tbl_pemilik_p001` (
  `id_pemilik` varchar(4) NOT NULL,
  `nama_pemilik` varchar(25) NOT NULL,
  `no_hp` varchar(13) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_pemilik_p001`
--

INSERT INTO `tbl_pemilik_p001` (`id_pemilik`, `nama_pemilik`, `no_hp`, `alamat`) VALUES
('100', 'zalfa titut', '088287000811', 'jalan perumahan masjid atakwa  ');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_penitipan_p001`
--

CREATE TABLE `tbl_penitipan_p001` (
  `id_penitipan` varchar(4) NOT NULL,
  `id_hewan` varchar(4) NOT NULL,
  `id_kandang` varchar(4) NOT NULL,
  `id_petugas` varchar(4) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `tgl_keluar` date NOT NULL,
  `biaya_penitipan` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_penitipan_p001`
--

INSERT INTO `tbl_penitipan_p001` (`id_penitipan`, `id_hewan`, `id_kandang`, `id_petugas`, `tgl_masuk`, `tgl_keluar`, `biaya_penitipan`) VALUES
('5HWN', '5hwn', '5KND', '5PTG', '2026-11-05', '2026-11-06', 4000000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_petugas_p001`
--

CREATE TABLE `tbl_petugas_p001` (
  `id_petugas` varchar(4) NOT NULL,
  `nama_petugas` varchar(25) NOT NULL,
  `no_hp` varchar(13) NOT NULL,
  `jabatan` enum('suster hewan,potong kuku,bersihin kutu') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_petugas_p001`
--

INSERT INTO `tbl_petugas_p001` (`id_petugas`, `nama_petugas`, `no_hp`, `jabatan`) VALUES
('5PTG', 'zalfa titut', '088287000811', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_detail_layanan_p001`
--
ALTER TABLE `tbl_detail_layanan_p001`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_penitipan` (`id_penitipan`),
  ADD KEY `id_layanan` (`id_layanan`);

--
-- Indeks untuk tabel `tbl_hewan_p001`
--
ALTER TABLE `tbl_hewan_p001`
  ADD PRIMARY KEY (`id_hewan`),
  ADD KEY `id_pemilik` (`id_pemilik`),
  ADD KEY `id_hewan` (`id_hewan`);

--
-- Indeks untuk tabel `tbl_kandang_hewan_p001`
--
ALTER TABLE `tbl_kandang_hewan_p001`
  ADD PRIMARY KEY (`id_kandang`);

--
-- Indeks untuk tabel `tbl_layanan_p001`
--
ALTER TABLE `tbl_layanan_p001`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indeks untuk tabel `tbl_pembayaran_p001`
--
ALTER TABLE `tbl_pembayaran_p001`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_penitipan` (`id_penitipan`);

--
-- Indeks untuk tabel `tbl_pemilik_p001`
--
ALTER TABLE `tbl_pemilik_p001`
  ADD PRIMARY KEY (`id_pemilik`);

--
-- Indeks untuk tabel `tbl_penitipan_p001`
--
ALTER TABLE `tbl_penitipan_p001`
  ADD PRIMARY KEY (`id_penitipan`),
  ADD KEY `id_hewan` (`id_hewan`),
  ADD KEY `id_kandang` (`id_kandang`),
  ADD KEY `id_petugas` (`id_petugas`);

--
-- Indeks untuk tabel `tbl_petugas_p001`
--
ALTER TABLE `tbl_petugas_p001`
  ADD PRIMARY KEY (`id_petugas`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tbl_detail_layanan_p001`
--
ALTER TABLE `tbl_detail_layanan_p001`
  ADD CONSTRAINT `tbl_detail_layanan_p001_ibfk_1` FOREIGN KEY (`id_layanan`) REFERENCES `tbl_layanan_p001` (`id_layanan`),
  ADD CONSTRAINT `tbl_detail_layanan_p001_ibfk_2` FOREIGN KEY (`id_penitipan`) REFERENCES `tbl_penitipan_p001` (`id_penitipan`);

--
-- Ketidakleluasaan untuk tabel `tbl_hewan_p001`
--
ALTER TABLE `tbl_hewan_p001`
  ADD CONSTRAINT `tbl_hewan_p001_ibfk_1` FOREIGN KEY (`id_pemilik`) REFERENCES `tbl_pemilik_p001` (`id_pemilik`);

--
-- Ketidakleluasaan untuk tabel `tbl_pembayaran_p001`
--
ALTER TABLE `tbl_pembayaran_p001`
  ADD CONSTRAINT `tbl_pembayaran_p001_ibfk_1` FOREIGN KEY (`id_penitipan`) REFERENCES `tbl_penitipan_p001` (`id_penitipan`);

--
-- Ketidakleluasaan untuk tabel `tbl_penitipan_p001`
--
ALTER TABLE `tbl_penitipan_p001`
  ADD CONSTRAINT `tbl_penitipan_p001_ibfk_1` FOREIGN KEY (`id_hewan`) REFERENCES `tbl_hewan_p001` (`id_hewan`),
  ADD CONSTRAINT `tbl_penitipan_p001_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `tbl_petugas_p001` (`id_petugas`),
  ADD CONSTRAINT `tbl_penitipan_p001_ibfk_3` FOREIGN KEY (`id_kandang`) REFERENCES `tbl_kandang_hewan_p001` (`id_kandang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
