-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Erstellungszeit: 11. Mai 2025 um 20:08
-- Server-Version: 10.4.32-MariaDB
-- PHP-Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `mi_base`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `auth_groups_users`
--

CREATE TABLE `auth_groups_users` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `group` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `auth_groups_users`
--

INSERT INTO `auth_groups_users` (`id`, `user_id`, `group`, `created_at`) VALUES
(1, 1, 'user', '2025-04-27 16:02:42'),
(2, 2, 'user', '2025-05-09 16:56:46'),
(5, 5, 'user', '2025-05-11 11:37:04'),
(8, 8, 'user', '2025-05-11 12:11:31');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `auth_identities`
--

CREATE TABLE `auth_identities` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `secret` varchar(255) NOT NULL,
  `secret2` varchar(255) DEFAULT NULL,
  `expires` datetime DEFAULT NULL,
  `extra` text DEFAULT NULL,
  `force_reset` tinyint(1) NOT NULL DEFAULT 0,
  `last_used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `auth_identities`
--

INSERT INTO `auth_identities` (`id`, `user_id`, `type`, `name`, `secret`, `secret2`, `expires`, `extra`, `force_reset`, `last_used_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'email_password', NULL, 'pq@a.com', '$2y$12$8OzHbY7veOfa/MWXcedj6.v9.X89Z3elrVmcmj7VpCODICXpPyse2', NULL, NULL, 0, NULL, '2025-04-27 16:02:42', '2025-04-27 16:02:42'),
(2, 2, 'email_password', NULL, 'caspar.muecke@gmail.com', '$2y$12$1gZqQVQP4xBHSml4jT2RoefXt7hFwjB.UW2k0BfZ.n46OF64uE/4e', NULL, NULL, 0, '2025-05-11 11:33:08', '2025-05-09 16:56:45', '2025-05-11 11:33:08'),
(5, 5, 'email_password', NULL, 'admin@admin.com', '$2y$12$e3EGXy.n8Y2LaYtqd9qAUu1LmPhs4rqMLTQ6E0EW696wx794kCHmO', NULL, NULL, 0, '2025-05-11 14:13:34', '2025-05-11 11:37:04', '2025-05-11 14:13:34'),
(8, 8, 'email_password', NULL, 'gringo@hotmail.com', '$2y$12$/9znzIaLiKvdwJYYAHKu/O830yWehWnyImwQOq29WCQucisD1rq86', NULL, NULL, 0, NULL, '2025-05-11 12:11:31', '2025-05-11 12:11:31');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `auth_logins`
--

CREATE TABLE `auth_logins` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `id_type` varchar(255) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `auth_logins`
--

