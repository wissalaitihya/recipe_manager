-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 26 déc. 2026 à 19:44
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
-- Base de données : `matbakhi_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` enum('Entrées','Plats','Desserts','Boissons') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Entrées'),
(2, 'Plats'),
(3, 'Desserts'),
(4, 'Boissons');

-- --------------------------------------------------------

--
-- Structure de la table `favorites`
--

CREATE TABLE `favorites` (
  `user_id` int(11) NOT NULL,
  `recette_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `favorites`
--

INSERT INTO `favorites` (`user_id`, `recette_id`) VALUES
(5, 13),
(5, 14);

-- --------------------------------------------------------

--
-- Structure de la table `recette`
--

CREATE TABLE `recette` (
  `id` int(11) NOT NULL,
  `users_id` int(11) DEFAULT NULL,
  `categories_id` int(11) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `create_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `temp_de_production` varchar(100) DEFAULT NULL,
  `ingredient` varchar(255) DEFAULT NULL,
  `instructions` varchar(255) DEFAULT NULL,
  `portions` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `visibility` enum('public','private') NOT NULL DEFAULT 'public'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `recette`
--

INSERT INTO `recette` (`id`, `users_id`, `categories_id`, `title`, `create_time`, `temp_de_production`, `ingredient`, `instructions`, `portions`, `image`, `visibility`) VALUES
(1, 1, 1, 'Salade Marocaine', '2026-12-13 01:20:25', '15 min', 'Tomates, concombre, oignon, huile olive', 'Couper les légumes et mélanger avec huile et sel', '2 personnes', NULL, 'public'),
(2, 1, 2, 'Poulet rôti', '2026-12-13 01:20:25', '1 heure', 'Poulet, épices, ail, huile', 'Assaisonner le poulet et cuire au four', '4 personnes', NULL, 'public'),
(3, 1, 3, 'Gâteau au chocolat', '2026-12-13 01:20:25', '45 min', 'Farine, chocolat, sucre, œufs', 'Mélanger les ingrédients et cuire au four', '6 personnes', NULL, 'public'),
(4, 1, 4, 'Jus d’orange', '2026-12-13 01:20:25', '10 min', 'Oranges, sucre', 'Presser les oranges et ajouter du sucre', '3 verres', NULL, 'public'),
(13, 5, 3, 'Baghrir marocain', '2026-12-14 22:49:45', '30', '250 g de semoule fine\r\n100 g de farine\r\n500 ml d\'eau tiède\r\n1 sachet de levure chimique\r\n1 cuillère de levure boulangère\r\n1 pincée de sel.\r\n', 'Mélanger tous les ingrédients dans un mixeur.\r\nLaisser reposer la pâte pendant 15 minutes.\r\nVerser une louche dans une poêle chaude.\r\nCuire sur une seule face jusqu\'à l\'apparition des trous.\r\nServir avec du miel et du beurre.', '4', '1797288585_mAU_LdvHnvQFyHqyjDcATMbGSdj8Jbx_dSbRNOBqrxHt1m9XnU9Nc6FNIJhfEkjbg3NtsZBp2w-lasxgTE2ToYmfkKAVwGTy5w--6ywnYHXKdF9b_G1ySv-VfivJaLAQYcLFIoXeUtAhRjTYFrGROEs6REXsccKuiRKuy9NYOiV50E8-grQQjNCbwDIQtTab.jpg', 'public'),
(14, 5, 1, 'Salade de carottes marocaine', '2026-12-14 23:24:46', '20', '500 g de carottes\r\n2 gousses d\'ail\r\n2 cuillères d\'huile d\'olive\r\n1 cuillère de cumin\r\nPersil, sel et citron', 'Éplucher et couper les carottes.\r\nFaire cuire pendant 15 minutes.\r\nAjouter l\'ail, le cumin et l\'huile.\r\nMélanger avec le persil et le citron.\r\nServir froid.', '4', '1797290686_uhIDo-02gvrwLQ7IESj-hRCnt9ZwFij4LnX8jwRQzaD8iupHqYIMx8WFK6Ou5RYMkkCNBEqYFGpZ2JYUlfqgW-A7JTrvMitpzMR1v_vYzC6-lgOZiYM03ngDnqGvL5ONfJCypc2vyCHk_D_Zy8gU0ee21r0foyCQIgpCK8DEXEE.jpg', 'public'),
(15, 5, 3, 'Ghriba aux amandes', '2026-12-14 23:26:00', '35', '250 g d\'amandes moulues\r\n100 g de sucre\r\n2 œufs\r\n1 sachet de levure chimique\r\nSucre glace', 'Mélanger les amandes, le sucre et les œufs.\r\nAjouter la levure chimique.\r\nFormer des petites boules.\r\nLes rouler dans le sucre glace.\r\nCuire au four à 180°C pendant 15 minutes.', '6', '1797290760_O6Mwi-jxa3qdze7lOoUrtB2fp-3KoJvj8VpQJYY0-ZyK8riqKQ4DT0OBh5m_lFAogT1baZ_neVzbI-4pmGCuJL-YnFJWhxoBnA_DjStzX4DLWEixeO3SExEpjjzjGc67Id-z4K4r6dhSPbMYPlW1IenudkIdtx0MZnGYwWrJTxAJzSe7Qwv3REotl2wx-YpE.jpg', 'private'),
(16, 5, 4, 'Jus d\'avocat aux amandes', '2026-12-14 23:27:20', '10', '1 avocat mûr\r\n400 ml de lait\r\n30 g d\'amandes\r\n2 cuillères de miel', 'Éplucher et couper l\'avocat.\r\nMettre tous les ingrédients dans un mixeur.\r\nMixer jusqu\'à obtenir une texture crémeuse.\r\nServir frais.', '2', '1797290840_ZbM5Lnz2kP00rnhqE7dra-HlJbmXk6cJi4JNS_aDX3slzts6oNHDAE7e4wPL8evP80ARwrTAW3W05qfFvh9UfVETDLgkuqb5CMK1woazXu9Vr5QNCmG70uFcXDdJ1vKToTcf08FBJKFwen4dl06UGnQlyn75_2LSBPUAfi5QK35u1gQGO8aBHKBbbqjMNr5f.jpg', 'public');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(150) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'wissal', 'wissal@mail.com', '$2y$10$examplehashuser', 'user'),
(5, 'test', 'test@matbakhi.com', '$2y$10$kehsdlg71C1s/Ievnw2mYuMeqpIwVg69uLmmyLV3xdRoTUobTRQ02', 'user'),
(6, 'test2', 'test2@matbakhi.com', '$2y$10$P2h1bAb7qb3zJKkzA.R7hOqR1vx6d7Ryfe6d4CBKqQZ.vpSG4LPK.', 'user'),
(7, 'admin', 'admin@matbakhi.com', '$2y$10$.aj/y69Su2FYy0msaf5C7.feisyt/1dnGrLDnJiy/WnpHbGRbNRWa', 'admin');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Index pour la table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`user_id`,`recette_id`),
  ADD KEY `recette_id` (`recette_id`);

--
-- Index pour la table `recette`
--
ALTER TABLE `recette`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_id` (`users_id`),
  ADD KEY `categories_id` (`categories_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `recette`
--
ALTER TABLE `recette`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`recette_id`) REFERENCES `recette` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `recette`
--
ALTER TABLE `recette`
  ADD CONSTRAINT `recette_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recette_ibfk_2` FOREIGN KEY (`categories_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
