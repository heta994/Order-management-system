<?php
$dir = "c:\\xampp\\htdocs\\Order management system\\assets\\images";
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}
// 1x1 transparent PNG
$base64 = "iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=";
file_put_contents("$dir\\placeholder.png", base64_decode($base64));
echo "Created placeholder.png";
?>
