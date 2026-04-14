<?php
/**
 * Admin Settings - Company Info Management
 * PHP 8.2 Compatible
 */

require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../includes/db_connect.php';

requireLogin();
$admin = getCurrentAdmin();
$message = '';
$error = '';

// Get current settings
$settings = null;
try {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM site_settings LIMIT 1");
    $settings = $stmt->fetch();
    if (!$settings) {
        // Insert default if none exist
        $pdo->exec("INSERT INTO site_settings (company_name, address, phone, email, homepage_text) 
                    VALUES ('Công ty TNHH Duy Thành Phát', '', '', '', '')");
        $stmt = $pdo->query("SELECT * FROM site_settings LIMIT 1");
        $settings = $stmt->fetch();
    }
} catch (PDOException $e) {
    $error = 'Lỗi: ' . $e->getMessage();
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $company_name = sanitize($_POST['company_name'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $homepage_text = $_POST['homepage_text'] ?? '';
        
        global $pdo;
        $stmt = $pdo->prepare(
            "UPDATE site_settings SET 
             company_name = ?, address = ?, phone = ?, email = ?, homepage_text = ? 
             WHERE id = ?"
        );
        $stmt->execute([$company_name, $address, $phone, $email, $homepage_text, $settings['id']]);
        
        $message = 'Cập nhật thông tin công ty thành công!';
        
        // Refresh settings
        $stmt = $pdo->prepare("SELECT * FROM site_settings WHERE id = ?");
        $stmt->execute([$settings['id']]);
        $settings = $stmt->fetch();
    } catch (PDOException $e) {
        $error = 'Lỗi: ' . $e->getMessage();
    }
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cài đặt - Duy Thành Phát</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f5f7fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.3);
            font-weight: 600;
        }
        .navbar-top {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 30px;
        }
        .content-wrapper {
            background: white;
            border-radius: 8px;
            padding: 30px;
            margin: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            max-width: 700px;
        }
        .form-section {
            margin-bottom: 30px;
        }
        .form-section h5 {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <h4 class="text-white mb-4"><i class="bi bi-speedometer2"></i> Admin Panel</h4>
                <a href="dashboard.php"><i class="bi bi-house-fill"></i> Dashboard</a>
                <a href="manage-cars.php"><i class="bi bi-car-front-fill"></i> Quản lý Xe</a>
                <a href="manage-bookings.php"><i class="bi bi-calendar-check"></i> Quản lý Booking</a>
                <a href="settings.php" class="active"><i class="bi bi-gear-fill"></i> Cài đặt</a>
                <a href="settings_enhanced.php"><i class="bi bi-sliders"></i> Cài đặt Nâng cao</a>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <!-- Top Navbar -->
                <div class="navbar-top d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Cài đặt Công ty</h5>
                    <div>
                        <a href="settings.php" class="btn btn-sm btn-primary active" style="margin-right: 5px;"><i class="bi bi-info-circle"></i> Cơ bản</a>
                        <a href="settings_enhanced.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-sliders"></i> Nâng cao</a>
                    </div>
                </div>
                
                <div class="content-wrapper">
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($settings): ?>
                    <form method="POST">
                        <!-- Company Info Section -->
                        <div class="form-section">
                            <h5><i class="bi bi-building"></i> Thông tin Công ty</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Tên công ty</label>
                                <input type="text" class="form-control" name="company_name" 
                                       value="<?php echo htmlspecialchars($settings['company_name'] ?? ''); ?>" required>
                                <small class="form-text text-muted">Tên công ty sẽ hiển thị trên website</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text" class="form-control" name="address" 
                                       value="<?php echo htmlspecialchars($settings['address'] ?? ''); ?>" 
                                       placeholder="Số nhà, đường, phường, quận, thành phố">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Số điện thoại</label>
                                    <input type="tel" class="form-control" name="phone" 
                                           value="<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>" 
                                           placeholder="+84123456789">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" 
                                           value="<?php echo htmlspecialchars($settings['email'] ?? ''); ?>" 
                                           placeholder="info@duythanhphat.vn">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Homepage Section -->
                        <div class="form-section">
                            <h5><i class="bi bi-globe"></i> Nội dung Trang chủ</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Văn bản giới thiệu trang chủ</label>
                                <textarea class="form-control" name="homepage_text" rows="6" 
                                          placeholder="Nhập nội dung giới thiệu về công ty..."><?php echo htmlspecialchars($settings['homepage_text'] ?? ''); ?></textarea>
                                <small class="form-text text-muted">Văn bản này sẽ hiển thị ở phần "About" trên trang chủ</small>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save"></i> Lưu thay đổi
                            </button>
                        </div>
                    </form>
                    <?php endif; ?>
                    
                    <!-- Quick Info -->
                    <div class="alert alert-info mt-4">
                        <h5 class="alert-heading"><i class="bi bi-info-circle"></i> Hướng dẫn</h5>
                        <ul class="mb-0">
                            <li>Tất cả thông tin được cập nhật ở đây sẽ tự động hiển thị trên trang chủ website</li>
                            <li>Địa chỉ sẽ được sử dụng trong liên hệ và thông tin chi tiết công ty</li>
                            <li>Số điện thoại và email sẽ được hiển thị ở footer và trang liên hệ</li>
                            <li>Các thay đổi được lưu ngay lập tức khi bạn nhấn "Lưu thay đổi"</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
