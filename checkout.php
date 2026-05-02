<?php
// checkout.php
require_once 'includes/header.php';

if (empty($_SESSION['cart'])) {
    echo "<div class='container'><p>Your cart is empty. <a href='index.php'>Continue Shopping</a></p></div>";
    require_once 'includes/footer.php';
    exit;
}

// Fetch all product GST rates to calculate total accurate GST breakdown on checkout preview
$cart_items = [];
$subtotal = 0;
$total_gst = 0;

$product_ids = array_keys($_SESSION['cart']);
if (!empty($product_ids)) {
    $ids_string = implode(',', array_map('intval', $product_ids));
    $stmt = $conn->query("SELECT id, gst_percent FROM products WHERE id IN ($ids_string)");
    $gst_rates = [];
    while ($row = $stmt->fetch_assoc()) {
        $gst_rates[$row['id']] = (float)$row['gst_percent'];
    }

    foreach ($_SESSION['cart'] as $id => $item) {
        $item['gst_percent'] = $gst_rates[$id] ?? 0;
        $item_total_price = $item['price'] * $item['qty'];
        $item_gst = calculate_gst($item_total_price, $item['gst_percent']);
        
        $subtotal += $item_total_price;
        $total_gst += $item_gst;
        
        $item['gst_amount'] = $item_gst;
        $cart_items[] = $item;
    }
}
$final_total = $subtotal + $total_gst;
?>

<div class="container mt-2">
    <h1>Checkout</h1>
    <div class="checkout-layout">
        <div class="checkout-col checkout-col--wide">
            <div class="card checkout-card">
                <h3 class="checkout-card__title">Billing &amp; shipping</h3>
                <form action="generate_bill.php" method="POST" id="checkout-form">
                    <div class="form-group">
                        <label for="customer_name">Full Name *</label>
                        <input type="text" id="customer_name" name="customer_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_phone">Mobile Number *</label>
                        <input type="tel" id="customer_phone" name="customer_phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_address">Street / area address *</label>
                        <textarea id="customer_address" name="customer_address" class="form-control" rows="3" required placeholder="House no., street, landmark"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="customer_city">City *</label>
                        <input type="text" id="customer_city" name="customer_city" class="form-control" required placeholder="e.g. Ahmedabad" autocomplete="address-level2">
                    </div>

                    <h3 class="checkout-card__title" style="margin-top: 1.75rem;">Payment</h3>
                    <div class="form-group">
                        <select id="payment_method" name="payment_method" class="form-control" required>
                            <option value="Cash">Cash on Delivery / Cash</option>
                            <option value="Online">Online (UPI / QR Code)</option>
                        </select>
                    </div>

                    <div id="online-payment-details" class="checkout-upi-panel" style="display: none;">
                        <h4>Scan to Pay</h4>
                        <p style="margin-bottom: 1rem;">Total Amount: <strong style="font-size: 1.2rem; color: var(--primary);">₹<?= number_format($final_total, 2) ?></strong></p>
                        
                        <!-- Generic UPI QR Code -->
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=test@upi&pn=TinkerStore&am=<?= number_format($final_total, 2, '.', '') ?>" alt="UPI QR Code" style="margin-bottom: 1rem;">
                        
                        <div class="form-group" style="text-align: left;">
                            <label for="transaction_id">Transaction ID (UTR) *</label>
                            <input type="text" id="transaction_id" name="transaction_id" class="form-control" placeholder="Enter 12-digit UTR number">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem; margin-top: 1rem;">Place Order</button>
                </form>
            </div>
        </div>

        <div class="checkout-col">
            <div class="card checkout-card checkout-summary-sticky">
                <h3 class="checkout-card__title">Order summary</h3>
                <div class="checkout-lines">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="checkout-line">
                            <div class="checkout-line__info">
                                <div class="checkout-line__name"><?= htmlspecialchars($item['name']) ?></div>
                                <div class="checkout-line__meta">Qty <?= (int) $item['qty'] ?></div>
                            </div>
                            <div class="checkout-line__amt">₹<?= number_format($item['price'] * $item['qty'], 2) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="checkout-totals">
                    <div class="checkout-totals__row">
                        <span>Subtotal</span>
                        <span>₹<?= number_format($subtotal, 2) ?></span>
                    </div>
                    <div class="checkout-totals__row">
                        <span>Total GST</span>
                        <span>₹<?= number_format($total_gst, 2) ?></span>
                    </div>
                    <div class="checkout-totals__grand">
                        <span>Total</span>
                        <span>₹<?= number_format($final_total, 2) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
