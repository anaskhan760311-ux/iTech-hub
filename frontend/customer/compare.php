<?php
$pageTitle = 'Compare Devices';

$catalogMap = $catalogMap ?? [
    1 => ['name' => 'MacBook Air 15" (M3)', 'brand' => 'Apple', 'price' => 114900, 'processor' => 'Apple M3 (8-Core CPU)', 'memory' => '8GB – 24GB Unified', 'storage' => '256GB – 1TB SSD', 'display' => '15.3" Liquid Retina', 'warranty' => '1-Year Apple Warranty'],
    2 => ['name' => 'iPhone 16 Pro', 'brand' => 'Apple', 'price' => 119900, 'processor' => 'Apple A18 Pro', 'memory' => '8GB RAM', 'storage' => '128GB – 1TB', 'display' => '6.3" Super Retina XDR', 'warranty' => '1-Year Apple Warranty'],
    3 => ['name' => 'ThinkPad X1 Carbon Gen 12', 'brand' => 'Lenovo', 'price' => 142000, 'processor' => 'Intel Core Ultra 7', 'memory' => '16GB – 32GB LPDDR5x', 'storage' => '512GB – 2TB NVMe', 'display' => '14" 2.8K OLED', 'warranty' => '1-Year Onsite Warranty'],
    4 => ['name' => 'USB-C 100W GaN Fast Charger', 'brand' => 'iTech Essentials', 'price' => 3499, 'processor' => 'GaN PD 3.0', 'memory' => 'N/A', 'storage' => '3-Port Adapter', 'display' => 'N/A', 'warranty' => '1-Year Replacement Warranty'],
    5 => ['name' => 'MacBook Pro 14" (M4)', 'brand' => 'Apple', 'price' => 169900, 'processor' => 'Apple M4 (10-Core CPU)', 'memory' => '16GB – 32GB Unified', 'storage' => '512GB – 2TB SSD', 'display' => '14.2" Liquid Retina XDR', 'warranty' => '1-Year Apple Warranty']
];

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Compare Devices</h1>
                <p class="muted-text">Select 2 devices to view specifications side-by-side.</p>
            </div>
            <button type="button" class="btn btn-ghost" id="clearCompareBtn">Clear Selection</button>
        </div>

        <div class="compare-picker card">
            <label for="compareAddSelect">Add a product to comparison:</label>
            <div class="picker-row">
                <select id="compareAddSelect">
                    <option value="">-- Choose a device --</option>
                    <?php foreach ($catalogMap as $id => $dev): ?>
                        <option value="<?= (int)$id ?>"><?= htmlspecialchars($dev['name']) ?> (&#8377;<?= number_format((float)$dev['price']) ?>)</option>
                    <?php endforeach; ?>
                </select>
                <button type="button" class="btn btn-primary btn-sm" id="addSelectedCompareBtn">Add Device</button>
            </div>
        </div>

        <div id="compareTableContainer" class="table-responsive"></div>

        <script id="catalogJsonData" type="application/json"><?= json_encode($catalogMap, JSON_HEX_TAG | JSON_HEX_APOS) ?></script>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>