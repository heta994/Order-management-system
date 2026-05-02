# Product descriptions & specifications

Format: **Description** followed by **Specifications** (key/value lines).  
Note: For many hobby modules, exact values vary by manufacturer/revision; where that’s the case I’ve provided **typical** specs.

---

## Arduino UNO DIP
**Description**  
Arduino Uno R3 compatible board based on the ATmega328P. It provides a beginner‑friendly platform with USB programming, 14 digital I/O (6 PWM), 6 analog inputs, and standard Arduino headers for quick prototyping.

**Specifications**  
Microcontroller: ATmega328P  
Analog I/O Pins: 6  
Digital I/O Pins: 14 (6 PWM)  
Clock Speed: 16 MHz  
Flash Memory: 32 KB (0.5 KB used by bootloader)  
SRAM: 2 KB  
EEPROM: 1 KB  
Operating Voltage: 5V  
Input Voltage (recommended): 7–12V  

---

## Arduino Nano with Cable
**Description**  
Compact ATmega328P Arduino‑compatible board for breadboard use. It offers the same core features as Uno in a smaller form factor and typically includes a USB cable for programming and power.

**Specifications**  
Microcontroller: ATmega328P (typical)  
Operating Voltage: 5V (most common variant)  
Input Voltage (VIN): 7–12V (typical)  
Digital I/O Pins: 14 (6 PWM)  
Analog Input Pins: 8 (typical Nano mapping)  
Clock Speed: 16 MHz  
USB Interface: Mini‑USB or Micro‑USB (depends on board)  

---

## ESP8266 ESP-01 WIFI Module
**Description**  
Low‑cost Wi‑Fi module for adding wireless connectivity to microcontroller projects. Commonly used via UART AT commands or custom firmware.

**Specifications**  
Chipset: ESP8266  
Wi‑Fi: 2.4 GHz 802.11 b/g/n  
Operating Voltage: 3.3V  
Logic Level: 3.3V (not 5V tolerant)  
Interface: UART (TX/RX)  
Flash: 1–8 MB (varies by module)  

---

## Bluetooth HC05 V4.0
**Description**  
Bluetooth serial module used to create a wireless UART link between Arduino and phones/PCs. Often configured with AT commands.

**Specifications**  
Bluetooth: Classic SPP (typical HC‑05)  
Operating Voltage: 3.6–6V input (board), 3.3V logic (typical)  
Interface: UART (TX/RX)  
Default Baud Rate: 9600 (data mode, typical)  
Range: ~5–10 m (typical)  

---

## GSM sim 800
**Description**  
Cellular module used for SMS, calls, and GPRS data (2G). Useful for remote telemetry where Wi‑Fi is not available.

**Specifications**  
Module: SIM800 series (typical)  
Network: 2G GSM/GPRS (850/900/1800/1900 MHz depending variant)  
Supply Voltage: ~3.4–4.4V (typical, requires high peak current)  
Interface: UART AT commands  
SIM: Micro‑SIM (depends on board)  

---

## Ublox NEO 6m GPS
**Description**  
GPS receiver module for obtaining latitude/longitude, speed, and time. Outputs NMEA sentences over serial.

**Specifications**  
Chipset: u‑blox NEO‑6M  
GNSS: GPS (some boards also support SBAS)  
Operating Voltage: 3.3–5V input (board dependent)  
Interface: UART (NMEA)  
Update Rate: 1 Hz default (up to 5 Hz typical)  
Antenna: External patch (typical bundle)  

---

## LCD I2C Soldered
**Description**  
Character LCD (commonly 16x2) with an I2C backpack to reduce wiring. Provides easy text display for Arduino projects.

**Specifications**  
Type: Character LCD (16x2 typical)  
Interface: I2C (via PCF8574 backpack, typical)  
Operating Voltage: 5V (typical)  
I2C Address: 0x27 / 0x3F (common defaults; varies)  
Backlight: Yes (typical)  

---

## OLED display
**Description**  
Small OLED screen for crisp text/graphics. Often used with SSD1306 controller over I2C/SPI.

