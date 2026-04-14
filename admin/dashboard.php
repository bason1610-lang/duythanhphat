<?php
/**
 * Admin Dashboard
 * PHP 8.2 Compatible
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
$admin = getCurrentAdmin();
$stats = getDashboardStats();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Duy Thành Phát</title>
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
        .navbar-top .navbar-brand {
            font-weight: 700;
            color: #667eea;
        }
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border-left: 4px solid #667eea;
        }
        .stat-card.pending {
            border-left-color: #ff6b6b;
        }
        .stat-card.confirmed {
            border-left-color: #51cf66;
        }
        .stat-card.cars {
            border-left-color: #4ecdc4;
        }
        .stat-card h6 {
            color: #999;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .stat-card h2 {
            color: #333;
            margin: 0;
        }
        .stat-card .icon {
            font-size: 30px;
            opacity: 0.2;
            position: absolute;
            right: 20px;
            top: 20px;
        }
        .quick-actions {
            margin-top: 30px;
        }
        .btn-action {
            display: block;
            padding: 15px;
            margin-bottom: 10px;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            transition: 0.3s;
        }
        .btn-action-cars {
            background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
        }
        .btn-action-cars:hover {
            background: linear-gradient(135deg, #44a08d 0%, #38907a 100%);
        }
        .btn-action-bookings {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        }
        .btn-action-bookings:hover {
            background: linear-gradient(135deg, #ee5a6f 0%, #d9464c 100%);
        }
        .btn-action-settings {
            background: linear-gradient(135deg, #ffa502 0%, #ff7675 100%);
        }
        .btn-action-settings:hover {
            background: linear-gradient(135deg, #ff7675 0%, #e55039 100%);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <h4 class="text-white mb-4"><i class="bi bi-speedometer2"></i> Admin Panel</h4>
                <a href="dashboard.php" class="active"><i class="bi bi-house-fill"></i> Dashboard</a>
                <a href="manage-cars.php"><i class="bi bi-car-front-fill"></i> Quản lý Xe</a>
                <a href="manage-bookings.php"><i class="bi bi-calendar-check"></i> Quản lý Booking</a>
                <a href="settings.php"><i class="bi bi-gear-fill"></i> Cài đặt</a>
                <a href="init-database.php"><i class="bi bi-database-gear"></i> Cơ sở dữ liệu</a>
                
                <div class="quick-actions">
                    <small class="text-white-50">Tài khoản</small>
                    <hr class="bg-white-50" style="opacity: 0.2;">
                    <p class="text-white small mb-0"><?php echo htmlspecialchars($admin['username']); ?></p>
                    <a href="?logout=1" class="text-white small" style="text-decoration: underline;">Đăng xuất</a>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <!-- Top Navbar -->
                <nav class="navbar-top">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">Chào mừng, <strong><?php echo htmlspecialchars($admin['username']); ?></strong>! 👋</h5>
                        </div>
                        <div class="col-auto">
                            <span class="text-muted"><?php echo date('d/m/Y H:i'); ?></span>
                        </div>
                    </div>
                </nav>
                
                <!-- Dashboard Stats -->
                <div style="padding: 30px;">
                    <h3 class="mb-4">Thống kê Tổng quan</h3>
                    
                    <div class="row">
                        <div class="col-md-6 col-lg-3">
                            <div class="stat-card cars">
                                <h6>Tổng số xe</h6>
                                <h2><?php echo $stats['total_cars'] ?? 0; ?></h2>
                                <div class="icon"><i class="bi bi-car-front-fill"></i></div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="stat-card pending">
                                <h6>Booking chờ xác nhận</h6>
                                <h2><?php echo $stats['new_bookings'] ?? 0; ?></h2>
                                <div class="icon"><i class="bi bi-hourglass-split"></i></div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="stat-card confirmed">
                                <h6>Booking đã xác nhận</h6>
                                <h2><?php echo $stats['confirmed_bookings'] ?? 0; ?></h2>
                                <div class="icon"><i class="bi bi-check-circle-fill"></i></div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="stat-card">
                                <h6>Tổng Booking</h6>
                                <h2><?php echo $stats['total_bookings'] ?? 0; ?></h2>
                                <div class="icon"><i class="bi bi-calendar-event"></i></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="row mt-5">
                        <div class="col-md-4">
                            <a href="manage-cars.php" class="btn-action btn-action-cars">
                                <i class="bi bi-car-front-fill" style="font-size: 24px;"></i><br>
                                <strong>Quản lý Xe</strong><br>
                                <small>Thêm, sửa, xóa xe</small>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="manage-bookings.php" class="btn-action btn-action-bookings">
                                <i class="bi bi-calendar-check" style="font-size: 24px;"></i><br>
                                <strong>Quản lý Booking</strong><br>
                                <small>Xem và cập nhật booking</small>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="settings.php" class="btn-action btn-action-settings">
                                <i class="bi bi-gear-fill" style="font-size: 24px;"></i><br>
                                <strong>Cài đặt</strong><br>
                                <small>Thông tin công ty</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php
    if (isset($_GET['logout'])) {
        adminLogout();
    }
    ?>
</body>
</html>
