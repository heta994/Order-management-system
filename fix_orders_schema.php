<?php
require_once 'includes/db.php';

$queries = [
    "ALTER TABLE orders ADD invoice_no VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE orders ADD customer_name VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE orders ADD customer_phone VARCHAR(20) DEFAULT NULL",
    "ALTER TABLE orders ADD customer_address TEXT DEFAULT NULL",
    "ALTER TABLE orders ADD customer_state VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE orders ADD subtotal DECIMAL(10,2) DEFAULT 0",
    "ALTER TABLE orders ADD cgst_total DECIMAL(10,2) DEFAULT 0",
    "ALTER TABLE orders ADD sgst_total DECIMAL(10,2) DEFAULT 0",
    "ALTER TABLE orders ADD igst_total DECIMAL(10,2) DEFAULT 0",
    "ALTER TABLE orders ADD gst_total DECIMAL(10,2) DEFAULT 0",
    "ALTER TABLE orders ADD final_amount DECIMAL(10,2) DEFAULT 0",
    "ALTER TABLE orders ADD transaction_id VARCHAR(100) DEFAULT NULL",
    
    "ALTER TABLE order_items ADD product_name VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE order_items ADD gst_percent DECIMAL(5,2) DEFAULT 0",
    "ALTER TABLE order_items ADD gst_amount DECIMAL(10,2) DEFAULT 0",
    "ALTER TABLE order_items ADD total_price DECIMAL(10,2) DEFAULT 0"
];

foreach ($queries as $q) {
    if (!$conn->query($q)) {
        echo "Error on: $q -> " . $conn->error . "\n";
    } else {
        echo "Success: $q\n";
    }
}
echo "Orders schema fix finished.\n";
?>
