<?php
/**
 * iTech Hub — Export all orders as CSV (admin only).
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_admin();

$orders = db()->query(
    'SELECT id, order_code, customer_name, email, phone, address, city, state,
            pincode, payment_method, subtotal, total_amount, status, created_at
     FROM orders
     ORDER BY created_at DESC, id DESC'
)->fetchAll(PDO::FETCH_ASSOC);

$filename = 'orders-' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('X-Content-Type-Options: nosniff');

$output = fopen('php://output', 'wb');
if ($output === false) {
    http_response_code(500);
    exit;
}

fputcsv($output, [
    'Order ID', 'Order Code', 'Customer', 'Email', 'Phone', 'Address', 'City',
    'State', 'Pincode', 'Payment Method', 'Subtotal', 'Total', 'Status', 'Created At',
]);

foreach ($orders as $order) {
    $row = [
        $order['id'], $order['order_code'], $order['customer_name'], $order['email'],
        $order['phone'], $order['address'], $order['city'], $order['state'],
        $order['pincode'], $order['payment_method'], $order['subtotal'],
        $order['total_amount'], $order['status'], $order['created_at'],
    ];

    // Prevent spreadsheet formula execution for untrusted text fields.
    foreach ($row as &$value) {
        if (is_string($value) && preg_match('/^[\s]*[=+@\-]/u', $value)) {
            $value = "'" . $value;
        }
    }
    unset($value);

    fputcsv($output, $row);
}

fclose($output);
