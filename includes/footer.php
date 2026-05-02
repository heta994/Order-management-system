<?php
// includes/footer.php
$year = (int) date('Y');
$store = htmlspecialchars($settings['store_name'] ?? 'Store', ENT_QUOTES, 'UTF-8');
$addr = htmlspecialchars($settings['address'] ?? '', ENT_QUOTES, 'UTF-8');
$state = htmlspecialchars($settings['state'] ?? '', ENT_QUOTES, 'UTF-8');
$addr_raw = trim($settings['address'] ?? '');
$maps_href = htmlspecialchars(
    $settings['address_maps_url'] ?? ('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($addr_raw)),
    ENT_QUOTES,
    'UTF-8'
);
?>
</main>
<footer class="site-footer">
    <div class="footer-accent" aria-hidden="true"></div>
    <div class="footer-inner">
        <div class="footer-grid">
            <div class="footer-col footer-brand">
                <a href="index.php" class="footer-logo-link" aria-label="<?= $store ?> — Home">
                    <strong class="footer-logo"><?= $store ?></strong>
                </a>
                <p class="footer-tagline">Order online — quality parts, clear pricing.</p>
            </div>
            <div class="footer-col footer-store">
                <h4 class="footer-heading">Visit us</h4>
                <?php if ($addr !== ''): ?>
                    <p class="footer-text"><?= $addr ?></p>
                <?php endif; ?>
                <?php if ($state !== ''): ?>
                    <p class="footer-text footer-muted"><?= $state ?></p>
                <?php endif; ?>
                <?php if ($addr_raw !== ''): ?>
                    <a class="footer-maplink" href="<?= $maps_href ?>" target="_blank" rel="noopener noreferrer">Directions on Google Maps</a>
                <?php endif; ?>
            </div>
            <div class="footer-col footer-links-col">
                <h4 class="footer-heading">Quick links</h4>
                <nav class="footer-nav" aria-label="Footer">
                    <ul class="footer-nav-list">
                        <li><a class="footer-nav-link" href="index.php">Home</a></li>
                        <li><a class="footer-nav-link" href="checkout.php">Checkout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="footer-copy">&copy; <?= $year ?> <?= $store ?>. All rights reserved.</p>
        </div>
    </div>
</footer>
<script src="assets/js/app.js"></script>
</body>
</html>
