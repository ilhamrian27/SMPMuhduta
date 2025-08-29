-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 04, 2024 at 06:37 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webci`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `konten` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `konten`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Beasiswa Lazizmu', '<p><span style=\"font-size: 12pt;\">Beasiswa Penuh bagi Yatim dan Duafa SMP Muhammadiyah 2 Kartasura </span></p>\r\n<p style=\"text-align: justify;\">Dengan bangga mengumumkan program Beasiswa Penuh bagi siswa-siswi yatim dan duafa. Program ini bertujuan untuk memberikan kesempatan pendidikan yang setara dan berkualitas bagi anak-anak yang kurang beruntung, sehingga mereka dapat meraih cita-cita dan impian mereka tanpa harus terbebani biaya pendidikan. Kami percaya bahwa setiap anak berhak mendapatkan pendidikan yang baik, tanpa memandang latar belakang ekonomi.</p>\r\n<p style=\"text-align: justify;\">Bagi Anda yang merupakan orang tua atau wali dari siswa yatim dan duafa, kami mengundang Anda untuk mendaftarkan putra-putri Anda ke dalam program Beasiswa Penuh ini. Melalui program ini, siswa akan mendapatkan fasilitas pendidikan yang lengkap, mulai dari biaya sekolah, buku pelajaran, hingga kegiatan ekstrakurikuler. Kami berkomitmen untuk memberikan lingkungan belajar yang mendukung perkembangan akademik dan karakter siswa, agar mereka dapat tumbuh menjadi pribadi yang mandiri dan berakhlak mulia. Untuk mendaftar, silahkan menuju menu PPDB di situs resmi SMP Muhammadiyah 2 Kartasura. Di sana, Anda akan menemukan informasi lengkap mengenai syarat dan prosedur pendaftaran. Jangan lewatkan kesempatan berharga ini untuk memberikan masa depan yang lebih baik bagi anak-anak kita. Bersama-sama, mari kita wujudkan pendidikan yang merata dan berkualitas bagi semua.</p>', '1729296567_1fa492199b136800e074.png', '2024-10-18 10:29:17', '2024-11-04 01:53:42'),
(2, 'tes', 'Beasiswa Penuh bagi Yatim dan Duafa\r\n\r\nSMP Muhammadiyah 2 Kartasura dengan bangga mengumumkan program Beasiswa Penuh bagi siswa-siswi yatim dan duafa. Program ini bertujuan untuk memberikan kesempatan pendidikan yang setara dan berkualitas bagi anak-anak yang kurang beruntung, sehingga mereka dapat meraih cita-cita dan impian mereka tanpa harus terbebani biaya pendidikan. Kami percaya bahwa setiap anak berhak mendapatkan pendidikan yang baik, tanpa memandang latar belakang ekonomi.\r\n\r\nBagi Anda yang merupakan orang tua atau wali dari siswa yatim dan duafa, kami mengundang Anda untuk mendaftarkan putra-putri Anda ke dalam program Beasiswa Penuh ini. Melalui program ini, siswa akan mendapatkan fasilitas pendidikan yang lengkap, mulai dari biaya sekolah, buku pelajaran, hingga kegiatan ekstrakurikuler. Kami berkomitmen untuk memberikan lingkungan belajar yang mendukung perkembangan akademik dan karakter siswa, agar mereka dapat tumbuh menjadi pribadi yang mandiri dan berakhlak mulia.\r\n\r\nUntuk mendaftar, silahkan menuju menu PPDB di situs resmi SMP Muhammadiyah 2 Kartasura. Di sana, Anda akan menemukan informasi lengkap mengenai syarat dan prosedur pendaftaran. Jangan lewatkan kesempatan berharga ini untuk memberikan masa depan yang lebih baik bagi anak-anak kita. Bersama-sama, mari kita wujudkan pendidikan yang merata dan berkualitas bagi semua.', '1729677503_abc511f41cc27c9bb2c2.png', '2024-10-23 09:58:23', '2024-10-27 13:45:30'),
(3, 'Penerimaan Siswa Baru ajaran 2025', '<p>PPDB Tahun ajaran baru telah dibuka, silahkan bagi calon siswa yang ingin mendaftar dapat enuju menu ppdb dan isi lengkap formulir yang telah disediakan</p>', '1730685480_15a69107b51e1ab862f1.png', '2024-11-03 09:41:07', '2024-11-04 01:59:41'),
(4, 'Selamat atas penghargaannya', '<p>Selamat Kepada Kepala Sekolah SMP MUHDUTA&nbsp;</p>', '1730694237_7d4aac6a4dc44877e524.png', '2024-11-04 04:23:57', '2024-11-04 04:46:44');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` date NOT NULL,
  `konten` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `judul`, `tanggal`, `konten`, `gambar`, `created_at`, `updated_at`) VALUES
