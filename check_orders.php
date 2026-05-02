<?php
require_once 'includes/db.php';
$result = $conn->query("SHOW COLUMNS FROM orders");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " | " . $row['Null'] . " | " . $row['Default'] . "\n";
}
?>
