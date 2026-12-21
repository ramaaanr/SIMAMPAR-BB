-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 08, 2025 at 01:52 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `magang-semester7`
--

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas`
--

CREATE TABLE `aktivitas` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `level` varchar(20) DEFAULT NULL,
  `aktivitas` text NOT NULL,
  `waktu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aktivitas`
--

INSERT INTO `aktivitas` (`id`, `id_user`, `nama`, `level`, `aktivitas`, `waktu`) VALUES
(3, 41, 'admin', 'admin', 'Menambahkan barang: Kendaraan Roda 4, Merk: -, No Register: 0002', '2025-07-07 11:05:33'),
(4, 41, 'admin', 'admin', 'Menghapus barang: , Merk: , No Register: ', '2025-07-07 11:08:24'),
(5, 41, 'admin', 'admin', 'Menambahkan barang: Kendaraan Roda 4, Merk: -, No Register: 0002', '2025-07-07 11:27:22'),
(6, 41, 'admin', 'admin', 'Menghapus barang: , Merk: , No Register: ', '2025-07-07 11:28:07'),
(7, 41, 'admin', 'admin', 'Menambahkan barang: Kendaraan Roda 4, Merk: -, No Register: 0002', '2025-07-07 11:29:18'),
(8, 41, 'admin', 'admin', 'Menghapus barang: Kendaraan Roda 4, Merk: -, No Register: 0002', '2025-07-07 11:29:30'),
(9, 41, 'admin', 'admin', 'Menambahkan Barang : Kendaraan Roda 4, Merk: -, No Register: 0002', '2025-07-07 11:35:43'),
(10, 41, 'admin', 'admin', 'Menghapus Barang : Kendaraan Roda 4, Merk: -, No Register: 0002', '2025-07-07 11:37:27'),
(11, 41, 'admin', 'admin', 'Mengedit Data Barang: Kendaraan Roda 4, No Register: 0001, Merk: Ford, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2024-12-02, Satuan: Unit, Harga Perolehan: 250000000, \r\n    Lokasi: 7, Umur Ekonomis: 10, Kondisi Barang: KB, Status: Non Aktif, Keterangan: Dilelang', '2025-07-07 12:19:14'),
(12, 41, 'admin', 'admin', 'Menambahkan Data Barang: Papan Nama, No Register: , Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-07-01, Satuan: Unit, Harga Perolehan: 123, \r\n    Lokasi: 2, Umur Ekonomis: 3, Kondisi Barang: B, Status: Non Aktif, Keterangan: testing', '2025-07-07 12:20:40'),
(13, 41, 'admin', 'admin', 'Menambahkan Data Barang: , No Register: 0001, Merk: -, \r\n    Cara Perolehan: , Tanggal Perolehan: , Satuan: , Harga Perolehan: , \r\n    Lokasi: , Umur Ekonomis: , Kondisi Barang: , Status: , Keterangan: ', '2025-07-07 12:37:01'),
(14, 41, 'admin', 'admin', 'Menambahkan Data Barang: Papan Nama, No Register: 0001, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-07-02, Satuan: Unit, Harga Perolehan: 321, \r\n    Lokasi: 1, Umur Ekonomis: 1, Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-07-07 12:37:46'),
(15, 41, 'admin', 'admin', 'Mengedit Data Barang: Papan Nama, No Register: 0001, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-07-02, Satuan: Unit, Harga Perolehan: Rp.321000, \r\n    Lokasi: 1, Umur Ekonomis: 1, Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-07-07 12:38:31'),
(16, 41, 'admin', 'admin', 'Mengedit Data Barang: Papan Nama, No Register: 0001, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-07-02, Satuan: Unit, Harga Perolehan: Rp.123, \r\n    Lokasi: 1, Umur Ekonomis: 1, Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-07-07 12:40:42'),
(17, 41, 'admin PERUMDA', 'admin', 'Mengedit Data Barang: Papan Nama, No Register: 0001, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-07-02, Satuan: Unit, Harga Perolehan: Rp.123000, \r\n    Lokasi: 1, Umur Ekonomis: 1, Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-07-07 12:41:29'),
(18, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Barang: Papan Nama, No Register: 0001, Merk: -, \r\n    Cara Perolehan: , Tanggal Perolehan: , Satuan: , Harga Perolehan: Rp., \r\n    Lokasi: , Umur Ekonomis: , Kondisi Barang: , Status: , Keterangan: ', '2025-07-07 12:42:52'),
(19, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Barang: Printer, No Register: 0003, Merk: -, \r\n    Cara Perolehan: Kontrak, Tanggal Perolehan: 2025-07-07, Satuan: Unit, Harga Perolehan: Rp.1, \r\n    Lokasi: 1, Umur Ekonomis: 1, Kondisi Barang: KB, Status: Aktif, Keterangan: ', '2025-07-07 12:45:03'),
(20, 41, 'admin PERUMDA', 'admin', 'Mengedit Data Barang: Printer, No Register: 0003, Merk: -, \r\n    Cara Perolehan: Kontrak, Tanggal Perolehan: 2025-07-07, Satuan: Unit, Harga Perolehan: Rp.1000000, \r\n    Lokasi: 1, Umur Ekonomis: 1, Kondisi Barang: KB, Status: Aktif, Keterangan: ', '2025-07-07 12:45:24'),
(21, 41, 'admin PERUMDA', 'admin', 'Mengedit Data Barang: Printer, No Register: 0002, Merk: Canon MX 708, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2024-10-02, Satuan: Unit, Harga Perolehan: Rp.1500000, \r\n    Lokasi: 1, Umur Ekonomis: 2, Kondisi Barang: KB, Status: Aktif, Keterangan: Dihapus Buku Keuangan', '2025-07-07 12:46:06'),
(22, 41, 'admin PERUMDA', 'admin', 'Menghapus Data Barang: Printer, No Register: 0003, Merk: -, \r\n    Cara Perolehan: , Tanggal Perolehan: , Satuan: , Harga Perolehan: Rp., \r\n    Lokasi: , Umur Ekonomis: , Kondisi Barang: , Status: , Keterangan: ', '2025-07-07 12:46:23'),
(23, 41, 'admin PERUMDA', 'admin', 'Menambahkan Divisi: test', '2025-07-07 14:04:47'),
(24, 41, 'admin PERUMDA', 'admin', 'Mengedit Divisi: ', '2025-07-07 14:10:39'),
(25, 41, 'admin PERUMDA', 'admin', 'Mengedit Divisi: ', '2025-07-07 14:11:01'),
(26, 41, 'admin PERUMDA', 'admin', 'Mengedit Divisi: test123', '2025-07-07 14:13:15'),
(27, 41, 'admin PERUMDA', 'admin', 'Mengedit Divisi: \'test123\' menjadi \'test\'', '2025-07-07 14:14:51'),
(28, 41, 'admin PERUMDA', 'admin', 'Mengedit Divisi: ', '2025-07-07 14:14:51'),
(29, 41, 'admin PERUMDA', 'admin', 'Mengedit Divisi: \'test\' menjadi \'test1\'', '2025-07-07 14:16:15'),
(30, 41, 'admin PERUMDA', 'admin', 'Menghapus Divisi: \'test1\'', '2025-07-07 14:20:07'),
(31, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Jabatan: Kepala Bidang Ketatausahaan, NIK: 1, Nama Pejabat: test, Divisi: 18,\r\n    Status: Aktif', '2025-07-08 12:19:46'),
(32, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Jabatan: Kepala Bidang Ketatausahaan, NIK: 1, Nama Pejabat: test, Divisi: 20,\r\n    Status: Aktif', '2025-07-08 12:29:04'),
(33, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Jabatan: Kepala Bidang Ketatausahaan, NIK: 1, Nama Pejabat: test, Divisi: SELECT d.nama_divisi FROM divisi d,\r\n    Status: Aktif', '2025-07-08 12:29:44'),
(34, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Jabatan: Kepala Bidang Ketatausahaan, NIK: 1, Nama Pejabat: test, Divisi: SELECT d.nama_divisi FROM divisi d\r\n                    WHERE d.id = \'\',\r\n    Status: Aktif', '2025-07-08 12:30:35'),
(35, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Jabatan: Kepala Bidang Ketatausahaan, NIK: 1, Nama Pejabat: test, Divisi: Operasional,\r\n    Status: Aktif', '2025-07-08 12:33:26'),
(36, 41, 'admin PERUMDA', 'admin', 'Mengedit Data Jabatan: Kepala Bidang Ketatausahaan, NIK: 123, Nama Pejabat: test123, Divisi: Operasional, Status: Aktif', '2025-07-08 12:37:32'),
(37, 41, 'admin PERUMDA', 'admin', 'Mengedit Data Jabatan: Kepala Bidang Ketatausahaan, NIK: 123, Nama Pejabat: test123, Divisi: Keuangan, Status: Non Aktif', '2025-07-08 12:37:51'),
(38, 41, 'admin PERUMDA', 'admin', 'Menghapus Data Jabatan: Kepala Bidang Ketatausahaan, Nama Pejabat: test123, Divisi: Keuangan', '2025-07-08 12:40:37'),
(39, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Jabatan: Kepala Bidang Ketatausahaan, NIK: 1, Nama Pejabat: test, Divisi: Ketatausahaan,\r\n    Status: Aktif', '2025-07-08 12:42:47'),
(40, 41, 'admin PERUMDA', 'admin', 'Menghapus Data Jabatan: Kepala Bidang Ketatausahaan, NIK: 1, Nama Pejabat: test, Divisi: Ketatausahaan, Status: Aktif', '2025-07-08 12:42:57'),
(41, 41, 'admin PERUMDA', 'admin', 'Menambahkan Lokasi: Cafe', '2025-07-08 12:47:07'),
(42, 41, 'admin PERUMDA', 'admin', 'Mengedit Lokasi: \'Cafe123\' menjadi \'Cafe123\'', '2025-07-08 12:53:55'),
(43, 41, 'admin PERUMDA', 'admin', 'Mengedit Lokasi: \'Cafe123\' menjadi \'Cafe\'', '2025-07-08 12:54:07'),
(44, 41, 'admin PERUMDA', 'admin', 'Menghapus Divisi: \'Cafe\'', '2025-07-08 12:54:57'),
(45, 41, 'admin PERUMDA', 'admin', 'Menambahkan Lokasi: Cafe', '2025-07-08 12:55:10'),
(46, 41, 'admin PERUMDA', 'admin', 'Mengedit Lokasi: \'Cafe\' menjadi \'Cafe123\'', '2025-07-08 12:56:37'),
(47, 41, 'admin PERUMDA', 'admin', 'Menghapus Lokasi: \'Cafe123\'', '2025-07-08 12:57:20'),
(48, 41, 'admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: 12.12.12.13.13, Nama: test, Kategori: Barang', '2025-07-08 13:04:39'),
(49, 41, 'admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: Nama: test1, Kategori: Tanah', '2025-07-08 13:05:24'),
(50, 41, 'admin PERUMDA', 'admin', 'Mengedit Inventaris ID: 38. \r\n            Kode: \'12.12.12.13.13\' → \'12.12.\', \r\n            Nama: \'test\' → \'test12\', \r\n            Kategori: \'Barang\' → \'Bangunan\'', '2025-07-08 13:14:21'),
(51, 41, 'admin PERUMDA', 'admin', '\r\n            Mengedit Kode Inventaris: \'12.12.\' → \'12.12.13.13\', \r\n            Nama: \'test12\' → \'test1213\', \r\n            Kategori: \'Bangunan\' → \'Barang\'', '2025-07-08 13:15:39'),
(52, 41, 'admin PERUMDA', 'admin', 'Menghapus Kode Inventaris: \r\n            Kode = 12.14.14.14, \r\n            Nama = test1, \r\n            Kategori = Tidak Diketahui', '2025-07-08 13:18:55'),
(53, 41, 'admin PERUMDA', 'admin', 'Menghapus Kode Inventaris: \r\n            Kode \'12.12.13.13\', \r\n            Nama \'test1213\', \r\n            Kategori = Barang', '2025-07-08 13:24:29'),
(54, 41, 'admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: 12, Nama: 1, Kategori: Barang', '2025-07-08 13:26:00'),
(55, 41, 'admin PERUMDA', 'admin', 'Menghapus Kode Inventaris: \r\n            Kode \'12\', \r\n            Nama \'1\', \r\n            Kategori \'Barang', '2025-07-08 13:26:23'),
(56, 41, 'admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: 1, Nama: 1, Kategori: Tanah', '2025-07-08 13:28:22'),
(57, 41, 'admin PERUMDA', 'admin', 'Menghapus Kode Inventaris: \r\n            Kode: \'1\', \r\n            Nama: \'1\', \r\n            Kategori: \'Tanah', '2025-07-08 13:28:32'),
(58, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Tanah dengan Inventaris: \'Tanah Pasar Martapura\'', '2025-07-08 13:40:35'),
(59, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Tanah: \'Tanah Pasar Martapura\', Alamat: \'1\', Tahun Perolehan: \'1\',\r\n                        Cara Perolehan: \'1\', No.Sertifikat: \'1\', Luas(m²): \'1\', Nilai Aset: \'1\',\r\n                        Status Kepemilikan: \'1\', Keterangan: \'test\'', '2025-07-08 13:44:46'),
(60, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Tanah: \'Tanah Pasar Martapura\', Alamat: \'1\', Tahun Perolehan: \'1\',\r\n                        Cara Perolehan: \'1\', No.Sertifikat: \'1\', Luas(m²): \'1\', Nilai Aset: \'1\',\r\n                        Status Kepemilikan: \'1\', Keterangan: \'\'', '2025-07-08 13:45:10'),
(61, 41, 'admin PERUMDA', 'admin', 'Menambahkan Data Tanah: Tanah Pasar Martapura, Alamat: 1, Tahun Perolehan: 1,\r\n                        Cara Perolehan: 1, No.Sertifikat: 1, Luas(m²): 1, Nilai Aset: 1,\r\n                        Status Kepemilikan: 1', '2025-07-08 13:46:28'),
(62, 41, 'admin PERUMDA', 'admin', 'Mengedit Data Tanah:\r\nSebelumnya -> Nama: Tanah Pasar Martapura, Alamat: 1, Tahun: 1, Cara: 1, \r\nNo.Sertifikat: 1, Luas: 1 m², Nilai Aset: 1, \r\nStatus Kepemilikan: 1\r\nMenjadi    -> Nama: Tanah Pasar Martapura, Alamat: 2, Tahun: 2, Cara: 2, \r\nNo.Sertifikat: 2, Luas: 2 m², Nilai Aset: 2, Status Kepemilikan: 2', '2025-07-08 13:56:04'),
(63, 41, 'admin PERUMDA', 'admin', 'Menghapus Data Tanah: Tanah Pasar Martapura, Alamat: 1, Tahun Perolehan: 1,\r\n                Cara Perolehan: 1, No.Sertifikat: 1, Luas(m²): 1, \r\n                Nilai Aset: 1, Status Kepemilikan: 1', '2025-07-08 13:58:49'),
(64, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Pertokoan CBS, Alamat: 1, Tahun Perolehan: 1,\r\n                        Cara Perolehan: 1, Luas(m²): 1, Nilai Aset: 1, \r\n                        Status Kepemilikan: 1, Kondisi: B', '2025-07-08 23:45:15'),
(65, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Bangunan: \r\n        (Pertokoan CBS, Alamat: 1, Tahun: 1, Cara: 1,\r\n        Luas: 1, Nilai: 1, Status: 1, Kondisi: B)\r\n        | Menjadi → (, Alamat: 2, Tahun: 2, Cara: 2,\r\n        Luas: 2, Nilai: 2, Status: 2, Kondisi: KB)', '2025-07-08 23:49:14'),
(66, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Bangunan: \r\n        (Gedung Serbaguna, Alamat: 2, Tahun: 2, Cara: 2,\r\n        Luas: 2, Nilai: 2, Status: 2, Kondisi: KB)\r\n        Menjadi → (, Alamat: 3, Tahun: 3, Cara: 3,\r\n        Luas: 3, Nilai: 3, Status: 3, Kondisi: RB)', '2025-07-08 23:50:15'),
(67, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Bangunan: \r\n        (Kantor Perumda, Alamat: 3, Tahun: 3, Cara: 3,\r\n        Luas: 3, Nilai: 3, Status: 3, Kondisi: RB)\r\n        Menjadi → (Pertokoan CBS, Alamat: 4, Tahun: 4, Cara: 4,\r\n        Luas: 4, Nilai: 4, Status: 4, Kondisi: B)', '2025-07-08 23:51:18'),
(68, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Bangunan: Pertokoan CBS, Alamat: 4, Tahun: 4,\r\n                    Cara Perolehan: 4, Luas: 4, Nilai Aset: 4,\r\n                    Status Kepemilikan: 4, Kondisi: B', '2025-07-08 23:55:14'),
(69, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Pertokoan CBS, Tanggal: 2025-07-01, Biaya: Rp.1, Keterangan: 1', '2025-07-09 23:22:02'),
(70, 41, 'Admin PERUMDA', 'admin', 'Mengedit Riwayat Bangunan:\n- Nama Inventaris: dari \'Pertokoan CBS\' ke \'Gedung Serbaguna\'\n- Tanggal: dari \'2025-07-01\' ke \'2025-07-02\'\n- Biaya: dari \'1\' ke \'2\'\n- Keterangan: dari \'1\' ke \'2\'', '2025-07-09 23:26:34'),
(71, 41, 'Admin PERUMDA', 'admin', 'Mengedit Riwayat Bangunan: \r\n        (Gedung Serbaguna, Tanggal: 2025-07-02, Biaya: 2, Keterangan: 2)\r\n        Menjadi → (Kantor Perumda, Tanggal: 2025-07-09, Biaya: 5, Keterangan: 3)', '2025-07-09 23:32:56'),
(72, 41, 'Admin PERUMDA', 'admin', 'Menghapus Riwayat Bangunan: (Kantor Perumda, Tanggal: 2025-07-09, Biaya: 5, Keterangan: 3)', '2025-07-09 23:37:56'),
(73, 41, 'Admin PERUMDA', 'admin', 'Mengubah Status Pengajuan: (user1 - penambahan, Deskripsi: tes) menjadi Ditolak', '2025-07-09 23:54:58'),
(74, 41, 'Admin PERUMDA', 'admin', 'Mengubah Status Pengajuan: (user, Jenis: penambahan, Deskripsi: 1) menjadi Disetujui', '2025-07-09 23:58:45'),
(75, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - penambahan, Deskripsi: 1)', '2025-07-09 23:59:32'),
(76, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - maintenance, Deskripsi: 2)', '2025-07-10 00:00:16'),
(77, 41, 'Admin PERUMDA', 'admin', 'Menambah Akun Baru: (Nama: USeR2, Level: user)', '2025-07-10 00:05:04'),
(78, 41, 'Admin PERUMDA', 'admin', 'Mengedit Akun: \r\n        (user2, Nama: User2, Email: , Lokasi: 7, Level: user) \r\n        Menjadi → \r\n        (user2, Nama: User2, Lokasi: 7, Level: user)', '2025-07-10 00:15:22'),
(79, 41, 'Admin PERUMDA', 'admin', 'Mengedit Akun: \r\n        (user2 - Nama: User2 - Email:  - Lokasi: 7 - Level: user) \r\n        Menjadi → \r\n        (user2 - Nama: USER2 - Lokasi: 1 - Level: user)', '2025-07-10 00:16:31'),
(80, 41, 'Admin PERUMDA', 'admin', 'Mengedit Akun: \r\n        (user2 - Nama: USER2 - Lokasi: R. Gudang - Level: user) \r\n        Menjadi → \r\n        (user2 - Nama: awikwok2 - Lokasi: R. Gudang - Level: user)', '2025-07-10 00:19:15'),
(81, 41, 'Admin PERUMDA', 'admin', 'Mengedit Akun: \r\n        (Nama: awikwok2 - Lokasi: R. Gudang - Level: user) \r\n        Menjadi → \r\n        (Nama: anjayyyy2 - Lokasi: Aula - Level: user)', '2025-07-10 00:19:58'),
(82, 41, 'Admin PERUMDA', 'admin', 'Menghapus Akun: \r\n        (Nama: USeR2 - Lokasi: CS - Level: user)', '2025-07-10 00:22:10'),
(83, 41, 'Admin PERUMDA', 'admin', 'Menambah Akun Baru: (Nama: 1 - Lokasi: 2 - Level: user)', '2025-07-10 00:22:28'),
(84, 41, 'Admin PERUMDA', 'admin', 'Menghapus Akun: \r\n        (Nama: 1 - Lokasi: Aula - Level: user)', '2025-07-10 00:26:05'),
(85, 41, 'Admin PERUMDA', 'admin', 'Menghapus Akun: \r\n        (Nama: anjayyyy2 - Lokasi: Aula - Level: user)', '2025-07-10 00:26:08'),
(86, 41, 'Admin PERUMDA', 'admin', 'Menambah Akun Baru: (Nama: 1 - Lokasi: Aula - Level: user)', '2025-07-10 00:26:20'),
(87, 39, 'user', 'user', 'Mengajukan Pengajuan: Maintenance - Aset: Aset berjalan - Deskripsi: 213131', '2025-07-15 01:01:59'),
(88, 41, 'Admin PERUMDA', 'admin', 'Menghapus Akun: \r\n        (Nama: 1 - Lokasi: Aula - Level: user)', '2025-07-15 01:02:20'),
(89, 40, 'user1', 'user', 'Mengajukan Pengajuan: Penambahan - Aset: Aset tetap - Deskripsi: 1231321', '2025-07-15 01:15:02'),
(90, 39, 'user', 'user', 'Mengajukan Pengajuan: Penambahan - Aset: Aset tetap - Deskripsi: 123123132132', '2025-07-15 01:24:52'),
(91, 39, 'user', 'user', 'Mengajukan Pengajuan: Kerusakan - Aset: Aset tetap - Deskripsi: asdasdasdasd', '2025-07-15 11:54:40'),
(92, 39, 'user', 'user', 'Mengajukan Pengajuan: Penambahan - Jenis Aset: Aset tetap - Deskripsi: asd', '2025-07-15 11:55:15'),
(93, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Laptop, Kategori: Barang', '2025-07-15 19:00:16'),
(94, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Laptop, No Register: 0001, Merk: Acer Aspire V5 Touch, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-05-08, Satuan: Unit, Harga Perolehan: Rp.6600000, \r\n    Lokasi: 1, Umur Ekonomis: 4, Kondisi Barang: B, Status: Aktif, Keterangan: pa mailani', '2025-07-15 19:01:35'),
(95, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Lokasi: Ruang Operasional', '2025-07-15 19:02:06'),
(96, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Lokasi: Area 1', '2025-07-15 19:02:10'),
(97, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang: Laptop, No Register: 0001, Merk: Acer Aspire V5 Touch, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-05-08, Satuan: Unit, Harga Perolehan: Rp.6600000, \r\n    Lokasi: 10, Umur Ekonomis: 4, Kondisi Barang: B, Status: Aktif, Keterangan: pa mailani', '2025-07-15 19:02:19'),
(98, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Laptop, No Register: 0002, Merk: Acer Aspire V5 Touch, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-05-05, Satuan: Unit, Harga Perolehan: Rp.6600000, \r\n    Lokasi: Area 1, Umur Ekonomis: 4, Kondisi Barang: B, Status: Aktif, Keterangan: pa humaidi', '2025-07-15 21:37:22'),
(99, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Acer Aspire V5 Touch, Tgl Perolehan: 2025-05-05, Harga: Rp.6600000, Lokasi: Area 1, Status: Aktif\r\n    → Acer Aspire V5 Touch, Tgl Perolehan: 2025-05-05, Harga: Rp.6600000, Lokasi: Area 1, Status: Aktif\r\n    Barang: Laptop, No Register: 0002', '2025-07-15 21:42:52'),
(100, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Acer Aspire V5 Touch, Tgl Perolehan: 2025-05-08, Harga: Rp.6600000, Lokasi: Ruang Operasional, Status: Aktif, Keterangan: pa mailani\r\n    → Acer Aspire V5 Touch, Tgl Perolehan: 2025-05-08, Harga: Rp.6600000, Lokasi: Ruang Operasional, Status: Aktif, Keterangan: Pa Mailani\r\n    Barang: Laptop, No Register: 0001', '2025-07-15 21:44:40'),
(101, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    , No.Register: 0002, Merk: Acer Aspire V5 Touch, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, Satuan: Unit, \r\n    Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: Pa Humaidi\r\n    → Laptop, No.Register: REG00042, Merk: Acer Aspire V5 Touch, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, \r\n    Satuan: Unit, Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: , Keterangan: testing123', '2025-07-15 21:56:34'),
(102, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    , No.Register: 0002, Merk: Acer Aspire V5 Touch, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, Satuan: Unit, \r\n    Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: testing123\r\n    → Papan Nama, No.Register: REG00022, Merk: Acer Aspire V5 Touch, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, \r\n    Satuan: Unit, Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: testing123', '2025-07-15 21:58:50'),
(103, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    , No.Register: 0002, Merk: Acer Aspire V5 Touch, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, Satuan: Unit, \r\n    Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: testing123\r\n    → Laptop, No.Register: 0002, Merk: Acer Aspire V5 Touch, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, \r\n    Satuan: Unit, Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: pa humaidi', '2025-07-15 22:06:00'),
(104, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Papan Nama, No.Register: 0002, Merk: Acer Aspire V5 Touch, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, Satuan: Unit, \r\n    Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: pa humaidi\r\n    → Papan Nama, No.Register: 0002, Merk: Acer Aspire V5 Touch, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, \r\n    Satuan: Unit, Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: pa humaidi', '2025-07-15 22:07:02'),
(105, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Papan Nama, No.Register: 0002, Merk: Acer Aspire V5 Touch, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, Satuan: Unit, \r\n    Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: pa humaidi\r\n    → Laptop, No.Register: 0002, Merk: Acer Aspire V5 Touch, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-05-05, \r\n    Satuan: Unit, Harga Perolehan: Rp.6600000, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: pa humaidi', '2025-07-15 22:07:59'),
(106, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Tanah: \r\n    Tanah Pasar Martapura, Alamat: 2, Tahun: 2, Cara: 2, \r\n    No.Sertifikat: 2, Luas: 2 m², Nilai Aset: 2, \r\n    Status Kepemilikan: 2\r\n    Menjadi    -> Tanah Pasar Martapura, Alamat: 3, Tahun: 2, Cara: 2, \r\n    No.Sertifikat: 2, Luas: 2 m², Nilai Aset: 2, Status Kepemilikan: 2', '2025-07-15 22:08:25'),
(107, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Barang: Kendaraan Roda 4, No Register: 0001, Merk: Ford', '2025-07-15 22:08:48'),
(108, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Papan Nama, No Register: 0001, Merk: 1, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-07-03, Satuan: 1, Harga Perolehan: Rp.1, \r\n    Lokasi: R. Gudang, Umur Ekonomis: 3, Kondisi Barang: B, Status: Aktif, Keterangan: 1', '2025-07-15 22:18:21'),
(109, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Barang: Papan Nama, No.Register: 0001, Merk: 1, Cara Perolehan: , \r\n    Tgl Perolehan: , Satuan: , Harga Perolehan: Rp., Lokasi: , \r\n    Umur Ekonomis: , Kondisi Barang: , Status: , Keterangan: ', '2025-07-15 22:18:30'),
(110, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Papan Nama, No Register: 0001, Merk: 1, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-07-10, Satuan: 1, Harga Perolehan: Rp.1, \r\n    Lokasi: R. Gudang, Umur Ekonomis: 3, Kondisi Barang: B, Status: Aktif, Keterangan: 1', '2025-07-15 22:20:49'),
(111, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Barang: Papan Nama, No.Register: 0001, Merk: 1, Cara Perolehan: Pembelian Langsung, \r\n    Tgl Perolehan: 2025-07-10, Satuan: 1, Harga Perolehan: Rp.1, Lokasi: R. Gudang, \r\n    Umur Ekonomis: 3, Kondisi Barang: B, Status: Aktif, Keterangan: 1', '2025-07-15 22:20:57'),
(112, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Tanah: Tanah Pasar Martapura, Alamat: 3, Tahun Perolehan: 2,\r\n                Cara Perolehan: 2, No.Sertifikat: 2, Luas(m²): 2, \r\n                Nilai Aset: 2, Status Kepemilikan: 2', '2025-07-15 22:21:25'),
(113, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Pertokoan CBS, Alamat: 1, Tahun Perolehan: 1,\r\n                        Cara Perolehan: 1, Luas(m²): 1, Nilai Aset: 1, \r\n                        Kondisi: B, Status Kepemilikan: 1', '2025-07-15 22:22:00'),
(114, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Bangunan: \r\n        (Pertokoan CBS, Alamat: 1, Tahun: 1, Cara: 1,\r\n        Luas: 1, Nilai: 1, Status: 1, Kondisi: B)\r\n        Menjadi → (Pertokoan CBS, Alamat: 2, Tahun: 2, Cara: 1,\r\n        Luas: 1, Nilai: 1, Status: 1, Kondisi: B)', '2025-07-15 22:22:34'),
(115, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Bangunan: Pertokoan CBS, Alamat: 2, Tahun: 2,\r\n                    Cara Perolehan: 1, Luas: 1, Nilai Aset: 1,\r\n                    Status Kepemilikan: 1, Kondisi: B', '2025-07-15 22:22:55'),
(116, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Pertokoan CBS, Tanggal: 2025-07-09, Biaya: Rp.1, Keterangan: 1', '2025-07-15 22:23:07'),
(117, 41, 'Admin PERUMDA', 'admin', 'Mengedit Riwayat Bangunan: \r\n        (Pertokoan CBS, Tanggal: 2025-07-09, Biaya: 1, Keterangan: 1)\r\n        Menjadi → (Pertokoan CBS, Tanggal: 2025-07-09, Biaya: 1, Keterangan: 2)', '2025-07-15 22:23:18'),
(118, 41, 'Admin PERUMDA', 'admin', 'Menghapus Riwayat Bangunan: (Pertokoan CBS, Tanggal: 2025-07-09, Biaya: 1, Keterangan: 2)', '2025-07-15 22:23:30'),
(119, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: 123)', '2025-07-15 22:32:26'),
(120, 41, 'Admin PERUMDA', 'admin', 'Mengubah Status Pengajuan: (user - Jenis: kerusakan - Deskripsi: 123) menjadi Ditolak', '2025-07-15 22:32:29'),
(121, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: 123)', '2025-07-15 22:33:01'),
(122, 41, 'Admin PERUMDA', 'admin', 'Mengubah Status Pengajuan: (user - Jenis: kerusakan - Deskripsi: asdasdasdasd) menjadi Disetujui', '2025-07-15 22:33:12'),
(123, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: asdasdasdasd)', '2025-07-15 22:33:14'),
(124, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Papan Nama, No Register: 0001, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2022-01-15, Satuan: Unit, Harga Perolehan: Rp.1, \r\n    Lokasi: R. Gudang, Umur Ekonomis: 2, Kondisi Barang: B, Status: Aktif, Keterangan: 111111111', '2025-07-15 22:44:59'),
(125, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Printer, No Register: 0002, Merk: -, \r\n    Cara Perolehan: Kontrak, Tanggal Perolehan: 2022-06-07, Satuan: 1, Harga Perolehan: Rp.11, \r\n    Lokasi: R. Gudang, Umur Ekonomis: 4, Kondisi Barang: KB, Status: Non Aktif, Keterangan: 1', '2025-07-15 22:45:45'),
(126, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Printer, No Register: 0003, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-07-08, Satuan: Unit, Harga Perolehan: Rp.12345, \r\n    Lokasi: Kantor Pusat, Umur Ekonomis: 1, Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123', '2025-07-15 23:15:05'),
(127, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Printer, No.Register: 0003, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-07-08, Satuan: Unit, \r\n    Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 1, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123\r\n    → Printer, No.Register: 0003, Merk: -, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-07-08, \r\n    Satuan: Unit, Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 0, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123', '2025-07-15 23:15:25'),
(128, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Printer, No.Register: 0003, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-07-08, Satuan: Unit, \r\n    Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 0, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123\r\n    → Printer, No.Register: 0003, Merk: -, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-07-08, \r\n    Satuan: Unit, Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 0, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123', '2025-07-15 23:16:07'),
(129, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Printer, No.Register: 0003, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-07-08, Satuan: Unit, \r\n    Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 0, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123\r\n    → Printer, No.Register: 0003, Merk: -, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-07-08, \r\n    Satuan: Unit, Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 1, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123', '2025-07-15 23:16:20'),
(130, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Printer, No.Register: 0003, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-07-08, Satuan: Unit, \r\n    Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 1, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123\r\n    → Printer, No.Register: 0003, Merk: -, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-07-18, \r\n    Satuan: Unit, Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 1, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123', '2025-07-15 23:16:52'),
(131, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Printer, No.Register: 0003, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-07-18, Satuan: Unit, \r\n    Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 1, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123\r\n    → Printer, No.Register: 0003, Merk: -, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-07-17, \r\n    Satuan: Unit, Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, Umur Ekonomis: 1, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123', '2025-07-15 23:17:23'),
(132, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Pertokoan CBS, No Register: 0001, Jenis Perbaikan: Atap, \r\n    Biaya: 50000000, Tanggal Mulai: 2025-05-01, Tanggal Selesai: 2025-08-01, Keterangan: ', '2025-07-29 15:51:50'),
(133, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Gedung Serbaguna, No Register: 0001, Jenis Perbaikan: Atap, \r\n    Biaya: 10000000, Tanggal Mulai: 2025-07-28, Tanggal Selesai: 2025-09-29, Keterangan: ', '2025-07-29 16:06:11'),
(134, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kantor Perumda, No Register: 0001, Jenis Perbaikan: Dinding, \r\n    Biaya: 23000000, Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05, Keterangan: mengubah dinding semen menjadi kaca', '2025-07-29 16:13:59'),
(135, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kantor Perumda, No Register: 0001, Jenis Perbaikan: Dinding, \r\n    Biaya: 5000000, Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29, Keterangan: mengubah cat dinding', '2025-07-29 16:18:28'),
(136, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kantor Perumda, No Register: 0003, Jenis Perbaikan: Kaca, \r\n    Biaya: 250000, Tanggal Mulai: 2025-06-30, Tanggal Selesai: 2025-07-30, Keterangan: pembersihan kaca', '2025-07-29 16:47:22'),
(137, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset: Kantor Perumda, No Register: 0003, Jenis Perbaikan: Kaca, \r\n        Biaya: 250000, Tanggal Mulai: 2025-06-30, Tanggal Selesai: 2025-07-30, Keterangan: Pembersihan Kaca Di Kantor', '2025-07-30 01:06:48'),
(138, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        , Jenis: , Biaya: Rp., \r\n        Tanggal: , Status: , Register: \r\n        → , Jenis: Kaca, Biaya: Rp.250000, \r\n        Tanggal: , Status: , Register: 0003', '2025-07-30 01:41:20'),
(139, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, Jenis: Dinding, Biaya: Rp.5000000, \r\n        Tanggal: , Status: , Register: 0001\r\n        → , Jenis: Dinding, Biaya: Rp.5000000, \r\n        Tanggal: , Status: , Register: 0001', '2025-07-30 01:46:30'),
(140, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, Jenis: Dinding, Biaya: Rp.5000000, \r\n        Tanggal: , Status: , Register: 0001\r\n        → , Jenis: Dinding, Biaya: Rp.5000000, \r\n        Tanggal: , Status: , Register: 0001', '2025-07-30 01:47:42'),
(141, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0001, Jenis Perbaikan: Dinding, Biaya: Rp.23000000, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05, Status: \r\n        → Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.23000000, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05', '2025-07-30 01:54:18'),
(142, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.23000000, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05, Status: \r\n        → Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.23000000, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05', '2025-07-30 01:55:09'),
(143, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.23000000, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05, Status: \r\n        → Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.23000000, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05', '2025-07-30 01:55:33'),
(144, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Gedung Serbaguna, No.Register: 0001, Jenis Perbaikan: Atap, Biaya: Rp.10000000, \r\n        Tanggal Mulai: 2025-07-28, Tanggal Selesai: 2025-09-29\r\n        → Gedung Serbaguna, No.Register: 0001, Jenis Perbaikan: Atap, Biaya: Rp.11000000, \r\n        Tanggal Mulai: 2025-07-28, Tanggal Selesai: 2025-09-28', '2025-07-30 01:56:23'),
(145, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0001, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29\r\n        → Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29', '2025-07-30 01:59:47'),
(146, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29\r\n        → Kantor Perumda, No.Register: REG00037, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29', '2025-07-30 02:01:21'),
(147, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: , Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29\r\n        → Kantor Perumda, No.Register: REG00, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29', '2025-07-30 02:04:05'),
(148, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: , Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29\r\n        → Kantor Perumda, No.Register: REG00, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29', '2025-07-30 02:04:14'),
(149, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: REG00, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29\r\n        → Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29', '2025-07-30 02:05:16'),
(150, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: , Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29\r\n        → Kantor Perumda, No.Register: , Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29', '2025-07-30 02:08:57'),
(151, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29\r\n        → Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29', '2025-07-30 02:09:57'),
(152, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kantor Perumda, No Register: 0004, Jenis Perbaikan: 1, \r\n    Biaya: 1, Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-08-01, Keterangan: 1', '2025-07-30 02:10:14'),
(153, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0004, Jenis Perbaikan: 1, Biaya: Rp.1, \r\n        Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-08-01\r\n        → Kantor Perumda, No.Register: 0004, Jenis Perbaikan: 1, Biaya: Rp.1, \r\n        Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-08-01', '2025-07-30 02:10:21'),
(154, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29\r\n        → Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29', '2025-07-30 02:10:39'),
(155, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Dinding, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-29', '2025-07-30 02:12:49'),
(156, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0003, Jenis Perbaikan: Kaca, Biaya: Rp.250000, \r\n        Tanggal Mulai: 2025-06-30, Tanggal Selesai: 2025-07-30', '2025-07-30 02:16:52'),
(157, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n    Kantor Perumda, No.Register: 0004, Jenis Perbaikan: 1, Biaya: Rp.1, \r\n    Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-08-01, Keterangan: 1111', '2025-07-30 02:21:25'),
(158, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: REG00, Jenis Perbaikan: Dinding, Biaya: Rp.23000000, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05\r\n        → Kantor Perumda, No.Register: REG00, Jenis Perbaikan: Dinding, Biaya: Rp.23000000, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05', '2025-07-30 02:21:55'),
(159, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n    Kantor Perumda, No.Register: REG00, Jenis Perbaikan: Dinding, Biaya: Rp.23000000, \r\n    Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-08-05, Keterangan: mengubah semua dinding semen menjadi kaca', '2025-07-30 02:22:23'),
(160, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kantor Perumda, No Register: 0001, Jenis Perbaikan: 1, \r\n    Biaya: 1, Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-08-01, Keterangan: 1', '2025-07-30 02:22:44'),
(161, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kantor Perumda, No Register: 0002, Jenis Perbaikan: 2, \r\n    Biaya: 2, Tanggal Mulai: 2025-07-02, Tanggal Selesai: 2025-08-02, Keterangan: 2', '2025-07-30 02:22:55'),
(162, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0001, Jenis Perbaikan: 1, Biaya: Rp.1, \r\n        Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-08-01\r\n        → Kantor Perumda, No.Register: 0001, Jenis Perbaikan: 1, Biaya: Rp.1, \r\n        Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-08-01', '2025-07-30 02:23:03'),
(163, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Barang: Printer, No.Register: 0002, Merk: -, Cara Perolehan: Kontrak, \r\n    Tgl Perolehan: 2022-06-07, Satuan: 1, Harga Perolehan: Rp.11, Lokasi: R. Gudang, \r\n    Umur Ekonomis: 4, Kondisi Barang: KB, Status: Non Aktif, Keterangan: 1', '2025-07-30 02:23:23'),
(164, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n    Kantor Perumda, No.Register: 0001, Jenis Perbaikan: 1, Biaya: Rp.1, \r\n    Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-08-01, Keterangan: 1', '2025-07-30 02:23:32'),
(165, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: REG00, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n        Tanggal Mulai: 2025-07-02, Tanggal Selesai: 2025-08-02\r\n        → Kantor Perumda, No.Register: REG00, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n        Tanggal Mulai: 2025-07-02, Tanggal Selesai: 2025-08-02', '2025-07-30 02:27:10'),
(166, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: REG00, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n        Tanggal Mulai: 2025-07-02, Tanggal Selesai: 2025-08-02\r\n        → Kantor Perumda, No.Register: REG00, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n        Tanggal Mulai: 2025-07-02, Tanggal Selesai: 2025-08-02', '2025-07-30 02:29:49'),
(167, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kantor Perumda, No Register: 0002, Jenis Perbaikan: 3, \r\n    Biaya: 3, Tanggal Mulai: 2025-07-03, Tanggal Selesai: 2025-08-03, Keterangan: 3', '2025-07-30 02:30:30'),
(168, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n    Kantor Perumda, No.Register: REG00, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n    Tanggal Mulai: 2025-07-02, Tanggal Selesai: 2025-08-02, Keterangan: 2', '2025-07-30 02:30:44'),
(169, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n    Pertokoan CBS, No.Register: 3, Jenis Perbaikan: Atap, Biaya: Rp.50000000, \r\n    Tanggal Mulai: 2025-08-01, Tanggal Selesai: 2025-11-01, Keterangan: ', '2025-07-30 02:52:56'),
(170, 41, 'Admin PERUMDA', 'admin', '41', '2025-07-30 02:57:56'),
(171, 41, 'Admin PERUMDA', 'admin', '41', '2025-07-30 02:58:06'),
(172, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Perbaikan', '2025-07-30 02:58:37'),
(173, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Perbaikan', '2025-07-30 02:58:42'),
(174, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-09-03 - 2025-10-03 menjadi 2025-10-03 - 2025-11-03', '2025-07-30 03:03:10'),
(175, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-28 - 2025-09-28 → 2025-09-28 - 2025-11-28', '2025-07-30 03:06:41'),
(176, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n    Pertokoan CBS, No.Register: 0001, Jenis Perbaikan: Atap, Biaya: Rp.50000000, \r\n    Tanggal Mulai: 2025-11-01, Tanggal Selesai: 2026-02-01, Keterangan: ', '2025-07-30 03:06:52'),
(177, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Tanah Pasar Martapura, No Register: 0001, Jenis Perbaikan: 1, \r\n    Biaya: 1, Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-07-08, Keterangan: 1', '2025-07-30 03:07:10'),
(178, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Tanah Pasar Martapura, No Register: 0002, Jenis Perbaikan: 2, \r\n    Biaya: 2, Tanggal Mulai: 2025-07-30, Tanggal Selesai: 2025-08-06, Keterangan: 2', '2025-07-30 03:07:25'),
(179, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Pertokoan CBS, No Register: 0002, Jenis Perbaikan: 3, \r\n    Biaya: 3, Tanggal Mulai: 2025-07-30, Tanggal Selesai: 2025-07-31, Keterangan: 3', '2025-07-30 03:07:53'),
(180, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Gedung Serbaguna, No Register: 0002, Jenis Perbaikan: 4, \r\n    Biaya: 4, Tanggal Mulai: 2025-06-30, Tanggal Selesai: 2025-07-30, Keterangan: 4', '2025-07-30 03:08:26'),
(181, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Gedung Serbaguna, No.Register: 0002, Jenis Perbaikan: 4, Biaya: Rp.4, \r\n        Tanggal Mulai: 2025-06-30, Tanggal Selesai: 2025-07-30\r\n        → Gedung Serbaguna, No.Register: 0002, Jenis Perbaikan: 4, Biaya: Rp.4, \r\n        Tanggal Mulai: 2025-06-30, Tanggal Selesai: 2025-07-30', '2025-07-30 03:12:38'),
(182, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Gedung Serbaguna, No Register: 0003, Jenis Perbaikan: 5, \r\n    Biaya: 5, Tanggal Mulai: 2025-06-30, Tanggal Selesai: 2025-07-30, Keterangan: 5', '2025-07-30 03:12:53'),
(183, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-01 - 2025-07-08 → 2025-07-08 - 2025-07-08', '2025-07-30 13:02:01'),
(184, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-30 - 2025-08-06 → 2025-08-06 - 2025-08-06', '2025-07-30 13:02:30'),
(185, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-10-03 - 2025-11-03 → 2025-11-03 - 2025-12-03', '2025-07-30 13:02:46'),
(186, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-30 - 2025-07-31 → 2025-07-31 - 2025-07-31', '2025-07-30 13:03:10'),
(187, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-11-03 - 2025-12-03 → 2025-12-03 - 2026-01-03', '2025-07-30 13:04:03'),
(188, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-08-01 - 2025-11-01 → 2025-11-01 - 2026-02-01', '2025-07-30 13:04:28'),
(189, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-06-30 - 2025-07-30 → 2025-07-30 - 2025-08-30', '2025-07-30 13:04:40'),
(190, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-31 - 2025-07-31 → 2025-07-31 - 2025-07-31', '2025-07-30 13:04:47'),
(191, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-31 - 2025-07-31 → 2025-07-31 - 2025-07-31', '2025-07-30 13:04:49'),
(192, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-31 - 2025-07-31 → 2025-07-31 - 2025-07-31', '2025-07-30 13:04:53'),
(193, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-31 - 2025-07-31 → 2025-07-31 - 2025-07-31', '2025-07-30 13:10:44'),
(194, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: Tanah Pasar Martapura, No Register: 0002, dari 2025-08-06 - 2025-08-06 → 2025-08-06 - 2025-08-06', '2025-07-30 13:17:50'),
(195, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-08-06 - 2025-08-06 → 2025-08-06 - 2025-08-06', '2025-07-30 13:18:25'),
(196, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Tanah Pasar Martapura, No.Register: 0002, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n        Tanggal Mulai: 2025-08-06, Tanggal Selesai: 2025-08-06\r\n        → Tanah Pasar Martapura, No.Register: 0002, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n        Tanggal Mulai: 2025-07-30, Tanggal Selesai: 2025-08-06', '2025-07-30 13:18:39'),
(197, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Tanah Pasar Martapura, No.Register: 0002, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n        Tanggal Mulai: 2025-07-30, Tanggal Selesai: 2025-08-06\r\n        → Tanah Pasar Martapura, No.Register: 0002, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n        Tanggal Mulai: 2025-07-30, Tanggal Selesai: 2025-08-13', '2025-07-30 13:18:51'),
(198, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-30 - 2025-08-13 → 2025-08-13 - 2025-08-27', '2025-07-30 13:18:56'),
(199, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Pertokoan CBS, No.Register: 0002, Jenis Perbaikan: 3, Biaya: Rp.3, \r\n        Tanggal Mulai: 2025-07-31, Tanggal Selesai: 2025-07-31\r\n        → Pertokoan CBS, No.Register: 0002, Jenis Perbaikan: 3, Biaya: Rp.3, \r\n        Tanggal Mulai: 2025-07-30, Tanggal Selesai: 2025-07-31', '2025-07-30 13:19:05'),
(200, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-30 - 2025-07-31 → 2025-07-31 - 2025-08-01', '2025-07-30 13:19:10'),
(201, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-31 - 2025-08-01 → 2025-08-01 - 2025-08-02', '2025-07-30 14:16:48'),
(202, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Tanah Pasar Martapura, No Register: 0003, Jenis Perbaikan: 7, \r\n    Biaya: 7, Tanggal Mulai: 2025-07-22, Tanggal Selesai: 2025-08-01, Keterangan: ', '2025-07-30 14:17:14'),
(203, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-22 - 2025-08-01 → 2025-08-01 - 2025-08-11', '2025-07-30 14:17:35'),
(204, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-08-01 - 2025-08-11 → 2025-08-11 - 2025-08-21', '2025-07-30 14:17:46'),
(205, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-08-01 - 2025-08-02 → 2025-08-02 - 2025-08-03', '2025-07-30 14:17:51'),
(206, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Printer, No Register: 0003, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-06-30, Satuan: Unit, Harga Perolehan: Rp.1, \r\n    Lokasi: CS, Umur Ekonomis: 2, Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-07-30 14:19:06');
INSERT INTO `aktivitas` (`id`, `id_user`, `nama`, `level`, `aktivitas`, `waktu`) VALUES
(207, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Printer, No.Register: 0003, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-06-30, Satuan: Unit, \r\n    Harga Perolehan: Rp.1, Lokasi: CS, Umur Ekonomis: 2, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: \r\n    → Printer, No.Register: 0003, Merk: -, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2022-06-15, \r\n    Satuan: Unit, Harga Perolehan: Rp.1, Lokasi: CS, Umur Ekonomis: 2, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-07-30 14:19:31'),
(208, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-08-02 - 2025-08-03 → 2025-08-03 - 2025-08-04', '2025-07-30 14:22:10'),
(209, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-30 - 2025-08-30 → 2025-08-30 - 2025-09-30', '2025-07-30 14:22:28'),
(210, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-08-03 - 2025-08-04 → 2025-08-04 - 2025-08-05', '2025-07-30 14:22:34'),
(211, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-08 - 2025-07-08 → 2025-07-08 - 2025-07-08', '2025-07-30 14:22:44'),
(212, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-08-04 - 2025-08-05 → 2025-08-05 - 2025-08-06', '2025-07-30 14:25:27'),
(213, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kantor Perumda, No Register: 0002, Jenis Perbaikan: 123, \r\n    Biaya: 123, Tanggal Mulai: 2025-07-30, Tanggal Selesai: 2025-08-02, Keterangan: ', '2025-07-30 14:26:19'),
(214, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-30 - 2025-08-02 → 2025-08-02 - 2025-08-05', '2025-07-30 14:27:02'),
(215, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0002, Jenis Perbaikan: 123, Biaya: Rp.123, \r\n        Tanggal Mulai: 2025-08-02, Tanggal Selesai: 2025-08-05\r\n        → Kantor Perumda, No.Register: 0002, Jenis Perbaikan: 123, Biaya: Rp.123, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-07-31', '2025-07-30 14:27:22'),
(216, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-07-29 - 2025-07-31 → 2025-07-31 - 2025-08-02', '2025-07-30 14:27:27'),
(217, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n    Kantor Perumda, No.Register: 0002, Jenis Perbaikan: 123, Biaya: Rp.123, \r\n    Tanggal Mulai: 2025-07-31, Tanggal Selesai: 2025-08-02, Keterangan: ', '2025-07-30 14:27:37'),
(218, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Pertokoan CBS, No Register: 0003, Jenis Perbaikan: 123, \r\n    Biaya: 123, Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-07-31, Keterangan: ', '2025-07-30 14:27:51'),
(219, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Pertokoan CBS, No.Register: 0003, Jenis Perbaikan: 123, Biaya: Rp.123, \r\n        Tanggal Mulai: 2025-07-29, Tanggal Selesai: 2025-07-31\r\n        → Pertokoan CBS, No.Register: 0003, Jenis Perbaikan: 123, Biaya: Rp.123, \r\n        Tanggal Mulai: 2025-08-01, Tanggal Selesai: 2025-08-08', '2025-07-30 14:28:10'),
(220, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-08-05 - 2025-08-06 → 2025-08-06 - 2025-08-07', '2025-07-30 14:28:52'),
(221, 41, 'Admin PERUMDA', 'admin', 'Memperbarui Waktu Perbaikan Aset: , No Register: , dari 2025-08-06 - 2025-08-07 → 2025-08-07 - 2025-08-08', '2025-07-30 14:37:37'),
(222, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Pertokoan CBS, No.Register: 0002, Jenis Perbaikan: 3, Biaya: Rp.3, \r\n        Tanggal Mulai: 2025-08-07, Tanggal Selesai: 2025-08-08\r\n        → Pertokoan CBS, No.Register: 0002, Jenis Perbaikan: 3, Biaya: Rp.3, \r\n        Tanggal Mulai: 2025-07-31, Tanggal Selesai: 2025-08-07', '2025-07-30 14:37:52'),
(223, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Printer, No.Register: 0001, Merk: Canon MX 708, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-10-02, Satuan: Unit, \r\n    Harga Perolehan: Rp.1500000, Lokasi: R. Gudang, Umur Ekonomis: 2, \r\n    Kondisi Barang: KB, Status: Aktif, Keterangan: Dihapus Buku Keuangan\r\n    → Printer, No.Register: 0001, Merk: Canon MX 708, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-10-02, \r\n    Satuan: Unit, Harga Perolehan: Rp.1500000, Lokasi: R. Gudang, Umur Ekonomis: 2, \r\n    Kondisi Barang: KB, Status: Non Aktif, Keterangan: Dihapus Buku Keuangan', '2025-07-31 02:56:41'),
(224, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Meja Counter, No.Register: 0001, Merk: -, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-10-10, Satuan: Unit, \r\n    Harga Perolehan: Rp.2500000, Lokasi: R. Gudang, Umur Ekonomis: 2, \r\n    Kondisi Barang: KB, Status: Aktif, Keterangan: keterangan gudang\r\n    → Meja Counter, No.Register: 0001, Merk: -, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2024-10-10, \r\n    Satuan: Unit, Harga Perolehan: Rp.2500000, Lokasi: R. Gudang, Umur Ekonomis: 2, \r\n    Kondisi Barang: KB, Status: Non Aktif, Keterangan: keterangan gudang', '2025-07-31 02:56:49'),
(225, 41, 'Admin PERUMDA', 'admin', '\r\n            Mengedit Kode Inventaris: \'123\' → \'123\', \r\n            Nama: \'Kendaraan Roda 4\' → \'Kendaraan Roda 4 (DA 1234 MT)\', \r\n            Kategori: \'Barang\' → \'Barang\'', '2025-08-03 15:47:05'),
(226, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Barang: Printer, No.Register: 0003, Merk: -, Cara Perolehan: Pembelian Langsung, \r\n    Tgl Perolehan: 2022-06-15, Satuan: Unit, Harga Perolehan: Rp.1, Lokasi: CS, \r\n    Umur Ekonomis: 2, Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-08-03 18:07:21'),
(227, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Barang: Printer, No.Register: 0002, Merk: -, Cara Perolehan: Pembelian Langsung, \r\n    Tgl Perolehan: 2024-07-17, Satuan: Unit, Harga Perolehan: Rp.12345, Lokasi: Kantor Pusat, \r\n    Umur Ekonomis: 1, Kondisi Barang: B, Status: Aktif, Keterangan: 123123123123', '2025-08-03 18:07:25'),
(228, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Barang: Papan Nama, No.Register: 0001, Merk: -, Cara Perolehan: Pembelian Langsung, \r\n    Tgl Perolehan: 2022-01-15, Satuan: Unit, Harga Perolehan: Rp.1, Lokasi: R. Gudang, \r\n    Umur Ekonomis: 2, Kondisi Barang: B, Status: Aktif, Keterangan: 111111111', '2025-08-03 18:07:28'),
(229, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Barang: Printer, No.Register: 0001, Merk: Canon MX 708, Cara Perolehan: Pembelian Langsung, \r\n    Tgl Perolehan: 2024-10-02, Satuan: Unit, Harga Perolehan: Rp.1500000, Lokasi: R. Gudang, \r\n    Umur Ekonomis: 2, Kondisi Barang: KB, Status: Non Aktif, Keterangan: Dihapus Buku Keuangan', '2025-08-03 18:07:33'),
(230, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Barang: Meja Counter, No.Register: 0001, Merk: -, Cara Perolehan: Pembelian Langsung, \r\n    Tgl Perolehan: 2024-10-10, Satuan: Unit, Harga Perolehan: Rp.2500000, Lokasi: R. Gudang, \r\n    Umur Ekonomis: 2, Kondisi Barang: KB, Status: Non Aktif, Keterangan: keterangan gudang', '2025-08-03 18:07:37'),
(231, 41, 'Admin PERUMDA', 'admin', 'Menghapus Kode Inventaris: \r\n            Kode: \'123\', \r\n            Nama: \'Kendaraan Roda 4 (DA 1234 MT)\', \r\n            Kategori: Barang', '2025-08-03 18:07:55'),
(232, 41, 'Admin PERUMDA', 'admin', 'Menghapus Kode Inventaris: \r\n            Kode: \'02.06.03.05.03\', \r\n            Nama: \'Printer\', \r\n            Kategori: Barang', '2025-08-03 18:08:06'),
(233, 41, 'Admin PERUMDA', 'admin', 'Menghapus Kode Inventaris: \r\n            Kode: \'02.06.02.01.17\', \r\n            Nama: \'Meja Counter\', \r\n            Kategori: Barang', '2025-08-03 18:08:09'),
(234, 41, 'Admin PERUMDA', 'admin', 'Menghapus Kode Inventaris: \r\n            Kode: \'02.06.01.05.06\', \r\n            Nama: \'Papan Nama\', \r\n            Kategori: Barang', '2025-08-03 18:08:12'),
(235, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Kursi Kerja Karyawan, Kategori: Barang', '2025-08-03 18:08:54'),
(236, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Kursi Kerja Karyawan, No Register: 0001, Merk: -, \r\n    Cara Perolehan: Hibah, Tanggal Perolehan: 2014-08-05, Satuan: Buah, Harga Perolehan: Rp.0, \r\n    Lokasi: Area 1, Umur Ekonomis: 4, Kondisi Barang: RB, Status: Non Aktif, Keterangan: ', '2025-08-03 18:13:25'),
(237, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Lokasi: Area 2', '2025-08-03 18:13:52'),
(238, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Kursi Kerja Karyawan, No.Register: 0001, Merk: -, \r\n    Cara Perolehan: Hibah, Tgl Perolehan: 2014-08-05, Satuan: Buah, \r\n    Harga Perolehan: Rp.0, Lokasi: Area 1, Umur Ekonomis: 4, \r\n    Kondisi Barang: RB, Status: Non Aktif, Keterangan: \r\n    → Kursi Kerja Karyawan, No.Register: 0001, Merk: -, Cara Perolehan: Hibah, Tgl Perolehan: 2014-08-05, \r\n    Satuan: Buah, Harga Perolehan: Rp.0, Lokasi: Area 2, Umur Ekonomis: 4, \r\n    Kondisi Barang: RB, Status: Non Aktif, Keterangan: ', '2025-08-03 18:14:05'),
(239, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Kursi Kerja Karyawan, No Register: 0002, Merk: Tiger Manual Hidrolik, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2016-04-06, Satuan: Buah, Harga Perolehan: Rp.1300000, \r\n    Lokasi: Area 2, Umur Ekonomis: 4, Kondisi Barang: RB, Status: Non Aktif, Keterangan: ', '2025-08-03 18:15:43'),
(240, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Lokasi: Area 3', '2025-08-03 18:39:53'),
(241, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    Kursi Kerja Karyawan, No.Register: 0002, Merk: Tiger Manual Hidrolik, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2016-04-06, Satuan: Buah, \r\n    Harga Perolehan: Rp.1300000, Lokasi: Area 2, Umur Ekonomis: 4, \r\n    Kondisi Barang: RB, Status: Non Aktif, Keterangan: \r\n    → Kursi Kerja Karyawan, No.Register: 0002, Merk: Tiger Manual Hidrolik, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2016-04-06, \r\n    Satuan: Buah, Harga Perolehan: Rp.1300000, Lokasi: Area 3, Umur Ekonomis: 4, \r\n    Kondisi Barang: RB, Status: Non Aktif, Keterangan: ', '2025-08-03 18:40:02'),
(242, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: UPS, Kategori: Barang', '2025-08-03 18:41:01'),
(243, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: UPS, No Register: 0001, Merk: ERSYS, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2013-10-24, Satuan: Unit, Harga Perolehan: Rp.875000, \r\n    Lokasi: Area 2, Umur Ekonomis: 4, Kondisi Barang: RB, Status: Non Aktif, Keterangan: baterai drop', '2025-08-03 18:42:08'),
(244, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Meja Kerja, Kategori: Barang', '2025-08-03 18:42:36'),
(245, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Meja Kerja, No Register: 0001, Merk: Mts General, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2011-05-23, Satuan: Buah, Harga Perolehan: Rp.320000, \r\n    Lokasi: Area 2, Umur Ekonomis: 4, Kondisi Barang: RB, Status: Non Aktif, Keterangan: ', '2025-08-03 18:43:30'),
(246, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Mesin Porporasi Elektrik, Kategori: Barang', '2025-08-03 18:44:26'),
(247, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Mesin Porporasi Elektrik, No Register: 0001, Merk: ORPHA, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2012-02-01, Satuan: Unit, Harga Perolehan: Rp.65848325, \r\n    Lokasi: Ruang Operasional, Umur Ekonomis: 4, Kondisi Barang: RB, Status: Non Aktif, Keterangan: ', '2025-08-03 18:45:26'),
(248, 41, 'Admin PERUMDA', 'admin', 'Mengedit Akun: \r\n        (Nama: Admin PERUMDA - Lokasi: R. Gudang - Level: admin) \r\n        → (Nama: Admin PERUMDA - Lokasi: Area 1 - Level: admin)', '2025-08-03 18:54:21'),
(249, 41, 'Admin PERUMDA', 'admin', 'Mengedit Akun: \r\n        (Nama: user1 - Lokasi: Aula - Level: user) \r\n        → (Nama: user1 - Lokasi: Area 1 - Level: user)', '2025-08-03 18:54:33'),
(250, 41, 'Admin PERUMDA', 'admin', 'Mengedit Akun: \r\n        (Nama: user - Lokasi: R. Gudang - Level: user) \r\n        → (Nama: user - Lokasi: Ruang Operasional - Level: user)', '2025-08-03 18:54:43'),
(251, 41, 'Admin PERUMDA', 'admin', 'Mengedit Akun: \r\n        (Nama: jidhan - Lokasi: R. Gudang - Level: admin) \r\n        → (Nama: jidhan - Lokasi: Area 3 - Level: admin)', '2025-08-03 18:55:00'),
(252, 41, 'Admin PERUMDA', 'admin', 'Menghapus Lokasi: \'R. Gudang\'', '2025-08-03 18:55:04'),
(253, 41, 'Admin PERUMDA', 'admin', 'Menghapus Lokasi: \'Aula\'', '2025-08-03 18:55:06'),
(254, 41, 'Admin PERUMDA', 'admin', 'Menghapus Lokasi: \'CS\'', '2025-08-03 18:55:08'),
(255, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Amplifier/Sound System, Kategori: Barang', '2025-08-03 18:57:04'),
(256, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Amplifier/Sound System, No Register: 0001, Merk: TOA, \r\n    Cara Perolehan: Hibah, Tanggal Perolehan: 2014-08-05, Satuan: Unit, Harga Perolehan: Rp.0, \r\n    Lokasi: Area 3, Umur Ekonomis: 4, Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-08-03 18:59:52'),
(257, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Kursi Tamu, Kategori: Barang', '2025-08-03 19:00:14'),
(258, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Kursi Tamu, No Register: 0001, Merk: (Meja), \r\n    Cara Perolehan: Hibah, Tanggal Perolehan: 2014-08-05, Satuan: Buah, Harga Perolehan: Rp.0, \r\n    Lokasi: Area 3, Umur Ekonomis: 4, Kondisi Barang: KB, Status: Aktif, Keterangan: ', '2025-08-03 19:00:59'),
(259, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Lemari Besi Arsip, Kategori: Barang', '2025-08-03 19:01:30'),
(260, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Lemari Besi Arsip, No Register: 0001, Merk: Brother 3 Pintu, \r\n    Cara Perolehan: Hibah, Tanggal Perolehan: 2014-08-05, Satuan: Buah, Harga Perolehan: Rp.0, \r\n    Lokasi: Area 3, Umur Ekonomis: 4, Kondisi Barang: KB, Status: Aktif, Keterangan: ', '2025-08-03 19:02:35'),
(261, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: Kursi Tamu, No Register: 0002, Merk: -, \r\n    Cara Perolehan: Hibah, Tanggal Perolehan: 2014-08-05, Satuan: Buah, Harga Perolehan: Rp.0, \r\n    Lokasi: Area 3, Umur Ekonomis: 4, Kondisi Barang: KB, Status: Aktif, Keterangan: ', '2025-08-03 19:03:35'),
(262, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: UPS, No Register: 0002, Merk: Infroet 1500 VA, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-02-26, Satuan: Unit, Harga Perolehan: Rp.1250000, \r\n    Lokasi: Kantor Pusat, Umur Ekonomis: 4, Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-08-03 19:06:43'),
(263, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Lokasi: Ruang Server', '2025-08-03 19:06:50'),
(264, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    UPS, No.Register: 0002, Merk: Infroet 1500 VA, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-02-26, Satuan: Unit, \r\n    Harga Perolehan: Rp.1250000, Lokasi: Kantor Pusat, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: \r\n    → UPS, No.Register: 0002, Merk: Infroet 1500 VA, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-02-26, \r\n    Satuan: Unit, Harga Perolehan: Rp.1250000, Lokasi: Ruang Server, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: ', '2025-08-03 19:06:59'),
(265, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Barang: UPS, No Register: 0003, Merk: Infroet 600 VA, \r\n    Cara Perolehan: Pembelian Langsung, Tanggal Perolehan: 2025-02-12, Satuan: Unit, Harga Perolehan: Rp.600000, \r\n    Lokasi: Ruang Operasional, Umur Ekonomis: 4, Kondisi Barang: B, Status: Aktif, Keterangan: piket (absensi)', '2025-08-03 19:08:01'),
(266, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Lokasi: Ruang Trantib', '2025-08-03 19:08:10'),
(267, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Barang:\r\n    UPS, No.Register: 0003, Merk: Infroet 600 VA, \r\n    Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-02-12, Satuan: Unit, \r\n    Harga Perolehan: Rp.600000, Lokasi: Ruang Operasional, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: piket (absensi)\r\n    → UPS, No.Register: 0003, Merk: Infroet 600 VA, Cara Perolehan: Pembelian Langsung, Tgl Perolehan: 2025-02-12, \r\n    Satuan: Unit, Harga Perolehan: Rp.600000, Lokasi: Ruang Trantib, Umur Ekonomis: 4, \r\n    Kondisi Barang: B, Status: Aktif, Keterangan: piket (absensi)', '2025-08-03 19:08:30'),
(268, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Tanah: \r\n    Tanah Pasar Martapura, Alamat: test, Tahun: 1, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.54, Luas: 1 m², Nilai Aset: 1500000000, \r\n    Status Kepemilikan: Dikelola Perumda\r\n    Menjadi    -> Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 2010, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.54, Luas: 500 m², Nilai Aset: 1500000000, Status Kepemilikan: Dikelola Perumda', '2025-08-03 19:09:58'),
(269, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Tanah: \r\n    Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 1970, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.54, Luas: 4499 m², Nilai Aset: 2000000000, \r\n    Status Kepemilikan: Milik Perumda\r\n    Menjadi    -> Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 1970, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.54, Luas: 4499 m², Nilai Aset: 2000000000, Status Kepemilikan: Milik Perumda', '2025-08-03 19:10:26'),
(270, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Tanah: \r\n    Tanah Pasar Martapura, Alamat: 1, Tahun: 1, Cara: 1, \r\n    No.Sertifikat: 1, Luas: 1 m², Nilai Aset: 1, \r\n    Status Kepemilikan: 1\r\n    Menjadi    -> Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 2014, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.54, Luas: 1200 m², Nilai Aset: 1250000000, Status Kepemilikan: Milik Perumda', '2025-08-03 19:11:31'),
(271, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Tanah: \r\n    Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 2000, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.54, Luas: 2000 m², Nilai Aset: 1500000000, \r\n    Status Kepemilikan: Dikelola Perumda\r\n    Menjadi    -> Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 2000, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.100, Luas: 2000 m², Nilai Aset: 1500000000, Status Kepemilikan: Dikelola Perumda', '2025-08-03 19:14:58'),
(272, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Tanah: \r\n    Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 2010, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.54, Luas: 500 m², Nilai Aset: 1500000000, \r\n    Status Kepemilikan: Dikelola Perumda\r\n    Menjadi    -> Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 2010, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.15, Luas: 500 m², Nilai Aset: 455000000, Status Kepemilikan: Dikelola Perumda', '2025-08-03 19:15:23'),
(273, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Tanah: \r\n    Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 2014, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.54, Luas: 1200 m², Nilai Aset: 1250000000, \r\n    Status Kepemilikan: Milik Perumda\r\n    Menjadi    -> Tanah Pasar Martapura, Alamat: Jl.A.Yani Km.50, Tahun: 2014, Cara: Penyertaan Modal Pemerintah, \r\n    No.Sertifikat: M.1.2.3.4.142, Luas: 1200 m², Nilai Aset: 1250000000, Status Kepemilikan: Milik Perumda', '2025-08-03 19:15:41'),
(274, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Jabatan: Bendahara Barang, NIK: 136012017, Nama Pejabat: Rahmat Hidayatullah, Divisi: Operasional, Status: Non Aktif', '2025-08-03 19:45:03'),
(275, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Jabatan: Bendahara Barang, NIK: 136012017, Nama Pejabat: Rahmat Hidayatullah, Divisi: Ketatausahaan, Status: Aktif', '2025-08-03 19:45:17'),
(276, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Jabatan: Bendahara Barang, NIK: 136012016, Nama Pejabat: Akmal Luthfi, Divisi: Ketatausahaan, Status: Non Aktif', '2025-08-03 19:45:23'),
(277, 41, 'Admin PERUMDA', 'admin', 'Mengedit Data Jabatan: Bendahara Barang, NIK: 044 022011, Nama Pejabat: Rahmat Hidayatullah, Divisi: Ketatausahaan, Status: Aktif', '2025-08-03 19:46:04'),
(278, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: penambahan - Deskripsi: asd)', '2025-08-03 19:53:00'),
(279, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: penambahan - Deskripsi: 123123132132)', '2025-08-03 19:53:02'),
(280, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user1 - Jenis: penambahan - Deskripsi: 1231321)', '2025-08-03 19:53:04'),
(281, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: maintenance - Deskripsi: 213131)', '2025-08-03 19:53:06'),
(282, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: 123)', '2025-08-03 19:53:08'),
(283, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: 123)', '2025-08-03 19:53:10'),
(284, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: 123)', '2025-08-03 19:53:11'),
(285, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: 123)', '2025-08-03 19:53:13'),
(286, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: 123)', '2025-08-03 19:53:16'),
(287, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: 123)', '2025-08-03 19:53:18'),
(288, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: maintenance - Deskripsi: testtt)', '2025-08-03 19:53:19'),
(289, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: penambahan - Deskripsi: test)', '2025-08-03 19:53:22'),
(290, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user - Jenis: kerusakan - Deskripsi: 3)', '2025-08-03 19:53:24'),
(291, 39, 'user', 'user', 'Mengajukan Pengajuan: Penambahan - Jenis Aset: Aset berjalan - Deskripsi: ingin menambahkan unit laptop di ruang operasional dikarenakan 1 laptop yang ada disini sudah tidak layak pakai', '2025-08-03 19:54:30'),
(292, 39, 'user', 'user', 'Mengajukan Pengajuan: Penambahan - Jenis Aset: Aset berjalan - Deskripsi: lemari besi arsip di ruang operasional', '2025-08-03 20:04:20'),
(293, 39, 'user', 'user', 'Mengajukan Pengajuan: Penambahan - Jenis Aset: Aset berjalan - Deskripsi: mesin porporasi elektrik di ruang operasional', '2025-08-03 20:04:49'),
(294, 40, 'user1', 'user', 'Mengajukan Pengajuan: Maintenance - Jenis Aset: Aset berjalan - Deskripsi: service komputer pak humai di area 1', '2025-08-03 20:06:25'),
(295, 40, 'user1', 'user', 'Mengajukan Pengajuan: Maintenance - Jenis Aset: Aset berjalan - Deskripsi: service komputer bu yanti di area 1', '2025-08-03 20:06:36'),
(296, 40, 'user1', 'user', 'Mengajukan Pengajuan: Maintenance - Jenis Aset: Aset berjalan - Deskripsi: service komputer bu yanti di area 1', '2025-08-03 20:06:36'),
(297, 41, 'Admin PERUMDA', 'admin', 'Menghapus Data Pengajuan: (user1 - Jenis: maintenance - Deskripsi: service komputer bu yanti di area 1)', '2025-08-03 20:07:24'),
(298, 40, 'user1', 'user', 'Mengajukan Pengajuan: Kerusakan - Jenis Aset: Aset berjalan - Deskripsi: printer bu sarifah rusak', '2025-08-03 20:08:14'),
(299, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Lokasi: Ruang Ketatausahaan', '2025-08-03 20:09:13'),
(300, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Akun Baru: (Nama: user2 - Lokasi: Ruang Ketatausahaan - Level: user)', '2025-08-03 20:10:33'),
(301, 47, 'user2', 'user', 'Mengajukan Pengajuan: Maintenance - Jenis Aset: Aset berjalan - Deskripsi: service AC di ruang ketatausahaan', '2025-08-03 20:11:31'),
(302, 41, 'Admin PERUMDA', 'admin', 'Mengubah Status Pengajuan: (user - Jenis: penambahan - Deskripsi: mesin porporasi elektrik di ruang operasional) menjadi Disetujui', '2025-08-03 21:04:09'),
(303, 41, 'Admin PERUMDA', 'admin', 'Mengubah Status Pengajuan: (user - Jenis: penambahan - Deskripsi: ingin menambahkan unit laptop di ruang operasional dikarenakan 1 laptop yang ada disini sudah tidak layak pakai) menjadi Ditolak', '2025-08-03 21:04:16'),
(304, 41, 'Admin PERUMDA', 'admin', 'Mengubah Status Pengajuan: (user2 - Jenis: maintenance - Deskripsi: service AC di ruang ketatausahaan) menjadi Disetujui', '2025-08-03 21:04:21'),
(305, 41, 'Admin PERUMDA', 'admin', 'Mengubah Status Pengajuan: (user1 - Jenis: kerusakan - Deskripsi: printer bu sarifah rusak) menjadi Disetujui', '2025-08-03 21:04:29'),
(306, 41, 'Admin PERUMDA', 'admin', 'Mengubah Status Pengajuan: (user1 - Jenis: maintenance - Deskripsi: service komputer pak humai di area 1) menjadi Disetujui', '2025-08-03 21:04:38'),
(307, 41, 'Admin PERUMDA', 'admin', 'Mengedit Akun: \r\n        (Nama: user - Lokasi: Ruang Operasional - Level: user) \r\n        → (Nama: user - Lokasi: Area 3 - Level: user)', '2025-08-03 21:26:13'),
(308, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Gedung Serbaguna, No.Register: 0001, Jenis Perbaikan: Atap, Biaya: Rp.11000000, \r\n        Tanggal Mulai: 2025-09-28, Tanggal Selesai: 2025-11-28\r\n        → Gedung Serbaguna, No.Register: 0001, Jenis Perbaikan: Atap, Biaya: Rp.11000000, \r\n        Tanggal Mulai: 2025-09-28, Tanggal Selesai: 2025-11-28', '2025-08-07 22:03:49'),
(309, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Kantor Perumda, No.Register: 0001, Jenis Perbaikan: 3, Biaya: Rp.3, \r\n        Tanggal Mulai: 2025-12-03, Tanggal Selesai: 2026-01-03\r\n        → Kantor Perumda, No.Register: 0001, Jenis Perbaikan: Pasang Stiker Kaca, Biaya: Rp.50000000, \r\n        Tanggal Mulai: 2025-08-01, Tanggal Selesai: 2025-08-06', '2025-08-07 22:05:46'),
(310, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Tanah Gudang Martapura, Kategori: Tanah', '2025-08-08 11:40:41'),
(311, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Tanah: Tanah Gudang Martapura, Alamat: JL.A.Yani Km.51, Tahun Perolehan: 2012,\r\n                        Cara Perolehan: Hibah, No.Sertifikat: M.1.2.3.4.200, Luas(m²): 1000, Nilai Aset: 875000000,\r\n                        Status Kepemilikan: Milik Perumda', '2025-08-08 11:42:28'),
(312, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Tanah Parkir Pasar, Kategori: Tanah', '2025-08-08 11:42:52'),
(313, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Tanah: Tanah Parkir Pasar, Alamat: JL.A.Yani Km.51, Tahun Perolehan: 2005,\r\n                        Cara Perolehan: Pembelian, No.Sertifikat: M.1.2.3.4.201, Luas(m²): 750, Nilai Aset: 600000000,\r\n                        Status Kepemilikan: Milik Perumda', '2025-08-08 11:43:53'),
(314, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Tanah Terminal Pasar, Kategori: Tanah', '2025-08-08 11:44:29'),
(315, 41, 'Admin PERUMDA', 'admin', '\r\n            Mengedit Kode Inventaris: \'10.33.55.66.4\' → \'10.33.55.66.4\', \r\n            Nama: \'Tanah Terminal Pasar\' → \'Tanah Terminal Martapura\', \r\n            Kategori: \'Tanah\' → \'Tanah\'', '2025-08-08 11:46:11'),
(316, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Tanah: Tanah Terminal Martapura, Alamat: Jl.Pasar Subuh, Tahun Perolehan: 2018,\r\n                        Cara Perolehan: Penyertaan Modal Pemerintah, No.Sertifikat: M.1.2.3.4.203, Luas(m²): 2200, Nilai Aset: 1800000000,\r\n                        Status Kepemilikan: Milik Perumda', '2025-08-08 11:47:19'),
(317, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Tanah Pasar Subuh Martapura, Kategori: Tanah', '2025-08-08 11:48:12'),
(318, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Tanah: Tanah Pasar Subuh Martapura, Alamat: Jl.Pasar Subuh, Tahun Perolehan: 2010,\r\n                        Cara Perolehan: Penyertaan Modal Pemerintah, No.Sertifikat: M.1.2.3.4.158, Luas(m²): 1600, Nilai Aset: 1000000000,\r\n                        Status Kepemilikan: Dikelola Perumda', '2025-08-08 11:49:09'),
(319, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Tanah Kios Sementara, Kategori: Tanah', '2025-08-08 11:49:31'),
(320, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Tanah: Tanah Kios Sementara, Alamat: Jl.Tanjung Rema Darat, Tahun Perolehan: 2008,\r\n                        Cara Perolehan: Penetapan Pemerintah, No.Sertifikat: M.1.2.3.4.159, Luas(m²): 700, Nilai Aset: 500000000,\r\n                        Status Kepemilikan: Dikelola Perumda', '2025-08-08 11:51:22'),
(321, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Tanah Area Belakang Pasar, Kategori: Tanah', '2025-08-08 11:52:16'),
(322, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Tanah: Tanah Area Belakang Pasar, Alamat: Jl. A. Yani Km.50 Blok C, Tahun Perolehan: 2016,\r\n                        Cara Perolehan: Hibah, No.Sertifikat: M.1.2.3.4.161, Luas(m²): 800, Nilai Aset: 600000000,\r\n                        Status Kepemilikan: Milik Perumda', '2025-08-08 11:52:56'),
(323, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Tanah: Tanah Kios Sementara, Alamat: Jl.Sekumpul Raya, Tahun Perolehan: 2017,\r\n                        Cara Perolehan: Pembelian, No.Sertifikat: M.1.2.3.4.169, Luas(m²): 850, Nilai Aset: 680000000,\r\n                        Status Kepemilikan: Milik Perumda', '2025-08-08 11:55:00'),
(324, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Pasar Subuh Martapura, Kategori: Bangunan', '2025-08-08 12:08:46'),
(325, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Pasar Subuh Martapura, Alamat: Jl.Pasar Subuh, Tahun Perolehan: 2005,\r\n                        Cara Perolehan: Penyertaan Modal Pemerintah, Luas(m²): 1500, Nilai Aset: 1200000000, \r\n                        Kondisi: B, Status Kepemilikan: Milik Perumda', '2025-08-08 12:10:38'),
(326, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Kios Pasar Batuah, Kategori: Bangunan', '2025-08-08 12:11:09'),
(327, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Kios Pasar Batuah, Alamat: Jl. Pendidikan Km.1, Tahun Perolehan: 2010,\r\n                        Cara Perolehan: Hibah, Luas(m²): 800, Nilai Aset: 600000000, \r\n                        Kondisi: B, Status Kepemilikan: Milik Perumda', '2025-08-08 12:12:12'),
(328, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Gedung Serbaguna Pasar, Kategori: Bangunan', '2025-08-08 12:14:05'),
(329, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Gedung Serbaguna Pasar, Alamat: Jl. Sukaramai Martapura, Tahun Perolehan: 2015,\r\n                        Cara Perolehan: Pembelian, Luas(m²): 1200, Nilai Aset: 1000000000, \r\n                        Kondisi: B, Status Kepemilikan: Milik Perumda', '2025-08-08 12:17:26'),
(330, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Blok A Pasar Induk, Kategori: Bangunan', '2025-08-08 12:18:04'),
(331, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Blok A Pasar Induk, Alamat: Jl. Pasar Induk Martapura, Tahun Perolehan: 2013,\r\n                        Cara Perolehan: Penyertaan Modal Pemerintah, Luas(m²): 1100, Nilai Aset: 900000000, \r\n                        Kondisi: KB, Status Kepemilikan: Dikelola Perumda', '2025-08-08 12:18:46'),
(332, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Kios Sementara, Kategori: Bangunan', '2025-08-08 12:19:38'),
(333, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Kios Sementara, Alamat: Jl. Melati Martapura, Tahun Perolehan: 2018,\r\n                        Cara Perolehan: Hibah, Luas(m²): 700, Nilai Aset: 500000000, \r\n                        Kondisi: B, Status Kepemilikan: Milik Perumda', '2025-08-08 12:20:21'),
(334, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Blok B Pasar Induk, Kategori: Bangunan', '2025-08-08 12:21:29'),
(335, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Blok B Pasar Induk, Alamat: Jl. Pasar Induk Martapura, Tahun Perolehan: 2016,\r\n                        Cara Perolehan: Penyertaan Modal Pemerintah, Luas(m²): 1000, Nilai Aset: 850000000, \r\n                        Kondisi: B, Status Kepemilikan: Milik Perumda', '2025-08-08 12:22:23'),
(336, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Gedung Administrasi Pasar, Kategori: Bangunan', '2025-08-08 12:22:50'),
(337, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Gedung Administrasi Pasar, Alamat: Jl. Sekumpul No.10, Tahun Perolehan: 2000,\r\n                        Cara Perolehan: Penetapan Pemerintah, Luas(m²): 900, Nilai Aset: 750000000, \r\n                        Kondisi: KB, Status Kepemilikan: Dikelola Perumda', '2025-08-08 12:25:10'),
(338, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Ruko Pasar Martapura, Kategori: Bangunan', '2025-08-08 12:25:35'),
(339, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Data Bangunan: Ruko Pasar Martapura, Alamat: Jl. A. Yani Km.49, Tahun Perolehan: 2011,\r\n                        Cara Perolehan: Hibah, Luas(m²): 1000, Nilai Aset: 750000000, \r\n                        Kondisi: B, Status Kepemilikan: Milik Perumda', '2025-08-08 12:26:11'),
(340, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Pertokoan CBS, No.Register: 0003, Jenis Perbaikan: 123, Biaya: Rp.123, \r\n        Tanggal Mulai: 2025-08-01, Tanggal Selesai: 2025-08-08\r\n        → Pertokoan CBS, No.Register: 0003, Jenis Perbaikan: Perbaikan Atap Bocor, Biaya: Rp.5000000, \r\n        Tanggal Mulai: 2025-05-10, Tanggal Selesai: 2025-05-15', '2025-08-08 13:39:30'),
(341, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Tanah Pasar Martapura, No.Register: 0003, Jenis Perbaikan: 7, Biaya: Rp.7, \r\n        Tanggal Mulai: 2025-08-11, Tanggal Selesai: 2025-08-21\r\n        → Tanah Pasar Martapura, No.Register: 0003, Jenis Perbaikan: Perataan & Pavingisasi, Biaya: Rp.15000000, \r\n        Tanggal Mulai: 2025-07-01, Tanggal Selesai: 2025-08-10', '2025-08-08 13:40:33'),
(342, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Gedung Serbaguna, No.Register: 0003, Jenis Perbaikan: 5, Biaya: Rp.5, \r\n        Tanggal Mulai: 2025-06-30, Tanggal Selesai: 2025-07-30\r\n        → Gedung Serbaguna, No.Register: 0003, Jenis Perbaikan: Pengecatan Ulang, Biaya: Rp.12000000, \r\n        Tanggal Mulai: 2025-08-01, Tanggal Selesai: 2025-08-05', '2025-08-08 13:41:18'),
(343, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Gedung Serbaguna, No.Register: 0002, Jenis Perbaikan: 4, Biaya: Rp.4, \r\n        Tanggal Mulai: 2025-08-30, Tanggal Selesai: 2025-09-30\r\n        → Gedung Serbaguna, No.Register: 0002, Jenis Perbaikan: Perbaikan Saluran Air, Biaya: Rp.3500000, \r\n        Tanggal Mulai: 2025-07-15, Tanggal Selesai: 2025-07-20', '2025-08-08 13:42:22'),
(344, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Pertokoan CBS, No.Register: 0002, Jenis Perbaikan: 3, Biaya: Rp.3, \r\n        Tanggal Mulai: 2025-07-31, Tanggal Selesai: 2025-08-07\r\n        → Pertokoan CBS, No.Register: 0002, Jenis Perbaikan: Ganti Plafon & Lampu, Biaya: Rp.8000000, \r\n        Tanggal Mulai: 2025-08-05, Tanggal Selesai: 2025-08-12', '2025-08-08 13:43:09'),
(345, 41, 'Admin PERUMDA', 'admin', 'Mengedit Perbaikan Aset:\r\n        Pertokoan CBS, No.Register: 0002, Jenis Perbaikan: Ganti Plafon & Lampu, Biaya: Rp.8000000, \r\n        Tanggal Mulai: 2025-08-05, Tanggal Selesai: 2025-08-12\r\n        → Pertokoan CBS, No.Register: 0002, Jenis Perbaikan: Ganti Plafon & Lampu, Biaya: Rp.8000000, \r\n        Tanggal Mulai: 2025-08-05, Tanggal Selesai: 2025-08-12', '2025-08-08 13:43:22'),
(346, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n    Tanah Pasar Martapura, No.Register: 0002, Jenis Perbaikan: 2, Biaya: Rp.2, \r\n    Tanggal Mulai: 2025-08-13, Tanggal Selesai: 2025-08-27, Keterangan: 2', '2025-08-08 13:43:39'),
(347, 41, 'Admin PERUMDA', 'admin', 'Menghapus Perbaikan Aset:\r\n    Tanah Pasar Martapura, No.Register: 0001, Jenis Perbaikan: 1, Biaya: Rp.1, \r\n    Tanggal Mulai: 2025-07-08, Tanggal Selesai: 2025-07-08, Keterangan: 1', '2025-08-08 13:43:43'),
(348, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kios Pasar Batuah, No Register: 0001, Jenis Perbaikan: Perbaikan Listrik, \r\n    Biaya: 6000000, Tanggal Mulai: 2025-07-25, Tanggal Selesai: 2025-07-30, Keterangan: Konslet instalasi', '2025-08-08 13:44:59'),
(349, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kios Sementara, No Register: 0001, Jenis Perbaikan: Renovasi Pintu Utama, \r\n    Biaya: 2500000, Tanggal Mulai: 2025-08-10, Tanggal Selesai: 2025-08-14, Keterangan: Engsel patah', '2025-08-08 13:45:45'),
(350, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Ruko Blok D, Kategori: Bangunan', '2025-08-08 13:46:37'),
(351, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Kios Kuliner Pasar, Kategori: Bangunan', '2025-08-08 13:46:51'),
(352, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Kode Inventaris: - Nama: Pusat Pelayanan Pasar, Kategori: Bangunan', '2025-08-08 13:47:05'),
(353, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Ruko Blok D, No Register: 0001, Jenis Perbaikan: Cat Interior & Eksterior, \r\n    Biaya: 10000000, Tanggal Mulai: 2025-08-01, Tanggal Selesai: 2025-08-09, Keterangan: Warna Pudar', '2025-08-08 13:47:38'),
(354, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Kios Kuliner Pasar, No Register: 0001, Jenis Perbaikan: Perbaikan Talang Air, \r\n    Biaya: 4000000, Tanggal Mulai: 2025-07-10, Tanggal Selesai: 2025-07-15, Keterangan: Bocor saat hujan', '2025-08-08 13:48:11'),
(355, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Perbaikan Aset: Pusat Pelayanan Pasar, No Register: 0001, Jenis Perbaikan: Perbaikan Lantai Retak, \r\n    Biaya: 7500000, Tanggal Mulai: 2025-08-06, Tanggal Selesai: 2025-08-11, Keterangan: Area pelayanan utama', '2025-08-08 13:48:32'),
(356, 41, 'Admin PERUMDA', 'admin', 'Mengedit Riwayat Bangunan: \r\n        (Kantor Perumda, Tanggal: 2024-02-20, Biaya: 100000000, Keterangan: Perbaikan listrik)\r\n        Menjadi → (Kantor Perumda, Tanggal: 2023-03-15, Biaya: 25000000, Keterangan: Perbaikan sistem AC)', '2025-08-08 18:26:46'),
(357, 41, 'Admin PERUMDA', 'admin', 'Mengedit Riwayat Bangunan: \r\n        (Pertokoan CBS, Tanggal: 2024-11-01, Biaya: 123, Keterangan: Renovasi Atap)\r\n        Menjadi → (Pertokoan CBS, Tanggal: 2024-11-01, Biaya: 123000000, Keterangan: Renovasi Atap)', '2025-08-08 18:27:14'),
(358, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Pasar Subuh Martapura, Tanggal: 2023-08-14, Biaya: Rp.15000000, Keterangan: Perbaikan drainase', '2025-08-08 18:29:58'),
(359, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Kios Pasar Batuah, Tanggal: 2022-12-06, Biaya: Rp.11500000, Keterangan: Penggantian kanopi', '2025-08-08 18:30:21'),
(360, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Gedung Serbaguna Pasar, Tanggal: 2024-02-20, Biaya: Rp.45000000, Keterangan: Instalasi listrik ulang', '2025-08-08 18:30:43'),
(361, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Blok A Pasar Induk, Tanggal: 2025-04-18, Biaya: Rp.60000000, Keterangan: Pemasangan CCTV dan alarm kebakaran', '2025-08-08 18:31:15'),
(362, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Kios Sementara, Tanggal: 2023-01-22, Biaya: Rp.8750000, Keterangan: Perbaikan lantai keramik', '2025-08-08 18:31:41'),
(363, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Blok B Pasar Induk, Tanggal: 2023-07-09, Biaya: Rp.27000000, Keterangan: Pengecatan ulang', '2025-08-08 18:32:00'),
(364, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Gedung Administrasi Pasar, Tanggal: 2022-09-17, Biaya: Rp.19000000, Keterangan: Perbaikan toilet', '2025-08-08 18:32:23'),
(365, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Ruko Pasar Martapura, Tanggal: 2024-05-26, Biaya: Rp.14500000, Keterangan: Penggantian pintu rolling door', '2025-08-08 18:32:49'),
(366, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Ruko Blok D, Tanggal: 2025-06-12, Biaya: Rp.21000000, Keterangan: Renovasi atap bocor', '2025-08-08 18:33:07'),
(367, 41, 'Admin PERUMDA', 'admin', 'Menambahkan Riwayat Bangunan: Kios Kuliner Pasar, Tanggal: 2024-10-03, Biaya: Rp.9000000, Keterangan: Penambahan instalasi air bersih', '2025-08-08 18:33:39');

-- --------------------------------------------------------

--
-- Table structure for table `bangunan`
--

CREATE TABLE `bangunan` (
  `id` int(11) NOT NULL,
  `id_inventaris` int(20) NOT NULL,
  `alamat` text NOT NULL,
  `tahun_perolehan` int(4) NOT NULL,
  `usia_aset` int(3) NOT NULL,
  `cara_perolehan` varchar(250) NOT NULL,
  `luas` int(10) NOT NULL,
  `nilai_aset` bigint(20) NOT NULL,
  `kondisi` char(2) NOT NULL,
  `status_kepemilikan` varchar(200) NOT NULL,
  `keterangan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bangunan`
--

INSERT INTO `bangunan` (`id`, `id_inventaris`, `alamat`, `tahun_perolehan`, `usia_aset`, `cara_perolehan`, `luas`, `nilai_aset`, `kondisi`, `status_kepemilikan`, `keterangan`, `created_at`) VALUES
(1, 32, 'Jl.A.Yani Km.50', 1880, 0, 'Penyertaan Modal Pemerintah', 4499, 2000000000, 'B', 'Dikelola Perumda', '', '2024-10-08 07:23:34'),
(5, 32, 'Jl.A.Yani Km.50', 2000, 0, 'Penyertaan Modal Pemerintah', 2000, 1500000000, 'B', 'Dikelola Perumda', '', '2024-10-31 06:58:38'),
(9, 56, 'Jl.Pasar Subuh', 2005, 0, 'Penyertaan Modal Pemerintah', 1500, 1200000000, 'B', 'Milik Perumda', '', '2025-08-08 04:10:38'),
(10, 57, 'Jl. Pendidikan Km.1', 2010, 0, 'Hibah', 800, 600000000, 'B', 'Milik Perumda', '', '2025-08-08 04:12:12'),
(11, 58, 'Jl. Sukaramai Martapura', 2015, 0, 'Pembelian', 1200, 1000000000, 'B', 'Milik Perumda', '', '2025-08-08 04:17:26'),
(12, 59, 'Jl. Pasar Induk Martapura', 2013, 0, 'Penyertaan Modal Pemerintah', 1100, 900000000, 'KB', 'Dikelola Perumda', '', '2025-08-08 04:18:46'),
(13, 60, 'Jl. Melati Martapura', 2018, 0, 'Hibah', 700, 500000000, 'B', 'Milik Perumda', '', '2025-08-08 04:20:21'),
(14, 61, 'Jl. Pasar Induk Martapura', 2016, 0, 'Penyertaan Modal Pemerintah', 1000, 850000000, 'B', 'Milik Perumda', '', '2025-08-08 04:22:23'),
(15, 62, 'Jl. Sekumpul No.10', 2000, 0, 'Penetapan Pemerintah', 900, 750000000, 'KB', 'Dikelola Perumda', '', '2025-08-08 04:25:10'),
(16, 63, 'Jl. A. Yani Km.49', 2011, 0, 'Hibah', 1000, 750000000, 'B', 'Milik Perumda', '', '2025-08-08 04:26:11');

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `no_register` varchar(5) NOT NULL,
  `merk` varchar(50) NOT NULL,
  `cara_perolehan` varchar(20) NOT NULL,
  `tgl_perolehan` date NOT NULL,
  `satuan` varchar(10) NOT NULL,
  `kondisi_barang` char(2) NOT NULL,
  `harga_perolehan` int(11) NOT NULL,
  `id_lokasi` int(10) NOT NULL,
  `keterangan` text NOT NULL,
  `gambar` varchar(200) NOT NULL,
  `id_inventaris` int(20) NOT NULL,
  `umur_ekonomis` int(1) NOT NULL,
  `status_barang` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_seen` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `no_register`, `merk`, `cara_perolehan`, `tgl_perolehan`, `satuan`, `kondisi_barang`, `harga_perolehan`, `id_lokasi`, `keterangan`, `gambar`, `id_inventaris`, `umur_ekonomis`, `status_barang`, `created_at`, `is_seen`) VALUES
