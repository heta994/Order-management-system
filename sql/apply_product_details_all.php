<?php
require_once __DIR__ . '/../includes/db.php';

$sqlFile = __DIR__ . '/apply_product_details_all.sql';
if (!file_exists($sqlFile)) {
    http_response_code(500);
    echo "Missing file: apply_product_details_all.sql";
    exit;
}

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    http_response_code(500);
    echo "Failed to read apply_product_details_all.sql";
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

echo "OK: applied descriptions/specs for all products";

