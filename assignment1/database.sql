CREATE DATABASE IF NOT EXISTS `student_assignments`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `student_assignments`;

CREATE TABLE IF NOT EXISTS `students` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `gender` VARCHAR(20) NOT NULL,
  `standard` VARCHAR(50) NOT NULL,
  `dob` DATE NOT NULL,
  `age` INT UNSIGNED NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `father_name` VARCHAR(120) NOT NULL,
  `father_mobile` VARCHAR(10) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
