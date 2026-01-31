-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 31 Jan 2026 pada 15.51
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
-- Database: `n.perpus`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` char(10) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `alamat` varchar(150) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `tanggal_daftar` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `nama`, `alamat`, `no_hp`, `tanggal_daftar`) VALUES
('AGT-001', 'Andi Saputra', 'Jakarta', '081123456789', '2024-01-01'),
('AGT-002', 'Bella Saphira', 'Bandung', '081234567890', '2024-01-02'),
('AGT-003', 'Citra Kirana', 'Surabaya', '081345678901', '2024-01-03'),
('AGT-004', 'Dimas Anggara', 'Medan', '081456789012', '2024-01-04'),
('AGT-005', 'Eka Putri', 'Semarang', '081567890123', '2024-01-05'),
('AGT-006', 'Feri Irawan', 'Makassar', '081678901234', '2024-01-06'),
('AGT-007', 'Gita Gutawa', 'Bali', '081789012345', '2024-01-07'),
('AGT-008', 'Hadi Purnomo', 'Yogya', '081890123456', '2024-01-08'),
('AGT-009', 'Indah Permata', 'Solo', '081901234567', '2024-01-09'),
('AGT-010', 'Joni Iskandar', 'Malang', '082012345678', '2024-01-10'),
('AGT-011', 'Kartika Putri', 'Bogor', '082123456789', '2024-01-11'),
('AGT-012', 'Lukman Sardi', 'Depok', '082234567890', '2024-01-12'),
('AGT-013', 'Mawar Eva', 'Bekasi', '082345678901', '2024-01-13'),
('AGT-014', 'Niko Al Hakim', 'Tangerang', '082456789012', '2024-01-14'),
('AGT-015', 'Omar Daniel', 'Serang', '082567890123', '2024-01-15'),
('AGT-016', 'masada', 'Jakarta', '081123456789', '2026-01-16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` char(10) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `tahun_terbit` year(4) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `id_kategori` char(10) DEFAULT NULL,
  `id_penerbit` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `isbn`, `judul`, `tahun_terbit`, `stok`, `id_kategori`, `id_penerbit`) VALUES
('BUK-001', '978-602-033', 'Bumi', '2014', 5, 'KAT-001', 'PNB-001'),
('BUK-002', '978-602-291', 'Sapiens', '2011', 3, 'KAT-004', 'PNB-010'),
('BUK-003', '978-979-122', 'Laskar Pelangi', '2005', 8, 'KAT-002', 'PNB-009'),
('BUK-004', '978-602-030', 'The Cuckoos Calling', '2013', 2, 'KAT-001', 'PNB-001'),
('BUK-005', '978-602-123', 'Filosofi Teras', '2018', 10, 'KAT-010', 'PNB-006'),
('BUK-006', '978-602-032', 'Atomic Habits', '2018', 6, 'KAT-007', 'PNB-001'),
('BUK-007', '978-602-424', 'Laut Bercerita', '2017', 4, 'KAT-002', 'PNB-010'),
('BUK-008', '978-602-787', 'Dilan 1990', '2014', 9, 'KAT-002', 'PNB-005'),
('BUK-009', '978-602-038', 'Rich Dad Poor Dad', '1997', 7, 'KAT-006', 'PNB-001'),
('BUK-010', '978-979-228', 'Hujan Bulan Juni', '1994', 3, 'KAT-014', 'PNB-001'),
('BUK-011', '978-623-000', 'Java Programming', '2020', 5, 'KAT-005', 'PNB-013'),
('BUK-012', '978-979-780', 'Manusia Setengah Salmon', '2011', 6, 'KAT-009', 'PNB-005'),
('BUK-013', '978-979-224', 'Negeri 5 Menara', '2009', 4, 'KAT-002', 'PNB-001'),
('BUK-014', '978-979-229', 'Harry Potter', '1997', 5, 'KAT-001', 'PNB-001'),
('BUK-015', '978-979-794', 'Garis Waktu', '2016', 7, 'KAT-002', 'PNB-005');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku_pengarang`
--

CREATE TABLE `buku_pengarang` (
  `id_buku` char(10) NOT NULL,
  `id_pengarang` char(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku_pengarang`
