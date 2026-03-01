-- Migration: add author verification columns
-- Run these ALTER statements against your `news-portal` database (phpMyAdmin or MySQL client)

ALTER TABLE `author`
  ADD COLUMN `author_verified` TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN `verified_by` INT(11) DEFAULT NULL,
  ADD COLUMN `verified_at` DATETIME DEFAULT NULL;

-- Optional: backfill existing authors as verified (uncomment to run)
-- UPDATE `author` SET author_verified = 1, verified_at = NOW() WHERE author_id IN (1,2,3); -- example
