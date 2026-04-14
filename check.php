<?php
/**
 * System Configuration Checker
 * Check if everything is properly configured
 */

$config_ok = true;
$checks = array();

// Check PHP version
$php_version = phpversion();
$php_ok = version_compare($php_version, '8.0.0', '>=');
$checks[] = array(
    'name' => 'PHP Version',
    'status' => $php_ok,
    'value' => $php_version,
    'required' => '8.0+',
    'message' => $php_ok ? '✅ OK' : '❌ PHP 8.0+ required'
);
if (!$php_ok) $config_ok = false;

// Check required extensions
$required_extensions = array('pdo', 'pdo_mysql', 'gd', 'mbstring', 'json');
foreach ($required_extensions as $ext) {
    $ext_loaded = extension_loaded($ext);
    $checks[] = array(
        'name' => 'Extension: ' . strtoupper($ext),
        'status' => $ext_loaded,
        'value' => $ext_loaded ? 'Loaded' : 'Not Loaded',
        'required' => 'Required',
        'message' => $ext_loaded ? '✅ OK' : '❌ Not installed'
    );
    if (!$ext_loaded) $config_ok = false;
}

// Check file permissions
$upload_dir = __DIR__ . '/uploads';
$upload_writable = is_writable($upload_dir);
$checks[] = array(
    'name' => 'Uploads Directory Permissions',
    'status' => $upload_writable,
    'value' => $upload_writable ? 'Writable' : 'Not Writable',
    'required' => 'Writable',
    'message' => $upload_writable ? '✅ OK' : '❌ Not writable - chmod 755'
);
if (!$upload_writable) $config_ok = false;

// Check database connection
$db_status = false;
$db_message = '';
try {
    require_once __DIR__ . '/includes/db_connect.php';
    $db_status = true;
    $db_message = '✅ Connected';
    
    // Check if tables exist
    $tables_ok = true;
    $required_tables = array('users', 'cars', 'bookings', 'site_settings');
    foreach ($required_tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() === 0) {
            $tables_ok = false;
            $db_message = '❌ Missing tables - Run db.sql';
            break;
        }
    }
} catch (Exception $e) {
    $db_status = false;
    $db_message = '❌ ' . substr($e->getMessage(), 0, 50);
}

$checks[] = array(
    'name' => 'Database Connection',
    'status' => $db_status,
    'value' => $db_status ? 'Connected' : 'Failed',
    'required' => 'Required',
    'message' => $db_message
);
if (!$db_status) $config_ok = false;

// Check important files
$important_files = array(
    'includes/db_connect.php' => 'DB Connection',
    'includes/functions.php' => 'Functions',
    'includes/admin_auth.php' => 'Admin Auth',
    'admin/login.php' => 'Admin Login',
    'admin/dashboard.php' => 'Dashboard',
    'index.php' => 'Homepage',
    'cars.php' => 'Cars Page',
    'car-details.php' => 'Car Details'
);

foreach ($important_files as $file => $name) {
    $file_exists = file_exists(__DIR__ . '/' . $file);
    $checks[] = array(
        'name' => 'File: ' . $name,
        'status' => $file_exists,
        'value' => $file_exists ? 'Found' : 'Missing',
        'required' => 'Required',
        'message' => $file_exists ? '✅ OK' : '❌ Missing'
    );
    if (!$file_exists) $config_ok = false;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Configuration - Duy Thành Phát</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container-check {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 900px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .status-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 600;
            margin-top: 10px;
        }
        .status-ok {
            background: #d4edda;
            color: #155724;
        }
        .status-fail {
            background: #f8d7da;
            color: #721c24;
        }
        .check-table {
            margin-top: 30px;
        }
        .check-row {
            display: flex;
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            align-items: center;
        }
        .check-row:last-child {
            border-bottom: none;
        }
        .check-status {
            width: 40px;
            text-align: center;
            font-size: 20px;
            margin-right: 20px;
        }
        .check-info {
            flex: 1;
        }
        .check-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .check-value {
            font-size: 13px;
            color: #666;
        }
        .check-required {
            font-size: 12px;
            color: #999;
            margin-top: 3px;
        }
        .check-message {
            text-align: right;
            font-weight: 600;
            min-width: 150px;
        }
        .actions {
            text-align: center;
            margin-top: 40px;
        }
        .actions a {
            display: inline-block;
            padding: 12px 30px;
            margin: 5px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary-action {
            background: #667eea;
            color: white;
        }
        .btn-primary-action:hover {
            background: #764ba2;
        }
        .btn-secondary-action {
            background: #e0e0e0;
            color: #333;
        }
        .btn-secondary-action:hover {
            background: #d0d0d0;
        }
    </style>
</head>
<body>
    <div class="container-check">
        <div class="header">
            <h1>🔍 System Configuration Check</h1>
            <p class="text-muted">Kiểm tra cấu hình hệ thống</p>
            <div class="status-badge <?php echo $config_ok ? 'status-ok' : 'status-fail'; ?>">
                <?php echo $config_ok ? '✅ All Systems OK' : '❌ Some Issues Found'; ?>
            </div>
        </div>
        
        <div class="check-table">
            <?php foreach ($checks as $check): ?>
            <div class="check-row" style="background: <?php echo $check['status'] ? '#f9f9f9' : '#fff5f5'; ?>">
                <div class="check-status">
                    <?php echo $check['status'] ? '✅' : '❌'; ?>
                </div>
                <div class="check-info">
                    <div class="check-name"><?php echo $check['name']; ?></div>
                    <div class="check-value">
                        <strong>Current:</strong> <?php echo $check['value']; ?> | 
                        <strong>Required:</strong> <?php echo $check['required']; ?>
                    </div>
                    <?php if (!$check['status']): ?>
                    <div class="check-required"><?php echo $check['message']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="check-message">
                    <?php echo $check['message']; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="actions">
            <?php if ($config_ok): ?>
                <p style="color: #51cf66; font-weight: 600; margin-bottom: 20px;">
                    ✅ Hệ thống đã sẵn sàng!
                </p>
                <a href="index.php" class="btn-primary-action">
                    🏠 Về trang chủ
                </a>
                <a href="admin/login.php" class="btn-primary-action">
                    🔐 Đăng nhập Admin
                </a>
            <?php else: ?>
                <p style="color: #dc3545; font-weight: 600; margin-bottom: 20px;">
                    ❌ Vui lòng sửa các lỗi trên
                </p>
                <a href="check.php" class="btn-secondary-action">
                    🔄 Kiểm tra lại
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Troubleshooting -->
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 40px; border-left: 4px solid #667eea;">
            <h5>❓ Need Help?</h5>
            <ul style="margin-bottom: 0; padding-left: 20px;">
                <li>Check README.md for detailed setup instructions</li>
                <li>Verify db_connect.php has correct database credentials</li>
                <li>Ensure uploads/ folder has write permissions (chmod 755)</li>
                <li>Run db.sql script to create database tables</li>
                <li>For more info: http://localhost/duythanhphat/README.md</li>
            </ul>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
