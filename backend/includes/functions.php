<?php
/**
 * iTech Hub — shared backend helpers:
 * sanitization, flash messages, price/EMI math, and auth role checks.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ------------------------------------------------------------------ */
/*  Escaping                                                          */
/* ------------------------------------------------------------------ */

if (!function_exists('e')) {
    /**
     * Escape a string for safe HTML output.
     */
    function e(?string $value = null): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

/* ------------------------------------------------------------------ */
/*  Input sanitization                                                */
/* ------------------------------------------------------------------ */

if (!function_exists('sanitize')) {
    /**
     * Recursively trim input values. Strips slashes if magic quotes were
     * ever applied (harmless no-op on modern PHP).
     */
    function sanitize(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map('sanitize', $value);
        }
        if (is_string($value)) {
            if (function_exists('get_magic_quotes_gpc') && get_magic_quotes_gpc()) {
                $value = stripslashes($value);
            }
            return trim($value);
        }
        return $value;
    }
}

/* ------------------------------------------------------------------ */
/*  Flash messages (session based, consumed on next read)             */
/* ------------------------------------------------------------------ */

if (!function_exists('set_flash')) {
    function set_flash(string $key, string $message): void
    {
        $_SESSION['flash'][$key] = $message;
    }
}

if (!function_exists('get_flash')) {
    function get_flash(string $key): ?string
    {
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $value;
    }
}

/* ------------------------------------------------------------------ */
/*  Redirect helper                                                   */
/* ------------------------------------------------------------------ */

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}

/* ------------------------------------------------------------------ */
/*  Price / EMI helpers                                               */
/* ------------------------------------------------------------------ */

if (!function_exists('format_price')) {
    function format_price(float $amount): string
    {
        return '₹' . number_format(round($amount, 2));
    }
}

if (!function_exists('calculate_emi')) {
    /**
     * Estimate monthly EMI.
     *   3-month plan: simple split (0% interest).
     *   Longer tenure: flat 12% p.a. reducing balance (matches configurator.js).
     */
    function calculate_emi(float $total, int $months): float
    {
        if ($total <= 0 || $months <= 0) {
            return 0.0;
        }
        if ($months === 3) {
            return round($total / 3, 2);
        }
        $r = 0.12 / 12;
        $emi = ($total * $r * pow(1 + $r, $months)) / (pow(1 + $r, $months) - 1);
        return round($emi, 2);
    }
}

/* ------------------------------------------------------------------ */
/*  Auth helpers                                                      */
/* ------------------------------------------------------------------ */

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return !empty($_SESSION['user']) && is_array($_SESSION['user']);
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        return !empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
    }
}

if (!function_exists('current_user')) {
    function current_user(): array
    {
        return $_SESSION['user'] ?? [];
    }
}

if (!function_exists('require_login')) {
    function require_login(string $redirectTo = '../../frontend/customer/login.php'): void
    {
        if (!is_logged_in()) {
            set_flash('error', 'Please sign in to continue.');
            redirect($redirectTo);
        }
    }
}

if (!function_exists('require_admin')) {
    function require_admin(): void
    {
        if (!is_logged_in()) {
            set_flash('error', 'Please sign in to continue.');
            redirect('../../frontend/customer/login.php');
        }
        if (!is_admin()) {
            set_flash('error', 'Admin access required.');
            redirect('../../frontend/customer/index.php');
        }
    }
}

if (!function_exists('db')) {
    function db(): PDO
    {
        global $pdo;
        return $pdo;
    }
}
