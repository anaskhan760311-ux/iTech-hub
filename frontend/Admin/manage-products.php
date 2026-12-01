<?php
$pageTitle = 'Manage Products';

require_once __DIR__ . '/../../backend/includes/functions.php';
require_admin();

$productsList = $productsList ?? [
    ['id' => 1, 'name' => 'MacBook Air 15" (M3)', 'category' => 'macbooks', 'brand' => 'Apple', 'base_price' => 114900, 'stock' => 8],
    ['id' => 2, 'name' => 'iPhone 16 Pro', 'category' => 'iphones', 'brand' => 'Apple', 'base_price' => 119900, 'stock' => 3],
    ['id' => 3, 'name' => 'ThinkPad X1 Carbon Gen 12', 'category' => 'windows-laptops', 'brand' => 'Lenovo', 'base_price' => 142000, 'stock' => 6]
];

$editItem = null;
if (isset($_GET['edit'])) {
    foreach ($productsList as $item) {
        if ((int)$item['id'] === (int)$_GET['edit']) {
            $editItem = $item;
            break;
        }
    }
}

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container">
        <?php if (($message = get_flash('success')) !== null): ?>
            <div class="alert alert-success">
                <?= e($message) ?>
                <a href="../customer/products.php" class="btn btn-primary btn-sm" style="margin-left: 12px;">View Products</a>
            </div>
        <?php endif; ?>
        <?php if (($message = get_flash('error')) !== null): ?>
            <div class="alert alert-error"><?= e($message) ?></div>
        <?php endif; ?>

        <div class="page-head">
            <div>
                <h1>Manage Products &amp; Variants</h1>
                <p class="muted-text">Add, edit, or delete products and stock variants.</p>
            </div>
            <a href="dashboard.php" class="btn btn-ghost btn-sm">&larr; Dashboard</a>
        </div>

        <div class="admin-two-col">
            <div class="card">
                <h3><?= $editItem ? 'Edit Product #' . (int)$editItem['id'] : 'Add Product' ?></h3>
                <form action="../../backend/actions/product_save.php" method="POST">
                    <input type="hidden" name="id" value="<?= $editItem ? (int)$editItem['id'] : '' ?>">

                    <div class="form-group">
                        <label for="prodName">Product Name</label>
                        <input type="text" id="prodName" name="name" required value="<?= htmlspecialchars($editItem['name'] ?? '') ?>" placeholder="e.g., MacBook Air 13 M3">
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="prodCategory">Category</label>
                            <select id="prodCategory" name="category" required>
                                <option value="iphones" <?= ($editItem['category'] ?? '') === 'iphones' ? 'selected' : '' ?>>iPhones</option>
                                <option value="macbooks" <?= ($editItem['category'] ?? '') === 'macbooks' ? 'selected' : '' ?>>MacBooks</option>
                                <option value="windows-laptops" <?= ($editItem['category'] ?? '') === 'windows-laptops' ? 'selected' : '' ?>>Windows Laptops</option>
                                <option value="accessories" <?= ($editItem['category'] ?? '') === 'accessories' ? 'selected' : '' ?>>Accessories</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="prodBrand">Brand</label>
                            <input type="text" id="prodBrand" name="brand" required value="<?= htmlspecialchars($editItem['brand'] ?? '') ?>" placeholder="Apple, Lenovo, ASUS...">
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="prodPrice">Base Price (&#8377;)</label>
                            <input type="number" id="prodPrice" name="base_price" min="0" step="1" required value="<?= htmlspecialchars((string)($editItem['base_price'] ?? '')) ?>">
                        </div>
                        <div class="form-group">
                            <label for="prodStock">Stock</label>
                            <input type="number" id="prodStock" name="stock" min="0" required value="<?= htmlspecialchars((string)($editItem['stock'] ?? '10')) ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="prodWarranty">Warranty</label>
                        <input type="text" id="prodWarranty" name="warranty" value="<?= htmlspecialchars($editItem['warranty'] ?? '1-Year Manufacturer Warranty') ?>">
                    </div>

                    <div class="form-group">
                        <label for="prodSpecs">Specs</label>
                        <textarea id="prodSpecs" name="specs" rows="3" placeholder="CPU, RAM, Storage, Display..."><?= htmlspecialchars($editItem['specs'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary"><?= $editItem ? 'Update Product' : 'Save Product' ?></button>
                    <?php if ($editItem): ?>
                        <a href="manage-products.php" class="btn btn-ghost">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card">
                <h3>Catalog Products</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productsList as $p): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                                    <td><?= htmlspecialchars($p['category']) ?></td>
                                    <td>&#8377;<?= number_format((float)$p['base_price']) ?></td>
                                    <td><?= (int)$p['stock'] ?></td>
                                    <td class="action-cell">
                                        <a href="manage-products.php?edit=<?= (int)$p['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                                        <form action="../../backend/actions/product_delete.php" method="POST" class="inline-form" onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
