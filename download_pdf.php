<?php
// download_pdf.php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if (!$order_id) {
    die("Invalid Order ID");
}

// Fetch order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found");
}

// Fetch items
$stmt_items = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items_result = $stmt_items->get_result();
$items = [];
while ($row = $items_result->fetch_assoc()) {
    $items[] = $row;
}

$settings = get_settings();

// Logo logic
$logo_path = $_SERVER['DOCUMENT_ROOT'] . '/Order management system/' . $settings['logo'];
$logo_html = '';
if (file_exists($logo_path)) {
    $logo_data = base64_encode(file_get_contents($logo_path));
    $logo_mime = mime_content_type($logo_path);
    $logo_src = "data:$logo_mime;base64,$logo_data";
    $logo_html = "<img src='$logo_src' style='height: 70px;' />";
} else {
    $logo_html = "<h1 style='color: #2563EB; margin: 0;'>" . htmlspecialchars($settings['store_name']) . "</h1>";
}

// HTML Structure
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice ' . $order['invoice_no'] . '</title>
    <style>
        body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; font-size: 14px; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #2563EB; padding-bottom: 20px; margin-bottom: 20px; }
        .header table { width: 100%; }
        .header td { vertical-align: top; }
        .title-td { text-align: left; }
        .meta-td { text-align: right; }
        .details-table { width: 100%; margin-bottom: 30px; }
        .details-table td { width: 50%; vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th, .items-table td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .items-table th { background-color: #f8fafc; color: #1e293b; }
        .items-table .right { text-align: right; }
        .totals-table { width: 100%; border-collapse: collapse; }
        .totals-table td { padding: 8px; }
        .totals-table .right { text-align: right; }
        .totals-table .strong { font-weight: bold; }
        .totals-table .total-row td { border-top: 2px solid #2563EB; font-size: 16px; color: #2563EB; font-weight: bold; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table style="width: 100%; border-bottom: 2px solid #2563EB; padding-bottom: 20px; margin-bottom: 20px;">
            <tr>
                <td style="text-align: left; vertical-align: top;">
                    ' . $logo_html . '
                    <p style="margin-top: 10px; color: #64748b;">' . htmlspecialchars($settings['address']) . '<br>GSTIN: ' . htmlspecialchars($settings['gstin']) . '</p>
                </td>
                <td style="text-align: right; vertical-align: top;">
                    <h2 style="margin: 0; color: #1e293b;">INVOICE</h2>
                    <p style="margin-top: 10px; color: #64748b;">
                        Invoice #: ' . $order['invoice_no'] . '<br>
                        Date: ' . date('d M Y, h:i A', strtotime($order['created_at'])) . '<br>
                        Status: ' . $order['status'] . '<br>
                        Payment: ' . $order['payment_method'] . '
                        ' . ($order['transaction_id'] ? '<br>Txn ID: ' . $order['transaction_id'] : '') . '
                    </p>
                </td>
            </tr>
        </table>

        <table class="details-table">
            <tr>
                <td>
                    <strong>Bill To:</strong><br>
                    ' . htmlspecialchars($order['customer_name']) . '<br>
                    ' . htmlspecialchars($order['customer_phone']) . '<br>
                    ' . nl2br(htmlspecialchars($order['customer_address'])) . '<br>
                    ' . (trim((string)($order['customer_city'] ?? '')) !== '' ? htmlspecialchars(trim((string) $order['customer_city'])) : '') . '
                </td>
                <td></td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="right">Qty</th>
                    <th class="right">Price</th>
                    <th class="right">GST %</th>
                    <th class="right">GST Amt</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>';
            foreach ($items as $item) {
                $html .= '<tr>
                    <td>' . htmlspecialchars($item['product_name']) . '</td>
                    <td class="right">' . $item['quantity'] . '</td>
                    <td class="right">' . number_format($item['price'], 2) . '</td>
                    <td class="right">' . (float)$item['gst_percent'] . '%</td>
                    <td class="right">' . number_format($item['gst_amount'], 2) . '</td>
                    <td class="right">' . number_format($item['total_price'], 2) . '</td>
                </tr>';
            }
$html .= '  </tbody>
        </table>

        <table class="totals-table">
            <tr>
                <td style="width: 60%;"></td>
                <td style="width: 20%;" class="right">Subtotal:</td>
                <td style="width: 20%;" class="right">₹' . number_format($order['subtotal'], 2) . '</td>
            </tr>';

            if ($order['cgst_total'] > 0) {
                $html .= '<tr>
                    <td></td>
                    <td class="right">CGST:</td>
                    <td class="right">₹' . number_format($order['cgst_total'], 2) . '</td>
                </tr>
                <tr>
                    <td></td>
                    <td class="right">SGST:</td>
                    <td class="right">₹' . number_format($order['sgst_total'], 2) . '</td>
                </tr>';
            } else {
                $html .= '<tr>
                    <td></td>
                    <td class="right">IGST:</td>
                    <td class="right">₹' . number_format($order['igst_total'], 2) . '</td>
                </tr>';
            }

$html .= '  <tr class="total-row">
                <td></td>
                <td class="right">Total:</td>
                <td class="right">₹' . number_format($order['final_amount'], 2) . '</td>
            </tr>
        </table>
    </div>
</body>
</html>';

// Initialize Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream($order['invoice_no'] . ".pdf", ["Attachment" => false]);
?>
