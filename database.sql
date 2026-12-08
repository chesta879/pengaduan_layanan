CREATE DATABASE IF NOT EXISTS `pengaduan_layanan_ardhiano` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pengaduan_layanan_ardhiano`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `complaints`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('pelapor','petugas','admin') NOT NULL DEFAULT 'pelapor',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `complaints` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_pengaduan` VARCHAR(30) NOT NULL UNIQUE,
  `user_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `judul` VARCHAR(150) NOT NULL,
  `isi` TEXT NOT NULL,
  `tanggal` DATE NOT NULL,
  `status` ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_complaints_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_complaints_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`nama`, `username`, `password`, `role`) VALUES
('Administrator', 'admin', '$2y$12$HVFr4AMnuqQC9gNOCDmFPuDOkrvp.mzIDbXv/29UfZBM/iJ2Pdywi', 'admin'),
('Petugas Sekolah', 'petugas', '$2y$12$U.0sBjiD3fSCYYf5A3N4OuRtMWzrhCailYt8RAHdUdc5lJq2N0032', 'petugas'),
('Pelapor Siswa', 'pelapor', '$2y$12$8PbnrWDvrAULp/Ab0JScZONfrxZLczWXWowku8EhMBPdiGA/1CC.6', 'pelapor');

INSERT INTO `categories` (`nama_kategori`) VALUES
('Fasilitas Sekolah'),
('Pelayanan Administrasi'),
('Keamanan dan Ketertiban'),
('Kebersihan Lingkungan'),
('Lain-lain');

INSERT INTO `complaints` (`nomor_pengaduan`, `user_id`, `category_id`, `judul`, `isi`, `tanggal`, `status`) VALUES
('PGD-20261208-0001', 3, 1, 'Lampu kelas mati', 'Mohon lampu di kelas diperbaiki karena sangat redup saat belajar.', CURDATE(), 'Baru');
