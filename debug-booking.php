<?php
/**
 * Advanced Booking Debug & Test Page
 * Used to diagnose booking insertion issues
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

echo "<h1>🔧 Booking Debug & Test</h1>";

try {
    global $pdo;
    
    // 1. Check cars table
    echo "<h2>1. Available Cars:</h2>";
    $stmt = $pdo->query("SELECT id, name, brand, price_per_day FROM cars LIMIT 5");
    $cars = $stmt->fetchAll();
    
    if (empty($cars)) {
        echo "<p style='color: red;'><strong>❌ No cars found!</strong> Insert sample cars first.</p>";
    } else {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Name</th><th>Brand</th><th>Price/Day</th></tr>";
        foreach ($cars as $car) {
            echo "<tr>";
            echo "<td>" . $car['id'] . "</td>";
            echo "<td>" . htmlspecialchars($car['name']) . "</td>";
            echo "<td>" . htmlspecialchars($car['brand']) . "</td>";
            echo "<td>" . number_format($car['price_per_day'], 0, ',', '.') . "đ</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 2. Test booking insertion directly
    echo "<h2>2. Test Direct Booking Insertion:</h2>";
    
    if (!empty($cars)) {
        try {
            $test_car_id = $cars[0]['id'];
            $test_name = "Test Booking " . time();
            $test_phone = "0123456789";
            $test_email = "test@example.com";
            $test_pickup = date('Y-m-d', strtotime('+1 day'));
            $test_dropoff = date('Y-m-d', strtotime('+3 days'));
            $test_price = 1500000;
            
            echo "<p><strong>Test Data:</strong></p>";
            echo "<ul>";
            echo "<li>Car ID: {$test_car_id}</li>";
            echo "<li>Name: {$test_name}</li>";
            echo "<li>Phone: {$test_phone}</li>";
            echo "<li>Email: {$test_email}</li>";
            echo "<li>Pickup: {$test_pickup}</li>";
            echo "<li>Dropoff: {$test_dropoff}</li>";
            echo "<li>Total Price: " . number_format($test_price, 0, ',', '.') . "đ</li>";
            echo "</ul>";
            
            $stmt = $pdo->prepare(
                "INSERT INTO bookings (car_id, customer_name, customer_phone, customer_email, pickup_location, pickup_date, pickup_time, dropoff_date, dropoff_time, total_price, status, payment_status) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $result = $stmt->execute([$test_car_id, $test_name, $test_phone, $test_email, 'Duy Thành Phát Office', $test_pickup, '08:00:00', $test_dropoff, '17:00:00', $test_price, 'Pending', 'Unpaid']);
            
            if ($result) {
                $booking_id = $pdo->lastInsertId();
                echo "<p style='color: green;'><strong>✅ Test Booking Created! ID: {$booking_id}</strong></p>";
                
                // Delete test record
                $pdo->exec("DELETE FROM bookings WHERE id = {$booking_id}");
                echo "<p>Test record deleted.</p>";
            } else {
                echo "<p style='color: red;'><strong>❌ Insert failed!</strong></p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color: red;'><strong>❌ PDO Error:</strong></p>";
            echo "<pre style='background: #ffe0e0; padding: 10px; color: red;'>";
            echo "Code: " . $e->getCode() . "\n";
            echo "Message: " . $e->getMessage() . "\n";
            echo "File: " . $e->getFile() . "\n";
            echo "Line: " . $e->getLine();
            echo "</pre>";
        }
    }
    
    // 3. Check bookings table structure
    echo "<h2>3. Bookings Table Structure:</h2>";
    $stmt = $pdo->query("DESCRIBE bookings");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td><strong>" . $col['Field'] . "</strong></td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
        echo "<td>" . $col['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // 4. Check for any existing bookings
    echo "<h2>4. Existing Bookings Count:</h2>";
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM bookings");
    $result = $stmt->fetch();
    echo "<p>Total bookings in database: <strong>" . $result['count'] . "</strong></p>";
    
    if ($result['count'] > 0) {
        echo "<p>Sample bookings:</p>";
        $stmt = $pdo->query("SELECT * FROM bookings LIMIT 3");
        $bookings = $stmt->fetchAll();
        
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Status</th></tr>";
        foreach ($bookings as $booking) {
            echo "<tr>";
            echo "<td>" . $booking['id'] . "</td>";
            echo "<td>" . htmlspecialchars($booking['customer_name']) . "</td>";
            echo "<td>" . htmlspecialchars($booking['phone']) . "</td>";
            echo "<td>" . htmlspecialchars($booking['email']) . "</td>";
            echo "<td>" . $booking['status'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<a href='car-details.php?id=1'>Back to Car Details</a>";
echo " | <a href='admin/dashboard.php'>Admin Dashboard</a>";
?>