--

INSERT INTO `buku_pengarang` (`id_buku`, `id_pengarang`) VALUES
('BUK-001', 'PGR-001'),
('BUK-001', 'PGR-005'),
('BUK-002', 'PGR-002'),
('BUK-003', 'PGR-003'),
('BUK-004', 'PGR-004'),
('BUK-005', 'PGR-005'),
('BUK-006', 'PGR-006'),
('BUK-007', 'PGR-007'),
('BUK-008', 'PGR-008'),
('BUK-009', 'PGR-009'),
('BUK-010', 'PGR-010'),
('BUK-011', 'PGR-011'),
('BUK-012', 'PGR-012'),
('BUK-013', 'PGR-013'),
('BUK-014', 'PGR-014'),
('BUK-015', 'PGR-015');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cabang`
--

CREATE TABLE `cabang` (
  `id_cabang` char(10) NOT NULL,
  `nama_cabang` varchar(100) DEFAULT NULL,
  `alamat` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cabang`
--

INSERT INTO `cabang` (`id_cabang`, `nama_cabang`, `alamat`) VALUES
('CAB-001', 'Pusat', 'Jl. Merdeka'),
('CAB-002', 'Barat', 'Jl. Barat'),
('CAB-003', 'Timur', 'Jl. Timur'),
('CAB-004', 'Selatan', 'Jl. Selatan'),
('CAB-005', 'Utara', 'Jl. Utara'),
('CAB-006', 'Dago', 'Bandung'),
('CAB-007', 'Malioboro', 'Yogya'),
('CAB-008', 'Simpang', 'Semarang'),
('CAB-009', 'Tunjungan', 'Surabaya'),
('CAB-010', 'Kuta', 'Bali'),
('CAB-011', 'Medan Baru', 'Medan'),
('CAB-012', 'Losari', 'Makassar'),
('CAB-013', 'Ampera', 'Palembang'),
('CAB-015', 'Manado Tua', 'Manado lama'),
('CBG-002', 'pusat', 'loksado');

-- --------------------------------------------------------

--
-- Struktur dari tabel `denda`
--

