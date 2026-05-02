-- Run once on existing databases (phpMyAdmin → SQL or mysql CLI).
-- Adds Returned status for orders; used with stock restore and net revenue.

USE `cms`;

ALTER TABLE `orders`
  MODIFY COLUMN `status` ENUM('Pending','Completed','Cancelled','Returned') NOT NULL DEFAULT 'Pending';
