-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 05 nov. 2025 à 15:08
-- Version du serveur : 9.1.0
-- Version de PHP : 8.4.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `mini-crm`
--

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `societe` varchar(100) DEFAULT NULL,
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `contacts`
--

INSERT INTO `contacts` (`id`, `nom`, `email`, `telephone`, `societe`, `date_creation`) VALUES
(1, 'Julie Martin', 'julie.martin@creaweb.fr', '06 45 21 87 33', 'CreaWeb', '2025-10-22 07:18:45'),
(2, 'Thomas Dubois', 'thomas.dubois@innovdata.com', NULL, 'InnovData', '2025-10-25 09:42:10'),
(3, 'Camille Lefevre', 'camille.lefevre@epicdesign.fr', '07 12 34 56 78', NULL, '2025-10-26 13:05:33'),
(4, 'Alexandre Bernard', 'alexandre.bernard@neocorp.fr', NULL, NULL, '2025-10-27 09:12:07'),
(5, 'Sophie Lambert', 'sophie.lambert@bluewave.io', '07 56 89 23 45', 'BlueWave', '2025-10-27 15:29:41'),
(6, 'Mehdi Benali', 'mehdi.benali@startix.tech', NULL, 'Startix', '2025-10-28 08:48:59'),
(7, 'Chloé Girard', 'chloe.girard@vertigo-agency.fr', '06 48 25 63 98', NULL, '2025-10-29 14:02:26'),
(8, 'Lucas Fontaine', 'lucas.fontaine@dynapro.fr', NULL, NULL, '2025-10-30 09:37:55'),
(9, 'Nina Petit', 'nina.petit@agilix.fr', '06 50 22 11 44', 'Agilix', '2025-10-31 07:24:11'),
(10, 'Pierre Caron', 'pierre.caron@webnova.com', NULL, 'WebNova', '2025-10-31 14:27:59');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
