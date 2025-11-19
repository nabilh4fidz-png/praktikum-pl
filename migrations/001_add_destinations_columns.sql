-- Migration: add optional manager and verification columns to destinations
-- Run this in your database (phpMyAdmin SQL tab or mysql CLI)

ALTER TABLE `destinations`
  ADD COLUMN `manager_user_id` INT NULL AFTER `district_id`,
  ADD COLUMN `is_verified` TINYINT(1) NOT NULL DEFAULT 1 AFTER `manager_user_id`;

-- If you want existing rows to be marked unverified by default (for admin review),
-- change the DEFAULT above to 0 and optionally run:
-- UPDATE `destinations` SET `is_verified` = 0 WHERE 1;

-- Optional: add a foreign key if you maintain referential integrity (adjust names)
-- ALTER TABLE `destinations`
--   ADD CONSTRAINT fk_dest_manager FOREIGN KEY (`manager_user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL;
