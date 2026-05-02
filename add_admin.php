<?php
$conn = new mysqli('localhost', 'root', '', 'tinkerstore');
$conn->query("INSERT IGNORE INTO admin (username, password) VALUES ('admin@integratexai.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')");
echo "Done";
?>
