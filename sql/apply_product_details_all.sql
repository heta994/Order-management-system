USE `cms`;

-- Auto-generated: apply description + specifications to all products
-- Idempotent: does not append the same specs twice

UPDATE `products` SET
  `description` = 'Arduino Uno R3 compatible board based on the ATmega328P. It provides a beginner‑friendly platform with USB programming, 14 digital I/O (6 PWM), 6 analog inputs, and standard Arduino headers for quick prototyping.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Microcontroller: ATmega328P%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Microcontroller: ATmega328P
Analog I/O Pins: 6
Digital I/O Pins: 14 (6 PWM)
Clock Speed: 16 MHz
Flash Memory: 32 KB (0.5 KB used by bootloader)
SRAM: 2 KB
EEPROM: 1 KB
Operating Voltage: 5V
Input Voltage (recommended): 7–12V'
  ELSE CONCAT(`details`, '\n\n', 'Microcontroller: ATmega328P
Analog I/O Pins: 6
Digital I/O Pins: 14 (6 PWM)
Clock Speed: 16 MHz
Flash Memory: 32 KB (0.5 KB used by bootloader)
SRAM: 2 KB
EEPROM: 1 KB
Operating Voltage: 5V
Input Voltage (recommended): 7–12V')
END
WHERE `name` = 'Arduino UNO DIP';

UPDATE `products` SET
  `description` = 'USB A to B cable (short length) used for powering/programming boards and connecting USB‑B devices.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Connector A: USB Type‑A%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Connector A: USB Type‑A
Connector B: USB Type‑B
Use: Data + Power
Length: Short (varies by batch)'
  ELSE CONCAT(`details`, '\n\n', 'Connector A: USB Type‑A
Connector B: USB Type‑B
Use: Data + Power
Length: Short (varies by batch)')
END
WHERE `name` = 'USB Cable Short A to B';

UPDATE `products` SET
  `description` = 'Character LCD (commonly 16x2) with an I2C backpack to reduce wiring. Provides easy text display for Arduino projects.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Character LCD (16x2 typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Character LCD (16x2 typical)
Interface: I2C (via PCF8574 backpack, typical)
Operating Voltage: 5V (typical)
I2C Address: 0x27 / 0x3F (common defaults; varies)
Backlight: Yes (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Character LCD (16x2 typical)
Interface: I2C (via PCF8574 backpack, typical)
Operating Voltage: 5V (typical)
I2C Address: 0x27 / 0x3F (common defaults; varies)
Backlight: Yes (typical)')
END
WHERE `name` = 'LCD I2C Soldered';

UPDATE `products` SET
  `description` = 'Compact hobby servo motor for robotics and small mechanisms. Controlled via PWM signal.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Hobby servo%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Hobby servo
Control: PWM (50 Hz typical)
Operating Voltage: 4.8–6V (typical)
Rotation: ~180° (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Hobby servo
Control: PWM (50 Hz typical)
Operating Voltage: 4.8–6V (typical)
Rotation: ~180° (typical)')
END
WHERE `name` = 'Servo Motor 90 G';

UPDATE `products` SET
  `description` = 'Distance measurement sensor module (commonly HC‑SR04) that uses ultrasonic pulses to measure range.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Ultrasonic ranging module (HC‑SR04 typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Ultrasonic ranging module (HC‑SR04 typical)
Operating Voltage: 5V
Range (typical): 2 cm – 400 cm
Interface: Trigger/Echo digital pins'
  ELSE CONCAT(`details`, '\n\n', 'Type: Ultrasonic ranging module (HC‑SR04 typical)
Operating Voltage: 5V
Range (typical): 2 cm – 400 cm
Interface: Trigger/Echo digital pins')
END
WHERE `name` = 'Ultrasonic Sensor';

UPDATE `products` SET
  `description` = 'Passive buzzer module that produces tones when driven by PWM from a microcontroller.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Passive buzzer module%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Passive buzzer module
Operating Voltage: 3.3–5V (typical)
Control: PWM / square wave'
  ELSE CONCAT(`details`, '\n\n', 'Type: Passive buzzer module
Operating Voltage: 3.3–5V (typical)
Control: PWM / square wave')
END
WHERE `name` = 'Goli Buzzer Passive Module';

UPDATE `products` SET
  `description` = 'Pack of male‑to‑male jumper wires for breadboard/prototyping connections.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Dupont jumper wires%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Dupont jumper wires
Ends: Male–Male
Quantity: 40
Pitch: 2.54 mm (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Dupont jumper wires
Ends: Male–Male
Quantity: 40
Pitch: 2.54 mm (typical)')
END
WHERE `name` = 'Jumper wire M-M (40 Nos)';

UPDATE `products` SET
  `description` = 'Pack of male‑to‑female jumper wires for connecting modules to breadboards/headers.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Dupont jumper wires%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Dupont jumper wires
Ends: Male–Female
Quantity: 40
Pitch: 2.54 mm (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Dupont jumper wires
Ends: Male–Female
Quantity: 40
Pitch: 2.54 mm (typical)')
END
WHERE `name` = 'Jumper wire M-F (40 Nos)';

UPDATE `products` SET
  `description` = 'Pack of female‑to‑female jumper wires for wiring between pin headers.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Dupont jumper wires%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Dupont jumper wires
Ends: Female–Female
Quantity: 40
Pitch: 2.54 mm (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Dupont jumper wires
Ends: Female–Female
Quantity: 40
Pitch: 2.54 mm (typical)')
END
WHERE `name` = 'Jumper wire F-F (40 Nos)';

UPDATE `products` SET
  `description` = 'Large push button switch used for user input in DIY projects.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Momentary push button%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Momentary push button
Operating Voltage: Low‑voltage signaling (typical)
Mounting: Panel/PCB (depends on model)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Momentary push button
Operating Voltage: Low‑voltage signaling (typical)
Mounting: Panel/PCB (depends on model)')
END
WHERE `name` = 'Push Button Big 5';

UPDATE `products` SET
  `description` = 'Capacitive touch sensor module used as a touch button replacement for mechanical switches.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Controller: TTP223B%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Controller: TTP223B
Operating Voltage: 2–5.5V (typical)
Output: Digital (HIGH/LOW)
Mode: Toggle/Momentary (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Controller: TTP223B
Operating Voltage: 2–5.5V (typical)
Output: Digital (HIGH/LOW)
Mode: Toggle/Momentary (module dependent)')
END
WHERE `name` = 'TTP223B Capacitive Touch';

UPDATE `products` SET
  `description` = 'Solderless breadboard for quick prototyping without soldering.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Tie Points: 400%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Tie Points: 400
Pitch: 2.54 mm
Power Rails: Typically 2 (varies)'
  ELSE CONCAT(`details`, '\n\n', 'Tie Points: 400
Pitch: 2.54 mm
Power Rails: Typically 2 (varies)')
END
WHERE `name` = 'Breadboard 400 Pin';

UPDATE `products` SET
  `description` = 'Pack of IR sensors/modules (commonly used for obstacle or line detection). “2 set” indicates quantity in pack.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Operating Voltage: 3.3–5V (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Operating Voltage: 3.3–5V (typical)
Output: Digital/Analog (depends on module)
Adjustment: On‑board potentiometer (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Operating Voltage: 3.3–5V (typical)
Output: Digital/Analog (depends on module)
Adjustment: On‑board potentiometer (typical)')
END
WHERE `name` = 'IR Sensor Imported 2 set';

UPDATE `products` SET
  `description` = 'Robotics kit combining BO gear motors with a chassis for building small mobile robots.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Motor Type: BO gear motor%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Motor Type: BO gear motor
Speed: ~60 RPM (typical)
Operating Voltage: 3–12V (motor dependent)
Includes: Chassis + motors (kit dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Motor Type: BO gear motor
Speed: ~60 RPM (typical)
Operating Voltage: 3–12V (motor dependent)
Includes: Chassis + motors (kit dependent)')
END
WHERE `name` = 'BO motor 60 RPM + chassis';

UPDATE `products` SET
  `description` = 'Dual H‑bridge motor driver module to control DC motors/stepper motors from microcontrollers.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Driver IC: L298N%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Driver IC: L298N
Channels: 2 (dual H‑bridge)
Motor Supply: Up to ~46V (IC), modules commonly used at 5–35V
Logic Voltage: 5V (typical)
Current: Up to ~2A peak per channel (with heatsinking; practical lower)'
  ELSE CONCAT(`details`, '\n\n', 'Driver IC: L298N
Channels: 2 (dual H‑bridge)
Motor Supply: Up to ~46V (IC), modules commonly used at 5–35V
Logic Voltage: 5V (typical)
Current: Up to ~2A peak per channel (with heatsinking; practical lower)')
END
WHERE `name` = 'L298N Motor Driver';

UPDATE `products` SET
  `description` = 'Bluetooth serial module used to create a wireless UART link between Arduino and phones/PCs. Often configured with AT commands.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Bluetooth: Classic SPP (typical HC‑05)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Bluetooth: Classic SPP (typical HC‑05)
Operating Voltage: 3.6–6V input (board), 3.3V logic (typical)
Interface: UART (TX/RX)
Default Baud Rate: 9600 (data mode, typical)
Range: ~5–10 m (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Bluetooth: Classic SPP (typical HC‑05)
Operating Voltage: 3.6–6V input (board), 3.3V logic (typical)
Interface: UART (TX/RX)
Default Baud Rate: 9600 (data mode, typical)
Range: ~5–10 m (typical)')
END
WHERE `name` = 'Bluetooth HC05 V4.0';

UPDATE `products` SET
  `description` = 'Free‑rolling caster wheel used as a third support wheel in robot chassis builds.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Ball/roller caster (varies)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Ball/roller caster (varies)
Mounting: Bracket or plate (varies)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Ball/roller caster (varies)
Mounting: Bracket or plate (varies)')
END
WHERE `name` = 'Caster Wheel';

UPDATE `products` SET
  `description` = 'IMU module (commonly MPU‑6050) combining 3‑axis gyroscope + 3‑axis accelerometer for motion sensing.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: MPU‑6050 (typical GY‑521)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: MPU‑6050 (typical GY‑521)
Interface: I2C
Operating Voltage: 3.3–5V (breakout dependent)
Gyro: 3‑axis
Accelerometer: 3‑axis'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: MPU‑6050 (typical GY‑521)
Interface: I2C
Operating Voltage: 3.3–5V (breakout dependent)
Gyro: 3‑axis
Accelerometer: 3‑axis')
END
WHERE `name` = 'GY-521 gyro+accelectro';

UPDATE `products` SET
  `description` = 'Force/pressure sensing resistor (FSR) that changes resistance with applied force.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Force Sensitive Resistor (FSR)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Force Sensitive Resistor (FSR)
Output: Analog (voltage divider)
Operating Voltage: Depends on circuit (typical 3.3–5V)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Force Sensitive Resistor (FSR)
Output: Analog (voltage divider)
Operating Voltage: Depends on circuit (typical 3.3–5V)')
END
WHERE `name` = 'force pressure sensor';

UPDATE `products` SET
  `description` = 'Color detection module used to sense RGB color and light intensity (common IC: TCS3200/TCS34725 depending module).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor IC: Varies (TCS3200/TCS34725 common)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor IC: Varies (TCS3200/TCS34725 common)
Operating Voltage: 3.3–5V (module dependent)
Interface: Digital frequency output (TCS3200) / I2C (TCS34725)'
  ELSE CONCAT(`details`, '\n\n', 'Sensor IC: Varies (TCS3200/TCS34725 common)
Operating Voltage: 3.3–5V (module dependent)
Interface: Digital frequency output (TCS3200) / I2C (TCS34725)')
END
WHERE `name` = 'Color Sensor Module';

UPDATE `products` SET
  `description` = 'GPS receiver module for obtaining latitude/longitude, speed, and time. Outputs NMEA sentences over serial.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Chipset: u‑blox NEO‑6M%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Chipset: u‑blox NEO‑6M
GNSS: GPS (some boards also support SBAS)
Operating Voltage: 3.3–5V input (board dependent)
Interface: UART (NMEA)
Update Rate: 1 Hz default (up to 5 Hz typical)
Antenna: External patch (typical bundle)'
  ELSE CONCAT(`details`, '\n\n', 'Chipset: u‑blox NEO‑6M
GNSS: GPS (some boards also support SBAS)
Operating Voltage: 3.3–5V input (board dependent)
Interface: UART (NMEA)
Update Rate: 1 Hz default (up to 5 Hz typical)
Antenna: External patch (typical bundle)')
END
WHERE `name` = 'Ublox NEO 6m GPS';

UPDATE `products` SET
  `description` = 'Cellular module used for SMS, calls, and GPRS data (2G). Useful for remote telemetry where Wi‑Fi is not available.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Module: SIM800 series (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Module: SIM800 series (typical)
Network: 2G GSM/GPRS (850/900/1800/1900 MHz depending variant)
Supply Voltage: ~3.4–4.4V (typical, requires high peak current)
Interface: UART AT commands
SIM: Micro‑SIM (depends on board)'
  ELSE CONCAT(`details`, '\n\n', 'Module: SIM800 series (typical)
Network: 2G GSM/GPRS (850/900/1800/1900 MHz depending variant)
Supply Voltage: ~3.4–4.4V (typical, requires high peak current)
Interface: UART AT commands
SIM: Micro‑SIM (depends on board)')
END
WHERE `name` = 'GSM sim 800';

UPDATE `products` SET
  `description` = 'Bend (flex) sensor whose resistance changes as it is bent, used for gesture and wearable projects.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Resistive flex sensor%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Resistive flex sensor
Output: Analog (voltage divider)
Operating Voltage: Depends on circuit (typical 3.3–5V)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Resistive flex sensor
Output: Analog (voltage divider)
Operating Voltage: Depends on circuit (typical 3.3–5V)')
END
WHERE `name` = 'flex sensor';

UPDATE `products` SET
  `description` = 'Water‑resistant ultrasonic sensor for distance measurement in outdoor or wet environments.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Waterproof ultrasonic sensor%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Waterproof ultrasonic sensor
Operating Voltage: 5V (typical)
Range (typical): 20 cm – 450 cm (varies)
Interface: Trigger/Echo or UART (depends on module)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Waterproof ultrasonic sensor
Operating Voltage: 5V (typical)
Range (typical): 20 cm – 450 cm (varies)
Interface: Trigger/Echo or UART (depends on module)')
END
WHERE `name` = 'Waterproof Ultrasonic Obstacle Sensor';

UPDATE `products` SET
  `description` = 'Temperature controller module with sensor input and relay output to control heating/cooling.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Module: XH‑W1219 (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Module: XH‑W1219 (typical)
Supply Voltage: 12V (common variant)
Output: Relay (switching load)
Sensor: NTC thermistor (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Module: XH‑W1219 (typical)
Supply Voltage: 12V (common variant)
Output: Relay (switching load)
Sensor: NTC thermistor (typical)')
END
WHERE `name` = 'XH-W1219 Temp Controller';

UPDATE `products` SET
  `description` = 'Compact ATmega328P Arduino‑compatible board for breadboard use. It offers the same core features as Uno in a smaller form factor and typically includes a USB cable for programming and power.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Microcontroller: ATmega328P (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Microcontroller: ATmega328P (typical)
Operating Voltage: 5V (most common variant)
Input Voltage (VIN): 7–12V (typical)
Digital I/O Pins: 14 (6 PWM)
Analog Input Pins: 8 (typical Nano mapping)
Clock Speed: 16 MHz
USB Interface: Mini‑USB or Micro‑USB (depends on board)'
  ELSE CONCAT(`details`, '\n\n', 'Microcontroller: ATmega328P (typical)
Operating Voltage: 5V (most common variant)
Input Voltage (VIN): 7–12V (typical)
Digital I/O Pins: 14 (6 PWM)
Analog Input Pins: 8 (typical Nano mapping)
Clock Speed: 16 MHz
USB Interface: Mini‑USB or Micro‑USB (depends on board)')
END
WHERE `name` = 'Arduino Nano with Cable';

UPDATE `products` SET
  `description` = '6‑axis IMU sensor (accelerometer + gyroscope) used for motion tracking and stabilization.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: MPU‑6050%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: MPU‑6050
Interface: I2C
Operating Voltage: 3.3V (chip), breakout often supports 3.3–5V
Axes: 3‑axis accel + 3‑axis gyro'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: MPU‑6050
Interface: I2C
Operating Voltage: 3.3V (chip), breakout often supports 3.3–5V
Axes: 3‑axis accel + 3‑axis gyro')
END
WHERE `name` = 'MPU 6050';

UPDATE `products` SET
  `description` = 'Hall‑effect water flow sensor that outputs pulses proportional to flow rate, used in metering and automation.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Model: YF‑S201 (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Model: YF‑S201 (typical)
Thread Size: 1/2 inch
Operating Voltage: 5–18V (typical)
Output: Pulse frequency proportional to flow
Flow Range (typical): 1–30 L/min'
  ELSE CONCAT(`details`, '\n\n', 'Model: YF‑S201 (typical)
Thread Size: 1/2 inch
Operating Voltage: 5–18V (typical)
Output: Pulse frequency proportional to flow
Flow Range (typical): 1–30 L/min')
END
WHERE `name` = 'YF-S201 Water Flow Sensor 1/2 inch';

UPDATE `products` SET
  `description` = 'Small OLED screen for crisp text/graphics. Often used with SSD1306 controller over I2C/SPI.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Controller: SSD1306 (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Controller: SSD1306 (typical)
Resolution: 128x64 (common)
Interface: I2C (common) or SPI (depends on module)
Operating Voltage: 3.3–5V (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Controller: SSD1306 (typical)
Resolution: 128x64 (common)
Interface: I2C (common) or SPI (depends on module)
Operating Voltage: 3.3–5V (module dependent)')
END
WHERE `name` = 'OLED display';

UPDATE `products` SET
  `description` = 'Optical pulse sensor module used to measure heart rate by detecting blood flow changes.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Optical pulse sensor%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Optical pulse sensor
Operating Voltage: 3.3–5V (module dependent)
Output: Analog (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Optical pulse sensor
Operating Voltage: 3.3–5V (module dependent)
Output: Analog (typical)')
END
WHERE `name` = 'Heart Pulse Rate Sensor';

UPDATE `products` SET
  `description` = '8x8 LED matrix module for displaying symbols and simple animations. Commonly driven by MAX7219 boards.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Matrix Size: 8x8%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Matrix Size: 8x8
Driver: MAX7219 (typical module)
Operating Voltage: 5V (typical)
Interface: SPI‑like (DIN/CLK/CS)'
  ELSE CONCAT(`details`, '\n\n', 'Matrix Size: 8x8
Driver: MAX7219 (typical module)
Operating Voltage: 5V (typical)
Interface: SPI‑like (DIN/CLK/CS)')
END
WHERE `name` = 'LED Matrix 8x8';

UPDATE `products` SET
  `description` = 'High accuracy real‑time clock module used to keep time even when power is removed (battery backup).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%RTC IC: DS3231%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'RTC IC: DS3231
Interface: I2C
Operating Voltage: 3.3–5V (module dependent)
Backup Battery: CR2032 (typical)'
  ELSE CONCAT(`details`, '\n\n', 'RTC IC: DS3231
Interface: I2C
Operating Voltage: 3.3–5V (module dependent)
Backup Battery: CR2032 (typical)')
END
WHERE `name` = 'DS3231 RTC Module';

UPDATE `products` SET
  `description` = 'Load cell sensor used with an amplifier (often HX711) to measure weight/force.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Strain gauge load cell%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Strain gauge load cell
Output: mV/V bridge output (requires amplifier)
Capacity: Varies (commonly 1–50 kg depending model)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Strain gauge load cell
Output: mV/V bridge output (requires amplifier)
Capacity: Varies (commonly 1–50 kg depending model)')
END
WHERE `name` = 'load cell weight sensor';

UPDATE `products` SET
  `description` = 'Float switch sensor used to detect liquid level in tanks.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Magnetic reed float switch (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Magnetic reed float switch (typical)
Output: Digital ON/OFF
Mounting: Vertical/Horizontal (depends on model)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Magnetic reed float switch (typical)
Output: Digital ON/OFF
Mounting: Vertical/Horizontal (depends on model)')
END
WHERE `name` = 'float sensor';

UPDATE `products` SET
  `description` = 'Gas/alcohol sensor module used to detect alcohol vapors (MQ‑3).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: MQ‑3%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: MQ‑3
Operating Voltage: 5V (heater)
Output: Analog + Digital threshold (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: MQ‑3
Operating Voltage: 5V (heater)
Output: Analog + Digital threshold (module dependent)')
END
WHERE `name` = 'Gas Sensor MQ3';

UPDATE `products` SET
  `description` = 'Small solar panel for powering low‑power electronics or charging batteries via a regulator.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Solar panel%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Solar panel
Voltage/Current: Varies by panel size/model'
  ELSE CONCAT(`details`, '\n\n', 'Type: Solar panel
Voltage/Current: Varies by panel size/model')
END
WHERE `name` = 'solar panel';

UPDATE `products` SET
  `description` = 'Low‑cost Wi‑Fi module for adding wireless connectivity to microcontroller projects. Commonly used via UART AT commands or custom firmware.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Chipset: ESP8266%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Chipset: ESP8266
Wi‑Fi: 2.4 GHz 802.11 b/g/n
Operating Voltage: 3.3V
Logic Level: 3.3V (not 5V tolerant)
Interface: UART (TX/RX)
Flash: 1–8 MB (varies by module)'
  ELSE CONCAT(`details`, '\n\n', 'Chipset: ESP8266
Wi‑Fi: 2.4 GHz 802.11 b/g/n
Operating Voltage: 3.3V
Logic Level: 3.3V (not 5V tolerant)
Interface: UART (TX/RX)
Flash: 1–8 MB (varies by module)')
END
WHERE `name` = 'ESP8266 ESP-01 WIFI Module';

UPDATE `products` SET
  `description` = '3‑axis accelerometer module based on MMA8452Q (commonly marketed as GY‑45).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: MMA8452Q (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: MMA8452Q (typical)
Interface: I2C
Operating Voltage: 3.3V (some breakouts accept 5V input)
Axes: 3‑axis accelerometer'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: MMA8452Q (typical)
Interface: I2C
Operating Voltage: 3.3V (some breakouts accept 5V input)
Axes: 3‑axis accelerometer')
END
WHERE `name` = 'GY-45 MMA8452';

UPDATE `products` SET
  `description` = 'Air quality sensor used to detect gases like NH3, NOx, alcohol, benzene, smoke, CO2 trend (MQ‑135).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: MQ‑135%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: MQ‑135
Operating Voltage: 5V (heater)
Output: Analog + Digital threshold (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: MQ‑135
Operating Voltage: 5V (heater)
Output: Analog + Digital threshold (module dependent)')
END
WHERE `name` = 'Gas Sensor MQ135';

UPDATE `products` SET
  `description` = 'Gas/smoke sensor used to detect LPG, smoke, and combustible gases (MQ‑2).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: MQ‑2%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: MQ‑2
Operating Voltage: 5V (heater)
Output: Analog + Digital threshold (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: MQ‑2
Operating Voltage: 5V (heater)
Output: Analog + Digital threshold (module dependent)')
END
WHERE `name` = 'Smoke Sensor MQ2';

UPDATE `products` SET
  `description` = 'Capacitive touch keypad controller module that reads multiple touch keys using a single interface.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Controller: TTP229 (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Controller: TTP229 (typical)
Keys: Up to 16 (module dependent)
Operating Voltage: 2–5.5V (typical)
Interface: Serial/I2C‑like (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Controller: TTP229 (typical)
Keys: Up to 16 (module dependent)
Operating Voltage: 2–5.5V (typical)
Interface: Serial/I2C‑like (module dependent)')
END
WHERE `name` = 'TTP229 Capacitive Keypad';

UPDATE `products` SET
  `description` = 'Tester tool to drive and test servo motors without a microcontroller.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Use: Servo testing/control%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Use: Servo testing/control
Channels: 1–3 (varies by unit)
Supply Voltage: 4.8–6V (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Use: Servo testing/control
Channels: 1–3 (varies by unit)
Supply Voltage: 4.8–6V (typical)')
END
WHERE `name` = 'Multi Servo Tester';

UPDATE `products` SET
  `description` = 'Ring of addressable RGB LEDs (WS2812/NeoPixel) for colorful lighting effects and animations.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%LED Count: 16%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'LED Count: 16
LED Type: WS2812B (typical)
Operating Voltage: 5V
Control: Single‑wire data (NeoPixel protocol)'
  ELSE CONCAT(`details`, '\n\n', 'LED Count: 16
LED Type: WS2812B (typical)
Operating Voltage: 5V
Control: Single‑wire data (NeoPixel protocol)')
END
WHERE `name` = 'Neopixel LED Ring 16';

UPDATE `products` SET
  `description` = 'RFID reader/writer module used for reading MIFARE 13.56 MHz cards and tags.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%IC: MFRC522%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'IC: MFRC522
Frequency: 13.56 MHz
Interface: SPI (typical)
Operating Voltage: 3.3V (not 5V tolerant on logic)'
  ELSE CONCAT(`details`, '\n\n', 'IC: MFRC522
Frequency: 13.56 MHz
Interface: SPI (typical)
Operating Voltage: 3.3V (not 5V tolerant on logic)')
END
WHERE `name` = 'RC522 RFID Module';

UPDATE `products` SET
  `description` = 'General service/product entry for label printing (shop/internal use).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Service item%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Service item'
  ELSE CONCAT(`details`, '\n\n', 'Type: Service item')
END
WHERE `name` = 'Label Printing';

UPDATE `products` SET
  `description` = '2‑channel relay module used to switch AC/DC loads using microcontroller signals.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Relay Channels: 2%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Relay Channels: 2
Relay Coil Voltage: 5V
Input: Logic trigger (module dependent)
Contacts: Typically 10A rated (varies by relay)'
  ELSE CONCAT(`details`, '\n\n', 'Relay Channels: 2
Relay Coil Voltage: 5V
Input: Logic trigger (module dependent)
Contacts: Typically 10A rated (varies by relay)')
END
WHERE `name` = 'Relay Module 5V 2 Channel';

UPDATE `products` SET
  `description` = 'Passive Infrared motion sensor module used to detect human/animal movement.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Operating Voltage: 5V (typical modules accept 3.3–5V)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Operating Voltage: 5V (typical modules accept 3.3–5V)
Output: Digital HIGH/LOW
Range (typical): 3–7 m (adjustable)
Delay/Trigger: Adjustable (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Operating Voltage: 5V (typical modules accept 3.3–5V)
Output: Digital HIGH/LOW
Range (typical): 3–7 m (adjustable)
Delay/Trigger: Adjustable (module dependent)')
END
WHERE `name` = 'PIR Sensor';

UPDATE `products` SET
  `description` = 'IR remote kit including a handheld remote and an IR receiver module for remote control projects.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Carrier Frequency: 38 kHz (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Carrier Frequency: 38 kHz (typical)
Operating Voltage: 3.3–5V (receiver module)
Output: Digital decode (via library)'
  ELSE CONCAT(`details`, '\n\n', 'Carrier Frequency: 38 kHz (typical)
Operating Voltage: 3.3–5V (receiver module)
Output: Digital decode (via library)')
END
WHERE `name` = 'IR Remote with sensor';

UPDATE `products` SET
  `description` = 'Analog temperature sensor with output voltage proportional to temperature, easy to read using ADC.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: LM35 (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: LM35 (typical)
Output: 10 mV/°C (typical)
Operating Voltage: 4–30V (sensor), module may vary
Temperature Range: 0–100°C (module typical; sensor can vary)'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: LM35 (typical)
Output: 10 mV/°C (typical)
Operating Voltage: 4–30V (sensor), module may vary
Temperature Range: 0–100°C (module typical; sensor can vary)')
END
WHERE `name` = 'LM35 Sensor';

UPDATE `products` SET
  `description` = 'Microphone sound sensor module used to detect sound level or clap events.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: Electret mic + amplifier (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: Electret mic + amplifier (typical)
Operating Voltage: 3.3–5V
Output: Analog and/or Digital threshold (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: Electret mic + amplifier (typical)
Operating Voltage: 3.3–5V
Output: Analog and/or Digital threshold (module dependent)')
END
WHERE `name` = 'Sound Detector';

UPDATE `products` SET
  `description` = 'Humidity/temperature sensor module (often DHT11/DHT22 depending listing) for environmental monitoring.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: DHT11/DHT22 (varies)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: DHT11/DHT22 (varies)
Operating Voltage: 3.3–5V
Output: Digital (single‑wire protocol)'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: DHT11/DHT22 (varies)
Operating Voltage: 3.3–5V
Output: Digital (single‑wire protocol)')
END
WHERE `name` = 'Humidity Sensor';

UPDATE `products` SET
  `description` = 'Rotary encoder module used for user input (knob) with rotation pulses and often push button.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Incremental rotary encoder%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Incremental rotary encoder
Outputs: A/B quadrature + push button (typical module)
Operating Voltage: 3.3–5V'
  ELSE CONCAT(`details`, '\n\n', 'Type: Incremental rotary encoder
Outputs: A/B quadrature + push button (typical module)
Operating Voltage: 3.3–5V')
END
WHERE `name` = 'Rotary Encoder';

UPDATE `products` SET
  `description` = 'Reed switch sensor module that detects magnetic field presence.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Reed switch module%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Reed switch module
Operating Voltage: 3.3–5V
Output: Digital'
  ELSE CONCAT(`details`, '\n\n', 'Type: Reed switch module
Operating Voltage: 3.3–5V
Output: Digital')
END
WHERE `name` = 'KY-025 Reed Switch Module';

UPDATE `products` SET
  `description` = '4‑digit seven‑segment display module used to show numbers; commonly driven by TM1637.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Digits: 4%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Digits: 4
Driver: TM1637 (typical)
Operating Voltage: 3.3–5V
Interface: CLK/DIO (TM1637 two‑wire)'
  ELSE CONCAT(`details`, '\n\n', 'Digits: 4
Driver: TM1637 (typical)
Operating Voltage: 3.3–5V
Interface: CLK/DIO (TM1637 two‑wire)')
END
WHERE `name` = '4 Digit Display 7 Segment';

UPDATE `products` SET
  `description` = 'Rain/water detection sensor module used to detect raindrops/wetness on a plate.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Operating Voltage: 3.3–5V (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Operating Voltage: 3.3–5V (typical)
Output: Analog + Digital threshold (module dependent)
Includes: Sensor plate + comparator board (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Operating Voltage: 3.3–5V (typical)
Output: Analog + Digital threshold (module dependent)
Includes: Sensor plate + comparator board (typical)')
END
WHERE `name` = 'Rain Water Sensor';

UPDATE `products` SET
  `description` = 'Metal touch sensor module that detects touch on a metal pad/surface (capacitive).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Touch sensor module%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Touch sensor module
Operating Voltage: 3.3–5V (typical)
Output: Digital'
  ELSE CONCAT(`details`, '\n\n', 'Type: Touch sensor module
Operating Voltage: 3.3–5V (typical)
Output: Digital')
END
WHERE `name` = 'Metal Touch';

UPDATE `products` SET
  `description` = 'Membrane keypad used for matrix key input (commonly 3x4 or 4x4).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Matrix keypad%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Matrix keypad
Keys: 12 (3x4) / 16 (4x4) (varies)
Interface: Matrix rows/columns'
  ELSE CONCAT(`details`, '\n\n', 'Type: Matrix keypad
Keys: 12 (3x4) / 16 (4x4) (varies)
Interface: Matrix rows/columns')
END
WHERE `name` = 'Membrane Keypad';

UPDATE `products` SET
  `description` = 'MicroSD card module used for data logging and file storage with microcontrollers.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Card Type: microSD%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Card Type: microSD
Interface: SPI (typical)
Operating Voltage: 3.3V logic (some modules accept 5V input)'
  ELSE CONCAT(`details`, '\n\n', 'Card Type: microSD
Interface: SPI (typical)
Operating Voltage: 3.3V logic (some modules accept 5V input)')
END
WHERE `name` = 'Micro SD Card Reader';

UPDATE `products` SET
  `description` = 'Vibration/shock sensor module used to detect movement or tapping.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Vibration switch sensor (varies)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Vibration switch sensor (varies)
Operating Voltage: 3.3–5V
Output: Digital (typical module)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Vibration switch sensor (varies)
Operating Voltage: 3.3–5V
Output: Digital (typical module)')
END
WHERE `name` = 'Vibration Sensor';

UPDATE `products` SET
  `description` = 'Tilt switch sensor used to detect orientation change.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Ball tilt switch (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Ball tilt switch (typical)
Output: Digital ON/OFF
Operating Voltage: 3.3–5V (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Ball tilt switch (typical)
Output: Digital ON/OFF
Operating Voltage: 3.3–5V (module dependent)')
END
WHERE `name` = 'Tilt Sensor';

UPDATE `products` SET
  `description` = 'Small 5V DC pump used for water/air pumping in hobby projects.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: DC pump%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: DC pump
Operating Voltage: 5V
Current: Varies by pump model'
  ELSE CONCAT(`details`, '\n\n', 'Type: DC pump
Operating Voltage: 5V
Current: Varies by pump model')
END
WHERE `name` = 'Pump 5V';

UPDATE `products` SET
  `description` = 'Single‑channel relay module used to switch loads from a microcontroller signal.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Relay Channels: 1%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Relay Channels: 1
Relay Coil Voltage: 5V
Contacts: Typically 10A rated (varies)'
  ELSE CONCAT(`details`, '\n\n', 'Relay Channels: 1
Relay Coil Voltage: 5V
Contacts: Typically 10A rated (varies)')
END
WHERE `name` = 'Relay Module 5V Single Channel';

UPDATE `products` SET
  `description` = 'General soil sensor module used to detect soil moisture level for plant/irrigation projects.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Operating Voltage: 3.3–5V (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Operating Voltage: 3.3–5V (typical)
Output: Analog/Digital (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Operating Voltage: 3.3–5V (typical)
Output: Analog/Digital (module dependent)')
END
WHERE `name` = 'Soil Sensor';

UPDATE `products` SET
  `description` = 'Barometric pressure sensor module used for altitude estimation and weather monitoring (BMP180 or BMP280 variant).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: BMP180 / BMP280 (varies)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: BMP180 / BMP280 (varies)
Interface: I2C (typical), some support SPI (BMP280)
Operating Voltage: 3.3V (some breakout boards accept 5V input)
Pressure Range (typical): 300–1100 hPa'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: BMP180 / BMP280 (varies)
Interface: I2C (typical), some support SPI (BMP280)
Operating Voltage: 3.3V (some breakout boards accept 5V input)
Pressure Range (typical): 300–1100 hPa')
END
WHERE `name` = 'BMP180/280 Pressure Sensor';

UPDATE `products` SET
  `description` = '2‑axis analog joystick module (like PS2 thumbstick) with push button, used for control input.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Axes: X/Y analog%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Axes: X/Y analog
Button: Integrated push switch
Operating Voltage: 3.3–5V'
  ELSE CONCAT(`details`, '\n\n', 'Axes: X/Y analog
Button: Integrated push switch
Operating Voltage: 3.3–5V')
END
WHERE `name` = 'Joystick';

UPDATE `products` SET
  `description` = 'Traffic light LED module with red/yellow/green LEDs for learning signals and sequencing.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%LEDs: Red + Yellow + Green%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'LEDs: Red + Yellow + Green
Operating Voltage: 3.3–5V (with resistors on module, typical)'
  ELSE CONCAT(`details`, '\n\n', 'LEDs: Red + Yellow + Green
Operating Voltage: 3.3–5V (with resistors on module, typical)')
END
WHERE `name` = 'Traffic LED Module';

UPDATE `products` SET
  `description` = 'LDR (photoresistor) that changes resistance with light level, used for light sensing.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Photoresistor (LDR)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Photoresistor (LDR)
Output: Analog (via voltage divider)
Operating Voltage: Depends on circuit (typical 3.3–5V)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Photoresistor (LDR)
Output: Analog (via voltage divider)
Operating Voltage: Depends on circuit (typical 3.3–5V)')
END
WHERE `name` = 'Light Dependent Resistor';

UPDATE `products` SET
  `description` = 'nRF24L01 wireless transceiver module used for 2.4 GHz short‑range communication between microcontrollers.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%IC: nRF24L01+ (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'IC: nRF24L01+ (typical)
Frequency: 2.4 GHz ISM
Operating Voltage: 3.3V (not 5V tolerant)
Interface: SPI'
  ELSE CONCAT(`details`, '\n\n', 'IC: nRF24L01+ (typical)
Frequency: 2.4 GHz ISM
Operating Voltage: 3.3V (not 5V tolerant)
Interface: SPI')
END
WHERE `name` = 'NRF Module';

UPDATE `products` SET
  `description` = 'Flame detection module sensitive to IR light from flame sources, used in safety projects.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Operating Voltage: 3.3–5V%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Operating Voltage: 3.3–5V
Output: Analog + Digital threshold (module dependent)
Detection: IR flame spectrum (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Operating Voltage: 3.3–5V
Output: Analog + Digital threshold (module dependent)
Detection: IR flame spectrum (typical)')
END
WHERE `name` = 'Flame Sensor Module';

UPDATE `products` SET
  `description` = 'Hall effect sensor module used to detect magnetic fields (position/rotation sensing).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Hall sensor module%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Hall sensor module
Operating Voltage: 3.3–5V
Output: Digital (some provide analog)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Hall sensor module
Operating Voltage: 3.3–5V
Output: Digital (some provide analog)')
END
WHERE `name` = 'Magnetic Hall Effect Sensor';

UPDATE `products` SET
  `description` = 'Laser diode module used for alignment/pointing projects and basic optical experiments.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Operating Voltage: 3–5V (module dependent)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Operating Voltage: 3–5V (module dependent)
Wavelength: Varies (commonly 650 nm red)'
  ELSE CONCAT(`details`, '\n\n', 'Operating Voltage: 3–5V (module dependent)
Wavelength: Varies (commonly 650 nm red)')
END
WHERE `name` = 'Laser Diode';

UPDATE `products` SET
  `description` = 'Water level detection sensor board used to detect presence/level of water via conductive traces.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Operating Voltage: 3.3–5V%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Operating Voltage: 3.3–5V
Output: Analog (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Operating Voltage: 3.3–5V
Output: Analog (typical)')
END
WHERE `name` = 'Water Level Sensor Module';

UPDATE `products` SET
  `description` = 'Line tracking sensor module using TCRT5000 reflective IR sensor; common in robot line followers.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: TCRT5000%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: TCRT5000
Operating Voltage: 3.3–5V
Output: Digital (threshold) and/or Analog (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: TCRT5000
Operating Voltage: 3.3–5V
Output: Digital (threshold) and/or Analog (module dependent)')
END
WHERE `name` = 'IR TCRT5000 Line Detection';

UPDATE `products` SET
  `description` = 'Soldering iron used for assembling and repairing electronics.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Soldering iron%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Soldering iron
Power: Varies (commonly 25–60W)
Supply: AC mains (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Soldering iron
Power: Varies (commonly 25–60W)
Supply: AC mains (typical)')
END
WHERE `name` = 'Solder Iron';

UPDATE `products` SET
  `description` = 'Flux improves solder flow and helps produce clean solder joints.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Soldering flux%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Soldering flux
Form: Paste/Liquid (varies)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Soldering flux
Form: Paste/Liquid (varies)')
END
WHERE `name` = 'Solder Flux';

UPDATE `products` SET
  `description` = 'Solder wire used to make electrical/mechanical joints in electronics.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Alloy: Sn/Pb or Lead‑free (varies)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Alloy: Sn/Pb or Lead‑free (varies)
Diameter: Varies (0.6–1.0 mm common)'
  ELSE CONCAT(`details`, '\n\n', 'Alloy: Sn/Pb or Lead‑free (varies)
Diameter: Varies (0.6–1.0 mm common)')
END
WHERE `name` = 'Solder Wire';

UPDATE `products` SET
  `description` = 'Stand/holder for safely resting a soldering iron when not in use.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Includes: Stand + sponge/cleaner (varies)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Includes: Stand + sponge/cleaner (varies)'
  ELSE CONCAT(`details`, '\n\n', 'Includes: Stand + sponge/cleaner (varies)')
END
WHERE `name` = 'Solder Stand';

UPDATE `products` SET
  `description` = 'Tool to strip insulation from wires quickly and consistently.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Automatic wire stripper%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Automatic wire stripper
Wire Range: Varies by tool model'
  ELSE CONCAT(`details`, '\n\n', 'Type: Automatic wire stripper
Wire Range: Varies by tool model')
END
WHERE `name` = 'Automatic Wire Stripper';

UPDATE `products` SET
  `description` = 'General plier tool used for gripping and cutting in workshop tasks.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Hand tool plier%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Hand tool plier
Size: Varies'
  ELSE CONCAT(`details`, '\n\n', 'Type: Hand tool plier
Size: Varies')
END
WHERE `name` = 'Plier';

UPDATE `products` SET
  `description` = 'Tool used to check electrical continuity and quick circuit troubleshooting.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Function: Continuity test%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Function: Continuity test
Power: Battery (varies)'
  ELSE CONCAT(`details`, '\n\n', 'Function: Continuity test
Power: Battery (varies)')
END
WHERE `name` = 'Continuity Tester';

UPDATE `products` SET
  `description` = 'DC geared motor commonly used in robotics for driving wheels and mechanisms.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: DC geared motor%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: DC geared motor
Speed: ~150 RPM (typical)
Operating Voltage: 3–12V (varies)'
  ELSE CONCAT(`details`, '\n\n', 'Type: DC geared motor
Speed: ~150 RPM (typical)
Operating Voltage: 3–12V (varies)')
END
WHERE `name` = 'Motor 150 RPM';

UPDATE `products` SET
  `description` = 'Wheel set used for robot vehicles; size indicates approximate dimensions.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Size: 7x4 (as listed)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Size: 7x4 (as listed)
Use: Robotics chassis/wheels'
  ELSE CONCAT(`details`, '\n\n', 'Size: 7x4 (as listed)
Use: Robotics chassis/wheels')
END
WHERE `name` = 'Wheels 7*4';

UPDATE `products` SET
  `description` = '12V DC power adapter used to power controllers, motors, and modules.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Output Voltage: 12V DC%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Output Voltage: 12V DC
Current Rating: 2A
Input: AC mains (typical 100–240V)'
  ELSE CONCAT(`details`, '\n\n', 'Output Voltage: 12V DC
Current Rating: 2A
Input: AC mains (typical 100–240V)')
END
WHERE `name` = 'Adaptor 12 2 Amp';

UPDATE `products` SET
  `description` = 'Wheel set designed to fit BO gear motors for robotics builds.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Compatibility: BO gear motor shaft (typical)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Compatibility: BO gear motor shaft (typical)
Quantity: Pair/Set (varies)'
  ELSE CONCAT(`details`, '\n\n', 'Compatibility: BO gear motor shaft (typical)
Quantity: Pair/Set (varies)')
END
WHERE `name` = 'BO Gear Motor Wheels';

UPDATE `products` SET
  `description` = 'Small speaker component for audio output in projects.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Mini speaker%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Mini speaker
Impedance: 4–8 Ω (typical)
Power Rating: Varies (0.25–1W common)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Mini speaker
Impedance: 4–8 Ω (typical)
Power Rating: Varies (0.25–1W common)')
END
WHERE `name` = 'Speaker';

UPDATE `products` SET
  `description` = 'Quad 2‑input NAND gate IC used in digital logic circuits.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%IC: 74HC00%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'IC: 74HC00
Logic: CMOS high‑speed
Gates: 4 NAND gates
Supply Voltage: 2–6V (HC family typical)
Package: DIP (typical “N”)'
  ELSE CONCAT(`details`, '\n\n', 'IC: 74HC00
Logic: CMOS high‑speed
Gates: 4 NAND gates
Supply Voltage: 2–6V (HC family typical)
Package: DIP (typical “N”)')
END
WHERE `name` = '74HC00N IC';

UPDATE `products` SET
  `description` = 'Reed switch sensor used to detect magnets (door sensors, rotation detection).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Reed switch%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Reed switch
Output: Digital ON/OFF'
  ELSE CONCAT(`details`, '\n\n', 'Type: Reed switch
Output: Digital ON/OFF')
END
WHERE `name` = 'Reed Sensor';

UPDATE `products` SET
  `description` = 'Infrared reflective sensor for obstacle/line detection and basic proximity sensing (module dependent).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: IR reflective/proximity sensor module%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: IR reflective/proximity sensor module
Operating Voltage: 3.3–5V (typical)
Output: Digital (threshold) and/or analog (module dependent)
Range: Adjustable (typical few cm to ~30 cm)'
  ELSE CONCAT(`details`, '\n\n', 'Type: IR reflective/proximity sensor module
Operating Voltage: 3.3–5V (typical)
Output: Digital (threshold) and/or analog (module dependent)
Range: Adjustable (typical few cm to ~30 cm)')
END
WHERE `name` = 'IR Sensor';

UPDATE `products` SET
  `description` = 'Small transistor kit containing common PNP/NPN transistors used for switching and amplification.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Includes: BC547 (NPN) + BC557 (PNP)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Includes: BC547 (NPN) + BC557 (PNP)
Quantity: As listed (typical 2 each)
Package: TO‑92 (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Includes: BC547 (NPN) + BC557 (PNP)
Quantity: As listed (typical 2 each)
Package: TO‑92 (typical)')
END
WHERE `name` = 'Transistor Kit (BC557×2, BC547×2)';

UPDATE `products` SET
  `description` = 'Light sensor module combining LDR and comparator to provide analog/digital outputs.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Sensor: LDR + comparator (typical LM393)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Sensor: LDR + comparator (typical LM393)
Operating Voltage: 3.3–5V
Output: Analog + Digital threshold'
  ELSE CONCAT(`details`, '\n\n', 'Sensor: LDR + comparator (typical LM393)
Operating Voltage: 3.3–5V
Output: Analog + Digital threshold')
END
WHERE `name` = 'LDR Module';

UPDATE `products` SET
  `description` = 'General buzzer component used for audio alerts. Depending on type, it may be active (self‑driven) or passive (needs PWM).',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Active/Passive (varies by part)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Active/Passive (varies by part)
Operating Voltage: 3–12V (varies; common 5V)
Drive: DC (active) / PWM (passive)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Active/Passive (varies by part)
Operating Voltage: 3–12V (varies; common 5V)
Drive: DC (active) / PWM (passive)')
END
WHERE `name` = 'Buzzer';

UPDATE `products` SET
  `description` = 'Rain/drop detection kit with sensor plate and interface board for wetness detection.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Operating Voltage: 3.3–5V%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Operating Voltage: 3.3–5V
Output: Analog + Digital threshold
Includes: Plate + module (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Operating Voltage: 3.3–5V
Output: Analog + Digital threshold
Includes: Plate + module (typical)')
END
WHERE `name` = 'Rain & Drop Sensor';

UPDATE `products` SET
  `description` = 'Small DC motor used in toy and hobby mechanisms.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: DC brushed motor%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: DC brushed motor
Operating Voltage: 3–6V (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: DC brushed motor
Operating Voltage: 3–6V (typical)')
END
WHERE `name` = 'Toy Motor';

UPDATE `products` SET
  `description` = '8‑bit shift register with output latch used to expand outputs using SPI‑like signals.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%IC: 74HC595%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'IC: 74HC595
Outputs: 8
Interface: Serial in, parallel out
Supply Voltage: 2–6V (HC family typical)
Package: DIP (typical)'
  ELSE CONCAT(`details`, '\n\n', 'IC: 74HC595
Outputs: 8
Interface: Serial in, parallel out
Supply Voltage: 2–6V (HC family typical)
Package: DIP (typical)')
END
WHERE `name` = '74HC595 IC';

UPDATE `products` SET
  `description` = 'Quad 2‑input OR gate IC from 4000‑series CMOS family.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%IC: CD4071%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'IC: CD4071
Gates: 4 OR gates
Supply Voltage: 3–15V (typical 4000 series)
Package: DIP (typical)'
  ELSE CONCAT(`details`, '\n\n', 'IC: CD4071
Gates: 4 OR gates
Supply Voltage: 3–15V (typical 4000 series)
Package: DIP (typical)')
END
WHERE `name` = 'IC 4071';

UPDATE `products` SET
  `description` = 'General purpose rectifier diode commonly used for reverse‑polarity protection and flyback suppression.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: 1N4007 rectifier diode%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: 1N4007 rectifier diode
Max Reverse Voltage: 1000V (typical)
Forward Current: 1A (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: 1N4007 rectifier diode
Max Reverse Voltage: 1000V (typical)
Forward Current: 1A (typical)')
END
WHERE `name` = 'IN4007 Diode';

UPDATE `products` SET
  `description` = 'Dual operational amplifier IC used for analog amplification, filtering, and sensor conditioning.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%IC: LM358%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'IC: LM358
Op‑amps: Dual
Supply Voltage: 3–32V (single supply typical)
Package: DIP (typical)'
  ELSE CONCAT(`details`, '\n\n', 'IC: LM358
Op‑amps: Dual
Supply Voltage: 3–32V (single supply typical)
Package: DIP (typical)')
END
WHERE `name` = 'LM358 IC';

UPDATE `products` SET
  `description` = '555 timer IC used for timing, pulse generation, and oscillators.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%IC: NE555/LM555 (varies)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'IC: NE555/LM555 (varies)
Supply Voltage: 4.5–16V (typical)
Modes: Astable / Monostable / Bistable'
  ELSE CONCAT(`details`, '\n\n', 'IC: NE555/LM555 (varies)
Supply Voltage: 4.5–16V (typical)
Modes: Astable / Monostable / Bistable')
END
WHERE `name` = 'IC 555';

UPDATE `products` SET
  `description` = 'Soil moisture sensing module used for irrigation automation. May be resistive or capacitive depending on model.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Resistive/Capacitive (varies)%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Resistive/Capacitive (varies)
Operating Voltage: 3.3–5V (typical)
Output: Analog (common) + Digital threshold (module dependent)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Resistive/Capacitive (varies)
Operating Voltage: 3.3–5V (typical)
Output: Analog (common) + Digital threshold (module dependent)')
END
WHERE `name` = 'Soil Moisture Sensor';

UPDATE `products` SET
  `description` = 'Solderless breadboard (400 tie points) used for prototyping circuits quickly.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Tie Points: 400%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Tie Points: 400
Pitch: 2.54 mm'
  ELSE CONCAT(`details`, '\n\n', 'Tie Points: 400
Pitch: 2.54 mm')
END
WHERE `name` = 'Breadboard 400 pin';

UPDATE `products` SET
  `description` = 'Large push button switch with cap for panel mounting and user input.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Type: Momentary push button%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Type: Momentary push button
Mounting: Panel mount (typical)'
  ELSE CONCAT(`details`, '\n\n', 'Type: Momentary push button
Mounting: Panel mount (typical)')
END
WHERE `name` = 'Big Push Button Switch With Cap';

UPDATE `products` SET
  `description` = '4‑wheel drive robot chassis kit with motors and mounting plates for building a DIY robot car.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%Drive: 4WD%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'Drive: 4WD
Includes: Chassis plates + 4 motors + wheels (kit dependent)
Supply: Motor voltage depends on motor type (typical 3–12V)'
  ELSE CONCAT(`details`, '\n\n', 'Drive: 4WD
Includes: Chassis plates + 4 motors + wheels (kit dependent)
Supply: Motor voltage depends on motor type (typical 3–12V)')
END
WHERE `name` = 'Black Robot Metal Chassis - 4 Wheel ( 4WD ) 4 motors Robotics DIY Kit';

UPDATE `products` SET
  `description` = 'Bulk 5mm through‑hole yellow LEDs for indicators and DIY electronics.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%LED Size: 5mm through‑hole%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'LED Size: 5mm through‑hole
Forward Voltage (typical): 2.0–2.2V
Forward Current (typical): 10–20 mA'
  ELSE CONCAT(`details`, '\n\n', 'LED Size: 5mm through‑hole
Forward Voltage (typical): 2.0–2.2V
Forward Current (typical): 10–20 mA')
END
WHERE `name` = 'Yellow LED 5mm 1000pcs';

UPDATE `products` SET
  `description` = 'Bulk 5mm through‑hole white LEDs, commonly used for lighting and indicators.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%LED Size: 5mm through‑hole%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'LED Size: 5mm through‑hole
Forward Voltage (typical): 3.0–3.4V
Forward Current (typical): 10–20 mA'
  ELSE CONCAT(`details`, '\n\n', 'LED Size: 5mm through‑hole
Forward Voltage (typical): 3.0–3.4V
Forward Current (typical): 10–20 mA')
END
WHERE `name` = 'White Transparent LED Light Diode 5mm 1000pcs';

UPDATE `products` SET
  `description` = 'Bulk 5mm through‑hole blue LEDs for indicators and lighting effects.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%LED Size: 5mm through‑hole%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'LED Size: 5mm through‑hole
Forward Voltage (typical): 3.0–3.4V
Forward Current (typical): 10–20 mA'
  ELSE CONCAT(`details`, '\n\n', 'LED Size: 5mm through‑hole
Forward Voltage (typical): 3.0–3.4V
Forward Current (typical): 10–20 mA')
END
WHERE `name` = 'Blue LED 5mm 1000pcs';

UPDATE `products` SET
  `description` = 'Bulk 5mm through‑hole red LEDs for indicators and DIY circuits.',
  `details` = CASE
  WHEN `details` IS NOT NULL AND `details` LIKE '%LED Size: 5mm through‑hole%' THEN `details`
  WHEN `details` IS NULL OR `details` = '' THEN 'LED Size: 5mm through‑hole
Forward Voltage (typical): 1.8–2.2V
Forward Current (typical): 10–20 mA'
  ELSE CONCAT(`details`, '\n\n', 'LED Size: 5mm through‑hole
Forward Voltage (typical): 1.8–2.2V
Forward Current (typical): 10–20 mA')
END
WHERE `name` = 'Red LED 5mm 1000pcs';
