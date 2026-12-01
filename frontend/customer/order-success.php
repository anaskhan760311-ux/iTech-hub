<?php
$pageTitle = 'Order Confirmed';

$orderId     = htmlspecialchars($_GET['order_id'] ?? 'ITH-' . strtoupper(substr(uniqid(), -6)), ENT_QUOTES, 'UTF-8');
$orderTotal  = isset($_GET['total']) ? (float)$_GET['total'] : 0;
$paymentMode = htmlspecialchars($_GET['payment'] ?? 'UPI', ENT_QUOTES, 'UTF-8');

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container">
        <div class="card success-box">
            <span class="badge badge-success">Order Confirmed</span>
            <h1>Thank You for Shopping at iTech Hub</h1>
            <p class="muted-text">Your order has been received and is being prepared with warranty documentation.</p>

            <div class="receipt-grid">
                <div>
                    <span class="muted-text">Order Reference</span>
                    <strong><?= $orderId ?></strong>
                </div>
                <div>
                    <span class="muted-text">Payment Method</span>
                    <strong><?= strtoupper($paymentMode) ?></strong>
                </div>
                <div>
                    <span class="muted-text">Total Amount</span>
                    <strong>&#8377;<?= number_format($orderTotal) ?></strong>
                </div>
            </div>

            <div class="success-actions">
                <a href="profile.php" class="btn btn-primary">View Order History</a>
                <a href="products.php" class="btn btn-outline">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>