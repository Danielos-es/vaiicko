CREATE TABLE IF NOT EXISTS `authors` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `biography` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_authors_name_migration` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `authors` (`name`, `biography`)
SELECT DISTINCT `author`, '' FROM `books`;

ALTER TABLE `books` ADD COLUMN `authorId` INT UNSIGNED NULL AFTER `title`;
UPDATE `books` b INNER JOIN `authors` a ON b.`author` = a.`name`
SET b.`authorId` = a.`id`;
ALTER TABLE `books` MODIFY `authorId` INT UNSIGNED NOT NULL;
ALTER TABLE `books` ADD INDEX `idx_books_author` (`authorId`);
ALTER TABLE `books` ADD CONSTRAINT `fk_books_author` FOREIGN KEY (`authorId`) REFERENCES `authors` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE `books` DROP COLUMN `author`;
