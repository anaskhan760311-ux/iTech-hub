<?php
$pageTitle = 'Shopping Cart';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cartItems = $_SESSION['cart'] ?? [];
$cartProductImages = [
    1 => '../../images/products/mac15.jpg',
    2 => '../../images/products/iphone16.jpg',
    3 => '../../images/products/thinkpad.jpg',
    4 => '../../images/products/USB.jpg',
    5 => '../../images/products/mac14.jpg',
    6 => '../../images/products/ASUS.jpg',
];
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += ((float)($item['price'] ?? 0)) * ((int)($item['qty'] ?? 1));
}
$total = $subtotal;

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container">
        <h1>Shopping Cart</h1>

        <?php if (empty($cartItems)): ?>
            <div class="empty-state card">
                <h3>Your cart is currently empty</h3>
                <p class="muted-text">Explore our iPhones, MacBooks, Windows laptops, and accessories to get started.</p>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-items card">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product &amp; Configuration</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $key => $item): ?>
                                <?php
                                $unitPrice = (float)($item['price'] ?? 0);
                                $qty = (int)($item['qty'] ?? 1);
                                $lineTotal = $unitPrice * $qty;
                                ?>
                                <tr>
                                    <td>
                                        <div class="cart-prod-row">
                                            <img src="<?= htmlspecialchars($item['image'] ?? $cartProductImages[(int)($item['id'] ?? 0)] ?? '../../images/logo.svg') ?>" alt="<?= htmlspecialchars($item['name'] ?? 'Product') ?>" class="img-placeholder cart-thumb">
                                            <div>
                                                <strong><?= htmlspecialchars($item['name'] ?? 'Configured Device') ?></strong>
                                                <?php if (!empty($item['variant'])): ?>
                                                    <div class="muted-text"><?= htmlspecialchars($item['variant']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>&#8377;<?= number_format($unitPrice) ?></td>
                                    <td>
                                        <form action="../../backend/actions/cart_handler.php" method="POST" class="inline-form">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="item_key" value="<?= htmlspecialchars((string)$key) ?>">
                                            <input type="number" name="qty" value="<?= $qty ?>" min="1" max="10" class="input-qty-sm">
                                            <button type="submit" class="btn btn-outline btn-sm">Update</button>
                                        </form>
                                    </td>
                                    <td><strong>&#8377;<?= number_format($lineTotal) ?></strong></td>
                                    <td>
                                        <form action="../../backend/actions/cart_handler.php" method="POST" class="inline-form">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="item_key" value="<?= htmlspecialchars((string)$key) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <aside class="cart-summary card">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>&#8377;<?= number_format($subtotal) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery</span>
                        <span>Free</span>
                    </div>
                    <hr>
                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span>&#8377;<?= number_format($total) ?></span>
                    </div>
                    <a href="checkout.php" class="btn btn-primary btn-block">Proceed to Checkout</a>
                    <a href="products.php" class="btn btn-ghost btn-block">Continue Shopping</a>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
