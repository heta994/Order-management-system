<?php
// admin/orders.php
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = (int) $_POST['order_id'];
    $new_status = trim((string) $_POST['status']);
    if (!in_array($new_status, order_status_allowed_list(), true)) {
        redirect('orders.php');
    }

    $stmt = $conn->prepare('SELECT status FROM orders WHERE id = ?');
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        redirect('orders.php');
    }
    $old_status = $row['status'];

    if ($old_status !== $new_status) {
        $conn->begin_transaction();
        try {
            if ($old_status === 'Completed' && ($new_status === 'Returned' || $new_status === 'Cancelled')) {
                restore_stock_for_order($conn, $order_id);
            }
            if (($old_status === 'Returned' || $old_status === 'Cancelled') && $new_status === 'Completed') {
                deduct_stock_for_order($conn, $order_id);
            }
            $upd = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
            $upd->bind_param('si', $new_status, $order_id);
            $upd->execute();
            $conn->commit();
        } catch (Throwable $e) {
            $conn->rollback();
        }
    }
    redirect('orders.php');
}

$orders = $conn->query("SELECT * FROM orders ORDER BY (CASE WHEN status = 'Returned' THEN 0 ELSE 1 END), created_at DESC");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Orders</h1>
</div>

<div class="card" style="padding: 1.5rem; overflow-x: auto;">
    <table class="table">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Total (₹)</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $orders->fetch_assoc()): ?>
            <tr class="<?= $row['status'] === 'Returned' ? 'admin-order-row--returned' : '' ?>">
                <td><?= htmlspecialchars($row['invoice_no'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
                <td>
                    <strong><?= htmlspecialchars($row['customer_name']) ?></strong><br>
                    <small><?= htmlspecialchars($row['customer_phone']) ?></small>
                    <?php
                    $city = trim((string)($row['customer_city'] ?? ''));
                    if ($city !== ''):
                    ?>
                        <br><small style="color: var(--text-muted);"><?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?></small>
                    <?php endif; ?>
                </td>
                <td class="<?= $row['status'] === 'Returned' ? 'admin-amount-returned' : '' ?>">
                    <?php if ($row['status'] === 'Returned'): ?>
                        <span class="admin-amount-minus">−₹<?= number_format((float) $row['final_amount'], 2) ?></span>
                    <?php else: ?>
                        ₹<?= number_format((float) $row['final_amount'], 2) ?>
                    <?php endif; ?>
                </td>
                <td>
                    <?= $row['payment_method'] ?>
                    <?php if($row['transaction_id']): ?><br><small>Txn: <?= htmlspecialchars($row['transaction_id']) ?></small><?php endif; ?>
                </td>
                <td>
                    <span class="admin-order-status-pill" style="padding: 2px 8px; border-radius: 4px; font-size: 0.85rem; 
                        <?= $row['status'] === 'Completed' ? 'background: rgba(16,185,129,0.1); color: var(--success);' :
                          ($row['status'] === 'Cancelled' ? 'background: rgba(239,68,68,0.1); color: var(--danger);' :
                          ($row['status'] === 'Returned' ? 'background: rgba(99,102,241,0.18); color: #4338ca;' :
                          'background: rgba(245,158,11,0.1); color: var(--warning);')) ?>">
                        <?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="../download_pdf.php?order_id=<?= $row['id'] ?>" target="_blank" class="btn btn-outline" style="padding: 0.2rem 0.5rem; font-size: 0.8rem;">PDF</a>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                            <select name="status" onchange="this.form.submit()" style="padding: 0.2rem; border-radius: 4px; border: 1px solid var(--border-color);">
                                <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Completed" <?= $row['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="Cancelled" <?= $row['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                <option value="Returned" <?= $row['status'] == 'Returned' ? 'selected' : '' ?>>Returned</option>
                            </select>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
