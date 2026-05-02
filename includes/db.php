<?php
// includes/db.php

// 127.0.0.1 avoids Windows resolving "localhost" to IPv6 ::1 when MySQL only listens on IPv4
$host = '127.0.0.1';
$db_user = 'root';
$db_pass = ''; // Default XAMPP password is empty
$db_name = 'cms';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?>
