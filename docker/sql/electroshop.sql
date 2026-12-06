-- Adminer 6.3.0 MariaDB 13.0.2-MariaDB-ubu2604 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `slug` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `description`, `slug`) VALUES
(1,	'Notebooky',	'Prenosné počítače na prácu a hry',	'notebooky'),
(2,	'Monitory',	'Monitory pre domácnosť a kanceláriu',	'monitory'),
(3,	'Klávesnice',	'Mechanické aj kancelárske klávesnice',	'klavesnice'),
(4,	'Myši2',	'Herné aj bezdrôtové myši',	'mysi'),
(5,	'Grafické Karty',	'Graficke karty',	'grafickekarty');

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `category_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `category_id`) VALUES
(2,	'Herný Notebook Lenovo',	'fgfgfgfgfgf',	4500.00,	67,	2),
(3,	'NVIDIA RTX 6767',	'sdsdsdsd',	6700.00,	7,	5),
(4,	'Testovaci produkt',	'sdsd',	500.00,	0,	2);

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1,	'Testovaci zakaznik',	'customer@example.com',	'$2y$12$o/.mPxbO.TJVPORoXAIMDea09I6NZX653dgxd.1s4jWqjGwIKhWNq',	'customer',	'2026-12-06 19:21:39'),
(2,	'Admin',	'admin@example.com',	'$2y$12$8XCveGyjSD6q/IxANrdPVOVcQcQZhv65HSGnMZSu4FxHasXCIhhZK',	'admin',	'2026-12-06 19:45:59');

-- 2026-12-06 20:00:30 UTC
