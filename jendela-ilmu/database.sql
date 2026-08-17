-- Jendela Ilmu - Database MySQL/MariaDB
-- Import melalui phpMyAdmin atau mysql CLI.

CREATE DATABASE IF NOT EXISTS `jendela_ilmu`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `jendela_ilmu`;

DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `library_users`;

CREATE TABLE `library_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `role` ENUM('admin') NOT NULL DEFAULT 'admin',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_library_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `books` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `author` VARCHAR(120) NOT NULL,
  `isbn` VARCHAR(20) DEFAULT NULL,
  `category` VARCHAR(80) NOT NULL,
  `publisher` VARCHAR(120) DEFAULT NULL,
  `published_year` SMALLINT UNSIGNED NOT NULL,
  `format` ENUM('PDF','EPUB','MOBI') NOT NULL DEFAULT 'PDF',
  `pages` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `status` ENUM('available','borrowed','archived') NOT NULL DEFAULT 'available',
  `cover_theme` ENUM('forest','rust','navy','plum','slate','sand') NOT NULL DEFAULT 'forest',
  `synopsis` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_books_isbn` (`isbn`),
  KEY `idx_books_title` (`title`),
  KEY `idx_books_author` (`author`),
  KEY `idx_books_category` (`category`),
  KEY `idx_books_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `library_users` (`username`,`password_hash`,`full_name`,`role`) VALUES
('admin','$2y$12$nOIhWuScPvJ2BAWcasG9f.Oxq8178wBu6lanTUbpLYCwOhFCRPFHm','Administrator Perpustakaan','admin');

INSERT INTO `books` (`title`,`author`,`isbn`,`category`,`publisher`,`published_year`,`format`,`pages`,`status`,`cover_theme`,`synopsis`) VALUES
('Arsitektur Data Modern','Raka Pradipta','9786020001001','Teknologi','Nalar Digital',2024,'PDF',286,'available','forest','Pengantar praktis mengenai desain data, pemodelan, pipeline, dan prinsip arsitektur yang dapat dipelihara dalam sistem modern.'),
('Ruang yang Bekerja','Maya Kusuma','9786020001002','Desain','Studio Aksara',2023,'EPUB',214,'available','sand','Catatan tentang bagaimana ruang, tata visual, dan detail kecil memengaruhi pengalaman manusia dalam bekerja dan belajar.'),
('Jejak Kota Tua','Farhan Akbar','9786020001003','Sejarah','Pustaka Selatan',2021,'PDF',328,'available','rust','Menelusuri lapisan sejarah kota melalui arsip, bangunan, jalur dagang, dan cerita warga yang bertahan dari generasi ke generasi.'),
('Algoritma untuk Semua','Nadia Sari','9786020001004','Teknologi','Nalar Digital',2022,'EPUB',244,'borrowed','navy','Penjelasan algoritma dengan bahasa sederhana, ilustrasi kasus sehari-hari, dan latihan bertahap untuk pembaca pemula.'),
('Ekonomi Perhatian','Dimas Wicaksono','9786020001005','Bisnis','Prisma Karya',2025,'PDF',192,'available','plum','Membahas nilai perhatian dalam ekonomi digital dan cara organisasi merancang produk tanpa mengorbankan kepercayaan pengguna.'),
('Membaca Langit Malam','Ayu Rahmani','9786020001006','Sains','Orbit Press',2020,'EPUB',176,'available','slate','Panduan populer mengenali objek langit, memahami musim pengamatan, dan memulai astronomi amatir dari halaman rumah.'),
('Kopi Sebelum Pagi','Larasati Nirmala','9786020001007','Sastra','Aksara Senja',2019,'EPUB',154,'available','rust','Kumpulan cerita pendek tentang kota, keluarga, pertemuan singkat, dan keputusan kecil yang mengubah arah hidup.'),
('Bisnis yang Bertahan','Kevin Mahendra','9786020001008','Bisnis','Prisma Karya',2023,'MOBI',268,'available','forest','Kerangka berpikir untuk membangun bisnis yang sehat melalui pengelolaan arus kas, pelanggan, operasi, dan keputusan berbasis data.'),
('Psikologi Kebiasaan Kecil','Tania Putri','9786020001009','Pengembangan Diri','Pijar',2024,'PDF',206,'borrowed','sand','Mengurai cara kebiasaan terbentuk dan bagaimana perubahan kecil yang konsisten dapat menghasilkan dampak jangka panjang.'),
('Jaringan Komputer Praktis','Aditya Nugraha','9786020001010','Teknologi','Nalar Digital',2025,'PDF',312,'available','navy','Dasar jaringan komputer, TCP/IP, routing, troubleshooting, dan keamanan jaringan yang disusun melalui contoh praktis.'),
('Cerita dari Pesisir','Sinta Maharani','9786020001011','Sastra','Aksara Senja',2018,'EPUB',188,'available','plum','Kumpulan narasi tentang kehidupan pesisir, perubahan musim, tradisi, dan hubungan manusia dengan laut.'),
('Mikro Dunia','Fikri Ramadhan','9786020001012','Sains','Orbit Press',2022,'PDF',230,'available','slate','Perjalanan visual dan konseptual mengenal sel, mikroorganisme, dan proses kecil yang menopang kehidupan.'),
('Arsip Nusantara','Bima Lesmana','9786020001013','Sejarah','Pustaka Selatan',2017,'PDF',356,'archived','forest','Pengantar membaca sumber sejarah, dokumen kolonial, arsip keluarga, dan metode sederhana menilai konteks sebuah catatan.'),
('Tipografi yang Bernapas','Nisa Adelia','9786020001014','Desain','Studio Aksara',2025,'EPUB',198,'available','sand','Mengenal tipografi untuk antarmuka dan editorial melalui ritme, hierarki, spasi, dan pilihan huruf yang lebih manusiawi.');
