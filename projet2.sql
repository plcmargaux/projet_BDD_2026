-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 08 déc. 2026 à 10:29
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projet2`
--

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `IDcategorie` int NOT NULL AUTO_INCREMENT,
  `Nom_c` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`IDcategorie`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`IDcategorie`, `Nom_c`) VALUES
(1, 'PC'),
(2, 'stockage');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `E_mail` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nom` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Prenom` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Rue` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `N_adre` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `MDP_client` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Liste_noire` tinyint(1) DEFAULT '0',
  `Code_postal` int NOT NULL,
  PRIMARY KEY (`E_mail`),
  UNIQUE KEY `E_mail` (`E_mail`),
  KEY `lien_client_ville` (`Code_postal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`E_mail`, `Nom`, `Prenom`, `Rue`, `N_adre`, `MDP_client`, `Liste_noire`, `Code_postal`) VALUES
('flo.dbs@gmail.com', 'Florian', 'Dubois', 'Gouvernement', '45', '$2y$10$yMjx4YsaNeaU7A9pNzzywu/k5v7vP368noA4Hf.aoQc9JN9/WpFXq', 0, 7000),
('nell.plc@outlook.fr', 'Place', 'Nell', 'Noulez', '9', '164487', 1, 7000);

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

DROP TABLE IF EXISTS `commande`;
CREATE TABLE IF NOT EXISTS `commande` (
  `N_commande` int NOT NULL AUTO_INCREMENT,
  `Date` date NOT NULL,
  `Commentaires` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `E_mail` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`N_commande`),
  KEY `lien_commande_client` (`E_mail`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`N_commande`, `Date`, `Commentaires`, `E_mail`) VALUES
(1, '2026-11-27', 'premiere commande', 'nell.plc@outlook.fr'),
(8, '2026-12-08', '', 'flo.dbs@gmail.com');

-- --------------------------------------------------------

--
-- Structure de la table `employe`
--

