<?php
/**
 * Test script to diagnose booking insertion errors
 */

require_once __DIR__ . '/config.php';

echo "<h2>Testing Bookings Table</h2>";

try {
    global $pdo;
    
    // 1. Check if table exists
    echo "<h3>1. Checking table structure...</h3>";
    $result = $pdo->query("DESCRIBE bookings");
    $columns = $result->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    echo "Columns in bookings table:\n";
    foreach ($columns as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
    echo "</pre>";
    
    // 2. Test insert query
    echo "<h3>2. Testing INSERT query...</h3>";
    $test_car_id = 1;
    $test_name = "Test Booking";
    $test_phone = "0123456789";
    $test_email = "test@example.com";
    $test_pickup = date('Y-m-d', strtotime('+1 day'));
    $test_dropoff = date('Y-m-d', strtotime('+3 days'));
    $test_price = 1500000;
    
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO bookings (car_id, customer_name, phone, email, pickup_date, dropoff_date, total_price, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')"
        );
        $stmt->execute([$test_car_id, $test_name, $test_phone, $test_email, $test_pickup, $test_dropoff, $test_price]);
        echo "<p style='color: green;'><strong>✅ Test INSERT Successful!</strong></p>";
        
        // Delete test record
        $test_id = $pdo->lastInsertId();
        $pdo->exec("DELETE FROM bookings WHERE id = {$test_id}");
        echo "<p>Test record deleted.</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'><strong>❌ INSERT Error:</strong></p>";
        echo "<pre style='background: #f0f0f0; padding: 10px; border-radius: 5px;'>";
        echo $e->getMessage();
        echo "</pre>";
    }
    
    // 3. Show sample data
    echo "<h3>3. Sample bookings in database:</h3>";
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM bookings");
    $row = $stmt->fetch();
    echo "<p>Total bookings: " . $row['count'] . "</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<a href='index.php'>Back to Home</a>";
?>