(4, 'Aksi Gizi Di Sekolah', '2024-10-18', '<p style=\"text-align: justify;\">Kegiatan Aksi Gizi di SMP Muhammadiyah 2 Kartasura merupakan sebuah inisiatif yang bertujuan untuk meningkatkan kesadaran siswa mengenai pentingnya pola makan sehat dan gizi seimbang. Dalam kegiatan ini, siswa diberikan informasi dan edukasi tentang berbagai macam makanan bergizi yang dapat mendukung pertumbuhan dan perkembangan mereka.</p>\r\n<p style=\"text-align: justify;\">Melalui presentasi dan diskusi interaktif, siswa diajak untuk memahami dampak positif dari asupan gizi yang baik terhadap kesehatan dan performa akademis mereka. Sebagai bagian dari kegiatan Aksi Gizi, sekolah juga menyelenggarakan berbagai kegiatan praktis, seperti penyuluhan tentang cara memilih makanan sehat, memasak bersama, dan menciptakan menu sehat untuk sehari-hari. Selain itu, siswa juga diajak untuk berpartisipasi dalam kegiatan penanaman sayuran di kebun sekolah, sehingga mereka dapat belajar tentang proses pertanian dan pentingnya konsumsi sayur-sayuran segar. Dengan cara ini, siswa diharapkan dapat lebih menghargai makanan yang bergizi serta mengembangkan kebiasaan sehat yang berkelanjutan. Kegiatan ini tidak hanya memberikan pengetahuan, tetapi juga mendorong siswa untuk berinteraksi dan bekerja sama dalam kelompok. Dengan melibatkan orang tua dan masyarakat sekitar, SMP Muhammadiyah 2 Kartasura ingin menciptakan lingkungan yang mendukung pola hidup sehat. Melalui Aksi Gizi, diharapkan siswa tidak hanya menjadi lebih sadar akan kesehatan, tetapi juga mampu menerapkan pengetahuan yang didapat dalam kehidupan sehari-hari. Dengan demikian, kegiatan ini menjadi salah satu langkah penting dalam membentuk generasi yang sehat dan cerdas.</p>', '20241104_Screenshot_56.png', '2024-10-18 11:00:37', '2024-11-04 01:05:57'),
(5, 'Asessment Nasional Berbasis Komputer', '2024-10-18', '<div style=\"text-align: justify;\"><span style=\"background-color: var(--bs-modal-bg); font-size: var(--bs-body-font-size); font-weight: var(--bs-body-font-weight); text-align: var(--bs-body-text-align);\">Selamat kepada siswa-siswi SMP Muhammadiyah 2 Kartasura yang akan menempuh Assessment Nasional Berbasis Komputer! Ini adalah momen penting dalam perjalanan pendidikan kalian, dan kami percaya bahwa setiap dari kalian telah mempersiapkan diri dengan baik untuk menghadapi tantangan ini. Ingatlah, ujian ini bukan hanya sekadar penilaian, tetapi juga kesempatan untuk menunjukkan seberapa jauh kalian telah belajar dan berkembang. Tunjukkan kemampuan terbaikmu, tetap tenang, dan percayalah pada diri sendiri.\r\n\r\nSaat menjalani ujian, ingatlah untuk menjaga fokus dan tetap optimis. Setiap soal yang kalian kerjakan adalah peluang untuk memperlihatkan semua usaha dan kerja keras yang telah kalian lakukan selama ini. Jangan ragu untuk mengambil waktu sejenak untuk bernafas dan merenungkan setiap pertanyaan sebelum menjawabnya. Keberanian dan ketekunan kalian adalah kunci untuk meraih hasil yang memuaskan. \r\n\r\nKami yakin kalian bisa memberikan yang terbaik dan meraih hasil yang membanggakan. Ingat, proses belajar tidak berhenti di sini; ini adalah langkah menuju masa depan yang lebih cerah. Teruslah berusaha dan jangan pernah berhenti belajar. Kami semua mendukung kalian dan mendoakan agar sukses selalu menyertai setiap langkahmu. Selamat berjuang!</span></div>', '20241104_Screenshot_57.png', '2024-10-18 11:07:11', '2024-11-04 01:07:09'),
(7, 'outing class ke Monumen pers', '2024-10-31', '<p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">Kegiatan outing class ke Monumen pers untuk mengenal aktivitas perdagangan tradisional, sekaligus mempelajari budaya lokal dan interaksi sosial masyarakat.</span></p>', '20241104_monumenpers.png', '2024-10-31 04:04:35', '2024-11-04 06:22:05'),
(10, 'Outing class Radya Pustaka', '2024-11-05', '<p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">﻿</span><font color=\"#212529\" face=\"system-ui, -apple-system, Segoe UI, Roboto, Helvetica Neue, Noto Sans, Liberation Sans, Arial, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji\"><span style=\"font-size: 14px;\">Kegiatan outing class ke Museum Radya Pustaka untuk pembelajaran sejarah, di mana siswa belajar tentang peninggalan budaya dan sejarah Kota Surakarta.</span></font></p>', '20241104_Screenshot_59.png', '2024-11-03 14:20:29', '2024-11-04 06:21:57'),
(11, 'Outing class Pasar Gede', '2024-11-04', '<p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">Kegiatan outing class ke Pasar Gede untuk mengenal aktivitas perdagangan tradisional, sekaligus mempelajari budaya lokal dan interaksi sosial masyarakat.</span></p>', '20241104_Screenshot_58.png', '2024-11-04 01:05:31', '2024-11-04 06:21:48'),
(12, 'Membuat sabun ukir ', '2024-11-05', '<p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">Kegiatan membuat sabun ukir sebagai bagian dari pembelajaran seni, di mana siswa belajar proses dan teknik mencetak pola ukiran secara kreatif dan mandiri.</span></p>', '20241104_Screenshot_60.png', '2024-11-04 01:24:25', '2024-11-04 06:21:39'),
(13, 'Project Kewirausahaan', '2024-11-04', '<p style=\"text-align: left;\"><span style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; text-align: justify; background-color: var(--bs-modal-bg); font-size: var(--bs-body-font-size); font-weight: var(--bs-body-font-weight);\">Selamat kepada siswa-siswi SMP Muhammadiyah 2 Kartasura yang akan menempuh Assessment Nasional Berbasis Komputer! Ini adalah momen penting dalam perjalanan pendidikan kalian, dan kami percaya bahwa setiap dari kalian telah mempersiapkan diri dengan baik untuk menghadapi tantangan ini. Ingatlah, ujian ini bukan hanya sekadar penilaian, tetapi juga kesempatan untuk menunjukkan seberapa jauh kalian telah belajar dan berkembang.</span><span style=\"font-size: 18px;\">﻿</span></p>', '20241104_Screenshot_61.png', '2024-11-04 01:30:25', '2024-11-04 06:23:53');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2024-09-20-160540', 'App\\Database\\Migrations\\CreateUsers', 'default', 'App', 1726849129, 1),
(2, '2024-10-08-131014', 'App\\Database\\Migrations\\CreateBeritaTable', 'default', 'App', 1728393061, 2),
(3, '2024-10-09-134821', 'App\\Database\\Migrations\\CreateKegiatanTable', 'default', 'App', 1728483940, 3),
(4, '2024-10-13-113552', 'App\\Database\\Migrations\\CreateVisiMisiTable', 'default', 'App', 1728819399, 4),
(5, '2024-10-15-143401', 'App\\Database\\Migrations\\CreatePegawaiTable', 'default', 'App', 1729002872, 5),
(6, '2024_10_18_000000', 'App\\Database\\Migrations\\CreatePpdbTable', 'default', 'App', 1729254631, 6),
(7, '2024-10-19-121113', 'App\\Database\\Migrations\\CreatePrestasiSiswa', 'default', 'App', 1729339927, 7),
(8, '2024-10-21-130733', 'App\\Database\\Migrations\\CreatePrestasiGuruTable', 'default', 'App', 1729516079, 8);

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jabatan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id`, `nama`, `jabatan`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Ilham Rian Novanto', 'Kepala Sekolah', '1729250908_d13b9f941eecf439753f.jpg', '2024-10-18 11:28:28', '2024-10-18 11:37:54'),
(2, 'Carissa Aprilia Pranowo', 'wakil kepala sekolah', '1729259957_4c272617b8969efd70f6.jpg', '2024-10-18 13:59:17', '2024-10-18 13:59:17');

-- --------------------------------------------------------

--
-- Table structure for table `ppdb`
--

CREATE TABLE `ppdb` (
  `id` int UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` date NOT NULL,
  `konten` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '2024-10-18 12:30:31',
  `updated_at` datetime NOT NULL DEFAULT '2024-10-18 12:30:31',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ppdb`
--

INSERT INTO `ppdb` (`id`, `judul`, `tanggal`, `konten`, `gambar`, `link`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PPDB 2025', '2024-10-03', '<div style=\"text-align: justify;\"><span style=\"font-size: 18px;\">Berikut Alur Penerimaan Peserta Didik Baru 2025:</span></div><ol><li style=\"text-align: justify;\"><span style=\"font-size: 18px;\">Registrasi online melalui website resmi ini dengan cara klik daftar dan isi lengkap formulir pendaftarannya.\r\n</span></li><li style=\"text-align: justify;\"><span style=\"font-size: 18px;\">\r\nUnggah dokumen yang diperlukan (Kartu Keluarga, NISN, dan KIP/KIS/KPS(jika punya)  ).\r\n</span></li><li style=\"text-align: justify;\"><span style=\"font-size: 18px;\">\r\nVerifikasi dokumen oleh panitia.\r\n</span></li><li style=\"text-align: justify;\"><span style=\"font-size: 18px;\">\r\nPengumuman hasil seleksi.\r\n\r\nDaftar ulang bagi yang diterima.</span></li></ol>', '1729294898_f2eaab797e398e44beec.png', 'https://bit.ly/PPDBSMPMUHDUTA', '2024-10-18 12:44:03', '2024-11-02 04:32:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `prestasi_guru`
--

CREATE TABLE `prestasi_guru` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `prestasi` text COLLATE utf8mb4_general_ci,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prestasi_siswa`
--

