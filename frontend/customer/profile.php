<?php
$pageTitle = 'My Orders';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../backend/includes/functions.php';

require_login();

$userId = (int)($_SESSION['user']['id'] ?? 0);
$userEmail = trim((string)($_SESSION['user']['email'] ?? ''));
$ordersStmt = db()->prepare(
    'SELECT o.id, o.order_code, DATE(o.created_at) AS date,
            o.total_amount AS total, o.status,
            COALESCE(items.items_summary, "") AS items_summary
     FROM orders AS o
     LEFT JOIN (
         SELECT order_id,
                GROUP_CONCAT(
                    CONCAT(product_name,
                        IF(variant IS NOT NULL AND variant <> "", CONCAT(" (", variant, ")"), ""),
                        " × ", qty
                    ) ORDER BY id SEPARATOR ", "
                ) AS items_summary
         FROM order_items
         GROUP BY order_id
     ) AS items ON items.order_id = o.id
     WHERE o.user_id = ? OR LOWER(o.email) = LOWER(?)
     ORDER BY o.created_at DESC, o.id DESC'
);
$ordersStmt->execute([$userId, $userEmail]);
$orders = $ordersStmt->fetchAll();

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container">
        <?php if (($msg = get_flash('success')) !== null): ?>
            <div class="alert alert-success"><?= e($msg) ?></div>
        <?php endif; ?>
        <?php if (($msg = get_flash('error')) !== null): ?>
            <div class="alert alert-error"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="page-head">
            <div>
                <h1>My Orders</h1>
                <p class="muted-text">Track the status and details of your orders.</p>
            </div>
        </div>

        <div class="card orders-card">
            <h3>Order History</h3>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($ord['order_code']) ?></strong></td>
                                <td><?= htmlspecialchars($ord['date']) ?></td>
                                <td><?= htmlspecialchars($ord['items_summary']) ?></td>
                                <td>&#8377;<?= number_format((float)$ord['total']) ?></td>
                                <td><span class="status-pill"><?= htmlspecialchars($ord['status']) ?></span></td>
                                <td>
                                    <?php if (in_array($ord['status'], ['Pending', 'Processing'], true)): ?>
                                        <form action="../../backend/actions/order_cancel.php" method="POST" class="inline-form" onsubmit="return confirm('Cancel this order? Stock will be restored.');">
                                            <input type="hidden" name="order_id" value="<?= (int)($ord['id'] ?? 0) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="muted-text">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$orders): ?>
                            <tr><td colspan="6" class="muted-text">You have no orders yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
