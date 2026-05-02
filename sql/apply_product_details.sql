USE `cms`;

-- Product-wise descriptions and specifications (details)

UPDATE `products` SET
  `description` = 'Arduino Uno R3 compatible board used for electronics and programming projects.',
  `details` = CASE
    WHEN `details` LIKE '%Microcontroller: ATmega328P%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Microcontroller: ATmega328P\nOperating Voltage: 5V\nDigital I/O Pins: 14 (6 PWM)\nAnalog Input Pins: 6\nClock Speed: 16 MHz'
    ELSE CONCAT(`details`, '\n\n', 'Microcontroller: ATmega328P\nOperating Voltage: 5V\nDigital I/O Pins: 14 (6 PWM)\nAnalog Input Pins: 6\nClock Speed: 16 MHz')
  END
WHERE `name` = 'Arduino UNO DIP';

UPDATE `products` SET
  `description` = 'Compact Arduino board suitable for breadboard and small projects.',
  `details` = CASE
    WHEN `details` LIKE '%Analog Pins: 8%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Microcontroller: ATmega328P\nOperating Voltage: 5V\nDigital Pins: 14 (6 PWM)\nAnalog Pins: 8\nClock Speed: 16 MHz'
    ELSE CONCAT(`details`, '\n\n', 'Microcontroller: ATmega328P\nOperating Voltage: 5V\nDigital Pins: 14 (6 PWM)\nAnalog Pins: 8\nClock Speed: 16 MHz')
  END
WHERE `name` = 'Arduino Nano with Cable';

UPDATE `products` SET
  `description` = 'WiFi module used to connect projects to the internet.',
  `details` = CASE
    WHEN `details` LIKE '%WiFi: 2.4 GHz%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 3.3V\nWiFi: 2.4 GHz\nInterface: UART'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 3.3V\nWiFi: 2.4 GHz\nInterface: UART')
  END
WHERE `name` = 'ESP8266 ESP-01 WIFI Module';

UPDATE `products` SET
  `description` = 'Wireless Bluetooth module for communication with mobile devices.',
  `details` = CASE
    WHEN `details` LIKE '%Range: 10 meters%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 3.3–5V\nInterface: UART\nRange: 10 meters'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 3.3–5V\nInterface: UART\nRange: 10 meters')
  END
WHERE `name` = 'Bluetooth HC05 V4.0';

UPDATE `products` SET
  `description` = 'Used for SMS, calls, and internet using SIM card.',
  `details` = CASE
    WHEN `details` LIKE '%Network: 2G%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Network: 2G\nVoltage: 3.4–4.4V\nInterface: UART'
    ELSE CONCAT(`details`, '\n\n', 'Network: 2G\nVoltage: 3.4–4.4V\nInterface: UART')
  END
WHERE `name` = 'GSM sim 800';

UPDATE `products` SET
  `description` = 'Measures distance using sound waves.',
  `details` = CASE
    WHEN `details` LIKE '%Pins: Trigger, Echo%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 5V\nRange: 2–400 cm\nPins: Trigger, Echo'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 5V\nRange: 2–400 cm\nPins: Trigger, Echo')
  END
WHERE `name` = 'Ultrasonic Sensor';

UPDATE `products` SET
  `description` = 'Used for obstacle detection.',
  `details` = CASE
    WHEN `details` LIKE '%Output: Digital/Analog%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 3.3–5V\nOutput: Digital/Analog'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 3.3–5V\nOutput: Digital/Analog')
  END
WHERE `name` = 'IR Sensor';

UPDATE `products` SET
  `description` = 'Detects human motion.',
  `details` = CASE
    WHEN `details` LIKE '%Range: 3–7 meters%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 5V\nRange: 3–7 meters\nOutput: Digital'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 5V\nRange: 3–7 meters\nOutput: Digital')
  END
WHERE `name` = 'PIR Sensor';

UPDATE `products` SET
  `description` = 'Measures temperature in analog form.',
  `details` = CASE
    WHEN `details` LIKE '%Output: 10mV/°C%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Output: 10mV/°C\nVoltage: 4–30V'
    ELSE CONCAT(`details`, '\n\n', 'Output: 10mV/°C\nVoltage: 4–30V')
  END
WHERE `name` = 'LM35 Sensor';

UPDATE `products` SET
  `description` = 'Detects moisture level in soil.',
  `details` = CASE
    WHEN `details` LIKE '%Detects moisture level in soil.%' THEN `details`
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 3.3–5V\nOutput: Analog + Digital'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 3.3–5V\nOutput: Analog + Digital')
  END
WHERE `name` = 'Soil Moisture Sensor';

UPDATE `products` SET
  `description` = 'Basic light emitting components.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 1.8–3.4V\nCurrent: 10–20mA'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 1.8–3.4V\nCurrent: 10–20mA')
  END
WHERE `name` IN (
  'Yellow LED 5mm 1000pcs',
  'White Transparent LED Light Diode 5mm 1000pcs',
  'Blue LED 5mm 1000pcs',
  'Red LED 5mm 1000pcs'
);

