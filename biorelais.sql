-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 12 mai 2026 à 12:37
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `biorelais`
--

-- --------------------------------------------------------

--
-- Structure de la table `adherents`
--

DROP TABLE IF EXISTS `adherents`;
CREATE TABLE IF NOT EXISTS `adherents` (
  `idAdherent` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idAdherent`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `adherents`
--

INSERT INTO `adherents` (`idAdherent`) VALUES
(4),
(12);

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `idCategorie` int NOT NULL,
  `nomCategorie` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idCategorie`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`idCategorie`, `nomCategorie`) VALUES
(1, 'Fruits'),
(2, 'Légumes'),
(3, 'Vins'),
(4, 'Plantes médicinales'),
(5, 'Miel'),
(6, 'Produits laitiers'),
(7, 'Céréales et graines'),
(8, 'Herbes aromatiques'),
(9, 'Conserves'),
(10, 'Fleurs');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `idCommande` int NOT NULL AUTO_INCREMENT,
  `dateCommande` date DEFAULT NULL,
  `Statuts` enum('En cours','Valider') COLLATE utf8mb4_general_ci NOT NULL,
  `idAdherent` int NOT NULL,
  PRIMARY KEY (`idCommande`),
  KEY `idAdherent` (`idAdherent`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`idCommande`, `dateCommande`, `Statuts`, `idAdherent`) VALUES
(1, '2024-12-04', 'Valider', 4),
(2, '2024-12-04', 'Valider', 4),
(3, '2024-12-04', 'Valider', 4),
(4, '2024-12-04', 'En cours', 4),
(5, '2026-04-29', 'Valider', 12),
(6, '2026-04-29', 'Valider', 12),
(7, '2026-05-11', 'Valider', 12);

-- --------------------------------------------------------

--
-- Structure de la table `factures`
--

