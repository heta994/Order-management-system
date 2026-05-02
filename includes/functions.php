<?php
// includes/functions.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function sanitize_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

function calculate_gst($price, $gst_percent) {
    return ($price * $gst_percent) / 100;
}

function get_settings() {
    // We could load this from DB, but for now hardcode as per requirements
    $address = '123 Tech Park, Ahmedabad, Gujarat 380001';
    return [
        'store_name' => 'TinkerStore',
        'gstin' => '24XXXXX0000X1Z5',
        'address' => $address,
        'address_maps_url' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address),
        'logo' => 'uploads/logo.png', // Relative path
        'state' => 'Gujarat', // Store state for CGST/SGST vs IGST logic
        /**
         * Official TinkerStore WhatsApp (digits only, with country code, e.g. 919876543210).
         * Used for post-checkout: customer opens a chat *to* this number with order + PDF link prefilled.
         * Leave empty to hide the WhatsApp button until you set your real business number.
         */
        'store_whatsapp' => '9109166366',
        /**
         * Meta WhatsApp Cloud API — send order confirmations from your business number.
         * Create an app: https://developers.facebook.com/docs/whatsapp/cloud-api/get-started
         * Permanent token + Phone number ID from Meta Developer → WhatsApp → API Setup.
         */
        'whatsapp_cloud_token' => '',
        'whatsapp_cloud_phone_number_id' => '',
        'whatsapp_cloud_api_version' => 'v22.0',
        /**
         * Public https site base for PDF links inside WhatsApp (no trailing slash), e.g.
         * https://example.com or https://example.com/Order%20management%20system
         * Required for real customers: localhost links in WhatsApp usually will not open on their phone.
         */
        'store_public_base_url' => '',
    ];
}

/** Public site base URL (no trailing slash), for invoice links in WhatsApp messages. */
function storefront_base_url(): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $base = str_replace('\\', '/', dirname($script));
    if ($base === '/' || $base === '\\') {
        $base = '';
    }
    return ($https ? 'https' : 'http') . '://' . $host . rtrim($base, '/');
}

/**
 * Absolute PDF link for WhatsApp/email. Uses store_public_base_url when set (use live https URL
 * so the customer’s phone can open the bill; localhost URLs in messages often won’t work).
 */
function invoice_public_url(int $order_id): string {
    $settings = get_settings();
    $public = trim((string) ($settings['store_public_base_url'] ?? ''));
    $base = $public !== '' ? rtrim($public, '/') : storefront_base_url();
    $parsed = parse_url($base);
    if (!is_array($parsed) || empty($parsed['host'])) {
        return $base . '/download_pdf.php?order_id=' . (int) $order_id;
    }
    $scheme = ($parsed['scheme'] ?? 'https') === 'http' ? 'http' : 'https';
    $host = $parsed['host'];
    $port = isset($parsed['port']) ? ':' . (int) $parsed['port'] : '';
    $path = $parsed['path'] ?? '';
    $path = str_replace(' ', '%20', $path);
    $path = preg_replace('#/+#', '/', $path);
    $path = rtrim($path, '/');
    $prefix = $path === '' || $path === '/' ? '' : $path;
    return $scheme . '://' . $host . $port . $prefix . '/download_pdf.php?order_id=' . (int) $order_id;
}

/** SQL expression: signed revenue (Completed +, Returned −, else 0). */
function sql_order_net_revenue(): string {
    return "(CASE WHEN status = 'Completed' THEN final_amount WHEN status = 'Returned' THEN -final_amount ELSE 0 END)";
}

/** Order statuses that contribute to net revenue charts (excludes Pending/Cancelled). */
function sql_order_net_revenue_status_in(): string {
    return "status IN ('Completed','Returned')";
}

function order_status_allowed_list(): array {
    return ['Pending', 'Completed', 'Cancelled', 'Returned'];
}

/**
 * E.164-style digits for India WhatsApp (no +). Recipient for API `to` = customer checkout mobile.
 * Accepts: 9876543210, +91 98765 43210, 919876543210, 09876543210 (leading 0 stripped).
 */
