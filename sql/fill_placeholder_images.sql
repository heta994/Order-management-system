USE `cms`;

-- Fill remaining placeholder images using category defaults

UPDATE `products` p
JOIN `categories` c ON p.`category_id` = c.`id`
SET p.`images` = CASE
  WHEN p.`category_id` = 1 THEN '[\"images/products/Arduino UNO DIP.jpg\"]'
  WHEN p.`category_id` = 2 THEN '[\"images/products/LED Matrix 8x8.jpg\"]'
  WHEN p.`category_id` = 3 THEN '[\"images/products/Ultrasonic Sensor.jpg\"]'
  WHEN p.`category_id` = 4 THEN '[\"images/products/Motor 150 RPM.jpg\"]'
  WHEN p.`category_id` = 5 THEN '[\"images/products/Adaptor 12 2 Amp.jpg\"]'
  WHEN p.`category_id` = 6 THEN '[\"images/products/Breadboard 400 pin.jpg\"]'
  WHEN p.`category_id` = 7 THEN '[\"images/products/Solder Iron.jpg\"]'
  ELSE p.`images`
END
WHERE p.`images` LIKE '%assets/images/placeholder.png%';
