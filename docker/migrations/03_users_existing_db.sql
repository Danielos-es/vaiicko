CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(80) NOT NULL,
  `passwordHash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','reader') NOT NULL DEFAULT 'reader',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`username`, `passwordHash`, `role`, `active`) VALUES
('admin_demo', '$2y$12$p2crzO0U0obUVsEISzDeNeViRKhsGptUPqJYHCcsjZOYQ8hQ3Cy7a', 'admin', 1),
('reader_demo', '$2y$12$qQoz6BR95XaagkBm4KV43uGqe0iGdx4tzQff1ax1xIs66MGoBQh.S', 'reader', 1);
