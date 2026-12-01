<?php
$pageTitle = 'Customer Login';
$errorMsg = htmlspecialchars($_GET['error'] ?? '', ENT_QUOTES, 'UTF-8');
$redirectTo = htmlspecialchars($_GET['redirect_to'] ?? '../../frontend/customer/index.php', ENT_QUOTES, 'UTF-8');
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container auth-container">
        <div class="card auth-card">
            <h1>Sign In</h1>
            <p class="muted-text">Access your saved address, order history, and warranty details.</p>

            <?php if ($errorMsg !== ''): ?>
                <div class="alert alert-error"><?= $errorMsg ?></div>
            <?php endif; ?>

            <form action="../../backend/actions/auth_login.php" method="POST">
                <input type="hidden" name="redirect_to" value="<?= $redirectTo ?>">
                <div class="form-group">
                    <label for="loginEmail">Email Address</label>
                    <input type="email" id="loginEmail" name="email" required placeholder="you@example.com">
                </div>

                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" required placeholder="Enter password">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </form>

            <p class="auth-switch">
                New to iTech Hub? <a href="register.php">Create an account</a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>