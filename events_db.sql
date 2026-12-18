-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Dec 18, 2026 at 04:56 AM
-- Server version: 8.0.44
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `events_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` bigint UNSIGNED NOT NULL,
  `election_id` bigint UNSIGNED NOT NULL,
  `number` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chairman_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chairman_class` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chairman_photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paslon1.jpg',
  `vice_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vice_class` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vice_photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paslon5.jpg',
  `motto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `mission` json DEFAULT NULL,
  `program_kerja` json DEFAULT NULL,
  `chairman_experience` json DEFAULT NULL,
  `vice_experience` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `election_id`, `number`, `chairman_name`, `chairman_class`, `chairman_photo`, `vice_name`, `vice_class`, `vice_photo`, `motto`, `vision`, `mission`, `program_kerja`, `chairman_experience`, `vice_experience`, `created_at`, `updated_at`) VALUES
(1, 1, '01', 'Ahmad Fauzi', 'XI IPA 1', 'paslon1.jpg', 'Siti Rahma', 'XI IPS 2', 'paslon5.jpg', 'OSIS Bergerak, Prestasi Meningkat', 'Mewujudkan OSIS SMA Nusantara yang progresif, kolaboratif, dan menjadi wadah utama pengembangan prestasi akademik maupun non-akademik siswa.', '[\"Mengoptimalkan program ekstrakurikuler berbasis minat dan bakat siswa.\", \"Menghadirkan kotak aspirasi digital yang transparan dan responsif.\", \"Menggelar pekan kreativitas, literasi, dan olahraga antar kelas setiap semester.\"]', '[\"Nusantara Student Cup & Festival Seni Tahunan\", \"Portal Aspirasi Siswa Terbuka Berbasis Web\", \"Klinik Belajar & Tryout UTBK Bersama Alumni\"]', '[\"Sekretaris Bidang Akademik OSIS 2025/2026\", \"Ketua Panitia Classmeeting Semester Genap 2025\"]', '[\"Bendahara Ekstrakurikuler KIR SMA Nusantara\", \"Koordinator Sie Acara MPLS 2025\"]', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(2, 1, '02', 'Budi Santoso', 'XI IPA 3', 'paslon2.jpg', 'Dewa Gede', 'XI Bahasa', 'paslon6.jpg', 'Inovasi Digital, Sekolah Ramah & Peduli', 'Membangun ekosistem SMA Nusantara yang inklusif, ramah lingkungan, serta adaptif terhadap perkembangan teknologi digital dan literasi modern.', '[\"Mendorong digitalisasi informasi kegiatan sekolah dan mading online OSIS.\", \"Menginisiasi gerakan Jumat Bersih dan Bank Sampah Sekolah.\", \"Memperkuat solidaritas antar angkatan melalui program mentoring kakak asuh.\"]', '[\"E-Mading & Kalender Kegiatan OSIS Terintegrasi\", \"Gerakan Eco-School & Bank Sampah Kelas\", \"Workshop Konten Kreatif & Coding Dasar Siswa\"]', '[\"Ketua Tim IT & Dokumentasi OSIS 2025/2026\", \"Juara 2 Lomba Karya Tulis Ilmiah Tingkat Kota\"]', '[\"Ketua Klub Jurnalistik & Fotografi Sekolah\", \"Anggota Divisi Humas MPK 2025\"]', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(3, 1, '03', 'Chandra Wijaya', 'XI IPS 1', 'paslon3.jpg', 'Devano Danendra', 'XI IPA 2', 'paslon7.jpg', 'Berakhlak, Disiplin, dan Berdaya Saing', 'Menjadikan OSIS sebagai teladan kedisiplinan, karakter mulia, dan penggerak kegiatan sosial serta kewirausahaan muda di SMA Nusantara.', '[\"Menyelenggarakan kegiatan bakti sosial dan penggalangan kepedulian siswa.\", \"Membuka bazar kewirausahaan siswa pada setiap agenda besar sekolah.\", \"Meningkatkan koordinasi rutin antara pengurus OSIS, MPK, dan seluruh ketua kelas.\"]', '[\"Nusantara Young Entrepreneur Market Day\", \"Forum Ketua Kelas Bulanan Bersama OSIS & MPK\", \"Program Peduli Sosial & Donor Darah Remaja\"]', '[\"Ketua Seksi Kewirausahaan OSIS 2025/2026\", \"Kapten Tim Basket SMA Nusantara\"]', '[\"Komandan Paskibra Sekolah 2025\", \"Koordinator Lapangan Upacara Hari Besar\"]', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(4, 1, '04', 'Gofar Hilman', 'XI Bahasa', 'paslon4.jpg', 'Larasati', 'XI IPS 2', 'paslon8.jpg', 'Kreatif Berkarya, Harmonis Bersama', 'Menciptakan lingkungan belajar yang inspiratif melalui penguatan seni, budaya literasi, dan kolaborasi aktif seluruh warga SMA Nusantara.', '[\"Menghidupkan ruang ekspresi seni, musik, dan literasi siswa secara berkala.\", \"Membangun komunikasi terbuka antara siswa, guru, dan seluruh organisasi sekolah.\", \"Mendorong partisipasi siswa dalam kompetisi tingkat daerah hingga nasional.\"]', '[\"Panggung Ekspresi & Pentas Seni Akhir Semester\", \"Pojok Baca Digital & Klub Debat Bahasa\", \"Podcast Suara Siswa SMA Nusantara\"]', '[\"Ketua Ekstrakurikuler Teater & Seni Musik\", \"MC Utama Pentas Seni SMA Nusantara 2025\"]', '[\"Sekretaris MPK SMA Nusantara 2025/2026\", \"Finalis Duta Literasi Pelajar 2025\"]', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(6, 5, '01', 'tata', 'infor 1', 'uploads/paslon_1796977269_2vTu0s.jpeg', 'anis', 'infor 2', 'uploads/paslon_1796977269_Fd3SHY.png', 'osissss', 'ehqwjhegqw', '[\"eqwjhbejhqwb\"]', '[\"ehjqbwjhebqw\"]', '[]', '[]', '2026-12-11 01:21:09', '2026-12-11 01:21:09'),
(7, 6, '01', 'agung', 'infor', 'uploads/paslon_1796982925_ySSnjq.jpeg', 'agung2', 'infor 2', 'uploads/paslon_1796982925_aO9NXa.jpeg', NULL, '2bjwbbdw', '[\"dbjqwhbdjqwbd\"]', '[\"dwbjhbdqwhbqw\"]', '[\"wqjdhjhwbdq\"]', '[\"dwqjhhqwqw\"]', '2026-12-11 02:55:25', '2026-12-11 02:55:25'),
(8, 6, '02', 'agung 3', 'infor 5', 'uploads/paslon_1796982971_DkOtaX.jpeg', 'agung 4', 'infor 6', 'uploads/paslon_1796982971_0DxHu6.jpeg', 'osissss', 'sdgasdgsa', '[\"sdgahsjdjhas\"]', '[\"sdhjgajhsdas\"]', '[\"dasdjhabds\"]', '[\"dasdhjbasa\"]', '2026-12-11 02:56:11', '2026-12-11 02:56:11'),
(9, 3, '01', 'fhghg', 'infor 1', 'uploads/paslon_809130e7-466e-4f7f-bf32-52e878b2e388.png', 'vgvh', 'infor 2', 'uploads/paslon_6850fcff-95d2-49be-8e25-c56c84a2e28f.png', 'bvv', 'hghgcg', '[\"gvghv\"]', '[\"gvghv\"]', '[]', '[]', '2026-12-14 03:54:48', '2026-12-14 03:54:48'),
(10, 3, '02', 'jsgajhda', 'sdajhsdsa', 'uploads/paslon_1797246294_QxAw3M.png', 'sdjhajhds', 'sdabsjhdbas', 'uploads/paslon_1797246294_wSAVVc.jpeg', 'sdasbnasndas', 'dabvdhsa', '[\"sdabsdjhasb\"]', '[\"sdabsnjdbsa\"]', '[\"dasvdbasvds\"]', '[\"asdvajsvdas\"]', '2026-12-14 04:04:54', '2026-12-14 04:04:54'),
(11, 8, '01', 'Dwiky Wisan', 'infor 1', 'uploads/paslon_1797420866_nCIhFB.jpeg', 'Krisna', 'infor 2', 'uploads/paslon_1797420866_LCoHmX.jpeg', 'Osis Bergerak', 'Misi Kami Adalah ingin menang', '[\"oke\", \"oke\", \"oke\"]', '[\"sangat oke\", \"sangat oke\", \"sangat oke\"]', '[\"juara catur\"]', '[\"juara renang\"]', '2026-12-16 04:34:26', '2026-12-16 04:34:26'),
(12, 8, '02', 'Roy Yogi', 'D1', 'uploads/paslon_1797421003_JBZGj2.jpeg', 'Topek Pati', 'D2', 'uploads/paslon_1797421003_gkfkfU.jpeg', NULL, 'Visi Kami sangat oke', '[\"oke\", \"oke\", \"oke\"]', '[\"okelah\", \"okelah\", \"okelah\"]', '[\"makan kerupuk\"]', '[\"balap karung\"]', '2026-12-16 04:36:43', '2026-12-16 04:36:43');

-- --------------------------------------------------------

--
-- Table structure for table `elections`
--

CREATE TABLE `elections` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `package_id` bigint UNSIGNED NOT NULL,
  `transaction_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `school_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `period` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2026/2027',
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `panitia_token` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_result_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `elections`
--

INSERT INTO `elections` (`id`, `user_id`, `package_id`, `transaction_id`, `title`, `slug`, `school_name`, `period`, `location`, `start_time`, `end_time`, `panitia_token`, `is_active`, `is_result_published`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 2, 'Pemilihan Kepengurusan OSIS 2026', 'osis-sma-nusantara-2026', 'SMA Nusantara', '2026/2027', 'SMA Nusantara', '2026-12-15 07:00:00', '2026-12-18 23:59:59', 'PANITIA-OSIS2026', 1, 0, '2026-12-09 00:04:54', '2026-12-09 00:14:43'),
(2, 4, 1, 3, 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 'sma-limbangan-2026-a0rb', 'SMA Limbangan', '2026/2027', 'SMA Limbangan', '2026-12-15 07:00:00', '2026-12-18 23:59:59', 'PANITIA-QXF3OC', 1, 0, '2026-12-09 01:20:34', '2026-12-09 01:20:34'),
(3, 5, 2, 13, 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 'sma-nusantara-2026-dxdz', 'SMA Nusantara', '2026/2027', 'SMA Nusantara', '2026-12-15 07:00:00', '2026-12-20 23:59:00', 'PANITIA-DEKPJJ', 1, 0, '2026-12-09 01:28:05', '2026-12-14 04:01:31'),
(4, 6, 1, 7, 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 'sma-nusantara-2026-evfe', 'SMA Nusantara', '2026/2027', 'SMA Nusantara', '2026-12-15 07:00:00', '2026-12-18 23:59:59', 'PANITIA-D3NBIJ', 1, 0, '2026-12-09 07:04:43', '2026-12-09 07:04:43'),
(5, 7, 2, 10, 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 'sma-nusantara-2026-rczq', 'SMA Nusantara', '2026/2027', 'SMA Nusantara', '2026-12-15 07:00:00', '2026-12-18 23:59:59', 'PANITIA-5KT2AW', 1, 0, '2026-12-11 00:47:48', '2026-12-11 01:17:16'),
(6, 8, 3, 12, 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 'sma-nusantara-2026-1ewu', 'SMA Nusantara', '2026/2027', 'SMA Nusantara', '2026-12-15 07:00:00', '2026-12-18 23:59:59', 'PANITIA-7ELUBV', 1, 0, '2026-12-11 02:53:02', '2026-12-11 02:53:02'),
(7, 9, 1, 14, 'Pemilihan Ketua & Wakil Ketua OSIS PATI 2026', 'smk-2-pati-2026-5isv', 'SMK 2 PATI', '2026/2027', 'SMK 2 PATI', '2026-12-15 07:00:00', '2026-12-18 23:59:59', 'PANITIA-WTUYHT', 1, 0, '2026-12-14 06:48:20', '2026-12-14 06:48:20'),
(8, 10, 2, 17, 'Pemilihan Ketua & Wakil Ketua BEM PATI 2026', 'smk-2-pati-2026-j8yi', 'SMK 2 PATI', '2026/2027', 'SMK 2 PATI', '2026-12-15 07:00:00', '2026-12-18 23:59:00', 'PANITIA-V15EF2', 1, 0, '2026-12-16 04:31:24', '2026-12-16 05:53:21');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_add_role_to_users_table', 1),
(5, '2026_01_01_000002_create_packages_table', 1),
(6, '2026_01_01_000003_create_transactions_table', 1),
(7, '2026_01_01_000004_create_elections_table', 1),
(8, '2026_01_01_000005_create_candidates_table', 1),
(9, '2026_01_01_000006_create_voter_tokens_table', 1),
(10, '2026_01_01_000007_create_votes_table', 1),
(11, '2026_12_16_000001_add_payment_proof_columns_to_transactions_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` int UNSIGNED NOT NULL DEFAULT '0',
  `max_voters` int UNSIGNED NOT NULL DEFAULT '10',
  `max_candidates` int UNSIGNED NOT NULL DEFAULT '4',
  `features` json DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `name`, `slug`, `tagline`, `description`, `price`, `max_voters`, `max_candidates`, `features`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Paket A — Basic', 'paket-a', 'Cocok untuk pemilihan skala kecil atau uji coba', 'Paket dasar E-Voting OSIS dengan kuota 10 pemilih (token 1x pakai) dan maksimal 4 pasangan calon. Dilengkapi token panitia berkali-kali pakai dan pantauan hasil real-time eksklusif panitia.', 50000, 10, 4, '[\"Maksimal 10 Pemilih (Token Peserta 1x Pakai)\", \"Maksimal 8 Pasangan Calon (Paslon)\", \"1 Token Panitia (Akses Pratinjau Berkali-kali)\", \"Bilik Suara Digital Terenkripsi & Anti Double Vote\", \"Hasil Real-Time Khusus Panitia (Peserta Terkunci)\"]', 1, 1, '2026-12-09 00:04:53', '2026-12-16 04:08:40'),
(2, 'Paket B — Pro', 'paket-b', 'Kapasitas 2x lebih besar untuk pemilihan lengkap', 'Paket lanjutan untuk sekolah dengan kandidat dan pemilih lebih banyak. Menyediakan kuota 20 pemilih (token 1x pakai) serta kapasitas hingga 6 pasangan calon.', 100000, 20, 6, '[\"Maksimal 20 Pemilih (Token Peserta 1x Pakai)\", \"Maksimal 6 Pasangan Calon (Paslon)\", \"1 Token Panitia (Akses Pratinjau Berkali-kali)\", \"Bilik Suara Digital Terenkripsi & Anti Double Vote\", \"Hasil Real-Time Khusus Panitia (Peserta Terkunci)\", \"Prioritas verifikasi pembayaran QRIS & dukungan penuh\"]', 0, 1, '2026-12-09 00:04:53', '2026-12-16 04:08:40'),
(3, 'paket c', 'sdsds', 'sdss', 'sdsds', 500000, 150, 8, '[\"oke\", \"oke\"]', 0, 1, '2026-12-11 02:31:30', '2026-12-16 04:08:57');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ZP2Y8S6rz5EnuU0erOXvrcgvPr2nDO6fwqJZzzPE', 10, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiWldYMlJvY0VxWmdyZGFIY0ZTUVc2dWZKWm1RcU1XeDF1TnQ2NDFRaCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9oYXNpbCI7czo1OiJyb3V0ZSI7czo1OiJoYXNpbCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjEwO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI3ZDM4OWJkYWJiNThmMDRhZDMxNzcyZWZiMjNkNDVkODhlNmNhOGVhNWVkOGVlZDQ2MjEwOGFmZTI0MzUzNzEzIjt9', 1797425703);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `invoice_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `package_id` bigint UNSIGNED NOT NULL,
  `school_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `election_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int UNSIGNED NOT NULL,
  `payment_method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'QRIS',
  `payment_category` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ewallet',
  `payment_channel` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'qris',
  `payment_proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proof_uploaded_at` timestamp NULL DEFAULT NULL,
  `sender_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint UNSIGNED DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `invoice_code`, `user_id`, `package_id`, `school_name`, `election_title`, `amount`, `payment_method`, `payment_category`, `payment_channel`, `payment_proof`, `proof_uploaded_at`, `sender_name`, `status`, `paid_at`, `verified_by`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'INV-EVOTING-2026001', 2, 1, 'SMA Nusantara', 'Pemilihan Kepengurusan OSIS 2026', 50000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-07 00:04:54', 1, 'Pembayaran QRIS Paket A terverifikasi.', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(2, 'INV-EV-20261209-UWKN1', 2, 2, 'SMA Nusantara', 'Pemilihan Kepengurusan OSIS 2026', 100000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-09 00:14:43', 2, 'Pembayaran QRIS terkonfirmasi.', '2026-12-09 00:14:41', '2026-12-09 00:14:43'),
(3, 'INV-EV-20261209-PXS01', 4, 1, 'SMA Limbangan', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 50000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-09 01:20:34', 4, 'Pembayaran QRIS terkonfirmasi.', '2026-12-09 01:20:30', '2026-12-09 01:20:34'),
(4, 'INV-EV-20261209-M50D3', 5, 1, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 50000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-09 01:28:05', 5, 'Pembayaran QRIS terkonfirmasi.', '2026-12-09 01:28:02', '2026-12-09 01:28:05'),
(5, 'INV-EV-20261209-9LBUS', 5, 1, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 50000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'pending', NULL, NULL, 'Order Paket A — Basic via QRIS.', '2026-12-09 01:34:07', '2026-12-09 01:34:07'),
(6, 'INV-EV-20261209-TCG3E', 5, 1, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 50000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-09 01:34:19', 5, 'Pembayaran QRIS terkonfirmasi.', '2026-12-09 01:34:16', '2026-12-09 01:34:19'),
(7, 'INV-EV-20261209-MH4AN', 6, 1, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 50000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-09 07:04:43', 6, 'Pembayaran QRIS terkonfirmasi.', '2026-12-09 07:04:35', '2026-12-09 07:04:43'),
(8, 'INV-EV-20261211-C7NWE', 7, 2, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 100000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-11 00:47:48', 7, 'Pembayaran QRIS terkonfirmasi.', '2026-12-11 00:47:47', '2026-12-11 00:47:48'),
(9, 'INV-EV-20261211-VCSPX', 7, 1, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 50000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-11 01:14:11', 7, 'Pembayaran QRIS terkonfirmasi.', '2026-12-11 01:14:10', '2026-12-11 01:14:11'),
(10, 'INV-EV-20261211-AFQVU', 7, 2, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 100000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-11 01:17:16', 7, 'Pembayaran QRIS terkonfirmasi.', '2026-12-11 01:17:15', '2026-12-11 01:17:16'),
(11, 'INV-EV-20261211-R2OEG', 8, 3, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 500000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'pending', NULL, NULL, 'Order paket c via QRIS.', '2026-12-11 02:51:42', '2026-12-11 02:51:42'),
(12, 'INV-EV-20261211-W9Y1T', 8, 3, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 500000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-11 02:53:02', 1, 'Diverifikasi Lunas oleh Super Admin.', '2026-12-11 02:52:09', '2026-12-11 02:53:02'),
(13, 'INV-EV-20261214-VIDA7', 5, 2, 'SMA Nusantara', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 100000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-14 04:01:01', 5, 'Pembayaran QRIS terkonfirmasi.', '2026-12-14 04:01:00', '2026-12-14 04:01:01'),
(14, 'INV-EV-20261214-AEH0L', 9, 1, 'SMK 2 PATI', 'Pemilihan Ketua & Wakil Ketua OSIS PATI 2026', 50000, 'QRIS', 'ewallet', 'qris', NULL, NULL, NULL, 'paid', '2026-12-14 06:48:20', 9, 'Pembayaran QRIS terkonfirmasi.', '2026-12-14 06:48:10', '2026-12-14 06:48:20'),
(15, 'INV-EV-20261216-R7E4K', 10, 1, 'SMK 2 PATI', 'Pemilihan Ketua & Wakil Ketua OSIS PATI 2026', 50000, 'E-Wallet (GoPay)', 'ewallet', 'gopay', 'landing/img/bukti-pembayaran/bukti_INV-EV-20261216-R7E4K_1797420629.png', '2026-12-16 04:30:29', 'dwiky', 'paid', '2026-12-16 04:31:24', 1, 'Diverifikasi Lunas oleh Super Admin.', '2026-12-16 04:30:05', '2026-12-16 04:31:24'),
(16, 'INV-EV-20261216-VRQWQ', 10, 1, 'SMK 2 PATI', 'Pemilihan Ketua & Wakil Ketua OSIS 2026', 50000, 'E-Wallet (QRIS)', 'ewallet', 'qris', NULL, NULL, NULL, 'cancelled', NULL, NULL, 'Dibatalkan oleh Super Admin.', '2026-12-16 04:30:49', '2026-12-16 04:31:32'),
(17, 'INV-EV-20261216-YU23J', 10, 2, 'SMK 2 PATI', 'Pemilihan Ketua & Wakil Ketua OSIS PATI 2026', 100000, 'Transfer Bank (Mandiri)', 'bank_transfer', 'mandiri', 'landing/img/bukti-pembayaran/bukti_INV-EV-20261216-YU23J_1797421206.png', '2026-12-16 04:40:06', 'dwiky', 'paid', '2026-12-16 04:40:40', 1, 'Diverifikasi Lunas oleh Super Admin.', '2026-12-16 04:39:48', '2026-12-16 04:40:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'panitia',
  `school_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `school_name`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin E-Voting', 'superadmin@evoting.id', NULL, '$2y$12$AZ9EPmT6f1oWRaq57HfgwuI8l6sHk.QYs7GK7T9iN51tmvuT77M5O', 'superadmin', 'Platform E-Voting OSIS', NULL, '2026-12-09 00:04:53', '2026-12-09 00:04:53'),
(2, 'Panitia OSIS SMA Nusantara', 'panitia@osis.sch.id', NULL, '$2y$12$JTn1QLgTe8hJaN8Z1xptz.SXg9ouWw0l088oDk7kIar.cxZhIEIjq', 'panitia', 'SMA Nusantara', NULL, '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(3, 'Panitia SMA Harapan Bangsa', 'panitiabaru@osis.sch.id', NULL, '$2y$12$h6wUiWsW4PJTa6ElVPpaNeqp449ufF8bg.ud9WqFzjc5COdI7g9oK', 'panitia', 'SMA Harapan Bangsa', NULL, '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(4, 'Rizky Putra', 'putra@gmail.com', NULL, '$2y$12$qO6VJJeZWj10iL7H9DB6iO7ssm4QYEU9aOx91i4iIMklBShuUNkc.', 'panitia', 'SMA Limbangan', NULL, '2026-12-09 01:20:11', '2026-12-09 01:20:11'),
(5, 'hey alvnn', 'heyalvnn@gmail.com', NULL, '$2y$12$BHJBhDFrefKlTeTbujmwfuoEXoG0BnCsJqFBol7ipeKH6i9IqMRQi', 'panitia', 'SMA Nusantara', NULL, '2026-12-09 01:28:02', '2026-12-09 01:28:02'),
(6, 'heyalvnn', 'heyalvn@gmail.com', NULL, '$2y$12$sYStDxaaw7wkD4rAe6JizuHp0iAEy8ElH6Q3qdqnGZq00H4xqed/G', 'panitia', 'SMA Nusantara', NULL, '2026-12-09 07:04:35', '2026-12-09 07:04:35'),
(7, 'tata', 'tata@gmail.com', NULL, '$2y$12$KJUcPXBgGat0czEjNGdhMeNdpoQjl8V5CCCCRDuYqBinB0kOz9egS', 'panitia', 'SMA Nusantara', NULL, '2026-12-11 00:47:36', '2026-12-11 00:47:36'),
(8, 'anisa1', 'anisa@gmail.com', NULL, '$2y$12$MXSRFMaMJojTR5tVZFfRjO7pKAH9/PHvpj618oMPDvgpBpAN/oCcO', 'panitia', 'SMA Nusantara', NULL, '2026-12-11 02:51:26', '2026-12-11 02:51:26'),
(9, 'roy', 'roy@gmail.com', NULL, '$2y$12$w.Vfo6v8arWCgk88Hs/Ck.7cYGawskF5UmXSmuB58/Z3PhdhZLXUy', 'panitia', 'SMK 2 PATI', NULL, '2026-12-14 06:48:10', '2026-12-14 06:48:10'),
(10, 'dwiky', 'dwiky@gmail.com', NULL, '$2y$12$xESOgcAos1biGMeYFqvudOtBnY7o9Hqw4dRD1X7TR88lPhzKacatq', 'panitia', 'SMK 2 PATI', NULL, '2026-12-16 04:30:05', '2026-12-16 04:30:05');

-- --------------------------------------------------------

--
-- Table structure for table `voter_tokens`
--

CREATE TABLE `voter_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `election_id` bigint UNSIGNED NOT NULL,
  `token` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelas` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT '0',
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `voter_tokens`
--

INSERT INTO `voter_tokens` (`id`, `election_id`, `token`, `student_name`, `kelas`, `is_used`, `used_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'OSIS-001', 'Raka Pratama', 'X IPA 1', 1, '2026-12-09 00:11:34', '2026-12-09 00:04:54', '2026-12-09 00:11:34'),
(2, 1, 'OSIS-002', 'Nadia Putri', 'X IPA 2', 1, '2026-12-09 01:21:44', '2026-12-09 00:04:54', '2026-12-09 01:21:44'),
(3, 1, 'OSIS-003', 'Dimas Saputra', 'X IPS 1', 1, '2026-12-09 01:29:18', '2026-12-09 00:04:54', '2026-12-09 01:29:18'),
(4, 1, 'OSIS-004', 'Aulia Rahmawati', 'XI IPA 1', 0, NULL, '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(5, 1, 'OSIS-005', 'Fajar Nugroho', 'XI IPS 2', 0, NULL, '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(6, 1, 'OSIS-006', 'Intan Permata', 'XII IPA 1', 1, '2026-12-08 19:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(7, 1, 'OSIS-007', 'Bayu Setiawan', 'XII IPA 2', 1, '2026-12-08 20:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(8, 1, 'OSIS-008', 'Citra Lestari', 'XII IPS 1', 1, '2026-12-08 21:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(9, 1, 'OSIS-009', 'Rizky Ramadhan', 'XII IPS 2', 1, '2026-12-08 22:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(10, 1, 'OSIS-010', 'Salma Khairunnisa', 'XII Bahasa', 1, '2026-12-08 23:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(11, 3, 'OSIS-001-AQLRU', 'Peserta OSIS-001-AQLRU', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(12, 3, 'OSIS-001-CHH5X', 'Peserta OSIS-001-CHH5X', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(13, 3, 'OSIS-001-FCJM7', 'Peserta OSIS-001-FCJM7', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(14, 3, 'OSIS-001-FUA2T', 'Peserta OSIS-001-FUA2T', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(15, 3, 'OSIS-001-ALDLQ', 'Peserta OSIS-001-ALDLQ', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(16, 3, 'OSIS-001-YCPIB', 'Peserta OSIS-001-YCPIB', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(17, 3, 'OSIS-001-K40VA', 'Peserta OSIS-001-K40VA', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(18, 3, 'OSIS-001-XSZJ2', 'Peserta OSIS-001-XSZJ2', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(19, 3, 'OSIS-001-0WNDK', 'Peserta OSIS-001-0WNDK', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(20, 3, 'OSIS-001-LDORA', 'Peserta OSIS-001-LDORA', 'Siswa', 0, NULL, '2026-12-11 00:44:49', '2026-12-11 00:44:49'),
(21, 5, 'OSIS-001-QC0LY', 'Peserta OSIS-001-QC0LY', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(22, 5, 'OSIS-001-V5O7N', 'Peserta OSIS-001-V5O7N', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(23, 5, 'OSIS-001-X0YXU', 'Peserta OSIS-001-X0YXU', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(24, 5, 'OSIS-001-UDDLU', 'Peserta OSIS-001-UDDLU', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(25, 5, 'OSIS-001-NKQEF', 'Peserta OSIS-001-NKQEF', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(26, 5, 'OSIS-001-HAAT5', 'Peserta OSIS-001-HAAT5', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(27, 5, 'OSIS-001-X79JZ', 'Peserta OSIS-001-X79JZ', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(28, 5, 'OSIS-001-RD9ZC', 'Peserta OSIS-001-RD9ZC', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(29, 5, 'OSIS-001-T6XW7', 'Peserta OSIS-001-T6XW7', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(30, 5, 'OSIS-001-5WIET', 'Peserta OSIS-001-5WIET', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(31, 5, 'OSIS-001-MWHMR', 'Peserta OSIS-001-MWHMR', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(32, 5, 'OSIS-001-LXH3L', 'Peserta OSIS-001-LXH3L', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(33, 5, 'OSIS-001-PBV6L', 'Peserta OSIS-001-PBV6L', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(34, 5, 'OSIS-001-M0PSD', 'Peserta OSIS-001-M0PSD', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(35, 5, 'OSIS-001-SGJL9', 'Peserta OSIS-001-SGJL9', 'Siswa', 0, NULL, '2026-12-11 00:48:15', '2026-12-11 00:48:15'),
(36, 5, 'OSIS-016', 'anis', 'infor', 1, '2026-12-11 01:22:00', '2026-12-11 01:18:53', '2026-12-11 01:22:00'),
(37, 6, 'OSIS-110-WREMK', 'Peserta OSIS-110-WREMK', 'Siswa', 1, '2026-12-11 02:56:44', '2026-12-11 02:53:58', '2026-12-11 02:56:44'),
(38, 6, 'OSIS-110-M8UXI', 'Peserta OSIS-110-M8UXI', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(39, 6, 'OSIS-110-621ML', 'Peserta OSIS-110-621ML', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(40, 6, 'OSIS-110-KGYQ3', 'Peserta OSIS-110-KGYQ3', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(41, 6, 'OSIS-110-A5A1T', 'Peserta OSIS-110-A5A1T', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(42, 6, 'OSIS-110-SRSVD', 'Peserta OSIS-110-SRSVD', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(43, 6, 'OSIS-110-QQFBT', 'Peserta OSIS-110-QQFBT', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(44, 6, 'OSIS-110-AOBYD', 'Peserta OSIS-110-AOBYD', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(45, 6, 'OSIS-110-HXEYQ', 'Peserta OSIS-110-HXEYQ', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(46, 6, 'OSIS-110-TGQTB', 'Peserta OSIS-110-TGQTB', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(47, 6, 'OSIS-110-B5NCP', 'Peserta OSIS-110-B5NCP', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(48, 6, 'OSIS-110-YOQNM', 'Peserta OSIS-110-YOQNM', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(49, 6, 'OSIS-110-UF4D7', 'Peserta OSIS-110-UF4D7', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(50, 6, 'OSIS-110-44BDE', 'Peserta OSIS-110-44BDE', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(51, 6, 'OSIS-110-PMM1G', 'Peserta OSIS-110-PMM1G', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(52, 6, 'OSIS-110-JCPH1', 'Peserta OSIS-110-JCPH1', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(53, 6, 'OSIS-110-X1YAS', 'Peserta OSIS-110-X1YAS', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(54, 6, 'OSIS-110-WHIY5', 'Peserta OSIS-110-WHIY5', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(55, 6, 'OSIS-110-15BMI', 'Peserta OSIS-110-15BMI', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(56, 6, 'OSIS-110-VPJGG', 'Peserta OSIS-110-VPJGG', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(57, 6, 'OSIS-110-VOJGM', 'Peserta OSIS-110-VOJGM', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(58, 6, 'OSIS-110-A77G8', 'Peserta OSIS-110-A77G8', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(59, 6, 'OSIS-110-2EGW3', 'Peserta OSIS-110-2EGW3', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(60, 6, 'OSIS-110-7EV5V', 'Peserta OSIS-110-7EV5V', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(61, 6, 'OSIS-110-QZVLE', 'Peserta OSIS-110-QZVLE', 'Siswa', 0, NULL, '2026-12-11 02:53:58', '2026-12-11 02:53:58'),
(62, 8, 'OSIS-5-NGYY7', 'Peserta OSIS-5-NGYY7', 'Siswa', 1, '2026-12-16 04:37:43', '2026-12-16 04:35:05', '2026-12-16 04:37:43'),
(63, 8, 'OSIS-5-NTW4U', 'Peserta OSIS-5-NTW4U', 'Siswa', 0, NULL, '2026-12-16 04:35:05', '2026-12-16 04:35:05'),
(64, 8, 'OSIS-5-IVT5Q', 'Peserta OSIS-5-IVT5Q', 'Siswa', 0, NULL, '2026-12-16 04:35:05', '2026-12-16 04:35:05'),
(65, 8, 'OSIS-5-0LTV6', 'Peserta OSIS-5-0LTV6', 'Siswa', 1, '2026-12-16 04:42:27', '2026-12-16 04:35:05', '2026-12-16 04:42:27');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` bigint UNSIGNED NOT NULL,
  `election_id` bigint UNSIGNED NOT NULL,
  `voter_token_id` bigint UNSIGNED NOT NULL,
  `candidate_id` bigint UNSIGNED NOT NULL,
  `voted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `election_id`, `voter_token_id`, `candidate_id`, `voted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 1, '2026-12-08 19:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(2, 1, 7, 1, '2026-12-08 20:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(3, 1, 8, 2, '2026-12-08 21:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(4, 1, 9, 3, '2026-12-08 22:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(5, 1, 10, 4, '2026-12-08 23:04:54', '2026-12-09 00:04:54', '2026-12-09 00:04:54'),
(6, 1, 1, 1, '2026-12-09 00:11:34', '2026-12-09 00:11:34', '2026-12-09 00:11:34'),
(7, 1, 2, 3, '2026-12-09 01:21:44', '2026-12-09 01:21:44', '2026-12-09 01:21:44'),
(8, 1, 3, 1, '2026-12-09 01:29:18', '2026-12-09 01:29:18', '2026-12-09 01:29:18'),
(9, 5, 36, 6, '2026-12-11 01:22:00', '2026-12-11 01:22:00', '2026-12-11 01:22:00'),
(10, 6, 37, 8, '2026-12-11 02:56:44', '2026-12-11 02:56:44', '2026-12-11 02:56:44'),
(11, 8, 62, 11, '2026-12-16 04:37:43', '2026-12-16 04:37:43', '2026-12-16 04:37:43'),
(12, 8, 65, 12, '2026-12-16 04:42:27', '2026-12-16 04:42:27', '2026-12-16 04:42:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `candidates_election_id_number_unique` (`election_id`,`number`);

--
-- Indexes for table `elections`
--
ALTER TABLE `elections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `elections_slug_unique` (`slug`),
  ADD UNIQUE KEY `elections_panitia_token_unique` (`panitia_token`),
  ADD KEY `elections_user_id_foreign` (`user_id`),
  ADD KEY `elections_package_id_foreign` (`package_id`),
  ADD KEY `elections_transaction_id_foreign` (`transaction_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `packages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_invoice_code_unique` (`invoice_code`),
  ADD KEY `transactions_user_id_foreign` (`user_id`),
  ADD KEY `transactions_package_id_foreign` (`package_id`),
  ADD KEY `transactions_verified_by_foreign` (`verified_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `voter_tokens`
--
ALTER TABLE `voter_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `voter_tokens_token_unique` (`token`),
  ADD KEY `voter_tokens_election_id_foreign` (`election_id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `votes_election_id_voter_token_id_unique` (`election_id`,`voter_token_id`),
  ADD KEY `votes_voter_token_id_foreign` (`voter_token_id`),
  ADD KEY `votes_candidate_id_foreign` (`candidate_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `elections`
--
ALTER TABLE `elections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `voter_tokens`
--
ALTER TABLE `voter_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `candidates_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `elections`
--
ALTER TABLE `elections`
  ADD CONSTRAINT `elections_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`),
  ADD CONSTRAINT `elections_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `elections_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`),
  ADD CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `voter_tokens`
--
ALTER TABLE `voter_tokens`
  ADD CONSTRAINT `voter_tokens_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_voter_token_id_foreign` FOREIGN KEY (`voter_token_id`) REFERENCES `voter_tokens` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
