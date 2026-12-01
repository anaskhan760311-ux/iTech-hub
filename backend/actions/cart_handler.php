<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$action = $_POST['action'] ?? '';
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$finalPrice = isset($_POST['final_price']) ? (float)$_POST['final_price'] : 0;
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
$itemKey = $_POST['item_key'] ?? '';
$itemName = $_POST['product_name'] ?? '';
$itemVariant = $_POST['variant'] ?? '';

// Mini product catalog (mirrors frontend/customer/product-details.php)
$catalog = [
    1 => [
        'id'          => 1,
        'name'        => 'MacBook Air 15" (M3)',
        'brand'       => 'Apple',
        'base_price'  => 114900,
        'category'    => 'MacBooks',
        'image'       => '../../images/products/mac15.jpg',
    ],
    2 => [
        'id'          => 2,
        'name'        => 'iPhone 16 Pro',
        'brand'       => 'Apple',
        'base_price'  => 119900,
        'category'    => 'iPhones',
        'image'       => '../../images/products/iphone16.jpg',
    ],
    3 => [
        'id'          => 3,
        'name'        => 'ThinkPad X1 Carbon Gen 12',
        'brand'       => 'Lenovo',
        'base_price'  => 142000,
        'category'    => 'Windows Laptops',
        'image'       => '../../images/products/thinkpad.jpg',
    ],
    4 => [
        'id'          => 4,
        'name'        => 'USB-C 100W GaN Fast Charger',
        'brand'       => 'iTech Essentials',
        'base_price'  => 3499,
        'category'    => 'Accessories',
        'image'       => '../../images/products/USB.jpg',
    ],
    5 => [
        'id'          => 5,
        'name'        => 'MacBook Pro 14" (M4)',
        'brand'       => 'Apple',
        'base_price'  => 169900,
        'category'    => 'MacBooks',
        'image'       => '../../images/products/mac14.jpg',
    ],
    6 => [
        'id'          => 6,
        'name'        => 'ASUS Zenbook 14 OLED',
        'brand'       => 'ASUS',
        'base_price'  => 89990,
        'category'    => 'Windows Laptops',
        'image'       => '../../images/products/ASUS.jpg',
    ],
];

$redirectTo = isset($_POST['redirect_to']) ? $_POST['redirect_to'] : '../../frontend/customer/cart.php';
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

switch ($action) {
    case 'add':
        if ($productId > 0 && !empty($catalog[$productId])) {
            $product = $catalog[$productId];
            $price = $finalPrice > 0 ? $finalPrice : (float)$product['base_price'];
            $name = !empty($itemName) ? $itemName : $product['name'];
            $variant = !empty($itemVariant) ? $itemVariant : '';

            // Build a unique key: product_id + variant hash
            $key = $productId . ($variant ? '|' . md5($variant) : '');

            if (isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['qty'] += $qty;
                $_SESSION['cart'][$key]['price'] = $price;
                $_SESSION['cart'][$key]['image'] = $product['image'];
            } else {
                $_SESSION['cart'][$key] = [
                    'id'       => $product['id'],
                    'name'     => $name,
                    'brand'    => $product['brand'],
                    'price'    => $price,
                    'qty'      => $qty,
                    'variant'  => $variant,
                    'category' => $product['category'],
                    'image'    => $product['image'],
                ];
            }
        }
        break;

    case 'update':
        if (!empty($itemKey) && isset($_SESSION['cart'][$itemKey])) {
            $_SESSION['cart'][$itemKey]['qty'] = max(1, min(10, $qty));
        }
        break;

    case 'remove':
        if (!empty($itemKey) && isset($_SESSION['cart'][$itemKey])) {
            unset($_SESSION['cart'][$itemKey]);
        }
        break;
}

header('Location: ' . $redirectTo);
exit;
