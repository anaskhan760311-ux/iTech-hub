<?php
$pageTitle = 'Admin Dashboard';

require_once __DIR__ . '/../../backend/includes/functions.php';
require_admin();

$stats = [
    'total_sales' => (float)db()->query(
        "SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status <> 'Cancelled'"
    )->fetchColumn(),
    'total_orders' => (int)db()->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'low_stock_count' => (int)db()->query(
        'SELECT COUNT(*) FROM products WHERE is_active = 1 AND stock <= 5'
    )->fetchColumn(),
    'active_products' => (int)db()->query(
        'SELECT COUNT(*) FROM products WHERE is_active = 1'
    )->fetchColumn(),
];

$lowStockItemsStmt = db()->query(
    'SELECT name, stock FROM products
     WHERE is_active = 1 AND stock <= 5
     ORDER BY stock ASC, name ASC'
);
$lowStockItems = $lowStockItemsStmt->fetchAll();

$recentOrdersStmt = db()->query(
    'SELECT order_code AS id, customer_name AS customer,
            total_amount AS total, status
     FROM orders
     ORDER BY created_at DESC, id DESC
     LIMIT 5'
);
$recentOrders = $recentOrdersStmt->fetchAll();

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>anas Admin Dashboard</h1>
                <p class="muted-text">Sales stats, low-stock alerts, and recent customer orders.</p>
            </div>
            <div class="admin-nav-links">
                <a href="manage-products.php" class="btn btn-primary btn-sm">Manage Products</a>
                <a href="manage-orders.php" class="btn btn-outline btn-sm">Manage Orders</a>
            </div>
        </div>

        <div class="grid-4 stats-grid">
            <div class="card stat-card">
                <span class="muted-text">Total Sales</span>
                <h2>&#8377;<?= number_format((float)$stats['total_sales']) ?></h2>
            </div>
            <div class="card stat-card">
                <span class="muted-text">Total Orders</span>
                <h2><?= (int)$stats['total_orders'] ?></h2>
            </div>
            <div class="card stat-card">
                <span class="muted-text">Low Stock Alerts</span>
                <h2><?= (int)$stats['low_stock_count'] ?></h2>
            </div>
            <div class="card stat-card">
                <span class="muted-text">Active Products</span>
                <h2><?= (int)$stats['active_products'] ?></h2>
            </div>
        </div>

        <div class="admin-two-col">
            <div class="card">
                <h3>Low-Stock Alerts</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Product / Variant</th>
                            <th>Remaining</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lowStockItems as $ls): ?>
                            <tr>
                                <td><?= htmlspecialchars($ls['name']) ?></td>
                                <td><span class="status-pill status-warn"><?= (int)$ls['stock'] ?> left</span></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$lowStockItems): ?>
                            <tr><td colspan="2" class="muted-text">No low-stock products.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h3>Recent Orders</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $ro): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($ro['id']) ?></strong></td>
                                <td><?= htmlspecialchars($ro['customer']) ?></td>
                                <td>&#8377;<?= number_format((float)$ro['total']) ?></td>
                                <td><span class="status-pill"><?= htmlspecialchars($ro['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$recentOrders): ?>
                            <tr><td colspan="4" class="muted-text">No orders have been placed yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