**Specifications**  
Controller: SSD1306 (typical)  
Resolution: 128x64 (common)  
Interface: I2C (common) or SPI (depends on module)  
Operating Voltage: 3.3–5V (module dependent)  

---

## LED Matrix 8x8
**Description**  
8x8 LED matrix module for displaying symbols and simple animations. Commonly driven by MAX7219 boards.

**Specifications**  
Matrix Size: 8x8  
Driver: MAX7219 (typical module)  
Operating Voltage: 5V (typical)  
Interface: SPI‑like (DIN/CLK/CS)  

---

## Neopixel LED Ring 16
**Description**  
Ring of addressable RGB LEDs (WS2812/NeoPixel) for colorful lighting effects and animations.

**Specifications**  
LED Count: 16  
LED Type: WS2812B (typical)  
Operating Voltage: 5V  
Control: Single‑wire data (NeoPixel protocol)  

---

## Yellow LED 5mm 1000pcs
**Description**  
Bulk 5mm through‑hole yellow LEDs for indicators and DIY electronics.

**Specifications**  
LED Size: 5mm through‑hole  
Forward Voltage (typical): 2.0–2.2V  
Forward Current (typical): 10–20 mA  

---

## White Transparent LED Light Diode 5mm 1000pcs
**Description**  
Bulk 5mm through‑hole white LEDs, commonly used for lighting and indicators.

**Specifications**  
LED Size: 5mm through‑hole  
Forward Voltage (typical): 3.0–3.4V  
Forward Current (typical): 10–20 mA  

---

## Blue LED 5mm 1000pcs
**Description**  
Bulk 5mm through‑hole blue LEDs for indicators and lighting effects.

**Specifications**  
LED Size: 5mm through‑hole  
Forward Voltage (typical): 3.0–3.4V  
Forward Current (typical): 10–20 mA  

---

## Red LED 5mm 1000pcs
**Description**  
Bulk 5mm through‑hole red LEDs for indicators and DIY circuits.

**Specifications**  
LED Size: 5mm through‑hole  
Forward Voltage (typical): 1.8–2.2V  
Forward Current (typical): 10–20 mA  

---

## Buzzer
**Description**  
General buzzer component used for audio alerts. Depending on type, it may be active (self‑driven) or passive (needs PWM).

**Specifications**  
Type: Active/Passive (varies by part)  
Operating Voltage: 3–12V (varies; common 5V)  
Drive: DC (active) / PWM (passive)  

---

## Goli Buzzer Passive Module
**Description**  
Passive buzzer module that produces tones when driven by PWM from a microcontroller.

**Specifications**  
Type: Passive buzzer module  
Operating Voltage: 3.3–5V (typical)  
Control: PWM / square wave  

---

## Ultrasonic Sensor
**Description**  
Distance measurement sensor module (commonly HC‑SR04) that uses ultrasonic pulses to measure range.

**Specifications**  
Type: Ultrasonic ranging module (HC‑SR04 typical)  
Operating Voltage: 5V  
Range (typical): 2 cm – 400 cm  
Interface: Trigger/Echo digital pins  

---

## Waterproof Ultrasonic Obstacle Sensor
**Description**  
Water‑resistant ultrasonic sensor for distance measurement in outdoor or wet environments.

**Specifications**  
Type: Waterproof ultrasonic sensor  
Operating Voltage: 5V (typical)  
Range (typical): 20 cm – 450 cm (varies)  
Interface: Trigger/Echo or UART (depends on module)  

---

## IR Sensor
**Description**  
Infrared reflective sensor for obstacle/line detection and basic proximity sensing (module dependent).

**Specifications**  
Type: IR reflective/proximity sensor module  
Operating Voltage: 3.3–5V (typical)  
Output: Digital (threshold) and/or analog (module dependent)  
Range: Adjustable (typical few cm to ~30 cm)  

---

## IR Sensor Imported 2 set
**Description**  
Pack of IR sensors/modules (commonly used for obstacle or line detection). “2 set” indicates quantity in pack.