INSERT INTO `auth_logins` (`id`, `ip_address`, `user_agent`, `id_type`, `identifier`, `user_id`, `date`, `success`) VALUES
(1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-10 15:34:00', 1),
(2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-10 15:49:38', 1),
(3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-10 15:55:20', 1),
(4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-10 17:08:02', 1),
(5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-10 17:09:38', 1),
(6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-10 17:09:59', 1),
(7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-10 18:09:08', 1),
(8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-11 10:27:22', 1),
(9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-11 10:33:01', 1),
(10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-11 10:33:14', 1),
(11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-11 10:44:54', 1),
(12, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', 2, '2025-05-11 11:33:08', 1),
(13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'caspar.muecke@gmail.com', NULL, '2025-05-11 11:35:48', 0),
(14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'admin@admin.com', 5, '2025-05-11 11:54:29', 1),
(15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'admin@admin.com', 5, '2025-05-11 12:12:04', 1),
(16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'admin@admin.com', 5, '2025-05-11 13:32:12', 1),
(17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'email_password', 'admin@admin.com', 5, '2025-05-11 14:13:34', 1);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `auth_permissions_users`
--

CREATE TABLE `auth_permissions_users` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `permission` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `auth_remember_tokens`
--

CREATE TABLE `auth_remember_tokens` (
  `id` int(11) UNSIGNED NOT NULL,
  `selector` varchar(255) NOT NULL,
  `hashedValidator` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `expires` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `auth_token_logins`
--

CREATE TABLE `auth_token_logins` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `id_type` varchar(255) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user` varchar(255) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `comments`
--

INSERT INTO `comments` (`id`, `user`, `recipe_id`, `comment`, `created_at`) VALUES
(1, 'pw', 1, 'test', '2025-04-06 21:34:04'),
(2, 'pw', 1, 'asd', '2025-04-06 21:34:19'),
(3, 'pw', 1, 'Test', '2025-04-06 21:35:37'),
(4, 'pw', 1, 'tadadfs', '2025-04-06 21:44:59'),
(5, 'pw', 1, 'Pizza mozarrella, rella rella rella', '2025-04-06 22:11:33'),
(6, 'Alessia', 1, 'Parmessano', '2025-04-07 00:27:09'),
(7, 'Alessia', 1, 'Test', '2025-04-07 05:07:59'),
(8, 'Alessia', 1, 'Comment', '2025-04-07 05:29:46'),
(9, 'Alessia', 1, 'Comment', '2025-04-07 05:29:47'),
(10, 'Fran', 1, 'Wario', '2025-04-07 05:30:52'),
(11, 'aman', 1, 'dislike', '2025-04-07 16:12:59'),
(12, 'bb', 1, 'cc', '2025-04-07 17:51:24'),
(13, 'pw', 1, 'p', '2025-04-07 18:28:07'),
(14, 'pww', 1, 'xazs', '2025-04-07 18:28:44'),
(15, 'pw', 1, 'INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES\r\n(99, \'ADMINISTRA\', \'$2y$10$hdoNCwK88EDUES2hUofWyOCdq5PCLXeNjp9BmPZ64k/htvOixpvkS\', \'admin\'),', '2025-04-07 18:33:28');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `ingredients`
--

CREATE TABLE `ingredients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `ingredients`
--

INSERT INTO `ingredients` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'tomato', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(2, 'pasta', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(3, 'garlic', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(4, 'onion', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(5, 'butter', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(6, 'broccoli', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(7, 'carrot', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(8, 'bread', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(9, 'zx', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(10, 'aaaaa', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(11, 'lomo', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(12, 'pan', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(13, 'te', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(14, 'as', '2025-05-11 14:46:45', '2025-05-11 14:46:45'),
(15, 'asdf', '2025-05-11 12:49:15', '2025-05-11 12:49:15'),
(16, 'strawberry', '2025-05-11 12:58:32', '2025-05-11 12:58:32'),
(17, 'milk', '2025-05-11 12:58:32', '2025-05-11 12:58:32'),
(18, 'shake', '2025-05-11 12:58:32', '2025-05-11 12:58:32');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2020-12-28-223112', 'CodeIgniter\\Shield\\Database\\Migrations\\CreateAuthTables', 'default', 'CodeIgniter\\Shield', 1745761051, 1),
(2, '2021-07-04-041948', 'CodeIgniter\\Settings\\Database\\Migrations\\CreateSettingsTable', 'default', 'CodeIgniter\\Settings', 1745761051, 1),
(3, '2021-11-14-143905', 'CodeIgniter\\Settings\\Database\\Migrations\\AddContextColumn', 'default', 'CodeIgniter\\Settings', 1745761051, 1);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `recipes`
--

CREATE TABLE `recipes` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `Difficulty` enum('Easy','Medium','Hard') NOT NULL,
  `RecipeSteps` text NOT NULL,
  `Image` blob DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `recipes`
--

INSERT INTO `recipes` (`id`, `name`, `Difficulty`, `RecipeSteps`, `Image`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'Tomato Pasta', 'Medium', '1. Cook pasta. 2. Sauté garlic and onion. 3. Add tomatoes and simmer. 4. Mix with pasta.', 0xffd8ff, '2025-04-06 00:00:00', NULL, 1),
(2, 'Vegetable Stir Fry', 'Easy', '1. Heat oil in a pan. 2. Sauté onion and garlic. 3. Add vegetables and stir fry. 4. Serve hot.', NULL, '2025-04-06 00:00:00', NULL, 2),
(3, 'Garlic Bread', 'Easy', '1. Mix garlic and butter. 2. Spread on bread. 3. Bake until golden.', NULL, '2025-04-06 00:00:00', NULL, 1),
(20, 'strawberry Miklshake', 'Easy', 'mix and shake', NULL, '2025-05-11 12:58:32', '2025-05-11 12:58:32', 5);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `recipe_ingredients`
--

CREATE TABLE `recipe_ingredients` (
  `recipe_id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `recipe_ingredients`
--

INSERT INTO `recipe_ingredients` (`recipe_id`, `ingredient_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(2, 3),
(2, 4),
(2, 6),
(2, 7),
(3, 3),
(3, 5),
(3, 8),
(19, 15),
(19, 15),
(19, 15),
(20, 16),
(20, 17),
(20, 18);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `settings`
--

CREATE TABLE `settings` (
  `id` int(9) NOT NULL,
  `class` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(31) NOT NULL DEFAULT 'string',
  `context` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(30) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `status_message` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `last_active` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `status`, `status_message`, `active`, `last_active`, `created_at`, `updated_at`, `deleted_at`, `password`, `role`) VALUES
(1, 'pqq', '', NULL, NULL, 1, NULL, '2025-04-27 16:02:41', '2025-04-27 16:02:42', NULL, '', 'user'),
(2, 'cas', '', NULL, NULL, 1, NULL, '2025-05-09 16:56:45', '2025-05-09 16:56:46', NULL, '', 'user'),
(5, 'admin', '', NULL, NULL, 1, NULL, '2025-05-11 11:37:04', '2025-05-11 11:37:04', NULL, '', 'admin'),
(8, 'gringo', '', NULL, NULL, 1, NULL, '2025-05-11 12:11:31', '2025-05-11 12:11:31', NULL, '', 'user');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `users1`
--

CREATE TABLE `users1` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `users1`
--

INSERT INTO `users1` (`id`, `username`, `password`, `role`) VALUES
(1, 'Alessia', '$2y$10$hdoNCwK88EDUES2hUofWyOCdq5PCLXeNjp9BmPZ64k/htvOixpvkS', 'admin'),
(2, 'pw', '$2y$10$tGApA6POeaQQs/6roGflnO0H4A.HapO1/rgV4WvbDSDjnQ1trCcYa', 'user'),
(3, 'Fran', '$2y$10$f.D4rbwS/SRY6Lq.KlFI2uYAmCxgvI6HoHtwT/iErGTFUsBhbNire', 'user'),
(4, 'Test', '$2y$10$xcLYacEokBBOkaQ5Ld0hbecmlzCD8aEFw77jn40YaFt6Mlc2NAOSy', 'user'),
(5, 'Test1', '$2y$10$JGdaKC8GSt2gLGxkDae9UuH68DZGvyhoU0mnzOrDA/1Nl3tdXOYVG', 'user'),
(6, 'Test2', '$2y$10$x9UWQBO.o30EYo3p0lhLPecnniyjBhP7HMuChnp4VxzjuAOZ7C0p2', 'user'),
(7, 'aman', '$2y$10$WngX.K/T1XyML9W6Gq1WOOGcEf8hHyE/x6f0Ovqip3vTSaC5bVzwa', 'user'),
(8, 'admin', '$2y$10$rSBTUUz7Fuo06ulcBK2xrexITUOKz.ISav3dtt2GyKOOxeIRnMjma', 'user'),
(9, 'asd', '$2y$10$B5VDFFBh4RZbVI/vFdRyJOTLOivWPF6II7R5a1kcf9k7GvTEEfYLe', 'user'),
(10, 'soyt', '$2y$10$OFWU/DhT80LwsZvTGVh8Jes6aKQi3hXf9a7sCUXbSwzr6Kiher70a', 'user'),
(11, 'a1', '$2y$10$DpWPJew7EFiFyvWZVuiDsOiOCOnHmWlm1OC6qurutrNfoSKqqNfgK', 'user'),
(12, 'qq', '$2y$10$ClziPcQDI3vc0x6iNMRYm.DXXCiOks/u8bwmt2B7C2VqnEqpYiOKa', 'user'),
(13, 'AA', '$2y$10$2sHwogAV1HML6F60GceWOuMfhIkU/JIgAKhqkTtTLAZhy0XGSIWgy', 'user'),
(14, 'aaa', '$2y$10$0zo52ev9aclWVWJFTJKrm.wdi4WO.tFZWskbxCRmHtrHqFQlDMgoq', 'user'),
(15, 'bb', '$2y$10$yg3w9omBVnvxCdsHnDQEbep6OtYQZLfP08EG6sxebmsZblkqDJ6eW', 'user'),
(16, 'cc', '$2y$10$LXxo4k.Fm0y9DGnXyz16w.A9hJWieyWaSSaKnI4HslZBXqWuhWQqa', 'user'),
(17, 'pww', '$2y$10$5eXnLri8yyjWT4lFsefM1O4lpFoBHWEVZOq.eNVCLMkPjGZ40Eyb.', 'user'),
(18, 'aaaa', '$2y$10$azVGwNEkZHGWo2dPVA4h.eSiofyuVdLRQV6fzkZqk7jbPWPXwDnEC', 'user');

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auth_groups_users_user_id_foreign` (`user_id`);

--
-- Indizes für die Tabelle `auth_identities`
--
ALTER TABLE `auth_identities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `type_secret` (`type`,`secret`),
  ADD KEY `user_id` (`user_id`);

--
-- Indizes für die Tabelle `auth_logins`
--
ALTER TABLE `auth_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_type_identifier` (`id_type`,`identifier`),
  ADD KEY `user_id` (`user_id`);

--
-- Indizes für die Tabelle `auth_permissions_users`
--
ALTER TABLE `auth_permissions_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auth_permissions_users_user_id_foreign` (`user_id`);

--
-- Indizes für die Tabelle `auth_remember_tokens`
--
ALTER TABLE `auth_remember_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `selector` (`selector`),
  ADD KEY `auth_remember_tokens_user_id_foreign` (`user_id`);

--
-- Indizes für die Tabelle `auth_token_logins`
--
ALTER TABLE `auth_token_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_type_identifier` (`id_type`,`identifier`),
  ADD KEY `user_id` (`user_id`);

--
-- Indizes für die Tabelle `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- Indizes für die Tabelle `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indizes für die Tabelle `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indizes für die Tabelle `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indizes für die Tabelle `users1`
--
ALTER TABLE `users1`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT für Tabelle `auth_identities`
--
ALTER TABLE `auth_identities`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT für Tabelle `auth_logins`
--
ALTER TABLE `auth_logins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT für Tabelle `auth_permissions_users`
--
ALTER TABLE `auth_permissions_users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `auth_remember_tokens`
--
ALTER TABLE `auth_remember_tokens`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `auth_token_logins`
--
ALTER TABLE `auth_token_logins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT für Tabelle `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT für Tabelle `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT für Tabelle `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT für Tabelle `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(9) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT für Tabelle `users1`
--
ALTER TABLE `users1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD CONSTRAINT `auth_groups_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints der Tabelle `auth_identities`
--
ALTER TABLE `auth_identities`
  ADD CONSTRAINT `auth_identities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints der Tabelle `auth_permissions_users`
--
ALTER TABLE `auth_permissions_users`
  ADD CONSTRAINT `auth_permissions_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints der Tabelle `auth_remember_tokens`
--
ALTER TABLE `auth_remember_tokens`
  ADD CONSTRAINT `auth_remember_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints der Tabelle `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE;

--
-- Constraints der Tabelle `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users1` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
