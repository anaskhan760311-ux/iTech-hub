<?php
$pageTitle = 'Product Catalog';

require_once __DIR__ . '/../../backend/includes/functions.php';

$selectedCategory = $_GET['category'] ?? '';
$selectedBrand    = $_GET['brand'] ?? '';
$searchQuery      = trim($_GET['q'] ?? '');
$sortBy           = $_GET['sort'] ?? 'featured';

$products = $products ?? [
    [
        'id'       => 1,
        'name'     => 'MacBook Air 15" (M3)',
        'brand'    => 'Apple',
        'category' => 'macbooks',
        'price'    => 114900,
        'warranty' => '1-Year Apple Warranty',
        'specs'    => '8-Core CPU, 10-Core GPU, 15.3" Liquid Retina',
        'img'      => '../../images/products/mac15.jpg'
    ],
    [
        'id'       => 2,
        'name'     => 'iPhone 16 Pro',
        'brand'    => 'Apple',
        'category' => 'iphones',
        'price'    => 119900,
        'warranty' => '1-Year Apple Warranty',
        'specs'    => 'A18 Pro, 6.3" Super Retina XDR, Pro Camera',
        'img'      => '../../images/products/iphone16.jpg'
    ],
    [
        'id'       => 3,
        'name'     => 'ThinkPad X1 Carbon Gen 12',
        'brand'    => 'Lenovo',
        'category' => 'windows-laptops',
        'price'    => 142000,
        'warranty' => '1-Year Onsite Warranty',
        'specs'    => 'Core Ultra 7, 14" OLED, 1.09kg',
        'img'      => '../../images/products/thinkpad.jpg'
    ],
    [
        'id'       => 4,
        'name'     => 'USB-C 100W GaN Fast Charger',
        'brand'    => 'iTech Essentials',
        'category' => 'accessories',
        'price'    => 3499,
        'warranty' => '1-Year Replacement',
        'specs'    => '3 Ports, PD 3.0 Fast Charge',
        'img'      => '../../images/products/USB.jpg'
    ],
    [
        'id'       => 5,
        'name'     => 'MacBook Pro 14" (M4)',
        'brand'    => 'Apple',
        'category' => 'macbooks',
        'price'    => 169900,
        'warranty' => '1-Year Apple Warranty',
        'specs'    => '10-Core CPU, 10-Core GPU, Liquid Retina XDR',
        'img'      => '../../images/products/mac14.jpg'
    ],
    [
        'id'       => 6,
        'name'     => 'ASUS Zenbook 14 OLED',
        'brand'    => 'ASUS',
        'category' => 'windows-laptops',
        'price'    => 89990,
        'warranty' => '1-Year Manufacturer Warranty',
        'specs'    => 'Core Ultra 5, 14" 120Hz OLED, Slim Metal',
        'img'      => '../../images/products/ASUS.jpg'
    ]
];

// Use the same database catalog that the admin product form saves to.
$catalogStmt = db()->query(
    'SELECT id, name, brand, category, base_price, warranty, specs, image
     FROM products
     WHERE is_active = 1
     ORDER BY id'
);
$databaseProducts = $catalogStmt->fetchAll();
if ($databaseProducts) {
    $products = array_map(static function (array $product): array {
        return [
            'id'       => (int)$product['id'],
            'name'     => $product['name'],
            'brand'    => $product['brand'],
            'category' => $product['category'],
            'price'    => (float)$product['base_price'],
            'warranty' => $product['warranty'] ?: 'Manufacturer Warranty',
            'specs'    => $product['specs'] ?: 'Product details coming soon.',
            'img'      => $product['image'] ?: match ($product['category']) {
                'iphones' => '../../images/products/iphone16.jpg',
                'macbooks' => '../../images/products/mac15.jpg',
                'windows-laptops' => '../../images/products/thinkpad.jpg',
                default => '../../images/products/USB.jpg',
            },
        ];
    }, $databaseProducts);
}

