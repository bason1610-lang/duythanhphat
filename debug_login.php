<?php
/**
 * Debug Script - Test Admin Login
 */

require_once __DIR__ . '/includes/db_connect.php';

echo "<h2>🔍 Debug: Admin Login Test</h2>";

// Test 1: Check database connection
echo "<h3>1. Database Connection</h3>";
try {
    global $pdo;
    $test = $pdo->query("SELECT 1");
    echo "✅ Database connection OK<br>";
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    exit;
}

// Test 2: Check if admin user exists
echo "<h3>2. Admin User Check</h3>";
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute(['admin']);
$user = $stmt->fetch();

if ($user) {
    echo "✅ Admin user found<br>";
    echo "ID: " . $user['id'] . "<br>";
    echo "Username: " . $user['username'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "Password Hash: " . $user['password_hash'] . "<br>";
} else {
    echo "❌ Admin user not found<br>";
    exit;
}

// Test 3: Test password verification
echo "<h3>3. Password Verification Test</h3>";
$testPassword = 'admin123';
$hash = $user['password_hash'];

echo "Testing password: <strong>$testPassword</strong><br>";
echo "Hash in database: <strong>$hash</strong><br>";

if (password_verify($testPassword, $hash)) {
    echo "✅ Password verification PASSED<br>";
    echo "<strong style='color: green; font-size: 18px;'>Login should work!</strong>";
} else {
    echo "❌ Password verification FAILED<br>";
    echo "Hash might be corrupted or password incorrect<br>";
    
    // Try to regenerate hash
    echo "<h3>4. Regenerate Password Hash</h3>";
    $newHash = password_hash($testPassword, PASSWORD_BCRYPT);
    echo "New hash: <strong>$newHash</strong><br>";
    
    // Update database
    $updateStmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE username = ?");
    $updateStmt->execute([$newHash, 'admin']);
    echo "✅ Hash updated in database<br>";
    echo "Try login again with: <strong>admin / admin123</strong>";
}

echo "<p><a href='admin/login.php'>← Back to Login</a></p>";
?>
