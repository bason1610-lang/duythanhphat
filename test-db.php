<?php
/**
 * Quick diagnostic for database issues
 */

require_once __DIR__ . '/config.php';

echo "<h2>Database Connection Diagnostic</h2>";

try {
    global $pdo;
    
    // Test connection
    $stmt = $pdo->query("SELECT 1");
    echo "<p style='color: green;'><strong>✅ Database Connection: OK</strong></p>";
    
    // Check bookings table
    $stmt = $pdo->query("SHOW TABLES LIKE 'bookings'");
    $table_exists = $stmt->rowCount() > 0;
    
    if ($table_exists) {
        echo "<p style='color: green;'><strong>✅ Bookings Table: EXISTS</strong></p>";
        
        // Show columns
        $stmt = $pdo->query("DESCRIBE bookings");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "<p><strong>Columns:</strong> " . implode(", ", $columns) . "</p>";
    } else {
        echo "<p style='color: red;'><strong>❌ Bookings Table: MISSING!</strong></p>";
        echo "<p>You need to run the database.sql or upgrade_db.sql script.</p>";
    }
    
    // Check cars table
    $stmt = $pdo->query("SHOW TABLES LIKE 'cars'");
    $cars_exist = $stmt->rowCount() > 0;
    echo "<p><strong>Cars Table:</strong> " . ($cars_exist ? "✅ EXISTS" : "❌ MISSING") . "</p>";
    
    // Check site_settings table
    $stmt = $pdo->query("SHOW TABLES LIKE 'site_settings'");
    $settings_exist = $stmt->rowCount() > 0;
    echo "<p><strong>Site Settings Table:</strong> " . ($settings_exist ? "✅ EXISTS" : "❌ MISSING") . "</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>❌ Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<a href='test-bookings.php'>Full Booking Test</a>";
?>
