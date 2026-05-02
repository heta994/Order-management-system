USE `cms`;

UPDATE `products` SET `images`='["images/products/soil-moisture-sensor.jpg"]' WHERE `name`='Soil Sensor';
UPDATE `products` SET `images`='["images/products/traffic-lights-signal.jpg"]' WHERE `name`='Traffic LED Module';
UPDATE `products` SET `images`='["images/products/5v-1-channel-relay-module.jpg"]' WHERE `name`='Relay Module 5V Single Channel';
UPDATE `products` SET `images`='["images/products/pressure-sensor.jpg"]' WHERE `name`='BMP180/280 Pressure Sensor';
UPDATE `products` SET `images`='["images/products/wheel-7x4.webp"]' WHERE `name`='Wheels 7*4';
UPDATE `products` SET `images`='["images/products/transistor-kit-bc557-bc547.webp"]' WHERE `name`='Transistor Kit (BC557×2, BC547×2)' OR `name`='Transistor Kit (BC557??2, BC547??2)' OR `name` LIKE 'Transistor Kit (BC557%';
UPDATE `products` SET `images`='["images/products/1n4007-diode.jpg"]' WHERE `name`='IN4007 Diode';
UPDATE `products` SET `images`='["images/products/BO Gear Motor Wheels1.jpg"]' WHERE `name`='BO Gear Motor Wheels';
UPDATE `products` SET `images`='["images/products/white-transparent-led.jpg"]' WHERE `name`='White Transparent LED Light Diode 5mm 1000pcs';
UPDATE `products` SET `images`='["images/products/blue-led.jpg"]' WHERE `name`='Blue LED 5mm 1000pcs';
UPDATE `products` SET `images`='["images/products/red-led.jpg"]' WHERE `name`='Red LED 5mm 1000pcs';
UPDATE `products` SET `images`='["images/products/jumper-wire-m-m-40-nos.png"]' WHERE `name`='Jumper wire M-M (40 Nos)';
UPDATE `products` SET `images`='["images/products/jumper-wire-f-f.jpg"]' WHERE `name`='Jumper wire F-F (40 Nos)';
UPDATE `products` SET `images`='["images/products/jumper-wire-m-f.jpg"]' WHERE `name`='Jumper wire M-F (40 Nos)';
UPDATE `products` SET `images`='["images/products/push-button-big.jpg"]' WHERE `name`='Push Button Big 5';
UPDATE `products` SET `images`='["images/products/bo-motor-chassis.jpg"]' WHERE `name`='BO motor 60 RPM + chassis';
UPDATE `products` SET `images`='["images/products/accelectro.jpg"]' WHERE `name`='GY-521 gyro+accelectro';
UPDATE `products` SET `images`='["images/products/yf-s201-water-flow-sensor.jpg"]' WHERE `name`='YF-S201 Water Flow Sensor 1/2 inch';
UPDATE `products` SET `images`='["images/products/metal-touch-sensor.jpg"]' WHERE `name`='Metal Touch';
UPDATE `products` SET `status`='inactive' WHERE `name` IN ('KY-025 Reed Switch Module', 'Label Printing', 'TTP229 Capacitive Keypad');
UPDATE `products` SET `status`='inactive' WHERE `name`='Rain Water Sensor';

