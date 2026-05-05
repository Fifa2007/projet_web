-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : mar. 05 mai 2026 à 08:54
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
-- Base de données : `user`
--

-- --------------------------------------------------------

--
-- Structure de la table `Articles`
--

CREATE TABLE `Articles` (
  `id_article` mediumint(9) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `prix` float NOT NULL,
  `categorie` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Articles`
--

INSERT INTO `Articles` (`id_article`, `designation`, `prix`, `categorie`) VALUES
(1, 'Canon EOS 3000V zoom 28/80', 329, 'photo'),
(3, 'Cassette DV60 par 5', 26, 'divers'),
(5, 'Cam&eacute;scope Panasonic SV-AV 100', 1490, 'video'),
(7, 'Caméscope Sony DCR-PC330', 1629, ''),
(8, 'Portable Dell X300', 1715, 'Informatique '),
(9, 'DVD vierge par 3', 18, 'divers'),
(10, 'PC Bureau HP497 écran TFT', 1500, ''),
(11, 'Nikon F80', 479, ''),
(12, 'Portable Samsung X15 XVM', 1999, 'Informatique '),
(13, 'PC Portable Sony Z1-XMP', 2399, 'Informatique ');

-- --------------------------------------------------------

--
-- Structure de la table `Client`
--

CREATE TABLE `Client` (
  `id_client` mediumint(9) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `Prenom` varchar(30) NOT NULL,
  `Sexe` varchar(7) NOT NULL,
  `Age` int(2) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Ville` varchar(30) NOT NULL,
  `Telephone` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Client`
--

INSERT INTO `Client` (`id_client`, `nom`, `Prenom`, `Sexe`, `Age`, `Email`, `Ville`, `Telephone`) VALUES
(3, 'Nougbognonhou', 'Fifa', 'Féminin', 15, 'nougbognonhoufifa@gmail.com', 'Cotonou', 76688900);

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id_commande` mediumint(9) NOT NULL,
  `id_client` mediumint(9) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ligne`
--

CREATE TABLE `ligne` (
  `id_commande` mediumint(9) NOT NULL,
  `id_article` mediumint(9) NOT NULL,
  `quantité` int(11) NOT NULL,
  `pu` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `login`
--

CREATE TABLE `login` (
  `id_user` mediumint(9) NOT NULL,
  `mp` varchar(30) NOT NULL,
  `mail` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `login`
--

INSERT INTO `login` (`id_user`, `mp`, `mail`) VALUES
(3, 'qwertyui', 'nougbognonhoufifa@gmail.com'),
(5, 'qwertyui', 'tychiqueahissou@gmail.com'),
(6, 'qwertyui', 'Mariquessn@gmail.com');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Articles`
--
ALTER TABLE `Articles`
  ADD PRIMARY KEY (`id_article`),
  ADD UNIQUE KEY `designation` (`designation`);

--
-- Index pour la table `Client`
--
ALTER TABLE `Client`
  ADD PRIMARY KEY (`id_client`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `fk_commnde_Client` (`id_client`);

--
-- Index pour la table `ligne`
--
ALTER TABLE `ligne`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `fk_ligne_Articles` (`id_article`);

--
-- Index pour la table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `mail` (`mail`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Articles`
--
ALTER TABLE `Articles`
  MODIFY `id_article` mediumint(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `Client`
--
ALTER TABLE `Client`
  MODIFY `id_client` mediumint(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `login`
--
ALTER TABLE `login`
  MODIFY `id_user` mediumint(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `fk_commnde_Client` FOREIGN KEY (`id_client`) REFERENCES `Client` (`id_client`);

--
-- Contraintes pour la table `ligne`
--
ALTER TABLE `ligne`
  ADD CONSTRAINT `fk_ligne_Articles` FOREIGN KEY (`id_article`) REFERENCES `Articles` (`id_article`),
  ADD CONSTRAINT `fk_ligne_commande` FOREIGN KEY (`id_commande`) REFERENCES `commande` (`id_commande`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
