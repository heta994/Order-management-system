<?php
require_once 'includes/db.php';

$queries = [
    // Rename stock to stock_quantity if it exists
    "ALTER TABLE products CHANGE stock stock_quantity INT(11) NOT NULL DEFAULT 0",
    
    // Add missing columns if they don't exist
    "ALTER TABLE products ADD details TEXT DEFAULT NULL",
    "ALTER TABLE products ADD gst_percent DECIMAL(5,2) NOT NULL DEFAULT 18.00",
    "ALTER TABLE products ADD hsn_code VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE products ADD images TEXT DEFAULT NULL",
    "ALTER TABLE products ADD status ENUM('active','inactive') NOT NULL DEFAULT 'active'"
];

foreach ($queries as $q) {
    if (!$conn->query($q)) {
        echo "Error on: $q -> " . $conn->error . "\n";
    } else {
        echo "Success: $q\n";
    }
}
echo "Schema fix finished.\n";
?>
