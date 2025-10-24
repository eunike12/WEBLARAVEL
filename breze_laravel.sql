-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 24, 2025 at 09:35 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `breze_laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_10_23_082910_add_fields_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nim` varchar(255) DEFAULT NULL,
  `tempat_lahir` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `login_count` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `nim`, `tempat_lahir`, `tanggal_lahir`, `foto`, `last_login_at`, `login_count`) VALUES
(1, 'magdalena', 'magda@gmail', NULL, '$2y$10$lSwPy.SbvErttUk9w1qHveK7e4euP4txyACzdY9JLwaylO8BECPFi', NULL, '2025-10-23 21:04:00', '2025-10-23 21:18:06', '20234017', 'amerika', '2009-11-12', 'profile/GQ8rRHUBeHy3iP0hvvOH93pNhbT86vifpjY9Gk4r.jpg', '2025-10-23 21:18:06', 5),
(2, 'Magdalena Maria', 'magda@student.university.ac.id', NULL, '$2y$10$vblxfsYY89pPxPcxyQ4YxOqrroPEPeORPxdMvBt2FrBTbJufc.cyO', 'VO5U5cfV5rQ0IoBWTj8T6S0NjhVoIaVEsu6nag9N8YPJucQOaEMVCT5rWcaB', '2025-10-23 21:31:29', '2025-10-24 00:23:21', '20234015', 'surakarta', '2004-09-15', 'profiles/user_2_1761290395.png', '2025-10-24 00:23:21', 19),
(3, 'Jonathan Primananda', 'jon@student.university.ac.id', NULL, '$2y$10$wdgpcty1c3ITu6oN.UMc9uoxFSvrjgxCTVzPGUGZ4.CWyuZPON5/G', NULL, '2025-10-23 22:53:15', '2025-10-24 00:00:20', '20235005', 'surakarta', '2005-03-01', 'profiles/user_3_1761285232.jpg', '2025-10-24 00:00:20', 6),
(4, 'Clarissa Raisa', 'cla@student.university.ac.id', NULL, '$2y$10$6VBhYGTaucgyenH7rDkTHeZp5r.9Bs1jOzixZf19hNlIUg/V0PpmG', 'aJGc1Q5FFi2R3g7AblsHeu9HI3hqD3RlXWZ2eNm4wV3P3YtUi62ymzcEoIxD', '2025-10-23 23:10:41', '2025-10-24 00:07:32', '20223019', 'jakarta', '2004-02-12', 'profile/user_1761286241_68fb186136236.png', '2025-10-24 00:07:32', 2),
(5, 'Viona Vanesha', 'viona@tudent.university.ac.id', NULL, '$2y$10$C2QYNr1JRD3.ogqEZsNtfeRn/5a.9ndsh1nZli2WeIIY/xel6FecC', NULL, '2025-10-23 23:16:57', '2025-10-23 23:25:29', '20235090', 'Bekasi', '2004-12-12', 'profile/user_1761286616_68fb19d8e91b1.jpg', '2025-10-23 23:16:57', 1),
(6, 'Leon Grey', 'leon@student.university.ac.id', NULL, '$2y$10$zb0EchFp1F9DQJEFol.ZBOYQRcOm4Sd8LEj/RBVRZrmd3SRTUJgFC', NULL, '2025-10-23 23:28:26', '2025-10-23 23:46:13', '20233014', 'amerika', '2003-10-12', 'profile/user_1761287306_68fb1c8a0b332.png', '2025-10-23 23:46:13', 2),
(7, 'Nirmala Sari', 'nirmala@student.university.ac.id', NULL, '$2y$10$14cmM528KrDRIu4fNubS3eUAqqBlgLJUqJmx3WYXrWmUz.eFNcH7.', NULL, '2025-10-24 00:05:35', '2025-10-24 00:06:07', '20231030', 'Bekasi', '2004-10-30', 'profile/user_1761289535_68fb253fc70ad.png', '2025-10-24 00:05:36', 1),
(8, 'Rendra Pratama', 'rendra@student.ac.id', NULL, '$2y$10$wLtViGX2usNXeTEKNH7xuezJT9MDTiliNfH.IenCMUABXK8ll78rm', 'bkETgFu6Woslo17MfxeOuKTTFrf9QsZCe58IvNjZl0SfpC4jozg7dqVu9xNe', '2025-10-24 00:26:29', '2025-10-24 00:34:46', '20222022', 'Bandung', '2002-02-20', 'profile/user_1761290789_68fb2a25d2480.png', '2025-10-24 00:34:46', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
