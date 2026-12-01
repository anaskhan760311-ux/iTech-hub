<?php
$pageTitle = 'Create Account';
$errorMsg = htmlspecialchars($_GET['error'] ?? '', ENT_QUOTES, 'UTF-8');
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="section">
    <div class="container auth-container">
        <div class="card auth-card">
            <h1>Create Account</h1>
            <p class="muted-text">Register for faster checkout and easy order tracking.</p>

            <?php if ($errorMsg !== ''): ?>
                <div class="alert alert-error"><?= $errorMsg ?></div>
            <?php endif; ?>

            <form action="../../backend/actions/auth_register.php" method="POST" id="registerForm">
                <div class="form-group">
                    <label for="regName">Full Name</label>
                    <input type="text" id="regName" name="name" required placeholder="Your full name">
                </div>

                <div class="form-group">
                    <label for="regEmail">Email Address</label>
                    <input type="email" id="regEmail" name="email" required placeholder="you@example.com">
                </div>

                <div class="form-group">
                    <label for="regPassword">Password</label>
                    <input type="password" id="regPassword" name="password" required minlength="6" placeholder="At least 6 characters">
                </div>

                <div class="form-group">
                    <label for="regConfirm">Confirm Password</label>
                    <input type="password" id="regConfirm" name="confirm_password" required minlength="6" placeholder="Re-enter password">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>

            <p class="auth-switch">
                Already have an account? <a href="login.php">Sign in</a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>