<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentDir = basename(dirname($_SERVER['PHP_SELF']));
$isAdminOrCustomer = in_array(strtolower($currentDir), ['admin', 'customer']);
$basePrefix = $isAdminOrCustomer ? '../' : '';
$rootPrefix = $isAdminOrCustomer ? '../../' : '';
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += isset($item['qty']) ? (int)$item['qty'] : 1;
    }
}

$isLoggedIn = !empty($_SESSION['user']);
$userName   = $_SESSION['user']['name'] ?? 'Account';
$userRole   = $_SESSION['user']['role'] ?? 'customer';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | iTech Hub' : 'iTech Hub — Apple & Laptop Store' ?></title>
    <link rel="stylesheet" href="<?= $rootPrefix ?>css/style.css">
    <link rel="stylesheet" href="<?= $rootPrefix ?>css/responsive.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= $basePrefix ?>customer/index.php" class="brand-logo">
            <img src="<?= $rootPrefix ?>images/logo.svg" alt="iTech Hub Logo" class="brand-logo-img">
            <span class="brand-mark">iTech</span> Hub
        </a>

        <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle Navigation">&#9776;</button>

        <nav class="main-nav" id="mainNav">
            <a href="<?= $basePrefix ?>customer/index.php">Home</a>
            <a href="<?= $basePrefix ?>customer/products.php">Products</a>
            <a href="<?= $basePrefix ?>customer/index.php#about-section">About</a>
            <a href="<?= $basePrefix ?>customer/compare.php">Compare (<span id="headerCompareCount">0</span>)</a>
            <?php if ($isLoggedIn): ?>
                <a href="<?= $basePrefix ?>customer/profile.php">Orders</a>
            <?php endif; ?>
            <?php if ($userRole === 'admin'): ?>
                <a href="<?= $basePrefix ?>admin/dashboard.php">Admin</a>
                <a href="<?= $basePrefix ?>admin/manage-orders.php">Manage Orders</a>
            <?php endif; ?>
        </nav>

        <div class="header-actions">
            <a href="<?= $basePrefix ?>customer/cart.php" class="cart-link">
                Cart <span class="cart-count" id="headerCartCount"><?= $cartCount ?></span>
            </a>

            <?php if ($isLoggedIn): ?>
                <a href="<?= $basePrefix ?>customer/profile.php" class="btn btn-outline btn-sm"><?= htmlspecialchars($userName) ?></a>
                <a href="<?= $basePrefix ?>customer/logout.php" class="btn btn-ghost btn-sm">Logout</a>
            <?php else: ?>
                <a href="<?= $basePrefix ?>customer/login.php" class="btn btn-outline btn-sm">Login</a>
                <a href="<?= $basePrefix ?>customer/register.php" class="btn btn-primary btn-sm">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<div id="toastContainer" class="toast-container" aria-live="polite"></div>
<main class="page-main">