CREATE TABLE `prestasi_siswa` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prestasi_siswa`
--

INSERT INTO `prestasi_siswa` (`id`, `nama`, `deskripsi`, `gambar`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Ilham Rian Novanto', 'tes123', '1729340704_cafcc77478d8f73fc7ab.png', '2024-10-19 12:25:04', '2024-10-19 13:04:22', '2024-10-19 13:04:22'),
(2, 'Ilham Rian Novanto', 'tes', '1729343100_714cac6085b05f2060d8.png', '2024-10-19 13:05:00', '2024-10-19 13:05:10', '2024-10-19 13:05:10'),
(3, 'Ilham Rian Novanto', 'memancing', '1729514106_7a2850a53c97d0b10625.png', '2024-10-19 13:08:21', '2024-10-21 13:16:34', '2024-10-21 13:16:34'),
(4, 'Ilham Rian Novanto', 'tes', '1729516767_cc01b6e4baa44f6686af.png', '2024-10-21 13:19:27', '2024-11-03 10:08:19', '2024-11-03 10:08:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `level`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin', 'admin@gmail.com', '2024-09-20 09:28:27', '$2y$10$kRRFtQwxDmql3q7cGKYVIeAlVcIaz8jT53W.yEyHh5dFaqWE/w3/K', NULL, '2024-09-20 09:28:27', '2024-09-20 09:28:27'),
(2, 'Regular User', 'user', 'user@gmail.com', '2024-09-20 09:28:27', '$2y$10$hAwS2d.QGNwvMJOhZvE6COuDmztRHGIuEtaJW7yv8QuLPkWY2b432', NULL, '2024-09-20 09:28:27', '2024-09-20 09:28:27');

-- --------------------------------------------------------

--
-- Table structure for table `visi_misi`
--

CREATE TABLE `visi_misi` (
  `id` int UNSIGNED NOT NULL,
  `visi` text COLLATE utf8mb4_general_ci NOT NULL,
  `misi` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visi_misi`
