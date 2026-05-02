<?php
require_once 'includes/db.php';

$conn->query("ALTER TABLE orders DROP FOREIGN KEY fk_orders_user");
if ($conn->query("ALTER TABLE orders MODIFY user_id INT(11) DEFAULT NULL")) {
    echo "user_id fixed!\n";
} else {
    echo "Error: " . $conn->error;
}
?>
