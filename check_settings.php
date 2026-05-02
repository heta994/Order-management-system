<?php
require_once 'includes/db.php';
$r = $conn->query("SELECT * FROM settings");
print_r($r->fetch_assoc());
?>
