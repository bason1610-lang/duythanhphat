<?php
/**
 * Production Debug - Shows actual database error
 */

require_once 'config.php';

// Temporarily show errors for debugging
define('APP_DEBUG', true);
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>🔍 Production Debug Info</h2>";

echo "<h3>1. Config Settings</h3>";
echo "DB_HOST: " . DB_HOST . "<br>";
echo "DB_NAME: " . DB_NAME . "<br>";
echo "DB_USER: " . DB_USER . "<br>";
echo "DB_PORT: " . (defined('DB_PORT') ? DB_PORT : 3306) . "<br>";
echo "APP_ENV: " . APP_ENV . "<br>";
echo "APP_URL: " . APP_URL . "<br>";

echo "<h3>2. Test Database Connection</h3>";
try {
    $test_pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . (defined('DB_PORT') ? DB_PORT : 3306) . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]
    );
    echo "✅ Database Connected Successfully!<br>";
    
    // Test query
    $result = $test_pdo->query("SELECT version()");
    $version = $result->fetch();
    echo "MySQL Version: " . $version[0] . "<br>";
    
    // Check tables
    $tables = $test_pdo->query("SHOW TABLES");
    $table_list = $tables->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . implode(", ", $table_list) . "<br>";
    
} catch (PDOException $e) {
    echo "❌ Database Error:<br>";
    echo "<strong>" . $e->getMessage() . "</strong><br>";
    echo "Code: " . $e->getCode() . "<br>";
}

echo "<h3>3. File Permissions Check</h3>";
echo "config.php readable: " . (is_readable('config.php') ? "✅" : "❌") . "<br>";
echo "includes/db_connect.php readable: " . (is_readable('includes/db_connect.php') ? "✅" : "❌") . "<br>";
echo "includes/functions.php readable: " . (is_readable('includes/functions.php') ? "✅" : "❌") . "<br>";

echo "<h3>4. Global $pdo Check</h3>";
if (isset($GLOBALS['pdo'])) {
    echo "✅ \$GLOBALS['pdo'] is set<br>";
} else {
    echo "❌ \$GLOBALS['pdo'] is NOT set<br>";
}
?>
