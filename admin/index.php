<?php
// admin/index.php
require_once 'includes/header.php';

// Fetch stats
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$total_orders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$net_rev = sql_order_net_revenue();
$net_st = sql_order_net_revenue_status_in();
$total_sales = $conn->query("SELECT SUM($net_rev) as s FROM orders WHERE $net_st")->fetch_assoc()['s'] ?? 0;
$low_stock = $conn->query("SELECT COUNT(*) as c FROM products WHERE stock_quantity < 5 AND status='active'")->fetch_assoc()['c'];

// Fetch recent orders
$recent_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");

// --- Sales chart: last 7 days (by calendar date) ---
$sales_by_day = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $sales_by_day[$date] = 0.0;
}
$sales_query = $conn->query("SELECT DATE(created_at) as date, SUM($net_rev) as total FROM orders WHERE $net_st AND created_at >= DATE(NOW() - INTERVAL 7 DAY) GROUP BY DATE(created_at)");
if ($sales_query) {
    while ($row = $sales_query->fetch_assoc()) {
        $d = $row['date'];
        if (isset($sales_by_day[$d])) {
            $sales_by_day[$d] = (float) $row['total'];
        }
    }
}
$chart7_labels = [];
$chart7_values = [];
foreach ($sales_by_day as $date => $total) {
    $chart7_labels[] = date('D, j M', strtotime($date));
    $chart7_values[] = round($total, 2);
}

// --- Sales chart: last 12 calendar months ---
$monthly_by_key = [];
$m = new DateTime('first day of this month');
$m->modify('-11 months');
$month_sql_from = $m->format('Y-m-d');
for ($i = 0; $i < 12; $i++) {
    $key = $m->format('Y-m');
    $monthly_by_key[$key] = 0.0;
    $m->modify('+1 month');
}
$monthly_sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, SUM($net_rev) AS total FROM orders WHERE $net_st AND created_at >= '" . $conn->real_escape_string($month_sql_from) . "' GROUP BY ym ORDER BY ym";
$monthly_q = $conn->query($monthly_sql);
if ($monthly_q) {
    while ($row = $monthly_q->fetch_assoc()) {
        $ym = $row['ym'];
        if (isset($monthly_by_key[$ym])) {
            $monthly_by_key[$ym] = (float) $row['total'];
        }
    }
}
$chart12_labels = [];
$chart12_values = [];
foreach ($monthly_by_key as $ym => $total) {
    $chart12_labels[] = date("M 'y", strtotime($ym . '-01'));
    $chart12_values[] = round($total, 2);
}

// --- Sales chart: year-wise (current year and previous 6 years) ---
$current_year = (int) date('Y');
$start_year = $current_year - 6;
$yearly_by_year = [];
for ($y = $start_year; $y <= $current_year; $y++) {
    $yearly_by_year[$y] = 0.0;
}
$yearly_sql = "SELECT YEAR(created_at) AS y, SUM($net_rev) AS total FROM orders WHERE $net_st AND YEAR(created_at) >= " . (int) $start_year . " GROUP BY YEAR(created_at) ORDER BY y";
$yearly_q = $conn->query($yearly_sql);
if ($yearly_q) {
    while ($row = $yearly_q->fetch_assoc()) {
        $y = (int) $row['y'];
        if (isset($yearly_by_year[$y])) {
            $yearly_by_year[$y] = (float) $row['total'];
        }
    }
}
$chart_year_labels = [];
$chart_year_values = [];
foreach ($yearly_by_year as $y => $total) {
    $chart_year_labels[] = (string) $y;
    $chart_year_values[] = round($total, 2);
}

$json_opts = JSON_UNESCAPED_UNICODE;
$chart7_labels_j = json_encode($chart7_labels, $json_opts);
$chart7_values_j = json_encode($chart7_values, $json_opts);
$chart12_labels_j = json_encode($chart12_labels, $json_opts);
$chart12_values_j = json_encode($chart12_values, $json_opts);
$chart_year_labels_j = json_encode($chart_year_labels, $json_opts);
$chart_year_values_j = json_encode($chart_year_values, $json_opts);
?>

<div class="dashboard-page">
<h1>Dashboard</h1>

<div class="dashboard-stats">
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary);">
        <h3 style="color: var(--text-muted); font-size: 1rem; margin-bottom: 0.5rem;">Total Users</h3>
        <div style="font-size: 2rem; font-weight: bold;"><?= $total_users ?></div>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--success);">
        <h3 style="color: var(--text-muted); font-size: 1rem; margin-bottom: 0.5rem;">Total Orders</h3>
        <div style="font-size: 2rem; font-weight: bold;"><?= $total_orders ?></div>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--warning);">
        <h3 style="color: var(--text-muted); font-size: 1rem; margin-bottom: 0.5rem;">Net sales</h3>
        <div style="font-size: 2rem; font-weight: bold;">₹<?= number_format($total_sales, 2) ?></div>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--danger);">
        <h3 style="color: var(--text-muted); font-size: 1rem; margin-bottom: 0.5rem;">Low Stock Products</h3>
        <div style="font-size: 2rem; font-weight: bold;"><?= $low_stock ?></div>
    </div>
</div>

