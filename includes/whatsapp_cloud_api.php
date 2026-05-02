<?php
/**
 * Outbound WhatsApp via Meta Cloud API.
 *
 * The message is sent *from* the WhatsApp Business number linked to
 * `whatsapp_cloud_phone_number_id` *to* the customer's phone (`to` in the API payload).
 *
 * Requires: whatsapp_cloud_token + whatsapp_cloud_phone_number_id in get_settings().
 *
 * Note: Meta may require an approved *message template* for the first message to a user.
 * If text sends fail with a template error, create a utility template in Business Manager
 * and extend this file to send template messages instead of type "text".
 */

function whatsapp_cloud_is_configured(): bool {
    $settings = get_settings();
    $token = trim((string) ($settings['whatsapp_cloud_token'] ?? ''));
    $phone_number_id = trim((string) ($settings['whatsapp_cloud_phone_number_id'] ?? ''));
    return $token !== '' && $phone_number_id !== '';
}

/**
 * Order confirmation text sent *to the customer* (checkout mobile), from your business number via Cloud API.
 */
function build_order_confirmation_whatsapp_body(
    string $customer_display_name,
    string $store_name,
    string $invoice_no,
    string $total_formatted,
    string $pdf_url
): string {
    $name = trim($customer_display_name);
    $name = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $name);
    $name = $name !== '' ? $name : 'Customer';
    if (function_exists('mb_strlen') && mb_strlen($name, 'UTF-8') > 120) {
        $name = mb_substr($name, 0, 120, 'UTF-8');
    } elseif (strlen($name) > 120) {
        $name = substr($name, 0, 120);
    }

    $store = trim($store_name) !== '' ? trim($store_name) : 'TinkerStore';
    $store = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $store);
    if (function_exists('mb_strlen') && mb_strlen($store, 'UTF-8') > 80) {
        $store = mb_substr($store, 0, 80, 'UTF-8');
    }

    return "Hello {$name},\n\n"
        . "Welcome to {$store}!\n\n"
        . "We're happy to inform you that your order has been confirmed.\n\n"
        . "Invoice Number: {$invoice_no}\n"
        . "Total Amount: ₹{$total_formatted}\n\n"
        . "Download your invoice here:\n"
        . "{$pdf_url}\n\n"
        . "We appreciate your support. Looking forward to serving you again!\n"
        . "If you have any questions, feel free to contact us.\n"
        . "Thank you for shopping with {$store}!";
}

/**
 * @return array{success: bool, error: string}
 */
function whatsapp_send_order_confirmation_automated(
    string $customer_display_name,
    string $customer_phone_raw,
    string $invoice_no,
    float $final_amount,
    int $order_id
): array {
    $settings = get_settings();
    $token = trim((string) ($settings['whatsapp_cloud_token'] ?? ''));
    $phone_number_id = trim((string) ($settings['whatsapp_cloud_phone_number_id'] ?? ''));
    $version = trim((string) ($settings['whatsapp_cloud_api_version'] ?? 'v22.0')) ?: 'v22.0';

    if ($token === '' || $phone_number_id === '') {
        return ['success' => false, 'error' => 'not_configured'];
    }

    // Recipient = customer’s WhatsApp (from checkout), never the store number.
    $to = normalize_whatsapp_phone_digits($customer_phone_raw);
    if ($to === null) {
        return ['success' => false, 'error' => 'invalid_phone'];
    }

    $store = (string) ($settings['store_name'] ?? 'TinkerStore');
    $pdf = invoice_public_url($order_id);
    $total = number_format($final_amount, 2);
    $body = build_order_confirmation_whatsapp_body(
        $customer_display_name,
        $store,
        $invoice_no,
        $total,
        $pdf
    );

    if (strlen($body) > 4090) {
        $body = function_exists('mb_substr')
            ? mb_substr($body, 0, 4090, 'UTF-8')
            : substr($body, 0, 4090);
    }

    // Phone number ID = your TinkerStore (business) sender; "to" = customer's WhatsApp.
    $url = 'https://graph.facebook.com/' . rawurlencode($version) . '/' . rawurlencode($phone_number_id) . '/messages';
    $payload = [
        'messaging_product' => 'whatsapp',
        'recipient_type' => 'individual',
        'to' => $to,
        'type' => 'text',
        'text' => [
            'preview_url' => true,
            'body' => $body,
        ],
    ];

    if (!function_exists('curl_init')) {
        error_log('whatsapp_cloud_api: PHP cURL extension required');
        return ['success' => false, 'error' => 'no_curl'];
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    ]);
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $cerr = curl_error($ch);
    curl_close($ch);

    if ($raw === false) {
        error_log('whatsapp_cloud_api curl: ' . $cerr);
        return ['success' => false, 'error' => 'network'];
    }

    $json = json_decode($raw, true);
    if ($code >= 200 && $code < 300 && is_array($json) && isset($json['messages'][0]['id'])) {
        return ['success' => true, 'error' => ''];
    }

    $errMsg = is_array($json) ? ($json['error']['message'] ?? $raw) : $raw;
    error_log('whatsapp_cloud_api HTTP ' . $code . ': ' . (is_string($errMsg) ? $errMsg : json_encode($json)));
    return ['success' => false, 'error' => 'api_error'];
}