CREATE TABLE `denda` (
  `id_denda` char(10) NOT NULL,
  `id_kembali` char(10) DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `jumlah_denda` int(11) DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `denda`
--

INSERT INTO `denda` (`id_denda`, `id_kembali`, `tanggal_bayar`, `jumlah_denda`, `keterangan`) VALUES
('DND-001', 'KMB-002', '2024-06-10', 2000, 'Terlambat 1 hari'),
('DND-002', 'KMB-004', '2024-06-15', 15000, 'Terlambat 3 hari & Sobek'),
('DND-003', 'KMB-006', '2024-06-20', 50000, 'Buku Hilang'),
('DND-004', 'KMB-008', '2024-06-19', 5000, 'Buku Dicoret'),
('DND-005', 'KMB-010', '2024-06-25', 4000, 'Terlambat 2 hari'),
('DND-006', 'KMB-012', '2024-06-28', 2000, 'Terlambat 1 hari'),
('DND-007', 'KMB-013', '2024-07-02', 6000, 'Terlambat 3 hari dan buku basah'),
('DND-009', 'KMB-001', '2024-06-08', 500, 'Kelebihan tanda pensil'),
('DND-010', 'KMB-003', '2024-06-10', 1000, 'Kelebihan tanda stabilo'),
('DND-011', 'KMB-005', '2024-06-13', 2000, 'Halaman terlipat di satu buku'),
('DND-012', 'KMB-007', '2024-06-17', 500, 'Coretan ringan'),
('DND-013', 'KMB-009', '2024-06-22', 5000, 'Denda administrasi'),
('DND-014', 'KMB-011', '2024-06-25', 10000, 'Buku Hilang (Padahal tepat waktu, anomali data)'),
('DND-015', 'KMB-006', '2024-06-20', 2000, 'Tambahan denda keterlambatan'),
('DND-016', 'KMB-001', NULL, 25000, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` char(10) NOT NULL,
  `nama_kategori` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
('KAT-001', 'Fiksi Ilmiah'),
('KAT-002', 'Sastra Klasik'),
('KAT-003', 'Biografi'),
('KAT-004', 'Sejarah'),
('KAT-005', 'Teknologi'),
('KAT-006', 'Bisnis'),
('KAT-007', 'Psikologi'),
('KAT-008', 'Anak'),
('KAT-009', 'Komik'),
('KAT-010', 'Filosofi'),
('KAT-011', 'Kuliner'),
('KAT-012', 'Travel'),
('KAT-013', 'Kesehatan'),
('KAT-014', 'Puisi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` char(10) NOT NULL,
  `id_anggota` char(10) DEFAULT NULL,
  `id_petugas` char(10) DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_jatuh_tempo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_anggota`, `id_petugas`, `tanggal_pinjam`, `tanggal_jatuh_tempo`) VALUES
('PJM-001', 'AGT-001', 'PTG-001', '2024-06-01', '2024-06-08'),
('PJM-002', 'AGT-002', 'PTG-002', '2024-06-02', '2024-06-09'),
('PJM-003', 'AGT-003', 'PTG-003', '2024-06-03', '2024-06-10'),
('PJM-004', 'AGT-004', 'PTG-004', '2024-06-05', '2024-06-12'),
('PJM-005', 'AGT-005', 'PTG-005', '2024-06-06', '2024-06-13'),
('PJM-006', 'AGT-006', 'PTG-001', '2024-06-08', '2024-06-15'),
('PJM-007', 'AGT-007', 'PTG-002', '2024-06-10', '2024-06-17'),
('PJM-008', 'AGT-008', 'PTG-003', '2024-06-12', '2024-06-19'),
('PJM-009', 'AGT-009', 'PTG-004', '2024-06-15', '2024-06-22'),
('PJM-010', 'AGT-010', 'PTG-005', '2024-06-16', '2024-06-23'),
('PJM-011', 'AGT-011', 'PTG-001', '2024-06-18', '2024-06-25'),
('PJM-012', 'AGT-012', 'PTG-002', '2024-06-20', '2024-06-27'),
('PJM-013', 'AGT-013', 'PTG-003', '2024-06-22', '2024-06-29'),
('PJM-014', 'AGT-014', 'PTG-004', '2024-06-25', '2024-07-02'),
('PJM-015', 'AGT-015', 'PTG-005', '2024-06-26', '2024-07-03'),
('PJM-016', 'AGT-002', 'PTG-015', '2026-01-14', '2026-01-30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman_detail`
--

CREATE TABLE `peminjaman_detail` (
  `id_peminjaman` char(10) NOT NULL,
  `id_buku` char(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman_detail`
--

INSERT INTO `peminjaman_detail` (`id_peminjaman`, `id_buku`) VALUES
('PJM-001', 'BUK-001'),
('PJM-001', 'BUK-002'),
('PJM-001', 'BUK-004'),
('PJM-002', 'BUK-002'),
('PJM-002', 'BUK-003'),
('PJM-002', 'BUK-004'),
('PJM-002', 'BUK-005'),
('PJM-003', 'BUK-006'),
('PJM-004', 'BUK-007'),
('PJM-004', 'BUK-008'),
('PJM-004', 'BUK-012'),
('PJM-005', 'BUK-009'),
('PJM-006', 'BUK-006'),
('PJM-006', 'BUK-010'),
('PJM-006', 'BUK-011'),
('PJM-007', 'BUK-012'),
('PJM-008', 'BUK-013'),
('PJM-008', 'BUK-014'),
('PJM-009', 'BUK-015'),
('PJM-010', 'BUK-001'),
('PJM-010', 'BUK-003'),
('PJM-011', 'BUK-002'),
('PJM-012', 'BUK-005'),
('PJM-013', 'BUK-007'),
('PJM-013', 'BUK-009'),
('PJM-014', 'BUK-011'),
('PJM-015', 'BUK-002'),
('PJM-015', 'BUK-004'),
('PJM-015', 'BUK-006'),
('PJM-015', 'BUK-010');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerbit`
--

CREATE TABLE `penerbit` (
  `id_penerbit` char(10) NOT NULL,
  `nama_penerbit` varchar(100) DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penerbit`
--

INSERT INTO `penerbit` (`id_penerbit`, `nama_penerbit`, `kota`) VALUES
('PNB-001', 'Gramedia', 'Jakarta'),
('PNB-002', 'Mizan', 'Bandung'),
('PNB-003', 'Erlangga', 'Jakarta'),
('PNB-004', 'Andi Offset', 'Yogya'),
('PNB-005', 'GagasMedia', 'Jakarta'),
('PNB-006', 'Kompas', 'Jakarta'),
('PNB-007', 'Salemba', 'Jakarta'),
('PNB-008', 'Deepublish', 'Yogya'),
('PNB-009', 'Bentang', 'Bandung'),
('PNB-010', 'KPG', 'Jakarta'),
('PNB-011', 'Republika', 'Jakarta'),
('PNB-012', 'Prenada', 'Jakarta'),
('PNB-013', 'Elex Media', 'Jakarta'),
('PNB-014', 'Visimedia', 'Jakarta'),
('PNB-015', 'BIP', 'Jakarta');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengarang`
--

CREATE TABLE `pengarang` (
  `id_pengarang` char(10) NOT NULL,
  `nama_pengarang` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengarang`
--

INSERT INTO `pengarang` (`id_pengarang`, `nama_pengarang`) VALUES
('PGR-001', 'Tere Liye'),
('PGR-002', 'Andrea Hirata'),
('PGR-003', 'J.K. Rowling'),
('PGR-004', 'Haruki Murakami'),
('PGR-005', 'Stephen King'),
('PGR-006', 'Yuval Noah'),
('PGR-007', 'Raditya Dika'),
('PGR-008', 'Dee Lestari'),
('PGR-009', 'Pramoedya'),
('PGR-010', 'Fiersa Besari'),
('PGR-011', 'Hemingway'),
('PGR-012', 'Agatha Christie'),
('PGR-013', 'Paulo Coelho'),
('PGR-014', 'Charles Dickens'),
('PGR-015', 'Sapardi Djoko');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_kembali` char(10) NOT NULL,
  `id_peminjaman` char(10) DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `id_petugas` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengembalian`
--

INSERT INTO `pengembalian` (`id_kembali`, `id_peminjaman`, `tanggal_kembali`, `id_petugas`) VALUES
('KMB-001', 'PJM-001', '2025-07-10', 'PTG-001'),
('KMB-002', 'PJM-002', '2024-06-10', 'PTG-002'),
('KMB-003', 'PJM-003', '2024-06-10', 'PTG-003'),
('KMB-004', 'PJM-004', '2024-06-15', 'PTG-004'),
('KMB-005', 'PJM-005', '2024-06-13', 'PTG-005'),
('KMB-006', 'PJM-006', '2024-06-20', 'PTG-001'),
('KMB-007', 'PJM-007', '2024-06-17', 'PTG-002'),
('KMB-008', 'PJM-008', '2024-06-19', 'PTG-003'),
('KMB-009', 'PJM-009', '2024-06-22', 'PTG-004'),
('KMB-010', 'PJM-010', '2024-06-25', 'PTG-005'),
('KMB-011', 'PJM-011', '2024-06-25', 'PTG-006'),
('KMB-012', 'PJM-012', '2024-06-28', 'PTG-007'),
('KMB-013', 'PJM-013', '2024-07-02', 'PTG-008'),
('KMB-014', 'PJM-014', '2024-07-02', 'PTG-009'),
('KMB-015', 'PJM-007', '2026-01-29', 'PTG-001');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian_detail`
--

CREATE TABLE `pengembalian_detail` (
  `id_kembali` char(10) NOT NULL,
  `id_buku` char(10) NOT NULL,
  `kondisi_buku` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengembalian_detail`
--

INSERT INTO `pengembalian_detail` (`id_kembali`, `id_buku`, `kondisi_buku`) VALUES
('KMB-001', 'BUK-001', 'Baik'),
('KMB-001', 'BUK-002', 'Baik'),
('KMB-002', 'BUK-003', 'Cover Terlipat'),
('KMB-002', 'BUK-004', 'Baik'),
('KMB-002', 'BUK-005', 'Baik'),
('KMB-003', 'BUK-006', 'Baik'),
('KMB-004', 'BUK-007', 'Halaman Sobek'),
('KMB-004', 'BUK-008', 'Baik'),
('KMB-005', 'BUK-009', 'Baik'),
('KMB-006', 'BUK-010', 'Hilang'),
('KMB-006', 'BUK-011', 'Baik'),
('KMB-007', 'BUK-012', 'Baik'),
('KMB-008', 'BUK-013', 'Baik'),
('KMB-008', 'BUK-014', 'Coretan'),
('KMB-009', 'BUK-015', 'Baik'),
('KMB-010', 'BUK-005', 'Hilang'),
('KMB-011', 'BUK-002', 'Baik'),
('KMB-012', 'BUK-005', 'Baik'),
('KMB-013', 'BUK-007', 'Basah'),
('KMB-014', 'BUK-011', 'Baik');

-- --------------------------------------------------------

--
-- Struktur dari tabel `petugas`
--

CREATE TABLE `petugas` (
  `id_petugas` char(10) NOT NULL,
  `nama_petugas` varchar(100) DEFAULT NULL,
  `id_cabang` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `petugas`
--

INSERT INTO `petugas` (`id_petugas`, `nama_petugas`, `id_cabang`) VALUES
('PTG-001', 'Budi Santoso', 'CAB-001'),
('PTG-002', 'Siti Aminah', 'CAB-002'),
('PTG-003', 'Rina Wijaya', 'CAB-003'),
('PTG-004', 'Agus Pratama', 'CAB-004'),
('PTG-005', 'Dewi Sartika', 'CAB-005'),
('PTG-006', 'Joko Susilo', 'CAB-006'),
('PTG-007', 'Hendra Gunawan', 'CAB-007'),
('PTG-008', 'Sri Wahyuni', 'CAB-008'),
('PTG-009', 'Eko Prasetyo', 'CAB-009'),
('PTG-010', 'Nina Kurnia', 'CAB-010'),
('PTG-011', 'Bambang P', 'CAB-011'),
('PTG-012', 'Yuli Astuti', 'CAB-012'),
('PTG-013', 'Dedi Setiawan', 'CAB-013'),
('PTG-015', 'Fajar Nugraha', 'CAB-015');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rak`
--

CREATE TABLE `rak` (
  `id_rak` char(10) NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rak`
--

INSERT INTO `rak` (`id_rak`, `lokasi`) VALUES
('RAK-001', 'Lantai 1-A'),
('RAK-002', 'Lantai 1-B'),
('RAK-003', 'Lantai 1-C'),
('RAK-004', 'Lantai 2-A'),
('RAK-005', 'Lantai 2-B'),
('RAK-006', 'Lantai 2-C'),
('RAK-007', 'Lantai 3-A'),
('RAK-008', 'Lantai 3-B'),
('RAK-009', 'Lantai 3-C'),
('RAK-010', 'Lantai 4-A'),
('RAK-011', 'Lantai 4-B'),
('RAK-012', 'Gudang A'),
('RAK-013', 'Gudang B'),
('RAK-014', 'Rak Majalah'),
('RAK-015', 'Rak Majalah');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`);

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_penerbit` (`id_penerbit`);

--
-- Indeks untuk tabel `buku_pengarang`
--
ALTER TABLE `buku_pengarang`
  ADD PRIMARY KEY (`id_buku`,`id_pengarang`),
  ADD KEY `id_pengarang` (`id_pengarang`);

--
-- Indeks untuk tabel `cabang`
--
ALTER TABLE `cabang`
  ADD PRIMARY KEY (`id_cabang`);

--
-- Indeks untuk tabel `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`id_denda`),
  ADD KEY `id_kembali` (`id_kembali`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_anggota` (`id_anggota`),
  ADD KEY `id_petugas` (`id_petugas`);

--
-- Indeks untuk tabel `peminjaman_detail`
--
ALTER TABLE `peminjaman_detail`
  ADD PRIMARY KEY (`id_peminjaman`,`id_buku`),
  ADD KEY `id_peminjaman` (`id_peminjaman`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `penerbit`
--
ALTER TABLE `penerbit`
  ADD PRIMARY KEY (`id_penerbit`);

--
-- Indeks untuk tabel `pengarang`
--
ALTER TABLE `pengarang`
  ADD PRIMARY KEY (`id_pengarang`);

--
-- Indeks untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_kembali`),
  ADD KEY `id_peminjaman` (`id_peminjaman`),
  ADD KEY `id_petugas` (`id_petugas`);

--
-- Indeks untuk tabel `pengembalian_detail`
--
ALTER TABLE `pengembalian_detail`
  ADD PRIMARY KEY (`id_kembali`,`id_buku`),
  ADD KEY `id_kembali` (`id_kembali`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_petugas`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `rak`
--
ALTER TABLE `rak`
  ADD PRIMARY KEY (`id_rak`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  ADD CONSTRAINT `buku_ibfk_2` FOREIGN KEY (`id_penerbit`) REFERENCES `penerbit` (`id_penerbit`);

--
-- Ketidakleluasaan untuk tabel `buku_pengarang`
--
ALTER TABLE `buku_pengarang`
  ADD CONSTRAINT `buku_pengarang_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`),
  ADD CONSTRAINT `buku_pengarang_ibfk_2` FOREIGN KEY (`id_pengarang`) REFERENCES `pengarang` (`id_pengarang`);

--
-- Ketidakleluasaan untuk tabel `denda`
--
ALTER TABLE `denda`
  ADD CONSTRAINT `denda_ibfk_1` FOREIGN KEY (`id_kembali`) REFERENCES `pengembalian` (`id_kembali`);

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`),
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_petugas`);

--
-- Ketidakleluasaan untuk tabel `peminjaman_detail`
--
ALTER TABLE `peminjaman_detail`
  ADD CONSTRAINT `peminjaman_detail_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`),
  ADD CONSTRAINT `peminjaman_detail_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);

--
-- Ketidakleluasaan untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`),
  ADD CONSTRAINT `pengembalian_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_petugas`);

--
-- Ketidakleluasaan untuk tabel `pengembalian_detail`
--
ALTER TABLE `pengembalian_detail`
  ADD CONSTRAINT `pengembalian_detail_ibfk_1` FOREIGN KEY (`id_kembali`) REFERENCES `pengembalian` (`id_kembali`),
  ADD CONSTRAINT `pengembalian_detail_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);

--
-- Ketidakleluasaan untuk tabel `petugas`
--
ALTER TABLE `petugas`
  ADD CONSTRAINT `petugas_ibfk_1` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
