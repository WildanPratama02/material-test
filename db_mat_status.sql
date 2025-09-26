-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Sep 2025 pada 01.52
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
-- Database: `db_mat_status`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `permissions`
--

INSERT INTO `permissions` (`id`, `name`) VALUES
(1, 'view_dashboard'),
(2, 'view_data'),
(3, 'input_data'),
(4, 'input_quality_only'),
(5, 'edit_data'),
(6, 'delete_data'),
(7, 'view_report');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'quality'),
(3, 'user');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(2, 1),
(2, 2),
(2, 4),
(2, 7),
(3, 1),
(3, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_color`
--

CREATE TABLE `tb_color` (
  `id_color` int(11) NOT NULL,
  `color_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_color`
--

INSERT INTO `tb_color` (`id_color`, `color_name`) VALUES
(1, 'CORE BLACK'),
(2, 'OFF WHITE'),
(3, 'SANDY PINK'),
(4, 'BETTER SCARLET'),
(5, 'FTWR WHITE'),
(6, 'SILVER');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_colorcoding`
--

CREATE TABLE `tb_colorcoding` (
  `model_number` varchar(255) NOT NULL,
  `model_name` varchar(255) NOT NULL,
  `material_way_id` varchar(255) NOT NULL,
  `article_number` varchar(255) NOT NULL,
  `color_combination` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `last_number` varchar(255) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_colorcoding`
--

INSERT INTO `tb_colorcoding` (`model_number`, `model_name`, `material_way_id`, `article_number`, `color_combination`, `gender`, `last_number`, `date`) VALUES
('253423', 'runfalcon 5 tr', 'dfsfs', 'sfdsfds', 'df3543', 'Male', '32534t', '2025-08-13'),
('LZG07', 'SUPERNOVA', '251655986', 'IG8734', 'WHITE', 'Female', '67879-7', '2025-07-03'),
('LZG08', 'SUPERNOVA 03', 'test', 'test 02', 'BLACK', 'Male', '67879-4', '2025-07-01'),
('TEST', 'TWEST', 'TEST3', 'TEST3', 'HIJAU', 'Male', '6784379-4', '2025-07-01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_detil_colorcoding`
--

CREATE TABLE `tb_detil_colorcoding` (
  `id_mat` int(11) NOT NULL,
  `model_number` varchar(255) NOT NULL,
  `material_name` varchar(255) NOT NULL,
  `pantone_color` varchar(255) NOT NULL,
  `shoepart` varchar(255) NOT NULL,
  `supplier` varchar(255) NOT NULL,
  `img` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_detil_colorcoding`
--

INSERT INTO `tb_detil_colorcoding` (`id_mat`, `model_number`, `material_name`, `pantone_color`, `shoepart`, `supplier`, `img`) VALUES
(1, 'TEST', 'test', 'test1', 'test1', 'test', 0x494d472d36383662373136353665613939352e35323734333336332e6a7067),
(3, 'TEST', 'EXO SUEDE REC DMFa FREE-EPM 5/1,2MM', 'FTWR WHITE/01F7', 'Toe Box', 'HYUN DAE SIK MO CO.,LTD.', 0x494d472d36383662373730623363323365372e30303035303533312e6a7067),
(4, 'TEST', 'YH H 29 W 1 - EPM 5', 'FTWR WHITE/01F7', 'Tongue', 'YEE CHAIN INTERNATIONAL CO LTD', 0x494d472d36383663383431633831663161372e32333433303433312e6a7067),
(5, 'TEST', 'PH S WS29 P - EPM 5', 'FTWR WHITE/01F7', 'Collar Lining', 'TAIWAN PAIHO LIMITED', 0x494d472d36383663383464303261623931392e35373038353235332e6a7067);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_file`
--

CREATE TABLE `tb_file` (
  `id_file` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_file`
--

INSERT INTO `tb_file` (`id_file`, `nama_file`, `file_path`) VALUES
(4, 'CV.pdf', '../uploads/1754987477_689afbd5d2b9b_CV.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_material`
--

CREATE TABLE `tb_material` (
  `id_material` int(11) NOT NULL,
  `material_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_material`
--

INSERT INTO `tb_material` (`id_material`, `material_name`) VALUES
(1, 'OUTDOOR LINING (MAP-COW LINING) - Softness'),
(2, 'PREMIER (Not for Infant)'),
(3, 'WORKOUT'),
(4, 'PASSION'),
(5, 'SLIK SUEDE');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_material_status`
--

CREATE TABLE `tb_material_status` (
  `id_material` varchar(250) NOT NULL,
  `date` date NOT NULL,
  `artikel` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `material_name` varchar(100) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `color_name` varchar(100) NOT NULL,
  `visual_check` enum('-','PASS','FAIL','') NOT NULL,
  `defect_visual` varchar(255) NOT NULL,
  `lab_test` enum('-','WAITING','PASS','FAIL') NOT NULL,
  `defect_lab` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_summary_inspection_leather`
--

CREATE TABLE `tb_summary_inspection_leather` (
  `id_ins` int(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `incoming_date` date NOT NULL,
  `inspection_date` date NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `material_name` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `qty_incoming` float NOT NULL,
  `qty_inspection` float NOT NULL,
  `percentage_release` float NOT NULL,
  `scratch` float NOT NULL,
  `loose` float NOT NULL,
  `texture` float NOT NULL,
  `thickness` float NOT NULL,
  `veins` float NOT NULL,
  `color_inconsistent` float NOT NULL,
  `total_qty_reject` float NOT NULL,
  `percentage_reject` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_summary_inspection_leather`
--

INSERT INTO `tb_summary_inspection_leather` (`id_ins`, `model`, `incoming_date`, `inspection_date`, `supplier_name`, `material_name`, `color`, `qty_incoming`, `qty_inspection`, `percentage_release`, `scratch`, `loose`, `texture`, `thickness`, `veins`, `color_inconsistent`, `total_qty_reject`, `percentage_reject`) VALUES
(0, '', '2025-08-01', '2025-08-27', 'XIANGJIANG', 'SLIK SUEDE', 'CORE BLACK', 5011.7, 4667.4, 93.13, 311.2, 0, 0, 0, 0, 47.9, 359.1, 7.69),
(0, 'TAEKWONDO MEI BALET', '2025-09-02', '2025-09-04', 'XIANGJIANG', 'PASSION', 'FTWR WHITE', 244, 345, 141.39, 23.9, 0, 0, 24.7, 0, 0, 48.6, 14.09);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `username`, `password`, `level`) VALUES
('pwj0001', 'admin', 'pwj123$%', 'administrator'),
('pwj0002', 'quality', 'parkland', 'qip'),
('', '', '', ''),
('pwj0003', 'pwj', 'parkland', 'view');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role_id`) VALUES
(1, 'admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 1),
(2, 'quality', '0f840d7354d0873e3054340243d745a0670ca3da75acb727e75228afee529bbb', 2),
(3, 'user', 'e606e38b0d8c19b24cf0ee3808183162ea7cd63ff7912dbb22b5e803286b4446', 3);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`);

--
-- Indeks untuk tabel `tb_colorcoding`
--
ALTER TABLE `tb_colorcoding`
  ADD PRIMARY KEY (`model_number`);

--
-- Indeks untuk tabel `tb_detil_colorcoding`
--
ALTER TABLE `tb_detil_colorcoding`
  ADD PRIMARY KEY (`id_mat`),
  ADD KEY `tb_detil_colorcoding_ibfk_1` (`model_number`);

--
-- Indeks untuk tabel `tb_file`
--
ALTER TABLE `tb_file`
  ADD PRIMARY KEY (`id_file`);

--
-- Indeks untuk tabel `tb_material_status`
--
ALTER TABLE `tb_material_status`
  ADD PRIMARY KEY (`id_material`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tb_detil_colorcoding`
--
ALTER TABLE `tb_detil_colorcoding`
  MODIFY `id_mat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tb_file`
--
ALTER TABLE `tb_file`
  MODIFY `id_file` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tb_detil_colorcoding`
--
ALTER TABLE `tb_detil_colorcoding`
  ADD CONSTRAINT `tb_detil_colorcoding_ibfk_1` FOREIGN KEY (`model_number`) REFERENCES `tb_colorcoding` (`model_number`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
