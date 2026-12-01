<?php
/**
 * iTech Hub — Customer / admin login handler.
 * Validates credentials against the users table and starts a session.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/functions.php';

// Default landing page after a successful login.
$redirectTo = $_POST['redirect_to'] ?? $_GET['redirect_to'] ?? '../../frontend/customer/index.php';

// Keep redirects on-site only (guard against open redirect).
$host = parse_url($_SERVER['HTTP_HOST'] ?? '', PHP_URL_HOST) ?? '';
$redirectParts = parse_url($redirectTo);
if (!empty($redirectParts['host']) && $redirectParts['host'] !== $host) {
    $redirectTo = '../../frontend/customer/index.php';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../frontend/customer/login.php');
}

$email    = trim($_POST['email']    ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    redirect('../../frontend/customer/login.php?error=' . urlencode('Please enter both email address and password.'));
}

try {
    $stmt = db()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    redirect('../../frontend/customer/login.php?error=' . urlencode('Login failed. Please try again.'));
}

if (!$user || !password_verify($password, $user['password_hash'])) {
    redirect('../../frontend/customer/login.php?error=' . urlencode('Invalid email address or password.'));
}

$_SESSION['user'] = [
    'id'    => (int)$user['id'],
    'name'  => $user['name'],
    'email' => $user['email'],
    'role'  => $user['role'],
];

set_flash('success', 'Welcome back, ' . e($user['name']) . '!');
redirect($user['role'] === 'admin'
    ? '../../frontend/Admin/dashboard.php'
    : $redirectTo);
