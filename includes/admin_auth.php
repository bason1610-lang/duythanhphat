<?php
/**
 * Admin Session Manager and Authentication
 * PHP 8.2 Compatible
 */

// Include config first (contains database credentials)
if (file_exists(__DIR__ . '/../config.php')) {
    require_once __DIR__ . '/../config.php';
}

// Include database connection
require_once __DIR__ . '/../includes/db_connect.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: /duythanhphat/admin/login.php');
        exit;
    }
}

// Admin login function
function adminLogin($username, $password) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_email'] = $user['email'];
            return ['success' => true];
        }
        
        return ['success' => false, 'error' => 'Username hoặc password không chính xác'];
    } catch (PDOException $e) {
        return ['success' => false, 'error' => 'Lỗi hệ thống: ' . $e->getMessage()];
    }
}

// Admin logout
function adminLogout() {
    session_destroy();
    header('Location: /duythanhphat/admin/login.php');
    exit;
}

// Get current admin info
function getCurrentAdmin() {
    return [
        'id' => $_SESSION['admin_id'] ?? null,
        'username' => $_SESSION['admin_username'] ?? null,
        'email' => $_SESSION['admin_email'] ?? null
    ];
}
?>