(118, '0001', 'Acer Aspire V5 Touch', 'Pembelian Langsung', '2025-05-08', 'Unit', 'B', 6600000, 10, 'Pa Mailani', '', 42, 4, 'Aktif', '2025-07-15 11:01:35', 0),
(119, '0002', 'Acer Aspire V5 Touch', 'Pembelian Langsung', '2025-05-05', 'Unit', 'B', 6600000, 11, 'pa humaidi', '', 42, 4, 'Aktif', '2025-07-15 13:37:22', 0),
(126, '0001', '-', 'Hibah', '2014-08-05', 'Buah', 'RB', 0, 12, '', '', 43, 4, 'Non Aktif', '2025-08-03 10:13:25', 0),
(127, '0002', 'Tiger Manual Hidrolik', 'Pembelian Langsung', '2016-04-06', 'Buah', 'RB', 1300000, 13, '', '', 43, 4, 'Non Aktif', '2025-08-03 10:15:43', 0),
(128, '0001', 'ERSYS', 'Pembelian Langsung', '2013-10-24', 'Unit', 'RB', 875000, 12, 'baterai drop', '', 44, 4, 'Non Aktif', '2025-08-03 10:42:08', 0),
(129, '0001', 'Mts General', 'Pembelian Langsung', '2011-05-23', 'Buah', 'RB', 320000, 12, '', '', 45, 4, 'Non Aktif', '2025-08-03 10:43:30', 0),
(130, '0001', 'ORPHA', 'Pembelian Langsung', '2012-02-01', 'Unit', 'RB', 65848325, 10, '', '', 46, 4, 'Non Aktif', '2025-08-03 10:45:26', 0),
(131, '0001', 'TOA', 'Hibah', '2014-08-05', 'Unit', 'B', 0, 13, '', '', 47, 4, 'Aktif', '2025-08-03 10:59:52', 0),
(132, '0001', '(Meja)', 'Hibah', '2014-08-05', 'Buah', 'KB', 0, 13, '', '', 48, 4, 'Aktif', '2025-08-03 11:00:59', 0),
(133, '0001', 'Brother 3 Pintu', 'Hibah', '2014-08-05', 'Buah', 'KB', 0, 13, '', '', 49, 4, 'Aktif', '2025-08-03 11:02:35', 0),
(134, '0002', '-', 'Hibah', '2014-08-05', 'Buah', 'KB', 0, 13, '', '', 48, 4, 'Aktif', '2025-08-03 11:03:35', 0),
(135, '0002', 'Infroet 1500 VA', 'Pembelian Langsung', '2025-02-26', 'Unit', 'B', 1250000, 14, '', '', 44, 4, 'Aktif', '2025-08-03 11:06:43', 0),
(136, '0003', 'Infroet 600 VA', 'Pembelian Langsung', '2025-02-12', 'Unit', 'B', 600000, 15, 'piket (absensi)', '', 44, 4, 'Aktif', '2025-08-03 11:08:01', 0);

