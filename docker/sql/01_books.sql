CREATE TABLE IF NOT EXISTS `authors` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `biography` TEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `books` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `authorId` INT UNSIGNED NOT NULL,
  `genre` VARCHAR(80) NOT NULL,
  `publishedYear` SMALLINT UNSIGNED NOT NULL,
  `description` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_books_author` (`authorId`),
  CONSTRAINT `fk_books_author` FOREIGN KEY (`authorId`) REFERENCES `authors` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `authors` (`id`, `name`, `biography`) VALUES
(1, 'J. R. R. Tolkien', 'Britský spisovateľ známy dielami zo Stredozeme.'),
(2, 'Agatha Christie', 'Autorka detektívnych románov.'),
(3, 'Frank Herbert', 'Americký autor science fiction.');

INSERT INTO `books` (`title`, `authorId`, `genre`, `publishedYear`, `description`) VALUES
('Pán prsteňov', 1, 'Fantasy', 1954, 'Fantasy príbeh o putovaní Spoločenstva prsteňa.'),
('Vražda v Orient exprese', 2, 'Detektívka', 1934, 'Hercule Poirot vyšetruje záhadnú vraždu vo vlaku.'),
('Duna', 3, 'Sci-fi', 1965, 'Príbeh planéty Arrakis, jej obyvateľov a vzácneho korenia.');
