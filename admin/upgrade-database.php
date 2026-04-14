<?php
/**
 * Database Upgrade Script
 * Runs the SQL migration to add enhanced settings columns
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/admin_auth.php';

// Check authentication
try {
    requireLogin();
    $admin = getCurrentAdmin();
} catch (Exception $e) {
    die('❌ Unauthorized access. Please login first.');
}

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_upgrade'])) {
    try {
        global $pdo;
        
        $sql_file = __DIR__ . '/../upgrade_db.sql';
        $sql_content = file_get_contents($sql_file);
        
        if (!$sql_content) {
            throw new Exception('Could not read upgrade_db.sql file!');
        }
        
        // Split SQL statements by semicolon and execute each one
        $statements = array_filter(array_map('trim', explode(';', $sql_content)));
        
        foreach ($statements as $statement) {
            if (!empty($statement) && strpos($statement, '--') !== 0) {
                $pdo->exec($statement);
            }
        }
        
        $message = '✅ Nâng cấp cơ sở dữ liệu thành công! Tất cả các cột đã được thêm.';
        $success = true;
    } catch (Exception $e) {
        $error = '❌ Lỗi: ' . $e->getMessage();
        $success = false;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nâng cấp Cơ sở dữ liệu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea08 0%, #764ba208 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .upgrade-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        .upgrade-container h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .alert {
            border-radius: 8px;
        }
        .btn-group-custom {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn-group-custom button {
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="upgrade-container">
        <h2><i class="bi bi-database-up"></i> Nâng cấp Cơ sở dữ liệu</h2>
        
        <?php if (isset($message) && $success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Bạn có thể trở lại <a href="settings_enhanced.php" class="alert-link">Cài đặt Nâng cao</a> để cập nhật thông tin công ty.
            </div>
        <?php elseif (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> 
                <strong>Cảnh báo:</strong> Quá trình nâng cấp sẽ thêm các cột mới vào bảng cơ sở dữ liệu.
            </div>
            
            <h5>Các cột sẽ được thêm:</h5>
            <ul style="font-size: 14px;">
                <li>Thông tin công ty: company_short_name, city, website</li>
                <li>Mạng xã hội: facebook_url, instagram_url, twitter_url, linkedin_url, youtube_url, zalo_url, messenger_url</li>
                <li>Branding: primary_color, secondary_color</li>
                <li>SEO: meta_description, meta_keywords</li>
                <li>Liên hệ: contact_hours, working_days, tax_id, business_registration</li>
                <li>Nội dung: homepage_banner, about_text, footer_text, footer_copyright</li>
            </ul>
            
            <form method="POST">
                <div class="btn-group-custom">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='dashboard.php'">
                        <i class="bi bi-x-lg"></i> Hủy
                    </button>
                    <button type="submit" name="confirm_upgrade" value="1" class="btn btn-danger">
                        <i class="bi bi-arrow-repeat"></i> Nâng cấp ngay
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