-- --------------------------------------------------------

--
-- Table structure for table `divisi`
--

CREATE TABLE `divisi` (
  `id` int(11) NOT NULL,
  `nama_divisi` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `divisi`
--

INSERT INTO `divisi` (`id`, `nama_divisi`) VALUES
(18, 'Direktur'),
(20, 'Ketatausahaan'),
(22, 'Operasional'),
(23, 'Keuangan'),
(24, 'Umum');

-- --------------------------------------------------------

--
-- Table structure for table `inventaris`
--

CREATE TABLE `inventaris` (
  `id` int(11) NOT NULL,
  `kode_inventaris` varchar(20) NOT NULL,
  `nama_inventaris` varchar(100) NOT NULL,
  `kategori` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `inventaris`
--

INSERT INTO `inventaris` (`id`, `kode_inventaris`, `nama_inventaris`, `kategori`) VALUES
(31, '10.33.55.66.1', 'Tanah Pasar Martapura', 2),
(32, '10.33.55.66.34', 'Pertokoan CBS', 3),
(36, '11.33.55.66.2', 'Gedung Serbaguna', 3),
(37, '12.34.56.78.90', 'Kantor Perumda', 3),
(42, '02.06.03.02.02', 'Laptop', 1),
(43, '02.06.04.03.08', 'Kursi Kerja Karyawan', 1),
(44, '02.07.01.01.52', 'UPS', 1),
(45, '02.06.04.01.05', 'Meja Kerja', 1),
(46, '02.06.01.05.026', 'Mesin Porporasi Elektrik', 1),
(47, '02.07.02.01.04.0002', 'Amplifier/Sound System', 1),
(48, '02.06.02.01.49', 'Kursi Tamu', 1),
(49, '02.06.01.04.01', 'Lemari Besi Arsip', 1),
(50, '10.33.55.66.2', 'Tanah Gudang Martapura', 2),
(51, '10.33.55.66.3', 'Tanah Parkir Pasar', 2),
(52, '10.33.55.66.4', 'Tanah Terminal Martapura', 2),
(53, '10.33.55.66.5', 'Tanah Pasar Subuh Martapura', 2),
(54, '10.33.55.66.9', 'Tanah Kios Sementara', 2),
(55, '10.33.55.66.11', 'Tanah Area Belakang Pasar', 2),
(56, '10.33.55.66.35', 'Pasar Subuh Martapura', 3),
(57, '10.33.55.66.36', 'Kios Pasar Batuah', 3),
(58, '10.33.55.66.37', 'Gedung Serbaguna Pasar', 3),
(59, '10.33.55.66.38', 'Blok A Pasar Induk', 3),
(60, '10.33.55.66.39', 'Kios Sementara', 3),
(61, '10.33.55.66.40', 'Blok B Pasar Induk', 3),
(62, '10.33.55.66.41', 'Gedung Administrasi Pasar', 3),
(63, '10.33.55.66.43', 'Ruko Pasar Martapura', 3),
(64, '10.33.55.66.50', 'Ruko Blok D', 3),
(65, '10.33.55.66.44', 'Kios Kuliner Pasar', 3),
(66, '10.33.55.66.47', 'Pusat Pelayanan Pasar', 3);

-- --------------------------------------------------------

--
-- Table structure for table `jabatan`
--

CREATE TABLE `jabatan` (
  `id` int(11) NOT NULL,
  `nama_pejabat` varchar(250) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama_jabatan` varchar(50) NOT NULL,
  `id_divisi` int(5) NOT NULL,
  `status` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jabatan`
--

INSERT INTO `jabatan` (`id`, `nama_pejabat`, `nik`, `nama_jabatan`, `id_divisi`, `status`, `created_at`) VALUES
(4, 'Akmal Luthfi', '136012016', 'Bendahara Barang', 20, 'Non Aktif', '2024-10-03 01:39:34'),
(5, 'Rusdiansyah, SE', '120012015', 'Direktur', 18, 'Aktif', '2024-10-03 01:40:29'),
(6, 'Rahmat Hidayatullah', '044 022011', 'Bendahara Barang', 20, 'Aktif', '2024-10-03 03:02:13'),
(7, 'GUSTI ZAINAL ILMI, SE', '006 012010', 'Kepala Bidang Ketatausahaan', 20, 'Aktif', '2024-10-11 01:27:11');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id` int(11) NOT NULL,
  `nama_lokasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id`, `nama_lokasi`) VALUES
(7, 'Kantor Pusat'),
(10, 'Ruang Operasional'),
(11, 'Area 1'),
(12, 'Area 2'),
(13, 'Area 3'),
(14, 'Ruang Server'),
(15, 'Ruang Trantib'),
(16, 'Ruang Ketatausahaan');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id`, `user_id`, `pesan`, `is_read`, `created_at`) VALUES
(1, 39, 'Pengajuan Anda (penambahan - asd) telah dihapus oleh admin.', 0, '2025-08-03 19:53:00'),
(2, 39, 'Pengajuan Anda (penambahan - 123123132132) telah dihapus oleh admin.', 0, '2025-08-03 19:53:02'),
(3, 40, 'Pengajuan Anda (penambahan - 1231321) telah dihapus oleh admin.', 0, '2025-08-03 19:53:04'),
(4, 39, 'Pengajuan Anda (maintenance - 213131) telah dihapus oleh admin.', 0, '2025-08-03 19:53:06'),
(5, 39, 'Pengajuan Anda (kerusakan - 123) telah dihapus oleh admin.', 0, '2025-08-03 19:53:08'),
(6, 39, 'Pengajuan Anda (kerusakan - 123) telah dihapus oleh admin.', 0, '2025-08-03 19:53:10'),
(7, 39, 'Pengajuan Anda (kerusakan - 123) telah dihapus oleh admin.', 0, '2025-08-03 19:53:11'),
(8, 39, 'Pengajuan Anda (kerusakan - 123) telah dihapus oleh admin.', 0, '2025-08-03 19:53:13'),
(9, 39, 'Pengajuan Anda (kerusakan - 123) telah dihapus oleh admin.', 0, '2025-08-03 19:53:16'),
(10, 39, 'Pengajuan Anda (kerusakan - 123) telah dihapus oleh admin.', 0, '2025-08-03 19:53:18'),
(11, 39, 'Pengajuan Anda (maintenance - testtt) telah dihapus oleh admin.', 0, '2025-08-03 19:53:19'),
(12, 39, 'Pengajuan Anda (penambahan - test) telah dihapus oleh admin.', 0, '2025-08-03 19:53:22'),
(13, 39, 'Pengajuan Anda (kerusakan - 3) telah dihapus oleh admin.', 0, '2025-08-03 19:53:24'),
(14, 40, 'Pengajuan Anda (maintenance - service komputer bu yanti di area 1) telah dihapus oleh admin.', 0, '2025-08-03 20:07:24'),
(15, 39, 'Status pengajuan Anda (penambahan - mesin porporasi elektrik di ruang operasional) telah disetujui.', 0, '2025-08-03 21:04:09'),
(16, 39, 'Status pengajuan Anda (penambahan - ingin menambahkan unit laptop di ruang operasional dikarenakan 1 laptop yang ada disini sudah tidak layak pakai) telah ditolak.', 0, '2025-08-03 21:04:16'),
(17, 47, 'Status pengajuan Anda (maintenance - service AC di ruang ketatausahaan) telah disetujui.', 0, '2025-08-03 21:04:21'),
(18, 40, 'Status pengajuan Anda (kerusakan - printer bu sarifah rusak) telah disetujui.', 0, '2025-08-03 21:04:29'),
(19, 40, 'Status pengajuan Anda (maintenance - service komputer pak humai di area 1) telah disetujui.', 0, '2025-08-03 21:04:38');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `jenis_pengajuan` enum('penambahan','maintenance','kerusakan','') NOT NULL,
  `jenis_aset` varchar(50) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(200) NOT NULL,
  `status` enum('pending','disetujui','ditolak','') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `seen` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan`
--

INSERT INTO `pengajuan` (`id`, `user_id`, `jenis_pengajuan`, `jenis_aset`, `deskripsi`, `gambar`, `status`, `created_at`, `seen`) VALUES
(29, 39, 'kerusakan', NULL, 'komputer rusak berat', 'image_2025-02-09_160523790.png', 'ditolak', '2025-02-09 08:05:24', 0),
(30, 40, 'maintenance', NULL, 'perbaikan printer', 'IMG_20230201_072936-1.jpg', 'disetujui', '2025-02-10 02:43:23', 0),
(51, 39, 'penambahan', 'aset_berjalan', 'ingin menambahkan unit laptop di ruang operasional dikarenakan 1 laptop yang ada disini sudah tidak layak pakai', '', 'ditolak', '2025-08-03 11:54:30', 0),
(52, 39, 'penambahan', 'aset_berjalan', 'lemari besi arsip di ruang operasional', '', 'pending', '2025-08-03 12:04:20', 0),
(53, 39, 'penambahan', 'aset_berjalan', 'mesin porporasi elektrik di ruang operasional', '', 'disetujui', '2025-08-03 12:04:49', 0),
(54, 40, 'maintenance', 'aset_berjalan', 'service komputer pak humai di area 1', '', 'disetujui', '2025-08-03 12:06:25', 0),
(56, 40, 'maintenance', 'aset_berjalan', 'service komputer bu yanti di area 1', '', 'pending', '2025-08-03 12:06:36', 0),
(57, 40, 'kerusakan', 'aset_berjalan', 'printer bu sarifah rusak', '', 'disetujui', '2025-08-03 12:08:14', 0),
(58, 47, 'maintenance', 'aset_berjalan', 'service AC di ruang ketatausahaan', '', 'disetujui', '2025-08-03 12:11:31', 0);

-- --------------------------------------------------------

--
-- Table structure for table `perbaikan_aset`
--

CREATE TABLE `perbaikan_aset` (
  `id` int(11) NOT NULL,
  `no_register` varchar(5) NOT NULL,
  `id_inventaris` int(20) NOT NULL,
  `jenis_perbaikan` varchar(255) NOT NULL,
  `biaya` int(11) NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_seen` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perbaikan_aset`
--

INSERT INTO `perbaikan_aset` (`id`, `no_register`, `id_inventaris`, `jenis_perbaikan`, `biaya`, `tgl_mulai`, `tgl_selesai`, `keterangan`, `created_at`, `updated_at`, `is_seen`) VALUES
(8, '0001', 32, 'Atap', 50000000, '2025-11-01', '2026-02-01', '', '2025-07-29 07:51:50', '2025-07-30 06:25:04', 0),
(9, '0001', 36, 'Atap', 11000000, '2025-09-28', '2025-11-28', '', '2025-07-29 08:06:11', '2025-08-07 14:03:49', 0),
(16, '0001', 37, 'Pasang Stiker Kaca', 50000000, '2025-08-01', '2025-08-06', '', '2025-07-29 18:30:30', '2025-08-07 14:05:46', 0),
(20, '0002', 32, 'Ganti Plafon & Lampu', 8000000, '2025-08-05', '2025-08-12', 'Area toko tengah', '2025-07-29 19:07:53', '2025-08-08 05:43:22', 0),
(21, '0002', 36, 'Perbaikan Saluran Air', 3500000, '2025-07-15', '2025-07-20', 'Saluran tersumbat', '2025-07-29 19:08:26', '2025-08-08 05:42:22', 0),
(22, '0003', 36, 'Pengecatan Ulang', 12000000, '2025-08-01', '2025-08-05', 'Dinding luar gedung', '2025-07-29 19:12:53', '2025-08-08 05:41:18', 0),
(23, '0001', 31, 'Perataan & Pavingisasi', 15000000, '2025-07-01', '2025-08-10', 'Jalan akses diperbaiki', '2025-07-30 06:17:14', '2025-08-08 05:43:43', 0),
(25, '0003', 32, 'Perbaikan Atap Bocor', 5000000, '2025-05-10', '2025-05-15', 'Genteng diganti sebagian', '2025-07-30 06:27:51', '2025-08-08 05:39:30', 0),
(26, '0001', 57, 'Perbaikan Listrik', 6000000, '2025-07-25', '2025-07-30', 'Konslet instalasi', '2025-08-08 05:44:59', '2025-08-08 05:44:59', 0),
(27, '0001', 60, 'Renovasi Pintu Utama', 2500000, '2025-08-10', '2025-08-14', 'Engsel patah', '2025-08-08 05:45:45', '2025-08-08 05:45:45', 0),
(28, '0001', 64, 'Cat Interior & Eksterior', 10000000, '2025-08-01', '2025-08-09', 'Warna Pudar', '2025-08-08 05:47:38', '2025-08-08 05:47:38', 0),
(29, '0001', 65, 'Perbaikan Talang Air', 4000000, '2025-07-10', '2025-07-15', 'Bocor saat hujan', '2025-08-08 05:48:11', '2025-08-08 05:48:11', 0),
(30, '0001', 66, 'Perbaikan Lantai Retak', 7500000, '2025-08-06', '2025-08-11', 'Area pelayanan utama', '2025-08-08 05:48:32', '2025-08-08 05:48:32', 0);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_bangunan`
--

CREATE TABLE `riwayat_bangunan` (
  `id` int(11) NOT NULL,
  `id_inventaris` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text NOT NULL,
  `biaya` int(11) NOT NULL,
  `gambar` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_bangunan`
--

INSERT INTO `riwayat_bangunan` (`id`, `id_inventaris`, `tanggal`, `keterangan`, `biaya`, `gambar`, `created_at`) VALUES
(1, 32, '2024-11-01', 'Renovasi Atap', 123000000, '', '2024-11-01 02:31:55'),
(3, 36, '2022-05-10', 'Pengecatan ulang', 250000000, '', '2025-03-25 21:54:23'),
(4, 37, '2023-03-15', 'Perbaikan sistem AC', 25000000, '', '2025-03-25 21:55:02'),
(7, 56, '2023-08-14', 'Perbaikan drainase', 15000000, '', '2025-08-08 10:29:58'),
(8, 57, '2022-12-06', 'Penggantian kanopi', 11500000, '', '2025-08-08 10:30:21'),
(9, 58, '2024-02-20', 'Instalasi listrik ulang', 45000000, '', '2025-08-08 10:30:43'),
(10, 59, '2025-04-18', 'Pemasangan CCTV dan alarm kebakaran', 60000000, '', '2025-08-08 10:31:15'),
(11, 60, '2023-01-22', 'Perbaikan lantai keramik', 8750000, '', '2025-08-08 10:31:41'),
(12, 61, '2023-07-09', 'Pengecatan ulang', 27000000, '', '2025-08-08 10:32:00'),
(13, 62, '2022-09-17', 'Perbaikan toilet', 19000000, '', '2025-08-08 10:32:23'),
(14, 63, '2024-05-26', 'Penggantian pintu rolling door', 14500000, '', '2025-08-08 10:32:49'),
(15, 64, '2025-06-12', 'Renovasi atap bocor', 21000000, '', '2025-08-08 10:33:07'),
(16, 65, '2024-10-03', 'Penambahan instalasi air bersih', 9000000, '', '2025-08-08 10:33:39');

-- --------------------------------------------------------

--
-- Table structure for table `tanah`
--

CREATE TABLE `tanah` (
  `id` int(11) NOT NULL,
  `id_inventaris` int(20) NOT NULL,
  `alamat` text NOT NULL,
  `tahun_perolehan` int(4) NOT NULL,
  `usia_aset` int(3) NOT NULL,
  `cara_perolehan` varchar(250) NOT NULL,
  `no_sertifikat` varchar(20) NOT NULL,
  `luas` int(10) NOT NULL,
  `nilai_aset` bigint(20) NOT NULL,
  `status_kepemilikan` varchar(200) NOT NULL,
  `keterangan` text NOT NULL,
  `file_dokumen` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanah`
--

INSERT INTO `tanah` (`id`, `id_inventaris`, `alamat`, `tahun_perolehan`, `usia_aset`, `cara_perolehan`, `no_sertifikat`, `luas`, `nilai_aset`, `status_kepemilikan`, `keterangan`, `file_dokumen`, `created_at`) VALUES
(2, 31, 'Jl.A.Yani Km.50', 1970, 0, 'Penyertaan Modal Pemerintah', 'M.1.2.3.4.54', 4499, 2000000000, 'Milik Perumda', 'HGB', '', '2024-10-07 02:15:19'),
(7, 31, 'Jl.A.Yani Km.50', 2000, 0, 'Penyertaan Modal Pemerintah', 'M.1.2.3.4.100', 2000, 1500000000, 'Dikelola Perumda', '', '', '2024-10-31 06:59:35'),
(9, 31, 'Jl.A.Yani Km.50', 2010, 0, 'Penyertaan Modal Pemerintah', 'M.1.2.3.4.15', 500, 455000000, 'Dikelola Perumda', '', '', '2025-07-08 05:40:35'),
(10, 31, 'Jl.A.Yani Km.50', 2014, 0, 'Penyertaan Modal Pemerintah', 'M.1.2.3.4.142', 1200, 1250000000, 'Milik Perumda', '', '', '2025-07-08 05:44:46'),
(13, 50, 'JL.A.Yani Km.51', 2012, 0, 'Hibah', 'M.1.2.3.4.200', 1000, 875000000, 'Milik Perumda', '', '', '2025-08-08 03:42:28'),
(14, 51, 'JL.A.Yani Km.51', 2005, 0, 'Pembelian', 'M.1.2.3.4.201', 750, 600000000, 'Milik Perumda', '', '', '2025-08-08 03:43:53'),
(15, 52, 'Jl.Pasar Subuh', 2018, 0, 'Penyertaan Modal Pemerintah', 'M.1.2.3.4.203', 2200, 1800000000, 'Milik Perumda', '', '', '2025-08-08 03:47:19'),
(16, 53, 'Jl.Pasar Subuh', 2010, 0, 'Penyertaan Modal Pemerintah', 'M.1.2.3.4.158', 1600, 1000000000, 'Dikelola Perumda', '', '', '2025-08-08 03:49:09'),
(17, 54, 'Jl.Tanjung Rema Darat', 2008, 0, 'Penetapan Pemerintah', 'M.1.2.3.4.159', 700, 500000000, 'Dikelola Perumda', '', '', '2025-08-08 03:51:22'),
(18, 55, 'Jl. A. Yani Km.50 Blok C', 2016, 0, 'Hibah', 'M.1.2.3.4.161', 800, 600000000, 'Milik Perumda', '', '', '2025-08-08 03:52:56'),
(19, 54, 'Jl.Sekumpul Raya', 2017, 0, 'Pembelian', 'M.1.2.3.4.169', 850, 680000000, 'Milik Perumda', '', '', '2025-08-08 03:55:00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `password` varchar(250) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_telpon` varchar(25) DEFAULT NULL,
  `id_lokasi` int(11) NOT NULL,
  `level` varchar(50) DEFAULT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `nama`, `password`, `email`, `alamat`, `no_telpon`, `id_lokasi`, `level`, `keterangan`) VALUES
(1, 'jidhan', 'jidhan', '$2y$10$AXk4rBbZeWXKkHXtPK2DLud2WZXSUCvY6m/LQbAF17HTWeNlIDABS', 'ajidhantedhante@gmail.com', 'Martapura', '081345278780', 13, 'admin', 'pw : jidhan'),
(39, 'user', 'user', '$2y$10$zyB6XMH5fayTFW76DJ6wgOm.qxzzhu/2OkzLfxEkhaDhl/QldaJlC', '', '', '', 13, 'user', 'pw : user'),
(40, 'user1', 'user1', '$2y$10$bGAoYgvHZKFxGN2XBqBPmOD315vY/lOEfQrzBikaqy1mhJqx0a2Du', '', '', '', 11, 'user', 'pw : user1'),
(41, 'admin', 'Admin PERUMDA', '$2y$10$BhGTd6iru.XzaQozzRxJY.Ct7mAmrNJCJP2Gp4pXQaYs1fnk2P84O', '', '', '', 11, 'admin', 'pw : admin'),
(47, 'user2', 'user2', '$2y$10$21FnmdlKS5xb8JkNVhAYKuniECYOXHuru/hQ2nuNCgUhciTV/pYHy', '', '', '', 16, 'user', 'pw : user2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aktivitas`
--
ALTER TABLE `aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `bangunan`
--
ALTER TABLE `bangunan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_inventaris` (`id_inventaris`);

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_lokasi` (`id_lokasi`,`id_inventaris`),
  ADD KEY `kode_inventaris` (`id_inventaris`),
  ADD KEY `id_inventaris` (`id_inventaris`);

--
-- Indexes for table `divisi`
--
ALTER TABLE `divisi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventaris`
--
ALTER TABLE `inventaris`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kode_inventaris` (`kode_inventaris`,`nama_inventaris`);

--
-- Indexes for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_divisi` (`id_divisi`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `perbaikan_aset`
--
ALTER TABLE `perbaikan_aset`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_inventaris` (`id_inventaris`);

--
-- Indexes for table `riwayat_bangunan`
--
ALTER TABLE `riwayat_bangunan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_inventaris` (`id_inventaris`);

--
-- Indexes for table `tanah`
--
ALTER TABLE `tanah`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_inventaris` (`id_inventaris`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_lokasi` (`id_lokasi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aktivitas`
--
ALTER TABLE `aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=368;

--
-- AUTO_INCREMENT for table `bangunan`
--
ALTER TABLE `bangunan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `divisi`
--
ALTER TABLE `divisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `inventaris`
--
ALTER TABLE `inventaris`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `perbaikan_aset`
--
ALTER TABLE `perbaikan_aset`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `riwayat_bangunan`
--
ALTER TABLE `riwayat_bangunan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tanah`
--
ALTER TABLE `tanah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aktivitas`
--
ALTER TABLE `aktivitas`
  ADD CONSTRAINT `aktivitas_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);

--
-- Constraints for table `bangunan`
--
ALTER TABLE `bangunan`
  ADD CONSTRAINT `bangunan_ibfk_1` FOREIGN KEY (`id_inventaris`) REFERENCES `inventaris` (`id`);

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id`),
  ADD CONSTRAINT `barang_ibfk_2` FOREIGN KEY (`id_inventaris`) REFERENCES `inventaris` (`id`);

--
-- Constraints for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD CONSTRAINT `jabatan_ibfk_1` FOREIGN KEY (`id_divisi`) REFERENCES `divisi` (`id`);

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD CONSTRAINT `pengajuan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `perbaikan_aset`
--
ALTER TABLE `perbaikan_aset`
  ADD CONSTRAINT `perbaikan_aset_ibfk_1` FOREIGN KEY (`id_inventaris`) REFERENCES `inventaris` (`id`);

--
-- Constraints for table `riwayat_bangunan`
--
ALTER TABLE `riwayat_bangunan`
  ADD CONSTRAINT `riwayat_bangunan_ibfk_1` FOREIGN KEY (`id_inventaris`) REFERENCES `inventaris` (`id`);

--
-- Constraints for table `tanah`
--
ALTER TABLE `tanah`
  ADD CONSTRAINT `tanah_ibfk_1` FOREIGN KEY (`id_inventaris`) REFERENCES `inventaris` (`id`);

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
