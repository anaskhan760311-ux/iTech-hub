<?php
$pageTitle = 'Checkout';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../backend/includes/functions.php';

// Guests cannot proceed to checkout — they must sign in first.
if (!is_logged_in()) {
    redirect('../../frontend/customer/login.php?error=' . urlencode('Please sign in to continue to checkout.') . '&redirect_to=' . urlencode('../../frontend/customer/checkout.php'));
}

$cartItems = $_SESSION['cart'] ?? [];
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += ((float)($item['price'] ?? 0)) * ((int)($item['qty'] ?? 1));
}

$savedUser = $_SESSION['user'] ?? [];

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container">
        <h1>Checkout</h1>

        <div class="checkout-grid">
            <form action="../../backend/actions/place_order.php" method="POST" id="checkoutForm" class="card checkout-form">
                <h3>Delivery Address</h3>

                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="full_name" required value="<?= htmlspecialchars($savedUser['name'] ?? '') ?>" placeholder="Enter recipient name">
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($savedUser['email'] ?? '') ?>" placeholder="you@example.com">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required pattern="[0-9+\-\s]{10,15}" placeholder="10-digit mobile number">
                    </div>
                </div>

                <div class="form-group">
                    <label for="addressLine">Street Address / Apartment</label>
                    <textarea id="addressLine" name="address" rows="3" required placeholder="House/flat no., street, landmark"></textarea>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state" required>
                    </div>
                    <div class="form-group">
                        <label for="pincode">Postal / PIN Code</label>
                        <input type="text" id="pincode" name="pincode" required pattern="[0-9]{6}" placeholder="6-digit PIN">
                    </div>
                </div>

                <h3>Payment Method</h3>
                <div class="payment-options">
                    <label class="radio-card">
                        <input type="radio" name="payment_method" value="upi" checked>
                        <span><strong>UPI</strong> — Instant payment via UPI app</span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="payment_method" value="card_emi">
                        <span><strong>Credit / Debit Card &amp; EMI</strong> — Monthly installments</span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="payment_method" value="cod">
                        <span><strong>Cash on Delivery</strong> — Pay upon delivery</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Place Order (&#8377;<?= number_format($subtotal) ?>)</button>
            </form>

            <aside class="card order-preview">
                <h3>Order Summary</h3>
                <?php if (empty($cartItems)): ?>
                    <p class="muted-text">No items in cart. <a href="products.php">Add products</a>.</p>
                <?php else: ?>
                    <ul class="preview-list">
                        <?php foreach ($cartItems as $item): ?>
                            <li>
                                <div>
                                    <strong><?= htmlspecialchars($item['name'] ?? 'Item') ?></strong>
                                    <span class="muted-text">x<?= (int)($item['qty'] ?? 1) ?></span>
                                    <?php if (!empty($item['variant'])): ?>
                                        <div class="muted-text"><?= htmlspecialchars($item['variant']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <span>&#8377;<?= number_format(((float)($item['price'] ?? 0)) * ((int)($item['qty'] ?? 1))) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <hr>
                    <div class="summary-row summary-total">
                        <span>Grand Total</span>
                        <span>&#8377;<?= number_format($subtotal) ?></span>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>