**Specifications**  
Operating Voltage: 3.3–5V (typical)  
Output: Digital/Analog (depends on module)  
Adjustment: On‑board potentiometer (typical)  

---

## PIR Sensor
**Description**  
Passive Infrared motion sensor module used to detect human/animal movement.

**Specifications**  
Operating Voltage: 5V (typical modules accept 3.3–5V)  
Output: Digital HIGH/LOW  
Range (typical): 3–7 m (adjustable)  
Delay/Trigger: Adjustable (module dependent)  

---

## LM35 Sensor
**Description**  
Analog temperature sensor with output voltage proportional to temperature, easy to read using ADC.

**Specifications**  
Sensor: LM35 (typical)  
Output: 10 mV/°C (typical)  
Operating Voltage: 4–30V (sensor), module may vary  
Temperature Range: 0–100°C (module typical; sensor can vary)  

---

## BMP180/280 Pressure Sensor
**Description**  
Barometric pressure sensor module used for altitude estimation and weather monitoring (BMP180 or BMP280 variant).

**Specifications**  
Sensor: BMP180 / BMP280 (varies)  
Interface: I2C (typical), some support SPI (BMP280)  
Operating Voltage: 3.3V (some breakout boards accept 5V input)  
Pressure Range (typical): 300–1100 hPa  

---

## YF-S201 Water Flow Sensor 1/2 inch
**Description**  
Hall‑effect water flow sensor that outputs pulses proportional to flow rate, used in metering and automation.

**Specifications**  
Model: YF‑S201 (typical)  
Thread Size: 1/2 inch  
Operating Voltage: 5–18V (typical)  
Output: Pulse frequency proportional to flow  
Flow Range (typical): 1–30 L/min  

---

## Soil Moisture Sensor
**Description**  
Soil moisture sensing module used for irrigation automation. May be resistive or capacitive depending on model.

**Specifications**  
Type: Resistive/Capacitive (varies)  
Operating Voltage: 3.3–5V (typical)  
Output: Analog (common) + Digital threshold (module dependent)  

---

## Soil Sensor
**Description**  
General soil sensor module used to detect soil moisture level for plant/irrigation projects.

**Specifications**  
Operating Voltage: 3.3–5V (typical)  
Output: Analog/Digital (module dependent)  

---

## (Remaining items)
The sections below complete the catalog in the same format.

---

## USB Cable Short A to B
**Description**  
USB A to B cable (short length) used for powering/programming boards and connecting USB‑B devices.

**Specifications**  
Connector A: USB Type‑A  
Connector B: USB Type‑B  
Use: Data + Power  
Length: Short (varies by batch)  

---

## Servo Motor 90 G
**Description**  
Compact hobby servo motor for robotics and small mechanisms. Controlled via PWM signal.

**Specifications**  
Type: Hobby servo  
Control: PWM (50 Hz typical)  
Operating Voltage: 4.8–6V (typical)  
Rotation: ~180° (typical)  

---

## Jumper wire M-M (40 Nos)
**Description**  
Pack of male‑to‑male jumper wires for breadboard/prototyping connections.

**Specifications**  
Type: Dupont jumper wires  
Ends: Male–Male  
Quantity: 40  
Pitch: 2.54 mm (typical)  

---

## Jumper wire M-F (40 Nos)
**Description**  
Pack of male‑to‑female jumper wires for connecting modules to breadboards/headers.

**Specifications**  
Type: Dupont jumper wires  
Ends: Male–Female  
Quantity: 40  
Pitch: 2.54 mm (typical)  

---

## Jumper wire F-F (40 Nos)
**Description**  
Pack of female‑to‑female jumper wires for wiring between pin headers.

**Specifications**  
Type: Dupont jumper wires  
Ends: Female–Female  
Quantity: 40  
Pitch: 2.54 mm (typical)  

---

## Push Button Big 5
**Description**  
Large push button switch used for user input in DIY projects.