function normalize_whatsapp_phone_digits(string $phone): ?string {
    $d = preg_replace('/\D+/', '', $phone);
    if ($d === null || $d === '') {
        return null;
    }
    if (strlen($d) === 11 && $d[0] === '0') {
        $d = substr($d, 1);
    }
    if (strlen($d) === 10 && preg_match('/^[6-9]/', $d) === 1) {
        $d = '91' . $d;
    }
    if (strlen($d) >= 12 && substr($d, 0, 2) === '91' && strlen($d) <= 15) {
        return $d;
    }
    return null;
}

/**
 * WhatsApp click-to-chat: opens a chat to the *official store* number (wa.me/{store}).
 * The prefilled text is what the customer sends to TinkerStore (order + bill link).
 * True push from the business number without the customer tapping Send requires Meta WhatsApp Cloud API.
 */
function order_whatsapp_official_store_url(array $order, string $pdf_url): ?string {
    $settings = get_settings();
    $store_digits = normalize_whatsapp_phone_digits((string) ($settings['store_whatsapp'] ?? ''));
    if ($store_digits === null) {
        return null;
    }
    $store = (string) ($settings['store_name'] ?? 'TinkerStore');
    $invoice = (string) ($order['invoice_no'] ?? '');
    $total = isset($order['final_amount']) ? number_format((float) $order['final_amount'], 2) : '';
    $name = trim((string) ($order['customer_name'] ?? ''));
    $phone = trim((string) ($order['customer_phone'] ?? ''));
    $lines = [
        "Hello {$store},",
        '',
        'Thank you for my order. Here are my details:',
        '',
        "Invoice: {$invoice}",
        "Order total: ₹{$total}",
    ];
    if ($name !== '') {
        $lines[] = 'Name: ' . $name;
    }
    if ($phone !== '') {
        $lines[] = 'Phone: ' . $phone;
    }
    if ($pdf_url !== '') {
        $lines[] = '';
        $lines[] = 'Bill (PDF): ' . $pdf_url;
    }
    $lines[] = '';
    $lines[] = 'Thank you!';
    $text = implode("\n", $lines);
    return 'https://wa.me/' . $store_digits . '?text=' . rawurlencode($text);
}

function restore_stock_for_order(mysqli $conn, int $order_id): void {
    $q = $conn->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ? AND product_id IS NOT NULL');
    $q->bind_param('i', $order_id);
    $q->execute();
    $res = $q->get_result();
    $upd = $conn->prepare('UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ?');
    while ($row = $res->fetch_assoc()) {
        $pid = (int) $row['product_id'];
        $qty = (int) $row['quantity'];
        if ($pid > 0 && $qty > 0) {
            $upd->bind_param('ii', $qty, $pid);
            $upd->execute();
        }
    }
}

function deduct_stock_for_order(mysqli $conn, int $order_id): void {
    $q = $conn->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ? AND product_id IS NOT NULL');
    $q->bind_param('i', $order_id);
    $q->execute();
    $res = $q->get_result();
    $upd = $conn->prepare('UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?');
    while ($row = $res->fetch_assoc()) {
        $pid = (int) $row['product_id'];
        $qty = (int) $row['quantity'];
        if ($pid > 0 && $qty > 0) {
            $upd->bind_param('ii', $qty, $pid);
            $upd->execute();
        }
    }
}

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit();
}

// Check admin login
function check_admin() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        redirect('login.php');
    }
}

/** Keys never shown on the storefront (internal / cost fields). */
function product_spec_blocked_keys(): array {
    return [
        'purchase_rate',
        'purchase rate',
        'purchase price',
        'cost price',
        'buying price',
    ];
}

function product_specs_rows_from_assoc(array $json, array $blocked_keys): array {
    $out = [];
    foreach ($json as $k => $v) {
        if (!is_string($k) || (!is_scalar($v) && $v !== null)) {
            continue;
        }
        $key = trim((string) $k);
        $key_l = strtolower($key);
        if (in_array($key_l, $blocked_keys, true)) {
            continue;
        }
        $out[] = [$key, trim((string) $v)];
    }
    return $out;
}

