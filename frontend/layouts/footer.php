<?php
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
$isAdminOrCustomer = in_array(strtolower($currentDir), ['admin', 'customer']);
$basePrefix = $isAdminOrCustomer ? '../' : '';
?>
</main>
<footer class="site-footer" id="site-footer">
    <div class="container footer-grid">
        <div id="about-section">
            <h3>iTech Hub</h3>
            <p class="muted-text">Specialty store for iPhones, MacBooks, Windows laptops, and certified accessories with clear specs and warranty support.</p>
        </div>
        <div>
            <h4>Shop</h4>
            <ul>
                <li><a href="<?= $basePrefix ?>customer/products.php?category=iphones">iPhones</a></li>
                <li><a href="<?= $basePrefix ?>customer/products.php?category=macbooks">MacBooks</a></li>
                <li><a href="<?= $basePrefix ?>customer/products.php?category=windows-laptops">Windows Laptops</a></li>
                <li><a href="<?= $basePrefix ?>customer/products.php?category=accessories">Accessories</a></li>
            </ul>
        </div>
        <div>
            <h4>Store Tools</h4>
            <ul>
                <li><a href="<?= $basePrefix ?>customer/compare.php">Compare Devices</a></li>
                <li><a href="<?= $basePrefix ?>customer/profile.php">Account &amp; Orders</a></li>
                <li><a href="<?= $basePrefix ?>customer/cart.php">Shopping Cart</a></li>
            </ul>
        </div>
        <div>
            <h4>Warranty &amp; EMI</h4>
            <p class="muted-text">1-Year Manufacturer Warranty on eligible devices and monthly EMI estimation on product pages.</p>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            &copy; <?= date('Y') ?> iTech Hub. All rights reserved.
        </div>
    </div>
</footer>
<script src="<?= $basePrefix ?>js/main.js"></script>
<script src="<?= $basePrefix ?>js/compare.js"></script>
<?php if (!empty($loadConfiguratorJs)): ?>
<script src="<?= $basePrefix ?>js/configurator.js"></script>
<?php endif; ?>
</body>
</html>
