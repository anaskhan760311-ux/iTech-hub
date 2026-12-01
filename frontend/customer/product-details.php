<?php
$loadConfiguratorJs = true;
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 1;

$catalogDetails = [
    1 => [
        'id'          => 1,
        'name'        => 'MacBook Air 15" (M3)',
        'brand'       => 'Apple',
        'category'    => 'MacBooks',
        'sku'         => 'ITH-MBA15-M3',
        'stock'       => 8,
        'base_price'  => 114900,
        'warranty'    => '1-Year Apple Limited Warranty',
        'delivery'    => 'Free Express Delivery in 2–4 Business Days',
        'description' => 'Slim aluminum laptop built for everyday speed, portability, and long battery life.',
        'img'         => '../../images/products/mac15.jpg',
        'specs'       => [
            'Processor'    => 'Apple M3 chip (8-core CPU, 10-core GPU)',
            'Display'      => '15.3-inch Liquid Retina display (2880 x 1864)',
            'Battery'      => 'Up to 18 hours wireless web / movie playback',
            'Connectivity' => 'MagSafe 3, two Thunderbolt / USB 4 ports, Wi-Fi 6E',
            'Operating OS' => 'macOS',
            'Weight'       => '1.51 kg (3.3 pounds)'
        ],
        'ram_options' => [
            ['label' => '8GB Unified Memory', 'delta' => 0],
            ['label' => '16GB Unified Memory', 'delta' => 15000],
            ['label' => '24GB Unified Memory', 'delta' => 30000]
        ],
        'storage_options' => [
            ['label' => '256GB SSD', 'delta' => 0],
            ['label' => '512GB SSD', 'delta' => 15000],
            ['label' => '1TB SSD', 'delta' => 30000]
        ]
    ],
    2 => [
        'id'          => 2,
        'name'        => 'iPhone 16 Pro',
        'brand'       => 'Apple',
        'category'    => 'iPhones',
        'sku'         => 'ITH-IP16P-128',
        'stock'       => 3,
        'base_price'  => 119900,
        'warranty'    => '1-Year Apple Limited Warranty',
        'delivery'    => 'Free Express Delivery in 1–3 Business Days',
        'description' => 'Titanium smartphone powered by A18 Pro with ProMotion OLED display and pro camera system.',
        'img'         => '../../images/products/iphone16.jpg',
        'specs'       => [
            'Processor'    => 'Apple A18 Pro chip (6-core CPU, 6-core GPU)',
            'Display'      => '6.3-inch Super Retina XDR with ProMotion (120Hz)',
            'Camera'       => '48MP Fusion main + 48MP Ultra Wide + 12MP 5x Telephoto',
            'Connectivity' => '5G, Wi-Fi 7, USB-C (USB 3 up to 10Gb/s)',
            'Operating OS' => 'iOS',
            'Build'        => 'Grade 5 Titanium frame with Ceramic Shield front'
        ],
        'ram_options' => [
            ['label' => '8GB RAM', 'delta' => 0]
        ],
        'storage_options' => [
            ['label' => '128GB Storage', 'delta' => 0],
            ['label' => '256GB Storage', 'delta' => 10000],
            ['label' => '512GB Storage', 'delta' => 30000]
        ]
    ],
    3 => [
        'id'          => 3,
        'name'        => 'ThinkPad X1 Carbon Gen 12',
        'brand'       => 'Lenovo',
        'category'    => 'Windows Laptops',
        'sku'         => 'ITH-TPX1-G12',
        'stock'       => 6,
        'base_price'  => 142000,
        'warranty'    => '1-Year Onsite Manufacturer Warranty',
        'delivery'    => 'Free Delivery in 2–5 Business Days',
        'description' => 'Ultralight business laptop featuring a 14-inch 2.8K OLED panel and responsive keyboard.',
        'img'         => '../../images/products/thinkpad.jpg',
        'specs'       => [
            'Processor'    => 'Intel Core Ultra 7 processor',
            'Display'      => '14-inch 2.8K OLED anti-glare display',
            'Battery'      => '57Wh fast-charge battery with USB-C charging',
            'Connectivity' => '2x Thunderbolt 4, 2x USB-A, HDMI 2.1, Wi-Fi 6E',
            'Operating OS' => 'Windows 11 Pro',
            'Weight'       => '1.09 kg starting weight'
        ],
        'ram_options' => [
            ['label' => '16GB LPDDR5x', 'delta' => 0],
            ['label' => '32GB LPDDR5x', 'delta' => 18000]
        ],
        'storage_options' => [
            ['label' => '512GB NVMe SSD', 'delta' => 0],
            ['label' => '1TB NVMe SSD', 'delta' => 12000]
        ]
    ],
    4 => [
        'id'          => 4,
        'name'        => 'USB-C 100W GaN Fast Charger',
        'brand'       => 'iTech Essentials',
        'category'    => 'Accessories',
        'sku'         => 'ITH-GAN100W-BLK',
        'stock'       => 4,
        'base_price'  => 3499,
        'warranty'    => '1-Year Replacement Warranty',
        'delivery'    => 'Free Delivery in 1–3 Business Days',
        'description' => 'Compact Gallium Nitride power adapter for laptops, tablets, and phones with multi-port output.',
        'img'         => '../../images/products/USB.jpg',
        'specs'       => [
            'Output Power' => 'Up to 100W Power Delivery (PD 3.0)',
            'Ports'        => '2x USB-C + 1x USB-A',
            'Technology'   => 'GaN thermal-efficient compact housing',
            'Compatibility'=> 'MacBook, Windows USB-C laptops, iPhone, iPad, Android',
            'Protection'   => 'Over-voltage, over-current, and short-circuit safeguards'
        ],
        'ram_options' => [
            ['label' => '100W 3-Port Adapter', 'delta' => 0]
        ],
        'storage_options' => [
            ['label' => 'Adapter Only', 'delta' => 0],
            ['label' => '+ 2m USB-C 100W Cable', 'delta' => 799]
        ]
    ],
    5 => [
        'id'          => 5,
        'name'        => 'MacBook Pro 14" (M4)',
        'brand'       => 'Apple',
        'category'    => 'MacBooks',
        'sku'         => 'ITH-MBP14-M4',
        'stock'       => 5,
        'base_price'  => 169900,
        'warranty'    => '1-Year Apple Limited Warranty',
        'delivery'    => 'Free Express Delivery in 2–4 Business Days',
        'description' => 'Pro-grade 14-inch notebook with Liquid Retina XDR display, active cooling, and high-bandwidth ports.',
        'img'         => '../../images/products/mac14.jpg',
        'specs'       => [
            'Processor'    => 'Apple M4 chip (10-core CPU, 10-core GPU)',
            'Display'      => '14.2-inch Liquid Retina XDR with ProMotion (120Hz)',
            'Battery'      => 'Up to 24 hours battery life',
            'Connectivity' => '3x Thunderbolt, HDMI, SDXC card slot, MagSafe 3',
            'Operating OS' => 'macOS',
            'Weight'       => '1.55 kg'
        ],
        'ram_options' => [
            ['label' => '16GB Unified Memory', 'delta' => 0],
            ['label' => '24GB Unified Memory', 'delta' => 20000],
            ['label' => '32GB Unified Memory', 'delta' => 40000]
        ],
        'storage_options' => [
            ['label' => '512GB SSD', 'delta' => 0],
            ['label' => '1TB SSD', 'delta' => 20000]
        ]
    ],
    6 => [
        'id'          => 6,
        'name'        => 'ASUS Zenbook 14 OLED',
        'brand'       => 'ASUS',
        'category'    => 'Windows Laptops',
        'sku'         => 'ITH-ZB14-OLED',
        'stock'       => 9,
        'base_price'  => 89990,
        'warranty'    => '1-Year Manufacturer Warranty',
        'delivery'    => 'Free Delivery in 2–5 Business Days',
        'description' => 'Thin all-metal laptop with a vivid 120Hz OLED display and modern Intel Core Ultra efficiency.',
        'img'         => '../../images/products/ASUS.jpg',
        'specs'       => [
            'Processor'    => 'Intel Core Ultra 5 processor',
            'Display'      => '14-inch 120Hz OLED display',
            'Battery'      => '75Wh long-life battery with USB-C fast charging',
            'Connectivity' => 'Thunderbolt 4, USB-C, USB-A, HDMI 2.1, audio jack',
            'Operating OS' => 'Windows 11 Home',
            'Weight'       => '1.20 kg'
        ],
        'ram_options' => [
            ['label' => '16GB LPDDR5x', 'delta' => 0]
        ],
        'storage_options' => [
            ['label' => '512GB SSD', 'delta' => 0],
            ['label' => '1TB SSD', 'delta' => 9000]
        ]
    ]
];