**Specifications**  
Type: Momentary push button  
Operating Voltage: Low‑voltage signaling (typical)  
Mounting: Panel/PCB (depends on model)  

---

## TTP223B Capacitive Touch
**Description**  
Capacitive touch sensor module used as a touch button replacement for mechanical switches.

**Specifications**  
Controller: TTP223B  
Operating Voltage: 2–5.5V (typical)  
Output: Digital (HIGH/LOW)  
Mode: Toggle/Momentary (module dependent)  

---

## Breadboard 400 Pin
**Description**  
Solderless breadboard for quick prototyping without soldering.

**Specifications**  
Tie Points: 400  
Pitch: 2.54 mm  
Power Rails: Typically 2 (varies)  

---

## BO motor 60 RPM + chassis
**Description**  
Robotics kit combining BO gear motors with a chassis for building small mobile robots.

**Specifications**  
Motor Type: BO gear motor  
Speed: ~60 RPM (typical)  
Operating Voltage: 3–12V (motor dependent)  
Includes: Chassis + motors (kit dependent)  

---

## L298N Motor Driver
**Description**  
Dual H‑bridge motor driver module to control DC motors/stepper motors from microcontrollers.

**Specifications**  
Driver IC: L298N  
Channels: 2 (dual H‑bridge)  
Motor Supply: Up to ~46V (IC), modules commonly used at 5–35V  
Logic Voltage: 5V (typical)  
Current: Up to ~2A peak per channel (with heatsinking; practical lower)  

---

## Caster Wheel
**Description**  
Free‑rolling caster wheel used as a third support wheel in robot chassis builds.

**Specifications**  
Type: Ball/roller caster (varies)  
Mounting: Bracket or plate (varies)  

---

## GY-521 gyro+accelectro
**Description**  
IMU module (commonly MPU‑6050) combining 3‑axis gyroscope + 3‑axis accelerometer for motion sensing.

**Specifications**  
Sensor: MPU‑6050 (typical GY‑521)  
Interface: I2C  
Operating Voltage: 3.3–5V (breakout dependent)  
Gyro: 3‑axis  
Accelerometer: 3‑axis  

---

## force pressure sensor
**Description**  
Force/pressure sensing resistor (FSR) that changes resistance with applied force.

**Specifications**  
Type: Force Sensitive Resistor (FSR)  
Output: Analog (voltage divider)  
Operating Voltage: Depends on circuit (typical 3.3–5V)  

---

## Color Sensor Module
**Description**  
Color detection module used to sense RGB color and light intensity (common IC: TCS3200/TCS34725 depending module).

**Specifications**  
Sensor IC: Varies (TCS3200/TCS34725 common)  
Operating Voltage: 3.3–5V (module dependent)  
Interface: Digital frequency output (TCS3200) / I2C (TCS34725)  

---

## flex sensor
**Description**  
Bend (flex) sensor whose resistance changes as it is bent, used for gesture and wearable projects.

**Specifications**  
Type: Resistive flex sensor  
Output: Analog (voltage divider)  
Operating Voltage: Depends on circuit (typical 3.3–5V)  

---

## XH-W1219 Temp Controller
**Description**  
Temperature controller module with sensor input and relay output to control heating/cooling.

**Specifications**  
Module: XH‑W1219 (typical)  
Supply Voltage: 12V (common variant)  
Output: Relay (switching load)  
Sensor: NTC thermistor (typical)  

---

## MPU 6050
**Description**  
6‑axis IMU sensor (accelerometer + gyroscope) used for motion tracking and stabilization.

**Specifications**  
Sensor: MPU‑6050  
Interface: I2C  
Operating Voltage: 3.3V (chip), breakout often supports 3.3–5V  
Axes: 3‑axis accel + 3‑axis gyro  

---

## Heart Pulse Rate Sensor
**Description**  
Optical pulse sensor module used to measure heart rate by detecting blood flow changes.

**Specifications**  
Type: Optical pulse sensor  
Operating Voltage: 3.3–5V (module dependent)  
Output: Analog (typical)  

---

