<?php
/**
 * iTech Hub — Cancel an order (customer only).
 * Customers can cancel their own orders when status is Pending or Processing.
 * Stock is restored to the products.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/functions.php';

require_login('../../frontend/customer/login.php?error=' . urlencode('Please sign in to cancel an order.'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../frontend/customer/profile.php');
}

$orderId = (int)($_POST['order_id'] ?? '');
$userId  = (int)($_SESSION['user']['id'] ?? 0);
$userEmail = trim((string)($_SESSION['user']['email'] ?? ''));

if ($orderId <= 0) {
    set_flash('error', 'Invalid order.');
    redirect('../../frontend/customer/profile.php');
}

try {
    // Verify the order belongs to the logged-in customer.
    $stmt = db()->prepare('SELECT id, status, user_id, email FROM orders WHERE id = ? LIMIT 1');
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();

    if (!$order) {
        set_flash('error', 'Order not found.');
        redirect('../../frontend/customer/profile.php');
    }

    if ((int)$order['user_id'] !== $userId && strcasecmp((string)$order['email'], $userEmail) !== 0) {
        set_flash('error', 'You are not authorized to cancel this order.');
        redirect('../../frontend/customer/profile.php');
    }

    if (!in_array($order['status'], ['Pending', 'Processing'], true)) {
        set_flash('error', 'This order cannot be cancelled (status: ' . e($order['status']) . ').');
        redirect('../../frontend/customer/profile.php');
    }

    // Restore stock for each order item.
    $items = db()->prepare('SELECT product_id, qty FROM order_items WHERE order_id = ?');
    $items->execute([$orderId]);
    while ($item = $items->fetch()) {
        if ($item['product_id']) {
            db()->prepare('UPDATE products SET stock = stock + ? WHERE id = ?')
                ->execute([(int)$item['qty'], (int)$item['product_id']]);
        }
    }

    // Cancel the order.
    db()->prepare('UPDATE orders SET status = ? WHERE id = ?')
        ->execute(['Cancelled', $orderId]);

    set_flash('success', 'Order #' . $orderId . ' has been cancelled.');
} catch (PDOException $e) {
    set_flash('error', 'Could not cancel order: ' . e($e->getMessage()));
}

redirect('../../frontend/customer/profile.php');