--

INSERT INTO `visi_misi` (`id`, `visi`, `misi`, `created_at`, `updated_at`) VALUES
(1, '<div style=\"text-align: justify;\"><span style=\"background-color: var(--bs-modal-bg); font-size: var(--bs-body-font-size); font-weight: var(--bs-body-font-weight); text-align: var(--bs-body-text-align);\">&nbsp; &nbsp; &nbsp; &nbsp;Mewujudkan cendekiawan muslim yang beradab, berjiwa wirausaha, peduli terhadap lingkungan, pembelajar, dan berwawasan internasional untuk mengembangkan diri dan keluarganya dalam rangka membangun umat dan bangsa.</span></div>', '<ol><li style=\"text-align: justify; \">Mewujudkan sistem pendidikan yang bertumpu pada Iman dan Taqwa (IMTAQ) serta Ilmu Pengetahuan, Teknologi dan Seni (IPTEKS). </li><li style=\"text-align: justify;\">Menyelenggarakan pendidikan berwawasan internasional dengan tetap menjunjung tinggi kearifan lokal, mengimplementasikan adab dan beradaptasi dengan teknologi informasi. </li><li style=\"text-align: justify;\">Menghasilkan lulusan berkualitas tinggi, berakhlaqul karimah, sehat jasmani dan rohani, berjiwa wirausaha, pelestari lingkungan hidup serta mampu mengintegrasikan pengetahuan dan nilai-nilai adab dalam kehidupan sehari-hari. </li><li style=\"text-align: justify;\">Mewujudkan sekolah unggulan yang menjadi rujukan dalam kualitas lulusan dan kualitas metode pembelajaran. </li><li style=\"text-align: justify; \">Menyebarluarkan pendidikan yang dijiwai nilai-nilai Islam melalui teknologi, pendidik dan tenaga kependidikan yang berkualitas.</li></ol>', '2024-10-13 13:04:09', '2024-10-27 22:26:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ppdb`
--
ALTER TABLE `ppdb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prestasi_guru`
--
ALTER TABLE `prestasi_guru`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prestasi_siswa`
--
ALTER TABLE `prestasi_siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `visi_misi`
--
ALTER TABLE `visi_misi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ppdb`
--
ALTER TABLE `ppdb`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prestasi_guru`
--
ALTER TABLE `prestasi_guru`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `prestasi_siswa`
--
ALTER TABLE `prestasi_siswa`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `visi_misi`
--
ALTER TABLE `visi_misi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
