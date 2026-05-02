USE `cms`;

-- Replaces categories and assigns products by name (for existing databases).
DELETE FROM `categories`;

INSERT INTO `categories` (`name`) VALUES
('Boards & microcontrollers'),
('Displays, LEDs & audio'),
('Sensors & environmental'),
('Motors, wheels & robotics'),
('Power supplies & wireless'),
('Prototyping, ICs & modules'),
('Tools & workshop');

UPDATE `products` p INNER JOIN `categories` c ON c.`name` = 'Boards & microcontrollers' SET p.`category_id` = c.`id` WHERE p.`name` IN ('Arduino UNO DIP', 'Arduino Nano with Cable', 'ESP8266 ESP-01 WIFI Module');
UPDATE `products` p INNER JOIN `categories` c ON c.`name` = 'Displays, LEDs & audio' SET p.`category_id` = c.`id` WHERE p.`name` IN ('LCD I2C Soldered', 'Goli Buzzer Passive Module', 'OLED display', 'LED Matrix 8x8', 'Neopixel LED Ring 16', '4 Digit Display 7 Segment', 'Traffic LED Module', 'Laser Diode', 'Speaker', 'Buzzer', 'Yellow LED 5mm 1000pcs', 'White Transparent LED Light Diode 5mm 1000pcs', 'Blue LED 5mm 1000pcs', 'Red LED 5mm 1000pcs');
UPDATE `products` p INNER JOIN `categories` c ON c.`name` = 'Sensors & environmental' SET p.`category_id` = c.`id` WHERE p.`name` IN ('Ultrasonic Sensor', 'IR Sensor Imported 2 set', 'GY-521 gyro+accelectro', 'force pressure sensor', 'Color Sensor Module', 'flex sensor', 'Waterproof Ultrasonic Obstacle Sensor', 'XH-W1219 Temp Controller', 'MPU 6050', 'YF-S201 Water Flow Sensor 1/2 inch', 'Heart Pulse Rate Sensor', 'load cell weight sensor', 'float sensor', 'Gas Sensor MQ3', 'GY-45 MMA8452', 'Gas Sensor MQ135', 'Smoke Sensor MQ2', 'PIR Sensor', 'LM35 Sensor', 'Sound Detector', 'Humidity Sensor', 'Rain Water Sensor', 'Vibration Sensor', 'Tilt Sensor', 'Soil Sensor', 'BMP180/280 Pressure Sensor', 'Light Dependent Resistor', 'Flame Sensor Module', 'Magnetic Hall Effect Sensor', 'Water Level Sensor Module', 'IR TCRT5000 Line Detection', 'Reed Sensor', 'IR Sensor', 'LDR Module', 'Rain & Drop Sensor', 'Soil Moisture Sensor');
UPDATE `products` p INNER JOIN `categories` c ON c.`name` = 'Motors, wheels & robotics' SET p.`category_id` = c.`id` WHERE p.`name` IN ('Servo Motor 90 G', 'BO motor 60 RPM + chassis', 'L298N Motor Driver', 'Caster Wheel', 'Multi Servo Tester', 'Pump 5V', 'Motor 150 RPM', 'Wheels 7*4', 'BO Gear Motor Wheels', 'Toy Motor', 'Black Robot Metal Chassis - 4 Wheel ( 4WD ) 4 motors Robotics DIY Kit');
UPDATE `products` p INNER JOIN `categories` c ON c.`name` = 'Power supplies & wireless' SET p.`category_id` = c.`id` WHERE p.`name` IN ('USB Cable Short A to B', 'Bluetooth HC05 V4.0', 'Ublox NEO 6m GPS', 'GSM sim 800', 'solar panel', 'NRF Module', 'Adaptor 12 2 Amp');
UPDATE `products` p INNER JOIN `categories` c ON c.`name` = 'Prototyping, ICs & modules' SET p.`category_id` = c.`id` WHERE p.`name` IN ('Jumper wire M-M (40 Nos)', 'Jumper wire M-F (40 Nos)', 'Jumper wire F-F (40 Nos)', 'Push Button Big 5', 'TTP223B Capacitive Touch', 'Breadboard 400 Pin', 'DS3231 RTC Module', 'TTP229 Capacitive Keypad', 'RC522 RFID Module', 'Relay Module 5V 2 Channel', 'IR Remote with sensor', 'Rotary Encoder', 'KY-025 Reed Switch Module', 'Metal Touch', 'Membrane Keypad', 'Micro SD Card Reader', 'Relay Module 5V Single Channel', 'Joystick', '74HC00N IC', 'Transistor Kit (BC557×2, BC547×2)', '74HC595 IC', 'IC 4071', 'IN4007 Diode', 'LM358 IC', 'IC 555', 'Breadboard 400 pin', 'Big Push Button Switch With Cap');
UPDATE `products` p INNER JOIN `categories` c ON c.`name` = 'Tools & workshop' SET p.`category_id` = c.`id` WHERE p.`name` IN ('Label Printing', 'Solder Iron', 'Solder Flux', 'Solder Wire', 'Solder Stand', 'Automatic Wire Stripper', 'Plier', 'Continuity Tester');