## DS3231 RTC Module
**Description**  
High accuracy real‑time clock module used to keep time even when power is removed (battery backup).

**Specifications**  
RTC IC: DS3231  
Interface: I2C  
Operating Voltage: 3.3–5V (module dependent)  
Backup Battery: CR2032 (typical)  

---

## load cell weight sensor
**Description**  
Load cell sensor used with an amplifier (often HX711) to measure weight/force.

**Specifications**  
Type: Strain gauge load cell  
Output: mV/V bridge output (requires amplifier)  
Capacity: Varies (commonly 1–50 kg depending model)  

---

## float sensor
**Description**  
Float switch sensor used to detect liquid level in tanks.

**Specifications**  
Type: Magnetic reed float switch (typical)  
Output: Digital ON/OFF  
Mounting: Vertical/Horizontal (depends on model)  

---

## Gas Sensor MQ3
**Description**  
Gas/alcohol sensor module used to detect alcohol vapors (MQ‑3).

**Specifications**  
Sensor: MQ‑3  
Operating Voltage: 5V (heater)  
Output: Analog + Digital threshold (module dependent)  

---

## solar panel
**Description**  
Small solar panel for powering low‑power electronics or charging batteries via a regulator.

**Specifications**  
Type: Solar panel  
Voltage/Current: Varies by panel size/model  

---

## GY-45 MMA8452
**Description**  
3‑axis accelerometer module based on MMA8452Q (commonly marketed as GY‑45).

**Specifications**  
Sensor: MMA8452Q (typical)  
Interface: I2C  
Operating Voltage: 3.3V (some breakouts accept 5V input)  
Axes: 3‑axis accelerometer  

---

## Gas Sensor MQ135
**Description**  
Air quality sensor used to detect gases like NH3, NOx, alcohol, benzene, smoke, CO2 trend (MQ‑135).

**Specifications**  
Sensor: MQ‑135  
Operating Voltage: 5V (heater)  
Output: Analog + Digital threshold (module dependent)  

---

## Smoke Sensor MQ2
**Description**  
Gas/smoke sensor used to detect LPG, smoke, and combustible gases (MQ‑2).

**Specifications**  
Sensor: MQ‑2  
Operating Voltage: 5V (heater)  
Output: Analog + Digital threshold (module dependent)  

---

## TTP229 Capacitive Keypad
**Description**  
Capacitive touch keypad controller module that reads multiple touch keys using a single interface.

**Specifications**  
Controller: TTP229 (typical)  
Keys: Up to 16 (module dependent)  
Operating Voltage: 2–5.5V (typical)  
Interface: Serial/I2C‑like (module dependent)  

---

## Multi Servo Tester
**Description**  
Tester tool to drive and test servo motors without a microcontroller.

**Specifications**  
Use: Servo testing/control  
Channels: 1–3 (varies by unit)  
Supply Voltage: 4.8–6V (typical)  

---

## RC522 RFID Module
**Description**  
RFID reader/writer module used for reading MIFARE 13.56 MHz cards and tags.

**Specifications**  
IC: MFRC522  
Frequency: 13.56 MHz  
Interface: SPI (typical)  
Operating Voltage: 3.3V (not 5V tolerant on logic)  

---

## Label Printing
**Description**  
General service/product entry for label printing (shop/internal use).

**Specifications**  
Type: Service item  

---

## Relay Module 5V 2 Channel
**Description**  
2‑channel relay module used to switch AC/DC loads using microcontroller signals.

**Specifications**  
Relay Channels: 2  
Relay Coil Voltage: 5V  
Input: Logic trigger (module dependent)  
Contacts: Typically 10A rated (varies by relay)  

---

## IR Remote with sensor
**Description**  
IR remote kit including a handheld remote and an IR receiver module for remote control projects.

**Specifications**  
Carrier Frequency: 38 kHz (typical)  
Operating Voltage: 3.3–5V (receiver module)  
Output: Digital decode (via library)  

---

## Sound Detector
**Description**  
Microphone sound sensor module used to detect sound level or clap events.