<div class="dashboard-panels">
    <div class="card dashboard-card dashboard-panel" style="padding: 1.5rem;">
        <div class="dashboard-panel__header">
            <h3>Sales overview (last 7 days)</h3>
            <p class="chart-sub">Net sales per day (completed minus returns, ₹).</p>
        </div>
        <div class="dashboard-panel__body">
            <div class="dashboard-chart-wrap">
                <canvas id="salesChart7d" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="card dashboard-card dashboard-panel" style="padding: 1.5rem;">
        <div class="dashboard-panel__header">
            <h3>Recent orders</h3>
            <p class="chart-sub">Latest five orders (all statuses).</p>
        </div>
        <div class="dashboard-panel__body">
        <div class="admin-table-scroll">
            <table class="table" style="font-size: 0.9rem;">
                <thead>
                    <tr>
                        <th scope="col" class="col-invoice">Invoice</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $recent_orders->fetch_assoc()): ?>
                    <tr class="<?= ($order['status'] ?? '') === 'Returned' ? 'admin-order-row--returned' : '' ?>">
                        <td class="col-invoice"><?= htmlspecialchars($order['invoice_no'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <?php if (($order['status'] ?? '') === 'Returned'): ?>
                                <span class="admin-amount-minus">−₹<?= number_format((float) $order['final_amount'], 2) ?></span>
                            <?php else: ?>
                                ₹<?= number_format((float) $order['final_amount'], 2) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        </div>
    </div>
</div>

<div class="dashboard-charts-row">
    <div class="card dashboard-chart-card">
        <h3>Sales overview (month-wise)</h3>
        <p class="chart-sub">Last 12 months — net sales (completed minus returns), ₹ per month.</p>
        <div class="dashboard-chart-wrap">
            <canvas id="salesChart12m" height="120"></canvas>
        </div>
    </div>
    <div class="card dashboard-chart-card">
        <h3>Sales overview (year-wise)</h3>
        <p class="chart-sub"><?= (int) $start_year ?>–<?= (int) $current_year ?> — net sales, ₹ per year.</p>
        <div class="dashboard-chart-wrap">
            <canvas id="salesChartYears" height="120"></canvas>
        </div>
    </div>
</div>

</div>

<script>
(function () {
    const rupee = (n) => '₹' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 0, maximumFractionDigits: 2 });

    const axisTitleColor = '#64748b';
    const gridColor = 'rgba(148, 163, 184, 0.25)';

    function salesLineConfig(labels, values, xTitle, xTickOpts) {
        xTickOpts = xTickOpts || {};
        const defaultTicks = { maxRotation: 32, minRotation: 0, color: '#475569', font: { size: 11 } };
        return {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Sales (₹)',
                    data: values,
                    borderColor: '#5b6ee8',
                    backgroundColor: 'rgba(91, 110, 232, 0.14)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#5b6ee8',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ' ' + rupee(ctx.parsed.y)
                        }
                    }
                },
                scales: {
                    x: {
                        title: { display: true, text: xTitle, color: axisTitleColor, font: { size: 12, weight: '600' } },
                        ticks: Object.assign({}, defaultTicks, xTickOpts),
                        grid: { color: gridColor }
                    },
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Amount (₹)', color: axisTitleColor, font: { size: 12, weight: '600' } },
                        ticks: {
                            color: '#475569',
                            font: { size: 11 },
                            callback: (v) => {
                                const n = Number(v);
                                if (n >= 10000000) return (n / 10000000).toFixed(1) + ' Cr';
                                if (n >= 100000) return (n / 100000).toFixed(1) + ' L';
                                if (n >= 1000) return (n / 1000).toFixed(0) + ' k';
                                return n;
                            }
                        },
                        grid: { color: gridColor }
                    }
                }
            }
        };
    }

    new Chart(document.getElementById('salesChart7d').getContext('2d'),
        salesLineConfig(<?= $chart7_labels_j ?>, <?= $chart7_values_j ?>, 'Day', { maxRotation: 28 }));

    new Chart(document.getElementById('salesChart12m').getContext('2d'),
        salesLineConfig(<?= $chart12_labels_j ?>, <?= $chart12_values_j ?>, 'Month', {
            maxRotation: 0,
            autoSkip: false,
            font: { size: 10 }
        }));

    new Chart(document.getElementById('salesChartYears').getContext('2d'), {
        type: 'line',
        data: {
            labels: <?= $chart_year_labels_j ?>,
            datasets: [{
                label: 'Sales (₹)',
                data: <?= $chart_year_values_j ?>,
                borderColor: '#3db8a6',
                backgroundColor: 'rgba(61, 184, 166, 0.15)',
                borderWidth: 2,
                fill: true,
                tension: 0.25,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#3db8a6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ' ' + rupee(ctx.parsed.y)
                    }
                }
            },
            scales: {
                x: {
                    title: { display: true, text: 'Calendar year', color: axisTitleColor, font: { size: 12, weight: '600' } },
                    ticks: { color: '#475569', font: { size: 12, weight: '600' } },
                    grid: { color: gridColor }
                },
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Amount (₹)', color: axisTitleColor, font: { size: 12, weight: '600' } },
                    ticks: {
                        color: '#475569',
                        font: { size: 11 },
                        callback: (v) => {
                            const n = Number(v);
                            if (n >= 10000000) return (n / 10000000).toFixed(1) + ' Cr';
                            if (n >= 100000) return (n / 100000).toFixed(1) + ' L';
                            if (n >= 1000) return (n / 1000).toFixed(0) + ' k';
                            return n;
                        }
                    },
                    grid: { color: gridColor }
                }
            }
        }
    });
})();
</script>

<?php require_once 'includes/footer.php'; ?>