$filtered = array_filter($products, function ($p) use ($selectedCategory, $selectedBrand, $searchQuery) {
    if ($selectedCategory !== '' && $p['category'] !== $selectedCategory) {
        return false;
    }
    if ($selectedBrand !== '' && strcasecmp($p['brand'], $selectedBrand) !== 0) {
        return false;
    }
    if ($searchQuery !== '') {
        $haystack = strtolower($p['name'] . ' ' . $p['brand'] . ' ' . $p['specs']);
        if (strpos($haystack, strtolower($searchQuery)) === false) {
            return false;
        }
    }
    return true;
});

if ($sortBy === 'price_asc') {
    usort($filtered, fn($a, $b) => $a['price'] <=> $b['price']);
} elseif ($sortBy === 'price_desc') {
    usort($filtered, fn($a, $b) => $b['price'] <=> $a['price']);
}

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Devices &amp; Accessories</h1>
                <p class="muted-text">Showing <?= count($filtered) ?> item(s)</p>
            </div>
            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                <a href="../Admin/manage-products.php" class="btn btn-primary">+ Add Device</a>
            <?php endif; ?>
        </div>

        <form method="GET" action="products.php" class="filter-bar card">
            <div class="filter-group">
                <label for="filterCategory">Category</label>
                <select name="category" id="filterCategory">
                    <option value="">All Categories</option>
                    <option value="iphones" <?= $selectedCategory === 'iphones' ? 'selected' : '' ?>>iPhones</option>
                    <option value="macbooks" <?= $selectedCategory === 'macbooks' ? 'selected' : '' ?>>MacBooks</option>
                    <option value="windows-laptops" <?= $selectedCategory === 'windows-laptops' ? 'selected' : '' ?>>Windows Laptops</option>
                    <option value="accessories" <?= $selectedCategory === 'accessories' ? 'selected' : '' ?>>Accessories</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="filterBrand">Brand</label>
                <select name="brand" id="filterBrand">
                    <option value="">All Brands</option>
                    <option value="Apple" <?= $selectedBrand === 'Apple' ? 'selected' : '' ?>>Apple</option>
                    <option value="Lenovo" <?= $selectedBrand === 'Lenovo' ? 'selected' : '' ?>>Lenovo</option>
                    <option value="ASUS" <?= $selectedBrand === 'ASUS' ? 'selected' : '' ?>>ASUS</option>
                    <option value="iTech Essentials" <?= $selectedBrand === 'iTech Essentials' ? 'selected' : '' ?>>iTech Essentials</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="filterQuery">Keyword</label>
                <input type="text" name="q" id="filterQuery" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Model or spec...">
            </div>

            <div class="filter-group">
                <label for="filterSort">Sort By</label>
                <select name="sort" id="filterSort">
                    <option value="featured" <?= $sortBy === 'featured' ? 'selected' : '' ?>>Featured</option>
                    <option value="price_asc" <?= $sortBy === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sortBy === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Apply</button>
                <a href="products.php" class="btn btn-ghost">Reset</a>
            </div>
        </form>

        <?php if (empty($filtered)): ?>
            <div class="empty-state card">
                <h3>No matching products found</h3>
                <p class="muted-text">Try clearing your filters or searching with another keyword.</p>
                <a href="products.php" class="btn btn-primary">Reset Filters</a>
            </div>
        <?php else: ?>
            <div class="grid-3">
                <?php foreach ($filtered as $item): ?>
                    <article class="card product-card">
                        <img src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="img-placeholder card-img">
                        <div class="card-meta">
                            <span><?= htmlspecialchars($item['brand']) ?></span>
                            <span><?= htmlspecialchars($item['warranty']) ?></span>
                        </div>
                        <h3><a href="product-details.php?id=<?= (int)$item['id'] ?>"><?= htmlspecialchars($item['name']) ?></a></h3>
                        <p class="card-specs"><?= htmlspecialchars($item['specs']) ?></p>
                        <div class="card-price">&#8377;<?= number_format((float)$item['price']) ?></div>
                        <div class="card-actions">
                            <a href="product-details.php?id=<?= (int)$item['id'] ?>" class="btn btn-primary btn-sm">Configure &amp; Buy</a>
                            <button type="button" class="btn btn-outline btn-sm compare-toggle-btn" data-product-id="<?= (int)$item['id'] ?>">Compare</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