**Specifications**  
Sensor: Electret mic + amplifier (typical)  
Operating Voltage: 3.3–5V  
Output: Analog and/or Digital threshold (module dependent)  

---

## Humidity Sensor
**Description**  
Humidity/temperature sensor module (often DHT11/DHT22 depending listing) for environmental monitoring.

**Specifications**  
Sensor: DHT11/DHT22 (varies)  
Operating Voltage: 3.3–5V  
Output: Digital (single‑wire protocol)  

---

## Rotary Encoder
**Description**  
Rotary encoder module used for user input (knob) with rotation pulses and often push button.

**Specifications**  
Type: Incremental rotary encoder  
Outputs: A/B quadrature + push button (typical module)  
Operating Voltage: 3.3–5V  

---

## KY-025 Reed Switch Module
**Description**  
Reed switch sensor module that detects magnetic field presence.

**Specifications**  
Type: Reed switch module  
Operating Voltage: 3.3–5V  
Output: Digital  

---

## 4 Digit Display 7 Segment
**Description**  
4‑digit seven‑segment display module used to show numbers; commonly driven by TM1637.

**Specifications**  
Digits: 4  
Driver: TM1637 (typical)  
Operating Voltage: 3.3–5V  
Interface: CLK/DIO (TM1637 two‑wire)  

---

## Rain Water Sensor
**Description**  
Rain/water detection sensor module used to detect raindrops/wetness on a plate.

**Specifications**  
Operating Voltage: 3.3–5V (typical)  
Output: Analog + Digital threshold (module dependent)  
Includes: Sensor plate + comparator board (typical)  

---

## Metal Touch
**Description**  
Metal touch sensor module that detects touch on a metal pad/surface (capacitive).

**Specifications**  
Type: Touch sensor module  
Operating Voltage: 3.3–5V (typical)  
Output: Digital  

---

## Membrane Keypad
**Description**  
Membrane keypad used for matrix key input (commonly 3x4 or 4x4).

**Specifications**  
Type: Matrix keypad  
Keys: 12 (3x4) / 16 (4x4) (varies)  
Interface: Matrix rows/columns  

---

## Micro SD Card Reader
**Description**  
MicroSD card module used for data logging and file storage with microcontrollers.

**Specifications**  
Card Type: microSD  
Interface: SPI (typical)  
Operating Voltage: 3.3V logic (some modules accept 5V input)  

---

## Vibration Sensor
**Description**  
Vibration/shock sensor module used to detect movement or tapping.

**Specifications**  
Type: Vibration switch sensor (varies)  
Operating Voltage: 3.3–5V  
Output: Digital (typical module)  

---

## Tilt Sensor
**Description**  
Tilt switch sensor used to detect orientation change.

**Specifications**  
Type: Ball tilt switch (typical)  
Output: Digital ON/OFF  
Operating Voltage: 3.3–5V (module dependent)  

---

## Pump 5V
**Description**  
Small 5V DC pump used for water/air pumping in hobby projects.

**Specifications**  
Type: DC pump  
Operating Voltage: 5V  
Current: Varies by pump model  

---

## Relay Module 5V Single Channel
**Description**  
Single‑channel relay module used to switch loads from a microcontroller signal.

**Specifications**  
Relay Channels: 1  
Relay Coil Voltage: 5V  
Contacts: Typically 10A rated (varies)  

---

## Joystick
**Description**  
2‑axis analog joystick module (like PS2 thumbstick) with push button, used for control input.

**Specifications**  
Axes: X/Y analog  
Button: Integrated push switch  
Operating Voltage: 3.3–5V  

---

## Traffic LED Module
**Description**  
Traffic light LED module with red/yellow/green LEDs for learning signals and sequencing.

**Specifications**  
LEDs: Red + Yellow + Green  
Operating Voltage: 3.3–5V (with resistors on module, typical)  

---

## Light Dependent Resistor
**Description**  
LDR (photoresistor) that changes resistance with light level, used for light sensing.

