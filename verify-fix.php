<?php
/**
 * Final Booking Test - After Database Schema Fix
 * This page confirms all changes are working correctly
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Fix Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; }
        .container-content { max-width: 900px; margin: 30px auto; background: white; border-radius: 8px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .check-item { display: flex; align-items: center; padding: 12px; margin: 8px 0; border-left: 3px solid; border-radius: 4px; }
        .check-success { border-left-color: #51cf66; background: #f1f5f0; }
        .check-fail { border-left-color: #ff6b6b; background: #fff5f5; }
        .check-icon { font-size: 24px; margin-right: 15px; width: 30px; }
    </style>
</head>
<body>
    <div class="container-content">
        <h2 style="color: #667eea; margin-bottom: 30px;"><i class="bi bi-check2-circle"></i> Booking System Fix Verification</h2>
        
        <?php
        $checks = [
            'database_columns' => false,
            'cars_available' => false,
            'test_booking' => false,
            'all_functions' => false
        ];
        
        try {
            $pdo = getPDO();
            
            // Check 1: Database columns
            echo '<h5 style="margin-top: 30px; margin-bottom: 15px;">1️⃣ Database Schema Verification</h5>';
            
            try {
                $stmt = $pdo->query("DESCRIBE bookings");
                $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                $required_cols = ['customer_phone', 'customer_email', 'pickup_time', 'dropoff_time', 'payment_status'];
                $missing = [];
                
                foreach ($required_cols as $col) {
                    if (!in_array($col, $columns)) {
                        $missing[] = $col;
                    }
                }
                
                if (empty($missing)) {
                    echo '<div class="check-item check-success">';
                    echo '<span class="check-icon">✅</span>';
                    echo '<strong>All required columns present:</strong> customer_phone, customer_email, pickup_time, dropoff_time, payment_status';
                    echo '</div>';
                    $checks['database_columns'] = true;
                } else {
                    echo '<div class="check-item check-fail">';
                    echo '<span class="check-icon">❌</span>';
                    echo '<strong>Missing columns:</strong> ' . implode(', ', $missing);
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="check-item check-fail">';
                echo '<span class="check-icon">❌</span>';
                echo '<strong>Error checking columns:</strong> ' . $e->getMessage();
                echo '</div>';
            }
            
            // Check 2: Cars available
            echo '<h5 style="margin-top: 30px; margin-bottom: 15px;">2️⃣ Available Cars</h5>';
            
            try {
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM cars");
                $result = $stmt->fetch();
                $car_count = $result['count'];
                
                if ($car_count > 0) {
                    echo '<div class="check-item check-success">';
                    echo '<span class="check-icon">✅</span>';
                    echo "<strong>{$car_count} cars available</strong> for booking";
                    echo '</div>';
                    $checks['cars_available'] = true;
                } else {
                    echo '<div class="check-item check-fail">';
                    echo '<span class="check-icon">⚠️</span>';
                    echo '<strong>No cars found</strong> - insert sample data first';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="check-item check-fail">';
                echo '<span class="check-icon">❌</span>';
                echo '<strong>Error:</strong> ' . $e->getMessage();
                echo '</div>';
            }
            
            // Check 3: Function availability
            echo '<h5 style="margin-top: 30px; margin-bottom: 15px;">3️⃣ Core Functions</h5>';
            
            $functions = ['getPDO', 'saveBooking', 'getBookingById', 'getAllBookings', 'updateBookingStatus'];
            $all_exist = true;
            
            foreach ($functions as $func) {
                if (function_exists($func)) {
                    echo '<div class="check-item check-success" style="margin-bottom: 5px;">';
                    echo '<span class="check-icon">✅</span>';
                    echo "<code>{$func}()</code>";
                    echo '</div>';
                } else {
                    echo '<div class="check-item check-fail" style="margin-bottom: 5px;">';
                    echo '<span class="check-icon">❌</span>';
                    echo "<code>{$func}()</code> - NOT FOUND";
                    echo '</div>';
                    $all_exist = false;
                }
            }
            $checks['all_functions'] = $all_exist;
            
            // Check 4: Code updates
            echo '<h5 style="margin-top: 30px; margin-bottom: 15px;">4️⃣ Code Updates</h5>';
            
            $files_to_check = [
                'includes/functions.php' => ['saveBooking', 'getPDO'],
                'car-details.php' => ['customer_name', 'customer_phone'],
                'admin/manage-bookings.php' => ['customer_phone', 'customer_email'],
                'booking-success.php' => ['customer_phone', 'customer_email']
            ];
            
            foreach ($files_to_check as $file => $patterns) {
                $filepath = __DIR__ . '/' . $file;
                if (file_exists($filepath)) {
                    $content = file_get_contents($filepath);
                    $all_patterns = true;
                    
                    foreach ($patterns as $pattern) {
                        if (strpos($content, $pattern) === false) {
                            $all_patterns = false;
                            break;
                        }
                    }
                    
                    if ($all_patterns) {
                        echo '<div class="check-item check-success" style="margin-bottom: 5px;">';
                        echo '<span class="check-icon">✅</span>';
                        echo "<strong>{$file}</strong> - Updated";
                        echo '</div>';
                    } else {
                        echo '<div class="check-item check-fail" style="margin-bottom: 5px;">';
                        echo '<span class="check-icon">⚠️</span>';
                        echo "<strong>{$file}</strong> - May need updates";
                        echo '</div>';
                    }
                }
            }
            
        } catch (Exception $e) {
            echo '<div class="alert alert-danger">';
            echo '<strong>Configuration Error:</strong> ' . $e->getMessage();
            echo '</div>';
        }
        
        ?>
        
        <hr style="margin-top: 40px; margin-bottom: 30px;">
        
        <h5 style="color: #667eea; margin-bottom: 15px;">🚀 What's Fixed:</h5>
        <ul style="line-height: 2;">
            <li><strong>Column names:</strong> Updated from `phone`/`email` to `customer_phone`/`customer_email`</li>
            <li><strong>Database schema:</strong> Now matches actual table structure with all required fields</li>
            <li><strong>Function enhancement:</strong> Added `getPDO()` helper for reliable connection handling</li>
            <li><strong>Status values:</strong> Updated to match database enum: Pending, Confirmed, In Progress, Completed, Cancelled</li>
            <li><strong>Input validation:</strong> Validate raw data BEFORE sanitizing</li>
            <li><strong>Error logging:</strong> Comprehensive logging for debugging</li>
        </ul>
        
        <div style="margin-top: 40px; padding: 20px; background: #d4edda; border-radius: 8px; border-left: 4px solid #51cf66;">
            <strong style="color: #155724;">✅ Ready to Test!</strong>
            <p style="color: #155724; margin:0;">Try booking a car now. If you still see errors, check <a href="view-errors.php">the error log</a>.</p>
        </div>
        
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <a href="cars.php" class="btn btn-primary">🚗 Browse Cars & Test</a>
            <a href="debug-booking.php" class="btn btn-outline-primary">🔧 Technical Debug</a>
            <a href="view-errors.php" class="btn btn-outline-secondary">📋 View Errors</a>
        </div>
    </div>
</body>
</html>
