-- ============================================================
-- BOUTIQUE EN LIGNE - JEUX VIDEO
-- Base de données conforme au MCD/MLD
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- ============================================================
-- Création de la base
-- ============================================================

CREATE DATABASE IF NOT EXISTS `boutique`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `boutique`;

-- Désactive les FK pour pouvoir supprimer/recréer sans erreur
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `user_mission`;
DROP TABLE IF EXISTS `user_badge`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `cart_product`;
DROP TABLE IF EXISTS `cart`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `badge`;
DROP TABLE IF EXISTS `mission`;

START TRANSACTION;

-- ============================================================
-- CATEGORIES
-- (auto-référence pour sous-catégories via id_parent)
-- ============================================================

CREATE TABLE `categories` (
  `id_categorie` INT          NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100) NOT NULL,
  `id_parent`    INT          DEFAULT NULL,
  PRIMARY KEY (`id_categorie`),
  CONSTRAINT `fk_categorie_parent`
    FOREIGN KEY (`id_parent`) REFERENCES `categories` (`id_categorie`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- USERS
-- ============================================================

CREATE TABLE `users` (
  `id_user`  INT          NOT NULL AUTO_INCREMENT,
  `pseudo`   VARCHAR(50)  NOT NULL,
  `email`    VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role`     ENUM('user','admin') NOT NULL DEFAULT 'user',
  `xp`       INT          NOT NULL DEFAULT 0,
  `level`    INT          NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- PRODUCTS
-- ============================================================

CREATE TABLE `products` (
  `id_product`   INT           NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(255)  NOT NULL,
  `description`  TEXT          DEFAULT NULL,
  `price`        DECIMAL(10,2) NOT NULL,
  `image`        VARCHAR(255)  DEFAULT NULL,
  `stock`        INT           NOT NULL DEFAULT 0,
  `id_categorie` INT           DEFAULT NULL,
  `created_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_product`),
  CONSTRAINT `fk_product_categorie`
    FOREIGN KEY (`id_categorie`) REFERENCES `categories` (`id_categorie`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- CART
-- (un seul panier actif par utilisateur)
-- ============================================================

CREATE TABLE `cart` (
  `id_cart` INT NOT NULL AUTO_INCREMENT,
  `id_user` INT NOT NULL,
  PRIMARY KEY (`id_cart`),
  UNIQUE KEY `uq_cart_user` (`id_user`),
  CONSTRAINT `fk_cart_user`
    FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- CART_PRODUCT (liaison panier ↔ produit)
-- ============================================================

CREATE TABLE `cart_product` (
  `id_cart`    INT NOT NULL,
  `id_product` INT NOT NULL,
  `quantity`   INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_cart`, `id_product`),
  CONSTRAINT `fk_cp_cart`
    FOREIGN KEY (`id_cart`)    REFERENCES `cart`     (`id_cart`)    ON DELETE CASCADE,
  CONSTRAINT `fk_cp_product`
    FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- ORDERS
-- ============================================================

CREATE TABLE `orders` (
  `id_order`     INT           NOT NULL AUTO_INCREMENT,
  `id_user`      INT           NOT NULL,
  `command_time` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total`        DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id_order`),
  CONSTRAINT `fk_order_user`
    FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- ORDER_ITEMS (liaison commande ↔ produit)
-- buy_price = prix au moment de l'achat (snapshot)
-- ============================================================

CREATE TABLE `order_items` (
  `id_order`   INT           NOT NULL,
  `id_product` INT           NOT NULL,
  `quantity`   INT           NOT NULL,
  `buy_price`  DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id_order`, `id_product`),
  CONSTRAINT `fk_oi_order`
    FOREIGN KEY (`id_order`)   REFERENCES `orders`   (`id_order`)   ON DELETE CASCADE,
  CONSTRAINT `fk_oi_product`
    FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- BADGE
-- ============================================================

CREATE TABLE `badge` (
  `id_badge`    INT          NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `description` TEXT         DEFAULT NULL,
  PRIMARY KEY (`id_badge`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- USER_BADGE (liaison utilisateur ↔ badge)
-- ============================================================

CREATE TABLE `user_badge` (
  `id_user`        INT       NOT NULL,
  `id_badge`       INT       NOT NULL,
  `obtention_time` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`, `id_badge`),
  CONSTRAINT `fk_ub_user`
    FOREIGN KEY (`id_user`)  REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `fk_ub_badge`
    FOREIGN KEY (`id_badge`) REFERENCES `badge` (`id_badge`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- MISSION
-- ============================================================

CREATE TABLE `mission` (
  `id_mission` INT          NOT NULL AUTO_INCREMENT,
  `title`      VARCHAR(100) NOT NULL,
  `objectif`   INT          NOT NULL,
  `xp_reward`  INT          NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_mission`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- USER_MISSION (liaison utilisateur ↔ mission)
-- ============================================================

CREATE TABLE `user_mission` (
  `id_user`     INT        NOT NULL,
  `id_mission`  INT        NOT NULL,
  `progression` INT        NOT NULL DEFAULT 0,
  `end`         TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_user`, `id_mission`),
  CONSTRAINT `fk_um_user`
    FOREIGN KEY (`id_user`)    REFERENCES `users`   (`id_user`)    ON DELETE CASCADE,
  CONSTRAINT `fk_um_mission`
    FOREIGN KEY (`id_mission`) REFERENCES `mission` (`id_mission`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- DONNÉES DE BASE
-- ============================================================

INSERT INTO `categories` (`name`) VALUES
  ('Action'),
  ('RPG'),
  ('FPS'),
  ('Aventure'),
  ('Sport');

INSERT INTO `products` (`name`, `description`, `price`, `image`, `stock`, `id_categorie`) VALUES
  ('Demon\'s Souls',
   'Se déroulant dans un univers médiéval sombre, le jeu prend place dans le royaume fictif de Bolétaria, envahi par des démons en raison de la soif de puissance du roi Allant XII.',
   79.99, 'https://m.media-amazon.com/images/I/71cwXU8KfTL._AC_SX679_.jpg', 666, 2),
  ('Elden Ring',
   'Un action-RPG en monde ouvert développé par FromSoftware, dans un vaste monde créé par Hidetaka Miyazaki et George R. R. Martin.',
   69.99, NULL, 150, 2),
  ('God of War',
   'Kratos et son fils Atreus partent à l\'aventure dans les terres nordiques.',
   49.99, NULL, 200, 4);

INSERT INTO `badge` (`name`, `description`) VALUES
  ('Rookie',     'Atteindre 50 XP'),
  ('Gamer',      'Atteindre 200 XP'),
  ('Pro Player', 'Atteindre 500 XP');

INSERT INTO `mission` (`title`, `objectif`, `xp_reward`) VALUES
  ('Premier achat',   1,  100),
  ('Collectionneur',  5,   50),
  ('Acheteur actif',  10, 150);

COMMIT;

-- Réactive les FK
SET FOREIGN_KEY_CHECKS = 1;