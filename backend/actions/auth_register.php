<?php
/**
 * iTech Hub — Customer registration handler.
 * Validates input, hashes the password with password_hash(), and inserts a new user.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../frontend/customer/register.php');
}

$name            = trim($_POST['name']            ?? '');
$email           = trim($_POST['email']           ?? '');
$password        = $_POST['password']             ?? '';
$confirmPassword = $_POST['confirm_password']     ?? '';

$errors = [];
if ($name === '') {
    $errors[] = 'Full name is required.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
}
if ($password !== $confirmPassword) {
    $errors[] = 'Password and confirm password do not match.';
}

if (!empty($errors)) {
    redirect('../../frontend/customer/register.php?error=' . urlencode(implode(' ', $errors)));
}

try {
    $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        redirect('../../frontend/customer/register.php?error=' . urlencode('An account with this email already exists.'));
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare(
        'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$name, $email, $hash, 'customer']);
} catch (PDOException $e) {
    redirect('../../frontend/customer/register.php?error=' . urlencode('Registration failed. Please try again.'));
}

redirect('../../frontend/customer/login.php?registered=' . urlencode($name));