DROP TABLE IF EXISTS `factures`;
CREATE TABLE IF NOT EXISTS `factures` (
  `idFacture` int NOT NULL AUTO_INCREMENT,
  `idAdherent` int NOT NULL,
  `idCommande` int NOT NULL,
  `dateFacture` date DEFAULT NULL,
  `montantTotal` decimal(10,2) DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'Validee',
  PRIMARY KEY (`idFacture`),
  KEY `idAdherent` (`idAdherent`),
  KEY `idCommande` (`idCommande`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `factures`
--

INSERT INTO `factures` (`idFacture`, `idAdherent`, `idCommande`, `dateFacture`, `montantTotal`, `statut`) VALUES
(1, 12, 5, '2026-04-29', 1800.00, 'Validee'),
(2, 12, 6, '2026-04-29', 2200.00, 'Validee'),
(3, 12, 7, '2026-05-11', 180.00, 'Validee');

-- --------------------------------------------------------

--
-- Structure de la table `lignescommandes`
--

DROP TABLE IF EXISTS `lignescommandes`;
CREATE TABLE IF NOT EXISTS `lignescommandes` (
  `idCommande` int NOT NULL,
  `idProduit` int NOT NULL,
  `quantite` int DEFAULT NULL,
  PRIMARY KEY (`idCommande`,`idProduit`),
  KEY `idProduit` (`idProduit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `lignescommandes`
--

INSERT INTO `lignescommandes` (`idCommande`, `idProduit`, `quantite`) VALUES
(1, 7, 1),
(1, 9, 1),
(1, 17, 1),
(2, 7, 1),
(2, 10, 1),
(3, 7, 1),
(3, 17, 1),
(4, 6, 1),
(4, 7, 1),
(4, 8, 1),
(4, 11, 1),
(4, 20, 1),
(4, 22, 1),
(5, 13, 3),
(5, 14, 1),
(6, 7, 1),
(6, 8, 1),
(7, 5, 1);

-- --------------------------------------------------------

--
-- Structure de la table `lignesfactures`
--

DROP TABLE IF EXISTS `lignesfactures`;
CREATE TABLE IF NOT EXISTS `lignesfactures` (
  `idFacture` int NOT NULL,
  `idProduit` int NOT NULL,
  `quantite` int DEFAULT NULL,
  `prixUnitaire` decimal(10,2) DEFAULT NULL,
  `sousTotal` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`idFacture`,`idProduit`),
  KEY `idProduit` (`idProduit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `lignesfactures`
--

INSERT INTO `lignesfactures` (`idFacture`, `idProduit`, `quantite`, `prixUnitaire`, `sousTotal`) VALUES
(1, 13, 3, 400.00, 1200.00),
(1, 14, 1, 600.00, 600.00),
(2, 7, 1, 1200.00, 1200.00),
(2, 8, 1, 1000.00, 1000.00),
(3, 5, 1, 180.00, 180.00);

-- --------------------------------------------------------

--
-- Structure de la table `producteurs`
--

DROP TABLE IF EXISTS `producteurs`;
CREATE TABLE IF NOT EXISTS `producteurs` (
  `idProducteur` int NOT NULL AUTO_INCREMENT,
  `adresseProducteur` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `communeProducteur` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `codePostalProducteur` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `descriptifProducteur` text COLLATE utf8mb4_general_ci,
  `photoProducteur` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idProducteur`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `producteurs`
--

INSERT INTO `producteurs` (`idProducteur`, `adresseProducteur`, `communeProducteur`, `codePostalProducteur`, `descriptifProducteur`, `photoProducteur`) VALUES
(5, '13 Rue des Vignes', 'Saint-Laurent', '75012', 'Producteur de vins biologiques de haute qualité.', 'vigneron.jpg'),
(6, '2 Chemin des Plantes', 'Lyon', '69003', 'Productrice de plantes médicinales et aromatiques.', 'plantes.jpg'),
(7, '45 Rue des Fruits', 'Nice', '06000', 'Producteur de fruits bio, notamment pommes et poires.', 'fruits.jpg'),
(8, '3 Rue du Miel', 'Avignon', '84000', 'Productrice de miel bio récolté localement.', 'miel.jpg'),
(9, '22 Rue des Cerises', 'Nancy', '54000', 'Producteur de cerises biologiques, fraiches et en conserves.', 'cerises.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

DROP TABLE IF EXISTS `produits`;
CREATE TABLE IF NOT EXISTS `produits` (
  `idProduit` int NOT NULL AUTO_INCREMENT,
  `nomProduit` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `descriptifProduit` text COLLATE utf8mb4_general_ci,
  `photoProduit` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idCategorie` int NOT NULL,
  `idProducteur` int NOT NULL,
  PRIMARY KEY (`idProduit`),
  KEY `idProducteur` (`idProducteur`),
  KEY `produits_ibfk_1` (`idCategorie`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`idProduit`, `nomProduit`, `descriptifProduit`, `photoProduit`, `idCategorie`, `idProducteur`) VALUES
(1, 'Pommes Bio', 'Pommes fraîches et sucrées, cultivées sans pesticides.', 'pommes.jpg', 1, 7),
(2, 'Poires Bio', 'Poires juteuses, cultivées selon des méthodes biologiques.', 'poires.jpg', 1, 7),
(3, 'Cerises Bio', 'Cerises sucrées récoltées à la main.', 'cerises.jpg', 1, 9),
(4, 'Tomates Bio', 'Tomates savoureuses et riches en vitamines.', 'tomates.jpg', 2, 8),
(5, 'Carottes Bio', 'Carottes croquantes cultivées localement.', 'carottes.jpg', 2, 8),
(6, 'Courgettes Bio', 'Courgettes biologiques parfaites pour vos recettes.', 'courgettes.jpg', 2, 8),
(7, 'Vin Rouge Bio', 'Vin rouge bio, produit localement, parfait pour accompagner vos repas.', 'vin_rouge.jpg', 3, 5),
(8, 'Vin Blanc Bio', 'Vin blanc bio, léger et fruité.', 'vin_blanc.jpg', 3, 5),
(9, 'Thé de Camomille', 'Thé de camomille bio, idéal pour la détente.', 'camomille.jpg', 4, 6),
(10, 'Menthe Fraîche', 'Menthe bio, idéale pour les infusions et recettes.', 'menthe.jpg', 4, 6),
(11, 'Miel de Lavande', 'Miel bio récolté à partir de fleurs de lavande.', 'miel_lavande.jpg', 5, 8),
(12, 'Miel de Fleurs', 'Miel bio diversifié, récolté de différentes fleurs locales.', 'miel_fleurs.jpg', 5, 8),
(13, 'Lait Bio', 'Lait entier bio, issu de fermes locales.', 'lait.jpg', 6, 7),
(14, 'Fromage Bio', 'Fromage bio artisanal, fabriqué avec du lait frais.', 'fromage.jpg', 6, 7),
(15, 'Avoine Bio', 'Avoine biologique, idéale pour vos petits déjeuners.', 'avoine.jpg', 7, 9),
(16, 'Graines de Chia', 'Graines de chia bio, parfaites pour vos smoothies.', 'chia.jpg', 7, 9),
(17, 'Basilic Frais', 'Basilic bio frais, idéal pour vos recettes méditerranéennes.', 'basilic.jpg', 8, 6),
(18, 'Thym Frais', 'Thym bio, parfait pour vos plats cuisinés.', 'thym.jpg', 8, 6),
(19, 'Conserves de Tomates', 'Tomates bio en conserve, parfaites pour vos recettes.', 'conserves_tomates.jpg', 9, 9),
(20, 'Conserves de Pêches', 'Pêches bio en conserve, sucrées et juteuses.', 'conserves_peches.jpg', 9, 9),
(21, 'Fleurs de Lavande', 'Fleurs de lavande séchées, parfaites pour vos déco ou infusions.', 'lavande.jpg', 10, 8),
(22, 'Rose Bio', 'Roses bio, cultivées sans pesticides, pour vos occasions spéciales.', 'rose.jpg', 10, 8);

-- --------------------------------------------------------

--
-- Structure de la table `proposer`
--

DROP TABLE IF EXISTS `proposer`;
CREATE TABLE IF NOT EXISTS `proposer` (
  `idVentes` int NOT NULL,
  `idProduit` int NOT NULL,
  `unite` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `quantite` int DEFAULT NULL,
  `prix` int DEFAULT NULL,
  PRIMARY KEY (`idVentes`,`idProduit`),
  KEY `idProduit` (`idProduit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `proposer`
--

INSERT INTO `proposer` (`idVentes`, `idProduit`, `unite`, `quantite`, `prix`) VALUES
(1, 1, 'kg', 100, 350),
(1, 2, 'kg', 80, 400),
(1, 4, 'kg', 150, 250),
(1, 5, 'kg', 120, 180),
(1, 7, 'bouteille', 50, 1200),
(1, 8, 'bouteille', 40, 1000),
(1, 9, 'paquet', 200, 350),
(1, 10, 'botte', 100, 200),
(1, 11, 'pot', 80, 800),
(1, 12, 'pot', 100, 750),
(1, 13, 'litre', 200, 400),
(1, 14, 'piece', 150, 600),
(1, 15, 'kg', 120, 450),
(1, 16, 'paquet', 200, 550),
(1, 17, 'botte', 90, 250),
(1, 18, 'botte', 80, 200),
(1, 19, 'boite', 120, 350),
(1, 20, 'boite', 100, 400),
(1, 21, 'botte', 60, 300),
(1, 22, 'botte', 50, 800);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `idUtilisateur` int NOT NULL AUTO_INCREMENT,
  `mail` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mdp` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nomUtilisateur` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `prenomUtilisateur` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `identifiant` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idUtilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`idUtilisateur`, `mail`, `mdp`, `statut`, `nomUtilisateur`, `prenomUtilisateur`, `identifiant`) VALUES
(4, 'bastiengassiotlepipe@gmail.com', 'fc776d93487767cc28ce036e5faf236f', 'adherent', 'Gassiot--Le Pipe', 'Bastien', 'bgassiot'),
(5, 'lucas.vigneron@example.com', '8f1eaa8593b1f4c7ef3a4387d54c8364', 'producteur', 'Vigneron', 'Lucas', 'vigneron123'),
(6, 'marie.plantes@example.com', 'd9f7288eb5c33f398fff86c7d4fc5a56', 'producteur', 'Plantes', 'Marie', 'plantes456'),
(7, 'paul.fruits@example.com', '61ccea10a9192fd61d49a1bd11009fbb', 'producteur', 'Fruits', 'Paul', 'fruits789'),
(8, 'elisabeth.miel@example.com', '12f6b20b8861978334a9c20e6681b47a', 'producteur', 'Miel', 'Elisabeth', 'miel101'),
(9, 'jean.cerises@example.com', '7f5651445fd667d7dd25b3a2003f13ea', 'producteur', 'Cerises', 'Jean', 'cerises202'),
(10, 'test@test.fr', '098f6bcd4621d373cade4e832627b4f6', 'adherent', 'test', 'test', 'test'),
(12, 'toto@ici.com', 'f71dbe52628a3f83a77ab494817525c6', 'adherent', 'test', 'test', 'fgarrido'),
(13, 'admin@biorelais.fr', '21232f297a57a5a743894a0e4a801fc3', 'bioRelai', 'BioRelai', 'Admin', 'admin');

--
-- Déclencheurs `utilisateurs`
--
DROP TRIGGER IF EXISTS `after_insert_utilisateur`;
DELIMITER $$
CREATE TRIGGER `after_insert_utilisateur` AFTER INSERT ON `utilisateurs` FOR EACH ROW BEGIN
    -- Si le statut est "Adherents", créer un adhérent
    IF NEW.statut = 'Adherents' THEN
        INSERT INTO adherents (idAdherent) VALUES (NEW.idUtilisateur);
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `ventes`
--

DROP TABLE IF EXISTS `ventes`;
CREATE TABLE IF NOT EXISTS `ventes` (
  `idVentes` int NOT NULL AUTO_INCREMENT,
  `dateVente` date DEFAULT NULL,
  `dateDebutProd` date DEFAULT NULL,
  `dateFinProd` date DEFAULT NULL,
  `dateDebutCli` date DEFAULT NULL,
  `dateFinCli` date DEFAULT NULL,
  `idCommande` int NOT NULL,
  PRIMARY KEY (`idVentes`),
  KEY `idCommande` (`idCommande`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ventes`
--

INSERT INTO `ventes` (`idVentes`, `dateVente`, `dateDebutProd`, `dateFinProd`, `dateDebutCli`, `dateFinCli`, `idCommande`) VALUES
(1, '2026-04-29', '2026-04-24', '2026-05-09', '2026-04-29', '2026-05-06', 1),
(2, '2026-04-29', NULL, NULL, NULL, NULL, 5),
(3, '2026-04-29', NULL, NULL, NULL, NULL, 6),
(4, '2026-05-11', NULL, NULL, NULL, NULL, 7);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `adherents`
--
ALTER TABLE `adherents`
  ADD CONSTRAINT `adherents_ibfk_1` FOREIGN KEY (`idAdherent`) REFERENCES `utilisateurs` (`idUtilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`idAdherent`) REFERENCES `adherents` (`idAdherent`);

--
-- Contraintes pour la table `factures`
--
ALTER TABLE `factures`
  ADD CONSTRAINT `factures_ibfk_1` FOREIGN KEY (`idAdherent`) REFERENCES `adherents` (`idAdherent`),
  ADD CONSTRAINT `factures_ibfk_2` FOREIGN KEY (`idCommande`) REFERENCES `commandes` (`idCommande`);

--
-- Contraintes pour la table `lignescommandes`
--
ALTER TABLE `lignescommandes`
  ADD CONSTRAINT `lignescommandes_ibfk_1` FOREIGN KEY (`idCommande`) REFERENCES `commandes` (`idCommande`),
  ADD CONSTRAINT `lignescommandes_ibfk_2` FOREIGN KEY (`idProduit`) REFERENCES `produits` (`idProduit`);

--
-- Contraintes pour la table `lignesfactures`
--
ALTER TABLE `lignesfactures`
  ADD CONSTRAINT `lignesfactures_ibfk_1` FOREIGN KEY (`idFacture`) REFERENCES `factures` (`idFacture`),
  ADD CONSTRAINT `lignesfactures_ibfk_2` FOREIGN KEY (`idProduit`) REFERENCES `produits` (`idProduit`);

--
-- Contraintes pour la table `producteurs`
--
ALTER TABLE `producteurs`
  ADD CONSTRAINT `producteurs_ibfk_1` FOREIGN KEY (`idProducteur`) REFERENCES `utilisateurs` (`idUtilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `produits`
--
ALTER TABLE `produits`
  ADD CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`idCategorie`) REFERENCES `categories` (`idCategorie`),
  ADD CONSTRAINT `produits_ibfk_2` FOREIGN KEY (`idProducteur`) REFERENCES `producteurs` (`idProducteur`);

--
-- Contraintes pour la table `proposer`
--
ALTER TABLE `proposer`
  ADD CONSTRAINT `proposer_ibfk_1` FOREIGN KEY (`idVentes`) REFERENCES `ventes` (`idVentes`),
  ADD CONSTRAINT `proposer_ibfk_2` FOREIGN KEY (`idProduit`) REFERENCES `produits` (`idProduit`);

--
-- Contraintes pour la table `ventes`
--
ALTER TABLE `ventes`
  ADD CONSTRAINT `ventes_ibfk_1` FOREIGN KEY (`idCommande`) REFERENCES `commandes` (`idCommande`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
