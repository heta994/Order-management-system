<?php
require_once 'includes/db.php';
$sql = file_get_contents('import_products.sql');
$conn->multi_query($sql);
do {
    if ($result = $conn->store_result()) {
        $result->free();
    }
} while ($conn->more_results() && $conn->next_result());

if ($conn->error) {
    echo "Error: " . $conn->error;
} else {
    echo "Import Successful!";
}
?>
