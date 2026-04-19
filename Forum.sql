-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : ven. 18 avr. 2025 à 09:56
-- Version du serveur : 10.5.19-MariaDB-0+deb11u2
-- Version de PHP : 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `Forum`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

CREATE TABLE `article` (
  `idArt` int(11) NOT NULL,
  `titreArt` varchar(60) NOT NULL,
  `dateArt` datetime NOT NULL DEFAULT current_timestamp(),
  `contenuArt` varchar(1024) NOT NULL,
  `idMemb` varchar(50) NOT NULL,
  `idRub` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`idArt`, `titreArt`, `dateArt`, `contenuArt`, `idMemb`, `idRub`) VALUES
(1, 'Adressage IP', '2025-01-31 09:40:26', 'Bonjour,\r\nQui peut m\'aider sur ce sujet ?\r\nD\'avance merci', 'meliherdogan4002@gmail.com', 1),
(2, 'Le GROUP BY ', '2025-01-31 08:40:26', 'A quoi ça sert ?????????', 'ndiallo.3004@gmail.com', 1),
(3, 'Soirée fin d\'année', '2025-03-21 08:43:11', 'Venez nombreux....', 'meliherdogan4002@gmail.com', 5),
(4, 'Interro d\'Anglais', '2025-04-18 09:40:56', 'Il faut réviser quoi ??', 'ndiallo.3004@gmail.com', 4);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `idCat` int(11) NOT NULL,
  `nomCat` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`idCat`, `nomCat`) VALUES
(1, 'Matières technologiques'),
(2, 'Matières Générales'),
(3, 'Classes');

-- --------------------------------------------------------

--
-- Structure de la table `membre`
--

CREATE TABLE `membre` (
  `idMemb` varchar(50) NOT NULL,
  `nomMemb` varchar(50) NOT NULL,
  `prenomMemb` varchar(50) NOT NULL,
  `dateIns` datetime NOT NULL DEFAULT current_timestamp(),
  `mdpMemb` varchar(20) NOT NULL,
  `typeMemb` int(1) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `membre`
--

INSERT INTO `membre` (`idMemb`, `nomMemb`, `prenomMemb`, `dateIns`, `mdpMemb`, `typeMemb`) VALUES
('alexis@gmail.com', 'alexis', 'alexis', '2025-04-18 09:48:40', '123', 2),
('meliherdogan4002@gmail.com', 'Erdogan', 'Melih', '2025-01-31 09:39:09', '123456', 0),
('ndiallo.3004@gmail.com', 'Diallo', 'Ndèye ', '2025-01-31 10:39:09', '123456', 1);

-- --------------------------------------------------------

--
-- Structure de la table `reponse`
--

CREATE TABLE `reponse` (
  `idRep` int(11) NOT NULL,
  `idMemb` varchar(50) NOT NULL,
  `idArt` int(11) NOT NULL,
  `dateRep` datetime NOT NULL DEFAULT current_timestamp(),
  `contenuRep` varchar(1024) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reponse`
--

INSERT INTO `reponse` (`idRep`, `idMemb`, `idArt`, `dateRep`, `contenuRep`) VALUES
(1, 'meliherdogan4002@gmail.com', 2, '2025-01-31 09:41:14', 'Demande à Mme Bocq !'),
(2, 'ndiallo.3004@gmail.com', 1, '2025-01-31 10:41:14', 'Demande à M. Alves');

-- --------------------------------------------------------

--
-- Structure de la table `rubrique`
--

CREATE TABLE `rubrique` (
  `idRub` int(11) NOT NULL,
  `nomRub` varchar(100) NOT NULL,
  `descRub` varchar(3000) NOT NULL,
  `idCat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rubrique`
--

INSERT INTO `rubrique` (`idRub`, `nomRub`, `descRub`, `idCat`) VALUES
(1, 'Bloc 1 - Support et mise à disposition des services informatiques', 'Le développement des compétences de ce bloc apporte aux étudiants et aux apprentis une première initiation à l\'informatique d\'entreprise en ayant affaire à \r\nses différentes composantes : les utilisateurs, les équipements, les services réseaux et applicatifs. Plus prosaïquement, il s\'agit aussi de leur permettre de \r\nchoisir leur option (SISR ou SLAM) à l\'issue du premier semestre.', 1),
(2, 'Bloc 3 - Cybersécurité des services informatiques', 'Il s\'agit de former aux compétences permettant d\'appréhender les problématiques de sécurité pour intervenir efficacement dans un contexte fortement \r\nencadré réglementairement, notamment par le RGPD. ', 1),
(3, 'Culture générale et expression', 'Cette matière permet la maîtrise des contraintes de temps, de lieu, d’objectifs et \r\nd’adaptation au destinataire, choix des moyens d’expression appropriés, prise en compte de \r\nl’attitude et des questions du ou des interlocuteurs.', 2),
(4, 'Expression et communication en langue anglaise', 'L\'étude de l’anglais contribue à la formation intellectuelle et à l\'enrichissement culturel de l\'individu.', 2),
(5, 'SIO1', '', 3),
(6, 'SIO2', '', 3);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`idArt`),
  ADD KEY `fk_article_membre` (`idMemb`),
  ADD KEY `fk_article_rubrique` (`idRub`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`idCat`);

--
-- Index pour la table `membre`
--
ALTER TABLE `membre`
  ADD PRIMARY KEY (`idMemb`);

--
-- Index pour la table `reponse`
--
ALTER TABLE `reponse`
  ADD PRIMARY KEY (`idRep`),
  ADD KEY `Fk_reponse_article` (`idArt`),
  ADD KEY `Fk_reponse_membre` (`idMemb`);

--
-- Index pour la table `rubrique`
--
ALTER TABLE `rubrique`
  ADD PRIMARY KEY (`idRub`),
  ADD KEY `fk_rubrique_categorie` (`idCat`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `article`
--
ALTER TABLE `article`
  MODIFY `idArt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `reponse`
--
ALTER TABLE `reponse`
  MODIFY `idRep` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `rubrique`
--
ALTER TABLE `rubrique`
  MODIFY `idRub` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `article`
--
ALTER TABLE `article`
  ADD CONSTRAINT `fk_article_membre` FOREIGN KEY (`idMemb`) REFERENCES `membre` (`idMemb`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_article_rubrique` FOREIGN KEY (`idRub`) REFERENCES `rubrique` (`idRub`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `reponse`
--
ALTER TABLE `reponse`
  ADD CONSTRAINT `Fk_reponse_article` FOREIGN KEY (`idArt`) REFERENCES `article` (`idArt`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Fk_reponse_membre` FOREIGN KEY (`idMemb`) REFERENCES `membre` (`idMemb`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `rubrique`
--
ALTER TABLE `rubrique`
  ADD CONSTRAINT `fk_rubrique_categorie` FOREIGN KEY (`idCat`) REFERENCES `categorie` (`idCat`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
