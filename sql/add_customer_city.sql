-- Run once on existing DBs (e.g. phpMyAdmin → SQL) if `customer_city` is missing.
USE `cms`;

ALTER TABLE `orders`
ADD COLUMN `customer_city` VARCHAR(100) NOT NULL DEFAULT '' AFTER `customer_address`;
