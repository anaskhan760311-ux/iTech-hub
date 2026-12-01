<?php
/**
 * iTech Hub — Add or update a product (admin only).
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

$id        = (int)($_POST['id'] ?? 0);
$name      = trim($_POST['name'] ?? '');
$category  = trim($_POST['category'] ?? '');
$brand     = trim($_POST['brand'] ?? '');
$basePrice = (float)($_POST['base_price'] ?? 0);
$stock     = (int)($_POST['stock'] ?? 0);
$warranty  = trim($_POST['warranty'] ?? '');
$specs     = trim($_POST['specs'] ?? '');
$sku       = trim($_POST['sku'] ?? '');
$image     = trim($_POST['image'] ?? '');
$delivery  = trim($_POST['delivery'] ?? '');

$errors = [];
if ($name === '')      { $errors[] = 'Product name is required.'; }
if ($category === '')  { $errors[] = 'Category is required.'; }
if ($brand === '')     { $errors[] = 'Brand is required.'; }
if ($basePrice < 0)    { $errors[] = 'Base price must be zero or more.'; }
if ($stock < 0)        { $errors[] = 'Stock must be zero or more.'; }
if (!in_array($category, ['iphones', 'macbooks', 'windows-laptops', 'accessories'], true)) {
    $errors[] = 'Invalid category.';
}

if (!empty($errors)) {
    set_flash('error', implode(' ', $errors));
    $query = $id > 0 ? '?edit=' . $id : '';
    redirect('../../frontend/Admin/manage-products.php' . $query);
}

// Normalize optional fields: empty string -> NULL.
$image  = $image === ''  ? null : $image;
$sku    = $sku === ''    ? null : $sku;
$warranty = $warranty === '' ? null : $warranty;
$delivery = $delivery === '' ? null : $delivery;
$specs  = $specs === ''  ? null : $specs;

try {
    if ($id > 0) {
        $stmt = db()->prepare(
            'UPDATE products
             SET name = ?, category = ?, brand = ?, base_price = ?, stock = ?,
                 warranty = ?, specs = ?, sku = ?, image = ?, delivery = ?
             WHERE id = ?'
        );
        $stmt->execute([$name, $category, $brand, $basePrice, $stock, $warranty, $specs, $sku, $image, $delivery, $id]);
        set_flash('success', 'Product updated successfully.');
    } else {
        if ($sku === null) {
            $sku = 'ITH-' . strtoupper(preg_replace('/[^A-Za-z0-9]+/', '', $name)) . '-' . uniqid();
        }
        $stmt = db()->prepare(
            'INSERT INTO products
                (name, category, brand, base_price, stock, warranty, specs, sku, image, delivery)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$name, $category, $brand, $basePrice, $stock, $warranty, $specs, $sku, $image, $delivery]);
        set_flash('success', 'Product added successfully.');
    }
} catch (PDOException $e) {
    set_flash('error', 'Could not save product: ' . e($e->getMessage()));
    $query = $id > 0 ? '?edit=' . $id : '';
    redirect('../../frontend/Admin/manage-products.php' . $query);
}

redirect('../../frontend/Admin/manage-products.php');
