<?php
// generate_bill.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    redirect('index.php');
}

$customer_name = sanitize_input($_POST['customer_name']);
$customer_phone = sanitize_input($_POST['customer_phone']);
$customer_address = sanitize_input($_POST['customer_address']);
$customer_city = sanitize_input($_POST['customer_city'] ?? '');
$customer_state = '';
$payment_method = sanitize_input($_POST['payment_method']);
$transaction_id = isset($_POST['transaction_id']) ? sanitize_input($_POST['transaction_id']) : null;

if ($payment_method !== 'Online') {
    $transaction_id = null; // Clear if not online
}

// Prepare order data
$subtotal = 0;
$total_gst = 0;

$product_ids = array_keys($_SESSION['cart']);
$ids_string = implode(',', array_map('intval', $product_ids));
$stmt = $conn->query("SELECT id, name, gst_percent, stock_quantity FROM products WHERE id IN ($ids_string)");

$db_products = [];
while ($row = $stmt->fetch_assoc()) {
    $db_products[$row['id']] = $row;
}

$order_items_data = [];

// Validate stock and calculate
foreach ($_SESSION['cart'] as $id => $item) {
    if (!isset($db_products[$id])) continue; // Product deleted?
    
    $db_product = $db_products[$id];
    $qty = $item['qty'];
    
    if ($qty > $db_product['stock_quantity']) {
        die("Error: Product '{$db_product['name']}' only has {$db_product['stock_quantity']} in stock.");
    }

    $item_price = $item['price'];
    $gst_percent = (float)$db_product['gst_percent'];
    
    $item_total = $item_price * $qty;
    $gst_amount = calculate_gst($item_total, $gst_percent);
    
    $subtotal += $item_total;
    $total_gst += $gst_amount;
    
    $order_items_data[] = [
        'product_id' => $id,
        'product_name' => $db_product['name'],
        'quantity' => $qty,
        'price' => $item_price,
        'gst_percent' => $gst_percent,
        'gst_amount' => $gst_amount,
        'total_price' => $item_total + $gst_amount
    ];
}

$final_amount = $subtotal + $total_gst;

// GST Split Logic
$cgst_total = 0;
$sgst_total = 0;
$igst_total = 0;

// Billing state not collected: split GST as CGST + SGST (same as intra-state).
$cgst_total = $total_gst / 2;
$sgst_total = $total_gst / 2;
$igst_total = 0;

$invoice_no = 'INV-' . strtoupper(uniqid()) . '-' . time();

// Begin Transaction
$conn->begin_transaction();

try {
    // Insert Order
    $stmt = $conn->prepare("INSERT INTO orders (invoice_no, customer_name, customer_phone, customer_address, customer_city, customer_state, subtotal, cgst_total, sgst_total, igst_total, gst_total, final_amount, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Completed')");
    $stmt->bind_param("ssssssddddddss", $invoice_no, $customer_name, $customer_phone, $customer_address, $customer_city, $customer_state, $subtotal, $cgst_total, $sgst_total, $igst_total, $total_gst, $final_amount, $payment_method, $transaction_id);
    $stmt->execute();
    
    $order_id = $conn->insert_id;

    // Insert Items and Update Stock
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, gst_percent, gst_amount, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt_stock = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");

    foreach ($order_items_data as $data) {
        // Insert item
        $stmt_item->bind_param("iisidddd", $order_id, $data['product_id'], $data['product_name'], $data['quantity'], $data['price'], $data['gst_percent'], $data['gst_amount'], $data['total_price']);
        $stmt_item->execute();
        
        // Update stock
        $stmt_stock->bind_param("ii", $data['quantity'], $data['product_id']);
        $stmt_stock->execute();
    }

    $conn->commit();

    require_once __DIR__ . '/includes/whatsapp_cloud_api.php';
    $name_plain = strip_tags(trim((string) ($_POST['customer_name'] ?? '')));
    $phone_plain = trim((string) ($_POST['customer_phone'] ?? ''));
    $wa_res = whatsapp_send_order_confirmation_automated($name_plain, $phone_plain, $invoice_no, (float) $final_amount, $order_id);
    if ($wa_res['success']) {
        $_SESSION['order_whatsapp_sent'] = 'yes';
    } elseif (($wa_res['error'] ?? '') === 'invalid_phone') {
        $_SESSION['order_whatsapp_sent'] = 'invalid_phone';
    } elseif (($wa_res['error'] ?? '') !== 'not_configured') {
        $_SESSION['order_whatsapp_sent'] = 'failed';
    }

    // Clear Cart
    unset($_SESSION['cart']);
    $_SESSION['last_order_id'] = $order_id;

    redirect('order_success.php');

} catch (Exception $e) {
    $conn->rollback();
    die("Order failed: " . $e->getMessage());
}
?>
