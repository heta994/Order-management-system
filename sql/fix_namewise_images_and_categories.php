<?php
require_once __DIR__ . '/../includes/db.php';

// Ensure categories exist (by name) and return id
function get_category_id(mysqli $conn, string $name): ?int {
    $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ? LIMIT 1");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) return (int)$row['id'];
    return null;
}

$catSensors = get_category_id($conn, "Sensors & environmental");
$catModules = get_category_id($conn, "Prototyping, ICs & modules");

// Name-wise fixes (only where wrong)
$fixes = [
    [
        'name' => 'Soil Sensor',
        'image' => 'images/products/soil-moisture-sensor.webp',
        'category_id' => $catSensors,
    ],
    [
        'name' => 'Soil Moisture Sensor',
        'image' => 'images/products/soil-moisture-sensor.webp',
        'category_id' => $catSensors,
    ],
    [
        'name' => 'BMP180/280 Pressure Sensor',
        'image' => 'images/products/pressure-sensor.webp',
        'category_id' => $catSensors,
    ],
    [
        'name' => 'BMP180/280 Pressure Sensor',
        'image' => 'images/products/pressure-sensor.webp',
        'category_id' => $catSensors,
    ],
    [
        'name' => 'Relay Module 5V Single Channel',
        'image' => 'images/products/5v-1-channel-relay-module.jpg',
        'category_id' => $catModules,
    ],
];

$updated = 0;
foreach ($fixes as $f) {
    $name = $f['name'];
    $img = $f['image'];
    $catId = $f['category_id'];

    $imagesJson = '[\"' . $conn->real_escape_string($img) . '\"]';

    if ($catId) {
        $stmt = $conn->prepare("UPDATE products SET images = ?, category_id = ? WHERE name = ?");
        $stmt->bind_param("sis", $imagesJson, $catId, $name);
    } else {
        $stmt = $conn->prepare("UPDATE products SET images = ? WHERE name = ?");
        $stmt->bind_param("ss", $imagesJson, $name);
    }
    $stmt->execute();
    $updated += $stmt->affected_rows;
}

echo "OK: updated rows = " . $updated;

