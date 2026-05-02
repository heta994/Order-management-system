<?php
// admin/includes/header.php
require_once '../includes/db.php';
require_once '../includes/functions.php';
check_admin();

$settings = get_settings();
$logo_rel = ltrim((string) ($settings['logo'] ?? ''), '/');
$project_root = dirname(__DIR__, 2);
$logo_abs = $logo_rel !== '' ? $project_root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $logo_rel) : '';
$has_logo = $logo_abs !== '' && is_file($logo_abs);
$logo_path = '../' . $logo_rel;
$css_v = @filemtime(__DIR__ . '/../../assets/css/style.css') ?: time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?= htmlspecialchars($settings['store_name'] ?? 'Store', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= (int) $css_v ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="admin-app">
    <div class="sidebar">
        <a href="index.php" class="sidebar-logo" aria-label="<?= htmlspecialchars($settings['store_name'] ?? 'Store', ENT_QUOTES, 'UTF-8') ?> — Dashboard">
            <span class="sidebar-logo-imgwrap">
            <?php if ($has_logo): ?>
                <img src="<?= htmlspecialchars($logo_path, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($settings['store_name'] ?? 'Store', ENT_QUOTES, 'UTF-8') ?>">
            <?php else: ?>
                <?php
                $sn = (string) ($settings['store_name'] ?? 'Store');
                if (stripos($sn, '.in') !== false) {
                    $main = preg_replace('/\.in$/i', '', $sn);
                    echo '<span class="sidebar-logo-fallback">' . htmlspecialchars($main, ENT_QUOTES, 'UTF-8') . '<span class="suffix">.in</span></span>';
                } else {
                    echo '<span class="sidebar-logo-fallback">' . htmlspecialchars($sn, ENT_QUOTES, 'UTF-8') . '</span>';
                }
                ?>
            <?php endif; ?>
            </span>
        </a>
        <ul class="sidebar-menu">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="reports.php">Reports</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="main-content">
