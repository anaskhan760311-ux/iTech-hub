<?php
/**
 * iTech Hub — Update an order's delivery status (admin only).
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../frontend/Admin/manage-orders.php');
}

$orderId = (int)($_POST['order_id'] ?? 0);
$status  = trim($_POST['status'] ?? '');

$allowedStatuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

if ($orderId <= 0 || !in_array($status, $allowedStatuses, true)) {
    set_flash('error', 'Invalid order or status.');
    redirect('../../frontend/Admin/manage-orders.php');
}

try {
    $stmt = db()->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->execute([$status, $orderId]);
    if ($stmt->rowCount() === 0) {
        $exists = db()->prepare('SELECT 1 FROM orders WHERE id = ?');
        $exists->execute([$orderId]);
        if (!$exists->fetchColumn()) {
            set_flash('error', 'Order not found.');
        } else {
            set_flash('success', 'Order status is already ' . e($status) . '.');
        }
    } else {
        set_flash('success', 'Order status updated to ' . e($status) . '.');
    }
} catch (PDOException $e) {
    set_flash('error', 'Could not update order status: ' . e($e->getMessage()));
}

redirect('../../frontend/Admin/manage-orders.php');
