<?php
/**
 * iTech Hub — Place an order from the shopping cart.
 * Saves the orders and order_items records in a transaction, deducts stock,
 * clears the cart, and redirects to the order confirmation page.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/functions.php';

// Only signed-in customers can place orders.
require_login('../../frontend/customer/login.php?error=' . urlencode('Please sign in to place an order.'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../frontend/customer/checkout.php');
}

$cartItems = $_SESSION['cart'] ?? [];
if (!is_array($cartItems) || empty($cartItems)) {
    set_flash('error', 'Your cart is empty.');
    redirect('../../frontend/customer/cart.php');
}

// ----- Collect and validate checkout form fields ---------------------------
$fullName   = trim($_POST['full_name']   ?? '');
$email      = trim($_POST['email']      ?? '');
$phone      = trim($_POST['phone']      ?? '');
$address    = trim($_POST['address']    ?? '');
$city       = trim($_POST['city']       ?? '');
$state      = trim($_POST['state']      ?? '');
$pincode    = trim($_POST['pincode']    ?? '');
$payment    = trim($_POST['payment_method'] ?? '');

$errors = [];
if ($fullName === '')  { $errors[] = 'Full name is required.'; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Please enter a valid email address.'; }
if ($phone === '')     { $errors[] = 'Phone number is required.'; }
if ($address === '')   { $errors[] = 'Delivery address is required.'; }
if ($city === '')      { $errors[] = 'City is required.'; }
if ($state === '')     { $errors[] = 'State is required.'; }
if ($pincode === '')   { $errors[] = 'PIN code is required.'; }
if (!in_array($payment, ['upi', 'card_emi', 'cod'], true)) {
    $errors[] = 'Please select a payment method.';
}

if (!empty($errors)) {
    set_flash('error', implode(' ', $errors));
    redirect('../../frontend/customer/checkout.php');
}

// ----- Compute cart totals -------------------------------------------------
$subtotal = 0.0;
foreach ($cartItems as $item) {
    $subtotal += ((float)($item['price'] ?? 0)) * ((int)($item['qty'] ?? 1));
}
$total = $subtotal; // Delivery is free in this store.

$userId = is_logged_in() ? (int)($_SESSION['user']['id'] ?? 0) : null;
$orderCode = 'ITH-' . date('Ymd') . '-' . strtoupper(substr(uniqid('', true), -6));

try {
    db()->beginTransaction();

    // 1. Create the order record.
    $stmt = db()->prepare(
        'INSERT INTO orders
            (order_code, user_id, customer_name, email, phone, address, city, state, pincode,
             payment_method, subtotal, total_amount, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $orderCode, $userId, $fullName, $email, $phone, $address,
        $city, $state, $pincode, $payment, $subtotal, $total, 'Pending',
    ]);
    $orderId = (int)db()->lastInsertId();

    // 2. Create order items and deduct stock.
    foreach ($cartItems as $item) {
        $productId = (int)($item['id'] ?? 0);
        $qty       = (int)($item['qty'] ?? 1);
        $price     = (float)($item['price'] ?? 0);
        $lineTotal = $price * $qty;

        if ($productId > 0) {
            $stockStmt = db()->prepare('SELECT stock FROM products WHERE id = ? FOR UPDATE');
            $stockStmt->execute([$productId]);
            $stock = (int)($stockStmt->fetchColumn() ?? 0);
            if ($stock < $qty) {
                throw new Exception('Insufficient stock for ' . e($item['name'] ?? 'Item') . '.');
            }
            db()->prepare('UPDATE products SET stock = stock - ? WHERE id = ?')
                ->execute([$qty, $productId]);
        }

        db()->prepare(
            'INSERT INTO order_items
                (order_id, product_id, product_name, variant, price, qty, line_total)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $orderId,
            $productId > 0 ? $productId : null,
            $item['name'] ?? 'Item',
            $item['variant'] ?? null,
            $price,
            $qty,
            $lineTotal,
        ]);
    }

    db()->commit();
} catch (Throwable $e) {
    db()->rollBack();
    set_flash('error', 'Could not place order: ' . e($e->getMessage()));
    redirect('../../frontend/customer/checkout.php');
}

// 3. Clear the cart after a successful order.
$_SESSION['cart'] = [];

redirect(
    sprintf(
        '../../frontend/customer/order-success.php?order_id=%s&total=%.2f&payment=%s',
        urlencode($orderCode),
        $total,
        urlencode($payment)
    )
);
