-- Minimal SQL schema for local setup (MySQL)
-- Adjust username/password/host/port as needed

-- Create database (optional) and use it
CREATE DATABASE IF NOT EXISTS `framework_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `framework_db`;

-- Table for simple notes
CREATE TABLE IF NOT EXISTS `note` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Example insert
INSERT INTO `note` (`title`, `content`, `created_at`) VALUES
('Première note', 'Ceci est une note de démonstration.', NOW());

-- Optional: users table example (if you don't use Doctrine's migrations)
-- CREATE TABLE IF NOT EXISTS `user` (
--   `id` INT AUTO_INCREMENT NOT NULL,
--   `email` VARCHAR(180) NOT NULL,
--   `roles` JSON NOT NULL,
--   `password` VARCHAR(255) NOT NULL,
--   PRIMARY KEY (`id`),
--   UNIQUE KEY `UNIQ_IDENTIFIER_EMAIL` (`email`)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
