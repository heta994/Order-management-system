<?php
// order_success.php — thank-you; optional outbound WhatsApp (store → customer) + manual link fallback
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once __DIR__ . '/includes/whatsapp_cloud_api.php';

if (empty($_SESSION['last_order_id'])) {
    redirect('index.php');
}

$order_id = (int) $_SESSION['last_order_id'];
$stmt = $conn->prepare('SELECT * FROM orders WHERE id = ?');
$stmt->bind_param('i', $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    unset($_SESSION['last_order_id']);
    redirect('index.php');
}

unset($_SESSION['last_order_id']);

$whatsapp_flash = $_SESSION['order_whatsapp_sent'] ?? null;
unset($_SESSION['order_whatsapp_sent']);

$settings = get_settings();
$store_name = (string) ($settings['store_name'] ?? 'TinkerStore');
$pdf_url = invoice_public_url($order_id);
$wa_url = order_whatsapp_official_store_url($order, $pdf_url);
$wa_outbound = whatsapp_cloud_is_configured();
$show_primary_manual_wa = $wa_url && (!$wa_outbound || $whatsapp_flash === 'failed' || $whatsapp_flash === 'invalid_phone');

$page_title = 'Thank you — ' . $store_name;
require_once 'includes/header.php';
?>

<div class="container mt-2 order-success-page">
    <div class="card checkout-card order-success-card">
        <h1 class="order-success-card__title">Thank you for your order</h1>
        <p class="order-success-card__summary">
            Your order <strong><?= htmlspecialchars($order['invoice_no'], ENT_QUOTES, 'UTF-8') ?></strong>
            is confirmed.<br>
            Total <strong>₹<?= number_format((float) $order['final_amount'], 2) ?></strong>
        </p>
        <?php if ($whatsapp_flash === 'yes'): ?>
            <p class="order-success-card__flash order-success-card__flash--ok">Your order confirmation was sent <strong>from our official <?= htmlspecialchars($store_name, ENT_QUOTES, 'UTF-8') ?> WhatsApp</strong> to the mobile number you entered at checkout.</p>
        <?php elseif ($whatsapp_flash === 'failed'): ?>
            <p class="order-success-card__flash order-success-card__flash--warn">We couldn’t send WhatsApp from <?= htmlspecialchars($store_name, ENT_QUOTES, 'UTF-8') ?> to your number just now. You can still download your bill below, or open WhatsApp to message us.</p>
        <?php elseif ($whatsapp_flash === 'invalid_phone'): ?>
            <p class="order-success-card__flash order-success-card__flash--warn">We couldn’t send WhatsApp because the mobile number didn’t look valid. Check your number on the next order, or download your bill below.</p>
        <?php endif; ?>
        <div class="order-success-card__actions">
            <?php if ($show_primary_manual_wa): ?>
                <a class="btn btn-whatsapp" href="<?= htmlspecialchars($wa_url, ENT_QUOTES, 'UTF-8') ?>" rel="noopener noreferrer" target="_blank" aria-label="Open WhatsApp to message <?= htmlspecialchars($store_name, ENT_QUOTES, 'UTF-8') ?>">
                    <?= html_whatsapp_icon_svg(24) ?>
                    <span class="btn-whatsapp__text">WhatsApp <?= htmlspecialchars($store_name, ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php elseif ($wa_url && $wa_outbound && $whatsapp_flash === 'yes'): ?>
                <a class="btn btn-whatsapp-outline" href="<?= htmlspecialchars($wa_url, ENT_QUOTES, 'UTF-8') ?>" rel="noopener noreferrer" target="_blank" aria-label="Open WhatsApp to chat with <?= htmlspecialchars($store_name, ENT_QUOTES, 'UTF-8') ?>">
                    <?= html_whatsapp_icon_svg(22) ?>
                    <span class="btn-whatsapp__text">WhatsApp <?= htmlspecialchars($store_name, ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php endif; ?>
            <a class="btn btn-outline" href="<?= htmlspecialchars($pdf_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Download bill (PDF)</a>
            <a class="btn btn-outline" href="index.php">Continue shopping</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
