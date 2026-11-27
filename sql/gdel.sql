-- phpMyAdmin SQL Dump
-- version 4.5.2
-- http://www.phpmyadmin.net
--
-- Client :  localhost
-- Généré le :  Dim 17 Juillet 2016 à 10:16
-- Version du serveur :  10.1.10-MariaDB
-- Version de PHP :  5.6.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `gdel`
--
CREATE DATABASE IF NOT EXISTS `gdel` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `gdel`;

-- --------------------------------------------------------

--
-- Structure de la table `administrateur`
--

CREATE TABLE `administrateur` (
  `idAdmin` int(11) NOT NULL,
  `nomAdmin` varchar(20) NOT NULL,
  `postnomAdmin` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `login` varchar(20) NOT NULL,
  `pass` varchar(20) NOT NULL,
  `urlAvatarAdmin` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `administrateur`
--

INSERT INTO `administrateur` (`idAdmin`, `nomAdmin`, `postnomAdmin`, `email`, `login`, `pass`, `urlAvatarAdmin`) VALUES
(1, 'Abeli', 'Kimbilinga', 'admin@example.com', 'admin', 'admin', 'images/upload/user.png');

-- --------------------------------------------------------

--
-- Structure de la table `appartenir`
--

CREATE TABLE `appartenir` (
  `id` int(11) NOT NULL,
  `idEcole` int(11) NOT NULL,
  `idClasse` int(11) NOT NULL,
  `anneeScolaire` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `appartenir`
--

INSERT INTO `appartenir` (`id`, `idEcole`, `idClasse`, `anneeScolaire`) VALUES
(1, 1, 1, '2015-2016'),
(2, 1, 2, '2015-2016'),
(3, 22, 21, '2015-2016'),
(4, 1, 21, '2015-2016'),
(5, 1, 12, '2015-2016'),
(6, 1, 3, '2015-2016'),
(7, 1, 7, '2015-2016'),
(8, 26, 1, '2015-2016'),
(9, 26, 14, '2015-2016'),
(10, 26, 20, '2015-2016'),
(11, 26, 22, '2015-2016'),
(12, 26, 17, '2015-2016'),
(13, 26, 15, '2015-2016'),
(14, 27, 13, '2015-2016'),
(15, 27, 12, '2015-2016');

-- --------------------------------------------------------

--
-- Structure de la table `classes`
--

CREATE TABLE `classes` (
  `idClasse` int(11) NOT NULL,
  `intitule` varchar(20) NOT NULL,
  `section` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `classes`
--

INSERT INTO `classes` (`idClasse`, `intitule`, `section`) VALUES
(1, '1er', 'CO'),
(2, '3e MP', ''),
(3, '4e MP', ''),
(4, '5e MP', ''),
(5, '6e MP', ''),
(6, '3e MP', ''),
(7, '3e SC', ''),
(8, '3e BIO', ''),
(9, '4e BIO', ''),
(10, '1er CO', ''),
(11, '2e CO', ''),
(12, '2e CO', ''),
(13, '1er CO', ''),
(14, '2e', 'CI'),
(15, '6e', 'BIO'),
(17, '5e', 'CI'),
(20, '3e', 'CI'),
(21, '6e', 'HS'),
(22, '4e', 'Hp');

-- --------------------------------------------------------

--
-- Structure de la table `config`
--

CREATE TABLE `config` (
  `idConfig` int(11) NOT NULL,
  `idEcole` int(11) NOT NULL,
  `anneeEncours` varchar(10) NOT NULL,
  `stylePolice` varchar(30) NOT NULL DEFAULT 'Times',
  `formatBulletin` varchar(10) NOT NULL DEFAULT 'A4',
  `periodeEncours` varchar(10) NOT NULL DEFAULT 'periode1',
  `dateDebutP1` date NOT NULL,
  `dateFinP1` date NOT NULL,
  `dateDebutP2` datetime NOT NULL,
  `dateFinP2` datetime NOT NULL,
  `dateDebutP3` datetime NOT NULL,
  `dateFinP3` datetime NOT NULL,
  `dateDebutP4` datetime NOT NULL,
  `dateFinP4` datetime NOT NULL,
  `dateDebutEx1` datetime NOT NULL,
  `dateFinEx1` datetime NOT NULL,
  `dateDebutEx2` datetime NOT NULL,
  `dateFinEx2` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `config`
--

INSERT INTO `config` (`idConfig`, `idEcole`, `anneeEncours`, `stylePolice`, `formatBulletin`, `periodeEncours`, `dateDebutP1`, `dateFinP1`, `dateDebutP2`, `dateFinP2`, `dateDebutP3`, `dateFinP3`, `dateDebutP4`, `dateFinP4`, `dateDebutEx1`, `dateFinEx1`, `dateDebutEx2`, `dateFinEx2`) VALUES
(1, 1, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 11, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(32, 12, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(35, 13, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(51, 17, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(52, 18, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(53, 18, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(54, 19, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(55, 20, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(56, 21, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(57, 21, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(58, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(59, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(60, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(61, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(62, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(63, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(64, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(65, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(66, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(67, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(68, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(69, 22, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(70, 23, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(71, 23, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(72, 24, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(73, 25, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(74, 26, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(75, 27, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(76, 27, '2015-2016', 'Times', 'A4', 'periode1', '0000-00-00', '0000-00-00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `cotes`
--

CREATE TABLE `cotes` (
  `idCotation` int(11) NOT NULL,
  `idCours` int(11) DEFAULT NULL,
  `matrEleve` varchar(10) CHARACTER SET latin1 DEFAULT NULL,
  `matrEnseignant` varchar(10) CHARACTER SET latin1 DEFAULT NULL,
  `PointPeriode1` double DEFAULT NULL,
  `PointPeriode2` double DEFAULT NULL,
  `PointExamen1` double DEFAULT NULL,
  `PointSemestre1` double DEFAULT NULL,
  `PointPeriode3` double DEFAULT NULL,
  `PointPeriode4` double DEFAULT NULL,
  `PointExamen2` double DEFAULT NULL,
  `PointSemestre2` int(11) DEFAULT NULL,
  `Pourcentage` double DEFAULT NULL,
  `Place` int(11) DEFAULT NULL,
  `idEcole` int(11) DEFAULT NULL,
  `idClasse` int(11) NOT NULL,
  `anneeScolaire` varchar(10) NOT NULL,
  `etat` varchar(15) NOT NULL DEFAULT 'Non publier',
  `obs` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `cotes`
--

INSERT INTO `cotes` (`idCotation`, `idCours`, `matrEleve`, `matrEnseignant`, `PointPeriode1`, `PointPeriode2`, `PointExamen1`, `PointSemestre1`, `PointPeriode3`, `PointPeriode4`, `PointExamen2`, `PointSemestre2`, `Pourcentage`, `Place`, `idEcole`, `idClasse`, `anneeScolaire`, `etat`, `obs`) VALUES
(1, 5, 'El02', '013', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(2, 5, 'El03', '013', 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(3, 5, 'El07', '013', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(4, 5, 'El04', '013', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(5, 5, 'El01', '013', 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(6, 21, 'El02', '908', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(7, 21, 'El03', '908', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(8, 21, 'El07', '908', 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(9, 21, 'El04', '908', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(10, 21, 'El01', '908', 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(11, 12, 'El02', '908', 16, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(12, 12, 'El03', '908', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(13, 12, 'El07', '908', 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(14, 12, 'El04', '908', 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(15, 12, 'El01', '908', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(16, 22, 'El02', '013', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(17, 22, 'El03', '013', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(18, 22, 'El07', '013', 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(19, 22, 'El04', '013', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(20, 22, 'El01', '013', 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(21, 15, 'El02', '013', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(22, 15, 'El03', '013', 20, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(23, 15, 'El07', '013', 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(24, 15, 'El04', '013', 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(25, 15, 'El01', '013', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(26, 14, 'El02', '015', 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(27, 14, 'El03', '015', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(28, 14, 'El07', '015', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(29, 14, 'El04', '015', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(30, 14, 'El01', '015', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(31, 24, 'El02', '015', 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(32, 24, 'El03', '015', 17, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(33, 24, 'El07', '015', 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(34, 24, 'El04', '015', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(35, 24, 'El01', '015', 13, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(36, 23, 'El02', '015', 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(37, 23, 'El03', '015', 13, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(38, 23, 'El07', '015', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(39, 23, 'El04', '015', 17, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(40, 23, 'El01', '015', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(41, 13, 'El02', '015', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(42, 13, 'El03', '015', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(43, 13, 'El07', '015', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(44, 13, 'El04', '015', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(45, 13, 'El01', '015', 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(46, 11, 'El02', '120', 17, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(47, 11, 'El03', '120', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(48, 11, 'El07', '120', 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(49, 11, 'El04', '120', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(50, 11, 'El01', '120', 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(51, 1, 'El02', '120', 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(52, 1, 'El03', '120', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(53, 1, 'El07', '120', 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(54, 1, 'El04', '120', 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(55, 1, 'El01', '120', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 13, '2015-2016', 'Non publier', ''),
(56, 11, 'El08', '120', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 12, '2015-2016', 'Non publier', '');

-- --------------------------------------------------------

--
-- Structure de la table `cours`
--

CREATE TABLE `cours` (
  `idCours` int(11) NOT NULL,
  `intitule` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `cours`
--

INSERT INTO `cours` (`idCours`, `intitule`) VALUES
(1, 'Mathématique'),
(4, 'Physique'),
(5, 'Français'),
(11, 'Anglais'),
(12, 'Techologie'),
(13, 'Musique'),
(14, 'Dessin'),
(15, 'Sciences'),
(17, 'Gymnastique'),
(18, 'Biologie'),
(20, 'Informatique'),
(21, 'ECM'),
(22, 'Gymnastique'),
(23, 'Histoire'),
(24, 'Géographie');

-- --------------------------------------------------------

--
-- Structure de la table `ecoles`
--

CREATE TABLE `ecoles` (
  `codeEcole` int(11) NOT NULL,
  `designationEcole` varchar(100) NOT NULL,
  `boitePostale` varchar(10) NOT NULL,
  `slogan` varchar(100) NOT NULL,
  `coffesionReligieuse` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `logo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `ecoles`
--

INSERT INTO `ecoles` (`codeEcole`, `designationEcole`, `boitePostale`, `slogan`, `coffesionReligieuse`, `email`, `phone`, `logo`) VALUES
(2, 'INSTITUT MWANZO', '855', 'uhuhuhu', 'protestante', 'mwanzo@gdel.com', '+2439986625', 'images/Hewlett-Packard.jpg'),
(3, 'INSTITUT KASALI', '908', 'Kasali', 'anglicane', 'kasali@gdel.com', '+2439986625', 'images/user.png'),
(5, 'INSTITUT LASAGESSE', '9087', 'OK', 'adventiste', 'sagesse@gdel.com', '+2439986625', 'images/Hewlett-Packard.jpg'),
(9, 'INSTITUT FADHILI', '256', 'Courage maman Joice.', 'protestante', 'fadhili@gdel.com', '+2438418543', 'images/user.png'),
(10, 'INSTITUT HUAI', '9087', 'Vrai Vrai', 'catholique', 'haki@gdel.com', '+2438418543', 'images/upload/1466346690.jpg'),
(11, 'INSTITUT Kindu', '908', 'le Travail assure l''idépendance', 'protestante', 'mail@gdel.com', '+243847124617', 'images/upload/1467512431.jpg'),
(13, 'INSTITUT HODARI', '754', 'OK', 'kimbaguiste', 'hodarii@gdel.com', '+243847124617', 'images/upload/1467530785.jpg'),
(18, 'INSTITUT IMANI PANZI', '754', 'Ok', 'protestante', 'hpanzi@gdel', '+2439986625', 'images/upload/1468261021.jpg'),
(19, 'INSTITUT St GUIDO M.C.', '892', 'Amour Travail', 'catholique', 'st.guido@gmail.com', '2439934786747', 'images/upload/1467550693.jpg'),
(20, 'institut mambo', '893', 'Toutes les filles à l''école', 'protestante', 'abeli.kimbilinga@facebook.com', '00847124620', 'images/upload/1467550816.jpg'),
(21, 'panzi', '154', 'Vivre pour les autres', 'protestante', 'panzimm@gmail.com', '125487', 'images/upload/user.png'),
(25, 'lo', 'lo', 'lo', 'anglicane', 'lo', 'lo', 'images/upload/1468101152.jpg'),
(26, 'Groupe scolaire Nexus', '7860', 'L\\\\\\''assurance et la qualité', 'privee', 'nexus@gdel.com', '0987655443', 'images/upload/1468182361.jpg'),
(27, 'INSTITUT EDAP', '855', 'Justice-Paix-Travail', 'officielle', 'edap@gmail.com', '0987655443', 'images/upload/1468261262.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `eleves`
--

CREATE TABLE `eleves` (
  `idEleve` int(11) NOT NULL,
  `nomEleve` varchar(20) NOT NULL,
  `postnomEleve` varchar(20) NOT NULL,
  `prenomEleve` varchar(20) DEFAULT NULL,
  `sexeEleve` varchar(1) NOT NULL,
  `lieuNaissEleve` varchar(20) DEFAULT NULL,
  `dateNaissEleve` date DEFAULT NULL,
  `urlAvatarEleve` varchar(50) CHARACTER SET latin1 DEFAULT NULL,
  `adresse` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `eleves`
--

INSERT INTO `eleves` (`idEleve`, `nomEleve`, `postnomEleve`, `prenomEleve`, `sexeEleve`, `lieuNaissEleve`, `dateNaissEleve`, `urlAvatarEleve`, `adresse`) VALUES
(1, 'Esther', 'Kimbilinga', 'RBC', 'F', 'Bukavu', '2006-06-07', 'images/upload/user.png', ' adresse'),
(2, 'Abeli', 'Kimbilinga', 'Hulk', 'M', 'z', '2016-06-07', 'images/upload/1465330011.jpg', 'Bkv'),
(3, 'Olinda', 'Koko', 'Patient', 'M', 'Hombo', '2001-07-02', 'images/upload/1467460622.jpg', 'BKV'),
(4, 'Kiranga', 'Kabala', 'Lili', 'F', 'Bkv', '2002-07-02', 'images/upload/1467460704.jpg', 'Bkv'),
(5, 'Albert', 'Kamama', 'hulaire', 'M', 'Bkv', '2001-07-10', 'images/upload/1468184488.jpg', 'Karhale'),
(6, 'Alice', 'Sakina', 'Sarha', 'F', 'Kindu', '1998-07-10', 'images/upload/1468184601.jpg', 'Av. Manieme'),
(7, 'Salomon', 'Kimbilinga', '', 'M', 'Bkv', '2002-07-10', 'images/upload/1468184822.jpg', 'Kigali'),
(8, 'Lauraine', 'Malela', 'Jeanne', 'F', 'Kindu', '2002-07-10', 'images/upload/user.png', 'Kongolo'),
(9, 'Sumaili', 'Rajabu', 'Jules', 'M', 'Idjwi', '2001-07-14', 'images/upload/user.png', 'Route d''Uvira'),
(13, 'Sumaili', 'Chivara', 'Hlk', 'F', 'Idjwi', '2016-07-14', 'images/upload/1468452490.jpg', ' adresse'),
(14, 'Sumaili', 'Chivara', 'Hlk', 'F', 'Idjwi', '2016-07-14', 'images/upload/1468452586.jpg', ' adresse'),
(15, 'Ange', 'Chivara', 'Esther', 'F', 'Bkv', '2001-07-14', 'images/upload/user.png', ' adresse'),
(16, 'Ushindi', 'Maroy', 'Luc', 'M', 'Kindu', '2004-07-14', 'images/upload/1468452693.jpg', 'Bkv');

-- --------------------------------------------------------

--
-- Structure de la table `enseignants`
--

CREATE TABLE `enseignants` (
  `matrEnseignant` varchar(10) NOT NULL,
  `nomEnseignant` varchar(20) NOT NULL,
  `postnomEnseignant` varchar(20) NOT NULL,
  `prenomEnseignant` varchar(20) DEFAULT NULL,
  `sexeEnseignant` varchar(1) DEFAULT NULL,
  `lieuNaissEnseignant` varchar(20) DEFAULT NULL,
  `dateNaissEnseignant` date DEFAULT NULL,
  `gradeEnseignant` varchar(20) DEFAULT NULL,
  `login` varchar(20) DEFAULT NULL,
  `passe` varchar(20) DEFAULT NULL,
  `urlAvatarEnse` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `enseignants`
--

INSERT INTO `enseignants` (`matrEnseignant`, `nomEnseignant`, `postnomEnseignant`, `prenomEnseignant`, `sexeEnseignant`, `lieuNaissEnseignant`, `dateNaissEnseignant`, `gradeEnseignant`, `login`, `passe`, `urlAvatarEnse`) VALUES
('013', 'Abel', 'Kimbilinga Hulk', 'Hulk', 'F', 'Bukavu', '1992-12-30', 'G3', 'lova', 'lova', 'images/upload/1465815290.jpg'),
('014', 'Abel', 'Kimbilinga', 'Hulk', 'M', 'Bukavu', '1992-12-30', 'L2', 'hulk', 'hulk', 'images/upload/1465815290.jpg'),
('015', 'Kukula', 'Mignon', 'Pierre', 'M', 'Katakokombe', '1992-12-30', 'G3', 'kokula', 'kokula', 'images/upload/1465815290.jpg'),
('1', 'Abel', 'Kimbilinga', 'Hulk', 'M', 'Bukavu', '1992-12-30', 'L2', 'hulk1', 'hulk1', 'images/upload/1465815290.jpg'),
('120', 'Mwalimu', 'Mzuri', 'rafki', 'M', 'BKV', '1975-04-05', 'G3', 'mwalimu', 'mwalimu', 'images/upload/1465815290.jpg'),
('908', 'Kukula', 'Lubala', 'jean', 'M', 'Uvira', '1990-12-30', 'G3', 'jean', 'jean', 'images/upload/1465815290.jpg'),
('A002', 'bon', 'enseignant', 'ami', 'M', 'Bkv', '1995-04-05', 'L2', 'enseignant', 'enseignant', 'images/upload/1465815290.jpg'),
('ç_àèç', 'gfhjkgfhl', 'vvkhh', 'bl', 'F', 'hjio', '0000-00-00', 'L2', 'nioio', 'opop', 'images/upload/1467552869.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `enseigner`
--

CREATE TABLE `enseigner` (
  `id` int(11) NOT NULL,
  `idEcole` int(11) NOT NULL,
  `idClasse` int(11) NOT NULL,
  `matrEnseignant` varchar(10) NOT NULL,
  `idCours` int(11) NOT NULL,
  `maxPeriode` double NOT NULL,
  `maxExamen` double NOT NULL,
  `anneeScolaire` varchar(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `enseigner`
--

INSERT INTO `enseigner` (`id`, `idEcole`, `idClasse`, `matrEnseignant`, `idCours`, `maxPeriode`, `maxExamen`, `anneeScolaire`) VALUES
(1, 1, 1, '908', 12, 20, 40, '2015-2016'),
(3, 1, 1, '908', 11, 20, 40, '2015-2016'),
(5, 1, 1, '908', 20, 10, 20, '2015-2016'),
(6, 1, 1, '908', 21, 10, 20, '2015-2016'),
(7, 1, 1, '015', 22, 20, 40, '2015-2016'),
(8, 1, 1, '013', 23, 20, 40, '2015-2016'),
(9, 1, 1, '013', 24, 20, 40, '2015-2016'),
(10, 1, 1, '013', 14, 10, 20, '2015-2016'),
(11, 1, 2, '015', 1, 40, 80, '2015-2016'),
(12, 1, 2, '015', 18, 20, 40, '2015-2016'),
(13, 26, 1, '015', 4, 20, 40, '2015-2016'),
(14, 26, 1, '015', 1, 20, 40, '2015-2016'),
(15, 26, 1, '013', 5, 20, 40, '2015-2016'),
(16, 26, 1, '013', 20, 10, 20, '2015-2016'),
(17, 26, 1, '013', 11, 20, 40, '2015-2016'),
(18, 27, 13, '120', 1, 20, 40, '2015-2016'),
(19, 27, 13, '013', 5, 20, 40, '2015-2016'),
(20, 27, 13, '908', 12, 20, 40, '2015-2016'),
(21, 27, 13, '013', 15, 30, 60, '2015-2016'),
(22, 27, 13, '013', 22, 10, 20, '2015-2016'),
(23, 27, 13, '015', 14, 10, 20, '2015-2016'),
(24, 27, 13, '120', 11, 20, 40, '2015-2016'),
(25, 27, 13, '015', 23, 20, 40, '2015-2016'),
(26, 27, 13, '015', 24, 20, 40, '2015-2016'),
(27, 27, 13, '908', 21, 10, 20, '2015-2016'),
(28, 27, 13, '015', 13, 10, 20, '2015-2016'),
(29, 27, 12, '120', 1, 20, 20, '2015-2016'),
(30, 27, 12, '120', 11, 20, 40, '2015-2016');

-- --------------------------------------------------------

--
-- Structure de la table `inscrir`
--

CREATE TABLE `inscrir` (
  `id` int(11) NOT NULL,
  `idEleve` int(11) NOT NULL,
  `matrEleve` varchar(10) NOT NULL,
  `idEcole` int(11) NOT NULL,
  `idClasse` int(11) NOT NULL,
  `dateInscription` date NOT NULL,
  `anneeScolaire` varchar(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `inscrir`
--

INSERT INTO `inscrir` (`id`, `idEleve`, `matrEleve`, `idEcole`, `idClasse`, `dateInscription`, `anneeScolaire`) VALUES
(2, 2, '100927', 1, 1, '2016-06-07', '2015-2016'),
(3, 3, 'AA6', 1, 2, '2016-07-02', '2015-2016'),
(4, 4, '0015', 1, 2, '2016-07-02', '2015-2016'),
(5, 5, 'El0111', 26, 1, '2016-07-10', '2015-2016'),
(6, 6, 'El02', 26, 1, '2016-07-10', '2015-2016'),
(7, 7, 'El03', 26, 1, '2016-07-10', '2015-2016'),
(8, 8, 'El04', 26, 1, '2016-07-10', '2015-2016'),
(9, 8, 'El05', 26, 1, '2016-07-11', '2015-2016'),
(16, 1, 'El01', 27, 13, '2016-07-13', '2015-2016'),
(17, 5, 'El02', 27, 13, '2016-07-13', '2015-2016'),
(18, 6, 'El03', 27, 13, '2016-07-13', '2015-2016'),
(19, 4, 'El04', 27, 13, '2016-07-13', '2015-2016'),
(22, 15, 'El07', 27, 13, '2016-07-14', '2015-2016'),
(23, 16, 'El08', 27, 12, '2016-07-14', '2015-2016');

-- --------------------------------------------------------

--
-- Structure de la table `responsables`
--

CREATE TABLE `responsables` (
  `idResponsable` int(11) NOT NULL,
  `nomResponsable` varchar(20) CHARACTER SET latin1 NOT NULL,
  `postnomResponsable` varchar(20) CHARACTER SET latin1 NOT NULL,
  `prenomResponsable` varchar(20) CHARACTER SET latin1 NOT NULL,
  `sexe` varchar(1) CHARACTER SET latin1 NOT NULL,
  `fonction` varchar(20) CHARACTER SET latin1 NOT NULL,
  `service` varchar(20) NOT NULL,
  `grade` varchar(20) CHARACTER SET latin1 NOT NULL,
  `dateDebutFonction` date NOT NULL,
  `dateFinFonction` date NOT NULL,
  `login` varchar(20) CHARACTER SET latin1 NOT NULL,
  `passe` varchar(20) CHARACTER SET latin1 NOT NULL,
  `avatar` varchar(50) NOT NULL,
  `idEcole` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `responsables`
--

INSERT INTO `responsables` (`idResponsable`, `nomResponsable`, `postnomResponsable`, `prenomResponsable`, `sexe`, `fonction`, `service`, `grade`, `dateDebutFonction`, `dateFinFonction`, `login`, `passe`, `avatar`, `idEcole`) VALUES
(2, 'Sudoku', 'Martin', 'Hulaire', 'M', 'Prefet', '', 'L2', '0000-00-00', '0000-00-00', 'prefet', 'prefet', '', 9),
(6, 'Bakenge', 'Mungu', 'Divin', 'M', 'Prefet', 'direction', 'L2', '2016-07-03', '0000-00-00', 'divin', 'divin', 'images/upload/1467536581.jpg', 18),
(7, 'MUDEKEREZA', 'NAKADUSE', 'Vincent de Paul', 'M', 'Prefet', '', '', '2016-07-03', '0000-00-00', '', '', 'images/upload/user.png', 21),
(8, 'Tasho', 'iss', 'iss', 'M', 'prefet', 'direction', 'CT', '2016-07-03', '0000-00-00', 'issa', 'issa', 'images/upload/user.png', 21),
(9, 'Sarha', 'Kalala', 'Lili', 'F', 'Prefet', 'direction', 'L2', '2016-07-03', '0000-00-00', 'lili', 'lili', 'images/upload/1467551210.jpg', 21),
(10, 'MUDEKEREZA', 'NAKADUSE', 'Vincent de Paul', 'M', 'Prefet', 'Prefecture', 'Instituteur', '2016-07-03', '2016-07-30', 'guido', 'institut', 'images/upload/1467551489.gif', 21),
(11, 'Abeli', 'Kimbilinga', 'Hulk', 'M', 'Prefet', 'direction', 'L2', '2015-05-27', '0000-00-00', 'hulk', 'hulk', 'images/upload/1468099448.png', 22),
(12, 'Abeli', 'Kimbilinga', 'Hulk', 'M', 'Prefet', 'direction', 'L2', '2016-07-09', '0000-00-00', 'abelive', 'abelive', 'images/upload/1468100704.jpg', 23),
(13, 'kk', 'kk', 'kk', 'M', 'kk', 'kk', 'kk', '2016-07-09', '0000-00-00', 'kk', 'kk', 'images/upload/user.png', 24),
(14, 'lo', 'ol', 'lo', 'M', 'lo', 'lo', 'lo', '2016-07-09', '0000-00-00', 'lo', 'lo', 'images/upload/1468101182.jpg', 25),
(15, 'Batumike', 'Fulamba', 'John', 'M', 'Prefet', 'direction', 'L2', '2016-07-03', '0000-00-00', 'john', 'john', 'images/upload/1468182538.jpg', 26),
(16, 'Abeli', 'Kimbilinga', 'Hulk', 'M', 'Prefet', 'direction', 'L2', '2011-05-30', '0000-00-00', 'admin', 'ADMIN', 'images/upload/1468261586.jpg', 27);

-- --------------------------------------------------------

--
-- Structure de la table `titulaires`
--

CREATE TABLE `titulaires` (
  `idTitulaire` int(11) NOT NULL,
  `matrEnseignant` varchar(10) NOT NULL,
  `idClasse` int(11) NOT NULL,
  `idEcole` int(11) NOT NULL,
  `anneeScolaire` varchar(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Contenu de la table `titulaires`
--

INSERT INTO `titulaires` (`idTitulaire`, `matrEnseignant`, `idClasse`, `idEcole`, `anneeScolaire`) VALUES
(1, '013', 1, 1, '2015-2016'),
(8, '908', 2, 1, '2015-2016'),
(9, '013', 1, 26, '2015-2016'),
(10, '120', 13, 27, '2015-2016'),
(11, '013', 12, 27, '2015-2016');

--
-- Index pour les tables exportées
--

--
-- Index pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD PRIMARY KEY (`idAdmin`);

--
-- Index pour la table `appartenir`
--
ALTER TABLE `appartenir`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`idClasse`);

--
-- Index pour la table `config`
--
ALTER TABLE `config`
  ADD PRIMARY KEY (`idConfig`);

--
-- Index pour la table `cotes`
--
ALTER TABLE `cotes`
  ADD PRIMARY KEY (`idCotation`);

--
-- Index pour la table `cours`
--
ALTER TABLE `cours`
  ADD PRIMARY KEY (`idCours`);

--
-- Index pour la table `ecoles`
--
ALTER TABLE `ecoles`
  ADD PRIMARY KEY (`codeEcole`);

--
-- Index pour la table `eleves`
--
ALTER TABLE `eleves`
  ADD PRIMARY KEY (`idEleve`);

--
-- Index pour la table `enseignants`
--
ALTER TABLE `enseignants`
  ADD PRIMARY KEY (`matrEnseignant`);

--
-- Index pour la table `enseigner`
--
ALTER TABLE `enseigner`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `inscrir`
--
ALTER TABLE `inscrir`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `responsables`
--
ALTER TABLE `responsables`
  ADD PRIMARY KEY (`idResponsable`);

--
-- Index pour la table `titulaires`
--
ALTER TABLE `titulaires`
  ADD PRIMARY KEY (`idTitulaire`);

--
-- AUTO_INCREMENT pour les tables exportées
--

--
-- AUTO_INCREMENT pour la table `administrateur`
--
ALTER TABLE `administrateur`
  MODIFY `idAdmin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT pour la table `appartenir`
--
ALTER TABLE `appartenir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
--
-- AUTO_INCREMENT pour la table `classes`
--
ALTER TABLE `classes`
  MODIFY `idClasse` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
--
-- AUTO_INCREMENT pour la table `config`
--
ALTER TABLE `config`
  MODIFY `idConfig` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;
--
-- AUTO_INCREMENT pour la table `cotes`
--
ALTER TABLE `cotes`
  MODIFY `idCotation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;
--
-- AUTO_INCREMENT pour la table `cours`
--
ALTER TABLE `cours`
  MODIFY `idCours` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
--
-- AUTO_INCREMENT pour la table `ecoles`
--
ALTER TABLE `ecoles`
  MODIFY `codeEcole` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
--
-- AUTO_INCREMENT pour la table `eleves`
--
ALTER TABLE `eleves`
  MODIFY `idEleve` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT pour la table `enseigner`
--
ALTER TABLE `enseigner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
--
-- AUTO_INCREMENT pour la table `inscrir`
--
ALTER TABLE `inscrir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
--
-- AUTO_INCREMENT pour la table `responsables`
--
ALTER TABLE `responsables`
  MODIFY `idResponsable` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT pour la table `titulaires`
--
ALTER TABLE `titulaires`
  MODIFY `idTitulaire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