**Specifications**  
Type: Photoresistor (LDR)  
Output: Analog (via voltage divider)  
Operating Voltage: Depends on circuit (typical 3.3–5V)  

---

## NRF Module
**Description**  
nRF24L01 wireless transceiver module used for 2.4 GHz short‑range communication between microcontrollers.

**Specifications**  
IC: nRF24L01+ (typical)  
Frequency: 2.4 GHz ISM  
Operating Voltage: 3.3V (not 5V tolerant)  
Interface: SPI  

---

## Flame Sensor Module
**Description**  
Flame detection module sensitive to IR light from flame sources, used in safety projects.

**Specifications**  
Operating Voltage: 3.3–5V  
Output: Analog + Digital threshold (module dependent)  
Detection: IR flame spectrum (typical)  

---

## Magnetic Hall Effect Sensor
**Description**  
Hall effect sensor module used to detect magnetic fields (position/rotation sensing).

**Specifications**  
Type: Hall sensor module  
Operating Voltage: 3.3–5V  
Output: Digital (some provide analog)  

---

## Laser Diode
**Description**  
Laser diode module used for alignment/pointing projects and basic optical experiments.

**Specifications**  
Operating Voltage: 3–5V (module dependent)  
Wavelength: Varies (commonly 650 nm red)  

---

## Water Level Sensor Module
**Description**  
Water level detection sensor board used to detect presence/level of water via conductive traces.

**Specifications**  
Operating Voltage: 3.3–5V  
Output: Analog (typical)  

---

## IR TCRT5000 Line Detection
**Description**  
Line tracking sensor module using TCRT5000 reflective IR sensor; common in robot line followers.

**Specifications**  
Sensor: TCRT5000  
Operating Voltage: 3.3–5V  
Output: Digital (threshold) and/or Analog (module dependent)  

---

## Solder Iron
**Description**  
Soldering iron used for assembling and repairing electronics.

**Specifications**  
Type: Soldering iron  
Power: Varies (commonly 25–60W)  
Supply: AC mains (typical)  

---

## Solder Flux
**Description**  
Flux improves solder flow and helps produce clean solder joints.

**Specifications**  
Type: Soldering flux  
Form: Paste/Liquid (varies)  

---

## Solder Wire
**Description**  
Solder wire used to make electrical/mechanical joints in electronics.

**Specifications**  
Alloy: Sn/Pb or Lead‑free (varies)  
Diameter: Varies (0.6–1.0 mm common)  

---

## Solder Stand
**Description**  
Stand/holder for safely resting a soldering iron when not in use.

**Specifications**  
Includes: Stand + sponge/cleaner (varies)  

---

## Automatic Wire Stripper
**Description**  
Tool to strip insulation from wires quickly and consistently.

**Specifications**  
Type: Automatic wire stripper  
Wire Range: Varies by tool model  

---

## Plier
**Description**  
General plier tool used for gripping and cutting in workshop tasks.

**Specifications**  
Type: Hand tool plier  
Size: Varies  

---

## Continuity Tester
**Description**  
Tool used to check electrical continuity and quick circuit troubleshooting.

**Specifications**  
Function: Continuity test  
Power: Battery (varies)  

---

## Motor 150 RPM
**Description**  
DC geared motor commonly used in robotics for driving wheels and mechanisms.

**Specifications**  
Type: DC geared motor  
Speed: ~150 RPM (typical)  
Operating Voltage: 3–12V (varies)  

---

## Wheels 7*4
**Description**  
Wheel set used for robot vehicles; size indicates approximate dimensions.

**Specifications**  
Size: 7x4 (as listed)  
Use: Robotics chassis/wheels  

---

## Adaptor 12 2 Amp
**Description**  
12V DC power adapter used to power controllers, motors, and modules.

**Specifications**  
Output Voltage: 12V DC  
Current Rating: 2A  
Input: AC mains (typical 100–240V)  

---

## BO Gear Motor Wheels
**Description**  
Wheel set designed to fit BO gear motors for robotics builds.

**Specifications**  
Compatibility: BO gear motor shaft (typical)  
Quantity: Pair/Set (varies)  

