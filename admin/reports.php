<?php
// admin/reports.php
require_once 'includes/header.php';

$net_rev = sql_order_net_revenue();
$net_st = sql_order_net_revenue_status_in();

$total_sales = $conn->query("SELECT SUM($net_rev) as s FROM orders WHERE $net_st")->fetch_assoc()['s'] ?? 0;
$cash_sales = $conn->query("SELECT SUM($net_rev) as s FROM orders WHERE payment_method='Cash' AND $net_st")->fetch_assoc()['s'] ?? 0;
$online_sales = $conn->query("SELECT SUM($net_rev) as s FROM orders WHERE payment_method='Online' AND $net_st")->fetch_assoc()['s'] ?? 0;

$sales_by_date = $conn->query("SELECT DATE(created_at) as date, COUNT(id) as total_orders, SUM($net_rev) as total_sales FROM orders WHERE $net_st GROUP BY DATE(created_at) ORDER BY date DESC LIMIT 30");

// Low Stock Report
$low_stock_products = $conn->query("SELECT * FROM products WHERE stock_quantity < 5 AND status='active' ORDER BY stock_quantity ASC");

// --- Week-wise & year-wise sales summaries (same format as dashboard tables) ---
$current_year = (int) date('Y');
$start_year = $current_year - 6;

$week_summary_rows = [];
$monday_this = new DateTime('monday this week');
$week_from_dt = (clone $monday_this)->modify('-7 weeks');
$week_from_sql = $week_from_dt->format('Y-m-d 00:00:00');
$week_keys_ordered = [];
for ($i = 0; $i < 8; $i++) {
    $week_keys_ordered[] = (clone $monday_this)->modify("-{$i} week")->format('Y-m-d');
}
$week_bucket = [];
foreach ($week_keys_ordered as $wk) {
    $week_bucket[$wk] = ['orders' => 0, 'revenue' => 0.0];
}
$week_sql = "SELECT DATE(DATE_SUB(created_at, INTERVAL WEEKDAY(created_at) DAY)) AS ws, COUNT(*) AS cnt, COALESCE(SUM($net_rev), 0) AS rev FROM orders WHERE $net_st AND created_at >= '" . $conn->real_escape_string($week_from_sql) . "' GROUP BY ws";
$week_q = $conn->query($week_sql);
if ($week_q) {
    while ($row = $week_q->fetch_assoc()) {
        $ws = $row['ws'];
        if (isset($week_bucket[$ws])) {
            $week_bucket[$ws] = ['orders' => (int) $row['cnt'], 'revenue' => (float) $row['rev']];
        }
    }
}
foreach ($week_keys_ordered as $wk) {
    $d0 = new DateTime($wk);
    $d1 = (clone $d0)->modify('+6 days');
    $week_summary_rows[] = [
        'label' => $d0->format('d M') . ' – ' . $d1->format('d M Y'),
        'orders' => $week_bucket[$wk]['orders'],
        'revenue' => $week_bucket[$wk]['revenue'],
    ];
}

$year_summary_rows = [];
$year_bucket = [];
for ($y = $start_year; $y <= $current_year; $y++) {
    $year_bucket[$y] = ['orders' => 0, 'revenue' => 0.0];
}
$ysum_sql = 'SELECT YEAR(created_at) AS y, COUNT(*) AS cnt, COALESCE(SUM(' . $net_rev . '), 0) AS rev FROM orders WHERE ' . $net_st . ' AND YEAR(created_at) >= ' . (int) $start_year . ' GROUP BY y';
$ysum_q = $conn->query($ysum_sql);
if ($ysum_q) {
    while ($row = $ysum_q->fetch_assoc()) {
        $yy = (int) $row['y'];
        if (isset($year_bucket[$yy])) {
            $year_bucket[$yy] = ['orders' => (int) $row['cnt'], 'revenue' => (float) $row['rev']];
        }
    }
}
for ($y = $current_year; $y >= $start_year; $y--) {
    $year_summary_rows[] = [
        'label' => (string) $y,
        'orders' => $year_bucket[$y]['orders'],
        'revenue' => $year_bucket[$y]['revenue'],
    ];
}

