<?php
$pageTitle = 'Home';

$featuredProducts = $featuredProducts ?? [
    [
        'id'            => 1,
        'name'          => 'MacBook Air 15" (M3)',
        'brand'         => 'Apple',
        'price'         => 114900,
        'warranty'      => '1-Year Apple Warranty',
        'specs_summary' => '8-Core CPU, 10-Core GPU, 15.3" Liquid Retina',
        'img'           => '../../images/products/mac15.jpg'
    ],
    [
        'id'            => 2,
        'name'          => 'iPhone 16 Pro',
        'brand'         => 'Apple',
        'price'         => 119900,
        'warranty'      => '1-Year Apple Warranty',
        'specs_summary' => 'A18 Pro Chip, ProMotion OLED, 48MP Camera',
        'img'           => '../../images/products/iphone16.jpg'
    ],
    [
        'id'            => 3,
        'name'          => 'ThinkPad X1 Carbon Gen 12',
        'brand'         => 'Lenovo',
        'price'         => 142000,
        'warranty'      => '1-Year Onsite Warranty',
        'specs_summary' => 'Intel Core Ultra 7, 14" 2.8K OLED, Ultralight',
        'img'           => '../../images/products/thinkpad.jpg'
    ],
    [
        'id'            => 4,
        'name'          => 'USB-C 100W GaN Fast Charger',
        'brand'         => 'iTech Essentials',
        'price'         => 3499,
        'warranty'      => '1-Year Replacement',
        'specs_summary' => 'Dual USB-C + USB-A, GaN Compact Design',
        'img'           => '../../images/products/USB.jpg'
    ]
];
$categories = [
    [
        'slug'  => 'iphones',
        'title' => 'iPhones',
        'desc'  => 'Latest flagship & standard models',
        'img'   => '../../images/products/iphone.jpg'
    ],
    [
        'slug'  => 'macbooks',
        'title' => 'MacBooks',
        'desc'  => 'Air & Pro configured for speed',
        'img'   => '../../images/products/MacBook.jpg'
    ],
    [
        'slug'  => 'windows-laptops',
        'title' => 'Windows Laptops',
        'desc'  => 'Ultrabooks, OLED & work laptops',
        'img'   => '../../images/products/laptops.jpg'
    ],
    [
        'slug'  => 'accessories',
        'title' => 'Accessories',
        'desc'  => 'Chargers, hubs, cases & audio',
        'img'   => '../../images/products/acces.jpg'
    ]
];

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="badge">Apple &amp; Laptop Specialty Store</span>
            <h1>Configure Your Next MacBook, iPhone, or Laptop.</h1>
            <p>Browse devices, compare specs side-by-side, customize RAM and storage, view monthly EMI estimates, and shop with clear warranty coverage.</p>

            <form action="products.php" method="GET" class="hero-search-form">
                <input type="text" name="q" placeholder="Search MacBook, iPhone, ThinkPad, OLED, Charger...">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>

            <div class="hero-cta">
                <a href="products.php" class="btn btn-outline">Browse All Devices</a>
                <a href="compare.php" class="btn btn-ghost">Compare Models</a>
            </div>
        </div>
        <div class="hero-media">
            <img src="../../images/banners/hero.jpg"alt="Featured Apple and laptop showcase banner" class="img-placeholder hero-img">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Shop by Category</h2>
            <a href="products.php" class="link-arrow">View catalog &rarr;</a>
        </div>
        <div class="grid-4">
            <?php foreach ($categories as$cat): ?>
                <a href="products.php?category=<?= urlencode($cat['slug']) ?>" class="card category-card">
                    <img src="<?= htmlspecialchars($cat['img']) ?>" alt="<?= htmlspecialchars($cat['title']) ?>" class="img-placeholder card-img-sm">
                    <h3><?= htmlspecialchars($cat['title']) ?></h3>
                    <p class="muted-text"><?= htmlspecialchars($cat['desc']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2>Featured Devices</h2>
            <a href="products.php" class="link-arrow">See all &rarr;</a>
        </div>
        <div class="grid-4">
            <?php foreach ($featuredProducts as$item): ?>
                <article class="card product-card">
                    <img src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="img-placeholder card-img">
                    <div class="card-meta">
                        <span><?= htmlspecialchars($item['brand']) ?></span>
                        <span><?= htmlspecialchars($item['warranty']) ?></span>
                    </div>
                    <h3><a href="product-details.php?id=<?= (int)$item['id'] ?>"><?= htmlspecialchars($item['name']) ?></a></h3>
                    <p class="card-specs"><?= htmlspecialchars($item['specs_summary']) ?></p>
                    <div class="card-price">&#8377;<?= number_format((float)$item['price']) ?></div>
                    <div class="card-actions">
                        <a href="product-details.php?id=<?= (int)$item['id'] ?>" class="btn btn-primary btn-sm">Configure</a>
                        <button type="button" class="btn btn-outline btn-sm compare-toggle-btn" data-product-id="<?= (int)$item['id'] ?>">Compare</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>