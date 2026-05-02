<?php
require_once 'includes/db.php';
$result = $conn->query("SELECT id, name FROM categories");
while ($row = $result->fetch_assoc()) {
    echo $row['id'] . " - " . $row['name'] . "\n";
}
?>
