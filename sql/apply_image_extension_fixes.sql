USE `cms`;

-- Fix image filenames by adding extensions

UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/bo-gear-motor-wheels', 'images/products/bo-gear-motor-wheels.webp') WHERE `images` LIKE '%images/products/bo-gear-motor-wheels%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/Buzzer', 'images/products/Buzzer.webp') WHERE `images` LIKE '%images/products/Buzzer%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/flex-sensor', 'images/products/flex-sensor.png') WHERE `images` LIKE '%images/products/flex-sensor%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/jumper-wire-m-m', 'images/products/jumper-wire-m-m.png') WHERE `images` LIKE '%images/products/jumper-wire-m-m%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/light-dependent-resistor', 'images/products/light-dependent-resistor.webp') WHERE `images` LIKE '%images/products/light-dependent-resistor%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/load-cell-weight-sensor', 'images/products/load-cell-weight-sensor.webp') WHERE `images` LIKE '%images/products/load-cell-weight-sensor%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/neopixel-led-ring-16', 'images/products/neopixel-led-ring-16.png') WHERE `images` LIKE '%images/products/neopixel-led-ring-16%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/nrf-module', 'images/products/nrf-module.webp') WHERE `images` LIKE '%images/products/nrf-module%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/Speaker', 'images/products/Speaker.webp') WHERE `images` LIKE '%images/products/Speaker%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/tilt-sensor', 'images/products/tilt-sensor.webp') WHERE `images` LIKE '%images/products/tilt-sensor%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/transistor-kit-bc557-bc547', 'images/products/transistor-kit-bc557-bc547.webp') WHERE `images` LIKE '%images/products/transistor-kit-bc557-bc547%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/usb-cable-short-a-to-b', 'images/products/usb-cable-short-a-to-b.webp') WHERE `images` LIKE '%images/products/usb-cable-short-a-to-b%';
UPDATE `products` SET `images` = REPLACE(`images`, 'images/products/wheel-7x4', 'images/products/wheel-7x4.webp') WHERE `images` LIKE '%images/products/wheel-7x4%';
