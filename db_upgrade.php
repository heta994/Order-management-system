<?php
require_once 'includes/db.php';

$queries = [
    "ALTER TABLE products 
     ADD component_type VARCHAR(50) DEFAULT NULL,
     ADD value VARCHAR(50) DEFAULT NULL,
     ADD unit VARCHAR(20) DEFAULT NULL,
     ADD tolerance VARCHAR(20) DEFAULT NULL,
     ADD voltage_rating VARCHAR(20) DEFAULT NULL,
     ADD current_rating VARCHAR(20) DEFAULT NULL,
     ADD package_type VARCHAR(50) DEFAULT NULL;",
     
    "DELETE FROM categories;",
    
    "INSERT INTO categories (name) VALUES 
     ('Boards & microcontrollers'),
     ('Displays, LEDs & audio'),
     ('Sensors & environmental'),
     ('Motors, wheels & robotics'),
     ('Power supplies & wireless'),
     ('Prototyping, ICs & modules'),
     ('Tools & workshop');"
];

foreach ($queries as $q) {
    if (!$conn->query($q)) {
        echo "Error: " . $conn->error . "\n";
    } else {
        echo "Success\n";
    }
}
echo "Upgrade finished.";
?>