?>

<div class="dashboard-page">
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
    <h1>Reports</h1>
</div>

<div class="dashboard-stats">
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary);">
        <h3 style="color: var(--text-muted); font-size: 1rem; margin-bottom: 0.5rem;">Net revenue</h3>
        <div style="font-size: 2rem; font-weight: bold;">₹<?= number_format($total_sales, 2) ?></div>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--warning);">
        <h3 style="color: var(--text-muted); font-size: 1rem; margin-bottom: 0.5rem;">Cash Payments</h3>
        <div style="font-size: 2rem; font-weight: bold;">₹<?= number_format($cash_sales, 2) ?></div>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--success);">
        <h3 style="color: var(--text-muted); font-size: 1rem; margin-bottom: 0.5rem;">Online Payments</h3>
        <div style="font-size: 2rem; font-weight: bold;">₹<?= number_format($online_sales, 2) ?></div>
    </div>
</div>

<div class="dashboard-panels" style="margin-top: 1.25rem;">
    <div class="card dashboard-card" style="padding: 1.5rem;">
        <h3 style="margin: 0 0 0.35rem; font-size: 1.05rem;">Low stock alert (&lt; 5)</h3>
        <p class="chart-sub">Products that need restocking.</p>
        <div class="admin-table-scroll" style="margin-top: 0.5rem;">
            <table class="table" style="font-size: 0.9rem;">
                <thead>
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($low_stock_products->num_rows > 0): ?>
                        <?php while ($p = $low_stock_products->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td style="color: var(--danger); font-weight: bold;"><?= (int) $p['stock_quantity'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="2">No low stock items.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card sales-summary-card" style="padding: 1.5rem;">
        <h3 class="sales-summary-title">Sales summary (last 30 days)</h3>
        <p class="chart-sub">Net revenue by day (completed minus returns); one row per calendar day (most recent first).</p>
        <table class="sales-summary-table">
            <thead>
                <tr>
                    <th scope="col">Date</th>
                    <th scope="col" class="col-orders">Total orders</th>
                    <th scope="col" class="col-revenue">Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($sales_by_date && $sales_by_date->num_rows > 0): ?>
                    <?php while ($s = $sales_by_date->fetch_assoc()): ?>
                    <tr>
                        <td class="col-date"><?= htmlspecialchars(date('d M Y', strtotime($s['date'])), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="col-orders"><?= (int) $s['total_orders'] ?></td>
                        <td class="col-revenue">₹<?= number_format((float) $s['total_sales'], 2) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="col-date">No sales in this window.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="dashboard-summary-row">
    <div class="card sales-summary-card">
        <h3 class="sales-summary-title">Sales summary (by week)</h3>
        <p class="chart-sub">Net revenue — last 8 weeks (Monday–Sunday).</p>
        <table class="sales-summary-table">
            <thead>
                <tr>
                    <th scope="col">Date</th>
                    <th scope="col" class="col-orders">Total orders</th>
                    <th scope="col" class="col-revenue">Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($week_summary_rows as $wr): ?>
                <tr>
                    <td class="col-date"><?= htmlspecialchars($wr['label'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="col-orders"><?= (int) $wr['orders'] ?></td>
                    <td class="col-revenue">₹<?= number_format($wr['revenue'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card sales-summary-card">
        <h3 class="sales-summary-title">Sales summary (by year)</h3>
        <p class="chart-sub">Net revenue — <?= (int) $start_year ?> through <?= (int) $current_year ?>.</p>
        <table class="sales-summary-table">
            <thead>
                <tr>
                    <th scope="col">Date</th>
                    <th scope="col" class="col-orders">Total orders</th>
                    <th scope="col" class="col-revenue">Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($year_summary_rows as $yr): ?>
                <tr>
                    <td class="col-date"><?= htmlspecialchars($yr['label'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="col-orders"><?= (int) $yr['orders'] ?></td>
                    <td class="col-revenue">₹<?= number_format($yr['revenue'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php require_once 'includes/footer.php'; ?>
