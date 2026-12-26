-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 26 déc. 2026 à 20:52
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `cybersafe_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `entreprises`
--

CREATE TABLE `entreprises` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `secteur` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `entreprises`
--

INSERT INTO `entreprises` (`id`, `nom`, `secteur`, `email`) VALUES
(1, 'TechnoMaroc', 'Technologie', 'contact@technomaroc.ma'),
(2, 'BankSecure', 'Banque', 'contact@banksecure.ma'),
(3, 'MedCare', 'Santé', 'contact@medcare.ma');

-- --------------------------------------------------------

--
-- Structure de la table `incidents`
--

CREATE TABLE `incidents` (
  `id` int(11) NOT NULL,
  `entreprise_id` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `gravite` varchar(20) NOT NULL,
  `statut` varchar(30) NOT NULL,
  `date_incident` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `incidents`
--

INSERT INTO `incidents` (`id`, `entreprise_id`, `titre`, `description`, `gravite`, `statut`, `date_incident`) VALUES
(1, 1, 'Tentative de phishing', 'Des employés ont reçu des emails frauduleux.', 'Élevée', 'En cours', '2026-11-20'),
(2, 1, 'Attaque ransomware', 'Un logiciel malveillant a chiffré plusieurs fichiers.', 'Critique', 'Non résolu', '2026-11-21'),
(3, 1, 'Intrusion réseau', 'Une connexion inconnue a été détectée sur le réseau.', 'Élevée', 'En cours', '2026-11-22'),
(4, 1, 'Vol de données', 'Des données confidentielles ont été consultées sans autorisation.', 'Critique', 'Non résolu', '2026-11-23'),
(5, 2, 'Attaque DDoS', 'Le site bancaire a subi une surcharge de trafic.', 'Moyenne', 'Résolu', '2026-11-24'),
(6, 2, 'Logiciel malveillant', 'Un poste informatique a été infecté.', 'Moyenne', 'En cours', '2026-11-25'),
(7, 2, 'Accès non autorisé', 'Une tentative de connexion suspecte a été détectée.', 'Élevée', 'En cours', '2026-11-26'),
(8, 3, 'Fuite de données médicales', 'Des informations médicales ont été exposées.', 'Critique', 'Non résolu', '2026-11-27'),
(9, 3, 'Panne du serveur', 'Le serveur principal est devenu indisponible.', 'Moyenne', 'Résolu', '2026-11-28'),
(10, 3, 'Tentative de piratage', 'Plusieurs tentatives de connexion suspectes ont été détectées.', 'Critique', 'En cours', '2026-11-29');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('admin','utilisateur') NOT NULL DEFAULT 'utilisateur',
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `mot_de_passe`, `role`, `date_creation`) VALUES
(1, 'Administrateur', 'admin@cybersafe.ma', '$2y$10$fIGbUx7IRKmoSWdNV/uiJeCIgNzghUaqd11H72Czvk22epIBuKisi', 'admin', '2026-12-09 17:05:33'),
(2, 'Test Utilisateur', 'test@cybersafe.ma', '$2y$10$sfro5fjTZB7Cckfajxnnve/WqTs2r6/m3a7OhxuBa/KRqnaTku/Z.', 'utilisateur', '2026-12-16 15:22:50');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `entreprises`
--
ALTER TABLE `entreprises`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `incidents`
--
ALTER TABLE `incidents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_incident_entreprise` (`entreprise_id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `entreprises`
--
ALTER TABLE `entreprises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `incidents`
--
ALTER TABLE `incidents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `incidents`
--
ALTER TABLE `incidents`
  ADD CONSTRAINT `fk_incident_entreprise` FOREIGN KEY (`entreprise_id`) REFERENCES `entreprises` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
