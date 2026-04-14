<?php
/**
 * Safe Debug - Doesn't error out on config.php
 */

// Show ALL errors
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>🔍 Safe Database Debug</h2>";

// Manually read config.php and extract values
echo "<h3>1. Reading config.php values</h3>";

$config_file = file_get_contents(__DIR__ . '/config.php');

// Extract database defines
preg_match("/define\('DB_HOST',\s*'([^']+)'\)/", $config_file, $host);
preg_match("/define\('DB_NAME',\s*'([^']+)'\)/", $config_file, $name);
preg_match("/define\('DB_USER',\s*'([^']+)'\)/", $config_file, $user);
preg_match("/define\('DB_PASS',\s*'([^']+)'\)/", $config_file, $pass);
preg_match("/define\('DB_PORT',\s*(\d+)\)/", $config_file, $port);

$DB_HOST = $host[1] ?? 'localhost';
$DB_NAME = $name[1] ?? 'unknown';
$DB_USER = $user[1] ?? 'unknown';
$DB_PASS = $pass[1] ?? 'unknown';
$DB_PORT = $port[1] ?? '3306';

echo "DB_HOST: <strong>$DB_HOST</strong><br>";
echo "DB_NAME: <strong>$DB_NAME</strong><br>";
echo "DB_USER: <strong>$DB_USER</strong><br>";
echo "DB_PASS: <strong>" . str_repeat('*', strlen($DB_PASS)) . "</strong> (hidden)<br>";
echo "DB_PORT: <strong>$DB_PORT</strong><br>";

echo "<h3>2. Testing Database Connection</h3>";

try {
    $dsn = "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4";
    
    echo "DSN: <code>$dsn</code><br><br>";
    
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    echo "✅ <strong style='color: green;'>DATABASE CONNECTED!</strong><br><br>";
    
    // Get version
    $result = $pdo->query("SELECT VERSION()");
    $version = $result->fetch();
    echo "MySQL Version: " . $version[0] . "<br>";
    
    // Show tables
    $tables = $pdo->query("SHOW TABLES");
    $table_list = $tables->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($table_list) > 0) {
        echo "Tables Found: " . count($table_list) . "<br>";
        echo "Table Names: " . implode(", ", $table_list) . "<br>";
    } else {
        echo "❌ No tables found! Database is empty!<br>";
        echo "Did you import database_1panel.sql?<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ <strong style='color: red;'>DATABASE CONNECTION FAILED!</strong><br><br>";
    echo "<strong>Error Message:</strong><br>";
    echo "<pre style='background: #f0f0f0; padding: 10px;'>" . htmlspecialchars($e->getMessage()) . "</pre>";
    echo "<br><strong>Error Code:</strong> " . $e->getCode() . "<br>";
    
    echo "<h3>Possible Problems:</h3>";
    echo "1. Wrong database name (should be exactly: <code>culk1ykkhosting_duythanhphat</code>)<br>";
    echo "2. Wrong username (should be: <code>culk1ykkhosting_dtp_user</code>)<br>";
    echo "3. Wrong password<br>";
    echo "4. Database doesn't exist in 1Panel<br>";
    echo "5. Database user doesn't have privileges<br>";
    echo "6. MySQL server not running<br>";
}
?>
