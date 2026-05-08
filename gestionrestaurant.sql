-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 08 mai 2026 à 17:54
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
-- Base de données : `gestionrestaurant`
--

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `idC` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`idC`, `titre`, `photo`, `created_at`, `updated_at`) VALUES
(1, 'Entrée chaude', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(2, 'Entrée froide', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(3, 'Pizza', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(4, 'Tajine', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(5, 'Dessert', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(6, 'Boissons', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `idCMD` int(11) NOT NULL,
  `serveur_id` int(11) NOT NULL,
  `etat` enum('en_cours','terminee','servi','emporte') NOT NULL DEFAULT 'en_cours',
  `paye` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`idCMD`, `serveur_id`, `etat`, `paye`, `created_at`, `updated_at`) VALUES
(1, 1, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(2, 1, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(3, 2, 'terminee', 0, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(4, 1, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(5, 3, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(6, 2, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(7, 1, 'terminee', 0, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(8, 3, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(9, 1, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(10, 2, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(11, 3, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(12, 1, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(13, 2, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(14, 3, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(15, 1, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(16, 2, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(17, 3, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(18, 1, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(19, 2, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(20, 3, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(21, 1, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(22, 2, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(23, 3, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(24, 1, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(25, 2, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(26, 3, 'terminee', 1, '2026-05-08 15:54:01', '2026-05-08 15:54:01');

-- --------------------------------------------------------

--
-- Structure de la table `commande_plat`
--

CREATE TABLE `commande_plat` (
  `commande_id` int(11) NOT NULL,
  `plat_id` int(11) NOT NULL,
  `nombre` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commande_plat`
--

INSERT INTO `commande_plat` (`commande_id`, `plat_id`, `nombre`) VALUES
(1, 7, 2),
(1, 11, 1),
(1, 14, 2),
(2, 5, 2),
(2, 8, 1),
(2, 15, 1),
(3, 1, 2),
(3, 7, 3),
(3, 11, 1),
(3, 15, 1),
(4, 4, 1),
(4, 12, 2),
(5, 9, 1),
(5, 13, 1),
(5, 16, 2),
(6, 2, 2),
(6, 5, 1),
(6, 14, 3),
(7, 1, 4),
(7, 7, 2),
(7, 11, 1),
(8, 6, 1),
(8, 10, 1),
(8, 14, 2),
(9, 7, 1),
(9, 11, 2),
(10, 7, 2),
(10, 8, 1),
(11, 7, 3),
(11, 12, 1),
(12, 7, 1),
(12, 9, 2),
(13, 7, 2),
(13, 11, 1),
(14, 8, 1),
(14, 14, 2),
(15, 7, 2),
(15, 11, 1),
(16, 7, 1),
(16, 8, 2),
(17, 11, 1),
(17, 12, 2),
(18, 7, 3),
(18, 11, 1),
(19, 7, 2),
(19, 8, 1),
(20, 7, 1),
(20, 14, 2),
(21, 8, 2),
(21, 11, 1),
(22, 7, 3),
(22, 12, 1),
(23, 7, 1),
(23, 11, 2),
(24, 11, 2),
(24, 12, 1),
(25, 7, 2),
(25, 8, 1),
(26, 7, 1),
(26, 11, 1);

-- --------------------------------------------------------

--
-- Structure de la table `composants`
--

CREATE TABLE `composants` (
  `idCO` int(11) NOT NULL,
  `libelle` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `composants`
--

INSERT INTO `composants` (`idCO`, `libelle`, `created_at`, `updated_at`) VALUES
(1, 'Farine de blé', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(2, 'Tomate', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(3, 'Fromage mozzarella', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(4, 'Viande hachée', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(5, 'Oignons', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(6, 'Jalapeño', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(7, 'Pâte à pizza', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(8, 'Poulet', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(9, 'Champignons', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(10, 'Citron confit', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(11, 'Olives', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(12, 'Épices marocaines', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(13, 'Agneau', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(14, 'Pruneaux', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(15, 'Amandes', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(16, 'Mascarpone', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(17, 'Café', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(18, 'Boudoirs', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(19, 'Cacao', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(20, 'Crème fraîche', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(21, 'Œufs', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(22, 'Sucre', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(23, 'Farine', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(24, 'Légumes de saison', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(25, 'Poulpe', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(26, 'Crevettes', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(27, 'Salade verte', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(28, 'Thon', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(29, 'Anchois', '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(30, 'Parmesan', '2026-05-08 15:54:01', '2026-05-08 15:54:01');

-- --------------------------------------------------------

--
-- Structure de la table `composant_plat`
--

CREATE TABLE `composant_plat` (
  `composant_id` int(11) NOT NULL,
  `plat_id` int(11) NOT NULL,
  `quantite` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unite` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `composant_plat`
--

INSERT INTO `composant_plat` (`composant_id`, `plat_id`, `quantite`, `unite`) VALUES
(2, 7, 200.00, 'g'),
(3, 7, 150.00, 'g'),
(3, 8, 150.00, 'g'),
(3, 9, 100.00, 'g'),
(3, 10, 150.00, 'g'),
(4, 7, 200.00, 'g'),
(5, 7, 100.00, 'g'),
(6, 7, 50.00, 'g'),
(7, 7, 1.00, 'pièce'),
(7, 8, 1.00, 'pièce'),
(7, 9, 1.00, 'pièce'),
(7, 10, 1.00, 'pièce'),
(8, 8, 200.00, 'g'),
(8, 11, 1.00, 'kg'),
(9, 8, 100.00, 'g'),
(9, 10, 80.00, 'g'),
(10, 11, 2.00, 'pièce'),
(11, 10, 50.00, 'g'),
(11, 11, 100.00, 'g'),
(12, 11, 20.00, 'g'),
(13, 12, 800.00, 'g'),
(14, 12, 200.00, 'g'),
(15, 12, 100.00, 'g'),
(16, 14, 250.00, 'g'),
(17, 14, 150.00, 'ml'),
(18, 14, 12.00, 'pièce'),
(19, 14, 20.00, 'g'),
(20, 15, 200.00, 'ml'),
(21, 15, 3.00, 'pièce'),
(22, 15, 100.00, 'g'),
(24, 1, 200.00, 'g'),
(24, 9, 200.00, 'g'),
(25, 1, 150.00, 'g'),
(26, 1, 100.00, 'g'),
(27, 5, 100.00, 'g'),
(28, 5, 150.00, 'g'),
(29, 5, 30.00, 'g');

-- --------------------------------------------------------

--
-- Structure de la table `plats`
--

CREATE TABLE `plats` (
  `idP` int(11) NOT NULL,
  `categorie_id` int(11) NOT NULL,
  `intitule` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `plats`
--

INSERT INTO `plats` (`idP`, `categorie_id`, `intitule`, `description`, `prix`, `photo`, `created_at`, `updated_at`) VALUES
(1, 1, 'Soupe fruit de mer', 'Délicieuse soupe aux fruits de mer, poulpe, crevettes et légumes frais', 45.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(2, 1, 'Soupe aux légumes', 'Soupe maison aux légumes de saison, carottes, courgettes et épices', 35.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(3, 1, 'Briouates au fromage', 'Feuilletés croustillants garnis de fromage fondant et herbes aromatiques', 40.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(4, 2, 'Salade marocaine', 'Tomates, concombres, oignons, poivrons avec vinaigrette maison', 25.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(5, 2, 'Salade niçoise', 'Thon, œufs, olives, haricots verts et anchois sur lit de salade', 30.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(6, 2, 'Salade César', 'Poulet grillé, parmesan, croûtons et sauce César maison', 35.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(7, 3, 'Pizza viande hachée', 'Base tomate, viande hachée, fromage, oignons, jalapeño et pizza', 50.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(8, 3, 'Pizza poulet', 'Fromage, champignons, poulet grillé et sauce béchamel', 45.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(9, 3, 'Pizza végétarienne', 'Légumes grillés, fromage de chèvre, tomates cerises et basilic', 35.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(10, 3, 'Pizza quatre saisons', 'Champignons, jambon, olives, artichauts sur base tomate', 65.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(11, 4, 'Tajine poulet citron', 'Poulet fermier, citron confit, olives, épices marocaines traditionnelles', 75.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(12, 4, 'Tajine agneau pruneaux', 'Agneau tendre, pruneaux, amandes grillées, cannelle et safran', 90.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(13, 4, 'Tajine légumes', 'Légumes de saison, pois chiches, épices et herbes fraîches', 55.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(14, 5, 'Tiramisu', 'Mascarpone, café, boudoirs et cacao en poudre, recette italienne', 35.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(15, 5, 'Flan au caramel', 'Flan maison au caramel doré, texture crémeuse et légère', 25.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(16, 5, 'Crème brûlée', 'Crème à la vanille avec croûte de sucre caramélisé', 30.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(17, 6, 'Jus d orange frais', 'Oranges fraîches pressées, servi avec ou sans sucre', 20.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(18, 6, 'Café marocain', 'Café traditionnel avec cardamome et lait chaud', 15.00, NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01');

-- --------------------------------------------------------

--
-- Structure de la table `serveurs`
--

CREATE TABLE `serveurs` (
  `idS` int(11) NOT NULL,
  `date_embauche` date NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `serveurs`
--

INSERT INTO `serveurs` (`idS`, `date_embauche`, `user_id`) VALUES
(1, '2022-03-15', 2),
(2, '2023-01-10', 3),
(3, '2021-07-20', 4);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `idU` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` enum('admin','serveur') NOT NULL DEFAULT 'serveur',
  `email` varchar(150) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`idU`, `name`, `role`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin', 'admin@restaurant.com', '2026-05-08 15:54:01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(2, 'Hicham Alaoui', 'serveur', 'hicham@restaurant.com', '2026-05-08 15:54:01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(3, 'Fatima Zahra', 'serveur', 'fatima@restaurant.com', '2026-05-08 15:54:01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01'),
(4, 'Youssef Benali', 'serveur', 'youssef@restaurant.com', '2026-05-08 15:54:01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2026-05-08 15:54:01', '2026-05-08 15:54:01');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`idC`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`idCMD`),
  ADD KEY `fk_commande_serveur` (`serveur_id`);

--
-- Index pour la table `commande_plat`
--
ALTER TABLE `commande_plat`
  ADD PRIMARY KEY (`commande_id`,`plat_id`),
  ADD KEY `fk_cmdp_plat` (`plat_id`);

--
-- Index pour la table `composants`
--
ALTER TABLE `composants`
  ADD PRIMARY KEY (`idCO`);

--
-- Index pour la table `composant_plat`
--
ALTER TABLE `composant_plat`
  ADD PRIMARY KEY (`composant_id`,`plat_id`),
  ADD KEY `fk_cp_plat` (`plat_id`);

--
-- Index pour la table `plats`
--
ALTER TABLE `plats`
  ADD PRIMARY KEY (`idP`),
  ADD KEY `fk_plat_categorie` (`categorie_id`);

--
-- Index pour la table `serveurs`
--
ALTER TABLE `serveurs`
  ADD PRIMARY KEY (`idS`),
  ADD KEY `fk_serveur_user` (`user_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`idU`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `idC` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `idCMD` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT pour la table `composants`
--
ALTER TABLE `composants`
  MODIFY `idCO` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT pour la table `plats`
--
ALTER TABLE `plats`
  MODIFY `idP` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `serveurs`
--
ALTER TABLE `serveurs`
  MODIFY `idS` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `idU` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `fk_commande_serveur` FOREIGN KEY (`serveur_id`) REFERENCES `serveurs` (`idS`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `commande_plat`
--
ALTER TABLE `commande_plat`
  ADD CONSTRAINT `fk_cmdp_commande` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`idCMD`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cmdp_plat` FOREIGN KEY (`plat_id`) REFERENCES `plats` (`idP`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `composant_plat`
--
ALTER TABLE `composant_plat`
  ADD CONSTRAINT `fk_cp_composant` FOREIGN KEY (`composant_id`) REFERENCES `composants` (`idCO`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cp_plat` FOREIGN KEY (`plat_id`) REFERENCES `plats` (`idP`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `plats`
--
ALTER TABLE `plats`
  ADD CONSTRAINT `fk_plat_categorie` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`idC`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `serveurs`
--
ALTER TABLE `serveurs`
  ADD CONSTRAINT `fk_serveur_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`idU`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
