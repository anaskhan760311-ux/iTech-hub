<?php
/**
 * iTech Hub — Database connection (PDO).
 * WAMP defaults: host = localhost, user = root, password = (none).
 * Create the database first:  mysql -u root < backend/database/itech_hub.sql
 */

declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'itech_hub');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $pdo = new PDO(
        $dsn,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Fail clearly instead of leaking a stack trace to the browser.
    http_response_code(500);
    exit('Database connection unavailable.');
}
