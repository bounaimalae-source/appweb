-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 28 avr. 2025 à 01:01
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `kids_learning`
--

-- --------------------------------------------------------

--
-- Structure de la table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `activities`
--

INSERT INTO `activities` (`id`, `title`, `image_path`, `created_at`) VALUES
(1, 'COLORING ', 'uploads/activities/680eae78d68e6.png', '2025-04-27 22:23:52'),
(2, 'COLORING ', 'uploads/activities/680eae875ba6f.png', '2025-04-27 22:24:07');

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image_path`, `created_at`) VALUES
(1, 'Animals', NULL, 'assets/images/categories/680e9ce7ae644.jpg', '2025-04-27 21:08:55'),
(3, 'NUMBERS', '', 'assets/images/categories/680ea2124ed43.jpg', '2025-04-27 21:25:34'),
(5, 'WEATHER', NULL, 'assets/images/categories/680eab36a6e8e.jpg', '2025-04-27 22:09:58');

-- --------------------------------------------------------

--
-- Structure de la table `comics`
--

CREATE TABLE `comics` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `pdf_path` varchar(255) NOT NULL,
  `preview_image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `comics`
--

INSERT INTO `comics` (`id`, `title`, `description`, `pdf_path`, `preview_image`, `created_at`) VALUES
(1, 'story', 'short story', 'uploads/comics/680eaa8077c30.pdf', 'uploads/comics/previews/680eaa807816d.jpg', '2025-04-27 22:06:56');

-- --------------------------------------------------------

--
-- Structure de la table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail_path` varchar(255) NOT NULL,
  `video_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `videos`
--

INSERT INTO `videos` (`id`, `title`, `description`, `thumbnail_path`, `video_path`, `created_at`, `updated_at`) VALUES
(2, 'THE WEATHER', 'ALL ABOUT WEATHER', 'uploads/images/680e9e2a503f5.jpg', 'uploads/videos/680e9e2a50776.mp4', '2025-04-27 21:14:18', '2025-04-27 21:14:18'),
(3, 'Planets', 'ALL ABOUT PLANETS', 'uploads/images/680ea5ebaff9d.jpg', 'uploads/videos/680ea5ebb03e4.mp4', '2025-04-27 21:47:23', '2025-04-27 21:47:23');

-- --------------------------------------------------------

--
-- Structure de la table `vocabulary_items`
--

CREATE TABLE `vocabulary_items` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `word` varchar(255) NOT NULL,
  `definition` text DEFAULT NULL,
  `example` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `audio_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vocabulary_items`
--

INSERT INTO `vocabulary_items` (`id`, `category_id`, `word`, `definition`, `example`, `image_path`, `audio_path`, `created_at`) VALUES
(1, 1, 'LION', NULL, NULL, 'assets/images/vocabulary/680e9d0c39956.jpg', NULL, '2025-04-27 21:09:32'),
(2, 1, 'PANDA', NULL, NULL, 'assets/images/vocabulary/680e9d201992b.jpg', NULL, '2025-04-27 21:09:52'),
(3, 1, 'TIGER', NULL, NULL, 'assets/images/vocabulary/680e9d3686987.jpg', NULL, '2025-04-27 21:10:14'),
(4, 1, 'GIRAFFE', NULL, NULL, 'assets/images/vocabulary/680e9d4bf32e7.jpg', NULL, '2025-04-27 21:10:36'),
(5, 1, 'MONKEY', NULL, NULL, 'assets/images/vocabulary/680e9d6146abc.jpg', NULL, '2025-04-27 21:10:57'),
(6, 1, 'ELEPHANT', NULL, NULL, 'assets/images/vocabulary/680e9d77410f9.jpg', NULL, '2025-04-27 21:11:19'),
(7, 3, 'ONE', NULL, NULL, 'assets/images/vocabulary/680ea0ea83371.jpg', NULL, '2025-04-27 21:26:02'),
(8, 3, 'TWO', NULL, NULL, 'assets/images/vocabulary/680ea0fa7fc83.jpg', NULL, '2025-04-27 21:26:18'),
(9, 3, 'THREE', NULL, NULL, 'assets/images/vocabulary/680ea139df8dc.jpg', NULL, '2025-04-27 21:27:21'),
(10, 3, 'FOUR', NULL, NULL, 'assets/images/vocabulary/680ea153d3dc9.jpg', NULL, '2025-04-27 21:27:47'),
(11, 3, 'FIVE', NULL, NULL, 'assets/images/vocabulary/680ea1698e764.jpg', NULL, '2025-04-27 21:28:09'),
(12, 3, 'SIX', NULL, NULL, 'assets/images/vocabulary/680ea17fee858.jpg', NULL, '2025-04-27 21:28:31'),
(13, 3, 'SEVEN', NULL, NULL, 'assets/images/vocabulary/680ea190990e3.jpg', NULL, '2025-04-27 21:28:48'),
(14, 3, 'EIGHT', NULL, NULL, 'assets/images/vocabulary/680ea1a884f1b.jpg', NULL, '2025-04-27 21:29:12'),
(15, 3, 'NINE', NULL, NULL, 'assets/images/vocabulary/680ea1bb90e66.jpg', NULL, '2025-04-27 21:29:31'),
(16, 3, 'TEN', NULL, NULL, 'assets/images/vocabulary/680ea1cf19e50.jpg', NULL, '2025-04-27 21:29:51'),
(18, 5, 'SPRING', NULL, NULL, 'assets/images/vocabulary/680eab836f0a7.jpg', NULL, '2025-04-27 22:11:15'),
(19, 5, 'WINTER', NULL, NULL, 'assets/images/vocabulary/680eab94a44a1.jpg', NULL, '2025-04-27 22:11:32'),
(20, 5, 'AUTUMN', NULL, NULL, 'assets/images/vocabulary/680eabb013c64.jpg', NULL, '2025-04-27 22:12:00'),
(21, 5, 'SUMMER', NULL, NULL, 'assets/images/vocabulary/680eabd3634d5.jpg', NULL, '2025-04-27 22:12:35');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Index pour la table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `comics`
--
ALTER TABLE `comics`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `vocabulary_items`
--
ALTER TABLE `vocabulary_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `comics`
--
ALTER TABLE `comics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `vocabulary_items`
--
ALTER TABLE `vocabulary_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD CONSTRAINT `admin_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `vocabulary_items`
--
ALTER TABLE `vocabulary_items`
  ADD CONSTRAINT `vocabulary_items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