$product = $product ?? ($catalogDetails[$productId] ?? $catalogDetails[1]);
$pageTitle = $product['name'];
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container detail-grid">
        <div class="detail-gallery">
            <img src="<?= htmlspecialchars($product['img']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-placeholder detail-main-img">
            
        </div>

        <div class="detail-info">
            <span class="badge"><?= htmlspecialchars($product['brand']) ?></span>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p class="detail-desc"><?= htmlspecialchars($product['description']) ?></p>

            <div class="price-box card">
                <div class="configured-price" id="configuredPrice" data-base-price="<?= (float)$product['base_price'] ?>">
                    &#8377;<?= number_format((float)$product['base_price']) ?>
                </div>
                <div class="emi-summary" id="emiSummary">Estimated EMI: calculating...</div>
                <div class="warranty-note">
                    <strong>Warranty:</strong> <?= htmlspecialchars($product['warranty']) ?>
                </div>
            </div>

            <form action="../../backend/actions/cart_handler.php" method="POST" id="configuratorForm" class="config-form">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">
                <input type="hidden" name="final_price" id="finalPriceInput" value="<?= (float)$product['base_price'] ?>">
                <input type="hidden" name="variant" id="variantInput" value="">
                <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($_SERVER['PHP_SELF'] . '?id=' . (int)$product['id']) ?>">

                <div class="config-group">
                    <label>Memory / RAM</label>
                    <div class="option-pills" id="ramOptions">
                        <?php foreach ($product['ram_options'] as $idx => $ram): ?>
                            <label class="option-pill <?= $idx === 0 ? 'active' : '' ?>">
                                <input type="radio" name="ram_option" value="<?= htmlspecialchars($ram['label']) ?>" data-delta="<?= (float)$ram['delta'] ?>" <?= $idx === 0 ? 'checked' : '' ?>>
                                <span><?= htmlspecialchars($ram['label']) ?><?= $ram['delta'] > 0 ? ' (+&#8377;' . number_format((float)$ram['delta']) . ')' : '' ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="config-group">
                    <label>Storage</label>
                    <div class="option-pills" id="storageOptions">
                        <?php foreach ($product['storage_options'] as $idx => $st): ?>
                            <label class="option-pill <?= $idx === 0 ? 'active' : '' ?>">
                                <input type="radio" name="storage_option" value="<?= htmlspecialchars($st['label']) ?>" data-delta="<?= (float)$st['delta'] ?>" <?= $idx === 0 ? 'checked' : '' ?>>
                                <span><?= htmlspecialchars($st['label']) ?><?= $st['delta'] > 0 ? ' (+&#8377;' . number_format((float)$st['delta']) . ')' : '' ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="config-group">
                        <label for="emiTenure">EMI Plan Estimator</label>
                        <select id="emiTenure" name="emi_tenure">
                            <option value="3">3 Months</option>
                            <option value="6" selected>6 Months</option>
                            <option value="12">12 Months</option>
                            <option value="24">24 Months</option>
                        </select>
                    </div>

                    <div class="config-group">
                        <label for="qtyInput">Quantity</label>
                        <input type="number" id="qtyInput" name="qty" value="1" min="1" max="10" class="input-qty">
                    </div>
                </div>

                <div class="detail-actions">
                    <button type="submit" class="btn btn-primary">Add Configured Device to Cart</button>
                    <button type="button" class="btn btn-outline compare-toggle-btn" data-product-id="<?= (int)$product['id'] ?>">Add to Compare</button>
                </div>
            </form>

            <div class="specs-box card">
                <h3>Technical Specifications</h3>
                <table class="specs-table">
                    <tbody>
                        <?php foreach ($product['specs'] as $label => $val): ?>
                            <tr>
                                <th><?= htmlspecialchars($label) ?></th>
                                <td><?= htmlspecialchars($val) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>