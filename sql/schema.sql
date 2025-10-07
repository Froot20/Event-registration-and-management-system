-- Database: event_manager
CREATE DATABASE IF NOT EXISTS `event_manager` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `event_manager`;

CREATE TABLE IF NOT EXISTS `users` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(100) NOT NULL,
	`email` VARCHAR(190) NOT NULL UNIQUE,
	`password_hash` VARCHAR(255) NOT NULL,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `events` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`title` VARCHAR(200) NOT NULL,
	`description` TEXT NULL,
	`location` VARCHAR(200) NULL,
	`start_datetime` DATETIME NOT NULL,
	`end_datetime` DATETIME NULL,
	`capacity` INT UNSIGNED NULL,
	`is_published` TINYINT(1) NOT NULL DEFAULT 1,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	INDEX (`start_datetime`),
	INDEX (`is_published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `registrations` (
	`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
	`event_id` INT UNSIGNED NOT NULL,
	`full_name` VARCHAR(150) NOT NULL,
	`email` VARCHAR(190) NOT NULL,
	`phone` VARCHAR(40) NULL,
	`notes` VARCHAR(500) NULL,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	CONSTRAINT `fk_reg_event` FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE,
	UNIQUE KEY `uniq_event_email` (`event_id`, `email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin: admin@example.com / admin123 (change after login)
INSERT INTO `users` (`name`, `email`, `password_hash`)
VALUES (
	'Administrator',
	'admin@example.com',
	'$2y$10$w0l2oWQm7O1wU9Y6U1gQeO2aB2b8S3m1QWcR6q6m9mK6o7bM2rCaa'
) ON DUPLICATE KEY UPDATE email = email;
