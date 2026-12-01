<?php
/**
 * iTech Hub — Delete an order (admin only).
 * Permanently removes an order and its items, restoring product stock.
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

if ($orderId <= 0) {
    set_flash('error', 'Invalid order.');
    redirect('../../frontend/Admin/manage-orders.php');
}

try {
    $pdo = db();
    $pdo->beginTransaction();

    // Lock the order and its items so the stock restoration and deletion stay consistent.
    $order = $pdo->prepare('SELECT id FROM orders WHERE id = ? FOR UPDATE');
    $order->execute([$orderId]);
    if (!$order->fetch()) {
        $pdo->rollBack();
        set_flash('error', 'Order not found.');
        redirect('../../frontend/Admin/manage-orders.php');
    }

    $items = $pdo->prepare('SELECT product_id, qty FROM order_items WHERE order_id = ? FOR UPDATE');
    $items->execute([$orderId]);
    while ($item = $items->fetch()) {
        if ($item['product_id']) {
            $pdo->prepare('UPDATE products SET stock = stock + ? WHERE id = ?')
                ->execute([(int)$item['qty'], (int)$item['product_id']]);
        }
    }

    // Delete order items (cascade via FK, but explicit is fine) then the order.
    $pdo->prepare('DELETE FROM order_items WHERE order_id = ?')->execute([$orderId]);
    $pdo->prepare('DELETE FROM orders WHERE id = ?')->execute([$orderId]);
    $pdo->commit();

    set_flash('success', 'Order #' . $orderId . ' has been deleted.');
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    set_flash('error', 'Could not delete order: ' . e($e->getMessage()));
}

redirect('../../frontend/Admin/manage-orders.php');
