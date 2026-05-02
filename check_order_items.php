<?php
require_once 'includes/db.php';
$result = $conn->query("SHOW COLUMNS FROM order_items");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}
?>
