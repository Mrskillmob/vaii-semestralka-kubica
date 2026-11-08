-- ElectroShop: databázová entita Category (id + 3 atribúty).

CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ukážkové údaje. Keď tabuľka nie je prázdna, opakované spustenie ich nepridá.
INSERT INTO `categories` (`name`, `description`, `slug`)
SELECT 'Notebooky', 'Prenosné počítače na prácu a hry', 'notebooky'
WHERE NOT EXISTS (SELECT 1 FROM `categories` LIMIT 1);
INSERT INTO `categories` (`name`, `description`, `slug`)
SELECT 'Monitory', 'Monitory pre domácnosť a kanceláriu', 'monitory'
WHERE NOT EXISTS (SELECT 1 FROM `categories` WHERE `slug` = 'monitory');
INSERT INTO `categories` (`name`, `description`, `slug`)
SELECT 'Klávesnice', 'Mechanické aj kancelárske klávesnice', 'klavesnice'
WHERE NOT EXISTS (SELECT 1 FROM `categories` WHERE `slug` = 'klavesnice');
INSERT INTO `categories` (`name`, `description`, `slug`)
SELECT 'Myši', 'Herné aj bezdrôtové myši', 'mysi'
WHERE NOT EXISTS (SELECT 1 FROM `categories` WHERE `slug` = 'mysi');
