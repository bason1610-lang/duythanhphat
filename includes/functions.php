<?php
/**
 * Utility Functions for Duy Thành Phát Car Rental
 * PHP 8.2 Compatible
 */

require_once __DIR__ . '/db_connect.php';

// Helper function to get PDO connection
function getPDO() {
    global $pdo;
    if (empty($pdo) && isset($GLOBALS['pdo'])) {
        $pdo = $GLOBALS['pdo'];
    }
    if (empty($pdo)) {
        throw new Exception('Database connection not available');
    }
    return $pdo;
}

// Get site settings from database
function getSiteSettings() {
    global $pdo;
    
    // Fallback to GLOBALS if pdo is not set
    if (empty($pdo) && isset($GLOBALS['pdo'])) {
        $pdo = $GLOBALS['pdo'];
    }
    
    try {
        if (empty($pdo)) {
            return null;
        }
        $stmt = $pdo->query("SELECT * FROM site_settings LIMIT 1");
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log('getSiteSettings Error: ' . $e->getMessage());
        return null;
    }
}

// Format currency (Vietnamese Dong)
function formatCurrency($amount) {
    return number_format($amount, 0, ',', '.') . ' đ';
}

// Calculate booking duration
function calculateDays($pickup_date, $dropoff_date) {
    $date1 = new DateTime($pickup_date);
    $date2 = new DateTime($dropoff_date);
    $interval = $date1->diff($date2);
    return max(1, $interval->days);
}

// Calculate total price
function calculateTotalPrice($price_per_day, $pickup_date, $dropoff_date) {
    $days = calculateDays($pickup_date, $dropoff_date);
    return $price_per_day * $days;
}

// Get car details by ID
function getCarById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Get all available cars
function getAvailableCars() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM cars WHERE status = 'Available' ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Get all cars (for admin)
function getAllCars() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM cars ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Get cars by type/filter
function getCarsByFilter($type = null) {
    global $pdo;
    try {
        if ($type && $type !== 'all') {
            $stmt = $pdo->prepare("SELECT * FROM cars WHERE status = 'Available' AND type = ? ORDER BY created_at DESC");
            $stmt->execute([$type]);
        } else {
            $stmt = $pdo->query("SELECT * FROM cars WHERE status = 'Available' ORDER BY created_at DESC");
        }
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Save booking to database
function saveBooking($car_id, $customer_name, $phone, $email, $pickup_date, $dropoff_date, $total_price) {
    try {
        $pdo = getPDO();
        
        // Validate inputs
        $car_id = (int)$car_id;
        $total_price = (float)$total_price;
        
        if ($car_id <= 0) {
            throw new Exception('Invalid car ID: ' . $car_id);
        }
        
        if ($total_price <= 0) {
            throw new Exception('Invalid total price: ' . $total_price);
        }
        
        // Check if car exists
        $stmt = $pdo->prepare("SELECT id FROM cars WHERE id = ?");
        $stmt->execute([$car_id]);
        if (!$stmt->fetch()) {
            throw new Exception('Car not found with ID: ' . $car_id);
        }
        
        // Insert booking - using actual database column names
        $stmt = $pdo->prepare(
            "INSERT INTO bookings (car_id, customer_name, customer_phone, customer_email, pickup_location, pickup_date, pickup_time, dropoff_date, dropoff_time, total_price, status, payment_status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $result = $stmt->execute([
            $car_id, 
            $customer_name, 
            $phone,           // Maps to customer_phone
            $email,           // Maps to customer_email
            'Duy Thành Phát Office',  // pickup_location (default)
            $pickup_date, 
            '08:00:00',       // pickup_time (default)
            $dropoff_date,
            '17:00:00',       // dropoff_time (default)
            $total_price,
            'Pending',        // status
            'Unpaid'          // payment_status (default)
        ]);
        
        if (!$result) {
            throw new Exception('Failed to insert booking');
        }
        
        $booking_id = $pdo->lastInsertId();
        if (!$booking_id) {
            throw new Exception('Could not get booking ID after insert');
        }
        
        return $booking_id;
        
    } catch (PDOException $e) {
        error_log('Booking PDO Error: ' . $e->getMessage() . ' (Code: ' . $e->getCode() . ')');
        error_log('Error File: ' . $e->getFile() . ':' . $e->getLine());
        error_log('Error Trace: ' . $e->getTraceAsString());
        return false;
    } catch (Exception $e) {
        error_log('Booking Error: ' . $e->getMessage());
        error_log('Error File: ' . $e->getFile() . ':' . $e->getLine());
        return false;
    }
}

// Get all bookings (for admin)
function getAllBookings() {
    try {
        $pdo = getPDO();
        $stmt = $pdo->query(
            "SELECT b.*, c.name as car_name, c.brand FROM bookings b 
             JOIN cars c ON b.car_id = c.id 
             ORDER BY b.created_at DESC"
        );
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log('getAllBookings Error: ' . $e->getMessage());
        return [];
    }
}

// Get booking by ID
function getBookingById($id) {
    try {
        $pdo = getPDO();
        $stmt = $pdo->prepare(
            "SELECT b.*, c.name as car_name, c.brand FROM bookings b 
             JOIN cars c ON b.car_id = c.id 
             WHERE b.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log('getBookingById Error: ' . $e->getMessage());
        return null;
    }
}

// Update booking status (for admin)
function updateBookingStatus($booking_id, $status) {
    try {
        $pdo = getPDO();
        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $booking_id]);
        return true;
    } catch (Exception $e) {
        error_log('updateBookingStatus Error: ' . $e->getMessage());
        return false;
    }
}

// Get dashboard statistics
function getDashboardStats() {
    global $pdo;
    try {
        $totalCars = $pdo->query("SELECT COUNT(*) as count FROM cars")->fetch()['count'];
        $newBookings = $pdo->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'Pending'")->fetch()['count'];
        $confirmedBookings = $pdo->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'Confirmed'")->fetch()['count'];
        
        return [
            'total_cars' => $totalCars,
            'new_bookings' => $newBookings,
            'confirmed_bookings' => $confirmedBookings,
            'total_bookings' => $pdo->query("SELECT COUNT(*) as count FROM bookings")->fetch()['count']
        ];
    } catch (PDOException $e) {
        return [];
    }
}

// Secure file upload
function uploadCarImage($file) {
    $uploadDir = __DIR__ . '/../uploads/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'error' => 'File không hợp lệ'];
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Chỉ chấp nhận file JPG, PNG, WEBP'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'Kích thước file vượt quá 5MB'];
    }
    
    $filename = uniqid('car_') . '_' . basename($file['name']);
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'error' => 'Lỗi khi tải file lên'];
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate phone number (Vietnamese format)
function isValidPhone($phone) {
    return preg_match('/^(\+84|0)[0-9]{9,10}$/', str_replace(' ', '', $phone));
}

// Validate date format
function isValidDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}
?>
