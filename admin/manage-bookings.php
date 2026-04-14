<?php
/**
 * Admin Manage Bookings
 * PHP 8.2 Compatible
 */

require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
$admin = getCurrentAdmin();
$bookings = getAllBookings();
$message = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    $booking_id = (int)($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    
    if ($booking_id > 0 && in_array($status, ['Pending', 'Confirmed', 'In Progress', 'Completed', 'Cancelled'])) {
        if (updateBookingStatus($booking_id, $status)) {
            $message = 'Cập nhật trạng thái thành công!';
            $bookings = getAllBookings();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Booking - Duy Thành Phát</title>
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
        }
        .table-wrapper {
            overflow-x: auto;
        }
        .table {
            margin: 0;
        }
        .badge-status {
            padding: 5px 10px;
        }
        .booking-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
        }
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .booking-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 15px 0;
        }
        .detail-item {
            padding: 10px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .detail-item strong {
            display: block;
            color: #667eea;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .status-pending {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
        }
        .status-confirmed {
            background-color: #d4edda;
            border-left: 4px solid #28a745;
        }
        .status-done {
            background-color: #d1ecf1;
            border-left: 4px solid #17a2b8;
        }
        .status-cancelled {
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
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
                <a href="manage-bookings.php" class="active"><i class="bi bi-calendar-check"></i> Quản lý Booking</a>
                <a href="settings.php"><i class="bi bi-gear-fill"></i> Cài đặt</a>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <!-- Top Navbar -->
                <div class="navbar-top">
                    <h5 class="mb-0">Quản lý Booking</h5>
                </div>
                
                <div class="content-wrapper">
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <h5 class="mb-4">Danh sách Booking (<?php echo count($bookings); ?>)</h5>
                    
                    <?php if (empty($bookings)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Chưa có booking nào.
                        </div>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): 
                            $status_class = 'status-' . strtolower($booking['status']);
                        ?>
                        <div class="booking-card <?php echo $status_class; ?>">
                            <div class="booking-header">
                                <div>
                                    <h6 class="mb-0">Booking #<?php echo $booking['id']; ?></h6>
                                    <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></small>
                                </div>
                                <span class="badge badge-status 
                                    <?php 
                                    echo match($booking['status']) {
                                        'Pending' => 'bg-warning',
                                        'Confirmed' => 'bg-success',
                                        'In Progress' => 'bg-info',
                                        'Completed' => 'bg-primary',
                                        'Cancelled' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    ?>">
                                    <?php echo htmlspecialchars($booking['status']); ?>
                                </span>
                            </div>
                            
                            <div class="booking-details">
                                <div class="detail-item">
                                    <strong>🚗 Xe</strong>
                                    <?php echo htmlspecialchars($booking['car_name']) . ' (' . htmlspecialchars($booking['brand']) . ')'; ?>
                                </div>
                                <div class="detail-item">
                                    <strong>👤 Khách hàng</strong>
                                    <?php echo htmlspecialchars($booking['customer_name']); ?>
                                </div>
                                <div class="detail-item">
                                    <strong>📞 Điện thoại</strong>
                                    <a href="tel:<?php echo htmlspecialchars($booking['customer_phone']); ?>" style="text-decoration: none;">
                                        <?php echo htmlspecialchars($booking['customer_phone']); ?>
                                    </a>
                                </div>
                                <div class="detail-item">
                                    <strong>📧 Email</strong>
                                    <a href="mailto:<?php echo htmlspecialchars($booking['customer_email']); ?>" style="text-decoration: none;">
                                        <?php echo htmlspecialchars($booking['customer_email']); ?>
                                    </a>
                                </div>
                                <div class="detail-item">
                                    <strong>📅 Ngày nhận</strong>
                                    <?php echo date('d/m/Y', strtotime($booking['pickup_date'])); ?>
                                </div>
                                <div class="detail-item">
                                    <strong>📅 Ngày trả</strong>
                                    <?php echo date('d/m/Y', strtotime($booking['dropoff_date'])); ?>
                                </div>
                                <div class="detail-item">
                                    <strong>💰 Tổng tiền</strong>
                                    <span style="color: #28a745; font-weight: 600;">
                                        <?php echo formatCurrency($booking['total_price']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <form method="POST" class="mt-3">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Cập nhật trạng thái</label>
                                        <div class="input-group">
                                            <select class="form-select" name="status" required>
                                                <option value="Pending" <?php echo $booking['status'] === 'Pending' ? 'selected' : ''; ?>>Chờ xác nhận</option>
                                                <option value="Confirmed" <?php echo $booking['status'] === 'Confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                                                <option value="In Progress" <?php echo $booking['status'] === 'In Progress' ? 'selected' : ''; ?>>Đang thực hiện</option>
                                                <option value="Completed" <?php echo $booking['status'] === 'Completed' ? 'selected' : ''; ?>>Hoàn thành</option>
                                                <option value="Cancelled" <?php echo $booking['status'] === 'Cancelled' ? 'selected' : ''; ?>>Hủy</option>
                                            </select>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-save"></i> Cập nhật
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
