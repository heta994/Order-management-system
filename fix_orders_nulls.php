<?php
require_once 'includes/db.php';

$queries = [
    "ALTER TABLE orders MODIFY user_id INT(11) DEFAULT NULL",
    "ALTER TABLE orders MODIFY total_amount DECIMAL(10,2) DEFAULT NULL",
    "ALTER TABLE orders MODIFY ship_name VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE orders MODIFY ship_phone VARCHAR(20) DEFAULT NULL",
    "ALTER TABLE orders MODIFY ship_address1 TEXT DEFAULT NULL",
    "ALTER TABLE orders MODIFY ship_city VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE orders MODIFY ship_state VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE orders MODIFY ship_pincode VARCHAR(20) DEFAULT NULL"
];

foreach ($queries as $q) {
    if (!$conn->query($q)) {
        echo "Error on: $q -> " . $conn->error . "\n";
    } else {
        echo "Success: $q\n";
    }
}
echo "Orders strict constraints fixed.\n";
?>