UPDATE `products` SET
  `description` = 'Produces sound alerts.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 3.3–5V\nType: Active'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 3.3–5V\nType: Active')
  END
WHERE `name` IN ('Buzzer', 'Goli Buzzer Passive Module');

UPDATE `products` SET
  `description` = 'Controls high voltage devices using low voltage signal.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 5V\nChannels: 2\nLoad: 10A'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 5V\nChannels: 2\nLoad: 10A')
  END
WHERE `name` = 'Relay Module 5V 2 Channel';

UPDATE `products` SET
  `description` = 'Used for controlled rotation.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 4.8–6V\nRotation: 180°\nControl: PWM'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 4.8–6V\nRotation: 180°\nControl: PWM')
  END
WHERE `name` = 'Servo Motor 90 G';

UPDATE `products` SET
  `description` = 'Controls motors using Arduino.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 5–35V\nChannels: 2\nCurrent: 2A'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 5–35V\nChannels: 2\nCurrent: 2A')
  END
WHERE `name` = 'L298N Motor Driver';

UPDATE `products` SET
  `description` = 'Large board for prototyping circuits.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Points: 400'
    ELSE CONCAT(`details`, '\n\n', 'Points: 400')
  END
WHERE `name` IN ('Breadboard 400 Pin', 'Breadboard 400 pin');

UPDATE `products` SET
  `description` = 'Used for connections between components.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Types: M-M, M-F, F-F\nQuantity: 40'
    ELSE CONCAT(`details`, '\n\n', 'Types: M-M, M-F, F-F\nQuantity: 40')
  END
WHERE `name` IN ('Jumper wire M-M (40 Nos)', 'Jumper wire M-F (40 Nos)', 'Jumper wire F-F (40 Nos)');

UPDATE `products` SET
  `description` = 'Used for input control.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Type: Momentary'
    ELSE CONCAT(`details`, '\n\n', 'Type: Momentary')
  END
WHERE `name` IN ('Push Button Big 5', 'Big Push Button Switch With Cap');

UPDATE `products` SET
  `description` = 'Capacitive touch input sensor.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 2–5V\nOutput: Digital'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 2–5V\nOutput: Digital')
  END
WHERE `name` = 'TTP223B Capacitive Touch';

UPDATE `products` SET
  `description` = 'Display module for showing data.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Resolution: 128x64\nInterface: I2C'
    ELSE CONCAT(`details`, '\n\n', 'Resolution: 128x64\nInterface: I2C')
  END
WHERE `name` = 'OLED display';

UPDATE `products` SET
  `description` = 'Character display for projects.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Interface: I2C\nVoltage: 5V'
    ELSE CONCAT(`details`, '\n\n', 'Interface: I2C\nVoltage: 5V')
  END
WHERE `name` = 'LCD I2C Soldered';

UPDATE `products` SET
  `description` = 'Used for water flow projects.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 5V'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 5V')
  END
WHERE `name` = 'Pump 5V';

UPDATE `products` SET
  `description` = 'Produces laser beam for experiments.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 3–5V'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 3–5V')
  END
WHERE `name` = 'Laser Diode';

UPDATE `products` SET
  `description` = 'Detects bending movement.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Resistance: 10K–30KΩ'
    ELSE CONCAT(`details`, '\n\n', 'Resistance: 10K–30KΩ')
  END
WHERE `name` = 'flex sensor';

UPDATE `products` SET
  `description` = 'Detects sound/clap.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 3.3–5V\nOutput: Analog/Digital'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 3.3–5V\nOutput: Analog/Digital')
  END
WHERE `name` = 'Sound Detector';

UPDATE `products` SET
  `description` = 'Detects rain or water drops.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 3.3–5V\nOutput: Analog/Digital'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 3.3–5V\nOutput: Analog/Digital')
  END
WHERE `name` IN ('Rain & Drop Sensor', 'Rain Water Sensor');

UPDATE `products` SET
  `description` = 'Detects fire/flame.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Voltage: 3.3–5V'
    ELSE CONCAT(`details`, '\n\n', 'Voltage: 3.3–5V')
  END
WHERE `name` = 'Flame Sensor Module';

UPDATE `products` SET
  `description` = 'Reads RFID cards.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Frequency: 13.56 MHz\nInterface: SPI'
    ELSE CONCAT(`details`, '\n\n', 'Frequency: 13.56 MHz\nInterface: SPI')
  END
WHERE `name` = 'RC522 RFID Module';

UPDATE `products` SET
  `description` = 'Stores data using memory card.',
  `details` = CASE
    WHEN `details` IS NULL OR `details` = '' THEN 'Interface: SPI\nVoltage: 3.3–5V'
    ELSE CONCAT(`details`, '\n\n', 'Interface: SPI\nVoltage: 3.3–5V')
  END
WHERE `name` = 'Micro SD Card Reader';

