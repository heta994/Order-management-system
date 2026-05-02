<?php
require_once 'includes/db.php';
$result = $conn->query("SHOW COLUMNS FROM products");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
?>