---

## Speaker
**Description**  
Small speaker component for audio output in projects.

**Specifications**  
Type: Mini speaker  
Impedance: 4–8 Ω (typical)  
Power Rating: Varies (0.25–1W common)  

---

## 74HC00N IC
**Description**  
Quad 2‑input NAND gate IC used in digital logic circuits.

**Specifications**  
IC: 74HC00  
Logic: CMOS high‑speed  
Gates: 4 NAND gates  
Supply Voltage: 2–6V (HC family typical)  
Package: DIP (typical “N”)  

---

## Reed Sensor
**Description**  
Reed switch sensor used to detect magnets (door sensors, rotation detection).

**Specifications**  
Type: Reed switch  
Output: Digital ON/OFF  

---

## Transistor Kit (BC557×2, BC547×2)
**Description**  
Small transistor kit containing common PNP/NPN transistors used for switching and amplification.

**Specifications**  
Includes: BC547 (NPN) + BC557 (PNP)  
Quantity: As listed (typical 2 each)  
Package: TO‑92 (typical)  

---

## LDR Module
**Description**  
Light sensor module combining LDR and comparator to provide analog/digital outputs.

**Specifications**  
Sensor: LDR + comparator (typical LM393)  
Operating Voltage: 3.3–5V  
Output: Analog + Digital threshold  

---

## Rain & Drop Sensor
**Description**  
Rain/drop detection kit with sensor plate and interface board for wetness detection.

**Specifications**  
Operating Voltage: 3.3–5V  
Output: Analog + Digital threshold  
Includes: Plate + module (typical)  

---

## Toy Motor
**Description**  
Small DC motor used in toy and hobby mechanisms.

**Specifications**  
Type: DC brushed motor  
Operating Voltage: 3–6V (typical)  

---

## 74HC595 IC
**Description**  
8‑bit shift register with output latch used to expand outputs using SPI‑like signals.

**Specifications**  
IC: 74HC595  
Outputs: 8  
Interface: Serial in, parallel out  
Supply Voltage: 2–6V (HC family typical)  
Package: DIP (typical)  

---

## IC 4071
**Description**  
Quad 2‑input OR gate IC from 4000‑series CMOS family.

**Specifications**  
IC: CD4071  
Gates: 4 OR gates  
Supply Voltage: 3–15V (typical 4000 series)  
Package: DIP (typical)  

---

## IN4007 Diode
**Description**  
General purpose rectifier diode commonly used for reverse‑polarity protection and flyback suppression.

**Specifications**  
Type: 1N4007 rectifier diode  
Max Reverse Voltage: 1000V (typical)  
Forward Current: 1A (typical)  

---

## LM358 IC
**Description**  
Dual operational amplifier IC used for analog amplification, filtering, and sensor conditioning.

**Specifications**  
IC: LM358  
Op‑amps: Dual  
Supply Voltage: 3–32V (single supply typical)  
Package: DIP (typical)  

---

## IC 555
**Description**  
555 timer IC used for timing, pulse generation, and oscillators.

**Specifications**  
IC: NE555/LM555 (varies)  
Supply Voltage: 4.5–16V (typical)  
Modes: Astable / Monostable / Bistable  

---

## Breadboard 400 pin
**Description**  
Solderless breadboard (400 tie points) used for prototyping circuits quickly.

**Specifications**  
Tie Points: 400  
Pitch: 2.54 mm  

---

## Big Push Button Switch With Cap
**Description**  
Large push button switch with cap for panel mounting and user input.

**Specifications**  
Type: Momentary push button  
Mounting: Panel mount (typical)  

---

## Black Robot Metal Chassis - 4 Wheel ( 4WD ) 4 motors Robotics DIY Kit
**Description**  
4‑wheel drive robot chassis kit with motors and mounting plates for building a DIY robot car.

**Specifications**  
Drive: 4WD  
Includes: Chassis plates + 4 motors + wheels (kit dependent)  
Supply: Motor voltage depends on motor type (typical 3–12V)  

