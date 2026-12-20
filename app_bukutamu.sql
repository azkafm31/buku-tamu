-- Database: `app_bukutamu`
CREATE DATABASE IF NOT EXISTS `app_bukutamu` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `app_bukutamu`;

CREATE TABLE IF NOT EXISTS `users` (
  `id_user` varchar(10) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_role` enum('admin','operator') NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `users` (`id_user`, `username`, `password`, `user_role`) VALUES
('usr01', 'admin', '$2y$10$69Sfq.p89thi.bVr3zX1DusHdb88YysxaBrNashkJE9TxIDj8uB8W', 'admin'),
('usr02', 'operator', '$2y$10$tr40Y6bcKj6gEbCfVKcYmelMAZgIP4KzWY889dNBUSnLEFNwqrPvO', 'operator');

CREATE TABLE IF NOT EXISTS `buku_tamu` (
  `id_tamu` varchar(10) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_tamu` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `bertemu` varchar(100) NOT NULL,
  `kepentingan` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  PRIMARY KEY (`id_tamu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `buku_tamu` (`id_tamu`, `tanggal`, `nama_tamu`, `alamat`, `no_hp`, `bertemu`, `kepentingan`, `gambar`) VALUES
('zt001', '2026-09-20', 'Sions', 'Jl. Merdeka No.67', '084963254158', 'Pa Rohmat', 'Mengambil dokumen', '6ac835c9662eb.jpg'),
('zt002', '2026-09-23', 'Mario', 'Jl. Rajin Ngoding No.5', '085697479183', 'Pa Yaqub', 'Projek TEFA', '6ac8365f33a65.jpg'),
('zt003', '2026-10-05', 'Lucia', 'Jl. Mimpi Terus No. 90', '085697474856', 'Bu Astri', 'Mengambil sertifikat UJIKOM', '6ac8394bc3881.jpg');
