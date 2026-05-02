<?php
require_once __DIR__ . '/../includes/db.php';

$sqlFile = __DIR__ . '/fix_specific_product_images.sql';
if (!file_exists($sqlFile)) {
    http_response_code(500);
    echo "Missing file: fix_specific_product_images.sql";
    exit;
}

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    http_response_code(500);
    echo "Failed to read fix_specific_product_images.sql";
    exit;
}

if (!$conn->multi_query($sql)) {
    http_response_code(500);
    echo "Error: " . $conn->error;
    exit;
}

do {
    if ($result = $conn->store_result()) {
        $result->free();
    }
} while ($conn->more_results() && $conn->next_result());

if ($conn->error) {
    http_response_code(500);
    echo "Error: " . $conn->error;
    exit;
}

echo "OK: fixed product images";