DROP TABLE IF EXISTS `employe`;
CREATE TABLE IF NOT EXISTS `employe` (
  `IDemploye` int NOT NULL AUTO_INCREMENT,
  `Nom_e` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Prenom_e` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `MDP_employe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `IDgrade` int NOT NULL,
  PRIMARY KEY (`IDemploye`),
  KEY `lien_employe_grade` (`IDgrade`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `employe`
--

INSERT INTO `employe` (`IDemploye`, `Nom_e`, `Prenom_e`, `MDP_employe`, `IDgrade`) VALUES
(2, 'Sabot', 'Kim', '$2y$10$rQ.Fq7qC6gwVdl4Ejg48yePFq/L.YoAB6RGdQQVxA/p', 2),
(3, 'Place', 'Sammy', '$2y$10$.g3651i/8vImXcjUQwtMz.lQEiFa/0RlzZSnbbElh7TCv.Q91bvPK', 1);

-- --------------------------------------------------------

--
-- Structure de la table `en_charge`
--

DROP TABLE IF EXISTS `en_charge`;
CREATE TABLE IF NOT EXISTS `en_charge` (
  `N_commande` int NOT NULL,
  `IDemploye` int NOT NULL,
  PRIMARY KEY (`N_commande`,`IDemploye`),
  KEY `lien_charge_commande` (`N_commande`),
  KEY `lien_charge_employe` (`IDemploye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `en_charge`
--

INSERT INTO `en_charge` (`N_commande`, `IDemploye`) VALUES
(1, 2);

-- --------------------------------------------------------

--
-- Structure de la table `etat_de_commande`
--

DROP TABLE IF EXISTS `etat_de_commande`;
CREATE TABLE IF NOT EXISTS `etat_de_commande` (
  `IDetat_commande` int NOT NULL AUTO_INCREMENT,
  `Etat` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`IDetat_commande`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `etat_de_commande`
--

INSERT INTO `etat_de_commande` (`IDetat_commande`, `Etat`) VALUES
(1, 'a traiter'),
(2, 'en cours'),
(3, 'termine');

-- --------------------------------------------------------

--
-- Structure de la table `grade`
--

DROP TABLE IF EXISTS `grade`;
CREATE TABLE IF NOT EXISTS `grade` (
  `IDgrade` int NOT NULL AUTO_INCREMENT,
  `Nom_du_grade` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`IDgrade`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `grade`
--

INSERT INTO `grade` (`IDgrade`, `Nom_du_grade`) VALUES
(1, 'administrateur'),
(2, 'salarie');

-- --------------------------------------------------------

--
-- Structure de la table `lien_etat`
--

DROP TABLE IF EXISTS `lien_etat`;
CREATE TABLE IF NOT EXISTS `lien_etat` (
  `N_commande` int NOT NULL,
  `IDetat_commande` int NOT NULL,
  `Date_heure` timestamp NOT NULL,
  PRIMARY KEY (`N_commande`,`IDetat_commande`),
  KEY `lien_lien_commande` (`N_commande`),
  KEY `lien_lien_etat` (`IDetat_commande`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `lien_etat`
--

INSERT INTO `lien_etat` (`N_commande`, `IDetat_commande`, `Date_heure`) VALUES
(1, 1, '2026-11-26 23:00:00'),
(8, 1, '2026-12-07 23:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `liste_articles`
--

DROP TABLE IF EXISTS `liste_articles`;
CREATE TABLE IF NOT EXISTS `liste_articles` (
  `N_commande` int NOT NULL,
  `Code_produit` int NOT NULL,
  `Quantite` int NOT NULL,
  PRIMARY KEY (`N_commande`,`Code_produit`),
  KEY `lien_liste_commande` (`N_commande`),
  KEY `lien_liste_produit` (`Code_produit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `liste_articles`
--

INSERT INTO `liste_articles` (`N_commande`, `Code_produit`, `Quantite`) VALUES
(1, 1, 3),
(8, 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

DROP TABLE IF EXISTS `produit`;
CREATE TABLE IF NOT EXISTS `produit` (
  `Code_produit` int NOT NULL,
  `Nom_p` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Prix` decimal(15,2) NOT NULL,
  `Quantite_en_stock` int NOT NULL,
  `IDcategorie` int NOT NULL,
  PRIMARY KEY (`Code_produit`),
  UNIQUE KEY `Code_produit` (`Code_produit`),
  KEY `lien_produit_categorie` (`IDcategorie`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`Code_produit`, `Nom_p`, `Prix`, `Quantite_en_stock`, `IDcategorie`) VALUES
(1, 'Asus', 789.00, 24, 1);

-- --------------------------------------------------------

--
-- Structure de la table `ville`
--

DROP TABLE IF EXISTS `ville`;
CREATE TABLE IF NOT EXISTS `ville` (
  `Code_postal` int NOT NULL,
  `Nom_v` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`Code_postal`),
  UNIQUE KEY `Code_postal` (`Code_postal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `ville`
--

INSERT INTO `ville` (`Code_postal`, `Nom_v`) VALUES
(7000, 'Mons');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `client`
--
ALTER TABLE `client`
  ADD CONSTRAINT `lien_client_ville` FOREIGN KEY (`Code_postal`) REFERENCES `ville` (`Code_postal`);

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `lien_commande_client` FOREIGN KEY (`E_mail`) REFERENCES `client` (`E_mail`);

--
-- Contraintes pour la table `employe`
--
ALTER TABLE `employe`
  ADD CONSTRAINT `lien_employe_grade` FOREIGN KEY (`IDgrade`) REFERENCES `grade` (`IDgrade`);

--
-- Contraintes pour la table `en_charge`
--
ALTER TABLE `en_charge`
  ADD CONSTRAINT `lien_charge_commande` FOREIGN KEY (`N_commande`) REFERENCES `commande` (`N_commande`),
  ADD CONSTRAINT `lien_charge_employe` FOREIGN KEY (`IDemploye`) REFERENCES `employe` (`IDemploye`);

--
-- Contraintes pour la table `lien_etat`
--
ALTER TABLE `lien_etat`
  ADD CONSTRAINT `lien_lien_commande` FOREIGN KEY (`N_commande`) REFERENCES `commande` (`N_commande`),
  ADD CONSTRAINT `lien_lien_etat` FOREIGN KEY (`IDetat_commande`) REFERENCES `etat_de_commande` (`IDetat_commande`);

--
-- Contraintes pour la table `liste_articles`
--
ALTER TABLE `liste_articles`
  ADD CONSTRAINT `lien_liste_commande` FOREIGN KEY (`N_commande`) REFERENCES `commande` (`N_commande`),
  ADD CONSTRAINT `lien_liste_produit` FOREIGN KEY (`Code_produit`) REFERENCES `produit` (`Code_produit`);

--
-- Contraintes pour la table `produit`
--
ALTER TABLE `produit`
  ADD CONSTRAINT `lien_produit_categorie` FOREIGN KEY (`IDcategorie`) REFERENCES `categorie` (`IDcategorie`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
