<?php
// cart_action.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action === 'add') {
    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $price = (float)$_POST['price'];
    $image = $_POST['image'];
    $max = (int)$_POST['max'];

    if (isset($_SESSION['cart'][$id])) {
        if ($_SESSION['cart'][$id]['qty'] < $max) {
            $_SESSION['cart'][$id]['qty']++;
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Cannot add more than available stock']);
        }
    } else {
        if ($max > 0) {
            $_SESSION['cart'][$id] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'qty' => 1,
                'max' => $max
            ];
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Out of stock']);
        }
    }
    exit;
}

if ($action === 'update') {
    $id = (int)$_POST['id'];
    $qty = (int)$_POST['qty'];

    if (isset($_SESSION['cart'][$id])) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
            echo json_encode(['success' => true]);
        } elseif ($qty <= $_SESSION['cart'][$id]['max']) {
            $_SESSION['cart'][$id]['qty'] = $qty;
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Requested quantity exceeds stock']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Item not found']);
    }
    exit;
}

if ($action === 'remove') {
    $id = (int)$_POST['id'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'get') {
    $items = [];
    $total_price = 0;
    $total_items = 0;

    foreach ($_SESSION['cart'] as $item) {
        $items[] = $item;
        $total_price += $item['price'] * $item['qty'];
        $total_items += $item['qty'];
    }

    echo json_encode([
        'items' => $items,
        'total_price' => $total_price,
        'total_items' => $total_items
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
?>
