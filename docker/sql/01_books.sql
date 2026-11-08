CREATE TABLE IF NOT EXISTS `books` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `genre` VARCHAR(80) NOT NULL,
  `publishedYear` SMALLINT UNSIGNED NOT NULL,
  `description` TEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `books` (`title`, `author`, `genre`, `publishedYear`, `description`) VALUES
('Pán prsteňov', 'J. R. R. Tolkien', 'Fantasy', 1954, 'Fantasy príbeh o putovaní Spoločenstva prsteňa.'),
('Vražda v Orient exprese', 'Agatha Christie', 'Detektívka', 1934, 'Hercule Poirot vyšetruje záhadnú vraždu vo vlaku.'),
('Duna', 'Frank Herbert', 'Sci-fi', 1965, 'Príbeh planéty Arrakis, jej obyvateľov a vzácneho korenia.');
