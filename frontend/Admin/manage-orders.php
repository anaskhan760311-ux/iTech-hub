<?php
$pageTitle = 'Manage Orders';

require_once __DIR__ . '/../../backend/includes/functions.php';
require_admin();

$ordersQuery = db()->query(
    'SELECT id, order_code, customer_name AS customer, payment_method AS payment,
            total_amount AS total, status
     FROM orders
     ORDER BY created_at DESC, id DESC'
);
$ordersList = $ordersQuery->fetchAll();

$statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Manage Orders</h1>
                <p class="muted-text">View customer orders and update delivery status.</p>
            </div>
            <a href="dashboard.php" class="btn btn-ghost btn-sm">&larr; Dashboard</a>
        </div>

        <div class="page-head">
            <div></div>
            <a href="../../backend/actions/orders_export_csv.php" class="btn btn-outline btn-sm">Export CSV</a>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order Code</th>
                            <th>Customer</th>
                            <th>Payment</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Update Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ordersList as $ord): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($ord['order_code']) ?></strong></td>
                                <td><?= htmlspecialchars($ord['customer']) ?></td>
                                <td><?= htmlspecialchars(strtoupper(str_replace('_', ' ', $ord['payment']))) ?></td>
                                <td>&#8377;<?= number_format((float)$ord['total']) ?></td>
                                <td><span class="status-pill"><?= htmlspecialchars($ord['status']) ?></span></td>
                                <td>
                                    <form action="../../backend/actions/order_status_update.php" method="POST" class="inline-form">
                                        <input type="hidden" name="order_id" value="<?= (int)$ord['id'] ?>">
                                        <select name="status" class="select-sm">
                                            <?php foreach ($statuses as $st): ?>
                                                <option value="<?= $st ?>" <?= $ord['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="../../backend/actions/order_delete.php" method="POST" class="inline-form" onsubmit="return confirm('Delete this order? Stock will be restored.');">
                                        <input type="hidden" name="order_id" value="<?= (int)$ord['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$ordersList): ?>
                            <tr><td colspan="7" class="muted-text">No orders have been placed yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
