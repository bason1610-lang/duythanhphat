<?php
/**
 * Database Connection File - PDO Configuration
 * PHP 8.2 Compatible
 * Secure MySQL/MariaDB connection using PDO
 * NOTE: This file requires config.php to be included first
 */

// Check if config.php has been included
if (!defined('DB_HOST')) {
    // For backward compatibility with local development
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'duythanhphat_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
}

try {
    // Check if pdo already exists (from config.php)
    if (!isset($GLOBALS['pdo']) || empty($GLOBALS['pdo'])) {
        $GLOBALS['pdo'] = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . (defined('DB_PORT') ? DB_PORT : 3306) . ';dbname=' . DB_NAME . ';charset=' . (defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4'),
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . (defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4')
            ]
        );
    }
    $pdo = $GLOBALS['pdo'];
} catch (PDOException $e) {
    $error_msg = 'Database Connection Error: ' . $e->getMessage();
    
    // Log error safely
    if (defined('BASE_DIR')) {
        @error_log($error_msg, 3, BASE_DIR . '/logs/errors.log');
    }
    
    if (defined('APP_ENV') && APP_ENV === 'production') {
        die('System temporarily unavailable. Please try again later.');
    } else {
        die($error_msg);
    }
}

// Ensure $pdo is global
if (!isset($GLOBALS['pdo'])) {
    $GLOBALS['pdo'] = $pdo;
}
?>
