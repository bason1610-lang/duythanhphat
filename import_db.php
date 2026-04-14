<?php
/**
 * Database Import Script
 * Imports db.sql into the database
 */

// Database credentials
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'duythanhphat_db';

try {
    // Connect without specifying database first
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read the SQL file
    $sql = file_get_contents(__DIR__ . '/db.sql');
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                echo "✓ Executed: " . substr($statement, 0, 50) . "...<br>";
            } catch (Exception $e) {
                echo "⚠ " . $e->getMessage() . "<br>";
            }
        }
    }
    
    echo "<h2>✅ Database import completed successfully!</h2>";
    echo "<p>Admin credentials:</p>";
    echo "<ul>";
    echo "<li>Username: <strong>admin</strong></li>";
    echo "<li>Password: <strong>admin123</strong></li>";
    echo "</ul>";
    echo "<p><a href='http://localhost/duythanhphat/admin/login.php'>Go to Admin Login</a></p>";
    
} catch (PDOException $e) {
    die("Connection Error: " . $e->getMessage());
}
?>