function product_specs_parse_lines(string $text, array $blocked_keys): array {
    $text = trim($text);
    if ($text === '') {
        return [];
    }
    $lines = preg_split("/\\r\\n|\\r|\\n/", $text) ?: [];
    $out = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if (preg_match('/^[-•]\\s+/', $line)) {
            $line = preg_replace('/^[-•]\\s+/', '', $line);
        }

        if (strpos($line, "\t") !== false) {
            [$k, $v] = array_map('trim', explode("\t", $line, 2));
            if ($k !== '' && $v !== '') {
                if (!in_array(strtolower($k), $blocked_keys, true)) {
                    $out[] = [$k, $v];
                }
            }
            continue;
        }

        if (preg_match('/^(.+?)\\s{2,}(.+)$/', $line, $m)) {
            $k = trim($m[1]);
            $v = trim($m[2]);
            if ($k !== '' && $v !== '') {
                $out[] = [$k, $v];
            }
            continue;
        }

        if (preg_match('/^(.+?):\\s*(.+)$/', $line, $m)) {
            $k = trim($m[1]);
            $v = trim($m[2]);
            if (in_array(strtolower($k), $blocked_keys, true)) {
                continue;
            }
            if ($k !== '' && $v !== '') {
                $out[] = [$k, $v];
            }
        }
    }
    return $out;
}

function product_specs_dedupe(array $rows): array {
    $seen = [];
    $out = [];
    foreach ($rows as $pair) {
        if (!is_array($pair) || count($pair) < 2) {
            continue;
        }
        $k = trim((string) $pair[0]);
        $v = trim((string) $pair[1]);
        $kl = strtolower($k);
        if ($kl === '' || $v === '') {
            continue;
        }
        if (isset($seen[$kl])) {
            continue;
        }
        $seen[$kl] = true;
        $out[] = [$k, $v];
    }
    return $out;
}

/**
 * Parse `products.details` into label/value rows (whole JSON, embedded `{...}`, or line-based).
 */
function parse_product_specs_from_details(string $details): array {
    $details = trim($details);
    if ($details === '') {
        return [];
    }
    $blocked = product_spec_blocked_keys();
    $rows = [];

    $whole = json_decode($details, true);
    if (is_array($whole) && $whole !== [] && array_keys($whole) !== range(0, count($whole) - 1)) {
        $rows = array_merge($rows, product_specs_rows_from_assoc($whole, $blocked));
        return product_specs_dedupe($rows);
    }

    $remainder = $details;
    $start = strpos($details, '{');
    $end = strrpos($details, '}');
    if ($start !== false && $end !== false && $end > $start) {
        $jsonStr = substr($details, $start, $end - $start + 1);
        $obj = json_decode($jsonStr, true);
        if (is_array($obj) && $obj !== [] && array_keys($obj) !== range(0, count($obj) - 1)) {
            $rows = array_merge($rows, product_specs_rows_from_assoc($obj, $blocked));
            $remainder = substr($details, 0, $start) . substr($details, $end + 1);
            $remainder = trim($remainder, " \t\n\r\0\x0B,+");
        }
    }

    $rows = array_merge($rows, product_specs_parse_lines($remainder, $blocked));
    return product_specs_dedupe($rows);
}

/** Spec rows from `details` plus structured component columns; each label shown at most once. */
function get_product_spec_rows(array $product): array {
    $rows = parse_product_specs_from_details((string) ($product['details'] ?? ''));

    $extras = [
        'Component type' => $product['component_type'] ?? '',
        'Value' => $product['value'] ?? '',
        'Unit' => $product['unit'] ?? '',
        'Tolerance' => $product['tolerance'] ?? '',
        'Voltage rating' => $product['voltage_rating'] ?? '',
        'Current rating' => $product['current_rating'] ?? '',
        'Package type' => $product['package_type'] ?? '',
    ];
    foreach ($extras as $label => $val) {
        $val = trim((string) $val);
        if ($val !== '') {
            $rows[] = [$label, $val];
        }
    }

    return product_specs_dedupe($rows);
}

/** WhatsApp bubble icon (SVG) for branded buttons; use with .btn-whatsapp / .btn-whatsapp-outline. */
function html_whatsapp_icon_svg(int $size = 24): string {
    $s = max(16, min(32, $size));
    return '<svg class="wa-btn-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="currentColor" aria-hidden="true"><path d="M17.498 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
}
?>
