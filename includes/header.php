<?php
// includes/header.php
require_once 'db.php';
require_once 'functions.php';
$settings = get_settings();

$logo_rel = ltrim((string) ($settings['logo'] ?? ''), '/');
$project_root = dirname(__DIR__);
$logo_abs = $logo_rel !== '' ? $project_root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $logo_rel) : '';
$has_logo = $logo_abs !== '' && is_file($logo_abs);
$logo_path = $logo_rel;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $settings['store_name'] ?></title>
    <?php $css_v = @filemtime(__DIR__ . '/../assets/css/style.css') ?: time(); ?>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= $css_v ?>">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo-section">
            <?php if ($has_logo): ?>
                <img src="<?= $logo_path ?>" alt="<?= $settings['store_name'] ?> Logo" class="logo-img">
            <?php else: ?>
                <span><?= $settings['store_name'] ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <button id="cart-icon" class="cart-icon">
                🛒 <span class="cart-count" id="cart-count">0</span>
            </button>
        </div>
    </div>
</nav>

<!-- Cart Sidebar -->
<div class="overlay" id="overlay"></div>
<div class="cart-sidebar" id="cart-sidebar">
    <div class="cart-header">
        <h3>Your Cart</h3>
        <button class="close-cart" id="close-cart">&times;</button>
    </div>
    <div class="cart-body" id="cart-items">
        <!-- Items injected via JS -->
    </div>
    <div class="cart-footer">
        <div class="cart-total">
            <span>Total:</span>
            <span>₹<span id="cart-total-amount">0.00</span></span>
        </div>
        <a href="checkout.php" class="btn btn-primary" style="width: 100%;">Checkout</a>
    </div>
</div>

<main>
