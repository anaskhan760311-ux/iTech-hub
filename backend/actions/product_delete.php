<?php
/**
 * iTech Hub — Delete a product (admin only).
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../frontend/Admin/manage-products.php');
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    set_flash('error', 'Invalid product.');
    redirect('../../frontend/Admin/manage-products.php');
}

try {
    $stmt = db()->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$id]);
    set_flash('success', 'Product deleted successfully.');
} catch (PDOException $e) {
    set_flash('error', 'Could not delete product: ' . e($e->getMessage()));
}

redirect('../../frontend/Admin/manage-products.php');
